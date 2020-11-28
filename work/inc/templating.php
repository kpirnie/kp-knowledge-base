<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOKB_Templating {
	
	// add in our templates, but only for out CPT
	private function gyokd_add_templating( ) {
		add_filter( 'template_include', function( $template ) {
			global $post;
			if ( ( isset( $post ) ) && 'gyo_kb' == $post -> post_type ) {
				// index
				if( is_post_type_archive( 'gyo_kb' ) ) {
					$temp = locate_template( array( "gyokb-archive.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/gyokb-archive.php';
				}
				// single
				if( is_singular( 'gyo_kb' ) ) {
					$temp = locate_template( array( "gyokb-single.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp :  dirname( __FILE__, 3 ) . '/templates/gyokb-single.php';
				}
				// category
				if( is_tax( 'kb_categories' ) ) {
					$temp = locate_template( array( "gyokb-category.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/gyokb-category.php';
				}
				// tag
				if( is_tax( 'kb_tags' ) ) {
					$temp = locate_template( array( "gyokb-tag.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/gyokb-tag.php';
				}
				//var_dump( $template );
			}
			return $template;
		} );
	}
	
}