<?php
$is_tax  = is_tax( [ 'project_category', 'project_tech' ] );
$title   = $is_tax ? single_term_title( '', false ) : 'نمونه‌کارها';
$current = is_tax( 'project_category' ) ? get_queried_object_id() : 0;
$terms   = get_terms( [ 'taxonomy' => 'project_category', 'hide_empty' => true ] );

get_template_part( 'template-parts/page-header', null, [
	'title'    => $title,
	'subtitle' => 'مجموعه‌ای از پروژه‌هایی که با افتخار برای مشتریان سازمانی اجرا کرده‌ایم.',
] );
?>
<section class="section">
	<div class="container">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<ul class="filter">
				<li>
					<a class="filter__link <?php echo $is_tax ? '' : 'is-active'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">همه</a>
				</li>
				<?php foreach ( $terms as $t ) : ?>
					<li>
						<a class="filter__link <?php echo $current === $t->term_id ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $t ) ); ?>">
							<?php echo esc_html( $t->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				$i = 0;
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/project-card', null, [ 'index' => $i++ ] );
				}
				?>
			</div>
			<?php
			the_posts_pagination( [
				'mid_size'  => 1,
				'prev_text' => 'قبلی',
				'next_text' => 'بعدی',
				'screen_reader_text' => 'صفحه‌بندی',
			] );
			?>
		<?php else : ?>
			<p>پروژه‌ای در این دسته یافت نشد.</p>
		<?php endif; ?>
	</div>
</section>