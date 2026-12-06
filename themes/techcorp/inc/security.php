<?php
defined( 'ABSPATH' ) || exit;

// هدرهای امنیتی
add_action( 'send_headers', function () {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

// غیرفعال‌سازی XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// جلوگیری از شناسایی نام کاربری‌ها
add_filter( 'rest_endpoints', function ( array $endpoints ): array {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

add_action( 'template_redirect', function () {
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// پیام خطای عمومی در ورود (بدون لو دادن وجود نام کاربری)
add_filter( 'login_errors', fn() => 'نام کاربری یا گذرواژه نادرست است.' );