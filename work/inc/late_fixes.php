<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOKB_Late_Fixes {

	private function apply_fixes( ) {

		// fix the paging 404's on category/tag pages
		//add_action( 'pre_get_posts', function( $qry ) {
		//	$_num_per_page = ( get_option( 'gyokb_option_name' )['gyokb_articles_pp'] ) ?? 5;
		//	if( ( is_tax( 'kb_categories' ) || is_tax( 'kb_tags' ) ) && ! is_admin() ) {
		//		var_dump( $_num_per_page );
		//	}
		//} );
	}
	
}