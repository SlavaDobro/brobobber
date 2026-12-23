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

/**
 * Addresses of the old Tilda site: old path => new path. '' means the page was an empty draft and is gone.
 */
function bbc_old_addresses() {
	return array(
		'1200roadster'     => 'proekty/harley-davidson-1200-roadster',
		'48nardogray'      => 'proekty/harley-davidson-48-nardo-gray',
		'bmvk100'          => 'proekty/bmw-k100',
		'hd114'            => 'proekty/harley-davidson-heritage-114',
		'policy'           => 'politika',
		'rocket'           => 'proekty/triumph-rocket-3r',
		'scrambler'        => 'proekty/harley-davidson-scrambler',
		'sportster883'     => 'proekty/harley-davidson-sportster-883',
		'suzukim109r'      => 'proekty/suzuki-boulevard-m109r',
		't100'             => 'proekty/triumph-bonneville-t100',
		'triumphboneville' => 'proekty/triumph-bonneville-bobber',
		'v-rod'            => 'proekty/harley-davidson-v-rod',
		'vmax'             => 'proekty/yamaha-v-max-1700',
		'yamahaxvs100'     => 'proekty/yamaha-xvs-1100',
		// There is no XVS 400 project on the site: the nearest one is the bigger Drag Star.
		'yamahaxvs400'     => 'proekty/yamaha-xvs-1100',
		// Posts of the old blog, by the id in front of their names.
		'tpost/58705vpir1' => 'proekty/harley-davidson-48-nardo-gray',
		'tpost/b2gx16y0b1' => 'motocikly/chikano',
		'tpost/c4fuyzyp41' => 'proekty/yamaha-xvs-1100',
		'tpost/h0vny1uv51' => 'proekty/yamaha-v-max-1700',
		'tpost/jb45058kb1' => 'proekty/suzuki-boulevard-m109r',
		'tpost/kedi7fkxj1' => 'proekty/triumph-bonneville-t100',
		'tpost/prc79omvd1' => 'proekty/harley-davidson-sportster-883',
		'tpost/prk932t251' => 'proekty/yamaha-v-max-1700',
		'tpost/tkldmr7441' => 'proekty/harley-davidson-heritage-114',
		'tpost/xz8htledb1' => 'proekty/harley-davidson-sportster',
		'tpost/y8sdiou7e1' => 'proekty/harley-davidson-v-rod',
		'tpost/yxir5sjj61' => 'proekty/yamaha-xvs-1100',
		'tpost/8slg6dzcz1' => '',
		'tpost/9jbu7lk3f1' => '',
		'tpost/kibfloyfy1' => '',
	);
}

// Only for addresses the new site does not have, so a page created later under an old name wins.
add_action(
	'template_redirect',
	static function () {
		if ( ! is_404() ) {
			return;
		}
		$path = strtolower( trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- only compared with the list.
		$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
			$path = substr( $path, strlen( $home ) + 1 );
		}
		$path = (string) preg_replace( '~^(tpost/[a-z0-9]+)-.*$~', '$1', $path );
		$old  = bbc_old_addresses();
		if ( ! isset( $old[ $path ] ) ) {
			return;
		}
		if ( '' === $old[ $path ] ) {
			status_header( 410 );
			return;
		}
		$to = $old[ $path ];
		if ( 0 === strpos( $to, 'proekty/' ) ) {
			// A project removed in the admin leads to the list of projects.
			$content = bbc_content();
			$known   = array_merge( array_column( $content['projects'], 'slug' ), array_column( $content['models'], 'slug' ) );
			$to      = in_array( substr( $to, 8 ), $known, true ) ? $to : 'proekty';
		}
		wp_safe_redirect( home_url( user_trailingslashit( '/' . $to ) ), 301, 'Brobobber' );
		exit;
	},
	1
);

/**
 * Pages WordPress does not put into its sitemap by itself: the lists of projects, services and
 * styles, and the model pages, which have no post of their own at that address.
 *
 * @return string[]
 */
function bbc_section_urls() {
	$content = bbc_content();
	$paths   = array( 'proekty', 'uslugi', 'motocikly' );
	foreach ( $content['models'] as $model ) {
		if ( ! in_array( $model['slug'], array_column( $content['projects'], 'slug' ), true ) ) {
			$paths[] = 'proekty/' . $model['slug'];
		}
	}
	return array_map(
		static function ( $path ) {
			return home_url( user_trailingslashit( '/' . $path ) );
		},
		$paths
	);
}

add_action(
	'wp_sitemaps_init',
	static function () {
		wp_register_sitemap_provider(
			'sections',
			new class() extends WP_Sitemaps_Provider {
				public function __construct() {
					$this->name        = 'sections';
					$this->object_type = 'sections';
				}
				public function get_url_list( $page_num, $object_subtype = '' ) {
					return 1 === (int) $page_num ? array_map( static fn( $url ) => array( 'loc' => $url ), bbc_section_urls() ) : array();
				}
				public function get_max_num_pages( $object_subtype = '' ) {
					return 1;
				}
			}
		);
	}
);
