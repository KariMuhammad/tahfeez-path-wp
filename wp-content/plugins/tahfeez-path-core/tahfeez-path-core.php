<?php
/**
 * Plugin Name: Tahfeez Path Core
 * Description: Academy catalog, bilingual pages, admissions and trial management.
 * Version: 0.3.0
 * Requires PHP: 8.1
 * Text Domain: tahfeez-path-core
 */
namespace TahfeezPath\Core;

defined( 'ABSPATH' ) || exit;
const FILE = __FILE__;
const VERSION = '0.3.0';

foreach ( array( 'Settings', 'Plans', 'Content', 'Pages', 'Trials', 'Admissions', 'Seeder', 'Blocks', 'Measurement', 'Quran', 'Study', 'Books', 'Documents' ) as $module ) {
	require_once __DIR__ . '/src/' . $module . '.php';
}

register_activation_hook( FILE, __NAMESPACE__ . '\\activate' );
register_deactivation_hook( FILE, static function () {
	delete_option( 'rewrite_rules' );
} );
function activate() {
	migrate();
	register_content();
	routes();
	flush_rewrite_rules( false );
}

add_action( 'plugins_loaded', __NAMESPACE__ . '\\migrate' );
function migrate() {
	global $wpdb;
	if ( version_compare( get_option( 'tp_schema_version', '0' ), VERSION, '>=' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table = $wpdb->prefix . 'tp_trials';
	dbDelta(
		"CREATE TABLE $table (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			request_key char(64) NOT NULL,
			name varchar(150) NOT NULL,
			email varchar(190) NOT NULL,
			phone varchar(32) NOT NULL DEFAULT '',
			timezone varchar(80) NOT NULL,
			track varchar(190) NOT NULL,
			program_id bigint(20) unsigned NOT NULL DEFAULT 0,
			minutes smallint unsigned NOT NULL,
			preference varchar(10) NOT NULL,
			language char(2) NOT NULL,
			preferred_utc datetime DEFAULT NULL,
			appointment_utc datetime DEFAULT NULL,
			created_utc datetime NOT NULL,
			status varchar(16) NOT NULL DEFAULT 'pending',
			applicant_mail varchar(12) NOT NULL DEFAULT 'pending',
			admin_mail varchar(12) NOT NULL DEFAULT 'pending',
			confirmation_mail varchar(12) NOT NULL DEFAULT 'none',
			PRIMARY KEY  (id),
			UNIQUE KEY request_key (request_key),
			KEY queue (status,created_utc)
		) " . $wpdb->get_charset_collate() . ';'
	);
	if ( ! $wpdb->last_error && $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) === $table ) {
		update_option( 'tp_schema_version', VERSION );
	}
}
