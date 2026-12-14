<?php
/**
 * Public trial intake processing, email notifications, and admin admissions queue.
 */

namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Fetches a single trial row by primary ID.
 */
function trial_get_row( int $trial_id ): ?object {
	global $wpdb;
	if ( $trial_id <= 0 ) {
		return null;
	}
	$table = trials_table();
	$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $trial_id ) );
	return is_object( $row ) ? $row : null;
}

/**
 * Redirects back to the localized book-free-trial page without PII in query parameters.
 *
 * @param array<string, mixed> $payload Optional transient payload (errors, values, meta).
 */
function trial_redirect_result( bool $is_ar, string $result, array $payload = array() ): void {
	$args = array( 'tp_result' => $result );
	// A URL alone must never be sufficient to claim that a request was saved.
	if ( $payload || in_array( $result, array( 'saved', 'duplicate' ), true ) ) {
		$payload['result'] = $result;
		if ( isset( $payload['values'] ) ) {
			$secret = bin2hex( random_bytes( 16 ) );
			$payload['owner'] = hash( 'sha256', $secret );
			setcookie( 'tp_form_owner', $secret, array(
				'expires' => time() + 300, 'path' => '/', 'secure' => is_ssl(),
				'httponly' => true, 'samesite' => 'Lax',
			) );
		}
		$ref = bin2hex( random_bytes( 16 ) );
		set_transient( 'tp_trial_res_' . $ref, $payload, 5 * MINUTE_IN_SECONDS );
		$args['tp_ref'] = $ref;
	}
	$url = add_query_arg( $args, page_url( 'book-free-trial', $is_ar ) );
	wp_safe_redirect( $url );
	exit;
}

/**
 * Extracts and validates the client IP address for rate limiting.
 */
function trial_client_ip(): string {
	$ip = $_SERVER['REMOTE_ADDR'] ?? '';
	if ( is_string( $ip ) && false !== filter_var( $ip, FILTER_VALIDATE_IP ) ) {
		return $ip;
	}
	return 'unknown';
}

/**
 * Enforces a fixed-window IP throttle using WordPress transients.
 */
function trial_check_and_bump_throttle(): bool {
	$limit  = max( 1, (int) apply_filters( 'tp_trial_throttle_limit', 10 ) );
	$window = max( 60, (int) apply_filters( 'tp_trial_throttle_window', 10 * MINUTE_IN_SECONDS ) );
	$key    = 'tp_trial_rl_' . substr( hash_hmac( 'sha256', trial_client_ip(), wp_salt( 'nonce' ) ), 0, 32 );
	$now    = time();
	$entry  = get_transient( $key );

	if ( is_array( $entry ) && isset( $entry['count'], $entry['expires'] ) && (int) $entry['expires'] > $now ) {
		if ( (int) $entry['count'] >= $limit ) {
			return false;
		}
		$entry['count'] = (int) $entry['count'] + 1;
		set_transient( $key, $entry, max( 1, (int) $entry['expires'] - $now ) );
		return true;
	}

	set_transient(
		$key,
		array(
			'count'   => 1,
			'expires' => $now + $window,
		),
		$window
	);
	return true;
}

/**
 * Sanitizes header text against CRLF injection.
 */
function trial_clean_mail_header_text( string $value ): string {
	return trim( str_replace( array( "\r", "\n" ), '', sanitize_text_field( $value ) ) );
}

/**
 * Sends a single plain-text UTF-8 email via wp_mail.
 */
function trial_mail_send( string $to, string $subject, string $body, array $extra_headers = array() ): bool {
	if ( ! is_email( $to ) ) {
		return false;
	}
	$headers = array_merge(
		array( 'Content-Type: text/plain; charset=UTF-8' ),
		$extra_headers
	);
	return (bool) wp_mail( $to, trial_clean_mail_header_text( $subject ), $body, $headers );
}

/**
 * Atomically claims a mail column for sending so concurrent requests never double-send.
 *
 * @param list<string> $allowed_states States eligible to claim before sending.
 */
function trial_claim_mail_send( int $trial_id, string $column, array $allowed_states, bool $require_confirmed = false ): bool {
	global $wpdb;
	$allowed_columns = array( 'admin_mail', 'applicant_mail', 'confirmation_mail' );
	if ( ! in_array( $column, $allowed_columns, true ) || empty( $allowed_states ) ) {
		return false;
	}
	$table        = trials_table();
	$placeholders = implode( ',', array_fill( 0, count( $allowed_states ), '%s' ) );
	$extra_where  = $require_confirmed
		? " AND appointment_utc IS NOT NULL AND status IN ('confirmed','contacted','completed','converted')"
		: '';
	$params       = array_merge( array( 'sending', $trial_id ), $allowed_states );
	$sql          = "UPDATE {$table} SET {$column} = %s WHERE id = %d AND {$column} IN ({$placeholders}){$extra_where}";
	$updated      = $wpdb->query( $wpdb->prepare( $sql, $params ) );
	return 1 === (int) $updated;
}

/**
 * Updates a mail column state ('sent' or 'failed') after wp_mail completes.
 */
function trial_update_mail_state( int $trial_id, string $column, bool $sent ): void {
	global $wpdb;
	if ( ! in_array( $column, array( 'admin_mail', 'applicant_mail', 'confirmation_mail' ), true ) ) {
		return;
	}
	$wpdb->update(
		trials_table(),
		array( $column => $sent ? 'sent' : 'failed' ),
		array( 'id' => $trial_id ),
		array( '%s' ),
		array( '%d' )
	);
}

/**
 * Sends the internal admissions inbox notification email once per trial request.
 */
