<?php
defined( 'ABSPATH' ) || exit;

define( 'TC_VERSION', '1.0.0' );
define( 'TC_DIR', get_template_directory() );
define( 'TC_URI', get_template_directory_uri() );

require_once TC_DIR . '/inc/setup.php';
require_once TC_DIR . '/inc/enqueue.php';
require_once TC_DIR . '/inc/helpers.php';
require_once TC_DIR . '/inc/post-types.php';
require_once TC_DIR . '/inc/acf-fields.php';
require_once TC_DIR . '/inc/contact-form.php';
require_once TC_DIR . '/inc/seo.php';
require_once TC_DIR . '/inc/performance.php';
require_once TC_DIR . '/inc/security.php';