<?php
/**
 * The plugin's own icon collection.
 *
 * @package Sideicon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Sideicon collection of icons core lacks.
 */
class Sideicon_Icons {

	const COLLECTION = 'sideicon';

	const BRANDS = array(
		'whatsapp'  => 'WhatsApp',
		'telegram'  => 'Telegram',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'linkedin'  => 'LinkedIn',
		'x'         => 'X',
	);

	/**
	 * Hooks the collection registration.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Lists the icon names with their labels.
	 *
	 * @return array<string, string>
	 */
	public static function get_icons() {
		return array_merge(
			array(
				'phone' => __( 'Phone', 'sideicon' ),
				'play'  => __( 'Play', 'sideicon' ),
				'pause' => __( 'Pause', 'sideicon' ),
				'lock'  => __( 'Lock', 'sideicon' ),
				'close' => __( 'Close', 'sideicon' ),
				'link'  => __( 'Link', 'sideicon' ),
				'globe' => __( 'Globe', 'sideicon' ),
			),
			self::BRANDS
		);
	}

	/**
	 * Registers the collection and its icons.
	 *
	 * @return void
	 */
	public static function register() {
		wp_register_icon_collection(
			self::COLLECTION,
			array(
				'label'       => 'Sideicon',
				'description' => __( 'Icons for buttons that the WordPress collection lacks, and brand logos.', 'sideicon' ),
			)
		);

		foreach ( self::get_icons() as $name => $label ) {
			wp_register_icon(
				self::COLLECTION . '/' . $name,
				array(
					'label'     => $label,
					'file_path' => SIDEICON_PLUGIN_DIR . 'assets/icons/' . $name . '.svg',
				)
			);
		}
	}
}
