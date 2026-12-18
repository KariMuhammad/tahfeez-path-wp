<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

function content_types() {
	return array(
		'tp_program'     => array( 'Program', 'Programs' ),
		'tp_teacher'     => array( 'Teacher', 'Teachers' ),
		'tp_testimonial' => array( 'Testimonial', 'Testimonials' ),
		'tp_faq'         => array( 'FAQ', 'FAQs' ),
		'tp_book'        => array( 'Book', 'Books' ),
	);
}

function icon_choices(): array {
	return array(
		'award' => 'Award',
		'clock' => 'Clock',
		'user'  => 'User',
		'gift'  => 'Gift',
		'book'  => 'Book',
		'check' => 'Check',
		'globe' => 'Globe',
		'star'  => 'Star',
	);
}

function program_illustrations(): array {
	return array(
		'recite' => 'Open Quran', 'noorani-qaida' => 'Primer', 'plan' => 'Notebook',
		'tajweed' => 'Recitation', 'revision' => 'Review', 'hifz-plan' => 'Compass', 'ijazah' => 'Scroll',
	);
}

function tone_choices(): array {
	return array(
		'teal' => 'Emerald',
		'blue' => 'Ink',
		'gold' => 'Gold',
		'mint' => 'Sage',
	);
}

function safe_icon( $icon, string $fallback = 'check' ): string {
	$icon = is_string( $icon ) ? sanitize_key( $icon ) : '';
	return isset( icon_choices()[ $icon ] ) ? $icon : $fallback;
}

function safe_tone( $tone, string $fallback = 'teal' ): string {
	$tone = is_string( $tone ) ? sanitize_key( $tone ) : '';
	return isset( tone_choices()[ $tone ] ) ? $tone : $fallback;
}

add_action( 'init', __NAMESPACE__ . '\\register_content', 5 );
function register_content() {
	foreach ( content_types() as $type => [ $one, $many ] ) {
		$public = in_array( $type, array( 'tp_teacher', 'tp_program' ), true );
		register_post_type( $type, array(
			'labels'       => array( 'name' => $many, 'singular_name' => $one, 'add_new_item' => "Add $one", 'edit_item' => "Edit $one" ),
			'public'       => $public,
			'map_meta_cap' => true,
			'capabilities' => 'tp_book' === $type ? array_fill_keys( array( 'edit_posts','edit_others_posts','publish_posts','delete_posts','edit_published_posts','delete_published_posts','delete_others_posts','edit_private_posts','delete_private_posts','read_private_posts' ), 'manage_options' ) : array(),
			'show_ui'      => true,
			'show_in_menu' => 'tp-academy',
			'show_in_rest' => false,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'rewrite'      => $public ? array( 'slug' => strtolower( $many ), 'with_front' => false ) : false,
		) );
	}
	foreach ( array(
		'tp_track'        => array( 'Tracks', 'tp_program' ),
		'tp_level'        => array( 'Levels', array( 'tp_program', 'tp_book' ) ),
		'tp_language'     => array( 'Spoken languages', 'tp_teacher' ),
		'tp_faq_category' => array( 'FAQ categories', 'tp_faq' ),
		'tp_book_category'=> array( 'Book categories', 'tp_book' ),
	) as $key => [ $label, $types ] ) {
		register_taxonomy( $key, $types, array( 'label' => $label, 'public' => false, 'show_ui' => true, 'show_admin_column' => true, 'hierarchical' => true, 'rewrite' => false ) );
	}
}

