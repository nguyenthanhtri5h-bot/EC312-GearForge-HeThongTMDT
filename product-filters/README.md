# Bộ lọc Sản phẩm Chi tiết theo Danh mục (`product-filters`) — GearForge EC312

> **Người đóng gói:** Role 1 (`role1-data-catalog` – Trịnh Duy Long, `24521021`)  
> **Đối tượng tích hợp:** Role 3 (`integrate/riot-xgear-h1` / `role3-ui-frontend` – Nguyễn Thanh Trí)  
> **Phạm vi:** `UC-01` (Tìm kiếm & Lọc cấu hình chi tiết theo từng danh mục WooCommerce)  
> **Nền code đối chiếu:** Commit `54b1b37` trên nhánh `integrate/riot-xgear-h1`, **giữ nguyên 100% CSS/style gốc của `gearforge-child`**.

---

## 1. Mục tiêu của gói `product-filters/`

1. **Giữ đúng 6 tab danh mục chính chuẩn GitHub** trên trang Shop (`TẤT CẢ`, `LAPTOP GAMING`, `ULTRABOOK & ĐỒ HỌA`, `PC WORKSTATION`, `LINH KIỆN PC`, `GEAR & PHỤ KIỆN`) và **tách sạch `ram-ssd` khỏi `GEAR & PHỤ KIỆN`**.
2. **Thay bộ lọc chung chung mặc định bằng bộ lọc chi tiết riêng theo từng danh mục:**
   - `LAPTOP GAMING` có thêm *Thể loại game*.
   - `ULTRABOOK & ĐỒ HỌA` có *Tác vụ đồ họa phù hợp* (gộp từ Laptop Đồ họa + Văn phòng + Sinh viên).
   - `PC WORKSTATION` giữ bộ lọc chung cho PC (*Nhu cầu, CPU, Mainboard, RAM, GPU, SSD*).
   - `LINH KIỆN PC` và `GEAR & PHỤ KIỆN` có ô chọn **Loại linh kiện** (`CPU / RAM / VGA`) và **Loại phụ kiện** (`Bàn phím / Chuột máy tính / Lót chuột`) nằm **ngay phía dưới `Mức giá`** — khi chọn vào từng loại sẽ lọc đúng sản phẩm loại đó và đổi sidebar sang **bộ lọc chi tiết riêng** của loại đó.
3. **Bổ sung module đồng bộ 31 thuộc tính `pa_*` (`mu-plugins/`):**
   - Trong nhánh `integrate/riot-xgear-h1`, script `data/sync-role1-products.php` chỉ mới đăng ký 9 global taxonomy (`cpu`, `ram`, `gpu`, `o-cung`, `man-hinh`, `nhu-cau`, `thuong-hieu`, `ket-noi`, `trong-luong`) còn các thuộc tính chi tiết khác (`Thể loại game`, `Tác vụ đồ họa phù hợp`, `Socket`, `Số nhân`, `Số luồng`, `Bus RAM`, `Dung lượng VRAM`, `Loại bàn phím`, `Đèn bàn phím`, `Đèn của chuột`, `Chất liệu`...) đang lưu dưới dạng *custom attribute* (`is_taxonomy = 0`).
   - Thư mục `product-filters/mu-plugins/` kèm script `sync-filter-attributes.php` giúp đăng ký đủ 31 taxonomy `pa_*` và nâng cấp các custom attribute đó thành global taxonomy để bộ lọc hoạt động đầy đủ 100%, **không nạp bất kỳ CSS/JS Flatsome nào** lên `gearforge-child`.

---

## 2. Cấu trúc file & Đường dẫn đích khi cài

```text
product-filters/
├── README.md                                  ← File hướng dẫn cài đặt này
├── HUONG-DAN-CHINH-SUA-BO-LOC.md              ← Hướng dẫn Role 3 tự thêm/sửa/tùy biến bộ lọc
├── mu-plugins/
│   ├── shopdongho-product-filters.php         → wp-content/mu-plugins/shopdongho-product-filters.php
│   └── shopdongho-filters/                    → wp-content/mu-plugins/shopdongho-filters/
│       ├── config.php                         (Danh sách 31 thuộc tính pa_* & công tắc tính năng)
│       ├── 00-bootstrap-attributes.php        (Tự tạo pa_* còn thiếu khi khởi động WordPress)
│       ├── 01-category-detector.php           (Helper nhận diện nhóm & chuẩn hóa tiếng Việt)
│       ├── 05-sync-attributes.php             (Tự chuẩn hóa pa_* khi lưu/cập nhật sản phẩm)
│       └── sync-filter-attributes.php         (Script CLI nâng cấp 590 SP sang 31 pa_*)
└── gearforge-child/                           → wp-content/themes/gearforge-child/
    ├── config/
    │   ├── category-filters.php               (MỚI: Cấu hình ô lọc chi tiết cho từng danh mục)
    │   └── category-map.php                   (SỬA: Đủ alias & bỏ ram-ssd khỏi gear)
    ├── functions.php                          (SỬA: Facets động, termFilter, subtype, route query, subdirectory)
    ├── assets/flagship/                       (Bundle React đã build sẵn, giữ nguyên style gốc)
    │   ├── flagship.js
    │   ├── flagship.css
    │   └── index.html
    └── flagship-src/src/                      (9 file mã nguồn TypeScript/React đã sửa)
        ├── types/gearforge.ts
        ├── hooks/apiClient.ts
        ├── hooks/useGearForgeStore.ts
        ├── hooks/filterLocalProducts.ts
        ├── hooks/pageRoutes.ts
        ├── components/ShopPageView.tsx
        ├── components/CatalogSection.tsx
        └── components/drawers/
            ├── ShopFilterSidebar.tsx
            └── CatalogFilterBar.tsx
```

