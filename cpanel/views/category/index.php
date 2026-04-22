<?php
$title = "Dashboard";
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/header.php');

if (isset($_POST['AddCategory']) && $data_user['level'] == 'admin') {
    if ($db->site("status_demo") != 0) {
        exit('<script type="text/javascript">if(!alert("Đây là trang web demo bạn không thể thực hiện chức năng này !")){window.history.back().location.reload();}</script>');
    }
    if ($db->get_row("SELECT * FROM `categories` WHERE `name` = '" . Anti_xss($_POST["name"]) . "' ")) {
        exit('<script type="text/javascript">if(!alert("Chuyên mục này đã tồn tại trong hệ thống")){window.history.back().location.reload();}</script>');
    }
    $isInsert = $db->insert("categories", [
        'stt'          => Anti_xss($_POST['stt']),
        'name'          => Anti_xss($_POST['name']),
        'slug'          => create_slug(Anti_xss($_POST['name'])),
        "content" => isset($_POST["content"]) ? base64_encode($_POST["content"]) : NULL
    ]);
    if ($isInsert) {
        insetLog($data_user['id'], "Thêm chuyên mục (" . Anti_xss($_POST['name']) . ") vào hệ thống.");
        die('<script type="text/javascript">if(!alert("Thêm thành công !")){window.history.back().location.reload();}</script>');
    } else {
        die('<script type="text/javascript">if(!alert("Thêm thất bại !")){window.history.back().location.reload();}</script>');
    }
}
if (isset($_GET["limit"])) {
    $limit = (int) Anti_xss($_GET["limit"]);
} else {
    $limit = 10;
}

if (isset($_GET["page"])) {
    $page = Anti_xss((int) $_GET["page"]);
} else {
    $page = 1;
}

$from = ($page - 1) * $limit;
$where = " `id` > 0 ";
$name = "";

if (!empty($_GET["name"])) {
    $name = Anti_xss($_GET["name"]);
    $where .= " AND `name` LIKE \"%" . $name . "%\" ";
}

$listDatatable = $db->get_list(" SELECT * FROM `categories` WHERE " . $where . " ORDER BY `stt` ASC LIMIT " . $from . "," . $limit . " ");
$totalDatatable = $db->num_rows(" SELECT * FROM `categories` WHERE " . $where . " ORDER BY id DESC ");
$urlDatatable = pagination("/cpanel/category/view?name=" . $name . "&", $from, $totalDatatable, $limit);
?>
<main id="main-container">
    <div class="content">
        <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
            <div>
                <h1 class="h3 mb-1">
                    Danh mục
                </h1>
            </div>
            <div class="mt-4 mt-md-0">
                <a class="btn btn-sm btn-success" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modal-block-popout">
                    <i class="fa fa-plus"></i> Thêm danh mục
                </a>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Danh mục (<?= $totalDatatable ?>)</h3>
            </div>
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 100px;">ID</th>
                                <th class="d-sm-table-cell text-center">Tên</th>
                                <th class="d-md-table-cell">Sự Ưu Tiên</th>
                                <th class="text-center">Trạng Thái</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listDatatable as $category) : ?>
                                <tr onchange="updateForm('<?= $category['id']; ?>')">
                                    <td class="text-center fs-sm">
                                        <a class="fw-semibold" href="be_pages_ecom_product_edit.html">
                                            <?= $category['id'] ?></a>
                                    </td>
                                    <td class="d-sm-table-cell text-center fs-sm"><?= $category['name'] ?></td>
                                    <td class="text-center" width="8%"><input id="stt<?= $category["id"]; ?>" class="form-control" type="number" value="<?= $category["stt"]; ?>"></td>
                                    <td class="text-center">
                                        <form action="" method="post">
                                            <div class="form-check form-switch form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="status<?= $category["id"]; ?>" value="1" <?= $category["status"] == 1 ? "checked=\"\"" : ""; ?>>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="text-center fs-sm">
                                        <a class="btn btn-sm btn-alt-secondary" href="/cpanel/category/update/<?= $category['id'] ?>">
                                            <i class="fa fa-fw fa-edit"></i>
                                        </a>
                                        <a class="btn btn-sm btn-alt-secondary" href="javascript:void(0)" onclick="confirmAction(<?= $category['id'] ?>)">
                                            <i class="fa fa-fw fa-times text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-md-5">
                        <p class="dataTables_info">Showing <?php echo $limit; ?> of <?php echo format_cash($totalDatatable); ?> Results</p>
                    </div>
                    <div class="col-sm-12 col-md-7 mb-3">
                        <?php echo $limit < $totalDatatable ? $urlDatatable : ""; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<div class="modal fade" id="modal-block-popout" tabindex="-1" role="dialog" aria-labelledby="modal-block-popout" aria-hidden="true">
    <div class="modal-dialog modal-dialog-popout" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Danh mục mới</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="block-content">
                        <div class="mb-4">
                            <label class="form-label" for="example-text-input">Tên danh mục</label>
                            <input type="text" class="form-control" name="name" placeholder="Tên danh mục" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="example-text-input">Sự ưu tiên</label>
                            <input type="number" class="form-control" name="stt" placeholder="Vị trí hiển thị" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="example-text-input">Mô tả</label>
                            <textarea class="form-control" name="content" placeholder="Mô tả" required></textarea>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button class="btn btn-sm btn-success" type="submit" name="AddCategory">Thêm Ngay</button>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function updateForm(id) {
        $.ajax({
            url: "/model/admin/update",
            method: "POST",
            dataType: "JSON",
            data: {
                action: 'updateTableCategory',
                id: id,
                stt: $('#stt' + id).val(),
                status: $('#status' + id + ':checked').val()
            },
            success: function(result) {
                if (result.status == 'success') {
                    showMessage(result.msg, result.status);
                } else {
                    showMessage(result.msg, result.status);
                }
            },
            error: function() {
                alert(html(result));
                location.reload();
            }
        });
    }

    const confirmAction = (id) => {
        Swal.fire({
            title: 'Xác Nhận!',
            text: "Bạn đồng ý thực hiện xóa danh mục " + id,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: '/model/admin/delete',
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        action: 'removeCategory',
                        id: id
                    },
                    success: function(result) {
                        if (result.status == 'success') {
                            Swal.fire('Thành công',
                                `${result.msg}`,
                                'success').then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Thất Bại', result.msg, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Thất Bại', xhr.responseText, 'error');
                    }
                });
            }
        });
    }
</script>
<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>