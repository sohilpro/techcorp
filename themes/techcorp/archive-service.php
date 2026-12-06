<?php
get_header();

get_template_part( 'template-parts/page-header', null, [
	'title'    => 'خدمات',
	'subtitle' => 'از ایده تا استقرار و پشتیبانی؛ راهکارهای فناوری متناسب با اهداف کسب‌وکار شما.',
] );
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--4">
				<?php
				$i = 0;
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/service-card', null, [ 'index' => $i++ ] );
				}
				?>
			</div>
		<?php else : ?>
			<p>خدمتی ثبت نشده است.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/cta' );
get_footer();