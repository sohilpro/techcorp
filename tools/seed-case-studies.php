<?php
/**
 * اجرا (بعد از seed.php): docker compose run --rm wpcli eval-file /tools/seed-case-studies.php
 * چندباره قابل اجراست.
 */
require_once ABSPATH . 'wp-admin/includes/image.php';

function tcs_find_project( string $title ): ?int {
	$ids = get_posts( [ 'post_type' => 'project', 'title' => $title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ] );
	return $ids ? (int) $ids[0] : null;
}

function tcs_set( int $id, string $key, $value ): void {
	function_exists( 'update_field' ) ? update_field( $key, $value, $id ) : update_post_meta( $id, $key, $value );
}

function tcs_lines( array $rows ): string {
	return implode( "\n", array_map( fn( $r ) => implode( ' | ', $r ), $rows ) );
}

/** اسکرین‌شات داشبورد نمونه با GD */
function tcs_shot( int $n ): string {
	$w = 1400;
	$h = 900;
	$palettes = [ [ 0x0b1220, 0x172554 ], [ 0x0f172a, 0x134e4a ], [ 0x1e1b4b, 0x312e81 ], [ 0x0b1220, 0x0c4a6e ], [ 0x111827, 0x3b0764 ] ];
	[ $c1, $c2 ] = $palettes[ $n % count( $palettes ) ];

	$im = imagecreatetruecolor( $w, $h );
	imagealphablending( $im, true );
	for ( $y = 0; $y < $h; $y++ ) {
		$t = $y / ( $h - 1 );
		$ch = static fn( int $shift ): int => (int) ( ( ( $c1 >> $shift ) & 255 ) + ( ( ( $c2 >> $shift ) & 255 ) - ( ( $c1 >> $shift ) & 255 ) ) * $t );
		imageline( $im, 0, $y, $w, $y, imagecolorallocate( $im, $ch( 16 ), $ch( 8 ), $ch( 0 ) ) );
	}

	$panel = imagecolorallocatealpha( $im, 255, 255, 255, 112 );
	$soft  = imagecolorallocatealpha( $im, 255, 255, 255, 120 );
	$cyan  = imagecolorallocatealpha( $im, 34, 211, 238, 35 );
	$viol  = imagecolorallocatealpha( $im, 167, 139, 250, 30 );

	imagefilledrectangle( $im, 60, 60, 260, $h - 60, $panel );
	for ( $i = 0; $i < 6; $i++ ) {
		imagefilledrectangle( $im, 90, 110 + $i * 70, 230, 138 + $i * 70, ( $i === $n % 6 ) ? $cyan : $soft );
	}
	imagefilledrectangle( $im, 290, 60, $w - 60, 120, $panel );
	for ( $i = 0; $i < 3; $i++ ) {
		$x = 290 + $i * 358;
		imagefilledrectangle( $im, $x, 150, $x + 330, 310, $panel );
		imagefilledrectangle( $im, $x + 28, 180, $x + 28 + 80 + ( ( $n + $i ) % 3 ) * 50, 202, $cyan );
		imagefilledrectangle( $im, $x + 28, 238, $x + 210, 276, $soft );
	}
	imagefilledrectangle( $im, 290, 340, $w - 60, $h - 60, $panel );

	imagesetthickness( $im, 6 );
	$px = 340;
	$py = $h - 140;
	for ( $i = 1; $i <= 9; $i++ ) {
		$x = 340 + $i * 110;
		$y = $h - 150 - (int) ( 40 + $i * 26 + sin( ( $i + $n ) * 0.9 ) * 55 );
		imageline( $im, $px, $py, $x, $y, $viol );
		$px = $x;
		$py = $y;
	}

	$dir  = wp_upload_dir();
	$file = trailingslashit( $dir['path'] ) . "nexa-shot-{$n}.jpg";
	imagejpeg( $im, $file, 86 );
	imagedestroy( $im );
	return $file;
}

function tcs_attach( string $file, int $parent ): int {
	$att = wp_insert_attachment( [
		'post_mime_type' => 'image/jpeg',
		'post_title'     => basename( $file, '.jpg' ),
		'post_status'    => 'inherit',
	], $file, $parent );
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $file ) );
	return (int) $att;
}

