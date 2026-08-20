<?php
/**
 * Preview-only testimonial data for the "Khách hàng nói gì?" section
 * (see template-parts/sections/social-proof.php) — requested for local
 * design review. Not real customer quotes. Delete this file (and its
 * require line in functions.php) before launch; the section already
 * hides itself automatically if this filter returns nothing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sportkit_dev_social_proof_items( $items ) {
	if ( ! empty( $items ) ) {
		return $items;
	}

	return array(
		array(
			'quote'  => 'Đặt 22 áo cho đội công ty, SportKit tư vấn size rất kỹ nên không ai phải đổi lại. Áo mặc đá banh mát, form đẹp.',
			'author' => 'Anh Minh — Đội bóng FPT Software',
		),
		array(
			'quote'  => 'Vải Polyester lạnh thấm hút tốt thật, đá 90 phút vẫn không dính rít. In tên số sắc nét, giao đúng hẹn.',
			'author' => 'Chị Hồng Nhung — CLB bóng đá nữ Thanh Xuân',
		),
		array(
			'quote'  => 'Lần đầu đặt áo online mà hồi hộp, nhưng nhắn Zalo được tư vấn nhiệt tình, áo về đúng như hình, sẽ ủng hộ tiếp.',
			'author' => 'Bạn Quốc Huy — sinh viên Đại học Bách Khoa',
		),
	);
}
add_filter( 'sportkit_social_proof_items', 'sportkit_dev_social_proof_items' );
