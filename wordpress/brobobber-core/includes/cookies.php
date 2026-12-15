<?php
/**
 * Counters and the cookie banner. They come together: without a counter there is no banner,
 * and no counter is loaded until the visitor agrees.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** Fields of the "Куки и счётчики" tab. An empty text means the default one. */
function bbc_cookies_fields() {
	return array(
		array( 'counter', 'number', 'Яндекс Метрика: номер счётчика' ),
		array( 'webvisor', 'check', 'Вебвизор', 'Записывать действия посетителей: движение мыши, прокрутку, нажатия' ),
		array( 'codes', 'code', 'Другие счётчики и виджеты: вставьте их код целиком, один под другим (VK, Top.Mail.ru, коллтрекинг, чат)' ),
		array( 'services', 'text', 'Названия этих сервисов через запятую: появятся на странице политики' ),
		array( 'verify', 'textarea', 'Подтверждение сайта для Яндекс Вебмастера и Google Search Console: вставьте meta-тег целиком, каждый с новой строки. Работает и без согласия посетителя' ),
		array( 'title', 'text', 'Заголовок баннера (пустое поле вернёт исходный)' ),
		array( 'banner', 'textarea', 'Текст баннера (пустое поле вернёт исходный)' ),
		array( 'about', 'textarea', 'Раздел о cookie на странице политики, абзацы с новой строки (пустое поле вернёт исходный)' ),
	);
}

/** Saved settings with the default texts. "on" is true when there is something to ask about. */
function bbc_cookies() {
	$c = wp_parse_args( (array) get_option( 'bbc_cookies', array() ), array_fill_keys( array( 'counter', 'webvisor', 'codes', 'services', 'verify', 'title', 'banner', 'about' ), '' ) );

	$c['counter'] = preg_match( '/^\d{4,12}$/', (string) $c['counter'] ) ? (string) $c['counter'] : '';
	$c['on']      = $c['counter'] || '' !== trim( $c['codes'] );
	$services     = implode( ', ', array_filter( array( $c['counter'] ? 'Яндекс Метрика' : '', trim( $c['services'] ) ) ) );
	$defaults     = array(
		'title'  => 'Печенье в дорогу?',
		'banner' => 'Это файлы cookie для статистики и рекламы.',
		'about'  => implode(
			"\n",
			array_filter(
				array(
					'С вашего согласия сайт подключает сервисы статистики и рекламы. Они сохраняют в браузере файлы cookie и получают IP-адрес, сведения о браузере и устройстве, адрес страницы, с которой вы пришли, и список просмотренных страниц.',
					$services ? 'Подключённые сервисы: ' . $services . '.' : '',
					$c['webvisor'] ? 'Действия на странице тоже записываются: движение мыши, прокрутка и нажатия.' : '',
					'Эти данные нужны, чтобы понимать, откуда приходят посетители, какие страницы им полезны и какая реклама работает.',
					'Если вы отказались, эти сервисы не загружаются. На работу сайта и формы заявки отказ не влияет. В памяти браузера остаётся только ваш ответ, через год сайт спросит снова.',
				)
			)
		),
	);
	foreach ( $defaults as $key => $text ) {
		$c[ $key ] = '' === trim( $c[ $key ] ) ? $text : $c[ $key ];
	}
	return $c;
}

/**
 * Saves the tab. A default text is not stored: it follows the settings and the plugin.
 *
 * @param array $clean Cleaned fields.
 * @param array $raw   Submitted fields, for the code.
 */
function bbc_cookies_save( $clean, $raw ) {
	$old   = (array) get_option( 'bbc_cookies', array() );
	$shown = bbc_cookies();
	foreach ( array( 'title', 'banner', 'about' ) as $text ) {
		$clean[ $text ] = str_replace( "\r\n", "\n", $clean[ $text ] );
		if ( empty( $old[ $text ] ) && $clean[ $text ] === $shown[ $text ] ) {
			$clean[ $text ] = '';
		}
	}
	// Scripts may be stored only by those who may publish any HTML.
	$clean['codes'] = current_user_can( 'unfiltered_html' ) ? trim( (string) ( $raw['codes'] ?? '' ) ) : (string) ( $old['codes'] ?? '' );
	$clean['verify'] = bbc_verify_tags( (string) ( $raw['verify'] ?? '' ) );
	update_option( 'bbc_cookies', $clean );
}

/**
 * Site verification tags (Yandex Webmaster, Google Search Console, Bing) rebuilt from pasted text.
 * Only the name and the code survive, so nothing else can reach the page.
 *
 * @param string $text Pasted meta tags.
 * @return string One tag per line.
 */
