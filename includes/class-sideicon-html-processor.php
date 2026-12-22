<?php
/**
 * Locates the inside of a Button block's link element.
 *
 * @package Sideicon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tag Processor that reports where the button element's content starts and ends.
 */
class Sideicon_Html_Processor extends WP_HTML_Tag_Processor {

	const BUTTON_CLASS = 'wp-block-button__link';

	/**
	 * Adds classes to the first button element and returns the updated HTML with the offsets of its content.
	 *
	 * @param string[] $classes Classes to add to the button element.
	 * @return array{0: string, 1: int, 2: int}|null Updated HTML, content start and content end, or null without a closed button element.
	 */
	public function locate_button_content( $classes ) {
		$tag = null;
		while ( $this->next_tag() ) {
			$name = $this->get_tag();
			if ( ( 'A' === $name || 'BUTTON' === $name ) && $this->has_class( self::BUTTON_CLASS ) ) {
				$tag = $name;
				break;
			}
		}
		if ( null === $tag ) {
			return null;
		}

		foreach ( $classes as $class_name ) {
			$this->add_class( $class_name );
		}
		$this->set_bookmark( 'sideicon-opener' );

		// Neither a nor button may contain itself, so the next closer of the same name ends the element.
		$closed = false;
		while ( $this->next_tag( array( 'tag_closers' => 'visit' ) ) ) {
			if ( $this->is_tag_closer() && $tag === $this->get_tag() ) {
				$closed = true;
				break;
			}
		}
		if ( ! $closed ) {
			return null;
		}
		$this->set_bookmark( 'sideicon-closer' );

		$html   = $this->get_updated_html();
		$opener = $this->bookmarks['sideicon-opener'];

		return array( $html, $opener->start + $opener->length, $this->bookmarks['sideicon-closer']->start );
	}
}
