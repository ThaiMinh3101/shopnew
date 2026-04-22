<?php
require_once(realpath($_SERVER["DOCUMENT_ROOT"] . '/shopnew') . '/libs/init.php');
if (isset($_GET['type'])) {
    $type = Anti_xss($_GET['type']);
    $row = $db->get_row(" SELECT * FROM `subcategory` WHERE `type_category` = '" . $type . "'  ");
    if (!$row) {
        new Redirect('/');
    }
    $detail_query = json_decode($row['detail'], true);
    $data_detail = $detail_query['data'];
} else {
    new Redirect('/');
}
$title = $detail_query['name_product'] . ' | ' . $db->site('title');
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/header.php');
?>
<div class="ws-px-2 ws-mx-auto ws-max-w-7xl" style="min-height:90vh;">
<div class="ws-mb-[2rem]" id="fill">
    <div class="ws-max-w-7xl ws-mx-auto ws-pb-12">
        <div class="ws-grid ws-grid-cols-12 ws-gap-2">
            <div class="ws-col-span-12">
                <div class="ws-rounded ws-pt-2 ws-mb-4">
                    <div>
                        <label class="ws-text-base"><small>DANH MỤC</small></label>
                        <h2 class="ws-block ws-uppercase ws-font-bold ws-text-lg ws-text-red-500"><?= $detail_query['name_product'] ?></h2>
                        <div class="ws-bg-white ws-rounded ws-px-2">
                            <div class="ws-py-2"><b class="ws-block ws-mb-2 ws-font-medium ws-text-sm ws-text-zinc-800">Lọc
                                    tìm kiếm</b>
                                <div class="ws-grid ws-grid-cols-12 ws-gap-4">
                                    <div class="ws-col-span-12 md:ws-col-span-3">
                                        <el-input v-model="id" type="number" size="large" placeholder="ID" id="id"></el-input>
                                    </div>
                                    <div class="ws-col-span-12 md:ws-col-span-3">
                                        <el-select v-model="sort" placeholder="Sắp xếp" size="large" id="sort">
                                            <el-option label="Giá từ thấp lên cao" value="asc"></el-option>
                                            <el-option label="Giá từ cao xuống thấp" value="desc"></el-option>
                                        </el-select>
                                    </div>
                                    <div class="ws-col-span-12 md:ws-col-span-3">
                                        <el-select v-model="price" placeholder="Tìm theo giá" size="large" id="price">
                                            <el-option label="Dưới 50K" value="duoi-50k"></el-option>
                                            <el-option label="Từ 50K - 200K" value="tu-50k-200k"></el-option>
                                            <el-option label="Từ 200K - 500K" value="tu-200k-500k"></el-option>
                                            <el-option label="Từ 500K - 1 Triệu" value="tu-500k-1-trieu"></el-option>
                                            <el-option label="Trên 1 Triệu" value="tren-1-trieu"></el-option>
                                            <el-option label="Trên 5 Triệu" value="tren-5-trieu"></el-option>
                                            <el-option label="Trên 10 Triệu" value="tren-10-trieu"></el-option>
                                        </el-select>
                                    </div>
                                    <?php
                                    for ($i = 0; $i < count($data_detail); $i++) {
                                        if ($data_detail[$i]['show'] == 'on') {
                                    ?>
                                            <div class="ws-col-span-12 md:ws-col-span-3">
                                                <?php if ($data_detail[$i]['type'] == 'input') { ?>
                                                    <el-input v-model="form.<?= $data_detail[$i]['name'] ?>" size="large" placeholder="<?= $data_detail[$i]['label'] ?>"></el-input>
                                                <?php } elseif ($data_detail[$i]['type'] == 'number') { ?>
                                                    <el-input v-model="form.<?= $data_detail[$i]['name'] ?>" type="number" size="large" placeholder="<?= $data_detail[$i]['label'] ?>"></el-input>
                                                <?php } elseif ($data_detail[$i]['type'] == 'select') { ?>

                                                    <el-select v-model="form.<?= $data_detail[$i]['name'] ?>" placeholder="<?= $data_detail[$i]['label'] ?>" size="large">
                                                        <?php
                                                        $explode = explode('|', $data_detail[$i]['value']);
                                                        for ($a = 0; $a < count($explode); $a++) {
                                                        ?>
                                                            <el-option :key="<?= $a ?>" label="<?= $explode[$a] ?>" value="<?= $explode[$a] ?>"></el-option>
                                                        <?php } ?>
                                                    </el-select>

                                                <?php } ?>
                                            </div>
                                    <?php }
                                    } ?>
                                    <div class="ws-col-span-12 md:ws-col-span-3"><button type="button" class="el-button el-button--primary el-button--large ws-w-full" @click="filter()">
                                            <span class="">Áp dụng</span>
                                        </button></div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ws-mb-4">
                    <div>
                        <div class="ws-more-hidden ws-more ws-leading-7 ws-mb-4 ws-bg-white ws-rounded ws-py-2 ws-px-3 ws-transition-all ws-duration-200 custom-height show-more--content active">
                            <?= $detail_query['thele'] ?>
                        </div>
                        <button id="showMoreButton" type="button" class="el-button el-button--primary el-button--small ws-relative ws-top-[-15px] ws-flex ws-justify-center">Xem thêm</button>
                        <button id="showLessButton" type="button" class="el-button el-button--primary el-button--small ws-relative ws-top-[-15px] ws-flex ws-justify-center" style="display: none;">Thu gọn</button>
                    </div>
                </div>
                <div>
                    <div id="list_account">

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var showMoreButton = document.getElementById('showMoreButton');
        var showLessButton = document.getElementById('showLessButton');
        var content = document.querySelector('.show-more--content');

        showMoreButton.addEventListener('click', function() {
            content.classList.remove('custom-height', 'active');
            showMoreButton.style.display = 'none';
            showLessButton.style.display = 'inline-block';
        });

        showLessButton.addEventListener('click', function() {
            content.classList.add('custom-height', 'active');
            showLessButton.style.display = 'none';
            showMoreButton.style.display = 'inline-block';
        });
    });
