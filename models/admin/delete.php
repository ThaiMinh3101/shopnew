<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
        if ($data_user['level'] != 'admin') {
            die(JsonMsg('error', 'Bạn không có quyền truy cập vào trang này'));
        }
        $id = Anti_xss($_POST['id']);
        $action = Anti_xss($_POST['action']);
        if (empty($id) || empty($action)) {
            die(JsonMsg('error', 'Vui lòng chọn dữ liệu'));
        }
        switch ($action) {
            case 'removeUser':
                $check_user = $db->get_row("SELECT * FROM `users` WHERE `id` = {$id}");
                if (!$check_user) {
                    die(JsonMsg('error', 'Người dùng không tồn tại'));
                }
                $isRemove = $db->remove("users", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa thành viên [' . $check_user['username'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa người dùng thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa người dùng'));
                break;
            case 'removeBank':
                $check_bank = $db->get_row("SELECT * FROM `bank` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Ngân hàng không tồn tại'));
                }
                $isRemove = $db->remove("bank", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa ngân hàng [' . $check_bank['short_name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa ngân hàng thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa ngân hàng'));
                break;
            case 'removeCategory':
                $check_bank = $db->get_row("SELECT * FROM `categories` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Chuyên mục không tồn tại'));
                }
                $isRemove = $db->remove("categories", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa Chuyên mục [' . $check_bank['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa Chuyên mục thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa Chuyên mục'));
                break;
            case 'removeCategoryItem':
                $check = $db->get_row("SELECT * FROM `category_items` WHERE `id` = {$id}");
                if (!$check) {
                    die(JsonMsg('error', 'Chuyên mục không tồn tại'));
                }
                $isRemove = $db->remove("category_items", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa Chuyên mục [' . $check['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa Chuyên mục thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa Chuyên mục'));
                break;
            case 'removeSubCategory':
                $subcategory = $db->get_row("SELECT * FROM `subcategory` WHERE `id` = {$id}");
                if (!$subcategory) {
                    die(JsonMsg('error', 'Chuyên mục không tồn tại'));
                }
                if ($db->num_rows("SELECT * FROM `accounts` WHERE `sub_id` = '{$subcategory['id']}'") > 0) {
                    die(JsonMsg('error', 'Chuyên mục này đang chứa tài khoản, bạn không thể xóa'));
                }
                $detail =  json_decode($subcategory['detail'], true);
                $isRemove = $db->remove("subcategory", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa Chuyên mục [' . $detail['name_product'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa Chuyên mục thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa Chuyên mục'));
                break;
            case 'removeCategoryBoosting':
                $check_bank = $db->get_row("SELECT * FROM `boostings` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Chuyên mục không tồn tại'));
                }
                $isRemove = $db->remove("boostings", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa Chuyên mục [' . $check_bank['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa Chuyên mục thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa Chuyên mục'));
                break;
            case 'removePackage':
                $check_bank = $db->get_row("SELECT * FROM `package_boostings` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Sản phẩm không tồn tại'));
                }
                $isRemove = $db->remove("package_boostings", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa sản phẩm [' . $check_bank['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa sản phẩm thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa sản phẩm'));
                break;
            case 'removeSubboosting':
                $check_bank = $db->get_row("SELECT * FROM `subboostings` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Chuyên mục không tồn tại'));
                }
                $detail = json_decode($check_bank['detail'], true);
                $isRemove = $db->remove("subboostings", " `id` = '$id' ");
                if ($isRemove) {
                    unlink('../../' . $detail['thumb']);
                    insert_log($data_user['id'], 'Thực hiện xóa nhóm Chuyên mục [' . $check_bank['id'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa Chuyên mục thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa Chuyên mục'));
                break;
            case 'removeBanner':
                $check_bank = $db->get_row("SELECT * FROM `banner` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Banner không tồn tại'));
                }
                $isRemove = $db->remove("banner", " `id` = '$id' ");
                if ($isRemove) {
                    unlink('../..' . $check_bank['image']);
                    insert_log($data_user['id'], 'Thực hiện xóa banner [' . $check_bank['id'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa banner thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa banner'));
                break;
            case 'removeSpin':
                $check = $db->get_row("SELECT * FROM `spin_quests` WHERE `id` = {$id}");
                if (!$check) {
                    die(JsonMsg('error', 'Vòng quay không tồn tại'));
                }
                $isRemove = $db->remove("spin_quests", " `id` = '$id' ");
                if ($isRemove) {
                    unlink('../..' . $check['image']);
                    unlink('../..' . $check['cover']);
                    insert_log($data_user['id'], 'Thực hiện xóa vòng quay [' . $check['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa vòng quay thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa vòng quay'));
                break;
            case 'removeTag':
                $check_bank = $db->get_row("SELECT * FROM `tag` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Nhãn dán không tồn tại'));
                }
                $isRemove = $db->remove("tag", " `id` = '$id' ");
                if ($isRemove) {
                    unlink('../..' . $check_bank['images']);
                    insert_log($data_user['id'], 'Thực hiện xóa nhãn dán [' . $check_bank['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa nhãn dán thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa nhãn dán'));
                break;
            case 'removeAccountFlashSale':
                $check_accouunt = $db->get_row("SELECT * FROM `flash_sale_products` WHERE `id` = {$id}");
                if (!$check_accouunt) {
                    die(JsonMsg('error', 'Tài khoản không tồn tại trong chiến dịch'));
                }
                $isRemove = $db->remove("flash_sale_products", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa tài khoản [#' . $check_accouunt['id'] . '] ra khỏi chiến dịch flash sale');
                    die(JsonMsg('success', 'Xóa tài khoản thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa tài khoản'));
                break;
            case 'removeFlashSale':
                $flashsale = $db->get_row("SELECT * FROM `flash_sales` WHERE `id` = {$id}");
                if (!$flashsale) {
                    die(JsonMsg('error', 'Tài khoản không tồn tại trong chiến dịch'));
                }
                $isRemove = $db->remove("flash_sales", " `id` = '$id' ");
                if ($isRemove) {
                    $db->query("DELETE FROM `flash_sale_products` WHERE `flash_sale_id` = '{$flashsale['id']}'");
                    insert_log($data_user['id'], 'Thực hiện xóa Flash Sale [#' . $flashsale['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa Flash Sale thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa Flash Sale'));
                break;
            case 'removePost':
                $post = $db->get_row("SELECT * FROM `posts` WHERE `id` = {$id}");
                if (!$post) {
                    die(JsonMsg('error', 'Bài viết không tồn tại'));
                }
                $isRemove = $db->remove("posts", " `id` = '$id' ");
                if ($isRemove) {
                    unlink('../..' . $post['image']);
                    insert_log($data_user['id'], 'Thực hiện xóa bài viết [' . $post['title'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa bài viết thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa bài viết'));
                break;
            case 'removeCategoryBlog':
                $check_category = $db->get_row("SELECT * FROM `post_category` WHERE `id` = {$id}");
                if (!$check_category) {
                    die(JsonMsg('error', 'Chuyên mục không tồn tại'));
                }
                $isRemove = $db->remove("post_category", " `id` = '$id' ");
                if ($isRemove) {
                    unlink('../..' . $check_category['icon']);
                    insert_log($data_user['id'], 'Thực hiện xóa chuyên mục bài viết [' . $check_category['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa chuyên mục bài viết thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa chuyên mục bài viết'));
                break;
            case 'removePromotion':
                $check_promotions = $db->get_row("SELECT * FROM `promotions` WHERE `id` = {$id}");
                if (!$check_promotions) {
                    die(JsonMsg('error', 'Mốc khuyến mãi không tồn tại'));
                }
                $isRemove = $db->remove("promotions", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa mốc khuyến mãi [' . format_cash($check_promotions['amount']) . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa mốc khuyến mãi thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa mốc khuyến mãi'));
                break;
            case 'removeCoupon':
                $check_coupon = $db->get_row("SELECT * FROM `tbl_coupons` WHERE `id` = {$id}");
                if (!$check_coupon) {
                    die(JsonMsg('error', 'Mã giảm giá không tồn tại'));
                }
                $isRemove = $db->remove("tbl_coupons", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện mã giảm giá [' . $check_coupon['code'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa mã giảm giá thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa mã giảm giá'));
                break;
            default:
                // code...
                break;
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
