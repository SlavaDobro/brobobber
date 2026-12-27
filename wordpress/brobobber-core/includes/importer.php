<?php
/**
 * One-time import of the site's content and media. Safe to repeat: what already exists is kept,
 * so edits made in the admin are never overwritten.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

const BBC_REMOTE_MEDIA = 'https://slavadobro.github.io/brobobber';

/** Folder with the unpacked media pack. */
function bbc_import_dir() {
	return trailingslashit( wp_get_upload_dir()['basedir'] ) . 'brobobber-import/';
}

/** Attachment ids by media pack path. */
function bbc_media_map() {
	return (array) get_option( 'bbc_media_map', array() );
}

/**
 * Address of a media file on the published static site.
 *
 * @param string $rel Media pack path.
 */
function bbc_remote_url( $rel ) {
	if ( 0 === strpos( $rel, 'photos/' ) ) {
		return BBC_REMOTE_MEDIA . '/images/' . preg_replace( '/\.webp$/', '-1600.webp', $rel );
	}
	return BBC_REMOTE_MEDIA . ( 0 === strpos( $rel, 'video/' ) ? '/' : '/images/' ) . $rel;
}

/**
 * Imports one media file into the Media Library.
 *
 * @param string $rel Media pack path.
 * @return int|WP_Error Attachment id.
 */
function bbc_import_file( $rel ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$local = bbc_import_dir() . $rel;
	if ( ! is_readable( $local ) ) {
		$local = BBC_DIR . 'data/media/' . $rel; // Photos newer than the media pack come with the plugin.
	}
	if ( is_readable( $local ) ) {
		$tmp = wp_tempnam( basename( $rel ) );
		if ( ! $tmp || ! copy( $local, $tmp ) ) {
			return new WP_Error( 'copy', 'Не удалось прочитать ' . $rel );
		}
	} else {
		$tmp = download_url( bbc_remote_url( $rel ), 120 );
		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}
	}
	$file = array(
		'name'     => 'brobobber-' . str_replace( '/', '-', $rel ),
		'tmp_name' => $tmp,
	);
	$id = media_handle_sideload( $file, 0 );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return $id;
	}
	update_post_meta( $id, '_bb_source', $rel );
	return $id;
}

/**
 * Imports media files for up to the given number of seconds.
 *
 * @param int $budget Seconds.
 * @return array Progress.
 */
function bbc_import_media_batch( $budget = 15 ) {
	$list   = bbc_seed()['media'] ?? array();
	$map    = bbc_media_map();
	$start  = microtime( true );
	$errors = array();
	foreach ( $list as $rel ) {
		if ( ! empty( $map[ $rel ] ) && get_post( $map[ $rel ] ) ) {
			continue;
		}
		$id = bbc_import_file( $rel );
		if ( is_wp_error( $id ) ) {
			$errors[] = $rel . ': ' . $id->get_error_message();
			break;
		}
		$map[ $rel ] = $id;
		update_option( 'bbc_media_map', $map, false );
		if ( microtime( true ) - $start > $budget ) {
			break;
		}
	}
	$done = count( array_intersect( $list, array_keys( $map ) ) );
	return array( 'done' => $done, 'total' => count( $list ), 'errors' => $errors );
}

/**
 * Finds a post by slug or creates it.
 *
 * @param string $type  Post type.
 * @param string $slug  Slug.
 * @param array  $args  Post fields.
 * @param array  $meta  Meta without the _bb_ prefix.
 * @param int    $thumb Featured image.
 * @return int Post id.
 */
