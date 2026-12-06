<?php
/**
 * اجرا: docker compose run --rm wpcli eval-file /tools/seed.php
 * چندباره قابل اجراست. توجه: محتوای نمونه پروژه‌ها و خدمات را دوباره بازنویسی می‌کند.
 */

/* ================= ابزارهای کمکی ================= */

function tc_find( string $type, string $title ): ?int {
	$ids = get_posts( [
		'post_type' => $type, 'title' => $title, 'post_status' => 'any',
		'numberposts' => 1, 'fields' => 'ids',
	] );
	return $ids ? (int) $ids[0] : null;
}

function tc_ensure( string $type, string $title, array $args = [], array $meta = [], array $terms = [] ): int {
	$id = tc_find( $type, $title );
	if ( $id ) {
		if ( $args ) {
			wp_update_post( array_merge( [ 'ID' => $id ], $args ) );
		}
	} else {
		$id = wp_insert_post( array_merge( [
			'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish',
		], $args ) );
	}
	foreach ( $meta as $key => $value ) {
		function_exists( 'update_field' ) ? update_field( $key, $value, $id ) : update_post_meta( $id, $key, $value );
	}
	foreach ( $terms as $taxonomy => $names ) {
		wp_set_object_terms( $id, $names, $taxonomy );
	}
	return $id;
}

function tc_project_content( string $title ): string {
	return "<p>«{$title}» یکی از پروژه‌هایی است که تیم نکسا‌تک با رویکرد مهندسی دقیق و همکاری نزدیک با مشتری اجرا کرد.</p>"
		. '<h2>چالش</h2><p>سامانه‌های قدیمی، پراکندگی داده‌ها و نبود دید یکپارچه، سرعت تصمیم‌گیری را کاهش داده بود. هدف، ساخت زیرساختی مقیاس‌پذیر و قابل اتکا بود.</p>'
		. '<h2>راهکار</h2><p>پس از تحلیل نیازمندی‌ها، معماری ماژولار طراحی شد و توسعه در اسپرینت‌های کوتاه با تحویل مرحله‌ای انجام گرفت. تست خودکار و استقرار پیوسته از ابتدا بخشی از فرآیند بود.</p>'
		. '<h2>نتیجه</h2><p>پروژه در موعد مقرر تحویل شد و بهبود چشمگیری در شاخص‌های کلیدی کسب‌وکار ایجاد کرد.</p>';
}

function tc_service_content( string $title ): string {
	return "<p>در بخش «{$title}»، تیم ما از مرحله تحلیل تا استقرار و پشتیبانی همراه شما خواهد بود.</p>"
		. '<h2>فرآیند همکاری</h2><p>کار با جلسه کشف نیازمندی‌ها آغاز می‌شود، سپس معماری و نقشه راه فنی ارائه می‌گردد و اجرا در مراحل کوتاه و قابل‌اندازه‌گیری پیش می‌رود.</p>'
		. '<h2>چرا این خدمت؟</h2><p>تمرکز ما بر کیفیت کد، امنیت و مقیاس‌پذیری است تا سرمایه‌گذاری فناوری شما در بلندمدت بازدهی داشته باشد.</p>'
		. '<h2>خروجی‌ها</h2><p>مستندات کامل، کد تمیز و تست‌شده، و آموزش تیم شما برای مدیریت راهکار پس از تحویل.</p>';
}

/* ---------- ساخت تصویر نمونه با GD ---------- */

function tc_gradient( $im, int $w, int $h, int $c1, int $c2 ): void {
	[ $r1, $g1, $b1 ] = [ ( $c1 >> 16 ) & 255, ( $c1 >> 8 ) & 255, $c1 & 255 ];
	[ $r2, $g2, $b2 ] = [ ( $c2 >> 16 ) & 255, ( $c2 >> 8 ) & 255, $c2 & 255 ];
	for ( $y = 0; $y < $h; $y++ ) {
		$t   = $y / ( $h - 1 );
		$col = imagecolorallocate( $im, (int) ( $r1 + ( $r2 - $r1 ) * $t ), (int) ( $g1 + ( $g2 - $g1 ) * $t ), (int) ( $b1 + ( $b2 - $b1 ) * $t ) );
		imageline( $im, 0, $y, $w, $y, $col );
	}
}

