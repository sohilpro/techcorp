<?php
$points = [
	[ 'cpu', 'تیم متخصص و چابک', 'مهندسان باتجربه با رویکرد Agile که سریع و شفاف پیش می‌روند.' ],
	[ 'shield', 'معماری امن و مقیاس‌پذیر', 'امنیت و عملکرد از همان روز اول در طراحی لحاظ می‌شود.' ],
	[ 'code', 'کد تمیز و مستندسازی کامل', 'تحویل کدی که تیم شما بتواند به‌راحتی توسعه‌اش دهد.' ],
	[ 'cloud', 'پشتیبانی پس از تحویل', 'مانیتورینگ و پشتیبانی فنی مستمر، حتی بعد از انتشار.' ],
];
?>
<section class="section" id="why">
	<div class="container why">
		<div class="reveal">
			<div class="section-head">
				<span class="section-head__eyebrow">چرا نکسا‌تک؟</span>
				<h2>شریک فنی که به نتیجه متعهد است</h2>
				<p>ما فقط کد نمی‌نویسیم؛ همراه شما مسئله را می‌فهمیم و راه‌حلی می‌سازیم که قابل اتکا باشد.</p>
			</div>
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">درباره ما</a>
		</div>

		<div class="why__list">
			<?php foreach ( $points as $i => $p ) : ?>
				<div class="why-item">
					<div class="why-item__icon"><?php echo tc_icon( $p[0], 24 ); // phpcs:ignore ?></div>
					<div>
						<h3><?php echo esc_html( $p[1] ); ?></h3>
						<p><?php echo esc_html( $p[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>