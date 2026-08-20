<?php
/**
 * Single product layout. We call WooCommerce's template functions
 * directly instead of firing woocommerce_single_product_summary, so we
 * control order precisely: title/price/benefits/CTA land above the
 * fold on mobile, and the native add-to-cart form (which still powers
 * the Size/Color variation selector) is present but visually secondary
 * — see #1 in the Phase 1 brief.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;
$product = wc_setup_product_data( get_the_ID() );

if ( ! $product ) {
	return;
}

$categories  = wc_get_product_category_list( $product->get_id(), ', ' );
$benefits    = function_exists( 'sportkit_core_get_product_benefits' ) ? sportkit_core_get_product_benefits( $product->get_id() ) : array();
$printing    = function_exists( 'sportkit_core_product_supports_printing' ) && sportkit_core_product_supports_printing( $product->get_id() );
$promotions  = function_exists( 'sportkit_core_get_product_promotions' ) ? sportkit_core_get_product_promotions( $product->get_id() ) : array();

/**
 * We never fire woocommerce_single_product_summary (see file docblock),
 * which is what normally triggers WC_Structured_Data::generate_product_data().
 * Call it directly so Product rich-result JSON-LD still ships — it's
 * still output the normal way, via wp_footer.
 */
if ( function_exists( 'WC' ) && isset( WC()->structured_data ) ) {
	WC()->structured_data->generate_product_data( $product );
}
?>
<div class="sk-product">
	<div class="sk-product__gallery">
		<?php get_template_part( 'template-parts/product/gallery' ); ?>
	</div>

	<div class="sk-product__info">
		<?php if ( $categories ) : ?>
			<p class="sk-product__cat"><?php echo wp_kses_post( $categories ); ?></p>
		<?php endif; ?>

		<?php woocommerce_template_single_title(); ?>
		<?php woocommerce_template_single_rating(); ?>

		<div class="sk-product__price">
			<?php woocommerce_template_single_price(); ?>
		</div>

		<?php if ( ! empty( $promotions ) ) : ?>
			<div class="sk-product__promo">
				<p class="sk-product__promo-title">
					<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2l1.6 3.6L15 3l-.6 3.8L18 8l-3 2 3 2-3.6 1.2L15 17l-3.4-2.6L10 18l-1.6-3.6L5 17l.6-3.8L2 12l3-2-3-2 3.6-1.2L5 3l3.4 2.6L10 2z" fill="currentColor"/></svg>
					<?php esc_html_e( 'Khuyến mãi', 'sportkit' ); ?>
				</p>
				<ul class="sk-product__promo-list">
					<?php foreach ( $promotions as $promo ) : ?>
						<li><?php echo esc_html( $promo ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $benefits ) || $printing ) : ?>
			<ul class="sk-product__benefits">
				<?php
				$sk_check_icon = '<svg width="14" height="14" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10.5l4 4 8-9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
				foreach ( $benefits as $benefit ) :
					?>
					<li><?php echo $sk_check_icon; // phpcs:ignore ?> <?php echo esc_html( $benefit ); ?></li>
				<?php endforeach; ?>
				<?php if ( $printing ) : ?>
					<li><?php echo $sk_check_icon; // phpcs:ignore ?> <?php esc_html_e( 'Hỗ trợ in tên + số theo yêu cầu', 'sportkit' ); ?></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/product/product-cta' ); ?>

		<?php woocommerce_template_single_excerpt(); ?>

		<div class="sk-product__order-form">
			<p class="sk-product__order-label"><?php esc_html_e( 'Hoặc chọn nhanh & đặt qua giỏ hàng', 'sportkit' ); ?></p>
			<?php woocommerce_template_single_add_to_cart(); ?>
		</div>

		<?php woocommerce_template_single_meta(); ?>
	</div>
</div>

<script>
(window.sportkitEventQueue = window.sportkitEventQueue || []).push( [
	'view_product',
	<?php
	echo wp_json_encode(
		array(
			'product_id' => $product->get_id(),
			'name'       => $product->get_name(),
			'price'      => $product->get_price(),
		)
	);
	?>
] );
</script>

<?php
/**
 * Fires, in order: product data tabs (description/specs/size guide),
 * then related products. Upsells are unhooked in inc/hooks.php —
 * recommendation logic is out of scope for Phase 1.
 */
do_action( 'woocommerce_after_single_product_summary' );
?>
