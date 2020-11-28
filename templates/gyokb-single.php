<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

// get our options
$_kb_opts = get_option( 'gyokb_option_name' );
$_asb = ( $_kb_opts['gyokb_create_sidebar'] && $_kb_opts['gyokb_create_sidebar'] === 'true' ) ? true : false;
$_show_icon = ( $_kb_opts['gyokb_cat_icons'] && $_kb_opts['gyokb_cat_icons'] === 'true' ) ? true : false;
$_allowed_min_role = ( $_kb_opts['gyokb_allowed_private_role'] ) ?? 'administrator';
$_kb_home = ( $_kb_opts['gyokb_rewrite'] ) ?? '/';

// get our theme header
get_header( );

// get the category we are in
$cur_cat = ( get_the_category( $post -> ID ) ) ?? 0;

// get our parent categories
$_cats = get_terms( array( 	
	'taxonomy' => 'kb_categories', 'parent' => $cur_cat, 
	'orderby' => 'name', 'order' => 'ASC', ) );

?>
<section id="gyokb-single" class="gyokb-single container">
	<div class="row">
		<div class="<?php echo ( $_asb ) ? 'col-md-8 ' : 'col-md-12 '; ?>">
			<?php
			if( $_cats ) {
				?>
				<div class="row clearfix mb-4">
					<?php
						foreach ( $_cats as $_cat ) {
							$icon = get_option( 'taxonomy_' . $_cat -> term_id )['cat_icon'];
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
			<?php
			}
			while (have_posts()) : the_post();
				?>
				<h2><?php echo get_the_title(); ?></h2>
				<?php echo apply_filters('the_content', get_the_content(), 1); ?>
				<?php
			endwhile;
			?>
		</div>
		<?php
		if( $_asb ) {
			?>
			<div class="col-md-4 ">
				<?php
					dynamic_sidebar( 'gyo_kb_sidebar' );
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
