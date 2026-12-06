<?php
defined( 'ABSPATH' ) || exit;

/* ---------- ایمیل لوکال از طریق Mailpit ---------- */
add_action( 'phpmailer_init', function ( $mailer ) {
	if ( 'local' !== wp_get_environment_type() ) {
		return;
	}
	$mailer->isSMTP();
	$mailer->Host        = 'mailpit';
	$mailer->Port        = 1025;
	$mailer->SMTPAuth    = false;
	$mailer->SMTPAutoTLS = false;
} );
add_filter( 'wp_mail_from', fn( $email ) => is_email( $email ) ? $email : 'no-reply@nexatech.example' );
add_filter( 'wp_mail_from_name', fn() => 'NexaTech' );

/* ---------- ذخیره پیام‌ها در پنل مدیریت ---------- */
add_action( 'init', function () {
	register_post_type( 'contact_message', [
		'labels'          => tc_labels( 'پیام', 'پیام‌های تماس' ),
		'public'          => false,
		'show_ui'         => true,
		'show_in_rest'    => false,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 24,
		'supports'        => [ 'title', 'editor' ],
		'capability_type' => 'post',
		'capabilities'    => [ 'create_posts' => 'do_not_allow' ],
		'map_meta_cap'    => true,
	] );
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'tc_contact_meta', 'اطلاعات فرستنده', function ( $post ) {
		printf(
			'<p><strong>ایمیل:</strong> %s</p><p><strong>تلفن:</strong> %s</p><p><strong>موضوع:</strong> %s</p>',
			esc_html( get_post_meta( $post->ID, '_email', true ) ),
			esc_html( get_post_meta( $post->ID, '_phone', true ) ?: '-' ),
			esc_html( get_post_meta( $post->ID, '_subject', true ) )
		);
	}, 'contact_message', 'side' );
} );

/* ---------- ابزارها ---------- */
function tc_contact_subjects(): array {
	return [ 'مشاوره پروژه', 'درخواست قیمت', 'همکاری و استخدام', 'سایر' ];
}

/** خروجی یک فیلد فرم */
function tc_form_field( string $name, string $label, string $type = 'text', array $opts = [] ): void {
	$id       = 'cf-' . $name;
	$required = ! empty( $opts['required'] );
	$class    = 'field' . ( ! empty( $opts['full'] ) ? ' field--full' : '' );
	$attrs    = sprintf(
		'id="%1$s" name="%2$s" aria-describedby="%1$s-error"%3$s%4$s',
		esc_attr( $id ),
		esc_attr( $name ),
		$required ? ' required' : '',
		! empty( $opts['dir'] ) ? ' dir="' . esc_attr( $opts['dir'] ) . '"' : ''
	);

	echo '<div class="' . esc_attr( $class ) . '">';
	printf(
		'<label for="%s">%s%s</label>',
		esc_attr( $id ),
		esc_html( $label ),
		$required ? ' <span class="req" aria-hidden="true">*</span>' : ''
	);

	if ( 'textarea' === $type ) {
		printf( '<textarea %s rows="6"></textarea>', $attrs ); // phpcs:ignore
	} elseif ( 'select' === $type ) {
		printf( '<select %s><option value="">انتخاب کنید</option>', $attrs ); // phpcs:ignore
		foreach ( $opts['options'] as $option ) {
			printf( '<option>%s</option>', esc_html( $option ) );
		}
		echo '</select>';
	} else {
		printf( '<input type="%s" %s autocomplete="%s">', esc_attr( $type ), $attrs, esc_attr( $opts['autocomplete'] ?? 'off' ) ); // phpcs:ignore
	}

	printf( '<span class="field__error" id="%1$s-error" data-error-for="%2$s"></span></div>', esc_attr( $id ), esc_attr( $name ) );
}

