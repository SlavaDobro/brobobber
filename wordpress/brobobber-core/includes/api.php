<?php
/**
 * Content of the site in the shape the theme renders. The same data is printed into the page for
 * the browser part, so it holds published content only and nothing private.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** The content shipped with the plugin. */
function bbc_seed() {
	static $seed = null;
	if ( null === $seed ) {
		$raw  = file_get_contents( BBC_DIR . 'data/seed.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$seed = $raw ? json_decode( $raw, true ) : array();
	}
	return $seed;
}

/** Contacts as edited in the admin. */
function bbc_contacts() {
	$seed     = bbc_seed()['contacts'] ?? array();
	$defaults = array(
		'phones'         => array_map(
			static function ( $p ) {
				return array( 'name' => $p['name'], 'phone' => $p['phone'], 'telegram' => $p['telegram'] );
			},
			$seed['phones'] ?? array()
		),
		'email'          => $seed['email'] ?? '',
		'requests_email' => $seed['email'] ?? '',
		'channel_url'    => $seed['channel']['href'] ?? '',
		'channel_handle' => $seed['channel']['handle'] ?? '',
		'address'        => $seed['address'] ?? '',
		'address_short'  => $seed['address_short'] ?? '',
		'postal'         => $seed['postal'] ?? '',
		'yandex'         => $seed['yandex'] ?? '',
		'hours'          => $seed['hours'] ?? '',
		'hours_short'    => $seed['hours_short'] ?? '',
		'legal'          => '',
	);
	$saved    = get_option( 'bbc_contacts', array() );
	$contacts = array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	if ( empty( $contacts['phones'] ) ) {
		$contacts['phones'] = $defaults['phones'];
	}
	return $contacts;
}

/**
 * An editable list: process, advantages, faq, process_faq, stock_faq or reviews.
 *
 * @param string $name List name.
 */
function bbc_list( $name ) {
	$lists = get_option( 'bbc_lists', array() );
	if ( isset( $lists[ $name ] ) && is_array( $lists[ $name ] ) ) {
		return $lists[ $name ];
	}
	return bbc_seed()[ $name ] ?? array();
}

/**
 * A photo or a list chosen in the "Фото страниц" settings.
 *
 * @param string $key Setting name.
 */
function bbc_image( $key ) {
	$images = get_option( 'bbc_images', array() );
	return $images[ $key ] ?? ( in_array( $key, array( 'showcase', 'tiles' ), true ) ? array() : 0 );
}

/**
 * Meta helper.
 *
 * @param int    $id   Post id.
 * @param string $name Field name.
 * @param mixed  $fallback Value when empty.
 */
function bbc_meta( $id, $name, $fallback = '' ) {
	$value = get_post_meta( $id, '_bb_' . $name, true );
	return '' === $value || null === $value ? $fallback : $value;
}

/**
 * All published posts of a type in manual order.
 *
 * @param string $type Post type.
 * @return WP_Post[]
 */
function bbc_posts( $type ) {
	return get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'publish',
			'numberposts'      => -1,
			'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'suppress_filters' => false,
		)
	);
}

/**
 * Photos of a post, the main one first.
 *
 * @param int $id Post id.
 * @return int[]
 */
function bbc_gallery( $id ) {
	$gallery = array_values( array_filter( array_map( 'absint', (array) bbc_meta( $id, 'gallery', array() ) ) ) );
	$thumb   = (int) get_post_thumbnail_id( $id );
	if ( $thumb && ! in_array( $thumb, $gallery, true ) ) {
		array_unshift( $gallery, $thumb );
	}
	return $gallery;
}

/** A number without a needless fraction: "12" → 12, "12.5" → 12.5. */
function bbc_number( $value ) {
	$n = (float) $value;
	return floor( $n ) === $n ? (int) $n : $n;
}

/** Collects the photos that are really used and describes each one once. */
class BBC_Photos {
	/** @var int[] Attachment ids by key. */
	private $ids = array();
	/** @var array Extra keys of the same photo. */
	private $aliases = array();

	/** Key of an attachment. */
	public function key( $id ) {
		$id = (int) $id;
		if ( ! $id ) {
			return '';
		}
		$this->ids[ $id ] = $id;
		return 'wp-' . $id;
	}

	/** Names a photo the templates ask for by a fixed path. */
	public function alias( $name, $id ) {
		if ( $id ) {
			$this->aliases[ $name ] = $this->key( $id );
		}
	}

