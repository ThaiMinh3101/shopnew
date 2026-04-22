<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') .'/libs/init.php');
// Xoá session
$session->destroy();
if (isset($_COOKIE['remember_me'])) {
    $token = Anti_xss($_COOKIE['remember_me']);
    setcookie('remember_me', '', time() - 3600, '/', '', true, true);

    // Remove token from database
    $sql = "DELETE FROM auth_tokens WHERE token = {$token}";
    $pdo->query($sql);
}
new Redirect('/');
?>