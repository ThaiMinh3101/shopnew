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
                $stt = Anti_xss($_POST['stt']);
                $category = Anti_xss($_POST['category']);
                $name_product = Anti_xss($_POST['name_product']);
                $type_category = create_slug($name_product);
                $thele = Anti_xss($_POST['thele']);
                $fake = Anti_xss($_POST['fake']);
                $link = Anti_xss($_POST['link']);
                $arr_data = array();
                if (empty($name_product)) {
                    die(JsonMsg('error', 'Vui lòng nhập vị trí hiển thị'));
                } elseif (empty($name_product)) {
                    die(JsonMsg('error', 'Vui lòng nhập tên sản phẩm'));
                }elseif (empty($fake)) {
                    die(JsonMsg('error', 'Vui lòng nhập số lượng giao dịch ảo'));
                } elseif ($db->num_rows("SELECT * FROM `subboostings` WHERE `type_category` = '{$type_category}'") > 0) {
                    die(JsonMsg('error', 'Nhóm này đã tồn tại trên hệ thống'));
                } else {
                    $json['author'] = 'SIEUTHICODE.NET';
                    $json['name_product'] = $name_product;
                    $json['thumb'] = upload_file('thumb', 'product');
                    $json['thele'] = $thele;
                    $full_json = addslashes(json_encode($json));
                    $db->query("INSERT INTO `subboostings` (`stt`, `category`, `type_category`,`link`, `detail`,`fake`) VALUES ('{$stt}', '{$category}', '{$type_category}','{$link}', '{$full_json}','{$fake}')");
                    insert_log($data_user['id'], 'Thêm nhóm cày thuê ' . $name_product . ' ');
                    die(JsonMsg('success', 'Thêm thành công nhóm ' . $name_product . ''));
                }
                break;
            case 'update':
                $stt = Anti_xss($_POST['stt']);
                $id = Anti_xss($_POST['id']);
                $category = Anti_xss($_POST['category']);
                $name_product = Anti_xss($_POST['name_product']);
                $status = Anti_xss($_POST['status']);
                $type_category = create_slug($name_product);
                $thele = Anti_xss($_POST['thele']);
                $fake = Anti_xss($_POST['fake']);
                $link = Anti_xss($_POST['link']);
                $arr_data = array();
                
                if (empty($stt)) {
                    die(JsonMsg('error', 'Vui lòng nhập vị trí hiển thị'));
                }
                if (empty($name_product)) {
                    die(JsonMsg('error', 'Vui lòng nhập tên sản phẩm'));
                }
                if (empty($fake)) {
                    die(JsonMsg('error', 'Vui lòng nhập số lượng giao dịch ảo'));
                }
                // Check if the category type already exists
                if ($db->num_rows("SELECT * FROM `subboostings` WHERE `type_category` = '{$type_category}' AND `id` != '{$id}'") > 0) {
                    die(JsonMsg('error', 'Nhóm này đã tồn tại trên hệ thống'));
                }
                // Fetch existing product details
                $query_product = $db->get_row("SELECT * FROM `subboostings` WHERE `id` = '{$id}'");
                if (!$query_product) {
                    die(JsonMsg('error', 'Sản phẩm không tồn tại'));
                }
                $detail = json_decode($query_product['detail'], true);
                // Prepare updated data
                $json = [
                    'author' => 'SIEUTHICODE.NET',
                    'name_product' => $name_product,
                    'thumb' => update_file('thumb', $detail['thumb'], 'product'),
                    'thele' => $thele
                ];
                $full_json = addslashes(json_encode($json));
                // Update product in the database
                $db->query(
                    "UPDATE `subboostings` SET 
                    `category` = '{$category}',
                    `type_category` = '{$type_category}',
                    `link` = '{$link}',
                    `stt` = '{$stt}',
                    `detail` = '{$full_json}',
                    `fake` = '{$fake}', 
                    `status` = '{$status}' 
                    WHERE `id` = '{$id}'"
                );
                // Log the update action
                insert_log($data_user['id'], 'Chỉnh sửa danh mục ' . $detail['name_product']);
                // Output success message
                echo JsonMsg('success', 'Chỉnh sửa thành công danh mục ' . $name_product);
                break;

            default:
                // code...
                break;
        }
    } else {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
}
