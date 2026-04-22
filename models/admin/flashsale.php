<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user) {
        die(JsonMsg('error', 'Vui lòng đăng nhập để thực hiện'));
    }
    if ($data_user['level'] != 'admin') {
        die(JsonMsg('error', 'Bạn không có quyền truy cập vào trang này'));
    }
    $input = json_decode(file_get_contents('php://input'), true);

    // Kiểm tra dữ liệu đã được truyền vào
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Lấy dữ liệu từ request body
        $input = json_decode(file_get_contents('php://input'), true);

        if (!empty($input)) {
            foreach ($input as $product) {
                $flashSaleID = Anti_xss($product['flashSaleID'] ?? '');
                $productID = Anti_xss($product['productID'] ?? '');
                $discountPrice = Anti_xss($product['discountPrice'] ?? '');

                // Kiểm tra tính hợp lệ của dữ liệu sản phẩm
                if (empty($productID) || empty($discountPrice) || empty($flashSaleID)) {
                    die(JsonMsg('error', "Dữ liệu không hợp lệ cho sản phẩm ID: $productID"));
                }
                if (!is_numeric($discountPrice) || $discountPrice < 0) {
                    die(JsonMsg('error', "Số tiền giảm giá không hợp lệ"));
                }
                // Kiểm tra flash sale có tồn tại hay không
                $flashsale = $db->get_row("SELECT * FROM flash_sales WHERE id = '{$flashSaleID}'");
                if (!$flashsale) {
                    die(JsonMsg('error', "Chiến dịch Flash Sale không tồn tại"));
                }
                // Kiểm tra xem productID có tồn tại trong bảng sản phẩm hay không
                $accounts = $db->get_row("SELECT * FROM accounts WHERE id = '{$productID}' AND status = 'on'");
                if (!$accounts) {
                    die(JsonMsg('error', "Sản phẩm ID: $productID không tồn tại hoặc không hợp lệ."));
                }

                // Kiểm tra xem sản phẩm đã tồn tại trong flash sale chưa
                if ($db->get_row("SELECT * FROM flash_sale_products WHERE flash_sale_id = '{$flashSaleID}' AND product_id = '{$productID}'")) {
                    die(JsonMsg('error', "Sản phẩm ID: $productID đã tồn tại trong flash sale này"));
                }

                // Thêm sản phẩm vào flash sale
                $db->insert("flash_sale_products", [
                    'flash_sale_id' => $flashSaleID,
                    'product_id' => $productID,
                    'discount_price' => $discountPrice,
                    'created_at' => gettime(),
                ]);
            }

            echo JsonMsg('success', "Các sản phẩm đã được thêm vào flash sale thành công!");
        } else {
            die(JsonMsg('error', "Không có dữ liệu nào được gửi."));
        }
    } else {
        die(JsonMsg('error', "Phương thức request không hợp lệ."));
    }
} else {
    die(JsonMsg('error', 'Dữ liệu không hợp lệ!'));
}
