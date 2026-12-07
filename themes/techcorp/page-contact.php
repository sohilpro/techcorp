<?php
get_header();

$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore
$notice = [
	'sent'  => 'پیام شما با موفقیت ارسال شد. به‌زودی با شما تماس می‌گیریم.',
	'error' => 'ارسال پیام ناموفق بود. لطفاً فرم را دوباره بررسی کنید.',
][ $status ] ?? '';
$notice_class = $notice ? ( 'sent' === $status ? ' is-success' : ' is-error' ) : '';

$info = [
	[ 'pin', 'آدرس', 'تهران، خیابان ولیعصر، پارک فناوری نکسا، طبقه ۵' ],
	[ 'phone', 'تلفن', '<bdi dir="ltr">۰۲۱-۱۲۳۴۵۶۷۸</bdi>' ],
	[ 'mail', 'ایمیل', '<bdi dir="ltr">info@nexatech.example</bdi>' ],
	[ 'clock', 'ساعات کاری', 'شنبه تا چهارشنبه، ۹ تا ۱۷' ],
];

get_template_part( 'template-parts/page-header', null, [
	'title'    => 'تماس با ما',
	'subtitle' => 'سؤال یا ایده‌ای دارید؟ پیام بگذارید؛ معمولاً ظرف یک روز کاری پاسخ می‌دهیم.',
] );
?>
<section class="section">
	<div class="container contact-layout">

		<div class="form-card reveal">
			<form id="contact-form" class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="tc_contact">
				<?php wp_nonce_field( 'tc_contact', '_tc_nonce' ); ?>
				<input type="hidden" name="tc_ts" value="<?php echo esc_attr( time() ); ?>">
				<div class="hp" aria-hidden="true">
					<label>وب‌سایت <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
				</div>

				<div class="form-grid">
					<?php
					tc_form_field( 'name', 'نام و نام خانوادگی', 'text', [ 'required' => true, 'autocomplete' => 'name' ] );
					tc_form_field( 'email', 'ایمیل', 'email', [ 'required' => true, 'dir' => 'ltr', 'autocomplete' => 'email' ] );
					tc_form_field( 'phone', 'شماره تماس (اختیاری)', 'tel', [ 'dir' => 'ltr', 'autocomplete' => 'tel' ] );
					tc_form_field( 'subject', 'موضوع', 'select', [ 'required' => true, 'options' => tc_contact_subjects() ] );
					tc_form_field( 'message', 'پیام شما', 'textarea', [ 'required' => true, 'full' => true ] );
					?>
				</div>

				<div class="form-status<?php echo esc_attr( $notice_class ); ?>" role="status" aria-live="polite"><?php echo esc_html( $notice ); ?></div>
				<button class="btn btn--primary" type="submit">ارسال پیام</button>
			</form>
		</div>

		<div class="info-list">
			<?php foreach ( $info as $i => $item ) : ?>
				<div class="info-item reveal" style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
					<div class="why-item__icon"><?php echo tc_icon( $item[0], 22 ); // phpcs:ignore ?></div>
					<div>
						<h3><?php echo esc_html( $item[1] ); ?></h3>
						<p><?php echo wp_kses( $item[2], [ 'bdi' => [ 'dir' => true ] ] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
			<?php $me = tc_creator(); ?>
			<div class="info-item info-item--creator reveal" style="--d:.35s">
				<div class="why-item__icon"><?php echo tc_icon( 'telegram', 22 ); // phpcs:ignore ?></div>
				<div>
					<h3>سازنده این سایت</h3>
					<p>این وب‌سایت نمونه‌کار <bdi dir="ltr"><?php echo esc_html( $me['name'] ); ?></bdi> است. برای سفارش پروژه وردپرسی مستقیم در تلگرام پیام بدهید.</p>
					<a class="service-card__more" href="<?php echo esc_url( tc_creator_url() ); ?>" target="_blank" rel="noopener noreferrer">گفتگو در تلگرام <?php echo tc_icon( 'arrow-up-left', 18 ); // phpcs:ignore ?></a>
				</div>
			</div>
		</div>

	</div>
</section>
<?php
get_footer();