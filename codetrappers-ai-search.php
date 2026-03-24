<?php
/**
 * Plugin Name: Codetrappers AI Search
 * Description: Starter AI search plugin with semantic-search oriented indexing hooks.
 * Version: 0.1.0
 * Author: Codetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: codetrappers-ai-search
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_AI_SEARCH_VERSION', '0.1.0' );
define( 'COETRAPPERS_AI_SEARCH_FILE', __FILE__ );
define( 'COETRAPPERS_AI_SEARCH_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_AI_SEARCH_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_AI_SEARCH_PATH . 'includes/class-codetrappers-ai-search.php';

function codetrappers_ai_search_bootstrap() {
	$plugin = new \Codetrappers\CodetrappersAiSearch\CodetrappersAiSearchPlugin();
	$plugin->boot();
}

codetrappers_ai_search_bootstrap();
