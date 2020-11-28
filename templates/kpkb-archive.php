<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// get our options
$_kb_opts = get_option( 'kp_kb_option_name' );
$_asb = ( $_kb_opts['kp_kb_create_sidebar'] && $_kb_opts['kp_kb_create_sidebar'] === 'true' ) ? true : false;
$_show_icon = ( $_kb_opts['kp_kb_cat_icons'] && $_kb_opts['kp_kb_cat_icons'] === 'true' ) ? true : false;

// get our theme header
get_header( );

// Get the parent categories
$_cats = get_terms( array( 'taxonomy' => 'kp_kb_categories', 'parent' => 0, 'orderby' => 'name', 'order' => 'ASC', ) );

?>
<section id="kpkb-single" class="kpkb-single container">
	<div class="row">
		<div class="<?php echo ( $_asb ) ? 'col-md-8 ' : 'col-md-12 '; ?>">
			<div class="row clearfix mb-4">
				<?php
					foreach ( $_cats as $_cat ) {

						// get the icon
						$icon = get_option( 'taxonomy_' . $_cat -> term_id )['cat_icon'];

						// get the link
						$_link = get_term_link( $_cat -> term_id );
						?>
						<div class="col-sm-4 mb-4">
							<div class="bg-white text-center p-4">
							<?php if( $_show_icon ) { ?>
								<p>
									<a href="<?php echo $_link; ?>" title="<?php echo $_cat -> name; ?>">
										<i class="fa fa-4x <?php echo $icon; ?>"></i>
									</a>
								</p>
							<?php } ?>
								<div class="media-body">
									<h3>
										<a href="<?php echo $_link; ?>" title="<?php echo $_cat -> name; ?>">
											<?php echo $_cat -> name; ?>
										</a>
									</h3>
								</div>
							</div>
						</div>
					<?php
					}
					?>
			</div>
		</div>
		<?php

		// are we allowing the sidebar?
		if( $_asb ) {
			?>
			<div class="col-md-4 ">
				<?php

					// get our sidebar
					dynamic_sidebar( 'kp_kb_sidebar' );
				?>
			</div>
			<?php
		}
		?>
	</div>
</section>
<?php

// get our theme footer
get_footer( );
