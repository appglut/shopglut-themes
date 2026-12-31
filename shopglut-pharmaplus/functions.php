<?php
/**
 * A ShopGlut Woo Theme. The look comes from parts/ and assets/store.css; links, the cart count and the home
 * page's products come from this store. The WooCommerce pages are designed with ShopGlut's page builders.
 *
 * The same file ships in every ShopGlut Woo Theme.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'sgwt_data' ) ) {

	/** The theme's own description. */
	function sgwt_data() {
		static $data = null;
		if ( null === $data ) {
			$data = json_decode( (string) file_get_contents( get_template_directory() . '/shopglut-theme.json' ), true );
			$data = is_array( $data ) ? $data : array();
		}
		return $data;
	}

	add_action(
		'after_setup_theme',
		function () {
			add_theme_support( 'title-tag' );
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
			add_theme_support( 'woocommerce' );
			add_theme_support( 'wc-product-gallery-zoom' );
			add_theme_support( 'wc-product-gallery-lightbox' );
			add_theme_support( 'wc-product-gallery-slider' );
			register_nav_menus( array( 'primary' => 'Main menu' ) );
		}
	);

	add_action(
		'wp_enqueue_scripts',
		function () {
			$dir = get_template_directory();
			$url = get_template_directory_uri();
			foreach ( (array) ( sgwt_data()['sheets'] ?? array() ) as $i => $sheet ) {
				wp_enqueue_style( 'sgwt-remote-' . $i, esc_url_raw( $sheet ), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
			}
			wp_enqueue_style( 'sgwt-store', $url . '/assets/store.css', array(), filemtime( $dir . '/assets/store.css' ) );
			wp_enqueue_style( 'sgwt-base', $url . '/assets/base.css', array( 'sgwt-store' ), filemtime( $dir . '/assets/base.css' ) );
			// The theme's fonts for everything, WooCommerce page designs and plugins included.
			$colors = (array) ( sgwt_data()['colors'] ?? array() );
			$font   = static function ( $key ) use ( $colors ) {
				return preg_match( '/^[A-Za-z0-9 \-]{1,60}$/', (string) ( $colors[ $key ] ?? '' ) ) ? '"' . $colors[ $key ] . '",' : '';
			};
			wp_add_inline_style( 'sgwt-base', 'body.sgwt{font-family:' . $font( 'bf' ) . 'system-ui,sans-serif}.sgwt-page h1,.sgwt-page h2,.sgwt-page h3{font-family:' . $font( 'hf' ) . 'system-ui,sans-serif}' );
			wp_enqueue_script( 'sgwt-store', $url . '/assets/store.js', array(), filemtime( $dir . '/assets/store.js' ), true );
		},
		20
	);

	add_filter(
		'body_class',
		function ( $classes ) {
			return array_merge( $classes, array_map( 'sanitize_html_class', (array) ( sgwt_data()['body_class'] ?? array() ) ), array( 'sgwt' ) );
		}
	);

	/**
	 * Address of a link of the store website. Pages the store does not have lead to '#'.
	 *
	 * @param string $key Link name.
	 * @return string
	 */
	function sgwt_link( $key ) {
		$woo = function_exists( 'wc_get_page_permalink' );
		switch ( $key ) {
			case 'home':
				return home_url( '/' );
			case 'shop':
				return $woo ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
			case 'cart':
				return $woo ? wc_get_cart_url() : '#';
			case 'checkout':
				return $woo ? wc_get_checkout_url() : '#';
			case 'account':
				return $woo ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
			case 'blog':
				$id = (int) get_option( 'page_for_posts' );
				return $id ? get_permalink( $id ) : home_url( '/' );
			case 'wishlist':
				$settings = (array) get_option( 'shopglut_mod_wishlist', array() );
				$id       = (int) ( $settings['wishlist-general-page'] ?? 0 );
				$page     = $id ? get_post( $id ) : get_page_by_path( 'wishlist' );
				return $page ? get_permalink( $page ) : '#';
			case 'tracking':
				$page = get_page_by_path( 'order-tracking' );
				return $page ? get_permalink( $page ) : '#';
		}
		$slug  = substr( $key, 5 ); // page-{name}.
		$pages = array(
			'about'   => array( 'about', 'about-us' ),
			'contact' => array( 'contact', 'contact-us' ),
			'privacy-policy' => array( 'privacy-policy' ),
			'terms'   => array( 'terms', 'terms-and-conditions' ),
		);
		foreach ( $pages[ $slug ] ?? array( $slug ) as $path ) {
			$page = get_page_by_path( $path );
			if ( $page && 'publish' === $page->post_status ) {
				return get_permalink( $page );
			}
		}
		return '#';
	}

	/**
	 * A part of the store website with this store's addresses.
	 *
	 * @param string $name top | bottom | home.
	 * @return string
	 */
	function sgwt_part( $name ) {
		$html = (string) file_get_contents( get_template_directory() . '/parts/' . $name . '.html' );
		$html = sgwt_fill( $html );
		$cart = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
		// The little number beside the cart link.
		$html = preg_replace( '~(<a[^>]+href="' . preg_quote( esc_url( sgwt_link( 'cart' ) ), '~' ) . '"[^>]*>(?:(?!</a>).)*?<(b|span|em)[^>]*>)\s*\d+\s*(</\2>)~s', '${1}<span class="sgwt-count">' . (int) $cart . '</span>$3', $html );
		// A cart button without a number (the call to action of a restaurant or plant shop header) gets one, empty until the cart has something.
		$html = preg_replace_callback(
			'~(<a\b[^>]*\bhref="' . preg_quote( esc_url( sgwt_link( 'cart' ) ), '~' ) . '"[^>]*>)((?:(?!</a>).)*?)(</a>)~s',
			function ( $m ) use ( $cart ) {
				if ( false === strpos( $m[1], 'btn' ) || false !== strpos( $m[2], 'sgwt-count' ) ) {
					return $m[0];
				}
				return $m[1] . $m[2] . ' <span class="sgwt-btn-count">' . ( $cart ? (int) $cart : '' ) . '</span>' . $m[3];
			},
			$html
		);
		// The wishlist link and its number belong to the Wishlist module: live count, or no link when it is off.
		// An older ShopGlut cannot say, so the link then stays without a number.
		$knows = class_exists( 'ShopGlut_Theme' ) && method_exists( 'ShopGlut_Theme', 'wishlist_count' );
		$saved = $knows ? ShopGlut_Theme::wishlist_count() : null;
		$link  = '~(<a\b[^>]*\bhref="' . preg_quote( esc_url( sgwt_link( 'wishlist' ) ), '~' ) . '"[^>]*>)((?:(?!</a>).)*?)(</a>)~s';
		if ( ! $knows ) {
			$html = preg_replace( '~(<a[^>]+href="' . preg_quote( esc_url( sgwt_link( 'wishlist' ) ), '~' ) . '"[^>]*>(?:(?!</a>).)*?<(b|span|em)[^>]*>)\s*\d+\s*(</\2>)~s', '$1$3', $html );
		} elseif ( '#' !== sgwt_link( 'wishlist' ) ) {
			$html = preg_replace_callback(
				$link,
				function ( $m ) use ( $saved ) {
					if ( null === $saved ) {
						return '';
					}
					return $m[1] . preg_replace( '~<(b|span|em)([^>]*)>\s*\d+\s*</\1>~', '<$1$2><span class="shopglut-wl-count">' . (int) $saved . '</span></$1>', $m[2] ) . $m[3];
				},
				$html
			);
		}
		// A header without a wishlist spot gets one beside the cart: the Wishlist module's own counter and settings.
		if ( 'top' === $name && null !== $saved && false === strpos( $html, 'href="' . esc_url( sgwt_link( 'wishlist' ) ) . '"' ) && false === strpos( $html, 'shopglut-wl-counter' ) ) {
			$counter = do_shortcode( '[shopglut_wishlist_counter]' );
			$html    = preg_replace_callback(
				'~<a\b[^>]*\bhref="' . preg_quote( esc_url( sgwt_link( 'cart' ) ), '~' ) . '"~',
				function ( $m ) use ( $counter ) {
					return '<span class="sgwt-wishlist-spot">' . $counter . '</span>' . $m[0];
				},
				$html,
				1
			);
		}
		if ( 'top' === $name ) {
			$html = sgwt_account( $html );
		}
		// Search boxes search the products.
		$html = preg_replace_callback(
			'~<form\b([^>]*)>((?:(?!</form>).)*?type="search"(?:(?!</form>).)*?)</form>~s',
			function ( $m ) {
				$inner = preg_replace( '~<input\b(?![^>]*\bname=)([^>]*type="search")~', '<input name="s"$1', $m[2] );
				$class = preg_match( '~class="[^"]*"~', $m[1], $c ) ? ' ' . $c[0] : '';
				return '<form role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"' . $class . '><input type="hidden" name="post_type" value="product">' . $inner . '</form>';
			},
			$html
		);
		return $html;
	}

	/**
	 * The header's account spot belongs to the Login & Register module: the theme's icon opens the login box, or the
	 * account menu of a customer. A header without an account spot gets the module's own icon beside the cart. With
	 * the module off the theme's plain link stays.
	 *
	 * @param string $html Header.
	 * @return string
	 */
	function sgwt_account( $html ) {
		$link  = '~(<a\b[^>]*\bhref="' . preg_quote( esc_url( sgwt_link( 'account' ) ), '~' ) . '"[^>]*>)((?:(?!</a>).)*?)</a>~s';
		$knows = class_exists( 'ShopGlut_Theme' ) && method_exists( 'ShopGlut_Theme', 'account_link' );
		$found = 0;
		$html  = preg_replace_callback(
			$link,
			function ( $m ) use ( $knows ) {
				// An icon alone needs a name for screen readers.
				$open = '' === trim( wp_strip_all_tags( $m[2] ) ) && false === strpos( $m[1], 'aria-label' ) ? substr( $m[1], 0, -1 ) . ' aria-label="My account">' : $m[1];
				$own  = $knows ? ShopGlut_Theme::account_link( $open, $m[2] ) : null;
				return null === $own ? $open . $m[2] . '</a>' : $own;
			},
			$html,
			-1,
			$found
		);
		if ( $found || ! $knows ) {
			return $html;
		}
		$spot = do_shortcode( '[shopglut_account label="0"]' );
		if ( '' === trim( $spot ) || 0 === strpos( $spot, '[' ) ) { // The module is off.
			return $html;
		}
		$cart = '~(?:<span class="sgwt-wishlist-spot">(?:(?!</span><a\b).)*</span>)?<a\b[^>]*\bhref="' . preg_quote( esc_url( sgwt_link( 'cart' ) ), '~' ) . '"~s';
		return preg_replace_callback(
			$cart,
			function ( $m ) use ( $spot ) {
				return '<span class="sgwt-account-spot">' . $spot . '</span>' . $m[0];
			},
			$html,
			1
		);
	}

	/** Replace the {{theme}} and {{link:…}} marks. */
	function sgwt_fill( $html ) {
		$html = str_replace( '{{theme}}', esc_url( get_template_directory_uri() ), $html );
		return preg_replace_callback(
			'~\{\{link:([\w-]+)\}\}~',
			function ( $m ) {
				return esc_url( sgwt_link( $m[1] ) );
			},
			$html
		);
	}

	/**
	 * The module parts of one of the theme's own product cards. The modules decide whether they show
	 * (ShopGlut_Theme::card_extras): the heart and image badges go into the card's image box, title badges above
	 * the product name; swatches, stock notes, Quick View and Compare under the card text. A card without an image
	 * box (a menu row) has its heart on the picture and all badges above the name.
	 */
	function sgwt_card_extras( $html, $product ) {
		if ( ! class_exists( 'ShopGlut_Theme' ) || ! method_exists( 'ShopGlut_Theme', 'card_extras' ) ) {
			return $html;
		}
		$extra = array_merge( array_fill_keys( array( 'heart', 'badges', 'title', 'swatches', 'buttons' ), '' ), ShopGlut_Theme::card_extras( $product ) );
		$into  = static function ( $pattern, $part, $html ) {
			return preg_replace_callback(
				$pattern,
				static function ( $m ) use ( $part ) {
					return $m[0] . $part;
				},
				$html,
				1
			);
		};
		$box   = '~<(?:div|figure|a)\b[^>]*class="[^"]*\b(?:media|pic|img|image|thumb|photo)\b[^"]*"[^>]*>~';
		if ( preg_match( $box, $html ) ) {
			$html = $into( $box, $extra['badges'] . $extra['heart'], $html );
		} else {
			if ( $extra['heart'] ) {
				$html = $into( '~^<\w+\b[^>]*>~', $extra['heart'], $html );
				$html = preg_replace( '~^<(\w+)\b~', '<$1 style="position:relative" data-sgwt-heart="row"', $html, 1 );
			}
			$extra['title'] = $extra['badges'] . $extra['title'];
		}
		if ( $extra['title'] ) {
			$html = $into( '~^.*?(?=<h[2-5]\b)~s', '<div class="sgwt-card-badges">' . $extra['title'] . '</div>', $html );
		}
		$under = ( $extra['swatches'] ? '<div class="sgwt-card-swatches">' . $extra['swatches'] . '</div>' : '' )
			. ( $extra['buttons'] ? '<div class="sgwt-card-buttons">' . $extra['buttons'] . '</div>' : '' );
		if ( $under ) {
			// Inside the card's last block (its text part), so a row or grid layout keeps its shape.
			$end  = strripos( $html, '</article>' );
			$end  = false === $end ? strlen( $html ) : $end;
			$pos  = strripos( substr( $html, 0, $end ), '</div>' );
			// No text block (the last block is the image box, before the name): at the end of the card.
			$pos  = false === $pos || preg_match( '~<h[2-5]\b~', substr( $html, $pos, $end - $pos ) ) ? $end : $pos;
			$html = substr( $html, 0, $pos ) . $under . substr( $html, $pos );
		}
		return $html;
	}

	/** Home page: the store website's sections, its product rows filled with this store's products. */
	function sgwt_home() {
		$html  = sgwt_part( 'home' );
		$grids = (array) ( sgwt_data()['grids'] ?? array() );
		$used  = array();
		foreach ( $grids as $i => $grid ) {
			$cards = '';
			if ( function_exists( 'wc_get_products' ) ) {
				$args     = array(
					'status'     => 'publish',
					'visibility' => 'catalog',
					'limit'      => (int) $grid['count'],
					'orderby'    => 'popularity',
					// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- A short, fixed list of items to leave out.
					'exclude'    => $used,
				);
				$products = wc_get_products( $args );
				if ( ! $products ) { // A small catalogue repeats rather than leaving a row empty.
					unset( $args['exclude'] );
					$products = wc_get_products( $args );
				}
				foreach ( $products as $product ) {
					$used[] = $product->get_id();
					$terms  = get_the_terms( $product->get_id(), 'product_cat' );
					$simple = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
					$image  = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' );
					$cards .= sgwt_card_extras( strtr(
						sgwt_fill( $grid['card'] ),
						array(
							'{{url}}'   => esc_url( $product->get_permalink() ),
							'{{add}}'   => esc_url( $simple ? $product->add_to_cart_url() : $product->get_permalink() ),
							'{{img}}'   => esc_url( $image ? $image : wc_placeholder_img_src( 'woocommerce_thumbnail' ) ),
							'{{name}}'  => esc_html( $product->get_name() ),
							'{{cat}}'   => $terms && ! is_wp_error( $terms ) ? esc_html( $terms[0]->name ) : '',
							'{{price}}' => wp_kses_post( $product->get_price_html() ),
						)
					), $product );
				}
			}
			$html = str_replace( '<!--sg-products:' . $i . '-->', $cards, $html );
		}
		return $html;
	}

	add_filter(
		'woocommerce_add_to_cart_fragments',
		function ( $fragments ) {
			$fragments['span.sgwt-count'] = '<span class="sgwt-count">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
			$count                        = (int) WC()->cart->get_cart_contents_count();
			$fragments['span.sgwt-btn-count'] = '<span class="sgwt-btn-count">' . ( $count ? $count : '' ) . '</span>';
			return $fragments;
		}
	);
}
