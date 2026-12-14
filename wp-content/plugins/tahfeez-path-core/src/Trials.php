<?php
/**
 * Bilingual trial booking form, timezone/DST validation, and shared admissions helpers.
 */

namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Returns the trials database table name.
 */
function trials_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'tp_trials';
}

/**
 * Translates text for an explicit language flag or current page context.
 */
function trial_t( string $english, string $arabic_text, ?bool $is_ar = null ): string {
	$is_ar ??= arabic();
	return $is_ar ? $arabic_text : $english;
}

/**
 * Returns the starting track chips preserving exact canonical keys.
 *
 * @return array<string, string>
 */
function trial_chips( ?bool $is_ar = null ): array {
	return array(
		'Beginner'  => trial_t( 'Beginner', 'مبتدئ', $is_ar ),
		'Tajweed'   => trial_t( 'Tajweed', 'تجويد', $is_ar ),
		'Juz Amma'  => trial_t( 'Juz Amma', 'جزء عم', $is_ar ),
		'Full Hifz' => trial_t( 'Full Hifz', 'حفظ القرآن كاملًا', $is_ar ),
	);
}

/**
 * Returns teacher preference keys and localized labels.
 *
 * @return array<string, string>
 */
function trial_preferences( ?bool $is_ar = null ): array {
	return array(
		'any'    => trial_t( 'Any teacher', 'أي معلم أو معلمة', $is_ar ),
		'female' => trial_t( 'Female teacher', 'معلمة', $is_ar ),
		'male'   => trial_t( 'Male teacher', 'معلم', $is_ar ),
	);
}

/**
 * Returns trial queue statuses and localized labels.
 *
 * @return array<string, string>
 */
function trial_statuses( ?bool $is_ar = null ): array {
	return array(
		'pending'   => trial_t( 'Pending', 'قيد الانتظار', $is_ar ),
		'confirmed' => trial_t( 'Confirmed', 'مؤكد', $is_ar ),
		'contacted' => trial_t( 'Contacted', 'تم التواصل', $is_ar ),
		'completed' => trial_t( 'Completed', 'مكتمل', $is_ar ),
		'canceled'  => trial_t( 'Canceled', 'ملغي', $is_ar ),
		'converted' => trial_t( 'Converted', 'مشترك', $is_ar ),
	);
}

/**
 * Returns mail delivery status labels.
 *
 * @return array<string, string>
 */
function trial_mail_statuses( ?bool $is_ar = null ): array {
	return array(
		'pending' => trial_t( 'Pending', 'قيد الإرسال', $is_ar ),
		'sent'    => trial_t( 'Sent', 'تم الإرسال', $is_ar ),
		'failed'  => trial_t( 'Failed', 'فشل الإرسال', $is_ar ),
		'none'    => trial_t( 'Not sent yet', 'لم يُرسل بعد', $is_ar ),
	);
}

/**
 * Defines valid status transitions for the admissions workflow.
 *
 * @return array<string, list<string>>
 */
function trial_allowed_transitions(): array {
	return array(
		'pending'   => array( 'confirmed', 'contacted', 'canceled' ),
		'confirmed' => array( 'contacted', 'completed', 'canceled', 'converted' ),
		'contacted' => array( 'confirmed', 'completed', 'canceled', 'converted' ),
		'completed' => array( 'converted' ),
		'canceled'  => array(),
		'converted' => array(),
	);
}

/**
 * Checks whether a status transition is allowed.
 */
function trial_can_transition( string $from, string $to ): bool {
	$map = trial_allowed_transitions();
	return isset( $map[ $from ] ) && in_array( $to, $map[ $from ], true );
}

/**
 * Returns valid regular lesson durations for a program or general chip.
 *
 * @return list<int>
 */
function trial_durations_for_program( int $program_id ): array {
	if ( $program_id <= 0 ) {
		return array( 30, 45, 60 );
	}
	$allowed = array_values( array_intersect( array( 30, 45, 60 ), array_map( 'intval', durations( $program_id ) ) ) );
	return $allowed ?: array( 30, 45, 60 );
}

/**
 * Returns a published program post when valid, or null otherwise.
 */
function trial_get_program( int $program_id ): ?\WP_Post {
	if ( $program_id <= 0 ) {
		return null;
	}
	$post = get_post( $program_id );
	if ( ! $post instanceof \WP_Post || 'tp_program' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) {
		return null;
	}
	return $post;
}

/**
 * Resolves a submitted track value against starting chips or published programs.
 *
 * @return array{valid:bool,track:string,program_id:int,durations:list<int>,option_value:string}
 */
function trial_resolve_track( string $raw_track ): array {
	$raw_track = trim( $raw_track );
	$chips     = trial_chips( false );

	if ( isset( $chips[ $raw_track ] ) ) {
		return array(
			'valid'        => true,
			'track'        => $raw_track,
			'program_id'   => 0,
			'durations'    => array( 30, 45, 60 ),
			'option_value' => $raw_track,
		);
	}

	if ( preg_match( '/^(?:program:)?(\d+)$/', $raw_track, $matches ) ) {
		$program = trial_get_program( (int) $matches[1] );
		if ( $program ) {
			return array(
				'valid'        => true,
				'track'        => mb_substr( sanitize_text_field( $program->post_title ), 0, 190 ),
				'program_id'   => (int) $program->ID,
				'durations'    => trial_durations_for_program( (int) $program->ID ),
				'option_value' => (string) $program->ID,
			);
		}
	}

	if ( '' !== $raw_track ) {
		foreach ( records( 'tp_program' ) as $program ) {
			$ar_title = (string) meta( $program->ID, 'ar_title' );
			if ( $raw_track === $program->post_title || ( '' !== $ar_title && $raw_track === $ar_title ) ) {
				return array(
					'valid'        => true,
					'track'        => mb_substr( sanitize_text_field( $program->post_title ), 0, 190 ),
					'program_id'   => (int) $program->ID,
					'durations'    => trial_durations_for_program( (int) $program->ID ),
					'option_value' => (string) $program->ID,
				);
			}
		}
	}

	return array(
		'valid'        => false,
		'track'        => '',
		'program_id'   => 0,
		'durations'    => array( 30, 45, 60 ),
		'option_value' => '',
	);
}

/**
 * Returns a localized display label for a stored track/program record.
 */
function trial_display_track( string $track, int $program_id, ?bool $is_ar = null ): string {
	$chips = trial_chips( $is_ar );
	if ( $program_id > 0 ) {
		$program = trial_get_program( $program_id );
		if ( $program ) {
			$ar_title = (string) meta( $program->ID, 'ar_title' );
			$use_ar   = $is_ar ?? arabic();
			return ( $use_ar && '' !== $ar_title ) ? $ar_title : $program->post_title;
		}
	}
	return $chips[ $track ] ?? $track;
}

