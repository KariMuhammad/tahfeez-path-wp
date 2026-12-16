<?php
use TahfeezPath\Core as TP;
if ( ! defined( 'WP_CLI' ) || home_url() !== 'http://localhost:8080' || ! TP\sample_mode() ) throw new Exception( 'Local keyless tests only' );
function verify_m3( $ok, $label ) {
	if ( ! $ok ) throw new Exception( $label );
}
verify_m3( TP\VERSION === get_option( 'tp_schema_version' ) && 'hourly' === wp_get_schedule( 'tp_qf_refresh' ), 'schema/cron' );
$sample = TP\mushaf_data();
verify_m3( 7 === count( $sample[1]['verses'] ) && ! TP\qf_ready(), 'sample' );
verify_m3( do_shortcode( '[tahfeez_mushaf]' ) === do_blocks( '<!-- wp:tp/mushaf /-->' ), 'shared rendering' );
verify_m3( str_contains( do_shortcode( '[tahfeez_mushaf]' ), 'Tanzil' ), 'attribution' );
foreach ( array( 'library','collection','books','library-link','mushaf','mushaf-link' ) as $slug ) {
	verify_m3( str_contains( do_blocks( "<!-- wp:tp/$slug /-->" ), "tp-study-$slug" ), $slug );
}
$library = get_option( 'tp_pages' )['en']['library'];
query_posts( array( 'page_id'=>$library ) );
$default = locate_template( 'page.php' );
verify_m3( str_ends_with( apply_filters( 'template_include', $default ), 'page-templates/study.php' ), 'default library layout' );
$override = static fn( $value, $id, $key ) => $library == $id && '_wp_page_template' === $key ? 'page-templates/faq.php' : $value;
add_filter( 'get_post_metadata', $override, 10, 3 );
$faq = locate_template( 'page-templates/faq.php' );
verify_m3( $faq && apply_filters( 'template_include', $faq ) === $faq, 'explicit template' );
remove_filter( 'get_post_metadata', $override, 10 );
wp_reset_query();
// Deliberately non-scriptural sentinel strings. No live HTTP, no writes to the active dataset.
$rows = array();
$id = 0;
foreach ( TP\AYAT as $i => $count ) {
	$n = $i + 1;
	$rows[] = array( 'record_type'=>'chapter','chapter_number'=>$n,'id'=>$n,'name_arabic'=>"TEST $n",'verses_count'=>$count,'bismillah_pre'=>! in_array( $n, array( 1,9 ), true ) );
	for ( $v = 1; $v <= $count; $v++ ) {
		$rows[] = array( 'record_type'=>'verse','id'=>++$id,'chapter_id'=>$n,'verse_number'=>$v,'verse_key'=>"$n:$v",'text_uthmani'=>"TEST $id اِختبار" );
	}
}
verify_m3( 6236 === $id, 'structure' );
$resource = array( 'resource_group'=>'quran_core','resource_id'=>1 );
$snapshot = $resource + array( 'schema_version'=>1,'sync_sequence'=>42,'records'=>$rows );
$resource['sequence'] = 42;
$event = $resource + array( 'type'=>'RESOURCE_CREATE','snapshot_url'=>'/api/v4/resources/snapshots/quran_core/1' );
$page = array( 'sync'=>array( 'sync_until_sequence'=>50,'has_more'=>false,'mutations'=>array( $event ),'next_sync_token'=>'test-1' ) );
$fetch = static function ( $path ) use ( &$snapshot, &$page ) {
	return json_encode( str_contains( $path, 'snapshots' ) ? $snapshot : $page, JSON_THROW_ON_ERROR );
};
$copy = TP\sync_core( $fetch, array() );
verify_m3( 114 === count( TP\verified_copy( $copy ) ) && 'test-1' === $copy['token'], 'bootstrap' );
verify_m3( $copy['data'][114]['verses'][6] === end( $rows )['text_uthmani'], 'byte preservation' );
$bad = $copy;
$bad['data'][1]['verses'][1] .= ' ';
verify_m3( ! TP\verified_copy( $bad ), 'corruption' );
$page['sync']['mutations'] = array();
$page['sync']['next_sync_token'] = 'test-2';
$next = TP\sync_core( static function ( $path ) use ( $fetch ) {
	verify_m3( str_contains( $path, 'sync_token=test-1' ), 'resume' );
	return $fetch( $path );
}, $copy );
verify_m3( 'test-2' === $next['token'] && $copy['data'] === TP\verified_copy( $next ), 'no change' );
$page['sync']['mutations'] = array( $resource + array( 'type'=>'ROW_UPDATE' ) );
array_pop( $snapshot['records'] );
foreach ( array( $fetch, static fn() => throw new RuntimeException( '', 503 ), static fn()=>'{"sync":' ) as $fault ) {
	$active = $copy;
	try { $active = TP\sync_core( $fault, $active ); } catch ( Throwable $error ) {}
	verify_m3( $active === $copy, 'interruption' );
}
$snapshot['records'] = $rows;
$snapshot['sync_sequence']++;
verify_m3( TP\sync_core( $fetch, $copy )['version'] === 43, 'retry' );
$page['sync']['mutations'] = array( $resource + array( 'type'=>'RESOURCE_DELETE' ) );
verify_m3( ! TP\sync_core( $fetch, $copy ), 'withdrawal' );
echo "M3 sample, blocks, schema, cron, simulated 114 chapters, interruption and recovery passed\n";
// Token reset must preserve both the checkpoint floor and validated data on failure.
$page['sync']['mutations'] = array( $event );
$reset = static function ( $path ) use ( $fetch ) {
	if ( str_contains( $path, 'sync_token' ) ) throw new RuntimeException( '', 409 );
	return $fetch( $path );
};
$snapshot['sync_sequence'] = 40;
$refused = false;
try { TP\sync_core( $reset, $copy ); } catch ( UnexpectedValueException $error ) { $refused = true; }
verify_m3( $refused, 'rollback after expired token' );
$snapshot['sync_sequence'] = 44;
verify_m3( TP\sync_core( $reset, $copy )['version'] === 44, 'bootstrap recovery' );
$paginated = static function ( $path ) use ( $fetch, $resource ) {
	if ( ! str_contains( $path, 'sync_token' ) ) return $fetch( $path );
	return json_encode( array( 'sync'=>array( 'sync_until_sequence'=>50,'has_more'=>true,'mutations'=>array( $resource + array( 'type'=>'RESOURCE_DELETE' ) ),'next_page_url'=>'/api/v4/resources/sync?cursor=test' ) ) );
};
verify_m3( TP\sync_core( $paginated, $copy )['version'] === 44, 'delete and recreate across pages' );

