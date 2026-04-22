<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if (isset($_GET['type']) || !empty($_GET['type'])) {
    $type = Anti_xss($_GET['type']);
    if (!$bank = $db->get_row("SELECT * FROM `bank` WHERE `short_name` = '" . $type . "'")) {
        die(JsonMsg('error', 'Ngân hàng không tồn tại'));
    }
    if (empty($bank['url_api'])) {
        die(JsonMsg('error', 'Vui lòng nhập api ở cấu hình'));
    }
    $url =  $bank['url_api'];
    $MEMO_PREFIX = $db->site('prefix_autobank');

    $result = curl_get("$url");
    $result = json_decode($result, true);
    print_r($result);
    if (!isset($result['transactions'])) {
        die(JsonMsg('error', 'Không thể lấy được dữ liệu'));
    }
    foreach ($result['transactions'] as $data) {
        if ($data['type'] == "OUT") continue;
        $des = $data['description'];
        $amount = $data['amount'];
        $tid = $data['transactionID'];
        $id = parse_order_id($des, $MEMO_PREFIX);
        if ($id) {
            $getUser = $db->get_row(" SELECT * FROM `users` WHERE `id` = '$id' ");
            if ($getUser) {
                if ($db->num_rows(" SELECT * FROM `invoices` WHERE `trans_id` = '$tid' ") == 0) {
                    $received = checkPromotion($amount);
                    $create = $db->insert("invoices", array(
                        'trans_id' => $tid,
                        'payment_method' => $type,
                        'description' => $des,
                        'amount' => $received,
                        'create_time' => time(),
                        'user_id' => $getUser['id']
                    ));
                    if ($create) {
                        $isCong = PlusCredits($getUser["id"], $received, "Nạp tiền tự động qua " . $bank["short_name"] . " (#" . $tid . " - " . $des . " - " . $amount . ")", "TOPUP_" . $bank["accountNumber"] . "_" . $tid);
                        if ($isCong) {
                            if ($db->site("status_ref") == 1 && $getUser["ref_id"] != 0) {
                                addRef($getUser['id'], $received, 'Hoa hồng thành viên');
                            }
                            debit_processing($getUser["id"]);
                            $db->insert("top", ["username" => $getUser["username"], "method" => "card", "amount" => $received, "created_at" => time()]);
                            $db->cong("users", "total_money", $received, " `id` = '" . $getUser['id'] . "' ");
                            $arr_res = array(
                                'status' => '200',
                                'msg' => "Tài khoản của bạn đã được cộng " . format_cash($received) . " thành công!"
                            );
                            pusher($getUser['username'], $arr_res);
                            $my_text = $db->site("noti_recharge");
                            $replacements = [
                                '{domain}' => $_SERVER["SERVER_NAME"],
                                '{username}' => $getUser["username"],
                                '{method}' => $type,
                                '{amount}' => format_cash($amount),
                                '{price}' => format_cash($received),
                                '{time}' => gettime()
                            ];
                            $my_text = str_replace(array_keys($replacements), array_values($replacements), $my_text);
                            sendMessAdmin($my_text);
                            echo '[<b style="color:green">-</b>] Xử lý thành công 1 hoá đơn.' . PHP_EOL;
                        }
                    }
                }
            }
        }
    }
}
