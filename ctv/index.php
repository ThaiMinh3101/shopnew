<?php
$title = "Dashboard";
require_once __DIR__ . '/views/header.php';
?>
<main id="main-container">
    <div class="content">
        <h3 class="mb-1">Chào mừng cộng tác viên</h3>
        <p>Theo dõi phân tích và thống kê kinh doanh của bạn.</p>
        <?php if ($data_user['ctv_account'] == 1): ?>
            <div class="row">
                <h4>Tài khoản</h4>
                <div class="col-md-6 col-xl-3">
                    <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                        <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                            <div class="ms-3">
                                <p class="fs-3 fw-medium mb-0">
                                    <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM accounts WHERE `username_post` = '{$data_user['username']}' AND `status` = 'on'")['total'] ?? 0); ?>
                                </p>
                                <p class="text-muted mb-0">
                                    Tài khoản đang bán
                                </p>
                            </div>
                            <div>
                                <i class="fa fa-2x fa-chart-area text-success"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3">
                    <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                        <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                            <div class="me-3">
                                <p class="fs-3 fw-medium mb-0">
                                    <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM accounts WHERE `username_post` = '{$data_user['username']}' AND `status` = 'off'")['total'] ?? 0); ?>
                                </p>
                                <p class="text-muted mb-0">
                                    Tài khoản đã bán
                                </p>
                            </div>
                            <div>
                                <i class="fa fa-2x fa-chart-area text-danger"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-xl-3">
                    <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                        <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                            <div class="me-3">
                                <p class="fs-3 fw-medium mb-0">
                                    <?= format_cash($db->get_row("SELECT SUM(cash) AS total_amount FROM history_buy WHERE `username_post` = '{$data_user['username']}'")['total_amount'] ?? 0) ?>đ
                                </p>
                                <p class="text-muted mb-0">
                                    Tổng doanh thu
                                </p>
                            </div>
                            <div>
                                <i class="fa fa-2x fa-box text-warning"></i>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-xl-3">
                    <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                        <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                            <div class="me-3">
                                <p class="fs-3 fw-medium mb-0">
                                    <?= format_cash($db->get_row("SELECT SUM(cost) AS total_amount FROM history_buy WHERE `username_post` = '{$data_user['username']}'")['total_amount'] ?? 0) ?>đ
                                </p>
                                <p class="text-muted mb-0">
                                    Tổng lợi nhuận
                                </p>
                            </div>
                            <div>
                                <i class="fa fa-2x fa-box text-success"></i>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        <?php endif; ?>
        <?php if($data_user['ctv_boosting'] == 1):?>
        <div class="row">
            <h4>Cày thuê</h4>
            <div class="col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM orders WHERE `status` = 'canceled' OR `status` = 'error_refund' OR `status` = 'cancelled_refund' AND `receiver` = '{$data_user['username']}'")['total'] ?? 0) ?>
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
                                <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM orders WHERE `status` = 'pending' AND `receiver` = '{$data_user['username']}'")['total'] ?? 0) ?>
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
                                <?= format_cash($db->get_row("SELECT COUNT(id) as total FROM orders WHERE `status` = 'completed' AND `receiver` = '{$data_user['username']}'")['total'] ?? 0) ?>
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
                                <?= format_cash($db->get_row("SELECT SUM(payment) AS total_amount FROM orders WHERE `status` = 'completed' AND `receiver` = '{$data_user['username']}'")['total_amount'] ?? 0) ?>đ
                            </p>
                            <p class="text-muted mb-0">
                                Doanh thu
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-chart-area text-primary"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php endif;?>
        <div class="row">
            <div class="col-xl-7">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <div class="block-title">DOANH THU THÁNG <?= date('m') ?></div>
                    </div>
                    <div class="block-content">
                        <canvas id="chartjs-line" class="chartjs-chart"></canvas>
                        <script>
                            (function() {
                                /* line chart  */
                                Chart.defaults.borderColor = "rgba(142, 156, 173,0.1)", Chart.defaults.color =
                                    "#8c9097";
                                const labels = [
                                    <?php
                                    $month = date('m');
                                    $year = date('Y');
                                    $numOfDays = custom_cal_days_in_month($month, $year);

                                    for ($day = 1; $day <= $numOfDays; $day++) {
                                        echo "\"$day/$month/$year\",";
                                    }
                                    ?>
                                ];
                                const data = {
                                    labels: labels,
                                    datasets: [
                                        <?php if($data_user['ctv_account'] == 1):?>
                                        {
                                            label: 'Doanh thu bán acc',
                                            backgroundColor: 'rgb(132, 90, 223)',
                                            borderColor: 'rgb(132, 90, 223)',
                                            data: [
                                                <?php
                                                $data = [];
                                                for ($day = 1; $day <= $numOfDays; $day++) {
                                                    $date = "$year-$month-$day";
                                                    $row = $db->get_row("SELECT SUM(`cash`) FROM `history_buy` WHERE DATE(FROM_UNIXTIME(created_at)) = '$date' AND `username_post` = '{$data_user['username']}'");
                                                    $rowTotal = $row['SUM(`cash`)'];
                                                    $data[$day - 1] = $rowTotal;
                                                }
                                                for ($i = 0; $i < $numOfDays; $i++) {
                                                    echo "$data[$i],";
                                                }
                                                ?>
                                            ],
                                        },
                                        <?php endif;?>
                                        <?php if($data_user['ctv_boosting'] == 1):?>
                                        {
                                            label: 'Doanh thu cày thuê',
                                            backgroundColor: 'rgb(60, 179, 113)',
                                            borderColor: 'rgb(60, 179, 113)',
                                            data: [
                                                <?php
                                                $data = [];
                                                for ($day = 1; $day <= $numOfDays; $day++) {
                                                    $date = "$year-$month-$day";
                                                    $row = $db->get_row("SELECT SUM(`payment`) FROM `orders` WHERE DATE(created_at) = '$date' AND `receiver` = '{$data_user['username']}' AND `status` = 'completed'");
                                                    $rowTotal = $row['SUM(`payment`)'];
                                                    $data[$day - 1] = $rowTotal;
                                                }
                                                for ($i = 0; $i < $numOfDays; $i++) {
                                                    echo "$data[$i],";
                                                }
                                                ?>
                                            ],
                                        }
                                        <?php endif;?>

                                    ]
                                };
                                const config = {
                                    type: 'bar',
                                    data: data,
                                    options: {}
                                };
                                const myChart = new Chart(
                                    document.getElementById('chartjs-line'),
                                    config
                                );
                            })();
                        </script>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">ĐƠN HÀNG GẦN ĐÂY</h3>
                    </div>
                    <div class="block-content">
                        <ul class="timeline timeline-alt" style="height:500px;overflow-x:hidden;overflow-y:auto;">

                            <?php foreach ($db->get_list("SELECT * FROM `history_buy` WHERE `username_post` = '{$data_user['username']}' ORDER BY `updated_at` DESC LIMIT 10") as $history) : ?>
                                <li class="timeline-event">
                                    <div class="timeline-event-icon bg-danger">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <div class="timeline-event-block block block-rounded">
                                        <div class="block-header block-header-default">
                                            <div class="block-options">
                                                <div class="timeline-event-time block-options-item fs-sm fw-semibold">
                                                    <?= timeAgo($history['updated_at']) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block-content">
                                            <div class="d-flex fs-sm">
                                                <a class="flex-shrink-0 img-link me-2" href="javascript:void(0)">
                                                    <img class="img-avatar img-avatar48 img-avatar-thumb" src="/assets/images/avt.png" alt="">
                                                </a>
                                                <div class="flex-grow-1">
                                                    <p>
                                                        <a class="fw-semibold" href="javascript:void(0)"><?= $history['username'] ?></a>
                                                        đã
                                                        mua tài khoản #<?= $history['id_acc'] ?> giá
                                                        <?= format_cash($history['cash']) ?>đ
                                                        </a>
                                                    </p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/ctv/views/footer.php');

?>
