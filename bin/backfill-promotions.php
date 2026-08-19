<?php
/**
 * One-off: applies promotions + extended descriptions to products
 * already created by seed-products.php, without re-running the full
 * (slow — image generation + variation creation) seed. Safe to re-run:
 * the description extension only appends once (checked via a marker
 * string), and promotions are always recomputed fresh from current
 * price/type/printing data.
 *
 * Run via: docker compose run --rm wpcli eval-file sportkit-bin/backfill-promotions.php
 */

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce must be active.' );
}

function sportkit_backfill_promotions_for( $product ) {
	$promos = array();

	if ( $product->is_on_sale() ) {
		$regular = (float) ( $product->is_type( 'variable' ) ? $product->get_variation_regular_price( 'min', true ) : $product->get_regular_price() );
		$sale    = (float) $product->get_price();
		if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
			$percent  = (int) round( ( 1 - $sale / $regular ) * 100 );
			$promos[] = sprintf( 'Giảm %d%% khi đặt trong tháng này', $percent );
		}
	}

	if ( '1' === get_post_meta( $product->get_id(), '_sportkit_printing_available', true ) ) {
		$promos[] = 'Miễn phí in tên + số cho đơn từ 5 sản phẩm';
	}

	if ( $product->is_type( 'variable' ) ) {
		$promos[] = 'Đổi size miễn phí trong 7 ngày nếu không vừa';
	}

	$promos[] = 'Freeship nội thành cho đơn từ 500.000đ';

	return array_slice( $promos, 0, 3 );
}

$marker = 'Chính sách đổi trả:';

$ids = get_posts(
	array(
		'post_type'      => 'product',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'meta_key'       => '_sportkit_seed',
		'fields'         => 'ids',
	)
);

$updated = 0;

foreach ( $ids as $product_id ) {
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		continue;
	}

	update_post_meta( $product_id, '_sportkit_promotions', implode( "\n", sportkit_backfill_promotions_for( $product ) ) );

	$desc = $product->get_description();
	if ( false === strpos( $desc, $marker ) ) {
		$desc .= "\n\n" .
			'Hướng dẫn chọn size: Nếu bạn phân vân giữa hai size liền kề, nên chọn size lớn hơn để thoải mái khi vận động mạnh. Xem bảng thông số chi tiết ở tab "Hướng dẫn chọn size" bên dưới, hoặc để lại số đo để được tư vấn size phù hợp.' . "\n\n" .
			$marker . ' Hỗ trợ đổi size miễn phí trong vòng 7 ngày kể từ ngày nhận hàng, áp dụng cho sản phẩm còn nguyên tem mác và chưa qua sử dụng. Liên hệ hotline hoặc Zalo để được hỗ trợ đổi trả nhanh nhất.';
		$product->set_description( $desc );
		$product->save();
	}

	$updated++;
}

WP_CLI::success( "Backfilled promotions + extended description on {$updated} product(s)." );
