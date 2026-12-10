<?php
/**
 * Texts of the fixed pages. The catalogue is collected from the templates at build time:
 * group => ( key => original text ). The database keeps only the changed ones.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Text catalogue.
 *
 * @return array<string, array<string, string>>
 */
function bbc_text_catalogue() {
	static $catalogue = null;
	if ( null === $catalogue ) {
		$raw       = file_get_contents( BBC_DIR . 'data/texts.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$catalogue = $raw ? (array) json_decode( $raw, true ) : array();
	}
	return $catalogue;
}

/** Texts that differ from the original ones. */
function bbc_changed_texts() {
	$saved = (array) get_option( 'bbc_texts', array() );
	$out   = array();
	foreach ( bbc_text_catalogue() as $items ) {
		foreach ( $items as $key => $text ) {
			if ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] && $saved[ $key ] !== $text ) {
				$out[ $key ] = (string) $saved[ $key ];
			}
		}
	}
	return $out;
}
