<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Templating {
	
	// add in our templates, but only for out CPT
	private function kp_kb_add_templating( ) {

		// hook into the templating filter
		add_filter( 'template_include', function( $template ) {

			// we need our post global
			global $post;

			// if we have a post, and it's the KB
			if ( ( isset( $post ) ) && 'kp_kb' == $post -> post_type ) {

				// index
				if( is_post_type_archive( 'kp_kb' ) ) {
					$temp = locate_template( array( "kpkb-archive.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/kpkb-archive.php';
				}

				// single
				if( is_singular( 'kp_kb' ) ) {
					$temp = locate_template( array( "kpkb-single.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp :  dirname( __FILE__, 3 ) . '/templates/kpkb-single.php';
				}

				// category
				if( is_tax( 'kp_kb_categories' ) ) {
					$temp = locate_template( array( "kpkb-category.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/kpkb-category.php';
				}

				// tag
				if( is_tax( 'kp_kb_tags' ) ) {
					$temp = locate_template( array( "kpkb-tag.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/kpkb-tag.php';
				}

			}

			// return the template found
			return $template;

		} );

	}
	
}