function tc_make_image( string $kind, int $n ): string {
	$palettes = [ [ 0x0b1220, 0x1e3a8a ], [ 0x0f172a, 0x0e7490 ], [ 0x1e1b4b, 0x2563eb ], [ 0x0b1220, 0x0369a1 ] ];
	[ $c1, $c2 ] = $palettes[ $n % count( $palettes ) ];

	$avatar = 'avatar' === $kind;
	$w      = $avatar ? 600 : 1200;
	$h      = $avatar ? 600 : 800;
	$im     = imagecreatetruecolor( $w, $h );
	imagealphablending( $im, true );
	tc_gradient( $im, $w, $h, $c1, $c2 );

	$figure = imagecolorallocatealpha( $im, 255, 255, 255, 70 );
	$white  = imagecolorallocatealpha( $im, 255, 255, 255, 105 );
	$soft   = imagecolorallocatealpha( $im, 255, 255, 255, 118 );
	$cyan   = imagecolorallocatealpha( $im, 34, 211, 238, 40 );
	$blue   = imagecolorallocatealpha( $im, 96, 165, 250, 60 );

	if ( $avatar ) {
		imagefilledellipse( $im, 300, 235, 210, 210, $figure );
		imagefilledellipse( $im, 300, 640, 460, 400, $figure );
	} else {
		imagefilledellipse( $im, 1020, 120, 420, 420, $soft );
		imagefilledellipse( $im, 150, 720, 360, 360, $soft );
		imagefilledrectangle( $im, 160, 130, 1040, 670, $soft );
		imagefilledrectangle( $im, 160, 130, 1040, 180, $white );
		for ( $d = 0; $d < 3; $d++ ) {
			imagefilledellipse( $im, 195 + $d * 28, 155, 14, 14, $cyan );
		}
		$bars = [ 140, 220, 170, 290, 240, 340 ];
		if ( $n % 2 ) {
			$bars = array_reverse( $bars );
		}
		foreach ( $bars as $i => $bar ) {
			$x = 220 + $i * 125;
			imagefilledrectangle( $im, $x, 640 - $bar, $x + 70, 640, $i % 2 ? $blue : $cyan );
		}
	}

	$dir  = wp_upload_dir();
	$file = trailingslashit( $dir['path'] ) . "nexa-{$kind}-{$n}.jpg";
	imagejpeg( $im, $file, 88 );
	imagedestroy( $im );
	return $file;
}

function tc_set_image( int $post_id, string $kind, int $n ): void {
	if ( has_post_thumbnail( $post_id ) || ! function_exists( 'imagecreatetruecolor' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$file = tc_make_image( $kind, $n );
	$att  = wp_insert_attachment( [
		'post_mime_type' => 'image/jpeg',
		'post_title'     => basename( $file, '.jpg' ),
		'post_status'    => 'inherit',
	], $file, $post_id );
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $file ) );
	set_post_thumbnail( $post_id, $att );
}

/* ================= صفحه‌ها ================= */
update_option( 'blogname', 'نکسا‌تک' );
update_option( 'blogdescription', 'راهکارهای نرم‌افزاری، ابری و هوش مصنوعی برای سازمان‌ها' );

$home    = tc_ensure( 'page', 'خانه' );
$about   = tc_ensure( 'page', 'درباره ما', [ 'post_name' => 'about' ], [
	'seo_description' => 'با تیم نکسا‌تک آشنا شوید؛ مهندسان و طراحانی که نرم‌افزار، زیرساخت ابری و هوش مصنوعی سازمانی می‌سازند.',
] );
$contact = tc_ensure( 'page', 'تماس با ما', [ 'post_name' => 'contact' ], [
	'seo_description' => 'برای مشاوره رایگان پروژه نرم‌افزاری، ابری یا هوش مصنوعی با نکسا‌تک تماس بگیرید.',
] );
$blog    = tc_ensure( 'page', 'وبلاگ', [ 'post_name' => 'blog' ] );

