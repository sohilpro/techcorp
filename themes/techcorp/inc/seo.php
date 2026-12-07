<?php
defined( 'ABSPATH' ) || exit;

/* ================= اطلاعات سازمان ================= */
function tc_org(): array {
	return [
		'name'    => 'نکسا‌تک',
		'alt'     => 'NexaTech',
		'tagline' => 'راهکارهای نرم‌افزاری، ابری و هوش مصنوعی برای سازمان‌ها',
		'phone'   => '+98-21-12345678',
		'email'   => 'info@nexatech.example',
		'address' => 'تهران، خیابان ولیعصر، پارک فناوری نکسا، طبقه ۵',
		'same_as' => [], // لینک شبکه‌های اجتماعی
	];
}

/** مقدار فیلد سئوی صفحه جاری */
function tc_seo_field( string $name ) {
	$id = is_singular() ? get_queried_object_id() : 0;
	return $id ? tc_field( $name, $id ) : null;
}

/* ================= عنوان ================= */
add_filter( 'document_title_separator', fn() => '|' );
add_filter( 'document_title_parts', function ( array $parts ): array {
	$org = tc_org();
	if ( is_front_page() ) {
		return [ 'title' => $org['name'], 'tagline' => $org['tagline'] ];
	}
	if ( is_singular() ) {
		$custom = (string) tc_seo_field( 'seo_title' );
		if ( '' !== $custom ) {
			$parts['title'] = $custom;
		}
	}
	return $parts;
} );

/* ================= توضیحات متا ================= */
function tc_meta_description(): string {
	$desc = '';

	if ( is_front_page() ) {
		$desc = 'نکسا‌تک ارائه‌دهنده خدمات توسعه نرم‌افزار سفارشی، رایانش ابری و هوش مصنوعی برای سازمان‌هاست. برای دریافت مشاوره رایگان با ما تماس بگیرید.';
	} elseif ( is_singular() ) {
		$desc = (string) tc_seo_field( 'seo_description' );
		if ( '' === $desc ) {
			$post = get_queried_object();
			$desc = has_excerpt( $post )
				? get_the_excerpt( $post )
				: wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
		}
	} elseif ( is_home() ) {
		$desc = 'مقاله‌ها و یادداشت‌های تیم نکسا‌تک درباره توسعه نرم‌افزار، رایانش ابری، DevOps و هوش مصنوعی.';
	} elseif ( is_post_type_archive( 'service' ) ) {
		$desc = 'خدمات نکسا‌تک: توسعه نرم‌افزار سفارشی، رایانش ابری و DevOps، هوش مصنوعی و داده، امنیت و مشاوره فنی.';
	} elseif ( is_post_type_archive( 'project' ) ) {
		$desc = 'نمونه‌کارهای نکسا‌تک؛ پروژه‌های موفق در حوزه نرم‌افزار سازمانی، رایانش ابری و هوش مصنوعی.';
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}

	$desc = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $desc ) ) );
	if ( '' === $desc ) {
		$desc = tc_org()['tagline'];
	}
	return mb_strimwidth( $desc, 0, 160, '…' );
}

/* ================= Canonical ================= */
function tc_canonical_url(): string {
	$url = '';
	if ( is_singular() ) {
		$url = (string) get_permalink( get_queried_object_id() );
	} elseif ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$url = (string) get_permalink( (int) get_option( 'page_for_posts' ) );
	} elseif ( is_post_type_archive() ) {
		$type = get_query_var( 'post_type' );
		$type = is_array( $type ) ? reset( $type ) : $type;
		$url  = (string) get_post_type_archive_link( (string) $type );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		$url  = is_wp_error( $link ) ? '' : $link;
	}
	if ( $url && is_paged() ) {
		$url = get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
	}
	return $url;
}
remove_action( 'wp_head', 'rel_canonical' ); // خودمان خروجی می‌دهیم

