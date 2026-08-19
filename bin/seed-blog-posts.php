<?php
/**
 * Seeds 3 genuine editorial blog posts (sizing guide, care guide,
 * brand mission) so /blog and the "Blog" nav item aren't pointing at
 * an empty page. Unlike testimonials, this is first-party content
 * written by the shop itself — not a fabricated claim from a third
 * party — so it doesn't carry the same "fake social proof" concern.
 * Safe to re-run: tagged with `_sportkit_seed` and cleared first.
 *
 * Run via: docker compose run --rm wpcli eval-file sportkit-bin/seed-blog-posts.php
 */

$previous = get_posts(
	array(
		'post_type'      => 'post',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'meta_key'       => '_sportkit_seed',
		'fields'         => 'ids',
	)
);
foreach ( $previous as $post_id ) {
	wp_delete_post( $post_id, true );
}

$posts = array(
	array(
		'title'   => 'Cách chọn size áo đấu chuẩn không cần đo ni',
		'content' => "<p>Chọn sai size là lý do phổ biến nhất khiến một chiếc áo đấu đẹp trở nên không thoải mái khi mặc. Dưới đây là cách chọn size nhanh, không cần đo ni chi tiết.</p>\n\n<h2>1. Dựa vào áo đang mặc vừa</h2>\n<p>Cách đơn giản nhất: lấy một chiếc áo thể thao (hoặc áo phông ôm vừa) bạn đang mặc, đo chiều ngang ngực (nách sang nách) và chiều dài từ vai xuống gấu áo, rồi so với bảng thông số size ở tab \"Hướng dẫn chọn size\" trên từng trang sản phẩm.</p>\n\n<h2>2. Phân vân giữa hai size — chọn size lớn hơn</h2>\n<p>Áo đấu thường có form ôm hơn áo thường để giảm cản gió khi vận động. Nếu bạn phân vân giữa M và L, nên chọn L để thoải mái khi xoay người, giơ tay ăn mừng hoặc mặc thêm lớp áo lót bên trong vào mùa lạnh.</p>\n\n<h2>3. Đặt đồng phục cho cả team? Thu thập số đo trước</h2>\n<p>Với đơn hàng từ 10 áo trở lên, nên gửi trước danh sách size từng người (S/M/L/XL) kèm tên/số in để quá trình sản xuất và in ấn diễn ra nhanh, tránh nhầm lẫn khi giao hàng.</p>\n\n<p>Nếu vẫn chưa chắc chắn, cứ để lại số đo qua nút \"Nhận tư vấn ngay\" ở bất kỳ trang sản phẩm nào — nhân viên SportKit sẽ tư vấn size phù hợp trước khi bạn đặt hàng.</p>",
	),
	array(
		'title'   => 'Hướng dẫn bảo quản áo thể thao bền màu, lâu mới',
		'content' => "<p>Áo thể thao thường xuyên tiếp xúc mồ hôi và giặt nhiều hơn áo thường, nên cách giặt và bảo quản ảnh hưởng rất lớn đến độ bền màu và form áo. Một vài lưu ý đơn giản:</p>\n\n<h2>Giặt nước lạnh hoặc nước ấm nhẹ</h2>\n<p>Nước quá nóng làm sợi vải Polyester/vải lưới giãn và bạc màu nhanh hơn. Nên giặt ở nhiệt độ thường hoặc nước ấm dưới 30°C.</p>\n\n<h2>Lật mặt trong ra ngoài trước khi giặt</h2>\n<p>Với áo có in tên/số hoặc họa tiết, luôn lật mặt trong ra ngoài trước khi giặt (đặc biệt nếu giặt máy) để giảm ma sát trực tiếp lên lớp in, giúp hình in không bị nứt/bong sớm.</p>\n\n<h2>Không dùng thuốc tẩy, hạn chế vắt mạnh</h2>\n<p>Thuốc tẩy làm hỏng cả màu vải và lớp in. Nếu giặt máy, chọn chế độ vắt nhẹ hoặc vắt tay nhẹ nhàng, tránh vò xoắn mạnh làm giãn cổ áo và tay áo.</p>\n\n<h2>Phơi trong bóng râm, tránh nắng gắt trực tiếp</h2>\n<p>Phơi nơi thoáng gió nhưng tránh nắng gắt kéo dài — tia UV làm áo bạc màu nhanh hơn, đặc biệt với các màu đậm như đỏ, xanh navy.</p>\n\n<p>Bảo quản đúng cách, một chiếc áo đấu chất lượng có thể giữ màu và form đẹp qua nhiều mùa giải.</p>",
	),
	array(
		'title'   => 'Câu chuyện thương hiệu SportKit',
		'content' => "<p>SportKit ra đời từ một quan sát đơn giản: rất nhiều team bóng đá, bóng chuyền, bóng rổ phong trào ở Việt Nam muốn có một bộ áo đấu riêng, mang bản sắc của team mình, nhưng lại ngần ngại vì nghĩ đặt áo riêng là chuyện phức tạp, chỉ dành cho các CLB chuyên nghiệp.</p>\n\n<p>Chúng tôi muốn thay đổi điều đó. SportKit tập trung vào mô hình tư vấn trực tiếp — mỗi đơn hàng, dù là một chiếc áo cá nhân hay đồng phục cho cả team 20 người, đều được một nhân viên tư vấn cụ thể về size, chất liệu, màu sắc và cách in tên số, trước khi khách hàng đặt hàng chính thức.</p>\n\n<h2>Điều chúng tôi tin</h2>\n<p>Một bộ trang phục thể thao không chỉ để mặc — nó là thứ gắn kết một team lại với nhau, là thứ các bạn sẽ chụp ảnh cùng nhau sau mỗi trận đấu. Vì vậy, SportKit ưu tiên chất liệu thoáng mát, form áo phù hợp vận động thật (không chỉ đẹp trên ảnh), và luôn hỗ trợ in tên/số theo yêu cầu riêng của từng người trong team.</p>\n\n<h2>Luôn có người thật để hỏi</h2>\n<p>Chúng tôi biết việc chọn size, chọn màu, hay tính chi phí cho cả team qua màn hình đôi khi khó hình dung. Vì vậy dù bạn nhắn tin qua Messenger, Zalo hay gọi điện trực tiếp, luôn có người thật ở đầu dây bên kia để tư vấn cụ thể cho nhu cầu của bạn.</p>",
	),
);

$created = 0;
foreach ( $posts as $data ) {
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'post',
			'post_title'   => $data['title'],
			'post_content' => $data['content'],
			'post_status'  => 'publish',
			'post_author'  => 1,
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_sportkit_seed', '1' );
		$created++;
		WP_CLI::log( "Created post: {$data['title']} (#{$post_id})" );
	}
}

WP_CLI::success( "Seeded {$created} blog post(s)." );
