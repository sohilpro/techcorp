<?php
get_header();

while ( have_posts() ) :
	the_post();
	$id   = get_the_ID();
	$cats = get_the_category();
	$tags = get_the_tags();

	get_template_part( 'template-parts/page-header', null, [
		'title'    => get_the_title(),
		'subtitle' => tc_post_date() . '  •  ' . ( $cats ? $cats[0]->name . '  •  ' : '' ) . tc_reading_time(),
	] );
	?>
	<section class="section">
		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="project-hero"><?php the_post_thumbnail( 'large', [ 'fetchpriority' => 'high', 'loading' => 'eager' ] ); ?></div>
			<?php endif; ?>

			<article class="entry-content"><?php the_content(); ?></article>

			<?php if ( $tags ) : ?>
				<div class="tags tags--spaced">
					<?php foreach ( $tags as $t ) : ?>
						<a class="tag" href="<?php echo esc_url( get_tag_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="author-box">
				<span class="avatar">نت</span>
				<div>
					<strong>تیم نکسا‌تک</strong>
					<p>مهندسان و طراحان نکسا‌تک درباره تجربه‌های فنی‌شان می‌نویسند.</p>
				</div>
			</div>

			<?php
			the_post_navigation( [
				'prev_text' => '<span>مقاله قبلی</span> %title',
				'next_text' => '<span>مقاله بعدی</span> %title',
			] );
			?>
		</div>
	</section>

	<?php
	$related = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'post__not_in'   => [ $id ],
		'category__in'   => wp_get_post_categories( $id ),
		'no_found_rows'  => true,
	] );
	if ( $related->have_posts() ) :
		?>
		<section class="section section--surface">
			<div class="container">
				<div class="section-head reveal"><h2>مقاله‌های مرتبط</h2></div>
				<div class="grid grid--3">
					<?php
					$i = 0;
					while ( $related->have_posts() ) {
						$related->the_post();
						get_template_part( 'template-parts/post-card', null, [ 'index' => $i++ ] );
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