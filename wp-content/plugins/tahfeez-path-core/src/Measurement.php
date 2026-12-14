<?php
namespace TahfeezPath\Core;
defined( 'ABSPATH' ) || exit;

// A future consent provider must check the applicant's current decision, including
// for staff actions. The internal lookup key never enters the event payload.
function measure_trial( $event, $id ) {
	if ( true === apply_filters( 'tp_measurement_consent', false, $event, $id ) ) {
		do_action( 'tp_measurement', $event );
	}
}

add_action( 'wp_enqueue_scripts', static function () {
	if ( is_singular( array( 'page','tp_program','tp_teacher' ) ) && has_filter( 'tp_measurement_consent' ) ) {
		wp_enqueue_script( 'tp-measurement', plugins_url( 'assets/measurement.js', FILE ), array(), VERSION, true );
	}
} );
