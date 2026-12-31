<?php
/**
 * Home page: the store website's home with this store's products.
 */

defined( 'ABSPATH' ) || exit;
get_header();
do_action( 'shopglut_theme_home_before' ); // Places for modules above and under the home page's sections.
echo '<div class="sgt-scope sgwt-home">' . sgwt_home() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own markup; product values are escaped in sgwt_home().
do_action( 'shopglut_theme_home_after' );
get_footer();
