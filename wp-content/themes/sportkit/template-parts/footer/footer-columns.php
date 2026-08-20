<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact = sportkit_get_contact_info();
?>
<div class="sk-footer__grid">
	<div class="sk-footer__col sk-footer__col--brand">
		<a class="sk-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
				<span class="sk-brand__text sk-brand__text--light"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>
		<p class="sk-footer__tagline"><?php esc_html_e( 'Áo thể thao thể hiện chất riêng — thiết kế theo đội, mặc theo chất riêng.', 'sportkit' ); ?></p>
	</div>

	<div class="sk-footer__col">
		<h3 class="sk-footer__heading"><?php esc_html_e( 'Sản phẩm', 'sportkit' ); ?></h3>
		<ul>
			<li><a href="<?php echo esc_url( home_url( '/ao-bong-da/' ) ); ?>"><?php esc_html_e( 'Áo bóng đá', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/ao-bong-da-thiet-ke/' ) ); ?>"><?php esc_html_e( 'Áo bóng đá thiết kế', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/ao-team/' ) ); ?>"><?php esc_html_e( 'Áo team', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/ao-pickerball/' ) ); ?>"><?php esc_html_e( 'Áo pickerball', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/san-pham/' ) ); ?>"><?php esc_html_e( 'Tất cả sản phẩm', 'sportkit' ); ?></a></li>
		</ul>
	</div>

	<div class="sk-footer__col">
		<h3 class="sk-footer__heading"><?php esc_html_e( 'Hỗ trợ', 'sportkit' ); ?></h3>
		<ul>
			<li><a href="<?php echo esc_url( home_url( '/chinh-sach-doi-tra/' ) ); ?>"><?php esc_html_e( 'Chính sách đổi trả', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/chinh-sach-giao-hang/' ) ); ?>"><?php esc_html_e( 'Chính sách giao hàng', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/chinh-sach-bao-mat/' ) ); ?>"><?php esc_html_e( 'Chính sách bảo mật', 'sportkit' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>"><?php esc_html_e( 'Liên hệ', 'sportkit' ); ?></a></li>
		</ul>
	</div>

	<div class="sk-footer__col">
		<h3 class="sk-footer__heading"><?php esc_html_e( 'Kết nối', 'sportkit' ); ?></h3>
		<ul class="sk-footer__contact">
			<li><a href="tel:<?php echo esc_attr( $contact['hotline_tel'] ); ?>"><?php echo esc_html( $contact['hotline_display'] ); ?></a></li>
			<li><a href="<?php echo esc_url( $contact['facebook_url'] ); ?>" target="_blank" rel="noopener">Facebook</a></li>
			<li><a href="<?php echo esc_url( $contact['zalo_url'] ); ?>" target="_blank" rel="noopener">Zalo</a></li>
			<li><?php echo esc_html( $contact['address'] ); ?></li>
		</ul>
	</div>
</div>
