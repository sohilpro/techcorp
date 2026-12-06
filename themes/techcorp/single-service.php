<?php
get_header();

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$features = array_filter( array_map( 'trim', preg_split( '/\R/u', (string) tc_field( 'service_features' ) ) ) );

	get_template_part( 'template-parts/page-header', null, [
		'title'    => get_the_title(),
		'subtitle' => get_the_excerpt(),
	] );
	?>
	<section class="section">
		<div class="container layout">
			<article class="entry-content">
				<?php the_content(); ?>
			</article>

			<aside class="sidebar">
				<?php if ( $features ) : ?>
					<div class="side-card">
						<h3>ویژگی‌های کلیدی</h3>
						<ul class="check-list">
							<?php foreach ( $features as $f ) : ?>
								<li><?php echo tc_icon( 'check', 18 ); // phpcs:ignore ?><?php echo esc_html( $f ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
				<div class="side-card side-card--dark">
					<h3>مشاوره رایگان</h3>
					<p>نیازمندی‌تان را با کارشناسان ما در میان بگذارید.</p>
					<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">درخواست مشاوره</a>
				</div>
			</aside>
		</div>
	</section>

	<?php
	$others = new WP_Query( [
		'post_type'      => 'service',
		'posts_per_page' => 4,
		'post__not_in'   => [ $id ],
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	] );
	if ( $others->have_posts() ) :
		?>
		<section class="section section--surface">
			<div class="container">
				<div class="section-head reveal"><h2>سایر خدمات ما</h2></div>
				<div class="grid grid--4">
					<?php
					$i = 0;
					while ( $others->have_posts() ) {
						$others->the_post();
						get_template_part( 'template-parts/service-card', null, [ 'index' => $i++ ] );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile;

get_template_part( 'template-parts/home/cta' );
get_footer();