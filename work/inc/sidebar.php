<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

trait GYOKB_Sidebar {
	
	// create a KB specific sidebar
	private function gyokb_add_sidebar( ) {
		// check if the sidebar is allowed
		$_asb = ( get_option( 'gyokb_option_name' )['gyokb_create_sidebar'] && get_option( 'gyokb_option_name' )['gyokb_create_sidebar'] === 'true' ) ? true : false;
		if( $_asb ) {
			register_sidebar(
				array (
					'name' => __( 'Knowledge Base' ),
					'id' => 'gyo_kb_sidebar',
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