function send_admin_trial_notification( int $trial_id ): bool {
	$row = trial_get_row( $trial_id );
	if ( ! $row || 'sent' === $row->admin_mail ) {
		return false;
	}
	if ( ! trial_claim_mail_send( $trial_id, 'admin_mail', array( 'pending', 'failed' ) ) ) {
		return false;
	}

	$inbox = setting( 'inbox' ) ?: get_option( 'admin_email' );
	if ( ! is_string( $inbox ) || ! is_email( $inbox ) ) {
		trial_update_mail_state( $trial_id, 'admin_mail', false );
		return false;
	}

	$prefs       = trial_preferences( false );
	$track_label = trial_display_track( (string) $row->track, (int) $row->program_id, false );
	$pref_label  = $prefs[ $row->preference ] ?? (string) $row->preference;
	$pref_time   = trial_format_utc_in_timezone( $row->preferred_utc, (string) $row->timezone );
	$queue_url   = admin_url( 'admin.php?page=tp-trials' );

	$lines = array(
		sprintf( '[Tahfeez Path] New free trial request #%d', (int) $row->id ),
		'',
		'Applicant: ' . $row->name,
		'Email: ' . $row->email,
		'WhatsApp: ' . ( '' !== $row->phone ? $row->phone : 'Not provided' ),
		'Language: ' . strtoupper( (string) $row->language ),
		'Track / Program: ' . $track_label . ( (int) $row->program_id > 0 ? ' (Program #' . (int) $row->program_id . ')' : '' ),
		'Teacher preference: ' . $pref_label,
		sprintf( 'Preferred regular duration: %d minutes (free trial is 30 minutes)', (int) $row->minutes ),
		'Time zone: ' . $row->timezone,
		'Preferred slot: ' . ( '' !== $pref_time['local'] ? $pref_time['local'] . ' (' . $pref_time['offset'] . ') / ' . $pref_time['utc'] : 'Not specified' ),
		'Submitted (UTC): ' . $row->created_utc . ' UTC',
		'',
		'Manage request: ' . $queue_url,
	);

	$headers = is_email( (string) $row->email )
		? array( 'Reply-To: ' . $row->email )
		: array();

	$subject = sprintf( '[Tahfeez Path] Trial request #%d — %s', (int) $row->id, $track_label );
	$sent    = trial_mail_send( $inbox, $subject, implode( "\n", $lines ), $headers );
	trial_update_mail_state( $trial_id, 'admin_mail', $sent );

	return $sent;
}

/**
 * Sends the localized acknowledgement email to the applicant once per trial request.
 */
function send_applicant_trial_acknowledgement( int $trial_id ): bool {
	$row = trial_get_row( $trial_id );
	if ( ! $row || 'sent' === $row->applicant_mail ) {
		return false;
	}
	if ( ! trial_claim_mail_send( $trial_id, 'applicant_mail', array( 'pending', 'failed' ) ) ) {
		return false;
	}

	$is_ar       = ( 'ar' === $row->language );
	$prefs       = trial_preferences( $is_ar );
	$track_label = trial_display_track( (string) $row->track, (int) $row->program_id, $is_ar );
	$pref_label  = $prefs[ $row->preference ] ?? (string) $row->preference;
	$pref_time   = trial_format_utc_in_timezone( $row->preferred_utc, (string) $row->timezone );
	$guarantee   = trial_t( setting( 'guarantee' ), setting( 'guarantee_ar' ), $is_ar );
	$wa_url      = trial_whatsapp_url( $track_label, (string) $row->preference, $is_ar );

	$slot_text = '' !== $pref_time['local']
		? sprintf( '%s (%s / %s)', $pref_time['local'], $pref_time['tz'], $pref_time['utc'] )
		: trial_t( 'Not specified (our team will coordinate with you)', 'غير محدد (سينسق معك فريقنا)', $is_ar );

	if ( $is_ar ) {
		$subject = 'استلمنا طلبك لحجز جلسة تحديد مستوى مجانية — ' . get_bloginfo( 'name' );
		$lines   = array(
			'السلام عليكم ' . $row->name . '،',
			'',
			'شكرًا لتواصلك مع ' . get_bloginfo( 'name' ) . '. تم استلام طلبك لحجز جلسة تحديد المستوى المجانية (٣٠ دقيقة).',
			'هذه رسالة تأكيد بالاستلام، وسيتواصل معك فريق القبول قريبًا لتأكيد الموعد النهائي.',
			'',
			'ملخص الطلب:',
			'- المسار / البرنامج: ' . $track_label,
			'- تفضيل المعلم: ' . $pref_label,
			sprintf( '- مدة الحصة المنتظمة المفضلة: %d دقيقة (الجلسة المجانية ٣٠ دقيقة)', (int) $row->minutes ),
			'- المنطقة الزمنية: ' . $row->timezone,
			'- الموعد المفضل: ' . $slot_text,
			'',
			$guarantee,
			'',
			'للاستفسار أو التواصل عبر واتساب: ' . $wa_url,
			'البريد الإلكتروني: ' . setting( 'email' ),
		);
	} else {
		$subject = 'We received your free trial request — ' . get_bloginfo( 'name' );
		$lines   = array(
			'Assalamu Alaikum ' . $row->name . ',',
			'',
			'Thank you for requesting a free 30-minute placement session with ' . get_bloginfo( 'name' ) . '.',
			'This is an acknowledgement that your request is saved. Our admissions team will review it and send a separate confirmation email once your appointment time is finalized.',
			'',
			'Request summary:',
			'- Track / Program: ' . $track_label,
			'- Teacher preference: ' . $pref_label,
			sprintf( '- Preferred regular duration: %d minutes (free trial itself is 30 minutes)', (int) $row->minutes ),
			'- Time zone: ' . $row->timezone,
			'- Requested time: ' . $slot_text,
			'',
			$guarantee,
			'',
			'WhatsApp: ' . $wa_url,
			'Email: ' . setting( 'email' ),
		);
	}

	$sent = trial_mail_send( (string) $row->email, $subject, implode( "\n", $lines ) );
	trial_update_mail_state( $trial_id, 'applicant_mail', $sent );

	return $sent;
}

