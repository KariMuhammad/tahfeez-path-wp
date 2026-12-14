<?php
// Run through wp-cli eval-file on the isolated Docker site with demo data.
use TahfeezPath\Core as TP;

if ( ! defined( 'WP_CLI' ) || 'http://localhost:8080' !== home_url() || ! file_exists( WPMU_PLUGIN_DIR . '/local-mail.php' ) ) {
	throw new RuntimeException( 'Local WordPress test stack required.' );
}
$check = static function ( $ok, $message ) {
	if ( ! $ok ) {
		throw new RuntimeException( $message );
	}
};
global $wpdb;
$table = TP\trials_table();
$pages = get_option( 'tp_pages' );
$check( TP\VERSION === get_option( 'tp_schema_version' ), 'Schema missing' );
$check( count( $pages['en'] ) === 11 && count( $pages['ar'] ) === 11, 'Page assignments' );
$check( 6 <= count( TP\records( 'tp_teacher' ) ), 'Teachers' );
$check( 6 <= count( TP\records( 'tp_book' ) ), 'Books' );
$check( 2 === count( array_unique( array_map( static fn( $post ) => TP\meta( $post->ID, 'gender' ), TP\records( 'tp_teacher' ) ) ) ), 'Gender variation' );
$check( 'dst_gap' === TP\trial_parse_local_datetime_to_utc( '2030-03-10T02:30', 'America/New_York', false, false )['code'], 'DST missing hour' );
$check( 'dst_overlap' === TP\trial_parse_local_datetime_to_utc( '2030-11-03T01:30', 'America/New_York', false, false )['code'], 'DST repeated hour' );
$check( ! TP\trial_validate_timezone( 'Not/AZone' ), 'Bad zone' );
$check( ! TP\trial_can_transition( 'pending', 'converted' ), 'Premature conversion' );
$_SERVER['REMOTE_ADDR'] = '192.0.2.190';
$rate_key = 'tp_trial_rl_' . substr( hash_hmac( 'sha256', TP\trial_client_ip(), wp_salt( 'nonce' ) ), 0, 32 );
delete_transient( $rate_key );
add_filter( 'tp_trial_throttle_limit', static fn() => 2 );
$check( TP\trial_check_and_bump_throttle() && TP\trial_check_and_bump_throttle() && ! TP\trial_check_and_bump_throttle(), 'Rate limit' );
delete_transient( $rate_key );
echo "Schema, seed data, DST, rate limit and transitions passed.\n";

$fixture = wp_generate_uuid4();
$ids = array();
add_filter( 'pre_wp_mail', '__return_false' );
wp_set_current_user( get_user_by( 'login', 'tpadmin' )->ID );
try {
	$id = wp_insert_post( array( 'post_type' => 'tp_program', 'post_title' => 'Test ' . $fixture, 'post_status' => 'publish' ) );
	$ids[] = $id;
	$_POST = array(
		'tp_details_nonce' => wp_create_nonce( 'tp_details_' . $id ),
		'tp_minutes' => array( '45', '90' ), 'tp_ar_title' => 'تجربة',
		'tp_objectives' => "Read\nReview",
	);
	wp_update_post( array( 'ID' => $id, 'post_content' => 'Example text.' ) );
	$check( TP\durations( $id ) === array( 45 ) && TP\trial_resolve_track( (string) $id )['durations'] === array( 45 ), 'Program data' );
	$check( 'تجربة' === TP\meta( $id, 'ar_title' ) && 2 === count( TP\profile( get_post( $id ) )['objectives'] ), 'Translations and objectives' );
	$_POST = array();
	$private = wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'Profile ' . $fixture, 'post_status' => 'publish', 'meta_input' => array( '_tp_page' => 'student-dashboard' ) ) );
	$ids[] = $private;
	$server = wp_sitemaps_get_server();
	add_filter( 'wp_sitemaps_enabled', '__return_true' );
	$server->register_sitemaps();
	$posts = $server->registry->get_provider( 'posts' );
	$ar = $server->registry->get_provider( 'tpar' );
	$en_urls = array_column( $posts->get_url_list( 1, 'tp_program' ), 'loc' );
	$ar_urls = array_column( $ar->get_url_list( 1, 'tp_program' ), 'loc' );
	$page_urls = array_column( $posts->get_url_list( 1, 'page' ), 'loc' );
	$check( in_array( get_permalink( $id ), $en_urls, true ) && in_array( TP\local_url( get_post( $id ), true ), $ar_urls, true ), 'Catalog sitemaps' );
	$check( ! in_array( get_permalink( $private ), $page_urls, true ) && in_array( TP\page_url( 'teachers', true ), $page_urls, true ), 'Public and private pages' );
	foreach ( TP\records( 'tp_program' ) as $program ) {
		if ( TP\meta( $program->ID, 'demo' ) ) {
			$check( ! in_array( get_permalink( $program ), $en_urls, true ), 'Demo in sitemap' );
		}
	}
	$sample = TP\seed_record( $fixture, array( 'post_type' => 'tp_faq', 'post_title' => 'Test example' ), array( 'demo' => 1 ) );
	$ids[] = $sample;
	wp_update_post( array( 'ID' => $sample, 'post_title' => 'Editorial revision' ) );
	$check( $sample === TP\seed_record( $fixture, array( 'post_title' => 'Original' ), array() ) && 'Editorial revision' === get_the_title( $sample ), 'Seeder overwrote changes' );
	echo "Program editing, translation, demo preservation and sitemap checks passed.\n";
} finally {
	$_POST = array();
	foreach ( array_filter( $ids ) as $id ) {
		wp_delete_post( $id, true );
	}
	$index = get_option( 'tp_seed_records' );
	unset( $index[ $fixture ] );
	update_option( 'tp_seed_records', $index, false );
}

// Exercise upgrades without deactivating the working site or changing its schema.
$prefix = $wpdb->prefix;
$wpdb->prefix = $prefix . 'test_' . substr( md5( $fixture ), 0, 12 ) . '_';
$temporary = TP\trials_table();
$version = static fn() => '0.1.0';
$preserve = static fn( $next, $old ) => $old;
add_filter( 'pre_option_tp_schema_version', $version );
add_filter( 'pre_update_option_tp_schema_version', $preserve, 10, 2 );
try {
	$wpdb->query( "CREATE TEMPORARY TABLE $temporary (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, request_key char(64) NOT NULL, name varchar(150) NOT NULL, PRIMARY KEY (id))" );
	$wpdb->insert( $temporary, array( 'name' => 'Migration fixture', 'request_key' => $fixture ) );
	TP\migrate();
	TP\migrate();
	$check( 'Migration fixture' === $wpdb->get_var( $wpdb->prepare( "SELECT name FROM $temporary WHERE request_key=%s", $fixture ) ), 'Migration lost data' );
	$check( 'pending' === $wpdb->get_var( "SELECT status FROM $temporary" ), 'Missing schema change' );
	echo "Repeated upgrade retained the test request.\n";
} finally {
	$wpdb->prefix = $prefix;
	remove_filter( 'pre_option_tp_schema_version', $version );
	remove_filter( 'pre_update_option_tp_schema_version', $preserve );
	$wpdb->query( "DROP TEMPORARY TABLE IF EXISTS $temporary" );
}
