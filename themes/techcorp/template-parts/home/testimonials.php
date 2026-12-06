<?php
$q = new WP_Query( [
	'post_type'      => 'testimonial',
	'posts_per_page' => 3,
	'no_found_rows'  => true,
] );
if ( ! $q->have_posts() ) {
	return;
}
$i = 0;
?>
<section class="section" id="testimonials">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="section-head__eyebrow">نظرات مشتریان</span>
			<h2>اعتماد مشتریان، بزرگ‌ترین سرمایه ماست</h2>
		</div>

		<div class="grid grid--3">
			<?php while ( $q->have_posts() ) : $q->the_post(); ?>
				<figure class="review reveal" style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
					<blockquote class="review__quote"><?php echo esc_html( tc_field( 'quote' ) ); ?></blockquote>
					<figcaption class="review__author">
						<span class="avatar"><?php echo esc_html( tc_initials( get_the_title() ) ); ?></span>
						<span>
							<strong><?php the_title(); ?></strong>
							<span><?php echo esc_html( tc_field( 'author_role' ) . ' - ' . tc_field( 'company' ) ); ?></span>
						</span>
					</figcaption>
				</figure>
				<?php $i++; ?>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>