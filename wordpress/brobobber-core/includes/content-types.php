<?php
/**
 * Projects, services and motorcycle styles.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** Registers the public content types; their addresses match the original site. */
function bbc_register_content_types() {
	$types = array(
		'bb_project' => array( 'Проекты', 'Проект', 'proekty', 'dashicons-format-gallery', array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ),
		'bb_service' => array( 'Услуги', 'Услуга', 'uslugi', 'dashicons-admin-tools', array( 'title', 'thumbnail', 'page-attributes' ) ),
		'bb_style'   => array( 'Стили мотоциклов', 'Стиль', 'motocikly', 'dashicons-star-filled', array( 'title', 'thumbnail', 'page-attributes' ) ),
		'bb_stock'   => array( 'В наличии', 'Мотоцикл в наличии', '', 'dashicons-tag', array( 'title', 'page-attributes' ) ),
		// Projects grouped by model: one card and one page (/proekty/<model>) for all builds on the same model.
		'bb_model'   => array( 'Модели', 'Модель', '', 'dashicons-screenoptions', array( 'title', 'page-attributes' ) ),
	);
	$position = 21;
	foreach ( $types as $type => $t ) {
		register_post_type(
			$type,
			array(
				'labels'        => array(
					'name'               => $t[0],
					'singular_name'      => $t[1],
					'menu_name'          => $t[0],
					'add_new'            => 'Добавить',
					'add_new_item'       => 'Добавить: ' . mb_strtolower( $t[1] ),
					'edit_item'          => 'Редактировать: ' . mb_strtolower( $t[1] ),
					'new_item'           => $t[1],
					'view_item'          => 'Открыть на сайте',
					'search_items'       => 'Найти',
					'not_found'          => 'Ничего не найдено',
					'not_found_in_trash' => 'В корзине пусто',
					'all_items'          => 'Все',
					'featured_image'     => 'Главное фото',
					'set_featured_image' => 'Выбрать главное фото',
				),
				// Bikes for sale are shown together on one page; a model's page is served by the theme at /proekty/<slug>.
				'public'             => '' !== $t[2],
				'show_ui'            => true,
				'publicly_queryable' => '' !== $t[2],
				'has_archive'        => $t[2] ? $t[2] : false,
				'rewrite'            => $t[2] ? array( 'slug' => $t[2], 'with_front' => false ) : false,
				'menu_icon'     => $t[3],
				'menu_position' => $position++,
				'supports'      => $t[4],
				'hierarchical'  => false,
			)
		);
	}
}
add_action( 'init', 'bbc_register_content_types' );

// The fields live in classic meta boxes, next to the text editor.
add_filter(
	'use_block_editor_for_post_type',
	static function ( $use, $type ) {
		return in_array( $type, array( 'bb_project', 'bb_service', 'bb_style', 'bb_stock', 'bb_model' ), true ) ? false : $use;
	},
	10,
	2
);

// Lists follow the manual order set in the "Порядок" field.
add_action(
	'pre_get_posts',
	static function ( $query ) {
		if ( ! $query->is_main_query() ) {
			return;
		}
		$type = $query->get( 'post_type' );
		if ( in_array( $type, array( 'bb_project', 'bb_service', 'bb_style', 'bb_stock', 'bb_model' ), true ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
			if ( ! is_admin() ) {
				$query->set( 'posts_per_page', -1 );
			}
		}
	}
);

// The list of bikes for sale shows what matters at a glance.
add_filter(
	'manage_bb_stock_posts_columns',
	static function () {
		return array( 'cb' => '<input type="checkbox">', 'bb_photo' => 'Фото', 'title' => 'Мотоцикл', 'bb_price' => 'Цена', 'bb_kind' => 'Тип', 'bb_state' => 'Статус', 'date' => 'Дата' );
	}
);
add_action(
	'manage_bb_stock_posts_custom_column',
	static function ( $column, $id ) {
		if ( 'bb_photo' === $column ) {
			$photos = bbc_gallery( $id );
			echo $photos ? wp_get_attachment_image( $photos[0], array( 60, 60 ) ) : '';
		} elseif ( 'bb_price' === $column ) {
			$price = (float) bbc_meta( $id, 'price', 0 );
			echo esc_html( $price ? number_format( $price, 0, ',', ' ' ) . ' ₽' : 'по запросу' );
		} elseif ( 'bb_kind' === $column ) {
			$kinds = bbc_stock_kinds();
			echo esc_html( $kinds[ bbc_stock_kind( $id ) ] );
		} elseif ( 'bb_state' === $column ) {
			$status = bbc_stock_status( $id );
			echo 'sale' === $status ? 'в продаже' : ( 'sold' === $status ? 'продан, во вкладке «Продано»' : '<span style="color:#b32d2e">скрыт с сайта</span>' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	10,
	2
);

/**
 * Addresses in Latin letters: «Ducati Скрэмблер» becomes ducati-skrembler, like the imported pages,
 * not a string of %d0%b1 in the address bar. Only when a post or a term is saved.
 */
add_filter(
	'sanitize_title',
	static function ( $title, $raw = '', $context = 'display' ) {
		if ( 'save' !== $context || ! preg_match( '/[а-яё]/iu', (string) $title ) ) {
			return $title;
		}
		$map = array(
			'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y',
			'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f',
			'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
		);
		return strtr( mb_strtolower( (string) $title, 'UTF-8' ), $map );
	},
	9,
	3
);
