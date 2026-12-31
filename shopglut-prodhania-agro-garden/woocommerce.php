<?php
/**
 * WooCommerce pages that have no ShopGlut page design.
 */

defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
echo '<div class="sgwt-page woocommerce">';
woocommerce_content();
echo '</div>';
get_footer( 'shop' );
