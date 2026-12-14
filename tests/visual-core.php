<?php
use TahfeezPath\Core as TP;
if ( ! defined( 'WP_CLI' ) || 'http://localhost:8080' !== home_url() || ! file_exists( WPMU_PLUGIN_DIR . '/local-mail.php' ) ) throw new Exception( 'Local only' );
function expect_visual( $ok, $what ) {
	if ( ! $ok ) throw new Exception( $what );
}
global $wpdb;
wp_set_current_user( get_user_by( 'login', 'tpadmin' )->ID );
$tag = 'tp-layout-' . wp_generate_password( 9, false );
$create = static fn( $type,$content ) => wp_insert_post( array( 'post_title'=>$tag, 'post_type'=>$type, 'post_status'=>'publish', 'post_content'=>$content ) );
$shared = $create( 'wp_block','<!-- wp:tp/booking {"title":"Shared"} /-->' );
$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'tp/admissions' )['content'];
$program = $create( 'tp_program','Local program' );
$teacher = $create( 'tp_teacher','Local teacher' );
$content = $pattern . '<!-- wp:block {"ref":' . $shared . '} /--><!-- wp:tp/programs {"ids":[' . $program . ']} /--><!-- wp:tp/teachers {"ids":[' . $teacher . ']} /-->';
$first = $create( 'page',$content );
$second = $create( 'page',$content );
$render = static fn( $id ) => do_blocks( get_post_field( 'post_content', $id ) );
foreach ( array( $first,$second ) as $id ) {
	expect_visual( str_contains( $render( $id ), 'Shared' ) && str_contains( $render( $id ),$tag ), 'Missing pattern or profile' );
}
wp_update_post( array( 'ID'=>$shared, 'post_content'=>'<!-- wp:tp/booking {"title":"Updated"} /-->' ) );
wp_update_post( array( 'ID'=>$first, 'post_content'=>str_replace( 'wp:tp/pricing /', 'wp:tp/pricing {"title":"Only here"} /', $content ) ) );
foreach ( array( $program,$teacher ) as $record ) {
	wp_update_post( array( 'ID'=>$record, 'post_title'=>'Changed ' . $record ) );
}
foreach ( array( $first,$second ) as $id ) {
	$html = $render( $id );
	expect_visual( str_contains( $html,'Updated' ) && substr_count( $html,'Changed ' ) >= 2 && str_contains( $html,'Only here' ) === ( $id === $first ), 'Sync' );
}
foreach ( array( $program,$teacher ) as $record ) wp_update_post( array( 'ID'=>$record,'post_status'=>'draft' ) );
foreach ( array( $first,$second ) as $id ) expect_visual( ! str_contains( $render( $id ),'Changed ' ), 'Unpublished profile' );
update_post_meta( $second,'_tp_noindex','1' );
add_filter( 'wp_sitemaps_enabled','__return_true' );
$server = wp_sitemaps_get_server();
$server->register_sitemaps();
$urls = array_column( $server->registry->get_provider( 'posts' )->get_url_list( 1,'page' ),'loc' );
expect_visual( in_array( get_permalink( $first ),$urls,true ) && ! in_array( get_permalink( $second ),$urls,true ), 'Index control' );
foreach ( array( $first,$second,$shared ) as $id ) wp_update_post( array( 'ID'=>$id,'post_status'=>'draft' ) );
add_filter( 'theme_mod_tp_color_gold-300',static fn()=>'#dcba70' );
wp_clean_theme_json_cache();
expect_visual( str_contains( wp_json_encode( wp_get_global_settings( array( 'color','palette' ) ) ), '#dcba70' ), 'Palette' );
echo "Patterns, records, sitemap and palette passed.\n";

// Use a session-only table and stop redirects before exit.
$real = TP\trials_table();
$wpdb->prefix .= 'visual_';
$table = TP\trials_table();
expect_visual( false !== $wpdb->query( "CREATE TEMPORARY TABLE $table LIKE $real" ), 'Temp table' );
add_filter( 'pre_wp_mail','__return_true' );
add_filter( 'wp_redirect',static function(){ throw new LogicException( 'redirect' ); } , PHP_INT_MIN );
$events = array();
add_action( 'tp_measurement',static function( ...$args ) use ( &$events ){ $events[] = $args; },10,9 );
TP\measure_trial( 'trial_saved',1 );
expect_visual( ! $events,'Consent' );
add_filter( 'tp_measurement_consent','__return_true' );
$_SERVER['REMOTE_ADDR'] = '192.0.2.215';
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = array( 'name'=>'Local','track'=>'Beginner','minutes'=>'30','timezone'=>'UTC','email'=>$tag.'@example.test','preference'=>'any','privacy'=>'1','tp_request_token'=>wp_generate_uuid4() );
foreach ( array( '',wp_create_nonce( 'tp_trial_submit' ),wp_create_nonce( 'tp_trial_submit' ) ) as $nonce ) {
	$_POST['tp_trial_nonce'] = $nonce;
	try { TP\handle_trial_submission(); } catch ( LogicException $e ) {}
}
expect_visual( $events === array( array( 'trial_saved' ) ),'Unique saved event' );
$wpdb->update( $table,array( 'status'=>'completed' ),array( 'id'=>1 ) );
$_POST = array( 'trial_id'=>'1','next_status'=>'converted','_wpnonce'=>wp_create_nonce( 'tp_trial_admin_update_1' ) );
$_REQUEST['_wpnonce'] = $_POST['_wpnonce'];
expect_visual( wp_verify_nonce( $_REQUEST['_wpnonce'], 'tp_trial_admin_update_1' ), 'Nonce' );
try { TP\handle_admin_trial_update(); } catch ( LogicException $e ) {}
expect_visual( $events === array( array( 'trial_saved' ),array( 'converted' ) ),'Staff conversion' );
echo "Consent, invalid, saved, duplicate, converted passed.\n";
