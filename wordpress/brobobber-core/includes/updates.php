<?php
/**
 * Moves text edits from a new version of the plugin into a site that is already filled. The import
 * never overwrites anything, so this screen shows every difference as "now / will be" and changes
 * only what the administrator ticks. The previous values are kept and can be put back.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** Name of the latest set of client edits; its rows are ticked in advance. */
const BBC_EDITS = '3.0';

/** What belongs to that set: "type/slug/field". */
function bbc_edits_rows() {
	return array(
		'bb_service/arenda/title',
		'bb_style/skrembler/lead',
		'bb_style/skrembler/image',
		'bb_style/begger/traits',
		'bb_style/maskl/lead',
		// Commission bikes that the first version of the plugin filled in as the workshop's new projects.
		'bb_stock/triumph-bonneville-bobber/kind',
		'bb_stock/harley-davidson-sportster-1200/kind',
		'bb_stock/harley-davidson-heritage-114/kind',
		'list/stock_faq/rows',
	);
}

/** Compared fields by post type: field => label. */
function bbc_update_fields() {
	return array(
		'bb_service' => array( 'title' => 'Название', 'short' => 'Коротко', 'lead' => 'Описание', 'points' => 'Что входит', 'faq' => 'Вопросы' ),
		'bb_style'   => array( 'title' => 'Название', 'lead' => 'Описание', 'traits' => 'Особенности', 'image' => 'Фото', 'faq' => 'Вопросы' ),
		'bb_stock'   => array( 'title' => 'Название', 'kind' => 'Тип', 'place' => 'Где мотоцикл', 'price' => 'Цена', 'year' => 'Год', 'km' => 'Пробег', 'text' => 'Описание', 'works' => 'Что сделано' ),
	);
}

/**
 * A value as plain text, the same for the database and the seed: this is what is compared and shown.
 *
 * @param mixed $value Text, list of texts or rows.
 */
function bbc_update_text( $value ) {
	if ( is_array( $value ) ) {
		$lines = array();
		foreach ( $value as $row ) {
			$lines[] = is_array( $row ) ? implode( ': ', array_map( 'strval', array_values( $row ) ) ) : (string) $row;
		}
		$value = implode( "\n", $lines );
	}
	return trim( str_replace( "\r\n", "\n", (string) $value ) );
}

/**
 * The value stored on this site.
 *
 * @param string $type  Post type or "list".
 * @param int    $id    Post id.
 * @param string $field Field.
 * @param string $slug  List name.
 */
function bbc_update_get( $type, $id, $field, $slug ) {
	if ( 'list' === $type ) {
		return bbc_list( $slug );
	}
	if ( 'title' === $field ) {
		return get_post_field( 'post_title', $id, 'raw' );
	}
	if ( 'image' === $field ) {
		return (int) get_post_thumbnail_id( $id );
	}
	if ( 'kind' === $field ) {
		return bbc_stock_kind( $id );
	}
	return bbc_meta( $id, $field );
}

/**
 * Stores a value.
 *
 * @param string $type  Post type or "list".
 * @param int    $id    Post id.
 * @param string $field Field.
 * @param string $slug  List name.
 * @param mixed  $value Value as it lies in the database.
 */
function bbc_update_put( $type, $id, $field, $slug, $value ) {
	if ( 'list' === $type ) {
		$lists          = (array) get_option( 'bbc_lists', array() );
		$lists[ $slug ] = $value;
		update_option( 'bbc_lists', $lists );
	} elseif ( 'title' === $field ) {
		wp_update_post( array( 'ID' => $id, 'post_title' => wp_slash( $value ) ) );
	} elseif ( 'image' === $field ) {
		$value ? set_post_thumbnail( $id, $value ) : delete_post_thumbnail( $id );
	} elseif ( '' === $value || array() === $value ) {
		delete_post_meta( $id, '_bb_' . $field );
	} else {
		update_post_meta( $id, '_bb_' . $field, wp_slash( $value ) );
	}
}

