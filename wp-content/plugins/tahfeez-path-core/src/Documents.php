<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

const BOOK_POLICIES = array( 'enrolled'=>'Enrolled Students Only', 'preview'=>'Public Preview Only', 'public'=>'Public Preview & PDF' );

function private_dir() {
	$dir = defined( 'TP_PRIVATE_DIR' ) ? TP_PRIVATE_DIR : ( 'local' === wp_get_environment_type() ? '/var/www/private/books' : '' );
	if ( ! is_string( $dir ) || ! str_starts_with( $dir, '/' ) || ! ( $path = @realpath( $dir ) ) || ! @is_dir( $path )
		|| ! @is_writable( $path ) || ! @is_readable( $path ) || ( @fileperms( $path ) & 0077 ) ) return false;
	$root = defined( 'TP_PUBLIC_ROOT' ) ? TP_PUBLIC_ROOT : ( $_SERVER['DOCUMENT_ROOT'] ?? '' );
	if ( ! $root && 'local' === wp_get_environment_type() ) $root = ABSPATH;
	foreach ( array( $root, ABSPATH, WP_CONTENT_DIR, wp_get_upload_dir()['basedir'] ) as $public ) {
		if ( ! $public || ! ( $real = @realpath( $public ) ) || str_starts_with( "$path/", trailingslashit( $real ) ) ) return false;
	}
	return $path;
}

function book_file( $id, $kind ) {
	$post = get_post( $id );
	if ( ! $id || ! $post || 'tp_book' !== $post->post_type || 'publish' !== $post->post_status || $post->post_password
		|| ! in_array( $kind, array( 'preview', 'full' ), true ) ) return false;
	$allowed = match ( meta( $id, 'access' ) ) {
		'public' => true,
		'preview' => 'preview' === $kind,
		'enrolled' => is_user_logged_in() && true === apply_filters( 'tp_current_enrollment', false, get_current_user_id(), (int) $id ),
		default => false,
	};
	if ( ! $allowed ) return false;
	$name = meta( $id, "pdf_$kind" );
	if ( ! is_string( $name ) || ! preg_match( '/^[a-f0-9]{64}\.pdf$/D', $name ) || ! ( $dir = private_dir() ) ) return false;
	$file = "$dir/$name";
	return @realpath( $file ) === $file && @is_file( $file ) && @is_readable( $file ) ? $file : false;
}

function book_url( $id, $kind ) {
	return book_file( $id, $kind ) ? add_query_arg( array( 'action'=>'tp_pdf','book'=>$id,'kind'=>$kind ), admin_url( 'admin-post.php' ) ) : '';
}

foreach ( array( 'admin_post_tp_pdf', 'admin_post_nopriv_tp_pdf' ) as $hook ) {
	add_action( $hook, static function () {
		nocache_headers();
		header( 'Cache-Control: private, no-store, max-age=0, must-revalidate' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Robots-Tag: noindex, noarchive' );
		$kind = field( 'kind', $_GET );
		$file = book_file( absint( field( 'book', $_GET ) ), $kind );
		if ( ! $file || ! ( $stream = @fopen( $file, 'rb' ) ) ) {
			status_header( 404 );
			exit;
		}
		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: ' . ( 'preview' === $kind ? 'inline' : 'attachment' ) . '; filename="book-' . $kind . '.pdf"' );
		header( 'Content-Length: ' . fstat( $stream )['size'] );
		if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) fpassthru( $stream );
		fclose( $stream );
		exit;
	} );
}

add_action( 'post_edit_form_tag', static function ( $post ) {
	if ( 'tp_book' === $post->post_type ) echo ' enctype="multipart/form-data"';
} );

add_action( 'add_meta_boxes_tp_book', static function () {
	add_meta_box( 'tp-documents', 'Book access and documents', static function ( $post ) {
		if ( ! current_user_can( 'manage_options' ) ) return;
		wp_nonce_field( 'tp_documents_' . $post->ID, 'tp_documents_nonce' );
		if ( ! private_dir() ) echo '<p><strong>Private storage unavailable. Ask your host to check TP_PRIVATE_DIR outside the public root, ownership and permissions (0700).</strong></p>';
		echo '<p>Use the main title and editor for English. Use Featured image for the public cover and Order for sorting. Never upload private documents to Media.</p>';
		echo '<label>Access <select name="tp_access">';
		foreach ( BOOK_POLICIES as $key=>$label ) printf( '<option value="%s" %s>%s</option>', $key, selected( meta( $post->ID, 'access' ), $key, false ), $label );
		echo '</select></label><p>Supply a separate short preview. Student access requires verified enrollment. Leave files blank to keep existing documents.</p>';
		foreach ( array( 'preview'=>'Preview PDF', 'full'=>'Full PDF' ) as $kind=>$label ) {
			printf( '<p><label>%s (%s) <input type="file" name="tp_%s" accept=".pdf,application/pdf"></label></p>', $label, meta( $post->ID, "pdf_$kind" ) ? 'stored' : 'missing', $kind );
		}
	}, 'tp_book', 'normal', 'high' );
} );

