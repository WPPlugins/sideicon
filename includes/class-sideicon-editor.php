<?php
/**
 * Block editor controls.
 *
 * @package Sideicon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the script and canvas styles that add the icon setting to the Button block in the editor.
 */
class Sideicon_Editor {

	const SCRIPT_HANDLE = 'sideicon-editor';

	const STYLE_HANDLE = 'sideicon-editor';

	/**
	 * Hooks the editor script and canvas stylesheet.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'enqueue_script' ) );
		// The editor canvas is an iframe, which receives only styles enqueued on this hook.
		add_action( 'enqueue_block_assets', array( __CLASS__, 'enqueue_canvas_style' ) );
	}

	/**
	 * Enqueues the editor script with its translations.
	 *
	 * @return void
	 */
	public static function enqueue_script() {
		wp_enqueue_script(
			self::SCRIPT_HANDLE,
			SIDEICON_PLUGIN_URL . 'assets/js/editor.js',
			array( 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-core-data', 'wp-data', 'wp-element', 'wp-hooks', 'wp-i18n' ),
			SIDEICON_VERSION,
			true
		);
		wp_set_script_translations( self::SCRIPT_HANDLE, 'sideicon' );
	}

	/**
	 * Enqueues the stylesheet that previews icons in the editor canvas, in the admin only.
	 *
	 * @return void
	 */
	public static function enqueue_canvas_style() {
		if ( ! is_admin() ) {
			return;
		}
		wp_enqueue_style( self::STYLE_HANDLE, SIDEICON_PLUGIN_URL . 'assets/css/editor.css', array(), SIDEICON_VERSION );
	}
}