/* ================= Robots ================= */
add_filter( 'wp_robots', function ( array $robots ): array {
	if ( is_singular() && tc_seo_field( 'seo_noindex' ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );

/* ================= تصویر Open Graph ================= */
function tc_og_image(): ?array {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id( get_queried_object_id() ), 'full' );
		if ( $src ) {
			return [ 'url' => $src[0], 'width' => $src[1], 'height' => $src[2] ];
		}
	}
	// تصویر پیش‌فرض (اختیاری): فایل 1200x630 را اینجا قرار دهید
	if ( file_exists( TC_DIR . '/assets/images/og-default.jpg' ) ) {
		return [ 'url' => TC_URI . '/assets/images/og-default.jpg', 'width' => 1200, 'height' => 630 ];
	}
	return null;
}

/* ================= خروجی <head> ================= */
add_action( 'wp_head', 'tc_seo_head', 5 );

function tc_seo_head(): void {
	echo '<meta name="theme-color" content="#0b1220">' . "\n";
	echo '<meta name="author" content="' . esc_attr( tc_creator()['name'] ) . '">' . "\n";

	if ( ! has_site_icon() ) {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2563eb"/><stop offset="1" stop-color="#22d3ee"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="url(#g)"/><path d="M20 46V18l24 28V18" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		printf( '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%s">' . "\n", rawurlencode( $svg ) ); // phpcs:ignore
	}

	if ( is_404() || is_search() ) {
		return;
	}

	$org   = tc_org();
	$title = wp_get_document_title();
	$desc  = tc_meta_description();
	$url   = tc_canonical_url();
	$image = tc_og_image();
	$post  = is_singular( 'post' );

	$meta = function ( string $attr, string $key, $value ): void {
		if ( '' !== (string) $value ) {
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $attr ), esc_attr( $key ), esc_attr( (string) $value ) );
		}
	};

	$meta( 'name', 'description', $desc );
	if ( $url ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}

	$meta( 'property', 'og:type', $post ? 'article' : 'website' );
	$meta( 'property', 'og:locale', 'fa_IR' );
	$meta( 'property', 'og:site_name', $org['name'] );
	$meta( 'property', 'og:title', $title );
	$meta( 'property', 'og:description', $desc );
	$meta( 'property', 'og:url', $url );
	if ( $image ) {
		$meta( 'property', 'og:image', $image['url'] );
		$meta( 'property', 'og:image:width', (string) $image['width'] );
		$meta( 'property', 'og:image:height', (string) $image['height'] );
	}
	if ( $post ) {
		$cats = get_the_category( get_queried_object_id() );
		$meta( 'property', 'article:published_time', get_post_time( 'c', true ) );
		$meta( 'property', 'article:modified_time', get_post_modified_time( 'c', true ) );
		$meta( 'property', 'article:section', $cats ? $cats[0]->name : '' );
	}

	$meta( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );
	$meta( 'name', 'twitter:title', $title );
	$meta( 'name', 'twitter:description', $desc );
	$meta( 'name', 'twitter:image', $image['url'] ?? '' );

	tc_schema( $title, $desc, $url, $image );
}

