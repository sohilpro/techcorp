<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( ! file_exists( TC_DIR . '/assets/fonts/Vazirmatn.woff2' ) ) {
		return;
	}
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( TC_URI . '/assets/fonts/Vazirmatn.woff2' )
	);
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	$styles = [
		'tc-main'     => 'css/main.css',
		'tc-sections' => 'css/sections.css',
		'tc-inner'    => 'css/inner.css',
		'tc-pages'    => 'css/pages.css',
		'tc-design'   => 'css/design.css',
	];

	$prev = [];
	foreach ( $styles as $handle => $rel ) {
		$path = TC_DIR . '/assets/' . $rel;
		if ( ! file_exists( $path ) ) {
			error_log( 'TechCorp: missing asset ' . $rel );
			continue;
		}
		wp_enqueue_style( $handle, TC_URI . '/assets/' . $rel, $prev, filemtime( $path ) );
		$prev = [ $handle ];
	}

	// اسکریپت‌ها: [مسیر، وابستگی‌ها]
	$has_lenis = file_exists( TC_DIR . '/assets/vendor/lenis.min.js' );
	$scripts   = [ 'tc-main' => [ 'js/main.js', [] ] ];
	if ( $has_lenis ) {
		$scripts['tc-lenis'] = [ 'vendor/lenis.min.js', [] ];
	}
	$scripts['tc-scroll-fx'] = [ 'js/scroll-fx.js', $has_lenis ? [ 'tc-lenis' ] : [] ];
	$scripts['tc-cursor'] = [ 'js/cursor.js', [] ];
	if ( is_singular( 'project' ) ) {
		$scripts['tc-case-study'] = [ 'js/case-study.js', [] ];
	}
	if ( is_page( 'contact' ) ) {
		$scripts['tc-contact'] = [ 'js/contact.js', [] ];
	}

	foreach ( $scripts as $handle => [ $rel, $deps ] ) {
		$path = TC_DIR . '/assets/' . $rel;
		if ( ! file_exists( $path ) ) {
			error_log( 'TechCorp: missing asset ' . $rel );
			continue;
		}
		wp_enqueue_script( $handle, TC_URI . '/assets/' . $rel, $deps, filemtime( $path ), [
			'strategy'  => 'defer',
			'in_footer' => true,
		] );
	}
} );