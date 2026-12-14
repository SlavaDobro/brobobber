<?php
/**
 * Copies of the requests in a Telegram group. The bot token is kept only in the database of the
 * site: it is never printed back on the screen and never goes into an error text.
 *
 * @package Brobobber_Core
 */

defined( 'ABSPATH' ) || exit;

/** Saved connection: token, chat (id), title, api (address of the server). */
function bbc_telegram() {
	return wp_parse_args( (array) get_option( 'bbc_telegram', array() ), array( 'token' => '', 'chat' => '', 'title' => '', 'api' => '' ) );
}

/**
 * Stores the connection, without loading it on every page.
 *
 * @param array $changes Changed values.
 */
function bbc_telegram_save( $changes ) {
	update_option( 'bbc_telegram', array_merge( bbc_telegram(), $changes ), false );
}

/** Are the requests copied to Telegram? */
function bbc_telegram_ready() {
	$t = bbc_telegram();
	return $t['token'] && $t['chat'];
}

/**
 * Calls the Bot API.
 *
 * @param string $method  Method.
 * @param array  $params  Parameters.
 * @param int    $timeout Seconds to wait: a hosting that cannot reach Telegram hangs till the end.
 * @return mixed|WP_Error Result.
 */
function bbc_telegram_call( $method, $params = array(), $timeout = 5 ) {
	$t        = bbc_telegram();
	$response = wp_remote_post(
		( $t['api'] ? $t['api'] : 'https://api.telegram.org' ) . '/bot' . $t['token'] . '/' . $method,
		array(
			'timeout'     => $timeout,
			'redirection' => 0,
			'headers'     => array( 'Content-Type' => 'application/json' ),
			'body'        => wp_json_encode( (object) $params ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'network', 'Сайт не смог связаться с Telegram: хостинг не пропускает запрос. Подробности: ' . str_replace( $t['token'], '…', $response->get_error_message() ) );
	}
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || ! isset( $body['ok'] ) ) {
		return new WP_Error( 'network', 'Вместо Telegram ответил кто-то другой (код ' . (int) wp_remote_retrieve_response_code( $response ) . '). Похоже, хостинг не пропускает запрос.' );
	}
	if ( $body['ok'] ) {
		return $body['result'] ?? true;
	}
	$code  = (int) ( $body['error_code'] ?? 0 );
	$about = (string) ( $body['description'] ?? '' );
	$known = array(
		401 => 'Telegram не принял токен. Скопируйте его у @BotFather ещё раз, целиком.',
		404 => 'Telegram не принял токен. Скопируйте его у @BotFather ещё раз, целиком.',
		403 => 'Бота нет в группе или ему запрещено писать. Добавьте его в группу администратором.',
		409 => 'Бот уже подключён к другой программе, поэтому группу найти нельзя. Впишите ID группы вручную.',
	);
	return new WP_Error( 'telegram', $known[ $code ] ?? 'Telegram ответил: ' . $about, array( 'chat' => $body['parameters']['migrate_to_chat_id'] ?? 0 ) );
}

/**
 * Sends a text to the group.
 *
 * @param string $text Text.
 * @return true|WP_Error
 */
function bbc_telegram_send( $text ) {
	$send   = static function () use ( $text ) {
		return bbc_telegram_call( 'sendMessage', array( 'chat_id' => bbc_telegram()['chat'], 'text' => mb_substr( $text, 0, 4000 ), 'link_preview_options' => array( 'is_disabled' => true ) ) );
	};
	$result = $send();
	// A group that became a supergroup gets a new id, and Telegram tells it.
	if ( is_wp_error( $result ) && ! empty( $result->get_error_data()['chat'] ) ) {
		bbc_telegram_save( array( 'chat' => (string) $result->get_error_data()['chat'] ) );
		$result = $send();
	}
	return is_wp_error( $result ) ? $result : true;
}

/** Groups the bot has recently seen: id => title. */
function bbc_telegram_groups() {
	$updates = bbc_telegram_call( 'getUpdates', array( 'allowed_updates' => array( 'message', 'my_chat_member' ) ), 12 );
	if ( is_wp_error( $updates ) ) {
		return $updates;
	}
	$groups = array();
	foreach ( (array) $updates as $update ) {
		$event = $update['my_chat_member'] ?? $update['message'] ?? array();
		$chat  = $event['chat'] ?? array();
		if ( ! in_array( $chat['type'] ?? '', array( 'group', 'supergroup' ), true ) ) {
			continue;
		}
		$id = (string) $chat['id'];
		if ( ! empty( $event['migrate_to_chat_id'] ) || in_array( $event['new_chat_member']['status'] ?? '', array( 'left', 'kicked' ), true ) ) {
			unset( $groups[ $id ] );
		} else {
			$groups[ $id ] = sanitize_text_field( $chat['title'] ?? $id );
		}
	}
	return $groups;
}

