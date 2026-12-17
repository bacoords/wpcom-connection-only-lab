<?php
/**
 * Plugin Name: WordPress.com Connection Lab
 * Description: Connects a test site to WordPress.com without full Jetpack, WooCommerce, or an MCP server.
 * Version: 0.3.0
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 */

namespace BC\ConnectionLab;

use Automattic\Jetpack\Config;
use Automattic\Jetpack\Connection\Rest_Authentication;

defined( 'ABSPATH' ) || exit;

const SLUG = 'wpcom-connection-only-lab';

require_once __DIR__ . '/vendor/autoload_packages.php';

// Mirror the early signed REST authentication setup in WooCommerce.
Rest_Authentication::init();

add_action( 'plugins_loaded', static function () {
	( new Config() )->ensure( 'connection', array( 'slug' => SLUG, 'name' => 'WordPress.com Connection Lab' ) );
}, 1 );
