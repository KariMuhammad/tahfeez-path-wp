<?php
/**
 * Editable class plans submenu under tp-academy and localized class_plans() API.
 */

namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;

const PLANS_OPTION = 'tp_class_plans';

/**
 * Returns the default six bilingual class plans.
 *
 * @return list<array{classes:int,days:int,minutes:int,price:int|float,tagline_en:string,tagline_ar:string,featured:bool}>
 */
function default_plans(): array {
	return array(
		array(
			'classes'    => 8,
			'days'       => 2,
			'minutes'    => 30,
			'price'      => 45,
			'tagline_en' => 'We are just warming up',
			'tagline_ar' => 'بداية هادئة خطوة بخطوة',
			'featured'   => false,
		),
		array(
			'classes'    => 12,
			'days'       => 3,
			'minutes'    => 30,
			'price'      => 60,
			'tagline_en' => 'We are just getting started',
			'tagline_ar' => 'هذه بداية رحلتنا',
			'featured'   => true,
		),
		array(
			'classes'    => 16,
			'days'       => 4,
			'minutes'    => 30,
			'price'      => 75,
			'tagline_en' => 'The most popular plan',
			'tagline_ar' => 'الخطة الأكثر شيوعًا',
			'featured'   => false,
		),
		array(
			'classes'    => 20,
			'days'       => 5,
			'minutes'    => 30,
			'price'      => 88,
			'tagline_en' => 'We mean serious business!',
			'tagline_ar' => 'التزام جاد نحو الإتقان!',
			'featured'   => false,
		),
		array(
			'classes'    => 24,
			'days'       => 6,
			'minutes'    => 30,
			'price'      => 100,
			'tagline_en' => "We're on the fast track!",
			'tagline_ar' => 'نحن على المسار السريع!',
			'featured'   => true,
		),
		array(
			'classes'    => 28,
			'days'       => 7,
			'minutes'    => 30,
			'price'      => 110,
			'tagline_en' => 'Welcome to the ultimate experience!',
			'tagline_ar' => 'مرحبًا بك في التجربة المتكاملة!',
			'featured'   => false,
		),
	);
}

/**
 * Strictly parses a bounded positive integer from scalar form input.
 */
function parse_positive_int( $raw, int $min, int $max ): ?int {
	if ( ! is_int( $raw ) && ! is_float( $raw ) && ! is_string( $raw ) ) {
		return null;
	}
	$str = trim( (string) $raw );
	if ( ! preg_match( '/^\d+$/', $str ) ) {
		return null;
	}
	$num = (int) $str;
	return ( $num >= $min && $num <= $max ) ? $num : null;
}

/**
 * Strictly parses a positive USD price (integer or up to two decimals).
 */
function parse_positive_price( $raw ) {
	if ( ! is_int( $raw ) && ! is_float( $raw ) && ! is_string( $raw ) ) {
		return null;
	}
	$str = trim( (string) $raw );
	if ( ! preg_match( '/^\d+(?:\.\d{1,2})?$/', $str ) ) {
		return null;
	}
	$price = round( (float) $str, 2 );
	if ( ! is_finite( $price ) || $price <= 0 ) {
		return null;
	}
	return (float) (int) $price === $price ? (int) $price : $price;
}

/**
 * Normalizes a single stored or submitted plan row. Returns an error string on failure.
 *
 * @return array{row:?array,error:string}
 */
