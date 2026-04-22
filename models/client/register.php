<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';

use PragmaRX\Google2FA\Google2FA;

if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
    die(jsonMsg('error', 'Invalid CSRF Protection Token'));
}
if (empty($_POST["username"])) {
    die(jsonMsg('error', 'Vui lòng nhập username'));
}
if (empty($_POST["email"])) {
    die(jsonMsg('error', 'Vui lòng nhập địa chỉ Email'));
}
if (empty($_POST["password"])) {
    die(jsonMsg('error', 'Vui lòng nhập mật khẩu'));
}

$username = Anti_xss($_POST['username']);
$password = Anti_xss($_POST['password']);
$email = Anti_xss($_POST['email']);
$Cuser = "/^[A-Za-z0-9_.]{3,32}$/";
$ipRegister = myip();
// checkAccountCreationLimit();
if ($db->site('status_demo') == 1) {
    die(JsonMsg('error', 'Đây là trang demo bạn không thể thực hiện thao tác này'));
}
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
if (check_email($email) != true) {
    die(JsonMsg('error', 'Email không đúng định dạng'));
} elseif ($db->num_rows("SELECT * FROM `users` WHERE `email` = '{$email}'") > 0) {
    die(JsonMsg('error', 'Email này đã tồn tại trên hệ thống'));
} elseif (!preg_match($Cuser, $username)) {
    die(JsonMsg('error', 'Tên đăng nhập phải là chữ hoặc số, bao gồm dấu gạch ngang "-" và gạch dưới "_"'));
} elseif (strlen($username) <= 4) {
    die(JsonMsg('error', 'Tên đăng nhập có nhiều hơn 4 ký tự trở lên'));
} elseif ($db->num_rows("SELECT * FROM `users` WHERE `username` = '{$username}'") > 0) {
    die(JsonMsg('error', 'Tên đăng nhập này đã tồn tại trên hệ thống'));
} elseif (strlen($password) < 6) {
    die(JsonMsg('error', 'Mật khẩu có nhiều hơn 6 ký tự trở lên'));
} elseif ($username == $password) {
    die(JsonMsg('error', 'Không được đặt mật khẩu giống tài khoản đăng nhập'));
}elseif (5 < $db->num_rows("SELECT * FROM `users` WHERE `ip` = '" . myip() . "' ")) {
    die(JsonMsg('error', 'IP của bạn đã đạt đến giới hạn tạo tài khoản cho phép'));
} else {

    $realPass = sha1($password);
    $google2fa = new Google2FA();
    $isInsert = $db->insert("users", array(
        'username' => $username,
        'password' => $realPass,
        'email' => $email,
        'device' => $_SERVER['HTTP_USER_AGENT'],
        'ip' => myip(),
        'ref_id'        => !empty($_SESSION['ref']) ? $_SESSION['ref'] : 0,
        'token' => md5(random('QWERTYUIOPASDGHJKLZXCVBNMqwertyuiopasdfghjklzxcvbnm0123456789', 6) . time()),
        'secretkey' => $google2fa->generateSecretKey(),
        'create_date' => gettime()
    ));

    echo JsonMsg('success', 'Đăng ký thành công');
    $session->send($username);
}
