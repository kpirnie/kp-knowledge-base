<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOKB_Scripts {

	private function gyokb_add_scripts ( ) {
		add_action( 'wp_enqueue_scripts', function( ) {
			if ( ! wp_style_is( 'bootstrap', 'enqueued' ) ) {
				wp_enqueue_script( 'bootstrap', '//stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js', null, null, true );
			}
		}, 9999 );
		
	}

}
