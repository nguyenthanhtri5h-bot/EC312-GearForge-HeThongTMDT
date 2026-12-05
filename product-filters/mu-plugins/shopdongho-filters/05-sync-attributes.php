<?php
/**
 * [PHẦN 5] Tự động chuẩn hóa & đồng bộ thuộc tính khi Lưu/Cập nhật sản phẩm.
 * Chỉ dùng slug danh mục thay cho ID số cứng để dùng lại được trên bất kỳ site WooCommerce nào.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'save_post_product', 'shopdongho_sync_product_filter_attributes', 20, 3 );
add_action( 'woocommerce_update_product', 'shopdongho_sync_product_filter_attributes_by_id', 20, 1 );

/**
 * Kích hoạt đồng bộ khi WooCommerce update sản phẩm qua CRUD/API.
 *
 * @param int $product_id ID sản phẩm.
 */
function shopdongho_sync_product_filter_attributes_by_id( $product_id ): void {
	$post = get_post( $product_id );
	if ( $post && 'product' === $post->post_type ) {
		shopdongho_sync_product_filter_attributes( $product_id, $post, true );
	}
}

/**
 * Tách nhóm hãng CPU ('Intel', 'AMD', 'Apple', 'Snapdragon') từ chuỗi thông số/tên SP.
 */
function shopdongho_extract_cpu_group( string $src ): ?string {
	if ( preg_match( '/\bIntel\b|\bCore\b/i', $src ) ) {
		return 'Intel';
	}
	if ( preg_match( '/\bAMD\b|\bRyzen\b/i', $src ) ) {
		return 'AMD';
	}
	if ( preg_match( '/\bApple\b|\bMacBook\b|\bMac\s+(?:mini|Studio)\b|\biMac\b/i', $src ) ) {
		return 'Apple';
	}
	if ( preg_match( '/\bSnapdragon\b|\bQualcomm\b/i', $src ) ) {
		return 'Snapdragon';
	}
	return null;
}

/**
 * Tách nhóm hãng GPU ('NVIDIA', 'AMD', 'Intel', 'Apple', 'Qualcomm') từ chuỗi thông số/tên SP.
 */
function shopdongho_extract_gpu_group( string $src ): ?string {
	if ( preg_match( '/\bNVIDIA\b|\bGeForce\b|\bRTX\b|\bGTX\b|\bGT\s*\d|\bMX\d/i', $src ) ) {
		return 'NVIDIA';
	}
	if ( preg_match( '/\bAMD\b|\bRadeon\b|\bRX\s*\d/i', $src ) ) {
		return 'AMD';
	}
	if ( preg_match( '/\bIntel\b|\bArc\b/i', $src ) ) {
		return 'Intel';
	}
	if ( preg_match( '/\bApple\b/i', $src ) ) {
		return 'Apple';
	}
	if ( preg_match( '/\bQualcomm\b|\bAdreno\b/i', $src ) ) {
		return 'Qualcomm';
	}
	return null;
}

/**
 * Chuẩn hóa kiểu kết nối ('Có dây', 'Không dây', 'Bluetooth') cho Bàn phím & Chuột.
 *
 * @return string[]
 */
function shopdongho_classify_connection_types( string $raw_ket_noi, string $title = '' ): array {
	$detect = static function ( string $src ): array {
		$norm      = shopdongho_normalize_text_ascii( $src );
		$wired_src = preg_replace( '/(?:qua\s*)?dau\s*thu\s*usb|usb\s*receiver/i', ' ', $norm );
		$out       = array();
		if ( preg_match( '/\bco day\b|\bwired\b|\btype[\s-]*c\b|usb\s*2\.0|usb\s*\(loai\s*a\)|\busb\b/i', $wired_src ) ) {
			$out[] = 'Có dây';
		}
		if ( preg_match( '/khong day|wireless|2\.4\s*g|rf\s*2\.4|hyperspeed|lightspeed/i', $norm ) ) {
			$out[] = 'Không dây';
		}
		if ( preg_match( '/bluetooth/i', $norm ) ) {
			$out[] = 'Bluetooth';
		}
		return array_values( array_unique( $out ) );
	};

	$conns = $detect( $raw_ket_noi );
	if ( empty( $conns ) && '' !== $title ) {
		$conns = $detect( $title );
	}
	return $conns;
}

/**
 * Nhận diện sản phẩm thuộc nhóm/phân loại nào chỉ dựa trên danh sách slug (không dùng ID cứng).
 *
 * @param string[] $all_slugs Mảng slug của chính danh mục sản phẩm và các danh mục cha.
 * @return array<string, bool>
 */
