<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/sidebar.php');
if (isset($_GET["id"]) && $data_user['level'] == 'admin') {
    $id = Anti_xss($_GET["id"]);
    if (!($row = $db->get_row("SELECT * FROM `subcategory` WHERE `id` = '" . $id . "' "))) {
        new Redirect('/cpanel/subcategory/view');
    }
    $detail = json_decode($row['detail'], true);
} else {
    new Redirect('/cpanel/subcategory/view');
}
if (isset($_POST['UpdateCategory']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    if ($db->get_row("SELECT * FROM `categories` WHERE `name` = '" . Anti_xss($_POST["name"]) . "' AND `id` != " . $row["id"] . " ")) {
        exit('<script type="text/javascript">if(!alert("Chuyên mục này đã tồn tại trong hệ thống")){window.history.back().location.reload();}</script>');
    }
    $isInsert = $db->update("categories", ["name" => Anti_xss($_POST["name"]), "stt" => Anti_xss($_POST["stt"]), "status" => Anti_xss($_POST["status"])], " `id` = '" . $row["id"] . "' ");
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
                        <div class="col-md-2 mb-2">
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
                        <div class="col-md-3 mb-2">
                            <div class="form-group">
                                <label class="form-label">Chuyên mục</label>
                                <select class="form-control select2bs4" name="category">
                                    <?php foreach ($db->get_list("SELECT * FROM `categories` WHERE `status` = 1 ") as $category) : ?>
                                        <option <?= $row['category'] == $category['id'] ? 'selected' : '' ?> value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="form-group">
                                <label class="form-label">Loại tài khoản</label>
                                <select class="form-control select2bs4" name="type" readonly>
                                    <option value="ACCOUNT" <?= $row['type'] == 'ACCOUNT' ? 'selected="selected"' : '' ?>>Tài
                                        khoản
                                    </option>
                                    <option value="RANDOM" <?= $row['type'] == 'RANDOM' ? 'selected="selected"' : '' ?>>Vận may
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="form-group">
                                <label class="form-label">Chọn nhãn dán</label>
                                <select class="form-control select2bs4" name="tag">
                                    <option value="">Không hiển thị</option>
                                    <?php foreach ($db->get_list("SELECT * FROM `tag` WHERE `id` != '0'", 0) as $info) { ?>
                                        <option value="<?= $info['images'] ?>" <?= $info['images'] == $detail['tag'] ? 'selected="selected"' : '' ?>>
                                            <?= $info['name'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Giao dịch ảo</label>
                                <input class="form-control" name="fake" type="number" placeholder="Giao dịch ảo" value="<?= $row['fake'] ?>">
                            </div>
                        </div>
                        <?php if ($row['type'] == 'RANDOM') : ?>
                            <div class="col-md-4 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Giá tiền</label>
                                    <input name="price" class="form-control" value="<?= $detail['cash'] ?>">
                                </div>
                            </div>
                        <?php endif; ?>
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
                    <?php
                    for ($i = 0; $i < count($detail['data']); $i++) {
                    ?>
                        <div class="removeclass<?= $i + 1 ?>">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <div class="form-group">
                                        <label class="form-label">Kiểu dữ liệu:</label>
                                        <select class="form-control select2bs4" name="data_type[]">
                                            <option value="input" <?= $detail['data'][$i]['type'] == 'input' ? 'selected="selected"' : '' ?>>
                                                Nhập dữ liệu số & chữ</option>
                                            <option value="select" <?= $detail['data'][$i]['type'] == 'select' ? 'selected="selected"' : '' ?>>
                                                Chọn dữ liệu</option>
                                            <option value="number" <?= $detail['data'][$i]['type'] == 'number' ? 'selected="selected"' : '' ?>>
                                                Nhập dữ liệu số</option>
                                            <option value="password" <?= $detail['data'][$i]['type'] == 'password' ? 'selected="selected"' : '' ?>>
                                                Nhập mật khẩu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="form-group">
                                        <label class="form-label">Tên hiển thị:</label>
                                        <input class="form-control" name="data_name[]" type="text" placeholder="Tên hiển thị" value="<?= $detail['data'][$i]['label'] ?>">
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="form-group">
                                        <label class="form-label">Giá trị</label>
                                        <input class="form-control" type="text" name="data_value[]" placeholder="Phân cách dữ liệu bằng ký tự |" value="<?= $detail['data'][$i]['value'] ?>">
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <div class="form-group">
                                        <label class="form-label">Dữ liệu được</label>
                                        <div class="input-group">
                                            <select class="form-control select2bs4" name="data_show[]">
                                                <option value="on" <?= $detail['data'][$i]['show'] == 'on' ? 'selected="selected"' : '' ?>>
                                                    Hiển thị cho người dùng</option>
                                                <option value="off" <?= $detail['data'][$i]['show'] == 'off' ? 'selected="selected"' : '' ?>>
                                                    Không hiển thị cho người dùng</option>
                                            </select>
                                            <div class="input-group-append">
                                                <?php if ($i == '0') { ?>
                                                    <button class="btn btn-success" type="button" onclick="add_();"><i class="fa fa-plus"></i></button>
                                                <?php } else { ?>
                                                    <button class="btn btn-danger" type="button" onclick="remove(<?= $i + 1 ?>);"><i class="fa fa-minus"></i></button>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <div id="gift"></div>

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
                    <a type="button" href="/cpanel/subcategory/view" class="btn btn-danger btn-block waves-effect">
                        <span>TRỞ LẠI</span>
                    </a>
                </form>
            </div>
        </div>
    </div>
</main>
<script>
    var room = <?= count($detail['data']) ?>;

    function add_() {
        room++;
        var objTo = document.getElementById('gift');
        var divtest = document.createElement("div");
        divtest.setAttribute("class", "removeclass" + room);
        var rdiv = 'removeclass' + room;
        divtest.innerHTML = `<div class="row">
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Kiểu dữ liệu:</label>
                                    <select class="form-control" name="data_type[]">
                                        <option value="input">Nhập dữ liệu số & chữ</option>
                                        <option value="select">Chọn dữ liệu</option>
                                        <option value="number">Nhập dữ liệu số</option>
                                        <option value="password">Nhập mật khẩu</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Tên hiển thị:</label>
                                    <input class="form-control" name="data_name[]" type="text" placeholder="Tên hiển thị">
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Giá trị</label>
                                    <input class="form-control" type="text" name="data_value[]" placeholder="Phân cách dữ liệu bằng ký tự |">
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Dữ liệu được</label>
                                    <div class="input-group">
                                        <select class="form-control" name="data_show[]">
                                            <option value="on">Hiển thị cho người dùng</option>
                                            <option value="off">Không hiển thị cho người dùng</option>
                                        </select>
                                        <div class="input-group-append">
                                            <button class="btn btn-danger" type="button" onclick="remove(${room});"><i class="fa fa-minus"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;
        objTo.appendChild(divtest);
    }

    function remove(rid) {
        room = rid - 1;
        $('.removeclass' + rid).remove();
    }

    function Upload() {
        $('#LuuChuyenMuc').html('<i class="fa fa-spinner"></i> Đang xử lý...').prop('disabled',
            true);
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }
        $.ajax({
            url: '/model/admin/subcategory',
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