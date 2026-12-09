<?php
/**
 * bellaworks functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package bellaworks
 */

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/theme-setup.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/scripts.php';

/**
 * Custom Post Types.
 */
require get_template_directory() . '/inc/post-types.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Post Pagination
 */
require get_template_directory() . '/inc/pagination.php';


/**
 * Theme Specific additions.
 */
require get_template_directory() . '/inc/theme.php';

/**
 * Block & Disable All New User Registrations & Comments Completely.
 * Description:  This simple plugin blocks all users from being able to register no matter what, 
 *				 this also blocks comments from being able to be inserted into the database.
 */
require get_template_directory() . '/inc/block-all-registration-and-comments.php';

/**
 * Customizer additions.
 */
// require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

add_action('wp_head', function () {
    ?>
    <style>
		
		@media (max-width: 1200px) {
			section.banner {
				float: unset;
			}
		}
		
		@media (min-width: 1200px) {
			section.banner .title.menus h1 {
				width: 600px;
        		font-size: 70px;
			}
		}
        .post {
            background: rgba(255, 255, 255, 0.96);
			padding: 50px 10px;
        }

        .post > * {
            margin: auto;
            max-width: 920px;
			
        }
		.post p {
    margin: 0 0 1.5rem;
}

.post h1,
.post h2,
.post h3,
.post h4,
.post h5,
.post h6 {
    font-weight: 700;
    line-height: 1.25;
    margin: 2.5rem 0 1rem;
    color: #111;
}

.post h1 {
    font-size: 2.5rem;
}

.post h2 {
    font-size: 2rem;
}

.post h3 {
    font-size: 1.6rem;
}

.post h4 {
    font-size: 1.3rem;
}

.post h5 {
    font-size: 1.15rem;
}

.post h6 {
    font-size: 1rem;
}

.post ul,
.post ol {
    margin: 0 0 1.5rem 1.5rem;
    padding: 0;
}

.post li {
    margin-bottom: 0.5rem;
}

.post blockquote {
    margin: 2rem 0;
    padding-left: 1.25rem;
    border-left: 4px solid #ddd;
    color: #555;
    font-style: italic;
}

.post img {
    display: block;
    max-width: 100%;
    height: auto;
    margin: 2rem auto;
}

.post a {
    color: #0a66c2;
    text-decoration: underline;
}

.post hr {
    margin: 3rem 0;
    border: 0;
    border-top: 1px solid #e5e5e5;
}
    </style>
    <?php
});
