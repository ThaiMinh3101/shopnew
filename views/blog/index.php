<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
$title = 'Tin tức' . ' - ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
if (isset($_GET["limit"])) {
    $limit = (int) Anti_xss($_GET["limit"]);
} else {
    $limit = 5;
}
if (isset($_GET["page"])) {
    $page = Anti_xss((int) $_GET["page"]);
} else {
    $page = 1;
}
$from = ($page - 1) * $limit;
$where = " `status` = 1 ";
$keyword = "";
$category = "";
if (!empty($_GET["category"])) {
    $category = Anti_xss($_GET["category"]);
    $where .= " AND `category_id` = \"" . $category . "\" ";
}
if (!empty($_GET["keyword"])) {
    $keyword = Anti_xss($_GET["keyword"]);
    $where .= " AND `title` LIKE \"%" . $keyword . "%\" ";
}

$listDatatable = $db->get_list(" SELECT * FROM `posts` WHERE " . $where . " ORDER BY `stt` ASC LIMIT " . $from . "," . $limit . " ");
$totalDatatable = $db->num_rows(" SELECT * FROM `posts` WHERE " . $where . " ");
$urlDatatable = pagination_client(("/tin-tuc?keyword=" . $keyword . "&category=$category&"), $from, $totalDatatable, $limit);
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
<div class="ws-mb-[2rem]">
    <div style="font-family: 'Roboto Condensed', sans-serif;">
        <div class="ws-max-w-6xl ws-mx-auto ws-px-2 ws-my-4">
            <h2 class="ws-mb-2 ws-font-semibold ws-text-2xl">TIN TỨC</h2>
            <div class="ws-grid ws-grid-cols-12 ws-gap-4">
                <div class="ws-col-span-12 lg:ws-col-span-9">
                    <div>
                        <form class="md:ws-flex ws-items-center" action="" method="GET">
                            <input class="ws-h-10 ws-w-full md:ws-max-w-md ws-border ws-border-gray-300 ws-py-1 ws-px-4 focus:ws-outline-none" name="keyword" placeholder="Nhập từ khóa...">
                            <div class="ws-my-2 md:ws-my-0">
                                <button class="ws-h-10 ws-bg-blue-400 ws-border ws-border-blue-400 hover:ws-bg-blue-500 hover:ws-border-blue-500 ws-py-1 ws-px-4 ws-text-white focus:ws-outline-none"> Tìm kiếm </button>
                                <a href="/tin-tuc" class="ws-inline-flex ws-rounded-r ws-items-center ws-justify-center ws-h-10 ws-bg-red-500 ws-border ws-border-red-500 hover:ws-bg-red-600 hover:ws-bg-red-600 ws-py-1 ws-px-6 ws-text-white focus:ws-outline-none"> Tất cả </a>
                            </div>
                        </form>
                    </div>
                    <div class="ws-my-4 ws-w-full ws-flex ws-flex-col">
                        <?php if ($totalDatatable == 0) : ?>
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
                                <p>Không có bài viết nào</p>
                            </div>
                        <?php endif; ?>
                        <?php foreach ($listDatatable as $row) : ?>
                            <div class="ws-grid ws-grid-cols-12 ws-gap-4 ws-py-2 md:ws-p-0 md:ws-pr-8 ws-mb-3"><a href="/tin-tuc/v/<?= $row['slug'] ?>" class="ws-col-span-12 ws-grid ws-grid-cols-12 ws-gap-2">
                                    <div class="ws-col-span-12 md:ws-col-span-3">
                                        <div class="ws-overflow-hidden ws-select-none ws-inset-0 ws-h-56 md:ws-h-32 ws-w-full ws-bg-zinc-50"><img alt="<?= $row['title'] ?>" class="ws-select-none ws-rounded-lg ws-w-full ws-inset-0 ws-h-56 md:ws-h-32 ws-w-full lazyLoad" src="/assets/images/lazyload.gif" data-src="<?= $row['image'] ?>"></div>
                                    </div>
                                    <div class="ws-col-span-12 md:ws-col-span-9">
                                        <h3 class="hover:ws-text-red-600 ws-transition ws-duration-200 ws-font-semibold ws-text-xl ws-leading-tight"><?= $row['title'] ?></h3>
                                        <p class="ws-hidden md:ws-block ws-mt-2 ws-text-zinc-700 truncate-2-lines"><?= strip_tags(base64_decode($row['content'])) ?></p>
                                        <p class="ws-text-sm ws-text-zinc-700 ws-uppercase ws-tracking-wide ws-font-semibold ws-mt-2"><?= $row['created_at'] ?></p>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>

                    </div>
                    <div class="ws-mt-8 ws--mx-2 ws-flex ws-justify-center">
                        <div class="el-pagination is-background">
                            <?php echo $limit < $totalDatatable ? $urlDatatable : ""; ?>
                        </div>
                    </div>
                </div>
                <div class="ws-col-span-12 lg:ws-col-span-3">
                    <h3 class="ws-font-semibold ws-text-xl ws-mb-2">DANH MỤC</h3>
                    <?php foreach ($db->get_list(" SELECT * FROM `post_category` WHERE `status` = 1 ") as $category) : ?>
                        <div class="ws-pb-1">
                            <a class="hover:ws-text-red-600 ws-transition ws-duration-200 ws-text-zinc-700" href="/tin-tuc?keyword=&category=<?= $category["id"] ?>"><i class="ws-relative bx bxs-chevrons-right" style="top: 1px;"></i> <?= $category["name"] ?> (<?= $db->get_row(" SELECT COUNT(id) FROM `posts` WHERE `category_id` = '" . $category["id"] . "' ")["COUNT(id)"] ?? 0 ?>)</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
?>