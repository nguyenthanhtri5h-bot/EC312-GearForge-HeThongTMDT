<?php
/**
 * Cấu hình trung tâm & bảng bật/tắt tính năng cho Bộ lọc Sản phẩm ShopDongHo.
 *
 * HƯỚNG DẪN NHANH CHO UX/UI DESIGNER & QUẢN TRỊ VIÊN:
 * - Muốn TẮT toàn bộ CSS mặc định để tự viết giao diện mới 100%:
 *     Đổi 'enable_default_css' => false
 * - Muốn CHỈ DÙNG BỘ LỌC + THANH DANH MỤC (tắt Mega Menu trên Header):
 *     Đổi 'enable_megamenu' => false
 * - Có thể ghi đè bất kỳ cấu hình nào từ functions.php bằng filter 'shopdongho_filters_config'.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lấy cấu hình hiện tại của hệ thống bộ lọc (hoặc lấy riêng 1 khóa cấu hình).
 *
 * @param string|null $key     Tên khóa cần lấy (null để lấy toàn bộ mảng).
 * @param mixed       $default Giá trị mặc định nếu không tồn tại khóa.
 * @return mixed
 */
function shopdongho_filters_config( ?string $key = null, $default = null ) {
	$config = array(
		// ====================================================================
		// CÔNG TẮC BẬT / TẮT TÍNH NĂNG (Đổi true <-> false để bật hoặc tắt)
		// ====================================================================

		// Bật/tắt CSS giao diện mặc định (assets/megamenu.css & assets/shop-filters.css).
		// Đặt false nếu UX/UI Designer muốn tự thiết kế giao diện hoàn toàn mới.
		'enable_default_css'          => true,

		// Bật/tắt Mega Menu "Danh mục" trên Header (đổi false nếu chỉ gửi bộ lọc & danh mục).
		'enable_megamenu'             => true,

		// Bật/tắt thanh chuyển danh mục (Tất cả / Laptop / PC / Phụ kiện / Linh kiện) trên trang Shop.
		'enable_category_switcher'    => true,

		// Bật/tắt JS đóng/mở từng ô bộ lọc (Accordion) trên cột lọc.
		'enable_accordion_script'     => true,

		// Bật/tắt tự động chuẩn hóa & đồng bộ thuộc tính pa_* khi Lưu/Cập nhật sản phẩm.
		'enable_auto_sync'            => true,

		// Bật/tắt tự tạo các thuộc tính pa_* còn thiếu khi cài sang site WooCommerce mới.
		'enable_bootstrap_attributes' => true,

		// Số lượng tùy chọn hiển thị tối đa trước khi gom vào nút "Xem thêm (N)".
		'checkbox_display_limit'      => 5,

		// Hook hiển thị thanh chuyển danh mục: để rỗng '' để tự nhận theme Flatsome
		// ('flatsome_after_header') hoặc tự chuyển về 'woocommerce_before_main_content' trên theme khác.
		'switcher_hook'               => '',

		// Selector chèn nút "Danh mục" của Mega Menu (tự fallback sang selector phổ biến nếu đổi theme).
		'megamenu_desktop_selector'         => '#masthead .header-nav-main.nav-left',
		'megamenu_mobile_selector'          => '#masthead .mobile-nav.nav-left',
		'megamenu_fallback_selectors'       => array(
			'header nav ul',
			'.main-navigation ul',
			'.wp-block-navigation__container',
		),
		'megamenu_mobile_fallback_selectors' => array(
			'header .mobile-nav',
			'.mobile-nav ul',
			'header nav ul',
		),

		// ====================================================================
		// ÁNH XẠ SLUG DANH MỤC (Không dùng ID số cứng - tự khớp theo slug)
		// Thứ tự ưu tiên: hệ thống ưu tiên danh mục có sản phẩm trước.
		// ====================================================================
		'categories'                  => array(
			'laptop'           => array( 'laptop-2', 'laptop' ),
			'laptop-gaming'    => array( 'laptop-gaming' ),
			'laptop-do-hoa'    => array( 'laptop-do-hoa' ),
			'laptop-van-phong' => array( 'laptop-van-phong' ),
			'laptop-sinh-vien' => array( 'laptop-sinh-vien' ),
			'pc'               => array( 'pc' ),
			'pc-gaming'        => array( 'pc-gaming' ),
			'pc-do-hoa'        => array( 'pc-do-hoa' ),
			'pc-van-phong'     => array( 'pc-van-phong' ),
			'linhkien'         => array( 'linh-kien' ),
			'ram'              => array( 'ram' ),
			'cpu'              => array( 'cpu' ),
			'vga'              => array( 'vga' ),
			'phukien'          => array( 'gear', 'phu-kien', 'linh-kien-phu-kien' ),
			'ban-phim'         => array( 'ban-phim' ),
			'chuot'            => array( 'chuot-may-tinh', 'chuot' ),
			'lot-chuot'        => array( 'lot-chuot' ),
		),

		// Danh sách slug thuộc từng nhóm lớn để nhận diện bộ lọc cha/con.
		'group_slugs'                 => array(
			'laptop'   => array( 'laptop-2', 'laptop', 'laptop-gaming', 'laptop-van-phong', 'laptop-do-hoa', 'laptop-sinh-vien' ),
			'pc'       => array( 'pc', 'pc-gaming', 'pc-do-hoa', 'pc-van-phong' ),
			'linhkien' => array( 'linh-kien', 'ram', 'cpu', 'vga' ),
			'phukien'  => array( 'gear', 'phu-kien', 'ban-phim', 'chuot-may-tinh', 'chuot', 'lot-chuot', 'linh-kien-phu-kien' ),
		),

		// Danh sách slug nhận diện trang con chi tiết bên trong từng nhóm.
		'submode_slugs'               => array(
			'laptop'   => array(
				'gaming'    => array( 'laptop-gaming' ),
				'do-hoa'    => array( 'laptop-do-hoa' ),
				'van-phong' => array( 'laptop-van-phong' ),
				'sinh-vien' => array( 'laptop-sinh-vien' ),
			),
			'pc'       => array(
				'gaming'    => array( 'pc-gaming' ),
				'do-hoa'    => array( 'pc-do-hoa' ),
				'van-phong' => array( 'pc-van-phong' ),
			),
			'linhkien' => array(
				'ram' => array( 'ram' ),
				'cpu' => array( 'cpu' ),
				'vga' => array( 'vga' ),
			),
			'phukien'  => array(
				'ban-phim'  => array( 'ban-phim' ),
				'chuot'     => array( 'chuot-may-tinh', 'chuot' ),
				'lot-chuot' => array( 'lot-chuot' ),
			),
		),
	);

	/**
	 * Cho phép ghi đè cấu hình từ theme/child theme hoặc plugin khác.
	 */
	$config = apply_filters( 'shopdongho_filters_config', $config );

	if ( null === $key ) {
		return $config;
	}

	return array_key_exists( $key, $config ) ? $config[ $key ] : $default;
}

