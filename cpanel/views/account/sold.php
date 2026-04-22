<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/sidebar.php');
$sotin1trang = 10;
if (isset($_GET['page']) && $data_user['level'] == 'admin') {
    $page = Anti_xss(intval($_GET['page']));
} else {
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;
$where = ' `id` > 0 ';
$idacc = '';
$create_date = '';
$username = '';
$username_post = '';
$type_category = '';
if (!empty($_GET['idacc'])) {
    $idacc = Anti_xss($_GET['idacc']);
    $where .= ' AND `id_acc` LIKE "%' . $idacc . '%" ';
}
if (!empty($_GET['username'])) {
    $username = Anti_xss($_GET['username']);
    $where .= ' AND `username` LIKE "%' . $username . '%" ';
}
if (!empty($_GET['username_post'])) {
    $username_post = Anti_xss($_GET['username_post']);
    $where .= ' AND `username_post` LIKE "%' . $username_post . '%" ';
}
if (!empty($_GET['type_category'])) {
    $type_category = Anti_xss($_GET['type_category']);
    $where .= ' AND `type_category` LIKE "%' . $type_category . '%" ';
}
if (!empty($_GET['create_date'])) {
    $create_date = Anti_xss($_GET['create_date']);
    $create_date_1 = $create_date;
    $create_date_1 = explode(' to ', $create_date_1);
    if ($create_date_1[0] != $create_date_1[1]) {
        $start_timestamp = strtotime($create_date_1[0] . ' 00:00:00');
        $end_timestamp = strtotime($create_date_1[1] . ' 23:59:59');

        $where .= " AND `created_at` >= '" . $start_timestamp . "' AND `created_at` <= '" . $end_timestamp . "' ";
    }
}



$listOrder = $db->get_list(" SELECT * FROM `history_buy` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ");
$dataSumary = $db->get_list("SELECT * FROM `history_buy` WHERE $where");
$totalTransactions = 0;
$totalAmount = 0;
$totalAmountReal = 0;
foreach ($dataSumary as $transaction) {
    $totalAmount += $transaction['cash'];
    $totalAmountReal += $transaction['cost'];
    $totalTransactions++;
}
?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <h4 class="page-title fw-semibold fs-18 mb-0"><i class="fa fa-shopping-cart"></i> Tài khoản đã bán</h4>
        </div>

        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <div class="block-title">
                    DANH SÁCH TÀI KHOẢN ĐÃ BÁN
                </div>
            </div>
            <div class="block-content">
                <div class="row mb-2">
                    <div class="col-sm-12 mb-3">
                        <form action="" name="formSearch" method="GET">
                            <div class="row">
                                <div class="mb-3 col-12 col-sm-6 col-lg-3">

                                    <input type="text" class="form-control" value="<?= $idacc; ?>" name="idacc" placeholder="Mã số acc">
                                </div>
                                <div class="mb-3 col-12 col-sm-6 col-lg-3">

                                    <input type="text" class="form-control" value="<?= $username; ?>" name="username" placeholder="Tên người mua">
                                </div>
                                <div class="mb-3 col-12 col-sm-6 col-lg-3">

                                    <input type="text" class="form-control" value="<?= $username_post; ?>" name="username_post" placeholder="Tên người bán">
                                </div>

                                <div class="form-group col-12 col-sm-6 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="text" name="create_date" class="form-control js-flatpickr" id="example-flatpickr-range" value="<?= $create_date ?>" placeholder="Chọn thời gian" data-mode="range">

                                    </div>
                                </div>
                                <div class="mb-3 col-12 col-sm-6 col-lg-3">

                                    <select id="status" class="form-control datatable-input select2bs4" name="type_category">
                                        <option value="" selected>-- Tất cả danh mục --
                                        </option>
                                        <?php foreach ($db->get_list("SELECT * FROM `subcategory` WHERE `status`= '1'") as $groups) :
                                            $groups_detail = json_decode($groups['detail'], true);
                                        ?>
                                            <option value="<?= $groups['type_category'] ?>" <?= $type_category == $groups['type_category'] ? 'selected' : '' ?>><?= $groups_detail['name_product'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-4 mb-2">
                                    <button type="submit" name="submit" value="filter" class="btn btn-info"><i class="fa fa-search"></i>
                                        Tìm kiếm
                                    </button>
                                    <a class="btn btn-danger" href="/cpanel/account/sold"><i class="fa fa-trash"></i>
                                        Reset
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-lg-12 m--margin-bottom-10-tablet-and-mobile" style="font-size: 14px ">
                        Tổng số nick đã bán: <b id="total_record"><?= format_cash($totalTransactions) ?></b> -
                        Doanh thu (Giá gốc): <b id="total_price"><?= format_cash($totalAmount) ?></b> - Doanh
                        thu của CTV (Được hưởng): <b id="total_price"><?= format_cash($totalAmountReal) ?></b>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="datatable1" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="5px;"><input type="checkbox" class="form-check-input" name="check_all" id="check_all"
                                        value="option1"></th>
                                <th>ID</th>
                                <th>ID Tài Khoản</th>
                                <th>Loại Tài Khoản</th>
                                <th>Tài khoản</th>
                                <th>Người Mua</th>
                                <th>Người Bán</th>
                                <th>Giá</th>
                                <th>Thực nhận</th>
                                <th>Thời Gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            foreach ($listOrder as $row) {
                                $detail = json_decode($row['detail'], true);
                                $arr_detail = $detail['data'];
                            ?>
                                <tr>
                                    <td><input type="checkbox" data-id="<?= $row['id']; ?>" name="checkbox"
                                            class="form-check-input" value="<?= $row['id']; ?>" /></td>
                                    <td><?= $row['id']; ?></td>
                                    <td>#<?= $row['id_acc']; ?></td>

                                    <td><?= $detail['name_product'] ?></td>
                                    <td>
                                        <ul>
                                            <?php foreach ($arr_detail as $item) : ?>
                                                <li class="font-bold text-black"><?= $item['label'] ?> : <?= decodecryptData($item['value']) ?> </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td><b style="color:green"><?= $row['username']; ?></b></td>
                                    <td><b style="color:blue"><?= $row['username_post']; ?></b></td>

                                    <td><b style="color:red"><?= format_cash($row['cash']); ?></b></td>
                                    <td><b style="color:blueviolet"><?= format_cash($row['cost']); ?></b></td>
                                    <td><?= date('H:i d-m-Y', $row['created_at']); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-5 mb-2">
                        <button class="btn btn-danger btn-sm" type="button" onclick="deleteConfirm()"
                            name="btn_delete"><i class="fas fa-trash mr-1"></i>Delete</button>
                    </div>
                    <div class="col-sm-12 col-md-7 mb-2">
                        <?php
                        $total = $db->num_rows(" SELECT * FROM `history_buy` WHERE $where ORDER BY id DESC ");
                        if ($total > $sotin1trang) {
                            echo '<center>' . pagination(("/cpanel/account/sold?idacc=$idacc&username=$username&username_post=$username_post&type_category=$type_category&create_date=$create_date&"), $from, $total, $sotin1trang) . '</center>';
                        } ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    function postRemove(id) {
        $.ajax({
            url: "/model/admin/account",
            type: 'POST',
            dataType: "JSON",
            data: {
                action: 'deleteSold',
                id: id
            },
            success: function(response) {
                if (response.status == 'success') {
                    Toast.fire({
                        icon: "success",
                        title: "Đã xóa thành công item " + id
                    });
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Đã xảy ra lỗi khi xoá item " + id
                    });
                }
            }
        });
    }

    function deleteConfirm() {
        var checkbox = document.getElementsByName('form-check-input');
        var hasChecked = false;

        // Kiểm tra xem có checkbox nào được chọn không
        for (var i = 0; i < checkbox.length; i++) {
            if (checkbox[i].checked === true) {
                hasChecked = true;
                break;
            }
        }

        if (!hasChecked) {
            Swal.fire('Thất Bại', "Vui lòng chọn ít nhất một bản ghi để xóa!", 'error');
            return; // Dừng lại nếu không có bản ghi nào được chọn
        }

        // Xác nhận trước khi xóa
        var result = confirm("Bạn có thực sự muốn xóa các bản ghi đã chọn?");
        if (result) {
            for (var i = 0; i < checkbox.length; i++) {
                if (checkbox[i].checked === true) {
                    postRemove(checkbox[i].value);
                }
            }
            setTimeout(function() {
                location.reload();
            }, 2000);
        }
    }

    $(document).ready(function() {
        $('#check_all').on('click', function() {
            if (this.checked) {
                $('.form-check-input').each(function() {
                    this.checked = true;
                });
            } else {
                $('.form-check-input').each(function() {
                    this.checked = false;
                });
            }
        });
        $('.form-check-input').on('click', function() {
            if ($('.form-check-input:checked').length == $('.form-check-input').length) {
                $('#check_all').prop('checked', true);
            } else {
                $('#check_all').prop('checked', false);
            }
        });
    });
</script>
<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>