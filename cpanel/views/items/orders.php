<?php
$title = "Đơn cày thuê";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');

$sotin1trang = 10;
if (isset($_GET['page']) && $data_user['level'] == 'admin') {
    $page = Anti_xss(intval($_GET['page']));
} else {
    $page = 1;
}

$from = ($page - 1) * $sotin1trang;
$where = ' `id` > 0 ';
$order_by = 'ORDER BY id DESC';
$username = '';
$group = '';
$limit = '';
$userid = '';
$trans_id = '';
$service = '';
$status = '';
if (!empty($_GET['user_id'])) {
    $userid = Anti_xss($_GET['user_id']);
    $where .= ' AND `user_id` = ' . $userid . ' ';
}
if (!empty($_GET['username'])) {
    $username = Anti_xss($_GET['username']);
    $dataUser = $db->get_row("SELECT * FROM `users` WHERE `username` = '$username'");
    $where .= ' AND `user_id` LIKE "' . $dataUser['id'] . '" ';
}

if (!empty($_GET['group'])) {
    $group = Anti_xss($_GET['group']);
    $where .= ' AND `name_sub` LIKE "%' . $group . '%" ';
}

if (!empty($_GET['limit'])) {
    $limit = Anti_xss($_GET['limit']);
    $sotin1trang = $limit;
}
if (!empty($_GET['trans_id'])) {
    $trans_id = Anti_xss($_GET['trans_id']);
    $where .= ' AND `trans_id` LIKE "%' . $trans_id . '%" ';
}
if (!empty($_GET['service'])) {
    $service = Anti_xss($_GET['service']);
    $where .= ' AND `name_package` LIKE "%' . $service . '%" ';
}
if (!empty($_GET['display'])) {
    $status = Anti_xss($_GET['display']);
    $where .= ' AND `status` LIKE "%' . $status . '%" ';
}
$createdate = '';
if (!empty($_GET['createdate'])) {
    $createdate = Anti_xss($_GET['createdate']);
    $create_date_1 = $createdate;
    $create_date_1 = explode(' to ', $create_date_1);
    if ($create_date_1[0] != $create_date_1[1]) {
        $create_date_1 = [$create_date_1[0] . ' 00:00:00', $create_date_1[1] . ' 23:59:59'];
        $where .= " AND `created_at` >= '" . $create_date_1[0] . "' AND `created_at` <= '" . $create_date_1[1] . "' ";
    }
}