/** Earlier original values, to tell an untouched field from one edited in the admin. */
function bbc_update_previous() {
	$raw = file_get_contents( BBC_DIR . 'data/previous.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return $raw ? (array) json_decode( $raw, true ) : array();
}

/**
 * Everything that differs from this version of the plugin.
 *
 * @return array<string, array> Rows by "type/slug/field".
 */
function bbc_update_rows() {
	$seed     = bbc_seed();
	$previous = bbc_update_previous();
	$rows     = array();
	$add      = static function ( $type, $id, $slug, $field, $where, $label, $next ) use ( &$rows, $previous ) {
		$key    = "$type/$slug/$field";
		$now    = bbc_update_get( $type, $id, $field, $slug );
		$before = 'image' === $field ? ( $now ? (string) get_post_meta( $now, '_bb_source', true ) : '' ) : bbc_update_text( $now );
		$after  = bbc_update_text( $next );
		// The seed keeps "price not known" as zero.
		if ( in_array( $field, array( 'price', 'km' ), true ) ) {
			$after  = '0' === $after ? '' : $after;
			$before = '0' === $before ? '' : $before;
		}
		if ( $before === $after ) {
			return;
		}
		$rows[ $key ] = array(
			'type'   => $type,
			'id'     => $id,
			'slug'   => $slug,
			'field'  => $field,
			'where'  => $where,
			'label'  => $label,
			'now'    => $before,
			'next'   => $after,
			'value'  => $next,
			'fresh'  => in_array( $key, bbc_edits_rows(), true ),
			'edited' => ! in_array( $before, array_map( 'bbc_update_text', $previous[ $key ] ?? array() ), true ),
		);
	};

	$seeds = array( 'bb_service' => 'services', 'bb_style' => 'styles', 'bb_stock' => 'stock' );
	foreach ( bbc_update_fields() as $type => $fields ) {
		$ids = array();
		foreach ( get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => -1 ) ) as $post ) {
			$ids[ $post->post_name ] = $post->ID;
		}
		foreach ( $seed[ $seeds[ $type ] ] as $item ) {
			if ( empty( $ids[ $item['slug'] ] ) ) {
				continue;
			}
			foreach ( $fields as $field => $label ) {
				$next = $item[ 'title' === $field ? 'name' : $field ] ?? '';
				if ( 'traits' === $field ) {
					$next = array_map(
						static function ( $t ) {
							return array( 'term' => $t[0], 'value' => $t[1] );
						},
						$next
					);
				} elseif ( in_array( $field, array( 'price', 'km', 'year' ), true ) ) {
					$next = $next ? (string) $next : '';
				}
				$add( $type, $ids[ $item['slug'] ], $item['slug'], $field, $item['name'], $label, $next );
			}
		}
	}
	$add( 'list', 0, 'stock_faq', 'rows', 'Страница «В наличии»', 'Вопросы о покупке', $seed['stock_faq'] );
	return $rows;
}

/**
 * Writes the chosen rows and remembers what was there.
 *
 * @param string[] $keys Row keys.
 * @return array{done: int, errors: string[]}
 */
function bbc_update_apply( $keys ) {
	$rows   = bbc_update_rows();
	$backup = array();
	$errors = array();
	foreach ( $keys as $key ) {
		if ( ! isset( $rows[ $key ] ) ) {
			continue;
		}
		$row   = $rows[ $key ];
		$value = $row['value'];
		if ( 'image' === $row['field'] ) {
			$map   = bbc_media_map();
			$value = ! empty( $map[ $row['next'] ] ) && get_post( $map[ $row['next'] ] ) ? (int) $map[ $row['next'] ] : bbc_import_file( $row['next'] );
			if ( is_wp_error( $value ) ) {
				$errors[] = $row['where'] . ', фото: ' . $value->get_error_message();
				continue;
			}
			$map[ $row['next'] ] = $value;
			update_option( 'bbc_media_map', $map, false );
		}
		$backup[ $key ] = array( $row['type'], $row['id'], $row['field'], $row['slug'], bbc_update_get( $row['type'], $row['id'], $row['field'], $row['slug'] ) );
		bbc_update_put( $row['type'], $row['id'], $row['field'], $row['slug'], $value );
	}
	if ( $backup ) {
		update_option( 'bbc_update_backup', array( 'time' => time(), 'rows' => $backup ), false );
	}
	return array( 'done' => count( $backup ), 'errors' => $errors );
}