$cases = [
	[
		'title'     => 'پلتفرم مدیریت ناوگان هوشمند',
		'role'      => 'طراحی محصول، توسعه و استقرار',
		'duration'  => '۶ ماه',
		'overview'  => 'نکسا‌تک برای یک شرکت حمل‌ونقل با بیش از ۸۰۰ خودرو، پلتفرم رصد و مدیریت ناوگان را از صفر طراحی و پیاده‌سازی کرد.',
		'challenge' => 'ناوگان بیش از ۸۰۰ خودرو با سامانه‌های پراکنده و گزارش‌های دستی مدیریت می‌شد. نبود دید لحظه‌ای باعث مصرف سوخت بالا، توقف‌های ناخواسته و تصمیم‌گیری دیرهنگام بود.',
		'solution'  => 'یک پلتفرم یکپارچه با رصد زنده GPS، موتور قوانین هشدار و داشبورد تحلیلی ساختیم. معماری رویدادمحور پردازش هزاران پیام در ثانیه را ممکن کرد و اپلیکیشن موبایل رانندگان گزارش‌ها را خودکار کرد.',
		'result'    => 'هزینه‌های عملیاتی در شش ماه نخست ۴۰٪ کاهش یافت و زمان تهیه گزارش‌های مدیریتی از چند روز به چند ثانیه رسید.',
		'timeline'  => [
			[ 'کشف و تحلیل', 'هفته ۱ تا ۴', 'مصاحبه با مدیران و رانندگان، نقشه فرآیندها و تعریف شاخص‌های موفقیت.' ],
			[ 'طراحی و نمونه‌سازی', 'هفته ۵ تا ۸', 'طراحی تجربه کاربری، معماری سامانه و نمونه اولیه قابل تست.' ],
			[ 'توسعه و یکپارچه‌سازی', 'هفته ۹ تا ۲۰', 'توسعه اسپرینتی، اتصال به GPS و سامانه‌های داخلی مشتری.' ],
			[ 'استقرار و پشتیبانی', 'هفته ۲۱ تا ۲۶', 'آموزش تیم، استقرار تدریجی و پایش پس از انتشار.' ],
		],
		'kpis'      => [ [ '40', '٪', 'کاهش هزینه‌های عملیاتی' ], [ '3.2', 'برابر', 'سرعت تهیه گزارش' ], [ '99.9', '٪', 'دسترس‌پذیری سامانه' ] ],
		'chart'     => [ 'هزینه عملیاتی ماهانه', 'میلیون تومان', [ [ 'ماه ۱', '820' ], [ 'ماه ۲', '790' ], [ 'ماه ۳', '700' ], [ 'ماه ۴', '640' ], [ 'ماه ۵', '560' ], [ 'ماه ۶', '490' ] ] ],
		'quote'     => [ 'تیم نکسا‌تک فقط نرم‌افزار تحویل نداد؛ فرآیند ما را فهمید و بهتر کرد.', 'مهدی نوری، مدیر فناوری نیک‌ترابر' ],
	],
	[
		'title'     => 'سامانه تحلیل داده فروشگاه زنجیره‌ای',
		'role'      => 'تحلیل داده، مدل‌سازی و داشبورد',
		'duration'  => '۴ ماه',
		'overview'  => 'سامانه پیش‌بینی تقاضا و پیشنهاد سفارش خودکار برای یک زنجیره فروشگاهی با ده‌ها شعبه.',
		'challenge' => 'پیش‌بینی تقاضا با اکسل و تجربه فردی انجام می‌شد؛ کمبود یا انباشت کالا در شعبه‌ها هزینه سنگینی ایجاد می‌کرد.',
		'solution'  => 'داده‌های فروش، فصل و تخفیف‌ها را یکپارچه کردیم و مدل پیش‌بینی را برای هر شعبه و دسته کالا آموزش دادیم. نتایج در داشبورد مدیریتی و در قالب پیشنهاد سفارش خودکار نمایش داده می‌شود.',
		'result'    => 'دقت پیش‌بینی ۲٫۵ برابر شد و ضایعات موجودی به‌طور محسوسی کاهش یافت.',
		'timeline'  => [
			[ 'پاک‌سازی و یکپارچه‌سازی داده', 'هفته ۱ تا ۴', 'جمع‌آوری داده‌های پراکنده فروش و ساخت انبار داده واحد.' ],
			[ 'مدل‌سازی و اعتبارسنجی', 'هفته ۵ تا ۹', 'آموزش مدل‌های پیش‌بینی و مقایسه با داده تاریخی.' ],
			[ 'داشبورد و پیشنهاد سفارش', 'هفته ۱۰ تا ۱۴', 'طراحی داشبورد مدیریتی و موتور پیشنهاد سفارش.' ],
			[ 'پایلوت و استقرار', 'هفته ۱۵ تا ۱۷', 'اجرای آزمایشی در چند شعبه و استقرار در کل زنجیره.' ],
		],
		'kpis'      => [ [ '2.5', 'برابر', 'افزایش دقت پیش‌بینی' ], [ '18', '٪', 'کاهش ضایعات موجودی' ], [ '45', 'روز', 'تحویل نسخه اولیه' ] ],
		'chart'     => [ 'دقت پیش‌بینی تقاضا', '٪', [ [ 'ماه ۱', '61' ], [ 'ماه ۲', '68' ], [ 'ماه ۳', '74' ], [ 'ماه ۴', '81' ], [ 'ماه ۵', '86' ], [ 'ماه ۶', '91' ] ] ],
		'quote'     => [ 'برای اولین بار قبل از شروع فصل می‌دانستیم چه چیزی را چقدر سفارش دهیم.', 'رضا مرادی، مدیرعامل آریا مارکت' ],
	],
	[
		'title'     => 'مهاجرت زیرساخت به ابر',
		'role'      => 'معماری ابری و DevOps',
		'duration'  => '۳ ماه',
		'overview'  => 'انتقال کامل سرویس‌های یک شرکت فناوری از سرورهای فیزیکی به معماری کانتینری روی ابر، بدون توقف سرویس.',
		'challenge' => 'سرورهای فیزیکی قدیمی، استقرار دستی و نبود مقیاس‌پذیری باعث کندی سرویس در ساعات اوج و توقف‌های مکرر شده بود.',
		'solution'  => 'سرویس‌ها را کانتینری کردیم، زیرساخت را با کد (IaC) تعریف کردیم و پایپ‌لاین استقرار پیوسته ساختیم. مهاجرت مرحله‌ای و با استراتژی Blue/Green انجام شد تا هیچ وقفه‌ای در سرویس رخ ندهد.',
		'result'    => 'سرویس بدون حتی یک دقیقه توقف منتقل شد و هزینه زیرساخت ۶۲٪ کمتر شد.',
		'timeline'  => [
			[ 'ارزیابی و برنامه‌ریزی', 'هفته ۱ تا ۲', 'بررسی وابستگی‌ها، تعیین ترتیب مهاجرت و طراحی معماری هدف.' ],
			[ 'کانتینری‌سازی', 'هفته ۳ تا ۵', 'بسته‌بندی سرویس‌ها با Docker و تست در محیط آزمایشی.' ],
			[ 'ساخت زیرساخت و CI/CD', 'هفته ۶ تا ۹', 'تعریف زیرساخت با کد و ساخت پایپ‌لاین استقرار خودکار.' ],
			[ 'مهاجرت Blue/Green', 'هفته ۱۰ تا ۱۲', 'انتقال تدریجی ترافیک و پایش لحظه‌ای تا قطع کامل سرورهای قدیمی.' ],
		],
		'kpis'      => [ [ '99.9', '٪', 'آپ‌تایم پس از مهاجرت' ], [ '62', '٪', 'کاهش هزینه زیرساخت' ], [ '0', 'دقیقه', 'توقف سرویس در مهاجرت' ] ],
		'chart'     => [ 'میانگین زمان پاسخ سرویس', 'میلی‌ثانیه', [ [ 'ماه ۱', '480' ], [ 'ماه ۲', '410' ], [ 'ماه ۳', '320' ], [ 'ماه ۴', '240' ], [ 'ماه ۵', '190' ], [ 'ماه ۶', '150' ] ] ],
		'quote'     => [ 'مهاجرتی که فکر می‌کردیم ماه‌ها دردسر داشته باشد، بی‌صدا و کنترل‌شده انجام شد.', 'الهام فرهادی، مدیر عملیات فناوران پارس' ],
	],
];