function valid_book_upload( $file ) {
	$tmp = $file['tmp_name'] ?? '';
	if ( ! is_string( $tmp ) || ! is_string( $file['name'] ?? null ) || UPLOAD_ERR_OK !== $file['error'] || ! is_uploaded_file( $tmp ) || 'pdf' !== strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) )
		|| ! class_exists( 'finfo' ) || 'application/pdf' !== ( new \finfo( FILEINFO_MIME_TYPE ) )->file( $tmp ) ) return false;
	$size = filesize( $tmp );
	return $size > 50 && $size <= wp_max_upload_size()
		&& preg_match( '/^%PDF-[12]\.\d/', file_get_contents( $tmp, false, null, 0, 8 ) )
		&& preg_match( '/startxref\s+\d+\s+%%EOF\s*$/D', file_get_contents( $tmp, false, null, max( 0, $size - 1024 ) ) );
}

add_action( 'save_post_tp_book', static function ( $id ) {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id )
		|| ! wp_verify_nonce( field( 'tp_documents_nonce' ), 'tp_documents_' . $id ) ) return;
	$policy = field( 'tp_access' );
	$dir = private_dir();
	$pending = array();
	$error = $dir ? '' : 'storage';
	foreach ( array( 'preview','full' ) as $kind ) {
		$file = $_FILES[ "tp_$kind" ] ?? null;
		if ( ! $file || UPLOAD_ERR_NO_FILE === $file['error'] ) continue;
		if ( ! valid_book_upload( $file ) ) {
			$error = 'upload';
			break;
		}
		$name = bin2hex( random_bytes( 32 ) ) . '.pdf';
		if ( ! $dir || ! @move_uploaded_file( $file['tmp_name'], "$dir/$name" ) || ! @chmod( "$dir/$name", 0600 ) ) {
			$error = 'storage';
			break;
		}
		$pending[ $kind ] = $name;
	}
	// Two independently selected files must also be distinct documents.
	$digests = array();
	foreach ( array( 'preview', 'full' ) as $kind ) {
		$name = $pending[ $kind ] ?? meta( $id, "pdf_$kind" );
		if ( $dir && $name && is_string( $name ) && preg_match( '/^[a-f0-9]{64}\.pdf$/D', $name ) && @realpath( "$dir/$name" ) === "$dir/$name" ) {
			$digests[ $kind ] = @hash_file( 'sha256', "$dir/$name" );
		}
	}
	if ( isset( $digests['preview'], $digests['full'] ) && $digests['preview'] === $digests['full'] ) $error = 'duplicate';
	// Close access before replacing a previously public document.
	if ( $pending && ! $error ) {
		update_post_meta( $id, '_tp_access', 'blocked' );
		if ( 'blocked' !== meta( $id, 'access' ) ) $error = 'storage';
	}
	if ( $error ) {
		update_post_meta( $id, '_tp_access', 'enrolled' );
		add_filter( 'redirect_post_location', static fn( $url ) => add_query_arg( 'tp_pdf_error', $error, $url ) );
		return;
	}
	foreach ( $pending as $kind=>$value ) {
		if ( ! update_post_meta( $id, "_tp_pdf_$kind", $value ) ) {
			add_filter( 'redirect_post_location', static fn( $url ) => add_query_arg( 'tp_pdf_error', 'storage', $url ) );
			return;
		}
	}
	update_post_meta( $id, '_tp_access', isset( BOOK_POLICIES[ $policy ] ) ? $policy : 'enrolled' );
} );

add_action( 'admin_notices', static function () {
	if ( current_user_can( 'manage_options' ) && isset( $_GET['tp_pdf_error'] ) ) {
		echo '<div class="notice notice-error"><p>Check both documents before granting access again. ';
		echo match ( field( 'tp_pdf_error', $_GET ) ) {
			'duplicate' => 'Upload a separate preview, different from the complete PDF.',
			'upload' => 'Choose an intact PDF within the upload limit and check PHP fileinfo.',
			default => 'Check private directory permissions, database and disk space.',
		};
		echo '</p></div>';
	}
} );