function normalize_plan_row( $raw, int $position ): array {
	if ( ! is_array( $raw ) ) {
		return array(
			'row'   => null,
			'error' => sprintf( 'Plan row %d is invalid. The previous plans were kept.', $position ),
		);
	}
	$classes = parse_positive_int( $raw['classes'] ?? null, 1, 1000 );
	if ( null === $classes ) {
		return array(
			'row'   => null,
			'error' => sprintf( 'Plan row %d: classes must be a whole number from 1 to 1000. The previous plans were kept.', $position ),
		);
	}
	$days = parse_positive_int( $raw['days'] ?? null, 1, 7 );
	if ( null === $days ) {
		return array(
			'row'   => null,
			'error' => sprintf( 'Plan row %d: days per week must be a whole number from 1 to 7. The previous plans were kept.', $position ),
		);
	}
	$minutes = parse_positive_int( $raw['minutes'] ?? null, 1, 480 );
	if ( null === $minutes ) {
		return array(
			'row'   => null,
			'error' => sprintf( 'Plan row %d: minutes must be a whole number from 1 to 480. The previous plans were kept.', $position ),
		);
	}
	$price = parse_positive_price( $raw['price'] ?? null );
	if ( null === $price ) {
		return array(
			'row'   => null,
			'error' => sprintf( 'Plan row %d: price (USD) must be a positive number (up to 2 decimals). The previous plans were kept.', $position ),
		);
	}

	$tagline_en = sanitize_text_field( is_string( $raw['tagline_en'] ?? null ) ? $raw['tagline_en'] : '' );
	$tagline_ar = sanitize_text_field( is_string( $raw['tagline_ar'] ?? null ) ? $raw['tagline_ar'] : '' );
	$featured   = in_array( $raw['featured'] ?? false, array( true, 1, '1' ), true );

	return array(
		'row'   => array(
			'classes'    => $classes,
			'days'       => $days,
			'minutes'    => $minutes,
			'price'      => $price,
			'tagline_en' => $tagline_en,
			'tagline_ar' => $tagline_ar,
			'featured'   => $featured,
		),
		'error' => '',
	);
}

/**
 * Returns raw stored plan rows, falling back to default_plans() when unset or empty.
 *
 * @return list<array{classes:int,days:int,minutes:int,price:int|float,tagline_en:string,tagline_ar:string,featured:bool}>
 */
function raw_plans(): array {
	$stored = get_option( PLANS_OPTION, array() );
	if ( ! is_array( $stored ) || ! $stored ) {
		return default_plans();
	}
	$clean = array();
	foreach ( $stored as $index => $row ) {
		$parsed = normalize_plan_row( $row, (int) $index + 1 );
		if ( null !== $parsed['row'] ) {
			$clean[] = $parsed['row'];
		}
	}
	return $clean ?: default_plans();
}

/**
 * Sanitizes and validates repeatable plan rows submitted for the tp_class_plans option.
 */
function sanitize_plans( $values ): array {
	$previous = raw_plans();
	if ( ! is_array( $values ) || ! $values ) {
		record_plan_error( 'empty', 'Add at least one class plan. The previous plans were kept.' );
		return $previous;
	}

	$clean    = array();
	$position = 0;
	foreach ( $values as $row ) {
		++$position;
		$parsed = normalize_plan_row( $row, $position );
		if ( '' !== $parsed['error'] ) {
			record_plan_error( 'row_' . $position, $parsed['error'] );
			return $previous;
		}
		$clean[] = $parsed['row'];
	}

	return $clean ?: $previous;
}

/**
 * Adds a settings error once per code to avoid duplicates when WordPress invokes sanitize twice.
 */
function record_plan_error( string $code, string $message ): void {
	if ( ! function_exists( 'add_settings_error' ) || ! function_exists( 'get_settings_errors' ) ) {
		return;
	}
	foreach ( get_settings_errors( PLANS_OPTION ) as $existing ) {
		if ( ( $existing['code'] ?? '' ) === $code ) {
			return;
		}
	}
	add_settings_error( PLANS_OPTION, $code, $message );
}

/**
 * Returns ordered, localized class plans with English tagline fallback.
 *
 * @return list<array{classes:int,days:int,minutes:int,price:int|float,tagline:string,featured:bool}>
 */
function class_plans( ?bool $is_ar = null ): array {
	$ar    = $is_ar ?? arabic();
	$plans = array();
	foreach ( raw_plans() as $row ) {
		$tagline = $ar && '' !== $row['tagline_ar'] ? $row['tagline_ar'] : $row['tagline_en'];
		$plans[] = array(
			'classes'  => $row['classes'],
			'days'     => $row['days'],
			'minutes'  => $row['minutes'],
			'price'    => $row['price'],
			'tagline'  => $tagline,
			'featured' => (bool) $row['featured'],
		);
	}
	return $plans;
}

add_action( 'admin_init', static function (): void {
	register_setting( 'tp_plans', PLANS_OPTION, array( 'sanitize_callback' => __NAMESPACE__ . '\\sanitize_plans' ) );
} );

add_action( 'admin_menu', static function (): void {
	$hook = add_submenu_page(
		'tp-academy',
		'Class plans',
		'Plans',
		'manage_options',
		'tp-plans',
		__NAMESPACE__ . '\\plans_page'
	);
	if ( $hook ) {
		add_action( 'load-' . $hook, static function (): void {
			enqueue_structured_admin_assets();
		} );
	}
}, 9 );

