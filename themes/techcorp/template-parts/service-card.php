<?php
$i        = (int) ( $args['index'] ?? 0 );
$fallback = [ 'code', 'cloud', 'cpu', 'shield' ];
$svg      = (string) tc_field( 'service_icon' );
$features = array_filter( array_map( 'trim', preg_split( '/\R/u', (string) tc_field( 'service_features' ) ) ) );
?>
<article class="service-card reveal" style="--d:<?php echo esc_attr( ( $i % 4 ) * 0.08 ); ?>s">
	<div class="service-card__icon">
		<?php echo $svg ? tc_kses_svg( $svg ) : tc_icon( $fallback[ $i % 4 ], 28 ); // phpcs:ignore ?>
	</div>
	<h3><?php the_title(); ?></h3>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php if ( $features ) : ?>
		<ul class="service-card__list">
			<?php foreach ( array_slice( $features, 0, 3 ) as $f ) : ?>
				<li><?php echo tc_icon( 'check', 16 ); // phpcs:ignore ?><?php echo esc_html( $f ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<a class="service-card__more" href="<?php the_permalink(); ?>">اطلاعات بیشتر <?php echo tc_icon( 'arrow-left', 18 ); // phpcs:ignore ?></a>
</article>