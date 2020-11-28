<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_KB_Settings {
	
	private $kp_kb_options;
	
	private function kp_kb_add_settings( ) {

		// Initialize our settings
		$this -> kp_kb_init_settings( );

		// Add in the menu link for the settings
		$this -> kp_kb_add_menu( );
		
	}
	
	// initialize our settings
	private function kp_kb_init_settings( ) {

		// hook into the admin initialization
		add_action( 'admin_init', function( ) {

			// register our settings
			register_setting(
				'kp_kb_option_group', // option_group
				'kp_kb_option_name', // option_name
				array( $this, 'kp_kb_sanitize' ) // sanitize_callback
			);
			add_settings_section(
				'kp_kb_setting_section', // id
				'', // title
				function( ) { return false; }, // callback
				'kp_kb_admin' // page
			);
			add_settings_field(
				'kp_kb_allowed_private_role',
				'Allowed minimum role for private articles.',
				array( $this, 'kp_kb_allowed_private_role_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_rewrite', // id
				'Rewrite URL base?', // title
				array( $this, 'kp_kb_rewrite_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_cat_rewrite', // id
				'Rewrite Category URL base?', // title
				array( $this, 'kp_kb_rewrite_cat_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_tag_rewrite', // id
				'Rewrite Tag URL base?', // title
				array( $this, 'kp_kb_rewrite_tag_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_create_sidebar', // id
				'Create and utilize a sidebar?', // title
				array( $this, 'kp_kb_create_sidebar_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_in_search', // id
				'Include in search?', // title
				array( $this, 'kp_kb_in_search_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_cat_icons', // id
				'Show category icons?', // title
				array( $this, 'kp_kb_cat_icons_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
			add_settings_field(
				'kp_kb_articles_pp', // id
				'How many articles per page?', // title
				array( $this, 'kp_kb_articles_pp_callback' ), // callback
				'kp_kb_admin', // page
				'kp_kb_setting_section' // section
			);
		} );
	}
	
	private function kp_kb_add_menu( ) {
		add_action( 'admin_menu', function( ) {
			add_submenu_page( 'edit.php?post_type=kp_kb', 
				__( 'Knowledge Base Settings' ), 
				__( 'Settings' ), 
				'manage_options', 
				'kp_kb_settings',
				array( $this, 'create_settings_page' ) ); 
		} );
	}
	
	function create_settings_page( ) {

		// setup the existing options
		$this -> kp_kb_options = get_option( 'kp_kb_option_name' ); ?>
		
		<div class="wrap">
			<h2>KP Knowledge Base</h2>
			<p>Configure your Knowledge Base below.</p>
			<form method="post" action="options.php">
				<?php
					wp_nonce_field( 'update-options' );
					settings_fields( 'kp_kb_option_group' );
					do_settings_sections( 'kp_kb_admin' );
					submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function kp_kb_allowed_private_role_callback( ) {

		// get our roles names
		$_roles = wp_roles( ) -> get_names( );

		// hold our new array
		$_cap_map = array( );

		// map capabilities to the role
		foreach( $_roles as $_role ){
			if( strtolower( $_role ) == 'administrator' )
				$_cap_map[ $_role ] = 'edit_users';
			if( strtolower( $_role ) == 'editor' )
				$_cap_map[ $_role ] = 'edit_pages';
			if( strtolower( $_role ) == 'author' )
				$_cap_map[ $_role ] = 'publish_posts';
			if( strtolower( $_role ) == 'contributor' )
				$_cap_map[ $_role ] = 'edit_posts';
			if( strtolower( $_role ) == 'subscriber' )
				$_cap_map[ $_role ] = 'read';
		}

		$_selected = isset( $this->kp_kb_options['kp_kb_allowed_private_role'] ) ? esc_attr( $this->kp_kb_options['kp_kb_allowed_private_role']) : '';
		
		?>
		<select name="kp_kb_option_name[kp_kb_allowed_private_role]" id="kp_kb_allowed_private_role">
			<option>-- Select the minimum role that can view private articles --</option>
			<?php
				foreach( $_cap_map as $_key => $_val ) {
					$_s = ( $_selected == $_val ) ? ' selected' : '';
					echo '<option value="' . $_val . '"' . $_s . '>' . $_key . '</option>';
				}
			?>
		</select>
		<?php
	}
	
	public function kp_kb_rewrite_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_kb_option_name[kp_kb_rewrite]" id="kp_kb_rewrite" value="%s">',
			isset( $this->kp_kb_options['kp_kb_rewrite'] ) ? esc_attr( $this->kp_kb_options['kp_kb_rewrite']) : 'knowledge-base'
		);
	}
	public function kp_kb_rewrite_cat_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_kb_option_name[kp_kb_cat_rewrite]" id="kp_kb_cat_rewrite" value="%s">',
			isset( $this->kp_kb_options['kp_kb_cat_rewrite'] ) ? esc_attr( $this->kp_kb_options['kp_kb_cat_rewrite']) : 'kb-category'
		);
	}
	public function kp_kb_rewrite_tag_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_kb_option_name[kp_kb_tag_rewrite]" id="kp_kb_tag_rewrite" value="%s">',
			isset( $this->kp_kb_options['kp_kb_tag_rewrite'] ) ? esc_attr( $this->kp_kb_options['kp_kb_tag_rewrite']) : 'kb-tag'
		);
	}

	public function kp_kb_in_search_callback() {
		?> <fieldset><?php $checked = ( isset( $this->kp_kb_options['kp_kb_in_search'] ) && $this->kp_kb_options['kp_kb_in_search'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_kb_options['kp_kb_in_search'] ) ) ? 'checked' : '' ; ?>
		<label for="kp_kb_in_search-0"><input type="radio" name="kp_kb_option_name[kp_kb_in_search]" id="kp_kb_in_search-0" value="true" <?php echo $checked; ?>> Yes</label><br>
		<?php $checked = ( isset( $this->kp_kb_options['kp_kb_in_search'] ) && $this->kp_kb_options['kp_kb_in_search'] === 'false' ) ? 'checked' : '' ; ?>
		<label for="kp_kb_in_search-1"><input type="radio" name="kp_kb_option_name[kp_kb_in_search]" id="kp_kb_in_search-1" value="false" <?php echo $checked; ?>> No</label></fieldset> <?php
	}

	public function kp_kb_create_sidebar_callback() {
		?> <fieldset><?php $checked = ( isset( $this->kp_kb_options['kp_kb_create_sidebar'] ) && $this->kp_kb_options['kp_kb_create_sidebar'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_kb_options['kp_kb_create_sidebar'] ) ) ? 'checked' : '' ; ?>
		<label for="kp_kb_create_sidebar-0"><input type="radio" name="kp_kb_option_name[kp_kb_create_sidebar]" id="kp_kb_create_sidebar-0" value="true" <?php echo $checked; ?>> Yes</label><br>
		<?php $checked = ( isset( $this->kp_kb_options['kp_kb_create_sidebar'] ) && $this->kp_kb_options['kp_kb_create_sidebar'] === 'false' ) ? 'checked' : '' ; ?>
		<label for="kp_kb_create_sidebar-1"><input type="radio" name="kp_kb_option_name[kp_kb_create_sidebar]" id="kp_kb_create_sidebar-1" value="false" <?php echo $checked; ?>> No</label></fieldset> <?php
	}

	public function kp_kb_cat_icons_callback() {
		?> <fieldset><?php $checked = ( isset( $this->kp_kb_options['kp_kb_cat_icons'] ) && $this->kp_kb_options['kp_kb_cat_icons'] === 'true' ) ? 'checked' : ( ! isset( $this->kp_kb_options['kp_kb_cat_icons'] ) ) ? 'checked' : '' ; ?>
		<label for="kp_kb_cat_icons-0"><input type="radio" name="kp_kb_option_name[kp_kb_cat_icons]" id="kp_kb_cat_icons-0" value="true" <?php echo $checked; ?>> Yes</label><br>
		<?php $checked = ( isset( $this->kp_kb_options['kp_kb_cat_icons'] ) && $this->kp_kb_options['kp_kb_cat_icons'] === 'false' ) ? 'checked' : '' ; ?>
		<label for="kp_kb_cat_icons-1"><input type="radio" name="kp_kb_option_name[kp_kb_cat_icons]" id="kp_kb_cat_icons-1" value="false" <?php echo $checked; ?>> No</label></fieldset> <?php
	}

	public function kp_kb_articles_pp_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_kb_option_name[kp_kb_articles_pp]" id="kp_kb_articles_pp" value="%s">',
			isset( $this->kp_kb_options['kp_kb_articles_pp'] ) ? esc_attr( $this->kp_kb_options['kp_kb_articles_pp']) : 5
		);
	}
	
	// settings sanitization
	public function kp_kb_sanitize( $input ) {

		// hold our sanitized input
		$sanitary_values = array( );

		if ( isset( $input['kp_kb_allowed_private_role'] ) ) {
			$sanitary_values['kp_kb_allowed_private_role'] = sanitize_text_field( $input['kp_kb_allowed_private_role'] );
		}

		if ( isset( $input['kp_kb_rewrite'] ) ) {
			$sanitary_values['kp_kb_rewrite'] = sanitize_text_field( $input['kp_kb_rewrite'] );
		}

		if ( isset( $input['kp_kb_cat_rewrite'] ) ) {
			$sanitary_values['kp_kb_cat_rewrite'] = sanitize_text_field( $input['kp_kb_cat_rewrite'] );
		}

		if ( isset( $input['kp_kb_tag_rewrite'] ) ) {
			$sanitary_values['kp_kb_tag_rewrite'] = sanitize_text_field( $input['kp_kb_tag_rewrite'] );
		}

		if ( isset( $input['kp_kb_in_search'] ) ) {
			$sanitary_values['kp_kb_in_search'] = $input['kp_kb_in_search'];
		}
		
		if ( isset( $input['kp_kb_create_sidebar'] ) ) {
			$sanitary_values['kp_kb_create_sidebar'] = $input['kp_kb_create_sidebar'];
		}

		if ( isset( $input['kp_kb_cat_icons'] ) ) {
			$sanitary_values['kp_kb_cat_icons'] = $input['kp_kb_cat_icons'];
		}

		if ( isset( $input['kp_kb_articles_pp'] ) ) {
			$sanitary_values['kp_kb_articles_pp'] = sanitize_text_field( $input['kp_kb_articles_pp'] );
		}

		return $sanitary_values;
	}
	
}