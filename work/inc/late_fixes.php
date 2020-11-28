<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Late_Fixes {

	private function kp_kb_late_apply_fixes( ) {

		// fix the paging 404's on category/tag pages
		//add_action( 'pre_get_posts', function( $qry ) {
		//	$_num_per_page = ( get_option( 'kp_kb_option_name' )['kp_kb_articles_pp'] ) ?? 5;
		//	if( ( is_tax( 'kp_kb_categories' ) || is_tax( 'kp_kb_tags' ) ) && ! is_admin() ) {
		//		var_dump( $_num_per_page );
		//	}
		//} );
	}
	
}