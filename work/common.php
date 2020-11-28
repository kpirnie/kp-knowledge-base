<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// the plugins path
$_path = dirname( __FILE__, 1 );

// Plugin Activation
register_activation_hook( $_path . '/kp-knowledgebase.php', function( ) {
	
	// nothing really needed here	
} );

// Plugin De-Activation
register_deactivation_hook( $_path . '/kp-knowledgebase.php', function( ) {
	
	// dump our CPT
	unregister_post_type( 'kp_kb' );
} );

// Plugin Includes
foreach ( scandir( dirname ( __FILE__ ) . '/inc' ) as $filename ) {

    // get the full path for the includable files
    $path = dirname( __FILE__ ) . '/inc/' . $filename;
    
    // if it's really a file
	if ( is_file( $path ) ) {

        // include it
		include_once ( $path );
	}
}

// Fire Us Up
add_action('init', function( ) {
	new class {
		Use KP_KB_Post_Types, KP_KB_Taxonomies, KP_KB_Scripts, KP_KB_Styles, 
		KP_KB_Settings, KP_KB_Sidebar, KP_KB_Widgets, KP_KB_Early_Fixes,
		KP_KB_Shortcodes;
		
		public function __construct( ) {

			// Add our Taxonomies
			$this -> kp_kb_add_custom_taxonomies( );

			// Add our CPT
			$this -> kp_kb_add_custom_post_types( );

			// Add our Javascripts
			$this -> kp_kb_add_scripts( );

			// Add our Styling
			$this -> kp_kb_add_styles( );

			// Add our settings page
			$this -> kp_kb_add_settings( );

			// Add our sidebar
			$this -> kp_kb_add_sidebar( );

			// Add our widgets
			$this -> kp_kb_add_widgets( );

			// Add our shortcodes
			$this -> kp_kb_add_shortcodes( );

			// Early fixes
			$this -> kp_kb_early_apply_fixes( );

		}
		
	};

}, 0);

// Now Fire up our Templating
add_action('wp', function( ) { 
	new class {
		Use KP_KB_Templating, KP_KB_Late_Fixes;
		
		public function __construct ( ) {

			// Add our templating support
			$this -> kp_kb_add_templating( );

			// Apply a couple fixes
			$this -> kp_kb_late_apply_fixes( );

		}
		
	};
} );

// some common functionality
if ( ! function_exists( 'is_login_page' ) ) {
	function is_login_page( ) {
		return in_array(
			$GLOBALS['pagenow'],
			array( 'wp-login.php', 'wp-register.php' ),
			true
		);
	}
}