function shopdongho_sync_detect_groups_from_slugs( array $all_slugs ): array {
	$all_slugs   = array_values( array_unique( array_filter( array_map( 'strval', $all_slugs ) ) ) );
	$group_map   = shopdongho_filters_config( 'group_slugs', array() );
	$submode_map = shopdongho_filters_config( 'submode_slugs', array() );

	$has_any = static function ( array $candidates ) use ( $all_slugs ): bool {
		return count( array_intersect( $all_slugs, $candidates ) ) > 0;
	};
	$has_prefix = static function ( array $prefixes ) use ( $all_slugs ): bool {
		foreach ( $all_slugs as $slug ) {
			foreach ( $prefixes as $prefix ) {
				if ( $slug === $prefix || 0 === strpos( $slug, $prefix . '-' ) ) {
					return true;
				}
			}
		}
		return false;
	};

	$is_ram_comp = $has_any( $submode_map['linhkien']['ram'] ?? array( 'ram' ) ) || $has_prefix( array( 'ram' ) );
	$is_cpu_comp = $has_any( $submode_map['linhkien']['cpu'] ?? array( 'cpu' ) ) || $has_prefix( array( 'cpu' ) );
	$is_vga_comp = $has_any( $submode_map['linhkien']['vga'] ?? array( 'vga' ) ) || $has_prefix( array( 'vga' ) );
	$is_kb       = $has_any( $submode_map['phukien']['ban-phim'] ?? array( 'ban-phim' ) ) || $has_prefix( array( 'ban-phim' ) );
	$is_ms       = $has_any( $submode_map['phukien']['chuot'] ?? array( 'chuot-may-tinh', 'chuot' ) ) || $has_prefix( array( 'chuot-may-tinh', 'chuot' ) );
	$is_pad      = $has_any( $submode_map['phukien']['lot-chuot'] ?? array( 'lot-chuot' ) ) || $has_prefix( array( 'lot-chuot' ) );
	// Lưu ý: KHÔNG ghép 'linh-kien-phu-kien' vào $is_gear để tránh nhận nhầm linh kiện / danh mục cha thành Gear.
	$is_gear     = $is_kb || $is_ms || $is_pad || $has_any( array( 'gear', 'phu-kien' ) ) || $has_prefix( array( 'gear', 'phu-kien' ) );
	$is_pc       = $has_any( $group_map['pc'] ?? array( 'pc', 'pc-gaming', 'pc-do-hoa', 'pc-van-phong' ) );
	$is_laptop   = $has_any( $group_map['laptop'] ?? array( 'laptop-2', 'laptop', 'laptop-gaming', 'laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien' ) );

	return array(
		'is_ram_comp' => $is_ram_comp,
		'is_cpu_comp' => $is_cpu_comp,
		'is_vga_comp' => $is_vga_comp,
		'is_kb'       => $is_kb,
		'is_ms'       => $is_ms,
		'is_pad'      => $is_pad,
		'is_gear'     => $is_gear,
		'is_pc'       => $is_pc,
		'is_laptop'   => $is_laptop,
	);
}

/**
 * Đọc an toàn danh sách tên term của 1 taxonomy trên sản phẩm (tránh fatal WP_Error khi site mới chưa có taxonomy thô).
 *
 * @return string[]
 */
function shopdongho_get_term_names_safe( int $post_id, string $taxonomy ): array {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return array();
	}
	$terms = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'names' ) );
	return ( is_array( $terms ) && ! is_wp_error( $terms ) ) ? $terms : array();
}

/**
 * Helper chuyển danh sách key danh mục sang mảng term_id hợp lệ.
 *
 * @param string[] $keys
 * @return int[]
 */
