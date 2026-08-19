<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = array(
	array(
		'text' => __( 'Chất liệu thể thao cao cấp', 'sportkit' ),
		'icon' => '<path d="M7 3h6l1 3-2 1v9H8V7L6 6z"/>',
	),
	array(
		'text' => __( 'In tên số theo yêu cầu', 'sportkit' ),
		'icon' => '<rect x="3" y="7" width="14" height="6" rx="1"/><path d="M6 10h1M9 10h1M12 10h1"/>',
	),
	array(
		'text' => __( 'Nhận đơn số lượng nhỏ', 'sportkit' ),
		'icon' => '<path d="M10 3l6 3v8l-6 3-6-3V6z"/><path d="M4 6l6 3 6-3M10 9v8"/>',
	),
	array(
		'text' => __( 'Tư vấn size miễn phí', 'sportkit' ),
		'icon' => '<path d="M4 12h12M4 12V8M8 12V6M12 12V8M16 12V6"/>',
	),
	array(
		'text' => __( 'Hỗ trợ nhanh qua Messenger/Zalo', 'sportkit' ),
		'icon' => '<path d="M10 3C5.6 3 2 6 2 9.6c0 1.9.9 3.6 2.4 4.8L4 17l3-1.6c.9.3 1.9.4 3 .4 4.4 0 8-3 8-6.6S14.4 3 10 3z"/>',
	),
);
?>
<section class="sk-trust" aria-label="<?php esc_attr_e( 'Lý do chọn SportKit', 'sportkit' ); ?>">
	<ul class="sk-container sk-trust__list">
		<?php foreach ( $items as $item ) : ?>
			<li class="sk-trust__item">
				<svg class="sk-trust__icon" width="26" height="26" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $item['icon']; // phpcs:ignore ?></svg>
				<span><?php echo esc_html( $item['text'] ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