function fields( $type ) {
	$shared = array( 'ar_title' => 'Arabic title or name', 'ar_body' => 'Arabic content' );
	return $shared + match ( $type ) {
		'tp_program' => array(
			'objectives'        => 'Learning objectives, one per line',
			'ar_objectives'     => 'Arabic objectives',
			'ar_terms'          => 'Arabic tracks and levels',
			'minutes'           => 'Available lesson lengths',
			'featured'          => 'Featured program',
			'highlights'        => 'Program highlights',
			'badges'            => 'Program badges',
			'notice'            => 'Program notice',
			'button_text'       => 'Primary button text',
			'ar_button_text'    => 'Arabic primary button text',
			'button_caption'    => 'Button caption',
			'ar_button_caption' => 'Arabic button caption',
			'art_en'            => 'Card artwork title (English)',
			'art_ar'            => 'Card artwork title (Arabic)',
			'illustration'      => 'Directory card artwork',
			'art_tone'          => 'Art color tone',
		),
		'tp_teacher' => array(
			'gender'         => 'Gender',
			'credentials'    => 'Verified credentials (Al-Azhar, Ijazah, etc.)',
			'ar_credentials' => 'Arabic credentials',
			'ar_terms'       => 'Languages in Arabic',
			'pros'           => 'Teacher pros / highlights',
			'intro'          => '60-second audio or video URL (MP3, M4A, OGG, WAV, MP4, WebM or a public video link)',
			'intro_id'       => 'Introduction from the Media Library (overrides URL)',
			'teacher_user'   => 'Linked teacher account (optional)',
		),
		'tp_testimonial' => array( 'byline' => 'Role and location', 'ar_byline' => 'Arabic role and location' ),
		default => array(),
	};
}

add_action( 'add_meta_boxes', static function ( $type ) {
	if ( isset( content_types()[ $type ] ) ) {
		add_meta_box( 'tp-details', 'Academy details', __NAMESPACE__ . '\\details', $type, 'normal', 'high' );
	}
} );

function meta( $id, $key ) {
	return get_post_meta( $id, '_tp_' . $key, true );
}

function durations( $id ) {
	$minutes = meta( $id, 'minutes' );
	return is_array( $minutes ) && $minutes ? $minutes : array( 30, 45, 60 );
}

/**
 * Renders one repeatable row for structured bilingual meta box lists.
 *
 * @param int|string $index
 */
