<style>
    .mb-25 {
        margin-bottom: 25px;
    }

    ul.vertical-header {
        flex-grow: 1;
    }

    ul.vertical-header li:nth-child(1) {
        background-color: #f0ad4e;
        font-weight: 600;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $periode ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Kode</label>
                        <label class="col-md-3">Nama Pelanggan</label>
                        <label class="col-md-3">Kota</label>
                        <label class="col-md-3">Telepon</label>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $customer->i_customer ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" value="<?= $customer->e_customer_name ?>" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $customer->e_city_name ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $customer->e_customer_phone; ?>" class="form-control input-sm" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-6">Alamat</label>
                        <label class="col-md-3">Plafon</label>
                        <label class="col-md-1">TOP</label>
                        <label class="col-md-2">Terdaftar</label>
                        <div class="col-sm-6">
                            <textarea name="keterangan" rows="2" readonly class="form-control text-left"><?= $customer->e_customer_address ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= 0 ?>" class="form-control input-sm text-right" readonly>
                        </div>
                        <div class="col-sm-1">
                            <input type="text" value="<?= $customer->n_customer_toplength; ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-2">
                            <?php $terdaftar = date('d-m-Y', strtotime($customer->d_approve)) ?>
                            <input type="text" value="<?= $terdaftar ?>" class="form-control input-sm" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $periode ?>','#main'); return false;"><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row mb-25">
                    <div class="col-md-3">
                        <label>Jumlah Order <i>(Per Bulan)</i></label>
                        <div class="wrapper" style="display: flex; justify-content: center; position:relative; ">
                            <input type="text" value="<?= number_format($detail->jumlah_order_min, 0, ".", ",") ?>" class="form-control form-control-sm mr-2 input-sm" readonly>_
                            <input type="text" value="<?= number_format($detail->jumlah_order_max, 0, ".", ",") ?>" class="form-control form-control-sm ml-2 input-sm" readonly>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <label>Rata-rata Order</label>
                        <input type="text" value="<?= number_format($detail->rata_rata_order, 0, ".", ",") ?>" class="form-control input-sm" readonly>
                    </div>
                    <div class="col-md-3">
                        <label>Lama Bayar <i>(Per Bulan)</i></label>
                        <div class="wrapper" style="display: flex; justify-content: center; position:relative; ">
                            <input type="text" value="<?= @$detail->lama_bayar_min ?> hari" class="form-control form-control-sm mr-2 input-sm" readonly>_
                            <input type="text" value="<?= @$detail->lama_bayar_max ?> hari" class="form-control form-control-sm ml-2 input-sm" readonly>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <label>Rata-rata Bayar</label>
                        <input type="text" value="<?= @$detail->lama_bayar_avg ?> hari" class="form-control input-sm" readonly>
                    </div>
                </div>
                <div class="row mb-25">
                    <div class="col-sm-3">
                        <label>Order Terendah <i>(Per Nota)</i></label>
                        <input type="text" value="<?= number_format($detail->nota_order_min, 0, ".", ",") ?>" class="form-control input-sm" readonly>
                    </div>
                    <div class="col-sm-3">
                        <label>Order Tertinggi <i>(Per Nota)</i></label>
                        <input type="text" value="<?= number_format($detail->nota_order_max, 0, ".", ",") ?>" class="form-control input-sm" readonly>
                    </div>
                    <div class="col-sm-3">
                        <label>Cara Bayar</label>
                        <input type="text" value="<?= @$detail->cara_bayar ?>" class="form-control input-sm" readonly>
                    </div>
                    <div class="col-sm-3">
                        <label>PKP</label>
                        <input type="text" value="<?= $detail->pkp ?>" class="form-control input-sm" readonly>
                    </div>
                </div>
                <div class="row mb-25">
                    <div class="col-sm-3">
                        <label>Terakhir Order</label>
                        <?php $last_order_total = number_format($detail->last_order_total, 0, ".", ","); ?>
                        <?php $last_order_date = ($detail->last_order_date == '-') ? '-' : date('d-m-Y', strtotime($detail->last_order_date)); ?>
                        <input type="text" value="<?= $last_order_total . ' (' . $last_order_date . ')'  ?>" class="form-control input-sm" readonly>
                    </div>
                </div>

                <div class="row mb-25" style="width:100%;">
                    <div class="" style="padding-left: 8px; display: flex; width:100%;">
                        <ul class="list-group vertical-header">
                            <li class="list-group-item">Bulan & Tahun</li>
                            <li class="list-group-item">Order</li>
                            <li class="list-group-item">Lama Bayar</li>
                        </ul>
                        <?php
                        $summary = $detail->monthly->result() ?? [];
                        $bulan = getBulan();
                        ?>

                        <?php for ($i = 1; $i <= 6; $i++) {
                            $_bulan = sprintf('%02d', $i);
                            $text_order = 'Belum Order';
                            $text_bayar = 'Belum Bayar';

                            foreach ($summary as $sum) {
                                if ($sum->month == $_bulan) {
                                    $text_order = number_format($sum->v_bersih, 0, ".", ",");
                                    $text_bayar = $sum->lama_bayar ?? '-';
                                }
                            }
                        ?>
                            <ul class="list-group vertical-header">
                                <li class="list-group-item"><?= $bulan[$_bulan] ?></li>
                                <li class="list-group-item"><?= $text_order ?></li>
                                <li class="list-group-item"><?= $text_bayar ?></li>
                            </ul>
                        <?php } ?>
                    </div>
                </div>

                <div class="row mb-25" style="width:100%;">
                    <div class="" style="padding-left: 8px; display: flex; width:100%;">
                        <ul class="list-group vertical-header">
                            <li class="list-group-item">Bulan & Tahun</li>
                            <li class="list-group-item">Order</li>
                            <li class="list-group-item">Lama Bayar</li>
                        </ul>
                        <?php for ($i = 7; $i <= 12; $i++) {
                            $_bulan = sprintf('%02d', $i);
                            $text_order = 'Belum Order';
                            $text_bayar = 'Belum Bayar';

                            foreach ($summary as $sum) {
                                if ($sum->month == $_bulan) {
                                    $text_order = number_format($sum->v_bersih, 0, ".", ",");
                                    $text_bayar = $sum->lama_bayar;
                                }
                            }
                        ?>
                            <ul class="list-group vertical-header">
                                <li class="list-group-item"><?= $bulan[$_bulan] ?></li>
                                <li class="list-group-item"><?= $text_order ?></li>
                                <li class="list-group-item"><?= $text_bayar ?></li>
                            </ul>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>

</script>