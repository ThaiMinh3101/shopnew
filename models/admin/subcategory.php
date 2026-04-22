<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($user) {
        if ($data_user['level'] != 'admin') {
            die(JsonMsg('error', 'Bạn không có quyền truy cập vào trang này'));
        }
        $action = Anti_xss($_POST['action']);
        if (empty($action)) {
            die(JsonMsg('error', 'Vui lòng chọn dữ liệu'));
        }
        switch ($action) {
            case 'add':
                $type = Anti_xss($_POST['type']);
                $stt = Anti_xss($_POST['stt']);
                $category = Anti_xss($_POST['category']);
                $name_product = Anti_xss($_POST['name_product']);
                $type_category = create_slug($name_product);
                $thele = ($_POST['thele']);
                $tag = Anti_xss($_POST['tag']);
                $cash = Anti_xss($_POST['cash']);
                $fake = Anti_xss($_POST['fake']);
                $arr_data = array();
                if (empty($name_product)) {
                    die(JsonMsg('error', 'Vui lòng nhập vị trí hiển thị'));
                } elseif (empty($name_product)) {
                    die(JsonMsg('error', 'Vui lòng nhập tên sản phẩm'));
                } elseif ($db->num_rows("SELECT * FROM `subcategory` WHERE `type_category` = '{$type_category}'") > 0) {
                    die(JsonMsg('error', 'Sản phẩm này đã tồn tại trên hệ thống'));
                } elseif (empty($type)) {
                    die(JsonMsg('error', 'Vui lòng chọn loại tài khoản'));
                } elseif (empty($fake)) {
                    die(JsonMsg('error', 'Vui lòng nhập giao dịch ảo'));
                } else {
                    for ($i = 0; $i < count($_POST['data_name']); $i++) {
                        array_push($arr_data, array("id" => $i, "label" => $_POST['data_name'][$i], "type" => $_POST['data_type'][$i], "name" => toslug($_POST['data_name'][$i]), "value" => $_POST['data_value'][$i], "show" => $_POST['data_show'][$i]));
                    }
                    $json['author'] = 'SIEUTHICODE.NET';
                    $json['name_product'] = $name_product;
                    $json['thumb'] = upload_file('thumb', 'product');
                    $json['tag'] = $tag;
                    $json['cash'] = $cash;
                    $json['thele'] = $thele;
                    $json['data'] = $arr_data;
                    $full_json = addslashes(json_encode($json));
                    $db->query("INSERT INTO `subcategory`(`stt`, `category`, `type`, `type_category`, `detail`,`fake`) VALUES ('{$stt}', '{$category}', '{$type}', '{$type_category}', '{$full_json}','{$fake}')");
                    insert_log($data_user['id'], 'Thêm ngăn tài khoản game ' . $name_product . ' ');
                    die(JsonMsg('success', 'Thêm thành công danh mục ' . $name_product . ''));
                }
                break;
            case 'update':
                $id = Anti_xss($_POST['id']);
                $type = Anti_xss($_POST['type']);
                $stt = Anti_xss($_POST['stt']);
                $category = Anti_xss($_POST['category']);
                $name_product = Anti_xss($_POST['name_product']);
                $type_category = create_slug($name_product);
                $thele = ($_POST['thele']);
                $tag = Anti_xss($_POST['tag']);
                $display = Anti_xss($_POST['status']);
                $fake = Anti_xss($_POST['fake']);
                $arr_data = array();

                if (empty($stt)) {
                    die(JsonMsg('error', 'Vui lòng nhập vị trí hiển thị'));
                }if (empty($name_product)) {
                    die(JsonMsg('error', 'Vui lòng nhập tên sản phẩm'));
                } elseif ($db->num_rows("SELECT * FROM `subcategory` WHERE `id` = '{$id}'") < 1) {
                    die(JsonMsg('error', 'Không tìm thấy sản phẩm để chỉnh sửa'));
                } elseif (empty($type)) {
                    die(JsonMsg('error', 'Vui lòng chọn loại tài khoản'));
                } elseif (empty($fake)) {
                    die(JsonMsg('error', 'Vui lòng nhập giao dịch ảo'));
                } else {
                    $query = $db->get_row("SELECT * FROM `subcategory` WHERE `id` = '{$id}' AND `type` IN ('ACCOUNT','RANDOM')");
                    $detail = json_decode($query['detail'], true);
                    for ($i = 0; $i < count($_POST['data_name']); $i++) {
                        array_push($arr_data, array("id" => $i, "label" => $_POST['data_name'][$i], "type" => $_POST['data_type'][$i], "name" => toslug($_POST['data_name'][$i]), "value" => $_POST['data_value'][$i], "show" => $_POST['data_show'][$i]));
                    }
                    $json['author'] = 'SIEUTHICODE.NET';
                    $json['name_product'] = $name_product;
                    $json['thumb'] = update_file('thumb', $detail['thumb'], 'product');
                    $json['tag'] = $tag;
                    if ($type == 'RANDOM') {
                        $price = Anti_xss($_POST['price']);
                        $json['cash'] = $price;
                    }
                    $json['thele'] = $thele;
                    $json['data'] = $arr_data;
                    $full_json = addslashes(json_encode($json));
                    $db->query("UPDATE `subcategory` SET `category` = '{$category}',`type` = '{$type}',`stt` = '{$stt}',`detail` = '{$full_json}',`fake` = '{$fake}',`status` = '{$display}' WHERE `id` = '{$id}'");
                    insert_log($data_user['id'], 'Chỉnh sửa danh mục ' . $detail['name_product'] . '');
                    echo JsonMsg('success', 'Chỉnh sửa thành công danh mục ' . $name_product . '');
                }
                break;

            default:
                // code...
                break;
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
