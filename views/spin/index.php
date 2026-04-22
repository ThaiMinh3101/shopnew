<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (isset($_GET['id'])) {
    $id = Anti_xss($_GET['id']);
    $row = $db->get_row(" SELECT * FROM `spin_quests` WHERE `id` = '" . $id . "'  ");
    if (!$row) {
        new Redirect('/');
    }
} else {
    new Redirect('/');
}
$title = $row['name'] . ' | ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<style>
    @media only screen and (min-width: 640px) {
        .swiper {
            height: 285px;
            width: 45%
        }

        .swiper-slide {
            background-image: url(/assets/images/az.png);
            background-position: 50%;
            background-repeat: no-repeat;
            background-size: 95% 90%;
            color: #000;
            padding-left: 30px;
            padding-right: 30px;
            padding-top: 8%
        }
    }

    .swiper-slide {
        align-items: center;
        display: flex;
        font-weight: 700;
        justify-content: center
    }

    .swiper {
        height: 250px;
        width: 95%
    }

    @media only screen and (max-width: 639px) {
        .swiper-slide {
            background-image: url(/assets/images/az.png);
            background-position: 50%;
            background-repeat: no-repeat;
            background-size: 95% 90%;
            color: #000;
            padding-left: 30px;
            padding-right: 30px;
            padding-top: 45px
        }
    }

    @media only screen and (min-width: 640px) {
        .swiper {
            height: 285px;
            width: 45%
        }

        .swiper-slide {
            background-image: url(/assets/images/az.png);
            background-position: 50%;
            background-repeat: no-repeat;
            background-size: 95% 90%;
            color: #000;
            padding-left: 30px;
            padding-right: 30px;
            padding-top: 8%
        }
    }

    @media only screen and (max-width: 639px) {
        .swiper-slide {
            background-image: url(/assets/images/az.png);
            background-position: 50%;
            background-repeat: no-repeat;
            background-size: 95% 90%;
            color: #000;
            padding-left: 30px;
            padding-right: 30px;
            padding-top: 45px
        }
    }

    .swiper-slide {
        align-items: center;
        display: flex;
        font-weight: 700;
        justify-content: center
    }

    .center-container {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 1rem;
    }

    .button-grid {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        /* Khoảng cách giữa các nút */
        width: 100%;
        max-width: 600px;
        /* Giới hạn chiều rộng của lưới để căn giữa */
    }

    .button-col {
        flex: 1;
        max-width: 200px;
        /* Đảm bảo nút không quá lớn */
    }
