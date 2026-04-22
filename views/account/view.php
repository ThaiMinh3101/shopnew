<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (isset($_GET['id'])) {
    $id = Anti_xss($_GET['id']);
    $row = $db->get_row(" SELECT * FROM `accounts` WHERE `id` = '" . $id . "' AND `status` = 'on' ");
    if (!$row) {
        new Redirect('/');
    }
    $detail = json_decode($row['detail'], true);
    $arr_img = json_decode($row['image'], true);
    $check = $db->get_row("SELECT * FROM `subcategory` WHERE `id` = '{$row['sub_id']}'");
    $detail_product = json_decode($check['detail'], true);
    $discountPrice = getProductFlashSale($id);
} else {
    new Redirect('/');
}
$title = 'Tài khoản - ' . $row['id'] . ' | ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<style>
/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.9);
}

.modal-content {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
}

.modal-content,
#caption {
    animation-name: zoom;
    animation-duration: 0.6s;
}

@keyframes zoom {
    from {
        transform: scale(0)
    }

    to {
        transform: scale(1)
    }
}

.close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
}

.close:hover,
.close:focus {
    color: #bbb;
    text-decoration: none;
    cursor: pointer;
}

.flash-sale {
    align-items: center;
    background-image: url('/assets/images/background-flash-sale.jpg'), linear-gradient(-90deg, #f0451e 9%, #f32424 96%);
    color: #fff;
    display: flex;
    height: 2.25rem;
    margin-top: .625rem;
    padding: 0 1.25rem;
}

.flash-sale .icon-flash {
    height: 1.3125rem;
    object-fit: contain;
    object-position: center;
    width: 7.625rem;
}

.flash-sale .icon-time {
    margin-left: auto;
    margin-right: .375rem;
}

.flash-sale .text-time {
    font-size: 1rem;
    margin-right: .625rem;
    text-transform: uppercase;
}

.flash-sale .timer {
    background-color: black;
    color: white;
    font-weight: bold;
    padding: 1px 3px;
    margin: 0px 0px 4px;
    border-radius: 5px;
    margin-right: 5px;
}

@media(max-width: 768px) {
    .title-time {
        display: none;
    }
}
</style>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]" id="buyacc">
        <div class="ws-my-4 ws--mx-2 md:ws--mx-0 ws-bg-white md:ws-rounded">
            <div class="ws-grid ws-grid-cols-12 ws-gap-x-4 ws-gap-y-0 ws-p-3">
                <div class="ws-col-span-12 md:ws-col-span-6">
                    <div class="ws-relative">
                        <?php if ($row['type'] == 'ACCOUNT') : ?>
                        <img id="mainImage" src="/assets/images/lazyload.gif"
                            data-src="<?= DOMAIN . '/' . ($arr_img[0]); ?>" class="ws-rounded ws-w-full lazyLoad">
                        <?php else : ?>
                        <img id="mainImage" src="/assets/images/lazyload.gif"
                            data-src="<?= DOMAIN . '/' . ($detail_product['thumb']); ?>"
                            class="ws-rounded ws-w-full lazyLoad">
                        <?php endif; ?>
                        <label
                            class="ws-absolute ws-right-[5px] ws-bottom-[5px] ws-text-xs ws-bg-red-600 ws-px-2 ws-rounded ws-text-white ws-font-medium ws-py-1">0
                            / 7</label>
                        <button aria-disabled="false" type="button"
                            class="el-button-zoom el-button el-button--primary el-button--small is-has-bg ws-absolute ws-left-[5px] ws-bottom-[5px]">
                            <span class="">Phóng to</span>
                        </button>
                    </div>
                    <?php if ($row['type'] == 'ACCOUNT') : ?>
                    <div>
                        <div class="ws-mt-2">
                            <div class="ws-relative ws-px-9">
                                <div
                                    class="swiper swiper-initialized swiper-horizontal ws-relative mySwiperView swiper-backface-hidden">
                                    <div class="swiper-wrapper"
                                        style="transition-duration: 0ms; transition-delay: 0ms;">
                                        <?php foreach ($arr_img as $key => $img) : ?>
                                        <div class="swiper-slide ws-cursor-pointer"
                                            data-swiper-slide-index="<?= $key ?>" style="width:90px">
                                            <div class="ws-w-full ws-relative"><span
                                                    class="ws-absolute ws-font-medium ws-text-xs md:ws-text-sm ws-px-1 md:ws-px-2 ws-rounded ws-text-white ws-bg-zinc-900"><small><?= $key + 1 ?></small></span><img
                                                    src="/assets/images/lazyload.gif"
                                                    data-src="<?= DOMAIN . '/' . $img ?>"
                                                    class="ws-rounded-lg  ws-border-2 ws-h-[55px] lazyLoad"
                                                    alt="preview"></div>
                                        </div>
                                        <?php endforeach; ?>

                                    </div>
                                </div>
                                <button type="button"
                                    class="myPrev ws-absolute ws-left-[2px] ws-px-1 ws-rounded ws-top-[1px] focus:ws-outline-none ws-bg-zinc-700 ws-text-white ws-h-[52px]"><i
                                        class="bx bx-chevron-left"></i></button>
                                <button type="button"
                                    class="myNext ws-absolute ws-right-[2px] ws-px-1 ws-rounded ws-top-[1px] focus:ws-outline-none ws-bg-zinc-700 ws-text-white ws-h-[52px]"><i
                                        class="bx bx-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="ws-col-span-12 md:ws-col-span-6">
                    <div>
                        <h2 class="ws-text-xl"></h2>
                        <div class="ws-flex ws-my-2 md:ws-block ws-justify-between ws-items-center">
                            <div class="ws-w-[80%] md:ws-w-full"><label
                                    class="ws-text-sm ws-text-zinc-700 ws-block">Danh mục: <span
                                        class="ws-text-red-500"><?= $detail_product['name_product'] ?></span></label><label
                                    class="ws-text-sm ws-font-bold">Mã số: <?= $row['id'] ?></label></div>

                            <div class="md:ws-hidden ws-w-full ws-flex ws-justify-end">
                                <button
                                    class="ws-w-[6rem] ws-relative ws-top-[3px] ws-rounded ws-text-zinc-900 focus:ws-outline-none ws-py-1 ws-px-3"
                                    type="button" onclick="Favourite(<?= $row['id'] ?>)"><i style="font-size:1.5rem;"
                                        class="bx bx-cart-alt ws-mx-auto"></i><span
                                        class="ws-block ws-relative ws-top-[-3px] ws-font-semibold ws-mx-auto ws-text-xs"><small>Thêm
                                            vào giỏ</small></span></button>
                            </div>
                        </div>
                        <?php if ($discountPrice['flashSaleStatus'] == "ongoing") : ?>
                        <div class="flash-sale">
                            <img alt="icon flash sale" class="icon-flash" src="/assets/images/flash.svg"><img
                                class="icon-time" alt="icon clock" src="/assets/images/time.svg" height="17" width="17">
                            <div class="text-time"><span class="title-time">Kết thúc trong</span> <span class="timer"
                                    id="hours"></span><span class="timer" id="minutes"></span><span class="timer"
                                    id="seconds"></span></div>
                        </div>
                        <?php endif; ?>
                        <p><span class="ws-text-sm"></span></p>
                        <div class="ws-my-4 ws-grid ws-grid-cols-12 ws-gap-0">
                            <div class="md:ws-col-span-9 ws-col-span-12">
                                <div style="background: linear-gradient(100deg, rgb(255, 66, 78), rgb(253, 130, 10));"
                                    class="ws-rounded">
                                    <div class="ws-flex ws-items-center ws-justify-between ws-px-3 ws-py-1">
                                        <?php if ($discountPrice['flashSaleStatus'] == "ongoing") : ?>
                                        <div><span class="ws-text-white ws-text-sm ws-text-xs ws-font-semibold">GIÁ GỐC
                                                <i class="bx bxs-hot ws-relative ws-top-[0.8px]"></i></span>
                                            <h2 class="ws-text-white ws-stroke-red-500 ws-font-extrabold ws-text-2xl">
                                                <?= format_cash($row['money'] - ($row['money'] * $row['sale'] / 100)) ?>
                                                <small class="ws-relative ws-top-[-10px] ws-text-[10px]">đ</small></h2>

                                        </div>
                                        <div class="el-divider el-divider--vertical" style="--el-border-style:solid;"
                                            role="separator"></div>
                                        <div><span class="ws-text-white ws-text-xs ws-font-semibold">GIẢM
                                                <?= format_cash($discountPrice['discountPrice']) ?>đ</span>
                                            <h2 class="ws-text-white ws-font-extrabold ws-text-2xl">
                                                <?= format_cash(($row['money'] - ($row['money'] * $row['sale'] / 100)) - $discountPrice['discountPrice']) ?>
                                                <small class="ws-relative ws-top-[-10px] ws-text-[10px]">đ</small></h2>

                                        </div>
                                        <?php else : ?>
                                        <div><span class="ws-text-white ws-text-sm ws-text-xs ws-font-semibold">GIÁ GỐC
                                                <i class="bx bxs-hot ws-relative ws-top-[0.8px]"></i></span>
                                            <h2 class="ws-text-white ws-stroke-red-500 ws-font-extrabold ws-text-2xl">
                                                <?= format_cash($row['money']) ?> <small
                                                    class="ws-relative ws-top-[-10px] ws-text-[10px]">đ</small></h2>

                                        </div>
                                        <div>
                                            <span class="ws-text-white ws-text-xs ws-font-semibold">GIẢM
                                                <?= $discountPrice['flashSaleStatus'] == "ongoing" ? format_cash($discountPrice['discountPrice']) : $row['sale'] . "%" ?></span>
                                            <h2 class="ws-text-white ws-font-extrabold ws-text-2xl">
                                                <?= format_cash(($row['money'] - ($row['money'] * $row['sale'] / 100)) - $discountPrice['discountPrice']) ?>
                                                <small class="ws-relative ws-top-[-10px] ws-text-[10px]">đ</small></h2>

                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="ws-hidden md:ws-block ws-col-span-3">
                                <button class="focus:ws-outline-none ws-block ws-w-full ws-flex ws-flex-col ws-py-1"
                                    type="button" onclick="Favourite(<?= $row['id'] ?>)">
                                    <i style="font-size:2rem;" class="bx bx-cart-alt ws-mx-auto"></i>
                                    <span class="ws-block ws-font-medium ws-mx-auto ws-text-xs ws-text-zinc-700">Thêm
                                        vào giỏ</span>
                                </button>
                            </div>
                        </div>
                        <div class="ws-bg-white ws-mb-4"><label
                                class="ws-text-sm ws-font-medium ws-uppercase ws-mb-2 ws-block">Thông Tin Chi
                                Tiết</label>
                            <div>

                                <?php
                                for ($i = 0; $i < count($detail['data']); $i++) {
                                    if ($detail['data'][$i]['show'] == 'on') {
                                ?>

                                <div class="ws-grid ws-grid-cols-12 ws-gap-1 ws-text-sm">
                                    <div
                                        class="ws-mb-0.5 ws-col-span-4 md:ws-col-span-3 ws-py-2 ws-font-medium ws-px-2 ws-text-zinc-700 ws-bg-zinc-100">
                                        <?= $detail['data'][$i]['label'] ?></div>
                                    <div class="ws-col-span-8 md:ws-col-span-9 ws-py-2 ws-px-2 ws-text-zinc-700"><span
                                            class="ws-inline-block ws-min-w-[5rem]"><?= decodecryptData($detail['data'][$i]['value']) ?></span>
                                    </div>
                                </div>
                                <?php }
                                } ?>
                            </div>
                        </div>

                        <div class="ws-mt-4">
                            <button @click="openBuyModal" type="button"
                                class="el-button el-button--primary el-button--large ws-w-full md:ws-w-[20rem]"
                                style="font-size:1.2rem;--el-button-size:46px;"><i class="el-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="currentColor"
                                            d="M192 352h640l64 544H128zm128 224h64V448h-64zm320 0h64V448h-64zM384 288h-64a192 192 0 1 1 384 0h-64a128 128 0 1 0-256 0">
                                        </path>
                                    </svg></i><span class="">Mua ngay</span></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="ws-my-4 ws--mx-2 md:ws--mx-0 ws-bg-white md:ws-rounded">
            <div class="ws-p-3">
                <label class="ws-text-lg ws-font-medium ws-mb-3 ws-block">Tài Khoản Đồng Giá</label>
                <div class="ws-grid ws-grid-cols-10 ws-gap-2">
                    <?php $sql_show_1 = "SELECT * FROM `accounts` WHERE `type_category` = '{$row['type_category']}' AND `status` = 'on' AND `money` = '{$row['money']}' ORDER BY RAND() LIMIT 10";
                    foreach ($db->get_list($sql_show_1) as $info_1) :
                        $check_1 = $db->get_row("SELECT * FROM `subcategory` WHERE `type_category` = '{$info_1['type_category']}' "); // lấy dữ liệu từ product
                        $detail_product_1 = json_decode($check_1['detail'], true); // get detail product
                        $arr_img_1 = json_decode($info_1['image'], true); // ảnh ở list_account
                        $detail_1 = json_decode($info_1['detail'], true); // detail list_account
                    ?>
                    <div
                        class="ws-cursor-pointer ws-border ws-col-span-5 md:ws-col-span-2 ws-bg-white ws-rounded-lg hover:ws-shadow-sm">
                        <a href="/tai-khoan/chi-tiet/<?= $info_1['id'] ?>" class="ws-bg-white">
                            <div class="ws-relative ws-w-full ws-inline-block ws-mb-0">
                                <?php if ($check_1['type'] == 'ACCOUNT') : ?>
                                <img src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . $arr_img_1[0]; ?>"
                                    class="ws-h-32 md:ws-h-40 ws-w-full ws-object-fill ws-object-center ws-rounded-t-sm ws-rounded-t-lg lazyLoad">
                                <?php else : ?>
                                <img src="/assets/images/lazyload.gif"
                                    data-src="<?= DOMAIN . '/' . $detail_product_1['thumb'] ?>"
                                    class="ws-h-32 md:ws-h-40 ws-w-full ws-object-fill ws-object-center ws-rounded-t-sm ws-rounded-t-lg lazyLoad">
                                <?php endif; ?>
                                <span
                                    class="ws-bg-red-600 ws-absolute ws-top-[5px] ws-right-[5px] ws-text-xs ws-px-2 ws-py-0.5 ws-rounded ws-text-white"><b
                                        class="ws-font-bold">ID</b> <?= $info_1['id'] ?></span>
                            </div>
                            <div class="ws-py-1 ws-px-2 ws-text-red-500 ws-text-base">
                                <div class="ws-flex ws-justify-between ws-items-center">
                                    <div class="ws-col-span-7">
                                        <span class="ws-text-sm ws-block">
                                            <?php if ($info_1['sale'] != 0) : ?>
                                            <span
                                                class="ws-line-through ws-text-zinc-500"><?= format_cash($info_1['money']) ?></span><small
                                                class="ws-text-zinc-500">đ</small><small
                                                class="ws-ml-1 ws-font-semibold">-<?= $info_1['sale'] ?>%</small></span>
                                        <?php endif; ?>
                                        <span class="ws-font-semibold ws-inline-flex ws-items-start"><span
                                                class="ws-text-lg"><?= format_cash($info_1['money'] - ($info_1['money'] * $info_1['sale'] / 100)) ?></span><small
                                                class="ws-ml-[0.5px]">đ</small></span>
                                    </div>
                                    <div class="ws-col-span-5 ws-text-right ws-mb-1.5"><a
                                            href="/tai-khoan/chi-tiet/<?= $info_1['id'] ?>"
                                            class="ws-cursor-pointer ws-text-xs ws-bg-red-500 ws-text-white ws-rounded ws-px-2 ws-py-1">
                                            Xem<span class="ws-hidden md:ws-inline ws-ml-1">ngay</span></a></div>
                                </div>
                            </div>
                            <div class="ws-text-sm ws-text-zinc-800 ws-border-t ws-border-dashed ws-py-1 ws-px-2">
                                <?php
                                    for ($i = 0; $i < count($detail_1['data']); $i++) {
                                        if ($detail_1['data'][$i]['show'] == 'on') { ?>
                                <div class="ws-my-1"><span class="ws-truncate ws-w-full ws-block"><span
                                            class="ws-mr-1 ws-text-zinc-700"><i
                                                class="ws-relative ws-top-[1px] bx bx-caret-right"></i>
                                            <?= $detail_1['data'][$i]['label'] ?>: </span><span
                                            class="ws-font-medium"><?= decodecryptData($detail_1['data'][$i]['value']) ?></span></span>
                                </div>
                                <?php }
                                    } ?>


                            </div>
                            <div
                                class="ws-py-2 ws-truncate ws-text-sm ws-text-zinc-800 ws-px-2 ws-border-t ws-border-dashed">
                                <i class="ws-text-red-600 ws-relative ws-top-[1px] bx bxs-hot"></i> Vô xem chi tiết nè.
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <el-dialog v-model="centerDialogBuy" :center="true">
            <template #title>
                <div class="ws-text-red-500 ws-font-bold text-start">
                    XÁC NHẬN MUA TÀI KHOẢN #<?= $row['id'] ?>
                </div>
            </template>
            <div class="ws-p-1">
                <div class="ws-mb-2"><label
                        class="ws-text-sm ws-font-medium ws-uppercase ws-text-zinc-800 ws-mb-2 ws-block">Thông Tin Chi
                        Tiết</label>
                    <?php
                    for ($i = 0; $i < count($detail['data']); $i++) {
                        if ($detail['data'][$i]['show'] == 'on') {
                    ?>
                    <div class="ws-grid ws-grid-cols-12 ws-gap-1 ws-text-sm">
                        <div
                            class="ws-mb-0.5 ws-col-span-4 md:ws-col-span-3 ws-py-2 ws-font-medium ws-px-2 ws-text-zinc-700 ws-bg-zinc-100">
                            <?= $detail['data'][$i]['label'] ?></div>
                        <div class="ws-bg-zinc-50 ws-col-span-8 md:ws-col-span-9 ws-py-2 ws-px-2 ws-text-red-600"><span
                                class="ws-inline-block ws-min-w-[5rem]"><?= decodecryptData($detail['data'][$i]['value']) ?></span>
                        </div>
                    </div>
                    <?php }
                    } ?>
                </div>
                <?php if ($user) : ?>
                <div class="ws-mb-4">
                    <div class="ws-flex ws-justify-between ws-items-center">
                        <div class="ws-relative ws-font-medium ws-text-zinc-700 ws-uppercase"><span>Số dư của bạn</span>
                        </div>
                        <div class="ws-text-right ws-font-bold ws-text-base ws-text-red-600">
                            <?= format_cash($data_user['money']) ?>đ <button class="ws-px-1"
                                @click="centerDialogVisibleDeposit = true"><i
                                    class="ws-text-red-500 ws-relative ws-text-xl bx bxs-plus-square"
                                    style="top: 3px;"></i></button></div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="ws-border-b ws-border-gray-100 ws-my-2"></div>
                <div class="ws-my-4 ws-flex ws-justify-between"><label
                        class="ws-font-semibold ws-text-red-600 ws-text-base">GIÁ TÀI KHOẢN</label><span
                        class="ws-font-bold ws-text-red-600 ws-text-xl"><?= format_cash(($row['money'] - ($row['money'] * $row['sale'] / 100)) - $discountPrice['discountPrice']) ?>đ</span>
                </div>
                <div class="ws-grid ws-grid-cols-12 ws-gap-x-2 ws-py-2">
                    <div class="ws-col-span-8"><button type="button"
                            class="el-button el-button--primary el-button--large ws-w-full" style="font-size: 1rem;"
                            id="btnThanhToan" onclick="Buyacc(<?= $row['id'] ?>)">Xác nhận mua</button></div>
                    <div class="ws-col-span-4"><button type="button" class="el-button el-button--large ws-w-full"
                            @click="centerDialogBuy = false"><span class="">Đóng</span></button></div>
                </div>
            </div>
        </el-dialog>
    </div>
    <!-- The Modal -->
    <div id="myModal" class="modal">
        <span class="close">&times;</span>
        <img class="modal-content" id="img01">
        <div id="caption"></div>
    </div>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <?php if ($discountPrice['flashSaleStatus'] == "ongoing") : ?>
    <script>
    // Thời gian bắt đầu và kết thúc của flash sale
    const flashSaleStartTime = new Date('<?= date('Y-m-d\TH:i:s', strtotime($discountPrice['start_time'])) ?>')
    .getTime();
    const flashSaleEndTime = new Date('<?= date('Y-m-d\TH:i:s', strtotime($discountPrice['end_time'])) ?>').getTime();

    // Hàm cập nhật bộ đếm ngược
    function updateCountdown() {
        const now = new Date().getTime();

        if (now < flashSaleStartTime) {
            document.getElementById('countdown-timer').innerHTML = "Chưa bắt đầu";
            return;
        }

        const timeLeft = flashSaleEndTime - now;

        if (timeLeft <= 0) {
            showMessage('Chương trình Flash Sale đã kết thúc', 'error');
            clearInterval(countdownInterval); // Dừng bộ đếm ngược
            return;
        }

        const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

        document.getElementById('hours').textContent = hours < 10 ? '0' + hours : hours;
        document.getElementById('minutes').textContent = minutes < 10 ? '0' + minutes : minutes;
        document.getElementById('seconds').textContent = seconds < 10 ? '0' + seconds : seconds;
    }

    // Cập nhật bộ đếm ngược mỗi giây
    const countdownInterval = setInterval(updateCountdown, 1000);

    // Gọi hàm để cập nhật ngay lập tức khi trang được tải
    updateCountdown();
    </script>
    <?php endif; ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var totalImages = document.querySelectorAll('.swiper-slide').length;
        console.log(totalImages);
        var slidesPerView = totalImages < 5 ? totalImages : 3;
        var mySwiper = new Swiper('.mySwiperView', {
            loop: true,
            loopedSlides: totalImages,
            autoplay: {
                delay: 3000,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                renderBullet: function(index, className) {
                    return '<span class="' + className + '"></span>';
                },
            },
            navigation: {
                nextEl: '.myNext',
                prevEl: '.myPrev',
            },
            slidesPerView: slidesPerView,
            spaceBetween: 5,
            on: {
                slideChange: function() {
                    var activeIndex = this.activeIndex;
                    var bullets = document.querySelectorAll('.swiper-pagination-bullet');
                    bullets.forEach(function(bullet, index) {
                        if (index === activeIndex) {
                            bullet.classList.add('swiper-pagination-bullet-active');
                        } else {
                            bullet.classList.remove('swiper-pagination-bullet-active');
                        }
                    });
                },
            },
        });

        document.querySelectorAll('.swiper-slide').forEach(function(slide) {
            slide.addEventListener('click', function() {
                var slideIndex = slide.getAttribute('data-swiper-slide-index');
                document.querySelectorAll('.swiper-slide img').forEach(function(img) {
                    img.classList.remove('ws-border-red-600');
                });
                document.querySelectorAll('.swiper-slide span').forEach(function(span) {
                    span.classList.remove('ws-bg-red-700');
                    span.classList.add('ws-bg-zinc-900');
                });
                var img = slide.querySelector('img');
                var span = slide.querySelector('span');
                if (img) img.classList.add('ws-border-red-600');
                if (span) {
                    span.classList.remove('ws-bg-zinc-900');
                    span.classList.add('ws-bg-red-700');
                }
                var mainImage = document.getElementById('mainImage');
                mainImage.src = img.src;
                var label = document.querySelector('.ws-relative label');
                label.textContent = (parseInt(slideIndex) + 1) + ' / ' + totalImages;
            });
        });

        // Get the modal
        var modal = document.getElementById('myModal');
        var modalImg = document.getElementById("img01");
        var captionText = document.getElementById("caption");
        var mainImage = document.getElementById('mainImage');
        var zoomBtn = document.querySelector('.el-button-zoom');

        zoomBtn.onclick = function() {
            modal.style.display = "block";
            modalImg.src = mainImage.src;
            captionText.innerHTML = mainImage.alt;
        }

        var span = document.getElementsByClassName("close")[0];
        span.onclick = function() {
            modal.style.display = "none";
        }
    });
    </script>

    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>