/**
 * Sends a stored request. A failure is retried later, so that the visitor never waits for Telegram twice.
 *
 * @param int $id      Request.
 * @param int $attempt Attempt number, from zero.
 */
function bbc_telegram_request( $id, $attempt = 0 ) {
	if ( ! bbc_telegram_ready() || 'bb_request' !== get_post_type( $id ) || '1' === get_post_meta( $id, '_bb_telegram', true ) ) {
		return;
	}
	// Telegram did not answer a moment ago: leave this one to the background too.
	$result = 0 === $attempt && get_transient( 'bbc_telegram_down' ) ? new WP_Error( 'network', 'Telegram недавно не отвечал, отправка отложена.' ) : null;
	if ( ! $result ) {
		$lines = array( 'Новая заявка с сайта', '' );
		foreach ( bbc_request_labels() as $key => $label ) {
			$value = (string) get_post_meta( $id, '_bb_' . $key, true );
			if ( '' !== $value ) {
				$lines[] = $label . ': ' . $value;
			}
		}
		$result = bbc_telegram_send( implode( "\n", $lines ) );
		if ( is_wp_error( $result ) && 'network' === $result->get_error_code() ) {
			set_transient( 'bbc_telegram_down', 1, 10 * MINUTE_IN_SECONDS );
		} else {
			delete_transient( 'bbc_telegram_down' );
		}
	}
	if ( ! is_wp_error( $result ) ) {
		update_post_meta( $id, '_bb_telegram', '1' );
		delete_post_meta( $id, '_bb_telegram_error' );
		return;
	}
	update_post_meta( $id, '_bb_telegram', '0' );
	update_post_meta( $id, '_bb_telegram_error', wp_slash( $result->get_error_message() ) );
	$delays = array( 5, 30, 120 );
	if ( isset( $delays[ $attempt ] ) ) {
		wp_schedule_single_event( time() + $delays[ $attempt ] * MINUTE_IN_SECONDS, 'bbc_telegram_retry', array( $id, $attempt + 1 ) );
	}
}
add_action( 'bbc_telegram_retry', 'bbc_telegram_request', 10, 2 );

/** Prints the "Telegram" tab. */
function bbc_telegram_screen() {
	$t      = bbc_telegram();
	$notice = get_transient( 'bbc_telegram_notice' );
	if ( $notice ) {
		delete_transient( 'bbc_telegram_notice' );
		echo '<div class="notice notice-' . ( $notice['ok'] ? 'success' : 'error' ) . '"><p>' . esc_html( $notice['text'] ) . '</p></div>';
	}
	$groups = $notice['groups'] ?? array();
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="bbc-box" autocomplete="off"><input type="hidden" name="action" value="bbc_telegram">';
	wp_nonce_field( 'bbc_telegram' );
	if ( bbc_telegram_ready() ) {
		echo '<p class="bbc-ok">Подключено. Заявки приходят в группу «' . esc_html( $t['title'] ? $t['title'] : $t['chat'] ) . '».</p>';
		echo '<p>Письма на почту уходят как раньше.</p><p><button class="button button-primary" name="do" value="test">Отправить проверочное сообщение</button> <button class="button" name="do" value="off">Отключить</button></p>';
	} else {
		echo '<p>Бот будет присылать каждую заявку с сайта в группу Telegram. Он должен быть в этой группе администратором.</p>';
		echo '<div class="bbc-field"><label class="bbc-label" for="bbc-tg-token">Токен бота</label><input type="password" id="bbc-tg-token" name="token" autocomplete="new-password" spellcheck="false" aria-describedby="bbc-tg-help" placeholder="' . ( $t['token'] ? 'Уже сохранён' : '1234567890:AAA…' ) . '">';
		echo '<p class="description" id="bbc-tg-help">Его выдаёт @BotFather. Это пароль бота: не публикуйте его.</p></div>';
		if ( $groups ) {
			echo '<fieldset class="bbc-field"><legend class="bbc-label">В какую группу присылать</legend>';
			foreach ( $groups as $id => $title ) {
				echo '<p><label><input type="radio" name="chat" value="' . esc_attr( $id ) . '"> ' . esc_html( $title ) . '</label></p>';
			}
			echo '</fieldset>';
		}
		echo '<details class="bbc-field"><summary>Если не получается подключить</summary>';
		if ( ! $groups ) {
			echo '<div class="bbc-field"><label class="bbc-label" for="bbc-tg-chat">ID группы (число с минусом)</label><input type="text" id="bbc-tg-chat" name="chat" value="' . esc_attr( $t['chat'] ) . '"><p class="description">Обычно сайт находит группу сам.</p></div>';
		}
		echo '<div class="bbc-field"><label class="bbc-label" for="bbc-tg-api">Адрес сервера-посредника</label><input type="url" id="bbc-tg-api" name="api" value="' . esc_attr( $t['api'] ) . '" placeholder="https://api.telegram.org"><p class="description">Нужен, только если хостинг не пропускает запросы к Telegram. Посредник видит токен и заявки, поэтому он должен быть своим.</p></div></details>';
		echo '<p><button class="button button-primary" name="do" value="connect">Подключить</button></p>';
	}
	echo '</form>';
}

