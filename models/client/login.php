<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
    die(jsonMsg('error', 'Invalid CSRF Protection Token'));
}
if (empty($_POST["username"])) {
    die(jsonMsg('error', 'Vui lòng nhập username'));
}
if (empty($_POST["password"])) {
    die(jsonMsg('error', 'Vui lòng nhập mật khẩu'));
}

$username = Anti_xss($_POST['username']);
$password = sha1(Anti_xss($_POST['password']));
if ($db->site('status_captcha') == 1) {
    if (empty($_POST['g-recaptcha-response'])) {
        die(JsonMsg('error', 'Vui lòng xác thực captcha'));
    }
    $secret = $db->site('secret_key');
    $ip = $_SERVER['REMOTE_ADDR'];
    $response = Anti_xss($_POST['g-recaptcha-response']);
    $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$ip";
    $fire = curl_get($url);
    $data = json_decode($fire);
    if ($data->success == false) {
        die(JsonMsg('error', 'Vui lòng xác thực captcha'));
    }
}
if (!$getUser = $db->get_row(" SELECT * FROM `users` WHERE `username` = '$username' ")) {
    die(JsonMsg('error', 'Tài khoản hoặc mật khẩu không chính xác'));
} elseif (!$users = $db->get_row("SELECT * FROM `users` WHERE `username` = '{$username}' AND `password` = '{$password}'")) {
    if ($getUser['login_attempts'] >= 5) {
        $db->update("users", array(
            'banned' => 1,
            'device' => $_SERVER['HTTP_USER_AGENT']
        ), " `id` = '" . $getUser['id'] . "' ");
        $db->insert("logs", [
            'user_id' => $getUser['id'],
            'ip' => myip(),
            'device' => $_SERVER['HTTP_USER_AGENT'],
            'create_date' => gettime(),
            'action' => "Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần",
        ]);
        die(JsonMsg('error', 'Tài khoản của bạn đã bị tạm khoá do đang nhập sai nhiều lần'));
    }
    $db->cong('users', 'login_attempts', 1, " `id` = '" . $getUser['id'] . "' ");
    die(JsonMsg('error', 'Tài khoản hoặc mật khẩu không chính xác'));
} else {
    if ($users['banned'] == 1) {
        die(JsonMsg('error', 'Tài khoản của bạn đã bị tạm khoá, liên hệ admin để hỗ trợ'));
    }
    if ($users['status_2fa'] == 1) {
        die(json_encode([
            'status'    => 'verify',
            'url'       => '/verify/' . ($users['token']),
            'msg'       => 'Vui lòng xác minh 2FA để hoàn thành đăng nhập'
        ]));
    }
    $db->update("users", array(
        'login_attempts' => 0,
        'device' => $_SERVER['HTTP_USER_AGENT'],
        'time_session' => time()
    ), " `id` = '" . $getUser['id'] . "' ");
    insert_log($users['id'], "Đăng nhập vào hệ thống bằng phương thức tài khoản");
    echo JsonMsg('success', 'Đăng nhập thành công!');
    $session->send($username);
}