/**
 * Danh sách toàn bộ 31 thuộc tính toàn cục (pa_*) mà bộ lọc sử dụng.
 * Dùng để tự khởi tạo khi chuyển sang site WooCommerce mới.
 *
 * @return array<string, array{label:string, order_by:string}>
 */
function shopdongho_get_managed_attributes(): array {
	return array(
		'thuong-hieu'           => array( 'label' => 'Thương hiệu', 'order_by' => 'menu_order' ),
		'nhu-cau'               => array( 'label' => 'Nhu cầu', 'order_by' => 'menu_order' ),
		'dung-luong-ram'        => array( 'label' => 'Dung lượng RAM', 'order_by' => 'menu_order' ),
		'dong-cpu'              => array( 'label' => 'Dòng CPU', 'order_by' => 'menu_order' ),
		'dong-gpu'              => array( 'label' => 'Card đồ họa (GPU)', 'order_by' => 'menu_order' ),
		'nhom-cpu'              => array( 'label' => 'Vi xử lý (CPU)', 'order_by' => 'menu_order' ),
		'nhom-gpu'              => array( 'label' => 'Card đồ họa (GPU)', 'order_by' => 'menu_order' ),
		'chipset-mainboard'     => array( 'label' => 'Dòng Mainboard', 'order_by' => 'menu_order' ),
		'dung-luong-o-cung'     => array( 'label' => 'Dung lượng Ổ cứng / SSD', 'order_by' => 'menu_order' ),
		'kich-thuoc-man-hinh'   => array( 'label' => 'Kích thước màn hình', 'order_by' => 'menu_order' ),
		'hang-san-xuat'         => array( 'label' => 'Hãng sản xuất', 'order_by' => 'menu_order' ),
		'loai-gear'             => array( 'label' => 'Gear', 'order_by' => 'menu_order' ),
		'loai-ram'              => array( 'label' => 'Loại RAM', 'order_by' => 'menu_order' ),
		'bus-ram'               => array( 'label' => 'Bus RAM', 'order_by' => 'menu_order' ),
		'ho-tro'                => array( 'label' => 'Hỗ trợ', 'order_by' => 'menu_order' ),
		'dong-san-pham'         => array( 'label' => 'Dòng sản phẩm', 'order_by' => 'menu_order' ),
		'chipset'               => array( 'label' => 'Chipset', 'order_by' => 'menu_order' ),
		'kieu-bo-nho'           => array( 'label' => 'Kiểu bộ nhớ', 'order_by' => 'menu_order' ),
		'loai-gpu'              => array( 'label' => 'Loại GPU', 'order_by' => 'menu_order' ),
		'ket-noi'               => array( 'label' => 'Kết nối', 'order_by' => 'menu_order' ),
		'kich-thuoc'            => array( 'label' => 'Kích thước', 'order_by' => 'menu_order' ),
		'vram'                  => array( 'label' => 'Dung lượng VRAM', 'order_by' => 'menu_order' ),
		'socket'                => array( 'label' => 'Socket', 'order_by' => 'menu_order' ),
		'loai-ban-phim'         => array( 'label' => 'Loại bàn phím', 'order_by' => 'menu_order' ),
		'chat-lieu'             => array( 'label' => 'Chất liệu', 'order_by' => 'menu_order' ),
		'den-ban-phim'          => array( 'label' => 'Đèn bàn phím', 'order_by' => 'menu_order' ),
		'den-chuot'             => array( 'label' => 'Đèn của chuột', 'order_by' => 'menu_order' ),
		'so-nhan'               => array( 'label' => 'Số nhân', 'order_by' => 'menu_order' ),
		'so-luong'              => array( 'label' => 'Số luồng', 'order_by' => 'menu_order' ),
		'the-loai-game'         => array( 'label' => 'Thể loại game', 'order_by' => 'menu_order' ),
		'tac-vu-do-hoa-phu-hop' => array( 'label' => 'Tác vụ đồ họa phù hợp', 'order_by' => 'menu_order' ),
	);
}
