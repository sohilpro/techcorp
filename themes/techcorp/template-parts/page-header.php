<?php
$title    = $args['title'] ?? get_the_title();
$subtitle = $args['subtitle'] ?? '';
?>
<section class="page-header">
	<div class="container">
		<?php tc_breadcrumbs( $title ); ?>
		<h1 class="page-header__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $subtitle ) : ?>
			<p class="page-header__text"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>