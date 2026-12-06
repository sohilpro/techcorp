<?php
$q = new WP_Query( [
	'post_type'      => 'team_member',
	'posts_per_page' => 4,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
] );
if ( ! $q->have_posts() ) {
	return;
}
$i = 0;
?>
<section class="section section--surface" id="team">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="section-head__eyebrow">تیم ما</span>
			<h2>آدم‌هایی که پشت محصولات شما هستند</h2>
		</div>

		<div class="grid grid--4">
			<?php while ( $q->have_posts() ) : $q->the_post(); ?>
				<div class="team-card reveal" style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
					<div class="avatar">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'medium' );
						} else {
							echo esc_html( tc_initials( get_the_title() ) );
						}
						?>
					</div>
					<h3><?php the_title(); ?></h3>
					<p><?php echo esc_html( tc_field( 'position' ) ); ?></p>
				</div>
				<?php $i++; ?>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>