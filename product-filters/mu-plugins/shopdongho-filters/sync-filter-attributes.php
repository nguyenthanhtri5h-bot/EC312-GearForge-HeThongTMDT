<?php
/**
 * Idempotent CLI script:
 * 1) Đăng ký đủ 31 thuộc tính toàn cục (pa_*) mà bộ lọc GearForge cần.
 * 2) Nâng cấp các custom attributes (is_taxonomy = 0, do data/sync-role1-products.php tạo ra)
 *    thành thuật ngữ global taxonomy (pa_*) mà KHÔNG xóa dữ liệu có sẵn.
 * 3) Chạy shopdongho_sync_product_filter_attributes() để chuẩn hóa các nhóm lọc.
 *
 * Usage:
 *   Docker: docker exec gearforge_wp php /var/www/html/wp-content/mu-plugins/shopdongho-filters/sync-filter-attributes.php
 *   XAMPP : c:\xampp\php\php.exe wp-content\mu-plugins\shopdongho-filters\sync-filter-attributes.php
 *   Dry-run: ... --dry-run
 */

if ( PHP_SAPI !== 'cli' ) {
	http_response_code( 403 );
	exit( "CLI only.\n" );
}

$dry_run = in_array( '--dry-run', $argv ?? array(), true );

$candidates = array_filter(
	array(
		getenv( 'GF_WP_LOAD' ) ?: '',
		'/var/www/html/wp-load.php',
		dirname( __DIR__, 3 ) . '/wp-load.php',
		dirname( __DIR__, 4 ) . '/wp-load.php',
		getcwd() . '/wp-load.php',
	)
);

$wp_load = '';
foreach ( $candidates as $cand ) {
	if ( is_string( $cand ) && '' !== $cand && is_file( $cand ) ) {
		$wp_load = $cand;
		break;
	}
}

if ( '' === $wp_load ) {
	fwrite( STDERR, "Khong tim thay wp-load.php. Hay truyen bien moi truong GF_WP_LOAD=/duong-dan/wp-load.php\n" );
	exit( 1 );
}

require_once $wp_load;

if ( ! function_exists( 'wc_get_product' ) ) {
	fwrite( STDERR, "WooCommerce phai duoc kich hoat truoc khi chay script nay.\n" );
	exit( 1 );
}

// Đảm bảo module bootstrap & sync đã được nạp (kể cả khi chưa copy ra mu-plugins root).
if ( ! function_exists( 'shopdongho_filters_config' ) ) {
	require_once __DIR__ . '/config.php';
}
if ( ! function_exists( 'shopdongho_ensure_filter_attributes' ) ) {
	require_once __DIR__ . '/00-bootstrap-attributes.php';
}
if ( ! function_exists( 'shopdongho_normalize_text_ascii' ) ) {
	require_once __DIR__ . '/01-category-detector.php';
}
if ( ! function_exists( 'shopdongho_sync_product_filter_attributes' ) ) {
	require_once __DIR__ . '/05-sync-attributes.php';
}

$ensured_created = $dry_run ? array() : shopdongho_ensure_filter_attributes( true );
$managed_count   = count( shopdongho_get_managed_attributes() );

// Đảm bảo taxonomy đã đăng ký trong runtime hiện tại.
foreach ( array_keys( shopdongho_get_managed_attributes() ) as $slug ) {
	$tax = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, array( 'product' ), array( 'hierarchical' => false ) );
	}
}

$split_attr_values = static function ( string $raw ): array {
	$raw = trim( $raw );
	if ( '' === $raw ) {
		return array();
	}
	$parts = preg_split( '/\s*\|\s*/', $raw ) ?: array();
	$out   = array();
	foreach ( $parts as $p ) {
		$p = trim( $p );
		if ( '' !== $p ) {
			$out[] = $p;
		}
	}
	return array_values( array_unique( $out ) );
};

