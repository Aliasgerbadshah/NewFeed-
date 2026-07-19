<?php
/**
 * Plugin Name: NewsPilot AI
 * Plugin URI: https://github.com/Aliasgerbadshah/NewFeed
 * Description: AI Powered RSS News Automation Plugin for WordPress
 * Version: 1.0.0-alpha1
 * Author: Aliasger Shabbir
 * Author URI: https://github.com/Aliasgerbadshah
 * License: GPL2+
 * Text Domain: newspilot-ai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/

define( 'NP_AI_VERSION', '1.0.0-alpha1' );
define( 'NP_AI_PLUGIN_FILE', __FILE__ );
define( 'NP_AI_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'NP_AI_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'NP_AI_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/*
|--------------------------------------------------------------------------
| Includes
|--------------------------------------------------------------------------
*/

require_once NP_AI_PLUGIN_DIR . 'includes/class-loader.php';
require_once NP_AI_PLUGIN_DIR . 'includes/class-activator.php';
require_once NP_AI_PLUGIN_DIR . 'includes/class-deactivator.php';

/*
|--------------------------------------------------------------------------
| Activation / Deactivation
|--------------------------------------------------------------------------
*/

register_activation_hook(
	__FILE__,
	array( 'NP_AI_Activator', 'activate' )
);

register_deactivation_hook(
	__FILE__,
	array( 'NP_AI_Deactivator', 'deactivate' )
);

/*
|--------------------------------------------------------------------------
| Run Plugin
|--------------------------------------------------------------------------
*/

function newspilot_ai_run() {

	$plugin = new NP_AI_Loader();

	$plugin->run();

}

newspilot_ai_run();