/**
 * Validates an IANA timezone identifier using PHP's built-in tzdb.
 */
function trial_validate_timezone( string $tz_name ): ?\DateTimeZone {
	$tz_name = trim( $tz_name );
	if ( '' === $tz_name || strlen( $tz_name ) > 80 ) {
		return null;
	}
	static $valid = null;
	if ( null === $valid ) {
		$valid = array_flip( timezone_identifiers_list( \DateTimeZone::ALL_WITH_BC ) );
	}
	if ( ! isset( $valid[ $tz_name ] ) ) {
		return null;
	}
	try {
		return new \DateTimeZone( $tz_name );
	} catch ( \Exception $e ) {
		return null;
	}
}

/**
 * Returns canonical IANA timezone identifiers grouped by region.
 *
 * @return array<string, list<string>>
 */
function trial_timezone_groups(): array {
	$groups = array();
	foreach ( timezone_identifiers_list( \DateTimeZone::ALL ) as $tz_id ) {
		$slash = strpos( $tz_id, '/' );
		$group = ( false === $slash ) ? 'UTC' : substr( $tz_id, 0, $slash );
		$groups[ $group ][] = $tz_id;
	}
	return $groups;
}

/**
 * Parses a local YYYY-MM-DD[T ]HH:MM string, enforces DST validity, and normalizes to UTC.
 *
 * @return array{ok:bool,utc:string,local:string,code:string,message:string}
 */
function trial_parse_local_datetime_to_utc( string $local_raw, string $tz_name, bool $is_ar = false, bool $require_future = true ): array {
	$tz = trial_validate_timezone( $tz_name );
	if ( ! $tz ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'invalid_timezone',
			'message' => trial_t( 'Please select a valid IANA time zone.', 'يرجى اختيار منطقة زمنية صالحة.', $is_ar ),
		);
	}

	$local_raw = trim( $local_raw );
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2})(?::(\d{2}))?$/', $local_raw, $m ) ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'invalid_format',
			'message' => trial_t( 'Enter a valid date and time (YYYY-MM-DD HH:MM).', 'أدخل تاريخًا ووقتًا صحيحين.', $is_ar ),
		);
	}

	$year   = (int) $m[1];
	$month  = (int) $m[2];
	$day    = (int) $m[3];
	$hour   = (int) $m[4];
	$minute = (int) $m[5];

	if ( ! checkdate( $month, $day, $year ) || $hour > 23 || $minute > 59 ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'invalid_date',
			'message' => trial_t( 'The entered calendar date or time is invalid.', 'التاريخ أو الوقت المُدخل غير صالح.', $is_ar ),
		);
	}

	$expected_local = sprintf( '%04d-%02d-%02d %02d:%02d', $year, $month, $day, $hour, $minute );
	$dt             = \DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $expected_local . ':00', $tz );
	$errors         = \DateTimeImmutable::getLastErrors();

	if ( ! $dt || ( is_array( $errors ) && ( $errors['warning_count'] > 0 || $errors['error_count'] > 0 ) ) ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'invalid_date',
			'message' => trial_t( 'Unable to interpret the selected date and time.', 'تعذر قراءة التاريخ والوقت المحددين.', $is_ar ),
		);
	}

	// Reject Spring Forward DST gaps where PHP shifts the skipped wall time forward.
	if ( $dt->format( 'Y-m-d H:i' ) !== $expected_local ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'dst_gap',
			'message' => sprintf(
				trial_t(
					'The time %1$s does not exist in %2$s because of a Daylight Saving Time transition. Please choose another time.',
					'الوقت %1$s غير موجود في %2$s بسبب انتقال التوقيت الصيفي. يرجى اختيار وقت آخر.',
					$is_ar
				),
				$expected_local,
				$tz->getName()
			),
		);
	}

	// Detect Fall Back DST overlaps by verifying only one UTC instant maps to this wall time.
	$naive_utc   = (int) \DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $expected_local . ':00', new \DateTimeZone( 'UTC' ) )->getTimestamp();
	$ts_guess    = $dt->getTimestamp();
	$transitions = $tz->getTransitions( $ts_guess - DAY_IN_SECONDS, $ts_guess + DAY_IN_SECONDS );
	$offsets     = array( $dt->getOffset() );
	if ( is_array( $transitions ) ) {
		foreach ( $transitions as $transition ) {
			if ( isset( $transition['offset'] ) ) {
				$offsets[] = (int) $transition['offset'];
			}
		}
	}

	$matching_instants = array();
	foreach ( array_unique( $offsets ) as $offset ) {
		$candidate_ts = $naive_utc - $offset;
		$check        = ( new \DateTimeImmutable( '@' . $candidate_ts ) )->setTimezone( $tz );
		if ( $check->format( 'Y-m-d H:i' ) === $expected_local ) {
			$matching_instants[ $candidate_ts ] = true;
		}
	}

	if ( 0 === count( $matching_instants ) ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'dst_gap',
			'message' => sprintf(
				trial_t(
					'The time %1$s falls inside a Daylight Saving Time gap in %2$s. Please choose another time.',
					'يقع الوقت %1$s ضمن فجوة انتقال التوقيت الصيفي في %2$s. يرجى اختيار وقت آخر.',
					$is_ar
				),
				$expected_local,
				$tz->getName()
			),
		);
	}

	if ( count( $matching_instants ) > 1 ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'dst_overlap',
			'message' => sprintf(
				trial_t(
					'The time %1$s occurs twice in %2$s because clocks fall back for Daylight Saving Time. Please pick a time at least one hour earlier or later.',
					'يتكرر الوقت %1$s مرتين في %2$s بسبب انتهاء التوقيت الصيفي. يرجى اختيار وقت أبكر أو متأخر بساعة على الأقل.',
					$is_ar
				),
				$expected_local,
				$tz->getName()
			),
		);
	}

	$utc_dt = $dt->setTimezone( new \DateTimeZone( 'UTC' ) );
	$now    = time();

	if ( $require_future && $utc_dt->getTimestamp() <= $now ) {
		return array(
			'ok'      => false,
			'utc'     => '',
			'local'   => '',
			'code'    => 'past_time',
			'message' => trial_t( 'Please choose a future date and time.', 'يرجى اختيار تاريخ ووقت في المستقبل.', $is_ar ),
		);
	}

	return array(
		'ok'      => true,
		'utc'     => $utc_dt->format( 'Y-m-d H:i:s' ),
		'local'   => $expected_local,
		'code'    => '',
		'message' => '',
	);
}

