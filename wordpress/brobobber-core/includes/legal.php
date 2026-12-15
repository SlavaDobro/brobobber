<?php
/**
 * Legal pages: the personal data policy and the cookie policy, each on its own page. Their texts
 * are written into ordinary pages once, so they can be edited in "Страницы"; the parts that follow
 * the settings (connected counters, the visitor's choice) are shortcodes inside the cookie page.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** Version of the texts below. A site with an older one gets them on the next admin page. */
const BBC_LEGAL = '1';

/** Slug of the cookie page. */
const BBC_COOKIE_PAGE = 'politika-cookie';

/** The operator as written in the contacts. */
function bbc_legal_operator() {
	$c   = bbc_contacts();
	$req = array();
	foreach ( (array) $c['requisites'] as $row ) {
		$req[ $row['label'] ?? '' ] = $row['value'] ?? '';
	}
	return array(
		'name'    => $req['Получатель'] ?? '',
		'inn'     => $req['ИНН'] ?? '',
		'address' => $req['Адрес'] ?? '',
		'email'   => $c['email'] ? $c['email'] : ( $c['requests_email'] ?? '' ),
		'site'    => untrailingslashit( home_url( '/' ) ),
	);
}

/**
 * Address of a legal page.
 *
 * @param string $which "policy" or "cookie".
 */
