<?php defined( 'ABSPATH' ) || exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="sgt-scope sgwt-top"><?php echo sgwt_part( 'top' ); // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own markup; values are escaped in sgwt_part(). ?></div>
<main class="sgwt-main">
<?php do_action( 'shopglut_theme_header_after' ); // A place for modules under the header, on every page. ?>
