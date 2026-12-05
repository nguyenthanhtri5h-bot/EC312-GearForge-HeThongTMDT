<?php
/**
 * Plugin Name: ShopDongHo Attribute Bootstrap & Auto-Sync (Headless for GearForge Child)
 * Description: Đăng ký đủ 31 thuộc tính toàn cục (pa_*) và tự chuẩn hóa thuộc tính sản phẩm khi lưu/cập nhật WooCommerce. Không nạp CSS/JS Flatsome khi chạy cùng theme GearForge Child.
 * Version: 6.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'SHOPDONGHO_FILTERS_VERSION', '6.0.0' );
define( 'SHOPDONGHO_FILTERS_DIR', __DIR__ . '/shopdongho-filters' );

$shopdongho_is_gearforge = function_exists( 'get_stylesheet' ) && 'gearforge-child' === get_stylesheet();

foreach ( array(
	'/config.php',
	'/00-bootstrap-attributes.php',
	'/01-category-detector.php',
	'/05-sync-attributes.php',
) as $shopdongho_core_file ) {
	if ( file_exists( SHOPDONGHO_FILTERS_DIR . $shopdongho_core_file ) ) {
		require_once SHOPDONGHO_FILTERS_DIR . $shopdongho_core_file;
	}
}

// Chỉ nạp giao diện Flatsome tùy chọn nếu tồn tại các file legacy và không dùng GearForge Child.
if ( ! $shopdongho_is_gearforge ) {
	foreach ( array( '/02-filter-blocks.php', '/03-megamenu.php', '/04-category-switcher.php' ) as $shopdongho_ui_file ) {
		if ( file_exists( SHOPDONGHO_FILTERS_DIR . $shopdongho_ui_file ) ) {
			require_once SHOPDONGHO_FILTERS_DIR . $shopdongho_ui_file;
		}
	}
}
