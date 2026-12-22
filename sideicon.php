<?php
/**
 * Plugin bootstrap.
 *
 * @package Sideicon
 */

/**
 * Plugin Name:       Sideicon - Add Icons to Button Blocks
 * Description:       Adds an icon before or after the text of a Button block, or makes an icon-only button, using icons from the WordPress Icon API.
 * Version:           1.0.0
 * Requires at least: 7.1
 * Requires PHP:      7.4
 * Author:            Mykyta Dudariev
 * Author URI:        https://measuredcode.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sideicon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SIDEICON_VERSION', '1.0.0' );
define( 'SIDEICON_PLUGIN_FILE', __FILE__ );
define( 'SIDEICON_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SIDEICON_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SIDEICON_MINIMUM_WP', '7.1' );
define( 'SIDEICON_MINIMUM_PHP', '7.4' );

require_once SIDEICON_PLUGIN_DIR . 'includes/class-sideicon-compatibility.php';

/**
 * Boots the plugin once compatibility is confirmed.
 *
 * @return void
 */
function sideicon_bootstrap() {
	if ( ! Sideicon_Compatibility::meets_requirements() ) {
		Sideicon_Compatibility::register_incompatibility_notice();
		return;
	}

	require_once SIDEICON_PLUGIN_DIR . 'includes/class-sideicon-icons.php';
	require_once SIDEICON_PLUGIN_DIR . 'includes/class-sideicon-html-processor.php';
	require_once SIDEICON_PLUGIN_DIR . 'includes/class-sideicon-renderer.php';
	require_once SIDEICON_PLUGIN_DIR . 'includes/class-sideicon-editor.php';

	Sideicon_Icons::init();
	Sideicon_Renderer::init();
	Sideicon_Editor::init();
}
add_action( 'plugins_loaded', 'sideicon_bootstrap' );

register_activation_hook( SIDEICON_PLUGIN_FILE, array( 'Sideicon_Compatibility', 'on_activation' ) );
