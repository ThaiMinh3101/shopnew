<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (isset($_GET["slug"])) {
    $slug = Anti_xss($_GET["slug"]);
    if (!($row = $db->get_row(" SELECT * FROM `posts` WHERE `slug` = '" . $slug . "' "))) {
        new Redirect('/tin-tuc');
    }
} else {
    new Redirect('/tin-tuc');
}
$title = $row['title'] . ' | ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');

?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
<div class="ws-mb-[2rem]">
    <div style="font-family:'Roboto Condensed', sans-serif;">
        <div>
            <div class="ws-w-full ws-max-w-6xl ws-mx-auto ws-py-4 ws-px-2 md:ws-px-0 ws-mb-4 md:ws-mb-6">
                <h4 class="ws-font-bold ws-text-2xl">TIN TỨC</h4>
                <div class="ws-text-sm"><a class="hover:ws-text-red-600" href="/">Trang chủ </a><span><i style="top:1px;" class="ws-relative bx bx-chevron-right"></i></span><a class="hover:ws-text-red-600" href="/tin-tuc"> Tin tức </a><span><i style="top:1px;" class="ws-relative bx bx-chevron-right"></i></span><a class="hover:ws-text-red-600" href="/tin-tuc?keyword=&category=<?=$row["category_id"]?>"><?=getRowRealtime("post_category", $row["category_id"], "name")?></a><span><i style="top:1px;" class="ws-relative bx bx-chevron-right"></i></span><span class="ws-text-zinc-600"><?= $row['title'] ?></span></div>
            </div>
        </div>
        <div class="ws-w-full ws-max-w-6xl ws-mx-auto ws-px-2 md:ws-px-0">
            <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-mb-4">
                <div class="ws-col-span-12 md:ws-col-span-8">
                    <h2 class="ws-text-2xl md:ws-text-3xl ws-font-bold"><?= $row['title'] ?></h2>
                    <div class="ws-my-2 ws-flex ws-items-center ws-text-gray-800 ws-font-medium">
                        <div><a class="hover:tws-ext-red-600" href="/tin-tuc?keyword=&category=<?=$row["category_id"]?>"><i style="top:1px;" class="ws-relative bx bxs-book-open"></i> <?=getRowRealtime("post_category", $row["category_id"], "name")?></a></div><span class="ws-mx-3">-</span>
                        <div><i style="top:1px;" class="ws-relative bx bx-time-five"></i> <?= $row['created_at'] ?></div>
                    </div>
                    <div class="v-content-post">
                        <?= base64_decode($row['content']) ?>
                    </div>
                    <div class="ws-my-2 ws-flex ws-justify-center"><a style="background:#3b5998;" class="ws-inline ws-block ws-px-3 ws-py-2 ws-rounded ws-text-white ws-mx-auto" href="https://www.facebook.com/sharer/sharer.php?u=<?=DOMAIN?>//tin-tuc/v/<?=$slug?>" target="_blank"><i style="top:1px;" class="ws-relative bx bxl-facebook-circle ws-mr-1"></i> Chia sẻ lên Facebook</a></div>
                </div>
                <div class="ws-col-span-12 md:ws-col-span-4">
                    <h3 class="ws-font-bold ws-text-xl ws-mb-2">Bài viết liên quan</h3>
                    <?php foreach ($db->get_list(" SELECT * FROM `posts` WHERE `status` = 1 AND `id` != '{$row['id']}' AND `category_id` = '{$row['category_id']}' ORDER BY `view` DESC ") as $popular):?>
                    <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-py-1">
                        <a href="/tin-tuc/v/<?=$popular['slug']?>" class="ws-col-span-12 ws-grid ws-grid-cols-12 ws-gap-2">
                            <div class="ws-col-span-4">
                                <img class="ws-inset-0 h-20 ws-border ws-p-1 ws-w-full ws-object-cover ws-object-center lazyLoad" src="/assets/images/lazyload.gif" data-src="<?= $popular['image'] ?>">
                            </div>
                            <div class="ws-col-span-8">
                                <h3 class="hover:ws-text-red-600 ws-transition ws-duration-200 ws-text-lg"> <?= $popular['title'] ?></h3>
                                <p class="ws-text-sm ws-text-gray-700 ws-uppercase ws-tracking-wide ws-mt-1"><?= $popular['created_at'] ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
?>