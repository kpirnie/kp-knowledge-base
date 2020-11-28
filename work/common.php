<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

$_path = dirname( __FILE__, 1 );

// Plugin Activation
register_activation_hook( $_path . '/gyokb.php', function( ) {
	// nothing really needed here	
} );

// Plugin De-Activation
register_deactivation_hook( $_path . '/gyokb.php', function( ) {
	// dump our CPT
	unregister_post_type( 'gyo_kb' );
} );

// Plugin Includes
foreach ( scandir( dirname ( __FILE__ ) . '/inc' ) as $filename ) {
	$path = dirname( __FILE__ ) . '/inc/' . $filename;
	if ( is_file( $path ) ) {
		include_once ( $path );
	}
}

// Fire Us Up
add_action('init', function( ) {
	new class {
		Use GYOKB_Post_Types, GYOKB_Taxonomies, GYOKB_Scripts, GYOKB_Styles, 
			GYOKB_Settings, GYOKB_Sidebar, GYOKB_Widgets, GYOKB_Early_Fixes,
			GYOKB_Shortcodes;
		
		public function __construct ( ) {
			// Add our Taxonomies
			$this -> gyokb_add_custom_taxonomies( );
			// Add our CPT
			$this -> gyokb_add_custom_post_types ( );
			// Add our Javascripts
			$this -> gyokb_add_scripts ( );
			// Add our Styling
			$this -> gyokb_add_styles ( );
			// Add our settings page
			$this -> gyokb_add_settings( );
			// Add our sidebar
			$this -> gyokb_add_sidebar( );
			// Add our widgets
			$this -> gyokb_add_widgets( );
			// Add our shortcodes
			$this -> gyokb_add_shortcodes( );
			// Early fixes
			$this -> apply_fixes( );
		}
		
	};
}, 0);
// Now Fire up our Templating
add_action('wp', function( ) { 
	new class {
		Use GYOKB_Templating, GYOKB_Late_Fixes;
		
		public function __construct ( ) {
			// Add our templating support
			$this -> gyokd_add_templating( );
			// Apply a couple fixes
			$this -> apply_fixes( );
		}
		
	};
} );

// Common Functions
if( ! function_exists( 'unique_multidim_array' ) ) {
    function unique_multidim_array( $array, $key ) { 
        $temp_array = array(); 
        $i = 0; 
        $key_array = array(); 			
        foreach( $array as $val ) { 
            if ( ! in_array( $val[$key], $key_array ) ) { 
                $key_array[$i] = $val[$key]; 
                $temp_array[$i] = $val; 
            }
            $i++; 
        } 
        return $temp_array; 
    } 
}

