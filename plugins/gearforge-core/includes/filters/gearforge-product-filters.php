<?php
/**
 * Plugin Name: gearforge Attribute Bootstrap & Auto-Sync (Headless for GearForge Child)
 * Description: Đăng ký đủ 31 thuộc tính toàn cục (pa_*) và tự chuẩn hóa thuộc tính sản phẩm khi lưu/cập nhật WooCommerce. Không nạp CSS/JS Flatsome khi chạy cùng theme GearForge Child.
 * Version: 6.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'GF_FILTERS_VERSION', '6.0.0' );
define( 'GF_FILTERS_DIR', __DIR__ );

$gf_filter_is_gearforge = function_exists( 'get_stylesheet' ) && 'gearforge-child' === get_stylesheet();

foreach ( array(
	'/config.php',
	'/00-bootstrap-attributes.php',
	'/01-category-detector.php',
	'/05-sync-attributes.php',
) as $gf_filter_core_file ) {
	if ( file_exists( GF_FILTERS_DIR . $gf_filter_core_file ) ) {
		require_once GF_FILTERS_DIR . $gf_filter_core_file;
	}
}

// Chỉ nạp giao diện Flatsome tùy chọn nếu tồn tại các file legacy và không dùng GearForge Child.
if ( ! $gf_filter_is_gearforge ) {
	foreach ( array( '/02-filter-blocks.php', '/03-megamenu.php', '/04-category-switcher.php' ) as $gf_filter_ui_file ) {
		if ( file_exists( GF_FILTERS_DIR . $gf_filter_ui_file ) ) {
			require_once GF_FILTERS_DIR . $gf_filter_ui_file;
		}
	}
}
