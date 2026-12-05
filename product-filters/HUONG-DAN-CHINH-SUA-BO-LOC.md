# Hướng dẫn Chỉnh sửa & Tùy biến Bộ lọc Sản phẩm (Dành cho Role 3)

Tài liệu này giải thích kiến trúc và cách bạn (Role 3) tự chỉnh sửa, thêm bớt ô lọc, đổi thứ tự hoặc mở rộng loại con sao cho **giữ nguyên hoàn toàn giao diện hiện tại của GearForge Child**.

---

## 1. Kiến trúc luồng dữ liệu bộ lọc hiện tại

```mermaid
flowchart LR
    T["6 Tab GitHub (ShopPageView / CatalogFilterBar)"] -->|category slug| A["gf_ajax_flagship_catalog()"]
    A --> Q["gf_flagship_query_catalog() (functions.php)"]
    Q -->|Lọc danh mục| M["config/category-map.php (Aliases)"]
    Q -->|Đếm CPU/RAM/VGA hoặc Bàn phím/Chuột/Lót chuột| ST["$subtype_defs -> __subtype_*"]
    Q -->|Đọc cấu hình ô lọc theo danh mục| CF["config/category-filters.php"]
    CF -->|Truy vấn wp_term_relationships pa_*| F["facets[] + scopeLabel"]
    ST --> F
    F --> SB["ShopFilterSidebar.tsx (__subtype_* dưới Mức giá + regularFacets)"]
    F --> FB["CatalogFilterBar.tsx (Chip đang chọn + nút xóa ×)"]
```

**Điểm quan trọng cần nắm:**
- Giao diện sidebar (`ShopFilterSidebar.tsx`) **render động 100% theo mảng `facets[]` do PHP trả về**. Bạn không cần sửa React khi muốn thêm/bớt/đổi tên thuộc tính lọc `pa_*` cho từng danh mục — chỉ cần sửa **`gearforge-child/config/category-filters.php`**.
- Ngược lại, `FACET_GROUPS` (cứng trong `ShopFilterSidebar.tsx`) và `filterLocalProducts.ts` chỉ chạy làm **fallback** khi không kết nối được WordPress/AJAX.

---

## 2. Bảng tham chiếu cấu hình bộ lọc từng danh mục hiện tại

### 2.1. 6 tab chính trên đầu trang Shop (`ShopPageView.tsx`)

| Tab hiển thị | Slug gửi lên API | Các slug danh mục được gom | Scope Label | Danh sách thuộc tính `pa_*` & thứ tự sắp xếp |
|---|---|---|---|---|
| **TẤT CẢ** | `''` (`all`) | Toàn bộ 590 SP | `Cửa hàng` | `thuong-hieu` (`count-desc`), `nhu-cau`, `dung-luong-ram`, `nhom-cpu`, `nhom-gpu`, `dung-luong-o-cung`, `chipset-mainboard` (`count-desc`), `kich-thuoc-man-hinh` |
| **LAPTOP GAMING** | `laptop-gaming` | `laptop-gaming` | `Laptop Gaming` | `thuong-hieu` (`count-desc`), `nhu-cau`, **`the-loai-game`**, `dung-luong-ram`, `nhom-cpu`, `nhom-gpu`, `dung-luong-o-cung`, `kich-thuoc-man-hinh` |
| **ULTRABOOK & ĐỒ HỌA** | `laptop-ultrabook` | `laptop-van-phong`, `laptop-do-hoa`, `laptop-sinh-vien` | `Ultrabook & Đồ họa` | `thuong-hieu` (`count-desc`), `nhu-cau`, **`tac-vu-do-hoa-phu-hop`**, `dung-luong-ram`, `nhom-cpu`, `nhom-gpu`, `dung-luong-o-cung`, `kich-thuoc-man-hinh` |
| **PC WORKSTATION** | `pc-workstation` | `pc`, `pc-nguyen-bo`, `pc-gaming`, `pc-do-hoa`, `pc-van-phong`, `pc-van-phong-do-hoa` | `PC Workstation` | `nhu-cau`, `nhom-cpu`, `chipset-mainboard` (`count-desc`), `dung-luong-ram`, `nhom-gpu`, `dung-luong-o-cung` |
| **LINH KIỆN PC** | `linh-kien` | `linh-kien`, `cpu`, `ram`, `vga`, `ram-ssd` | `Linh kiện` | `[Ô dưới Mức giá: Loại linh kiện]` + `thuong-hieu` (`count-desc`), `dung-luong-ram`, `loai-ram` (`name-asc`), `dong-san-pham` (`name-asc`), `socket`, `vram`, `kieu-bo-nho` (`name-asc`), `loai-gpu` (`count-desc`) |
| **GEAR & PHỤ KIỆN** | `gear` | `gear`, `phu-kien`, `ban-phim`, `chuot-may-tinh`, `chuot`, `lot-chuot`, `balo-de-tan-nhiet`, `ban-phim-co`, `chuot-gaming`, `tai-nghe` *(đã loại `ram-ssd`)* | `Gear & Phụ kiện` | `[Ô dưới Mức giá: Loại phụ kiện]` + `thuong-hieu` (`count-desc`), `nhu-cau`, `ket-noi`, `kich-thuoc` |

