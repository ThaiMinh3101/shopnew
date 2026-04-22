<?php
require_once __DIR__ . '/libs/init.php';
$title = $db->site('title');
require_once __DIR__ . '/views/header.php';
?>
<style>
    body {
        background: url(<?= $db->site('background') ?>) 0 / cover fixed;
        background-repeat: no-repeat;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .tab span {
        cursor: pointer;
    }

    .tab.active span {
        background-color: rgb(239 68 68 / 1);
        /* Or any other color for active tab */
        color: white;
    }

    .loading-indicator {
        display: flex;
        justify-content: center;
        align-items: center;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 100%;
    }


    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid rgba(255, 0, 0, 0.3);
        border-top-color: #ff0000;
        border-radius: 50%;
        animation: spin 0.5s linear infinite;
        margin: 0 auto;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>
<?php if ($db->site('notice_home') != '') : ?>
    <div class="ws-bg-yellow-300">
        <div class="ws-py-2 ws-px-3-nav ws-mx-auto ws-flex ws-max-w-7xl ws-text-sm">
            <?= $db->site('notice_home') ?>
        </div>
    </div>
<?php endif; ?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]">
        <div>
            <div class="ws-home md:ws-px-2 ws-mx-auto ws-max-w-7xl ws-mt-4 ws-mb-8">
                <div class="ws-col-span-12 md:ws-col-span-12">
                    <div class="ws-grid ws-grid-cols-12 ws-gap-5">
                        <div class="ws-col-span-12 md:ws-col-span-4 ws-rounded ws-bg-white">
                            <div class="ws-min-h-[19.3rem]">
                                <div class="ws-py-1 ws-px-3">
                                    <div class=" ws-py-2 ws-px-1 ws-text-zinc-800 ws-text-base ws-font-medium">
                                        <label class="ws-flex ws-items-center ws-inline-block ws-text-center ws-font-bold"><img src="/assets/images/top.png" alt="top" class="ws-w-4 ws-mr-2"> TOP NẠP T.<?= date('m') ?></label>
                                    </div>
                                </div>
                                <div class="ws-mb-1 ws-px-2">
                                    <div class="ws-border ws-rounded-lg ws-border-zinc-200 ws-grid ws-grid-cols-12 ws-gap-0 ws-py-1 ws-px-1 ws-text-zinc-800 ws-text-base md:ws-text-xs ws-font-medium">
                                        <div id="tab-week" class="ws-col-span-4 ws-text-center tab active">
                                            <span class="ws-cursor-pointer ws-inline-block ws-px-0 md:ws-py-2 ws-py-2 ws-w-full ws-rounded-lg">Nạp thẻ</span>
                                        </div>
                                        <div id="tab-month" class="ws-col-span-4 ws-text-center tab">
                                            <span class="ws-cursor-pointer ws-inline-block ws-px-2 md:ws-py-2 ws-py-2 ws-w-full ws-rounded-lg">Top nạp</span>
                                        </div>
                                        <div id="tab-reward" class="ws-col-span-4 ws-text-center tab">
                                            <span class="ws-cursor-pointer ws-inline-block ws-px-0 md:ws-py-2 ws-py-2 ws-w-full ws-rounded-lg">Phần thưởng</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ws-px-3 ws-py-1">
                                    <div id="loading-indicator" class="loading-indicator" style="display: none;">
                                        <div class="spinner"></div>
                                    </div>
                                    <!-- Week content -->
                                    <div id="content-week" class="tab-content active">
                                        <div class="ws-max-w-sm ws-mx-auto ws-text-zinc-700">
                                            <form class="el-form el-form--default el-form--label-right">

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

                                                    <div class="ws-col-span-12 md:ws-col-span-3">
                                                        <el-select v-model="amount" placeholder="Mệnh giá thẻ" size="large" id="amount">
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

                                                        <el-input v-model="serial" type="text" size="large" placeholder="Seri" id="serial"></el-input>
                                                    </div>
                                                    <div class="ws-col-span-12 md:ws-col-span-6 ws-my-2">

                                                        <el-input v-model="pin" type="text" size="large" placeholder="Mã thẻ" id="pin"></el-input>
                                                    </div>
                                                </div>

                                                <button @click="napthe" id="napthe" type="button" class="el-button el-button--primary el-button--large ws-w-[10rem] ws-font-extrabold ws-w-full">
                                                    <span class="">Nạp Ngay</span>
                                                </button>
                                            </form>

                                        </div>

                                    </div>
                                    <!-- Month content -->
                                    <div id="content-month" class="tab-content">
                                        <?php
                                        $i = 1;
                                        $day = date('m-Y');
                                        foreach ($db->get_list("SELECT SUM(amount) as total,username FROM `top` WHERE DATE_FORMAT(FROM_UNIXTIME(top.created_at), '%m-%Y') = '{$day}' GROUP BY `username` ORDER BY `total` DESC LIMIT 5") as $top) : ?>
                                            <div class="ws-grid ws-grid-cols-12 ws-gap-2 ws-py-3 md:ws-py-2 ws-px-2 ws-rounded ws-bg-zinc-50">
                                                <div class="ws-col-span-6 ws-flex ws-items-center">
                                                    <img src="<?= rank_recharge($i) ?>" alt="img" class="ws-h-6">
                                                    <span class="ws-ml-2 ws-text-sm ws-font-semibold"><?= obfuscateUsername($top['username']) ?></span>
                                                </div>
                                                <div class="ws-col-span-6 ws-flex ws-justify-end">
                                                    <span class="ws-block ws-flex ws-items-center ws-justify-center ws-w-32 ws-text-sm md:ws-w-full ws-font-semibold ws-text-center ws-bg-red-500 ws-text-white ws-rounded"><?= format_cash($top['total']) ?> <small class="ws-relative ws-top-[-2px] ws-font-medium ws-ml-1">đ</small></span>
                                                </div>
                                            </div>
                                        <?php $i++;
                                        endforeach; ?>
                                    </div>
                                    <div id="content-reward" class="tab-content">
                                        <?= $db->site('notice_topnap') ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="ws-col-span-12 md:ws-col-span-8">
                            <?php if ($db->site('status_banner') == 1): ?>
                                <div class="swiper myswiper1 swiper-initialized swiper-horizontal ws-rounded swiper-backface-hidden">
                                    <div class="swiper-wrapper" style="transition-duration: 0ms; transform: translate3d(0px, 0px, 0px); transition-delay: 0ms;">
                                        <?php foreach ($db->get_list(" SELECT * FROM `banner` WHERE `status` = 1 ORDER BY `stt` ASC") as $banner) : ?>
                                            <div class="swiper-slide" style="width: 365px;">
                                                <div class="ws-overflow-hidden ws-select-none !ws-h-[11rem] lg:!ws-h-[19.3rem] !ws-rounded ws-bg-zinc-50"><img alt="" class="ws-select-none ws-rounded-lg ws-w-full !ws-h-[11rem] lg:!ws-h-[19.3rem] !ws-rounded" src="<?= $banner['image'] ?>">
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide" aria-disabled="false"></div>
                                    <div class="swiper-button-prev" tabindex="0" role="button" aria-label="Previous slide" aria-disabled="false"></div>
                                </div>
                            <?php else: ?>
                                <iframe width="100%" height="315" src="https://www.youtube.com/embed/<?= $db->site('youtube') ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($db->site('status_flash_sale') == 1) : ?>
                <div class="ws-home ws-mx-auto ws-max-w-7xl ws-mt-10">
                    <div style="
          background: url('/assets/images/background-red.png') no-repeat;
          background-size: cover;" class="ws-rounded ws-bg-no-repeat ws-pt-1.5">
                        <div class="ws-px-3 ws-border-b ws-border-dashed ws-border-red-300 ws-pb-1"><label class="ws-font-extrabold ws-text-white ws-text-2xl"><i><i class="bx bxs-hot"></i> <?= $db->site('text_flash_sale') ?></i></label></div>
                        <div class="ws-grid ws-grid-cols-12 ws-gap-0">
                            <?php foreach ($db->get_list("SELECT * FROM `flash_sales` ORDER BY `start_time` ASC") as $flash) : ?>
                                <div class="ws-col-span-4 lg:ws-col-span-3 ws-py-2 ws-px-2 ws-text-center">
                                    <div class="ws-rounded ws-px-5 ws-py-1 ws-cursor-pointer <?= getFlashSaleStatus($flash['start_time'], $flash['end_time'])['status'] == 2 ? 'ws-bg-white' : '' ?>" data-target="#tab<?= $flash['id'] ?>"><label class="ws-text-lg lg:ws-text-2xl ws-font-bold ws-block <?= getFlashSaleStatus($flash['start_time'], $flash['end_time'])['status'] == 2 ? 'ws-text-red-600' : 'ws-text-white ws-line-through' ?>"><?= getHourAndMinute($flash['start_time']) ?> - <?= getHourAndMinute($flash['end_time']) ?></label>
                                        <p class="ws-text-xs ws-font-medium <?= getFlashSaleStatus($flash['start_time'], $flash['end_time'])['status'] == 2 ? 'ws-text-zinc-800' : 'ws-text-white' ?>"><?= getFlashSaleStatus($flash['start_time'], $flash['end_time'])['msg'] ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                    <div class="ws-pt-2 ws-bg-white ws-pb-3 ws-px-1 md:ws-px-2 ws-border-r ws-border-l ws-rounded-b-lg">
                        <?php foreach ($db->get_list("SELECT * FROM `flash_sales`") as $flash) : ?>
                            <div id="tab<?= $flash['id'] ?>" class="tab-content unique-tab-content ws-w-full ws-block <?= getFlashSaleStatus($flash['start_time'], $flash['end_time'])['status'] == 2 ? 'active' : '' ?>">
                                <div>
                                    <div class="swiper myswiper2 swiper-initialized swiper-horizontal swiper-backface-hidden">
                                        <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px); transition-duration: 0ms; transition-delay: 0ms;">
                                            <?php foreach ($db->get_list("SELECT * FROM `flash_sale_products` WHERE `flash_sale_id` = '{$flash['id']}'") as $product) :
                                                $account = $db->get_row("SELECT * FROM `accounts` WHERE `id` = '{$product['product_id']}' AND `status` = 'on'");
                                                if ($account) {
                                                    $check = $db->get_row("SELECT * FROM `subcategory` WHERE `type_category` = '{$account['type_category']}'");
                                                    if ($check) {
                                                        $detail_product = json_decode($check['detail'], true);
                                                        $arr_img = json_decode($account['image'], true);
                                                        $detail = json_decode($account['detail'], true);
                                                        $discountPrice = getProductFlashSale($account['id']);
                                            ?>
                                                        <div class="swiper-slide ws-cursor-pointer swiper-slide-active" style="width: 186.5px; margin-right: 10px;" data-swiper-slide-index="0">
                                                            <div class="ws-cursor-pointer ws-p-1 ws-rounded ws-relative" style="background-position: center center; background-image: url('/assets/images/background-flashsale.png');">
                                                                <?php if (getFlashSaleStatus($flash['start_time'], $flash['end_time'])['status'] == 0) : ?>
                                                                    <div class="ws-absolute ws-top-0 ws-left-0 ws-right-0 ws-bottom-0 ws-flex ws-items-center ws-justify-center ws-cursor-default end-flash-sale"><label class="ws-inline-block ws-font-medium ws-text-sm ws-border-2 ws-border-dashed ws-border-red-500 ws-text-red-500 ws-px-2" style="transform: rotate(45deg);">Flashsale đã kết thúc</label></div>
                                                                <?php endif; ?>
                                                                <div class="ws-bg-white ws-rounded hover:ws-shadow-sm">
                                                                    <a href="<?= getFlashSaleStatus($flash['start_time'], $flash['end_time'])['status'] == 0 ? "javascript:" : "/tai-khoan/chi-tiet/" . $product['product_id'] . "" ?>" class="ws-bg-white">
                                                                        <div class="ws-relative ws-w-full ws-inline-block ws-mb-0">
                                                                            <?php if ($check['type'] == 'ACCOUNT') : ?>
                                                                                <div class="ws-overflow-hidden ws-select-none ws-h-28 md:ws-h-[8rem] ws-w-full ws-object-fill ws-object-center !ws-rounded-none ws-bg-zinc-50"><img src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . ($arr_img[0]); ?>" alt="preview" class="ws-select-none ws-rounded-lg ws-w-full ws-h-28 md:ws-h-[8rem] ws-w-full ws-object-fill ws-object-center !ws-rounded-none lazyLoad"></div>
                                                                            <?php else : ?>
                                                                                <div class="ws-overflow-hidden ws-select-none ws-h-28 md:ws-h-[8rem] ws-w-full ws-object-fill ws-object-center !ws-rounded-none ws-bg-zinc-50"><img src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . ($detail_product['thumb']); ?>" alt="preview" class="ws-select-none ws-rounded-lg ws-w-full ws-h-28 md:ws-h-[8rem] ws-w-full ws-object-fill ws-object-center !ws-rounded-none lazyLoad"></div>
                                                                            <?php endif ?>
                                                                        </div>
                                                                        <div class="ws-py-1 ws-px-2 ws-text-red-500 ws-text-base">
                                                                            <div class="ws-flex ws-justify-between ws-items-center">
                                                                                <div class="ws-col-span-12"><span class="ws-font-semibold ws-inline-flex ws-items-start"><span class="ws-text-lg"><?= format_cash(($account['money'] - ($account['money'] * $account['sale'] / 100)) - $discountPrice['discountPrice']) ?></span><small class="ws-ml-[0.5px]">đ</small></span></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ws-text-xs ws-text-zinc-800 ws-border-t ws-border-dashed ws-py-1 ws-px-2">
                                                                            <?php
                                                                            for ($i = 0; $i < count($detail['data']); $i++) {
                                                                                if ($detail['data'][$i]['show'] == 'on') { ?>
                                                                                    <div class="ws-my-1">
                                                                                        <span class="ws-truncate ws-w-full ws-block">
                                                                                            <span class="ws-mr-1 ws-text-zinc-700 ws-cap">
                                                                                                <i class="ws-relative ws-top-[1px] bx bx-caret-right"></i> <?= $detail['data'][$i]['label'] ?>: </span>
                                                                                            <span class="ws-font-medium"><?= decodecryptData($detail['data'][$i]['value']) ?></span>
                                                                                        </span>
                                                                                    </div>
                                                                            <?php }
                                                                            } ?>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="ws-text-center ws-pt-1.5 ws-pb-0.5 ws-font-bold ws-text-sm ws-text-white">XEM NGAY</div>
                                                            </div>
                                                        </div>
                                            <?php
                                                    }
                                                }
                                            endforeach; ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            <div>
                <?php if ($db->site('status_minigame') == 1) : ?>
                    <div class="ws-my-2 ws-py-4 ws-home-id1000 ws-bg-white">
                        <div class="ws-home-child md:ws-px-2 ws-mx-auto ws-max-w-7xl">
                            <div class="ws-my-2 md:ws-px-2 lg:ws-px-0">
                                <div>
                                    <div class="ws-mb-4">
                                        <div class="ws-flex ws-items-start ws-justify-between">
                                            <label class="ws-label-title ws-text-base md:ws-text-lg ws-font-bold">🔥 MINIGAME</label>
                                            <a href="">
                                                <button ariadisabled="false" type="button" class="el-button el-button--primary el-button--small">Khám phá</button>
                                            </a>
                                        </div>
                                        <p class="ws-text-sm ws-text-zinc-700"><?= $db->site('notice_minigame') ?></p>
                                    </div>
                                    <div>
                                        <div class="ws-grid ws-grid-cols-10 ws-gap-2">
                                            <?php foreach ($db->get_list("SELECT * FROM `spin_quests` WHERE `status` = 1 ORDER BY `stt` ASC") as $spin) :
                                            ?>
                                                <div class="ws-wrap-box ws-col-span-5 md:ws-col-span-2 ws-bg-white ws-rounded ws-shadow-sm ws-border">
                                                    <a href="/vongquay/<?= $spin['id'] ?>" class="ws-block ws-relative">
                                                        <div class="ws-relative ws-mb-2">
                                                            <div class="ws-overflow-hidden ws-select-none ws-rounded ws-w-full md:ws-h-[10rem] ws-bg-zinc-50 ws-rounded ws-w-full md:ws-h-[10rem]" style="aspect-ratio: 16 / 9;"><img alt="<?= $spin['name'] ?>" class="ws-select-none ws-w-full ws-w-full md:ws-h-[10rem] lazyLoad" src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . $spin['cover']; ?>" sizes="(max-width: 320px) 1000px, (max-width: 640px) 300px, (max-width: 768px) 600px, 800px">
                                                            </div>
                                                        </div>
                                                        <div class="ws-min-h-[50px] ws-py-1 ws-px-3">
                                                            <label class="ws-wrap-box-title ws-block ws-font-medium ws-text-xs md:ws-text-sm ws-text-zinc-900"><?= $spin['name'] ?></label>
                                                            <div>
                                                                <span class="ws-mr-2 ws-font-semibold ws-text-xs md:ws-text-base ws-text-red-600"><?= format_cash($spin['price']) ?> VNĐ</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php foreach ($db->get_list("SELECT * FROM `categories` WHERE `status` = 1 ORDER BY `stt` ASC") as $category) : ?>
                    <div class="ws-my-2 ws-py-4 ws-home-id1000 ws-bg-white">
                        <div class="ws-home-child md:ws-px-2 ws-mx-auto ws-max-w-7xl">
                            <div class="ws-my-2 md:ws-px-2 lg:ws-px-0">
                                <div>
                                    <div class="ws-mb-4">
                                        <div class="ws-flex ws-items-start ws-justify-between">
                                            <label class="ws-label-title ws-text-base md:ws-text-lg ws-font-bold">🔥 <?= $category['name'] ?></label>
                                            <a href="/kham-pha/<?= $category['slug'] ?>">
                                                <button ariadisabled="false" type="button" class="el-button el-button--primary el-button--small">Khám phá</button>
                                            </a>
                                        </div>
                                        <p class="ws-text-sm ws-text-zinc-700"><?= base64_decode($category['content']) ?></p>
                                    </div>
                                    <div>
                                        <div class="ws-grid ws-grid-cols-10 ws-gap-2">
                                            <?php foreach ($db->get_list("SELECT * FROM `subcategory` WHERE `category` = '{$category['id']}' AND `status` = 1 ORDER BY `stt` ASC") as $sub) :
                                                $detail = json_decode($sub['detail'], true);
                                                $count_account_groups = $db->get_row("SELECT COUNT(id) FROM `accounts` WHERE `sub_id` = '" . $sub['id'] . "' AND `status`='on'")['COUNT(id)'] ?? 0;
                                            ?>
                                                <div class="ws-wrap-box ws-col-span-5 md:ws-col-span-2 ws-bg-white ws-rounded ws-shadow-sm ws-border">
                                                    <a href="/tai-khoan/<?= $sub['type_category'] ?>" class="ws-block ws-relative">
                                                        <?php if ($detail['tag'] != '') : ?>
                                                            <img alt="icons" class="ws-absolute" src="<?= $detail['tag'] ?>" style="top: -2px; right: -4px; z-index: 10;">
                                                        <?php endif; ?>
                                                        <div class="ws-relative ws-mb-2">
                                                            <div class="ws-overflow-hidden ws-select-none ws-rounded ws-w-full md:ws-h-[10rem] ws-bg-zinc-50 ws-rounded ws-w-full md:ws-h-[10rem]" style="aspect-ratio: 16 / 9;"><img alt="<?= $detail['name_product'] ?>" class="ws-select-none ws-w-full ws-w-full md:ws-h-[10rem] lazyLoad" src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . $detail['thumb']; ?>" sizes="(max-width: 320px) 1000px, (max-width: 640px) 300px, (max-width: 768px) 600px, 800px">
                                                            </div>
                                                        </div>
                                                        <div class="ws-min-h-[50px] ws-py-1 ws-px-3">
                                                            <h2 class="ws-wrap-box-title ws-block ws-font-medium ws-text-xs md:ws-text-sm ws-text-zinc-900"><?= $detail['name_product'] ?></h2>
                                                            <div>
                                                                <div class="ws-mt-2">
                                                                    <ul class="ws-flex ws-items-center ws-rounded-sm ws-w-full ws-text-zinc-700 ws-text-xs ws-font-medium">
                                                                        <span> Tài khoản hiện có: <b class="ws-text-red-500"><?= $count_account_groups ?></b></span>

                                                                    </ul>
                                                                    <div class="ws-flex ws-mt-2 ws-justify-start">


                                                                    </div>
                                                                    <?php if ($sub['type'] == 'RANDOM') : ?>
                                                                        <div class="ws-my-2 ws-grid ws-grid-cols-12 ws-gap-0">
                                                                            <div class="ws-col-span-8 ws-text-xs ws-flex ws-items-center ws-text-gray-600 ws-sub-interface-info">
                                                                                <span class="ws-old ws-line-through">
                                                                                    <?= format_cash($detail['cash'] * 2) ?>đ
                                                                                </span>
                                                                                <span style="margin-left: 2px; color:red; font-weight: bold; font-size:16px">
                                                                                    <?= format_cash($detail['cash']) ?>đ

                                                                                </span>
                                                                                <!---->
                                                                            </div>
                                                                            <div class="ws-col-span-4 xs:col-span-12">
                                                                                <div class="ws-font-semibold ws-text-gray-600 ws-text-sm ws-flex ws-items-center ws-justify-end abc">
                                                                                    <button class="voucher ws-new-1 ws-text-xs ws-border ws-px-1.5 md:ws-px-2"><span>MUA NGAY </span></button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php foreach ($db->get_list("SELECT * FROM `boostings` WHERE `status` = 1 ORDER BY `stt` ASC") as $boosting) : ?>
                    <div class="ws-my-2 ws-py-4 ws-home-id1000 ws-bg-white">
                        <div class="ws-home-child md:ws-px-2 ws-mx-auto ws-max-w-7xl">
                            <div class="ws-my-2 md:ws-px-2 lg:ws-px-0">
                                <div>
                                    <div class="ws-mb-4">
                                        <h1 class="ws-label-title ws-text-base md:ws-text-lg ws-font-bold">
                                            🔥 <?= $boosting['name'] ?></h1>
                                    </div>
                                    <div>
                                        <div class="ws-grid ws-grid-cols-10 ws-gap-2">
                                            <?php if ($db->site('status_items') == 1): ?>
                                                <div class="ws-wrap-box ws-col-span-5 md:ws-col-span-2 ws-bg-white ws-rounded ws-shadow-sm ws-border">
                                                    <a href="/items" class="ws-block ws-relative">
                                                        <div class="ws-relative ws-mb-2">
                                                            <div class="ws-overflow-hidden ws-select-none ws-rounded ws-w-full md:ws-h-[10rem] ws-bg-zinc-50 ws-rounded ws-w-full md:ws-h-[10rem]" style="aspect-ratio: 16 / 9;"><img alt="<?= $db->site('title_shop_items') ?>" class="ws-select-none ws-w-full ws-w-full md:ws-h-[10rem] lazyLoad" src="/assets/images/lazyload.gif" data-src="<?= $db->site('thumb_items') ?>" sizes="(max-width: 320px) 1000px, (max-width: 640px) 300px, (max-width: 768px) 600px, 800px">
                                                            </div>
                                                        </div>
                                                        <div class="ws-min-h-[50px] ws-py-1 ws-px-3">
                                                            <h2 class="ws-wrap-box-title ws-block ws-font-medium ws-text-xs md:ws-text-sm ws-text-zinc-900"><?= $db->site('title_shop_items') ?></h2>
                                                            <div>
                                                                <div class="ws-mt-2">
                                                                    <ul class="ws-flex ws-items-center ws-rounded-sm ws-w-full ws-text-zinc-700 ws-text-xs ws-font-medium">
                                                                        <span> Đã giao dịch: <b class="ws-text-red-500"><?= format_cash($db->site('fake_items')) ?></b></span>

                                                                    </ul>
                                                                    <div class="ws-flex ws-mt-2 ws-justify-start">


                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                            <?php foreach ($db->get_list("SELECT * FROM `subboostings` WHERE `category` = '{$boosting['id']}' AND `status` = 1 ORDER BY `stt` ASC") as $suboosting) :
                                                $detailboosting = json_decode($suboosting['detail'], true);
                                            ?>
                                                <div class="ws-wrap-box ws-col-span-5 md:ws-col-span-2 ws-bg-white ws-rounded ws-shadow-sm ws-border">
                                                    <a href="/dich-vu/<?= $suboosting['type_category'] ?>" class="ws-block ws-relative">
                                                        <div class="ws-relative ws-mb-2">
                                                            <div class="ws-overflow-hidden ws-select-none ws-rounded ws-w-full md:ws-h-[10rem] ws-bg-zinc-50 ws-rounded ws-w-full md:ws-h-[10rem]" style="aspect-ratio: 16 / 9;"><img alt="<?= $detailboosting['name_product'] ?>" class="ws-select-none ws-w-full ws-w-full md:ws-h-[10rem] lazyLoad" src="/assets/images/lazyload.gif" data-src="<?= DOMAIN . '/' . $detailboosting['thumb']; ?>" sizes="(max-width: 320px) 1000px, (max-width: 640px) 300px, (max-width: 768px) 600px, 800px">
                                                            </div>
                                                        </div>
                                                        <div class="ws-min-h-[50px] ws-py-1 ws-px-3">
                                                            <h2 class="ws-wrap-box-title ws-block ws-font-medium ws-text-xs md:ws-text-sm ws-text-zinc-900"><?= $detailboosting['name_product'] ?></h2>
                                                            <div>
                                                                <div class="ws-mt-2">
                                                                    <ul class="ws-flex ws-items-center ws-rounded-sm ws-w-full ws-text-zinc-700 ws-text-xs ws-font-medium">
                                                                        <span> Đã giao dịch: <b class="ws-text-red-500"><?= format_cash($suboosting['fake'] + ($db->num_rows("SELECT * FROM `orders` WHERE `sub_id`='" . $suboosting['id'] . "'") ?? 0)) ?></b></span>

                                                                    </ul>
                                                                    <div class="ws-flex ws-mt-2 ws-justify-start">


                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="ws-my-2 ws-py-4">
                    <div class="md:ws-px-2 ws-mx-auto ws-max-w-7xl">
                        <div class="ws-grid ws-grid-cols-12 ws-gap-3 md:ws-gap-5">
                            <div class="ws-bg-white ws-text-center ws-col-span-6 md:ws-col-span-3 lg:ws-col-span-3 ws-rounded-lg ws-py-4 ws-px-2 md:ws-px-5 ws-text-sm">
                                <div class="ws-text-center ws-mb-1"><i class="ws-text-[3rem] md:ws-text-[4rem] ws-block ws-mb-2 bx bxs-shopping-bag ws-bg-gradient-to-r ws-from-pink-500 ws-to-red-500 ws-bg-clip-text ws-text-transparent"></i></div><label class="ws-font-semibold ws-text-sm md:ws-text-lg ws-text-red-500 ws-block">Sản phẩm, dịch vụ đa dạng, cập nhật liên tục.</label>
                            </div>
                            <div class="ws-bg-white ws-text-center ws-col-span-6 md:ws-col-span-3 lg:ws-col-span-3 ws-rounded-lg ws-py-4 ws-px-2 md:ws-px-5 ws-text-sm">
                                <div class="ws-text-center ws-mb-1"><i class="ws-text-[3rem] md:ws-text-[4rem] ws-block ws-mb-2 bx bxs-check-shield ws-bg-gradient-to-r ws-from-pink-500 ws-to-red-500 ws-bg-clip-text ws-text-transparent"></i></div><label class="ws-font-semibold ws-text-sm md:ws-text-lg ws-text-red-500 ws-block">Hàng ngàn khách hàng tin tưởng, ủng hộ.</label>
                            </div>
                            <div class="ws-bg-white ws-text-center ws-col-span-6 md:ws-col-span-3 lg:ws-col-span-3 ws-rounded-lg ws-py-4 ws-px-2 md:ws-px-5 ws-text-sm">
                                <div class="ws-text-center ws-mb-1"><i class="ws-text-[3rem] md:ws-text-[4rem] ws-block ws-mb-2 bx bxs-phone-call ws-bg-gradient-to-r ws-from-pink-500 ws-to-red-500 ws-bg-clip-text ws-text-transparent"></i></div><label class="ws-font-semibold ws-text-sm md:ws-text-lg ws-text-red-500 ws-block">Trung tâm hỗ trợ nhanh chóng, tận tình 24/7.</label>
                            </div>
                            <div class="ws-bg-white ws-text-center ws-col-span-6 md:ws-col-span-3 lg:ws-col-span-3 ws-rounded-lg ws-py-4 ws-px-2 md:ws-px-5 ws-text-sm">
                                <div class="ws-text-center ws-mb-1"><i class="ws-text-[3rem] md:ws-text-[4rem] ws-block ws-mb-2 bx bxs-like ws-bg-gradient-to-r ws-from-pink-500 ws-to-red-500 ws-bg-clip-text ws-text-transparent"></i></div><label class="ws-font-semibold ws-text-sm md:ws-text-lg ws-text-red-500 ws-block">Giá rẻ, uy tín, chất lượng nhất thị trường.</label>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <div id="pagehome">
        <el-dialog v-model="centerDialogVisible" :center="true">

            <template #title>
                <div class="ws-text-red-500 ws-font-bold text-start">
                    <i class="ws-relative bx bxs-bell-ring ws-text-xl"></i> THÔNG BÁO
                </div>
            </template>
            <div>
                <?= $db->site('popup_home') ?>
            </div>
            <template #footer>
                <div class="dialog-footer">
                    <el-button type="primary" @click="closeNotification">Tắt trong 2 giờ</el-button>
                </div>
            </template>
        </el-dialog>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('[data-target]');
            const contents = document.querySelectorAll('.unique-tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all contents
                    contents.forEach(content => content.classList.remove('active'));

                    // Remove active classes from all tabs
                    tabs.forEach(tab => {
                        tab.classList.remove('ws-bg-white');
                        const label = tab.querySelector('label');
                        const p = tab.querySelector('p');

                        if (label.classList.contains('ws-text-red-600')) {
                            label.classList.remove('ws-text-red-600');
                            label.classList.add('ws-text-white');
                        }

                        if (p.classList.contains('ws-text-zinc-800')) {
                            p.classList.remove('ws-text-zinc-800');
                            p.classList.add('ws-text-white');
                        }
                    });

                    // Add active class to the target content
                    const target = document.querySelector(this.dataset.target);
                    target.classList.add('active');

                    // Add active classes to the clicked tab
                    this.classList.add('ws-bg-white');
                    const label = this.querySelector('label');
                    const p = this.querySelector('p');

                    if (label.classList.contains('ws-text-white')) {
                        label.classList.remove('ws-text-white');
                    }
                    label.classList.add('ws-text-red-600');

                    if (p.classList.contains('ws-text-white')) {
                        p.classList.remove('ws-text-white');
                        p.classList.add('ws-text-zinc-800');
                    }
                });
            });

            // Set the default active tab and content
            const defaultTab = document.querySelector('[data-target="#tab3"]');
            defaultTab.classList.add('ws-bg-white');
            defaultTab.querySelector('label').classList.add('ws-text-red-600');
            defaultTab.querySelector('p').classList.remove('ws-text-white');
            document.querySelector('#tab3').classList.add('active');
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var totalImages = document.querySelectorAll('.swiper').length;
            var mySwiper = new Swiper('.myswiper1', {
                loop: true,
                autoplay: {
                    delay: 3000,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                }
            });

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var mySwiper = new Swiper('.myswiper2', {
                autoHeight: true,
                loop: true,
                autoplay: {
                    delay: 5000,
                },
                slidesPerView: 5,
                spaceBetween: 10,
                breakpoints: {
                    // when window width is >= 320px
                    320: {
                        slidesPerView: 2
                    },
                    // when window width is >= 480px
                    480: {
                        slidesPerView: 3
                    },
                    // when window width is >= 640px
                    640: {
                        slidesPerView: 5
                    }
                },

            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const contents = document.querySelectorAll('.tab-content');
            const loadingIndicator = document.getElementById('loading-indicator');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    contents.forEach(content => content.classList.remove('active'));

                    // Show loading indicator
                    loadingIndicator.style.display = 'block';

                    // Add active class to the clicked tab
                    tab.classList.add('active');

                    // Simulate content loading with a timeout
                    setTimeout(() => {
                        // Hide loading indicator
                        loadingIndicator.style.display = 'none';

                        // Show the corresponding content
                        const contentId = 'content-' + tab.id.split('-')[1];
                        document.getElementById(contentId).classList.add('active');
                    }, 300); // Simulate a 1-second loading time
                });
            });
        });
    </script>
    <?php
    require_once __DIR__ . '/views/footer.php';
    ?>
