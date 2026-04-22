<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        die(jsonMsg('error', 'Invalid CSRF Protection Token'));
    }
    $email = Anti_xss($_POST['email']);
    if (empty($email)) {
        die(JsonMsg('error', 'Vui lòng nhập email'));
    }
    if (check_email($email) != true) {
        die(JsonMsg('error', 'Email không đúng định dạng'));
    }
    if (!$getUser = $db->get_row(" SELECT * FROM `users` WHERE `email` = '" . $email  . "' ")) {
        die(JsonMsg('error', 'Địa chỉ Email này không tồn tại trong hệ thống'));
    }
    if (time() - $getUser['time_session'] < 300) {
        die(JsonMsg('error', 'Bạn thao tác quá nhanh vui lòng thử lại sau 5 phút'));
    }
    if ($db->site('pass_email_smtp') == '' || $db->site('email_smtp') == '') {
        die(JsonMsg('error', 'SMTP chưa được cấu hình'));
    }
    $token = md5(random('QWERTYUIOPASDFGHJKLZXCVBNMqwertyuiopasdfghjklzxcvbnm0123456789', 6) . time());
    $body = 'Nếu bạn yêu cầu đặt lại mật khẩu, mật khẩu mới bên dưới.' . '<br>';
    $body .= '<p>Mật khẩu mới là: '.$token.'</p><br>';
    $body .= '<p>' . 'Nếu không phải là bạn, vui lòng liên hệ ngay với Quản trị viên của bạn để được hỗ trợ về bảo mật.' . '</p>';
    $chu_de = 'Khôi phục lại mật khẩu' . " - " . $db->site('title');
    $content = file_get_contents(DOMAIN . '/libs/mails/notification', false, stream_context_create($arrContextOptions));
    $content = str_replace('{title}', 'Xác nhận khôi phục mật khẩu', $content);
    $content = str_replace('{content}', $body, $content);
    $bcc = $db->site('title');
    sendCSM($getUser['email'], $getUser['username'], $chu_de, $content, $bcc);
    $isUpdate = $db->update('users', [
        'password' => sha1($token),
        'time_session' => time(),
    ], " `id` = '" . $getUser['id'] . "' ");
    if ($isUpdate) {
        die(JsonMsg('success', 'Vui lòng kiểm tra Email của bạn để hoàn tất quá trình đặt lại mật khẩu'));
    }
}
