<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (!@$user) {
    new Redirect('/');
    exit;
}
$title = "Rút vật phẩm - " . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
$sotin1trang = 4;
if (isset($_GET['page'])) {
    $page = Anti_xss(intval($_GET['page']));
} else {
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;
$where = ' `id` > 0 AND `username` ="' . $data_user['username'] . '"';
$keyword = '';

$listOrder = $db->get_list("SELECT * FROM `withdraw_logs` WHERE $where ORDER BY `id` DESC LIMIT $from,$sotin1trang ");
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]" id="withdraws">
        <div class="ws-px-2 ws-py-4 md:ws-py-12 ws-grid ws-grid-cols-12 ws-gap-2 md:ws-max-w-6xl md:ws-mx-auto">
            <?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/profile/menu.php'); ?>
            <div class="ws-col-span-12 md:ws-col-span-9 ws-min-h-[70vh]">
                <div class="ws-bg-white ws-relative ws-my-2 ws-py-3 md:ws-py-4 ws-px-4 ws-rounded-none md:ws-rounded">
                    <div>
                        <label class="ws-font-semibold ws-block ws-text-black ws-mb-2">Hiện có : <b class="ws-text-red-500 ws-font-extrabold"><?= format_cash($data_user['coin']) ?> <span><?= $db->site('unit') ?></span></b></label>
                        <div class="ws-w-40 ws-border-dashed ws-border-b"></div>
                        <div class="ws-my-2 ws-grid ws-grid-cols-12 ws-gap-2">
                            <div class="ws-col-span-12 md:ws-col-span-6">
                                <form class="el-form el-form--default el-form--label-right">
                                    <form class="el-form el-form--default el-form--label-right tw-px-2 md:tw-px-0">
                                        <div class="el-form-item is-required asterisk-left">
                                            <div class="el-form-item__content">
                                                <label for="new_password">Muốn Rút [<?= $db->site('unit') ?>]</label>
                                                <el-input v-model="value" type="number" size="large"></el-input>
                                            </div>
                                        </div>
                                        <div class="el-form-item is-required asterisk-left">
                                            <div class="el-form-item__content">
                                                <label for="confirm_password">Ghi Chú Cho Admin</label>
                                                <el-input v-model="user_note" type="textarea" size="large" placeholder="Ghi chú cho yêu cầu rút thưởng, taikhoan|matkhau|link_gp"></el-input>
                                            </div>
                                        </div>
                                        <button @click="withdraw" id="withdraw" type="button" class="el-button el-button--primary el-button--large ws-w-full ws-font-bold">Rút vật phẩm</button>
                                    </form>

                                </form>
                            </div>
                            <div class="ws-col-span-12 md:ws-col-span-6"></div>
                        </div>
                    </div>
                </div>
                <div class="ws-bg-white ws-rounded ws-my-1 ws-pb-2 ws-py-3 ws-px-4">
                    <div class="ws-flex ws-justify-between">
                        <div><label class="ws-font-semibold ws-block ws-text-black">Danh sách Rút vật phẩm</label>
                            <p class="ws-mb-2 ws-text-xs"> Chúng tôi hỗ trợ bạn bằng mã số <b>ID</b>. </p>
                        </div><a href="" aria-disabled="false" type="button" class="el-button el-button--primary el-button--small"><span class="">Làm mới</span></a>
                    </div>
                    <div class="ws-bg-white ws-my-1 ws-pb-2 md:ws-py-4 ws-rounded-none md:ws-rounded ws-relative">
                        <?php if (count($listOrder) == 0) : ?>
                            <div class="empty-state">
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
                            </div>
                        <?php else : ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>GIAO DỊCH</th>
                                            <th>THANH TOÁN</th>
                                            <th>GHI CHÚ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($listOrder as $info) :
                                        ?>
                                            <tr class="ws-border-b">
                                                <td>
                                                    <div>
                                                        <p class="ws-uppercase ws-font-semibold ws-text-red-500"><?= $info['unit'] ?></p>
                                                        <p class="ws-text-xs"><?= $info['created_at'] ?></p>
                                                        <div class="ws-border-b ws-border-dashed ws-w-20 ws-my-2"></div>
                                                        <div class="ws-text-xs ws-leading-5">
                                                            <p class="ws-font-medium"> Mã đơn: #<span class="ws-text-zinc-900"><?= $info['id'] ?></span></p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="ws-leading-5">
                                                        <p class="ws-font-medium ws-text-black ws-text-base ws-text-red-600"><span>-</span> <?= format_cash($info['value']) ?></p>
                                                    </div>
                                                    <?= display_service($info['status']) ?>
                                                </td>
                                                <td>
                                                    <?= $info['user_note'] ?>
                                                </td>

                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="ws-mt-8 ws--mx-2 ws-flex ws-justify-center">
                                <div class="el-pagination is-background">
                                    <?php
                                    $total = $db->num_rows("SELECT * FROM `withdraw_logs` WHERE $where ORDER BY `id` DESC ");
                                    if ($total > $sotin1trang) {
                                        echo  pagination_client("/customer/withdraws?", $from, $total, $sotin1trang);
                                    } ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const {


        } = ElementPlus;

        const withdraws = Vue.createApp({
            data() {
                return {
                    user_note: '',
                    value: ''
                };
            },
            methods: {
                withdraw() {
                    $('#withdraw').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                        true);
                    $.ajax({
                        url: "/model/withdraw/minigame",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            csrf_token: csrf_token,
                            value: this.value,
                            user_note: this.user_note,
                        },
                        success: function(respone) {
                            if (respone.status == 'success') {
                                showMessage(respone.msg, 'success');
                                setTimeout("location.href = '';", 1000);
                            } else {
                                showMessage(respone.msg, 'error');
                            }
                            $('#withdraw').html('Rút vật phẩm').prop('disabled', false);
                        },
                        error: function() {
                            showMessage('Không thể xử lý', 'error');
                            $('#withdraw').html('Rút vật phẩm').prop('disabled', false);
                        }

                    });
                }
            }
        });

        withdraws.use(ElementPlus);
        withdraws.mount('#withdraws');
    </script>
    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>