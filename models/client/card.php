<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!$user) {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
    if ($db->site("status_demo") == 1) {
        die(JsonMsg('error', 'Đây là trang web demo, không thể thực hiện chức năng này!'));
    }
    if ($db->site("card_status") == 0) {
        die(JsonMsg('error', 'Chức năng nạp thẻ đang bảo trì'));
    }
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        die(jsonMsg('error', 'Invalid CSRF Protection Token'));
    }
    if (empty($_POST["telco"])) {
        die(JsonMsg('error', 'Vui lòng chọn nhà mạng'));
    }
    if (empty($_POST["amount"])) {
        die(JsonMsg('error', 'Vui lòng chọn mệnh giá cần nạp'));
    }
    if ($_POST["amount"] < 0) {
        die(JsonMsg('error', 'Vui lòng chọn mệnh giá cần nạ'));
    }
    if (empty($_POST["serial"])) {
        die(JsonMsg('error', 'Vui lòng nhập serial thẻ'));
    }
    if (empty($_POST["pin"])) {
        die(JsonMsg('error', 'Vui lòng nhập mã thẻ'));
    }
    $telco = Anti_xss($_POST["telco"]);
    $amount = Anti_xss($_POST["amount"]);
    $serial = Anti_xss($_POST["serial"]);
    $pin = Anti_xss($_POST["pin"]);
    if (!checkFormatCard($telco, $serial, $pin)["status"]) {
        die(JsonMsg('error', checkFormatCard($telco, $serial, $pin)["msg"]));
    }
    if (5 < $db->num_rows(" SELECT * FROM `cards` WHERE `user_id` = '" . $data_user["id"] . "' AND `status` = 'pending'  ")) {
        die(JsonMsg('error', 'Vui lòng không spam!'));
    }
    if (5 < $db->num_rows("SELECT * FROM `cards` WHERE `status` = 'error' AND `user_id` = '" . $data_user["id"] . "' AND `create_date` >= DATE(NOW()) AND `create_date` < DATE(NOW()) + INTERVAL 1 DAY  ") - $db->num_rows("SELECT * FROM `cards` WHERE `status` = 'complted' AND `user_id` = '" . $data_user["id"] . "' AND `create_date` >= DATE(NOW()) AND `create_date` < DATE(NOW()) + INTERVAL 1 DAY  ")) {
        die(JsonMsg('error', 'Bạn đã bị chặn sử dụng chức năng nạp thẻ trong 1 ngày'));
    }
    $trans_id = random("QWERTYUIOPASDFGHJKLZXCVBNM", 6) . time();
    $data = napthe($telco, $amount, $serial, $pin, $trans_id);
    if ($data["status"] == 99) {
        $isInsert = $db->insert("cards", ["trans_id" => $trans_id, "telco" => $telco, "amount" => $amount, "serial" => $serial, "pin" => $pin, "price" => 0, "user_id" => $data_user["id"], "status" => "pending", "reason" => "", "create_date" => gettime(), "update_date" => gettime()]);
        if ($isInsert) {
            $db->update("users", ["time_request" => time()], " `id` = '" . $data_user["id"] . "' ");
            insert_log($data_user['id'], "Thực hiện nạp thẻ Serial: " . $serial . " - Pin: " . $pin);
            die(JsonMsg('success', 'Gửi thẻ thành công, đợi hệ thống xử lý trong giây lát'));
        }
        die(JsonMsg('error', 'Nạp thẻ thất bại, vui lòng liên hệ Admin'));
    }
    if ($data["status"] == 3 && $data["message"] == "PENDING" ) {
        $isInsert = $db->insert("cards", ["trans_id" => $trans_id, "telco" => $telco, "amount" => $amount, "serial" => $serial, "pin" => $pin, "price" => 0, "user_id" => $data_user["id"], "status" => "pending", "reason" => "", "create_date" => gettime(), "update_date" => gettime()]);
        if ($isInsert) {
            $db->update("users", ["time_request" => time()], " `id` = '" . $data_user["id"] . "' ");
            insert_log($data_user['id'], "Thực hiện nạp thẻ Serial: " . $serial . " - Pin: " . $pin);
            die(JsonMsg('success', 'Gửi thẻ thành công, đợi hệ thống xử lý trong giây lát'));
        }
        die(JsonMsg('error', 'Nạp thẻ thất bại, vui lòng liên hệ Admin'));
    }
    die(JsonMsg('error', $data["message"]));

}