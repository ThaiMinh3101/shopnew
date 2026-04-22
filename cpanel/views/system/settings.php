<?php
$title = "Cấu hình Affiliate";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/sidebar.php');
if (isset($_POST['SaveSettings']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    foreach ($_POST as $key => $value) {
        $db->update("options", array(
            'value' => $value
        ), " `key` = '$key' ");
    }
    uploadAndSaveOption('img_event', 'img_event');
    die('<script type="text/javascript">if(!alert("Lưu thành công !")){window.history.back().location.reload();}</script>');
}
?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <h4 class="page-title fw-semibold fs-18 mb-0"><i class="fa-solid fa-gear"></i> Cài đặt</h4>
        </div>
    </div>

    <div class="content">
        <div class="block block-rounded">
            <ul class="nav nav-tabs nav-tabs-alt" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="btabs-alt-static-home-tab" data-bs-toggle="tab" data-bs-target="#btabs-alt-static-home" role="tab" aria-controls="btabs-alt-static-home" aria-selected="true">Cài đặt chung</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="btabs-alt-static-profile-tab" data-bs-toggle="tab" data-bs-target="#btabs-alt-static-profile" role="tab" aria-controls="btabs-alt-static-profile" aria-selected="false">Kết nối</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="btabs-alt-static-telegram-tab" data-bs-toggle="tab" data-bs-target="#btabs-alt-static-telegram" role="tab" aria-controls="btabs-alt-static-telegram" aria-selected="false">Telegram</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="btabs-alt-static-minigame-tab" data-bs-toggle="tab" data-bs-target="#btabs-alt-static-minigame" role="tab" aria-controls="btabs-alt-static-minigame" aria-selected="false">Minigame</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="btabs-alt-static-rutthuong-tab" data-bs-toggle="tab" data-bs-target="#btabs-alt-static-rutthuong" role="tab" aria-controls="btabs-alt-static-rutthuong" aria-selected="false">Rút Thưởng Miễn Phí</button>
                </li>
            </ul>
            <div class="block-content tab-content">
                <div class="tab-pane active" id="btabs-alt-static-home" role="tabpanel" aria-labelledby="btabs-alt-static-home-tab" tabindex="0">
                    <form action="" method="POST">
                        <div class="row push mb-3">
                            <div class="col-md-6">
                                <table class="table table-bordered table-striped table-hover">
                                    <tbody>
                                        <tr>
                                            <td>Title</td>
                                            <td>
                                                <input type="text" name="title" value="<?= $db->site('title') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Description</td>
                                            <td>
                                                <textarea name="description" class="form-control"><?= $db->site('description') ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Keywords</td>
                                            <td>
                                                <textarea name="keywords" class="form-control"><?= $db->site('keywords') ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Author</td>
                                            <td>
                                                <input type="text" name="author" value="<?= $db->site('author') ?>" class="form-control">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Email</td>
                                            <td>
                                                <input type="text" name="email" value="<?= $db->site('email') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Hotline</td>
                                            <td>
                                                <input type="text" name="hotline" value="<?= $db->site('hotline') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Facebook</td>
                                            <td>
                                                <input type="text" name="facebook" value="<?= $db->site('facebook') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Telegram</td>
                                            <td>
                                                <input type="text" name="telegram" value="<?= $db->site('telegram') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Zalo</td>
                                            <td>
                                                <input type="text" name="zalo" value="<?= $db->site('zalo') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>ID YouTube</td>
                                            <td>
                                                <input type="text" name="youtube" value="<?= $db->site('youtube') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Thời gian hỗ trợ</td>
                                            <td>
                                                <input type="text" name="time_support" value="<?= $db->site('time_support') ?>" class="form-control">
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered table-striped table-hover">
                                    <tbody>
                                        <tr>
                                            <td>Cập nhật phiên bản tự động</td>
                                            <td>
                                                <select class="form-control" name="status_update">
                                                    <option selected value="1">ON
                                                    </option>
                                                    <option value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                                <small>Hệ thống sẽ tự động cập nhật khi có phiên bản
                                                    mới nếu bạn chọn ON.</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Trạng thái Banner</td>
                                            <td>
                                                <select class="form-control" name="status_banner">
                                                    <option <?= $db->site('status_banner') == 1 ? 'selected' : '' ?> value="1">ON
                                                    </option>
                                                    <option <?= $db->site('status_banner') == 0 ? 'selected' : '' ?> value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Chức năng Flash Sale</td>
                                            <td>
                                                <select class="form-control" name="status_flash_sale">
                                                    <option <?= $db->site('status_flash_sale') == 1 ? 'selected' : '' ?> value="1">ON
                                                    </option>
                                                    <option <?= $db->site('status_flash_sale') == 0 ? 'selected' : '' ?> value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Tiêu đề Flash Sale</td>
                                            <td>
                                                <input type="text" name="text_flash_sale" value="<?= $db->site('text_flash_sale') ?>" class="form-control">
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <table class="table table-bordered table-striped table-hover">
                                    <tbody>

                                        <tr>
                                            <td>Thông báo ngoài trang chủ</td>
                                            <td>
                                                <textarea name="notice_home" id="notice_home" class="form-control" rows="5"><?= $db->site('notice_home') ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Thông báo nổi</td>
                                            <td>
                                                <textarea id="popup_home" name="popup_home"><?= $db->site('popup_home') ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Nội dung trang chính sách</td>
                                            <td>
                                                <textarea id="page_policy" name="page_policy"><?= $db->site('page_policy') ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Câu hỏi thường gặp</td>
                                            <td>
                                                <textarea id="faq" name="faq"><?= $db->site('faq') ?></textarea>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Lưu ý khi đã mua tài khoản</td>
                                            <td>
                                                <textarea id="notice_purchasing" name="notice_purchasing"><?= $db->site('notice_purchasing') ?></textarea>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <button type="submit" name="SaveSettings" class="btn btn-primary w-100 mb-3">
                            <i class="fa fa-fw fa-save me-1"></i> Save </button>
                    </form>
                </div>
                <div class="tab-pane" id="btabs-alt-static-profile" role="tabpanel" aria-labelledby="btabs-alt-static-profile-tab" tabindex="0">
                    <form action="" method="POST">
                        <div class="row push mb-3">
                            <div class="col-md-6">
                                <table class="mb-3 table table-bordered table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th colspan="2" class="text-center">
                                                <img src="/assets/images/icon-smtp.png" width="20px"> SMTP
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>SMTP Mail</td>
                                            <td>
                                                <select class="form-control" name="smtp_status">
                                                    <option value="1">ON
                                                    </option>
                                                    <option selected value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>SMTP Host</td>
                                            <td>
                                                <input type="text" name="smtp_host" value="smtp.gmail.com" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>SMTP Encryption</td>
                                            <td>
                                                <input type="text" name="smtp_encryption" value="tls" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>SMTP Port</td>
                                            <td>
                                                <input type="text" name="smtp_port" value="587" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>SMTP Email</td>
                                            <td>
                                                <input type="text" name="email_smtp" value="<?= $db->site('email_smtp') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>SMTP Password</td>
                                            <td>
                                                <input type="text" name="pass_email_smtp" value="<?= $db->site('pass_email_smtp') ?>" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="mb-3 table table-bordered table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th colspan="2" class="text-center">
                                                <img src="/assets/images/google.png" width="20px"> LOGIN GOOGLE
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Status Login Google</td>
                                            <td>
                                                <select class="form-control" name="status_login_google">
                                                    <option value="1" <?= $db->site('status_login_google') == 1 ? 'selected' : '' ?>>ON
                                                    </option>
                                                    <option <?= $db->site('status_login_google') == 0 ? 'selected' : '' ?> value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Google App ID</td>
                                            <td>
                                                <input type="text" name="google_app_id" value="<?= $db->site('google_app_id') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Google App Secret</td>
                                            <td>
                                                <input type="text" name="google_app_secret" value="<?= $db->site('google_app_secret') ?>" class="form-control">
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <table class="mb-3 table table-bordered table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th colspan="2" class="text-center">
                                                <img src="/assets/images/tele.png" width="25px"> Bot Telegram
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>BOT Telegram</td>
                                            <td>
                                                <select class="form-control" name="telegram_status">
                                                    <option <?= $db->site('telegram_status') == 1 ? 'selected' : '' ?> value="1">ON
                                                    </option>
                                                    <option <?= $db->site('telegram_status') == 0 ? 'selected' : '' ?> value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Telegram Token</td>
                                            <td>
                                                <input type="text" name="telegram_token" value="<?= $db->site('telegram_token') ?>" class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Telegram Chat ID</td>
                                            <td>
                                                <input type="text" name="telegram_chat_id" value="<?= $db->site('telegram_chat_id') ?>" class="form-control">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th colspan="2" class="text-center">
                                                <img src="/assets/images/google_recaptcha.png" width="20px"> reCAPTCHA
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>reCAPTCHA</td>
                                            <td>
                                                <select class="form-control" name="status_captcha">
                                                    <option <?= $db->site('status_captcha') == 1 ? 'selected' : '' ?> value="1">ON
                                                    </option>
                                                    <option <?= $db->site('status_captcha') == 0 ? 'selected' : '' ?> value="0">
                                                        OFF
                                                    </option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>reCAPTCHA Site Key</td>
                                            <td>
                                                <input type="text" name="site_key" value="<?= $db->site('site_key') ?>" class="form-control">
                                                <small><a href="" target="_blank">Xem hướng dẫn</a></small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>reCAPTCHA Secret Key</td>
                                            <td>
                                                <input type="text" name="secret_key" value="<?= $db->site('secret_key') ?>" class="form-control">
                                                <small><a href="" target="_blank">Xem hướng dẫn</a></small>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <button type="submit" name="SaveSettings" class="btn btn-primary w-100 mb-3">
                            <i class="fa fa-fw fa-save me-1"></i> Save </button>
                    </form>
                </div>
                <div class="tab-pane" id="btabs-alt-static-telegram" role="tabpanel" aria-labelledby="btabs-alt-static-telegram-tab" tabindex="0">
                    <form action="" method="POST">
                        <div class="row push mb-3">
                            <div class="col-md-12">
                                <table class="mb-3 table table-bordered table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th colspan="2" class="text-center">
                                                Bỏ trống để tắt thông báo </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Thông báo nạp tiền</td>
                                            <td>
                                                <textarea class="form-control mb-2" rows="3" name="noti_recharge"><?= $db->site('noti_recharge') ?></textarea>
                                                <ul>
                                                    <li><b>{domain}</b> => Tên website của quý
                                                        khách.</li>
                                                    <li><b>{username}</b> => Tên khách hàng nạp.
                                                    </li>
                                                    <li><b>{method}</b> => Phương thức nạp.</li>
                                                    <li><b>{amount}</b> => Số tiền nạp.</li>
                                                    <li><b>{price}</b> => Thực nhận.</li>
                                                    <li><b>{time}</b> => Thời gian.</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Thông báo hành động</td>
                                            <td>
                                                <textarea class="form-control mb-2" rows="3" name="noti_action"><?= $db->site('noti_action') ?></textarea>
                                                <ul>
                                                    <li><b>{domain}</b> => Tên website của quý
                                                        khách.</li>
                                                    <li><b>{username}</b> => Tên thành viên.</li>
                                                    <li><b>{action}</b> => Hành động của thành viên.
                                                    </li>
                                                    <li><b>{ip}</b> => Địa chỉ IP của thành viên.
                                                    </li>
                                                    <li><b>{time}</b> => Thời gian.</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Thông báo đơn cày thuê</td>
                                            <td>
                                                <textarea class="form-control mb-2" rows="3" name="noti_bootsting"><?= $db->site('noti_bootsting') ?></textarea>
                                                <ul>
                                                    <li><b>{time}</b> => Thời gian.</li>
                                                    <li><b>{username}</b> => Tên thành viên.</li>
                                                    <li><b>{name}</b> => Dịch vụ.</li>
                                                    <li><b>{input_user}</b> => Tài khoản.
                                                    </li>
                                                    <li><b>{input_pass}</b> => Mật khẩu.
                                                    </li>
                                                    <li><b>{input_extra}</b> => Thông tin thêm.</li>
                                                    <li><b>{order_note}</b> => Ghi chú.</li>
                                                    <li><b>{payment}</b> => Thanh toán.</li>

                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Thông báo rút vật phẩm</td>
                                            <td>
                                                <textarea class="form-control mb-2" rows="3" name="noti_withdraw"><?= $db->site('noti_withdraw') ?></textarea>
                                                <ul>
                                                    <li><b>{time}</b> => Thời gian.</li>
                                                    <li><b>{username}</b> => Tên thành viên.</li>
                                                    <li><b>{unit}</b> => Đơn vị.</li>

                                                    <li><b>{note}</b> => Thông tin.</li>
                                                    <li><b>{ip}</b> => IP người dùng.</li>

                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Thông báo rút số dư hoa hồng</td>
                                            <td>
                                                <textarea class="form-control mb-2" rows="3" name="noti_affiliate_withdraw">[{time}] 
- <b>Username</b>: <code>{username}</code>
- <b>Action</b>:  <code>Tạo lệnh rút {amount} về ngân hàng {bank} | {account_number} | {account_name}</code>
- <b>IP</b>: <code>{ip}</code></textarea>
                                                <ul>
                                                    <li><b>{domain}</b> => Tên website của quý
                                                        khách.</li>
                                                    <li><b>{username}</b> => Tên thành viên rút.
                                                    </li>
                                                    <li><b>{bank}</b> => Tên ngân hàng nhận tiền.
                                                    </li>
                                                    <li><b>{account_number}</b> => Số tài khoản nhận
                                                        tiền.</li>
                                                    <li><b>{account_name}</b> => Tên chủ tài khoản.
                                                    </li>
                                                    <li><b>{amount}</b> => Số dư cần rút.</li>
                                                    <li><b>{ip}</b> => Địa chỉ IP của thành viên.
                                                    </li>
                                                    <li><b>{time}</b> => Thời gian.</li>
                                                </ul>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <button type="submit" name="SaveSettings" class="btn btn-primary w-100 mb-3">
                            <i class="fa fa-fw fa-save me-1"></i> Save </button>
                    </form>
                </div>
                <div class="tab-pane" id="btabs-alt-static-minigame" role="tabpanel" aria-labelledby="btabs-alt-static-minigame-tab" tabindex="0">
                    <form action="" method="POST">
                        <div class="row mb-3">
                            <div class="col-lg-12 col-xl-6">
                                <div class="row mb-4">
                                    <label class="col-sm-4 col-form-label" for="example-hf-email">Trạng
                                        thái</label>
                                    <div class="col-sm-8">
                                        <select class="form-control form-control-sm" name="status_minigame">
                                            <option <?= $db->site('status_minigame') == 0 ? 'selected' : '' ?> value="0">OFF
                                            </option>
                                            <option <?= $db->site('status_minigame') == 1 ? 'selected' : '' ?> value="1">ON
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-sm-4 col-form-label" for="example-hf-email">Đơn Vị</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control form-control-sm" value="<?= $db->site('unit') ?>" name="unit">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-xl-6">
                                <div class="row mb-4">
                                    <label class="col-sm-6 col-form-label" for="example-hf-email">Tối Thiểu</label>
                                    <div class="col-sm-6">
                                        <div class="input-group">
                                            <input type="text" class="form-control form-control-sm" value="<?= $db->site('min_withdraw') ?>" name="min_withdraw">

                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <label class="col-sm-6 col-form-label" for="example-hf-email">Tối Đa / Lần</label>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control form-control-sm" value="<?= $db->site('max_withdraw') ?>" name="max_withdraw">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-xl-12">
                                <div class="row mb-4">
                                    <label class="col-sm-6 col-form-label" for="example-hf-email">Nội dung</label>
                                    <div class="col-sm-12">
                                        <textarea id="notice_minigame" name="notice_minigame" class="form-control"><?= $db->site('notice_minigame') ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="SaveSettings" class="btn btn-primary w-100 mb-3">
                            <i class="fa fa-fw fa-save me-1"></i> Save </button>
                    </form>
                </div>
                <div class="tab-pane" id="btabs-alt-static-rutthuong" role="tabpanel" aria-labelledby="btabs-alt-static-rutthuong-tab" tabindex="0">
                    <form action="" method="POST" class="default-form" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="status_event" class="form-label">Trạng Thái</label>
                                <select name="status_event" id="status_event" class="form-control">
                                    <option <?= $db->site('status_event') == 0 ? 'selected' : '' ?> value="0">OFF
                                    </option>
                                    <option <?= $db->site('status_event') == 1 ? 'selected' : '' ?> value="1">ON
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="balance" class="form-label">Yêu Cầu Số Dư</label>
                                <input type="number" class="form-control" id="balance" name="balance" value="<?= $db->site('balance') ?>" required="">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="min" class="form-label">Tối Thiểu</label>
                                <input type="number" class="form-control" id="min" name="min" value="<?= $db->site('min') ?>" required="">
                            </div>
                            <div class="col-md-6">
                                <label for="max" class="form-label">Tối Đa</label>
                                <input type="number" class="form-control" id="max" name="max" value="<?= $db->site('max') ?>" required="">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="width" class="form-label">Width: Ảnh</label>
                                <input type="number" class="form-control" id="width" name="width" value="<?= $db->site('width') ?>" required="">
                            </div>
                            <div class="col-md-6">
                                <label for="height" class="form-label">Height: Ảnh</label>
                                <input type="number" class="form-control" id="height" name="height" value="<?= $db->site('height') ?>" required="">
                            </div>
                        </div>
                        <div class="mb-">
                            <label for="up_image" class="form-label">Hình Ảnh</label>
                            <input type="file" class="form-control" id="img_event" name="img_event">

                            <div class="mb-2 mt-2 text-center">
                                <img src="<?= $db->site('img_event') ?>" alt="Gift" class="img-fluid" style="max-height: 100px;">
                            </div>
                        </div>
                        <button type="submit" name="SaveSettings" class="btn btn-primary w-100 mb-3">
                            <i class="fa fa-fw fa-save me-1"></i> Save </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
<script>
    CKEDITOR.replace("page_policy");
    CKEDITOR.replace("faq");
    CKEDITOR.replace("popup_home");
    CKEDITOR.replace("notice_home");
    CKEDITOR.replace("notice_purchasing");
</script>
<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>