/**
 * Sends the localized appointment confirmation email to the student after admin confirmation.
 */
function send_student_trial_confirmation( int $trial_id ): bool {
	$row = trial_get_row( $trial_id );
	if ( ! $row || 'sent' === $row->confirmation_mail || empty( $row->appointment_utc ) ) {
		return false;
	}
	if ( ! trial_claim_mail_send( $trial_id, 'confirmation_mail', array( 'none', 'failed' ), true ) ) {
		return false;
	}

	$is_ar       = ( 'ar' === $row->language );
	$prefs       = trial_preferences( $is_ar );
	$track_label = trial_display_track( (string) $row->track, (int) $row->program_id, $is_ar );
	$pref_label  = $prefs[ $row->preference ] ?? (string) $row->preference;
	$appt_time   = trial_format_utc_in_timezone( $row->appointment_utc, (string) $row->timezone );
	$guarantee   = trial_t( setting( 'guarantee' ), setting( 'guarantee_ar' ), $is_ar );
	$wa_url      = trial_whatsapp_url( $track_label, (string) $row->preference, $is_ar );

	$when_text = sprintf( '%s (%s, %s) — %s', $appt_time['local'], $appt_time['tz'], $appt_time['offset'], $appt_time['utc'] );

	if ( $is_ar ) {
		$subject = 'تم تأكيد موعد جلستك المجانية — ' . get_bloginfo( 'name' );
		$lines   = array(
			'السلام عليكم ' . $row->name . '،',
			'',
			'يسرنا إبلاغك بتأكيد موعد جلسة تحديد المستوى المجانية (٣٠ دقيقة) مع ' . get_bloginfo( 'name' ) . '.',
			'',
			'تفاصيل الموعد المؤكد:',
			'- الموعد بتوقيتك: ' . $when_text,
			'- المسار / البرنامج: ' . $track_label,
			'- تفضيل المعلم: ' . $pref_label,
			sprintf( '- مدة الحصة المنتظمة المختارة لاحقًا: %d دقيقة', (int) $row->minutes ),
			'',
			$guarantee,
			'',
			'للتنسيق أو تعديل الموعد: ' . $wa_url,
			'البريد الإلكتروني: ' . setting( 'email' ),
		);
	} else {
		$subject = 'Your free 30-minute trial appointment is confirmed — ' . get_bloginfo( 'name' );
		$lines   = array(
			'Assalamu Alaikum ' . $row->name . ',',
			'',
			'Your free 30-minute placement session with ' . get_bloginfo( 'name' ) . ' has been confirmed.',
			'',
			'Confirmed appointment details:',
			'- Date & time: ' . $when_text,
			'- Track / Program: ' . $track_label,
			'- Teacher preference: ' . $pref_label,
			sprintf( '- Preferred regular duration: %d minutes', (int) $row->minutes ),
			'',
			$guarantee,
			'',
			'Need to reschedule or message us? WhatsApp: ' . $wa_url,
			'Email: ' . setting( 'email' ),
		);
	}

	$sent = trial_mail_send( (string) $row->email, $subject, implode( "\n", $lines ) );
	trial_update_mail_state( $trial_id, 'confirmation_mail', $sent );

	return $sent;
}

/**
 * Handles both authenticated and unauthenticated public trial form submissions.
 */
