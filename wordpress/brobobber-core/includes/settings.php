<?php
/**
 * The "Brobobber" admin screen: contacts, texts, lists, page photos, videos and import.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** Tabs of the screen. The import is shown only until the site is filled. */
function bbc_tabs() {
	$tabs = array(
		'contacts' => 'Контакты',
		'texts'    => 'Тексты страниц',
		'lists'    => 'Этапы, вопросы, отзывы',
		'images'   => 'Фото страниц',
		'blocks'   => 'Слайдеры и модели',
		'videos'   => 'Ролики',
		'telegram' => 'Telegram',
		'cookies'  => 'Куки и счётчики',
		'newyear'  => 'Новый год',
	);
	return get_option( 'bbc_import_done' ) ? $tabs : $tabs + array( 'import' => 'Импорт' );
}

/** Contact fields. */
function bbc_contact_fields() {
	return array(
		array(
			'phones',
			'rows',
			'Мастера (первый показан в шапке)',
			array(
				'name'     => array( 'Имя', 'text' ),
				'phone'    => array( 'Телефон', 'text' ),
				'telegram' => array( 'Telegram без @', 'text' ),
			),
		),
		array( 'hours', 'text', 'Время работы (полностью, например «Ежедневно с 10:00 до 20:00»)' ),
		array( 'hours_short', 'text', 'Время работы для шапки (коротко, например «Ежедневно 10–20»)' ),
		array( 'email', 'email', 'Почта на сайте' ),
		array( 'requests_email', 'emails', 'Почта для заявок с сайта (можно несколько, через запятую)' ),
		array( 'channel_url', 'url', 'Telegram-канал: ссылка' ),
		array( 'channel_handle', 'text', 'Telegram-канал: название (@...)' ),
		array( 'address', 'textarea', 'Адрес полностью' ),
		array( 'address_short', 'text', 'Адрес коротко (в шапке)' ),
		array( 'postal', 'text', 'Индекс' ),
		array( 'yandex', 'url', 'Ссылка на Яндекс Карты (открывается по нажатию на адрес)' ),
		array( 'visit', 'text', 'Как приехать (строка под временем работы)' ),
		array( 'legal', 'text', 'Реквизиты для подвала и контактов (ИП или ООО, ИНН, ОГРН)' ),
		array( 'requisites', 'rows', 'Реквизиты на странице «Контакты»', array( 'label' => array( 'Название', 'text' ), 'value' => array( 'Значение', 'text' ) ) ),
	);
}

/** Editable lists. */
function bbc_list_fields() {
	return array(
		array( 'process', 'rows', 'Этапы работы', array( 'title' => array( 'Этап', 'text' ), 'short' => array( 'Коротко', 'text' ), 'text' => array( 'Описание', 'textarea' ) ) ),
		array( 'advantages', 'rows', 'Преимущества', array( 'title' => array( 'Заголовок', 'text' ), 'text' => array( 'Текст', 'textarea' ), 'href' => array( 'Ссылка (например /garantiya)', 'text' ) ) ),
		array( 'faq', 'rows', 'Частые вопросы', array( 'q' => array( 'Вопрос', 'text' ), 'a' => array( 'Ответ', 'textarea' ) ) ),
		array( 'process_faq', 'rows', 'Вопросы о процессе', array( 'q' => array( 'Вопрос', 'text' ), 'a' => array( 'Ответ', 'textarea' ) ) ),
		array( 'stock_faq', 'rows', 'Вопросы о покупке («В наличии»)', array( 'q' => array( 'Вопрос', 'text' ), 'a' => array( 'Ответ', 'textarea' ) ) ),
		array( 'reviews', 'rows', 'Отзывы', array( 'author' => array( 'Автор', 'text' ), 'bike' => array( 'Мотоцикл', 'text' ), 'date' => array( 'Дата', 'date' ), 'text' => array( 'Отзыв', 'textarea' ) ) ),
	);
}

/** Page photo fields. */
function bbc_image_fields() {
	$fields = array( array( 'showcase', 'rows', 'Слайды на главной', array( 'project' => array( 'Проект', 'project' ), 'photo' => array( 'Фото', 'image' ) ) ) );
	foreach ( bbc_fixed_photos() as $key => $fixed ) {
		$fields[] = array( $key, 'image', $fixed[1] );
	}
	$fields[] = array( 'tiles', 'projects', '«Услуги»: плитка проектов' );
	return $fields;
}

