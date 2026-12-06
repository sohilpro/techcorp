</main>

<?php $org = tc_org(); ?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-top">
			<div class="footer-brand">
				<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="site-logo__text">Nexa<b>Tech</b></span>
				</a>
				<p><?php echo esc_html( $org['tagline'] ); ?></p>
			</div>

			<nav class="footer-col" aria-label="منوی فوتر">
				<h2 class="footer-col__title">دسترسی سریع</h2>
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-nav__list',
					'fallback_cb'    => false,
				] );
				?>
			</nav>

			<div class="footer-col">
				<h2 class="footer-col__title">ارتباط با ما</h2>
				<ul class="footer-contact">
					<li><?php echo tc_icon( 'mail', 18 ); // phpcs:ignore ?><bdi dir="ltr"><?php echo esc_html( $org['email'] ); ?></bdi></li>
					<li><?php echo tc_icon( 'phone', 18 ); // phpcs:ignore ?><bdi dir="ltr">۰۲۱-۱۲۳۴۵۶۷۸</bdi></li>
					<li><?php echo tc_icon( 'pin', 18 ); // phpcs:ignore ?><?php echo esc_html( $org['address'] ); ?></li>
				</ul>
			</div>

			<a class="to-top" href="#top" aria-label="بازگشت به بالای صفحه"><?php echo tc_icon( 'arrow-up', 20 ); // phpcs:ignore ?></a>
		</div>

		<div class="site-footer__mark" aria-hidden="true">NEXATECH</div>

		<div class="site-footer__bottom">
			<small>© <?php echo esc_html( tc_fa_digits( tc_jyear() ) ); ?> نکسا‌تک. تمامی حقوق محفوظ است.</small>
			<small>این سایت یک نمونه‌کار است؛ نام شرکت و محتوای آن فرضی است.</small>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>