</script>
<script>
    const {
    } = ElementPlus;

    const fill = Vue.createApp({
        data() {
            return {
                page: 1,
                id: '',
                price: '',
                sort: '',
                type: "<?php echo $row['type_category']; ?>",
                form: {
                    <?php
                    for ($i = 0; $i < count($data_detail); $i++) {
                        if ($data_detail[$i]['show'] == 'on') {
                            if ($data_detail[$i]['type'] == 'input' || $data_detail[$i]['type'] == 'number') {
                                echo $data_detail[$i]['name'] . ": '',";
                            } elseif ($data_detail[$i]['type'] == 'select') {
                                echo $data_detail[$i]['name'] . ": '',";
                            }
                        }
                    }
                    ?>
                }
            };
        },
        methods: {
            load_account() {
                $("#list_account").hide();
                $.ajax({
                    type: 'POST',
                    url: '/model/account/list',
                    data: {
                        csrf_token: csrf_token,
                        page: this.page,
                        id: this.id,
                        price: this.price,
                        sort: this.sort,
                        <?php
                        for ($i = 0; $i < count($data_detail); $i++) {
                            if ($data_detail[$i]['show'] == 'on') {
                                if ($data_detail[$i]['type'] == 'input' || $data_detail[$i]['type'] == 'number' || $data_detail[$i]['type'] == 'select') {
                                    echo $data_detail[$i]['name'] . ": this.form." . $data_detail[$i]['name'] . ",";
                                }
                            }
                        }
                        ?>
                        type: this.type
                    },
                    success: function(response) {
                        $("#list_account").html('');
                        $('#list_account').empty().append(response);
                        $("#list_account").show();
                    }
                });
            },
            filter() {
                this.load_account();
            },
            changePage(newPage) {
                this.page = newPage;
                this.load_account();
            },
            handlePageClick(event) {
                const target = event.target;
                if (target.tagName === 'LI' && target.dataset.page) {
                    const newPage = Number(target.dataset.page);
                    this.changePage(newPage);
                }
            }
        },
        mounted() {
            this.load_account();
            document.getElementById('list_account').addEventListener('click', this.handlePageClick.bind(this));
        }
    });

    fill.use(ElementPlus);

    fill.mount('#fill');
</script>
<?php
require_once realpath($_SERVER['DOCUMENT_ROOT'] . '/shopnew' . '/views/footer.php');
?>