function handle_trial_submission(): void {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_safe_redirect( page_url( 'book-free-trial', false ) );
		exit;
	}

	$is_ar = ( 'ar' === field( 'tp_lang' ) );

	if ( ! wp_verify_nonce( field( 'tp_trial_nonce' ), 'tp_trial_submit' ) ) {
		trial_redirect_result( $is_ar, 'nonce_failed' );
	}

	// Reject bot submissions caught by the honeypot before persistence or email.
	if ( '' !== field( 'tp_website' ) ) {
		trial_redirect_result( $is_ar, 'invalid' );
	}

	if ( ! trial_check_and_bump_throttle() ) {
		trial_redirect_result( $is_ar, 'throttled' );
	}

	$raw_track       = field( 'track' );
	$raw_pref        = strtolower( field( 'preference' ) );
	$raw_minutes     = field( 'minutes' );
	$raw_name        = field( 'name' );
	$raw_email       = field( 'email' );
	$raw_phone       = field( 'phone' );
	$raw_timezone    = field( 'timezone' );
	$raw_local_dt    = field( 'preferred_local' );
	$privacy_ok      = ( '1' === field( 'privacy' ) );
	$request_token   = field( 'tp_request_token' );

	$errors = array();

	$resolved_track = trial_resolve_track( $raw_track );
	if ( ! $resolved_track['valid'] ) {
		$errors['track'] = trial_t( 'Please choose a valid starting track or program.', 'يرجى اختيار مسار أو برنامج صالح.', $is_ar );
	}

	$preferences = trial_preferences( $is_ar );
	if ( ! isset( $preferences[ $raw_pref ] ) ) {
		$errors['preference'] = trial_t( 'Please choose a valid teacher preference.', 'يرجى اختيار تفضيل معلم صالح.', $is_ar );
	}

	$minutes = ctype_digit( $raw_minutes ) ? (int) $raw_minutes : 0;
	if ( ! in_array( $minutes, array( 30, 45, 60 ), true ) ) {
		$errors['minutes'] = trial_t( 'Please choose 30, 45, or 60 minutes for your preferred regular duration.', 'يرجى اختيار ٣٠ أو ٤٥ أو ٦٠ دقيقة لمدة الحصة المنتظمة.', $is_ar );
	} elseif ( $resolved_track['valid'] && ! in_array( $minutes, $resolved_track['durations'], true ) ) {
		$errors['minutes'] = sprintf(
			trial_t( 'This program only offers %s-minute regular lessons.', 'هذا البرنامج يتيح الحصص المنتظمة بمدة %s دقيقة فقط.', $is_ar ),
			implode( ' / ', $resolved_track['durations'] )
		);
	}

	$name = sanitize_text_field( $raw_name );
	if ( mb_strlen( $name ) < 2 || mb_strlen( $name ) > 150 ) {
		$errors['name'] = trial_t( 'Please enter your full name (2 to 150 characters).', 'يرجى إدخال الاسم الكامل (من حرفين إلى ١٥٠ حرفًا).', $is_ar );
	}

	$email = sanitize_email( $raw_email );
	if ( $email !== $raw_email || ! is_email( $email ) || mb_strlen( $email ) > 190 ) {
		$errors['email'] = trial_t( 'Please enter a valid email address.', 'يرجى إدخال بريد إلكتروني صحيح.', $is_ar );
	}

	$phone = sanitize_text_field( $raw_phone );
	if ( '' !== $phone ) {
		$digits = (string) preg_replace( '/\D/', '', $phone );
		if ( mb_strlen( $phone ) > 32 || ! preg_match( '/^\+?[0-9 ()-]+$/', $phone ) || strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
			$errors['phone'] = trial_t( 'Enter a valid WhatsApp number (7–15 digits) or leave it blank.', 'أدخل رقم واتساب صحيحًا (٧ إلى ١٥ رقمًا) أو اتركه فارغًا.', $is_ar );
		}
	}

	$tz_obj   = trial_validate_timezone( $raw_timezone );
	$timezone = $tz_obj ? $tz_obj->getName() : '';
	if ( '' === $timezone || strlen( $timezone ) > 80 ) {
		$errors['timezone'] = trial_t( 'Please select a valid IANA time zone.', 'يرجى اختيار منطقة زمنية صالحة.', $is_ar );
	}

	$preferred_utc = null;
	if ( '' !== $raw_local_dt ) {
		if ( '' === $timezone ) {
			$errors['preferred_local'] = trial_t( 'Select a valid time zone before specifying a local date and time.', 'اختر منطقة زمنية صالحة قبل تحديد التاريخ والوقت.', $is_ar );
		} else {
			$parsed_dt = trial_parse_local_datetime_to_utc( $raw_local_dt, $timezone, $is_ar, true );
			if ( ! $parsed_dt['ok'] ) {
				$errors['preferred_local'] = $parsed_dt['message'];
			} else {
				$preferred_utc = $parsed_dt['utc'];
			}
		}
	}

	if ( ! $privacy_ok ) {
		$errors['privacy'] = trial_t( 'Please acknowledge the privacy policy to submit.', 'يرجى الموافقة على سياسة الخصوصية لإرسال الطلب.', $is_ar );
	}

	if ( ! empty( $errors ) ) {
		trial_redirect_result(
			$is_ar,
			'invalid',
			array(
				'errors' => $errors,
				'values' => array(
					'track'           => $resolved_track['valid'] ? $resolved_track['option_value'] : '',
					'preference'      => isset( $preferences[ $raw_pref ] ) ? $raw_pref : 'any',
					'minutes'         => (string) ( $minutes ?: 30 ),
					'name'            => mb_substr( $name, 0, 150 ),
					'email'           => mb_substr( sanitize_text_field( $raw_email ), 0, 190 ),
					'phone'           => mb_substr( $phone, 0, 32 ),
					'timezone'        => $timezone,
					'preferred_local' => substr( sanitize_text_field( $raw_local_dt ), 0, 16 ),
					'privacy'         => $privacy_ok ? '1' : '',
				),
			)
		);
	}

	// Token-level idempotency check prevents double-click / Back-button replays.
	$token_valid     = (bool) preg_match( '/^[a-f0-9-]{16,64}$/i', $request_token );
	$token_cache_key = $token_valid ? 'tp_trial_tok_' . hash( 'sha256', $request_token . strtolower( $email ) ) : '';
	if ( '' !== $token_cache_key && get_transient( $token_cache_key ) ) {
		trial_redirect_result( $is_ar, 'duplicate' );
	}

	global $wpdb;
	$table            = trials_table();
	$normalized_email = strtolower( $email );
	$cutoff_utc       = gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS );

	// Suppress duplicate open requests or identical requests sent within the last 24 hours.
	if ( null === $preferred_utc ) {
		$existing_id = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table}
				WHERE LOWER(email) = %s
					AND program_id = %d
					AND track = %s
					AND minutes = %d
					AND preference = %s
					AND preferred_utc IS NULL
					AND (status IN ('pending','confirmed','contacted') OR created_utc >= %s)
				LIMIT 1",
				$normalized_email,
				$resolved_track['program_id'],
				$resolved_track['track'],
				$minutes,
				$raw_pref,
				$cutoff_utc
			)
		);
	} else {
		$existing_id = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM {$table}
				WHERE LOWER(email) = %s
					AND program_id = %d
					AND track = %s
					AND minutes = %d
					AND preference = %s
					AND preferred_utc = %s
					AND (status IN ('pending','confirmed','contacted') OR created_utc >= %s)
				LIMIT 1",
				$normalized_email,
				$resolved_track['program_id'],
				$resolved_track['track'],
				$minutes,
				$raw_pref,
				$preferred_utc,
				$cutoff_utc
			)
		);
	}

	if ( $existing_id ) {
		if ( '' !== $token_cache_key ) {
			set_transient( $token_cache_key, (int) $existing_id, 15 * MINUTE_IN_SECONDS );
		}
		trial_redirect_result( $is_ar, 'duplicate' );
	}

	$bucket      = (int) floor( time() / ( 15 * MINUTE_IN_SECONDS ) );
	$request_key = hash(
		'sha256',
		implode(
			'|',
			array(
				$normalized_email,
				(string) $resolved_track['program_id'],
				$resolved_track['track'],
				(string) $minutes,
				$raw_pref,
				$preferred_utc ?? 'none',
				(string) $bucket,
			)
		)
	);
	$created_utc = gmdate( 'Y-m-d H:i:s' );
	$lang_code   = $is_ar ? 'ar' : 'en';

	if ( null === $preferred_utc ) {
		$inserted = $wpdb->query(
			$wpdb->prepare(
				"INSERT IGNORE INTO {$table}
					(request_key, name, email, phone, timezone, track, program_id, minutes, preference, language, created_utc, status, applicant_mail, admin_mail, confirmation_mail)
				VALUES (%s, %s, %s, %s, %s, %s, %d, %d, %s, %s, %s, 'pending', 'pending', 'pending', 'none')",
				$request_key,
				$name,
				$email,
				$phone,
				$timezone,
				$resolved_track['track'],
				$resolved_track['program_id'],
				$minutes,
				$raw_pref,
				$lang_code,
				$created_utc
			)
		);
	} else {
		$inserted = $wpdb->query(
			$wpdb->prepare(
				"INSERT IGNORE INTO {$table}
					(request_key, name, email, phone, timezone, track, program_id, minutes, preference, language, preferred_utc, created_utc, status, applicant_mail, admin_mail, confirmation_mail)
				VALUES (%s, %s, %s, %s, %s, %s, %d, %d, %s, %s, %s, %s, 'pending', 'pending', 'pending', 'none')",
				$request_key,
				$name,
				$email,
				$phone,
				$timezone,
				$resolved_track['track'],
				$resolved_track['program_id'],
				$minutes,
				$raw_pref,
				$lang_code,
				$preferred_utc,
				$created_utc
			)
		);
	}

	$trial_id = (int) $wpdb->insert_id;

	if ( 1 !== (int) $inserted || $trial_id <= 0 ) {
		$race_id = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE request_key = %s LIMIT 1", $request_key ) );
		if ( $race_id ) {
			if ( '' !== $token_cache_key ) {
				set_transient( $token_cache_key, (int) $race_id, 15 * MINUTE_IN_SECONDS );
			}
			trial_redirect_result( $is_ar, 'duplicate' );
		}
		trial_redirect_result( $is_ar, 'save_failed' );
	}

	if ( '' !== $token_cache_key ) {
		set_transient( $token_cache_key, $trial_id, 15 * MINUTE_IN_SECONDS );
	}

	measure_trial( 'trial_saved', $trial_id );
	$admin_sent     = send_admin_trial_notification( $trial_id );
	$applicant_sent = send_applicant_trial_acknowledgement( $trial_id );

	if ( $admin_sent && $applicant_sent ) {
		trial_redirect_result( $is_ar, 'saved' );
	}

	trial_redirect_result(
		$is_ar,
		'saved_mail_failed',
		array(
			'meta' => array(
				'admin_mail'     => $admin_sent ? 'sent' : 'failed',
				'applicant_mail' => $applicant_sent ? 'sent' : 'failed',
			),
		)
	);
}
add_action( 'admin_post_nopriv_tp_trial_submit', __NAMESPACE__ . '\\handle_trial_submission' );
add_action( 'admin_post_tp_trial_submit', __NAMESPACE__ . '\\handle_trial_submission' );