	/** Width and height of a photo. */
	public function size( $id ) {
		$meta = wp_get_attachment_metadata( $id );
		return ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ? array( (int) $meta['width'], (int) $meta['height'] ) : array( 3, 4 );
	}

	/** Loads posts and meta of many photos in two queries. */
	public static function prime( $ids ) {
		$ids = array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) );
		if ( $ids ) {
			_prime_post_caches( $ids, false, true );
		}
	}

	/** The map: key → [src, srcset, blur, aspect]. */
	public function all() {
		self::prime( $this->ids );
		$out = array();
		foreach ( $this->ids as $id ) {
			$url  = wp_get_attachment_url( $id );
			$meta = wp_get_attachment_metadata( $id );
			if ( ! $url || empty( $meta['width'] ) || empty( $meta['height'] ) ) {
				continue;
			}
			$dir    = trailingslashit( dirname( $url ) );
			$aspect = $meta['width'] / $meta['height'];
			$set    = array( (int) $meta['width'] => $url );
			$blur   = '';
			foreach ( (array) ( $meta['sizes'] ?? array() ) as $name => $size ) {
				if ( 'bb-blur' === $name ) {
					$blur = $dir . $size['file'];
				} elseif ( $size['width'] >= 300 && $size['height'] && abs( $size['width'] / $size['height'] / $aspect - 1 ) < 0.02 ) {
					$set[ (int) $size['width'] ] = $dir . $size['file'];
				}
			}
			ksort( $set );
			$srcset = array();
			foreach ( $set as $width => $file ) {
				$srcset[] = $file . ' ' . $width . 'w';
			}
			$out[ 'wp-' . $id ] = array( $url, implode( ', ', $srcset ), $blur, round( $aspect, 4 ) );
		}
		foreach ( $this->aliases as $name => $key ) {
			if ( isset( $out[ $key ] ) ) {
				$out[ $name ] = $out[ $key ];
			}
		}
		return $out;
	}
}

/** Paragraphs of a project's story. */
function bbc_story( $post ) {
	$html = wpautop( strip_shortcodes( $post->post_content ) );
	$out  = array();
	foreach ( preg_split( '~</p>|</li>|</h[1-6]>~i', $html ) as $part ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $part, true ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		if ( '' !== $text ) {
			$out[] = $text;
		}
	}
	return $out;
}

/** A clip of a post for its page. */
function bbc_clip( $id, $title ) {
	$video = (int) bbc_meta( $id, 'video', 0 );
	$src   = $video ? wp_get_attachment_url( $video ) : '';
	return $src ? array( 'src' => $src, 'title' => $title, 'post' => (string) bbc_meta( $id, 'video_post', (string) bbc_meta( $id, 'post' ) ) ) : null;
}

/** Question and answer rows. */
function bbc_qa( $rows ) {
	$out = array();
	foreach ( (array) $rows as $row ) {
		if ( ! empty( $row['q'] ) ) {
			$out[] = array( 'q' => (string) $row['q'], 'a' => (string) ( $row['a'] ?? '' ) );
		}
	}
	return $out;
}

