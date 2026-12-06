<?php
get_header();

$query = get_search_query();
get_template_part( 'template-parts/page-header', null, [
	'title'    => 'نتایج جستجو',
	'subtitle' => $query ? 'عبارت جستجو: «' . $query . '»' : '',
] );
?>
<section class="section">
	<div class="container container--narrow">
		<?php get_search_form(); ?>

		<?php if ( have_posts() ) : ?>
			<div class="search-results">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="search-item">
						<?php $type = get_post_type_object( get_post_type() ); ?>
						<span class="search-item__type"><?php echo esc_html( $type ? $type->labels->singular_name : '' ); ?></span>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination( [
				'prev_text'          => 'قبلی',
				'next_text'          => 'بعدی',
				'screen_reader_text' => 'صفحه‌بندی',
			] );
			?>
		<?php else : ?>
			<p class="search-empty">نتیجه‌ای پیدا نشد. عبارت دیگری را امتحان کنید.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>