/** Blocks made of rows: the "idea" slider and the model range. */
function bbc_block_fields() {
	return array(
		array(
			'idea',
			'rows',
			'«Процесс»: слайдер «Идея — мотоцикл». Рисунок и фото одного размера, мотоцикл стоит на одном уровне; миниатюра маленькая, для кнопки выбора',
			array(
				'name'    => array( 'Название', 'text' ),
				'short'   => array( 'Коротко (на кнопке)', 'text' ),
				'project' => array( 'Проект (ссылка «весь список работ»)', 'project' ),
				'drawing' => array( 'Рисунок', 'image' ),
				'bike'    => array( 'Фото мотоцикла', 'image' ),
				'thumb'   => array( 'Миниатюра', 'image' ),
			),
		),
		array(
			'range_builds',
			'rows',
			'Модельный ряд: сборки с переключателем цвета (главная и «Мотоциклы»)',
			array(
				'name'    => array( 'Название сборки', 'text' ),
				'note'    => array( 'Подпись под фото', 'text' ),
				'paint'   => array( 'Цвет кнопки (например #8c9094)', 'text' ),
				'photo'   => array( 'Фото сбоку', 'image' ),
				'project' => array( 'Проект (ссылка «Смотреть проект»)', 'project' ),
			),
		),
		array(
			'range_models',
			'rows',
			'Модельный ряд: список моделей. Строки с одной маркой идут подряд и показываются одной группой',
			array(
				'brand'   => array( 'Марка', 'text' ),
				'name'    => array( 'Модель', 'text' ),
				'project' => array( 'Проект (необязательно)', 'project' ),
				'soon'    => array( 'Пометка без ссылки (например «Проект в работе»)', 'text' ),
			),
		),
	);
}

/** The workshop film on the "О нас" page. */
function bbc_promo_fields() {
	return array(
		array( 'video', 'video', 'Промо-ролик на странице «О нас»' ),
		array( 'poster', 'image', 'Обложка промо-ролика' ),
		array(
			'chapters',
			'rows',
			'Главы под экраном ролика (после замены ролика поправьте время)',
			array(
				'title' => array( 'Название главы', 'text' ),
				'at'    => array( 'Начало, секунд', 'number' ),
				'end'   => array( 'Конец, секунд', 'number' ),
				'thumb' => array( 'Кадр', 'image' ),
			),
		),
	);
}

/** Video rows. */
function bbc_video_columns() {
	return array(
		'title'    => array( 'Подпись', 'text' ),
		'duration' => array( 'Длительность', 'text' ),
		'post'     => array( 'Пост в Telegram', 'url' ),
		'video'    => array( 'Видео', 'video' ),
		'poster'   => array( 'Обложка', 'image' ),
	);
}

add_action(
	'admin_menu',
	static function () {
		add_menu_page( 'Brobobber', 'Brobobber', 'manage_options', 'brobobber', 'bbc_settings_page', 'dashicons-admin-generic', 20 );
		foreach ( bbc_tabs() as $tab => $label ) {
			add_submenu_page( 'brobobber', $label, $label, 'manage_options', 'contacts' === $tab ? 'brobobber' : 'brobobber&tab=' . $tab, 'contacts' === $tab ? 'bbc_settings_page' : '__return_null' );
		}
	}
);