/**
 * Connects the bot: checks the token, finds the group and writes there.
 *
 * @param array $input Submitted form.
 * @return array{ok: bool, text: string, groups?: array}
 */
function bbc_telegram_connect( $input ) {
	$fail  = static function ( $text, $groups = array() ) {
		return array( 'ok' => false, 'text' => $text, 'groups' => $groups );
	};
	$token = preg_replace( '/\s+/', '', (string) ( $input['token'] ?? '' ) );
	if ( '' === $token ) {
		$token = bbc_telegram()['token'];
	}
	if ( ! preg_match( '/^\d{5,}:[A-Za-z0-9_-]{30,}$/', $token ) ) {
		return $fail( 'Вставьте токен целиком: цифры, двоеточие и длинный набор букв.' );
	}
	$api  = untrailingslashit( esc_url_raw( trim( (string) ( $input['api'] ?? '' ) ), array( 'https' ) ) );
	$chat = trim( (string) ( $input['chat'] ?? '' ) );
	$chat = preg_match( '/^-?\d+$/', $chat ) ? $chat : '';
	bbc_telegram_save( array( 'token' => $token, 'api' => $api, 'chat' => '', 'title' => '' ) );
	delete_transient( 'bbc_telegram_down' );

	$me = bbc_telegram_call( 'getMe', array(), 12 );
	if ( is_wp_error( $me ) ) {
		return $fail( $me->get_error_message() );
	}
	if ( ! $chat ) {
		$groups = bbc_telegram_groups();
		if ( is_wp_error( $groups ) ) {
			return $fail( $groups->get_error_message() );
		}
		if ( ! $groups ) {
			return $fail( 'Токен верный, но группу бот пока не видит. Напишите в группе сообщение /start@' . sanitize_text_field( $me['username'] ?? '' ) . ' и нажмите «Подключить» ещё раз. Токен вставлять заново не нужно.' );
		}
		if ( count( $groups ) > 1 ) {
			return $fail( 'Бот состоит в нескольких группах. Выберите нужную и нажмите «Подключить».', $groups );
		}
		$chat = (string) array_key_first( $groups );
	}
	$info = bbc_telegram_call( 'getChat', array( 'chat_id' => $chat ) );
	if ( is_wp_error( $info ) ) {
		return $fail( $info->get_error_message() );
	}
	bbc_telegram_save( array( 'chat' => $chat, 'title' => sanitize_text_field( $info['title'] ?? '' ) ) );
	$sent = bbc_telegram_send( 'Бот подключён к сайту. Сюда будут приходить заявки.' );
	if ( is_wp_error( $sent ) ) {
		bbc_telegram_save( array( 'chat' => '', 'title' => '' ) );
		return $fail( $sent->get_error_message() );
	}
	return array( 'ok' => true, 'text' => 'Готово. Проверьте группу: бот написал туда сообщение.' );
}

add_action(
	'admin_post_bbc_telegram',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Недостаточно прав.', '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'bbc_telegram' );
		$input = array_map( 'sanitize_text_field', wp_unslash( array_intersect_key( $_POST, array_flip( array( 'do', 'token', 'chat', 'api' ) ) ) ) );
		$do    = $input['do'] ?? 'connect';
		if ( 'off' === $do ) {
			delete_option( 'bbc_telegram' );
			$notice = array( 'ok' => true, 'text' => 'Telegram отключён, токен удалён с сайта.' );
		} elseif ( 'test' === $do ) {
			$sent   = bbc_telegram_send( 'Проверка связи: сайт на месте.' );
			$notice = is_wp_error( $sent ) ? array( 'ok' => false, 'text' => $sent->get_error_message() ) : array( 'ok' => true, 'text' => 'Сообщение отправлено, проверьте группу.' );
		} else {
			$notice = bbc_telegram_connect( $input );
		}
		set_transient( 'bbc_telegram_notice', $notice, 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'admin.php?page=brobobber&tab=telegram' ) );
		exit;
	}
);
