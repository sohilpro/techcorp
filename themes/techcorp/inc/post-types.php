<?php
defined( 'ABSPATH' ) || exit;

function tc_labels( string $singular, string $plural ): array {
	return [
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'all_items'          => "همه $plural",
		'add_new'            => 'افزودن جدید',
		'add_new_item'       => "افزودن $singular جدید",
		'edit_item'          => "ویرایش $singular",
		'new_item'           => "$singular جدید",
		'view_item'          => "مشاهده $singular",
		'search_items'       => "جستجوی $plural",
		'not_found'          => 'موردی یافت نشد',
		'not_found_in_trash' => 'در زباله‌دان موردی نیست',
	];
}

add_action( 'init', function () {

	// خدمات
	register_post_type( 'service', [
		'labels'        => tc_labels( 'خدمت', 'خدمات' ),
		'public'        => true,
		'has_archive'   => 'services',
		'rewrite'       => [ 'slug' => 'services', 'with_front' => false ],
		'menu_icon'     => 'dashicons-admin-tools',
		'menu_position' => 20,
		'show_in_rest'  => true,
		'supports'      => [ 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ],
	] );

	// نمونه پروژه‌ها
	register_post_type( 'project', [
		'labels'        => tc_labels( 'پروژه', 'پروژه‌ها' ),
		'public'        => true,
		'has_archive'   => 'projects',
		'rewrite'       => [ 'slug' => 'projects', 'with_front' => false ],
		'menu_icon'     => 'dashicons-portfolio',
		'menu_position' => 21,
		'show_in_rest'  => true,
		'supports'      => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
	] );

	// اعضای تیم (صفحه تکی ندارد؛ فقط داده برای نمایش در قالب)
	register_post_type( 'team_member', [
		'labels'             => tc_labels( 'عضو تیم', 'تیم' ),
		'public'             => false,
		'show_ui'            => true,
		'publicly_queryable' => false,
		'menu_icon'          => 'dashicons-groups',
		'menu_position'      => 22,
		'show_in_rest'       => true,
		'supports'           => [ 'title', 'thumbnail', 'page-attributes' ],
	] );

	// نظرات مشتریان
	register_post_type( 'testimonial', [
		'labels'             => tc_labels( 'نظر مشتری', 'نظرات مشتریان' ),
		'public'             => false,
		'show_ui'            => true,
		'publicly_queryable' => false,
		'menu_icon'          => 'dashicons-format-quote',
		'menu_position'      => 23,
		'show_in_rest'       => true,
		'supports'           => [ 'title', 'thumbnail' ],
	] );

	// دسته‌بندی پروژه (سلسله‌مراتبی)
	register_taxonomy( 'project_category', 'project', [
		'labels'       => tc_labels( 'دسته‌بندی', 'دسته‌بندی‌ها' ),
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => [ 'slug' => 'project-category' ],
		'show_in_rest' => true,
		'show_admin_column' => true,
	] );

	// تکنولوژی‌های استفاده‌شده
	register_taxonomy( 'project_tech', 'project', [
		'labels'       => tc_labels( 'تکنولوژی', 'تکنولوژی‌ها' ),
		'hierarchical' => false,
		'public'       => true,
		'rewrite'      => [ 'slug' => 'tech' ],
		'show_in_rest' => true,
		'show_admin_column' => true,
	] );
} );

// با فعال‌سازی قالب، پیوندهای یکتا بازسازی شوند
add_action( 'after_switch_theme', 'flush_rewrite_rules' );