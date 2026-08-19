<?php
/**
 * Pulls real WooCommerce product categories rather than a hardcoded
 * list, so this section always reflects what's actually in the catalog.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! taxonomy_exists( 'product_cat' ) ) {
	return;
}

$terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
		'exclude'    => array( get_option( 'default_product_cat', 0 ) ),
		'number'     => 12,
	)
);

if ( empty( $terms ) || is_wp_error( $terms ) ) {
	return;
}

/**
 * Sport-specific fallback art per category slug — used until an admin
 * sets a real category image (Products → Categories → Thumbnail), so
 * the grid reads as "football / basketball / volleyball…" rather than
 * one generic icon repeated for every card.
 */
$sportkit_category_art = array(
	'ao-bong-da'          => 'football.svg',
	'ao-bong-da-thiet-ke' => 'jersey-design.svg',
	'ao-team'             => 'team.svg',
	'ao-bong-chuyen'      => 'volleyball.svg',
	'ao-bong-ro'          => 'basketball.svg',
	'ao-cau-long'         => 'badminton.svg',
	'ao-pickerball'       => 'pickleball.svg',
	'phu-kien'            => 'accessory.svg',
);
?>
<section class="sk-section sk-categories">
	<div class="sk-container">
		<div class="sk-section-head">
			<h2 class="sk-section-head__title"><?php esc_html_e( 'Danh mục sản phẩm', 'sportkit' ); ?></h2>
		</div>
		<div class="sk-grid sk-categories__grid">
			<?php foreach ( $terms as $term ) : ?>
				<?php
				$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
				if ( $thumbnail_id ) {
					$image = sportkit_attachment_image( $thumbnail_id, 'sportkit-category', 'lazy', '', $term->name );
				} else {
					$art   = $sportkit_category_art[ $term->slug ] ?? 'jersey-design.svg';
					$image = '<img src="' . esc_url( SPORTKIT_THEME_URI . '/assets/images/categories/' . $art ) . '" alt="" loading="lazy" />';
				}
				?>
				<a class="sk-card sk-category-card" href="<?php echo esc_url( home_url( '/' . $term->slug . '/' ) ); ?>">
					<div class="sk-category-card__media"><?php echo $image; // phpcs:ignore ?></div>
					<div class="sk-category-card__body">
						<h3 class="sk-category-card__title"><?php echo esc_html( $term->name ); ?></h3>
						<?php if ( $term->description ) : ?>
							<p class="sk-category-card__desc"><?php echo esc_html( sportkit_excerpt( $term->description, 12 ) ); ?></p>
						<?php endif; ?>
						<span class="sk-category-card__cta"><?php esc_html_e( 'Xem sản phẩm →', 'sportkit' ); ?></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
