<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (isset($_GET['type'])) {
    $type = Anti_xss($_GET['type']);
    $row = $db->get_row(" SELECT * FROM `subboostings` WHERE `type_category` = '" . $type . "'  ");
    if (!$row) {
        new Redirect('/');
    }
    $detail_query = json_decode($row['detail'], true);
} else {
    new Redirect('/');
}
$title = $detail_query['name_product'] . ' | ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem] ws-bg-white" style="margin-top:20px" id="service">
        <div class="ws-max-w-6xl ws-mx-auto ws-py-10 ws-px-2">

            <div class="ws-rounded ws-pt-2 ws-mb-4"><label class="ws-text-base"><small>DỊCH VỤ</small></label>
                <h2 class="ws-block ws-font-bold ws-text-lg ws-text-red-500"><?= $detail_query['name_product'] ?></h2>
            </div>
            <div class="ws-grid ws-grid-cols-12 ws-gap-4">
                <div class="ws-col-span-12 ws-border ws-border-red-600 ws-border-dashed ws-rounded ws-py-4 ws-px-3">
                    <?= $detail_query['thele'] ?>
                </div>
                <div class="ws-col-span-12 md:ws-col-span-4"><img src="<?= DOMAIN . '/' . $detail_query['thumb'] ?>" class="ws-w-full ws-rounded"></div>
                <div class="ws-col-span-12 md:ws-col-span-8">
                    <form class="el-form el-form--default el-form--label-top">
                        <div class="el-form-item is-required asterisk-left">
                            <label class="el-form-item__label">Chọn gói</label>
                            <el-select v-model="selectedPackage" placeholder="Chọn gói cần thuê" size="large">
                                <?php foreach ($db->get_list("SELECT * FROM `package_boostings` WHERE `sub_id` = '{$row['id']}' ORDER BY `stt` ASC") as $package) : ?>
                                    <el-option :data-price="<?= $package['price'] ?>" label="<?= $package['name'] ?> - <?= format_cash($package['price']) ?>đ" value="<?= $package['id'] ?>"></el-option>
                                <?php endforeach; ?>
                            </el-select>
                            <div class="el-form-item asterisk-left ws-mt-2">
                                <el-alert v-if="selectedThele" :title="selectedThele" type="error" :closable="false" v-html="selectedThele"></el-alert>
                            </div>
                        </div>
                        <div>
                            <h2 class="ws-block ws-mb-3">THÔNG TIN NGƯỜI DÙNG</h2>
                            <div class="el-form-item is-required asterisk-left">
                                <label class="el-form-item__label">Tên tài khoản</label>
                                <el-input v-model="input_user" type="text" size="large" placeholder="Nhập tài khoản"></el-input>
                            </div>
                            <div class="el-form-item is-required asterisk-left">
                                <label class="el-form-item__label">Mật khẩu</label>
                                <el-input v-model="input_pass" type="text" size="large" placeholder="Nhập mật khẩu"></el-input>
                            </div>
                            <div class="el-form-item is-required asterisk-left">
                                <label class="el-form-item__label">2FA / Mã dự phòng</label>
                                <el-input v-model="input_extra" type="text" size="large" placeholder="Nhập 2fa/mã dự phòng Roblox"></el-input>
                                <i><a class="ws-text-red-600" target="_blank" href="<?= $row['link'] ?>">Xem hướng dẫn</a></i>
                            </div>
                            <div class="el-form-item is-required asterisk-left">
                                <label class="el-form-item__label">Ghi Chú</label>
                                <el-input v-model="order_note" type="textarea" :rows="4" size="large" placeholder="Nhập ghi chú cho admin nếu có..."></el-input>
                            </div>
                        </div>
                        <div class="el-form-item asterisk-left">
                            <div class="ws-mt-4">
                                <label class="ws-font-medium ws-block ws-text-zinc-800 ws-text-xs ws-mb-1">CẦN THANH TOÁN:</label>
                                <span class="ws-font-extrabold ws-text-2xl ws-text-red-600" id="total">{{ formattedTotal }}</span></span>
                            </div>
                        </div>

                        <button aria-disabled="false" id="btnOrder" @click="order" type="button" class="el-button el-button--primary el-button--large ws-font-extrabold" fdprocessedid="vaxb0h"><!--v-if--><span class="">MUA NGAY</span></button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <script>
        const {} = ElementPlus;

        const service = Vue.createApp({
            data() {
                return {
                    selectedPackage: '',
                    input_pass: '',
                    input_user: '',
                    order_note: '',
                    input_extra: '',
                    selectedThele: '',
                    packages: [
                        <?php foreach ($db->get_list("SELECT * FROM `package_boostings` WHERE `sub_id` = '{$row['id']}' ORDER BY `stt` ASC") as $package) : ?> {
                                id: <?= $package['id'] ?>,
                                price: <?= $package['price'] ?>,
                                thele: `<?= base64_decode($package['thele']) ?>`
                            },
                        <?php endforeach; ?>
                    ]
                };
            },
            computed: {
                formattedTotal() {
                    let selected;
                    this.packages.forEach(pkg => {
                        if (pkg.id === Number(this.selectedPackage)) {
                            selected = pkg;
                        }
                    });
                    const price = selected ? selected.price : 0;
                    const formattedPrice = new Intl.NumberFormat('vi-VN', {
                        style: 'currency',
                        currency: 'VND'
                    }).format(price);

                    return formattedPrice;
                }
            },
            watch: {
                selectedPackage(newVal) {
                    // Find the selected package and update thele content
                    const selected = this.packages.find(pkg => pkg.id === Number(newVal));
                    this.selectedThele = selected ? selected.thele : '';
                }
            },
            methods: {
                order() {
                    $('#btnOrder').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                        true);
                    $.ajax({
                        url: "/model/service",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            csrf_token: csrf_token,
                            package: this.selectedPackage,
                            input_user: this.input_user,
                            input_pass: this.input_pass,
                            input_extra: this.input_extra,
                            order_note: this.order_note,
                            total: 0,
                        },
                        success: function(respone) {
                            if (respone.status == 'success') {
                                showMessage(respone.msg, 'success');
                                setTimeout("location.href = '';", 1000);
                            } else {
                                showMessage(respone.msg, 'error');
                            }
                            $('#btnOrder').html('MUA NGAY').prop('disabled', false);
                        },
                        error: function() {
                            showMessage('Không thể xử lý', 'error');
                            $('#btnOrder').html('MUA NGAY').prop('disabled', false);
                        }

                    });
                },


            },
            mounted() {

            }
        });

        service.use(ElementPlus);
        service.mount('#service');
    </script>
    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>