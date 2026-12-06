<?php
get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, [ 'title' => get_the_title() ] );
	?>
	<section class="section">
		<div class="container container--narrow">
			<article class="entry-content"><?php the_content(); ?></article>
		</div>
	</section>
<?php endwhile;

get_footer();