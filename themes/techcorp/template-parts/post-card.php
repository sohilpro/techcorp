<?php
$i    = (int) ( $args['index'] ?? 0 );
$cats = get_the_category();
?>
<article <?php post_class( 'project-card post-card reveal' ); ?> style="--d:<?php echo esc_attr( ( $i % 3 ) * 0.08 ); ?>s">
	<a class="project-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'tc-card' );
		} else {
			echo tc_icon( 'code', 56 ); // phpcs:ignore
		}
		?>
		<?php if ( $cats ) : ?><span class="project-card__cat"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
	</a>
	<div class="project-card__body">
		<div class="post-meta">
			<span><?php echo esc_html( tc_post_date() ); ?></span>
			<span><?php echo esc_html( tc_reading_time() ); ?></span>
		</div>
		<h3 class="project-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>