function bbc_verify_tags( $text ) {
	$tags = array();
	preg_match_all( '/<meta\s[^>]*>/i', $text, $found );
	foreach ( $found[0] as $meta ) {
		if ( preg_match( '/\bname\s*=\s*["\']([a-z0-9._-]+)["\']/i', $meta, $name ) && preg_match( '/\bcontent\s*=\s*["\']([A-Za-z0-9_=+:.\/-]{4,200})["\']/', $meta, $code )
			&& preg_match( '/(verification|^msvalidate\.01)$/i', $name[1] ) ) {
			$tags[] = '<meta name="' . esc_attr( strtolower( $name[1] ) ) . '" content="' . esc_attr( $code[1] ) . '" />';
		}
	}
	return implode( "\n", array_unique( $tags ) );
}

/** Address of the cookie section. */
function bbc_cookies_url() {
	$policy = get_privacy_policy_url();
	return ( $policy ? $policy : home_url( '/politika/' ) ) . '#cookies';
}

/** Address of a plugin asset with its version. */
function bbc_cookies_asset( $file ) {
	return BBC_URL . 'assets/' . $file . '?v=' . BBC_VERSION;
}

add_action(
	'wp_head',
	static function () {
		$verify = bbc_verify_tags( (string) ( ( (array) get_option( 'bbc_cookies', array() ) )['verify'] ?? '' ) );
		if ( $verify ) {
			echo $verify . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- rebuilt and escaped in bbc_verify_tags().
		}
		if ( bbc_cookies()['on'] ) {
			echo '<style>' . file_get_contents( BBC_DIR . 'assets/cookies.css' ) . "</style>\n"; // phpcs:ignore WordPress.WP.AlternativeFunctions,WordPress.Security.EscapeOutput -- a file of the plugin, small enough to save a request.
		}
	}
);

// At the top of the page, so that the keyboard reaches the question first.
add_action(
	'wp_body_open',
	static function () {
		$c = bbc_cookies();
		if ( ! $c['on'] ) {
			return;
		}
		$setup = array( 'counter' => (int) $c['counter'], 'webvisor' => (bool) $c['webvisor'], 'codes' => $c['codes'] );
		?>
<section class="bbc-cookies" aria-label="Согласие на файлы cookie" hidden>
<div class="bbc-road" aria-hidden="true"><img src="<?php echo esc_url( bbc_cookies_asset( 'cookie-wheel.webp' ) ); ?>" width="312" height="312" alt="" decoding="async"><i></i><i></i><i></i><i></i></div>
<div class="bbc-card">
<p class="bbc-cookies-title"><?php echo esc_html( $c['title'] ); ?></p>
<p><?php echo esc_html( $c['banner'] ); ?> <a href="<?php echo esc_url( bbc_cookies_url() ); ?>">Подробнее о cookie</a></p>
<div><button type="button" value="yes">Принять</button><button type="button" value="no">Отказаться</button></div>
</div>
</section>
<script type="application/json" id="bbc-cookies-setup"><?php echo wp_json_encode( $setup, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?></script>
<script><?php echo file_get_contents( BBC_DIR . 'assets/cookies.js' ); // phpcs:ignore WordPress.WP.AlternativeFunctions,WordPress.Security.EscapeOutput -- a file of the plugin. ?></script>
		<?php
	}
);

// The policy page explains the cookies and lets the visitor change the answer.
add_filter(
	'the_content',
	static function ( $html ) {
		$c = bbc_cookies();
		if ( ! $c['on'] || ! is_page() || ! in_array( get_the_ID(), array_filter( array( (int) get_option( 'wp_page_for_privacy_policy' ), (int) ( get_page_by_path( 'politika' )->ID ?? 0 ) ) ), true ) ) {
			return $html;
		}
		$html .= '<h2 id="cookies">Файлы cookie</h2>';
		foreach ( array_filter( array_map( 'trim', preg_split( '/\R/u', $c['about'] ) ), 'strlen' ) as $line ) {
			$html .= '<p>' . esc_html( $line ) . '</p>';
		}
		if ( $c['counter'] ) {
			$html .= '<p>Документы «Яндекса»: <a href="https://yandex.ru/legal/metrica_termsofuse/ru/" target="_blank" rel="noopener">условия Метрики</a>, <a href="https://yandex.ru/legal/confidential/ru/" target="_blank" rel="noopener">политика конфиденциальности</a>.</p>';
		}
		return $html . '<p role="status" data-bbc-cookies-state></p><button type="button" class="bbc-cookies-change">Изменить выбор</button>';
	},
	20
);