function render_repeater_row( array $config, $index, array $row, int $total ): void {
	$idx_str    = (string) $index;
	$num        = is_int( $index ) ? $index + 1 : 1;
	$item_label = $config['item_label'];
	$prefix     = $config['prefix'] . '[' . $idx_str . ']';
	$id_base    = 'tp-' . $config['key'] . '-' . $idx_str;
	$is_first   = is_int( $index ) && 0 === $index;
	$is_last    = is_int( $index ) && $index >= $total - 1;
	?>
	<div class="tp-repeater__row" data-tp-row>
		<div class="tp-repeater__head">
			<strong class="tp-repeater__title" data-tp-row-title><?php echo esc_html( $item_label . ' #' . $num ); ?></strong>
			<div class="tp-repeater__controls">
				<button type="button" class="button button-small" data-tp-move="-1" aria-label="<?php echo esc_attr( sprintf( 'Move %s %d up', $item_label, $num ) ); ?>"<?php disabled( $is_first ); ?>>↑</button>
				<button type="button" class="button button-small" data-tp-move="1" aria-label="<?php echo esc_attr( sprintf( 'Move %s %d down', $item_label, $num ) ); ?>"<?php disabled( $is_last ); ?>>↓</button>
				<button type="button" class="button-link button-link-delete" data-tp-remove aria-label="<?php echo esc_attr( sprintf( 'Remove %s %d', $item_label, $num ) ); ?>">Remove</button>
			</div>
		</div>
		<div class="tp-repeater__fields">
			<?php foreach ( $config['columns'] as $col ) :
				$col_key  = $col['key'];
				$field_id = $id_base . '-' . $col_key;
				$name     = $prefix . '[' . $col_key . ']';
				$val      = $row[ $col_key ] ?? ( 'en' === $col_key ? ( $row['text'] ?? '' ) : ( $col['default'] ?? '' ) );
				$wide     = ! empty( $col['wide'] );
				?>
				<div class="tp-field<?php echo $wide ? ' tp-field--wide' : ''; ?>">
					<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $col['label'] ); ?></label>
					<?php if ( 'select' === $col['type'] ) : ?>
						<select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $name ); ?>" data-tp-field="<?php echo esc_attr( $col_key ); ?>">
							<?php foreach ( $col['options'] as $opt_key => $opt_label ) : ?>
								<option value="<?php echo esc_attr( $opt_key ); ?>" <?php selected( (string) $val, (string) $opt_key ); ?>><?php echo esc_html( $opt_label ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input
							type="text"
							class="widefat"
							dir="<?php echo esc_attr( $col['dir'] ?? 'auto' ); ?>"
							id="<?php echo esc_attr( $field_id ); ?>"
							name="<?php echo esc_attr( $name ); ?>"
							value="<?php echo esc_attr( (string) $val ); ?>"
							data-tp-field="<?php echo esc_attr( $col_key ); ?>"
						>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Renders a reusable bilingual repeatable list fieldset inside the post details meta box.
 */
function render_repeater( array $config ): void {
	$rows = array_values( array_filter( (array) $config['rows'], 'is_array' ) );
	?>
	<fieldset class="tp-repeater" data-tp-repeater="<?php echo esc_attr( $config['key'] ); ?>" data-tp-prefix="<?php echo esc_attr( $config['prefix'] ); ?>" data-tp-item-label="<?php echo esc_attr( $config['item_label'] ); ?>">
		<legend><?php echo esc_html( $config['legend'] ); ?></legend>
		<p class="description"><?php echo esc_html( $config['hint'] ); ?></p>
		<p class="tp-repeater__hint" data-tp-empty-hint<?php echo $rows ? ' hidden' : ''; ?>><?php echo esc_html( $config['empty'] ); ?></p>
		<div class="tp-repeater__rows" data-tp-rows>
			<?php foreach ( $rows as $index => $row ) : ?>
				<?php render_repeater_row( $config, (int) $index, $row, count( $rows ) ); ?>
			<?php endforeach; ?>
		</div>
		<template data-tp-template>
			<?php render_repeater_row( $config, '__INDEX__', array(), 2 ); ?>
		</template>
		<div class="tp-repeater__actions">
			<button type="button" class="button" data-tp-add><?php echo esc_html( $config['add_label'] ); ?></button>
		</div>
		<p class="visually-hidden" role="status" aria-live="polite" data-tp-status></p>
	</fieldset>
	<?php
}

function details( $post ) {
	wp_nonce_field( 'tp_details_' . $post->ID, 'tp_details_nonce' );
	echo '<p>Write the English title and main content above. Use the featured image for the cover or portrait. Order controls placement in the directory.</p>';
	if ( meta( $post->ID, 'demo' ) ) {
		echo '<p><strong>Demo record.</strong> Create a new record for a real person, review or offering.</p>';
	}
	foreach ( fields( $post->post_type ) as $key => $label ) {
		$v = meta( $post->ID, $key );
		if ( 'teacher_user' === $key && ! current_user_can( 'manage_options' ) ) {
			continue;
		}
		if ( 'pros' === $key ) {
			render_repeater( array(
				'key'        => 'pros',
				'prefix'     => 'tp_pros',
				'legend'     => $label,
				'hint'       => 'Choose an icon and describe a teaching strength. Leave Arabic blank to fall back to English.',
				'empty'      => 'No pros added yet.',
				'item_label' => 'Pro',
				'add_label'  => 'Add pro',
				'rows'       => is_array( $v ) ? $v : array(),
				'columns'    => array(
					array( 'key' => 'icon', 'label' => 'Icon', 'type' => 'select', 'options' => icon_choices(), 'default' => 'check' ),
					array( 'key' => 'en', 'label' => 'English text', 'type' => 'text', 'dir' => 'ltr' ),
					array( 'key' => 'ar', 'label' => 'Arabic text', 'type' => 'text', 'dir' => 'rtl' ),
				),
			) );
			continue;
		}
		if ( 'highlights' === $key ) {
			render_repeater( array(
				'key'        => 'highlights',
				'prefix'     => 'tp_highlights',
				'legend'     => $label,
				'hint'       => 'Highlights appear on the program card in this order. Leave Arabic blank to fall back to English.',
				'empty'      => 'No highlights added yet.',
				'item_label' => 'Highlight',
				'add_label'  => 'Add highlight',
				'rows'       => is_array( $v ) ? $v : array(),
				'columns'    => array(
					array( 'key' => 'en', 'label' => 'English text', 'type' => 'text', 'dir' => 'ltr', 'wide' => true ),
					array( 'key' => 'ar', 'label' => 'Arabic text', 'type' => 'text', 'dir' => 'rtl', 'wide' => true ),
				),
			) );
			continue;
		}
		if ( 'badges' === $key ) {
			render_repeater( array(
				'key'        => 'badges',
				'prefix'     => 'tp_badges',
				'legend'     => $label,
				'hint'       => 'Choose a color for each badge. Leave Arabic blank to fall back to English.',
				'empty'      => 'No badges added yet.',
				'item_label' => 'Badge',
				'add_label'  => 'Add badge',
				'rows'       => is_array( $v ) ? $v : array(),
				'columns'    => array(
					array( 'key' => 'tone', 'label' => 'Tone', 'type' => 'select', 'options' => tone_choices(), 'default' => 'teal' ),
					array( 'key' => 'en', 'label' => 'English text', 'type' => 'text', 'dir' => 'ltr' ),
					array( 'key' => 'ar', 'label' => 'Arabic text', 'type' => 'text', 'dir' => 'rtl' ),
				),
			) );
			continue;
		}
		if ( 'notice' === $key ) {
			$notice_icon = safe_icon( meta( $post->ID, 'notice_icon' ), 'check' );
			$notice_ar   = (string) meta( $post->ID, 'ar_notice' );
			?>
			<fieldset class="tp-structured-group">
				<legend><?php echo esc_html( $label ); ?></legend>
				<p class="description">Optional notice callout with icon. Leave text blank to omit the notice; leave Arabic blank to fall back to English.</p>
				<div class="tp-repeater__fields">
					<div class="tp-field">
						<label for="tp-notice-icon">Icon</label>
						<select id="tp-notice-icon" name="tp_notice_icon">
							<?php foreach ( icon_choices() as $icon_key => $icon_label ) : ?>
								<option value="<?php echo esc_attr( $icon_key ); ?>" <?php selected( $notice_icon, $icon_key ); ?>><?php echo esc_html( $icon_label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="tp-field">
						<label for="tp-notice-en">Notice text (English)</label>
						<input type="text" class="widefat" dir="ltr" id="tp-notice-en" name="tp_notice" value="<?php echo esc_attr( is_string( $v ) ? $v : '' ); ?>">
					</div>
					<div class="tp-field">
						<label for="tp-notice-ar">Notice text (Arabic)</label>
						<input type="text" class="widefat" dir="rtl" id="tp-notice-ar" name="tp_ar_notice" value="<?php echo esc_attr( $notice_ar ); ?>">
					</div>
				</div>
			</fieldset>
			<?php
			continue;
		}
		echo '<p><strong>' . esc_html( $label ) . '</strong><br>';
		if ( 'minutes' === $key ) {
			foreach ( array( 30, 45, 60 ) as $min ) {
				printf( '<label><input type="checkbox" name="tp_minutes[]" value="%d" %s> %d min</label> ', $min, checked( in_array( $min, durations( $post->ID ), true ), true, false ), $min );
			}
			echo '<br>Leave all unchecked to offer all three lengths.';
		} elseif ( 'featured' === $key ) {
			printf( '<label><input type="checkbox" name="tp_featured" value="1" %s> Highlight as featured program</label>', checked( (bool) $v, true, false ) );
		} elseif ( 'illustration' === $key ) {
			echo '<select aria-label="Card illustration" name="tp_illustration">';
			foreach ( array( '' => 'Featured image (default)' ) + program_illustrations() as $icon => $name ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $icon ), selected( $v, $icon, false ), esc_html( $name ) );
			}
			echo '</select>';
		} elseif ( 'art_tone' === $key ) {
			$tone = safe_tone( is_string( $v ) ? $v : '', 'teal' );
			echo '<select aria-label="Art color tone" name="tp_art_tone">';
			foreach ( tone_choices() as $tone_key => $tone_label ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $tone_key ), selected( $tone, $tone_key, false ), esc_html( $tone_label ) );
			}
			echo '</select>';
		} elseif ( 'intro_id' === $key ) {
			printf( '<input type="hidden" id="tp-intro-id" name="tp_intro_id" value="%d">', absint( $v ) );
			echo '<span id="tp-intro-name" aria-live="polite">' . esc_html( $v ? get_the_title( $v ) : '' ) . '</span> ';
			echo '<button type="button" class="button" id="tp-intro-choose">Select audio or video</button> ';
			echo '<button type="button" class="button-link" id="tp-intro-clear">Use URL instead</button>';
		} elseif ( 'teacher_user' === $key ) {
			echo '<select name="tp_teacher_user" aria-label="Linked teacher"><option value="">No linked account</option>';
			foreach ( get_users( array( 'role' => 'tp_teacher', 'fields' => array( 'ID', 'display_name' ) ) ) as $user ) {
				printf( '<option value="%d" %s>%s (#%d)</option>', $user->ID, selected( $v, $user->ID, false ), esc_html( $user->display_name ), $user->ID );
			}
			echo '</select>';
		} elseif ( 'gender' === $key ) {
			echo '<select aria-label="Gender" name="tp_gender"><option value="">Select</option>';
			foreach ( array( 'Female', 'Male' ) as $gender ) {
				printf( '<option %s>%s</option>', selected( $v, $gender, false ), esc_html( $gender ) );
			}
			echo '</select>';
		} elseif ( in_array( $key, array( 'ar_body', 'objectives', 'ar_objectives' ), true ) ) {
			printf( '<textarea class="widefat" dir="auto" rows="4" aria-label="%s" name="tp_%s">%s</textarea>', esc_attr( $label ), esc_attr( $key ), esc_textarea( $v ) );
		} else {
			$dir = str_starts_with( $key, 'ar_' ) || 'art_ar' === $key ? 'rtl' : ( in_array( $key, array( 'button_text', 'button_caption', 'art_en' ), true ) ? 'ltr' : 'auto' );
			printf( '<input class="widefat" dir="%s" aria-label="%s" name="tp_%s" value="%s">', esc_attr( $dir ), esc_attr( $label ), esc_attr( $key ), esc_attr( $v ) );
		}
		echo '</p>';
	}
}

