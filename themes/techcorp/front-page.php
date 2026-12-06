<?php
get_header();

$parts = [ 'hero', 'stats', 'manifesto', 'services', 'projects', 'why', 'team', 'testimonials', 'cta' ];
foreach ( $parts as $part ) {
	get_template_part( 'template-parts/home/' . $part );
}

get_footer();