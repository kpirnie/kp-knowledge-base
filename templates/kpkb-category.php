<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// get our options
$_kb_opts = get_option( 'kp_kb_option_name' );
$_asb = ( $_kb_opts['kp_kb_create_sidebar'] && $_kb_opts['kp_kb_create_sidebar'] === 'true' ) ? true : false;
$_num_per_page = ( $_kb_opts['kp_kb_articles_pp'] ) ?? 5;
$_allowed_min_role = ( $_kb_opts['kp_kb_allowed_private_role'] ) ?? 'administrator';
$_show_icon = ( $_kb_opts['kp_kb_cat_icons'] && $_kb_opts['kp_kb_cat_icons'] === 'true' ) ? true : false;

// get our theme header
get_header( );

// get the category we are in
$cur_cat = get_queried_object( );

// get the child terms
$_cats = get_terms( array( 'taxonomy' => 'kp_kb_categories', 'parent' => $cur_cat -> term_id, 'orderby' => 'name', 'order' => 'ASC', ) );

?>
<section id="kpkb-single" class="kpkb-single container">
	<div class="row clearfix mb-4">
		<?php

		// if yoast exists, utilize it's breadcrumbs
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
		}
		?>
	</div>
	<?php

	// if we have any categories
	if( $_cats ){
		?>
		<div class="row clearfix mb-4">
			<?php

				// loop them
				foreach ( $_cats as $_cat ) {

					// get the category icon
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
		<?php
	}
	?>
	<div class="row">
		<div class="<?php echo ( $_asb ) ? 'col-md-8 ' : 'col-md-12 '; ?>">
			<div class="row clearfix mb-4">
				<?php
				// check if logged in, if so can view both private and public posts
				$_ps = array( 'publish' );
				if( current_user_can( $_allowed_min_role ) ) {
					$_ps[] = 'private';
				}

				// setup the arguments for the query we're running
				$args = array( 'post_type' => 'kp_kb', 'posts_per_page' => $_num_per_page, 
								'paged' => $paged, 'post_status' => $_ps, 
							   'orderby' => 'date', 'order' => 'DESC',
							   'tax_query' => array(
									array (
										'taxonomy' => 'kp_kb_categories',
										'field' => 'slug',
										'terms' => $cur_cat -> slug,
									)
								),
				);

				// run the query
				$qry = new WP_Query( $args );

				// get the total number of pages
				$pg_ct = $qry -> max_num_pages;

				// if there are posts, loop them
				while ( $qry -> have_posts( ) ) : $qry -> the_post( );

					// get the posts link
					$_link = get_the_permalink( $post -> ID );
					?>
					<article class="row mb-4">
						<h2>
							<a href="<?php echo $_link; ?>" title="<?php echo $post -> post_title; ?>">
								<?php echo $post -> post_title; ?>
							</a>
						</h2>
						<?php _e( wp_trim_words( apply_filters( 'the_content', get_the_content( ), 1 ), 35 ) ); ?>
						<a class="btn btn-primary" title="<?php echo $post -> post_title; ?>" href="<?php echo $_link; ?>">read more</a>
					</article>
					<?php

				// end the loop
				endwhile;

				// reset our query
				wp_reset_postdata( );

				// clean up
				unset( $qry );
				?>
			</div>
			<div class="row clearfix mt-1">
				<?php

				// render our pagination links
				echo paginate_links( array(
						'prev_text'=>' Previous ', 
						'next_text'=>' Next ', 
						'current' => max( 1, $paged ), 
						'total' => $pg_ct, 
						'type' => 'plain', 
						'paged' => $paged, ) );
				?>
			</div>
		</div>
		<?php

		// are we allowing the sidebar?
		if( $_asb ) {
			?>
			<div class="col-md-4 ">
				<?php

					// pull in the sidebar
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
