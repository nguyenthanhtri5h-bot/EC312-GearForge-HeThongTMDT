# GearForge — VPS Production Deploy Checklist

> [!CAUTION]
> Thực hiện theo đúng 5 bước bên dưới khi đưa mã nguồn và CSDL từ Docker local (`http://localhost:8080`) lên VPS Ubuntu thật (HTTPS + Nginx + PHP 8.2 + MariaDB/MySQL).

## Bước 1 — Bảo mật Vault, Secrets & Quyền Thư Mục
- Đặt `gf-vault` ngoài webroot (ví dụ `/var/lib/gf-vault`) và cấp `GF_VAULT_DIR=/var/lib/gf-vault` cùng `GF_VAULT_ENCRYPTION_KEY` cho tiến trình PHP-FPM. Khi di chuyển hệ thống đã có hồ sơ, sao lưu vault và giữ đúng giá trị khóa đang dùng để giải mã hồ sơ cũ. Với môi trường mới, cấp khóa riêng qua cấu hình bí mật của dịch vụ.
  ```bash
  sudo mv /var/www/gf-vault /var/lib/gf-vault
  sudo chown -R www-data:www-data /var/lib/gf-vault
  sudo chmod 700 /var/lib/gf-vault
  sudo find /var/lib/gf-vault -maxdepth 1 -type f \( -name '*.enc' -o -name '*.gfenc' \) -exec chmod 600 {} +
  ```
- Xóa các file test `tc06_*.enc` khỏi môi trường thật trước khi go-live.
- Đặt `.env` ngoài webroot với quyền `chmod 600`.
- Trong `wp-config.php`: bật `WP_DEBUG = false`, `WP_DEBUG_DISPLAY = false`, `DISALLOW_FILE_EDIT = true`, `FORCE_SSL_ADMIN = true`, chạy `wp config shuffle-salts`.

## Bước 2 — Cấu Hình Nginx & Cloudflare Real-IP + Video 4K Streaming
- Thêm block tối thiểu vào server block HTTPS của Nginx:
  ```nginx
  # 1. Lấy đúng IP thật qua Cloudflare/Proxy để Role 4 Rate-Limit & Blacklist IP hoạt động chính xác
  set_real_ip_from 173.245.48.0/20;
  set_real_ip_from 103.21.244.0/22;
  set_real_ip_from 104.16.0.0/13;
  real_ip_header CF-Connecting-IP;
  real_ip_recursive on;

  # 2. Chặn tuyệt đối vault, dotfiles, xmlrpc, wp-config
  location ^~ /gf-vault/ { deny all; return 404; }
  location ~* \.(enc|gfenc|key|pem|sql|bak|log)$ { deny all; }
  location ~ /\.(?!well-known) { deny all; }
  location = /xmlrpc.php { deny all; }

  # 3. Tối ưu 8 video 4K 60fps MP4 (HTTP 206 Byte-Range, cache dài, tắt gzip video)
  location ~* \.(mp4|webm)$ {
    mp4;
    add_header Accept-Ranges bytes;
    add_header Cache-Control "public, max-age=31536000, immutable";
    gzip off;
    sendfile on;
    tcp_nopush on;
  }

  # 4. Cache tĩnh JS/CSS/ảnh Flagship
  location ~* \.(css|js|jpg|jpeg|png|webp|svg|woff2)$ {
    add_header Cache-Control "public, max-age=2592000";
  }
  ```
- Áp dụng cache CDN cho `*/assets/flagship/vibe/videos/*.mp4`. Hero tự phát bản preview Full HD trên desktop phù hợp. Trailer gốc khoảng 81 MB được tải khi khách bấm xem.

## Bước 3 — Migrate Database & Rewrite Domain HTTPS
- Backup DB trước khi chạy:
  ```bash
  mysqldump --single-transaction --routines --triggers gearforge_db > backup_before_deploy.sql
  ```
- Thay domain chuẩn (hỗ trợ PHP serialized object, kiểm tra `--dry-run` trước):
  ```bash
  wp search-replace 'http://localhost:8080' 'https://your-domain.vn' --all-tables-with-prefix --precise --recurse-objects --dry-run
  wp search-replace 'http://localhost:8080' 'https://your-domain.vn' --all-tables-with-prefix --precise --recurse-objects
  wp rewrite flush --hard
  ```
- Đảm bảo `wp option get users_can_register` là `0` (hoặc cấu hình đăng ký qua WooCommerce My Account).

## Bước 4 — SSL, WP-Cron Hệ Thống & Build Frontend
- Cấp chứng chỉ SSL + gia hạn tự động:
  ```bash
  sudo certbot --nginx -d your-domain.vn -d www.your-domain.vn
  ```
- Chuyển WP-Cron sang Linux Crontab (`DISABLE_WP_CRON = true` trong `wp-config.php`):
  ```cron
  */5 * * * * cd /var/www/html && wp cron event run --due-now --quiet
  ```
- Kiểm tra lại build Flagship bằng `pnpm`:
  ```bash
  pnpm --dir /var/www/html/wp-content/themes/gearforge-child/flagship-src run build
  ```

## Bước 5 — Kiểm chứng trên staging và VPS

1. Trước khi triển khai, chạy suite Role 4 trên WordPress staging với cơ sở dữ liệu và vault thử nghiệm riêng, WooCommerce và thanh toán sandbox. Đặt `WP_ENVIRONMENT_TYPE=staging` trong cấu hình WordPress của staging.
   ```bash
   php /var/www/html/wp-content/plugins/gearforge-core/tests/verify-role4.php
   ```
   Xác nhận `0 failed`, gồm vòng mã hóa và đọc lại tệp mẫu. Nếu di chuyển hồ sơ hiện có, kiểm tra khả năng giải mã một bản sao hồ sơ được phép dùng cho staging.
2. Trên staging, đồng bộ CSV hai lần và xác nhận SKU mẫu giữ cùng ID sản phẩm, giá và thông số khớp CSV. Mở cửa hàng WooCommerce trong môi trường staging và đăng nhập bằng tài khoản khách thử. Kiểm tra từ `/shop/` đến thêm giỏ, `/checkout/`, thanh toán sandbox, rồi `/tra-cuu-don-hang/`. Dùng tài khoản chủ đơn để xác nhận trạng thái từ máy chủ và tải PDF T-VAN.
3. Trên VPS, kiểm tra trang chủ, catalog và trang tra cứu hiển thị qua HTTPS. Với viewport rộng 375 px, xác nhận hero chỉ tải poster trước khi bấm xem. Trên desktop, xác nhận hero tải preview và nút xem mở trailer gốc. Kiểm tra HTTP `206` cho yêu cầu Range với bản preview.
   ```bash
   curl -sS -D - -o /dev/null -H 'Range: bytes=0-1023' 'https://your-domain.vn/wp-content/themes/gearforge-child/assets/flagship/vibe/videos/gf-hero-riot-preview-v2.mp4'
   ```