/**
 * Sanitizes repeatable bilingual list rows submitted from post meta boxes.
 */
function sanitize_repeater_rows( $raw_rows, string $kind ): array {
	if ( ! is_array( $raw_rows ) ) {
		return array();
	}
	$clean = array();
	foreach ( $raw_rows as $row ) {
		if ( 'highlights' === $kind && is_string( $row ) ) {
			$en = trim( sanitize_text_field( wp_unslash( $row ) ) );
			if ( '' !== $en ) {
				$clean[] = array( 'en' => $en, 'ar' => '' );
			}
			continue;
		}
		if ( ! is_array( $row ) ) {
			continue;
		}
		$raw_en = $row['en'] ?? ( $row['text'] ?? '' );
		$raw_ar = $row['ar'] ?? '';
		$en     = is_string( $raw_en ) ? trim( sanitize_text_field( wp_unslash( $raw_en ) ) ) : '';
		$ar     = is_string( $raw_ar ) ? trim( sanitize_text_field( wp_unslash( $raw_ar ) ) ) : '';
		if ( '' === $en && '' === $ar ) {
			continue;
		}
		if ( 'pros' === $kind ) {
			$raw_icon = is_string( $row['icon'] ?? null ) ? wp_unslash( $row['icon'] ) : '';
			$clean[]  = array(
				'icon' => safe_icon( $raw_icon, 'check' ),
				'en'   => $en,
				'ar'   => $ar,
			);
		} elseif ( 'badges' === $kind ) {
			$raw_tone = is_string( $row['tone'] ?? null ) ? wp_unslash( $row['tone'] ) : '';
			$clean[]  = array(
				'tone' => safe_tone( $raw_tone, 'teal' ),
				'en'   => $en,
				'ar'   => $ar,
			);
		} else {
			$clean[] = array(
				'en' => $en,
				'ar' => $ar,
			);
		}
	}
	return $clean;
}