/**
 * Formats a stored UTC datetime string in an indicated IANA timezone.
 *
 * @return array{local:string,input:string,offset:string,utc:string,tz:string}
 */
function trial_format_utc_in_timezone( ?string $utc_mysql, string $tz_name ): array {
	if ( ! $utc_mysql ) {
		return array( 'local' => '', 'input' => '', 'offset' => '', 'utc' => '', 'tz' => $tz_name );
	}
	$utc_tz = new \DateTimeZone( 'UTC' );
	$dt     = \DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $utc_mysql, $utc_tz );
	if ( ! $dt ) {
		return array( 'local' => $utc_mysql, 'input' => '', 'offset' => 'UTC', 'utc' => $utc_mysql . ' UTC', 'tz' => $tz_name );
	}
	$tz       = trial_validate_timezone( $tz_name ) ?: $utc_tz;
	$local_dt = $dt->setTimezone( $tz );

	return array(
		'local'  => $local_dt->format( 'Y-m-d H:i' ),
		'input'  => $local_dt->format( 'Y-m-d\TH:i' ),
		'offset' => 'UTC' . $local_dt->format( 'P' ),
		'utc'    => $dt->format( 'Y-m-d H:i' ) . ' UTC',
		'tz'     => $tz->getName(),
	);
}

/**
 * Builds a WhatsApp message without any personal data.
 */
function trial_whatsapp_message( string $track_label = '', string $preference = 'any', ?bool $is_ar = null ): string {
	$preferences = trial_preferences( $is_ar );
	$pref_label  = $preferences[ $preference ] ?? $preferences['any'];
	$parts       = array(
		trial_t( 'Hello, I would like to book a free 30-minute placement session.', 'مرحبًا، أرغب في حجز جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة.', $is_ar ),
	);
	if ( '' !== $track_label ) {
		$parts[] = trial_t( 'Track/Program: ', 'المسار/البرنامج: ', $is_ar ) . $track_label . '.';
	}
	$parts[] = trial_t( 'Teacher preference: ', 'تفضيل المعلم: ', $is_ar ) . $pref_label . '.';
	return implode( ' ', $parts );
}

/**
 * Builds the WhatsApp URL using Settings::contact() with no personal data.
 */
function trial_whatsapp_url( string $track_label = '', string $preference = 'any', ?bool $is_ar = null ): string {
	return contact( trial_whatsapp_message( $track_label, $preference, $is_ar ) );
}

/**
 * Enqueues trials.js and localized client configuration once per request.
 */
function trial_enqueue_assets(): void {
	if ( ! has_action( 'tp_render_trial_form' ) ) {
		return;
	}
	if ( is_admin() ) {
		return;
	}
	static $enqueued = false;
	if ( $enqueued ) {
		return;
	}
	$enqueued = true;

	wp_register_script(
		'tp-trials',
		plugins_url( 'assets/trials.js', FILE ),
		array(),
		VERSION,
		true
	);

	$is_ar  = arabic();
	$config = array(
		'lang'         => $is_ar ? 'ar' : 'en',
		'whatsappBase' => contact(),
		'preferences'  => trial_preferences( $is_ar ),
		'chips'        => trial_chips( $is_ar ),
		'messages'     => array(
			'whatsappIntro'    => trial_t( 'Hello, I would like to book a free 30-minute placement session.', 'مرحبًا، أرغب في حجز جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة.', $is_ar ),
			'whatsappTrack'    => trial_t( 'Track/Program: ', 'المسار/البرنامج: ', $is_ar ),
			'whatsappTeacher'  => trial_t( 'Teacher preference: ', 'تفضيل المعلم: ', $is_ar ),
			'tzDetected'       => trial_t( 'Detected browser time zone: {tz}. You can change it if needed.', 'تم اكتشاف منطقتك الزمنية: {tz}. يمكنك تغييرها عند الحاجة.', $is_ar ),
			'tzManual'         => trial_t( 'Choose the IANA time zone for your preferred slot.', 'اختر المنطقة الزمنية (IANA) لموعدك المفضل.', $is_ar ),
			'durationsAll'     => trial_t( 'The free placement trial is 30 minutes. Regular lessons are offered in 30, 45, or 60 minutes.', 'جلسة تحديد المستوى المجانية مدتها ٣٠ دقيقة. الحصص المنتظمة متاحة بمدة ٣٠ أو ٤٥ أو ٦٠ دقيقة.', $is_ar ),
			'durationsLimited' => trial_t( 'The free placement trial is 30 minutes. This program offers {list}-minute regular lessons.', 'جلسة تحديد المستوى المجانية مدتها ٣٠ دقيقة. هذا البرنامج يتيح الحصص المنتظمة بمدة {list} دقيقة.', $is_ar ),
			'submitting'       => trial_t( 'Submitting request…', 'جارٍ إرسال الطلب…', $is_ar ),
			'submitDefault'    => trial_t( 'Request free 30-minute trial', 'احجز جلسة مجانية (٣٠ دقيقة)', $is_ar ),
			'requiredTrack'    => trial_t( 'Please choose a starting track or program.', 'يرجى اختيار المسار أو البرنامج.', $is_ar ),
			'requiredTeacher'  => trial_t( 'Please choose a teacher preference.', 'يرجى اختيار تفضيل المعلم.', $is_ar ),
			'requiredDuration' => trial_t( 'Please choose a preferred regular lesson duration.', 'يرجى اختيار مدة الحصة المنتظمة المفضلة.', $is_ar ),
			'invalidDuration'  => trial_t( 'Selected duration is not offered for this program.', 'المدة المختارة غير متاحة لهذا البرنامج.', $is_ar ),
			'requiredName'     => trial_t( 'Please enter your full name.', 'يرجى إدخال الاسم الكامل.', $is_ar ),
			'requiredEmail'    => trial_t( 'Please enter a valid email address.', 'يرجى إدخال بريد إلكتروني صحيح.', $is_ar ),
			'invalidPhone'     => trial_t( 'Enter a valid WhatsApp number (7–15 digits) or leave it blank.', 'أدخل رقم واتساب صحيحًا (٧ إلى ١٥ رقمًا) أو اتركه فارغًا.', $is_ar ),
			'requiredTimezone' => trial_t( 'Please select your time zone.', 'يرجى اختيار منطقتك الزمنية.', $is_ar ),
			'invalidDateTime'  => trial_t( 'Please enter a valid local date and time.', 'يرجى إدخال تاريخ ووقت محلي صحيح.', $is_ar ),
			'dstGap'           => trial_t( 'This time does not exist in the selected time zone due to a Daylight Saving Time change.', 'هذا الوقت غير موجود في المنطقة الزمنية المختارة بسبب تغيير التوقيت الصيفي.', $is_ar ),
			'dstOverlap'       => trial_t( 'This time repeats during a Daylight Saving Time transition. Please choose an hour earlier or later.', 'يتكرر هذا الوقت أثناء انتقال التوقيت الصيفي. يرجى اختيار وقت أبكر أو متأخر بساعة.', $is_ar ),
			'pastTime'         => trial_t( 'Please choose a future date and time.', 'يرجى اختيار تاريخ ووقت في المستقبل.', $is_ar ),
			'requiredPrivacy'  => trial_t( 'Please acknowledge the privacy notice to submit.', 'يرجى الموافقة على إشعار الخصوصية لإرسال الطلب.', $is_ar ),
		),
	);

	wp_add_inline_script( 'tp-trials', 'window.tpTrialsConfig = ' . wp_json_encode( $config ) . ';', 'before' );
	wp_enqueue_script( 'tp-trials' );
}
// The modal and inline forms enqueue this footer script on first render.

