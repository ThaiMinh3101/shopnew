<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
        if ($_POST['action'] == 'changeInfo') {
            if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
                die(jsonMsg('error', 'Invalid CSRF Protection Token'));
            }
            if ($db->site("status_demo") == 1) {
                die(JsonMsg('error', 'Đây là trang web demo, không thể thực hiện chức năng này!'));
            }   
            $email = Anti_xss($_POST['email']);
            $Cuser = "/^[A-Za-z0-9_.]{3,32}$/";
            if (time() - $data_user['time_session'] < 60) {
                die(JsonMsg('error', 'Vui lòng thử lại sau 60 giây'));
            }
            if(empty($email)){
                die(JsonMsg('error', 'Vui lòng nhập email'));
            }
            if (check_email($email) != true) {
                die(JsonMsg('error', 'Email không đúng định dạng'));
            }
            if ($data_user['email'] != $email) {
                if ($db->num_rows("SELECT * FROM `users` WHERE `email` = '{$email}'") > 0) {
                    die(JsonMsg('error', 'Email này đã tồn tại trên hệ thống'));
                }
            }
            $isUpdate = $db->update("users", array(
                'email' => $email,
                'time_session' => time()
            ), " `id` = '" . $data_user['id'] . "' ");
            if ($isUpdate) {
                insert_log($data_user['id'], 'Cập nhật thông tin cá nhân');
                die(JsonMsg('success', 'Cập nhật thành công'));
            } else {
                die(JsonMsg('error', 'Đã xảy ra lỗi cập nhập dữ liệu'));
            }
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
