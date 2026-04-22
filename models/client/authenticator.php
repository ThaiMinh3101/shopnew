<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
use PragmaRX\Google2FA\Google2FA;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['type'] == 'ChangeGoogle2FA') {
        if ($user) {
            if (!$getUser = $db->get_row(" SELECT * FROM `users` WHERE `username` = '" . Anti_xss($data_user['username']) . "' AND `banned` = '0' ")) {
                die(JsonMsg('error', 'Tài khoản này đã bị khóa bởi BQT!'));
            }
            if (empty($_POST['secret'])) {
                die(JsonMsg('error', 'Vui lòng nhập mã xác minh 2FA!'));
            }
            $google2fa = new Google2FA();
            if ($google2fa->verifyKey($getUser['secretkey'], Anti_xss($_POST['secret'])) != true) {
                die(JsonMsg('error', 'Mã xác minh không chính xác!'));
            }
            $isUpdate = $db->update("users", [
                'status_2fa' => $data_user['status_2fa'] == 1 ? 0 : 1,
            ], " `id` = '" . Anti_xss($getUser['id']) . "' ");
            die(JsonMsg('success', 'Lưu thành công'));
        } else {
            die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
        }
    }
    if ($_POST['type'] == 'VerifyGoogle2FA') {
        if (empty($_POST['token'])) {
            die(JsonMsg('error', 'Vui lòng đăng nhập !'));
        }
        $token = Anti_xss(($_POST['token']));
        if (!$getUser = $db->get_row(" SELECT * FROM `users` WHERE `token` = '".$token."' AND `banned` = '0' ")) {
            die(JsonMsg('error', 'Vui lòng đăng nhập!'));
        }
        if (empty($_POST['code'])) {
            die(JsonMsg('error', 'Vui lòng nhập mã xác minh!'));

        }
        $google2fa = new Google2FA();
        if ($google2fa->verifyKey($getUser['secretkey'], Anti_xss($_POST['code'])) != true) {
            insert_log($getUser['id'], "[Warning] Phát hiện có người đang cố gắng nhập mã xác minh");
            die(JsonMsg('error', 'Mã xác minh không chính xác!'));
        }

        insert_log($getUser['id'], "Đăng nhập vào hệ thống bằng phương thức tài khoản");
        $db->update("users", array(
            'login_attempts' => 0,
        ), " `id` = '" . $getUser['id'] . "' ");
        $session->send($getUser['username']);
        die(JsonMsg('success', 'Đăng nhập thành công'));
    }
}