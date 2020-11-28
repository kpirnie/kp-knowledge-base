<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOKB_Settings {
	
	private $gyokb_options;
	
	private function gyokb_add_settings( ) {
		// Initialize our settings
		$this -> init_settings( );
		// Add in the menu link for the settings
		$this -> add_menu( );
		
	}
	
	// initialize our settings
	private function init_settings( ) {
		add_action( 'admin_init', function( ) {
			register_setting(
				'gyokb_option_group', // option_group
				'gyokb_option_name', // option_name
				array( $this, 'gyokb_sanitize' ) // sanitize_callback
			);
			add_settings_section(
				'gyokb_setting_section', // id
				'', // title
				function( ) { return false; }, // callback
				'gyokb_admin' // page
			);
			add_settings_field(
				'gyokb_allowed_private_role',
				'Allowed minimum role for private articles.',
				array( $this, 'gyokb_allowed_private_role_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_rewrite', // id
				'Rewrite URL base?', // title
				array( $this, 'gyokb_rewrite_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_cat_rewrite', // id
				'Rewrite Category URL base?', // title
				array( $this, 'gyokb_rewrite_cat_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_tag_rewrite', // id
				'Rewrite Tag URL base?', // title
				array( $this, 'gyokb_rewrite_tag_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_create_sidebar', // id
				'Create and utilize a sidebar?', // title
				array( $this, 'gyokb_create_sidebar_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_in_search', // id
				'Include in search?', // title
				array( $this, 'gyokb_in_search_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_cat_icons', // id
				'Show category icons?', // title
				array( $this, 'gyokb_cat_icons_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
			add_settings_field(
				'gyokb_articles_pp', // id
				'How many articles per page?', // title
				array( $this, 'gyokb_articles_pp_callback' ), // callback
				'gyokb_admin', // page
				'gyokb_setting_section' // section
			);
		} );
	}
	
	private function add_menu( ) {
		add_action( 'admin_menu', function( ) {
			add_submenu_page( 'edit.php?post_type=gyo_kb', 
				__( 'Knowledge Base Settings' ), 
				__( 'Settings' ), 
				'manage_options', 
				'gyo_kb_settings',
				array( $this, 'create_settings_page' ) ); 
		} );
	}
	
	function create_settings_page( ) {
		$this->gyokb_options = get_option( 'gyokb_option_name' ); ?>
		<div class="wrap">
			<h2>Get You Online Knowledge Base</h2>
			<p>Configure your Knowledge Base below.</p>
			<form method="post" action="options.php">
				<?php
					wp_nonce_field( 'update-options' );
					settings_fields( 'gyokb_option_group' );
					do_settings_sections( 'gyokb_admin' );
					submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function gyokb_allowed_private_role_callback( ) {
		$_roles = wp_roles( ) -> get_names( );
		$_cap_map = array();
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

		$_selected = isset( $this->gyokb_options['gyokb_allowed_private_role'] ) ? esc_attr( $this->gyokb_options['gyokb_allowed_private_role']) : '';
		
		?>
		<select name="gyokb_option_name[gyokb_allowed_private_role]" id="gyokb_allowed_private_role">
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
	
	public function gyokb_rewrite_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyokb_option_name[gyokb_rewrite]" id="gyokb_rewrite" value="%s">',
			isset( $this->gyokb_options['gyokb_rewrite'] ) ? esc_attr( $this->gyokb_options['gyokb_rewrite']) : 'knowledge-base'
		);
	}
	public function gyokb_rewrite_cat_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyokb_option_name[gyokb_cat_rewrite]" id="gyokb_cat_rewrite" value="%s">',
			isset( $this->gyokb_options['gyokb_cat_rewrite'] ) ? esc_attr( $this->gyokb_options['gyokb_cat_rewrite']) : 'kb-category'
		);
	}
	public function gyokb_rewrite_tag_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyokb_option_name[gyokb_tag_rewrite]" id="gyokb_tag_rewrite" value="%s">',
			isset( $this->gyokb_options['gyokb_tag_rewrite'] ) ? esc_attr( $this->gyokb_options['gyokb_tag_rewrite']) : 'kb-tag'
		);
	}

	public function gyokb_in_search_callback() {
		?> <fieldset><?php $checked = ( isset( $this->gyokb_options['gyokb_in_search'] ) && $this->gyokb_options['gyokb_in_search'] === 'true' ) ? 'checked' : ( ! isset( $this->gyokb_options['gyokb_in_search'] ) ) ? 'checked' : '' ; ?>
		<label for="gyokb_in_search-0"><input type="radio" name="gyokb_option_name[gyokb_in_search]" id="gyokb_in_search-0" value="true" <?php echo $checked; ?>> Yes</label><br>
		<?php $checked = ( isset( $this->gyokb_options['gyokb_in_search'] ) && $this->gyokb_options['gyokb_in_search'] === 'false' ) ? 'checked' : '' ; ?>
		<label for="gyokb_in_search-1"><input type="radio" name="gyokb_option_name[gyokb_in_search]" id="gyokb_in_search-1" value="false" <?php echo $checked; ?>> No</label></fieldset> <?php
	}

	public function gyokb_create_sidebar_callback() {
		?> <fieldset><?php $checked = ( isset( $this->gyokb_options['gyokb_create_sidebar'] ) && $this->gyokb_options['gyokb_create_sidebar'] === 'true' ) ? 'checked' : ( ! isset( $this->gyokb_options['gyokb_create_sidebar'] ) ) ? 'checked' : '' ; ?>
		<label for="gyokb_create_sidebar-0"><input type="radio" name="gyokb_option_name[gyokb_create_sidebar]" id="gyokb_create_sidebar-0" value="true" <?php echo $checked; ?>> Yes</label><br>
		<?php $checked = ( isset( $this->gyokb_options['gyokb_create_sidebar'] ) && $this->gyokb_options['gyokb_create_sidebar'] === 'false' ) ? 'checked' : '' ; ?>
		<label for="gyokb_create_sidebar-1"><input type="radio" name="gyokb_option_name[gyokb_create_sidebar]" id="gyokb_create_sidebar-1" value="false" <?php echo $checked; ?>> No</label></fieldset> <?php
	}

	public function gyokb_cat_icons_callback() {
		?> <fieldset><?php $checked = ( isset( $this->gyokb_options['gyokb_cat_icons'] ) && $this->gyokb_options['gyokb_cat_icons'] === 'true' ) ? 'checked' : ( ! isset( $this->gyokb_options['gyokb_cat_icons'] ) ) ? 'checked' : '' ; ?>
		<label for="gyokb_cat_icons-0"><input type="radio" name="gyokb_option_name[gyokb_cat_icons]" id="gyokb_cat_icons-0" value="true" <?php echo $checked; ?>> Yes</label><br>
		<?php $checked = ( isset( $this->gyokb_options['gyokb_cat_icons'] ) && $this->gyokb_options['gyokb_cat_icons'] === 'false' ) ? 'checked' : '' ; ?>
		<label for="gyokb_cat_icons-1"><input type="radio" name="gyokb_option_name[gyokb_cat_icons]" id="gyokb_cat_icons-1" value="false" <?php echo $checked; ?>> No</label></fieldset> <?php
	}

	public function gyokb_articles_pp_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyokb_option_name[gyokb_articles_pp]" id="gyokb_articles_pp" value="%s">',
			isset( $this->gyokb_options['gyokb_articles_pp'] ) ? esc_attr( $this->gyokb_options['gyokb_articles_pp']) : 5
		);
	}
	
	public function gyokb_sanitize( $input ) {
		$sanitary_values = array();
		if ( isset( $input['gyokb_allowed_private_role'] ) ) {
			$sanitary_values['gyokb_allowed_private_role'] = sanitize_text_field( $input['gyokb_allowed_private_role'] );
		}

		if ( isset( $input['gyokb_rewrite'] ) ) {
			$sanitary_values['gyokb_rewrite'] = sanitize_text_field( $input['gyokb_rewrite'] );
		}

		if ( isset( $input['gyokb_cat_rewrite'] ) ) {
			$sanitary_values['gyokb_cat_rewrite'] = sanitize_text_field( $input['gyokb_cat_rewrite'] );
		}

		if ( isset( $input['gyokb_tag_rewrite'] ) ) {
			$sanitary_values['gyokb_tag_rewrite'] = sanitize_text_field( $input['gyokb_tag_rewrite'] );
		}

		if ( isset( $input['gyokb_in_search'] ) ) {
			$sanitary_values['gyokb_in_search'] = $input['gyokb_in_search'];
		}
		
		if ( isset( $input['gyokb_create_sidebar'] ) ) {
			$sanitary_values['gyokb_create_sidebar'] = $input['gyokb_create_sidebar'];
		}

		if ( isset( $input['gyokb_cat_icons'] ) ) {
			$sanitary_values['gyokb_cat_icons'] = $input['gyokb_cat_icons'];
		}

		if ( isset( $input['gyokb_articles_pp'] ) ) {
			$sanitary_values['gyokb_articles_pp'] = sanitize_text_field( $input['gyokb_articles_pp'] );
		}

		return $sanitary_values;
	}
	
}