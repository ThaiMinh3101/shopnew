<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user) {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }

    if ($db->site("status_demo") == 1) {
        die(JsonMsg('error', 'Đây là trang web demo, không thể thực hiện chức năng này!'));
    }
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        die(jsonMsg('error', 'Invalid CSRF Protection Token'));
    }
    if (empty($_POST['package']) || empty($_POST['input_user']) || empty($_POST['input_pass'])) {
        die(JsonMsg('error', 'Vui lòng nhập đủ thông tin'));
    }
    $package = Anti_xss($_POST['package']);
    $input_user = Anti_xss($_POST['input_user']);
    $input_pass = Anti_xss($_POST['input_pass']);
    $input_extra = Anti_xss($_POST['input_extra']);
    $order_note = Anti_xss($_POST['order_note']);
    try {
        $getUser = $db->get_row("SELECT * FROM `users` WHERE `id` = '{$data_user['id']}' AND `banned` = 0");
        if (!$getUser) {
            die(JsonMsg('error', 'Người dùng không tồn tại hoặc đã bị cấm.'));
        }

        if ($getUser['level'] === 'ctv') {
            die(JsonMsg('error', 'Cộng tác viên không được thực hiện chức năng này'));
        }

        $ck = $getUser['chietkhau'];

        $row = $db->get_row("SELECT * FROM `package_boostings` WHERE `id` = '{$package}'");
        if (!$row) {
            die(JsonMsg('error', 'Không tìm thấy gói dịch vụ!'));
        }


        $total = $row['price'];
        $total -= $total * $ck / 100;

        if ($total < 0) {
            die(JsonMsg('error', 'Dữ liệu không hợp lệ'));
        }

        if ($total > $data_user['money']) {
            die(JsonMsg('error', 'Số dư của bạn không đủ ' . format_cash($total) . 'đ, vui lòng nạp thêm để thực hiện'));
        }

        $isMoney = RemoveCredits($data_user['id'], $total, 'Mua gói #' . $row['name']);

        if ($isMoney) {
            if (getRowRealtime("users", $data_user["id"], "money") < -500) {
                Banned($data_user["id"], "Gian lận khi mua dịch vụ");
                die(JsonMsg('error', 'Bạn đã bị khoá tài khoản vì gian lận'));
            }
            $query = json_decode(getRowrealtime('subboostings', $row['sub_id'], 'detail'), true);
            $db->insert("orders", [
                'user_id' => $data_user['id'],
                'username' => $data_user['username'],
                'input_user' => encryptData((string) $input_user),
                'input_pass' => encryptData((string) $input_pass),
                'input_extra' => $input_extra,
                'order_note' => $order_note,
                'name' => $row['name'],
                'code' => random("QWERTYUOPASDFGHJKZXCVBNM123456789", 3) . uniqid(),
                'payment' => $total,
                'package_id' => $package,
                'sub_id' => $row['sub_id'],
                'name_sub' => $query['name_product'],
                'created_at' => gettime(),
                'updated_at' => gettime(),
            ]);
            if ($db->site('telegram_status') == 1) {
                $my_text = $db->site("noti_bootsting");
                $replacements = [
                    '{username}' => $getUser["username"],
                    '{name}' =>  $query['name_product'],
                    '{input_user}' => $input_user,
                    '{input_pass}' => $input_pass,
                    '{input_extra}' => $input_extra,
                    '{order_note}' => $order_note,
                    '{payment}' => format_cash($total),
                    '{ip}' => myip(),
                    '{time}' => gettime()
                ];
                $my_text = str_replace(array_keys($replacements), array_values($replacements), $my_text);
                sendMessAdmin($my_text);
            }

            insert_log($data_user['id'], 'Mua dịch vụ ' . $row['name']);
            die(JsonMsg('success', 'Thanh toán thành công, chuyển hướng đến lịch sử mua!'));
        } else {
            die(JsonMsg('error', 'Đã xảy ra lỗi, vui lòng liên hệ admin'));
        }
    } catch (Exception $e) {
        die(JsonMsg('error', 'Đã xảy ra lỗi ngoại lệ'));
    }
}
