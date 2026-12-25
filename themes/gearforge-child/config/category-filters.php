<?php
/**
 * Per-category detailed filter specifications (GearForge per-category filter specifications).
 */

if (!defined('ABSPATH')) {
    exit;
}

$laptop_base_attrs = [
    ['thuong-hieu', 'Thương hiệu Laptop', 'count-desc'],
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
    ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
    ['nhom-gpu', 'Card đồ họa (GPU)', 'menu_order-asc'],
    ['dung-luong-o-cung', 'Ổ cứng SSD', 'menu_order-asc'],
    ['kich-thuoc-man-hinh', 'Kích thước màn hình', 'menu_order-asc'],
];

$laptop_gaming_attrs = [
    ['thuong-hieu', 'Thương hiệu Laptop', 'count-desc'],
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['the-loai-game', 'Thể loại game', 'menu_order-asc'],
    ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
    ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
    ['nhom-gpu', 'Card đồ họa (GPU)', 'menu_order-asc'],
    ['dung-luong-o-cung', 'Ổ cứng SSD', 'menu_order-asc'],
    ['kich-thuoc-man-hinh', 'Kích thước màn hình', 'menu_order-asc'],
];

$laptop_graphics_attrs = [
    ['thuong-hieu', 'Thương hiệu Laptop', 'count-desc'],
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['tac-vu-do-hoa-phu-hop', 'Tác vụ đồ họa phù hợp', 'menu_order-asc'],
    ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
    ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
    ['nhom-gpu', 'Card đồ họa (GPU)', 'menu_order-asc'],
    ['dung-luong-o-cung', 'Ổ cứng SSD', 'menu_order-asc'],
    ['kich-thuoc-man-hinh', 'Kích thước màn hình', 'menu_order-asc'],
];

$pc_base_attrs = [
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
    ['chipset-mainboard', 'Mainboard (Bo mạch chủ)', 'count-desc'],
    ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
    ['nhom-gpu', 'Card đồ họa (VGA / GPU)', 'menu_order-asc'],
    ['dung-luong-o-cung', 'Ổ cứng SSD', 'menu_order-asc'],
];

$pc_gaming_attrs = [
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['the-loai-game', 'Thể loại game', 'menu_order-asc'],
    ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
    ['chipset-mainboard', 'Mainboard (Bo mạch chủ)', 'count-desc'],
    ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
    ['nhom-gpu', 'Card đồ họa (VGA / GPU)', 'menu_order-asc'],
    ['dung-luong-o-cung', 'Ổ cứng SSD', 'menu_order-asc'],
];

$pc_graphics_attrs = [
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['tac-vu-do-hoa-phu-hop', 'Tác vụ đồ họa phù hợp', 'menu_order-asc'],
    ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
    ['chipset-mainboard', 'Mainboard (Bo mạch chủ)', 'count-desc'],
    ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
    ['nhom-gpu', 'Card đồ họa (VGA / GPU)', 'menu_order-asc'],
    ['dung-luong-o-cung', 'Ổ cứng SSD', 'menu_order-asc'],
];

$gear_all_attrs = [
    ['thuong-hieu', 'Thương hiệu', 'count-desc'],
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['ket-noi', 'Kiểu kết nối', 'menu_order-asc'],
    ['kich-thuoc', 'Kích thước lót chuột', 'menu_order-asc'],
];

$mouse_attrs = [
    ['thuong-hieu', 'Thương hiệu', 'count-desc'],
    ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
    ['ket-noi', 'Kiểu kết nối', 'menu_order-asc'],
    ['den-chuot', 'Đèn của chuột', 'menu_order-asc'],
];

