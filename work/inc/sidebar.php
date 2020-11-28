<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Sidebar {
	
	// create a KB specific sidebar
	private function kp_kb_add_sidebar( ) {

		// check if the sidebar is allowed
		$_asb = ( get_option( 'kp_kb_option_name' )['kp_kb_create_sidebar'] && get_option( 'kp_kb_option_name' )['kp_kb_create_sidebar'] === 'true' ) ? true : false;
		
		// we are allowing it
		if( $_asb ) {

			// create a new sidebar area
			register_sidebar(
				array (
					'name' => __( 'Knowledge Base' ),
					'id' => 'kp_kb_sidebar',
					'description' => __( 'Widgets in this sidebar will be shown on the knowledge base pages if allowed.' ),
					'before_widget' => '<div class="widget-content">',
					'after_widget' => "</div>",
					'before_title' => '<h2 class="widget-title">',
					'after_title' => '</h2>',
				)
			);
		}
	}
	
}