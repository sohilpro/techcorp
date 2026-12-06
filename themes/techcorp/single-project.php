<?php
get_header();

while ( have_posts() ) :
	the_post();
	$id = get_the_ID();

	$has_case_study = '' !== trim(
		(string) tc_field( 'cs_challenge' ) . (string) tc_field( 'cs_solution' ) . (string) tc_field( 'cs_result' )
	);

	get_template_part( 'template-parts/page-header', null, [
		'title'    => get_the_title(),
		'subtitle' => get_the_excerpt(),
	] );

	get_template_part( 'template-parts/' . ( $has_case_study ? 'case-study' : 'project-classic' ) );

	// پروژه بعدی (چرخشی)
	$next = get_adjacent_post( false, '', false );
	if ( ! $next ) {
		$wrap = get_posts( [
			'post_type' => 'project', 'posts_per_page' => 1, 'orderby' => 'date', 'order' => 'ASC', 'post__not_in' => [ $id ],
		] );
		$next = $wrap ? $wrap[0] : null;
	}
	if ( $next ) :
		?>
		<section class="section">
			<div class="container">
				<a class="cs-next reveal" href="<?php echo esc_url( get_permalink( $next ) ); ?>" data-cursor="view" data-cursor-label="بعدی">
					<?php echo get_the_post_thumbnail( $next, 'large', [ 'alt' => '', 'loading' => 'lazy' ] ); // phpcs:ignore ?>
					<span class="cs-next__label">پروژه بعدی</span>
					<span class="cs-next__title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
					<span class="cs-next__arrow"><?php echo tc_icon( 'arrow-up-left', 28 ); // phpcs:ignore ?></span>
				</a>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile;

get_template_part( 'template-parts/home/cta' );
get_footer();