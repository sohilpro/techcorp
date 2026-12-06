<?php get_header(); ?>

<section class="section error-404">
	<div class="container container--narrow">
		<div class="error-404__code" aria-hidden="true">۴۰۴</div>
		<h1>صفحه‌ای که دنبالش بودید پیدا نشد</h1>
		<p>ممکن است آدرس تغییر کرده یا صفحه حذف شده باشد. می‌توانید جستجو کنید یا به صفحات اصلی بروید.</p>
		<?php get_search_form(); ?>
		<div class="hero__actions error-404__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">بازگشت به خانه</a>
			<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">نمونه‌کارها</a>
			<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>">خدمات</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>