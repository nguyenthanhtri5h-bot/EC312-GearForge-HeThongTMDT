<?php
/**
 * [PHẦN 1] Nhận diện danh mục, phân nhóm trang & các hàm tra cứu theo SLUG.
 * Không sử dụng ID danh mục cứng để đảm bảo mang sang site WooCommerce khác chạy được ngay.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Chuẩn hóa chuỗi tiếng Việt NFD/NFC về ASCII chữ thường để so khớp từ khóa ổn định.
 */
function shopdongho_normalize_text_ascii( string $text ): string {
	if ( class_exists( 'Normalizer' ) ) {
		$normalized = Normalizer::normalize( $text, Normalizer::FORM_D );
		if ( is_string( $normalized ) ) {
			$text = $normalized;
		}
	}
	$text = preg_replace( '/\p{Mn}/u', '', $text );
	$text = str_replace( array( 'đ', 'Đ' ), array( 'd', 'd' ), $text );
	if ( function_exists( 'remove_accents' ) ) {
		$text = remove_accents( $text );
	}
	$text = preg_replace( '/\s+/', ' ', trim( (string) $text ) );
	return strtolower( $text );
}

/**
 * Đếm số sản phẩm hiển thị của 1 danh mục (tránh cộng đúp danh mục cha + con).
 *
 * @param WP_Term|mixed $term Đối tượng term product_cat.
 */
function shopdongho_get_category_display_count( $term ): int {
	if ( ! ( $term instanceof WP_Term ) ) {
		return 0;
	}
	if ( (int) $term->count > 0 ) {
		return (int) $term->count;
	}
	$children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $term->term_id,
			'hide_empty' => false,
		)
	);
	$total    = 0;
	if ( ! is_wp_error( $children ) && ! empty( $children ) ) {
		foreach ( $children as $child ) {
			$total += (int) $child->count;
		}
	}
	return $total;
}

/**
 * Tìm WP_Term của danh mục dựa trên khóa cấu hình hoặc slug.
 * Nếu có nhiều slug ứng viên (vd: 'laptop-2' và 'laptop'), ưu tiên danh mục đang có sản phẩm.
 */
function shopdongho_resolve_cat_term( string $key ): ?WP_Term {
	static $cache = array();
	if ( array_key_exists( $key, $cache ) ) {
		return $cache[ $key ];
	}

	$cat_map    = shopdongho_filters_config( 'categories', array() );
	$candidates = isset( $cat_map[ $key ] ) ? (array) $cat_map[ $key ] : array( $key );
	$fallback   = null;

	foreach ( $candidates as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! ( $term instanceof WP_Term ) ) {
			continue;
		}
		if ( null === $fallback ) {
			$fallback = $term;
		}
		if ( shopdongho_get_category_display_count( $term ) > 0 ) {
			$cache[ $key ] = $term;
			return $term;
		}
	}

	$cache[ $key ] = $fallback;
	return $fallback;
}

/**
 * Lấy danh sách slug của chính term đó + toàn bộ danh mục cha (ancestors).
 *
 * @return string[]
 */
function shopdongho_get_term_and_ancestor_slugs( WP_Term $term ): array {
	$ancestors = get_ancestors( $term->term_id, 'product_cat', 'taxonomy' );
	$slugs     = array( $term->slug );
	foreach ( $ancestors as $aid ) {
		$at = get_term( $aid, 'product_cat' );
		if ( $at instanceof WP_Term ) {
			$slugs[] = $at->slug;
		}
	}
	return array_values( array_unique( $slugs ) );
}

/**
 * Lấy WP_Term danh mục sản phẩm hiện tại (từ trang category hoặc tham số URL).
 */
function shopdongho_get_current_filter_term(): ?WP_Term {
	if ( is_product_category() ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term ) {
			return $queried;
		}
	}

	if ( ! empty( $_GET['categories'] ) && is_string( $_GET['categories'] ) ) {
		$slugs      = array_filter( array_map( 'sanitize_title', explode( ',', wp_unslash( $_GET['categories'] ) ) ) );
		$first_slug = reset( $slugs );
		if ( $first_slug ) {
			$t = get_term_by( 'slug', $first_slug, 'product_cat' );
			if ( $t instanceof WP_Term ) {
				return $t;
			}
		}
	}

	if ( ! empty( $_GET['product_cat'] ) && is_string( $_GET['product_cat'] ) ) {
		$t = get_term_by( 'slug', sanitize_title( wp_unslash( $_GET['product_cat'] ) ), 'product_cat' );
		if ( $t instanceof WP_Term ) {
			return $t;
		}
	}

	return null;
}

/**
 * Nhận diện nhóm danh mục chính hiện tại ('laptop', 'pc', 'linhkien', 'phukien', hoặc 'all').
 */
