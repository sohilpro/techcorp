<?php
$is_blog  = is_home();
$title    = $is_blog ? 'وبلاگ' : wp_strip_all_tags( get_the_archive_title() );
$subtitle = $is_blog
	? 'مقاله‌ها و یادداشت‌های تیم ما درباره نرم‌افزار، رایانش ابری و هوش مصنوعی.'
	: wp_strip_all_tags( get_the_archive_description() );
$cats     = get_categories( [ 'hide_empty' => true ] );
$current  = is_category() ? get_queried_object_id() : 0;
$blog_url = get_permalink( (int) get_option( 'page_for_posts' ) );

get_template_part( 'template-parts/page-header', null, [ 'title' => $title, 'subtitle' => $subtitle ] );
?>
<section class="section">
	<div class="container">
		<?php if ( $cats ) : ?>
			<ul class="filter">
				<li><a class="filter__link <?php echo $is_blog ? 'is-active' : ''; ?>" href="<?php echo esc_url( $blog_url ); ?>">همه</a></li>
				<?php foreach ( $cats as $c ) : ?>
					<li>
						<a class="filter__link <?php echo $current === $c->term_id ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $c ) ); ?>">
							<?php echo esc_html( $c->name ); ?>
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
					get_template_part( 'template-parts/post-card', null, [ 'index' => $i++ ] );
				}
				?>
			</div>
			<?php
			the_posts_pagination( [
				'mid_size'           => 1,
				'prev_text'          => 'قبلی',
				'next_text'          => 'بعدی',
				'screen_reader_text' => 'صفحه‌بندی',
			] );
			?>
		<?php else : ?>
			<p>مقاله‌ای یافت نشد.</p>
		<?php endif; ?>
	</div>
</section>