/** Puts the values of the last update back. */
function bbc_update_undo() {
	$backup = get_option( 'bbc_update_backup' );
	if ( empty( $backup['rows'] ) ) {
		return 0;
	}
	foreach ( $backup['rows'] as $row ) {
		if ( 'list' === $row[0] || get_post( $row[1] ) ) {
			bbc_update_put( $row[0], $row[1], $row[2], $row[3], $row[4] );
		}
	}
	delete_option( 'bbc_update_backup' );
	return count( $backup['rows'] );
}

/**
 * One value in the table.
 *
 * @param array  $row  Row.
 * @param string $side "now" or "next".
 */
function bbc_update_value( $row, $side ) {
	$text = $row[ $side ];
	if ( 'image' === $row['field'] ) {
		$map = bbc_media_map();
		$id  = 'now' === $side ? (int) get_post_thumbnail_id( $row['id'] ) : (int) ( $map[ $text ] ?? 0 );
		$src = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
		if ( ! $src && 'next' === $side && is_readable( BBC_DIR . 'data/media/' . $text ) ) {
			$src = BBC_URL . 'data/media/' . $text;
		}
		return $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '—';
	}
	$names = 'kind' === $row['field'] ? bbc_stock_kinds() : ( 'place' === $row['field'] ? array( 'workshop' => 'В мастерской', 'owner' => 'У владельца', 'ask' => 'Уточнить у мастера' ) : array() );
	$text  = $names[ $text ] ?? $text;
	return '' === $text ? '—' : nl2br( esc_html( $text ) );
}

/**
 * A table of differences.
 *
 * @param array $rows Rows.
 * @param bool  $tick Tick the untouched ones in advance.
 */
function bbc_update_table( $rows, $tick ) {
	echo '<table class="widefat striped bbc-update"><thead><tr><td class="check-column"></td><th>Где</th><th>Сейчас на сайте</th><th>Станет</th></tr></thead><tbody>';
	foreach ( $rows as $key => $row ) {
		$id = 'bbc-u-' . md5( $key );
		echo '<tr><th class="check-column"><input type="checkbox" id="' . esc_attr( $id ) . '" name="rows[]" value="' . esc_attr( $key ) . '"' . checked( $tick && ! $row['edited'], true, false ) . '></th>';
		echo '<td><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $row['where'] ) . '</strong><br>' . esc_html( $row['label'] ) . '</label>';
		if ( $row['edited'] ) {
			echo '<br><em class="bbc-edited">Изменено вручную в админке</em>';
		}
		echo '</td><td data-label="Сейчас">' . bbc_update_value( $row, 'now' ) . '</td><td data-label="Станет">' . bbc_update_value( $row, 'next' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
	}
	echo '</tbody></table>';
}

/** Prints the "Обновление" tab. */
function bbc_update_screen() {
	update_option( 'bbc_edits_seen', BBC_EDITS, false );
	$result = get_transient( 'bbc_update_result' );
	if ( $result ) {
		delete_transient( 'bbc_update_result' );
		echo '<div class="notice notice-success"><p>' . esc_html( $result['text'] ) . '</p></div>';
		foreach ( $result['errors'] as $error ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $error ) . '</p></div>';
		}
	}
	$rows   = bbc_update_rows();
	$fresh  = wp_list_filter( $rows, array( 'fresh' => true ) );
	$other  = wp_list_filter( $rows, array( 'fresh' => false ) );
	$backup = get_option( 'bbc_update_backup' );
	$action = esc_url( admin_url( 'admin-post.php' ) );
	echo '<div class="bbc-box">';
	if ( ! $rows ) {
		echo '<p class="bbc-ok">Обновлять нечего: тексты сайта совпадают с этой версией плагина.</p>';
	} else {
		echo '<p>Здесь видно, чем тексты сайта отличаются от этой версии плагина. Изменится только то, что отмечено галочкой.</p>';
		echo '<form method="post" action="' . $action . '"><input type="hidden" name="action" value="bbc_update">'; // phpcs:ignore WordPress.Security.EscapeOutput
		wp_nonce_field( 'bbc_update' );
		if ( $fresh ) {
			echo '<h2>Правки ' . esc_html( BBC_EDITS ) . '</h2>';
			bbc_update_table( $fresh, true );
		}
		if ( $other ) {
			echo '<h2>Другие отличия</h2><p>Более ранние правки, которые не попали на сайт, и всё, что вы меняли сами. Отметьте нужное.</p>';
			bbc_update_table( $other, false );
		}
		submit_button( 'Применить отмеченное' );
		echo '</form>';
	}
	if ( ! empty( $backup['rows'] ) ) {
		echo '<form method="post" action="' . $action . '"><input type="hidden" name="action" value="bbc_update_undo">'; // phpcs:ignore WordPress.Security.EscapeOutput
		wp_nonce_field( 'bbc_update' );
		echo '<p>Последнее обновление: ' . esc_html( wp_date( 'd.m.Y H:i', $backup['time'] ) ) . ', изменено полей: ' . count( $backup['rows'] ) . '. Если после него вы правили те же поля, эти правки тоже пропадут.</p>';
		submit_button( 'Вернуть прежние значения', 'secondary', 'submit', false );
		echo '</form>';
	}
	echo '</div>';
}