function bbc_upsert( $type, $slug, $args, $meta = array(), $thumb = 0 ) {
	$found = get_posts( array( 'post_type' => $type, 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $found ) {
		// Edited content stays; only the fields a newer version of the plugin added are filled in.
		foreach ( $meta as $key => $value ) {
			if ( array() !== $value && '' !== $value && null !== $value && 0 !== $value && ! metadata_exists( 'post', $found[0], '_bb_' . $key ) ) {
				update_post_meta( $found[0], '_bb_' . $key, wp_slash( $value ) );
			}
		}
		return (int) $found[0];
	}
	$id = wp_insert_post( array_merge( array( 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ), wp_slash( $args ) ) );
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	foreach ( $meta as $key => $value ) {
		if ( array() !== $value && '' !== $value && null !== $value && 0 !== $value ) {
			update_post_meta( $id, '_bb_' . $key, wp_slash( $value ) );
		}
	}
	if ( $thumb ) {
		set_post_thumbnail( $id, $thumb );
	}
	return (int) $id;
}

/** Creates pages, content, menu and settings once the media is in the library. */
function bbc_import_content() {
	$seed = bbc_seed();
	$map  = bbc_media_map();
	$img  = static function ( $rel ) use ( $map ) {
		return (int) ( $map[ $rel ] ?? 0 );
	};
	$imgs = static function ( $list ) use ( $img ) {
		return array_values( array_filter( array_map( $img, (array) $list ) ) );
	};

	// Set through the rewrite object: the new rules must apply within this same request.
	global $wp_rewrite;
	if ( ! get_option( 'permalink_structure' ) ) {
		$wp_rewrite->set_permalink_structure( '/%postname%' );
	}

	$style_ids = array();
	foreach ( $seed['styles'] as $i => $s ) {
		$traits = array_map(
			static function ( $t ) {
				return array( 'term' => $t[0], 'value' => $t[1] );
			},
			$s['traits']
		);
		$credit = $s['credit'] ?? array();
		$style_ids[ $s['slug'] ] = bbc_upsert(
			'bb_style',
			$s['slug'],
			array( 'post_title' => $s['name'], 'menu_order' => $i ),
			array(
				'lead'           => $s['lead'],
				'traits'         => $traits,
				'credit_author'  => $credit['author'] ?? '',
				'credit_page'    => $credit['page'] ?? '',
				'credit_license' => $credit['license'] ?? '',
				'credit_url'     => $credit['licenseUrl'] ?? '',
				'faq'            => $s['faq'],
			),
			$img( $s['image'] )
		);
	}

	$videos = array();
	foreach ( $seed['videos'] as $v ) {
		$videos[ $v['id'] ] = array(
			'title'    => $v['title'],
			'duration' => $v['duration'],
			'post'     => $v['post'],
			'video'    => $img( $v['src'] ),
			'poster'   => $img( $v['poster'] ),
		);
	}
	if ( false === get_option( 'bbc_videos', false ) ) {
		update_option( 'bbc_videos', array_values( $videos ) );
	}
	$video_by_post = array();
	foreach ( $videos as $v ) {
		$video_by_post[ $v['post'] ] = $v['video'];
	}

	$project_ids = array();
	foreach ( $seed['projects'] as $i => $p ) {
		$story = array_map(
			static function ( $paragraph ) {
				return '<p>' . esc_html( $paragraph ) . '</p>';
			},
			(array) ( $p['story'] ?? array() )
		);
		$specs = array_map(
			static function ( $s ) {
				return array( 'value' => $s[0], 'unit' => $s[1] ?? '', 'label' => $s[2] ?? '' );
			},
			(array) ( $p['specs'] ?? array() )
		);
		$gallery = $imgs( $p['gallery'] );
		$post    = $p['post'] ?? '';
		$project_ids[ $p['slug'] ] = bbc_upsert(
			'bb_project',
			$p['slug'],
			array( 'post_title' => $p['name'], 'post_content' => implode( "\n\n", $story ), 'menu_order' => $i ),
			array(
				'gallery' => $gallery,
				'brand'   => $p['brand'] ?? '',
				'style'   => $style_ids[ $p['style'] ?? '' ] ?? 0,
				'year'    => isset( $p['year'] ) ? (string) $p['year'] : '',
				'works'   => $p['works'] ?? array(),
				'specs'   => $specs,
				'post'    => $post,
				'video'   => $video_by_post[ $post ] ?? 0,
			),
			$gallery[0] ?? 0
		);
		foreach ( $gallery as $attachment ) {
			if ( ! get_post_meta( $attachment, '_wp_attachment_image_alt', true ) ) {
				update_post_meta( $attachment, '_wp_attachment_image_alt', wp_slash( $p['name'] ) );
			}
		}
	}

	foreach ( $seed['services'] as $i => $s ) {
		$linked = array_values( array_filter( array_map( static function ( $slug ) use ( $project_ids ) { return $project_ids[ $slug ] ?? 0; }, $s['projects'] ) ) );
		$video  = $s['video'] ? ( $videos[ $s['video'] ] ?? array() ) : array();
		bbc_upsert(
			'bb_service',
			$s['slug'],
			array( 'post_title' => $s['name'], 'menu_order' => $i ),
			array(
				'short'       => $s['short'],
				'lead'        => $s['lead'],
				'points'      => $s['points'],
				'gallery'     => $imgs( $s['gallery'] ),
				'video'       => $video['video'] ?? 0,
				'video_title' => $video['title'] ?? '',
				'video_post'  => $video['post'] ?? '',
				'projects'    => $linked,
				'spot_x'      => $s['spot'] ? (string) $s['spot'][0] : '',
				'spot_y'      => $s['spot'] ? (string) $s['spot'][1] : '',
				'spot_lx'     => $s['spot'] ? (string) $s['spot'][2] : '',
				'spot_ly'     => $s['spot'] ? (string) $s['spot'][3] : '',
				'spot_side'   => $s['spot'] ? (string) $s['spot'][4] : '',
				'pin'         => $s['pin'],
				'faq'         => $s['faq'],
				'note'         => $s['note'] ?? '',
				'phones'       => $s['phones'] ?? array(),
				'clip_heading' => $s['clip_heading'] ?? '',
			),
			$img( $s['photo'] )
		);
	}

	foreach ( $seed['stock'] as $i => $b ) {
		$gallery = $imgs( $b['photos'] );
		bbc_upsert(
			'bb_stock',
			$b['slug'],
			array( 'post_title' => $b['name'], 'menu_order' => $i ),
			array(
				'gallery'    => $gallery,
				'status'     => $b['status'],
				'kind'       => $b['kind'],
				'place'      => $b['place'],
				'price'      => $b['price'] ? (string) $b['price'] : '',
				'sold_price' => empty( $b['sold'] ) ? '' : (string) $b['sold'],
				'year'       => (string) $b['year'],
				'km'         => $b['km'] ? (string) $b['km'] : '',
				'km_note'    => $b['kmNote'] ?? '',
				'text'       => $b['text'],
				'works'      => $b['works'],
				'works_title' => $b['worksTitle'] ?? '',
				'date'       => $b['date'],
				'post'       => empty( $b['post'] ) ? '' : $seed['contacts']['channel']['href'] . '/' . $b['post'],
				'ad'         => $b['ad'] ?? '',
			),
			$gallery[0] ?? 0
		);
	}

	foreach ( $seed['models'] as $i => $m ) {
		$builds = array();
		foreach ( $m['builds'] as $slug ) {
			if ( ! empty( $project_ids[ $slug ] ) ) {
				$builds[] = array( 'project' => $project_ids[ $slug ] );
			}
		}
		$tuning = array_map(
			static function ( $group ) {
				return array( 'group' => $group[0], 'items' => $group[1] );
			},
			$m['tuning']
		);
		bbc_upsert( 'bb_model', $m['slug'], array( 'post_title' => $m['name'], 'menu_order' => $i ), array( 'builds' => $builds, 'tuning' => $tuning, 'note' => $m['note'] ) );
	}

	$promo = (array) get_option( 'bbc_promo', array() );
	if ( empty( $promo['video'] ) ) {
		$promo['video']  = $img( $seed['promo']['video'] );
		$promo['poster'] = $img( $seed['promo']['poster'] );
	}
	if ( empty( $promo['chapters'] ) ) {
		$promo['chapters'] = array_map(
			static function ( $c ) use ( $img ) {
				return array( 'title' => $c['title'], 'at' => $c['at'], 'end' => $c['end'], 'thumb' => $img( $c['thumb'] ) );
			},
			$seed['promo']['chapters']
		);
	}
	update_option( 'bbc_promo', $promo );

	// The "idea" slider and the model range; rows the owner already edited are kept.
	$pid    = static function ( $slug ) use ( $project_ids ) {
		return $slug ? ( $project_ids[ $slug ] ?? 0 ) : 0;
	};
	$blocks = (array) get_option( 'bbc_blocks', array() );
	if ( empty( $blocks['idea'] ) ) {
		$blocks['idea'] = array_map(
			static function ( $b ) use ( $img, $pid ) {
				return array( 'name' => $b['name'], 'short' => $b['short'], 'project' => $pid( $b['slug'] ), 'drawing' => $img( $b['drawing'] ), 'bike' => $img( $b['bike'] ), 'thumb' => $img( $b['thumb'] ) );
			},
			$seed['idea']
		);
	}
	if ( empty( $blocks['range_builds'] ) ) {
		$blocks['range_builds'] = array_map(
			static function ( $b ) use ( $img, $pid ) {
				return array( 'name' => $b['name'], 'note' => $b['note'], 'paint' => $b['paint'], 'photo' => $img( $b['photo'] ), 'project' => $pid( $b['slug'] ) );
			},
			$seed['range']['builds']
		);
	}
	if ( empty( $blocks['range_models'] ) ) {
		$blocks['range_models'] = array_map(
			static function ( $m ) use ( $pid ) {
				return array( 'brand' => $m['brand'], 'name' => $m['name'], 'project' => $pid( $m['slug'] ), 'soon' => $m['soon'] );
			},
			$seed['range']['models']
		);
	}
	update_option( 'bbc_blocks', $blocks );

	$pages = array(
		'glavnaya' => array( 'Главная', '', '' ),
		'o-nas'    => array( 'О нас', '', 'templates/about.php' ),
		'v-nalichii' => array( 'В наличии', '', 'templates/stock.php' ),
		'process'  => array( 'Процесс', '', 'templates/process.php' ),
		'kontakty' => array( 'Контакты', '', 'templates/contacts.php' ),
		'garantiya' => array( 'Гарантия', '', 'templates/warranty.php' ),
		'politika' => array( 'Политика обработки персональных данных', bbc_legal_policy_html(), '' ),
	);
	$page_ids = array();
	foreach ( $pages as $slug => $page ) {
		$page_ids[ $slug ] = bbc_upsert( 'page', $slug, array( 'post_title' => $page[0], 'post_content' => $page[1] ) );
		if ( $page[2] && $page_ids[ $slug ] ) {
			update_post_meta( $page_ids[ $slug ], '_wp_page_template', $page[2] );
		}
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['glavnaya'] );
	update_option( 'wp_page_for_privacy_policy', $page_ids['politika'] );
	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) || '' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Кастом-ателье мотоциклов в Москве' );
	}

	$saved = get_option( 'bbc_images', array() );
	$i     = $seed['images'];
	update_option(
		'bbc_images',
		array_merge(
			array(
				'hero'        => $img( $i['hero'] ),
				'master'      => $img( $i['master'] ),
				'about'       => $img( $i['about'] ),
				'philosophy'  => $img( $i['philosophy'] ),
				'tiles'      => array_values( array_filter( array_map( static function ( $slug ) use ( $project_ids ) { return $project_ids[ $slug ] ?? 0; }, $i['tiles'] ) ) ),
				'showcase'   => array_map(
					static function ( $slide ) use ( $project_ids, $img ) {
						return array( 'project' => $project_ids[ $slide['slug'] ] ?? 0, 'photo' => $img( $slide['photo'] ) );
					},
					$i['showcase']
				),
			),
			is_array( $saved ) ? array_filter( $saved ) : array()
		)
	);

	bbc_import_menu( $page_ids );
	bbc_register_content_types();
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	flush_rewrite_rules( true );
	update_option( 'bbc_import_done', time() );
}

