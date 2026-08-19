# SportKit — Phase 3

Custom WordPress + WooCommerce sportswear storefront. Custom theme (`sportkit`) + custom plugin (`sportkit-core`), no page builder, no Elementor/Divi/WPBakery.

Phase 1 shipped the storefront (homepage, catalog, category landing pages, blog). Phase 2 added the consultation-led conversion layer (leads, UTM attribution, contact settings, admin dashboard). Phase 3 is a visual design pass — a real display typeface, a full-bleed hero, bento-grid categories, and richer trust/testimonial/CTA sections — plus the remaining technical roadmap items: Product/Breadcrumb schema, config-only Meta Pixel/GA4/TikTok, and an image alt-text pass. **Still no** payment, shipping integration, customer accounts, or CRM — see "Known issues / next phase" below.

### Where things live (Phase 3 additions)

- **Display typeface**: Oswald 700, self-hosted (`assets/fonts/oswald-700-{vietnamese,latin}.woff2`, ~16KB total, preloaded). `--sk-font-display` in `assets/css/core.css` — body text stays on the system font stack.
- **Analytics**: `inc/tracking.php` — outputs Meta Pixel / GA4 / TikTok Pixel base snippets only when their ID is set in SportKit → Settings (all empty by default, so nothing loads until configured). Bridges the existing `sportkit:track` event bus to each platform's tracking call once active.
- **Structured data**: Product JSON-LD is generated explicitly in `woocommerce/content-single-product.php` (`WC()->structured_data->generate_product_data()`) since the theme bypasses the WooCommerce hook that normally triggers it. Breadcrumb schema/links are rewritten to the clean category URLs via a `woocommerce_get_breadcrumb` filter in `inc/hooks.php`.

### Where things live (Phase 2 additions)

- **Leads**: custom table `wp_sportkit_leads` — `wp-content/plugins/sportkit-core/includes/leads.php` (schema + CRUD), `includes/ajax.php` (public submit endpoint), `includes/admin/` (list table + detail screen).
- **Contact/CTA settings**: `includes/settings.php` (Settings API, option `sportkit_settings`) — edit at SportKit → Settings in wp-admin. Theme reads it via `sportkit_get_contact_info()`.
- **Consultation modal**: `wp-content/themes/sportkit/template-parts/forms/consultation-modal.php`, rendered once in `footer.php`. Opens on any `data-sportkit-cta="consult"` click (see `assets/js/main.js`).
- **UTM/attribution**: captured client-side into a first-touch, 30-day cookie (`assets/js/main.js`), read server-side by the AJAX handler when a lead is created.
- **Events**: `window.sportkitTrack(name, data)` in `assets/js/main.js` — fires `view_product`, `click_consultation`, `click_messenger`, `click_zalo`, `click_phone`, `submit_consultation`, `click_design_team`. Listen for the `sportkit:track` DOM event to wire up Meta Pixel/GA4 later.
- **Collections**: `product_collection` taxonomy (`includes/taxonomies.php`) — tag-style, assignable per product, independent of Product Category.

## Requirements

- Docker + Docker Compose

Nothing else needs to be installed locally — WordPress, MySQL, and WP-CLI all run in containers. Only the theme (`wp-content/themes/sportkit`) and plugin (`wp-content/plugins/sportkit-core`) source live in this repo; WordPress core and default wp-content live in a Docker-managed volume so the repo only tracks custom code.

## How to run

```bash
cp .env.example .env
docker compose up -d db wordpress
```

Site: http://localhost:8080 (or `${WP_PORT}` from `.env`). First run installs WordPress; if you're starting from scratch, run through the setup once with WP-CLI instead of the browser installer:

```bash
docker compose run --rm wpcli core install \
  --url="http://localhost:8080" \
  --title="SportKit" \
  --admin_user="admin" \
  --admin_password="<choose one>" \
  --admin_email="you@example.com"

docker compose run --rm wpcli plugin install woocommerce --activate
docker compose run --rm wpcli theme activate sportkit
docker compose run --rm wpcli plugin activate sportkit-core
docker compose run --rm wpcli wc tool run install_pages --user=1
docker compose run --rm wpcli rewrite structure '/%postname%/' --hard
```