add_action( 'save_post', static function ( $id, $post ) {
	if ( ! isset( content_types()[ $post->post_type ] ) || wp_is_post_autosave( $id ) || wp_is_post_revision( $id )
		|| ! current_user_can( 'edit_post', $id ) || ! wp_verify_nonce( field( 'tp_details_nonce' ), 'tp_details_' . $id ) ) {
		return;
	}
	foreach ( fields( $post->post_type ) as $key => $label ) {
		$v = field( 'tp_' . $key );
		switch ( $key ) {
			case 'minutes':
				$submitted = array_filter( (array) ( $_POST['tp_minutes'] ?? array() ), 'is_string' );
				$v = array_values( array_intersect( array( 30, 45, 60 ), $submitted ) );
				break;
			case 'pros':
			case 'highlights':
			case 'badges':
				$v = sanitize_repeater_rows( $_POST[ 'tp_' . $key ] ?? array(), $key );
				break;
			case 'notice':
				$raw_notice = $_POST['tp_notice'] ?? '';
				if ( is_array( $raw_notice ) ) {
					$notice_en   = is_string( $raw_notice['en'] ?? ( $raw_notice['text'] ?? null ) ) ? trim( sanitize_text_field( wp_unslash( $raw_notice['en'] ?? $raw_notice['text'] ) ) ) : '';
					$notice_ar   = is_string( $raw_notice['ar'] ?? null ) ? trim( sanitize_text_field( wp_unslash( $raw_notice['ar'] ) ) ) : '';
					$notice_icon = is_string( $raw_notice['icon'] ?? null ) ? wp_unslash( $raw_notice['icon'] ) : '';
				} else {
					$notice_en   = sanitize_text_field( $v );
					$notice_ar   = sanitize_text_field( field( 'tp_ar_notice' ) );
					$notice_icon = field( 'tp_notice_icon' );
				}
				update_post_meta( $id, '_tp_notice', wp_slash( $notice_en ) );
				update_post_meta( $id, '_tp_ar_notice', wp_slash( $notice_ar ) );
				update_post_meta( $id, '_tp_notice_icon', ( '' !== $notice_en || '' !== $notice_ar ) ? safe_icon( $notice_icon, 'check' ) : '' );
				continue 2;
			case 'featured':
				$v = in_array( strtolower( $v ), array( '1', 'true', 'yes', 'on' ), true ) ? '1' : '';
				break;
			case 'illustration':
				$v = isset( program_illustrations()[ $v ] ) ? $v : '';
				break;
			case 'art_tone':
				$v = safe_tone( $v, 'teal' );
				break;
			case 'button_text':
			case 'ar_button_text':
			case 'button_caption':
			case 'ar_button_caption':
			case 'art_en':
			case 'art_ar':
				$v = sanitize_text_field( $v );
				break;
			case 'gender':
				$v = in_array( $v, array( 'Female', 'Male' ), true ) ? $v : '';
				break;
			case 'intro':
				$v = esc_url_raw( $v, array( 'https', 'http' ) );
				break;
			case 'intro_id':
				$v = absint( $v );
				if ( ! $v || ! current_user_can( 'edit_post', $v ) || ! ( wp_attachment_is( 'audio', $v ) || wp_attachment_is( 'video', $v ) ) ) {
					$v = '';
				}
				break;
			case 'teacher_user':
				if ( ! current_user_can( 'manage_options' ) ) {
					continue 2;
				}
				$user = $v ? get_user_by( 'id', absint( $v ) ) : false;
				$v = $user && in_array( 'tp_teacher', $user->roles, true ) ? $user->ID : '';
				break;
			default:
				$v = sanitize_textarea_field( $v );
		}
		update_post_meta( $id, '_tp_' . $key, wp_slash( $v ) );
	}
}, 10, 2 );