function shopdongho_get_current_filter_group(): string {
	$term = shopdongho_get_current_filter_term();
	if ( ! $term ) {
		return 'all';
	}

	$all_slugs  = shopdongho_get_term_and_ancestor_slugs( $term );
	$group_map  = shopdongho_filters_config( 'group_slugs', array() );

	foreach ( $group_map as $group_key => $candidate_slugs ) {
		if ( array_intersect( $all_slugs, (array) $candidate_slugs ) ) {
			return (string) $group_key;
		}
	}

	return 'all';
}

/**
 * Nhận diện submode của trang con bên trong 1 nhóm dựa trên slug trong config.php.
 */
function shopdongho_get_submode_for_group( string $group ): string {
	$term = shopdongho_get_current_filter_term();
	if ( ! $term ) {
		return 'all';
	}

	$submode_map = shopdongho_filters_config( 'submode_slugs', array() );
	if ( empty( $submode_map[ $group ] ) || ! is_array( $submode_map[ $group ] ) ) {
		return 'all';
	}

	foreach ( $submode_map[ $group ] as $submode => $slugs ) {
		if ( in_array( $term->slug, (array) $slugs, true ) ) {
			return (string) $submode;
		}
	}

	return 'all';
}

/**
 * Trả về URL term an toàn (tránh WP_Error truyền vào esc_url).
 */
function shopdongho_get_term_link_safe( ?WP_Term $term, string $fallback ): string {
	if ( $term instanceof WP_Term ) {
		$link = get_term_link( $term );
		if ( is_string( $link ) && ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return $fallback;
}

/**
 * Lấy danh sách term thuộc tính phổ biến bên trong 1 danh mục (bao gồm danh mục con, cache theo request).
 */
function shopdongho_get_cat_attribute_terms( int $cat_id, string $taxonomy, int $limit = 8, string $orderby = 'count' ): array {
	static $cache = array();
	$limit        = max( 1, $limit );
	if ( $cat_id <= 0 ) {
		return array();
	}

	$cache_key = $cat_id . '|' . $taxonomy . '|' . $limit . '|' . $orderby;
	if ( isset( $cache[ $cache_key ] ) ) {
		return $cache[ $cache_key ];
	}

	$children = get_term_children( $cat_id, 'product_cat' );
	$cat_ids  = array_merge( array( $cat_id ), is_array( $children ) ? array_map( 'intval', $children ) : array() );
	$cat_ids  = array_values( array_unique( array_filter( $cat_ids ) ) );
	if ( empty( $cat_ids ) ) {
		return array();
	}

	global $wpdb;
	$placeholders = implode( ',', array_fill( 0, count( $cat_ids ), '%d' ) );
	$params       = array_merge( $cat_ids, array( $taxonomy, $limit ) );

	if ( 'name' === $orderby ) {
		$sql = $wpdb->prepare(
			"SELECT t.name, t.slug, COUNT(DISTINCT p.ID) AS cnt
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->term_relationships} trc ON p.ID = trc.object_id
			INNER JOIN {$wpdb->term_taxonomy} ttc ON trc.term_taxonomy_id = ttc.term_taxonomy_id AND ttc.taxonomy = 'product_cat' AND ttc.term_id IN ({$placeholders})
			INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
			INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id AND tt.taxonomy = %s
			INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
			WHERE p.post_type = 'product' AND p.post_status = 'publish'
			GROUP BY t.term_id, t.name, t.slug
			ORDER BY t.name ASC
			LIMIT %d",
			$params
		);
	} else {
		$sql = $wpdb->prepare(
			"SELECT t.name, t.slug, COUNT(DISTINCT p.ID) AS cnt
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->term_relationships} trc ON p.ID = trc.object_id
			INNER JOIN {$wpdb->term_taxonomy} ttc ON trc.term_taxonomy_id = ttc.term_taxonomy_id AND ttc.taxonomy = 'product_cat' AND ttc.term_id IN ({$placeholders})
			INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
			INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id AND tt.taxonomy = %s
			INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
			WHERE p.post_type = 'product' AND p.post_status = 'publish'
			GROUP BY t.term_id, t.name, t.slug
			ORDER BY cnt DESC, t.name ASC
			LIMIT %d",
			$params
		);
	}

	$rows                = $wpdb->get_results( $sql, ARRAY_A );
	$cache[ $cache_key ] = is_array( $rows ) ? $rows : array();
	return $cache[ $cache_key ];
}

/**
 * Tạo URL lọc WooCommerce từ URL danh mục gốc + slug thuộc tính + slug giá trị.
 */
function shopdongho_filter_url( string $base_url, string $attr_slug, string $term_slug ): string {
	return add_query_arg(
		array(
			'filter_' . $attr_slug     => $term_slug,
			'query_type_' . $attr_slug => 'or',
		),
		$base_url
	);
}
