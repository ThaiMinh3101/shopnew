Bước 1: clone hoặc copy source code vào thư mục `C:\xampp\htdocs\shopnew`
Bước 2: mở XAMPP và bật Apache + MySQL
Bước 3: vào http://localhost/phpMyAdmin/ tạo database tên `tshopautosite_1` kiểu `utfmb4_vietnamese_ci`
Bước 4: import file `sqlshop1.sql`
Bước 5: nếu project chưa có `vendor/` thì cài Composer và chạy `composer install` trong terminal

Nếu chưa có Composer, cách cài trên máy:
https://getcomposer.org/download/
Tải file Composer-Setup.exe
cd C:\Users\Admin\shopnew
composer install
composer --version

Nếu muốn nâng một tài khoản lên quyền admin:

Bước 6: tạo tài khoản bình thường trên web như bình thường
Bước 7: vào phpMyAdmin -> database `tshopautosite_1` -> bảng `users`
Bước 8: tìm dòng của tài khoản đó và sửa cột `level` từ `member` thành `admin`
Bước 9: đăng xuất rồi đăng nhập lại để cập nhật quyền
Lệnh SQL:
UPDATE `users` SET `level` = 'admin' WHERE `username` = 'ten_tai_khoan';

Tài khoản admin có sẵn:
tk: admin
mk: admin123
Trang chính: http://localhost/shopnew/