function records( $type ) {
	return get_posts( array(
		'post_type' => $type, 'post_status' => 'publish', 'numberposts' => -1,
		'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'has_password' => false,
	) );
}

function translated( $post, $key ) {
	$fallback = match ( $key ) {
		'title' => $post->post_title,
		'body'  => $post->post_content,
		default => meta( $post->ID, $key ),
	};
	return arabic() && meta( $post->ID, 'ar_' . $key ) ? meta( $post->ID, 'ar_' . $key ) : $fallback;
}

/**
 * Resolves a bilingual pair using Arabic when active and non-empty, falling back to English.
 */
function localized_pair( $en, $ar ): string {
	$en_str = is_string( $en ) ? trim( $en ) : '';
	$ar_str = is_string( $ar ) ? trim( $ar ) : '';
	return arabic() && '' !== $ar_str ? $ar_str : $en_str;
}

/**
 * Returns localized teacher pros as a list of {icon, text} arrays.
 *
 * @return list<array{icon:string,text:string}>
 */
function profile_pros( int $id ): array {
	$raw = meta( $id, 'pros' );
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$items = array();
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$text = localized_pair( $row['en'] ?? ( $row['text'] ?? '' ), $row['ar'] ?? '' );
		if ( '' === $text ) {
			continue;
		}
		$items[] = array(
			'icon' => safe_icon( $row['icon'] ?? '', 'check' ),
			'text' => $text,
		);
	}
	return $items;
}

