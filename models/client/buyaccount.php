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
        die(JsonMsg('error', 'Quý khách cần chọn tài khoản để thanh toán'));
    }

    $id = Anti_xss($_POST['id']);
    
    if (empty($id)) {
        die(JsonMsg('error', 'Quý khách cần chọn tài khoản để thanh toán'));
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

        $ck = $getUser['chietkhau'];
        
        $row = $db->get_row("SELECT * FROM `accounts` WHERE `id` = '{$id}'");
        if (!$row) {
            die(JsonMsg('error', 'Không tìm thấy tài khoản!'));
        }

        if ($row['status'] === 'off') {
            die(JsonMsg('error', 'Tài khoản này đã bán, vui lòng tìm tài khoản khác!'));
        }

        $total = $row['money'] - (($row['money'] * $row['sale']) / 100);
        $total -= $total * $ck / 100;
        $total = $total - getProductFlashSale($id)['discountPrice'];
        if (!is_numeric($total) || $total < 0) {
            die(JsonMsg('error', 'Dữ liệu không hợp lệ'));
        }

        if ($total > $data_user['money']) {
            die(JsonMsg('error', 'Số dư của bạn không đủ ' . format_cash($total) . 'đ, vui lòng nạp thêm để thực hiện'));
        }

        $detail = json_decode($row['detail'], true);
    
        $isMoney = RemoveCredits($data_user['id'], $total, 'Mua tài khoản #' . $id . ' ' . $detail['name_product']);
        
        if ($isMoney) {
            if (getRowRealtime("users", $data_user["id"], "money") < -500) {
                Banned($data_user["id"], "Gian lận khi mua tài khoản");
                die(JsonMsg('error', 'Bạn đã bị khoá tài khoản vì gian lận'));
            }

            $arr_data = array_map(function ($item, $i) {
                return [
                    "id" => $i,
                    "label" => $item['label'],
                    "type" => $item['type'],
                    "name" => $item['name'],
                    "value" => $item['value'],
                    "show" => $item['show'],
                    $item['name'] => $item['value']
                ];
            }, $detail['data'], array_keys($detail['data']));
            
            $json = [
                'name_product' => $detail['name_product'],
                'data' => $arr_data
            ];
            $full_detail = addslashes(json_encode($json));

            $db->update("accounts", [
                'status' => 'off',
                'updated_at' => time(),
            ], " `id` = '{$id}'");

            $date = time();
            $realMoney = $total - $total * ($db->get_row("SELECT * FROM `users` WHERE `username` = '{$row['username_post']}' AND `banned` = 0")['chietkhau_banacc'] ?? 0) / 100;

            $db->query("INSERT INTO `history_buy`(`id_acc`, `type_category`, `username`, `username_post`, `detail`, `cash`,`cost`, `updated_at`, `created_at`) VALUES ('{$id}', '{$row['type_category']}', '{$getUser['username']}', '{$row['username_post']}', '{$full_detail}', '{$total}','{$realMoney}', '{$date}', '{$date}')");

            $db->query("UPDATE `users` SET `cost` = `cost` + $realMoney WHERE `username` = '{$row['username_post']}'");
            $db->query("DELETE FROM `favorites` WHERE `acc_id` = '{$id}'");
            if ($db->site('telegram_status') == 1) {
                // $arr_data_bot = array_map(function ($items, $is) {
                //     return [
                //         "id" => $is,
                //         $items['label'] => decodecryptData($items['value'])
                //     ];
                // }, $detail['data'], array_keys($detail['data']));
                
                // $json_bot = [
                //     'name_product' => $detail['name_product'],
                //     'data' => $arr_data_bot
                // ];
        
                $message = "Khách hàng {$data_user['username']} vừa mua tài khoản mã số #".$id." trị giá ".format_cash($total)."đ";
                // $message .= "Danh mục: " . $json_bot['name_product'] . "\n";
                // $message .= "Dữ liệu:\n";
                // foreach ($json_bot['data'] as $itemss) {
                //     foreach ($itemss as $key => $value) {
                //         if ($key !== 'id') {
                //             $message .= "  {$key}: {$value}\n";
                //         }
                //     }
                // }
                sendMessAdmin($message);
            }
            insert_log($data_user['id'], 'Mua tài khoản #' . $id . ' ' . $detail['name_product']);
            die(JsonMsg('success', 'Thanh toán thành công, chuyển hướng đến lịch sử mua!'));
        } else {
            die(JsonMsg('error', 'Đã xảy ra lỗi, vui lòng liên hệ admin'));
        }
    } catch (Exception $e) {
        die(JsonMsg('error', 'Đã xảy ra lỗi ngoại lệ'));
    }
}
