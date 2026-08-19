<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$team_url = home_url( '/ao-team/' );
$contact  = sportkit_get_contact_info();
?>
<section class="sk-team-cta">
	<div class="sk-container sk-team-cta__inner">
		<h2 class="sk-team-cta__title"><?php esc_html_e( 'Đội bạn đã có áo chưa?', 'sportkit' ); ?></h2>
		<p class="sk-team-cta__subtitle">
			<?php esc_html_e( 'Thiết kế riêng theo màu sắc, logo, tên và số áo của đội.', 'sportkit' ); ?>
		</p>
		<div class="sk-team-cta__actions">
			<a class="sk-btn sk-btn--primary sk-btn--lg" href="<?php echo esc_url( $team_url ); ?>" data-sportkit-cta="design_team">
				<?php echo esc_html( $contact['secondary_cta_text'] ); ?>
			</a>
			<a class="sk-btn sk-btn--outline-light sk-btn--lg" href="<?php echo esc_url( $contact['messenger_url'] ); ?>" target="_blank" rel="noopener" data-sportkit-cta="consult" data-source="team_cta">
				<?php esc_html_e( 'Nhắn tin tư vấn', 'sportkit' ); ?>
			</a>
		</div>
	</div>
</section>
