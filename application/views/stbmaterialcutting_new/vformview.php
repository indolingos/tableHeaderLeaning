<style type="text/css">
    .font {
        font-size: 12px;
    }

    #table td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-eye mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Bagian Penerima</label>
                            <div class="col-sm-3">
                                <input type="text" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document; ?>">
                                    <input type="hidden" id="id" name="id" value="<?= $data->id; ?>">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= $data->date_document; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->e_bagian_receive_name; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="form-group row">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
            <div class="col-sm-6 text-right"><span class="text-right mr-1"><?= $this->doc_qe; ?></span></div>
        </div>
        <div class="table-responsive">
            <table id="sitabel" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th>WIP</th>
                        <th>Nama WIP</th>
                        <th>Warna</th>
                        <th>Size</th>
                        <th>Material</th>
                        <th>Nama Material</th>
                        <th>Satuan</th>
                        <th class="text-right" width="8%;">Sisa FC</span></th>
                        <th class="text-right" width="8%;">Stock</span></th>
                        <th class="text-right" width="8%;">Kebutuhan</th>
                        <th class="text-right" width="8%;">Hasil Gelaran</th>
                        <th class="text-right" width="8%;">P. Gelar</th>
                        <th class="text-right" width="8%;">V Set</th>
                        <th class="text-right" width="15%;">QTY Kirim</th>
                        <th class="text-right" width="15%;">Gelaran</th>
                        <th class="text-right" width="8%;">QTY Product</th>
                        <th width="15%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php $i = 0;
                    if ($datadetail) {
                        foreach ($datadetail as $key) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><b><?= $i; ?></b></spanx>
                                    <input type="hidden" value="<?= $key->id_fccutting_material_new ?>" id="id_forecast_cutting<?= $i ?>">
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $key->id_product_wip; ?>" name="id_product_wip<?= $i; ?>">
                                    <?= $key->i_product_wip; ?>
                                </td>
                                <td>
                                    <?= $key->e_product_wipname; ?>
                                </td>
                                <td><?= $key->e_color_name; ?></td>
                                <td><?= $key->e_size_remark ?></td>
                                <td>
                                    <?= $key->i_material; ?>
                                </td>
                                <td>
                                    <?= $key->e_material_name; ?>
                                </td>
                                <td>
                                    <?= $key->e_satuan_name; ?>
                                </td>
                                <td class="text-right">
                                    <?= $key->n_quantity_fc / 1; ?>
                                </td>
                                <td class="text-right">
                                    <span class="stock_<?= $i; ?>"><?= number_format($key->n_saldo_akhir, 3, ".", ""); ?></span>
                                </td>
                                <td class="text-right">
                                    <?= $key->n_quantity_kebutuhan; ?>
                                </td>
                                <td class="text-right">
                                    <?= $key->n_quantity_hasil_gelar / 1; ?>
                                </td>
                                <td class="text-right">
                                    <span id="v_gelar<?= $i; ?>"><?= $key->v_gelar; ?></span>
                                </td>
                                <td class="text-right">
                                    <span id="v_set<?= $i; ?>"><?= $key->v_set; ?></span>
                                </td>
                                <td class="table-danger text-right">
                                    <?= $key->n_quantity; ?>
                                </td>
                                <td class="table-danger text-right">
                                    <span id="n_gelaran<?= $i; ?>"><?= $key->n_quantity_gelaran / 1; ?></span>
                                </td>
                                <td class="text-right">
                                    <span id="qty_product<?= $i; ?>">0</span>
                                </td>
                                <td><?= $key->e_remark ?>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        fixedtable($('#sitabel'));

        for (let i = 1; i <= $('#jml').val(); i++) {
            hitung_qty_product(i);
        }
    });

    function hitung_qty_product(i) {
        let n_gelar = parseFloat($(`#n_gelaran${i}`).text());
        let v_set = parseFloat($(`#v_set${i}`).text());

        let qty_product = n_gelar * v_set;
        $(`#qty_product${i}`).text(qty_product.toFixed(2)); 
    }
</script>