foreach ( $cases as $ci => $c ) {
	$id = tcs_find_project( $c['title'] );
	if ( ! $id ) {
		WP_CLI::warning( 'Project not found: ' . $c['title'] . ' (run seed.php first)' );
		continue;
	}

	wp_update_post( [ 'ID' => $id, 'post_content' => '<p>' . $c['overview'] . '</p>' ] );

	tcs_set( $id, 'cs_role', $c['role'] );
	tcs_set( $id, 'cs_duration', $c['duration'] );
	tcs_set( $id, 'cs_challenge', $c['challenge'] );
	tcs_set( $id, 'cs_solution', $c['solution'] );
	tcs_set( $id, 'cs_result', $c['result'] );
	tcs_set( $id, 'cs_timeline', tcs_lines( $c['timeline'] ) );
	tcs_set( $id, 'cs_kpis', tcs_lines( $c['kpis'] ) );
	tcs_set( $id, 'cs_chart_title', $c['chart'][0] );
	tcs_set( $id, 'cs_chart_unit', $c['chart'][1] );
	tcs_set( $id, 'cs_chart_data', tcs_lines( $c['chart'][2] ) );
	tcs_set( $id, 'cs_quote', $c['quote'][0] );
	tcs_set( $id, 'cs_quote_author', $c['quote'][1] );

	// تصاویر گالری (فقط اگر قبلاً ساخته نشده باشند)
	$existing = (int) get_post_meta( $id, 'cs_img_1', true );
	if ( ! $existing && function_exists( 'imagecreatetruecolor' ) ) {
		for ( $j = 0; $j < 5; $j++ ) {
			$att = tcs_attach( tcs_shot( $ci * 5 + $j ), $id );
			tcs_set( $id, 'cs_img_' . ( $j + 1 ), $att );
		}
	}
}

WP_CLI::success( 'Case studies seeded.' );