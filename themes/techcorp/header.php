<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>
	(function () {
		var theme = 'dark'; // پیش‌فرض: 'dark' یا 'light'
		try { theme = localStorage.getItem('tc-theme') || theme; } catch (e) {}
		var el = document.documentElement;
		el.dataset.theme = theme;
		el.classList.add('js');
		if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) el.classList.add('fx');
	})();
	</script>
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="scroll-progress" aria-hidden="true"></div>
<a class="skip-link" href="#main">پرش به محتوا</a>

<header class="site-header" id="site-header">
	<div class="container site-header__inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="نکسا‌تک - صفحه اصلی">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				echo '<span class="site-logo__text">Nexa<b>Tech</b></span>';
			}
			?>
		</a>

		<nav class="primary-nav" id="primary-nav" aria-label="منوی اصلی">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'primary-nav__list',
				'fallback_cb'    => false,
			] );
			?>
			<a class="btn btn--primary primary-nav__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">درخواست مشاوره</a>
		</nav>

		<div class="header-tools">
			<button class="theme-toggle" type="button" aria-label="تغییر تم روشن و تیره">
				<?php echo tc_icon( 'sun', 20 ); // phpcs:ignore ?>
				<?php echo tc_icon( 'moon', 20 ); // phpcs:ignore ?>
			</button>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
				<span class="screen-reader-text">منو</span>
				<span class="nav-toggle__bars" aria-hidden="true"></span>
			</button>
		</div>
	</div>
</header>

<main id="main" class="site-main">