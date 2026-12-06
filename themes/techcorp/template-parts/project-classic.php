<?php
$id    = get_the_ID();
$cats  = get_the_terms( $id, 'project_category' );
$techs = get_the_terms( $id, 'project_tech' );
$url   = (string) tc_field( 'project_url' );
$year  = tc_field( 'year' );
?>
<section class="section">
	<div class="container layout">
		<article class="entry-content">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="project-hero"><?php the_post_thumbnail( 'large', [ 'fetchpriority' => 'high', 'loading' => 'eager' ] ); ?></div>
			<?php endif; ?>
			<?php the_content(); ?>
		</article>

		<aside class="sidebar">
			<div class="side-card">
				<h3>اطلاعات پروژه</h3>
				<dl class="meta-list">
					<?php if ( tc_field( 'client' ) ) : ?>
						<div><dt>مشتری</dt><dd><?php echo esc_html( tc_field( 'client' ) ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $year ) : ?>
						<div><dt>سال اجرا</dt><dd><?php echo esc_html( tc_fa_digits( $year ) ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
						<div>
							<dt>دسته‌بندی</dt>
							<dd><?php echo wp_kses_post( implode( '، ', array_map( fn( $t ) => '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>', $cats ) ) ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $url ) : ?>
						<div><dt>وب‌سایت</dt><dd><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">مشاهده</a></dd></div>
					<?php endif; ?>
				</dl>
				<?php if ( $techs && ! is_wp_error( $techs ) ) : ?>
					<div class="tags tags--spaced">
						<?php foreach ( $techs as $t ) : ?>
							<a class="tag" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( tc_field( 'stat_value' ) ) : ?>
				<div class="side-card side-card--dark">
					<span class="result__value"><?php echo esc_html( tc_field( 'stat_value' ) ); ?></span>
					<span><?php echo esc_html( tc_field( 'stat_label' ) ); ?></span>
				</div>
			<?php endif; ?>
		</aside>
	</div>
</section>

<?php
$related = new WP_Query( [
	'post_type'      => 'project',
	'posts_per_page' => 3,
	'post__not_in'   => [ $id ],
	'no_found_rows'  => true,
] );
if ( $related->have_posts() ) :
	?>
	<section class="section section--surface">
		<div class="container">
			<div class="section-head reveal"><h2>پروژه‌های دیگر</h2></div>
			<div class="grid grid--3">
				<?php
				$i = 0;
				while ( $related->have_posts() ) {
					$related->the_post();
					get_template_part( 'template-parts/project-card', null, [ 'index' => $i++ ] );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>