</style>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
    <div class="ws-mb-[2rem] ws-bg-white" style="margin-top:20px">
        <div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:70vh;">
            <div class="ws-pb-8">
                <div class="ws-grid ws-grid-cols-12 ws-gap-x-6 ws-gap-y-2">
                    <div class="ws-col-span-12 lg:ws-col-span-9 ws--mx-2 md:ws-mx-0">
                        <div class="ws-bg-white ws-rounded">
                            <div class="ws-p-3 ws-px-4 ws-border-b ws-border-zinc-100">
                                <h2 class="ws-mb-1 ws-block ws-uppercase ws-font-bold ws-text-xl ws-text-red-500"><?= $row['name'] ?></h2>
                                <div class="ws-font-medium ws-flex ws-items-center ws-justify-between">
                                    <div class="ws-text-sm ws-flex ws-items-center ws-relative"><span class="el-tag el-tag--success el-tag--dark"><span class="el-tag__content">Đang
                                                chơi: <b><?= rand(000, 999) ?></b><i class="ws-ml-1 ws-relative ws-top-[1px] bx bxs-user"></i></span></span>
                                    </div>
                                    <div>
                                        <span id="thele">
                                            <span class="el-tag el-tag--primary el-tag--light ws-mr-2 ws-cursor-pointer">
                                                <span class="el-tag__content" @click="openTheleModal"> Thể lệ</span>
                                            </span>
                                            <el-dialog v-model="centerDialogThele" :center="true">
                                                <template #title>
                                                    <div class="ws-text-red-500 ws-font-bold text-start">
                                                        <i class="ws-relative bx bxs-bell-ring ws-text-xl"></i> THỂ LỆ
                                                        MINIGAME
                                                    </div>
                                                </template>
                                                <div>
                                                    <?= $row['descr'] ?>
                                                </div>
                                                <template #footer>
                                                    <div class="dialog-footer">
                                                        <el-button type="primary" @click="closeThele">Đóng</el-button>
                                                    </div>
                                                </template>
                                            </el-dialog>
                                        </span>

                                        <a href="/customer/minigames">
                                            <span class="el-tag el-tag--primary el-tag--light">
                                                <span class="el-tag__content">Lịch sử chơi</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div style="background: url() center center; background-size: cover; background-repeat: no-repeat" class="ws-gwrapper">
                                <div>
                                    <div class="ws-gmain ws-relative">
                                        <div class="ws-bg-zinc-100 ws-rounded ws-px-2 ws-py-1 ws-h-9 ws-absolute ws-top-[2%] ws-right-[2%] ws-left-[2%]">
                                            <span style="z-index:1;" class="ws-absolute ws-top-[6px] ws-bg-zinc-100 ws-h-6 ws-w-8 ws-inline-block"><i class="ws-bg-gradient-to-r ws-from-pink-500 ws-to-red-600 ws-bg-clip-text ws-text-transparent ws-text-2xl bx bxs-volume-full"></i></span>
                                            <marquee behavior="scroll" onmouseover="this.stop();" onmouseout="this.start();">
                                                <span class="ws-text-xs ws-mr-2"> Danh sách trúng thưởng:</span>
                                                <?php foreach ($db->get_list("SELECT * FROM `spin_quest_logs` ORDER BY `id` DESC LIMIT 20") as $log) : ?>
                                                    <span class="ws-inline-block ws-text-zinc-600 ws-font-medium ws-mr-8 ws-text-xs"><b class="ws-text-red-600"><i class="ws-relative ws-top-[1.5px] bx bxs-user"></i>
                                                            <?= mb_substr($log['username'], 0, 5) . '*****' ?></b>
                                                        - <span class="ws-capitalize">Bạn Nhận Được <?= $log['prize'] ?>
                                                            <?= $log['unit'] ?></span></span>
                                                <?php endforeach; ?>
                                            </marquee>
                                        </div>
                                        <div class="ws-flex ws-items-center ws-justify-center ws-relative ws-pt-14 ws-py-10 md:ws-py-20">
                                            <img class="ws-w-[90%] md:ws-w-[70%] ws-fz lazyLoad" style="transform: rotate(0deg);" src="/assets/images/lazyload.gif" data-src="<?= $row['image'] ?>" id="spin">
                                            <img src="<?= $row['play'] ?>" class="ws-absolute ws-top-[38%] md:ws-top-[37%] ws-w-[19%] md:ws-w-[15%] ws-cursor-pointer start-spin" id="start">
                                        </div>
                                        <div id="rewardModal" class="ws-absolute ws-top-0 ws-left-0 ws-right-0 ws-bottom-0 ws-flex ws-items-center ws-justify-center" style="background: rgba(0, 0, 0, 0.69); z-index: 5;display: none;">
                                            <div class="swiper swiper-cards swiper-3d swiper-initialized swiper-horizontal swiper-watch-progress mySwiper">
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide ws-text-center ws-capitalize swiper-slide-visible swiper-slide-active" style="z-index: 1; transform: translate3d(0px, 0px, 0px) rotateZ(0deg) scale(1);">
                                                        <span id="textreward"></span>
                                                        <div class="swiper-slide-shadow swiper-slide-shadow-cards" style="opacity: 0;"></div>
                                                    </div>
                                                </div>

                                                <div class="ws-mt-4 ws-flex ws-justify-center">
                                                    <button id="playAgainButton" aria-disabled="false" type="button" class="el-button" style="--el-button-bg-color: #626aef; --el-button-text-color: var(--el-color-white); --el-button-border-color: #626aef; --el-button-hover-bg-color: rgb(145, 151, 244); --el-button-hover-text-color: var(--el-color-white); --el-button-hover-border-color: rgb(145, 151, 244); --el-button-active-bg-color: rgb(82, 89, 195); --el-button-active-border-color: rgb(82, 89, 195);" fdprocessedid="tdka1">
                                                        <span class="">Chơi Tiếp</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="ws-py-4 ws-flex ws-items-center ws-justify-center ws-px-5 ws-w-full">
                                        <div class="button-grid">
                                            <div class="button-col">
                                                <button aria-disabled="false" type="button" class="el-button el-button--warning el-button--large ws-w-full try-spin">
                                                    <span>Chơi Thử</span>
                                                </button>
                                            </div>
                                            <div class="button-col">
                                                <button aria-disabled="false" type="button" class="el-button el-button--primary el-button--large ws-w-full start-spin" id="start">
                                                    <span>Chơi Ngay</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ws-col-span-12 lg:ws-col-span-3">
                        <div class="ws-grid ws-grid-cols-12 md:ws-gap-2 ws-gap-4 ws-bg-red-500 ws-rounded ws-py-2 ws-px-3 ws-mb-4 ws-mt-4">

                            <div class="ws-col-span-12"><a href="/customer/withdraws" class="ws-w-full"><button ariadisabled="false" type="button" class="el-button el-button--large ws-w-full" style="--el-button-bg-color:white;--el-button-text-color:var(--el-color-black);--el-button-border-color:white;--el-button-hover-bg-color:rgb(255, 255, 255);--el-button-hover-text-color:var(--el-color-black);--el-button-hover-border-color:rgb(255, 255, 255);--el-button-active-bg-color:rgb(208, 208, 208);--el-button-active-border-color:rgb(208, 208, 208);" fdprocessedid="4gctw"><span class="">Rút vật phẩm</span></button></a></div>
                        </div>
                        <div><label class="ws-block ws-mb-1 md:ws-text-lg ws-font-bold">MINIGAME ĐỀ XUẤT</label>
                            <div class="ws-grid ws-grid-cols-12 ws-gap-3 md:ws-gap-4 lg:ws-gap-5">
                                <?php foreach ($db->get_list("SELECT * FROM `spin_quests` WHERE `status` = 1 AND `id` != '{$row['id']}'") as $spin) : ?>
                                    <div class="ws-col-span-6 md:ws-col-span-12">
                                        <a href="/vongquay/<?= $spin['id'] ?>">
                                            <div class="ws-relative"><img src="<?= $spin['cover'] ?>" class="ws-rounded-lg ws-w-full md:ws-h-[9.5rem]"><span class="ws-absolute ws-font-semibold ws-bottom-[5px] ws-right-[5px] ws-bg-blue-600 ws-rounded ws-px-2 ws-text-xs ws-text-white"><small><span class="ws-inline-block">Đã chơi: 6.2K</span>
                                                        <div class="el-divider el-divider--vertical" style="--el-border-style:solid;" role="separator"></div><span class="ws-inline-block">Xem: 8.6K</span>
                                                    </small></span></div>
                                            <div class="ws-min-h-[50px]"><label class="ws-block ws-font-medium ws-text-xs md:ws-text-sm ws-text-zinc-900"><?= $spin['name'] ?></label>
                                                <div><span class="ws-mr-2 ws-font-semibold ws-text-xs md:ws-text-base ws-text-red-600"><?= format_cash($spin['price']) ?>
                                                        VNĐ</span></div>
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
    </div>

    <script src="/assets/js/rotate.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    <script>
        var id = <?= $id ?>;
        document.getElementById('playAgainButton').addEventListener('click', function() {
            var modal = document.getElementById('rewardModal');
            modal.style.display = 'none';
        });

        function showModal() {
            var modal = document.getElementById('rewardModal');
            modal.style.display = 'flex';
        }
        $(document).ready(function() {

            var bRotate = false;
            var audio = new Audio('/assets/mp3/congratulation.mp3');

            function rotateFn(angles, txt, type) {
                bRotate = !bRotate;
                $('#spin').stopRotate();
                $('#spin').rotate({
                    angle: 0,
                    animateTo: angles + 1800,
                    duration: 4000,
                    callback: function() {
                        var awar = txt;
                        showModal();
                        $('#textreward').text(awar)
                        bRotate = !bRotate;
                        audio.play();
                        confetti();
                    }
                });
                // Play spin sound
            }
            $('.start-spin').click(function() {
                if (bRotate) {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: '/model/spin-quest',
                    dataType: "JSON",
                    data: {
                        id: id,
                        csrf_token: csrf_token,
                        action: 'play'
                    },
                    success: function(r) {
                        if (r.status == "success") {
                            rotateFn(r.location, r.msg, "success");
                        } else {
                            Swal.fire('Oops ...', r.msg, 'error');
                        }

                    },
                    error: function(e) {
                        Swal.fire('Oops ...', 'Đã xảy ra lỗi', 'error');
                    }
                });
            });
            $('.try-spin').click(function() {
                if (bRotate) {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: '/model/spin-quest',
                    dataType: "JSON",
                    data: {
                        id: id,
                        csrf_token: csrf_token,
                        action: 'try'
                    },
                    success: function(r) {
                        if (r.status == "success") {
                            rotateFn(r.location, r.msg, "success");
                        } else {
                            Swal.fire('Oops ...', r.msg, 'error');
                        }

                    },
                    error: function(e) {
                        Swal.fire('Oops ...', 'Đã xảy ra lỗi', 'error');
                    }
                });
            });


        });

        function confetti() {
            var onlyOnKonami = false;

            $(function() {
                // Globals
                var $window = $(window),
                    random = Math.random,
                    cos = Math.cos,
                    sin = Math.sin,
                    PI = Math.PI,
                    PI2 = PI * 2,
                    timer = undefined,
                    frame = undefined,
                    confetti = [];

                var runFor = 2000
                var isRunning = true

                setTimeout(() => {
                    isRunning = false
                }, runFor);

                // Settings
                var konami = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65],
                    pointer = 0;

                var particles = 150,
                    spread = 20,
                    sizeMin = 5,
                    sizeMax = 12 - sizeMin,
                    eccentricity = 10,
                    deviation = 100,
                    dxThetaMin = -.1,
                    dxThetaMax = -dxThetaMin - dxThetaMin,
                    dyMin = .13,
                    dyMax = .18,
                    dThetaMin = .4,
                    dThetaMax = .7 - dThetaMin;

                var colorThemes = [
                    function() {
                        return color(200 * random() | 0, 200 * random() | 0, 200 * random() | 0);
                    },
                    function() {
                        var black = 200 * random() | 0;
                        return color(200, black, black);
                    },
                    function() {
                        var black = 200 * random() | 0;
                        return color(black, 200, black);
                    },
                    function() {
                        var black = 200 * random() | 0;
                        return color(black, black, 200);
                    },
                    function() {
                        return color(200, 100, 200 * random() | 0);
                    },
                    function() {
                        return color(200 * random() | 0, 200, 200);
                    },
                    function() {
                        var black = 256 * random() | 0;
                        return color(black, black, black);
                    },
                    function() {
                        return colorThemes[random() < .5 ? 1 : 2]();
                    },
                    function() {
                        return colorThemes[random() < .5 ? 3 : 5]();
                    },
                    function() {
                        return colorThemes[random() < .5 ? 2 : 4]();
                    }
                ];

                function color(r, g, b) {
                    return 'rgb(' + r + ',' + g + ',' + b + ')';
                }

                // Cosine interpolation
                function interpolation(a, b, t) {
                    return (1 - cos(PI * t)) / 2 * (b - a) + a;
                }

                // Create a 1D Maximal Poisson Disc over [0, 1]
                var radius = 1 / eccentricity,
                    radius2 = radius + radius;

                function createPoisson() {
                    // domain is the set of points which are still available to pick from
                    // D = union{ [d_i, d_i+1] | i is even }
                    var domain = [radius, 1 - radius],
                        measure = 1 - radius2,
                        spline = [0, 1];
                    while (measure) {
                        var dart = measure * random(),
                            i, l, interval, a, b, c, d;

                        // Find where dart lies
                        for (i = 0, l = domain.length, measure = 0; i < l; i += 2) {
                            a = domain[i], b = domain[i + 1], interval = b - a;
                            if (dart < measure + interval) {
                                spline.push(dart += a - measure);
                                break;
                            }
                            measure += interval;
                        }
                        c = dart - radius, d = dart + radius;

                        // Update the domain
                        for (i = domain.length - 1; i > 0; i -= 2) {
                            l = i - 1, a = domain[l], b = domain[i];
                            // c---d          c---d  Do nothing
                            //   c-----d  c-----d    Move interior
                            //   c--------------d    Delete interval
                            //         c--d          Split interval
                            //       a------b
                            if (a >= c && a < d)
                                if (b > d) domain[l] = d; // Move interior (Left case)
                                else domain.splice(l, 2); // Delete interval
                            else if (a < c && b > c)
                                if (b <= d) domain[i] = c; // Move interior (Right case)
                                else domain.splice(i, 0, c, d); // Split interval
                        }

                        // Re-measure the domain
                        for (i = 0, l = domain.length, measure = 0; i < l; i += 2)
                            measure += domain[i + 1] - domain[i];
                    }

                    return spline.sort();
                }

                // Create the overarching container
                var container = document.createElement('div');
                container.style.position = 'fixed';
                container.style.top = '0';
                container.style.left = '0';
                container.style.width = '100%';
                container.style.height = '0';
                container.style.overflow = 'visible';
                container.style.zIndex = '9999';

                // Confetto constructor
                function Confetto(theme) {
                    this.frame = 0;
                    this.outer = document.createElement('div');
                    this.inner = document.createElement('div');
                    this.outer.appendChild(this.inner);

                    var outerStyle = this.outer.style,
                        innerStyle = this.inner.style;
                    outerStyle.position = 'absolute';
                    outerStyle.width = (sizeMin + sizeMax * random()) + 'px';
                    outerStyle.height = (sizeMin + sizeMax * random()) + 'px';
                    innerStyle.width = '100%';
                    innerStyle.height = '100%';
                    innerStyle.backgroundColor = theme();

                    outerStyle.perspective = '50px';
                    outerStyle.transform = 'rotate(' + (360 * random()) + 'deg)';
                    this.axis = 'rotate3D(' +
                        cos(360 * random()) + ',' +
                        cos(360 * random()) + ',0,';
                    this.theta = 360 * random();
                    this.dTheta = dThetaMin + dThetaMax * random();
                    innerStyle.transform = this.axis + this.theta + 'deg)';

                    this.x = $window.width() * random();
                    this.y = -deviation;
                    this.dx = sin(dxThetaMin + dxThetaMax * random());
                    this.dy = dyMin + dyMax * random();
                    outerStyle.left = this.x + 'px';
                    outerStyle.top = this.y + 'px';

                    // Create the periodic spline
                    this.splineX = createPoisson();
                    this.splineY = [];
                    for (var i = 1, l = this.splineX.length - 1; i < l; ++i)
                        this.splineY[i] = deviation * random();
                    this.splineY[0] = this.splineY[l] = deviation * random();

                    this.update = function(height, delta) {
                        this.frame += delta;
                        this.x += this.dx * delta;
                        this.y += this.dy * delta;
                        this.theta += this.dTheta * delta;

                        // Compute spline and convert to polar
                        var phi = this.frame % 7777 / 7777,
                            i = 0,
                            j = 1;
                        while (phi >= this.splineX[j]) i = j++;
                        var rho = interpolation(
                            this.splineY[i],
                            this.splineY[j],
                            (phi - this.splineX[i]) / (this.splineX[j] - this.splineX[i])
                        );
                        phi *= PI2;

                        outerStyle.left = this.x + rho * cos(phi) + 'px';
                        outerStyle.top = this.y + rho * sin(phi) + 'px';
                        innerStyle.transform = this.axis + this.theta + 'deg)';
                        return this.y > height + deviation;
                    };
                }


                function poof() {
                    if (!frame) {
                        // Append the container
                        document.body.appendChild(container);

                        // Add confetti

                        var theme = colorThemes[onlyOnKonami ? colorThemes.length * random() | 0 : 0],
                            count = 0;

                        (function addConfetto() {

                            if (onlyOnKonami && ++count > particles)
                                return timer = undefined;

                            if (isRunning) {
                                var confetto = new Confetto(theme);
                                confetti.push(confetto);

                                container.appendChild(confetto.outer);
                                timer = setTimeout(addConfetto, spread * random());
                            }
                        })(0);


                        // Start the loop
                        var prev = undefined;
                        requestAnimationFrame(function loop(timestamp) {
                            var delta = prev ? timestamp - prev : 0;
                            prev = timestamp;
                            var height = $window.height();

                            for (var i = confetti.length - 1; i >= 0; --i) {
                                if (confetti[i].update(height, delta)) {
                                    container.removeChild(confetti[i].outer);
                                    confetti.splice(i, 1);
                                }
                            }

                            if (timer || confetti.length)
                                return frame = requestAnimationFrame(loop);

                            // Cleanup
                            document.body.removeChild(container);
                            frame = undefined;
                        });
                    }
                }

                $window.keydown(function(event) {
                    pointer = konami[pointer] === event.which ?
                        pointer + 1 :
                        +(event.which === konami[0]);
                    if (pointer === konami.length) {
                        pointer = 0;
                        poof();
                    }
                });

                if (!onlyOnKonami) poof();
            });
        }
    </script>
    <?php
    require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
    ?>