/** Prints the settings screen. */
function bbc_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$tabs = bbc_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'contacts'; // phpcs:ignore WordPress.Security.NonceVerification
	// The import and the update have no buttons on a filled site: they open by address, &tab=import and &tab=updates.
	$tab = isset( $tabs[ $tab ] ) || in_array( $tab, array( 'import', 'updates' ), true ) ? $tab : 'contacts';
	echo '<div class="wrap bbc-settings"><h1>Brobobber</h1>';
	if ( isset( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Сохранено.</p></div>';
	}
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $tabs as $key => $label ) {
		echo '<a class="nav-tab' . ( $key === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=brobobber&tab=' . $key ) ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</nav>';
	$screens = array( 'import' => 'bbc_import_screen', 'updates' => 'bbc_update_screen', 'telegram' => 'bbc_telegram_screen' );
	if ( isset( $screens[ $tab ] ) ) {
		$screens[ $tab ]();
		echo '</div>';
		return;
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="bbc-box">';
	echo '<input type="hidden" name="action" value="bbc_save_settings"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
	wp_nonce_field( 'bbc_save_settings' );
	if ( 'contacts' === $tab ) {
		$contacts = bbc_contacts();
		foreach ( bbc_contact_fields() as $field ) {
			bbc_render_field( $field, $contacts[ $field[0] ] ?? '', 'bbc' );
		}
	} elseif ( 'texts' === $tab ) {
		echo '<p class="description">Меняйте только то, что нужно. Пустое поле возвращает исходный текст.</p>';
		$saved = (array) get_option( 'bbc_texts', array() );
		foreach ( bbc_text_catalogue() as $group => $items ) {
			echo '<details class="bbc-texts"><summary>' . esc_html( $group ) . '</summary>';
			foreach ( $items as $key => $text ) {
				$long = mb_strlen( $text ) > 70;
				bbc_render_field( array( str_replace( '.', '_', $key ), $long ? 'textarea' : 'text', mb_strlen( $text ) > 60 ? mb_substr( $text, 0, 60 ) . '…' : $text ), $saved[ $key ] ?? $text, 'bbc' );
			}
			echo '</details>';
		}
	} elseif ( 'lists' === $tab ) {
		foreach ( bbc_list_fields() as $field ) {
			bbc_render_field( $field, bbc_list( $field[0] ), 'bbc' );
		}
	} elseif ( 'images' === $tab ) {
		foreach ( bbc_image_fields() as $field ) {
			bbc_render_field( $field, bbc_image( $field[0] ), 'bbc' );
		}
	} elseif ( 'blocks' === $tab ) {
		$blocks = (array) get_option( 'bbc_blocks', array() );
		foreach ( bbc_block_fields() as $field ) {
			bbc_render_field( $field, $blocks[ $field[0] ] ?? array(), 'bbc' );
		}
	} elseif ( 'videos' === $tab ) {
		$promo = (array) get_option( 'bbc_promo', array() );
		foreach ( bbc_promo_fields() as $field ) {
			bbc_render_field( array( 'promo_' . $field[0], $field[1], $field[2], $field[3] ?? null ), $promo[ $field[0] ] ?? ( 'rows' === $field[1] ? array() : 0 ), 'bbc' );
		}
		bbc_render_field( array( 'videos', 'rows', 'Ролики в блоке «Жизнь мастерской»', bbc_video_columns() ), get_option( 'bbc_videos', array() ), 'bbc' );
	} elseif ( 'cookies' === $tab ) {
		echo '<p>Пока счётчиков нет, баннера о cookie на сайте тоже нет. Как только вы добавите хотя бы один, посетители увидят баннер, а счётчики включатся только у тех, кто нажал «Принять». Не вставляйте счётчики в обход этой страницы: они заработают без согласия.</p>';
		$saved = (array) get_option( 'bbc_cookies', array() );
		$shown = bbc_cookies();
		foreach ( bbc_cookies_fields() as $field ) {
			bbc_render_field( $field, in_array( $field[0], array( 'title', 'banner', 'about' ), true ) ? $shown[ $field[0] ] : ( $saved[ $field[0] ] ?? '' ), 'bbc' );
		}
	} elseif ( 'newyear' === $tab ) {
		echo '<p>Гирлянда из мотоциклетных фонарей, номер с годом и снег на всех страницах сайта. Показываются с 1 декабря по 14 января, в остальные дни их нет, даже если стоит «Включено».</p>';
		bbc_render_field( array( 'newyear', 'select', 'Новогоднее оформление', array( '1' => 'Включено', '0' => 'Выключено' ) ), bbc_newyear() ? '1' : '0', 'bbc' );
	}
	submit_button( 'Сохранить' );
	echo '</form></div>';
}

add_action(
	'admin_post_bbc_save_settings',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.', '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'bbc_save_settings' );
		$tab   = isset( $_POST['tab'] ) ? sanitize_key( $_POST['tab'] ) : 'contacts';
		$input = isset( $_POST['bbc'] ) ? wp_unslash( $_POST['bbc'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned per field below.
		$clean = static function ( $fields ) use ( $input ) {
			$out = array();
			foreach ( $fields as $field ) {
				$out[ $field[0] ] = bbc_clean_field( $field[1], $input[ $field[0] ] ?? '', $field[3] ?? null );
			}
			return $out;
		};
		if ( 'contacts' === $tab ) {
			update_option( 'bbc_contacts', $clean( bbc_contact_fields() ) );
		} elseif ( 'texts' === $tab ) {
			$texts = array();
			foreach ( bbc_text_catalogue() as $items ) {
				foreach ( $items as $key => $text ) {
					$value = bbc_clean_field( 'textarea', $input[ str_replace( '.', '_', $key ) ] ?? '' );
					if ( '' !== $value && $value !== $text ) {
						$texts[ $key ] = $value;
					}
				}
			}
			update_option( 'bbc_texts', $texts );
		} elseif ( 'lists' === $tab ) {
			update_option( 'bbc_lists', $clean( bbc_list_fields() ) );
		} elseif ( 'images' === $tab ) {
			update_option( 'bbc_images', $clean( bbc_image_fields() ) );
		} elseif ( 'blocks' === $tab ) {
			update_option( 'bbc_blocks', $clean( bbc_block_fields() ) );
		} elseif ( 'videos' === $tab ) {
			update_option( 'bbc_videos', bbc_clean_field( 'rows', $input['videos'] ?? array(), bbc_video_columns() ) );
			$promo = array();
			foreach ( bbc_promo_fields() as $field ) {
				$promo[ $field[0] ] = bbc_clean_field( $field[1], $input[ 'promo_' . $field[0] ] ?? ( 'rows' === $field[1] ? array() : 0 ), $field[3] ?? null );
			}
			update_option( 'bbc_promo', $promo );
		} elseif ( 'cookies' === $tab ) {
			bbc_cookies_save( $clean( bbc_cookies_fields() ), $input );
		} elseif ( 'newyear' === $tab ) {
			update_option( 'bbc_newyear', '0' === ( $input['newyear'] ?? '1' ) ? '0' : '1' );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=brobobber&tab=' . $tab . '&saved=1' ) );
		exit;
	}
);
