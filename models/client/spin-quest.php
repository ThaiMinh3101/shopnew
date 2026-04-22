<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        die(jsonMsg('error', 'Invalid CSRF Protection Token'));
    }
    if ($user) {
        if (isset($_POST['action']) && $_POST['action'] == 'play') {
            try {
                if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
                    die(JsonMsg('error', 'Vui lòng chọn vòng quay'));
                }

                $id = Anti_xss($_POST['id']);
                $unit  = $db->site('unit') ?? null;
                if (empty($id)) {
                    die(JsonMsg('error', 'Vui lòng chọn vòng quay'));
                }

                if ($db->site("status_demo") == 1) {
                    die(JsonMsg('error', 'Đây là trang web demo, không thể thực hiện chức năng này!'));
                }
                $spinQuest = $db->get_row("SELECT * FROM `spin_quests` WHERE `id` = '{$id}' AND `status` = 1");
                if (!$spinQuest) {
                    die(JsonMsg('error', 'Vòng quay không tồn tại'));
                }
                $getUser = $db->get_row("SELECT * FROM `users` WHERE `id` = '{$data_user['id']}' AND `banned` = 0");
                if (!$getUser) {
                    die(JsonMsg('error', 'Người dùng không tồn tại hoặc đã bị cấm.'));
                }

                if (canPlay($spinQuest) !== true) {
                    die(JsonMsg('error', 'Trò chơi đang bảo trì, vui lòng thử lại sau'));
                }
                $result = playGame($spinQuest);
                if ($result['data'] === null && $result['location'] === null) {
                    die(JsonMsg('error', 'Trò chơi đang bảo trì, vui lòng thử lại sau'));
                }

                $total = $spinQuest['price'];
                if (!is_numeric($total) || $total < 0) {
                    die(JsonMsg('error', 'Dữ liệu không hợp lệ'));
                }

                if ($total > $data_user['money']) {
                    die(JsonMsg('error', 'Số dư của bạn không đủ ' . format_cash($total) . 'đ, vui lòng nạp thêm để thực hiện'));
                }

                $isMoney = RemoveCredits($data_user['id'], $total, 'Chơi vòng quay #' . $spinQuest['name']);

                if ($isMoney) {
                    if (getRowRealtime("users", $data_user["id"], "money") < -500) {
                        Banned($data_user["id"], "Gian lận khi chơi minigame");
                        die(JsonMsg('error', 'Bạn đã bị khoá tài khoản vì gian lận'));
                    }
                    $coin = $result['data']['value'];
                    if (strpos($coin, ',') !== false) {
                        // Nếu $coin chứa dấu phẩy, tách chuỗi và random
                        $data_array = explode(',', $coin);
                        $coin = rand($data_array[0], $data_array[1]);
                    } else {
                        // Nếu không chứa dấu phẩy, lấy giá trị gốc
                        $coin = $coin;
                    }

                    $content = "Bạn đã nhận được {$coin} {$unit} từ trò chơi này!";

                    $date = gettime();

                    $db->query("INSERT INTO `spin_quest_logs`(`unit`, `prize`, `price`, `status`, `content`, `user_id`,`username`, `spin_quest_id`, `created_at`,`updated_at`) VALUES ('{$unit}', '{$result['data']['value']}', '{$total}', 'Completed', '{$content}', '{$data_user['id']}','{$data_user['username']}', '{$id}', '{$date}','{$date}')");

                    $db->query("UPDATE `users` SET `coin` = `coin` + $coin WHERE `username` = '{$data_user['username']}'");

                    die(json_encode([
                        'status'  => 'success',
                        'msg' => $content,
                        'location' => $result['location'] ?? null
                    ]));
                } else {
                    die(JsonMsg('error', 'Đã xảy ra lỗi, vui lòng liên hệ admin'));
                }
            } catch (Exception $e) {
                die(JsonMsg('error', 'Đã xảy ra lỗi ngoại lệ'));
            }
        }
        if (isset($_POST['action']) && $_POST['action'] == 'try') {
            try {
                if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
                    die(JsonMsg('error', 'Vui lòng chọn vòng quay'));
                }

                $id = Anti_xss($_POST['id']);
                $unit  = $db->site('unit') ?? null;
                if (empty($id)) {
                    die(JsonMsg('error', 'Vui lòng chọn vòng quay'));
                }

                $spinQuest = $db->get_row("SELECT * FROM `spin_quests` WHERE `id` = '{$id}' AND `status` = 1");
                if (!$spinQuest) {
                    die(JsonMsg('error', 'Vòng quay không tồn tại'));
                }
                $getUser = $db->get_row("SELECT * FROM `users` WHERE `id` = '{$data_user['id']}' AND `banned` = 0");
                if (!$getUser) {
                    die(JsonMsg('error', 'Người dùng không tồn tại hoặc đã bị cấm.'));
                }

                if (canPlay($spinQuest) !== true) {
                    die(JsonMsg('error', 'Trò chơi đang bảo trì, vui lòng thử lại sau'));
                }
                $result = tryGame($spinQuest);
                if ($result['data'] === null && $result['location'] === null) {
                    die(JsonMsg('error', 'Trò chơi đang bảo trì, vui lòng thử lại sau'));
                }
                $coin = $result['data']['value'];

                if (strpos($coin, ',') !== false) {
                    // Nếu $coin chứa dấu phẩy, tách chuỗi và random
                    $data_array = explode(',', $coin);
                    $coin = rand($data_array[0], $data_array[1]);
                } else {
                    // Nếu không chứa dấu phẩy, lấy giá trị gốc
                    $coin = $coin;
                }
                $content = "( Quay Thử ): Bạn đã nhận được {$coin} {$unit} từ trò chơi này!";
                die(json_encode([
                    'status'  => 'success',
                    'msg' => $content,
                    'location' => $result['location'] ?? null
                ]));
            } catch (Exception $e) {
                die(JsonMsg('error', 'Đã xảy ra lỗi ngoại lệ'));
            }
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
