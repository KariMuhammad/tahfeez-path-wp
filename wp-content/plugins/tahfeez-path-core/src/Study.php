<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
	if ( ! wp_next_scheduled( 'tp_qf_refresh' ) ) wp_schedule_event( time() + 300, 'hourly', 'tp_qf_refresh' );
} );
register_deactivation_hook( FILE, static fn() => wp_clear_scheduled_hook( 'tp_qf_refresh' ) );

add_action( 'tp_qf_refresh', static function () {
	if ( qf_ready() && (int) get_option( 'tp_qf_due' ) <= time() ) refresh_core();
} );

function refresh_core() {
	global $wpdb;
	if ( ! qf_ready() ) return;
	$lock = 'tp_qf_' . md5( DB_NAME . $wpdb->prefix );
	if ( ! $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s,0)', $lock ) ) ) return 'busy';
	$status = 'Update interrupted or running. Check again in one hour.';
	try {
		update_option( 'tp_qf_due', time() + 300 );
		update_option( 'tp_qf_status', $status );
		wp_raise_memory_limit( 'admin' );
		update_option( 'tp_qf_outage', 0 );
		$old = get_option( 'tp_qf_copy', array() );
		$copy = sync_core( array( new Foundation(), 'fetch' ), $old );
		// One non-autoloaded row publishes the text and checkpoint together.
		if ( $copy !== $old && ! update_option( 'tp_qf_copy', $copy, false ) ) {
			$status = 'Could not save the update. Check database capacity.';
		} elseif ( ! $copy ) {
			$status = 'Resource unavailable. Check production Content access.';
		} else {
			update_option( 'tp_qf_due', time() + 5 * DAY_IN_SECONDS );
			$status = 'Up to date.';
		}
	} catch ( \Throwable $error ) {
		if ( $error instanceof \RuntimeException && ! $error instanceof \UnexpectedValueException
			&& ( 0 === $error->getCode() || $error->getCode() >= 500 ) ) {
			update_option( 'tp_qf_outage', 1 );
		}
		$status = match ( $error->getCode() ) {
			401, 403 => 'Check production credentials and Content Sync permission.',
			429 => 'Rate limit reached. Automatic retry scheduled.',
			default => 'Download or validation failed. Automatic retry scheduled.',
		};
		if ( $error instanceof \UnexpectedValueException ) {
			$status = 'Source validation failed. No new text was activated. Check the Content Sync format before retrying.';
		}
	} finally {
		update_option( 'tp_qf_status', $status );
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}
	return 'Up to date.' === $status ? 'success' : 'error';
}

add_action( 'admin_post_tp_qf_sync', static function () {
	if ( ! current_user_can( 'manage_options' ) || ! qf_ready() ) wp_die( 'Unavailable', '', 403 );
	check_admin_referer( 'tp_qf_sync' );
	$result = refresh_core();
	wp_safe_redirect( add_query_arg( 'sync_result', $result, admin_url( 'admin.php?page=tp-mushaf' ) ) );
	exit;
} );

add_action( 'admin_menu', static function () {
	add_submenu_page( 'tp-academy', 'Digital Mushaf', 'Digital Mushaf', 'manage_options', 'tp-mushaf', static function () {
		$copy = get_option( 'tp_qf_copy', array() );
		echo '<div class="wrap"><h1>Digital Mushaf</h1>';
		$result = field( 'sync_result', $_GET );
		if ( 'busy' === $result ) {
			echo '<div class="notice notice-warning"><p>Sync lock unavailable. A sync may already be running.</p></div>';
		} elseif ( 'error' === $result ) {
			echo '<div class="notice notice-error"><p>Synchronization failed. See the status below.</p></div>';
		} elseif ( 'success' === $result && verified_copy( $copy ) ) {
			echo '<div class="notice notice-success"><p>Synchronization complete. 114 Surahs and 6,236 verses available.</p></div>';
		}
		if ( ! qf_ready() ) {
			echo sample_mode() && mushaf_data() ? '<p>Development sample only · Tanzil Project · Al-Fatihah (7 verses).</p>' : '<p>Reader unavailable.</p>';
			echo '<p>Ask your host to configure TP_QF_CLIENT_ID and TP_QF_CLIENT_SECRET in wp-config.php. Use production Backend credentials with content.sync.read. Prelive cannot supply Quran Core.</p>';
		} else {
			echo '<p>Quran Foundation · production · quran_core:1</p><p>' . esc_html( get_option( 'tp_qf_status', 'Initial sync required.' ) ) . '</p>';
			if ( verified_copy( $copy ) ) {
				printf( '<p>Snapshot %d · checkpoint %d · last successful sync %s UTC</p>', $copy['version'], $copy['until'], esc_html( gmdate( 'Y-m-d H:i', $copy['time'] ) ) );
				if ( $copy['time'] < time() - 6 * DAY_IN_SECONDS ) echo '<p>Refresh overdue. Check WP-Cron and run a sync now.</p>';
			} else echo '<p>No verified copy available.</p>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tp_qf_sync">';
			wp_nonce_field( 'tp_qf_sync' );
			submit_button( 'Synchronize now' );
			echo '</form>';
		}
		echo '<p>Hourly WP-Cron check · refresh every five days. Configure hosting cron for low traffic sites.</p></div>';
	} );
} );

add_filter( 'wp_nav_menu_items', static function ( $html, $args ) {
	if ( $args->theme_location === ( arabic() ? 'tracks_ar' : 'tracks' ) ) {
		foreach ( array( 'library', 'mushaf' ) as $key ) {
			$id = get_option( 'tp_pages' )[ arabic() ? 'ar' : 'en' ][ $key ] ?? 0;
			if ( $id && 'publish' === get_post_status( $id ) && ! str_contains( $html, page_url( $key ) ) ) {
				$html .= '<li class="menu-item"><a href="' . esc_url( page_url( $key ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
			}
		}
	}
	return $html;
}, 10, 2 );

add_filter( 'tp_language_link', static function ( $link ) {
	$keys = match ( page_key() ) {
		'mushaf'=>array( 'surah' ),
		'library'=>array( 'tp_category', 'tp_level' ),
		default=>array(),
	};
	foreach ( $keys as $key ) {
		$value = field( $key, $_GET );
		if ( ctype_digit( $value ) ) $link = add_query_arg( $key, (int) $value, $link );
	}
	return $link;
}, 20 );

add_shortcode( 'tahfeez_mushaf', static fn() => section_html( 'mushaf', array() ) );

function study_section( $args ) {
	$slug = $args['slug'];
	$attrs = $args['attrs'];
	$args['url'] = page_url( str_starts_with( $slug, 'mushaf' ) ? 'mushaf' : 'library' );
	if ( 'mushaf' === $slug ) {
		$data = mushaf_data();
		$args['sample'] = sample_mode();
		$args['names'] = array_map( static fn( $row ) => $row['name'], $data );
		$n = absint( field( 'surah', $_GET ) ?: 1 );
		$args['number'] = $n;
		$args['chapter'] = $data[ $n ] ?? null;
		$args['opening'] = ! empty( $data[ $n ]['pre'] ) ? $data[1]['verses'][1] : '';
	} elseif ( in_array( $slug, array( 'library','books','collection' ), true ) ) {
		if ( is_user_logged_in() && ! headers_sent() ) nocache_headers();
		$attrs['interactive'] = 'library' === $slug;
		$args['catalog'] = book_catalog( $attrs );
	}
	ob_start();
	get_template_part( 'template-parts/study', null, $args );
	return ob_get_clean();
}