/**
 * Redirects back to the wp-admin trial queue preserving active filters.
 */
function trial_admin_redirect( string $notice, string $filter_status = '', int $paged = 1, string $error_detail = '' ): void {
	if ( '' !== $error_detail ) {
		set_transient( 'tp_trial_admin_err_' . get_current_user_id(), $error_detail, 2 * MINUTE_IN_SECONDS );
	}
	$args = array(
		'page'      => 'tp-trials',
		'tp_notice' => $notice,
	);
	if ( '' !== $filter_status && 'all' !== $filter_status ) {
		$args['status'] = $filter_status;
	}
	if ( $paged > 1 ) {
		$args['paged'] = $paged;
	}
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * Handles staff workflow status updates and appointment confirmation.
 */
function handle_admin_trial_update(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage trial requests.', 'tahfeez-path-core' ), 403 );
	}

	$trial_id      = absint( field( 'trial_id' ) );
	$filter_status = sanitize_key( field( 'filter_status' ) );
	$paged         = max( 1, absint( field( 'paged' ) ) );

	check_admin_referer( 'tp_trial_admin_update_' . $trial_id );

	$row = trial_get_row( $trial_id );
	if ( ! $row ) {
		trial_admin_redirect( 'not_found', $filter_status, $paged );
	}

	$next_status = sanitize_key( field( 'next_status' ) );
	$statuses    = trial_statuses( false );
	if ( ! isset( $statuses[ $next_status ] ) || ! trial_can_transition( (string) $row->status, $next_status ) ) {
		trial_admin_redirect(
			'invalid_transition',
			$filter_status,
			$paged,
			sprintf( 'Transition from "%s" to "%s" is not allowed.', $row->status, $next_status )
		);
	}

	global $wpdb;
	$table = trials_table();

	if ( 'confirmed' === $next_status ) {
		$appt_local = field( 'appointment_local' );
		if ( '' === $appt_local ) {
			trial_admin_redirect(
				'invalid_appointment',
				$filter_status,
				$paged,
				sprintf( 'Select an appointment date and time in %s before confirming.', $row->timezone )
			);
		}
		$parsed = trial_parse_local_datetime_to_utc( $appt_local, (string) $row->timezone, false, true );
		if ( ! $parsed['ok'] ) {
			trial_admin_redirect( 'invalid_appointment', $filter_status, $paged, $parsed['message'] );
		}

		$updated = $wpdb->update(
			$table,
			array(
				'status'          => 'confirmed',
				'confirmation_mail' => 'none',
				'appointment_utc' => $parsed['utc'],
			),
			array(
				'id'     => $trial_id,
				'status' => $row->status,
			),
			array( '%s', '%s', '%s' ),
			array( '%d', '%s' )
		);

		if ( false === $updated || 0 === (int) $updated ) {
			trial_admin_redirect( 'update_failed', $filter_status, $paged );
		}

		$sent = send_student_trial_confirmation( $trial_id );
		trial_admin_redirect( $sent ? 'confirmed_sent' : 'confirmed_mail_failed', $filter_status, $paged );
	}

	$updated = $wpdb->update(
		$table,
		array( 'status' => $next_status ),
		array(
			'id'     => $trial_id,
			'status' => $row->status,
		),
		array( '%s' ),
		array( '%d', '%s' )
	);

	if ( false === $updated || 0 === (int) $updated ) {
		trial_admin_redirect( 'update_failed', $filter_status, $paged );
	}

	if ( 'converted' === $next_status ) {
		measure_trial( 'converted', $trial_id );
	}
	trial_admin_redirect( 'status_updated', $filter_status, $paged );
}
add_action( 'admin_post_tp_trial_admin_update', __NAMESPACE__ . '\\handle_admin_trial_update' );