---

## 3. Hướng dẫn tích hợp từng bước cho Role 3

> **Lưu ý Git trước khi làm:** Nhánh `role1-data-catalog` chỉ chứa dữ liệu/tài liệu của Role 1 (đã giản lược các thư mục dùng chung theo quy ước nhóm). Tuyệt đối **không** chạy `git merge origin/role1-data-catalog` toàn nhánh. Hãy **copy thư mục `product-filters/`** (hoặc `git checkout <commit-hoặc-branch> -- product-filters`) sang nhánh `role3-ui-frontend` / `integrate/riot-xgear-h1` của bạn.

### Bước 1: Copy module `mu-plugins/` và đồng bộ 31 thuộc tính `pa_*` (Bắt buộc)

1. Copy vào thư mục WordPress của dự án:
   - `product-filters/mu-plugins/shopdongho-product-filters.php` → `wp-content/mu-plugins/shopdongho-product-filters.php`
   - `product-filters/mu-plugins/shopdongho-filters/` → `wp-content/mu-plugins/shopdongho-filters/`
2. Chạy script CLI đồng bộ thuộc tính **1 lần** cho toàn bộ sản phẩm đang `publish`:
   - **Nếu dùng Docker (`docker-compose` của Nhóm 7):**
     ```bash
     # Chạy thử kiểm tra trước (không ghi DB)
     docker exec gearforge_wp php /var/www/html/wp-content/mu-plugins/shopdongho-filters/sync-filter-attributes.php --dry-run

     # Chạy thật để tạo đủ 31 pa_* và đồng bộ thuộc tính cho 590 SP
     docker exec gearforge_wp php /var/www/html/wp-content/mu-plugins/shopdongho-filters/sync-filter-attributes.php
     ```
   - **Nếu dùng XAMPP trên Windows:**
     ```powershell
     # Chạy thử
     c:\xampp\php\php.exe wp-content\mu-plugins\shopdongho-filters\sync-filter-attributes.php --dry-run

     # Chạy thật
     c:\xampp\php\php.exe wp-content\mu-plugins\shopdongho-filters\sync-filter-attributes.php
     ```
   *(Nếu `wp-load.php` nằm ở đường dẫn khác, truyền thêm biến môi trường `GF_WP_LOAD=/duong-dan/wp-load.php`.)*

---

### Bước 2: Tích hợp code vào theme `themes/gearforge-child/`

#### Cách 1 (Nhanh — khuyên dùng nếu bạn đang ở commit `54b1b37` của `integrate/riot-xgear-h1`)
Copy ghi đè toàn bộ 15 file trong `product-filters/gearforge-child/` sang đúng đường dẫn tương ứng trong `wp-content/themes/gearforge-child/` (bao gồm cả `assets/flagship/` đã build sẵn).

#### Cách 2 (Nếu bạn đã sửa thêm code mới trong `functions.php` hoặc `flagship-src/` sau commit `54b1b37`)
1. Copy 2 file cấu hình mới vào `config/`:
   - `config/category-filters.php`
   - `config/category-map.php`
2. Xem **Mục 6 trong file [HUONG-DAN-CHINH-SUA-BO-LOC.md](./HUONG-DAN-CHINH-SUA-BO-LOC.md)** để ghép đúng 6 đoạn PHP vào `functions.php`.
3. Merge 9 file trong `flagship-src/src/` (trừ `pageRoutes.ts` nếu bạn không cần hỗ trợ WordPress cài trong thư mục con).
4. Build lại bundle React:
   ```bash
   cd wp-content/themes/gearforge-child/flagship-src
   npm install
   npm run build
   ```
   *(Nhớ xóa `node_modules/` trước khi commit lên Git.)*

---

### Bước 3: Kiểm tra sau khi cài đặt

1. Mở trang `/shop/` trên trình duyệt và nhấn **`Ctrl + F5`** (xóa cache trình duyệt/WP).
2. Kiểm tra trên **6 tab danh mục chính**:
   - `TẤT CẢ`: **590 SP** (`Cửa hàng`, 8 nhóm lọc).
   - `LAPTOP GAMING`: **70 SP** (có `Thể loại game`).
   - `ULTRABOOK & ĐỒ HỌA`: **180 SP** (có `Tác vụ đồ họa phù hợp` + `Nhu cầu sử dụng`).
   - `PC WORKSTATION`: **100 SP** (6 nhóm lọc chung PC: Nhu cầu, CPU, Mainboard, RAM, GPU, SSD).
   - `LINH KIỆN PC`: **90 SP**, ngay dưới `Mức giá` có **Loại linh kiện**: `Tất cả`, `CPU (30)`, `RAM (30)`, `VGA (30)`. Bấm từng loại phải đổi sang bộ lọc chi tiết tương ứng (VD `CPU` có `Socket CPU`, `Số nhân`, `Số luồng`).
   - `GEAR & PHỤ KIỆN`: **150 SP** (không lẫn sản phẩm RAM/SSD), ngay dưới `Mức giá` có **Loại phụ kiện**: `Tất cả`, `Bàn phím (50)`, `Chuột máy tính (50)`, `Lót chuột (50)`. Bấm `Bàn phím` phải đổi sang bộ lọc `Loại bàn phím`, `Đèn bàn phím`, `Kiểu kết nối`...
3. Kiểm tra trang `/shop/`, `/product-category/laptop-gaming/` không có bất kỳ PHP Warning/Notice nào.

---

## 4. Tài liệu liên quan

- Xem **[HUONG-DAN-CHINH-SUA-BO-LOC.md](./HUONG-DAN-CHINH-SUA-BO-LOC.md)** để biết cách thêm/bớt/đổi tên từng ô lọc, đổi khoảng giá, thêm loại con mới, và ghép code chi tiết từng hàm.
