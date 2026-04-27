Buoc 1: vao XAMPP bat Apache + MySQL
Buoc 2: vao http://localhost/phpMyAdmin/ tao database ten `tshopautosite_1` kieu utfmb4_vietnamese_ci
Buoc 3: import file `sqlshop1.sql`
Buoc 4: neu project chua co `vendor/` thi cai Composer va chay `composer install` ở terminal
Nếu chưa có composer, cách cài trên máy:
https://getcomposer.org/download/
tải file Composer-Setup.exe
cd C:\Users\Admin\shopnew
composer install
composer --version

Neu muon nang mot tai khoan len quyen admin:

Buoc 5: tao tai khoan binh thuong tren web nhu binh thuong
Buoc 6: vao phpMyAdmin -> database `tshopautosite_1` -> bang `users`
Buoc 7: tim dong cua tai khoan do va sua cot `level` tu `member` thanh `admin`
Buoc 8: dang xuat roi dang nhap lai de cap nhat quyen
Lenh SQL:
UPDATE `users` SET `level` = 'admin' WHERE `username` = 'ten_tai_khoan';

Tk admin có sẵn:
tk: admin
mk: admin123
Trang chinh: http://localhost/shopnew/
