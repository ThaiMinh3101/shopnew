<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/ctv/views/header.php');;
if (isset($_GET["id"]) && $data_user['ctv'] == 1 && $data_user['ctv_account'] == 1) {
    $id = Anti_xss($_GET["id"]);
    if (!($query = $db->get_row("SELECT * FROM `accounts` WHERE `id` = '" . $id . "' AND `username_post` = '{$data_user['username']}'"))) {
        new Redirect('/');  
    }
    $query_product = $db->get_row("SELECT * FROM `subcategory` WHERE `type_category` = '{$query['type_category']}'");
    $detail_product = json_decode($query_product['detail'], true);
    $detail = json_decode($query['detail'], true);
    $arr_data = $detail['data'];
} else {
    new Redirect('/');
}

?>
<main id="main-container">
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Chỉnh sửa tài khoản [<?= $id ?>]</h3>
            </div>

            <div class="block-content">
                <form class="form-data" id="form-update">
                    <input hidden name="id" value="<?= $id ?>">
                    <input hidden name="type_category" value="<?= $query['type_category'] ?>">
                    <input hidden name="action" value="update">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label class="form-label">Loại tài khoản</label>
                                <select class="form-control select2bs4" name="type" disabled>
                                    <option value="ACCOUNT" <?= $query['type'] == 'ACCOUNT' ? 'selected="selected"' : '' ?>>
                                        Tài khoản</option>
                                    <option value="RANDOM" <?= $query['type'] == 'RANDOM' ? 'selected="selected"' : '' ?>>Vận
                                        may</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label class="form-label">Loại trò chơi</label>
                                <select class="form-control select2bs4" name="type_category" disabled>
                                    <?php
                                    foreach ($db->get_list("SELECT DISTINCT `type_category`,`detail` FROM `subcategory` WHERE `type` IN ('ACCOUNT','RANDOM')") as $info) {
                                        $detail = json_decode($info['detail'], true);
                                    ?>
                                        <option value="<?= $info['type_category'] ?>" <?= $info['type_category'] == $query['type_category'] ? 'selected="selected"' : '' ?>>
                                            <?= $detail['name_product'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Giá tiền</label>
                                <input class="form-control" name="cash" type="number" placeholder="Giá tiền" value="<?= $query['money'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Khuyến mại %</label>
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" placeholder="Khuyến mại" name="sale" value="<?= $query['sale'] ?>">

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control select2bs4" name="status">
                                    <option value="on" <?= $query['status'] == 'on' ? 'selected="selected"' : '' ?>>Chưa
                                        bán</option>
                                    <option value="off" <?= $query['status'] == 'off' ? 'selected="selected"' : '' ?>>Đã
                                        bán</option>
                                </select>
                            </div>
                        </div>
                        <?php for ($i = 0; $i < count($arr_data); $i++) { ?>

                            <div class="col-md-4 mb-2">
                                <div class="form-group">
                                    <label class="form-label"><?= $arr_data[$i]['label'] ?></label>
                                    <?php if ($arr_data[$i]['type'] == 'input' || $arr_data[$i]['type'] == 'number' || $arr_data[$i]['type'] == 'password') { ?>
                                        <input class="form-control" name="<?= $arr_data[$i]['name'] ?>" placeholder="<?= $arr_data[$i]['label'] ?>" type="text" value="<?= decodecryptData($arr_data[$i]['value']) ?>">
                                    <?php } elseif ($arr_data[$i]['type'] == 'select') { ?>
                                        <select class="form-control select2bs4" name="<?= $arr_data[$i]['name'] ?>">
                                            <?php
                                            $explode = explode('|', $detail_product['data'][$i]['value']);
                                            for ($a = 0; $a < count($explode); $a++) {
                                            ?>
                                                <option value="<?= $explode[$a] ?>" <?= decodecryptData($arr_data[$i]['value']) == $explode[$a] ? 'selected="selected"' : '' ?>>
                                                    <?= $explode[$a] ?></option>
                                            <?php } ?>
                                        </select>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($query['type'] == 'ACCOUNT') : ?>
                            <div class="col-md-12 mb-2">
                                <div class="form-group">
                                    <label class="form-label">Nội dung bằng hình ảnh</label>
                                    <center>
                                        <span class="btn-file">
                                            <input name="image[]" type="file" class="form-control" multiple>
                                        </span>
                                        <br>
                                    </center>
                                    <?php
                                    $arr_image = json_decode($query['image'], true);
                                    for ($i = 0; $i < count($arr_image); $i++) {
                                    ?>
                                        <img class="w-15 active lazyLoad" src="<?= DOMAIN . '/' . ($arr_image[$i]) ?>" height="80px" width="128px">
                                    <?php } ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" id="EditAccount" class="btn btn-success btn-block btn-lg shadow-lg mt-3" onclick="Update()">Xác nhận</button>
                </form>
            </div>
        </div>
    </div>
</main>
<script>
    function Update() {
        $('#EditAccount').html('<i class="fas fa-spinner fa-pulse"></i> Đang xử lý...').prop('disabled',
            true);
        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }
        $.ajax({
            url: '/model/ctv/account',
            type: 'POST',
            dataType: 'JSON',
            data: new FormData($('form#form-update')[0]),
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                showMessage(data.msg, data.status);
                $('#EditAccount').html(
                        'Xác nhận')
                    .prop('disabled', false);
            }
        });
    }
</script>

<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/ctv/views/footer.php');

?>