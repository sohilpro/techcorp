<?php
defined( 'ABSPATH' ) || exit;

/** خواندن فیلد ACF (و در صورت نبود ACF، متای معمولی) */
function tc_field( string $name, $post_id = null ) {
	$post_id = $post_id ?: get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $post_id );
	}
	return get_post_meta( $post_id, $name, true );
}

/** تبدیل ارقام انگلیسی به فارسی */
function tc_fa_digits( $value ): string {
	return strtr( (string) $value, [
		'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
		'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
	] );
}

/** حروف اول اسم برای آواتار */
function tc_initials( string $name ): string {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$out   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $p ) {
		$out .= mb_substr( $p, 0, 1 );
	}
	return $out;
}

/** آیکون‌های SVG داخلی قالب */
function tc_icon( string $name, int $size = 24 ): string {
	$icons = [
		'code'       => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
		'cloud'      => '<path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>',
		'cpu'        => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
		'shield'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
		'check'      => '<polyline points="20 6 9 17 4 12"/>',
		'arrow-left' => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
        'mail'   => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
		'phone'  => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'pin'    => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'  => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'search' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
		'users'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'zap'    => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
		'sun'           => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
		'moon'          => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
		'arrow-up'      => '<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>',
		'arrow-up-left' => '<line x1="17" y1="17" x2="7" y2="7"/><polyline points="17 7 7 7 7 17"/>',
		'telegram' => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
	];
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="icon icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$size,
		$icons[ $name ]
	);
}

/** پاک‌سازی کد SVG واردشده در ادمین */
function tc_kses_svg( string $svg ): string {
	$attrs = array_fill_keys( [
		'class', 'width', 'height', 'viewbox', 'fill', 'stroke', 'stroke-width', 'stroke-linecap',
		'stroke-linejoin', 'd', 'x', 'y', 'x1', 'x2', 'y1', 'y2', 'cx', 'cy', 'r', 'rx', 'points',
		'xmlns', 'aria-hidden', 'focusable',
	], true );
	$tags = [];
	foreach ( [ 'svg', 'g', 'path', 'circle', 'rect', 'line', 'polyline', 'polygon' ] as $tag ) {
		$tags[ $tag ] = $attrs;
	}
	return wp_kses( $svg, $tags );
}

/** آیتم‌های مسیر صفحه: [[نام، لینک], ...] ؛ آیتم آخر لینک ندارد */
function tc_breadcrumb_items( string $current ): array {
	$items = [ [ 'خانه', home_url( '/' ) ] ];
	if ( is_singular( 'service' ) ) {
		$items[] = [ 'خدمات', get_post_type_archive_link( 'service' ) ];
	}
	if ( is_singular( 'project' ) || is_tax( [ 'project_category', 'project_tech' ] ) ) {
		$items[] = [ 'نمونه‌کارها', get_post_type_archive_link( 'project' ) ];
	}
	if ( is_singular( 'post' ) || is_category() || is_tag() ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = [ 'وبلاگ', get_permalink( $blog ) ];
		}
	}
	$items[] = [ $current, '' ];
	return $items;
}

function tc_breadcrumbs( string $current ): void {
	echo '<nav class="breadcrumbs" aria-label="مسیر صفحه"><ol>';
	foreach ( tc_breadcrumb_items( $current ) as $c ) {
		if ( $c[1] ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $c[1] ), esc_html( $c[0] ) );
		} else {
			printf( '<li aria-current="page">%s</li>', esc_html( $c[0] ) );
		}
	}
	echo '</ol></nav>';
}

/** عنوان صفحه جاری (برای Schema) */
function tc_current_title(): string {
	if ( is_singular() ) {
		return get_the_title( get_queried_object_id() );
	}
	if ( is_home() ) {
		return 'وبلاگ';
	}
	if ( is_post_type_archive() ) {
		return post_type_archive_title( '', false );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}
	return wp_get_document_title();
}

/** تبدیل ارقام فارسی/عربی به انگلیسی */
function tc_en_digits( $value ): string {
	return strtr( (string) $value, [
		'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
		'۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
		'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
		'٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
	] );
}