/**
 * Returns localized program highlights as a list of strings.
 *
 * @return list<string>
 */
function profile_highlights( int $id ): array {
	$raw = meta( $id, 'highlights' );
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$items = array();
	foreach ( $raw as $row ) {
		if ( is_string( $row ) ) {
			$text = trim( $row );
		} elseif ( is_array( $row ) ) {
			$text = localized_pair( $row['en'] ?? '', $row['ar'] ?? '' );
		} else {
			$text = '';
		}
		if ( '' !== $text ) {
			$items[] = $text;
		}
	}
	return $items;
}

/**
 * Returns localized program badges as a list of {text, tone} arrays.
 *
 * @return list<array{text:string,tone:string}>
 */
function profile_badges( int $id ): array {
	$raw = meta( $id, 'badges' );
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$items = array();
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$text = localized_pair( $row['en'] ?? ( $row['text'] ?? '' ), $row['ar'] ?? '' );
		if ( '' === $text ) {
			continue;
		}
		$items[] = array(
			'text' => $text,
			'tone' => safe_tone( $row['tone'] ?? '', 'teal' ),
		);
	}
	return $items;
}

/**
 * Returns localized program notice {icon, text} with English fallback.
 *
 * @return array{icon:string,text:string}
 */
function profile_notice( int $id ): array {
	$text = localized_pair( meta( $id, 'notice' ), meta( $id, 'ar_notice' ) );
	if ( '' === $text ) {
		return array( 'icon' => '', 'text' => '' );
	}
	return array(
		'icon' => safe_icon( meta( $id, 'notice_icon' ), 'check' ),
		'text' => $text,
	);
}

