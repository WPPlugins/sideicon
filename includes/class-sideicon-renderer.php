<?php
/**
 * Front-end output of Button blocks with an icon.
 *
 * @package Sideicon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the chosen icon to Button blocks that carry the sideicon attribute.
 */
class Sideicon_Renderer {

	const STYLE_HANDLE = 'sideicon';

	const POSITIONS = array( 'before', 'after', 'only' );

	/**
	 * Hooks the Button render filter and the stylesheet.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_style' ) );
		// Priority 20 runs after core's own Button render callback and width handling.
		add_filter( 'render_block_core/button', array( __CLASS__, 'render' ), 20, 2 );
	}

	/**
	 * Registers the front-end stylesheet.
	 *
	 * @return void
	 */
	public static function register_style() {
		wp_register_style( self::STYLE_HANDLE, SIDEICON_PLUGIN_URL . 'assets/css/sideicon.css', array(), SIDEICON_VERSION );
	}

	/**
	 * Inserts the icon into the button element, or returns the content unchanged.
	 *
	 * @param string $block_content Rendered Button block.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	public static function render( $block_content, $block ) {
		$settings = isset( $block['attrs']['sideicon'] ) ? $block['attrs']['sideicon'] : null;
		if ( ! is_array( $settings ) || empty( $settings['icon'] ) || ! is_string( $settings['icon'] ) ) {
			return $block_content;
		}

		if ( ! self::is_public_icon( $settings['icon'] ) ) {
			return $block_content;
		}

		$position = isset( $settings['position'] ) && in_array( $settings['position'], self::POSITIONS, true ) ? $settings['position'] : 'before';

		// Icon files end with a newline, which would render as a space next to the text.
		$icon = trim(
			wp_get_icon(
				$settings['icon'],
				array(
					// The stylesheet sizes the icon in em; the attributes keep it small where the stylesheet does not reach, such as feeds.
					'size'  => 24,
					'class' => 'sideicon-icon',
				)
			)
		);
		if ( '' === $icon ) {
			return $block_content;
		}

		$processor = new Sideicon_Html_Processor( $block_content );
		$located   = $processor->locate_button_content( array( 'sideicon-has-icon', 'sideicon-is-' . $position ) );
		if ( null === $located ) {
			return $block_content;
		}

		list( $html, $start, $end ) = $located;
		$inner                      = substr( $html, $start, $end - $start );

		if ( 'before' === $position ) {
			$inner = $icon . $inner;
		} elseif ( 'after' === $position ) {
			$inner .= $icon;
		} else {
			$inner = '<span class="sideicon-text">' . $inner . '</span>' . $icon;
		}

		wp_enqueue_style( self::STYLE_HANDLE );

		return substr( $html, 0, $start ) . $inner . substr( $html, $end );
	}

	/**
	 * Tells whether the icon's collection is offered to the editor.
	 *
	 * @param string $icon Namespaced icon name.
	 * @return bool
	 */
	private static function is_public_icon( $icon ) {
		$collection = WP_Icon_Collections_Registry::get_instance()->get_registered( strtok( $icon, '/' ) );

		// WordPress 7.2 hides non-public collections such as core-admin from the editor, so their icons count as missing; 7.1 has no such flag.
		return ! is_array( $collection ) || ! isset( $collection['public'] ) || $collection['public'];
	}
}
