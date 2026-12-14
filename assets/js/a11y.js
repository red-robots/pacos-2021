/**
 * Accessibility behaviour for the header and links.
 *
 * Loaded after custom.js (see inc/scripts.php). Plain ES5 + jQuery, no build step.
 *
 * 1. Desktop sub-menus use the disclosure pattern: a toggle button with
 *    aria-expanded next to each parent link. Closed sub-menus are hidden from
 *    screen readers and the tab order by CSS (assets/css/a11y.css).
 *    The mobile menu button keeps aria-expanded in sync and handles focus.
 * 2. Links that open a new tab get "(opens in a new tab)" for screen readers
 *    (templates add it server-side where they can; this covers editor content
 *    and anything added by plugins).
 * 3. Order & Delivery / Reservations buttons show and hide their option lists.
 */
(function ($) {
	'use strict';

	var NEW_TAB_TEXT = ' (opens in a new tab)';
	var KEY_ESC = 27, KEY_TAB = 9;

	function isEsc(e) { return e.key === 'Escape' || e.key === 'Esc' || e.which === KEY_ESC; }
	function isTab(e) { return e.key === 'Tab' || e.which === KEY_TAB; }

	// Visible link text without any screen-reader-only notes we added.
	function linkLabel($a) {
		var $clone = $a.clone();
		$clone.find('.new-tab-note, .sr').remove();
		return $.trim($clone.text()) || $.trim($a.attr('aria-label') || '');
	}

	/* ------------------------------------------------------------------
	 * 2. New-tab notice
	 * ------------------------------------------------------------------ */
	function markNewTabLinks(root) {
		$(root || document).find('a[target="_blank"]').each(function () {
			var $a = $(this);
			var aria = $a.attr('aria-label');
			if ($a.find('.new-tab-note').length || /new (tab|window)/i.test(aria || '')) { return; }
			if (aria) {
				// aria-label overrides content, so the note has to go in the label.
				$a.attr('aria-label', aria + NEW_TAB_TEXT);
			} else {
				$a.append('<span class="sr new-tab-note">' + NEW_TAB_TEXT + '</span>');
			}
			var rel = $a.attr('rel') || '';
			if (!/\bnoopener\b/.test(rel)) { $a.attr('rel', $.trim(rel + ' noopener')); }
		});
	}

	/* ------------------------------------------------------------------
	 * 1a. Desktop sub-menus (disclosure buttons)
	 * ------------------------------------------------------------------ */
	function initSubmenus() {
		var $items = $('#primary-menu > li.menu-item-has-children');

		function close($li, returnFocus) {
			$li.removeClass('submenu-open');
			var $btn = $li.children('.submenu-toggle').attr('aria-expanded', 'false');
			if (returnFocus) { $btn.trigger('focus'); }
		}

		$items.each(function (i) {
			var $li = $(this);
			var $link = $li.children('a').first();
			var $sub = $li.children('ul.sub-menu').first();
			if (!$sub.length || $li.children('.submenu-toggle').length) { return; }

			var id = $sub.attr('id') || ('primary-submenu-' + (i + 1));
			$sub.attr('id', id);

			var $btn = $('<button type="button" class="submenu-toggle" aria-expanded="false"></button>')
				.attr('aria-controls', id)
				.append($('<span class="sr"></span>').text(linkLabel($link) + ' submenu'));
			$link.after($btn);

			$btn.on('click', function () {
				var open = !$li.hasClass('submenu-open');
				$items.not($li).each(function () { close($(this), false); });
				$li.toggleClass('submenu-open', open);
				$btn.attr('aria-expanded', open ? 'true' : 'false');
			});

			// Mouse hover also shows the sub-menu (CSS :hover), so the toggle has
			// to say it is expanded whenever the sub-menu is actually showing.
			var syncHover = function () {
				var sub = $li.children('ul')[0];
				var cs = sub && window.getComputedStyle(sub);
				var shown = !!cs && $li.is(':hover') && cs.display !== 'none' && cs.visibility !== 'hidden';
				$btn.attr('aria-expanded', (shown || $li.hasClass('submenu-open')) ? 'true' : 'false');
			};
			$li.on('mouseenter', function () { setTimeout(syncHover, 50); setTimeout(syncHover, 400); });
			$li.on('mouseleave', function () { setTimeout(syncHover, 0); });

			// Esc closes and returns focus to the toggle.
			$li.on('keydown', function (e) {
				if (isEsc(e) && $li.hasClass('submenu-open')) {
					e.preventDefault();
					close($li, true);
				}
			});

			// Close when focus leaves the menu item.
			$li.on('focusout', function (e) {
				var next = e.relatedTarget;
				if (next && !$.contains(this, next)) { close($li, false); }
			});
		});

		// Click outside closes any open sub-menu.
		$(document).on('click', function (e) {
			$items.filter('.submenu-open').each(function () {
				if (!$.contains(this, e.target)) { close($(this), false); }
			});
		});
	}

	/* ------------------------------------------------------------------
	 * 1b. Mobile menu button
	 * custom.js toggles the .show / .clicked classes; this keeps
	 * aria-expanded in sync, moves focus, keeps Tab inside the open menu
	 * and closes it on Esc.
	 * ------------------------------------------------------------------ */
	function initMobileMenu() {
		var $burger = $('.burger');
		var $nav = $('nav.mobilemenu');
		if (!$burger.length || !$nav.length) { return; }

		function isOpen() { return $nav.hasClass('show'); }

		$burger.on('click', function () {
			// custom.js's handler has already run and toggled the classes.
			var open = isOpen();
			$burger.attr('aria-expanded', open ? 'true' : 'false');
			if (open) {
				// preventScroll: the menu is still sliding in; a normal focus()
				// would scroll it sideways to "reveal" the link.
				setTimeout(function () {
					var first = $nav.find('a')[0];
					if (first) { first.focus({ preventScroll: true }); }
				}, 60);
			}
		});

		$(document).on('keydown', function (e) {
			if (!isOpen()) { return; }
			if (isEsc(e)) {
				e.preventDefault();
				$burger.trigger('click').trigger('focus');
				return;
			}
			if (isTab(e)) {
				var $links = $nav.find('a:visible');
				var first = $burger[0];
				var last = $links.last()[0];
				if (e.shiftKey && document.activeElement === first) {
					e.preventDefault(); if (last) { last.focus(); }
				} else if (!e.shiftKey && document.activeElement === last) {
					e.preventDefault(); first.focus();
				} else if (!$.contains($nav[0], document.activeElement) && document.activeElement !== first) {
					e.preventDefault(); first.focus();
				}
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 3. Order & Delivery / Reservations
	 * ------------------------------------------------------------------ */
	function initOptionToggles() {
		var $toggles = $('.btn-wrap .options-toggle');

		function panelFor($btn) { return $('#' + $btn.attr('aria-controls')); }

		function close($btn, returnFocus) {
			if ($btn.attr('aria-expanded') !== 'true') { return; }
			$btn.attr('aria-expanded', 'false');
			panelFor($btn).stop(true, true).slideUp(200);
			if (returnFocus) { $btn.trigger('focus'); }
		}

		function open($btn) {
			$toggles.not($btn).each(function () { close($(this), false); });
			$btn.attr('aria-expanded', 'true');
			panelFor($btn).stop(true, true).slideDown(300);
		}

		$toggles.each(function () {
			var $btn = $(this);
			var $panel = panelFor($btn);
			if (!$panel.length) { return; }

			$btn.on('click', function (e) {
				e.preventDefault();
				if ($btn.attr('aria-expanded') === 'true') { close($btn, false); } else { open($btn); }
			});

			$btn.add($panel).on('keydown', function (e) {
				if (isEsc(e) && $btn.attr('aria-expanded') === 'true') {
					e.preventDefault();
					close($btn, true);
				}
			});

			// Close when keyboard focus moves somewhere other than the button or its list.
			$btn.add($panel).on('focusout', function (e) {
				var next = e.relatedTarget;
				if (next && next !== $btn[0] && !$.contains($panel[0], next)) { close($btn, false); }
			});
		});

		$(document).on('click', '.btn-wrap .close-options', function (e) {
			e.preventDefault();
			close($('#' + $(this).data('toggle')), true);
		});
	}

	/* ------------------------------------------------------------------
	 * 4. News "Read More" buttons (Elementor post grid) all have the same
	 *    name. Add the post title for screen readers: "Read More about …".
	 *    Must run before markNewTabLinks so the new-tab note goes last.
	 * ------------------------------------------------------------------ */
	function nameReadMoreLinks(root) {
		$(root || document).find('a.uc_more_btn').each(function () {
			var $a = $(this);
			if ($a.find('.read-more-title').length) { return; }
			var title = $.trim($a.closest('.ue_post_grid_item').find('.ue_p_title').first().text());
			if (title) {
				$a.append($('<span class="sr read-more-title"></span>').text(' about ' + title));
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 5. Marqii menu embed: its section titles are <h3> straight after the
	 *    page <h1>. Shift its headings up one level for screen readers
	 *    (aria-level only, so nothing changes visually). The embed renders
	 *    and re-renders itself, so watch for new headings.
	 * ------------------------------------------------------------------ */
	function fixMarqiiHeadings() {
		if (!window.MutationObserver) { return; }
		function apply() {
			var hs = document.querySelectorAll('.marqii-menus h3:not([aria-level]), .marqii-menus h4:not([aria-level]), .marqii-menus h5:not([aria-level])');
			for (var i = 0; i < hs.length; i++) {
				hs[i].setAttribute('aria-level', String(parseInt(hs[i].tagName.charAt(1), 10) - 1));
			}
		}
		var pending = false;
		var obs = new MutationObserver(function () {
			if (pending) { return; }
			pending = true;
			setTimeout(function () { pending = false; apply(); }, 50);
		});
		obs.observe(document.body, { childList: true, subtree: true });
		apply();
	}

	$(function () {
		nameReadMoreLinks(document);
		fixMarqiiHeadings();
		markNewTabLinks(document);
		initSubmenus();
		initMobileMenu();
		initOptionToggles();
	});

	// Expose for content injected later (e.g. third-party embeds).
	window.pacosMarkNewTabLinks = markNewTabLinks;
})(jQuery);