return [
    'all' => [
        'scope_label' => 'Cửa hàng',
        'attrs'       => [
            ['thuong-hieu', 'Thương hiệu', 'count-desc'],
            ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
            ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
            ['nhom-cpu', 'Vi xử lý (CPU)', 'menu_order-asc'],
            ['nhom-gpu', 'Card đồ họa (GPU)', 'menu_order-asc'],
            ['dung-luong-o-cung', 'Ổ cứng / SSD', 'menu_order-asc'],
            ['chipset-mainboard', 'Mainboard (PC)', 'count-desc'],
            ['kich-thuoc-man-hinh', 'Màn hình (Laptop)', 'menu_order-asc'],
        ],
    ],
    'laptop'           => ['scope_label' => 'Laptop',           'attrs' => $laptop_base_attrs],
    'laptop-2'         => ['scope_label' => 'Laptop',           'attrs' => $laptop_base_attrs],
    'laptop-van-phong' => ['scope_label' => 'Laptop Văn Phòng', 'attrs' => $laptop_base_attrs],
    'laptop-sinh-vien' => ['scope_label' => 'Laptop Sinh Viên', 'attrs' => $laptop_base_attrs],
    'laptop-ultrabook' => ['scope_label' => 'Ultrabook & Đồ họa', 'attrs' => $laptop_graphics_attrs],
    'laptop-gaming'    => ['scope_label' => 'Laptop Gaming',    'attrs' => $laptop_gaming_attrs],
    'laptop-do-hoa'    => ['scope_label' => 'Laptop Đồ Họa',    'attrs' => $laptop_graphics_attrs],
    'pc'               => ['scope_label' => 'PC',               'attrs' => $pc_base_attrs],
    'pc-workstation'   => ['scope_label' => 'PC Workstation',   'attrs' => $pc_base_attrs],
    'pc-van-phong'     => ['scope_label' => 'PC Văn Phòng',     'attrs' => $pc_base_attrs],
    'pc-gaming'        => ['scope_label' => 'PC Gaming',        'attrs' => $pc_gaming_attrs],
    'pc-do-hoa'        => ['scope_label' => 'PC Đồ Họa',        'attrs' => $pc_graphics_attrs],
    'linh-kien' => [
        'scope_label' => 'Linh kiện',
        'attrs'       => [
            ['thuong-hieu', 'Hãng sản xuất', 'count-desc'],
            ['dung-luong-ram', 'RAM - Dung lượng', 'menu_order-asc'],
            ['loai-ram', 'RAM - Loại RAM', 'name-asc'],
            ['dong-san-pham', 'CPU - Dòng sản phẩm', 'name-asc'],
            ['socket', 'CPU - Socket', 'menu_order-asc'],
            ['vram', 'VGA - Dung lượng VRAM', 'menu_order-asc'],
            ['kieu-bo-nho', 'VGA - Kiểu bộ nhớ', 'name-asc'],
            ['loai-gpu', 'VGA - Loại GPU', 'count-desc'],
        ],
    ],
    'cpu' => [
        'scope_label' => 'CPU',
        'attrs'       => [
            ['hang-san-xuat', 'Hãng sản xuất', 'menu_order-asc'],
            ['dong-san-pham', 'Dòng sản phẩm', 'name-asc'],
            ['socket', 'Socket CPU', 'menu_order-asc'],
            ['so-nhan', 'Số nhân', 'menu_order-asc'],
            ['so-luong', 'Số luồng', 'menu_order-asc'],
        ],
    ],
    'ram' => [
        'scope_label' => 'RAM',
        'attrs'       => [
            ['thuong-hieu', 'Hãng sản xuất', 'count-desc'],
            ['dung-luong-ram', 'Dung lượng RAM', 'menu_order-asc'],
            ['loai-ram', 'Loại RAM', 'name-asc'],
            ['bus-ram', 'Bus RAM', 'menu_order-asc'],
            ['ho-tro', 'Chuẩn hỗ trợ', 'name-asc'],
        ],
    ],
    'vga' => [
        'scope_label' => 'VGA',
        'attrs'       => [
            ['thuong-hieu', 'Thương hiệu VGA', 'count-desc'],
            ['chipset', 'Hãng chip GPU', 'count-desc'],
            ['vram', 'Dung lượng VRAM', 'menu_order-asc'],
            ['kieu-bo-nho', 'Kiểu bộ nhớ', 'name-asc'],
            ['loai-gpu', 'Loại GPU', 'count-desc'],
        ],
    ],
    'gear'        => ['scope_label' => 'Gear & Phụ kiện', 'attrs' => $gear_all_attrs],
    'phu-kien'    => ['scope_label' => 'Gear & Phụ kiện', 'attrs' => $gear_all_attrs],
    'accessories' => ['scope_label' => 'Gear & Phụ kiện', 'attrs' => $gear_all_attrs],
    'ban-phim' => [
        'scope_label' => 'Bàn phím',
        'attrs'       => [
            ['thuong-hieu', 'Thương hiệu', 'count-desc'],
            ['loai-ban-phim', 'Loại bàn phím', 'menu_order-asc'],
            ['ket-noi', 'Kiểu kết nối', 'menu_order-asc'],
            ['den-ban-phim', 'Đèn bàn phím', 'menu_order-asc'],
            ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
        ],
    ],
    'chuot-may-tinh' => ['scope_label' => 'Chuột', 'attrs' => $mouse_attrs],
    'chuot'          => ['scope_label' => 'Chuột', 'attrs' => $mouse_attrs],
    'lot-chuot' => [
        'scope_label' => 'Lót chuột',
        'attrs'       => [
            ['thuong-hieu', 'Thương hiệu', 'count-desc'],
            ['kich-thuoc', 'Kích thước lót chuột', 'menu_order-asc'],
            ['chat-lieu', 'Chất liệu', 'menu_order-asc'],
            ['nhu-cau', 'Nhu cầu sử dụng', 'menu_order-asc'],
        ],
    ],
];
