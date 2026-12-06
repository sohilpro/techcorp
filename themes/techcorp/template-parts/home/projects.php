<?php
$q = new WP_Query( [
	'post_type'      => 'project',
	'posts_per_page' => 3,
	'no_found_rows'  => true,
] );
if ( ! $q->have_posts() ) {
	return;
}
$fallback = [ 'cloud', 'cpu', 'code' ];
$i        = 0;
?>
<section class="section section--surface" id="projects">
	<div class="container">
		<div class="section-top reveal">
			<div class="section-head">
				<span class="section-head__eyebrow">نمونه‌کارها</span>
				<h2>پروژه‌هایی که با افتخار تحویل داده‌ایم</h2>
			</div>
			<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">همه پروژه‌ها</a>
		</div>

		<div class="projects-grid">
			<?php
			$i = 0;
			while ( $q->have_posts() ) {
				$q->the_post();
				get_template_part( 'template-parts/project-card', null, [ 'index' => $i++ ] );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>