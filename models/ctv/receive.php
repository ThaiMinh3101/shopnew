<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
        if ($data_user['ctv'] != 1) {
            die(JsonMsg('error', 'Bạn không có quyền truy cập vào trang này'));
        }
        if ($data_user['ctv_boosting'] != 1) {
            die(JsonMsg('error', 'Bạn không có quyền thực hiện chức năng cày thuê'));
        }
        if ($db->site('status_demo') == 1) {
            die(JsonMsg('error', 'Đây là trang web demo bạn không thể thực hiện chức năng này'));
        }
        $action = Anti_xss($_POST['action']);
        if (empty($action)) {
            die(JsonMsg('error', 'Vui lòng chọn dữ liệu'));
        }
        switch ($action) {
            case 'receive':
                $id = Anti_xss($_POST['id']);
                if (empty($id)) {
                    die(JsonMsg('error', 'Vui lòng chọn dữ liệu'));
                }
                $check_account = $db->get_row("SELECT * FROM `orders` WHERE `id` = {$id} AND `receiver` IS NULL AND `status` = 'pending'");
                if (!$check_account) {
                    die(JsonMsg('error', 'Đơn không tồn tại hoặc đã có người nhận'));
                }
                $db->update("orders", ["receiver" => $data_user['username']], " `id` = '{$id}' ");
                die(JsonMsg('success', 'Đã nhận đơn hàng thành công'));
                break;
            case 'update':
               
                break;
            case 'delete':
               
                break;
            default:
                // code...
                break;
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
