<?php
/**
 * Local Docker mount only. Route wp_mail to the development catcher.
 */
defined( 'ABSPATH' ) || exit;
add_filter( 'wp_mail_from', static fn() => 'academy@example.test' );
add_action(
	'phpmailer_init',
	static function ( $mailer ) {
		$mailer->isSMTP();
		$mailer->Host        = 'mail';
		$mailer->Port        = 1025;
		$mailer->SMTPAuth    = false;
		$mailer->SMTPAutoTLS = false;
	},
	PHP_INT_MAX
);
