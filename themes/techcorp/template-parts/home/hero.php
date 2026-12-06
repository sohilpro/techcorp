<?php
$stack = [ 'Laravel', 'React', 'Node.js', 'Docker', 'Kubernetes', 'AWS', 'Python', 'PostgreSQL', 'Redis', 'TypeScript', 'WordPress', 'Next.js' ];
?>
<section class="hero">
	<div class="aurora" aria-hidden="true"><span></span><span></span><span></span></div>

	<div class="container hero__grid">
		<div class="hero__content">
			<span class="hero__eyebrow"><span class="pulse-dot"></span> پذیرش پروژه‌های جدید فعال است</span>

			<h1 class="hero__title">
				<span class="word" style="--i:0">زیرساخت</span>
				<span class="word" style="--i:1">دیجیتال</span>
				<span class="word" style="--i:2">کسب‌وکارتان</span>
				<span class="word" style="--i:3">را</span>
				<em class="word" style="--i:4">هوشمند</em>
				<span class="word" style="--i:5">کنید</span>
			</h1>

			<p class="hero__text">از توسعه نرم‌افزار تا رایانش ابری و هوش مصنوعی؛ تیم نکسا‌تک شریک فنی شما در مسیر رشد است.</p>

			<div class="hero__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">شروع پروژه <?php echo tc_icon( 'arrow-left', 18 ); // phpcs:ignore ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">مشاهده نمونه‌کارها</a>
			</div>

			<div class="hero__proof">
				<div class="avatars" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
				<p><strong>+۴۵ سازمان</strong> به نکسا‌تک اعتماد کرده‌اند</p>
			</div>
		</div>

		<div class="hero__visual" aria-hidden="true">
			<div class="visual-stage" data-tilt>
				<div class="code-card">
					<div class="code-card__bar"><i></i><i></i><i></i></div>
<pre><code><span class="c">// NexaTech platform</span>
<span class="k">const</span> app = <span class="k">await</span> nexa.<span class="f">deploy</span>({
  region: <span class="s">"multi-region"</span>,
  ai: <span class="k">true</span>,
  uptime: <span class="s">"99.99%"</span>,
});</code></pre>
					<div class="code-card__status"><span class="pulse-dot"></span> Deployed successfully</div>
				</div>

				<div class="float-chip float-chip--a">
					<span class="pulse-dot"></span>
					<div><strong>99.99%</strong><small>Uptime</small></div>
				</div>

				<div class="float-chip float-chip--b">
					<svg viewBox="0 0 80 32" width="80" height="32" fill="none" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline class="spark" points="0,26 12,22 24,24 36,14 48,16 60,8 80,4"/></svg>
					<div><strong>+۴۰٪</strong><small>رشد عملکرد</small></div>
				</div>
			</div>
		</div>
	</div>

	<div class="marquee" aria-hidden="true">
		<div class="marquee__track">
			<?php for ( $round = 0; $round < 2; $round++ ) : ?>
				<?php foreach ( $stack as $item ) : ?>
					<span><?php echo esc_html( $item ); ?></span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>