/**
 * Handles staff manual retry of failed email deliveries without resending sent emails.
 */
function handle_admin_retry_mail(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage trial requests.', 'tahfeez-path-core' ), 403 );
	}

	$trial_id      = absint( field( 'trial_id' ) );
	$mail_type     = sanitize_key( field( 'mail_type' ) );
	$filter_status = sanitize_key( field( 'filter_status' ) );
	$paged         = max( 1, absint( field( 'paged' ) ) );

	check_admin_referer( 'tp_trial_retry_mail_' . $trial_id );

	$row = trial_get_row( $trial_id );
	if ( ! $row || ! in_array( $mail_type, array( 'admin', 'applicant', 'confirmation' ), true ) ) {
		trial_admin_redirect( 'not_found', $filter_status, $paged );
	}

	$col_map = array(
		'admin'        => 'admin_mail',
		'applicant'    => 'applicant_mail',
		'confirmation' => 'confirmation_mail',
	);
	$col     = $col_map[ $mail_type ];

	if ( 'sent' === $row->$col ) {
		trial_admin_redirect( 'mail_already_sent', $filter_status, $paged );
	}

	if ( 'confirmation' === $mail_type && ( empty( $row->appointment_utc ) || ! in_array( $row->status, array( 'confirmed', 'contacted', 'completed', 'converted' ), true ) ) ) {
		trial_admin_redirect( 'mail_not_ready', $filter_status, $paged );
	}

	$sent = match ( $mail_type ) {
		'admin'        => send_admin_trial_notification( $trial_id ),
		'applicant'    => send_applicant_trial_acknowledgement( $trial_id ),
		'confirmation' => send_student_trial_confirmation( $trial_id ),
	};

	trial_admin_redirect( $sent ? 'mail_sent' : 'mail_failed', $filter_status, $paged );
}
add_action( 'admin_post_tp_trial_retry_mail', __NAMESPACE__ . '\\handle_admin_retry_mail' );

/**
 * Renders an admin feedback banner for queue actions.
 */
function trial_render_admin_notice(): void {
	$notice = sanitize_key( field( 'tp_notice', $_GET ) );
	if ( '' === $notice ) {
		return;
	}

	$err_key = 'tp_trial_admin_err_' . get_current_user_id();
	$detail  = get_transient( $err_key );
	if ( false !== $detail ) {
		delete_transient( $err_key );
	}

	$messages = array(
		'confirmed_sent'        => array( 'success', 'Appointment confirmed and confirmation email sent to the student.' ),
		'confirmed_mail_failed' => array( 'warning', 'Appointment confirmed and saved, but the student confirmation email failed. Use Retry to resend it.' ),
		'status_updated'        => array( 'success', 'Trial request status updated.' ),
		'mail_sent'             => array( 'success', 'Failed email retried and delivered.' ),
		'mail_failed'           => array( 'error', 'Email retry failed again. Check WordPress mail configuration and try again.' ),
		'mail_already_sent'     => array( 'info', 'That email was already sent earlier, so no duplicate email was sent.' ),
		'mail_not_ready'        => array( 'error', 'Confirmation emails can only be sent after an appointment is confirmed.' ),
		'invalid_transition'    => array( 'error', is_string( $detail ) && '' !== $detail ? $detail : 'That status transition is not allowed.' ),
		'invalid_appointment'   => array( 'error', is_string( $detail ) && '' !== $detail ? $detail : 'Invalid appointment date/time for the student time zone.' ),
		'update_failed'         => array( 'error', 'Could not update the trial request (it may have changed concurrently).' ),
		'not_found'             => array( 'error', 'Trial request not found.' ),
	);

	if ( ! isset( $messages[ $notice ] ) ) {
		return;
	}

	[ $type, $text ] = $messages[ $notice ];
	printf(
		'<div class="notice notice-%s is-dismissible"><p>%s</p></div>',
		esc_attr( $type ),
		esc_html( $text )
	);
}

