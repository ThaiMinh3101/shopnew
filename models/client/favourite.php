<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user) {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        die(jsonMsg('error', 'Invalid CSRF Protection Token'));
    }
    if (!isset($_POST['id'])) {
        die(JsonMsg('error', 'Quý khách cần chọn tài khoản để thêm vào giỏ'));
    }

    $id = Anti_xss($_POST['id']);
    
    if (empty($id)) {
        die(JsonMsg('error', 'Quý khách cần chọn tài khoản để thêm vào giỏ'));
    }

    if ($db->site("status_demo") == 1) {
        die(JsonMsg('error', 'Đây là trang web demo, không thể thực hiện chức năng này!'));
    }

    try {
        $getUser = $db->get_row("SELECT * FROM `users` WHERE `id` = '{$data_user['id']}' AND `banned` = 0");
        if (!$getUser) {
            die(JsonMsg('error', 'Người dùng không tồn tại hoặc đã bị cấm.'));
        }

        if ($getUser['level'] === 'ctv') {
            die(JsonMsg('error', 'Cộng tác viên không được thực hiện mua tài khoản'));
        }
        if (!($account = $db->get_row("SELECT * FROM `accounts` WHERE `id` = '" . $id . "' AND `status` = 'on' "))) {
            die(JsonMsg('error', 'Tài khoản không tồn tại'));
        }
        if ($isFavorite = $db->get_row(" SELECT * FROM `favorites` WHERE `user_id` = '" . $data_user["id"] . "' AND `acc_id` = '" . $account["id"] . "' ")) {
            $db->remove("favorites", " `id` = '" . $isFavorite["id"] . "' ");
            die(JsonMsg('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích'));
        }
        $db->insert("favorites", ["acc_id" => $account["id"], "user_id" => $data_user["id"], "created_at" => gettime()]);
        die(JsonMsg('success', 'Đã thêm sản phẩm vào danh sách yêu thích'));
       
    } catch (Exception $e) {
        die(JsonMsg('error', 'Đã xảy ra lỗi ngoại lệ'));
    }
}
