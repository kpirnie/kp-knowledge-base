<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Taxonomies {
	
	// Add everything needed
	private function kp_kb_add_custom_taxonomies( ) {

		// get our options
		$_cat_rewrite = ( get_option( 'kp_kb_option_name' )['kp_kb_cat_rewrite'] ) ?? 'kb-category';
		$_tag_rewrite = ( get_option( 'kp_kb_option_name' )['kp_kb_tag_rewrite'] ) ?? 'kb-tag';
		$_kb_rewrite = ( get_option( 'kp_kb_option_name' )['kp_kb_rewrite'] ) ?? 'knowledge-base';
		
		// create the kb_categories taxonomy
		register_taxonomy( 'kp_kb_categories', 'kp_kb', array(
			'label' => __( 'KB Categories' ),
            'rewrite' => array( 'slug' => $_kb_rewrite . '/' . $_cat_rewrite, 'with_front' => false ),
            'hierarchical' => true,
			'public' => true,
			'publicly_queryable' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
		) );
		
		// create the kb_tags taxonomy
		register_taxonomy( 'kp_kb_tags', 'kp_kb', array(
			'label' => __( 'KB Tags' ),
            'rewrite' => array( 'slug' => $_kb_rewrite . '/' . $_tag_rewrite, 'with_front' => false ),
            'hierarchical' => false,
			'public' => true,
			'publicly_queryable' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
		) );

		// flush the rewrite rules
		flush_rewrite_rules( );
		
		// Let's add a new field to the categories to allow the input of a fontawesome icon to it :)
		// only if configured to allow
		$_i_allowed = ( get_option( 'kp_kb_option_name' )['kp_kb_cat_icons'] && get_option( 'kp_kb_option_name' )['kp_kb_cat_icons'] === 'true' ) ? true : false;
		if( (bool) $_i_allowed ) {

			$this -> kp_kb_setup_category_icons( );
		}
	}
	
	// add the fontawesome field to the categories
	private function kp_kb_setup_category_icons( ) {

		// add new field to add term, only if allowed		
		add_action( 'kp_kb_categories_add_form_fields', function ( ) {
			?>
			<div class="form-field">
				<label for="term_meta[cat_icon]"><?php _e( 'Font Awesome Icons', 'pt' ); ?></label>
				<input type="text" name="term_meta[cat_icon]" id="term_meta[cat_icon]" value="">
				<p class="description"><?php printf( __( 'Choose your category icon from <a href="%s" target="_blank">Font Awesome Icons</a>. For example: <b>fa-wordpress</b>','pt' ), 'http://fontawesome.io/icons/'); ?></p>
			</div>
			<?php
		}, 10, 2 );
		
		// add new field to edit term
		add_action( 'kp_kb_categories_edit_form_fields', function ( $term ) {
			$t_id = $term->term_id;
			$term_meta = get_option( "taxonomy_$t_id" );
			?>
			<tr class="form-field">
				<th scope="row" valign="top"><label for="term_meta[cat_icon]"><?php _e( 'Font Awesome Icon', 'pt' ); ?></label></th>
				<td>
					<input type="text" name="term_meta[cat_icon]" id="term_meta[cat_icon]" value="<?php echo esc_attr( $term_meta['cat_icon'] ) ? esc_attr( $term_meta['cat_icon'] ) : ''; ?>">
					<p class="description"><?php printf(__( 'Choose your category icon from <a href="%s" target="_blank">Font Awesome Icons</a>. For example: <b>fa-wordpress</b>','pt' ), 'http://fontawesome.io/icons/'); ?></p>
				</td>
			</tr>
			<?php
		}, 10, 2 );
		
		// now add in the save hook
		function save_tax ( $term_id ) {
			if ( isset( $_POST['term_meta'] ) ) {
				$t_id = $term_id;
				$term_meta = get_option( "taxonomy_$t_id" );
				$cat_keys = array_keys( $_POST['term_meta'] );
				foreach ( $cat_keys as $key ) {
					if ( isset ( $_POST['term_meta'][$key] ) ) {
						$term_meta[$key] = $_POST['term_meta'][$key];
					}
				}
				// Save the option array.
				update_option( "taxonomy_$t_id", $term_meta );
			}
		}
		add_action( 'create_kp_kb_categories', 'save_tax', 10, 2 );
		add_action( 'edited_kp_kb_categories', 'save_tax', 10, 2 );
		
	}

}