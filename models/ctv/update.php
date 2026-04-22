<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
        if ($data_user['ctv'] != 1) {
            die(JsonMsg('error', 'Bạn không có quyền truy cập vào trang này'));
        }
        $id = Anti_xss($_POST['id']);
        $action = Anti_xss($_POST['action']);
        if (empty($id) || empty($action)) {
            die(JsonMsg('error', 'Vui lòng chọn dữ liệu'));
        }
        switch ($action) {
            case 'updateOrderBoosting':
                $status = Anti_xss($_POST["status"]);
                $admin_note = !empty($_POST["admin_note"]) ? Anti_xss($_POST["admin_note"]) : '';
                if(!$check_order = $db->get_row("SELECT * FROM `orders` WHERE `receiver` = '{$data_user['username']}' AND `id` = '{$id}'")){
                    die(JsonMsg('error', 'Đơn hàng không tồn tại'));
                }
                if($check_order['status'] != 'pending'){
                    die(JsonMsg('error', 'Đơn hàng này đã cập nhật trạng thái rồi'));
                }
                if ($status == "error_refund" || $status == "cancelled_refund") {
                    if ($check_order['status'] == "error_refund" || $check_order['status'] == "cancelled_refund") {
                        die(JsonMsg('error', 'Đơn hàng này đã hoàn tiền rồi'));
                    }
                    PlusCredits($check_order['user_id'], $check_order['payment'], $admin_note);
                    $db->update("orders", ["status" => $status, "admin_note" => $admin_note], " `id` = '{$id}' ");
                    insert_log($data_user['id'], "Cập nhật đơn hàng cày thuê (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }elseif($status == "completed"){
                    
                    $db->update("orders", ["status" => $status, "admin_note" => $admin_note], " `id` = '{$id}' ");
                    insert_log($data_user['id'], "Cập nhật đơn hàng đã hoàn thành cày thuê (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                    $realMoney = $check_order['payment'] - $check_order['payment'] * ($db->get_row("SELECT * FROM `users` WHERE `username` = '{$check_order['receiver']}' AND `banned` = 0")['chietkhau_banacc'] ?? 0) / 100;
                    $db->query("UPDATE `users` SET `cost` = `cost` + $realMoney WHERE `username` = '{$check_order['receiver']}'");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                } else {
                    $isUpdate = $db->update("orders", ["status" => $status, "admin_note" => $admin_note], " `id` = '{$id}' ");
                    if ($isUpdate) {
                        insert_log($data_user['id'], "Cập nhật đơn hàng cày thuê (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                        die(JsonMsg('success', 'Cập nhật thành công'));
                    } else {
                        die(JsonMsg('error', 'Cập nhật không thành công'));
                    }
                }

                break;

            default:
                // code...
                break;
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
