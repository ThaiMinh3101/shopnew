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
            case 'updateTablePost':
                $isUpdate = $db->update("posts", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Cập nhật trạng thái bài viết (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableCategoryBlog':
                $isUpdate = $db->update("post_category", ["status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Cập nhật trạng thái chuyên mục bài viết (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableCategory':
                $isUpdate = $db->update("categories", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table Category (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableCategoryItem':
                $isUpdate = $db->update("category_items", ["status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table Category Item (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableCategoryBoosting':
                $isUpdate = $db->update("boostings", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table Category (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableSubCategory':
                $isUpdate = $db->update("subcategory", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table SubCategory (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableSubboosting':
                $isUpdate = $db->update("subboostings", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table SubCategory (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableBanner':
                $isUpdate = $db->update("banner", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table banner (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateTableSpin':
                $isUpdate = $db->update("spin_quests", ["stt" => !empty($_POST["stt"]) ? Anti_xss($_POST["stt"]) : 0, "status" => !empty($_POST["status"]) ? Anti_xss($_POST["status"]) : 0], " `id` = '" . Anti_xss($_POST["id"]) . "' ");
                if ($isUpdate) {
                    insert_log($data_user['id'], "Update Table Spin (ID " . Anti_xss($_POST["id"]) . ")");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                }
                die(JsonMsg('error', 'Cập nhật thất bại'));
                break;
            case 'updateOrderBoosting':

                $status = Anti_xss($_POST["status"]);
                $admin_note = !empty($_POST["admin_note"]) ? Anti_xss($_POST["admin_note"]) : '';
                if (!$check_order = $db->get_row("SELECT * FROM `orders` WHERE `id` = '{$id}'")) {
                    die(JsonMsg('error', 'Đơn hàng không tồn tại'));
                }
                if ($check_order['status'] != 'pending' && $check_order['status'] != 'processing') {
                    die(JsonMsg('error', 'Đơn hàng này đã cập nhật trạng thái rồi'));
                }
                if ($status == "error_refund" || $status == "cancelled_refund") {
                    if ($check_order['status'] == "error_refund" || $check_order['status'] == "cancelled_refund") {
                        die(JsonMsg('error', 'Đơn hàng này đã hoàn tiền rồi'));
                    }
                    PlusCredits($check_order['user_id'], $check_order['payment'], $admin_note);
                    $db->update("orders", ["status" => $status, "admin_note" => $admin_note, "updated_at" => gettime()], " `id` = '{$id}' ");
                    insert_log($data_user['id'], "Cập nhật đơn hàng cày thuê (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                } else {
                    $isUpdate = $db->update("orders", ["status" => $status, "admin_note" => $admin_note, "updated_at" => gettime()], " `id` = '{$id}' ");
                    if ($isUpdate) {
                        insert_log($data_user['id'], "Cập nhật đơn hàng cày thuê (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                        die(JsonMsg('success', 'Cập nhật thành công'));
                    } else {
                        die(JsonMsg('error', 'Cập nhật không thành công'));
                    }
                }

                break;
            case 'updateOrderItem':
                $status = Anti_xss($_POST["status"]);
                $admin_note = !empty($_POST["admin_note"]) ? Anti_xss($_POST["admin_note"]) : '';
                if (!$check_order = $db->get_row("SELECT * FROM `order_items` WHERE `id` = '{$id}'")) {
                    die(JsonMsg('error', 'Đơn hàng không tồn tại'));
                }
                if ($check_order['status'] != 'pending' && $check_order['status'] != 'processing') {
                    die(JsonMsg('error', 'Đơn hàng này đã cập nhật trạng thái rồi'));
                }
                if ($status == "error_refund" || $status == "cancelled_refund") {
                    if ($check_order['status'] == "error_refund" || $check_order['status'] == "cancelled_refund") {
                        die(JsonMsg('error', 'Đơn hàng này đã hoàn tiền rồi'));
                    }
                    PlusCredits($check_order['user_id'], $check_order['payment'], $admin_note);
                    $db->update("order_items", ["status" => $status, "admin_note" => $admin_note, "updated_at" => gettime()], " `id` = '{$id}' ");
                    insert_log($data_user['id'], "Cập nhật đơn hàng mua vật phẩm (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                } else {
                    $isUpdate = $db->update("order_items", ["status" => $status, "admin_note" => $admin_note, "updated_at" => gettime()], " `id` = '{$id}' ");
                    if ($isUpdate) {
                        insert_log($data_user['id'], "Cập nhật đơn hàng mua vật phẩm (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                        die(JsonMsg('success', 'Cập nhật thành công'));
                    } else {
                        die(JsonMsg('error', 'Cập nhật không thành công'));
                    }
                }

                break;
            case 'updateOrderwithdraw':
                $status = Anti_xss($_POST["status"]);
                $admin_note = !empty($_POST["admin_note"]) ? Anti_xss($_POST["admin_note"]) : '';

                if ($status == "error_refund" || $status == "cancelled_refund") {
                    if (!$check_order = $db->get_row("SELECT * FROM `withdraw_logs` WHERE `id` = '{$id}'")) {
                        die(JsonMsg('error', 'Đơn hàng không tồn tại'));
                    }
                    if ($check_order['status'] == "error_refund" || $check_order['status'] == "cancelled_refund") {
                        die(JsonMsg('error', 'Đơn hàng này đã hoàn rồi'));
                    }
                    $db->cong("users", "coin", $check_order['value'], " `id` = '" . $check_order['user_id'] . "' ");
                    $db->update("withdraw_logs", ["status" => $status, "admin_note" => $admin_note], " `id` = '{$id}' ");
                    insert_log($data_user['id'], "Cập nhật đơn hàng rút thưởng (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                    die(JsonMsg('success', 'Cập nhật thành công'));
                } else {
                    $isUpdate = $db->update("withdraw_logs", ["status" => $status, "admin_note" => $admin_note], " `id` = '{$id}' ");
                    if ($isUpdate) {
                        insert_log($data_user['id'], "Cập nhật đơn hàng rút thưởng (ID {$id}) với trạng thái {$status} và ghi chú {$admin_note}");
                        die(JsonMsg('success', 'Cập nhật thành công'));
                    } else {
                        die(JsonMsg('error', 'Cập nhật không thành công'));
                    }
                }

                break;
            case 'updateWithdrawCTV':
                $status = Anti_xss($_POST['status']);
                $note = Anti_xss($_POST['note']);
                if (!$row = $db->get_row("SELECT * FROM `withdraw_ctv` WHERE `id` = '$id' ")) {
                    die(JsonMsg('error', 'ID lịch sử không tồn tại trong hệ thống!'));
                }
                $isUpdate = $db->update("withdraw_ctv", [
                    'status' => $status,
                    'reason' => $note,
                    'update_gettime' => gettime(),
                ], " `id` = '" . $row['id'] . "' ");

                if ($isUpdate) {
                    insert_log($data_user['id'], 'Chỉnh sửa trạng thái lịch sử rút tiền CTV (ID ' . $row['id'] . ')');
                    die(JsonMsg('success', 'Cập nhật thành công'));
                } else {
                    die(JsonMsg('error', 'Cập nhật thất bại'));
                }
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
            case 'removeCategoryCaptcha':
                $check_bank = $db->get_row("SELECT * FROM `category_captcha` WHERE `id` = {$id}");
                if (!$check_bank) {
                    die(JsonMsg('error', 'Dịch vụ không tồn tại'));
                }
                $isRemove = $db->remove("category_captcha", " `id` = '$id' ");
                if ($isRemove) {
                    insert_log($data_user['id'], 'Thực hiện xóa dịch vụ [' . $check_bank['name'] . '] ra khỏi hệ thống');
                    die(JsonMsg('success', 'Xóa dịch vụ thành công'));
                }
                die(JsonMsg('error', 'Đã xảy ra lỗi khi xóa dịch vụ'));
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
