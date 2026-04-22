<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
if (isset($_GET["id"]) && $data_user['level'] == 'admin') {
    $id = Anti_xss($_GET["id"]);
    if (!($row = $db->get_row("SELECT * FROM `subboostings` WHERE `id` = '" . $id . "' "))) {
        new Redirect('/cpanel/subboosting/view');
    }
    $detail = json_decode($row['detail'], true);
} else {
    new Redirect('/cpanel/subboosting/view');
}
?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
            <div>
                <h1 class="h3 mb-1">
                    Cập nhật danh mục <?= $detail['name_product']; ?>
                </h1>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <form id="form-data" enctype="multipart/form-data" class="mb-2">
                    <input hidden name="action" value="update">
                    <input hidden name="id" value="<?= $row['id'] ?>">
                    <div class="row mb-2">
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Sự ưu tiên</label>
                                <input class="form-control" name="stt" type="number" placeholder="Vị trí hiển thị" value="<?= $row['stt'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Tên sản phẩm</label>
                                <input class="form-control" name="name_product" type="text" placeholder="Tên sản phẩm" value="<?= $detail['name_product'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Giao dịch ảo</label>
                                <input class="form-control" name="fake" type="number" placeholder="Số lượng giao dịch ảo" value="<?= $row['fake'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Link hướng dẫn nếu có</label>
                                <input class="form-control" name="link" type="text" placeholder="Nhập link hướng dẫn" value="<?= $row['link'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Chuyên mục</label>
                                <select class="form-control select2bs4" name="category">
                                    <?php foreach ($db->get_list("SELECT * FROM `boostings` WHERE `status` = 1 ") as $category) : ?>
                                        <option <?= $row['category'] == $category['id'] ? 'selected' : '' ?> value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                       
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <div class="form-group">
                                <label class="form-label">Ảnh thumb</label>
                                <img class="w-100 active lazyLoad" id="img_1" src="<?= DOMAIN . '/' . $detail['thumb'] ?>">
                                <center>
                                    <span class="btn btn-default btn-file">
                                        <input name="thumb" type="file" class="form-control" onchange="document.getElementById('img_1').src = window.URL.createObjectURL(this.files[0])">
                                    </span>
                                </center>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label class="form-label">Thể Lệ</label>
                                <textarea name="thele" id="thele" cols="50" rows="5"><?= $detail['thele'] ?></textarea>
                                <script>
                                    CKEDITOR.replace('thele'); // tham số là biến name của textarea
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <label class="form-label">Hiển thị</label>
                        <div class="col-sm-12">
                            <select class="form-control show-tick select2bs4" name="status" required>
                                <option <?= $row['status'] == 1 ? 'selected' : ''; ?> value="1">Hiển thị
                                </option>
                                <option <?= $row['status'] == 0 ? 'selected' : ''; ?> value="0">Ẩn</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" id="LuuChuyenMuc" class="btn btn-primary btn-block" onclick="Upload()">
                        <span>LƯU NGAY</span></button>
                    <a type="button" href="/cpanel/subboosting/view" class="btn btn-danger btn-block waves-effect">
                        <span>TRỞ LẠI</span>
                    </a>
                </form>
            </div>
        </div>
    </div>
</main>
<script>
   
    function Upload() {
        $('#LuuChuyenMuc').html('<i class="fa fa-spinner"></i> Đang xử lý...').prop('disabled',
            true);
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }
        $.ajax({
            url: '/model/admin/subboosting',
            type: 'POST',
            dataType: 'JSON',
            data: new FormData($('form#form-data')[0]),
            cache: false,
            contentType: false,
            processData: false,
            success: function(respone) {
                if (respone.status == 'success') {
                    showMessage(respone.msg, respone.status);
                    setTimeout("location.href = '';", 2000);
                } else {
                    showMessage(respone.msg, respone.status);
                }
                $('#LuuChuyenMuc').html(
                        'THÊM NGAY')
                    .prop('disabled', false);
            }
        });
    }
</script>
<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>