### 2.2. 6 bộ lọc chi tiết khi chọn Loại con dưới `Mức giá`

| Nhóm cha | Nút loại con | Slug | Scope Label | Danh sách thuộc tính `pa_*` chi tiết |
|---|---|---|---|---|
| **LINH KIỆN PC** | **CPU** | `cpu` | `CPU` | `hang-san-xuat`, `dong-san-pham` (`name-asc`), `socket`, `so-nhan`, `so-luong` |
| **LINH KIỆN PC** | **RAM** | `ram` | `RAM` | `thuong-hieu` (`count-desc`), `dung-luong-ram`, `loai-ram` (`name-asc`), `bus-ram`, `ho-tro` (`name-asc`) |
| **LINH KIỆN PC** | **VGA** | `vga` | `VGA` | `thuong-hieu` (`count-desc`), `chipset` (`count-desc`), `vram`, `kieu-bo-nho` (`name-asc`), `loai-gpu` (`count-desc`) |
| **GEAR & PHỤ KIỆN** | **Bàn phím** | `ban-phim` | `Bàn phím` | `thuong-hieu` (`count-desc`), `loai-ban-phim`, `ket-noi`, `den-ban-phim`, `nhu-cau` |
| **GEAR & PHỤ KIỆN** | **Chuột máy tính** | `chuot-may-tinh` | `Chuột` | `thuong-hieu` (`count-desc`), `nhu-cau`, `ket-noi`, `den-chuot` |
| **GEAR & PHỤ KIỆN** | **Lót chuột** | `lot-chuot` | `Lót chuột` | `thuong-hieu` (`count-desc`), `kich-thuoc`, `chat-lieu`, `nhu-cau` |

---

## 3. Cách thêm / sửa / xóa ô lọc cho từng danh mục (`category-filters.php`)

Mở file `wp-content/themes/gearforge-child/config/category-filters.php`. Mỗi mục có dạng:

```php
'ten-slug-danh-muc' => [
    'scope_label' => 'Tiêu đề hiển thị ở "Bộ lọc ..."',
    'attrs'       => [
        ['slug-thuoc-tinh', 'Tiêu đề nhóm lọc', 'kieu-sap-xep'],
    ],
],
```

- **`slug-thuoc-tinh`**: Bỏ tiền tố `pa_` (ví dụ muốn lọc `pa_so-nhan` thì ghi `'so-nhan'`).
- **`kieu-sap-xep`**: Gồm 3 giá trị:
  - `'menu_order-asc'`: Theo thứ tự cài đặt trong WooCommerce (khuyên dùng cho RAM 8→16→32→64GB, SSD, Kích thước màn hình).
  - `'count-desc'`: Nhiều sản phẩm nhất xếp trước (khuyên dùng cho Thương hiệu, Chipset Mainboard).
  - `'name-asc'`: Theo bảng chữ cái A → Z.

**Ví dụ:** Muốn thêm ô lọc `Kiểu switch` (`pa_kieu-switch`) vào Bàn phím:
1. Thêm thuộc tính `kieu-switch` vào `shopdongho_get_managed_attributes()` trong `mu-plugins/shopdongho-filters/config.php` và đảm bảo sản phẩm có term `pa_kieu-switch` (các nhóm trống 0 SP sẽ tự động được ẩn).
2. Thêm `['kieu-switch', 'Kiểu switch', 'count-desc'],` vào mảng `'attrs'` của `'ban-phim'` trong `config/category-filters.php`.  
*(Không cần sửa React, không cần build lại JS!)*

---

## 4. Cách thêm hoặc đổi bộ lọc Loại con dưới `Mức giá`

Nếu sau này bạn bổ sung thêm loại linh kiện/phụ kiện mới (ví dụ **Tai nghe** `tai-nghe` trong Gear hoặc **Mainboard** `mainboard` trong Linh kiện), chỉ cần chỉnh **3 chỗ bằng cấu hình** (React tự đọc `__subtype_*`, không cần sửa JSX):

1. **`config/category-map.php`:** Thêm `'tai-nghe' => ['tai-nghe']` (và thêm `'tai-nghe'` vào danh sách alias của `'gear'`).
2. **`config/category-filters.php`:** Thêm key `'tai-nghe' => ['scope_label' => 'Tai nghe', 'attrs' => [...]]`.
3. **`functions.php` (trong `$subtype_defs` ở hàm `gf_flagship_query_catalog()`):**
   - Thêm `'tai-nghe'` vào mảng `'matches'` của `'gear'`.
   - Thêm `['slug' => 'tai-nghe', 'name' => 'Tai nghe']` vào mảng `'items'`.

---

## 5. Cách chỉnh giao diện & mức giá trong React (`ShopFilterSidebar.tsx`)

