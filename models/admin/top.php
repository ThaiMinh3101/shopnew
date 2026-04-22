<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
        if ($data_user['level'] != 'admin') {
            die(JsonMsg('error', 'Bạn không có quyền truy cập vào trang này'));
        }
        $user = Anti_xss($_POST['user']);
        if (empty($user)) {
            die(JsonMsg('error', 'Vui lòng chọn dữ liệu'));
        }
        $check_user = $db->get_row("SELECT * FROM `top` WHERE `username` = '{$user}'");
        if (!$check_user) {
            die(JsonMsg('error', 'Người dùng không tồn tại'));
        }
        $isRemove = $db->remove("top", " `username` = '$user' ");
        if ($isRemove) {
            insert_log($data_user['id'], 'Thực hiện xóa top nạp [' . $check_user['username'] . '] ra khỏi hệ thống');
            die(JsonMsg('success', 'Xóa top nạp thành công'));
        }
        die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa top nạp'));
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