/**
 * Renders the paginated admissions trial queue screen registered in Settings.
 */
function queue_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'tahfeez-path-core' ), 403 );
	}

	global $wpdb;
	$table         = trials_table();
	$statuses      = trial_statuses( false );
	$preferences   = trial_preferences( false );
	$mail_statuses = trial_mail_statuses( false );

	$filter_status = sanitize_key( field( 'status', $_GET ) );
	if ( '' !== $filter_status && ! isset( $statuses[ $filter_status ] ) ) {
		$filter_status = '';
	}

	$per_page = 20;
	$paged    = max( 1, absint( field( 'paged', $_GET ) ) );
	$offset   = ( $paged - 1 ) * $per_page;

	$count_rows = $wpdb->get_results( "SELECT status, COUNT(*) AS total FROM {$table} GROUP BY status" );
	$counts     = array_fill_keys( array_keys( $statuses ), 0 );
	$total_all  = 0;
	if ( is_array( $count_rows ) ) {
		foreach ( $count_rows as $count_row ) {
			$st = (string) $count_row->status;
			$c  = (int) $count_row->total;
			if ( isset( $counts[ $st ] ) ) {
				$counts[ $st ] = $c;
			}
			$total_all += $c;
		}
	}

	if ( '' !== $filter_status ) {
		$total_items = $counts[ $filter_status ] ?? 0;
		$rows        = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE status = %s ORDER BY created_utc DESC, id DESC LIMIT %d OFFSET %d",
				$filter_status,
				$per_page,
				$offset
			)
		);
	} else {
		$total_items = $total_all;
		$rows        = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} ORDER BY created_utc DESC, id DESC LIMIT %d OFFSET %d",
				$per_page,
				$offset
			)
		);
	}

	$total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
	$transitions = trial_allowed_transitions();
	$action_labels = array(
		'confirmed' => 'Confirm appointment',
		'contacted' => 'Mark contacted',
		'completed' => 'Mark completed',
		'canceled'  => 'Cancel',
		'converted' => 'Mark converted',
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Trial requests', 'tahfeez-path-core' ); ?></h1>
		<?php trial_render_admin_notice(); ?>

		<ul class="subsubsub">
			<li>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tp-trials' ) ); ?>" class="<?php echo '' === $filter_status ? 'current' : ''; ?>">
					<?php echo esc_html( sprintf( 'All (%d)', $total_all ) ); ?>
				</a>
			</li>
			<?php foreach ( $statuses as $status_key => $status_label ) : ?>
				<li>
					| <a
						href="<?php echo esc_url( add_query_arg( array( 'page' => 'tp-trials', 'status' => $status_key ), admin_url( 'admin.php' ) ) ); ?>"
						class="<?php echo $filter_status === $status_key ? 'current' : ''; ?>"
					>
						<?php echo esc_html( sprintf( '%s (%d)', $status_label, $counts[ $status_key ] ?? 0 ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

		<table class="wp-list-table widefat fixed striped">
			<caption class="screen-reader-text"><?php esc_html_e( 'Trial booking requests ordered newest first', 'tahfeez-path-core' ); ?></caption>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Applicant', 'tahfeez-path-core' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Request', 'tahfeez-path-core' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Schedule & Emails', 'tahfeez-path-core' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Actions', 'tahfeez-path-core' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr>
						<td colspan="4"><?php esc_html_e( 'No trial requests found.', 'tahfeez-path-core' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<?php
						$row_id       = (int) $row->id;
						$track_label  = trial_display_track( (string) $row->track, (int) $row->program_id, false );
						$pref_label   = $preferences[ $row->preference ] ?? (string) $row->preference;
						$status_label = $statuses[ $row->status ] ?? (string) $row->status;
						$pref_fmt     = trial_format_utc_in_timezone( $row->preferred_utc, (string) $row->timezone );
						$appt_fmt     = trial_format_utc_in_timezone( $row->appointment_utc, (string) $row->timezone );
						$input_val    = '' !== $appt_fmt['input'] ? $appt_fmt['input'] : $pref_fmt['input'];
						$next_states  = $transitions[ $row->status ] ?? array();

						$retryable = array();
						if ( in_array( $row->applicant_mail, array( 'failed', 'pending' ), true ) ) {
							$retryable['applicant'] = 'Retry applicant email';
						}
						if ( in_array( $row->admin_mail, array( 'failed', 'pending' ), true ) ) {
							$retryable['admin'] = 'Retry admin email';
						}
						if ( 'failed' === $row->confirmation_mail && ! empty( $row->appointment_utc ) && in_array( $row->status, array( 'confirmed', 'contacted', 'completed', 'converted' ), true ) ) {
							$retryable['confirmation'] = 'Retry confirmation email';
						}
						?>
						<tr>
							<td>
								<strong>#<?php echo esc_html( (string) $row_id ); ?> — <?php echo esc_html( (string) $row->name ); ?></strong><br>
								<a href="<?php echo esc_url( 'mailto:' . $row->email ); ?>"><?php echo esc_html( (string) $row->email ); ?></a><br>
								<?php if ( '' !== $row->phone ) : ?>
									<span><?php echo esc_html( 'WhatsApp: ' . $row->phone ); ?></span><br>
								<?php endif; ?>
								<span><?php echo esc_html( 'Language: ' . strtoupper( (string) $row->language ) ); ?></span><br>
								<code><?php echo esc_html( (string) $row->timezone ); ?></code><br>
								<small><?php echo esc_html( 'Created: ' . $row->created_utc . ' UTC' ); ?></small>
							</td>
							<td>
								<strong><?php echo esc_html( $track_label ); ?></strong>
								<?php if ( (int) $row->program_id > 0 ) : ?>
									<small><?php echo esc_html( sprintf( '(Program #%d)', (int) $row->program_id ) ); ?></small>
								<?php endif; ?>
								<br>
								<span><?php echo esc_html( 'Teacher: ' . $pref_label ); ?></span><br>
								<span><?php echo esc_html( sprintf( 'Regular duration: %d min (30-min trial)', (int) $row->minutes ) ); ?></span><br>
								<?php if ( '' !== $pref_fmt['local'] ) : ?>
									<span><?php echo esc_html( sprintf( 'Preferred: %s (%s) / %s', $pref_fmt['local'], $pref_fmt['offset'], $pref_fmt['utc'] ) ); ?></span>
								<?php else : ?>
									<span><?php esc_html_e( 'Preferred time: Not specified', 'tahfeez-path-core' ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<p>
									<strong><?php echo esc_html( 'Status: ' . $status_label ); ?></strong>
								</p>
								<?php if ( '' !== $appt_fmt['local'] ) : ?>
									<p>
										<strong><?php esc_html_e( 'Appointment:', 'tahfeez-path-core' ); ?></strong><br>
										<?php echo esc_html( sprintf( '%s (%s, %s)', $appt_fmt['local'], $appt_fmt['tz'], $appt_fmt['offset'] ) ); ?><br>
										<small><?php echo esc_html( $appt_fmt['utc'] ); ?></small>
									</p>
								<?php endif; ?>
								<p>
									<small>
										<?php
										echo esc_html(
											sprintf(
												'Applicant mail: %s · Admin mail: %s · Confirmation mail: %s',
												$mail_statuses[ $row->applicant_mail ] ?? $row->applicant_mail,
												$mail_statuses[ $row->admin_mail ] ?? $row->admin_mail,
												$mail_statuses[ $row->confirmation_mail ] ?? $row->confirmation_mail
											)
										);
										?>
									</small>
								</p>
								<?php if ( ! empty( $retryable ) ) : ?>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
										<input type="hidden" name="action" value="tp_trial_retry_mail">
										<input type="hidden" name="trial_id" value="<?php echo esc_attr( (string) $row_id ); ?>">
										<input type="hidden" name="filter_status" value="<?php echo esc_attr( $filter_status ); ?>">
										<input type="hidden" name="paged" value="<?php echo esc_attr( (string) $paged ); ?>">
										<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'tp_trial_retry_mail_' . $row_id ) ); ?>">
										<?php foreach ( $retryable as $mail_key => $btn_label ) : ?>
											<button type="submit" class="button button-small" name="mail_type" value="<?php echo esc_attr( $mail_key ); ?>">
												<?php echo esc_html( $btn_label ); ?>
											</button>
										<?php endforeach; ?>
									</form>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( empty( $next_states ) ) : ?>
									<em><?php echo esc_html( $status_label . ' (final)' ); ?></em>
								<?php else : ?>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
										<input type="hidden" name="action" value="tp_trial_admin_update">
										<input type="hidden" name="trial_id" value="<?php echo esc_attr( (string) $row_id ); ?>">
										<input type="hidden" name="filter_status" value="<?php echo esc_attr( $filter_status ); ?>">
										<input type="hidden" name="paged" value="<?php echo esc_attr( (string) $paged ); ?>">
										<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'tp_trial_admin_update_' . $row_id ) ); ?>">

										<?php if ( in_array( 'confirmed', $next_states, true ) ) : ?>
											<?php $appt_input_id = 'tp-appt-' . $row_id; ?>
											<p>
												<label for="<?php echo esc_attr( $appt_input_id ); ?>">
													<?php echo esc_html( sprintf( 'Appointment in %s', $row->timezone ) ); ?>
												</label><br>
												<input
													type="datetime-local"
													id="<?php echo esc_attr( $appt_input_id ); ?>"
													name="appointment_local"
													value="<?php echo esc_attr( $input_val ); ?>"
												>
											</p>
										<?php endif; ?>

										<p>
											<?php foreach ( $next_states as $next_state ) : ?>
												<?php
												$btn_class = ( 'confirmed' === $next_state ) ? 'button button-primary button-small' : 'button button-small';
												$btn_text  = $action_labels[ $next_state ] ?? ucfirst( $next_state );
												?>
												<button type="submit" class="<?php echo esc_attr( $btn_class ); ?>" name="next_status" value="<?php echo esc_attr( $next_state ); ?>">
													<?php echo esc_html( $btn_text ); ?>
												</button>
											<?php endforeach; ?>
										</p>
									</form>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php if ( $total_pages > 1 ) : ?>
			<div class="tablenav bottom">
				<div class="tablenav-pages">
					<?php
					echo wp_kses_post(
						(string) paginate_links(
							array(
								'base'      => add_query_arg(
									array_filter(
										array(
											'page'   => 'tp-trials',
											'status' => $filter_status ?: null,
											'paged'  => '%#%',
										)
									),
									admin_url( 'admin.php' )
								),
								'format'    => '',
								'current'   => $paged,
								'total'     => $total_pages,
								'prev_text' => '&laquo;',
								'next_text' => '&raquo;',
							)
						)
					);
					?>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