/**
 * Renders the editable Class Plans administration screen under Tahfeez Path.
 */
function plans_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'tahfeez-path-core' ), 403 );
	}
	$rows = raw_plans();
	?>
	<div class="wrap">
		<h1>Class plans</h1>
		<?php settings_errors(); ?>
		<p>These monthly plans appear on the Teachers page. Add, remove, or reorder plans and save your changes. Leave an Arabic tagline blank to use the English version.</p>

		<form method="post" action="options.php" id="tp-plans-form" data-tp-validate-form>
			<?php settings_fields( 'tp_plans' ); ?>

			<fieldset class="tp-repeater tp-repeater--plans" data-tp-repeater="plans" data-tp-prefix="<?php echo esc_attr( PLANS_OPTION ); ?>" data-tp-item-label="Plan">
				<legend class="screen-reader-text">Ordered class plans</legend>
				<p class="tp-repeater__hint" data-tp-empty-hint<?php echo $rows ? ' hidden' : ''; ?>>No plans listed yet. Add a plan below or load the six default plans.</p>
				<div class="tp-repeater__rows" data-tp-rows>
					<?php foreach ( $rows as $index => $row ) : ?>
						<?php render_plan_row( (int) $index, $row, count( $rows ) ); ?>
					<?php endforeach; ?>
				</div>

				<template data-tp-template>
					<?php
					render_plan_row(
						'__INDEX__',
						array(
							'classes'    => 8,
							'days'       => 2,
							'minutes'    => 30,
							'price'      => 45,
							'tagline_en' => '',
							'tagline_ar' => '',
							'featured'   => false,
						),
						2
					);
					?>
				</template>

				<div class="tp-repeater__actions">
					<button type="button" class="button" data-tp-add>Add plan</button>
					<button type="button" class="button" data-tp-reset-plans>Load default plans</button>
				</div>
				<p class="visually-hidden" role="status" aria-live="polite" data-tp-status></p>
			</fieldset>

			<script type="application/json" id="tp-default-plans-json"><?php echo wp_json_encode( default_plans(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
			<?php submit_button( 'Save plans' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Renders one repeatable plan row for the Plans admin page or template element.
 *
 * @param int|string $index
 */
function render_plan_row( $index, array $row, int $total ): void {
	$idx_str  = (string) $index;
	$num      = is_int( $index ) ? $index + 1 : 1;
	$prefix   = PLANS_OPTION . '[' . $idx_str . ']';
	$id_base  = 'tp-plan-' . $idx_str;
	$is_first = is_int( $index ) && 0 === $index;
	$is_last  = is_int( $index ) && $index >= $total - 1;
	?>
	<div class="tp-repeater__row tp-plan-row" data-tp-row>
		<div class="tp-repeater__head">
			<strong class="tp-repeater__title" data-tp-row-title>Plan #<?php echo esc_html( (string) $num ); ?></strong>
			<div class="tp-repeater__controls">
				<button type="button" class="button button-small" data-tp-move="-1" aria-label="<?php echo esc_attr( sprintf( 'Move Plan %d up', $num ) ); ?>"<?php disabled( $is_first ); ?>>↑</button>
				<button type="button" class="button button-small" data-tp-move="1" aria-label="<?php echo esc_attr( sprintf( 'Move Plan %d down', $num ) ); ?>"<?php disabled( $is_last ); ?>>↓</button>
				<button type="button" class="button-link button-link-delete" data-tp-remove aria-label="<?php echo esc_attr( sprintf( 'Remove Plan %d', $num ) ); ?>">Remove</button>
			</div>
		</div>

		<div class="tp-repeater__fields tp-repeater__fields--plans">
			<div class="tp-field">
				<label for="<?php echo esc_attr( $id_base . '-classes' ); ?>">Classes</label>
				<input
					type="number"
					id="<?php echo esc_attr( $id_base . '-classes' ); ?>"
					name="<?php echo esc_attr( $prefix . '[classes]' ); ?>"
					value="<?php echo esc_attr( (string) ( $row['classes'] ?? '' ) ); ?>"
					min="1"
					max="1000"
					step="1"
					inputmode="numeric"
					required
					aria-invalid="false"
					data-tp-field="classes"
					data-tp-int-min="1"
					data-tp-int-max="1000"
					data-error="<?php echo esc_attr( $id_base . '-classes-error' ); ?>"
				>
				<span id="<?php echo esc_attr( $id_base . '-classes-error' ); ?>" class="tp-field-error">Enter a whole number from 1 to 1000.</span>
			</div>

			<div class="tp-field">
				<label for="<?php echo esc_attr( $id_base . '-days' ); ?>">Days / week (1–7)</label>
				<input
					type="number"
					id="<?php echo esc_attr( $id_base . '-days' ); ?>"
					name="<?php echo esc_attr( $prefix . '[days]' ); ?>"
					value="<?php echo esc_attr( (string) ( $row['days'] ?? '' ) ); ?>"
					min="1"
					max="7"
					step="1"
					inputmode="numeric"
					required
					aria-invalid="false"
					data-tp-field="days"
					data-tp-int-min="1"
					data-tp-int-max="7"
					data-error="<?php echo esc_attr( $id_base . '-days-error' ); ?>"
				>
				<span id="<?php echo esc_attr( $id_base . '-days-error' ); ?>" class="tp-field-error">Enter a whole number from 1 to 7.</span>
			</div>

			<div class="tp-field">
				<label for="<?php echo esc_attr( $id_base . '-minutes' ); ?>">Minutes</label>
				<input
					type="number"
					id="<?php echo esc_attr( $id_base . '-minutes' ); ?>"
					name="<?php echo esc_attr( $prefix . '[minutes]' ); ?>"
					value="<?php echo esc_attr( (string) ( $row['minutes'] ?? '' ) ); ?>"
					min="1"
					max="480"
					step="1"
					inputmode="numeric"
					required
					aria-invalid="false"
					data-tp-field="minutes"
					data-tp-int-min="1"
					data-tp-int-max="480"
					data-error="<?php echo esc_attr( $id_base . '-minutes-error' ); ?>"
				>
				<span id="<?php echo esc_attr( $id_base . '-minutes-error' ); ?>" class="tp-field-error">Enter a whole number from 1 to 480.</span>
			</div>

			<div class="tp-field">
				<label for="<?php echo esc_attr( $id_base . '-price' ); ?>">Price (USD)</label>
				<input
					type="number"
					id="<?php echo esc_attr( $id_base . '-price' ); ?>"
					name="<?php echo esc_attr( $prefix . '[price]' ); ?>"
					value="<?php echo esc_attr( (string) ( $row['price'] ?? '' ) ); ?>"
					min="0.01"
					step="0.01"
					inputmode="decimal"
					required
					aria-invalid="false"
					data-tp-field="price"
					data-tp-positive-price="1"
					data-error="<?php echo esc_attr( $id_base . '-price-error' ); ?>"
				>
				<span id="<?php echo esc_attr( $id_base . '-price-error' ); ?>" class="tp-field-error">Enter a positive price in USD.</span>
			</div>

			<div class="tp-field tp-field--checkbox">
				<input
					type="checkbox"
					id="<?php echo esc_attr( $id_base . '-featured' ); ?>"
					name="<?php echo esc_attr( $prefix . '[featured]' ); ?>"
					value="1"
					data-tp-field="featured"
					<?php checked( ! empty( $row['featured'] ) ); ?>
				>
				<label for="<?php echo esc_attr( $id_base . '-featured' ); ?>">Featured plan</label>
			</div>

			<div class="tp-field tp-field--wide">
				<label for="<?php echo esc_attr( $id_base . '-tagline-en' ); ?>">Tagline (English)</label>
				<input
					type="text"
					class="regular-text"
					dir="ltr"
					id="<?php echo esc_attr( $id_base . '-tagline-en' ); ?>"
					name="<?php echo esc_attr( $prefix . '[tagline_en]' ); ?>"
					value="<?php echo esc_attr( (string) ( $row['tagline_en'] ?? '' ) ); ?>"
					data-tp-field="tagline_en"
				>
			</div>

			<div class="tp-field tp-field--wide">
				<label for="<?php echo esc_attr( $id_base . '-tagline-ar' ); ?>">Tagline (Arabic)</label>
				<input
					type="text"
					class="regular-text"
					dir="rtl"
					id="<?php echo esc_attr( $id_base . '-tagline-ar' ); ?>"
					name="<?php echo esc_attr( $prefix . '[tagline_ar]' ); ?>"
					value="<?php echo esc_attr( (string) ( $row['tagline_ar'] ?? '' ) ); ?>"
					data-tp-field="tagline_ar"
				>
			</div>
		</div>
	</div>
	<?php
}
