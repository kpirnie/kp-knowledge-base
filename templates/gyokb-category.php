<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

// get our options
$_kb_opts = get_option( 'gyokb_option_name' );
$_asb = ( $_kb_opts['gyokb_create_sidebar'] && $_kb_opts['gyokb_create_sidebar'] === 'true' ) ? true : false;
$_num_per_page = ( $_kb_opts['gyokb_articles_pp'] ) ?? 5;
$_allowed_min_role = ( $_kb_opts['gyokb_allowed_private_role'] ) ?? 'administrator';

// get our theme header
get_header( );

// get the category we are in
$cur_cat = get_queried_object();

// get the child terms
$_cats = get_terms( array( 'taxonomy' => 'kb_categories', 'parent' => $cur_cat -> term_id, 'orderby' => 'name', 'order' => 'ASC', ) );

?>
<section id="gyokb-single" class="gyokb-single container">
	<div class="row clearfix mb-4">
		<?php
		if ( function_exists('yoast_breadcrumb') ) {
			yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
		}
		?>
	</div>
	<?php
	if( $_cats ){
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
				$args = array( 'post_type' => 'gyo_kb', 'posts_per_page' => $_num_per_page, 
								'paged' => $paged, 'post_status' => $_ps, 
							   'orderby' => 'date', 'order' => 'DESC',
							   'tax_query' => array(
									array (
										'taxonomy' => 'kb_categories',
										'field' => 'slug',
										'terms' => $cur_cat -> slug,
									)
								),
				);
				$qry = new WP_Query( $args );
				$pg_ct = $qry -> max_num_pages;
				while ( $qry -> have_posts() ) : $qry -> the_post();
					$_link = get_the_permalink( $post -> ID );
					?>
					<article class="row mb-4">
						<h2>
							<a href="<?php echo $_link; ?>" title="<?php echo $post -> post_title; ?>">
								<?php echo $post -> post_title; ?>
							</a>
						</h2>
						<?php echo apply_filters('the_content', wp_trim_words( get_the_excerpt(), 35 ), 1); ?>
						<a class="btn btn-primary" title="<?php echo $post -> post_title; ?>" href="<?php echo $_link; ?>">read more</a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata( );
				unset( $qry );
				?>
			</div>
			<div class="row clearfix mt-1">
				<?php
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