/* ================= Schema.org (JSON-LD) ================= */
function tc_schema( string $title, string $desc, string $url, ?array $image ): void {
	$org     = tc_org();
	$home    = home_url( '/' );
	$org_id  = $home . '#organization';
	$site_id = $home . '#website';
	$url     = $url ?: home_url( add_query_arg( [] ) );
	$clean   = fn( array $a ): array => array_filter( $a, fn( $v ) => null !== $v && '' !== $v && [] !== $v );

	$logo = has_custom_logo() ? wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' ) : null;

	$graph = [];

	$graph[] = $clean( [
		'@type'         => 'Organization',
		'@id'           => $org_id,
		'name'          => $org['name'],
		'alternateName' => $org['alt'],
		'url'           => $home,
		'logo'          => $logo,
		'email'         => $org['email'],
		'telephone'     => $org['phone'],
		'address'       => [ '@type' => 'PostalAddress', 'streetAddress' => $org['address'], 'addressCountry' => 'IR' ],
		'sameAs'        => $org['same_as'],
	] );

	$graph[] = [
		'@type'           => 'WebSite',
		'@id'             => $site_id,
		'url'             => $home,
		'name'            => $org['name'],
		'inLanguage'      => 'fa-IR',
		'publisher'       => [ '@id' => $org_id ],
		'creator'         => [ '@type' => 'Person', 'name' => tc_creator()['name'], 'sameAs' => [ tc_creator_url() ] ],
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [ '@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}' ],
			'query-input' => 'required name=search_term_string',
		],
	];

	$page_type = is_page( 'contact' ) ? 'ContactPage' : ( is_page( 'about' ) ? 'AboutPage' : ( ( is_archive() || is_home() ) ? 'CollectionPage' : 'WebPage' ) );
	$page      = $clean( [
		'@type'       => $page_type,
		'@id'         => $url . '#webpage',
		'url'         => $url,
		'name'        => $title,
		'description' => $desc,
		'inLanguage'  => 'fa-IR',
		'isPartOf'    => [ '@id' => $site_id ],
		'about'       => [ '@id' => $org_id ],
	] );

	if ( ! is_front_page() ) {
		$list = [];
		foreach ( tc_breadcrumb_items( tc_current_title() ) as $i => $c ) {
			$list[] = [ '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] ?: $url ];
		}
		$graph[]            = [ '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $list ];
		$page['breadcrumb'] = [ '@id' => $url . '#breadcrumb' ];
	}
	$graph[] = $page;

	$img = $image['url'] ?? null;
	$pid = is_singular() ? get_queried_object_id() : 0;

	if ( is_singular( 'post' ) ) {
		$cats    = get_the_category( $pid );
		$graph[] = $clean( [
			'@type'            => 'BlogPosting',
			'@id'              => $url . '#article',
			'headline'         => get_the_title( $pid ),
			'description'      => $desc,
			'datePublished'    => get_post_time( 'c', true ),
			'dateModified'     => get_post_modified_time( 'c', true ),
			'author'           => [ '@id' => $org_id ],
			'publisher'        => [ '@id' => $org_id ],
			'mainEntityOfPage' => [ '@id' => $url . '#webpage' ],
			'inLanguage'       => 'fa-IR',
			'articleSection'   => $cats ? $cats[0]->name : null,
			'image'            => $img,
		] );
	} elseif ( is_singular( 'service' ) ) {
		$graph[] = $clean( [
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => get_the_title( $pid ),
			'description' => $desc,
			'url'         => $url,
			'provider'    => [ '@id' => $org_id ],
			'areaServed'  => 'IR',
			'image'       => $img,
		] );
	} elseif ( is_singular( 'project' ) ) {
		$techs   = get_the_terms( $pid, 'project_tech' );
		$graph[] = $clean( [
			'@type'       => 'CreativeWork',
			'@id'         => $url . '#project',
			'name'        => get_the_title( $pid ),
			'description' => $desc,
			'url'         => $url,
			'creator'     => [ '@id' => $org_id ],
			'keywords'    => ( $techs && ! is_wp_error( $techs ) ) ? implode( ', ', wp_list_pluck( $techs, 'name' ) ) : null,
			'image'       => $img,
		] );
	}

	echo '<script type="application/ld+json">'
		. wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $graph ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP )
		. '</script>' . "\n";
}

/* ================= Sitemap (هسته وردپرس: /wp-sitemap.xml) ================= */
add_filter( 'wp_sitemaps_add_provider', fn( $provider, $name ) => 'users' === $name ? false : $provider, 10, 2 );

add_filter( 'wp_sitemaps_taxonomies', function ( array $taxonomies ): array {
	unset( $taxonomies['post_tag'] );
	return $taxonomies;
} );

add_filter( 'wp_sitemaps_posts_entry', function ( array $entry, $post ): array {
	$entry['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entry;
}, 10, 2 );

// صفحه‌های noindex در sitemap نیایند
add_filter( 'wp_sitemaps_posts_query_args', function ( array $args ): array {
	$args['meta_query'] = [
		'relation' => 'OR',
		[ 'key' => 'seo_noindex', 'compare' => 'NOT EXISTS' ],
		[ 'key' => 'seo_noindex', 'value' => '1', 'compare' => '!=' ],
	];
	return $args;
} );

/* ================= robots.txt ================= */
add_filter( 'robots_txt', function ( string $output, $public ): string {
	if ( $public ) {
		$output .= "Disallow: /?s=\nDisallow: /search/\n";
	}
	return $output;
}, -1, 2 );