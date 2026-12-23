<?php
/**
 * Brobobber theme setup.
 *
 * @package Brobobber
 */

defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/runtime.php';
require_once get_template_directory() . '/inc/render.php';

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		register_nav_menus( array( 'primary' => 'Главное меню' ) );
	}
);

/** True when the plugin with the content is active and new enough. */
function bb_core_ready() {
	return function_exists( 'bbc_update_rows' );
}

// A model page is not a post, so WordPress would answer "not found" for it.
add_filter(
	'pre_handle_404',
	static function ( $handled, $query ) {
		if ( ! bb_core_ready() || ! bb_model_asked() ) {
			return $handled;
		}
		// There is no post behind it, so it is not a single post either.
		$query->is_single   = false;
		$query->is_singular = false;
		return true;
	},
	10,
	2
);

/** True when an SEO plugin looks after titles and descriptions. */
function bb_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/** File address with its version. */
function bb_asset( $file ) {
	return get_template_directory_uri() . '/' . $file . '?v=' . filemtime( get_template_directory() . '/' . $file );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! bb_core_ready() ) {
			return;
		}
		wp_enqueue_style( 'brobobber-app', bb_asset( 'assets/app/app.css' ), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters -- the version is in the address.
		wp_enqueue_style( 'brobobber', get_stylesheet_uri(), array( 'brobobber-app' ), wp_get_theme()->get( 'Version' ) );
		if ( bb_route()[0] !== '/page' ) {
			// The site's own pages use no block styles.
			foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	20
);

// The browser part is a JavaScript module at the end of the page, after its data.
add_action(
	'wp_footer',
	static function () {
		if ( bb_core_ready() ) {
			echo '<script type="module" src="' . esc_url( bb_asset( 'assets/app/app.js' ) ) . '"></script>' . "\n"; // phpcs:ignore WordPress.WP.EnqueuedResources
		}
	},
	20
);

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

add_action(
	'wp_head',
	static function () {
		$dir = get_template_directory_uri() . '/assets/';
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $dir . 'favicon.svg' ) . '">' . "\n";
			echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $dir . 'favicon-32.png' ) . '">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $dir . 'apple-touch-icon.png' ) . '">' . "\n";
		}
		// Fonts of the first screen load before the text is painted.
		foreach ( glob( get_template_directory() . '/assets/app/fonts/*-cyrillic-w*-normal.woff2' ) as $font ) {
			echo '<link rel="preload" href="' . esc_url( $dir . 'app/fonts/' . basename( $font ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
		// The roller door is already down when a page opens after a transition; it never stays down for long.
		echo "<script>try{if(sessionStorage.getItem('bb-door')){var d=document.documentElement;d.classList.add('bb-door-down');setTimeout(function(){d.classList.remove('bb-door-down')},2500)}}catch(e){}</script>\n";
		if ( bb_core_ready() && ! bb_seo_plugin() ) {
			echo bb_render_page()['head'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered by the templates, every value is escaped there.
			// WordPress prints the canonical address of single posts only; lists and model pages need their own.
			if ( ! is_singular() && in_array( bb_route()[0], array( '/proekty', '/proekty/[slug]', '/uslugi', '/motocikly' ), true ) ) {
				echo '<link rel="canonical" href="' . esc_url( home_url( user_trailingslashit( bb_route_path() ) ) ) . '">' . "\n";
			}
		}
		if ( is_page() && (int) get_option( 'wp_page_for_privacy_policy' ) === get_queried_object_id() ) {
			echo '<meta name="robots" content="noindex">' . "\n";
		}
	},
	1
);

add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		if ( ! bb_core_ready() || bb_seo_plugin() || bb_route()[0] === '/page' ) {
			return $title;
		}
		$own = bb_render_page()['title'];
		return $own ? $own : $title;
	}
);

// Without the plugin there is no content to show: say so instead of breaking.
add_filter(
	'template_include',
	static function ( $template ) {
		return bb_core_ready() ? $template : get_template_directory() . '/templates/plugin-required.php';
	},
	99
);

add_action(
	'admin_notices',
	static function () {
		if ( ! bb_core_ready() && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-error"><p><strong>Тема Brobobber:</strong> установите и активируйте плагин Brobobber Core 2.3 или новее, в нём хранится контент сайта.</p></div>';
		}
	}
);
