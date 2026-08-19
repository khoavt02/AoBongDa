<?php
/**
 * Performance: strip default WP payload we don't use, keep the JS
 * footprint minimal, preload the hero image on the front page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sportkit_disable_unused_head_output() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
}
add_action( 'init', 'sportkit_disable_unused_head_output' );

/**
 * jQuery migrate is dead weight for a theme with no jQuery-dependent JS.
 */
function sportkit_remove_jquery_migrate( $scripts ) {
	if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}
}
add_action( 'wp_default_scripts', 'sportkit_remove_jquery_migrate' );

/**
 * The display face is used in every page's H1/H2 — preload the
 * Vietnamese-subset file site-wide (the one that actually covers the
 * accented text every heading is written in) so it doesn't wait
 * behind CSS parsing.
 */
function sportkit_preload_display_font() {
	printf(
		'<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin="anonymous" />' . "\n",
		esc_url( SPORTKIT_THEME_URI . '/assets/fonts/oswald-700-vietnamese.woff2' )
	);
}
add_action( 'wp_head', 'sportkit_preload_display_font', 1 );

function sportkit_preload_hero_image() {
	if ( ! is_front_page() ) {
		return;
	}

	$hero_image = apply_filters( 'sportkit_hero_image_url', SPORTKIT_THEME_URI . '/assets/images/hero-placeholder.svg' );
	printf( '<link rel="preload" as="image" href="%s" fetchpriority="high" />' . "\n", esc_url( $hero_image ) );
}
add_action( 'wp_head', 'sportkit_preload_hero_image', 2 );

/**
 * Every <img> we render through sportkit_attachment_image() already
 * requests loading="lazy"; make sure any editor/content images do too.
 */
add_filter( 'wp_lazy_loading_enabled', '__return_true' );
