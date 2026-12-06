<?php
$stats = [
	[ 120, '+', 'پروژه تحویل‌شده' ],
	[ 45, '+', 'مشتری سازمانی' ],
	[ 12, '', 'سال تجربه' ],
	[ 98, '٪', 'رضایت مشتریان' ],
];
?>
<section class="stats">
	<div class="container">
		<div class="stats__grid reveal">
			<?php foreach ( $stats as $s ) : ?>
				<div class="stat">
					<span class="stat__num" data-count="<?php echo esc_attr( $s[0] ); ?>" data-suffix="<?php echo esc_attr( $s[1] ); ?>">
						<?php echo esc_html( tc_fa_digits( $s[0] ) . $s[1] ); ?>
					</span>
					<span class="stat__label"><?php echo esc_html( $s[2] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>