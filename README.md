<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Hướng dẫn triển khai từng bước (Deploy Step-by-Step - UAT / Production)

Hệ thống sử dụng kiến trúc **2 Database**:
1. **Platform / Central DB** (ví dụ `hmgroup_hm360` hoặc `uat_platform_tancang`): lưu thông tin tenant, cấu hình kết nối DB tenant (`tenant_databases`), tài khoản quản trị (`users`), phân quyền (`roles`, `permissions`), và danh sách IP cho phép (`ip_whitelists`).
2. **Tenant DB** (ví dụ `hmgroup_tancang`): lưu dữ liệu nghiệp vụ của riêng Tân Cảng (bản đồ cảng `port_maps`, cấu hình hiển thị, module...).

---

### Bước 1: Chuẩn bị môi trường Server
1. **PHP:** `>= 8.4` (khuyến nghị `8.4.28`).
   - Bật đầy đủ các extension: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `curl`, `fileinfo`, `zip`, `gd`, `intl`.
   - Kiểm tra nhanh bằng lệnh:
     ```bash
     php -v
     php -m
     ```
2. **Database:** MySQL `8.0+` hoặc MariaDB `10.6+`.
3. **Composer:** `2.x` (nếu gói zip bàn giao chưa kèm sẵn thư mục `vendor/`).
4. **Web Server:** Nginx hoặc Apache, trỏ `DocumentRoot` / `root` vào thư mục **`public/`** của dự án.

---

### Bước 2: Upload mã nguồn & Phân quyền thư mục
1. Upload file `.zip` lên server (qua FileZilla / SFTP) và giải nén vào thư mục dự án (ví dụ `/var/www/tancang`):
   ```bash
   cd /var/www/tancang
   unzip tancang.zip
   ```
2. Tạo các thư mục lưu trữ (nếu chưa có) và cấp quyền ghi cho user chạy web server (ví dụ `www-data` hoặc `nginx`):
   ```bash
   mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache public/uploads
   chown -R www-data:www-data storage bootstrap/cache public/uploads
   chmod -R 775 storage bootstrap/cache public/uploads
   ```

---

### Bước 3: Cài đặt thư viện PHP (`vendor/`)
> Nếu gói `.zip` bàn giao đã có sẵn thư mục `vendor/` khớp phiên bản PHP trên server thì có thể bỏ qua bước này.

```bash
composer install --no-dev --optimize-autoloader
```
*(Nếu chưa có `composer.lock` hoặc cần đồng bộ lại theo `composer.json`: chạy `composer update --no-dev --optimize-autoloader`)*

---

### Bước 4: Tạo 2 Database & Import file SQL
Thực hiện trong MySQL / phpMyAdmin:

1. **Tạo 2 database rỗng** (charset `utf8mb4_unicode_ci`):
   ```sql
   CREATE DATABASE uat_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE uat_tancang_tenant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. **Import dữ liệu ban đầu**:
   - Import file SQL **Platform DB** (file đã lọc chỉ giữ Tân Cảng, ví dụ `uat_platform_tancang.sql` hoặc `hmgroup_hm360.sql`) vào `uat_platform`.
   - Import file SQL **Tenant DB** (`hmgroup_tancang.sql`) vào `uat_tancang_tenant`.
3. Tạo user MySQL (hoặc cấp quyền user hiện có) truy cập được cả 2 database trên.

---

### Bước 5: Tạo và cấu hình file `.env`
1. Tạo file `.env` tại thư mục gốc dự án (copy từ `.env.example` nếu có hoặc tạo mới theo mẫu bên dưới):
   ```dotenv
   APP_NAME="Tan Cang"
   APP_ENV=production
   APP_KEY=
   APP_DEBUG=false
   APP_URL=https://uat-domain-cua-snp.vn

   APP_LOCALE=vi
   APP_FALLBACK_LOCALE=vi
   APP_TIMEZONE="Asia/Ho_Chi_Minh"

   LOG_CHANNEL=stack
   LOG_LEVEL=error

   # Database chính (Platform / Central DB)
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uat_platform
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password

   BROADCAST_DRIVER=log
   CACHE_DRIVER=file
   CACHE_STORE=file
   FILESYSTEM_DISK=local
   QUEUE_CONNECTION=sync
   SESSION_DRIVER=file
   SESSION_LIFETIME=120
   SESSION_SAME_SITE=lax
   # Đặt true nếu UAT chạy HTTPS; đặt false nếu UAT chạy HTTP (chưa có SSL) để đăng nhập không bị mất session
   SESSION_SECURE_COOKIE=true

   # HTTP Basic Auth (bảo vệ toàn site trừ /up và webhook; đặt false nếu chưa cần)
   BASIC_AUTH_ENABLED=true
   BASIC_AUTH_USERNAME=tancang_admin
   BASIC_AUTH_PASSWORD="YourStrongPassword!"
   BASIC_AUTH_REALM="Tan Cang"

   # IP Whitelist (áp dụng cho toàn site trừ /up và webhook)
   # Khuyến nghị đặt false lúc mới dựng để test thông luồng, sau đó thêm IP vào DB rồi bật true
   IP_WHITELIST_ENABLED=false
   ```
2. **Sinh `APP_KEY`** (nếu chưa copy `APP_KEY` từ môi trường gốc):
   ```bash
   php artisan key:generate --force
   ```

---

### Bước 6: Cập nhật kết nối Tenant DB & IP Whitelist
Vì cột `password` trong bảng `tenant_databases` được mã hoá bằng `APP_KEY` của Laravel (`Crypt::encryptString`), **không sửa trực tiếp password dạng chữ thường trong SQL/phpMyAdmin**. Hãy thực hiện bằng lệnh `tinker` sau:

1. **Cập nhật thông tin kết nối Tenant DB** (thay đúng `host`, `port`, `database_name`, `username`, `password` của `uat_tancang_tenant`):
   ```bash
   php artisan tinker --execute="\App\Core\Tenant\TenantDatabase::where('tenant_id', 2)->first()->update(['host' => '127.0.0.1', 'port' => 3306, 'database_name' => 'uat_tancang_tenant', 'username' => 'your_db_user', 'password' => 'your_db_password']);"
   ```
2. **Kiểm tra kết nối Tenant DB & chạy migration bổ sung (nếu có)**:
   ```bash
   php artisan migrate --force
   php artisan tenant:module-list
   php artisan tenant:module-migrate tan-cang port-map --force
   ```
3. **Nếu bật `IP_WHITELIST_ENABLED=true`**:
   - Thêm IP public (IPv4, IPv6 hoặc CIDR như `/64`) của người kiểm thử / quản trị vào bảng `ip_whitelists` (`is_active = 1`), hoặc thêm trực tiếp trong trang quản trị `/backend` sau khi đăng nhập.
   - Nếu sửa trực tiếp bảng `ip_whitelists` trong DB/phpMyAdmin, chạy `php artisan cache:clear` để có hiệu lực ngay.
   - Nếu server đứng sau Reverse Proxy / Load Balancer / Cloudflare, cần cấu hình `TrustProxies` để Laravel nhận đúng IP thật của client.

---

### Bước 7: Tạo symlink `storage` & Clear / Build Cache
Chạy lần lượt các lệnh sau tại thư mục gốc dự án:
```bash
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### Bước 8: Cấu hình Web Server (Nginx mẫu)
Đảm bảo web server trỏ về thư mục `public/` và chuyển mọi request qua `index.php`:
```nginx
server {
    listen 80;
    server_name uat-domain-cua-snp.vn;
    root /var/www/tancang/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

### Bước 9: Kiểm tra từng phần sau khi dựng (Checklist)
1. **Healthcheck:** Truy cập `https://uat-domain-cua-snp.vn/up` -> trả về HTTP `200`.
2. **Trang chủ bản đồ cảng (`/`):**
   - Hiển thị đúng bản đồ hệ thống cảng Tân Cảng Sài Gòn.
   - Kiểm tra nút chuyển ngôn ngữ `VI` / `EN`.
   - Click vào từng cảng và từng tuyến hàng hải để kiểm tra popup thông tin chi tiết, ảnh và tài liệu hiển thị bình thường.
3. **Trang quản trị (`/backend`):**
   - Truy cập `/backend/login`, đăng nhập bằng tài khoản quản trị đã cấp (Platform Owner hoặc Organizer của Tân Cảng).
   - Kiểm tra kết nối Tenant DB trong mục quản lý Tenant (nếu đăng nhập bằng Platform Owner).
   - Vào module **Bản đồ hệ thống cảng (`port-map`)**, thử chỉnh sửa nội dung 1 cảng (Tiếng Việt / Tiếng Anh) và bấm Lưu để xác nhận ghi được vào Tenant DB.
4. **Bật lại bảo mật (nếu UAT yêu cầu):**
   - Thêm đầy đủ IP kiểm thử vào `/backend` -> **IP Whitelist**.
   - Bật `IP_WHITELIST_ENABLED=true` (và `BASIC_AUTH_ENABLED=true` nếu cần) trong `.env`, sau đó chạy lại:
     ```bash
     php artisan config:cache
     ```

---

### Xử lý nhanh các lỗi thường gặp khi mới dựng
- **Lỗi `403 Forbidden` ngay khi mở trang:** Đang bật `IP_WHITELIST_ENABLED=true` nhưng IP hiện tại chưa có trong bảng `ip_whitelists`. Tạm đặt `IP_WHITELIST_ENABLED=false`, chạy `php artisan config:cache`, vào `/backend` thêm IP rồi bật lại.
- **Lỗi `The payload is invalid` / `MAC is invalid` khi vào bản đồ hoặc `/backend`:** `APP_KEY` mới khác với `APP_KEY` đã mã hoá cột `password` trong `tenant_databases`. Chạy lại lệnh `tinker` ở **Bước 6.1**.
- **Đăng nhập `/backend` xong bị đá lại trang login (mất session):** Server đang chạy `HTTP` thường nhưng `.env` để `SESSION_SECURE_COOKIE=true`. Đổi thành `SESSION_SECURE_COOKIE=false` và chạy `php artisan config:cache`.
- **Lỗi quyền ghi log / view:** Chạy lại bước phân quyền ở **Bước 2.2**.

---

## HMG360 Docs

- [Huong dan tao tenant va module](docs/tenant-module-guide.md)

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
