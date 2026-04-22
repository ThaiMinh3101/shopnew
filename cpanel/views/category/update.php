<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/sidebar.php');
if (isset($_GET["id"]) && $data_user['level'] == 'admin') {
    $id = Anti_xss($_GET["id"]);
    if (!($row = $db->get_row("SELECT * FROM `categories` WHERE `id` = '" . $id . "' "))) {
        new Redirect('/cpanel/category/view');
    }
} else {
    new Redirect('/cpanel/category/view');
}
if (isset($_POST['UpdateCategory']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    if ($db->get_row("SELECT * FROM `categories` WHERE `name` = '" . Anti_xss($_POST["name"]) . "' AND `id` != " . $row["id"] . " ")) {
        exit('<script type="text/javascript">if(!alert("Chuyên mục này đã tồn tại trong hệ thống")){window.history.back().location.reload();}</script>');
    }
    $isInsert = $db->update("categories", ["name" => Anti_xss($_POST["name"]), "stt" => Anti_xss($_POST["stt"]),"slug" => create_slug(Anti_xss($_POST["name"])),"content" => isset($_POST["content"]) ? base64_encode($_POST["content"]) : NULL, "status" => Anti_xss($_POST["status"])], " `id` = '" . $row["id"] . "' ");
    if ($isInsert) {
        insetLog($data_user['id'], "Edit Category (" . $row["name"] . " ID " . $row["id"] . ").");
        die('<script type="text/javascript">if(!alert("Lưu thành công !")){window.history.back().location.reload();}</script>');
    } else {
        die('<script type="text/javascript">if(!alert("Lưu thất bại !")){window.history.back().location.reload();}</script>');
    }
}

?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
            <div>
                <h1 class="h3 mb-1">
                    Cập nhật danh mục <?= $row['name'] ?>
                </h1>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-start">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row mb-2">
                                <div class="col-lg-12">
                                    <div class="form-group mb-2">
                                        <label class="form-label">
                                            Tên danh mục
                                        </label>
                                        <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" placeholder="Danh mục mới" required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label">
                                            Sự ưu tiên
                                            <i class="tio-info-outined" data-toggle="tooltip" data-placement="top" title="" data-original-title="The lowest number will get the highest priority"></i>

                                        </label>
                                        <input type="text" name="stt" value="<?= $row['stt'] ?>" class="form-control" placeholder="Vị trí hiển thị" required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label">
                                            Mô tả
                                            <i class="tio-info-outined" data-toggle="tooltip" data-placement="top" title="" data-original-title="The lowest number will get the highest priority"></i>

                                        </label>
                                        <textarea type="text" name="content" class="form-control"><?= base64_decode($row['content']) ?></textarea>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label" for="symbol_right">Trạng thái</label>
                                        <select class="form-control" name="status" required>
                                            <option <?= $row["status"] == 1 ? "selected" : ""; ?> value="1">ON</option>
                                            <option <?= $row["status"] == 0 ? "selected" : ""; ?> value="0">OFF</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a type="button" class="btn btn-danger" href="/cpanel/category/view">Quay Lại</a>
                                <button type="submit" name="UpdateCategory" class="btn btn-success">
                                    Lưu Ngay
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>