/* ================= خدمات ================= */
$services = [
	[ 'توسعه نرم‌افزار سفارشی', 'طراحی و توسعه سامانه‌های سازمانی، پنل‌های مدیریتی و اپلیکیشن‌های وب و موبایل.', "معماری مقیاس‌پذیر\nرابط کاربری مدرن\nپشتیبانی بلندمدت" ],
	[ 'رایانش ابری و DevOps', 'استقرار، مانیتورینگ و خودکارسازی زیرساخت با رویکرد CI/CD و کانتینرها.', "Docker و Kubernetes\nپایپ‌لاین CI/CD\nمانیتورینگ ۲۴/۷" ],
	[ 'هوش مصنوعی و داده', 'تحلیل داده، مدل‌های یادگیری ماشین و دستیارهای هوشمند متناسب با کسب‌وکار شما.', "پردازش زبان فارسی\nداشبوردهای تحلیلی\nیکپارچه‌سازی API" ],
	[ 'امنیت و مشاوره فنی', 'ارزیابی امنیتی، مشاوره معماری و بهینه‌سازی عملکرد سامانه‌های موجود.', "تست نفوذ\nبازبینی کد\nبهینه‌سازی سرعت" ],
];
foreach ( $services as $i => $s ) {
	tc_ensure( 'service', $s[0],
		[ 'post_excerpt' => $s[1], 'post_content' => tc_service_content( $s[0] ), 'menu_order' => $i ],
		[ 'service_features' => $s[2] ]
	);
}

/* ================= پروژه‌ها ================= */
$projects = [
	[ 'پلتفرم مدیریت ناوگان هوشمند', 'نرم‌افزار سازمانی', [ 'Laravel', 'React', 'AWS' ], 'نیک‌ترابر', 1403, '۴۰٪', 'کاهش هزینه‌های عملیاتی', 'سامانه رصد لحظه‌ای ناوگان با گزارش‌های تحلیلی.' ],
	[ 'سامانه تحلیل داده فروشگاه زنجیره‌ای', 'هوش مصنوعی', [ 'Python', 'AWS' ], 'آریا مارکت', 1402, '۲.۵ برابر', 'افزایش دقت پیش‌بینی فروش', 'مدل پیش‌بینی تقاضا و داشبورد مدیریتی.' ],
	[ 'مهاجرت زیرساخت به ابر', 'رایانش ابری', [ 'Docker', 'AWS' ], 'فناوران پارس', 1403, '۹۹.۹٪', 'آپ‌تایم پس از مهاجرت', 'انتقال بدون وقفه سرویس‌ها به معماری کانتینری.' ],
];
foreach ( $projects as $i => $p ) {
	$id = tc_ensure( 'project', $p[0],
		[ 'post_excerpt' => $p[7], 'post_content' => tc_project_content( $p[0] ) ],
		[ 'client' => $p[3], 'year' => $p[4], 'stat_value' => $p[5], 'stat_label' => $p[6], 'result_summary' => $p[7] ],
		[ 'project_category' => [ $p[1] ], 'project_tech' => $p[2] ]
	);
	tc_set_image( $id, 'project', $i );
}

/* ================= تیم ================= */
$team = [
	[ 'سارا احمدی', 'مدیرعامل' ],
	[ 'امیر رضایی', 'مدیر فنی (CTO)' ],
	[ 'نگار کریمی', 'سرپرست طراحی محصول' ],
	[ 'پیمان صادقی', 'مهندس ارشد DevOps' ],
];
foreach ( $team as $i => $m ) {
	$id = tc_ensure( 'team_member', $m[0], [ 'menu_order' => $i ], [ 'position' => $m[1] ] );
	tc_set_image( $id, 'avatar', $i );
}

/* ================= نظرات ================= */
$reviews = [
	[ 'مهدی نوری', 'تحویل به‌موقع و کیفیت فنی بالا؛ شریک قابل اعتمادی برای ما بودند.', 'مدیر فناوری', 'نیک‌ترابر' ],
	[ 'الهام فرهادی', 'مهاجرت به ابر بدون حتی یک ساعت وقفه انجام شد.', 'مدیر عملیات', 'فناوران پارس' ],
	[ 'رضا مرادی', 'داشبوردهای تحلیلی دید کاملاً جدیدی به فروش به ما داد.', 'مدیرعامل', 'آریا مارکت' ],
];
foreach ( $reviews as $r ) {
	tc_ensure( 'testimonial', $r[0], [], [ 'quote' => $r[1], 'author_role' => $r[2], 'company' => $r[3] ] );
}

