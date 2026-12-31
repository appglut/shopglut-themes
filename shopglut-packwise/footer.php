<?php
defined( 'ABSPATH' ) || exit;
do_action( 'shopglut_theme_footer_before' ); // A place for modules above the footer, on every page.
?>
</main>
<div class="sgt-scope sgwt-bottom"><?php echo sgwt_part( 'bottom' ); // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own markup; values are escaped in sgwt_part(). ?></div>
<?php wp_footer(); ?>
</body>
</html>
