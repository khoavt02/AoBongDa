<?php
/**
 * Small, dependency-free helper functions shared across templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide contact channels + CTA copy used by every CTA button on
 * the front end. Single source of truth: SportKit Core → Cài đặt liên
 * hệ (Products → SportKit → Settings). Falls back to sensible
 * defaults if the plugin is inactive so the theme never fatals on its
 * own, but the admin-editable values always win when present.
 *
 * @return array{hotline_display:string, hotline_tel:string, messenger_url:string, zalo_url:string, facebook_url:string, address:string, primary_cta_text:string, secondary_cta_text:string}
 */
function sportkit_get_contact_info() {
	if ( function_exists( 'sportkit_core_get_settings' ) ) {
		return apply_filters( 'sportkit_contact_info', sportkit_core_get_settings() );
	}

	$defaults = array(
		'hotline_display'    => '0987 000 111',
		'hotline_tel'        => '+84987000111',
		'messenger_url'      => 'https://m.me/sportkit.vn',
		'zalo_url'           => 'https://zalo.me/0987000111',
		'facebook_url'       => 'https://facebook.com/sportkit.vn',
		'address'            => 'Số 12, Ngõ 88, Đường Láng, Đống Đa, Hà Nội',
		'primary_cta_text'   => 'Nhận tư vấn ngay',
		'secondary_cta_text' => 'Thiết kế áo team',
	);

	return apply_filters( 'sportkit_contact_info', $defaults );
}

/**
 * Homepage hero banner image URL — admin-editable via SportKit → Settings
 * (media library picker, stored as an attachment ID), falling back to the
 * theme's bundled banner if nothing has been chosen yet.
 */
function sportkit_get_hero_image_url() {
	$attachment_id = 0;

	if ( function_exists( 'sportkit_core_get_settings' ) ) {
		$settings      = sportkit_core_get_settings();
		$attachment_id = isset( $settings['hero_image_id'] ) ? (int) $settings['hero_image_id'] : 0;
	}

	$url = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'sportkit-hero-banner' ) : '';

	if ( ! $url ) {
		$url = SPORTKIT_THEME_URI . '/assets/images/banner-dau-trang.png';
	}

	return apply_filters( 'sportkit_hero_image_url', $url );
}

/**
 * Formats a WooCommerce price string, falling back gracefully outside
 * a product context so templates never have to null-check.
 */
function sportkit_format_price( $amount ) {
	if ( ! function_exists( 'wc_price' ) || null === $amount ) {
		return '';
	}

	return wc_price( $amount );
}

/**
 * Truncates plain text to a word-safe length for card excerpts.
 */
function sportkit_excerpt( $text, $words = 18 ) {
	$text = wp_strip_all_tags( $text );

	return wp_trim_words( $text, $words, '…' );
}

/**
 * WC_Product_Variable::get_regular_price() is empty on the parent —
 * only its variations carry a regular/sale price. Card-level price
 * display and the sale badge both need "what's the regular price to
 * show", so that branching lives here once instead of twice.
 */
function sportkit_get_regular_price_for_display( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return 0.0;
	}

	if ( $product->is_type( 'variable' ) ) {
		return (float) $product->get_variation_regular_price( 'min', true );
	}

	return (float) $product->get_regular_price();
}

/**
 * "-20%" style badge text for a product on sale. Returns '' if the
 * product isn't on sale or the regular price is zero (can't divide).
 */
function sportkit_sale_badge_text( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return '';
	}

	$regular = sportkit_get_regular_price_for_display( $product );
	$sale    = (float) $product->get_price();

	if ( $regular <= 0 || $regular <= $sale ) {
		return '';
	}

	$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );

	return sprintf( '-%d%%', $percent );
}

/**
 * Renders an <img> with width/height and lazy-loading for anything that
 * isn't the first visible image on the page (see inc/performance.php).
 */
function sportkit_attachment_image( $attachment_id, $size = 'sportkit-card', $loading = 'lazy', $extra_class = '', $alt = '' ) {
	if ( ! $attachment_id ) {
		return '';
	}

	$attr = array(
		'loading'  => $loading,
		'class'    => trim( 'sk-img ' . $extra_class ),
		'decoding' => 'async',
	);

	// Explicit $alt always wins — callers showing a real product/post
	// pass its name here rather than relying on attachment metadata,
	// which is often blank for programmatically-uploaded images.
	if ( '' !== $alt ) {
		$attr['alt'] = $alt;
	}

	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}