function shopdongho_resolve_cat_ids( array $keys ): array {
	$ids = array();
	foreach ( $keys as $key ) {
		$term = shopdongho_resolve_cat_term( $key );
		if ( $term instanceof WP_Term ) {
			$ids[] = (int) $term->term_id;
		}
	}
	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Đồng bộ thuộc tính lọc chuẩn hóa khi lưu/cập nhật bất kỳ sản phẩm nào.
 *
 * @param int     $post_id ID sản phẩm.
 * @param WP_Post $post    Đối tượng post.
 * @param bool    $update  Có phải đang cập nhật hay không.
 */
function shopdongho_sync_product_filter_attributes( $post_id, $post, $update ): void {
	static $syncing = array();
	if ( ! shopdongho_filters_config( 'enable_auto_sync', true ) ) {
		return;
	}
	if ( isset( $syncing[ $post_id ] ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( ! $post || 'product' !== $post->post_type || 'auto-draft' === $post->post_status ) {
		return;
	}

	$syncing[ $post_id ] = true;

	$title     = $post->post_title;
	$cat_terms = wp_get_object_terms( $post_id, 'product_cat' );
	$all_slugs = array();
	if ( is_array( $cat_terms ) ) {
		foreach ( $cat_terms as $ct ) {
			if ( $ct instanceof WP_Term ) {
				$all_slugs = array_merge( $all_slugs, shopdongho_get_term_and_ancestor_slugs( $ct ) );
			}
		}
	}

	$flags       = shopdongho_sync_detect_groups_from_slugs( $all_slugs );
	$is_ram_comp = $flags['is_ram_comp'];
	$is_cpu_comp = $flags['is_cpu_comp'];
	$is_vga_comp = $flags['is_vga_comp'];
	$is_kb       = $flags['is_kb'];
	$is_ms       = $flags['is_ms'];
	$is_pad      = $flags['is_pad'];
	$is_gear     = $flags['is_gear'];
	$is_pc       = $flags['is_pc'];
	$is_laptop   = $flags['is_laptop'];

	$prod_attrs = get_post_meta( $post_id, '_product_attributes', true );
	if ( ! is_array( $prod_attrs ) ) {
		$prod_attrs = array();
	}

	$assign_helper = static function ( $taxonomy, $term_name, $position, int $is_visible = 0 ) use ( $post_id, &$prod_attrs ): void {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			return;
		}
		$names = is_array( $term_name ) ? $term_name : ( $term_name ? array( $term_name ) : array() );
		if ( ! empty( $names ) ) {
			$tids = array();
			foreach ( $names as $n ) {
				$term = term_exists( $n, $taxonomy );
				if ( ! $term ) {
					$term = wp_insert_term( $n, $taxonomy, array( 'slug' => sanitize_title( $n ) ) );
				}
				if ( ! is_wp_error( $term ) ) {
					$tids[] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
				}
			}
			wp_set_object_terms( $post_id, $tids, $taxonomy, false );
			$prod_attrs[ $taxonomy ] = array(
				'name'         => $taxonomy,
				'value'        => '',
				'position'     => $position,
				'is_visible'   => $is_visible ? 1 : 0,
				'is_variation' => 0,
				'is_taxonomy'  => 1,
			);
		} else {
			wp_set_object_terms( $post_id, array(), $taxonomy, false );
			unset( $prod_attrs[ $taxonomy ] );
		}
	};

	// --- 5.1. ĐỒNG BỘ THUỘC TÍNH: RAM (Linh kiện) ---
	if ( $is_ram_comp ) {
		$ram_cats = shopdongho_resolve_cat_ids( array( 'linhkien', 'ram' ) );
		if ( ! empty( $ram_cats ) ) {
			wp_set_object_terms( $post_id, $ram_cats, 'product_cat', true );
		}
		$dl_terms = shopdongho_get_term_names_safe( $post_id, 'pa_dung-luong' );
		$hsx      = shopdongho_get_term_names_safe( $post_id, 'pa_hang-san-xuat' );
		$ram_src  = implode( ' ', $dl_terms ) . ' ' . $title;
		$ram_val  = null;
		if ( preg_match( '/\b(8|16|24|32|64)\s*GB\b/i', $ram_src, $m ) ) {
			$ram_val = intval( $m[1] ) . 'GB';
		}
		if ( $ram_val ) {
			$assign_helper( 'pa_dung-luong-ram', $ram_val, 10 );
		}
		$existing_brands = shopdongho_get_term_names_safe( $post_id, 'pa_thuong-hieu' );
		if ( ! empty( $hsx ) && empty( $existing_brands ) ) {
			$assign_helper( 'pa_thuong-hieu', $hsx[0], 13 );
		}
		update_post_meta( $post_id, '_product_attributes', $prod_attrs );
		unset( $syncing[ $post_id ] );
		return;
	}

	// --- 5.2. ĐỒNG BỘ THUỘC TÍNH: CPU (Linh kiện) ---
	if ( $is_cpu_comp ) {
		$cpu_cats = shopdongho_resolve_cat_ids( array( 'linhkien', 'cpu' ) );
		if ( ! empty( $cpu_cats ) ) {
			wp_set_object_terms( $post_id, $cpu_cats, 'product_cat', true );
		}
		$hsx     = shopdongho_get_term_names_safe( $post_id, 'pa_hang-san-xuat' );
		$cpu_src = implode( ' ', $hsx ) . ' ' . $title;
		$brand   = null;
		if ( preg_match( '/\b(AMD|Ryzen)\b/i', $cpu_src ) ) {
			$brand = 'AMD';
		} elseif ( preg_match( '/\b(Intel|ITEL|Core)\b/i', $cpu_src ) ) {
			$brand = 'Intel';
		}
		if ( $brand ) {
			$pos_hsx = isset( $prod_attrs['pa_hang-san-xuat']['position'] ) ? (int) $prod_attrs['pa_hang-san-xuat']['position'] : 1;
			$assign_helper( 'pa_hang-san-xuat', $brand, $pos_hsx, 1 );
			$assign_helper( 'pa_thuong-hieu', $brand, 13 );
		}

		$sock_terms = shopdongho_get_term_names_safe( $post_id, 'pa_socket' );
		$sock_src   = shopdongho_normalize_text_ascii( implode( ' ', $sock_terms ) . ' ' . $title );
		$sock_val   = null;
		if ( false !== strpos( $sock_src, '1700' ) ) {
			$sock_val = 'LGA 1700';
		} elseif ( false !== strpos( $sock_src, '1851' ) ) {
			$sock_val = 'LGA 1851';
		} elseif ( false !== strpos( $sock_src, 'am5' ) ) {
			$sock_val = 'AM5';
		} elseif ( false !== strpos( $sock_src, 'am4' ) ) {
			$sock_val = 'AM4';
		}
		if ( $sock_val ) {
			$pos_sock = isset( $prod_attrs['pa_socket']['position'] ) ? (int) $prod_attrs['pa_socket']['position'] : 2;
			$assign_helper( 'pa_socket', $sock_val, $pos_sock, 1 );
		}
		$nhom_cpu = shopdongho_extract_cpu_group( $cpu_src );
		if ( $nhom_cpu ) {
			$assign_helper( 'pa_nhom-cpu', $nhom_cpu, 26 );
		}

		if ( isset( $prod_attrs['so-nhan']['value'] ) && preg_match( '/\d+/', (string) $prod_attrs['so-nhan']['value'], $m ) ) {
			$pos_nhan = (int) ( $prod_attrs['so-nhan']['position'] ?? 4 );
			unset( $prod_attrs['so-nhan'] );
			$assign_helper( 'pa_so-nhan', $m[0], $pos_nhan, 1 );
		}
		if ( isset( $prod_attrs['so-luong']['value'] ) && preg_match( '/\d+/', (string) $prod_attrs['so-luong']['value'], $m ) ) {
			$pos_luong = (int) ( $prod_attrs['so-luong']['position'] ?? 5 );
			unset( $prod_attrs['so-luong'] );
			$assign_helper( 'pa_so-luong', $m[0], $pos_luong, 1 );
		}

		update_post_meta( $post_id, '_product_attributes', $prod_attrs );
		unset( $syncing[ $post_id ] );
		return;
	}

	// --- 5.3. ĐỒNG BỘ THUỘC TÍNH: VGA (Linh kiện) ---
	if ( $is_vga_comp ) {
		$vga_cats = shopdongho_resolve_cat_ids( array( 'linhkien', 'vga' ) );
		if ( ! empty( $vga_cats ) ) {
			wp_set_object_terms( $post_id, $vga_cats, 'product_cat', true );
		}
		$dl_terms = shopdongho_get_term_names_safe( $post_id, 'pa_dung-luong' );
		$vram     = ! empty( $dl_terms ) ? $dl_terms[0] : null;
		if ( ! $vram && preg_match( '/\b(2|4|6|8|12|16|32)\s*G?B\b/i', $title, $m ) ) {
			$vram = intval( $m[1] ) . 'GB';
		}
		if ( $vram ) {
			$assign_helper( 'pa_vram', $vram, 22 );
		}
		$chip_terms = shopdongho_get_term_names_safe( $post_id, 'pa_chipset' );
		$vga_src    = implode( ' ', $chip_terms ) . ' ' . $title;
		$nhom_gpu   = shopdongho_extract_gpu_group( $vga_src );
		if ( $nhom_gpu ) {
			$assign_helper( 'pa_nhom-gpu', $nhom_gpu, 27 );
		}
		update_post_meta( $post_id, '_product_attributes', $prod_attrs );
		unset( $syncing[ $post_id ] );
		return;
	}

	// --- 5.4. ĐỒNG BỘ THUỘC TÍNH: PHỤ KIỆN / GEAR (Bàn phím, Chuột, Lót chuột) ---
	if ( $is_gear ) {
		$gear_keys = array( 'phukien' );
		if ( $is_kb ) {
			$gear_keys[] = 'ban-phim';
		}
		if ( $is_ms ) {
			$gear_keys[] = 'chuot';
		}
		if ( $is_pad ) {
			$gear_keys[] = 'lot-chuot';
		}
		$gear_cats = shopdongho_resolve_cat_ids( $gear_keys );
		if ( ! empty( $gear_cats ) ) {
			wp_set_object_terms( $post_id, $gear_cats, 'product_cat', true );
		}
		$gear_val = $is_kb ? 'Bàn phím' : ( $is_ms ? 'Chuột máy tính' : ( $is_pad ? 'Lót chuột' : null ) );
		if ( $gear_val ) {
			$assign_helper( 'pa_loai-gear', $gear_val, 19 );
		}
		if ( $is_kb ) {
			$kn    = shopdongho_get_term_names_safe( $post_id, 'pa_ket-noi' );
			$conns = shopdongho_classify_connection_types( implode( ' ', $kn ), $title );
			if ( ! empty( $conns ) ) {
				$pos_kn = isset( $prod_attrs['pa_ket-noi']['position'] ) ? (int) $prod_attrs['pa_ket-noi']['position'] : 3;
				$assign_helper( 'pa_ket-noi', $conns, $pos_kn, 1 );
			}

			$lp     = shopdongho_get_term_names_safe( $post_id, 'pa_loai-ban-phim' );
			$lp_src = shopdongho_normalize_text_ascii( implode( ' ', $lp ) . ' ' . $title );
			if ( false !== strpos( $lp_src, 'gia co' ) ) {
				$bp_type = 'Bàn phím giả cơ';
			} elseif ( preg_match( '/\bban phim co\b|mechanical/', $lp_src ) ) {
				$bp_type = 'Bàn phím cơ';
			} else {
				$bp_type = 'Bàn phím văn phòng / Thường';
			}
			$pos_bp = isset( $prod_attrs['pa_loai-ban-phim']['position'] ) ? (int) $prod_attrs['pa_loai-ban-phim']['position'] : 2;
			$assign_helper( 'pa_loai-ban-phim', $bp_type, $pos_bp, 1 );

			$den_val = isset( $prod_attrs['den']['value'] ) ? shopdongho_normalize_text_ascii( (string) $prod_attrs['den']['value'] ) : '';
			if ( false !== strpos( $den_val, 'rgb' ) ) {
				$den_term = 'LED RGB';
			} elseif ( false !== strpos( $den_val, 'rainbow' ) || 'co' === $den_val ) {
				$den_term = 'Rainbow';
			} else {
				$den_term = 'Không LED';
			}
			$assign_helper( 'pa_den-ban-phim', $den_term, 28, 0 );
		}
		if ( $is_ms ) {
			$kn    = shopdongho_get_term_names_safe( $post_id, 'pa_ket-noi' );
			$conns = shopdongho_classify_connection_types( implode( ' ', $kn ), $title );
			if ( ! empty( $conns ) ) {
				$pos_kn = isset( $prod_attrs['pa_ket-noi']['position'] ) ? (int) $prod_attrs['pa_ket-noi']['position'] : 3;
				$assign_helper( 'pa_ket-noi', $conns, $pos_kn, 1 );
			}

			$ms_den_val = isset( $prod_attrs['den-led']['value'] ) ? shopdongho_normalize_text_ascii( (string) $prod_attrs['den-led']['value'] ) : '';
			if ( false !== strpos( $ms_den_val, 'rgb' ) ) {
				$ms_den_term = 'RGB';
			} elseif ( 'co' === $ms_den_val ) {
				$ms_den_term = 'Có';
			} else {
				$ms_den_term = 'Không có';
			}
			$assign_helper( 'pa_den-chuot', $ms_den_term, 29, 0 );
		}
		if ( $is_pad ) {
			$sz     = shopdongho_get_term_names_safe( $post_id, 'pa_kich-thuoc' );
			$sz_raw = implode( ' ', $sz );
			$src    = shopdongho_normalize_text_ascii( '' !== trim( $sz_raw ) ? $sz_raw : $title );
			$size   = 'M';
			if ( preg_match( '/\b(3xl|xxl)\b|90\s*x\s*40|40\s*x\s*90/', $src ) ) {
				$size = 'XXL';
			} elseif ( preg_match( '/\b(xl|extended)\b|720\s*x\s*280|30\s*x\s*70/', $src ) ) {
				$size = 'XL';
			} elseif ( preg_match( '/\b(l|large)\b/', $src ) ) {
				$size = 'L';
			} elseif ( preg_match( '/\b(m|medium)\b|360\s*x\s*280|27\.8\s*x\s*36|320mm\s*x\s*270mm/', $src ) ) {
				$size = 'M';
			} elseif ( preg_match( '/\b(s|small)\b|230\s*x\s*190/', $src ) ) {
				$size = 'S';
			}
			$pos_kt = isset( $prod_attrs['pa_kich-thuoc']['position'] ) ? (int) $prod_attrs['pa_kich-thuoc']['position'] : 2;
			$assign_helper( 'pa_kich-thuoc', $size, $pos_kt, 1 );

			$cl     = shopdongho_get_term_names_safe( $post_id, 'pa_chat-lieu' );
			$cl_raw = implode( ' ', $cl );
			$mats   = array();
			if ( '' !== $cl_raw ) {
				$cl_norm = shopdongho_normalize_text_ascii( $cl_raw );
				if ( preg_match( '/vai|polyester|multispandex|jersey|cloth|fabric|polyurethane/', $cl_norm ) ) {
					$mats[] = 'Vải';
				}
				if ( preg_match( '/cao su|rubber/', $cl_norm ) ) {
					$mats[] = 'Cao su';
				}
				if ( preg_match( '/kinh|glass/', $cl_norm ) ) {
					$mats[] = 'Kính';
				}
				if ( preg_match( '/nhua|plastic|polycarbonate/', $cl_norm ) ) {
					$mats[] = 'Nhựa';
				}
				if ( preg_match( '/\bda\b|leather/', $cl_norm ) ) {
					$mats[] = 'Da';
				}
			}
			if ( empty( $mats ) ) {
				$fb_norm = shopdongho_normalize_text_ascii( $title . ' ' . $post->post_excerpt . ' ' . wp_strip_all_tags( $post->post_content ) );
				if ( preg_match( '/firefly|polycarbonate|be mat cung|\bnhua\b/', $fb_norm ) ) {
					$mats[] = 'Nhựa';
				}
				if ( preg_match( '/\bkinh\b|glass/', $fb_norm ) ) {
					$mats[] = 'Kính';
				}
				if ( preg_match( '/\bda\b|leather/', $fb_norm ) ) {
					$mats[] = 'Da';
				}
				if ( preg_match( '/cao su|rubber/', $fb_norm ) ) {
					$mats[] = 'Cao su';
				}
				if ( preg_match( '/vai|cloth|fabric|polyester|strider|xsoft|knight|gundam|esport/', $fb_norm ) ) {
					$mats[] = 'Vải';
				}
				if ( empty( $mats ) ) {
					$mats[] = 'Vải';
				}
			}
			$pos_cl = isset( $prod_attrs['pa_chat-lieu']['position'] ) ? (int) $prod_attrs['pa_chat-lieu']['position'] : 3;
			$assign_helper( 'pa_chat-lieu', array_values( array_unique( $mats ) ), $pos_cl, 1 );
		}
		update_post_meta( $post_id, '_product_attributes', $prod_attrs );
		unset( $syncing[ $post_id ] );
		return;
	}

	// --- 5.5. ĐỒNG BỘ THUỘC TÍNH: LAPTOP & PC ---
	if ( ! $is_pc && ! $is_laptop ) {
		unset( $syncing[ $post_id ] );
		return;
	}

	$ram_full = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_ram' ) );
	$cpu_full = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_cpu' ) );
	$gpu_full = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_gpu' ) );
	$mb_full  = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_mainboard' ) );
	$ssd_full = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_ssd' ) );
	$oc_full  = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_o-cung' ) );
	$scr_full = implode( ' ', shopdongho_get_term_names_safe( $post_id, 'pa_man-hinh' ) );

	$ram_val = null;
	if ( preg_match( '/2\s*[\*x]\s*(\d+)\s*(?:GB)?/i', $ram_full, $m ) ) {
		$ram_val = ( intval( $m[1] ) * 2 ) . 'GB';
	} elseif ( preg_match( '/1\s*[\*x]\s*(\d+)\s*(?:GB)?/i', $ram_full, $m ) ) {
		$ram_val = intval( $m[1] ) . 'GB';
	} elseif ( preg_match( '/\b(\d+)\s*GB\b/i', $ram_full, $m ) ) {
		$ram_val = intval( $m[1] ) . 'GB';
	}
	$allowed_ram = array( '8GB', '16GB', '24GB', '32GB', '64GB' );

	$cpu_val   = null;
	$cpu_check = $cpu_full . ' ' . $title;
	$is_apple  = (bool) preg_match( '/Apple|MacBook|Mac\s+mini|Mac\s+Studio|iMac/iu', $cpu_check );
	if ( preg_match( '/Core(?:™|®|\s)+Ultra\s*9|Ultra\s*9/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core Ultra 9';
	} elseif ( preg_match( '/Core(?:™|®|\s)+Ultra\s*7|Ultra\s*7/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core Ultra 7';
	} elseif ( preg_match( '/Core(?:™|®|\s)+Ultra\s*5|Ultra\s*5/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core Ultra 5';
	} elseif ( preg_match( '/Core(?:™|®|\s)+i9|\bi9[\s-]/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core i9';
	} elseif ( preg_match( '/Core(?:™|®|\s)+i7|\bi7[\s-]/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core i7';
	} elseif ( preg_match( '/Core(?:™|®|\s)+i5|\bi5[\s-]/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core i5';
	} elseif ( preg_match( '/Core(?:™|®|\s)+i3|\bi3[\s-]/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core i3';
	} elseif ( preg_match( '/Core(?:™|®|\s)+7\b/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core 7';
	} elseif ( preg_match( '/Core(?:™|®|\s)+5\b/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core 5';
	} elseif ( preg_match( '/Core(?:™|®|\s)+3\b/iu', $cpu_check ) ) {
		$cpu_val = 'Intel Core 3';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+AI\s*Max/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen AI 9';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+AI\s*9/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen AI 9';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+A[Il]\s*7/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen AI 7';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+AI\s*5/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen AI 5';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+9|\bR9\b/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen 9';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+7|\bR7\b/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen 7';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+5|\bR5\b/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen 5';
	} elseif ( preg_match( '/Ryzen(?:™|®|\s)+3|\bR3\b/iu', $cpu_check ) ) {
		$cpu_val = 'AMD Ryzen 3';
	} elseif ( $is_apple && preg_match( '/Apple\s*M6|\bM6\b/iu', $cpu_check ) ) {
		$cpu_val = 'Apple M6';
	} elseif ( $is_apple && preg_match( '/Apple\s*M5\s*Max|\bM5\s*Max\b/iu', $cpu_check ) ) {
		$cpu_val = 'Apple M5 Max';
	} elseif ( $is_apple && preg_match( '/Apple\s*M5\s*Pro|\bM5\s*Pro\b/iu', $cpu_check ) ) {
		$cpu_val = 'Apple M5 Pro';
	} elseif ( $is_apple && preg_match( '/Apple\s*M5|\bM5\b/iu', $cpu_check ) ) {
		$cpu_val = 'Apple M5';
	} elseif ( $is_apple && preg_match( '/Apple\s*M4|\bM4\b/iu', $cpu_check ) ) {
		$cpu_val = 'Apple M4';
	} elseif ( $is_apple && preg_match( '/Apple\s*M2|\bM2\b/iu', $cpu_check ) ) {
		$cpu_val = 'Apple M2';
	} elseif ( $is_apple && preg_match( '/A18\s*Pro/iu', $cpu_check ) ) {
		$cpu_val = 'Apple A18 Pro';
	} elseif ( preg_match( '/Snapdragon/iu', $cpu_check ) ) {
		$cpu_val = 'Snapdragon X';
	}

	$gpu_val   = null;
	$gpu_check = $gpu_full . ' ' . $title . ' ' . $post->post_excerpt . ' ' . $post->post_content;
	if ( preg_match( '/RTX(?:™|®|\s)*5090/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5090';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*5080/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5080';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*5070\s*Ti/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5070 Ti';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*5070/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5070';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*5060\s*Ti/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5060 Ti';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*5060/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5060';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*5050/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 5050';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*4060/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 4060';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*4050/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 4050';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*3060/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 3060';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*3050/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 3050';
	} elseif ( preg_match( '/RTX(?:™|®|\s)*2050/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce RTX 2050';
	} elseif ( preg_match( '/MX570/iu', $gpu_check ) ) {
		$gpu_val = 'NVIDIA GeForce MX570A';
	} elseif ( preg_match( '/RX\s*7600/iu', $gpu_check ) ) {
		$gpu_val = 'AMD Radeon RX 7600';
	} elseif ( preg_match( '/RX\s*6600/iu', $gpu_check ) ) {
		$gpu_val = 'AMD Radeon RX 6600';
	} elseif ( preg_match( '/RX\s*6500(?:\s*XT)?/iu', $gpu_check ) ) {
		$gpu_val = 'AMD Radeon RX 6500 XT';
	} elseif ( preg_match( '/GPU\s*\d+\s*lõi|nhân\s*GPU/iu', $gpu_full ) ) {
		$gpu_val = 'Apple GPU';
	} elseif ( preg_match( '/Radeon/iu', $gpu_full ) ) {
		$gpu_val = 'AMD Radeon Graphics';
	} elseif ( preg_match( '/Intel.*Arc/iu', $gpu_full ) ) {
		$gpu_val = 'Intel Arc Graphics';
	} elseif ( preg_match( '/Intel/iu', $gpu_full ) ) {
		$gpu_val = 'Intel Graphics';
	} elseif ( preg_match( '/Adreno/iu', $gpu_full ) ) {
		$gpu_val = 'Qualcomm Adreno GPU';
	} elseif ( $is_pc ) {
		$gpu_val = ( false !== stripos( $cpu_val ?? '', 'AMD' ) ) ? 'AMD Radeon Graphics' : 'Intel Graphics';
	}

	$mb_val   = null;
	$mb_check = $mb_full . ' ' . $title;
	if ( preg_match( '/\b(H610|H810|B660|B760|B860|Z790|Z890|A520|B450|B550|B650|B840|X870E|X870)[A-Z]?\b/i', $mb_check, $m ) ) {
		$chip   = strtoupper( $m[1] );
		$mb_val = ( 'X870E' === $chip ) ? 'X870' : $chip;
	}

	$sto_val   = null;
	$sto_check = $oc_full . ' ' . $ssd_full . ' ' . $title;
	if ( preg_match( '/\b4\s*TB\b/i', $sto_check ) ) {
		$sto_val = '4TB';
	} elseif ( preg_match( '/\b2\s*TB|2T0\b/i', $sto_check ) ) {
		$sto_val = '2TB';
	} elseif ( preg_match( '/\b1\s*TB|1000G\b/i', $sto_check ) ) {
		$sto_val = '1TB';
	} elseif ( preg_match( '/\b(512|500)\s*G?B\b/i', $sto_check ) ) {
		$sto_val = '512GB';
	} elseif ( preg_match( '/\b(256|240)\s*G?B?\b/i', $sto_check ) ) {
		$sto_val = '256GB';
	}

	$scr_val = null;
	if ( $is_laptop && ! preg_match( '/Mac\s*(?:mini|Studio)/iu', $title ) ) {
		$scr_check = $scr_full . ' ' . $title;
		if ( preg_match( '/\b(13(?:\.\d+)?|14(?:\.\d+)?|15(?:\.\d+)?|16(?:\.\d+)?|17(?:\.\d+)?|18(?:\.\d+)?)\s*(?:"|inch\b)/iu', $scr_check, $m ) ) {
			$num = floatval( $m[1] );
			if ( $num < 13.8 ) {
				$scr_val = '13 - 13.6 inch';
			} elseif ( $num <= 14.6 ) {
				$scr_val = '14 - 14.5 inch';
			} elseif ( $num <= 15.8 ) {
				$scr_val = '15.3 - 15.6 inch';
			} else {
				$scr_val = '16 inch trở lên';
			}
		}
	}

	$brand_val = null;
	if ( preg_match( '/\b(MacBook|Apple|Mac\s+mini|Mac\s+Studio)\b/iu', $title ) ) {
		$brand_val = 'Apple';
	} elseif ( preg_match( '/\bASUS|ROG|TUF|Zenbook|Vivobook|ExpertBook\b/iu', $title ) ) {
		$brand_val = 'Asus';
	} elseif ( preg_match( '/\bAcer|Nitro|Predator|Aspire|Swift\b/iu', $title ) ) {
		$brand_val = 'Acer';
	} elseif ( preg_match( '/\bLenovo|Legion|LOQ|IdeaPad|ThinkBook|ThinkPad|Yoga\b/iu', $title ) ) {
		$brand_val = 'Lenovo';
	} elseif ( preg_match( '/\bHP|Victus|OmniBook\b/iu', $title ) ) {
		$brand_val = 'HP';
	} elseif ( preg_match( '/\bMSI|Katana|Cyborg|Vector|Modern|Prestige|Stealth\b/iu', $title ) ) {
		$brand_val = 'MSI';
	} elseif ( preg_match( '/\bDell|Inspiron\b/iu', $title ) ) {
		$brand_val = 'Dell';
	} elseif ( preg_match( '/\bGigabyte|AERO\b/iu', $title ) ) {
		$brand_val = 'Gigabyte';
	} elseif ( preg_match( '/\bLG|Gram\b/iu', $title ) ) {
		$brand_val = 'LG';
	} elseif ( preg_match( '/\bThunderobot\b/iu', $title ) ) {
		$brand_val = 'Thunderobot';
	}

	if ( in_array( $ram_val, $allowed_ram, true ) ) {
		$assign_helper( 'pa_dung-luong-ram', $ram_val, 10 );
	}
	if ( $cpu_val ) {
		$assign_helper( 'pa_dong-cpu', $cpu_val, 11 );
	}
	$nhom_cpu = shopdongho_extract_cpu_group( $cpu_val ?: $cpu_check );
	if ( $nhom_cpu ) {
		$assign_helper( 'pa_nhom-cpu', $nhom_cpu, 26 );
	}
	if ( $gpu_val ) {
		$assign_helper( 'pa_dong-gpu', $gpu_val, 12 );
	}
	$nhom_gpu = shopdongho_extract_gpu_group( $gpu_val ?: $gpu_check );
	if ( $nhom_gpu ) {
		$assign_helper( 'pa_nhom-gpu', $nhom_gpu, 27 );
	}
	if ( $mb_val ) {
		$assign_helper( 'pa_chipset-mainboard', $mb_val, 14 );
	}
	if ( $sto_val ) {
		$assign_helper( 'pa_dung-luong-o-cung', $sto_val, 15 );
	}
	if ( $scr_val ) {
		$assign_helper( 'pa_kich-thuoc-man-hinh', $scr_val, 16 );
	}
	if ( $brand_val && empty( shopdongho_get_term_names_safe( $post_id, 'pa_thuong-hieu' ) ) ) {
		$assign_helper( 'pa_thuong-hieu', $brand_val, 13 );
	}

	update_post_meta( $post_id, '_product_attributes', $prod_attrs );

	unset( $syncing[ $post_id ] );
}
