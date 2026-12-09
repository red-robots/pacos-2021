<button type="button" class="burger" aria-expanded="false" aria-controls="mobile-menu" aria-label="Menu">
	<span></span>
</button>


<?php wp_nav_menu( array(
	'theme_location'       => 'primary',
	'container'            => 'nav',
	'container_class'      => 'mobilemenu',
	'container_id'         => 'mobile-menu',
	'container_aria_label' => 'Mobile',
	'menu_class'           => 'main'
) ); ?>


<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="Main">
	<?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_id' => 'primary-menu' ) ); ?>
</nav><!-- #site-navigation -->