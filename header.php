<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@100;400&display=swap" rel="stylesheet">
<script defer src="<?php bloginfo( 'template_url' ); ?>/assets/svg-with-js/js/fontawesome-all.js"></script>


<?php wp_head(); 

	$orderlink = get_field('order_delivery', 'option');
	$rezlink = get_field('reservations', 'option');

?>
	
		<meta name="google-site-verification" content="tf8RHmgrPDgkCV1TX3WwCg6IxiHeNiQO9l9K1Cl1kAE" />

</head>
	

<body <?php body_class(); ?>>
	<!-- Gift Card popup -->
<?php 
$active = get_field('turn_on_popup', 'option');
$offer = get_field('offer', 'option');
$btnText = get_field('button_text', 'option');
$btnLink = get_field('button_link', 'option');
$order_options = get_field('order_delivery_dropdowns','option');
$rez_options = get_field('rez_dropdown','option');
// echo '<pre>';
// print_r($active);
// echo '</pre>';

if( is_array($active) && isset($active[0]) && $active[0] == 'turnon' && is_front_page() ) { ?>
	<div style="display: none;">
		<div class='ajax popup' >
			<a href="<?php echo $btnLink; ?>" target="_blank">
				<?php echo $offer; ?>
			</a>
		<br>
			<div class="view-btn">
				<a href="<?php echo $btnLink; ?>" target="_blank"><?php echo $btnText; ?></a>
			</div>
		</div>
	</div>
<?php } ?>
<div id="page" class="site cf">
	<a class="skip-link sr" href="#content"><?php esc_html_e( 'Skip to content', 'bellaworks' ); ?></a>

	<header id="masthead" class="site-header" role="banner">
		<div class="wrapper flex">

			
			<?php if( is_front_page() ) { ?>
	           <h1 class="logo">
		            <a href="<?php bloginfo('url'); ?>"><?php bloginfo('name'); ?>Paco's Tacos</a>
	            </h1>
	        <?php } else { ?>
	            <div class="logo">
	            	<a href="<?php bloginfo('url'); ?>"><?php bloginfo('name'); ?>Paco's Tacos</a>
	            </div>
	        <?php } ?>



			<?php get_template_part('parts/nav'); ?>


			<?php
			/*
			 * Order & Delivery / Reservations.
			 * Each control is a real <button> with a text name and aria-expanded
			 * that shows/hides its list of options (see assets/js/a11y.js).
			 * The visible label on desktop is drawn by the .order-btn/.rez-btn
			 * background image; on mobile by the <img>, which is decorative here
			 * because the button already has a text name.
			 * If no options are set in ACF, the control falls back to a plain link.
			 */
			$header_controls = array(
				array(
					'key'     => 'order',
					'label'   => 'Order &amp; Delivery',
					'img'     => 'button-order-mobile.png',
					'link'    => $orderlink,
					'options' => $order_options,
				),
				array(
					'key'     => 'rez',
					'label'   => 'Reservations',
					'img'     => 'button-reservations-mobile.png',
					'link'    => $rezlink,
					'options' => $rez_options,
				),
			);
			?>
			<div class="btn-wrap">
				<?php foreach ( $header_controls as $c ) {
					$panel_id = $c['key'] . '-options'; ?>
				<div class="<?php echo $c['key']; ?>-btn">
					<?php if ( $c['options'] ) { ?>
						<button type="button" id="<?php echo $c['key']; ?>up" class="options-toggle" aria-expanded="false" aria-controls="<?php echo $panel_id; ?>">
							<img src="<?php bloginfo('template_url'); ?>/assets/img/<?php echo $c['img']; ?>" alt="">
							<span class="sr"><?php echo $c['label']; ?></span>
						</button>
					<?php } elseif ( $c['link'] ) { ?>
						<a class="mobile" href="<?php echo esc_url( $c['link'] ); ?>" id="<?php echo $c['key']; ?>up">
							<img src="<?php bloginfo('template_url'); ?>/assets/img/<?php echo $c['img']; ?>" alt="">
							<span class="sr"><?php echo $c['label']; ?></span>
						</a>
					<?php } ?>
				</div>
				<?php if ( $c['options'] ) { ?>
					<div class="<?php echo $panel_id; ?>" id="<?php echo $panel_id; ?>">
					<?php foreach ( $c['options'] as $o ) {
						$o_link = $o['link']['url'];
						$target = $o['link']['target'];
						$o_text = $o['link']['title'];
						if ( ! $o_link ) { continue; } ?>
						<div class="orderlink">
							<a href="<?php echo esc_url( $o_link ); ?>"<?php if ( $target ) { ?> target="<?php echo esc_attr( $target ); ?>"<?php } ?><?php if ( '_blank' === $target ) { ?> rel="noopener"<?php } ?>>
								<?php if ( $o_text ) { ?>
								<span class="text"><?php echo $o_text; ?></span>
								<?php } ?>
								<?php if ( '_blank' === $target ) { ?><span class="sr new-tab-note"> (opens in a new tab)</span><?php } ?>
							</a>
						</div>
					<?php } ?>
						<div class="closediv clear"><button type="button" class="close-options" data-toggle="<?php echo $c['key']; ?>up">Close</button></div>
					</div>
				<?php } ?>
				<?php } ?>
			</div>


	</div><!-- wrapper -->
	</header><!-- #masthead -->

	<div id="content" class="site-content ">
		<?php get_template_part('parts/banner'); ?>
