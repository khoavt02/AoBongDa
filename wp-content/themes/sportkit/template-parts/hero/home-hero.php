<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/san-pham/' );
$team_url = home_url( '/ao-team/' );
$contact  = sportkit_get_contact_info();
?>
<section class="sk-hero">
	<div class="sk-hero__media">
		<img
			src="<?php echo esc_url( sportkit_get_hero_image_url() ); ?>"
			alt="<?php esc_attr_e( 'Áo bóng đá SportKit', 'sportkit' ); ?>"
			width="1408" height="768"
			fetchpriority="high"
			loading="eager"
		/>
	</div>
	<div class="sk-container sk-hero__overlay">
		<div class="sk-hero__content">
			<h1 class="sk-hero__title">
				<?php esc_html_e( 'Áo thể thao', 'sportkit' ); ?><br />
				<?php esc_html_e( 'thể hiện chất riêng', 'sportkit' ); ?>
			</h1>
			<p class="sk-hero__subtitle">
				<?php esc_html_e( 'Thiết kế đẹp · Chất liệu thoáng mát · In tên số theo yêu cầu', 'sportkit' ); ?>
			</p>
			<div class="sk-hero__actions">
				<a class="sk-btn sk-btn--primary sk-btn--lg" href="<?php echo esc_url( $shop_url ); ?>">
					<?php esc_html_e( 'Xem sản phẩm', 'sportkit' ); ?>
				</a>
				<a class="sk-btn sk-btn--outline-light" href="<?php echo esc_url( $team_url ); ?>" data-sportkit-cta="design_team">
					<?php echo esc_html( $contact['secondary_cta_text'] ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