Mở `flagship-src/src/components/drawers/ShopFilterSidebar.tsx`:
- **Đổi các mốc `Mức giá`:** Sửa mảng `PRICE_OPTIONS` ở đầu file (`minPrice`, `maxPrice` tính bằng VNĐ).
- **Đổi số nút hiển thị trước khi hiện `Xem thêm (N)`:** Tìm biến `const limit = 8;` trong component `ShopFilterSidebar` và đổi số `8` thành số bạn muốn (ví dụ `5` hoặc `6`).
- **Đổi vị trí ô `Loại linh kiện` / `Loại phụ kiện`:** Tìm khối `{subtypeGroup && (...)}` trong `ShopFilterSidebar.tsx` để di chuyển lên/xuống giữa khối `Mức giá` và `Chỉ hiện sản phẩm còn hàng`.
- **Không chạm CSS:** Mọi nút đều tái sử dụng class gốc `.gf-facet-group`, `.gf-facet-title`, `.gf-facet-pills`, `.gf-facet-chip`, `.is-active`, `.is-neutral-on` của theme.

*(Sau khi sửa bất kỳ file nào trong `flagship-src/src/`, bắt buộc chạy `npm install && npm run build` trong thư mục `flagship-src/` để cập nhật `assets/flagship/flagship.js`.)*

---

## 6. Tóm tắt 6 phần đã sửa trong `functions.php` (dùng khi cần merge tay)

Nếu `functions.php` của Role 3 đã có thay đổi khác so với commit `54b1b37`, đối chiếu đúng 6 vị trí sau để ghép vào:

1. **`gf_get_relative_request_path()`**: Hỗ trợ WordPress cài trong thư mục con (ví dụ `/woocommerce-local/woocommerce-local/`), không làm lệch route khi chạy trên domain gốc `/`.
2. **`gf_normalize_virtual_flagship_query($wp_query)`**: Gọi trong filter `pre_handle_404` và action `template_redirect` (priority `1`) để tắt cờ `is_singular / is_page / is_single / is_attachment` khi `queried_object` là `null` trên các route ảo (`/shop/`, `/product-category/*`, `/he-sinh-thai/`...), triệt tiêu 4 PHP Warning của WPForms & `get_body_class()`.
3. **`gf_flagship_build_category_facets($category, $category_pids)`**: Đọc `config/category-filters.php`, đếm số SP có thật của từng `pa_*` trong phạm vi `$category_pids`, sắp xếp và trả về `['scopeLabel', 'facets']`.
4. **`gf_flagship_query_catalog($params)`**:
   - Đếm số SP của các loại con trong `$subtype_defs` (`linh-kien` → `cpu/ram/vga`, `gear` → `ban-phim/chuot-may-tinh/lot-chuot`) trước khi cắt theo danh mục con.
   - Đọc `config/category-map.php`, tách bước thu thập `$category_pids` (lọc theo danh mục + visibility) ra trước các bộ lọc thuộc tính/giá/tồn kho để số đếm facet luôn đầy đủ trong phạm vi danh mục đang xem.
   - Hỗ trợ `termFilter` dạng `pa_tax1:slug1,slug2;pa_tax2:slug3`.
   - `array_unshift` nhóm `__subtype_*` vào đầu `$facet_payload['facets']` khi đang ở `linh-kien` hoặc `gear`.
5. **`gf_catalog_matches_spec()`**: Khớp đa cụm `GB/TB` cho RAM/SSD, bổ sung `Core i3`, `Radeon RX`, và loại `Intel Arc` rời khỏi nhóm `Card tích hợp`.
6. **`gf_flagship_build_boot_data()`**: Truyền thêm `'facets'` và `'scopeLabel'` từ `gf_flagship_query_catalog()` xuống `window.gfFlagshipBoot` ngay lúc tải trang.

---

## 7. Cách kiểm tra nhanh API bằng trình duyệt

Sau khi tích hợp, có thể mở trực tiếp các URL AJAX sau để kiểm tra JSON trả về (thay `localhost` bằng domain của bạn):

- Linh kiện tổng (`__subtype_linh-kien` + 8 nhóm chung):  
  `/wp-admin/admin-ajax.php?action=gf_flagship_catalog&category=linh-kien`
- Chi tiết CPU (`Socket CPU`, `Số nhân`, `Số luồng`):  
  `/wp-admin/admin-ajax.php?action=gf_flagship_catalog&category=cpu`
- Gear tổng (`__subtype_gear` + 4 nhóm chung, không có RAM/SSD):  
  `/wp-admin/admin-ajax.php?action=gf_flagship_catalog&category=gear`
- Chi tiết Bàn phím (`Loại bàn phím`, `Đèn bàn phím`, `Kiểu kết nối`):  
  `/wp-admin/admin-ajax.php?action=gf_flagship_catalog&category=ban-phim`
- Lọc đa điều kiện bằng `termFilter`:  
  `/wp-admin/admin-ajax.php?action=gf_flagship_catalog&category=ban-phim&termFilter=pa_ket-noi:khong-day`
