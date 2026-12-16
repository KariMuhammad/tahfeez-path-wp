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
		'tp_program' => array( 'objectives' => 'Learning objectives, one per line', 'ar_objectives' => 'Arabic objectives', 'ar_terms' => 'Arabic tracks and levels', 'minutes' => 'Available lesson lengths' ),
		'tp_teacher' => array( 'gender' => 'Gender', 'credentials' => 'Verified credentials (Al-Azhar, Ijazah, etc.)', 'ar_credentials' => 'Arabic credentials', 'ar_terms' => 'Languages in Arabic', 'intro' => '60-second audio or video URL (MP3, M4A, OGG, WAV, MP4, WebM or a public video link)', 'intro_id' => 'Introduction from the Media Library (overrides URL)', 'teacher_user' => 'Linked teacher account (optional)' ),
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
		echo '<p><strong>' . esc_html( $label ) . '</strong><br>';
		if ( 'minutes' === $key ) {
			foreach ( array( 30, 45, 60 ) as $min ) {
				printf( '<label><input type="checkbox" name="tp_minutes[]" value="%d" %s> %d min</label> ', $min, checked( in_array( $min, durations( $post->ID ), true ), true, false ), $min );
			}
			echo '<br>Leave all unchecked to offer all three lengths.';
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
			printf( '<input class="widefat" dir="auto" aria-label="%s" name="tp_%s" value="%s">', esc_attr( $label ), esc_attr( $key ), esc_attr( $v ) );
		}
		echo '</p>';
	}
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

function profile( $post ) {
	$id = $post->ID;
	$teacher = 'tp_teacher' === $post->post_type;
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

add_action( 'admin_enqueue_scripts', static function ( $page ) {
	if ( in_array( $page, array( 'post.php', 'post-new.php' ), true ) && 'tp_teacher' === get_current_screen()->post_type ) {
		wp_enqueue_media();
		wp_enqueue_script( 'tp-teacher-media', plugins_url( 'assets/teacher-media.js', FILE ), array( 'media-editor' ), VERSION, true );
	}
} );
