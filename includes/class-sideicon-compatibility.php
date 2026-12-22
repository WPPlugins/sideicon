<?php
/**
 * Runtime requirement checks.
 *
 * @package Sideicon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Guards the plugin against unsupported stacks.
 */
class Sideicon_Compatibility {

	/**
	 * Checks the stack without translating, because this runs before WordPress allows translations to load.
	 *
	 * @return bool
	 */
	public static function meets_requirements() {
		global $wp_version;

		return version_compare( PHP_VERSION, SIDEICON_MINIMUM_PHP, '>=' ) && version_compare( $wp_version, SIDEICON_MINIMUM_WP, '>=' ) && function_exists( 'wp_get_icon' );
	}

	/**
	 * Names the first unmet requirement, or returns an empty string when all are met.
	 *
	 * @return string
	 */
	public static function get_missing_requirement() {
		global $wp_version;

		// A development build can report 7.1 before the Icon API is in it.
		return self::find_missing_requirement( PHP_VERSION, function_exists( 'wp_get_icon' ) ? $wp_version : '0' );
	}

	/**
	 * Names the first unmet requirement for the given versions.
	 *
	 * @param string $php_version PHP version.
	 * @param string $wp_version  WordPress version.
	 * @return string
	 */
	public static function find_missing_requirement( $php_version, $wp_version ) {
		if ( version_compare( $php_version, SIDEICON_MINIMUM_PHP, '<' ) ) {
			/* translators: %s: minimum PHP version. */
			return sprintf( __( 'Sideicon requires PHP %s or later.', 'sideicon' ), SIDEICON_MINIMUM_PHP );
		}
		if ( version_compare( $wp_version, SIDEICON_MINIMUM_WP, '<' ) ) {
			/* translators: %s: minimum WordPress version. */
			return sprintf( __( 'Sideicon requires WordPress %s or later.', 'sideicon' ), SIDEICON_MINIMUM_WP );
		}
		return '';
	}

	/**
	 * Stops activation on an unsupported stack, before WordPress marks the plugin active.
	 *
	 * @return void
	 */
	public static function on_activation() {
		$message = self::get_missing_requirement();
		if ( '' === $message ) {
			return;
		}

		// WordPress marks the plugin active only after this hook returns; wp_die() stops that.
		deactivate_plugins( plugin_basename( SIDEICON_PLUGIN_FILE ) );
		wp_die(
			esc_html( $message ),
			esc_html__( 'Plugin activation error', 'sideicon' ),
			array( 'back_link' => true )
		);
	}

	/**
	 * Hooks the incompatibility notice into the current request.
	 *
	 * @return void
	 */
	public static function register_incompatibility_notice() {
		add_action( 'admin_notices', array( __CLASS__, 'render_incompatibility_notice' ) );
	}

	/**
	 * Renders the admin notice naming the unmet requirement.
	 *
	 * @return void
	 */
	public static function render_incompatibility_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html( self::get_missing_requirement() )
		);
	}
}
