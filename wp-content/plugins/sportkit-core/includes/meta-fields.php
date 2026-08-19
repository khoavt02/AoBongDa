<?php
/**
 * Product-level content that WooCommerce has no field for: the
 * checklist of benefits shown next to price, and whether a product
 * supports name/number printing (see #4 in the Phase 1 brief).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPORTKIT_CORE_META_BENEFITS', '_sportkit_benefits' );
define( 'SPORTKIT_CORE_META_PRINTING', '_sportkit_printing_available' );
define( 'SPORTKIT_CORE_META_PROMOTIONS', '_sportkit_promotions' );

function sportkit_core_register_product_metabox() {
	add_meta_box(
		'sportkit-product-details',
		__( 'SportKit — Thông tin bổ sung', 'sportkit-core' ),
		'sportkit_core_render_product_metabox',
		'product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'sportkit_core_register_product_metabox' );

function sportkit_core_render_product_metabox( $post ) {
	wp_nonce_field( 'sportkit_core_save_product_meta', 'sportkit_core_product_meta_nonce' );

	$benefits   = get_post_meta( $post->ID, SPORTKIT_CORE_META_BENEFITS, true );
	$printing   = get_post_meta( $post->ID, SPORTKIT_CORE_META_PRINTING, true );
	$promotions = get_post_meta( $post->ID, SPORTKIT_CORE_META_PROMOTIONS, true );
	?>
	<p>
		<label for="sportkit_benefits"><strong><?php esc_html_e( 'Lợi ích sản phẩm (mỗi dòng một ý, hiển thị cạnh giá)', 'sportkit-core' ); ?></strong></label><br />
		<textarea id="sportkit_benefits" name="sportkit_benefits" rows="4" style="width:100%;"><?php echo esc_textarea( $benefits ); ?></textarea>
	</p>
	<p>
		<label for="sportkit_promotions"><strong><?php esc_html_e( 'Khuyến mãi (mỗi dòng một khuyến mãi, hiển thị trong khung riêng cạnh giá)', 'sportkit-core' ); ?></strong></label><br />
		<textarea id="sportkit_promotions" name="sportkit_promotions" rows="3" style="width:100%;" placeholder="<?php esc_attr_e( "Giảm 10% khi đặt trong tháng này\nMiễn phí in tên + số cho đơn từ 5 sản phẩm", 'sportkit-core' ); ?>"><?php echo esc_textarea( $promotions ); ?></textarea>
	</p>
	<p>
		<label>
			<input type="checkbox" name="sportkit_printing_available" value="1" <?php checked( $printing, '1' ); ?> />
			<?php esc_html_e( 'Sản phẩm này hỗ trợ in tên + số theo yêu cầu', 'sportkit-core' ); ?>
		</label>
	</p>
	<?php
}

function sportkit_core_save_product_meta( $post_id ) {
	if ( ! isset( $_POST['sportkit_core_product_meta_nonce'] ) ||
		! wp_verify_nonce( $_POST['sportkit_core_product_meta_nonce'], 'sportkit_core_save_product_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_product', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sportkit_benefits'] ) ) {
		update_post_meta( $post_id, SPORTKIT_CORE_META_BENEFITS, sanitize_textarea_field( wp_unslash( $_POST['sportkit_benefits'] ) ) );
	}

	if ( isset( $_POST['sportkit_promotions'] ) ) {
		update_post_meta( $post_id, SPORTKIT_CORE_META_PROMOTIONS, sanitize_textarea_field( wp_unslash( $_POST['sportkit_promotions'] ) ) );
	}

	update_post_meta( $post_id, SPORTKIT_CORE_META_PRINTING, isset( $_POST['sportkit_printing_available'] ) ? '1' : '' );
}
add_action( 'save_post_product', 'sportkit_core_save_product_meta' );

/**
 * @return string[] Benefit lines, trimmed, empty lines removed.
 */
function sportkit_core_get_product_benefits( $product_id ) {
	$raw = get_post_meta( $product_id, SPORTKIT_CORE_META_BENEFITS, true );

	if ( ! $raw ) {
		return array();
	}

	$lines = array_map( 'trim', explode( "\n", $raw ) );

	return array_values( array_filter( $lines ) );
}

function sportkit_core_product_supports_printing( $product_id ) {
	return '1' === get_post_meta( $product_id, SPORTKIT_CORE_META_PRINTING, true );
}

/**
 * @return string[] Promotion lines, trimmed, empty lines removed.
 */
function sportkit_core_get_product_promotions( $product_id ) {
	$raw = get_post_meta( $product_id, SPORTKIT_CORE_META_PROMOTIONS, true );

	if ( ! $raw ) {
		return array();
	}

	$lines = array_map( 'trim', explode( "\n", $raw ) );

	return array_values( array_filter( $lines ) );
}
