<?php
get_header();

$values = [
	[ 'shield', 'کیفیت بدون مصالحه', 'هر خط کد را طوری می‌نویسیم که بعد از سال‌ها هم قابل نگهداری باشد.' ],
	[ 'users', 'شفافیت و همکاری', 'مشتری در تمام مراحل شریک ماست و پیشرفت کار همیشه شفاف است.' ],
	[ 'zap', 'نوآوری مستمر', 'فناوری‌های جدید را می‌سنجیم و فقط جایی به‌کار می‌گیریم که ارزش واقعی دارد.' ],
];
$milestones = [
	[ 1391, 'تأسیس نکسا‌تک', 'شروع کار با یک تیم کوچک و تمرکز بر توسعه نرم‌افزار سازمانی.' ],
	[ 1395, 'ورود به رایانش ابری', 'راه‌اندازی تیم DevOps و ارائه خدمات استقرار و مانیتورینگ.' ],
	[ 1399, 'واحد داده و هوش مصنوعی', 'ساخت نخستین دستیارهای هوشمند و داشبوردهای تحلیلی برای مشتریان.' ],
	[ 1403, 'گسترش پروژه‌های سازمانی', 'همکاری با بیش از ۴۰ مشتری سازمانی در حوزه‌های مختلف.' ],
];

get_template_part( 'template-parts/page-header', null, [
	'title'    => 'درباره ما',
	'subtitle' => 'ما تیمی از مهندسان و طراحان هستیم که باور داریم فناوری خوب، کسب‌وکار را ساده‌تر و قدرتمندتر می‌کند.',
] );
?>

<section class="section">
	<div class="container about-intro">
		<div class="reveal">
			<div class="section-head">
				<span class="section-head__eyebrow">داستان ما</span>
				<h2>از یک تیم کوچک تا شریک فنی سازمان‌ها</h2>
			</div>
			<p>نکسا‌تک با هدف ساخت نرم‌افزارهایی که واقعاً به کار می‌آیند شروع شد. امروز تیم ما در حوزه توسعه نرم‌افزار، رایانش ابری و هوش مصنوعی در کنار سازمان‌ها کار می‌کند تا ایده‌ها را به محصولات پایدار تبدیل کنند.</p>
			<p>رویکرد ما ساده است: مسئله را عمیق بفهمیم، راه‌حل را ساده نگه داریم و تا بعد از تحویل در کنار مشتری بمانیم.</p>
		</div>
		<div class="about-intro__cards">
			<div class="side-card reveal">
				<h3>مأموریت</h3>
				<p>ساخت راهکارهای فناورانه قابل اتکا که رشد پایدار کسب‌وکارها را ممکن می‌کند.</p>
			</div>
			<div class="side-card side-card--dark reveal" style="--d:.1s">
				<h3>چشم‌انداز</h3>
				<p>تبدیل شدن به نخستین انتخاب سازمان‌ها برای توسعه و مدیریت زیرساخت‌های دیجیتال.</p>
			</div>
		</div>
	</div>
</section>

<section class="section section--surface">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="section-head__eyebrow">ارزش‌های ما</span>
			<h2>اصولی که در هر پروژه همراهمان است</h2>
		</div>
		<div class="grid grid--3">
			<?php foreach ( $values as $i => $v ) : ?>
				<article class="service-card reveal" style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
					<div class="service-card__icon"><?php echo tc_icon( $v[0], 28 ); // phpcs:ignore ?></div>
					<h3><?php echo esc_html( $v[1] ); ?></h3>
					<p><?php echo esc_html( $v[2] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="section-head__eyebrow">مسیر ما</span>
			<h2>نقاط عطف نکسا‌تک</h2>
		</div>
		<div class="timeline">
			<?php foreach ( $milestones as $i => $m ) : ?>
				<div class="timeline__item reveal" style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
					<span class="timeline__year"><?php echo esc_html( tc_fa_digits( $m[0] ) ); ?></span>
					<h3><?php echo esc_html( $m[1] ); ?></h3>
					<p><?php echo esc_html( $m[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/home/team' );
get_template_part( 'template-parts/home/cta' );
get_footer();