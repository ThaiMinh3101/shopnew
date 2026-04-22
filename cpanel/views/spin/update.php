<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
if (isset($_GET["id"]) && $data_user['level'] == 'admin') {
    $id = Anti_xss($_GET["id"]);
    if (!($spinQuest = $db->get_row("SELECT * FROM `spin_quests` WHERE `id` = '" . $id . "' "))) {
        new Redirect('/cpanel/spin');
    }
    $prizes = json_decode($spinQuest['prizes'], true);
} else {
    new Redirect('/cpanel/spin');
}
if (isset($_POST['UpdateSpin']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    $cover = null;
    $image = null;
    if (check_img('cover') == true) {
        unlink('../../..' . $spinQuest["cover"]);
        $rand = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 4);
        $uploads_dir = '/upload/spin/spin' . $rand . '.png';
        $tmp_name = $_FILES['cover']['tmp_name'];
        $addlogo = move_uploaded_file($tmp_name, realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . $uploads_dir);
        if ($addlogo) {
            $db->update("spin_quests", ["cover" => $uploads_dir], " `id` = '" . $spinQuest["id"] . "' ");
        }
    }
    if (check_img('image') == true) {
        unlink('../../..' . $spinQuest["image"]);
        $rands = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 4);
        $uploads_dirs = '/upload/spin/spin' . $rands . '.png';
        $tmp_names = $_FILES['image']['tmp_name'];
        $addlogos = move_uploaded_file($tmp_names, realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . $uploads_dirs);
        if ($addlogos) {
            $db->update("spin_quests", ["image" => $uploads_dirs], " `id` = '" . $spinQuest["id"] . "' ");
        }
    }
    if (check_img('play') == true) {
        unlink('../../..' . $spinQuest["play"]);
        $randss = random('0123456789QWERTYUIOPASDGHJKLZXCVBNM', 4);
        $uploads_dirss = '/upload/spin/spin' . $randss . '.png';
        $tmp_namess = $_FILES['play']['tmp_name'];
        $addlogoss = move_uploaded_file($tmp_namess, realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . $uploads_dirss);
        if ($addlogoss) {
            $db->update("spin_quests", ["play" => $uploads_dirss], " `id` = '" . $spinQuest["id"] . "' ");
        }
    }
    $isInsert = $db->update("spin_quests", ["name" => Anti_xss($_POST["name"]), "price" => Anti_xss($_POST["price"]), "descr" => $_POST["descr"]], " `id` = '" . $spinQuest["id"] . "' ");
    if ($isInsert) {
        insetLog($data_user['id'], "Chỉnh sửa vòng quay (" . Anti_xss($_POST["name"]) . " ID " . $spinQuest["id"] . ").");
        die('<script type="text/javascript">if(!alert("Lưu thành công !")){window.history.back().location.reload();}</script>');
    } else {
        die('<script type="text/javascript">if(!alert("Lưu thất bại !")){window.history.back().location.reload();}</script>');
    }
}
if (isset($_POST['UpdatePrice']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    if (!isset($_POST['prizes']) || !is_array($_POST['prizes'])) {
        exit('<script type="text/javascript">if(!alert("Giá trị không hợp lệ")){window.history.back().location.reload();}</script>');
    }

    $prizes = $_POST['prizes'];

    // Construct the prizes array
    $formattedPrizes = [];
    foreach ($prizes as $prize) {
        $formattedPrizes[] = [
            'percent' => $prize['percent'],
            'value' => $prize['value'],
            'min' => $prize['min'] ?? NULL,
            'max' => $prize['max'] ?? NULL,
            'random' => $prize['random'] ?? NULL
        ];
    }
    $prizesJson = json_encode($formattedPrizes);

    $isUpdate = $db->update("spin_quests", ["prizes" => $prizesJson, "updated_at" => gettime()], " `id` = '" . $spinQuest["id"] . "' ");
    if ($isUpdate) {
        insetLog($data_user['id'], "Cập nhật giải thưởng vòng quay (" . $spinQuest['name'] . ")");
        die('<script type="text/javascript">if(!alert("Cập nhật thành công !")){window.history.back().location.reload();}</script>');
    } else {
        die('<script type="text/javascript">if(!alert("Cập nhật thất bại !")){window.history.back().location.reload();}</script>');
    }
}
?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
            <div>
                <h1 class="h3 mb-1">
                    Cập nhật vòng quay [<?= $spinQuest['name'] ?>]
                </h1>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-body text-start">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="cover" class="form-label">Ảnh Bìa</label>
                                <input class="form-control" type="file" id="cover" name="cover">
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Ảnh Vòng Quay</label>
                                <input class="form-control" type="file" id="image" name="image">
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Nút Quay</label>
                                <input class="form-control" type="file" id="play" name="play">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Tên Vòng Quay</label>
                                    <input class="form-control" type="text" id="name" name="name" value="<?= $spinQuest['name'] ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="price" class="form-label">Giá Mỗi Lượt</label>
                                    <input class="form-control" type="text" id="price" name="price" value="<?= $spinQuest['price'] ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="descr" class="form-label">Hướng Dẫn Chơi</label>
                                <textarea class="form-control ckeditor" id="descr" name="descr" rows="3"><?= $spinQuest['descr'] ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Trạng thái</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="1" <?= $spinQuest['status'] == 1 ? 'selected' : '' ?>>Hoạt động</option>
                                    <option value="0" <?= $spinQuest['status'] == 0 ? 'selected' : '' ?>>Không hoạt động</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary w-100" type="submit" name="UpdateSpin">Cập Nhật</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-start">
                        <form action="" method="POST">
                            <div class="row">
                                <?php for ($i = 0; $i < 8; $i++) : ?>
                                    <div class="col-md-3 mb-3">
                                      
                                        <a class="block block-link-pop block-rounded block-themed block-fx-shadow" href="javascript:void(0)">
                                            <div class="block-header">
                                                <h3 class="block-title">
                                                    <i class="fa fa-gift me-1"></i>Phần Thưởng #<?= $i ?>
                                                 
                                                </h3>
                                            </div>
                                           
                                            <div class="block-content">
                                                <div class="py-2">
                                                    <div class="mb-3">
                                                        <label for="percent" class="form-label">Tỉ Lệ</label>
                                                        <input class="form-control" type="text" id="percent" name="prizes[<?= $i ?>][percent]" value="<?= $prizes[$i]['percent'] ?? 10 ?>" placeholder="10" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="value" class="form-label">Giá Trị</label>
                                                        <input class="form-control" type="text" id="value" name="prizes[<?= $i ?>][value]" value="<?= $prizes[$i]['value'] ?? 0 ?>" placeholder="0" required>
                                                    </div>
                                                </div>
                                            </div>

                                        </a>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary w-100" type="submit" name="UpdatePrice">Cập Nhật</button>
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