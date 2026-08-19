<?php
/**
 * Real WooCommerce query ordered by sales popularity — no curated/fake
 * "best seller" list. Until orders exist this simply shows the catalog
 * in publish order, which is correct: there is no sales data yet.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}

/**
 * Featured products (admin-marked via the native WooCommerce
 * "Featured" toggle) lead the section; remaining slots fill by sales
 * popularity. Still entirely real data — nothing curated by hand.
 */
$featured_ids = function_exists( 'wc_get_featured_product_ids' ) ? wc_get_featured_product_ids() : array();
$featured     = $featured_ids ? wc_get_products(
	array(
		'status'  => 'publish',
		'include' => $featured_ids,
		'limit'   => 8,
	)
) : array();

$remaining_slots = 8 - count( $featured );
$rest             = array();
if ( $remaining_slots > 0 ) {
	$rest = wc_get_products(
		array(
			'status'  => 'publish',
			'exclude' => array_map( fn( $p ) => $p->get_id(), $featured ),
			'limit'   => $remaining_slots,
			'orderby' => 'popularity',
			'order'   => 'DESC',
		)
	);
}

$products = array_merge( $featured, $rest );

if ( empty( $products ) ) {
	return;
}

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/san-pham/' );
?>
<section class="sk-section sk-best-sellers sk-section--surface">
	<div class="sk-container">
		<div class="sk-section-head">
			<h2 class="sk-section-head__title"><?php esc_html_e( 'Sản phẩm bán chạy', 'sportkit' ); ?></h2>
			<a class="sk-section-head__link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Xem tất cả →', 'sportkit' ); ?></a>
		</div>
		<div class="sk-grid">
			<?php
			global $product;
			foreach ( $products as $product ) {
				get_template_part( 'template-parts/product/product-card' );
			}
			?>
		</div>
	</div>
</section>