$listLogs = $db->get_list("SELECT * FROM `order_items` WHERE $where $order_by LIMIT $from,$sotin1trang ");
?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <h4 class="page-title fw-semibold fs-18 mb-0">Thống kê mua vật phẩm</h4>
            <div class="ms-md-1 ms-0">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Mua vật phẩm</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Thống kê mua vật phẩm</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row">
            <div class="col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM order_items WHERE `status` = 'canceled'")['total'] ?? 0) ?>
                            </p>
                            <p class="text-muted mb-0">
                                Đơn đã hủy
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-area text-danger"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM order_items WHERE `status` = 'pending'")['total'] ?? 0) ?>
                            </p>
                            <p class="text-muted mb-0">
                                Đơn chờ xử lý
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-area text-warning"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM order_items WHERE `status` = 'completed'")['total'] ?? 0) ?>
                            </p>
                            <p class="text-muted mb-0">
                                Đơn hoàn thành
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-area text-success"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= format_cash($db->get_row("SELECT SUM(payment) AS total_amount FROM order_items WHERE `status` = 'completed'")['total_amount'] ?? 0) ?>đ
                            </p>
                            <p class="text-muted mb-0">
                                Đã thanh toán
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-area text-primary"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <div class="block-title">
                    ĐƠN HÀNG MUA VẬT PHẨM
                </div>
            </div>
            <div class="block-content">
                <form action="" class="align-items-center mb-3" name="formSearch" method="GET">
                    <div class="row row-cols-lg-auto g-3 mb-3">
                        <div class="col-lg col-md-4 col-6">
                            <input class="form-control form-control-sm" value="<?= $userid ?>" name="user_id" placeholder="ID User">
                        </div>
                        <div class="col-lg col-md-4 col-6">
                            <input class="form-control form-control-sm" value="<?= $username ?>" name="username" placeholder="Username">
                        </div>
                        <div class="col-lg col-md-4 col-6">
                            <input class="form-control form-control-sm" value="<?= $trans_id ?>" name="trans_id" placeholder="Mã giao dịch">
                        </div>
                        <div class="col-lg col-md-4 col-6">
                            <input class="form-control form-control-sm" value="<?= $service ?>" name="service" placeholder="Dịch vụ">
                        </div>
                      
                        <div class="col-lg col-md-4 col-6">
                            <select name="display" class="form-control form-control-sm">
                                <option value="">Trạng thái</option>
                                <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
                                <option value="processing" <?= $status == 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
                                <option value="completed" <?= $status == 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                                <option value="cancelled" <?= $status == 'cancelled' ? 'selected' : '' ?>>Đã hủy / Hoàn</option>
                            </select>
                        </div>
                        <div class="col-lg col-md-4 col-6">
                            <input type="text" name="createdate" class="form-control form-control-sm js-flatpickr" id="example-flatpickr-range" value="<?= $createdate ?>" placeholder="Chọn thời gian" data-mode="range">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-hero btn-sm btn-primary"><i class="fa fa-search"></i>
                                Lọc </button>
                            <a class="btn btn-hero btn-sm btn-danger" href="/cpanel/items/orders"><i class="fa fa-trash"></i>
                                Bỏ lọc </a>
                        </div>
                    </div>
                    <div class="top-filter">
                        <div class="filter-show">
                            <label class="filter-label">Show :</label>
                            <select name="limit" onchange="this.form.submit()" class="form-select filter-select">
                                <option value="5">5</option>
                                <option selected value="10">10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="500">500</option>
                                <option value="1000">1.000</option>
                                <option value="5000">5.000</option>
                                <option value="10000">10.000</option>
                            </select>
                        </div>
                        <div class="filter-short">
                            <label class="filter-label">Short by Date:</label>
                            <select name="shortByDate" onchange="this.form.submit()" class="form-select filter-select">
                                <option value="">Tất cả</option>
                                <option value="1">Hôm nay </option>
                                <option value="2">Tuần này </option>
                                <option value="3">
                                    Tháng này </option>
                            </select>
                        </div>
                    </div>
                </form>
                <div class="table-responsive table-wrapper mb-3">
                    <table class="table text-nowrap table-striped table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Thao tác</th>
                                <th>Mã giao dịch</th>
                                <th>Khách hàng</th>
                                <th>Vật phẩm</th>
                                <th>Nhóm</th>
                                <th>Thanh toán</th>
                                <th>Trạng thái</th>
                                <th>Ghi chú</th>
                                <th>Thời Gian</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listLogs as $row) : ?>
                                <tr>
                                    <td><button class="btn btn-info" onclick="modalViewOrder(<?= $row['id']; ?>)"><i class="fa fa-eye"></i></button>
                                    </td>
                                    <td><?= $row['code']; ?></td>
                                    <td><?= getRowRealTime('users', $row['user_id'], 'username'); ?></td>
                                    <td><?= $row['value']; ?> <?= $row['unit']; ?></td>
                                    <td><?= $row['name_package']; ?></td>
                                    <td><b style="color:red"><?= format_cash($row['payment']); ?></b></td>
                                    <td><?= display_service_admin($row['status']); ?></td>
                                    <td><textarea class="form-control"><?= $row['order_note']; ?></textarea></td>
                                    <td><?= $row['created_at']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-12 mb-3">
                        <div class="pagination-style-1">
                            <div class="d-flex justify-content-center">
                                <?php
                                $total = $db->num_rows("SELECT * FROM `order_items` WHERE $where");
                                if ($total > $sotin1trang) {
                                    echo '<center>' . pagination("/cpanel/items/orders?user_id=$userid&service=$service&status=$status&createdate=$createdate&limit=$limit&shortByDate=&", $from, $total, $sotin1trang) . '</center>';
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="ModalDialogViewOrder" tabindex="-1" aria-labelledby="modal-block-popout" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="staticBackdropLabel2">ĐƠN HÀNG MUA VẬT PHẨM [<b id="idOrder">0</b>]
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modalView"></div>
            </div>
        </div>
    </div>
</div>
<script>
    function modalViewOrder(id) {
        $.ajax({
            url: "/model/admin/modal/order/items",
            method: "POST",
            data: {
                csrf_token: csrf_token,
                id: id
            },
            success: function(data) {
                $("#idOrder").html(id);
                $("#modalView").html(data);
                $('#ModalDialogViewOrder').modal('show');
            }
        });
    }

    function updateOrder(id) {
        $('#change').html('Đang xử lý...').prop('disabled',
            true);
        $.ajax({
            url: "/model/admin/update",
            method: "POST",
            dataType: "JSON",
            data: {
                id: id,
                action: "updateOrderItem",
                admin_note: $("#admin_note").val(),
                status: $("#status").val()
            },
            success: function(response) {
                if (response.status == 'success') {
                    showMessage(response.msg, response.status);
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                } else {
                    showMessage(response.msg, response.status);
                }
                $('#change').html(
                        'Cập nhật')
                    .prop('disabled', false);
            }
        });
    }
</script>
<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>