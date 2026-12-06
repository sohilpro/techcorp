<?php
$i        = (int) ( $args['index'] ?? 0 );
$fallback = [ 'cloud', 'cpu', 'code' ];
$cats     = get_the_terms( get_the_ID(), 'project_category' );
$cat      = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
$techs    = get_the_terms( get_the_ID(), 'project_tech' );
?>
<article class="project-card reveal" style="--d:<?php echo esc_attr( ( $i % 3 ) * 0.08 ); ?>s">
	<a class="project-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'tc-card' );
		} else {
			echo tc_icon( $fallback[ $i % 3 ], 56 ); // phpcs:ignore
		}
		?>
		<?php if ( $cat ) : ?><span class="project-card__cat"><?php echo esc_html( $cat ); ?></span><?php endif; ?>
	</a>
	<div class="project-card__body">
		<h3 class="project-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( tc_field( 'stat_value' ) ) : ?>
			<div class="project-card__stat">
				<strong><?php echo esc_html( tc_field( 'stat_value' ) ); ?></strong>
				<span><?php echo esc_html( tc_field( 'stat_label' ) ); ?></span>
			</div>
		<?php endif; ?>
		<?php if ( $techs && ! is_wp_error( $techs ) ) : ?>
			<div class="tags">
				<?php foreach ( $techs as $t ) : ?>
					<span class="tag"><?php echo esc_html( $t->name ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</article>