/**
 * Reads non-PII redirect result state and optional transient validation payload.
 *
 * @return array{result:string,errors:array<string,string>,values:array<string,string>,meta:array<string,mixed>}
 */
function trial_read_redirect_state(): array {
	$result = sanitize_key( field( 'tp_result', $_GET ) );
	$ref    = field( 'tp_ref', $_GET );
	$state  = array(
		'result' => in_array( $result, array( 'nonce_failed', 'invalid', 'save_failed', 'throttled' ), true ) ? $result : '',
		'errors' => array(),
		'values' => array(),
		'meta'   => array(),
	);

	if ( preg_match( '/^[a-f0-9]{24,64}$/', $ref ) ) {
		$key  = 'tp_trial_res_' . $ref;
		$data = get_transient( $key );
		if ( is_array( $data ) && $result === ( $data['result'] ?? '' ) ) {
			$state['result'] = $result;
			if ( isset( $data['owner'] ) && ! hash_equals( $data['owner'], hash( 'sha256', field( 'tp_form_owner', $_COOKIE ) ) ) ) {
				unset( $data['values'] );
			}
			$state['errors'] = is_array( $data['errors'] ?? null ) ? $data['errors'] : array();
			$state['values'] = is_array( $data['values'] ?? null ) ? $data['values'] : array();
			$state['meta']   = is_array( $data['meta'] ?? null ) ? $data['meta'] : array();
			if ( ! empty( $state['values'] ) || ! empty( $state['errors'] ) ) {
				delete_transient( $key );
			}
		}
	}

	return $state;
}

/**
 * Renders the top result banner on the dedicated book-free-trial page.
 */
function trial_render_notice( array $state, bool $is_ar ): void {
	$result = $state['result'];
	if ( '' === $result ) {
		return;
	}

	$role     = in_array( $result, array( 'saved', 'duplicate' ), true ) ? 'status' : 'alert';
	$class    = 'tp-trial-notice tp-trial-notice--' . sanitize_html_class( $result );
	$heading  = '';
	$body     = '';
	$wa_href  = trial_whatsapp_url( '', 'any', $is_ar );
	$email    = (string) setting( 'email' );

	switch ( $result ) {
		case 'saved':
			$heading = trial_t( 'Your free trial request is saved.', 'تم حفظ طلب الجلسة المجانية بنجاح.', $is_ar );
			$body    = trial_t(
				'We sent an acknowledgement to your email and notified our admissions team. Our team will confirm your 30-minute placement appointment soon.',
				'أرسلنا رسالة تأكيد باستلام الطلب إلى بريدك الإلكتروني وأبلغنا فريق القبول. سيتواصل معك الفريق لتأكيد موعد الجلسة المجانية (٣٠ دقيقة) قريبًا.',
				$is_ar
			);
			break;

		case 'saved_mail_failed':
			$applicant_failed = 'failed' === ( $state['meta']['applicant_mail'] ?? '' );
			$admin_failed     = 'failed' === ( $state['meta']['admin_mail'] ?? '' );
			$heading          = trial_t( 'Your request was saved, but email delivery failed.', 'تم حفظ طلبك، لكن تعذر إرسال البريد الإلكتروني حاليًا.', $is_ar );
			if ( $applicant_failed && $admin_failed ) {
				$body = trial_t(
					'Your booking details are safely recorded in our system, but neither confirmation nor team notification email could be sent right now.',
					'تم حفظ بيانات طلبك بأمان في نظامنا، لكن تعذر إرسال رسالة الاستلام لك وإشعار الفريق حاليًا.',
					$is_ar
				);
			} elseif ( $applicant_failed ) {
				$body = trial_t(
					'Your booking is saved and our team has been notified, but we could not send the acknowledgement email to your inbox.',
					'تم حفظ طلبك وإبلاغ فريقنا، لكن تعذر إرسال رسالة الاستلام إلى بريدك الإلكتروني.',
					$is_ar
				);
			} else {
				$body = trial_t(
					'Your booking is saved and your email acknowledgement was sent, but our internal team inbox email could not be delivered.',
					'تم حفظ طلبك وإرسال رسالة الاستلام إلى بريدك، لكن تعذر تسليم الإشعار الداخلي لبريد الإدارة.',
					$is_ar
				);
			}
			break;

		case 'duplicate':
			$heading = trial_t( 'We already received a matching trial request.', 'لدينا بالفعل طلب مطابق قيد المتابعة.', $is_ar );
			$body    = trial_t(
				'To avoid duplicate bookings, we kept your existing request instead of creating a new one. If you need to adjust details, message us on WhatsApp or by email.',
				'لتجنب تكرار الحجوزات، احتفظنا بطلبك السابق بدلًا من إنشاء طلب جديد. إذا رغبت في تعديل أي تفاصيل، تواصل معنا عبر واتساب أو البريد الإلكتروني.',
				$is_ar
			);
			break;

		case 'throttled':
			$heading = trial_t( 'Too many requests sent recently.', 'تم إرسال طلبات كثيرة خلال وقت قصير.', $is_ar );
			$body    = trial_t(
				'Please wait a few minutes before submitting another trial request, or contact us directly on WhatsApp.',
				'يرجى الانتظار بضع دقائق قبل إرسال طلب جديد، أو التواصل معنا مباشرة عبر واتساب.',
				$is_ar
			);
			break;

		case 'nonce_failed':
			$heading = trial_t( 'Your form session expired.', 'انتهت صلاحية جلسة النموذج.', $is_ar );
			$body    = trial_t(
				'For security, please review the form below and submit your trial request again.',
				'لأسباب أمنية، يرجى مراجعة النموذج أدناه وإعادة إرسال طلبك.',
				$is_ar
			);
			break;

		case 'save_failed':
			$heading = trial_t( 'We could not save your trial request.', 'تعذر حفظ طلب الجلسة حاليًا.', $is_ar );
			$body    = trial_t(
				'No request was recorded and no email was sent. Please submit again or contact us via WhatsApp or email.',
				'لم يتم تسجيل أي طلب ولم يُرسل أي بريد. يرجى المحاولة مرة أخرى أو التواصل معنا عبر واتساب أو البريد الإلكتروني.',
				$is_ar
			);
			break;

		case 'invalid':
		default:
			$heading = trial_t( 'Please check the highlighted fields below.', 'يرجى مراجعة الحقول الموضحة أدناه.', $is_ar );
			$body    = trial_t(
				'Your trial request has not been submitted yet. Correct the marked items and try again.',
				'لم يتم إرسال طلبك بعد. صحّح الحقول المطلوبة ثم أعد المحاولة.',
				$is_ar
			);
			break;
	}

	printf( '<div class="%s" role="%s" tabindex="-1">', esc_attr( $class ), esc_attr( $role ) );
	echo '<p><strong>' . esc_html( $heading ) . '</strong></p>';
	echo '<p>' . esc_html( $body ) . '</p>';

	if ( ! empty( $state['errors'] ) ) {
		echo '<ul>';
		foreach ( $state['errors'] as $field_key => $message ) {
			echo '<li>' . esc_html( $message ) . '</li>';
		}
		echo '</ul>';
	}

	if ( in_array( $result, array( 'saved_mail_failed', 'duplicate', 'throttled', 'save_failed' ), true ) ) {
		printf(
			'<p><a href="%s" target="_blank" rel="noopener noreferrer">%s</a> · <a href="%s">%s</a></p>',
			esc_url( $wa_href ),
			esc_html( trial_t( 'Contact us on WhatsApp', 'تواصل معنا عبر واتساب', $is_ar ) ),
			esc_url( 'mailto:' . $email ),
			esc_html( $email )
		);
	}
	echo '</div>';
}

