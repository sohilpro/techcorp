<?php
defined( 'ABSPATH' ) || exit;

// حذف موارد اضافه از <head>
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );

// استایل/اسکریپت‌هایی که این قالب استفاده نمی‌کند.
// توجه: اگر بعداً از بلوک‌های گوتنبرگ در محتوا استفاده کردی، این بخش را بردار.
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_deregister_script( 'wp-embed' );
	if ( ! is_user_logged_in() ) {
		wp_deregister_style( 'dashicons' );
	}
}, 100 );

// تولید نسخه‌های WebP برای اندازه‌های کوچک‌شده تصاویر
add_filter( 'image_editor_output_format', fn( array $map ): array => array_merge( $map, [
	'image/jpeg' => 'image/webp',
	'image/png'  => 'image/webp',
] ) );