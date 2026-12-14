	</div><!-- #content -->
<style type="text/css">.clear{clear:both;}</style>
	<?php  
	// $footlogo = get_field("footlogo","option");
	// $address = get_field("address","option");
	// $phone = get_field("phone","option");
	// $fax = get_field("fax","option");
	// $email = get_field("email","option");
	// $contacts = array($address,$phone,$fax,$email);
	// $other_info = get_field("other_info","option");
	// $social_media = get_field("social_links","option");
	// $social_icons = social_icons();
	// $footer_logos = get_field("footer_logos","option");
	$footer_text = get_field('partners_text','option');
	$partners = get_field('partners_list','option');
	$address = get_field('address','option');
	$address_r = get_field('address_r','option');
	$facebook = get_field('facebook','option');
	$twitter = get_field('twitter','option');
	$instagram = get_field('instagram','option');
	?>
<div class="row-1" role="region" aria-label="Locations and social media">
	
	<div class="clear"></div>
	<?php if( $address_r ) : ?>
		<div class="address">
			<?php foreach($address_r as $adr){ ?>
				<div class="loc"><?php echo $adr['address']; ?></div>
			<?php } ?>
		</div>
	<?php endif; ?>
	<?php if( $facebook || $twitter || $instagram) : ?>
		<div class="social">
			<?php if( $facebook ) { ?>
				<a href="<?php echo $facebook; ?>" aria-label="Paco's on Facebook">
					<i class="fab fa-facebook" aria-hidden="true"></i>
				</a>
			<?php } ?>
			<?php if( $twitter ) { ?>
				<a href="<?php echo $twitter; ?>" aria-label="Paco's on X (Twitter)">
					<i class="fab fa-twitter" aria-hidden="true"></i>
				</a>
			<?php } ?>
			<?php if( $instagram ) { ?>
				<a href="<?php echo $instagram; ?>" aria-label="Paco's on Instagram">
					<i class="fab fa-instagram" aria-hidden="true"></i>
				</a>
			<?php } ?>
		</div>
	<?php endif; ?>
</div>
	
	<footer id="colophon" class="site-footer" role="contentinfo">
		<img class="nomobile" src="<?php bloginfo('template_url'); ?>/assets/img/footer.png" alt="">
		<div class="footer-content cf">

			
				
				

				<?php if ($footer_text) { ?>
				<div class="footer-text text-center clear"><?php echo $footer_text ?></div>
				<?php } ?>

				<?php if ($partners) { ?>
				<div class="section-partners fullwrap">
					<div class="flexrow">
						<?php foreach ($partners as $p) { 
						$a_id = $p['ID'];
						$attachment_link = get_field("attachment_link",$a_id); 
						?>
						<div class="info">
							<?php if ($attachment_link) { ?>
								<a href="<?php echo $attachment_link ?>" target="_blank" rel="noopener"><img src="<?php echo $p['url'] ?>" alt="<?php echo esc_attr( $p['title'] ) ?>" /><span class="sr new-tab-note"> (opens in a new tab)</span></a>
							<?php } else { ?>
								<img src="<?php echo $p['url'] ?>" alt="<?php echo esc_attr( $p['title'] ) ?>" />
							<?php } ?>
						</div>	
						<?php } ?>
					</div>
				</div>
				<?php } ?>

				
<div class="siteby">Designed by <a href="https://bellaworksweb.com" target="_blank" rel="noopener">BW<span class="sr new-tab-note"> (opens in a new tab)</span></a></div>
				
			
		</div><!-- wrapper -->
		
		<div class="bottom"></div>
	</footer><!-- #colophon -->
	
</div><!-- #page -->

<?php wp_footer(); 
$active = get_field('turn_on_popup', 'option');
if( is_array($active) && isset($active[0]) && $active[0] == 'turnon' && is_front_page() ) {
?>
<?php if(is_front_page()) { ?>
	<script type="text/javascript">
		jQuery(document).ready(function ($) {
			// Popup
			//alert('triggered');
			// Accessibility: name the dialog, mark it modal, and put focus
			// somewhere sensible after it closes (it opens on load, so there
			// is no earlier focus to return to). No visual change.
			$.colorbox({
				inline: true,
				href: ".ajax",
				returnFocus: false,
				onComplete: function () {
					$('#colorbox').attr({ 'aria-modal': 'true', 'aria-label': 'Special offer' });
				},
				onClosed: function () {
					var page = document.getElementById('page');
					if (page) {
						page.setAttribute('tabindex', '-1');
						page.focus({ preventScroll: true });
					}
				}
			});
		});
	</script>
<?php }} ?>


</body>
</html>