foreach ( array( 'bbc_update', 'bbc_update_undo' ) as $bbc_action ) {
	add_action(
		'admin_post_' . $bbc_action,
		static function () use ( $bbc_action ) {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 'Недостаточно прав.', '', array( 'response' => 403 ) );
			}
			check_admin_referer( 'bbc_update' );
			if ( 'bbc_update_undo' === $bbc_action ) {
				$result = array( 'text' => 'Прежние значения вернулись, полей: ' . bbc_update_undo() . '.', 'errors' => array() );
			} else {
				$keys   = isset( $_POST['rows'] ) ? array_map( 'sanitize_text_field', wp_unslash( (array) $_POST['rows'] ) ) : array();
				$done   = bbc_update_apply( $keys );
				$result = array( 'text' => $done['done'] ? 'Готово, изменено полей: ' . $done['done'] . '.' : 'Ничего не изменено.', 'errors' => $done['errors'] );
			}
			set_transient( 'bbc_update_result', $result, MINUTE_IN_SECONDS );
			wp_safe_redirect( admin_url( 'admin.php?page=brobobber&tab=updates' ) );
			exit;
		}
	);
}

// Edits 3.0 removed the "Б/у" kind: such bikes are on commission now. Stored once, so that the
// bike's edit screen opens with the right kind.
add_action(
	'admin_init',
	static function () {
		if ( version_compare( (string) get_option( 'bbc_data_version', '0' ), '2.3', '>=' ) ) {
			return;
		}
		foreach ( get_posts( array( 'post_type' => 'bb_stock', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
			if ( in_array( get_post_meta( $id, '_bb_kind', true ), array( 'used', 'donor' ), true ) ) {
				update_post_meta( $id, '_bb_kind', 'commission' );
				// Its list of works was headed "Что важно", not "Сделано в мастерской".
				if ( bbc_meta( $id, 'works' ) && ! bbc_meta( $id, 'works_title' ) ) {
					update_post_meta( $id, '_bb_works_title', 'Что важно' );
				}
			}
		}
		update_option( 'bbc_data_version', '2.3' );
	}
);

// Points to the new edits until the tab is opened.
add_action(
	'admin_notices',
	static function () {
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins', 'themes' ), true ) || ! current_user_can( 'manage_options' ) || ! get_option( 'bbc_import_done' ) || BBC_EDITS === get_option( 'bbc_edits_seen' ) ) {
			return;
		}
		if ( wp_list_filter( bbc_update_rows(), array( 'fresh' => true ) ) ) {
			echo '<div class="notice notice-info"><p><strong>Brobobber:</strong> в этой версии есть правки ' . esc_html( BBC_EDITS ) . '. <a href="' . esc_url( admin_url( 'admin.php?page=brobobber&tab=updates' ) ) . '">Посмотреть и применить</a></p></div>';
		}
	}
);
