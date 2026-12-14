<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

function field( $key, $from = null ) {
	$from ??= $_POST;
	return isset( $from[ $key ] ) && is_string( $from[ $key ] ) ? trim( wp_unslash( $from[ $key ] ) ) : '';
}

function defaults() {
	return array(
		'email'        => 'tahfeezpath@gmail.com',
		'whatsapp'     => '+20 10 20917670',
		'inbox'        => get_option( 'admin_email' ),
		'trial_title'  => 'Free 30-minute placement session',
		'trial_ar'     => 'جلسة تحديد مستوى مجانية لمدة ٣٠ دقيقة',
		'guarantee'    => 'Reschedule free with at least 24 hours’ notice. If you’re not satisfied in your first week, request a 100% refund.',
		'guarantee_ar' => 'يمكنك تغيير الموعد مجانًا بإشعار مسبق لا يقل عن ٢٤ ساعة. إذا لم تكن راضيًا خلال الأسبوع الأول، يمكنك طلب استرداد ١٠٠٪ من المبلغ.',
		'prices'       => 'Contact us for a personal quote',
		'prices_ar'    => 'تواصل معنا لمعرفة التكلفة',
	);
}

function setting( $key ) {
	return wp_parse_args( get_option( 'tp_academy', array() ), defaults() )[ $key ] ?? '';
}

function contact( $message = '' ) {
	$url = 'https://wa.me/' . preg_replace( '/\D/', '', setting( 'whatsapp' ) );
	return $message ? $url . '?text=' . rawurlencode( $message ) : $url;
}

add_filter( 'tp_trial_contact_url', static fn() => contact( tr( 'I would like to book a free placement session.', 'أرغب في حجز جلسة تحديد مستوى مجانية.' ) ) );
add_filter( 'tp_contact_email', static fn() => setting( 'email' ) );
add_filter( 'tp_contact_phone', static fn() => setting( 'whatsapp' ) );

add_action( 'admin_menu', static function () {
	add_menu_page( 'Tahfeez Path', 'Tahfeez Path', 'manage_options', 'tp-academy', __NAMESPACE__ . '\\settings_page', 'dashicons-welcome-learn-more', 25 );
	add_submenu_page( 'tp-academy', 'Academy settings', 'Settings', 'manage_options', 'tp-academy', __NAMESPACE__ . '\\settings_page' );
	add_submenu_page( 'tp-academy', 'Trial requests', 'Trial requests', 'manage_options', 'tp-trials', __NAMESPACE__ . '\\queue_page' );
	add_submenu_page( 'tp-academy', 'Setup and examples', 'Setup and examples', 'manage_options', 'tp-demo', __NAMESPACE__ . '\\demo_page' );
}, 8 );

add_action( 'admin_init', static function () {
	register_setting( 'tp_settings', 'tp_academy', array( 'sanitize_callback' => __NAMESPACE__ . '\\sanitize_settings' ) );
} );

function sanitize_settings( $values ) {
	$safe = array();
	foreach ( defaults() as $key => $default ) {
		$v = sanitize_text_field( $values[ $key ] ?? '' );
		if ( ! $v || ( in_array( $key, array( 'email', 'inbox' ), true ) && ! is_email( $v ) )
			|| ( 'whatsapp' === $key && ( ! preg_match( '/^\+?[0-9 ()-]+$/', $v ) || ! preg_match( '/^[1-9]\d{6,14}$/', preg_replace( '/\D/', '', $v ) ) ) ) ) {
			add_settings_error( 'tp_academy', $key, 'Check the value for ' . $key . '. The previous value was kept.' );
			$v = setting( $key );
		}
		$safe[ $key ] = $v;
	}
	return $safe;
}

function settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$labels = array( 'Public email', 'WhatsApp with country code', 'Trial notification inbox', 'Trial heading', 'Trial heading (Arabic)', 'Guarantee', 'Guarantee (Arabic)', 'Price or quote information', 'Price or quote information (Arabic)' );
	?>
	<div class="wrap"><h1>Tahfeez Path</h1>
	<?php settings_errors(); ?>
	<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=tp-demo' ) ); ?>">Set up pages and menus</a>
	<a class="button" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=tp_home' ) ); ?>">Customize the homepage</a></p>
	<p><a href="<?php echo esc_url( admin_url( 'admin.php?page=tp-trials' ) ); ?>">Review trial requests</a> ·
	<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Edit pages</a> ·
	<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>">Manage navigation</a></p>
	<p>Use the same 24-hour rescheduling and 100% first-week refund terms in both languages. Prices are informational. Billing is handled off-site.</p>
	<form method="post" action="options.php">
	<?php settings_fields( 'tp_settings' ); ?>
	<table class="form-table"><tbody>
	<?php foreach ( array_keys( defaults() ) as $i => $key ) : ?>
	<tr><th><label for="tp-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $labels[ $i ] ); ?></label></th>
	<td><input dir="auto" required class="large-text" id="tp-<?php echo esc_attr( $key ); ?>" name="tp_academy[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( setting( $key ) ); ?>"></td></tr>
	<?php endforeach; ?>
	</tbody></table><?php submit_button(); ?></form></div>
	<?php
}