/**
 * Creates the main menu when the site has none in that place.
 *
 * @param array $pages Page ids by slug.
 */
function bbc_import_menu( $pages ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations['primary'] ) ) {
		return;
	}
	$menu = wp_get_nav_menu_object( 'Главное меню' );
	if ( $menu ) {
		$id = (int) $menu->term_id;
	} else {
		$id    = wp_create_nav_menu( 'Главное меню' );
		$items = array(
			array( 'page', $pages['o-nas'], 'О нас' ),
			array( 'archive', 'bb_service', 'Услуги' ),
			array( 'archive', 'bb_style', 'Мотоциклы' ),
			array( 'page', $pages['v-nalichii'], 'В продаже' ),
			array( 'archive', 'bb_project', 'Наши проекты' ),
			array( 'page', $pages['process'], 'Процесс' ),
			array( 'page', $pages['kontakty'], 'Контакты' ),
		);
		foreach ( $items as $n => $item ) {
			$args = array( 'menu-item-title' => $item[2], 'menu-item-status' => 'publish', 'menu-item-position' => $n + 1 );
			if ( 'page' === $item[0] ) {
				$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $item[1] );
			} else {
				$args += array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => $item[1] );
			}
			wp_update_nav_menu_item( $id, 0, $args );
		}
	}
	$locations['primary'] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/** Address of a menu item inside the site, without the closing slash. */
