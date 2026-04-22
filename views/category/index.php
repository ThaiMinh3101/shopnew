<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (isset($_GET['slug'])) {
    $slug = Anti_xss($_GET['slug']);
    $row = $db->get_row(" SELECT * FROM `categories` WHERE `slug` = '" . $slug . "'  ");
    if (!$row) {
        new Redirect('/');
    }
} else {
    new Redirect('/');
}
$title = $row['name'] . ' | ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]">
        <div class="ws-max-w-7xl ws-mx-auto ws-pb-12">
            <div class="ws-my-4">
                <h2 class="ws-text-2xl ws-font-semibold">🌟<?= $row['name'] ?></h2>
                <span class="ws-text-sm ws-text-zinc-700"><?= base64_decode($row['content']) ?></span>
            </div>
            <div class="ws-my-10 ws-col-span-12 ws-px-1 md:ws-px-2 lg:ws-px-0">
                <div>
                    <div>
                        <div class="ws-grid ws-grid-cols-12 ws-gap-3 md:ws-gap-4 lg:ws-gap-5">
                            <?php foreach ($db->get_list("SELECT * FROM `subcategory` WHERE `category` = '{$row['id']}' AND `status` = 1 ORDER BY `stt` ASC") as $sub) :
                                $detail = json_decode($sub['detail'], true);
                                $count_account_groups = $db->get_row("SELECT COUNT(id) FROM `accounts` WHERE `sub_id` = '" . $sub['id'] . "' AND `status`='on'")['COUNT(id)'] ?? 0;
                            ?>
                                <div class="ws-col-span-6 md:ws-col-span-4 ws-bg-white lg:ws-col-span-3">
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
                                                        <span> Số sản phẩm: <b class="ws-text-red-500"><?= $count_account_groups ?></b></span>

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

    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>