// Ánh xạ tên thuộc tính tiếng Việt -> taxonomy slug (trùng khớp 100% với category-filters.php).
$label_to_tax = array(
	'thuong hieu'             => 'pa_thuong-hieu',
	'hang san xuat'           => 'pa_hang-san-xuat',
	'nhu cau'                 => 'pa_nhu-cau',
	'nhu cau su dung'         => 'pa_nhu-cau',
	'dung luong ram'          => 'pa_dung-luong-ram',
	'dong cpu'                => 'pa_dong-cpu',
	'vi xu ly (cpu)'          => 'pa_nhom-cpu',
	'dong gpu'                => 'pa_dong-gpu',
	'card do hoa (gpu)'       => 'pa_dong-gpu',
	'dong mainboard'          => 'pa_chipset-mainboard',
	'mainboard'               => 'pa_chipset-mainboard',
	'dung luong o cung / ssd' => 'pa_dung-luong-o-cung',
	'dung luong o cung'       => 'pa_dung-luong-o-cung',
	'kich thuoc man hinh'     => 'pa_kich-thuoc-man-hinh',
	'the loai game'           => 'pa_the-loai-game',
	'tac vu do hoa phu hop'   => 'pa_tac-vu-do-hoa-phu-hop',
	'loai ram'                => 'pa_loai-ram',
	'bus ram'                 => 'pa_bus-ram',
	'ho tro'                  => 'pa_ho-tro',
	'chuan ho tro'            => 'pa_ho-tro',
	'dong san pham'           => 'pa_dong-san-pham',
	'socket'                  => 'pa_socket',
	'so nhan'                 => 'pa_so-nhan',
	'so luong'                => 'pa_so-luong',
	'chipset'                 => 'pa_chipset',
	'dung luong vram'         => 'pa_vram',
	'vram'                    => 'pa_vram',
	'kieu bo nho'             => 'pa_kieu-bo-nho',
	'loai gpu'                => 'pa_loai-gpu',
	'loai gear'               => 'pa_loai-gear',
	'ket noi'                 => 'pa_ket-noi',
	'kieu ket noi'            => 'pa_ket-noi',
	'kich thuoc'              => 'pa_kich-thuoc',
	'chat lieu'               => 'pa_chat-lieu',
	'loai ban phim'           => 'pa_loai-ban-phim',
	'den ban phim'            => 'pa_den-ban-phim',
	'den cua chuot'           => 'pa_den-chuot',
	'den led'                 => 'pa_den-chuot',
);

$product_ids = get_posts(
	array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);

if ( ! $dry_run ) {
	wp_defer_term_counting( true );
}

$scanned         = count( $product_ids );
$promoted_terms  = 0;
$synced_products = 0;

foreach ( $product_ids as $pid ) {
	$pid        = (int) $pid;
	$prod_attrs = get_post_meta( $pid, '_product_attributes', true );
	if ( is_array( $prod_attrs ) && ! empty( $prod_attrs ) ) {
		$attrs_changed = false;
		foreach ( $prod_attrs as $attr_key => $meta ) {
			if ( ! is_array( $meta ) || ! empty( $meta['is_taxonomy'] ) ) {
				continue;
			}
			$raw_name  = (string) ( $meta['name'] ?? $attr_key );
			$norm_name = shopdongho_normalize_text_ascii( $raw_name );
			$target_tax = $label_to_tax[ $norm_name ] ?? '';
			if ( '' === $target_tax || ! taxonomy_exists( $target_tax ) ) {
				continue;
			}
			$vals = $split_attr_values( (string) ( $meta['value'] ?? '' ) );
			if ( empty( $vals ) ) {
				continue;
			}

			if ( $dry_run ) {
				$promoted_terms += count( $vals );
				continue;
			}

			$existing_names = shopdongho_get_term_names_safe( $pid, $target_tax );
			$merged_names   = array_values( array_unique( array_merge( $existing_names, $vals ) ) );
			$tids           = array();
			foreach ( $merged_names as $n ) {
				$term = term_exists( $n, $target_tax );
				if ( ! $term ) {
					$term = wp_insert_term( $n, $target_tax, array( 'slug' => sanitize_title( $n ) ) );
				}
				if ( ! is_wp_error( $term ) ) {
					$tids[] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
				}
			}
			if ( ! empty( $tids ) ) {
				wp_set_object_terms( $pid, $tids, $target_tax, false );
				$prod_attrs[ $target_tax ] = array(
					'name'         => $target_tax,
					'value'        => '',
					'position'     => (int) ( $meta['position'] ?? 20 ),
					'is_visible'   => ! empty( $meta['is_visible'] ) ? 1 : 0,
					'is_variation' => 0,
					'is_taxonomy'  => 1,
				);
				$attrs_changed   = true;
				$promoted_terms += count( $vals );
			}
		}
		if ( ! $dry_run && $attrs_changed ) {
			update_post_meta( $pid, '_product_attributes', $prod_attrs );
		}
	}

	if ( ! $dry_run ) {
		$post_obj = get_post( $pid );
		if ( $post_obj instanceof WP_Post ) {
			shopdongho_sync_product_filter_attributes( $pid, $post_obj, true );
		}
	}
	$synced_products++;
}

if ( ! $dry_run ) {
	wp_defer_term_counting( false );
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}
}

echo sprintf(
	"[sync-filter-attributes] mode=%s | managed_tax=%d | created_tax=%d | products_scanned=%d | synced=%d | promoted_values=%d\n",
	$dry_run ? 'DRY-RUN' : 'APPLY',
	$managed_count,
	count( $ensured_created ),
	$scanned,
	$synced_products,
	$promoted_terms
);
