<?php
$title = "Dashboard";
require_once __DIR__ . '/views/header.php';
?>
<main id="main-container">
    <div class="content">
        <h3 class="mb-1">Chào mừng quản trị viên</h3>
        <p>Theo dõi phân tích và thống kê kinh doanh của bạn.</p>
        <div class="row">

            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">

                        <div class="ms-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= usersTotal() ?>
                            </p>
                            <p class="text-muted mb-0">
                                Thành viên
                            </p>
                        </div>
                        <div>
                            <i class="far fa-2x fa-user-circle text-success"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= revenueTotal() ?>đ
                            </p>
                            <p class="text-muted mb-0">
                                Tổng nạp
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

                        <div class="ms-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= boostingCompletedTotal() ?>
                            </p>
                            <p class="text-muted mb-0">
                                Tổng đơn cày game
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-gamepad text-primary"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-3">
                <a class="block block-rounded block-link-pop" href="javascript:void(0)">
                    <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                        <div class="me-3">
                            <p class="fs-3 fw-medium mb-0">
                                <?= accountSoldTotal() ?>
                            </p>
                            <p class="text-muted mb-0">
                                Tài khoản đã bán
                            </p>
                        </div>
                        <div>
                            <i class="fa fa-2x fa-box text-warning"></i>
                        </div>
                    </div>
                </a>
            </div>

        </div>
        <div class="row">
            <div class="col-xl-7">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <div class="block-title">THỐNG KÊ NẠP THÁNG <?= date('m') ?></div>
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
                                    datasets: [{
                                            label: 'Nạp ngân hàng',
                                            backgroundColor: 'rgb(132, 90, 223)',
                                            borderColor: 'rgb(132, 90, 223)',
                                            data: [
                                                <?php
                                                $data = [];
                                                for ($day = 1; $day <= $numOfDays; $day++) {
                                                    $date = "$year-$month-$day";
                                                    $row = $db->get_row("SELECT SUM(`amount`) FROM `invoices` WHERE DATE(FROM_UNIXTIME(create_time)) = '$date'");
                                                    $rowTotal = $row['SUM(`amount`)'];
                                                    $data[$day - 1] = $rowTotal;
                                                }
                                                for ($i = 0; $i < $numOfDays; $i++) {
                                                    echo "$data[$i],";
                                                }
                                                ?>
                                            ],
                                        },
                                        {
                                            label: 'Nạp thẻ cào',
                                            backgroundColor: 'rgb(73,182,245)',
                                            borderColor: 'rgb(73,182,245)',
                                            data: [
                                                <?php
                                                $data = [];
                                                for ($day = 1; $day <= $numOfDays; $day++) {
                                                    $date = "$year-$month-$day";

                                                    $card = $db->get_row("SELECT SUM(amount) FROM cards WHERE DATE(create_date) = '$date' AND `status` = 'completed'");

                                                    $cardTotal = $card['SUM(amount)'];
                                                    $data[$day - 1] = $cardTotal;
                                                }
                                                for ($i = 0; $i < $numOfDays; $i++) {
                                                    echo "$data[$i],";
                                                }
                                                ?>
                                            ],
                                        },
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

                            <?php foreach ($db->get_list("SELECT * FROM `history_buy` ORDER BY `updated_at` DESC LIMIT 10") as $history) : ?>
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
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/cpanel/views/footer.php');

?>
