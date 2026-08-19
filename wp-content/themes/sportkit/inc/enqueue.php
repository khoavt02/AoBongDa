<?php
/**
 * Style/script registration. Everything is versioned off the theme
 * version so cache-busting on deploy is automatic; nothing site-wide
 * loads on templates that don't need it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sportkit_enqueue_assets() {
	$css = SPORTKIT_THEME_URI . '/assets/css';
	$js  = SPORTKIT_THEME_URI . '/assets/js';
	$ver = SPORTKIT_THEME_VERSION;

	// Loaded everywhere: tokens, reset, layout, buttons/cards/forms, header, footer.
	wp_enqueue_style( 'sportkit-core', $css . '/core.css', array(), $ver );
	wp_enqueue_style( 'sportkit-header', $css . '/header.css', array( 'sportkit-core' ), $ver );
	wp_enqueue_style( 'sportkit-footer', $css . '/footer.css', array( 'sportkit-core' ), $ver );

	if ( is_front_page() ) {
		wp_enqueue_style( 'sportkit-home', $css . '/home.css', array( 'sportkit-core' ), $ver );
	}

	// The category landing pages (template-category.php) are plain Pages
	// that render a product grid + shop header, so they need the same
	// styles as a real WooCommerce archive even though is_woocommerce()
	// doesn't consider them one.
	$is_category_landing = is_page_template( 'template-category.php' );
	if ( $is_category_landing || ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) ) {
		wp_enqueue_style( 'sportkit-woocommerce', $css . '/woocommerce.css', array( 'sportkit-core' ), $ver );
	}

	// Covers post/page content typography, blog archive, search results
	// and the 404 page — everything that isn't the homepage or a
	// WooCommerce template.
	if ( ! is_front_page() && ! ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) {
		wp_enqueue_style( 'sportkit-blog', $css . '/blog.css', array( 'sportkit-core' ), $ver );
	}

	wp_enqueue_script( 'sportkit-main', $js . '/main.js', array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script( 'sportkit-product-variations', $js . '/product-variations.js', array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'sportkit_enqueue_assets' );

/**
 * We fully restyle WooCommerce markup, so its default stylesheet is
 * unused, conflicting CSS. Frontend JS (variation form, cart fragments)
 * stays intact — the variable-product selector on the product page
 * depends on it.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
