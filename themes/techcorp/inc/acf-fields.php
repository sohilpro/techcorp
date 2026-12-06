<?php
defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// ---- خدمات ----
	acf_add_local_field_group( [
		'key'      => 'group_tc_service',
		'title'    => 'اطلاعات خدمت',
		'fields'   => [
			[
				'key' => 'field_tc_service_icon', 'name' => 'service_icon',
				'label' => 'آیکون (کد SVG)', 'type' => 'textarea', 'rows' => 3,
				'instructions' => 'کد SVG آیکون را اینجا قرار دهید.',
			],
			[
				'key' => 'field_tc_service_features', 'name' => 'service_features',
				'label' => 'ویژگی‌ها', 'type' => 'textarea', 'rows' => 5,
				'instructions' => 'هر خط یک ویژگی.',
			],
		],
		'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'service' ] ] ],
	] );

	// ---- پروژه‌ها ----
	acf_add_local_field_group( [
		'key'      => 'group_tc_project',
		'title'    => 'جزئیات پروژه',
		'fields'   => [
			[ 'key' => 'field_tc_project_client', 'name' => 'client', 'label' => 'نام مشتری', 'type' => 'text' ],
			[ 'key' => 'field_tc_project_year', 'name' => 'year', 'label' => 'سال اجرا', 'type' => 'number', 'min' => 1380, 'max' => 1500 ],
			[ 'key' => 'field_tc_project_url', 'name' => 'project_url', 'label' => 'لینک پروژه', 'type' => 'url' ],
			[ 'key' => 'field_tc_project_result', 'name' => 'result_summary', 'label' => 'خلاصه نتیجه', 'type' => 'textarea', 'rows' => 3 ],
			[
				'key' => 'field_tc_project_stat_value', 'name' => 'stat_value',
				'label' => 'عدد شاخص (مثلاً ۳۰٪)', 'type' => 'text', 'wrapper' => [ 'width' => '50' ],
			],
			[
				'key' => 'field_tc_project_stat_label', 'name' => 'stat_label',
				'label' => 'عنوان شاخص (مثلاً کاهش زمان پاسخ)', 'type' => 'text', 'wrapper' => [ 'width' => '50' ],
			],
		],
		'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'project' ] ] ],
	] );

	// ---- تیم ----
	acf_add_local_field_group( [
		'key'      => 'group_tc_team',
		'title'    => 'اطلاعات عضو تیم',
		'fields'   => [
			[ 'key' => 'field_tc_team_position', 'name' => 'position', 'label' => 'سمت', 'type' => 'text' ],
			[ 'key' => 'field_tc_team_linkedin', 'name' => 'linkedin', 'label' => 'لینک لینکدین', 'type' => 'url' ],
			[ 'key' => 'field_tc_team_github', 'name' => 'github', 'label' => 'لینک گیت‌هاب', 'type' => 'url' ],
		],
		'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'team_member' ] ] ],
	] );

	// ---- نظرات مشتریان ----
	acf_add_local_field_group( [
		'key'      => 'group_tc_testimonial',
		'title'    => 'اطلاعات نظر',
		'fields'   => [
			[ 'key' => 'field_tc_testimonial_quote', 'name' => 'quote', 'label' => 'متن نظر', 'type' => 'textarea', 'rows' => 4 ],
			[ 'key' => 'field_tc_testimonial_role', 'name' => 'author_role', 'label' => 'سمت', 'type' => 'text' ],
			[ 'key' => 'field_tc_testimonial_company', 'name' => 'company', 'label' => 'شرکت', 'type' => 'text' ],
		],
		'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'testimonial' ] ] ],
	] );

	// ---- سئو (برای صفحه، مقاله، خدمت و پروژه) ----
	acf_add_local_field_group( [
		'key'        => 'group_tc_seo',
		'title'      => 'تنظیمات سئو',
		'menu_order' => 100,
		'fields'     => [
			[
				'key' => 'field_tc_seo_title', 'name' => 'seo_title', 'label' => 'عنوان سئو',
				'type' => 'text', 'maxlength' => 70,
				'instructions' => 'اختیاری؛ اگر خالی باشد عنوان صفحه استفاده می‌شود (حدود ۶۰ کاراکتر).',
			],
			[
				'key' => 'field_tc_seo_description', 'name' => 'seo_description', 'label' => 'توضیحات متا',
				'type' => 'textarea', 'rows' => 3, 'maxlength' => 200,
				'instructions' => 'حدود ۱۲۰ تا ۱۶۰ کاراکتر. اگر خالی باشد از خلاصه/متن صفحه ساخته می‌شود.',
			],
			[
				'key' => 'field_tc_seo_noindex', 'name' => 'seo_noindex',
				'label' => 'عدم نمایش در موتورهای جستجو (noindex)', 'type' => 'true_false', 'ui' => 1,
			],
		],
		'location'   => array_map(
			fn( $type ) => [ [ 'param' => 'post_type', 'operator' => '==', 'value' => $type ] ],
			[ 'page', 'post', 'service', 'project' ]
		),
	] );

		// ---- مطالعه موردی (Case Study) ----
	$cs  = static function ( string $name, string $label, string $type = 'text', array $extra = [] ): array {
		return array_merge( [ 'key' => 'field_tc_' . $name, 'name' => $name, 'label' => $label, 'type' => $type ], $extra );
	};
	$tab = static fn( string $key, string $label ): array => [
		'key' => 'field_tc_cs_tab_' . $key, 'label' => $label, 'type' => 'tab', 'placement' => 'top',
	];

	$cs_images = [];
	for ( $i = 1; $i <= 6; $i++ ) {
		$cs_images[] = $cs( 'cs_img_' . $i, 'تصویر ' . tc_fa_digits( $i ), 'image', [
			'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all',
		] );
	}

	acf_add_local_field_group( [
		'key'        => 'group_tc_case_study',
		'title'      => 'مطالعه موردی (Case Study)',
		'menu_order' => 10,
		'fields'     => array_merge(
			[
				$tab( 'story', 'روایت پروژه' ),
				$cs( 'cs_role', 'نقش ما' ),
				$cs( 'cs_duration', 'مدت پروژه' ),
				$cs( 'cs_challenge', 'چالش', 'textarea', [ 'rows' => 4 ] ),
				$cs( 'cs_solution', 'راهکار', 'textarea', [ 'rows' => 4 ] ),
				$cs( 'cs_result', 'نتیجه', 'textarea', [ 'rows' => 4 ] ),
				$cs( 'cs_quote', 'نقل‌قول مشتری', 'textarea', [ 'rows' => 3 ] ),
				$cs( 'cs_quote_author', 'نام و سمت گوینده' ),
				$tab( 'timeline', 'مسیر اجرا' ),
				$cs( 'cs_timeline', 'مراحل اجرا', 'textarea', [
					'rows' => 6, 'instructions' => 'هر خط یک مرحله، با این قالب: عنوان | مدت | توضیح',
				] ),
				$tab( 'results', 'نتایج و نمودار' ),
				$cs( 'cs_kpis', 'شاخص‌های کلیدی', 'textarea', [
					'rows' => 4, 'instructions' => 'هر خط یک شاخص: عدد | پسوند | عنوان. مثال: 40 | ٪ | کاهش هزینه‌ها',
				] ),
				$cs( 'cs_chart_title', 'عنوان نمودار' ),
				$cs( 'cs_chart_unit', 'واحد نمودار' ),
				$cs( 'cs_chart_data', 'داده‌های نمودار', 'textarea', [
					'rows' => 6, 'instructions' => 'هر خط یک نقطه: برچسب | عدد (حداقل ۲ خط). مثال: ماه ۱ | 820',
				] ),
				$tab( 'gallery', 'گالری' ),
			],
			$cs_images
		),
		'location'   => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'project' ] ] ],
	] );
} );