/** Main menu: the one set in "Внешний вид → Меню", else the standard one. */
function bbc_nav() {
	$base  = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$host  = wp_parse_url( home_url(), PHP_URL_HOST );
	$items = array();
	$where = get_nav_menu_locations();
	if ( ! empty( $where['primary'] ) ) {
		foreach ( (array) wp_get_nav_menu_items( $where['primary'] ) as $item ) {
			if ( ! is_object( $item ) || $item->menu_item_parent ) {
				continue;
			}
			$url = wp_parse_url( $item->url );
			if ( ! empty( $url['host'] ) && $url['host'] !== $host ) {
				continue; // The header builds addresses inside the site.
			}
			$path = untrailingslashit( $url['path'] ?? '' );
			if ( '' !== $base && 0 === strpos( $path, $base . '/' ) ) {
				$path = substr( $path, strlen( $base ) );
			}
			$items[] = array( 'href' => ( '' === $path ? '/' : $path ) . ( isset( $url['fragment'] ) ? '#' . $url['fragment'] : '' ), 'label' => html_entity_decode( $item->title, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}
	}
	if ( ! $items ) {
		foreach ( array( '/o-nas' => 'О нас', '/uslugi' => 'Услуги', '/motocikly' => 'Мотоциклы', '/proekty' => 'Наши проекты', '/v-nalichii' => 'В наличии', '/process' => 'Процесс', '/kontakty' => 'Контакты' ) as $href => $label ) {
			$items[] = array( 'href' => $href, 'label' => $label );
		}
	}
	foreach ( $items as &$item ) {
		if ( '/uslugi' === $item['href'] ) {
			$item['menu'] = 'services';
		} elseif ( '/motocikly' === $item['href'] ) {
			$item['menu'] = 'styles';
		}
	}
	return $items;
}

/** Everything the templates show, built from the database. */
function bbc_build_content() {
	$photos = new BBC_Photos();
	$posts  = array();
	$ids    = array();
	foreach ( array( 'bb_project', 'bb_service', 'bb_style', 'bb_stock' ) as $type ) {
		$posts[ $type ] = bbc_posts( $type );
		foreach ( $posts[ $type ] as $post ) {
			$ids = array_merge( $ids, bbc_gallery( $post->ID ), array( (int) bbc_meta( $post->ID, 'video', 0 ) ) );
		}
	}
	BBC_Photos::prime( $ids );

	$slug_of = static function ( $list ) {
		$out = array();
		foreach ( $list as $post ) {
			$out[ $post->ID ] = $post->post_name;
		}
		return $out;
	};
	$project_slugs = $slug_of( $posts['bb_project'] );
	$style_slugs   = $slug_of( $posts['bb_style'] );

	$projects = array();
	foreach ( $posts['bb_project'] as $post ) {
		$gallery = array();
		foreach ( bbc_gallery( $post->ID ) as $id ) {
			list( $w, $h ) = $photos->size( $id );
			$gallery[]     = array( 'src' => $photos->key( $id ), 'w' => $w, 'h' => $h );
		}
		$year = (string) bbc_meta( $post->ID, 'year' );
		if ( ! $gallery ) {
			continue; // A project without a photo has nothing to show on a card.
		}
		$projects[] = array(
			'slug'    => $post->post_name,
			'name'    => $post->post_title,
			'brand'   => (string) bbc_meta( $post->ID, 'brand' ),
			'style'   => $style_slugs[ (int) bbc_meta( $post->ID, 'style', 0 ) ] ?? null,
			'year'    => '' === $year ? null : ( is_numeric( $year ) ? (int) $year : $year ),
			'specs'   => array_map(
				static function ( $row ) {
					return array( (string) ( $row['value'] ?? '' ), (string) ( $row['unit'] ?? '' ), (string) ( $row['label'] ?? '' ) );
				},
				array_values( (array) bbc_meta( $post->ID, 'specs', array() ) )
			),
			'works'   => array_values( (array) bbc_meta( $post->ID, 'works', array() ) ),
			'story'   => bbc_story( $post ),
			'post'    => (string) bbc_meta( $post->ID, 'post' ),
			'clip'    => bbc_clip( $post->ID, $post->post_title ),
			'gallery' => $gallery,
		);
	}

	$services     = array();
	$service_faq  = array();
	foreach ( $posts['bb_service'] as $post ) {
		$x      = bbc_meta( $post->ID, 'spot_x' );
		$y      = bbc_meta( $post->ID, 'spot_y' );
		$spot   = null;
		if ( '' !== $x && '' !== $y ) {
			$up   = (float) $y < 50;
			$spot = array( bbc_number( $x ), bbc_number( $y ), bbc_number( bbc_meta( $post->ID, 'spot_lx', $x ) ), bbc_number( bbc_meta( $post->ID, 'spot_ly', $up ? 12 : 85 ) ), (string) bbc_meta( $post->ID, 'spot_side', $up ? 't' : 'b' ) );
		}
		$linked = array();
		foreach ( (array) bbc_meta( $post->ID, 'projects', array() ) as $id ) {
			if ( isset( $project_slugs[ (int) $id ] ) ) {
				$linked[] = $project_slugs[ (int) $id ];
			}
		}
		$thumb      = (int) get_post_thumbnail_id( $post );
		$services[] = array(
			'slug'     => $post->post_name,
			'name'     => $post->post_title,
			'short'    => (string) bbc_meta( $post->ID, 'short' ),
			'lead'     => (string) bbc_meta( $post->ID, 'lead' ),
			'points'   => array_values( (array) bbc_meta( $post->ID, 'points', array() ) ),
			'photo'    => $photos->key( $thumb ),
			'gallery'  => array_map( array( $photos, 'key' ), array_values( array_filter( array_map( 'absint', (array) bbc_meta( $post->ID, 'gallery', array() ) ) ) ) ),
			'spot'     => $spot,
			'pin'      => (string) bbc_meta( $post->ID, 'pin', $post->post_title ),
			'projects' => $linked,
			'clip'     => bbc_clip( $post->ID, (string) bbc_meta( $post->ID, 'video_title' ) ),
		);
		$qa = bbc_qa( bbc_meta( $post->ID, 'faq', array() ) );
		if ( $qa ) {
			$service_faq[ $post->post_name ] = $qa;
		}
	}

	$styles    = array();
	$style_faq = array();
	foreach ( $posts['bb_style'] as $post ) {
		$author   = (string) bbc_meta( $post->ID, 'credit_author' );
		$styles[] = array(
			'slug'   => $post->post_name,
			'name'   => $post->post_title,
			'lead'   => (string) bbc_meta( $post->ID, 'lead' ),
			'traits' => array_map(
				static function ( $row ) {
					return array( (string) ( $row['term'] ?? '' ), (string) ( $row['value'] ?? '' ) );
				},
				array_values( (array) bbc_meta( $post->ID, 'traits', array() ) )
			),
			'image'  => $photos->key( get_post_thumbnail_id( $post ) ),
			'credit' => $author ? array(
				'author'     => $author,
				'page'       => (string) bbc_meta( $post->ID, 'credit_page' ),
				'license'    => (string) bbc_meta( $post->ID, 'credit_license' ),
				'licenseUrl' => (string) bbc_meta( $post->ID, 'credit_url' ),
			) : null,
		);
		$qa = bbc_qa( bbc_meta( $post->ID, 'faq', array() ) );
		$style_faq[ $post->post_name ] = $qa ? $qa : bbc_qa( bbc_list( 'faq' ) );
	}

	$stock = array();
	foreach ( $posts['bb_stock'] as $post ) {
		$gallery = bbc_gallery( $post->ID );
		if ( ! $gallery ) {
			continue;
		}
		$link    = (string) bbc_meta( $post->ID, 'post' );
		$stock[] = array(
			'slug'   => $post->post_name,
			'name'   => $post->post_title,
			'kind'   => 'donor' === bbc_meta( $post->ID, 'kind' ) ? 'donor' : 'project',
			'active' => ! bbc_meta( $post->ID, 'sold' ),
			'year'   => bbc_number( bbc_meta( $post->ID, 'year', 0 ) ),
			'km'     => bbc_number( bbc_meta( $post->ID, 'km', 0 ) ),
			'price'  => bbc_number( bbc_meta( $post->ID, 'price', 0 ) ),
			'date'   => (string) bbc_meta( $post->ID, 'date', get_post_time( 'Y-m-d', false, $post ) ),
			'photos' => array_map( array( $photos, 'key' ), $gallery ),
			'text'   => (string) bbc_meta( $post->ID, 'text' ),
			'works'  => array_values( (array) bbc_meta( $post->ID, 'works', array() ) ),
			'post'   => $link ? preg_replace( '~^.*/~', '', untrailingslashit( $link ) ) : '',
		);
	}

	$videos = array();
	foreach ( (array) get_option( 'bbc_videos', array() ) as $i => $v ) {
		$src = empty( $v['video'] ) ? '' : wp_get_attachment_url( (int) $v['video'] );
		if ( $src ) {
			$videos[] = array(
				'id'       => 'v' . $i,
				'title'    => (string) ( $v['title'] ?? '' ),
				'duration' => (string) ( $v['duration'] ?? '' ),
				'post'     => (string) ( $v['post'] ?? '' ),
				'src'      => $src,
				'poster'   => empty( $v['poster'] ) ? '' : (string) wp_get_attachment_url( (int) $v['poster'] ),
			);
		}
	}

	$showcase = array();
	foreach ( (array) bbc_image( 'showcase' ) as $row ) {
		if ( ! empty( $row['project'] ) && ! empty( $row['photo'] ) && isset( $project_slugs[ (int) $row['project'] ] ) ) {
			$showcase[] = array( 'slug' => $project_slugs[ (int) $row['project'] ], 'photo' => $photos->key( $row['photo'] ) );
		}
	}
	$tiles = array();
	foreach ( (array) bbc_image( 'tiles' ) as $id ) {
		if ( isset( $project_slugs[ (int) $id ] ) ) {
			$tiles[] = $project_slugs[ (int) $id ];
		}
	}
	$photos->alias( '/images/photos/home/24', (int) bbc_image( 'home' ) );
	$photos->alias( '/images/photos/home/11', (int) bbc_image( 'about' ) );
	$photos->alias( '/images/photos/home/26', (int) bbc_image( 'philosophy' ) );

	$c       = bbc_contacts();
	$query   = rawurlencode( trim( $c['postal'] . ', ' . $c['address'], ', ' ) );
	$phones  = array_map(
		static function ( $p ) {
			return array(
				'name'     => (string) ( $p['name'] ?? '' ),
				'phone'    => (string) ( $p['phone'] ?? '' ),
				'href'     => 'tel:' . preg_replace( '/[^\d+]/', '', (string) ( $p['phone'] ?? '' ) ),
				'telegram' => ltrim( (string) ( $p['telegram'] ?? '' ), '@' ),
			);
		},
		array_values( $c['phones'] )
	);
	$process = array_map(
		static function ( $s ) {
			return array( 'title' => (string) ( $s['title'] ?? '' ), 'text' => (string) ( $s['text'] ?? '' ), 'short' => (string) ( $s['short'] ?? '' ) );
		},
		array_values( bbc_list( 'process' ) )
	);

	return array(
		'contacts'   => array(
			'phones'       => $phones,
			'email'        => $c['email'],
			'channel'      => array( 'name' => 'Telegram-канал', 'href' => $c['channel_url'], 'handle' => $c['channel_handle'] ),
			'address'      => $c['address'],
			'addressShort' => $c['address_short'],
			'postal'       => $c['postal'],
			'hours'        => $c['hours'],
			'hoursShort'   => $c['hours_short'],
			'legal'        => $c['legal'],
		),
		'mapLinks'   => array(
			'yandex' => $c['yandex'] ? $c['yandex'] : 'https://yandex.ru/maps/?text=' . $query,
			'google' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $c['address'] ),
			'dgis'   => 'https://2gis.ru/moscow/search/' . rawurlencode( $c['address'] ),
			'widget' => 'https://yandex.ru/map-widget/v1/?z=15&text=' . $query,
		),
		'nav'        => bbc_nav(),
		'services'   => $services,
		'styles'     => $styles,
		'projects'   => $projects,
		'stock'      => $stock,
		'videos'     => $videos,
		'process'    => $process,
		'advantages' => array_values( bbc_list( 'advantages' ) ),
		'reviews'    => array_values( bbc_list( 'reviews' ) ),
		'faq'        => bbc_qa( bbc_list( 'faq' ) ),
		'processFaq' => bbc_qa( bbc_list( 'process_faq' ) ),
		'stockFaq'   => bbc_qa( bbc_list( 'stock_faq' ) ),
		'serviceFaq' => $service_faq,
		'styleFaq'   => $style_faq,
		'showcase'   => $showcase,
		'tiles'      => $tiles,
		'texts'      => bbc_changed_texts(),
		'photos'     => $photos->all(),
	);
}

/** Content with a cache that lives until something is edited. */
function bbc_content() {
	static $content = null;
	if ( null === $content ) {
		$key    = 'bbc_content_' . md5( BBC_VERSION . home_url() . ( is_ssl() ? 's' : '' ) );
		$cached = get_transient( $key );
		if ( ! is_array( $cached ) ) {
			$cached = bbc_build_content();
			set_transient( $key, $cached, DAY_IN_SECONDS );
		}
		$content = $cached;
	}
	return $content;
}

/** Forgets the cached content. */
function bbc_flush_content() {
	foreach ( array( '', 's' ) as $ssl ) {
		delete_transient( 'bbc_content_' . md5( BBC_VERSION . home_url() . $ssl ) );
	}
}
/** Forgets it once, after everything the request changes is saved. */
function bbc_flush_later( $value = null ) {
	static $queued = false;
	if ( ! $queued ) {
		$queued = true;
		add_action( 'shutdown', 'bbc_flush_content' );
	}
	return $value;
}
foreach ( array( 'save_post', 'deleted_post', 'trashed_post', 'untrashed_post', 'edit_attachment', 'delete_attachment', 'wp_update_nav_menu', 'switch_theme', 'updated_post_meta', 'added_post_meta', 'deleted_post_meta', 'wp_generate_attachment_metadata' ) as $bbc_hook ) {
	add_filter( $bbc_hook, 'bbc_flush_later' );
}
foreach ( array( 'updated_option', 'added_option' ) as $bbc_hook ) {
	add_action(
		$bbc_hook,
		static function ( $option ) {
			if ( 0 === strpos( $option, 'bbc_' ) || in_array( $option, array( 'home', 'siteurl', 'permalink_structure' ), true ) ) {
				bbc_flush_later();
			}
		}
	);
}