function profile( $post ) {
	$id      = $post->ID;
	$teacher = 'tp_teacher' === $post->post_type;
	$program = 'tp_program' === $post->post_type;
	$terms = array();
	foreach ( $teacher ? array( 'tp_language' ) : array( 'tp_track', 'tp_level' ) as $tax ) {
		$list = get_the_terms( $id, $tax );
		if ( is_array( $list ) ) {
			$terms = array_merge( $terms, wp_list_pluck( $list, 'name' ) );
		}
	}
	$tags = arabic() && meta( $id, 'ar_terms' ) ? meta( $id, 'ar_terms' ) : implode( ' · ', $terms );
	$gender = meta( $id, 'gender' );
	return array(
		'id' => $id, 'title' => translated( $post, 'title' ), 'body' => translated( $post, 'body' ),
		'url' => local_url( $post, arabic() ), 'demo' => meta( $id, 'demo' ),
		'terms' => $tags, 'gender' => $gender ? tr( $gender, 'Female' === $gender ? 'معلمة' : 'معلم' ) : '',
		'credentials' => translated( $post, 'credentials' ),
		'intro' => ( meta( $id, 'intro_id' ) ? wp_get_attachment_url( (int) meta( $id, 'intro_id' ) ) : '' ) ?: meta( $id, 'intro' ),
		'objectives' => array_filter( array_map( 'trim', explode( "\n", translated( $post, 'objectives' ) ) ) ),
		'minutes' => implode( ' / ', durations( $id ) ) . tr( ' min', ' دقيقة' ),
		'trial' => $teacher ? page_url( 'book-free-trial' ) : add_query_arg( 'program', $id, page_url( 'book-free-trial' ) ),
		'pros' => $teacher ? profile_pros( $id ) : array(),
		'highlights' => $program ? profile_highlights( $id ) : array(),
		'badges' => $program ? profile_badges( $id ) : array(),
		'notice' => $program ? profile_notice( $id ) : array( 'icon' => '', 'text' => '' ),
		'button_text' => $program ? (string) translated( $post, 'button_text' ) : '',
		'button_caption' => $program ? (string) translated( $post, 'button_caption' ) : '',
		'featured' => $program && (bool) meta( $id, 'featured' ),
		'art_en' => $program ? (string) meta( $id, 'art_en' ) : '',
		'illustration' => $program && isset( program_illustrations()[ meta( $id, 'illustration' ) ] ) ? meta( $id, 'illustration' ) : '',
		'art_ar' => $program ? (string) meta( $id, 'art_ar' ) : '',
		'art_tone' => $program ? safe_tone( (string) meta( $id, 'art_tone' ), 'teal' ) : '',
	);
}

add_filter( 'tp_home_stories', static function ( $default ) {
	$stories = array();
	foreach ( records( 'tp_testimonial' ) as $post ) {
		$stories[] = array(
			'name' => translated( $post, 'title' ), 'quote' => wp_strip_all_tags( translated( $post, 'body' ) ),
			'byline' => translated( $post, 'byline' ), 'demo' => (bool) meta( $post->ID, 'demo' ),
		);
	}
	return $stories ?: $default;
} );

/**
 * Enqueues shared structured repeater and numeric validation assets on admin editors.
 */
function enqueue_structured_admin_assets(): void {
	$js_path  = dirname( FILE ) . '/assets/content-admin.js';
	$css_path = dirname( FILE ) . '/assets/content-admin.css';
	wp_enqueue_style(
		'tp-content-admin',
		plugins_url( 'assets/content-admin.css', FILE ),
		array(),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : VERSION
	);
	wp_enqueue_script(
		'tp-content-admin',
		plugins_url( 'assets/content-admin.js', FILE ),
		array(),
		file_exists( $js_path ) ? (string) filemtime( $js_path ) : VERSION,
		true
	);
}

add_action( 'admin_enqueue_scripts', static function ( $page ) {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $page, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	if ( 'tp_teacher' === $screen->post_type ) {
		wp_enqueue_media();
		wp_enqueue_script( 'tp-teacher-media', plugins_url( 'assets/teacher-media.js', FILE ), array( 'media-editor' ), VERSION, true );
	}
	if ( in_array( $screen->post_type, array( 'tp_teacher', 'tp_program' ), true ) ) {
		enqueue_structured_admin_assets();
	}
} );