// Force a local transport and isolate all options, including lock/status updates.
define( 'TP_QF_CLIENT_ID', 'fixture' );
define( 'TP_QF_CLIENT_SECRET', 'fixture' );
$state = array( 'copy'=>array(),'due'=>0,'status'=>'','outage'=>0 );
foreach ( array_keys( $state ) as $key ) {
	add_filter( "pre_option_tp_qf_$key", static function () use ( &$state, $key ) { return $state[ $key ]; } );
	add_filter( "pre_update_option_tp_qf_$key", static function ( $value, $old ) use ( &$state, $key ) {
		$state[ $key ] = $value;
		return $old;
	}, 10, 2 );
}
$requests = 0;
$outage = false;
add_filter( 'pre_http_request', static function ( $pre, $options, $url ) use ( &$requests, &$outage, $fetch ) {
	if ( ! in_array( wp_parse_url( $url, PHP_URL_HOST ), array( 'apis.quran.foundation','oauth2.quran.foundation' ), true ) ) return $pre;
	++$requests;
	if ( $outage ) return new WP_Error( 'fixture' );
	if ( 'https://oauth2.quran.foundation/oauth2/token' === $url ) {
		verify_m3( 'content.sync.read' === $options['body']['scope'], 'scope' );
		$body = json_encode( array( 'access_token'=>'fixture','expires_in'=>3600 ) );
	} else {
		verify_m3( str_starts_with( $url, 'https://apis.quran.foundation/content/api/v4/resources/' ) && 'fixture' === $options['headers']['x-auth-token'], 'request headers' );
		$body = $fetch( $url );
	}
	return array( 'response'=>array( 'code'=>200 ), 'body'=>$body, 'headers'=>array() );
}, 10, 3 );
global $wpdb;
$lock = 'tp_qf_' . md5( DB_NAME . $wpdb->prefix );
$other = new wpdb( DB_USER, DB_PASSWORD, DB_NAME, DB_HOST );
verify_m3( $other->get_var( $other->prepare( 'SELECT GET_LOCK(%s,0)', $lock ) ), 'fixture acquired lock' );
do_action( 'tp_qf_refresh' );
verify_m3( ! $requests, 'excluded overlap' );
$other->close();
do_action( 'tp_qf_refresh' );
verify_m3( 3 === $requests && 114 === count( TP\mushaf_data() ), 'scheduled bootstrap' );
do_action( 'tp_qf_refresh' );
verify_m3( 3 === $requests && $state['due'] <= time() + 6 * DAY_IN_SECONDS, 'skip fresh copy' );
foreach ( array( 1,2,9,114 ) as $n ) {
	$_GET['surah'] = (string) $n;
	$html = do_shortcode( '[tahfeez_mushaf]' );
	verify_m3( substr_count( $html, 'data-ayah=' ) === TP\AYAT[ $n - 1 ], 'fixture verse count' );
	verify_m3( str_contains( $html, 'study-opening' ) === ! in_array( $n, array( 1,9 ), true ), 'opening convention' );
	verify_m3( substr_count( $html, '?surah=' ) === ( 1 === $n || 114 === $n ? 1 : 2 ), 'links' );
}
$outage = true;
$working = $state['copy'];
TP\refresh_core();
verify_m3( $state['copy'] === $working && $state['due'] < time() + HOUR_IN_SECONDS, 'outage' );
$stale = $working;
$stale['time'] = time() - 8 * DAY_IN_SECONDS;
unset( $stale['hash'] );
$stale['hash'] = hash( 'sha256', serialize( $stale ) );
$state['copy'] = $stale;
verify_m3( 114 === count( TP\mushaf_data() ), 'retention while offline' );
$state['outage'] = 0;
verify_m3( ! TP\mushaf_data(), 'stale connected copy' );
$outage = false;
$state['due'] = 0;
$snapshot['sync_sequence']++;
do_action( 'tp_qf_refresh' );
verify_m3( 45 === $state['copy']['version'], 'cron retry' );
echo "Simulated OAuth, pagination, rollback guard, reader navigation and scheduled retry passed\n";
