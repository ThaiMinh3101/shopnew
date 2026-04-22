<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (!@$user) {
    new Redirect('/');
    exit;
}
?>
<div class="ws-hidden md:ws-block ws-col-span-12 md:ws-col-span-3 ws-bg-white">
    <div class="ws-my-1 md:ws-px-3 md:ws-bg-transparent ws-rounded-none md:ws-rounded">
        <div class="ws-bg-white md:ws-bg-transparent ws-px-3 md:ws-px-0 ws-py-2 md:ws-py-0 ws-flex ws-mb-4"><img src="/assets/images/avt.png" class="ws-h-12 ws-rounded-full">
            <div class="ws-ml-2">
                <p><?= $data_user['username'] ?></p>
                <p class="ws-text-sm"><b>ID: <?= $data_user['id'] ?></b></p>
            </div>
        </div>
        <div class="sidebar ws-text-sm ws-text-zinc-700">
            <div class="ws--mx-3">
                <label class="ws-mt-2 ws-block ws-font-bold ws-text-red-600 ws-px-2"><small>Tài khoản</small></label>
                <?php if ($data_user['level'] == 'admin') : ?>
                    <a href="/cpanel/home" class="menu-item ws-py-2 hover:ws-bg-red-600 hover:ws-text-white ws-px-2 ws-block ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Admin
                        Panel</a>
                <?php endif; ?>
                <a href="/customer/profile" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Thông tin tài khoản</a>
                <label class="ws-mt-2 ws-block ws-font-bold ws-text-red-600 ws-px-2"><small>LỊCH
                        SỬ</small></label>
                <a href="/customer/transactions" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Lịch sử
                    nạp tiền</a>
                <a href="/customer/minigames" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Minigame đã chơi</a>
                <a href="/customer/withdraws" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Rút vật phẩm</a>
                <a href="/customer/wishlists" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Giỏ hàng đã thêm</a>
                <a href="/customer/nicks" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Mua tài
                    khoản (nick)</a>
                <label class="ws-mt-2 ws-block ws-font-bold ws-text-red-600 ws-px-2"><small>DỊCH
                        VỤ</small></label>

                <a href="/customer/services" class="menu-item ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Đơn cày
                    thuê</a>
                <label class="ws-mt-2 ws-block ws-font-bold ws-text-red-600 ws-px-2"><small>KHÁC</small></label>
                <a class="menu-item ws-cursor-pointer ws-py-2 ws-px-2 ws-block hover:ws-bg-red-600 hover:ws-text-white ws-rounded ws-font-medium" href="/logout"><i class="ws-relative ws-top-[1px] bx bx-chevron-right"></i> Đăng
                    xuất</a>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        var url = window.location.pathname;
        var urlRegExp = new RegExp(url.replace(/\/$/, '') + "$");
        $('.menu-item').each(function() {
            if (urlRegExp.test(this.href.replace(/\/$/, ''))) {
                $(this).addClass('ws-bg-red-600 ws-text-white');
            }
        });
    });
</script>