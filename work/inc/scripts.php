<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Scripts {

	// add in our scripts
	private function kp_kb_add_scripts ( ) {

		// hook into the script enqueuer
		add_action( 'wp_enqueue_scripts', function( ) {

			// if it's not already enqueued
			if ( ! wp_style_is( 'bootstrap', 'enqueued' ) ) {

				// enqueue it
				wp_enqueue_script( 'bootstrap', '//stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js', null, null, true );
			}

		}, PHP_INT_MAX );
		
	}

}
