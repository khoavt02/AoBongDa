<?php
/**
 * Site header: logo, primary nav, search, contact shortcuts, mobile menu.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sk_contact = sportkit_get_contact_info();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<link rel="profile" href="https://gmpg.org/xfn/11" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sk-skip-link" href="#sk-main"><?php esc_html_e( 'Bỏ qua để xem nội dung chính', 'sportkit' ); ?></a>

<header class="sk-header" id="sk-header">
	<div class="sk-container sk-header__bar">
		<button class="sk-header__burger" type="button" aria-expanded="false" aria-controls="sk-mobile-nav" data-sk-nav-toggle>
			<span class="sk-visually-hidden"><?php esc_html_e( 'Mở menu', 'sportkit' ); ?></span>
			<span class="sk-header__burger-line"></span>
			<span class="sk-header__burger-line"></span>
			<span class="sk-header__burger-line"></span>
		</button>

		<?php get_template_part( 'template-parts/header/site-branding' ); ?>

		<nav class="sk-nav sk-nav--desktop" aria-label="<?php esc_attr_e( 'Menu chính', 'sportkit' ); ?>">
			<?php get_template_part( 'template-parts/header/primary-menu' ); ?>
		</nav>

		<div class="sk-header__actions">
			<button class="sk-header__icon-btn" type="button" aria-expanded="false" aria-controls="sk-search-panel" data-sk-search-toggle>
				<span class="sk-visually-hidden"><?php esc_html_e( 'Tìm kiếm', 'sportkit' ); ?></span>
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.5" cy="8.5" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M13.3 13.3L18 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
			</button>

			<a class="sk-header__icon-btn sk-header__icon-btn--cart" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>">
				<span class="sk-visually-hidden"><?php esc_html_e( 'Giỏ hàng', 'sportkit' ); ?></span>
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 3h1.6l1.2 10.2A1.5 1.5 0 007.3 14.6h7.4a1.5 1.5 0 001.5-1.3l1-6.6H5.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="8" cy="17.5" r="1.1" fill="currentColor"/><circle cx="14" cy="17.5" r="1.1" fill="currentColor"/></svg>
			</a>

			<a class="sk-header__icon-btn sk-header__icon-btn--social" href="<?php echo esc_url( $sk_contact['facebook_url'] ); ?>" target="_blank" rel="noopener">
				<span class="sk-visually-hidden">Facebook</span>
				<svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13 3h-2a4 4 0 00-4 4v2H5v3h2v6h3v-6h2.2l.8-3H10V7a1 1 0 011-1h2z"/></svg>
			</a>
			<a class="sk-header__icon-btn sk-header__icon-btn--social" href="<?php echo esc_url( $sk_contact['zalo_url'] ); ?>" target="_blank" rel="noopener">
				<span class="sk-visually-hidden">Zalo</span>
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="2" y="2" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.5"/><text x="10" y="13.5" font-size="7" font-weight="700" text-anchor="middle" fill="currentColor">Z</text></svg>
			</a>

			<a class="sk-btn sk-btn--primary sk-header__cta" href="<?php echo esc_url( $sk_contact['messenger_url'] ); ?>" target="_blank" rel="noopener" data-sportkit-cta="consult" data-source="header">
				<?php echo esc_html( $sk_contact['primary_cta_text'] ); ?>
			</a>
		</div>
	</div>

	<div class="sk-search-panel" id="sk-search-panel" hidden>
		<form class="sk-container sk-search-panel__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" class="sk-field" name="s" placeholder="<?php esc_attr_e( 'Tìm áo bóng đá, áo team, phụ kiện…', 'sportkit' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
			<button type="submit" class="sk-btn sk-btn--dark"><?php esc_html_e( 'Tìm', 'sportkit' ); ?></button>
		</form>
	</div>
</header>

<nav class="sk-mobile-nav" id="sk-mobile-nav" aria-label="<?php esc_attr_e( 'Menu di động', 'sportkit' ); ?>" hidden>
	<?php get_template_part( 'template-parts/header/primary-menu' ); ?>
	<div class="sk-mobile-nav__contact">
		<a class="sk-btn sk-btn--outline sk-btn--block" href="tel:<?php echo esc_attr( $sk_contact['hotline_tel'] ); ?>">
			<?php echo esc_html( $sk_contact['hotline_display'] ); ?>
		</a>
	</div>
</nav>

<main id="sk-main">
