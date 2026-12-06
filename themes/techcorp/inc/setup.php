<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'techcorp', TC_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', [
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
	] );
	add_theme_support( 'custom-logo', [
		'height'      => 48,
		'width'       => 180,
		'flex-width'  => true,
		'flex-height' => true,
	] );

	register_nav_menus( [
		'primary' => 'منوی اصلی',
		'footer'  => 'منوی فوتر',
	] );

	add_image_size( 'tc-card', 720, 480, true );
	add_image_size( 'tc-hero', 1600, 900, true );
} );

// حذف اسکریپت‌های اضافه (بهینه‌سازی)
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

// تعداد و ترتیب آیتم‌ها در آرشیوها
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'service' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', 'menu_order' );
		$q->set( 'order', 'ASC' );
	}
	if ( $q->is_post_type_archive( 'project' ) || $q->is_tax( [ 'project_category', 'project_tech' ] ) ) {
		$q->set( 'posts_per_page', 9 );
	}
	if ( $q->is_home() || $q->is_category() || $q->is_tag() ) {
		$q->set( 'posts_per_page', 9 );
	}
} );

// حذف پیشوند «دسته:» از عنوان آرشیوها و کوتاه‌سازی خلاصه
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
add_filter( 'excerpt_length', fn() => 28 );
add_filter( 'excerpt_more', fn() => '…' );