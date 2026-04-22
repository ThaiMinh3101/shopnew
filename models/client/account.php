<?php
require_once realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php';
error_reporting(0);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        die('Invalid CSRF Protection Token');
    }
    $type = Anti_xss($_POST['type']);
    $arr_data = array();
    $current_page = isset($_POST['page']) ? (int) Anti_xss($_POST['page']) : 1;
    $price = isset($_POST['price']) ? Anti_xss($_POST['price']) : "";
    $sort = isset($_POST['sort']) ? Anti_xss($_POST['sort']) : "";
    $id = isset($_POST['id']) ? (int) Anti_xss($_POST['id']) : '';
    // lấy giá trị name ở bộ lọc
    $sql_query = "SELECT * FROM `accounts` WHERE `type_category` = '{$type}' AND `status` = 'on'";
    $query = $db->get_row($sql_query);
    if ($query) {
        $detail_query = json_decode($query['detail'], true);
    } else {
        die('<div class="empty-state">
        <svg width="184" height="152" viewBox="0 0 184 152" xmlns="http://www.w3.org/2000/svg">
            <g fill="none" fill-rule="evenodd">
                <g transform="translate(24 31.67)">
                    <ellipse fill-opacity=".8" fill="#F5F5F7" cx="67.797" cy="106.89" rx="67.797" ry="12.668"></ellipse>
                    <path d="M122.034 69.674L98.109 40.229c-1.148-1.386-2.826-2.225-4.593-2.225h-51.44c-1.766 0-3.444.839-4.592 2.225L13.56 69.674v15.383h108.475V69.674z" fill="#AEB8C2"></path>
                    <path d="M101.537 86.214L80.63 61.102c-1.001-1.207-2.507-1.867-4.048-1.867H31.724c-1.54 0-3.047.66-4.048 1.867L6.769 86.214v13.792h94.768V86.214z" fill="url(#linearGradient-1)" transform="translate(13.56)"></path>
                    <path d="M33.83 0h67.933a4 4 0 0 1 4 4v93.344a4 4 0 0 1-4 4H33.83a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z" fill="#F5F5F7"></path>
                    <path d="M42.678 9.953h50.237a2 2 0 0 1 2 2V36.91a2 2 0 0 1-2 2H42.678a2 2 0 0 1-2-2V11.953a2 2 0 0 1 2-2zM42.94 49.767h49.713a2.262 2.262 0 1 1 0 4.524H42.94a2.262 2.262 0 0 1 0-4.524zM42.94 61.53h49.713a2.262 2.262 0 1 1 0 4.525H42.94a2.262 2.262 0 0 1 0-4.525zM121.813 105.032c-.775 3.071-3.497 5.36-6.735 5.36H20.515c-3.238 0-5.96-2.29-6.734-5.36a7.309 7.309 0 0 1-.222-1.79V69.675h26.318c2.907 0 5.25 2.448 5.25 5.42v.04c0 2.971 2.37 5.37 5.277 5.37h34.785c2.907 0 5.277-2.421 5.277-5.393V75.1c0-2.972 2.343-5.426 5.25-5.426h26.318v33.569c0 .617-.077 1.216-.221 1.789z" fill="#DCE0E6"></path>
                </g>
                <path d="M149.121 33.292l-6.83 2.65a1 1 0 0 1-1.317-1.23l1.937-6.207c-2.589-2.944-4.109-6.534-4.109-10.408C138.802 8.102 148.92 0 161.402 0 173.881 0 184 8.102 184 18.097c0 9.995-10.118 18.097-22.599 18.097-4.528 0-8.744-1.066-12.28-2.902z" fill="#DCE0E6"></path>
                <g transform="translate(149.65 15.383)" fill="#FFF">
                    <ellipse cx="20.654" cy="3.167" rx="2.849" ry="2.815"></ellipse>
                    <path d="M5.698 5.63H0L2.898.704zM9.259.704h4.985V5.63H9.259z"></path>
                </g>
            </g>
        </svg>
        <p>Không có dữ liệu</p>
    </div>');
    }

    $arr_query = $detail_query['data'];

    $sql = array();
    for ($a = 0; $a < count($arr_query); $a++) {
        if ($arr_query[$a]['show'] == 'on') {
            $name = Anti_xss($_POST[$arr_query[$a]['name']]);
            $arr_name = $arr_query[$a]['name'];

            if (!empty($name)) {
                $sql[] = "AND LOWER(JSON_UNQUOTE(JSON_EXTRACT(JSON_EXTRACT(`detail`, '$.data[$a]'), '$.$arr_name'))) LIKE LOWER('%{$name}%')";
            }
        }
    }
    $implode = implode("", $sql); // nối câu lệnh

    // đóng lấy bộ lọc
    if ($current_page < 1) {
        $current_page = 1;
    }

    $sql_id = "";
    if ($id) {
        $sql_id = " AND `id` = '{$id}'";
    }
    //sql search price
    $sql_price = "";
    if ($price == 'duoi-50k') {
        $sql_price = "AND `money` < 50000 ";
    } elseif ($price == 'tu-50k-200k') {
        $sql_price = "AND `money` BETWEEN 50000 AND 200000 ";
    } elseif ($price == 'tu-200k-500k') {
        $sql_price = "AND `money` BETWEEN 200000 AND 500000 ";
    } elseif ($price == 'tu-500k-1-trieu') {
        $sql_price = "AND `money` BETWEEN 500000 AND 1000000 ";
    } elseif ($price == 'tren-1-trieu') {
        $sql_price = "AND `money` >= 1000000 ";
    } elseif ($price == 'tren-5-trieu') {
        $sql_price = "AND `money` >= 5000000 ";
    } elseif ($price == 'tren-10-trieu') {
        $sql_price = "AND `money` >= 10000000 ";
    } else {
        $sql_price = '';
    }

    $sql_sort = "ORDER BY `id` DESC";
    if ($sort == 'asc' || $sort == 'ASC') {
        $sql_sort = "ORDER BY `money` ASC";
    } elseif ($sort == 'desc' || $sort == 'DESC') {
        $sql_sort = "ORDER BY `money` DESC";
    }

    $sql_acc = "SELECT * FROM `accounts` WHERE `type_category` = '{$type}' AND `status` = 'on' $sql_id $sql_price $implode $sql_sort";
    $total_records = $db->num_rows($sql_acc);
    $limit = 16; // giới hạn số lượng trên 1 trang
    if ($limit < 0) {
        $limit = 0;
    }
    $total_page = ceil($total_records / $limit);
    if (!$total_page) {
        $total_page = 1;
    }
    if ($current_page < 1) {
        $current_page = 1;
    }
    if ($current_page > $total_page) {
        $current_page = $total_page;
    }
    $start = ($current_page - 1) * $limit;
    $range = 6; // độ dài của nút trang
    $middle = ceil($range / 2);
    if ($total_page < $range) {
        $min = 1;
        $max = $total_page;
    } else {
        $min = $current_page - $middle + 1;
        $max = $current_page + $middle - 1;
        if ($min < 1) {
            $min = 1;
            $max = $range;
        } else if ($max > $total_page) {
            $max = $total_page;
            $min = $total_page - $range + 1;
        }
    }
    $sql_show = "SELECT * FROM `accounts` WHERE `type_category` = '{$type}' AND `status` = 'on' $sql_id $sql_price $implode $sql_sort LIMIT $start, $limit";
?>
    <div class="ws-grid ws-grid-cols-12 ws-gap-2 md:ws-gap-4">
        <?php
        if ($total_records > 0) {
            foreach ($db->get_list($sql_show) as $info) {
                $check = $db->get_row("SELECT * FROM `subcategory` WHERE `type_category` = '{$info['type_category']}'"); // lấy dữ liệu từ product
                $detail_product = json_decode($check['detail'], true); // get detail product
                $arr_img = json_decode($info['image'], true); // ảnh ở list_account
                $detail = json_decode($info['detail'], true); // detail list_account
        ?>
                <div
                    class="ws-cursor-pointer ws-col-span-6 md:ws-col-span-4 lg:ws-col-span-3 ws-bg-white ws-rounded hover:ws-shadow-sm">
                    <a href="/tai-khoan/chi-tiet/<?= $info['id'] ?>" class="ws-bg-white">
                        <div class="ws-relative ws-w-full ws-inline-block ws-mb-0">
                            <?php if ($check['type'] == 'ACCOUNT') : ?>
                                <img src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . ($arr_img[0]); ?>"
                                    class="ws-h-28 md:ws-h-40 ws-w-full ws-object-fill ws-object-center ws-rounded-t-sm ws-rounded-t-lg lazyLoad">
                                <span
                                    class="ws-absolute ws-bg-red-600 ws-top-[5px] ws-right-[5px] ws-text-xs ws-px-2 ws-py-0.5 ws-rounded ws-text-white"><?= $info['id'] ?></span>
                            <?php else : ?>
                                <img src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . ($detail_product['thumb']); ?>"
                                    class="ws-h-28 md:ws-h-40 ws-w-full ws-object-fill ws-object-center ws-rounded-t-sm ws-rounded-t-lg lazyLoad">
                                <span
                                    class="ws-absolute ws-bg-red-600 ws-top-[5px] ws-right-[5px] ws-text-xs ws-px-2 ws-py-0.5 ws-rounded ws-text-white"><?= $info['id'] ?></span>
                            <?php endif ?>
                        </div>
                        <div class="ws-py-1 ws-px-2 ws-text-red-500 ws-text-base">
                            <div class="ws-flex ws-justify-between ws-items-center">
                                <div class="ws-col-span-7">
                                    <span class="ws-text-sm ws-block">
                                        <?php if ($info['sale'] != 0) : ?>
                                            <span
                                                class="ws-line-through ws-text-zinc-500"><?= format_cash($info['money']) ?></span><small
                                                class="ws-text-zinc-500">đ</small><small
                                                class="ws-ml-1 ws-font-semibold">-<?= $info['sale'] ?>%</small></span>
                                <?php endif; ?>
                                <span class="ws-font-semibold ws-inline-flex ws-items-start"><span
                                        class="ws-text-lg"><?= format_cash($info['money'] - ($info['money'] * $info['sale'] / 100)) ?></span><small
                                        class="ws-ml-[0.5px]">đ</small></span>
                                </div>
                                <div class="ws-col-span-5 ws-text-right"><button
                                        class="ws-text-xs ws-bg-red-500 ws-text-white ws-rounded ws-px-2 ws-py-1"> Xem<span
                                            class="ws-hidden md:ws-inline ws-ml-1">ngay</span></button>
                                </div>
                            </div>
                        </div>
                        <div class="ws-text-sm ws-text-zinc-800 ws-border-t ws-border-dashed ws-py-1 ws-px-2">
                            <?php
                            for ($i = 0; $i < count($detail['data']); $i++) :
                                if ($detail['data'][$i]['show'] == 'on') :
                            ?>
                                    <div class="ws-my-1"><span class="ws-truncate ws-w-full ws-block">
                                            <span class="ws-mr-1 ws-text-zinc-700 ws-cap"><i
                                                    class="ws-relative ws-top-[1px] bx bx-caret-right"></i><?= $detail['data'][$i]['label'] ?>:
                                            </span><span
                                                class="ws-font-medium"><?= decodecryptData($detail['data'][$i]['value']) ?></span></span>
                                    </div>
                            <?php
                                endif;
                            endfor;
                            ?>
                        </div>
                        <div
                            class="ws-py-2 ws-text-xs ws-text-center ws-text-red-600 ws-font-semibold ws-leading-5 ws-px-2 ws-border-t ws-border-dashed">
                            Xem chi tiết</div>
                    </a>
                </div>
            <?php }
        } else { ?>
            <div class="ws-rounded ws-text-black ws-outstock ws-col-span-12 md:ws-col-span-12 lg:ws-col-span-12">
                <div class="empty-state">
                    <svg width="184" height="152" viewBox="0 0 184 152" xmlns="http://www.w3.org/2000/svg">
                        <g fill="none" fill-rule="evenodd">
                            <g transform="translate(24 31.67)">
                                <ellipse fill-opacity=".8" fill="#F5F5F7" cx="67.797" cy="106.89" rx="67.797" ry="12.668">
                                </ellipse>
                                <path
                                    d="M122.034 69.674L98.109 40.229c-1.148-1.386-2.826-2.225-4.593-2.225h-51.44c-1.766 0-3.444.839-4.592 2.225L13.56 69.674v15.383h108.475V69.674z"
                                    fill="#AEB8C2"></path>
                                <path
                                    d="M101.537 86.214L80.63 61.102c-1.001-1.207-2.507-1.867-4.048-1.867H31.724c-1.54 0-3.047.66-4.048 1.867L6.769 86.214v13.792h94.768V86.214z"
                                    fill="url(#linearGradient-1)" transform="translate(13.56)"></path>
                                <path
                                    d="M33.83 0h67.933a4 4 0 0 1 4 4v93.344a4 4 0 0 1-4 4H33.83a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z"
                                    fill="#F5F5F7"></path>
                                <path
                                    d="M42.678 9.953h50.237a2 2 0 0 1 2 2V36.91a2 2 0 0 1-2 2H42.678a2 2 0 0 1-2-2V11.953a2 2 0 0 1 2-2zM42.94 49.767h49.713a2.262 2.262 0 1 1 0 4.524H42.94a2.262 2.262 0 0 1 0-4.524zM42.94 61.53h49.713a2.262 2.262 0 1 1 0 4.525H42.94a2.262 2.262 0 0 1 0-4.525zM121.813 105.032c-.775 3.071-3.497 5.36-6.735 5.36H20.515c-3.238 0-5.96-2.29-6.734-5.36a7.309 7.309 0 0 1-.222-1.79V69.675h26.318c2.907 0 5.25 2.448 5.25 5.42v.04c0 2.971 2.37 5.37 5.277 5.37h34.785c2.907 0 5.277-2.421 5.277-5.393V75.1c0-2.972 2.343-5.426 5.25-5.426h26.318v33.569c0 .617-.077 1.216-.221 1.789z"
                                    fill="#DCE0E6"></path>
                            </g>
                            <path
                                d="M149.121 33.292l-6.83 2.65a1 1 0 0 1-1.317-1.23l1.937-6.207c-2.589-2.944-4.109-6.534-4.109-10.408C138.802 8.102 148.92 0 161.402 0 173.881 0 184 8.102 184 18.097c0 9.995-10.118 18.097-22.599 18.097-4.528 0-8.744-1.066-12.28-2.902z"
                                fill="#DCE0E6"></path>
                            <g transform="translate(149.65 15.383)" fill="#FFF">
                                <ellipse cx="20.654" cy="3.167" rx="2.849" ry="2.815"></ellipse>
                                <path d="M5.698 5.63H0L2.898.704zM9.259.704h4.985V5.63H9.259z"></path>
                            </g>
                        </g>
                    </svg>
                    <p>Không có dữ liệu</p>
                </div>
            </div>
        <?php } ?>
    </div>
    <!-- qua trang -->
    <div class="ws-mt-8 ws--mx-2 ws-flex ws-justify-center">
        <div class="el-pagination is-background">
            <?php
            $tong = $db->num_rows("SELECT * FROM `accounts` WHERE `type_category` = '{$type}' AND `status` = 'on' $sql_id $sql_price $implode  ORDER BY `id` ASC");
            if ($tong > $limit) {
                echo '<center>' . pagination_account('', $start, $tong, $limit) . '</center>';
            } ?>
        </div>
    </div>
    <script>
        $(function() {
            $("img.lazyLoad").lazyload({
                effect: "fadeIn"
            });
        });
    </script>
<?php } else {
    die(json_encode(array('message' => "The requested resource does not support http method 'GET'.")));
}
?>