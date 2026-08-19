<?php
/**
 * Primary + secondary CTA row for the product page. `data-sportkit-cta`
 * is the hook the consultation modal (assets/js/main.js) listens for —
 * clicking the primary button opens the on-page form instead of
 * navigating away; Messenger/Zalo/Gọi ngay stay as direct links.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

$contact    = sportkit_get_contact_info();
$is_team    = $product instanceof WC_Product && has_term( 'ao-team', 'product_cat', $product->get_id() );
$primary_label = $is_team ? $contact['secondary_cta_text'] : $contact['primary_cta_text'];
?>
<div class="sk-product-cta">
	<button
		type="button"
		class="sk-btn sk-btn--primary sk-btn--lg sk-btn--block sk-product-cta__primary"
		data-sportkit-cta="consult"
		data-source="product_page"
		<?php if ( $product instanceof WC_Product ) : ?>
			data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
			data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
		<?php endif; ?>
	>
		<svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5c-4.14 0-7.5 2.86-7.5 6.4 0 2 1.08 3.77 2.78 4.96-.1.86-.42 1.86-.96 2.7a.4.4 0 00.46.6c1.36-.4 2.53-1.02 3.33-1.53.6.1 1.23.16 1.89.16 4.14 0 7.5-2.87 7.5-6.4S14.14 2.5 10 2.5z" fill="currentColor"/><circle cx="6.8" cy="9" r=".9" fill="#fff"/><circle cx="10" cy="9" r=".9" fill="#fff"/><circle cx="13.2" cy="9" r=".9" fill="#fff"/></svg>
		<?php echo esc_html( $primary_label ); ?>
	</button>
	<div class="sk-product-cta__secondary">
		<a class="sk-btn sk-btn--messenger" href="<?php echo esc_url( $contact['messenger_url'] ); ?>" target="_blank" rel="noopener">
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2C5.6 2 2 5.3 2 9.4c0 2.3 1.1 4.3 2.9 5.7L4.6 18l2.9-1.6c.8.2 1.6.3 2.5.3 4.4 0 8-3.3 8-7.3S14.4 2 10 2z" fill="currentColor"/></svg>
			<?php esc_html_e( 'Messenger', 'sportkit' ); ?>
		</a>
		<a class="sk-btn sk-btn--zalo" href="<?php echo esc_url( $contact['zalo_url'] ); ?>" target="_blank" rel="noopener">
			<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="2" y="2" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.6"/><path d="M6.5 7h5.5l-5.5 6h5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
			<?php esc_html_e( 'Zalo', 'sportkit' ); ?>
		</a>
		<a class="sk-btn sk-btn--call" href="tel:<?php echo esc_attr( $contact['hotline_tel'] ); ?>">
			<svg width="15" height="15" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 3h3l1.5 4L6.7 8.6a10 10 0 005.7 5.7L14 12.5l4 1.5v3a1.5 1.5 0 01-1.6 1.5A15 15 0 013 5.6 1.5 1.5 0 014.5 4z" fill="currentColor"/></svg>
			<?php esc_html_e( 'Gọi ngay', 'sportkit' ); ?>
		</a>
	</div>
</div>
