<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (!@$user) {
    new Redirect('/');
    exit;
}
if (isset($_GET['code'])) {
    $code = Anti_xss($_GET['code']);
    $row = $db->get_row(" SELECT * FROM `orders` WHERE `code` = '" . $code . "' AND `user_id` = '{$data_user['id']}' ");
    if (!$row) {
        new Redirect('/customer/services');
    }
} else {
    new Redirect('/customer/services');
}
$title = "Thông tin đơn hàng - " . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]" id="order">
        <div class="ws-px-2 ws-py-4 md:ws-py-12 ws-grid ws-grid-cols-12 ws-gap-2 md:ws-max-w-6xl md:ws-mx-auto">
            <?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/profile/menu.php'); ?>
            <div class="ws-col-span-12 md:ws-col-span-9 ws-min-h-[70vh]">
                <div>
                    <h3 class="ws-text-xl ws-text-zinc-900 ws-mb-4">Thông tin đơn hàng</h3>
                    <div class="ws-bg-white ws-my-1 ws-pb-2 md:ws-py-4 md:ws-px-4 ws-rounded-none md:ws-rounded ws-relative">
                        <div class="ws-grid ws-grid-cols-12">
                            <div class="ws-col-span-12 md:ws-col-span-6 ws-my-2 ws-p-2">
                                <el-card class="card">
                                    <div class="px-6 pb-6">
                                        <el-form class="space-y-3">
                                            <div class="grid grid-cols-2 gap-3">
                                                <el-form-item label="Sản Phẩm">
                                                    <el-input value="<?= $row['name'] ?>" readonly></el-input>
                                                </el-form-item>
                                                <el-form-item label="Thanh Toán">
                                                    <el-input value="<?= format_cash($row['payment']) ?>đ" v></el-input>
                                                </el-form-item>
                                            </div>
                                            <el-form-item label="Thuộc Nhóm">
                                                <el-input value="<?= $row['name_sub'] ?>" readonly></el-input>
                                            </el-form-item>
                                            <div class="grid grid-cols-2 gap-3">
                                                <el-form-item label="Ngày Mua">
                                                    <el-input value="<?= $row['created_at'] ?>" readonly></el-input>
                                                </el-form-item>
                                                <el-form-item label="Ngày Cập Nhật">
                                                    <el-input value="<?= $row['updated_at'] ?>" readonly></el-input>
                                                </el-form-item>
                                            </div>
                                            <div class="text-center">
                                                Trạng thái: <?= display_service($row['status']) ?>
                                            </div>
                                        </el-form>
                                    </div>
                                </el-card>
                            </div>
                            <div class="ws-col-span-12 md:ws-col-span-6 ws-my-2 ws-p-2">
                                <el-card class="card">
                                    <div class="px-6 pb-6">
                                        <el-form class="space-y-3">
                                            <div class="grid grid-cols-2 gap-3">
                                                <el-form-item label="Tài khoản">
                                                    <el-input value="<?= decodecryptData($row['input_user']) ?>" readonly>
                                                        <template #append>
                                                            <i @click="copyToClipboard('<?= decodecryptData($row['input_user']) ?>')" class="bx bx-copy" role="button"></i>
                                                        </template>
                                                    </el-input>
                                                </el-form-item>

                                                <el-form-item label="Mật Khẩu">
                                                    <el-input value="<?= decodecryptData($row['input_pass']) ?>" readonly>
                                                        <template #append>
                                                            <i @click="copyToClipboard('<?= decodecryptData($row['input_pass']) ?>')" class="bx bx-copy" role="button"></i>
                                                        </template>
                                                    </el-input>
                                                </el-form-item>
                                                <el-form-item label="Thông tin khác">
                                                    <el-input value="<?= $row['input_extra'] ?>" readonly>

                                                    </el-input>
                                                </el-form-item>
                                            </div>
                                            <el-form-item label="Ghi Chú">
                                                <el-input type="textarea" value="<?= $row['order_note'] ?>" readonly></el-input>
                                            </el-form-item>
                                        </el-form>
                                    </div>
                                </el-card>

                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const orderservice = Vue.createApp({
            setup() {
                const copyToClipboard = (text) => {
                    navigator.clipboard.writeText(text).then(() => {
                        showMessage('Đã sao chép thành công: ' + text, 'success');
                    });
                };
                return {
                    copyToClipboard
                };
            },
        });

        orderservice.use(ElementPlus);
        orderservice.mount('#order');
    </script>
    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>