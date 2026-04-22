<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
$title = 'Chính sách bảo mật ' . ' - ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem]">
        <div style="font-family: 'Roboto Condensed', sans-serif;">
            <div class="ws-max-w-6xl ws-mx-auto ws-px-2 ws-my-4">
                <h2 class="ws-mb-2 ws-font-semibold ws-text-2xl">CHÍNH SÁCH BẢO MẬT</h2>
                <div class="ws-bg-white ws-p-3">
                    <?= $db->site('page_policy') ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>