/** تبدیل تاریخ میلادی به شمسی */
function tc_gregorian_to_jalali( int $gy, int $gm, int $gd ): array {
	$g_d_m = [ 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 ];
	if ( $gy > 1600 ) {
		$jy  = 979;
		$gy -= 1600;
	} else {
		$jy  = 0;
		$gy -= 621;
	}
	$gy2  = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days = ( 365 * $gy ) + (int) ( ( $gy2 + 3 ) / 4 ) - (int) ( ( $gy2 + 99 ) / 100 )
		+ (int) ( ( $gy2 + 399 ) / 400 ) - 80 + $gd + $g_d_m[ $gm - 1 ];
	$jy  += 33 * (int) ( $days / 12053 );
	$days %= 12053;
	$jy  += 4 * (int) ( $days / 1461 );
	$days %= 1461;
	$jy  += (int) ( ( $days - 1 ) / 365 );
	if ( $days > 365 ) {
		$days = ( $days - 1 ) % 365;
	}
	if ( $days < 186 ) {
		$jm = 1 + (int) ( $days / 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + (int) ( ( $days - 186 ) / 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}
	return [ $jy, $jm, $jd ];
}

/** تاریخ شمسی (مثلاً ۱۴ آذر ۱۴۰۵) */
function tc_jdate( ?int $timestamp = null ): string {
	[ $gy, $gm, $gd ] = array_map( 'intval', explode( '-', wp_date( 'Y-n-j', $timestamp ) ) );
	[ $jy, $jm, $jd ] = tc_gregorian_to_jalali( $gy, $gm, $gd );
	$months = [ 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' ];
	return tc_fa_digits( $jd ) . ' ' . $months[ $jm - 1 ] . ' ' . tc_fa_digits( $jy );
}

function tc_jyear(): int {
	[ $gy, $gm, $gd ] = array_map( 'intval', explode( '-', wp_date( 'Y-n-j' ) ) );
	return tc_gregorian_to_jalali( $gy, $gm, $gd )[0];
}

/** تاریخ شمسی پست جاری */
function tc_post_date( $post = null ): string {
	return tc_jdate( (int) get_post_timestamp( $post ) );
}

/** زمان مطالعه */
function tc_reading_time( $post = null ): string {
	$text  = wp_strip_all_tags( get_post_field( 'post_content', $post ) );
	$words = count( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) );
	return tc_fa_digits( max( 1, (int) ceil( $words / 180 ) ) ) . ' دقیقه مطالعه';
}

/** تبدیل متن چندخطی با جداکننده | به آرایه سطر/ستون */
function tc_parse_lines( $text, int $min_cols = 1 ): array {
	$rows = [];
	foreach ( preg_split( '/\R/u', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$cols = array_map( 'trim', explode( '|', $line ) );
		if ( count( $cols ) >= $min_cols ) {
			$rows[] = $cols;
		}
	}
	return $rows;
}

/** نمودار خطی SVG ریسپانسیو (بدون کتابخانه). ردیف‌ها: [برچسب، عدد] */
function tc_line_chart( array $rows, string $unit = '', string $title = '' ): string {
	$points = [];
	foreach ( $rows as $row ) {
		if ( count( $row ) < 2 ) {
			continue;
		}
		$number   = (float) str_replace( [ '٫', '٬', ',', '،' ], [ '.', '', '', '' ], tc_en_digits( $row[1] ) );
		$points[] = [ 'label' => $row[0], 'raw' => $row[1], 'value' => $number ];
	}
	$n = count( $points );
	if ( $n < 2 ) {
		return '';
	}

	// سقف «گرد» برای محور عمودی
	$top  = max( array_column( $points, 'value' ) ) * 1.1;
	$top  = $top > 0 ? $top : 1;
	$mag  = 10 ** floor( log10( $top ) );
	$step = $mag / 4;
	$nice = ceil( $top / $step ) * $step;

	$pad  = 6;
	$span = 100 - 2 * $pad;
	foreach ( $points as $i => $p ) {
		$points[ $i ]['x'] = $pad + ( $i / ( $n - 1 ) ) * $span;
		$points[ $i ]['y'] = 94 - ( $p['value'] / $nice ) * 88;
	}

	$d = sprintf( 'M %.2F %.2F', $points[0]['x'], $points[0]['y'] );
	for ( $i = 1; $i < $n; $i++ ) {
		$a  = $points[ $i - 1 ];
		$b  = $points[ $i ];
		$mx = ( $a['x'] + $b['x'] ) / 2;
		$d .= sprintf( ' C %.2F %.2F, %.2F %.2F, %.2F %.2F', $mx, $a['y'], $mx, $b['y'], $b['x'], $b['y'] );
	}
	$area = $d . sprintf( ' L %.2F 100 L %.2F 100 Z', $points[ $n - 1 ]['x'], $points[0]['x'] );

	$fmt = static fn( float $v ): string => tc_fa_digits( rtrim( rtrim( number_format( $v, 2, '٫', '٬' ), '0' ), '٫' ) );
	$uid = wp_unique_id( 'chart-' );

	ob_start();
	?>
	<figure class="chart" data-chart>
		<?php if ( $title ) : ?>
			<figcaption class="chart__title">
				<?php echo esc_html( $title ); ?>
				<?php if ( $unit ) : ?><span>(<?php echo esc_html( $unit ); ?>)</span><?php endif; ?>
			</figcaption>
		<?php endif; ?>

		<div class="chart__plot">
			<div class="chart__axis" aria-hidden="true">
				<span style="top:6%"><?php echo esc_html( $fmt( $nice ) ); ?></span>
				<span style="top:50%"><?php echo esc_html( $fmt( $nice / 2 ) ); ?></span>
				<span style="top:94%"><?php echo esc_html( tc_fa_digits( 0 ) ); ?></span>
			</div>

			<div class="chart__canvas">
				<div class="chart__area">
					<div class="chart__clip">
						<svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
							<defs>
								<linearGradient id="<?php echo esc_attr( $uid ); ?>-fill" x1="0" y1="0" x2="0" y2="1">
									<stop offset="0" stop-color="#8b5cf6" stop-opacity=".38"/>
									<stop offset="1" stop-color="#8b5cf6" stop-opacity="0"/>
								</linearGradient>
								<linearGradient id="<?php echo esc_attr( $uid ); ?>-line" x1="0" y1="0" x2="1" y2="0">
									<stop offset="0" stop-color="#3b5bff"/>
									<stop offset=".6" stop-color="#8b5cf6"/>
									<stop offset="1" stop-color="#22d3ee"/>
								</linearGradient>
							</defs>
							<g class="chart__grid">
								<?php foreach ( [ 6, 28, 50, 72, 94 ] as $gy ) : ?>
									<line x1="0" x2="100" y1="<?php echo esc_attr( $gy ); ?>" y2="<?php echo esc_attr( $gy ); ?>"/>
								<?php endforeach; ?>
							</g>
							<path d="<?php echo esc_attr( $area ); ?>" fill="url(#<?php echo esc_attr( $uid ); ?>-fill)"/>
							<path class="chart__line" d="<?php echo esc_attr( $d ); ?>" fill="none" stroke="url(#<?php echo esc_attr( $uid ); ?>-line)" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</div>

					<?php foreach ( $points as $i => $p ) : ?>
						<span class="chart__dot" tabindex="0" role="img"
							style="left:<?php echo esc_attr( number_format( $p['x'], 2, '.', '' ) ); ?>%;top:<?php echo esc_attr( number_format( $p['y'], 2, '.', '' ) ); ?>%;--i:<?php echo esc_attr( $i ); ?>"
							aria-label="<?php echo esc_attr( $p['label'] . ': ' . tc_fa_digits( $p['raw'] ) . ' ' . $unit ); ?>"
							data-tip="<?php echo esc_attr( $p['label'] . ' · ' . tc_fa_digits( $p['raw'] ) ); ?>"></span>
					<?php endforeach; ?>
				</div>

				<div class="chart__x" aria-hidden="true">
					<?php foreach ( $points as $p ) : ?>
						<span style="left:<?php echo esc_attr( number_format( $p['x'], 2, '.', '' ) ); ?>%"><?php echo esc_html( $p['label'] ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</figure>
	<?php
	return (string) ob_get_clean();
}

/** اطلاعات سازنده سایت */
function tc_creator(): array {
	return [
		'name'     => 'sohilpro',
		'telegram' => 'sohilpro', // آیدی تلگرام، بدون @
	];
}

function tc_creator_url(): string {
	return 'https://t.me/' . rawurlencode( ltrim( tc_creator()['telegram'], '@' ) );
}