<html lang="en" style="overflow-x: hidden">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?></title>
    <meta name="title" content="<?= $db->site('title') ?>">
    <meta name="keywords" content="<?= $db->site('keywords') ?>">
    <meta name="description" content="<?= $db->site('description') ?>">

    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= DOMAIN ?>">
    <meta property="og:title" content="<?= $db->site('title') ?>">
    <meta property="og:description" content="<?= $db->site('description') ?>">
    <meta property="og:image" content="<?= DOMAIN . $db->site('anhbia') ?>">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= DOMAIN ?>">
    <meta property="twitter:title" content="<?= $db->site('title') ?>">
    <meta property="twitter:description" content="<?= $db->site('description') ?>">
    <meta property="twitter:image" content="<?= DOMAIN . $db->site('anhbia') ?>">

    <meta name="author" content="<?= $db->site('author') ?>">
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/assets/css/styles.css?v=<?= time() ?>">
    <link rel="icon" href="<?= DOMAIN . $db->site('favicon') ?>" type="image/x-icon" />
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/assets/css/style2.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/assets/css/ant.css" />
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/assets/css/ant2.css" />
    <link rel="stylesheet" href="<?= APP_BASE_PATH ?>/assets/css/flatpickr.min.css">
    <script src="<?= APP_BASE_PATH ?>/assets/js/jquery.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/lazyload@2.0.0-rc.2/lazyload.js"></script>
    <script src="<?= APP_BASE_PATH ?>/assets/js/vue.global.js?v=<?= time() ?>"></script>
    <script src="<?= APP_BASE_PATH ?>/assets/js/index.full.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script>
        var csrf_token = "<?= generate_csrf_token() ?>";
        window.APP_BASE_PATH = <?= json_encode(APP_BASE_PATH) ?>;
        window.appUrl = function(path) {
            if (!path) {
                return window.APP_BASE_PATH || '/';
            }
            if (/^(https?:)?\/\//i.test(path)) {
                return path;
            }
            var normalizedPath = path.charAt(0) === '/' ? path : '/' + path;
            var base = (window.APP_BASE_PATH || '').replace(/\/+$/, '');
            if (!base) {
                return normalizedPath;
            }
            if (normalizedPath === base || normalizedPath.indexOf(base + '/') === 0) {
                return normalizedPath;
            }
            return base + normalizedPath;
        };
    </script>
    <style>
        .is-visible {
            display: block !important;
        }

        .out {
            display: none !important;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .overflow-auto {
            overflow: auto;
        }

        .ant-table-wrapper {
            overflow-x: auto;
        }

        .ant-table-cell {
            white-space: nowrap;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            border-bottom: 1px solid #ebeef5;
            text-align: left;
            padding: 8px;
        }

        .table td {
            padding: 8px;
            text-align: left;
        }

        @media (max-width: 768px) {

            .table th,
            .table td {
                font-size: 12px;
            }
        }

        .el-tabs__item.is-active {
            border-bottom: 2px solid red;
            width: fit-content;
        }

        .voucher {
            color: #929292;
            border-color: #929292;
            font-size: 10px !important;
            cursor: default;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            background-size: 105% 80% !important;
            background-position: center !important;
            background-repeat: repeat;
        }

        .ws-new-1 {
            color: #fff !important;
            border-color: hsla(0, 0%, 57.3%, 0) !important;
            background: url(<?= APP_BASE_PATH ?>/assets/images/voucher3.png);
        }
    </style>
    <style>
        .swiper-button-next,
        .swiper-button-prev {
            font-family: swiper-icons !important;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgb(255 255 255 / 47%);
            position: absolute;
            top: 55%;

            transform: translateY(-50%);
            z-index: 10;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .swiper:hover .swiper-button-next,
        .swiper:hover .swiper-button-prev {
            opacity: 1;
        }

        .swiper-button-next::after,
        .swiper-button-prev::after {
            content: 'next';
            font-size: 20px;
            color: white;
        }

        .swiper-button-prev::after {
            transform: rotate(180deg);
        }

        @media (max-width: 768px) {

            .swiper-button-next,
            .swiper-button-prev {
                font-family: swiper-icons !important;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                background: rgb(255 255 255 / 47%);
                position: absolute;
                top: 65%;
                bottom: 50%;
                transform: translateY(-50%);
                z-index: 10;
                cursor: pointer;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .swiper-button-next::after,
            .swiper-button-prev::after {
                content: 'next';
                font-size: 15px;
                color: white;
            }
        }

        #bonus {
            position: fixed;
            bottom: 15px;
            left: 15px;
            width: 13%;
            z-index: 1000;
            cursor: pointer;
        }

        #bonus img {
            width: 100%;
        }

        #bonus_login {
            display: block;
            position: fixed;
            bottom: 85px;
            left: 15px;
            width: 13%;
            z-index: 1000;
            cursor: pointer;
        }

        #bonus_login img {
            width: 100%;
        }

        .mobile {
            width: 30% !important;
        }

        @media only screen and (max-width: 640px) {
            #bonus_login {
                width: 40% !important;
            }

            #bonus {
                width: 40% !important;
            }
        }

        #bonusModal .modal-body p,
        #bonusModal .modal-body b {
            display: inline;
            color: #000
        }
    </style>
