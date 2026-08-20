<?php
/**
 * SportKit theme bootstrap.
 *
 * This file only wires up modules — no business logic lives here.
 * Business logic (leads, inquiries, design requests) belongs in the
 * sportkit-core plugin, never in the theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPORTKIT_THEME_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'SPORTKIT_THEME_DIR', get_template_directory() );
define( 'SPORTKIT_THEME_URI', get_template_directory_uri() );

$sportkit_modules = array(
	'inc/helpers.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/hooks.php',
	'inc/seo.php',
	'inc/performance.php',
	'inc/security.php',
	'inc/tracking.php',
	'inc/dev-social-proof.php',
	'inc/dev-reviews.php',
);

foreach ( $sportkit_modules as $sportkit_module ) {
	require_once SPORTKIT_THEME_DIR . '/' . $sportkit_module;
}
unset( $sportkit_modules, $sportkit_module );