function bbc_legal_url( $which ) {
	if ( 'cookie' === $which ) {
		$page = get_page_by_path( BBC_COOKIE_PAGE );
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	$policy = get_privacy_policy_url();
	return $policy ? $policy : home_url( '/politika/' );
}

/** Builds HTML from lines: "## " is a heading, "- " a list item, the rest paragraphs. */
function bbc_legal_html( $lines ) {
	$html = '';
	$list = false;
	foreach ( $lines as $line ) {
		$item = 0 === strpos( $line, '- ' );
		if ( $list && ! $item ) {
			$html .= "</ul>\n";
			$list  = false;
		}
		if ( 0 === strpos( $line, '[' ) ) {
			$html .= "\n" . $line . "\n\n";
		} elseif ( 0 === strpos( $line, '## ' ) ) {
			$html .= '<h2>' . substr( $line, 3 ) . "</h2>\n";
		} elseif ( $item ) {
			$html .= ( $list ? '' : "<ul>\n" ) . '<li>' . substr( $line, 2 ) . "</li>\n";
			$list  = true;
		} else {
			$html .= '<p>' . $line . "</p>\n";
		}
	}
	return $html . ( $list ? "</ul>\n" : '' );
}

/** The personal data policy. */
function bbc_legal_policy_html() {
	$o      = bbc_legal_operator();
	$name   = esc_html( $o['name'] );
	$site   = esc_html( $o['site'] );
	$mail   = '<a href="mailto:' . esc_attr( $o['email'] ) . '">' . esc_html( $o['email'] ) . '</a>';
	$cookie = '<a href="' . esc_url( home_url( '/' . BBC_COOKIE_PAGE . '/' ) ) . '">Политике использования файлов cookie</a>';
	$who    = $name . ( $o['inn'] ? ', ИНН ' . esc_html( $o['inn'] ) : '' ) . ( $o['address'] ? ', адрес: ' . esc_html( $o['address'] ) : '' );
	return bbc_legal_html(
		array(
			'Редакция от 15 декабря 2026 года.',
			'## 1. Общие положения',
			'1.1. Политика описывает, какие персональные данные посетителей сайта ' . $site . ' (далее — сайт) обрабатывает оператор, для чего, как долго и как их защищает. Политика составлена в соответствии с Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных» (далее — Закон).',
			'1.2. Оператор персональных данных — ' . $who . ', электронная почта: ' . $mail . ' (далее — Оператор).',
			'1.3. Политика действует в отношении всех персональных данных, которые Оператор получает через сайт. Действующая редакция всегда опубликована на этой странице. Новая редакция действует с момента публикации.',
			'1.4. Как сайт использует файлы cookie, описано в ' . $cookie . '.',
			'## 2. Какие данные обрабатываются',
			'2.1. Данные из формы заявки: имя, номер телефона, сведения о мотоцикле, выбранная услуга, текст сообщения и адрес страницы, с которой отправлена заявка.',
			'2.2. Данные, которые вы сами сообщаете Оператору по телефону, в мессенджерах или по электронной почте.',
			'2.3. Только с вашего согласия — данные, которые собирают сервисы статистики с помощью файлов cookie: IP-адрес, сведения о браузере и устройстве, адрес страницы, с которой вы пришли, просмотренные страницы и действия на них.',
			'2.4. Оператор не обрабатывает специальные категории персональных данных (о здоровье, политических взглядах, религиозных убеждениях) и биометрические персональные данные.',
			'## 3. Цели и правовые основания',
			'- Ответить на заявку, перезвонить, проконсультировать и подготовить расчёт. Основание — ваше согласие (п. 1 ч. 1 ст. 6 Закона), которое вы даёте, отмечая галочку в форме заявки.',
			'- Заключить и исполнить договор: на работы с мотоциклом, его продажу или аренду. Основание — договор, стороной которого вы являетесь или который заключается по вашей инициативе (п. 5 ч. 1 ст. 6 Закона).',
			'- Вести статистику посещений и улучшать сайт. Основание — ваше согласие, которое вы даёте кнопкой «Принять» в окне о файлах cookie.',
			'- Выполнять обязанности, которые возлагает на Оператора закон, например вести бухгалтерский и налоговый учёт (п. 2 ч. 1 ст. 6 Закона).',
			'## 4. Как обрабатываются данные',
			'4.1. Оператор собирает, записывает, систематизирует, накапливает, хранит, уточняет, извлекает, использует, передаёт (предоставляет), блокирует, удаляет и уничтожает персональные данные с использованием средств автоматизации и без них.',
			'4.2. Заявки с сайта сохраняются в базе данных сайта и приходят Оператору на электронную почту и в рабочий чат в Telegram.',
			'4.3. Запись, систематизация, накопление, хранение, уточнение и извлечение персональных данных граждан Российской Федерации ведутся с использованием баз данных, находящихся на территории Российской Федерации.',
			'## 5. Кому передаются данные',
			'5.1. Оператор не продаёт персональные данные и не передаёт их другим лицам, кроме перечисленных ниже:',
			'- хостинг-провайдеру, на сервере которого работает сайт, — для хранения данных;',
			'- почтовому сервису, через который заявки приходят Оператору;',
			'- мессенджеру Telegram — в рабочий чат Оператора приходит уведомление с данными заявки. Серверы Telegram находятся за пределами России, поэтому это трансграничная передача персональных данных. Отправляя заявку и отмечая согласие, вы соглашаетесь и на такую передачу;',
			'- ООО «Яндекс» — сервису Яндекс Метрика, только если вы приняли файлы cookie;',
			'- государственным органам — в случаях, предусмотренных законом.',
			'## 6. Сроки хранения',
			'6.1. Данные заявки хранятся, пока они нужны для ответа и выполнения работ, но не дольше трёх лет после последнего обращения, если закон не требует хранить их дольше, например в документах бухгалтерского учёта.',
			'6.2. Данные, которые собирают сервисы статистики, хранятся у этих сервисов по их правилам. Сроки хранения файлов cookie указаны в ' . $cookie . '.',
			'6.3. Когда цель обработки достигнута, срок хранения истёк или вы отозвали согласие, Оператор уничтожает персональные данные в течение 30 дней, если закон не позволяет или не требует продолжить обработку.',
			'## 7. Ваши права',
			'Вы можете:',
			'- узнать, обрабатывает ли Оператор ваши данные, какие именно, для чего и кому их передаёт;',
			'- потребовать уточнить, заблокировать или уничтожить данные, если они неполные, устаревшие, неточные, получены незаконно или не нужны для заявленной цели;',
			'- отозвать согласие на обработку персональных данных;',
			'- обжаловать действия или бездействие Оператора в Роскомнадзоре или в суде.',
			'Чтобы воспользоваться этими правами, напишите на ' . $mail . '. Оператор ответит в течение 10 рабочих дней. Срок может быть продлён ещё на 5 рабочих дней, если Оператор сообщит вам причину.',
			'## 8. Отзыв согласия',
			'Согласие на обработку данных из заявки можно отозвать письмом на ' . $mail . '. Согласие на файлы cookie — кнопкой «Изменить выбор» в ' . $cookie . ' или в настройках браузера. После отзыва Оператор прекращает обработку и уничтожает данные в течение 30 дней, если закон не позволяет продолжить обработку без согласия.',
			'## 9. Защита данных',
			'Вход в управление сайтом защищён паролем и доступен только Оператору и сотрудникам, которым он нужен для работы. Сайт работает по защищённому протоколу HTTPS. Форма заявки защищена от автоматических отправок. Персональные данные из заявок не публикуются на сайте.',
			'## 10. Вопросы',
			'Вопросы об обработке персональных данных присылайте на ' . $mail . '.',
		)
	);
}

/** The cookie policy. The shortcodes follow the settings of the "Куки и счётчики" tab. */
function bbc_legal_cookie_html() {
	$o      = bbc_legal_operator();
	$mail   = '<a href="mailto:' . esc_attr( $o['email'] ) . '">' . esc_html( $o['email'] ) . '</a>';
	$policy = '<a href="' . esc_url( home_url( '/politika/' ) ) . '">Политике обработки персональных данных</a>';
	return bbc_legal_html(
		array(
			'Редакция от 15 декабря 2026 года.',
			'Эта политика объясняет, какие файлы cookie использует сайт ' . esc_html( $o['site'] ) . ', для чего и как от них отказаться. Владелец сайта — ' . esc_html( $o['name'] ) . ( $o['inn'] ? ', ИНН ' . esc_html( $o['inn'] ) : '' ) . '. Как обрабатываются персональные данные, описано в ' . $policy . '.',
			'## Что такое cookie',
			'Cookie — небольшие файлы, которые сайт сохраняет в браузере. По ним сайт и сервисы статистики узнают браузер при следующем посещении. Так же работает локальное хранилище браузера.',
			'## Необходимые',
			'Сайт запоминает ваш ответ в окне о cookie, чтобы не спрашивать на каждой странице. Ответ хранится в браузере один год и никуда не отправляется. На это согласие не нужно.',
			'## Статистика',
			'Эти сервисы загружаются только после того, как вы нажали «Принять».',
			'[bbc_cookie_services]',
			'Они нужны, чтобы понимать, откуда приходят посетители, какие страницы им полезны, где сайт неудобен и какая реклама работает. Владелец сайта смотрит обобщённые отчёты этих сервисов.',
			'## Как отказаться',
			'При первом посещении сайт спрашивает, согласны ли вы на cookie. Пока вы не нажали «Принять», сервисы статистики не загружаются. Отказ не мешает пользоваться сайтом и отправлять заявки.',
			'Изменить решение можно в любой момент кнопкой ниже. После отказа сайт удаляет из браузера cookie сервисов статистики. Через год сайт спросит снова.',
			'[bbc_cookie_choice]',
			'Удалить или запретить cookie можно и в настройках браузера.',
			'## Вопросы',
			'Вопросы о cookie и персональных данных присылайте на ' . $mail . '.',
		)
	);
}

/** The policy as the earlier versions of the plugin wrote it: an untouched page gets the new text. */
function bbc_legal_old_policy() {
	$html = '';
	foreach ( bbc_seed()['policy']['body'] ?? array() as $paragraph ) {
		$is_heading = preg_match( '/^\d+\.\s/', $paragraph ) && mb_strlen( $paragraph ) < 90;
		$html      .= ( $is_heading ? '<h2>' . esc_html( $paragraph ) . '</h2>' : '<p>' . esc_html( $paragraph ) . '</p>' ) . "\n";
	}
	return $html;
}

/** Text for comparison: tags and spaces do not count. */
function bbc_legal_plain( $html ) {
	return preg_replace( '/\s+/u', '', wp_strip_all_tags( html_entity_decode( (string) $html, ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * Puts the legal pages on the site: creates what is missing and updates the policy left as the
 * plugin wrote it. A policy edited in the admin stays; the notice below says so.
 */
function bbc_legal_install() {
	update_option( 'bbc_legal', BBC_LEGAL );
	$pages = array(
		'politika'      => array( 'Политика обработки персональных данных', bbc_legal_policy_html() ),
		BBC_COOKIE_PAGE => array( 'Политика использования файлов cookie', bbc_legal_cookie_html() ),
	);
	$kept = array();
	foreach ( $pages as $slug => $page ) {
		$found = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( ! $found ) {
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $page[0], 'post_content' => $page[1] ) );
		} else {
			$id  = $found[0]->ID;
			$was = bbc_legal_plain( $found[0]->post_content );
			if ( 'politika' === $slug && ( '' === $was || bbc_legal_plain( bbc_legal_old_policy() ) === $was ) ) {
				wp_update_post( array( 'ID' => $id, 'post_title' => $page[0], 'post_content' => $page[1] ) );
			} elseif ( bbc_legal_plain( $page[1] ) !== $was ) {
				$kept[] = $slug;
			}
		}
		if ( 'politika' === $slug && $id && ! is_wp_error( $id ) ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
	}
	update_option( 'bbc_legal_kept', $kept, false );
}

add_action(
	'admin_init',
	static function () {
		if ( get_option( 'bbc_legal' ) !== BBC_LEGAL && current_user_can( 'manage_options' ) ) {
			bbc_legal_install();
		}
	}
);

add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'manage_options' ) || ! in_array( 'politika', (array) get_option( 'bbc_legal_kept', array() ), true ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>Brobobber: на странице «Политика» ваш собственный текст, поэтому новая политика для ИП не поставлена. Если нужен новый текст, очистите страницу и откройте любую страницу админки: плагин заполнит её заново.</p></div>';
	}
);

// An emptied policy is filled again, as the notice promises.
add_action(
	'save_post_page',
	static function ( $id, $post ) {
		if ( 'politika' === $post->post_name && '' === trim( $post->post_content ) ) {
			delete_option( 'bbc_legal' );
		}
	},
	10,
	2
);

add_shortcode(
	'bbc_cookie_services',
	static function () {
		$c     = bbc_cookies();
		$items = array();
		if ( $c['counter'] ) {
			$items[] = '<strong>Яндекс Метрика</strong> (ООО «Яндекс»). Считает посещения и показывает, как посетители пользуются сайтом. Получает IP-адрес, сведения о браузере и устройстве, адрес страницы, с которой вы пришли, и просмотренные страницы. Сохраняет cookie с именами, которые начинаются на _ym_ (например, _ym_uid и _ym_d), сроком до одного года.'
				. ( $c['webvisor'] ? ' Включён Вебвизор: он записывает движения мыши, прокрутку и нажатия на страницах сайта.' : '' )
				. ' Документы Яндекса: <a href="https://yandex.ru/legal/metrica_termsofuse/ru/" target="_blank" rel="noopener">условия Метрики</a> и <a href="https://yandex.ru/legal/confidential/ru/" target="_blank" rel="noopener">политика конфиденциальности</a>.';
		}
		foreach ( array_filter( array_map( 'trim', explode( ',', (string) $c['services'] ) ), 'strlen' ) as $name ) {
			$items[] = '<strong>' . esc_html( $name ) . '</strong>. Сервис статистики или рекламы, работает по правилам своего владельца.';
		}
		if ( ! $items ) {
			return '<p>Сейчас сервисы статистики не подключены, и сайт не сохраняет таких cookie.</p>';
		}
		return '<p>Сейчас на сайте подключены:</p><ul><li>' . implode( '</li><li>', $items ) . '</li></ul>';
	}
);

add_shortcode(
	'bbc_cookie_choice',
	static function () {
		return bbc_cookies()['on'] ? '<p role="status" data-bbc-cookies-state></p><p><button type="button" class="bbc-cookies-change">Изменить выбор</button></p>' : '';
	}
);

// The cookie page is a document, not a page to find in a search, like the policy.
add_filter(
	'wp_robots',
	static function ( $robots ) {
		$page = is_page() ? get_queried_object() : null;
		if ( $page && BBC_COOKIE_PAGE === $page->post_name ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}
);