/** پاسخ: JSON برای AJAX، ریدایرکت برای فرم معمولی */
function tc_contact_respond( bool $ok, string $message, array $errors = [] ): void {
	$accept = isset( $_SERVER['HTTP_ACCEPT'] ) ? (string) $_SERVER['HTTP_ACCEPT'] : ''; // phpcs:ignore
	if ( false !== strpos( $accept, 'application/json' ) ) {
		wp_send_json( [ 'ok' => $ok, 'message' => $message, 'errors' => $errors ], $ok ? 200 : 422 );
	}
	$back = wp_get_referer() ?: home_url( '/contact/' );
	$back = add_query_arg( 'contact', $ok ? 'sent' : 'error', remove_query_arg( 'contact', $back ) );
	wp_safe_redirect( $back . '#contact-form' );
	exit;
}

/* ---------- پردازش فرم ---------- */
add_action( 'admin_post_nopriv_tc_contact', 'tc_handle_contact' );
add_action( 'admin_post_tc_contact', 'tc_handle_contact' );

function tc_handle_contact(): void {
	$raw = wp_unslash( $_POST ); // phpcs:ignore
	$get = fn( string $key ): string => ( isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) ) ? $raw[ $key ] : '';

	if ( ! wp_verify_nonce( sanitize_text_field( $get( '_tc_nonce' ) ), 'tc_contact' ) ) {
		tc_contact_respond( false, 'نشست شما منقضی شده است. لطفاً صفحه را رفرش کنید.' );
	}

	// ضد اسپم: honeypot و حداقل زمان پر کردن فرم (ربات‌ها متوجه رد شدن نمی‌شوند)
	if ( '' !== trim( $get( 'website' ) ) || ( time() - (int) $get( 'tc_ts' ) ) < 3 ) {
		tc_contact_respond( true, 'پیام شما ثبت شد.' );
	}

	// محدودیت تعداد ارسال
	$key   = 'tc_cf_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown' ); // phpcs:ignore
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		tc_contact_respond( false, 'تعداد درخواست‌های شما زیاد است. لطفاً بعداً دوباره تلاش کنید.' );
	}

	$name    = sanitize_text_field( $get( 'name' ) );
	$email   = sanitize_email( $get( 'email' ) );
	$phone   = sanitize_text_field( tc_en_digits( $get( 'phone' ) ) );
	$subject = sanitize_text_field( $get( 'subject' ) );
	$message = sanitize_textarea_field( $get( 'message' ) );

	$errors = [];
	if ( mb_strlen( $name ) < 2 || mb_strlen( $name ) > 80 ) {
		$errors['name'] = 'نام خود را وارد کنید.';
	}
	if ( ! is_email( $email ) ) {
		$errors['email'] = 'ایمیل معتبر وارد کنید.';
	}
	if ( $phone && ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $phone ) ) {
		$errors['phone'] = 'شماره تماس معتبر نیست.';
	}
	if ( ! in_array( $subject, tc_contact_subjects(), true ) ) {
		$errors['subject'] = 'موضوع را انتخاب کنید.';
	}
	if ( mb_strlen( $message ) < 10 || mb_strlen( $message ) > 2000 ) {
		$errors['message'] = 'پیام باید بین ۱۰ تا ۲۰۰۰ کاراکتر باشد.';
	}
	if ( $errors ) {
		tc_contact_respond( false, 'لطفاً خطاهای فرم را اصلاح کنید.', $errors );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	wp_insert_post( [
		'post_type'    => 'contact_message',
		'post_status'  => 'private',
		'post_title'   => $name . ' - ' . $subject,
		'post_content' => $message,
		'meta_input'   => [ '_email' => $email, '_phone' => $phone, '_subject' => $subject ],
	] );

	$body = "نام: {$name}\nایمیل: {$email}\nتلفن: " . ( $phone ?: '-' ) . "\nموضوع: {$subject}\n\n{$message}";
	$sent = wp_mail(
		get_option( 'admin_email' ),
		'[NexaTech] ' . $subject . ' - ' . $name,
		$body,
		[ 'Reply-To: ' . $name . ' <' . $email . '>', 'Content-Type: text/plain; charset=UTF-8' ]
	);
	if ( ! $sent ) {
		error_log( 'TechCorp: contact mail failed for ' . $email );
	}

	tc_contact_respond( true, 'پیام شما با موفقیت ارسال شد. به‌زودی با شما تماس می‌گیریم.' );
}