/**
 * Renders the accessible bilingual trial request form for 'modal' or 'page' contexts.
 *
 * @param string|array<string,mixed> $context Context name ('modal'|'page') or args array.
 */
function render_trial_form( $context = 'page' ): void {
	$options = is_array( $context ) ? $context : array();
	$preview = ! empty( $options['preview'] );
	$block = 'block' === ( $options['context'] ?? '' );
	if ( is_array( $context ) ) {
		$context = (string) ( $context['context'] ?? 'page' );
	}
	$context = ( 'modal' === $context ) ? 'modal' : 'page';

	trial_enqueue_assets();

	$is_ar       = arabic();
	$is_modal    = ( 'modal' === $context );
	$prefix      = $is_modal ? 'trial-' : 'tp-page-trial-';
	if ( $block ) {
		$prefix = 'tp-' . wp_generate_uuid4() . '-';
	}
	$track_id    = $prefix . 'track';
	$teacher_id  = $prefix . 'teacher';
	$contact_id  = $block ? $prefix . 'contact' : ( $is_modal ? 'tp-trial-contact' : 'tp-page-trial-contact' );
	$heading_id  = $prefix . 'heading';
	$state       = ( $is_modal || $block ) ? array( 'result' => '', 'errors' => array(), 'values' => array(), 'meta' => array() ) : trial_read_redirect_state();
	$errors      = $state['errors'];
	$values      = $state['values'];

	$requested_program = absint( field( 'program', $_GET ) );
	$pre_program       = trial_get_program( $requested_program ) ?: trial_get_program( absint( $options['program'] ?? 0 ) );

	$selected_track = $values['track'] ?? ( $is_modal && ! $pre_program ? 'Beginner' : '' );
	if ( '' === $selected_track && $pre_program ) {
		$selected_track = (string) $pre_program->ID;
	}

	$resolved_track    = '' !== $selected_track ? trial_resolve_track( $selected_track ) : array(
		'valid'        => false,
		'track'        => '',
		'program_id'   => 0,
		'durations'    => array( 30, 45, 60 ),
		'option_value' => '',
	);
	$allowed_durations = $resolved_track['durations'];
	$selected_minutes  = isset( $values['minutes'] ) ? absint( $values['minutes'] ) : ( $allowed_durations[0] ?? 30 );
	if ( ! in_array( $selected_minutes, $allowed_durations, true ) ) {
		$selected_minutes = $allowed_durations[0] ?? 30;
	}

	$selected_pref = strtolower( $values['preference'] ?? 'any' );
	$preferences   = trial_preferences( $is_ar );
	if ( ! isset( $preferences[ $selected_pref ] ) ) {
		$selected_pref = 'any';
	}

	$selected_tz     = $values['timezone'] ?? '';
	$name_val        = $values['name'] ?? '';
	$email_val       = $values['email'] ?? '';
	$phone_val       = $values['phone'] ?? '';
	$local_dt_val    = $values['preferred_local'] ?? '';
	$privacy_checked = '1' === ( $values['privacy'] ?? '' );

	$chips    = trial_chips( $is_ar );
	$programs = records( 'tp_program' );

	$initial_track_label = '';
	if ( $resolved_track['valid'] ) {
		$initial_track_label = trial_display_track( $resolved_track['track'], $resolved_track['program_id'], $is_ar );
	}
	$wa_initial_url = trial_whatsapp_url( $initial_track_label, $selected_pref, $is_ar );

	$trial_heading = trial_t( (string) setting( 'trial_title' ), (string) setting( 'trial_ar' ), $is_ar );
	$guarantee     = trial_t( (string) setting( 'guarantee' ), (string) setting( 'guarantee_ar' ), $is_ar );
	$privacy_url   = page_url( 'privacy-policy', $is_ar );
	$tz_groups     = trial_timezone_groups();

	if ( ! $is_modal ) {
		trial_render_notice( $state, $is_ar );
	}
	?>
	<?php if ( $preview ) : ?><div class="trial-form" inert>
	<?php else : ?><form
		class="trial-form"
		method="post"
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"
		data-tp-trial-form="<?php echo esc_attr( $context ); ?>"
		data-tp-lang="<?php echo esc_attr( $is_ar ? 'ar' : 'en' ); ?>"
	>
	<?php endif; ?>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $trial_heading ); ?></h2>
		<p class="tp-trial-lead">
			<?php
			echo esc_html(
				trial_t(
					'Every new student starts with a free 30-minute placement session. Choose your track, preferred teacher, and time zone below.',
					'يبدأ كل طالب بجلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة. اختر المسار وتفضيل المعلم والمنطقة الزمنية أدناه.',
					$is_ar
				)
			);
			?>
		</p>

		<?php if ( ! $preview ) : ?>
		<input type="hidden" name="action" value="tp_trial_submit">
		<input type="hidden" name="tp_trial_nonce" value="<?php echo esc_attr( wp_create_nonce( 'tp_trial_submit' ) ); ?>">
		<input type="hidden" name="tp_lang" value="<?php echo esc_attr( $is_ar ? 'ar' : 'en' ); ?>">
		<input type="hidden" name="tp_context" value="<?php echo esc_attr( $context ); ?>">
		<input type="hidden" name="tp_request_token" value="<?php echo esc_attr( wp_generate_uuid4() ); ?>">

		<?php endif; ?>
		<div class="tp-hp" aria-hidden="true" style="position:absolute;inline-size:1px;block-size:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap;">
			<label for="<?php echo esc_attr( $prefix . 'hp' ); ?>"><?php echo esc_html( trial_t( 'Leave this field empty', 'اترك هذا الحقل فارغًا', $is_ar ) ); ?></label>
			<input type="text" id="<?php echo esc_attr( $prefix . 'hp' ); ?>" name="tp_website" value="" tabindex="-1" autocomplete="off">
		</div>

		<?php
		$track_err_id = $prefix . 'track-error';
		$track_err    = $errors['track'] ?? '';
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $track_id ); ?>">
				<?php echo esc_html( trial_t( 'Starting track or program', 'المسار أو البرنامج', $is_ar ) ); ?>
				<span aria-hidden="true">*</span>
			</label>
			<select
				id="<?php echo esc_attr( $track_id ); ?>"
				name="track"
				required
				data-tp-track="1"
				data-error="<?php echo esc_attr( $track_err_id ); ?>"
				aria-invalid="<?php echo '' !== $track_err ? 'true' : 'false'; ?>"
				<?php echo '' !== $track_err ? 'aria-describedby="' . esc_attr( $track_err_id ) . '"' : ''; ?>
			>
				<option value="" data-durations="30,45,60"><?php echo esc_html( trial_t( 'Choose a track or program', 'اختر المسار أو البرنامج', $is_ar ) ); ?></option>
				<optgroup label="<?php echo esc_attr( trial_t( 'Starting tracks', 'المسارات المبدئية', $is_ar ) ); ?>">
					<?php foreach ( $chips as $chip_value => $chip_label ) : ?>
						<option
							value="<?php echo esc_attr( $chip_value ); ?>"
							data-durations="30,45,60"
							data-track-label="<?php echo esc_attr( $chip_label ); ?>"
							<?php selected( $resolved_track['option_value'], $chip_value ); ?>
						>
							<?php echo esc_html( $chip_label ); ?>
						</option>
					<?php endforeach; ?>
				</optgroup>
				<?php if ( ! empty( $programs ) ) : ?>
					<optgroup label="<?php echo esc_attr( trial_t( 'Offered programs', 'البرامج المتاحة', $is_ar ) ); ?>">
						<?php foreach ( $programs as $program ) : ?>
							<?php
							$p_durations = trial_durations_for_program( (int) $program->ID );
							$p_title     = translated( $program, 'title' );
							?>
							<option
								value="<?php echo esc_attr( (string) $program->ID ); ?>"
								data-program-id="<?php echo esc_attr( (string) $program->ID ); ?>"
								data-durations="<?php echo esc_attr( implode( ',', $p_durations ) ); ?>"
								data-track-label="<?php echo esc_attr( $p_title ); ?>"
								<?php selected( $resolved_track['option_value'], (string) $program->ID ); ?>
							>
								<?php echo esc_html( $p_title ); ?>
							</option>
						<?php endforeach; ?>
					</optgroup>
				<?php endif; ?>
			</select>
			<p id="<?php echo esc_attr( $track_err_id ); ?>" class="tp-field-error"<?php echo '' === $track_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $track_err ); ?>
			</p>
		</div>

		<?php
		$pref_err_id = $prefix . 'teacher-error';
		$pref_err    = $errors['preference'] ?? '';
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $teacher_id ); ?>">
				<?php echo esc_html( trial_t( 'Teacher preference', 'تفضيل المعلم', $is_ar ) ); ?>
				<span aria-hidden="true">*</span>
			</label>
			<select
				id="<?php echo esc_attr( $teacher_id ); ?>"
				name="preference"
				required
				data-tp-teacher="1"
				data-error="<?php echo esc_attr( $pref_err_id ); ?>"
				aria-invalid="<?php echo '' !== $pref_err ? 'true' : 'false'; ?>"
				<?php echo '' !== $pref_err ? 'aria-describedby="' . esc_attr( $pref_err_id ) . '"' : ''; ?>
			>
				<?php foreach ( $preferences as $pref_key => $pref_label ) : ?>
					<option value="<?php echo esc_attr( $pref_key ); ?>" <?php selected( $selected_pref, $pref_key ); ?>>
						<?php echo esc_html( $pref_label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<p id="<?php echo esc_attr( $pref_err_id ); ?>" class="tp-field-error"<?php echo '' === $pref_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $pref_err ); ?>
			</p>
		</div>

		<?php
		$min_hint_id = $prefix . 'minutes-hint';
		$min_err_id  = $prefix . 'minutes-error';
		$min_err     = $errors['minutes'] ?? '';
		$min_hint    = ( 3 === count( $allowed_durations ) )
			? trial_t( 'The free placement trial is 30 minutes. Regular lessons are offered in 30, 45, or 60 minutes.', 'جلسة تحديد المستوى المجانية مدتها ٣٠ دقيقة. الحصص المنتظمة متاحة بمدة ٣٠ أو ٤٥ أو ٦٠ دقيقة.', $is_ar )
			: sprintf(
				trial_t( 'The free placement trial is 30 minutes. This program offers %s-minute regular lessons.', 'جلسة تحديد المستوى المجانية مدتها ٣٠ دقيقة. هذا البرنامج يتيح الحصص المنتظمة بمدة %s دقيقة.', $is_ar ),
				implode( ' / ', $allowed_durations )
			);
		?>
		<div class="field">
			<fieldset data-tp-durations-group="1">
				<legend>
					<?php echo esc_html( trial_t( 'Preferred regular lesson duration (free trial is 30 min)', 'مدة الحصة المنتظمة المفضلة (الجلسة المجانية ٣٠ دقيقة)', $is_ar ) ); ?>
					<span aria-hidden="true">*</span>
				</legend>
				<p id="<?php echo esc_attr( $min_hint_id ); ?>" class="hint" data-tp-duration-hint="1">
					<?php echo esc_html( $min_hint ); ?>
				</p>
				<div class="tp-duration-options">
					<?php foreach ( array( 30, 45, 60 ) as $min ) : ?>
						<?php
						$radio_id   = $prefix . 'minutes-' . $min;
						$desc_ids   = $min_hint_id . ( '' !== $min_err ? ' ' . $min_err_id : '' );
						?>
						<span class="tp-radio-item">
							<input
								type="radio"
								id="<?php echo esc_attr( $radio_id ); ?>"
								name="minutes"
								value="<?php echo esc_attr( (string) $min ); ?>"
								data-tp-duration="<?php echo esc_attr( (string) $min ); ?>"
								data-error="<?php echo esc_attr( $min_err_id ); ?>"
								aria-describedby="<?php echo esc_attr( $desc_ids ); ?>"
								aria-invalid="<?php echo '' !== $min_err ? 'true' : 'false'; ?>"
								<?php checked( $selected_minutes, $min ); ?>

								required
							>
							<label for="<?php echo esc_attr( $radio_id ); ?>">
								<?php echo esc_html( sprintf( trial_t( '%d minutes', '%d دقيقة', $is_ar ), $min ) ); ?>
							</label>
						</span>
					<?php endforeach; ?>
				</div>
				<p id="<?php echo esc_attr( $min_err_id ); ?>" class="tp-field-error"<?php echo '' === $min_err ? ' hidden' : ''; ?>>
					<?php echo esc_html( $min_err ); ?>
				</p>
			</fieldset>
		</div>

		<?php
		$name_id     = $prefix . 'name';
		$name_err_id = $prefix . 'name-error';
		$name_err    = $errors['name'] ?? '';
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $name_id ); ?>">
				<?php echo esc_html( trial_t( 'Student or parent name', 'اسم الطالب أو ولي الأمر', $is_ar ) ); ?>
				<span aria-hidden="true">*</span>
			</label>
			<input
				type="text"
				id="<?php echo esc_attr( $name_id ); ?>"
				name="name"
				value="<?php echo esc_attr( $name_val ); ?>"
				maxlength="150"
				autocomplete="name"
				enterkeyhint="next"
				required
				data-error="<?php echo esc_attr( $name_err_id ); ?>"
				aria-invalid="<?php echo '' !== $name_err ? 'true' : 'false'; ?>"
				<?php echo '' !== $name_err ? 'aria-describedby="' . esc_attr( $name_err_id ) . '"' : ''; ?>
			>
			<p id="<?php echo esc_attr( $name_err_id ); ?>" class="tp-field-error"<?php echo '' === $name_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $name_err ); ?>
			</p>
		</div>

		<?php
		$email_id     = $prefix . 'email';
		$email_err_id = $prefix . 'email-error';
		$email_err    = $errors['email'] ?? '';
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $email_id ); ?>">
				<?php echo esc_html( trial_t( 'Email address', 'البريد الإلكتروني', $is_ar ) ); ?>
				<span aria-hidden="true">*</span>
			</label>
			<input
				type="email"
				id="<?php echo esc_attr( $email_id ); ?>"
				name="email"
				value="<?php echo esc_attr( $email_val ); ?>"
				maxlength="190"
				dir="ltr"
				autocomplete="email"
				autocorrect="off"
				autocapitalize="none"
				spellcheck="false"
				enterkeyhint="next"
				required
				data-error="<?php echo esc_attr( $email_err_id ); ?>"
				aria-invalid="<?php echo '' !== $email_err ? 'true' : 'false'; ?>"
				<?php echo '' !== $email_err ? 'aria-describedby="' . esc_attr( $email_err_id ) . '"' : ''; ?>
			>
			<p id="<?php echo esc_attr( $email_err_id ); ?>" class="tp-field-error"<?php echo '' === $email_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $email_err ); ?>
			</p>
		</div>

		<?php
		$phone_id      = $prefix . 'phone';
		$phone_hint_id = $prefix . 'phone-hint';
		$phone_err_id  = $prefix . 'phone-error';
		$phone_err     = $errors['phone'] ?? '';
		$phone_desc    = $phone_hint_id . ( '' !== $phone_err ? ' ' . $phone_err_id : '' );
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $phone_id ); ?>">
				<?php echo esc_html( trial_t( 'WhatsApp number (optional)', 'رقم الواتساب (اختياري)', $is_ar ) ); ?>
			</label>
			<span id="<?php echo esc_attr( $phone_hint_id ); ?>" class="hint">
				<?php echo esc_html( trial_t( 'Include the country code.', 'أدخل رمز الدولة مع الرقم.', $is_ar ) ); ?>
			</span>
			<input
				type="tel"
				id="<?php echo esc_attr( $phone_id ); ?>"
				name="phone"
				value="<?php echo esc_attr( $phone_val ); ?>"
				maxlength="32"
				dir="ltr"
				autocomplete="tel"
				inputmode="tel"
				autocorrect="off"
				autocapitalize="none"
				spellcheck="false"
				enterkeyhint="next"
				data-error="<?php echo esc_attr( $phone_err_id ); ?>"
				aria-describedby="<?php echo esc_attr( $phone_desc ); ?>"
				aria-invalid="<?php echo '' !== $phone_err ? 'true' : 'false'; ?>"
			>
			<p id="<?php echo esc_attr( $phone_err_id ); ?>" class="tp-field-error"<?php echo '' === $phone_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $phone_err ); ?>
			</p>
		</div>

		<?php
		$tz_id      = $prefix . 'timezone';
		$tz_hint_id = $prefix . 'tz-hint';
		$tz_err_id  = $prefix . 'tz-error';
		$tz_err     = $errors['timezone'] ?? '';
		$tz_desc    = $tz_hint_id . ( '' !== $tz_err ? ' ' . $tz_err_id : '' );
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $tz_id ); ?>">
				<?php echo esc_html( trial_t( 'Your time zone', 'منطقتك الزمنية', $is_ar ) ); ?>
				<span aria-hidden="true">*</span>
			</label>
			<span id="<?php echo esc_attr( $tz_hint_id ); ?>" class="hint" data-tp-tz-hint="1">
				<?php echo esc_html( trial_t( 'Choose the IANA time zone for your preferred slot.', 'اختر المنطقة الزمنية (IANA) لموعدك المفضل.', $is_ar ) ); ?>
			</span>
			<select
				id="<?php echo esc_attr( $tz_id ); ?>"
				name="timezone"
				dir="ltr"
				required
				data-tp-timezone="1"
				<?php echo '' !== $selected_tz ? 'data-tp-preselected="1"' : ''; ?>
				data-error="<?php echo esc_attr( $tz_err_id ); ?>"
				aria-describedby="<?php echo esc_attr( $tz_desc ); ?>"
				aria-invalid="<?php echo '' !== $tz_err ? 'true' : 'false'; ?>"
			>
				<option value=""><?php echo esc_html( trial_t( 'Select your time zone', 'اختر منطقتك الزمنية', $is_ar ) ); ?></option>
				<?php foreach ( $tz_groups as $group_label => $zone_ids ) : ?>
					<optgroup label="<?php echo esc_attr( $group_label ); ?>">
						<?php foreach ( $zone_ids as $zone_id ) : ?>
							<option value="<?php echo esc_attr( $zone_id ); ?>" <?php selected( $selected_tz, $zone_id ); ?>>
								<?php echo esc_html( $zone_id ); ?>
							</option>
						<?php endforeach; ?>
					</optgroup>
				<?php endforeach; ?>
			</select>
			<p id="<?php echo esc_attr( $tz_err_id ); ?>" class="tp-field-error"<?php echo '' === $tz_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $tz_err ); ?>
			</p>
		</div>

		<?php
		$dt_id      = $prefix . 'preferred-at';
		$dt_hint_id = $prefix . 'preferred-at-hint';
		$dt_err_id  = $prefix . 'preferred-at-error';
		$dt_err     = $errors['preferred_local'] ?? '';
		$dt_desc    = $dt_hint_id . ( '' !== $dt_err ? ' ' . $dt_err_id : '' );
		?>
		<div class="field">
			<label for="<?php echo esc_attr( $dt_id ); ?>">
				<?php echo esc_html( trial_t( 'Preferred local date and time (optional)', 'التاريخ والوقت المحلي المفضل (اختياري)', $is_ar ) ); ?>
			</label>
			<span id="<?php echo esc_attr( $dt_hint_id ); ?>" class="hint">
				<?php echo esc_html( trial_t( 'Choose a time in your selected time zone. We will confirm availability by email.', 'اختياري. يُحسب وفق المنطقة الزمنية المختارة أعلاه.', $is_ar ) ); ?>
			</span>
			<input
				type="datetime-local"
				id="<?php echo esc_attr( $dt_id ); ?>"
				name="preferred_local"
				value="<?php echo esc_attr( $local_dt_val ); ?>"
				dir="ltr"
				enterkeyhint="done"
				data-tp-preferred-at="1"
				data-error="<?php echo esc_attr( $dt_err_id ); ?>"
				aria-describedby="<?php echo esc_attr( $dt_desc ); ?>"
				aria-invalid="<?php echo '' !== $dt_err ? 'true' : 'false'; ?>"
			>
			<p id="<?php echo esc_attr( $dt_err_id ); ?>" class="tp-field-error"<?php echo '' === $dt_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $dt_err ); ?>
			</p>
		</div>

		<?php
		$priv_id     = $prefix . 'privacy';
		$priv_err_id = $prefix . 'privacy-error';
		$priv_err    = $errors['privacy'] ?? '';
		?>
		<div class="field tp-field-checkbox">
			<div class="tp-checkbox-row">
				<input
					type="checkbox"
					id="<?php echo esc_attr( $priv_id ); ?>"
					name="privacy"
					value="1"
					required
					<?php checked( $privacy_checked ); ?>
					data-error="<?php echo esc_attr( $priv_err_id ); ?>"
					aria-invalid="<?php echo '' !== $priv_err ? 'true' : 'false'; ?>"
					<?php echo '' !== $priv_err ? 'aria-describedby="' . esc_attr( $priv_err_id ) . '"' : ''; ?>
				>
				<label for="<?php echo esc_attr( $priv_id ); ?>">
					<?php echo esc_html( trial_t( 'I acknowledge the privacy policy and consent to be contacted regarding my trial request.', 'أوافق على سياسة الخصوصية وأسمح بالتواصل معي بخصوص طلب الجلسة المجانية.', $is_ar ) ); ?>
					<span aria-hidden="true">*</span>
				</label>
			</div>
			<p class="hint">
				<a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( trial_t( 'Read our Privacy Policy', 'اطلع على سياسة الخصوصية', $is_ar ) ); ?>
				</a>
			</p>
			<p id="<?php echo esc_attr( $priv_err_id ); ?>" class="tp-field-error"<?php echo '' === $priv_err ? ' hidden' : ''; ?>>
				<?php echo esc_html( $priv_err ); ?>
			</p>
		</div>

		<div class="field tp-field-actions">
			<button type="submit" class="btn btn--gold" data-tp-submit="1">
				<?php echo esc_html( trial_t( 'Request free 30-minute trial', 'احجز جلسة مجانية (٣٠ دقيقة)', $is_ar ) ); ?>
			</button>
		</div>

		<p class="tp-trial-guarantee">
			<?php echo esc_html( $guarantee ); ?>
		</p>

		<p class="tp-trial-alt-contact">
			<a
				id="<?php echo esc_attr( $contact_id ); ?>"
				href="<?php echo esc_url( $wa_initial_url ); ?>"
				data-tp-whatsapp-link="1"
				target="_blank"
				rel="noopener noreferrer"
			>
				<?php echo esc_html( trial_t( 'Or message us on WhatsApp with your selected track & teacher preference', 'أو راسلنا عبر واتساب بالمسار وتفضيل المعلم المختار', $is_ar ) ); ?>
			</a>
		</p>
	<?php if ( $preview ) : ?></div><?php else : ?></form><?php endif; ?>
	<?php
}
// Keep the theme contact fallback until both destinations exist for this language.
add_action( 'wp', static function () {
	$map = get_option( 'tp_pages', array() )[ arabic() ? 'ar' : 'en' ] ?? array();
	foreach ( array( 'book-free-trial', 'privacy-policy' ) as $key ) {
		if ( empty( $map[ $key ] ) || 'publish' !== get_post_status( $map[ $key ] ) ) {
			return;
		}
	}
	add_action( 'tp_render_trial_form', __NAMESPACE__ . '\\render_trial_form', 10, 1 );
} );
