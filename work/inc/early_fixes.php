<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Early_Fixes {

	// Apply fix for paging for our CPT and Taxonomies
	private function kp_kb_early_apply_fixes( ) {

		// hook into our posts query
		add_filter( 'pre_get_posts', function( $qry ) {
			
			// get our widget global
			global $is_widget;

			// get the number per page
			$_num_per_page = ( get_option( 'kp_kb_option_name' )['kp_kb_articles_pp'] ) ?? 5;

			// if we're on any of these pages, set the number per page
			if( ( is_tax( 'kp_kb_categories' ) || is_tax( 'kp_kb_tags' ) ) && ( ! is_admin( ) && ! $is_widget ) ) {
				
				$qry -> set( 'posts_per_page', $_num_per_page );
			}
		} );
	}
	
}