Then in wp-admin (Settings → General / WooCommerce → Settings → General): set the site language/timezone and currency to VND (this repo's dev instance already has this configured — see "Known issues" if starting fresh).

Optional dev tools:

```bash
docker compose --profile tools up -d phpmyadmin   # http://localhost:8081
```

## How to add products

Standard WooCommerce: wp-admin → Products → Add New. Two SportKit-specific things live in the "SportKit — Thông tin bổ sung" metabox on the product editor:

- **Lợi ích sản phẩm** — one benefit per line, shown as a checklist next to the price (✓ Chất liệu thoáng mát…).
- **Hỗ trợ in tên + số** — checkbox; adds a benefit line automatically.

Global attributes (Size/Màu sắc/Môn thể thao/Chất liệu/Mùa giải/Giới tính) already exist under Products → Attributes — use them for variable products (Size/Color as variation attributes) or as plain descriptive attributes (Material/Sport/Season/Gender).

For bulk dev/test data, `bin/seed-products.php` creates 7 categories and 10 realistic products (mix of simple/variable, on-sale/regular). It's idempotent — re-running deletes anything it created before (tagged `_sportkit_seed`) and recreates it:

```bash
docker compose run --rm wpcli eval-file sportkit-bin/seed-products.php
```

### Adding a new top-level category with a clean URL

WooCommerce's product-category archive can't live at the site root (its permalink settings always fall back to a `/product-category/` base). To get a clean URL like `/ao-bong-da/` for a category:

1. Create the `product_cat` term as usual (Products → Categories).
2. Create a Page whose **slug matches the category's slug exactly**.
3. In Page Attributes, set the template to **"SportKit — Category Landing"**.

The native `/product-category/{slug}/` URL still exists underneath and 301-redirects to the clean one (see `sportkit_redirect_native_category_url()` in `inc/hooks.php`), so there's exactly one canonical, indexable URL per category.

## How to change homepage content

`front-page.php` lists the sections in order (hero → trust bar → categories → best sellers → team CTA → social proof → blog). Each section is its own file under `template-parts/`:

| Section | File | Content source |
|---|---|---|
| Hero headline/CTA | `template-parts/hero/home-hero.php` | Hardcoded copy (edit directly) |
| Trust bar | `template-parts/sections/trust-bar.php` | `$items` array in the file |
| Categories | `template-parts/sections/category-grid.php` | Live WooCommerce categories (no edit needed — add/edit categories in wp-admin) |
| Best sellers | `template-parts/sections/best-sellers.php` | Live WooCommerce query (`orderby=popularity`) |
| Team CTA | `template-parts/sections/team-cta.php` | Hardcoded copy + links |
| Social proof | `template-parts/sections/social-proof.php` | Empty by default (no fake reviews) — hook `sportkit_social_proof_items` to add real testimonials |
| Blog preview | `template-parts/sections/blog-preview.php` | Latest 6 published posts |

Contact links (hotline/Messenger/Zalo/Facebook/address) used across the header, footer, floating bar and product CTA all come from one place: `sportkit_get_contact_info()` in `inc/helpers.php`. Edit the defaults there (Phase 3 moves this to an admin Settings screen).

Design tokens (colors, type scale, spacing, radius, shadows, breakpoints) are CSS variables in `assets/css/core.css`, mirrored as a matching palette in `theme.json` for the block editor.

## Known issues / limitations

- **No Lead capture yet.** "Nhận tư vấn ngay" and the floating Messenger button link straight to the configured Messenger URL — real and functional, but there's no on-site form, no database record, no admin lead list. That's Phase 3 by design (see brief).
- **No UTM/Pixel/GA4/TikTok tracking.** Nothing is captured or sent yet.
- **Social proof section is empty on a fresh install** until real testimonials are added via the `sportkit_social_proof_items` filter — intentional, per "no fake reviews."
- **Currency/locale must be set once per environment.** A fresh WordPress+WooCommerce install defaults to USD/US locale; this repo's dev instance has already been switched to VND (`,`/`.` separators, 0 decimals) and `VN` as the base country. If you provision a new environment from scratch, run the currency `wp option update` commands shown in `docker-compose.yml`'s companion setup notes (or set them in WooCommerce → Settings → General) — otherwise prices render in `$` instead of `₫`.
- **WooCommerce's Privacy Policy and Refund/Returns pages install as drafts.** Publish them (`wp post update <id> --post_status=publish`) after `wc tool run install_pages`.
- **No automated visual/Lighthouse testing was run.** This environment is CLI/Docker-only with no browser automation available; all verification here is HTML-response inspection (HTTP status, absence of PHP warnings/notices, correct markup/CSS enqueue) plus manual code review against the CSS breakpoints. A manual pass in an actual browser (mobile emulation + Lighthouse) is recommended before calling Phase 1 launch-ready.
- **Related products may be empty** on some dev products — WooCommerce's related-products query needs enough shared categories/tags across the (small) 10-product dev catalog; this will naturally improve with a real catalog.

## Recommended next phase

Phase 3 per the roadmap: `sportkit-core`'s Lead system (custom `wp_sportkit_leads` table), the Quick Inquiry modal (the `data-sportkit-cta="consult"` attribute already on every CTA is the intended JS hook point), UTM/fbclid/gclid/ttclid attribution capture, and the admin Leads/Design Requests screens under the existing "SportKit" admin menu.

## Backup

Two things to back up: the `db_data` and `wp_data` Docker volumes (or a `wp db export` + a copy of `wp-content/uploads` if you want files instead of the whole volume), and this repo (theme + plugin + `bin/` + compose files) — the latter is the only place custom code lives.