/* ================= منوها ================= */
function tc_build_menu( string $name, string $location, array $items ): void {
	$old = wp_get_nav_menu_object( $name );
	if ( $old ) {
		wp_delete_nav_menu( $old->term_id );
	}
	$menu_id = wp_create_nav_menu( $name );
	foreach ( $items as $i => $item ) {
		wp_update_nav_menu_item( $menu_id, 0, [
			'menu-item-title'    => $item[0],
			'menu-item-url'      => $item[1],
			'menu-item-status'   => 'publish',
			'menu-item-type'     => 'custom',
			'menu-item-position' => $i + 1,
		] );
	}
	$locations              = get_theme_mod( 'nav_menu_locations', [] );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

tc_build_menu( 'منوی اصلی', 'primary', [
	[ 'خانه', home_url( '/' ) ],
	[ 'درباره ما', get_permalink( $about ) ],
	[ 'خدمات', get_post_type_archive_link( 'service' ) ],
	[ 'نمونه‌کارها', get_post_type_archive_link( 'project' ) ],
	[ 'وبلاگ', get_permalink( $blog ) ],
	[ 'تماس با ما', get_permalink( $contact ) ],
] );

tc_build_menu( 'منوی فوتر', 'footer', [
	[ 'درباره ما', get_permalink( $about ) ],
	[ 'خدمات', get_post_type_archive_link( 'service' ) ],
	[ 'تماس با ما', get_permalink( $contact ) ],
] );

/* ================= وبلاگ ================= */
function tc_post_content( string $title ): string {
	return "<p>در این یادداشت درباره «{$title}» صحبت می‌کنیم و تجربه عملی تیم نکسا‌تک را به اشتراک می‌گذاریم.</p>"
		. '<h2>مسئله چیست؟</h2><p>بیشتر تیم‌ها وقتی با رشد سریع محصول روبه‌رو می‌شوند، تصمیم‌های فنی را عجولانه می‌گیرند و بعدها هزینه‌اش را می‌پردازند.</p>'
		. '<h2>رویکرد پیشنهادی</h2><p>با یک طراحی ساده شروع کنید، معیارهای موفقیت را مشخص کنید و تغییرات را در گام‌های کوچک و قابل‌اندازه‌گیری پیش ببرید.</p>'
		. '<h2>جمع‌بندی</h2><p>تصمیم درست، تصمیمی است که با اندازه تیم، بودجه و اهداف کسب‌وکار شما هم‌خوان باشد.</p>';
}

$blog_posts = [
	[ 'چگونه معماری میکروسرویس را بدون پیچیدگی اضافه شروع کنیم', 'معماری نرم‌افزار', 'راهنمای عملی برای تصمیم‌گیری بین مونولیت و میکروسرویس در پروژه‌های سازمانی.' ],
	[ 'پایپ‌لاین CI/CD مطمئن با Docker', 'DevOps', 'گام‌به‌گام تا یک مسیر استقرار خودکار، تکرارپذیر و قابل اتکا.' ],
	[ 'هوش مصنوعی در پردازش زبان فارسی: چالش‌ها و فرصت‌ها', 'هوش مصنوعی', 'نگاهی به مسائل واقعی ساخت دستیارهای هوشمند فارسی‌زبان.' ],
	[ 'چک‌لیست امنیت برای اپلیکیشن‌های وب', 'امنیت', 'مواردی که پیش از انتشار هر سامانه وب باید بررسی کنید.' ],
	[ 'هزینه‌های پنهان مهاجرت به ابر', 'رایانش ابری', 'آنچه پیش از مهاجرت زیرساخت باید در برآورد هزینه لحاظ شود.' ],
	[ 'چرا کد تمیز در بلندمدت ارزان‌تر تمام می‌شود', 'معماری نرم‌افزار', 'نگاهی کسب‌وکاری به ارزش خوانایی و تست‌پذیری کد.' ],
];
foreach ( $blog_posts as $i => $p ) {
	$id = tc_ensure( 'post', $p[0],
		[
			'post_excerpt' => $p[2],
			'post_content' => tc_post_content( $p[0] ),
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '2026-11-28 10:00:00' ) - $i * 6 * DAY_IN_SECONDS ),
		],
		[],
		[ 'category' => [ $p[1] ] ]
	);
	tc_set_image( $id, 'post', $i );
}

flush_rewrite_rules();
WP_CLI::success( 'Seed completed.' );