<?php
/**
 * Decides which page is asked for and renders it with the generated templates.
 *
 * @package Brobobber
 */

defined( 'ABSPATH' ) || exit;

/** The page of the site: [route, slug]. */
function bb_route() {
	$templates = array(
		'templates/about.php'    => '/o-nas',
		'templates/stock.php'    => '/v-nalichii',
		'templates/process.php'  => '/process',
		'templates/contacts.php' => '/kontakty',
		'templates/warranty.php' => '/garantiya',
	);
	// A model has no post of its own: its page lives at /proekty/<model>, next to its projects.
	$model = bb_model_asked();
	if ( $model ) {
		return array( '/proekty/[slug]', $model );
	}
	if ( is_404() ) {
		return array( '/404', '' );
	}
	if ( is_front_page() ) {
		return array( '/', '' );
	}
	foreach ( array( 'bb_project' => '/proekty', 'bb_service' => '/uslugi', 'bb_style' => '/motocikly' ) as $type => $route ) {
		if ( is_post_type_archive( $type ) ) {
			return array( $route, '' );
		}
		if ( is_singular( $type ) ) {
			return array( $route . '/[slug]', get_post_field( 'post_name', get_queried_object_id() ) );
		}
	}
	if ( is_page() ) {
		$template = get_page_template_slug( get_queried_object_id() );
		if ( isset( $templates[ $template ] ) ) {
			return array( $templates[ $template ], '' );
		}
	}
	return array( '/page', '' );
}

/** Address of the current list or model page inside the site. */
function bb_route_path() {
	list( $route, $slug ) = bb_route();
	return str_replace( '[slug]', $slug, $route );
}

/** Slug of the model whose page is asked for, or ''. */
function bb_model_asked() {
	$slug = (string) get_query_var( 'bb_project' );
	if ( '' === $slug || ! function_exists( 'bbc_content' ) || in_array( $slug, array_column( bbc_content()['projects'], 'slug' ), true ) ) {
		return '';
	}
	return in_array( $slug, array_column( bbc_content()['models'] ?? array(), 'slug' ), true ) ? $slug : '';
}

/** Content of an ordinary page, a post or a list of posts. */
function bb_entry() {
	if ( is_singular() ) {
		while ( have_posts() ) {
			the_post();
			return array(
				'title' => html_entity_decode( get_the_title(), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
				'html'  => post_password_required() ? get_the_password_form() : apply_filters( 'the_content', get_the_content() ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			);
		}
	}
	$html = '';
	while ( have_posts() ) {
		the_post();
		$html .= '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2><p>' . esc_html( wp_strip_all_tags( get_the_excerpt() ) ) . '</p>';
	}
	if ( '' === $html ) {
		$html = '<p>Ничего не найдено.</p>';
	}
	$html .= get_the_posts_pagination();
	return array( 'title' => is_search() ? 'Поиск: ' . get_search_query( false ) : wp_strip_all_tags( get_the_archive_title() ), 'html' => $html );
}

/** Path of the request inside the site, without the trailing slash. */
function bb_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	return '/' === $path ? '/' : untrailingslashit( $path );
}

/** Addresses get the trailing slash when the site's permalinks have one, which saves a redirect. */
function bb_links( $html, $base ) {
	if ( '/' !== substr( (string) get_option( 'permalink_structure' ), -1 ) ) {
		return $html;
	}
	return preg_replace_callback(
		'~ href="(' . preg_quote( $base, '~' ) . '/[^"?\\#]*[^"?\\#/])"~',
		static function ( $m ) {
			return preg_match( '~\\.\\w{2,5}$~', $m[1] ) ? $m[0] : ' href="' . $m[1] . '/"';
		},
		$html
	);
}

/** The generated templates, in a scope of their own. */
function bb_templates() {
	return require get_template_directory() . '/inc/templates.php';
}

/** Renders the current page once. */
function bb_render_page() {
	static $page = null;
	if ( null !== $page ) {
		return $page;
	}
	list( $route, $slug ) = bb_route();
	$content = bbc_content();
	foreach ( array( '/proekty/[slug]' => 'projects', '/uslugi/[slug]' => 'services', '/motocikly/[slug]' => 'styles' ) as $single => $list ) {
		// A draft in preview, or a project without photos, has no card yet.
		if ( $single === $route && ! in_array( $slug, array_column( $content[ $list ], 'slug' ), true ) && ( 'projects' !== $list || bb_model_asked() !== $slug ) ) {
			$route = '/page';
		}
	}
	if ( ( '/motocikly' === $route && ! $content['styles'] ) || ( '/proekty' === $route && ! $content['projects'] ) ) {
		$route = '/page';
	}
	$base  = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$state = isset( $_GET['request'] ) ? sanitize_key( $_GET['request'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$data  = array_merge(
		array(
			'base'         => $base,
			'assets'       => get_template_directory_uri() . '/assets',
			'path'         => bb_path(),
			'route'        => $route,
			'slug'         => (string) $slug,
			'entry'        => '/page' === $route ? bb_entry() : null,
			'requestUrl'   => rest_url( 'brobobber/v1/request' ),
			'formUrl'      => admin_url( 'admin-post.php' ),
			'requestState' => in_array( $state, array( 'sent', 'error' ), true ) ? $state : '',
		),
		$content
	);
	$page  = array( 'html' => '', 'head' => '', 'title' => '', 'data' => $data );
	try {
		$GLOBALS['bb_imports'] = array( 'bb' => array( 'bb' => $data ) );
		$modules               = bb_templates();
		$renderer              = new BB_Renderer();
		$renderer->push( '<!--[-->' );
		$modules['App']( $renderer, array() );
		$renderer->push( '<!--]-->' );
		$page['html']  = bb_links( $renderer->out, $base );
		$page['head']  = $renderer->head;
		$page['title'] = html_entity_decode( wp_strip_all_tags( $renderer->title ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	} catch ( Throwable $e ) {
		// The browser part builds the page itself when the markup is missing.
		error_log( 'Brobobber theme: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
	return $page;
}
