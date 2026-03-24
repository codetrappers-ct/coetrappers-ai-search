<?php
/**
 * Plugin Name: Coetrappers AI Search
 * Description: Starter AI search plugin with semantic-search oriented indexing hooks.
 * Version: 0.1.0
 * Author: Coetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: coetrappers-ai-search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_AI_SEARCH_VERSION', '0.1.0' );
define( 'COETRAPPERS_AI_SEARCH_FILE', __FILE__ );
define( 'COETRAPPERS_AI_SEARCH_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_AI_SEARCH_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_AI_SEARCH_PATH . 'includes/class-coetrappers-ai-search.php';

function coetrappers_ai_search_bootstrap() {
	$plugin = new \Coetrappers\CoetrappersAiSearch\CoetrappersAiSearchPlugin();
	$plugin->boot();
}

coetrappers_ai_search_bootstrap();
