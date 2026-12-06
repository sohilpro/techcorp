<?php
$q = new WP_Query( [
	'post_type'      => 'service',
	'posts_per_page' => 4,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'no_found_rows'  => true,
] );
if ( ! $q->have_posts() ) {
	return;
}
$fallback = [ 'code', 'cloud', 'cpu', 'shield' ];
$i        = 0;
?>
<section class="section" id="services">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="section-head__eyebrow">خدمات ما</span>
			<h2>همه چیزی که برای تحول دیجیتال نیاز دارید</h2>
			<p>از ایده تا استقرار و پشتیبانی؛ راهکارهای ما برای مقیاس‌پذیری و امنیت طراحی شده‌اند.</p>
		</div>

		<div class="bento">
			<?php
			$i = 0;
			while ( $q->have_posts() ) {
				$q->the_post();
				get_template_part( 'template-parts/service-card', null, [ 'index' => $i++ ] );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>