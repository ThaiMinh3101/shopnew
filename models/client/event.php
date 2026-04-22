<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

// Check if user is logged in
if (!$user) {
    die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
}

// Validate CSRF token
if (empty($_POST["csrf_token"]) || $_POST["csrf_token"] !== $_SESSION["csrf_token"]) {
    die(JsonMsg('error', 'Invalid CSRF Protection Token'));
}

// Check if event is active
if ($db->site('status_event') != 1) {
    die(JsonMsg('error', 'Chức năng bảo trì'));
}

// Check if the user has already claimed the gift
if ($data_user['gift'] == 1) {
    die(JsonMsg('error', 'Bạn đã nhận quà rồi, không thể nhận thêm'));
}

// Generate a random gift amount
$min = $db->site('min');
$max = $db->site('max');
$amount = rand($min, $max);
$unit = $db->site('unit');

// Prepare success messages
$successMessage = "Chúc mừng bạn đã nhận được $amount $unit từ sự kiện";
$logMessage = "Nhận $amount $unit từ sự kiện lúc " . gettime();

// Update user's gift status and coin balance
$db->query("UPDATE `users` SET `gift` = 1, `coin` = `coin` + $amount WHERE `username` = '{$data_user['username']}'");

// Log the transaction
insert_log($data_user['id'], $logMessage);

// Return success message
die(JsonMsg('success', $successMessage));
