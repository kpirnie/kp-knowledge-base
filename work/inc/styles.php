<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Styles {

	// add in our styles
	private function kp_kb_add_styles () {

		// we need the latest font-awesome for this plugin for the front end
        add_action( 'wp_enqueue_scripts', function( ) {

			// if fontawesome is not enqueued
		    if ( ! wp_style_is( 'fontawesome', 'enqueued' ) ) {

				// enqueue it
			    wp_register_style( 'fontawesome', '//stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css', array( ), null );
			    wp_enqueue_style( 'fontawesome' );
			}
			
		    // we also need the latest bootstrap version for this, only on the front-end tho
		    if ( ! wp_style_is( 'bootstrap', 'enqueued' ) && ! is_admin( ) && ! is_login_page( ) ) {

				// if we're not in admin
			    if ( ! is_admin( ) ) {

					// enqueue it
				    wp_register_style( 'bootstrap', '//stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css', array( ), null );
				    wp_enqueue_style( 'bootstrap' );
			    }
			}
			
		}, PHP_INT_MAX );
		
    }

}
