<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOKB_Early_Fixes {

	// Apply fix for paging for our CPT and Taxonomies
	private function apply_fixes( ) {
		add_filter( 'pre_get_posts', function( $qry ) {
			global $is_widget;
			$_num_per_page = ( get_option( 'gyokb_option_name' )['gyokb_articles_pp'] ) ?? 5;
			if( ( is_tax( 'kb_categories' ) || is_tax( 'kb_tags' ) ) && ( ! is_admin() && ! $is_widget ) ) {
				$qry->set( 'posts_per_page', $_num_per_page );
			}
		} );
	}
	
}









