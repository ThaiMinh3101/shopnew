</div>
<div style="z-index:99;" class="ws-fixed ws-right-[2%] lg:ws-right-[2%] ws-bottom-[30%] ws-w-[60px]"><a title="Hotline" class="ws-block ws-relative ws-mb-2" href="tel:<?= $db->site('hotline') ?>">
        <div class="phone-vr">
            <div class="phone-vr-circle-fill"></div>
            <div class="phone-vr-img-circle"><span><img src="<?= APP_BASE_PATH ?>/assets/images/phone.png" alt="phone"></span></div>
        </div>
    </a><a class="ws-block ws-mb-2" id="messenger-vr" href="<?= $db->site('facebook') ?>" target="_blank">
        <div class="phone-vr">
            <div class="phone-vr-circle-fill"></div>
            <div class="phone-vr-img-circle"><span><img src="<?= APP_BASE_PATH ?>/assets/images/messenger.png" alt="messenger"></span>
            </div>
        </div>
    </a>
    <a title="Hỗ trợ zalo" target="_blank" class="ws-block" id="zalo-vr" href="<?= $db->site('zalo') ?>">
        <div class="phone-vr">
            <div class="phone-vr-circle-fill"></div>
            <div class="phone-vr-img-circle"><span><img src="<?= APP_BASE_PATH ?>/assets/images/zalo.png" alt="zalo"></span></div>
        </div>
    </a>
</div>
</div>
<div style="background:rgb(29, 24, 24);" class="ws-text-white ws-py-10">
    <div class="ws-px-4 md:ws-px-2 ws-mx-auto ws-max-w-7xl">
        <div class="ws-grid ws-grid-cols-12 ws-gap-6">
            <div class="ws-col-span-12 md:ws-col-span-4 lg:ws-col-span-3">
                <div class="ws-overflow-hidden ws-select-none ws-h-12 ws-mb-3" style="aspect-ratio:10 / 3;"><img src="<?= $db->site('logo') ?>" onerror="this.setAttribute('data-error', 1)" class="ws-select-none ws-rounded-lg ws-w-full ws-h-12 ws-mb-3"></div>
                <p class="ws-font-medium ws-text-sm ws-leading-6 ws-mb-3"><?= $db->site('title') ?></p>
                <div class="ws-text-sm ws-text-red-500 ws-font-bold ws-my-1"> HỆ THỐNG BÁN ACC TỰ ĐỘNG ĐẢM BẢO UY TÍN VÀ CHẤT LƯỢNG. </div>
                <p class="ws-text-sm ws-text-zinc-300 ws-mb-3 ws-leading-6"> Chúng tôi luôn lấy uy tín đặt trên hàng đầu đối với khách hàng, hy vọng chúng tôi sẽ được phục vụ các bạn. Cám ơn! </p>
                <p class="ws-leading-7"><a href="/policy" class="ws-block ws-text-sm ws-mb-1"><i class="ws-relative bx bxs-chevron-right" style="top:1px;"></i> Chính sách bảo mật</a><a href="/faq" class="ws-block ws-text-sm"><i class="ws-relative bx bxs-chevron-right" style="top:1px;"></i> Câu hỏi thường gặp</a></p>
            </div>
            <div class="ws-col-span-12 md:ws-col-span-3"><label class="ws-block ws-font-semibold ws-text-xl ws-block ws-mb-3">THÔNG TIN CHUNG</label>
                <div class="ws-py-2 ws-px-3 ws-bg-zinc-800 ws-text-sm ws-rounded ws-mb-2">
                    <?php foreach ($db->get_list("SELECT * FROM `posts` WHERE `footer` = 1 ORDER BY `id` ASC") as $post): ?>
                        <p class="ws-pb-2"><a href="/tin-tuc/v/<?= $post['slug'] ?>" class="hover:ws-text-red-500 ws-transition ws-duration-200"> › <span class="ws-ml-1"><?= $post['title'] ?></span></a></p>
                    <?php endforeach; ?>
                </div><br>
                <p><b class="ws-block ws-mb-1">THỜI GIAN HỖ TRỢ:</b><span class="ws-text-zinc-300 ws-text-sm"> <?= $db->site('time_support') ?> </span></p>
            </div>
            <div class="ws-col-span-12 md:ws-col-span-3"><label class="ws-block ws-font-semibold ws-text-xl ws-block ws-mb-3">DỊCH VỤ GAME</label>
                <div class="ws-py-2 ws-px-3 ws-bg-zinc-800 ws-text-sm ws-rounded">
                    <?php foreach ($db->get_list("SELECT * FROM `subcategory` WHERE `status` = 1 ORDER BY `id` DESC LIMIT 10") as $subcate) :
                        $sub_detail = json_decode($subcate['detail'], true);
                    ?>
                        <p class="ws-pb-2"><a href="/tai-khoan/<?= $subcate['type_category'] ?>" class="hover:ws-text-red-500 ws-transition ws-duration-200"> › <span class="ws-ml-1"><?= $sub_detail['name_product'] ?></span></a></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="ws-col-span-12 md:ws-col-span-3 lg:ws-col-span-3">
                <div>
                    <div class="ws-font-semibbold ws-text-white ws-text-xl ws-mb-2">
                        <h3>THÔNG TIN LIÊN HỆ</h3>
                    </div>
                    <p class="ws-mb-1"><i style="top:1px;" class="ws-relative bx bxs-chevron-right"></i> Facebook Admin: <a class="ws-text-yellow-400 hover:ws-text-red-600" href="<?= $db->site('facebook') ?>" target="_blank"> <?= $db->site('facebook') ?></a></p>
                    <p class="ws-mb-1"><i style="top:1px;" class="ws-relative bx bxs-chevron-right"></i> Telegram: <a class="ws-text-yellow-400 hover:ws-text-red-600" href="<?= $db->site('telegram') ?>" target="_blank"> <?= $db->site('telegram') ?></a></p>
                    <p class="ws-mb-1"><i style="top:1px;" class="ws-relative bx bxs-chevron-right"></i> Email: <span class="ws-text-yellow-400 hover:ws-text-red-600"> <?= $db->site('email') ?></span></p>
                    <p class="ws-mb-1"><i style="top:1px;" class="ws-relative bx bxs-chevron-right"></i> SĐT/Zalo Hỗ Trợ 24/24: <a href="tel:<?= $db->site('hotline') ?>" class="ws-inline-block ws-text-yellow-400 hover:ws-text-red-600"><?= $db->site('hotline') ?> </a></p>

                </div>
                <div class="ws-mt-4">
                    <div class="ws-block ws-text-xl ws-mb-3">HỖ TRỢ KHÁCH HÀNG</div>
                    <div>
                        <div class="ws-text-sm ws-text-red-500 ws-font-bold"><a href="<?= $db->site('facebook') ?>" target="_blank"><img src="<?= APP_BASE_PATH ?>/assets/images/messenger-01.png" alt="img" class="ws-w-[15rem]"></a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="background:rgb(29, 24, 24);" class="ws-text-white ws-py-2">
    <div class="ws-mt-4 ws-border-t ws-border-zinc-800 ws-pt-2 ws-text-center"><span class="ws-text-sm">© Copyright <?= date('Y') ?> </span>
        <p><b class="ws-text-xs">Operated by <span class="ws-text-red-600"><?= strtoupper($_SERVER['SERVER_NAME']) ?></span>, All Rights Reserved - Version <?= $system['version'] ?></b></p>
    </div>
