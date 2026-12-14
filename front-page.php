<?php get_header(); 
$post = get_post(2); 
setup_postdata( $post );

	$desc = get_field('description');

wp_reset_postdata();

?>
<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">

		<?php while ( have_posts() ) : the_post();

			//get_template_part( 'parts/content', 'page' );

		endwhile; // End of the loop.
		?>

		<section class="welcome">
			<img class="nomobile" src="<?php bloginfo('template_url'); ?>/assets/img/background-2.png" alt="">
			<div class="contents">
				<div class="wrap">
					<div class="title" role="heading" aria-level="2"><img src="<?php bloginfo('template_url'); ?>/assets/img/big-texas-flavor.png" alt="Big Texas Flavor in CLT"></div>
					<div class="zigzag">
						<img src="<?php bloginfo('template_url'); ?>/assets/img/zigzag.png" alt="">
					</div>
					<?php if( $desc ) { ?>
						<div class="copy">
							<?php echo $desc; ?>
						</div>
					<?php } ?>
					<div class="pepper">
						<img src="<?php bloginfo('template_url'); ?>/assets/img/pepper.png" alt="">
					</div>
					<div class="fiesta">
						<img src="<?php bloginfo('template_url'); ?>/assets/img/all-fiesta.png" alt="All fiesta, no siesta">
					</div>
				</div>	
			</div>
		</section>

	</main><!-- #main -->
</div><!-- #primary -->
<?php
get_footer();
