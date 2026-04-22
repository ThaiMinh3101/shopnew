<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (!@$user) {
    new Redirect('/');
    exit;
}
$title = "Thông tin tài khoản - " . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]" id="profile">
        <div class="ws-px-2 ws-py-4 md:ws-py-12 ws-grid ws-grid-cols-12 ws-gap-2 md:ws-max-w-6xl md:ws-mx-auto">
            <?php require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/profile/menu.php'); ?>
            <div class="ws-col-span-12 md:ws-col-span-9 ws-min-h-[70vh]">
                <div>
                    <h3 class="ws-text-xl ws-text-zinc-900 ws-mb-4">Thông tin tài khoản</h3>
                    <div class="ws-relative">
                        <div class="ws-bg-white ws-relative ws-my-1 ws-py-3 md:ws-py-4 ws-px-4 ws-grid ws-grid-cols-12 ws-gap-x-4 ws-gap-y-2 ws-rounded-none md:ws-rounded">
                            <div class="ws-absolute ws-border-skz"></div>
                            <div class="ws-col-span-12 md:ws-col-span-6"><label class="ws-block ws-mb-4 ws-text-zinc-700"><i class="bx bx-user ws-relative ws-top-[1px] ws-mr-1"></i> Thông tin cá nhân</label>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-text-sm ws-px-1 ws-mb-4">
                                    <div class="ws-col-span-5 ws-text-zinc-700">ID</div>
                                    <div class="ws-col-span-7"><?= $data_user['id'] ?></div>
                                </div>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-text-sm ws-px-1 ws-mb-4">
                                    <div class="ws-col-span-5 ws-text-zinc-700">Tên tài khoản</div>
                                    <div class="ws-col-span-7 ws-text-red-500"><?= $data_user['username'] ?></div>
                                </div>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-text-sm ws-px-1 ws-mb-4">
                                    <div class="ws-col-span-5 ws-text-zinc-700">Email</div>
                                    <div class="ws-col-span-7 ws-text-red-500"><?= $data_user['email'] ?></div>
                                </div>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-text-sm ws-px-1 ws-mb-4">
                                    <div class="ws-col-span-5 ws-text-zinc-700">Ví chính</div>
                                    <div class="ws-col-span-7 ws-text-red-500 ws-font-semibold"><?= format_cash($data_user['money']) ?> đ </div>
                                </div>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-text-sm ws-px-1 ws-mb-4">
                                    <div class="ws-col-span-5 ws-text-zinc-700">Đã nạp</div>
                                    <div class="ws-col-span-7 ws-text-red-500 ws-font-semibold"><?= format_cash($data_user['total_money']) ?> đ </div>
                                </div>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-text-sm ws-px-1 ws-mb-4">
                                    <div class="ws-col-span-5 ws-text-zinc-700">Ngày tham gia</div>
                                    <div class="ws-col-span-7"><?= $data_user['create_date'] ?></div>
                                </div>
                                <hr class="border-t ws-w-[70%] ws-my-4">
                                <div class="ws-update_1 ws-mb-8"><label class="ws-block ws-mb-2 ws-text-zinc-700"><i class="bx bx-mail-send ws-relative ws-top-[1px] ws-mr-1"></i> Địa chỉ email mới</label>
                                    <div class="ws-max-w-sm">
                                        <form class="el-form el-form--default el-form--label-right tw-px-2 md:tw-px-0">
                                            <div class="el-form-item is-required asterisk-left">
                                                <div class="el-form-item__content">
                                                    <div class="ws-grid ws-grid-cols-12 ws-gap-x-4 ws-w-full">
                                                        <div class="ws-col-span-8">
                                                            <el-input v-model="input_email" type="email" size="large"></el-input>
                                                        </div>
                                                        <div class="ws-col-span-4">
                                                            <button @click="changeEmail" id="btnChangeEmail" type="button" class="el-button el-button--primary el-button--large ws-w-full ws-font-bold">Cập nhật</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="ws-col-span-12 md:ws-col-span-6 md:ws-border-l md:ws-pl-6">
                                <div class="ws-update_3 ws-mb-2"><label class="ws-block ws-mb-2 ws-text-zinc-700"><i class="bx bx-lock-alt ws-relative ws-top-[1px] ws-mr-1"></i> Đổi mật khẩu</label>
                                    <div>
                                        <div class="ws-max-w-sm">
                                            <form class="el-form el-form--default el-form--label-right tw-px-2 md:tw-px-0">
                                                <div class="el-form-item is-required asterisk-left">
                                                    <div class="el-form-item__content">
                                                        <label for="password">Mật khẩu hiện tại</label>
                                                        <el-input v-model="input_old_password" size="large" :type="showOldPassword ? 'text' : 'password'">
                                                            <template #suffix>
                                                                <el-icon @click="toggleOldPasswordVisibility" class="cursor-pointer">
                                                                    <svg v-if="showOldPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                                                        <path d="M12 4.5c4.142 0 7.637 2.497 9.19 6-1.553 3.503-5.048 6-9.19 6s-7.637-2.497-9.19-6c1.553-3.503 5.048-6 9.19-6m0-2c-5.229 0-9.725 3.254-11.74 8 2.015 4.746 6.511 8 11.74 8s9.725-3.254 11.74-8c-2.015-4.746-6.511-8-11.74-8zM12 9c-1.105 0-2 .895-2 2s.895 2 2 2 2-.895 2-2-.895-2-2-2zm0-2c2.209 0 4 1.791 4 4s-1.791 4-4 4-4-1.791-4-4 1.791-4 4-4z" />
                                                                    </svg>

                                                                    <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                                                        <path fill="currentColor" d="M876.8 156.8c0-9.6-3.2-16-9.6-22.4-6.4-6.4-12.8-9.6-22.4-9.6-9.6 0-16 3.2-22.4 9.6L736 220.8c-64-32-137.6-51.2-224-60.8-160 16-288 73.6-377.6 176C44.8 438.4 0 496 0 512s48 73.6 134.4 176c22.4 25.6 44.8 48 73.6 67.2l-86.4 89.6c-6.4 6.4-9.6 12.8-9.6 22.4 0 9.6 3.2 16 9.6 22.4 6.4 6.4 12.8 9.6 22.4 9.6 9.6 0 16-3.2 22.4-9.6l704-710.4c3.2-6.4 6.4-12.8 6.4-22.4Zm-646.4 528c-76.8-70.4-128-128-153.6-172.8 28.8-48 80-105.6 153.6-172.8C304 272 400 230.4 512 224c64 3.2 124.8 19.2 176 44.8l-54.4 54.4C598.4 300.8 560 288 512 288c-64 0-115.2 22.4-160 64s-64 96-64 160c0 48 12.8 89.6 35.2 124.8L256 707.2c-9.6-6.4-19.2-16-25.6-22.4Zm140.8-96c-12.8-22.4-19.2-48-19.2-76.8 0-44.8 16-83.2 48-112 32-28.8 67.2-48 112-48 28.8 0 54.4 6.4 73.6 19.2zM889.599 336c-12.8-16-28.8-28.8-41.6-41.6l-48 48c73.6 67.2 124.8 124.8 150.4 169.6-28.8 48-80 105.6-153.6 172.8-73.6 67.2-172.8 108.8-284.8 115.2-51.2-3.2-99.2-12.8-140.8-28.8l-48 48c57.6 22.4 118.4 38.4 188.8 44.8 160-16 288-73.6 377.6-176C979.199 585.6 1024 528 1024 512s-48.001-73.6-134.401-176Z"></path>
                                                                        <path fill="currentColor" d="M511.998 672c-12.8 0-25.6-3.2-38.4-6.4l-51.2 51.2c28.8 12.8 57.6 19.2 89.6 19.2 64 0 115.2-22.4 160-64 41.6-41.6 64-96 64-160 0-32-6.4-64-19.2-89.6l-51.2 51.2c3.2 12.8 6.4 25.6 6.4 38.4 0 44.8-16 83.2-48 112-32 28.8-67.2 48-112 48Z"></path>
                                                                    </svg>
                                                                </el-icon>
                                                            </template>
                                                        </el-input>
                                                    </div>
                                                </div>
                                                <div class="el-form-item is-required asterisk-left">
                                                    <div class="el-form-item__content">
                                                        <label for="new_password">Mật khẩu mới</label>
                                                        <el-input v-model="input_new_password" size="large" :type="showNewPassword ? 'text' : 'password'">
                                                            <template #suffix>
                                                                <el-icon @click="toggleNewPasswordVisibility" class="cursor-pointer">
                                                                    <svg v-if="showNewPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                                                        <path d="M12 4.5c4.142 0 7.637 2.497 9.19 6-1.553 3.503-5.048 6-9.19 6s-7.637-2.497-9.19-6c1.553-3.503 5.048-6 9.19-6m0-2c-5.229 0-9.725 3.254-11.74 8 2.015 4.746 6.511 8 11.74 8s9.725-3.254 11.74-8c-2.015-4.746-6.511-8-11.74-8zM12 9c-1.105 0-2 .895-2 2s.895 2 2 2 2-.895 2-2-.895-2-2-2zm0-2c2.209 0 4 1.791 4 4s-1.791 4-4 4-4-1.791-4-4 1.791-4 4-4z" />
                                                                    </svg>

                                                                    <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                                                        <path fill="currentColor" d="M876.8 156.8c0-9.6-3.2-16-9.6-22.4-6.4-6.4-12.8-9.6-22.4-9.6-9.6 0-16 3.2-22.4 9.6L736 220.8c-64-32-137.6-51.2-224-60.8-160 16-288 73.6-377.6 176C44.8 438.4 0 496 0 512s48 73.6 134.4 176c22.4 25.6 44.8 48 73.6 67.2l-86.4 89.6c-6.4 6.4-9.6 12.8-9.6 22.4 0 9.6 3.2 16 9.6 22.4 6.4 6.4 12.8 9.6 22.4 9.6 9.6 0 16-3.2 22.4-9.6l704-710.4c3.2-6.4 6.4-12.8 6.4-22.4Zm-646.4 528c-76.8-70.4-128-128-153.6-172.8 28.8-48 80-105.6 153.6-172.8C304 272 400 230.4 512 224c64 3.2 124.8 19.2 176 44.8l-54.4 54.4C598.4 300.8 560 288 512 288c-64 0-115.2 22.4-160 64s-64 96-64 160c0 48 12.8 89.6 35.2 124.8L256 707.2c-9.6-6.4-19.2-16-25.6-22.4Zm140.8-96c-12.8-22.4-19.2-48-19.2-76.8 0-44.8 16-83.2 48-112 32-28.8 67.2-48 112-48 28.8 0 54.4 6.4 73.6 19.2zM889.599 336c-12.8-16-28.8-28.8-41.6-41.6l-48 48c73.6 67.2 124.8 124.8 150.4 169.6-28.8 48-80 105.6-153.6 172.8-73.6 67.2-172.8 108.8-284.8 115.2-51.2-3.2-99.2-12.8-140.8-28.8l-48 48c57.6 22.4 118.4 38.4 188.8 44.8 160-16 288-73.6 377.6-176C979.199 585.6 1024 528 1024 512s-48.001-73.6-134.401-176Z"></path>
                                                                        <path fill="currentColor" d="M511.998 672c-12.8 0-25.6-3.2-38.4-6.4l-51.2 51.2c28.8 12.8 57.6 19.2 89.6 19.2 64 0 115.2-22.4 160-64 41.6-41.6 64-96 64-160 0-32-6.4-64-19.2-89.6l-51.2 51.2c3.2 12.8 6.4 25.6 6.4 38.4 0 44.8-16 83.2-48 112-32 28.8-67.2 48-112 48Z"></path>
                                                                    </svg>
                                                                </el-icon>
                                                            </template>
                                                        </el-input>
                                                    </div>
                                                </div>
                                                <div class="el-form-item is-required asterisk-left">
                                                    <div class="el-form-item__content">
                                                        <label for="confirm_password">Nhập lại mật khẩu mới</label>
                                                        <el-input v-model="input_confirm_password" size="large" :type="showConfirmPassword ? 'text' : 'password'">
                                                            <template #suffix>
                                                                <el-icon @click="toggleConfirmPasswordVisibility" class="cursor-pointer">
                                                                    <svg v-if="showConfirmPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
                                                                        <path d="M12 4.5c4.142 0 7.637 2.497 9.19 6-1.553 3.503-5.048 6-9.19 6s-7.637-2.497-9.19-6c1.553-3.503 5.048-6 9.19-6m0-2c-5.229 0-9.725 3.254-11.74 8 2.015 4.746 6.511 8 11.74 8s9.725-3.254 11.74-8c-2.015-4.746-6.511-8-11.74-8zM12 9c-1.105 0-2 .895-2 2s.895 2 2 2 2-.895 2-2-.895-2-2-2zm0-2c2.209 0 4 1.791 4 4s-1.791 4-4 4-4-1.791-4-4 1.791-4 4-4z" />
                                                                    </svg>

                                                                    <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                                                        <path fill="currentColor" d="M876.8 156.8c0-9.6-3.2-16-9.6-22.4-6.4-6.4-12.8-9.6-22.4-9.6-9.6 0-16 3.2-22.4 9.6L736 220.8c-64-32-137.6-51.2-224-60.8-160 16-288 73.6-377.6 176C44.8 438.4 0 496 0 512s48 73.6 134.4 176c22.4 25.6 44.8 48 73.6 67.2l-86.4 89.6c-6.4 6.4-9.6 12.8-9.6 22.4 0 9.6 3.2 16 9.6 22.4 6.4 6.4 12.8 9.6 22.4 9.6 9.6 0 16-3.2 22.4-9.6l704-710.4c3.2-6.4 6.4-12.8 6.4-22.4Zm-646.4 528c-76.8-70.4-128-128-153.6-172.8 28.8-48 80-105.6 153.6-172.8C304 272 400 230.4 512 224c64 3.2 124.8 19.2 176 44.8l-54.4 54.4C598.4 300.8 560 288 512 288c-64 0-115.2 22.4-160 64s-64 96-64 160c0 48 12.8 89.6 35.2 124.8L256 707.2c-9.6-6.4-19.2-16-25.6-22.4Zm140.8-96c-12.8-22.4-19.2-48-19.2-76.8 0-44.8 16-83.2 48-112 32-28.8 67.2-48 112-48 28.8 0 54.4 6.4 73.6 19.2zM889.599 336c-12.8-16-28.8-28.8-41.6-41.6l-48 48c73.6 67.2 124.8 124.8 150.4 169.6-28.8 48-80 105.6-153.6 172.8-73.6 67.2-172.8 108.8-284.8 115.2-51.2-3.2-99.2-12.8-140.8-28.8l-48 48c57.6 22.4 118.4 38.4 188.8 44.8 160-16 288-73.6 377.6-176C979.199 585.6 1024 528 1024 512s-48.001-73.6-134.401-176Z"></path>
                                                                        <path fill="currentColor" d="M511.998 672c-12.8 0-25.6-3.2-38.4-6.4l-51.2 51.2c28.8 12.8 57.6 19.2 89.6 19.2 64 0 115.2-22.4 160-64 41.6-41.6 64-96 64-160 0-32-6.4-64-19.2-89.6l-51.2 51.2c3.2 12.8 6.4 25.6 6.4 38.4 0 44.8-16 83.2-48 112-32 28.8-67.2 48-112 48Z"></path>
                                                                    </svg>
                                                                </el-icon>
                                                            </template>
                                                        </el-input>
                                                    </div>
                                                </div><br><button @click="changePassword" id="btnChangePassword" type="button" class="el-button el-button--primary el-button--large ws-w-full ws-font-bold">Cập nhật</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const {


        } = ElementPlus;

        const service = Vue.createApp({
            data() {
                return {
                    showOldPassword: false,
                    showNewPassword: false,
                    showConfirmPassword: false,
                    input_old_password: '',
                    input_new_password: '',
                    input_confirm_password: ''
                };
            },
            methods: {
                toggleOldPasswordVisibility() {
                    this.showOldPassword = !this.showOldPassword;
                },
                toggleNewPasswordVisibility() {
                    this.showNewPassword = !this.showNewPassword;
                },
                toggleConfirmPasswordVisibility() {
                    this.showConfirmPassword = !this.showConfirmPassword;
                },
                changePassword() {
                    $('#btnChangePassword').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                        true);
                    $.ajax({
                        url: "/model/update/password",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            csrf_token: csrf_token,
                            current_password: this.input_old_password,
                            new_password: this.input_new_password,
                            confirm_password: this.input_confirm_password,
                        },
                        success: function(respone) {
                            if (respone.status == 'success') {
                                showMessage(respone.msg, 'success');
                                setTimeout("location.href = '';", 1000);
                            } else {
                                showMessage(respone.msg, 'error');
                            }
                            $('#btnChangePassword').html('Cập nhật').prop('disabled', false);
                        },
                        error: function() {
                            showMessage('Không thể xử lý', 'error');
                            $('#btnChangePassword').html('Cập nhật').prop('disabled', false);
                        }

                    });
                },
                changeEmail() {
                    $('#btnChangeEmail').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                        true);
                    $.ajax({
                        url: "/model/update/info",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            csrf_token: csrf_token,
                            action: 'changeInfo',
                            email: this.input_email
                        },
                        success: function(respone) {
                            if (respone.status == 'success') {
                                showMessage(respone.msg, 'success');
                                setTimeout("location.href = '';", 1000);
                            } else {
                                showMessage(respone.msg, 'error');
                            }
                            $('#btnChangeEmail').html('Cập nhật').prop('disabled', false);
                        },
                        error: function() {
                            showMessage('Không thể xử lý', 'error');
                            $('#btnChangeEmail').html('Cập nhật').prop('disabled', false);
                        }

                    });
                }
            }
        });

        service.use(ElementPlus);
        service.mount('#profile');
    </script>
    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>