</div>
</div>
</div>
<div class="ws-fixed ws-right-[2%] lg:ws-right-[2%] ws-bottom-[30%] ws-w-[60px]">
    <button id="backToTop">
        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
            <path d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z"></path>
        </svg>
    </button>
</div>
<?php if ($db->site('status_event') == 1): ?>
    <?php if (!isset($data_user) || $data_user['gift'] == 0): ?>
        <div id="bonus_login" title="Click để nhận thưởng!">
            <img onclick="openEvent();" class="lazyLoad" src="<?= APP_BASE_PATH ?>/assets/images/lazyload.gif" data-src="<?= $db->site('img_event') ?>" width="500px">
        </div>
        <script>
            function openEvent() {
                $.ajax({
                    url: '/model/event',
                    dataType: "JSON",
                    type: 'POST',
                    data: {
                        csrf_token: csrf_token
                    },
                    success: function(response) {

                        if (response.status == "success") {
                            Swal.fire('Chúc Mừng!', response.msg, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Thất bại!', response.msg, 'error');
                        }
                    }
                });
            }
        </script>
    <?php endif; ?>
<?php endif; ?>
</body>
<script>
    $(function() {
        $("img.lazyLoad").lazyload({
            effect: "fadeIn"
        });
    });
</script>
<!-- Thêm CDN JavaScript của Swiper -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<!-- Mã JavaScript tùy chỉnh để khởi tạo Swiper -->
<script>
    var chietkhau = <?= $db->site('card_ck') ?> / 100;
    const {
        ref,
        computed
    } = Vue;

    const {
        ElInput,
        ElSelect,
        ElOption
    } = ElementPlus;
    const home = Vue.createApp({
        setup() {
            const centerDialogVisible = ref(false);
            const lastNotificationClosedTime = localStorage.getItem('lastNotificationClosedTime');

            const shouldShowNotification = () => {
                if (!lastNotificationClosedTime) return true;

                const twoHoursInMillis = 2 * 60 * 60 * 1000;
                const currentTime = new Date().getTime();
                const timeSinceLastClose = currentTime - parseInt(lastNotificationClosedTime);

                return timeSinceLastClose >= twoHoursInMillis;
            };

            const closeNotification = () => {
                const currentTime = new Date().getTime();
                localStorage.setItem('lastNotificationClosedTime', currentTime.toString());
                centerDialogVisible.value = false;
            };

            // Kiểm tra xem có nên hiển thị thông báo hay không
            if (shouldShowNotification()) {
                centerDialogVisible.value = true;
            }

            return {
                centerDialogVisible,
                shouldShowNotification,
                closeNotification
            };
        }
    });
    home.use(ElementPlus);
    home.mount('#pagehome');

    const buyacc = Vue.createApp({
        setup() {
            const centerDialogBuy = ref(false);

            const openBuyModal = () => {
                centerDialogBuy.value = true;
            };

            return {
                centerDialogBuy,
                openBuyModal
            };
        }
    });

    buyacc.use(ElementPlus);
    buyacc.mount('#buyacc');

    const thele = Vue.createApp({
        setup() {
            const centerDialogThele = ref(false);

            const openTheleModal = () => {
                centerDialogThele.value = true;
            };
            const closeThele = () => {
                centerDialogThele.value = false;
            };

            return {
                centerDialogThele,
                openTheleModal,
                closeThele
            };
        }
    });

    thele.use(ElementPlus);
    thele.mount('#thele');

    const cardpayment = Vue.createApp({
        setup() {
            const telco = ref('');
            const amount = ref('');
            const serial = ref('');
            const pin = ref('');


            const napthe = () => {
                $('#napthe').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                    true);
                $.ajax({
                    type: 'POST',
                    url: '/model/card',
                    dataType: "JSON",
                    data: {
                        csrf_token: csrf_token,
                        telco: telco.value,
                        amount: amount.value,
                        serial: serial.value,
                        pin: pin.value,
                    },
                    success: function(response) {
                        if (response.status == "success") {
                            showMessage(response.msg, 'success');
                            setTimeout("location.href = '/customer/transactions';", 1000);
                        } else {
                            showMessage(response.msg, 'error');
                        }
                        $('#napthe').html('Nạp Ngay').prop('disabled', false);
                    },
                    error: function() {
                        showMessage('Không thể xử lý', 'error');
                        $('#napthe').html('Nạp Ngay').prop('disabled', false);
                    }
                });
            };

            const discountRate = ref(chietkhau);
            const total = computed(() => {
                return amount.value ? amount.value * (1 - discountRate.value) : 0;
            });

            const formattedTotalCard = computed(() => {
                return new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(total.value);
            });



            return {
                telco,
                amount,
                serial,
                pin,
                napthe,
                total,
                formattedTotalCard
            };
        }
    });

    cardpayment.use(ElementPlus);
    cardpayment.mount('#content-week');

    const app = Vue.createApp({
        setup() {
            const telco = ref('');
            const amount = ref('');
            const serial = ref('');
            const pin = ref('');
            const login_username = ref('');
            const login_password = ref('');
            const register_email = ref('');
            const forgot_email = ref('');
            const register_password = ref('');
            const register_username = ref('');
            const centerDialogVisibleDeposit = ref(false);
            const centerDialogVisibleCard = ref(false);
            const centerDialogVisibleBank = ref(false);
            const centerDialogLogin = ref(false);
            const centerDialogRegister = ref(false);
            const centerDialogForgot = ref(false);
            const centerDialogCategory = ref(false);

            const showPassword = ref(false);
            const openCardModal = () => {
                centerDialogVisibleDeposit.value = false;
                centerDialogVisibleCard.value = true;
            };
            const openBankModal = () => {
                centerDialogVisibleDeposit.value = false;
                centerDialogVisibleBank.value = true;
            };
            const openLoginModal = () => {
                centerDialogRegister.value = false;
                centerDialogLogin.value = true;
            };
            const openRegisterModal = () => {
                centerDialogLogin.value = false;
                centerDialogRegister.value = true;
            };
            const openForgotModal = () => {
                centerDialogLogin.value = false;
                centerDialogForgot.value = true;
            };

            const showMessage = (message, type) => {
                ElementPlus.ElNotification({
                    title: "Thông báo",
                    message: message,
                    type: type,
                });
            };
            const togglePasswordVisibility = () => {
                showPassword.value = !showPassword.value;
            };
            const copyToClipboard = (text) => {
                navigator.clipboard.writeText(text).then(() => {
                    showMessage('Đã sao chép thành công: ' + text, 'success');
                });
            };

            const napthe = () => {
                $('#napthe').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                    true);
                $.ajax({
                    type: 'POST',
                    url: '/model/card',
                    dataType: "JSON",
                    data: {
                        csrf_token: csrf_token,
                        telco: telco.value,
                        amount: amount.value,
                        serial: serial.value,
                        pin: pin.value,
                    },
                    success: function(response) {
                        if (response.status == "success") {
                            showMessage(response.msg, 'success');
                        } else {
                            showMessage(response.msg, 'error');
                        }
                        $('#napthe').html('Nạp Thẻ').prop('disabled', false);
                    },
                    error: function() {
                        showMessage('Không thể xử lý', 'error');
                        $('#napthe').html('Nạp Thẻ').prop('disabled', false);
                    }
                });
            };
            const Login = () => {
                $('#btnLogin').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                    true);
                $.ajax({
                    url: "/model/login",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        csrf_token: csrf_token,
                        username: login_username.value,
                        password: login_password.value
                    },
                    success: function(respone) {
                        if (respone.status == 'success') {
                            showMessage(respone.msg, 'success');
                            setTimeout("location.href = '';", 1000);
                        } else {
                            showMessage(respone.msg, 'error');
                        }
                        $('#btnLogin').html('Đăng Nhập').prop('disabled', false);
                    },
                    error: function() {
                        showMessage('Không thể xử lý', 'error');
                        $('#btnLogin').html('Đăng Nhập').prop('disabled', false);
                    }

                });
            };
            const Register = () => {
                $('#btnRegister').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                    true);
                $.ajax({
                    url: "/model/register",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        csrf_token: csrf_token,
                        username: register_username.value,
                        email: register_email.value,
                        password: register_password.value
                    },
                    success: function(respone) {
                        if (respone.status == 'success') {
                            showMessage(respone.msg, 'success');
                            setTimeout("location.href = '';", 1000);
                        } else {
                            showMessage(respone.msg, 'error');
                        }
                        $('#btnRegister').html('Đăng Ký').prop('disabled', false);
                    },
                    error: function() {
                        showMessage('Không thể xử lý', 'error');
                        $('#btnRegister').html('Đăng Ký').prop('disabled', false);
                    }

                });
            };
            const Forgot = () => {
                $('#btnForgot').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
                    true);
                $.ajax({
                    url: "/model/forgotpassword",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        csrf_token: csrf_token,
                        email: forgot_email.value
                    },
                    success: function(respone) {
                        if (respone.status == 'success') {
                            showMessage(respone.msg, 'success');
                            setTimeout("location.href = '';", 1000);
                        } else {
                            showMessage(respone.msg, 'error');
                        }
                        $('#btnForgot').html('Xác Thực').prop('disabled', false);
                    },
                    error: function() {
                        showMessage('Không thể xử lý', 'error');
                        $('#btnForgot').html('Xác Thực').prop('disabled', false);
                    }

                });
            };
            const discountRate = ref(chietkhau);
            const total = computed(() => {
                return amount.value ? amount.value * (1 - discountRate.value) : 0;
            });

            const formattedTotalCard = computed(() => {
                return new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(total.value);
            });


            window.showMessage = showMessage;

            return {
                centerDialogVisibleDeposit,
                centerDialogVisibleCard,
                centerDialogVisibleBank,
                centerDialogLogin,
                centerDialogRegister,
                centerDialogForgot,
                centerDialogCategory,
                openCardModal,
                openBankModal,
                openLoginModal,
                openForgotModal,
                openRegisterModal,
                showMessage,
                telco,
                amount,
                serial,
                pin,
                napthe,
                login_username,
                login_password,
                register_email,
                register_username,
                register_password,
                forgot_email,
                Login,
                Register,
                Forgot,
                showPassword,
                togglePasswordVisibility,
                copyToClipboard,
                total,
                formattedTotalCard
            };
        }
    });

    app.use(ElementPlus);
    // app.component(ElInput.name, ElInput);
    // app.component(ElSelect.name, ElSelect);
    // app.component(ElOption.name, ElOption);
    app.mount('#header');
</script>
<script src="<?= APP_BASE_PATH ?>/assets/js/custom.js?v=<?= time() ?>"></script>

</html>