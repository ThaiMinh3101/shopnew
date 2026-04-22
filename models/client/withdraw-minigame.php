<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
       
        if ($db->site('status_demo') == 1) {
            die(JsonMsg('error', 'Đây là trang web demo, bạn không thể thực hiện chức năng này'));
        }
        if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
            die(jsonMsg('error', 'Invalid CSRF Protection Token'));
        }
        if (empty($_POST['value'])) {
            die(JsonMsg('error', 'Vui lòng nhập số lượng cần rút'));
        }
        
        if($_POST['value'] < $db->site('min_withdraw')){
            die(JsonMsg('error', 'Số tiền rút tối thiểu phải là'.' '.format_cash($db->site('min_withdraw'))));
        }
        if($_POST['value'] > $db->site('max_withdraw')){
            die(JsonMsg('error', 'Số tiền rút tối đa là'.' '.format_cash($db->site('max_withdraw'))));
        }
        if($data_user['coin'] < $_POST['value']){
            die(JsonMsg('error', 'Số dư không đủ để rút, vui lòng chơi thêm'));
        }
        $amount =  Anti_xss(preg_replace('/\D/', '',$_POST['value']));
        $trans_id = random('123456789QWERTYUIOPASDFGHJKLZXCVBNM', 6);
        $isTru = $db->tru('users', 'coin', $amount, " `id` = '".$data_user['id']."' ");
        if($isTru){
            if(getRowUser($data_user['id'], 'coin') < 0){
                Banned($data_user['id'], 'Gian lận khi rút số dư');
                die(JsonMsg('error', 'Bạn đã bị khoá tài khoản vì gian lận'));
            }
            $isInsert = $db->insert('withdraw_logs', [
                'unit'  => $db->site('unit'),
                'user_id'   => $data_user['id'],
                'username'   => $data_user['username'],
                'value'      => $amount,
                'user_note'       => Anti_xss($_POST['user_note']),
                'current_balance'      => $data_user['coin'] - $amount,
                'status'    => 'pending',
                'created_at'    => gettime(),
                'updated_at'    => gettime()
            ]);
            if($isInsert){  
                if ($db->site('telegram_status') == 1) {
                    $my_text = $db->site("noti_withdraw");
                    $replacements = [
                        '{username}' => $data_user["username"],
                        '{unit}' =>  format_cash($amount).$db->site('unit'),
                        '{note}' => Anti_xss($_POST['user_note']),
                        '{ip}' => myip(),
                        '{time}' => gettime()
                    ];
                    $my_text = str_replace(array_keys($replacements), array_values($replacements), $my_text);
                    sendMessAdmin($my_text);
                }
                die(JsonMsg('success', 'Tạo yêu cầu rút thành công, vui lòng đợi ADMIN xử lý'));
            }
            die(JsonMsg('error', 'ERROR 1 - Phát hiện lỗi khi rút, vui lòng liên hệ ADMIN'));
        }else{
            die(JsonMsg('error', 'ERROR 2 - Phát hiện lỗi khi rút, vui lòng liên hệ ADMIN'));
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