</head>

<body style="max-width: 100%;" class="ws-bg-zinc-100">
    <div>
        <div>
            <div>
                <div style="z-index:999;" class="ws-bg-white ws-sticky ws-top-0 ws-border-b" id="header">
                    <div class="ws-flex ws-justify-between ws-items-center md:ws-items-start ws-py-1 md:ws-py-2 ws-px-3 md:ws-px-2 ws-mx-auto ws-max-w-7xl">
                        <span class="ws-inline-flex ws-items-center ws-flex-1">
                            <a href="/" class="ws-w-38"><img src="<?= $db->site('logo') ?>" class="ws-h-12" alt="Shop Acc CF|Shop Acc Tốc Chiến|Shop Acc TFT|Shop Acc LMHT|Shop Acc LQ"></a>
                            <div class="md:ws-block ws-text-zinc-800 ws-font-semibold ws-text-sm ws-hidden ws-ml-5 ws-w-[70%] ws-mr-4">
                                <a href="/" class="ws-inline-block ws-py-1 ws-mr-4">TRANG CHỦ</a>
                                <span class="ws-cursor-pointer ws-inline-block ws-py-1 ws-mr-4" @click="centerDialogCategory = true">DANH MỤC GAME <i class="ws-ml-1 bx bx-chevron-down"></i></span>
                                <?php if ($db->site('status_ref') == 1) : ?>
                                    <el-popover placement="bottom" :width="200" trigger="hover">
                                        <template #reference>
                                            <span class="ws-cursor-pointer ws-inline-block ws-py-1 ws-mr-4 el-tooltip__trigger el-tooltip__trigger">TIẾP THỊ LIÊN KẾT <i class="ws-ml-1 bx bx-chevron-down"></i></span>
                                        </template>
                                        <div>
                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliates">
                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Thống kê
                                            </a>
                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliate/history">
                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Lịch sử hoa hồng
                                            </a>
                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliate/withdraw">
                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Rút tiền
                                            </a>
                                        </div>
                                    </el-popover>
                                <?php endif; ?>
                                <!-- <el-span class="ws-inline-block ws-cursor-pointer ws-py-1 ws-mr-4" @click="<?= $user ? "centerDialogVisibleDeposit = true" : "openLoginModal" ?>">
                                    NẠP TIỀN
                                </el-span> -->
                                <a href="/tin-tuc" class="ws-inline-block ws-py-1 ws-mr-4">
                                    <h2>TIN TỨC</h2>
                                </a>
                            </div>
                        </span>
                        <span class="md:ws-flex ws-hidden ws-py-1 ws-flex-0 ws-items-center ws-justify-end">
                            <span class="ws-cursor-pointer ws-bg-gradient-to-l ws-from-red-500 ws-to-pink-500 ws-text-white ws-px-3 ws-h-9 ws-rounded-lg ws-flex ws-justify-center ws-items-center ws-rounded ws-mr-2 md:ws-mr-4" @click="<?= $user ? "centerDialogVisibleDeposit = true" : "openLoginModal" ?>"><i class="ws-text-xl bx bxs-dollar-circle"></i><span class="ws-hidden lg:ws-inline-block ws-ml-1 ws-text-sm ws-font-semibold">Nạp tiền</span></span>
                            <el-popover placement="bottom" :width="300" trigger="hover">
                                <template #reference>
                                    <a href="javascript:" class="ws-h-9 ws-w-10 ws-rounded ws-flex ws-justify-center ws-items-center ws-text-red-600 ws-mr-4"><i class="ws-text-2xl bx bx-bell"></i></a>
                                </template>
                                <div>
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
                                        <p>Chưa có thông báo nào</p>
                                    </div>
                                </div>
                            </el-popover>
                        </span>
                        <?php if (!$user) : ?>
                            <span class="md:ws-flex ws-hidden ws-py-1 ws-flex-0 ws-items-center ws-justify-end">
                                <span class="ws-text-red-600 ws-cursor-pointer ws-h-9 ws-rounded ws-flex ws-justify-center ws-items-center ws-rounded" @click="openLoginModal"><i class="ws-flex ws-items-center ws-text-xl bx bxs-user ws-border ws-py-1.5 ws-rounded-lg ws-px-1.5"></i><span class="ws-hidden lg:ws-inline-block ws-ml-2 ws-text-sm ws-font-semibold"> Đăng nhập / Đăng ký</span></span>
                            </span>
                            <span class="ws-inline-flex md:ws-hidden ws-flex-0 ws-items-center ws-justify-end">
                                <button aria-disabled="false" @click="openLoginModal" type="button" class="el-button el-button--primary" p="">
                                    <span class=""><span class="md:ws-hidden ws-text-sm ws-font-semibold">Đăng
                                            nhập</span></span>
                                </button>

                            </span>
                        <?php else : ?>
                            <span class="md:ws-flex ws-hidden ws-py-1 ws-flex-0 ws-items-center ws-justify-end">
                                <el-popover placement="bottom" :width="220" trigger="click">
                                    <template #reference>
                                        <a class="ws-py-1 ws-h-9 ws-rounded ws-cursor-pointer ws-flex ws-justify-center ws-items-center el-tooltip__trigger el-tooltip__trigger">
                                            <div class="ws-flex ws-items-center"><img src="<?= APP_BASE_PATH ?>/assets/images/avt.png" class="ws-h-9 ws-rounded-full">
                                                <div class="ws-mr-2 ws-ml-1.5 ws-inline-block">
                                                    <p class="ws-text-sm ws-truncate ws-w-[5.4rem] ws-font-medium ws-text-black">
                                                        <small><?= $data_user['provider'] == 'google' ? $data_user['name'] : $data_user['username'] ?></small>
                                                    </p>
                                                    <p class="ws-text-red-500 ws-relative ws-text-xs ws-font-bold"><span class="ws-ml-0 ws-text-red-600"><?= format_cash($data_user['money']) ?>
                                                            <small>đ</small></span></p>
                                                </div><i class="ws-relative ws-top-[-1px] bx bx-caret-down"></i>
                                            </div>
                                        </a>
                                    </template>
                                    <div>
                                        <div class="ws-text-zinc-800 ws-px-1">
                                            <div class="ws-leading-6">
                                                <div class="ws-border-b ws-border-gray-100 ws-text-zinc-800 ws-mb-2 ws-pb-2">
                                                    <div class="ws-relative ws-leading-6">
                                                        <p class="ws-text-sm"><b>ID:</b> <?= $data_user['id'] ?></p>
                                                        <p class="ws-text-sm"><b>Số dư: </b><span class="ws-text-red-600 ws-font-bold"><?= format_cash($data_user['money']) ?>
                                                                <small>đ</small></span></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ws--mx-2">
                                                <?php if ($data_user['level'] == 'admin') : ?>
                                                    <a target="_blank" href="/cpanel/home" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium">Admin
                                                        Panel</a>
                                                <?php endif; ?>
                                                <?php if ($data_user['ctv'] == 1) : ?>
                                                    <a href="/ctv/home" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium">CTV
                                                        Panel</a>
                                                <?php endif; ?>
                                                <a href="/customer/profile" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium">Quản
                                                    lý tài khoản</a>
                                                <label class="ws-mt-2 ws-block ws-text-xs ws-font-bold ws-text-red-600 ws-px-2"><small>LỊCH
                                                        SỬ</small></label>
                                                <a href="/customer/transactions" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Lịch sử
                                                    nạp tiền</a>
                                                <a href="/customer/orders/items" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Lịch sử
                                                    mua vật phẩm</a>
                                                <a href="/customer/wishlists" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Giỏ hàng đã thêm</a>
                                                <a href="/customer/nicks" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Mua tài
                                                    khoản (nick)</a>
                                                <a href="/customer/minigames" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Minigame đã chơi</a>
                                                <label class="ws-mt-2 ws-block ws-text-xs ws-font-bold ws-text-red-600 ws-px-2"><small>DỊCH
                                                        VỤ</small></label>

                                                <?php if ($db->site('status_ref') == 1) : ?>
                                                    <el-popover :width="180" trigger="hover" ref="popover" placement="left">
                                                        <template #reference>
                                                            <a href="javascript:" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Tiếp thị liên kết</a>
                                                        </template>
                                                        <div>
                                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliates">
                                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Thống kê
                                                            </a>
                                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliate/history">
                                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Lịch sử hoa hồng
                                                            </a>
                                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliate/withdraw">
                                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Rút tiền
                                                            </a>
                                                        </div>
                                                    </el-popover>
                                                <?php endif; ?>
                                                <a href="/customer/services" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Đơn cày
                                                    thuê</a>
                                                <label class="ws-mt-2 ws-block ws-text-xs ws-font-bold ws-text-red-600 ws-px-2"><small>KHÁC</small></label>
                                                <a class="ws-cursor-pointer ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium" href="/customer/withdraws"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Rút vật phẩm</a>
                                                <a class="ws-cursor-pointer ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium" href="/logout"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Đăng
                                                    xuất</a>
                                            </div>
                                        </div>
                                    </div>
                                </el-popover>
                            </span>
                            <span class="ws-inline-flex md:ws-hidden ws-flex-0 ws-items-center ws-justify-end">

                                <el-popover placement="bottom" :width="300" trigger="hover">
                                    <template #reference>
                                        <a href="javascript:" class="ws-h-9 ws-w-10 ws-rounded ws-flex ws-justify-center ws-items-center ws-text-red-600">
                                            <div class="el-badge"><i class="ws-text-2xl bx bx-bell"></i><sup class="el-badge__content el-badge__content--danger is-fixed is-dot"></sup></div>
                                        </a>
                                    </template>
                                    <div>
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
                                            <p>Chưa có thông báo nào</p>
                                        </div>
                                    </div>
                                </el-popover>
                                <span class="md:ws-hidden ws-cursor-pointer ws-text-xs ws-bg-gradient-to-l ws-from-red-500 ws-to-pink-500 ws-text-white ws-px-3 ws-h-9 ws-flex ws-justify-center ws-items-center ws-rounded ws-ml-2" @click="<?= $user ? "centerDialogVisibleDeposit = true" : "openLoginModal" ?>"><i class="ws-text-lg bx bxs-dollar-circle"></i><span class="ws-ml-1 ws-font-semibold">Nạp tiền</span></span>
                                <el-popover placement="bottom" :width="220" trigger="click">
                                    <template #reference>
                                        <span class="ws-cursor-pointer ws-ml-2 ws-h-9 ws-w-10 ws-bg-red-50 ws-rounded ws-flex ws-justify-center ws-items-center ws-text-red-600 el-tooltip__trigger el-tooltip__trigger"><i class="ws-text-2xl bx bx-menu"></i></span>
                                    </template>
                                    <div>
                                        <div class="ws-text-zinc-800 ws-px-1">
                                            <div class="ws-leading-6">
                                                <div class="ws-border-b ws-border-gray-100 ws-text-zinc-800 ws-mb-2 ws-pb-2">
                                                    <div class="ws-relative ws-leading-6">
                                                        <p class="ws-text-sm"><b>ID:</b> <?= $data_user['id'] ?></p>
                                                        <p class="ws-text-sm"><b>Số dư: </b><span class="ws-text-red-600 ws-font-bold"><?= format_cash($data_user['money']) ?>
                                                                <small>đ</small></span></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ws--mx-2">
                                                <?php if ($data_user['level'] == 'admin') : ?>
                                                    <a href="/cpanel/home" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium">Admin
                                                        Panel</a>
                                                <?php endif; ?>
                                                <?php if ($data_user['ctv'] == 1) : ?>
                                                    <a href="/ctv/home" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium">CTV
                                                        Panel</a>
                                                <?php endif; ?>
                                                <a href="/customer/profile" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium">Quản
                                                    lý tài khoản</a>
                                                <label class="ws-mt-2 ws-block ws-text-xs ws-font-bold ws-text-red-600 ws-px-2"><small>LỊCH
                                                        SỬ</small></label>
                                                <a href="/customer/transactions" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Lịch sử
                                                    nạp tiền</a>
                                                <a href="/customer/orders/items" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Lịch sử
                                                    mua vật phẩm</a>
                                                <a href="/customer/wishlists" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Giỏ hàng đã thêm</a>
                                                <a href="/customer/nicks" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Mua tài
                                                    khoản (nick)</a>
                                                <a href="/customer/minigames" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Minigame đã chơi</a>
                                                <label class="ws-mt-2 ws-block ws-text-xs ws-font-bold ws-text-red-600 ws-px-2"><small>DỊCH
                                                        VỤ</small></label>
                                                <?php if ($db->site('status_ref') == 1) : ?>
                                                    <el-popover :width="180" trigger="hover" ref="popover" placement="left">
                                                        <template #reference>
                                                            <a href="javascript:" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Tiếp thị liên kết</a>
                                                        </template>
                                                        <div>
                                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliates">
                                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Thống kê
                                                            </a>
                                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliate/history">
                                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Lịch sử hoa hồng
                                                            </a>
                                                            <a class="ws-text-sm hover:ws-bg-zinc-100 ws-text-zinc-800 ws-rounded ws-py-2 ws-pl-1 ws-px-3 ws-block ws-whitespace-no-wrap" href="/affiliate/withdraw">
                                                                <i class="ws-relative bx bxs-chevron-right" style="top: 1.5px;"></i> Rút tiền
                                                            </a>
                                                        </div>
                                                    </el-popover>
                                                <?php endif; ?>
                                                <a href="/customer/services" class="ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Đơn cày
                                                    thuê</a>
                                                <label class="ws-mt-2 ws-block ws-text-xs ws-font-bold ws-text-red-600 ws-px-2"><small>KHÁC</small></label>
                                                <a class="ws-cursor-pointer ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium" href="/customer/withdraws"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Rút vật phẩm</a>
                                                <a class="ws-cursor-pointer ws-py-2 ws-px-2 ws-block hover:ws-bg-zinc-100 ws-rounded ws-font-medium" href="/logout"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Đăng
                                                    xuất</a>
                                            </div>
                                        </div>
                                    </div>
                                </el-popover>

                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="md:ws-hidden ws-border-t ws-bg-white ws-fixed ws-bottom-0 ws-flex ws-justify-between ws-bottom-0 ws-left-0 ws-right-0 ws-items-center ws-py-2 ws-px-1" style="z-index: 999;">
                        <a href="/" class="ws-inline-flex ws-flex-col ws-justify-center ws-text-center ws-px-2 ws-rounded ws-relative ws-text-red-600">
                            <i class="ws-text-2xl bx bx-home-circle ws-absolute ws-left-[8px] ws-top-0 ws-w-[3.7rem]"></i>
                            <span class="ws-font-bold ws-text-sm ws-block ws-mt-6"><small>Trang chủ</small></span>
                        </a>
                        <span class="ws-cursor-pointer ws-inline-flex ws-flex-col ws-justify-center ws-text-center ws-px-2 ws-rounded ws-text-zinc-700 ws-relative" @click="centerDialogCategory = true">
                            <i class="ws-text-2xl bx bx-category ws-absolute ws-left-[7px] ws-top-0 ws-w-[3.7rem]"></i>
                            <span class="ws-font-bold ws-text-sm ws-block ws-mt-6"><small>Danh mục</small></span>
                        </span>
                        <a href="/tin-tuc" class="ws-cursor-pointer ws-inline-flex ws-flex-col ws-justify-center ws-text-center ws-px-2 ws-rounded ws-text-zinc-700 ws-relative">
                            <i class="ws-text-2xl bx bx-detail ws-absolute ws-left-[-1.9px] ws-top-0 ws-w-[3.7rem]"></i>
                            <span class="ws-font-bold ws-text-sm ws-block ws-mt-6"><small>Tin tức</small></span>
                        </a>
                        <span @click="<?= $user ? "centerDialogVisibleDeposit = true" : "openLoginModal" ?>" class="ws-cursor-pointer ws-inline-flex ws-flex-col ws-justify-center ws-text-center ws-px-2 ws-rounded ws-text-zinc-700 ws-relative el-tooltip__trigger el-tooltip__trigger">
                            <i class="ws-text-2xl bx bx-wallet-alt ws-absolute ws-left-[1.4px] ws-top-0 ws-w-[3.7rem]"></i>
                            <span class="ws-font-bold ws-text-sm ws-block ws-mt-6"><small>Nạp tiền</small></span>
                        </span>
                        <a <?= $user ? 'href="/customer/profile"' : '@click="openLoginModal"' ?> class="ws-cursor-pointer ws-px-2 ws-rounded ws-relative ws-text-zinc-700">
                            <span class="ws-inline-flex ws-flex-col ws-justify-center ws-text-center">
                                <i class="ws-text-2xl bx bx-user ws-absolute ws-left-[6px] ws-top-0 ws-w-[3.7rem]"></i>
                                <span class="ws-font-bold ws-text-sm ws-block ws-mt-6"><small>Tài khoản</small></span>
                            </span>
                        </a>
                    </div>
                    <el-dialog v-model="centerDialogCategory" title="Danh mục game" width="500" :center="true" :scrollable="true">
                        <div class="ws-gap-2 ws-grid ws-grid-cols-12">
                            <?php foreach ($db->get_list("SELECT * FROM `subcategory` WHERE `status` = 1 ORDER BY `id` DESC") as $subcate) :
                                $sub_detail = json_decode($subcate['detail'], true);
                            ?>
                                <div class="ws-col-span-6 lg:ws-col-span-4"><a class="ws-text-sm ws-bg-white ws-font-semibold ws-text-gray-200 hover:ws-bg-red-600 hover:ws-text-white ws-block ws-whitespace-no-wrap" href="/tai-khoan/<?= $subcate['type_category'] ?>"><img src="<?= DOMAIN . '/' . $sub_detail['thumb']; ?>" class="ws-w-full ws-h-24 lg:ws-h-30">
                                        <div class="ws-bg-red-600 ws-mt-1 ws-px-1">
                                            <p class="ws-truncate ws-text-white ws-py-1 ws-uppercase">
                                                <?= $sub_detail['name_product'] ?></p>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </el-dialog>
                    <el-dialog v-model="centerDialogLogin" width="400" :center="true">
                        <div class="ws-auth">
                            <div class="ws-max-w-sm ws-mx-auto"><span class="ws-mb-4 ws-text-center ws-block ws-font-semibold ws-text-black ws-text-lg">ĐĂNG
                                    NHẬP TÀI
                                    KHOẢN</span></div>
                            <div class="ws-max-w-sm ws-mx-auto ws-text-zinc-700">
                                <form class="el-form el-form--default el-form--label-top">
                                    <div class="el-form-item is-required asterisk-left">
                                        <label class="el-form-item__label">Tên tài khoản</label>
                                        <el-input v-model="login_username" type="text" size="large" placeholder="Tài khoản" id="login-username"></el-input>
                                    </div>
                                    <div class="el-form-item is-required asterisk-left"><label class="el-form-item__label">Mật khẩu</label>
                                        <el-input v-model="login_password" size="large" placeholder="Mật khẩu" id="login-password" :type="showPassword ? 'text' : 'password'">
                                            <template #suffix>
                                                <el-icon @click="togglePasswordVisibility" class="cursor-pointer">
                                                    <svg v-if="showPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24">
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
                                    <div class="ws-text-right ws-mb-4">
                                        <a role="button" @click="openForgotModal" class="ws-text-sm ws-text-red-500 hover:ws-underline">Quên mật khẩu?</a>
                                    </div>
                                    <button @click="Login" id="btnLogin" type="button" class="el-button el-button--primary el-button--large ws-w-full ws-font-extrabold">
                                        <span class="">Đăng nhập</span>
                                    </button>
                                </form>
                                <button aria-disabled="false" type="button" class="el-button el-button--large is-plain ws-w-full ws-mt-4 ws-font-extrabold" @click="openRegisterModal">
                                    <span class="">Đăng ký tài khoản</span>
                                </button>
                            </div>
                            <?php if ($db->site('status_login_google') == 1) : ?>
                                <div>
                                    <div class="el-divider el-divider--horizontal ws-font-medium" role="separator" style="--el-border-style: solid;">
                                        <div class="el-divider__text is-center"><span class="ws-text-zinc-500">hoặc</span>
                                        </div>
                                    </div><a href="/login/google" class="ws-bg-red-500 ws-text-white ws-relative ws-pl-8 ws-rounded ws-h-10 ws-px-3 ws-font-semibold ws-w-full ws-flex ws-items-center ws-justify-center ws-my-2"><i class="bx bxl-google ws-text-2xl ws-mr-2"></i><span class="ws-inline-block ws-relative ws-top-[-1px]"> Đăng nhập bằng Google
                                        </span></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </el-dialog>
                    <el-dialog v-model="centerDialogRegister" width="400" :center="true">
                        <div class="ws-auth">
                            <div class="ws-max-w-sm ws-mx-auto"><span class="ws-mb-4 ws-text-center ws-block ws-font-semibold ws-text-black ws-text-lg">ĐĂNG
                                    KÝ TÀI
                                    KHOẢN</span></div>
                            <div class="ws-max-w-sm ws-mx-auto">
                                <div class="el-form el-form--default el-form--label-top tw-px-2 md:tw-px-0">
                                    <div class="el-form-item is-required asterisk-left"><label for="register-email" class="el-form-item__label">Địa chỉ email</label>
                                        <el-input v-model="register_email" type="email" size="large" placeholder="Địa chỉ email" id="register-email"></el-input>
                                    </div>
                                    <div class="el-form-item is-required asterisk-left"><label for="register-username" class="el-form-item__label">Tên tài khoản</label>
                                        <el-input v-model="register_username" type="text" size="large" placeholder="Tên tài khoản" id="register-username"></el-input>
                                    </div>
                                    <div class="el-form-item is-required asterisk-left"><label for="register-password" class="el-form-item__label">Mật khẩu</label>
                                        <el-input v-model="register_password" type="password" size="large" placeholder="Mật khẩu" id="register-password"></el-input>
                                    </div>
                                    <button type="button" @click="Register" id="btnRegister" class="el-button el-button--primary el-button--large ws-w-full ws-font-bold">Đăng
                                        ký</button>
                                </div><button aria-disabled="false" type="button" class="el-button el-button--large is-plain ws-w-full ws-mt-4 ws-font-extrabold" @click="openLoginModal"><span class="">Đăng nhập tài khoản</span></button>
                            </div>
                            <?php if ($db->site('status_login_google') == 1) : ?>
                                <div>
                                    <div class="el-divider el-divider--horizontal ws-font-medium" role="separator" style="--el-border-style: solid;">
                                        <div class="el-divider__text is-center"><span class="ws-text-zinc-500">hoặc</span>
                                        </div>
                                    </div><a href="/login/google" class="ws-bg-red-500 ws-text-white ws-relative ws-pl-8 ws-rounded ws-h-10 ws-px-3 ws-font-semibold ws-w-full ws-flex ws-items-center ws-justify-center ws-my-2"><i class="bx bxl-google ws-text-2xl ws-mr-2"></i><span class="ws-inline-block ws-relative ws-top-[-1px]"> Đăng nhập bằng Google
                                        </span></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </el-dialog>

                    <el-dialog v-model="centerDialogForgot" width="400" :center="true">
                        <div class="ws-auth">
                            <div class="ws-max-w-sm ws-mx-auto"><span class="ws-mb-4 ws-text-center ws-block ws-font-semibold ws-text-black ws-text-lg">ĐĂNG
                                    QUÊN MẬT KHẨU</span></div>
                            <div class="ws-max-w-sm ws-mx-auto">
                                <div class="el-form el-form--default el-form--label-top tw-px-2 md:tw-px-0">
                                    <div class="el-form-item is-required asterisk-left"><label for="forgot-email" class="el-form-item__label">Địa chỉ email</label>
                                        <el-input v-model="forgot_email" type="email" size="large" placeholder="Địa chỉ email" id="forgot-email"></el-input>
                                    </div>

                                    <button type="button" @click="Forgot" id="btnForgot" class="el-button el-button--primary el-button--large ws-w-full ws-font-bold">Xác Thực</button>
                                </div>
                            </div>
                        </div>
                    </el-dialog>

                    <el-dialog v-model="centerDialogVisibleDeposit" title="Chọn phương thức nạp tiền" width="400" :center="true">
                        <div class="ws-max-w-sm ws-mx-auto ws-text-zinc-700">
                            <div class="ws-py-3 ws-px-2 ws-cursor-pointer hover:ws-bg-zinc-100 ws-rounded">
                                <div class="ws-flex ws-items-center" plain @click="openCardModal"><img src="<?= APP_BASE_PATH ?>/assets/images/card2.png" class="ws-h-12 ws-mr-3">
                                    <div><label class="ws-font-bold ws-text-black ws-text-base">Nạp thẻ cào
                                            (Card)</label>
                                        <p class="ws-text-sm">Viettel, Vinaphone, Mobifone.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ws-border-b ws-border-dashed ws-my-1"></div>
                            <div class="ws-py-3 ws-px-2 ws-cursor-pointer hover:ws-bg-zinc-100 ws-rounded">
                                <div class="ws-flex ws-items-center" plain @click="openBankModal"><img src="<?= APP_BASE_PATH ?>/assets/images/bank.png" class="ws-h-12 ws-mr-3">
                                    <div><label class="ws-font-bold ws-text-black ws-text-base">Ngân hàng (Bank
                                            ATM)</label>
                                        <p class="ws-text-sm">Tự động 24/7</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <template #footer>
                            <div class="dialog-footer">
                                <el-button type="primary" @click="centerDialogVisibleDeposit = false">Đóng</el-button>
                            </div>
                        </template>

                    </el-dialog>
                    <el-dialog v-model="centerDialogVisibleCard" title="Nạp thẻ cào" width="400" :center="true">
                        <div class="ws-max-w-sm ws-mx-auto ws-text-zinc-700">
                            <form class="el-form el-form--default el-form--label-right">
                                <label for="telco" class="ws-font-semibold ws-text-black">Nhà mạng
                                    (Ưu tiên Viettel, Vinaphone)</label>
                                <div class="ws-col-span-12 md:ws-col-span-3">
                                    <el-select v-model="telco" placeholder="Nhà mạng" size="large" id="telco">
                                        <el-option label="VIETTEL" value="VIETTEL"></el-option>
                                        <el-option label="VINAPHONE" value="VINAPHONE"></el-option>
                                        <el-option label="MOBIFONE" value="MOBIFONE"></el-option>
                                        <el-option label="Vietnammobi" value="VNMOBI"></el-option>
                                        <el-option label="Zing" value="ZING"></el-option>
                                        <el-option label="Garena" value="GARENA"></el-option>
                                        <el-option label="GATE" value="GATE"></el-option>
                                        <el-option label="Vcoin" value="VCOIN"></el-option>
                                    </el-select>
                                </div>

                                <div class="ws-my-2">
                                    <label for="amount" class="ws-font-semibold ws-text-black">Mệnh
                                        giá</label>
                                    <div class="ws-col-span-12 md:ws-col-span-3">
                                        <el-select v-model="amount" placeholder="Tìm theo giá" size="large" id="amount">
                                            <el-option label="10.000đ" value="10000"></el-option>
                                            <el-option label="20.000đ" value="20000"></el-option>
                                            <el-option label="30.000đ" value="30000"></el-option>
                                            <el-option label="50.000đ" value="50000"></el-option>
                                            <el-option label="100.000đ" value="100000"></el-option>
                                            <el-option label="200.000đ" value="200000"></el-option>
                                            <el-option label="300.000đ" value="300000"></el-option>
                                            <el-option label="500.000đ" value="500000"></el-option>
                                            <el-option label="1.000.000đ" value="1000000"></el-option>
                                        </el-select>
                                    </div>
                                </div>
                                <div class="ws-grid ws-grid-cols-12 md:ws-gap-4">
                                    <div class="ws-col-span-12 md:ws-col-span-6 ws-my-2">
                                        <label for="serial" class="ws-font-semibold ws-text-black">Seri</label>
                                        <el-input v-model="serial" type="number" size="large" placeholder="Seri" id="serial"></el-input>
                                    </div>
                                    <div class="ws-col-span-12 md:ws-col-span-6 ws-my-2">
                                        <label for="code" class="ws-font-semibold ws-text-black">Mã
                                            thẻ</label>
                                        <el-input v-model="pin" type="number" size="large" placeholder="Mã thẻ" id="pin"></el-input>
                                    </div>
                                </div>
                                <div class="el-form-item asterisk-left">
                                    <div class="ws-mt-4">
                                        <label class="ws-font-medium ws-block ws-text-zinc-800 ws-text-xs ws-mb-1">Thực nhận:</label>
                                        <span class="ws-font-extrabold ws-text-red-600" id="total">{{ formattedTotalCard }}</span></span>
                                    </div>
                                </div>
                                <button @click="napthe" id="napthe" type="button" class="el-button el-button--primary el-button--large ws-w-[10rem] ws-font-extrabold">
                                    <span class="">Nạp tiền</span>
                                </button>
                            </form>
                            <p class="ws-mt-2"><i>Xem danh sách nạp thẻ <a href="/customer/transactions"><b class="ws-text-red-600">tại đây</b> (click)</a></i></p>
                            <p class="ws-mt-2 ws-text-red-600 ws-font-semibold"><?= $db->site('card_notice') ?></p>
                        </div>

                    </el-dialog>
                    <el-dialog v-model="centerDialogVisibleBank" width="400" title="Ngân hàng (Bank ATM) - Tự động" :center="true">

                        <div class="ws-mt-2 md:ws-mt-1">
                            <div>
                                <div>
                                    <?php foreach ($db->get_list("SELECT * FROM `bank`") as $bank) : ?>
                                        <div class="ws-grid ws-grid-cols-12 ws-gap-3 ws-shadow-lg ws--mx-2 ws-bg-white ws-border ws-px-3 ws-py-2 ws-rounded">
                                            <div class="ws-col-span-12 md:ws-col-span-8 md:ws-border-r ws-text-black">
                                                <div class="ws-leading-6">
                                                    <p><span style="color:hsl(0,0%,0%);"><strong>- THÔNG TIN TÀI KHOẢN NGÂN
                                                                HÀNG
                                                                -</strong></span></p>
                                                    <p style="margin-left:0px;"><span style="color:rgb(43,0,254);"><strong>✔
                                                                :<?= $bank['short_name'] ?></strong></span></p>
                                                    <p style="margin-left:0px;"><strong>Chủ tài khoản: </strong><span style="color:rgb(43,0,254);"><strong><?= $bank['accountName'] ?></strong></span>
                                                    </p>
                                                    <p style="margin-left:0px;"><strong>Số tài khoản: </strong><span style="background-color:rgb(255,255,255);color:red;"><strong><?= $bank['accountNumber'] ?></strong></span>
                                                    </p>
                                                </div><button @click="copyToClipboard('<?= $bank['accountNumber'] ?>')" class="ws-mt-1 focus:ws-outline-none ws-px-2 ws-h-6 ws-bg-zinc-900 hover:ws-bg-zinc-600 ws-rounded ws-text-xs ws-font-bold ws-text-white ws-uppercase">
                                                    Copy số tài khoản </button>
                                            </div>
                                            <div class="ws-col-span-12 md:ws-col-span-4"><img src="<?= qr_bank($bank['short_name'], $bank['accountNumber'], $bank['accountName'], 0, $db->site('prefix_autobank') . ($user ? $data_user['id'] :  0)) ?>" class="ws-w-full ws-rounded"></div>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="ws-my-4 ws-border-b md:ws-hidden"></div>
                                    <div class="ws-my-3">
                                        <p class="ws-font-semibold ws-text-sm ws-mb-1"> Nội dung chuyển khoản: </p>
                                        <div class="ws-relative"><input class="ws-h-10 ws-px-3 ws-border-2 ws-border-red-500 ws-text-lg ws-border-dashed ws-rounded ws-w-full ws-text-red-600 ws-font-extrabold focus:ws-outline-none" readonly="" value="<?= $db->site('prefix_autobank') . ($user ? $data_user['id'] :  0) ?>"><button @click="copyToClipboard('<?= $db->site('prefix_autobank') . ($user ? $data_user['id'] :  0) ?>')" class="ws-bg-red-600 hover:ws-bg-red-500 ws-px-4 ws-h-6 ws-text-white ws-flex ws-items-center ws-py-1 ws-absolute ws-text-sm ws-font-semibold ws-rounded" style="top: 8px; right: 8px;"> COPY NỘI DUNG </button></div>
                                        <div class="ws-mt-2 ws-font-semibold ws-text-sm ws-leading-6"><i class="ws-ml-3 bx bxs-upvote"></i>
                                            Khi chuyển khoản qua Ngân hàng (ATM) bạn cần ghi nội dung <b class="ws-mx-1 ws-text-red-600"><?= $db->site('prefix_autobank') . ($user ? $data_user['id'] :  0) ?></b>
                                            bên trên. </div>
                                        <div class="ws-mt-1 ws-text-sm ws-font-semibold ws-text-red-600 ws-leading-6">
                                            <?= $db->site('bank_notice') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </el-dialog>

                </div>