function bbc_menu_path( $item ) {
	return untrailingslashit( (string) wp_parse_url( $item->url, PHP_URL_PATH ) );
}

/**
 * Version 2.6.3: the bikes for sale get their own item in the main menu, right after "Мотоциклы".
 * Runs once, so an item that the owner deletes later stays deleted.
 */
function bbc_menu_sale_item() {
	if ( get_option( 'bbc_menu_sale' ) || ! get_option( 'bbc_import_done' ) ) {
		return;
	}
	$menu = (int) ( get_nav_menu_locations()['primary'] ?? 0 );
	$page = get_page_by_path( 'v-nalichii' );
	if ( ! $menu || ! wp_get_nav_menu_object( $menu ) || ! $page || 'publish' !== $page->post_status ) {
		return;
	}
	// add_option() succeeds for one visitor only: two at once cannot add the item twice.
	if ( ! add_option( 'bbc_menu_sale', BBC_VERSION ) ) {
		return;
	}

	// The page itself is now called "Мотоциклы в продаже": one answer on the site names it.
	$service = get_page_by_path( 'dopolnitelnye', OBJECT, 'bb_service' );
	$faq     = $service ? bbc_meta( $service->ID, 'faq', array() ) : array();
	if ( is_array( $faq ) && false !== strpos( (string) wp_json_encode( $faq, JSON_UNESCAPED_UNICODE ), '«Мотоциклы в наличии»' ) ) {
		array_walk_recursive(
			$faq,
			static function ( &$text ) {
				$text = is_string( $text ) ? str_replace( '«Мотоциклы в наличии»', '«Мотоциклы в продаже»', $text ) : $text;
			}
		);
		update_post_meta( $service->ID, '_bb_faq', wp_slash( $faq ) );
	}

	$items = (array) wp_get_nav_menu_items( $menu );
	$after = null;
	foreach ( $items as $item ) {
		if ( ( 'page' === $item->object && (int) $item->object_id === $page->ID ) || '/v-nalichii' === substr( bbc_menu_path( $item ), -11 ) ) {
			if ( 'В наличии' === $item->title ) {
				wp_update_post( array( 'ID' => $item->ID, 'post_title' => 'В продаже' ) );
			}
			return;
		}
		if ( ! $item->menu_item_parent && '/motocikly' === substr( bbc_menu_path( $item ), -10 ) ) {
			$after = $item;
		}
	}

	$place = $items ? max( wp_list_pluck( $items, 'menu_order' ) ) : 0;
	if ( $after ) {
		$place = $after->menu_order;
		foreach ( $items as $item ) { // Its own sub-items stay with it.
			if ( (int) $item->menu_item_parent === (int) $after->ID ) {
				$place = max( $place, $item->menu_order );
			}
		}
		foreach ( $items as $item ) {
			if ( $item->menu_order > $place ) {
				wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $item->menu_order + 1 ) );
			}
		}
	}
	wp_update_nav_menu_item(
		$menu,
		0,
		array(
			'menu-item-title'     => 'В продаже',
			'menu-item-type'      => 'post_type',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page->ID,
			'menu-item-position'  => $place + 1,
			'menu-item-status'    => 'publish',
		)
	);
}
add_action( 'init', 'bbc_menu_sale_item', 30 );

