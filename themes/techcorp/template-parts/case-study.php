<?php
$id       = get_the_ID();
$year     = tc_field( 'year' );
$cats     = get_the_terms( $id, 'project_category' );
$techs    = get_the_terms( $id, 'project_tech' );
$url      = (string) tc_field( 'project_url' );

$meta = array_filter( [
	'مشتری'    => (string) tc_field( 'client' ),
	'سال اجرا' => $year ? tc_fa_digits( $year ) : '',
	'مدت پروژه' => (string) tc_field( 'cs_duration' ),
	'نقش ما'   => (string) tc_field( 'cs_role' ),
] );

$stages = [
	[ 'challenge', 'چالش', 'zap', (string) tc_field( 'cs_challenge' ) ],
	[ 'solution', 'راهکار', 'cpu', (string) tc_field( 'cs_solution' ) ],
	[ 'result', 'نتیجه', 'check', (string) tc_field( 'cs_result' ) ],
];

$timeline   = tc_parse_lines( tc_field( 'cs_timeline' ), 2 );
$kpis       = tc_parse_lines( tc_field( 'cs_kpis' ), 3 );
$chart_html = tc_line_chart( tc_parse_lines( tc_field( 'cs_chart_data' ), 2 ), (string) tc_field( 'cs_chart_unit' ), (string) tc_field( 'cs_chart_title' ) );

$gallery = [];
for ( $i = 1; $i <= 6; $i++ ) {
	$att = (int) tc_field( 'cs_img_' . $i );
	if ( $att && wp_attachment_is_image( $att ) ) {
		$gallery[] = $att;
	}
}

$quote  = (string) tc_field( 'cs_quote' );
$author = (string) tc_field( 'cs_quote_author' );

ob_start();
the_content();
$overview = trim( (string) ob_get_clean() );
?>

<div class="container">
	<?php if ( $meta ) : ?>
		<dl class="cs-meta reveal">
			<?php foreach ( $meta as $label => $value ) : ?>
				<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="cs-cover reveal"><?php the_post_thumbnail( 'large', [ 'fetchpriority' => 'high', 'loading' => 'eager' ] ); ?></div>
	<?php endif; ?>
</div>

<?php if ( '' !== wp_strip_all_tags( $overview ) ) : ?>
	<section class="section">
		<div class="container">
			<div class="cs-intro entry-content reveal"><?php echo $overview; // phpcs:ignore ?></div>
		</div>
	</section>
<?php endif; ?>

<section class="section section--surface">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<span class="section-head__eyebrow">مطالعه موردی</span>
			<h2>از چالش تا نتیجه</h2>
		</div>
		<div class="cs-stages">
			<?php foreach ( $stages as $i => $s ) : ?>
				<?php if ( '' === trim( $s[3] ) ) { continue; } ?>
				<article class="cs-stage cs-stage--<?php echo esc_attr( $s[0] ); ?> reveal" style="--d:<?php echo esc_attr( $i * 0.1 ); ?>s">
					<span class="cs-stage__no" aria-hidden="true"><?php echo esc_html( tc_fa_digits( '0' . ( $i + 1 ) ) ); ?></span>
					<div class="cs-stage__tag">
						<span class="cs-stage__icon"><?php echo tc_icon( $s[2], 22 ); // phpcs:ignore ?></span>
						<?php echo esc_html( $s[1] ); ?>
					</div>
					<?php echo wp_kses_post( wpautop( esc_html( $s[3] ) ) ); ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $timeline ) : ?>
	<section class="section">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="section-head__eyebrow">مسیر اجرا</span>
				<h2>پروژه گام‌به‌گام چگونه پیش رفت</h2>
			</div>
			<div class="timeline">
				<?php foreach ( $timeline as $i => $row ) : ?>
					<div class="timeline__item reveal" style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
						<?php if ( ! empty( $row[1] ) ) : ?><span class="timeline__year"><?php echo esc_html( $row[1] ); ?></span><?php endif; ?>
						<h3><?php echo esc_html( $row[0] ); ?></h3>
						<?php if ( ! empty( $row[2] ) ) : ?><p><?php echo esc_html( $row[2] ); ?></p><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $kpis || $chart_html ) : ?>
	<section class="section section--surface">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="section-head__eyebrow">نتایج</span>
				<h2>نتایج در یک نگاه</h2>
			</div>
			<div class="cs-results">
				<?php if ( $kpis ) : ?>
					<div class="cs-kpis">
						<?php
						foreach ( $kpis as $i => $row ) :
							$raw      = tc_en_digits( str_replace( '٫', '.', $row[0] ) );
							$num      = (float) $raw;
							$decimals = false !== strpos( $raw, '.' ) ? strlen( substr( strrchr( $raw, '.' ), 1 ) ) : 0;
							?>
							<div class="stat reveal" style="--d:<?php echo esc_attr( $i * 0.1 ); ?>s">
								<span class="stat__num" data-count="<?php echo esc_attr( $num ); ?>" data-suffix="<?php echo esc_attr( ' ' . $row[1] ); ?>" data-decimals="<?php echo esc_attr( $decimals ); ?>">
									<?php echo esc_html( tc_fa_digits( number_format( $num, $decimals, '٫', '٬' ) ) . ' ' . $row[1] ); ?>
								</span>
								<span class="stat__label"><?php echo esc_html( $row[2] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php echo $chart_html; // phpcs:ignore ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $gallery ) : ?>
	<section class="section">
		<div class="container">
			<div class="section-head section-head--center reveal">
				<span class="section-head__eyebrow">گالری</span>
				<h2>نگاهی به محصول نهایی</h2>
			</div>
			<div class="cs-gallery">
				<?php
				foreach ( $gallery as $i => $att ) :
					$full = wp_get_attachment_image_src( $att, 'full' );
					if ( ! $full ) {
						continue;
					}
					$alt     = (string) get_post_meta( $att, '_wp_attachment_image_alt', true );
					$alt     = $alt ?: get_the_title() . ' - تصویر ' . tc_fa_digits( $i + 1 );
					$caption = (string) wp_get_attachment_caption( $att );
					?>
					<a class="cs-gallery__item reveal" href="<?php echo esc_url( $full[0] ); ?>"
						data-full="<?php echo esc_url( $full[0] ); ?>" data-alt="<?php echo esc_attr( $alt ); ?>" data-caption="<?php echo esc_attr( $caption ?: $alt ); ?>"
						style="--d:<?php echo esc_attr( $i * 0.06 ); ?>s">
						<?php echo wp_get_attachment_image( $att, 'large', false, [ 'alt' => $alt, 'loading' => 'lazy' ] ); // phpcs:ignore ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( '' !== trim( $quote ) ) : ?>
	<section class="section section--surface">
		<div class="container container--narrow">
			<figure class="cs-quote reveal">
				<blockquote><?php echo esc_html( $quote ); ?></blockquote>
				<?php if ( $author ) : ?><figcaption><?php echo esc_html( $author ); ?></figcaption><?php endif; ?>
			</figure>
		</div>
	</section>
<?php endif; ?>

<?php if ( ( $techs && ! is_wp_error( $techs ) ) || $url ) : ?>
	<section class="section">
		<div class="container cs-foot reveal">
			<?php if ( $techs && ! is_wp_error( $techs ) ) : ?>
				<div>
					<h3>تکنولوژی‌های استفاده‌شده</h3>
					<div class="tags">
						<?php foreach ( $techs as $t ) : ?>
							<a class="tag" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
			<?php if ( $url ) : ?>
				<a class="btn btn--outline" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">مشاهده پروژه زنده <?php echo tc_icon( 'arrow-up-left', 18 ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>