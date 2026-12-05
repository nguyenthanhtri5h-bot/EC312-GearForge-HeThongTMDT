<?php
/**
 * Tự động kiểm tra và đăng ký các thuộc tính WooCommerce (pa_*) còn thiếu
 * khi mang bộ lọc sang cài đặt trên một trang WooCommerce mới.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Đảm bảo tất cả thuộc tính toàn cục trong danh sách đều đã tồn tại trong WooCommerce.
 *
 * @param bool $force Bỏ qua cache phiên bản đã bootstrap nếu truyền true.
 * @return array Danh sách slug vừa được tạo mới (rỗng nếu đã có đủ).
 */
function shopdongho_ensure_filter_attributes( bool $force = false ): array {
	if ( ! function_exists( 'wc_create_attribute' ) || ! function_exists( 'wc_attribute_taxonomy_id_by_name' ) ) {
		return array();
	}

	if ( ! $force && ! shopdongho_filters_config( 'enable_bootstrap_attributes', true ) ) {
		return array();
	}

	$ver_option = 'shopdongho_filters_attr_boot_ver';
	if ( ! $force && get_option( $ver_option ) === SHOPDONGHO_FILTERS_VERSION ) {
		return array();
	}

	$managed     = shopdongho_get_managed_attributes();
	$created     = array();
	$created_any = false;

	foreach ( $managed as $slug => $meta ) {
		if ( (int) wc_attribute_taxonomy_id_by_name( $slug ) > 0 ) {
			continue;
		}

		$attr_id = wc_create_attribute(
			array(
				'name'         => $meta['label'],
				'slug'         => $slug,
				'type'         => 'select',
				'order_by'     => $meta['order_by'] ?? 'menu_order',
				'has_archives' => false,
			)
		);

		if ( ! is_wp_error( $attr_id ) && $attr_id > 0 ) {
			$created[]   = $slug;
			$created_any = true;
			$taxonomy    = wc_attribute_taxonomy_name( $slug );
			if ( ! taxonomy_exists( $taxonomy ) ) {
				register_taxonomy(
					$taxonomy,
					array( 'product' ),
					array(
						'hierarchical' => false,
						'show_ui'      => false,
						'query_var'    => true,
						'rewrite'      => false,
					)
				);
			}
		}
	}

	if ( $created_any ) {
		delete_transient( 'wc_attribute_taxonomies' );
		if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
			wc_get_attribute_taxonomies();
		}
		flush_rewrite_rules( false );
	}

	update_option( $ver_option, SHOPDONGHO_FILTERS_VERSION, false );

	return $created;
}

// Chạy ở ưu tiên 20 (sau WC_Post_Types::register_taxonomies & register_post_types ở init:5/10).
add_action( 'init', static function () {
	shopdongho_ensure_filter_attributes( false );
}, 20 );