// If the theme is activated after the import, it still gets the main menu.
add_action(
	'after_switch_theme',
	static function () {
		if ( ! get_option( 'bbc_import_done' ) ) {
			return;
		}
		$pages = array();
		foreach ( array( 'o-nas', 'v-nalichii', 'process', 'kontakty' ) as $slug ) {
			$page           = get_page_by_path( $slug );
			$pages[ $slug ] = $page ? $page->ID : 0;
		}
		if ( array_filter( $pages ) === $pages ) {
			bbc_import_menu( $pages );
		}
	}
);

/** Prints the import tab. */
function bbc_import_screen() {
	$list  = bbc_seed()['media'] ?? array();
	$done  = count( array_intersect( $list, array_keys( bbc_media_map() ) ) );
	$local = is_dir( bbc_import_dir() );
	?>
	<div class="bbc-box bbc-import">
		<h2>Импорт материалов сайта</h2>
		<p>Добавит <?php $bbc_s = bbc_seed(); echo esc_html( count( $bbc_s['projects'] ) . ' проекта в ' . count( $bbc_s['models'] ) . ' моделях, ' . count( $bbc_s['services'] ) . ' услуг, ' . count( $bbc_s['styles'] ) . ' стилей, ' . count( $bbc_s['stock'] ) . ' мотоциклов в наличии' ); ?>, тексты, ролики, меню и страницы, а <?php echo count( $list ) > 0 ? esc_html( count( $list ) . ' фото и видео' ) : 'медиафайлы'; ?> загрузит в медиабиблиотеку. Уже созданное и отредактированное не перезаписывается, импорт можно запускать повторно.</p>
		<p><strong>Источник файлов:</strong>
			<?php if ( $local ) : ?>
				папка <code>wp-content/uploads/brobobber-import</code>
			<?php else : ?>
				опубликованный сайт <code><?php echo esc_html( BBC_REMOTE_MEDIA ); ?></code>. Если хостинг не может его скачать, распакуйте <code>brobobber-media.zip</code> в <code>wp-content/uploads/brobobber-import</code>.
			<?php endif; ?>
		</p>
		<?php if ( get_option( 'bbc_import_done' ) ) : ?>
			<p class="bbc-ok">Импорт уже выполнен.</p>
		<?php endif; ?>
		<progress id="bbc-progress" max="<?php echo (int) count( $list ); ?>" value="<?php echo (int) $done; ?>"></progress>
		<p id="bbc-status"><?php echo esc_html( $done . ' из ' . count( $list ) . ' файлов' ); ?></p>
		<button type="button" class="button button-primary button-hero" id="bbc-run"><?php echo get_option( 'bbc_import_done' ) ? 'Запустить ещё раз' : 'Импортировать'; ?></button>
	</div>
	<?php
}

add_action(
	'wp_ajax_bbc_import',
	static function () {
		check_ajax_referer( 'bbc_import', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Недостаточно прав.' ), 403 );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
		$progress = bbc_import_media_batch();
		if ( $progress['errors'] ) {
			wp_send_json_error( array_merge( $progress, array( 'message' => $progress['errors'][0] ) ) );
		}
		if ( $progress['done'] >= $progress['total'] ) {
			bbc_import_content();
			$progress['finished'] = true;
		}
		wp_send_json_success( $progress );
	}
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'brobobber import',
		static function () {
			do {
				$progress = bbc_import_media_batch( 30 );
				if ( $progress['errors'] ) {
					WP_CLI::error( $progress['errors'][0] );
				}
				WP_CLI::log( $progress['done'] . ' / ' . $progress['total'] );
			} while ( $progress['done'] < $progress['total'] );
			bbc_import_content();
			WP_CLI::success( 'Импорт завершён.' );
		}
	);
}
