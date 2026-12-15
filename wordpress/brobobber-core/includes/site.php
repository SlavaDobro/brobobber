<?php
/**
 * One address for the whole site and no public user names.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Host and port of the site address from "Settings → General".
 */
function bbc_home_host() {
	$home = wp_parse_url( home_url() );
	return strtolower( ( $home['host'] ?? '' ) . ( isset( $home['port'] ) ? ':' . $home['port'] : '' ) );
}

// Old and extra names of the site (new., www.) send every page to the main address.
add_action(
	'init',
	static function () {
		if ( ( defined( 'WP_CLI' ) && WP_CLI ) || wp_doing_cron() || empty( $_SERVER['HTTP_HOST'] ) ) {
			return;
		}
		$method = strtoupper( (string) ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) );
		if ( 'GET' !== $method && 'HEAD' !== $method ) {
			return;
		}
		$main = bbc_home_host();
		$host = strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) );
		// Only subdomains of the main address, so a request by IP or a proxy name never loops.
		if ( '' === $main || $host === $main || substr( $host, -strlen( '.' . $main ) ) !== '.' . $main ) {
			return;
		}
		$path = (string) ( $_SERVER['REQUEST_URI'] ?? '/' );
		wp_redirect( home_url( '/' ) . ltrim( $path, '/' ), 301, 'Brobobber' ); // phpcs:ignore WordPress.Security.SafeRedirect -- the target is the site itself.
		exit;
	},
	0
);

// The administrator's login is not shown anywhere on the site.
add_filter(
	'wp_sitemaps_add_provider',
	static function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

add_action(
	'template_redirect',
	static function () {
		if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301, 'Brobobber' );
			exit;
		}
	},
	0
);

add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		if ( current_user_can( 'list_users' ) ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) && '/wp/v2/users/me' !== $route ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}
);

add_filter(
	'oembed_response_data',
	static function ( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
);
