<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
if (isset($_GET["id"]) && $data_user['level'] == 'admin') {
    $id = Anti_xss($_GET["id"]);
    if (!($row = $db->get_row("SELECT * FROM `package_boostings` WHERE `id` = '" . $id . "' "))) {
        new Redirect('/cpanel/subboosting/view');
    }
} else {
    new Redirect('/cpanel/subboosting/view');
}
if (isset($_POST['AddCategory']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    if ($db->get_row("SELECT * FROM `package_boostings` WHERE `name` = '" . Anti_xss($_POST["name"]) . "' AND `id` != '{$id}'")) {
        exit('<script type="text/javascript">if(!alert("Chuyên mục này đã tồn tại trong hệ thống")){window.history.back().location.reload();}</script>');
    }
    $isInsert = $db->update("package_boostings", ["stt" => Anti_xss($_POST["stt"]), "name" => Anti_xss($_POST["name"]), "status" => Anti_xss($_POST["status"]),"price" => Anti_xss($_POST["price"]),"thele" => base64_encode($_POST["thele"])], " `id` = '" . $row["id"] . "' ");
    if ($isInsert) {
        insetLog($data_user['id'], "Cập nhật gói (" . $row["name"] . " ID " . $row["id"] . ").");
        die('<script type="text/javascript">if(!alert("Lưu thành công !")){window.history.back().location.reload();}</script>');
    } else {
        die('<script type="text/javascript">if(!alert("Lưu thất bại !")){window.history.back().location.reload();}</script>');
    }
}

?>
<main id="main-container">
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Cập nhật sản phẩm [<?=$row['name']?>]</h3>
            </div>
            <div class="block-content">
                <form id="form-data" action="" method="post" enctype="multipart/form-data">
                    <div class="row mb-3">

                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Sự ưu tiên</label>
                                <input type="number" name="stt" class="form-control" value="<?=$row['stt']?>" placeholder="Vị trí hiển thị" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Tên sản phẩm</label>
                                <input type="text" name="name" class="form-control" value="<?=$row['name']?>" placeholder="Nhập tên sản phẩm" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Giá sản phẩm</label>
                                <input type="text" name="price" class="form-control" value="<?=$row['price']?>" placeholder="Nhập giá sản phẩm" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" required>
                                    <option <?=$row['status'] == 1 ? 'selected':'' ?> value="1">ON</option>
                                    <option <?=$row['status'] == 0 ? 'selected':'' ?> value="0">OFF</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label class="form-label">Mô tả</label>
                            <div class="form-group">
                                <textarea name="thele" id="thele"><?=base64_decode($row['thele'])?></textarea>
                                <script>
                                    CKEDITOR.replace('thele'); // tham số là biến name của textarea
                                </script>
                            </div>
                        </div>

                    </div>
                    <div class="mb-3">
                        <button type="submit" name="AddCategory" class="btn btn-success">
                            Cập Nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
   
</main>

<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>