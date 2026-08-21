<style>
    .dropify-wrapper {
        height: 118px !important;
    }

    .table>tbody>tr>td,
    .table>tbody>tr>th,
    .table>tfoot>tr>td,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>thead>tr>th {
        padding: 3px 3px !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                        <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Periode Forecast</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="hidden" name="idocumentold" id="ibudgetingold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" required="" id="ibudgeting" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="hidden" id="idforecast" name="idforecast" required="" value="<?= $data->id_referensi; ?>">
                                <input type="text" class="form-control input-sm" readonly value="<?= $this->fungsi->mbulan($data->bulan) . ' ' . $data->tahun; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea id="eremark" name="eremark" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <?php if ($data->i_status == '1') { ?>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>

        <!-- <div class="white-box" id="detail" hidden>
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Item</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8"
                    cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center" width="12%;">Kode Material</th>
                            <th class="text-center">Nama Material</th>
                            <th class="text-center" width="12%;">Pemakaian</th>
                            <th class="text-center" width="12%;">Kebutuhan</th>
                            <th class="text-center" width="14%;">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        $group = "";
                        foreach ($datadetail as $key) {
                            $i++;
                            $no++;
                            if ($group == "") { ?>
                        <tr class="pudding">
                            <td colspan="4">Barang Jadi : <b><?= $key->i_product_base; ?> &nbsp;<?= ucwords(strtolower($key->e_product_basename)); ?>&nbsp;<?= ucwords(strtolower($key->e_color_name)); ?></b></td>
                            <td class="text-right">Qty : <b><?= $key->n_quantity; ?></b></td>
                            <td></td>
                        </tr>
                        <?php
                            } else {
                                if ($group != $key->id_product_base) { ?>
                        <tr class="pudding">
                            <td colspan="4">Barang Jadi : <b><?= $key->i_product_base; ?> &nbsp;<?= ucwords(strtolower($key->e_product_basename)); ?>&nbsp;<?= ucwords(strtolower($key->e_color_name)); ?></b></td>
                            <td class="text-right">Qty : <b><?= $key->n_quantity; ?></b></td>
                            <td></td>
                        </tr>
                        <?php $no = 1;
                                }
                            }
                            $group = $key->id_product_base;
                        ?>
                        <tr>
                            <td class="text-center"><?= $no; ?></td>
                            <td><?= $key->i_material; ?></td>
                            <td><?= ucwords(strtolower($key->e_material_name)); ?></td>
                            <td class="text-right"><?= number_format($key->pemakaian, 3); ?></td>
                            <td class="text-right"><?= number_format($key->kebutuhan, 3); ?></td>
                            <td><?= ucwords(strtolower($key->e_satuan_name)); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->

    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">

    <?php $i = 0;
    if ($bisbisan) { ?>
        <!--  <div class="white-box" id="detail" hidden>
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Bis Bisan</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8"
                    cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th width="12%;">Kode Material</th>
                            <th>Nama Material</th>
                            <th>Jenis Potong</th>
                            <th class="text-right" width="12%;">Ukuran</th>
                            <th class="text-right" width="12%;">Pemakaian</th>
                            <th class="text-right" width="12%;">Kebutuhan</th>
                            <th width="14%;">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0;
                        foreach ($bisbisan as $key) {
                            $i++; ?>
                            <tr>
                                <td class="text-center"><?= $i; ?></td>
                                <td><?= $key->i_material; ?></td>
                                <td><?= $key->e_material_name; ?></td>
                                <td><?= $key->e_jenis_potong; ?></td>
                                <td class="text-right"><?= number_format($key->n_bisbisan, 3); ?></td>
                                <td class="text-right"><?= number_format($key->pemakaian, 3); ?></td>
                                <td class="text-right"><?= number_format($key->kebutuhan, 3); ?></td>
                                <td><?= $key->e_satuan_name; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Bisbisan Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php $x = 0;
    if ($datadetaill) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Item Material</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table nowrap success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">                        
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Kebutuhan <br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Hasil konversi dari fc produk ke material"></i>
                                </th>
                                <th class="text-center">Acc Pelengkap <br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Khusus Acc Packing , max(fc berjalan, do) + fc dist - Stok gudang jadi - Stok packing"></i>
                                </th>
                                <th class="text-center">Stok Gudang <br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Stok terupdate pada saat budgeting qty dibuat"></i>
                                </th>
                                <th class="text-center">Sisa Schedule <br>Belum Terkirim <br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Sisa schedule yang belum terkirim"></i>
                                </th>
                                <th class="text-center">Total Perhitungan <br>Kebutuhan <br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Kebutuhan + acc pelengkap - stok gudang + sisa schedule"></i>
                                </th>
                                <th class="text-center">Satuan <br>Pemakaian</th>
                                <th class="text-center">OP Sisa <br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Sisa OP Belum Diterima"></i>
                                </th>
                                <th class="text-center">Budgeting <br> Perhitungan</th>
                                <th class="text-center">Up Qty</th>
                                <th class="text-center">Qty<br/>Kain</th>
                                <th class="text-center">Qty<br/>Benang<br/>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Menjadi referensi di budgeting tekstil"></i>
                                </th>
                                <th class="text-center">Aktual</th>
                                <th class="text-center">Satuan <br> Pembelian</th>
                                <th class="text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0;
                            $group = "";
                            foreach ($datadetaill as $row) {
                                $x++;
                                $no++;

                                $budgeting = $row->kebutuhan - ($row->mutasi) + $row->n_acc_pelengkap + $row->estimasi;
                                // if ($row->e_operator!=null) {
                                //     $hitungan = my_operator($budgeting,$row->n_faktor,$row->e_operator);
                                // }else{
                                //     $hitungan = $budgeting;
                                // }
                                if ($group != $row->e_nama_group_barang) { ?>
                                    <tr class="table-active">
                                        <td colspan="17"><b><?= $row->e_nama_group_barang; ?></b></td>
                                    </tr>
                                <?php }
                                $group = $row->e_nama_group_barang;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no; ?></td>
                                    <td class="text-left"><?= $row->i_material; ?></td>
                                    <td class="text-left"><?= ucwords(strtolower($row->e_material_name)); ?></td>
                                    <td class="text-right">
                                        <input readonly type="text" class="form-control input-sm text-right w90" name="budgeting_awal<?= $x; ?>" id="budgeting_awal<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->kebutuhan, 2); ?>">
                                    </td>
                                    <td class="text-right">
                                        <input readonly type="text" class="form-control input-sm text-right w90" name="acc_pelengkap<?= $x; ?>" id="acc_pelengkap<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->n_acc_pelengkap, 2); ?>">
                                    </td>
                                    <td class="text-right">
                                        <input readonly type="text" class="form-control input-sm text-right w90" name="stok<?= $x; ?>" id="stok<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->mutasi, 2); ?>">
                                    </td>
                                    <td class="text-right">
                                        <input type="text" class="form-control input-sm text-right w90" name="schedule<?= $x; ?>" id="schedule<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->estimasi, 2); ?>">
                                    </td>
                                    <td class="text-right">
                                        <input readonly type="text" class="form-control input-sm text-right w90" name="total_kebutuhan<?= $x; ?>" id="total_kebutuhan<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($budgeting, 2); ?>">
                                    </td>

                                    <td class="text-left"><?= ucwords(strtolower($row->e_satuan_name)); ?></td>
                                    <td class="text-right">
                                        <input type="text" class="form-control input-sm text-right w90" name="sisaop<?= $x; ?>" id="sisaop<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->op_sisa, 2); ?>">
                                    </td>
                                    <td class="text-right">
                                        <input readonly type="text" class="form-control input-sm text-right w90" name="nilai_budgeting<?= $x; ?>" id="nilai_budgeting<?= $x; ?>" autocomplete="off" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this);" value="<?= number_format($row->n_budgeting_perhitungan, 2); ?>">
                                    </td>
                                    <td class="text-right">
                                        <input type="text" class="form-control input-sm text-right w90" name="up<?= $x; ?>" id="up<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this); hetang(<?= $x; ?>);" onblur="if(this.value==''){this.value='0';hetang(<?= $x; ?>);}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->persen_up, 2); ?>">
                                    </td>

                                    <td class="text-right">
                                        <input type="text" class="form-control input-sm text-right w90" name="n_quantity_kain_<?= $x; ?>" id="n_quantity_kain_<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this);" onblur="if(this.value==''){this.value='0'}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format(@$row->n_quantity_kain, 2) ?>">
                                    </td>
                                    <td class="text-right">
                                        <input type="text" class="form-control input-sm text-right w90" name="n_quantity_benang_<?= $x; ?>" id="n_quantity_benang_<?= $x; ?>" autocomplete="off" onkeyup="angkahungkul(this);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format(@$row->n_quantity_benang, 2) ?>">
                                    </td>

                                    <td class="text-right">
                                        <input readonly type="text" class="form-control input-sm text-right w90" name="nilai_actual<?= $x; ?>" id="nilai_actual<?= $x; ?>" autocomplete="off" value="<?= number_format($row->n_budgeting, 2); ?>">
                                    </td>
                                    <td class="text-left"><?= ucwords(strtolower($row->e_satuan_konversi)); ?></td>
                                    <td>
                                        <input type="text" class="form-control input-sm w150" name="ket<?= $x; ?>" id="ket<?= $x; ?>" value="<?= $row->e_remark; ?>" autocomplete="off">
                                        <input type="hidden" name="id_material_item<?= $x; ?>" id="id_material_item<?= $x; ?>" value="<?= $row->id_material; ?>">
                                        <input type="hidden" name="i_satuan_konversi<?= $x; ?>" value="<?= $row->i_satuan_konversi; ?>">
                                        <input type="hidden" name="e_operator<?= $x; ?>" id="e_operator<?= $x; ?>" value="<?= $row->e_operator; ?>">
                                        <input type="hidden" name="n_faktor<?= $x; ?>" id="n_faktor<?= $x; ?>" value="<?= $row->n_faktor; ?>">
                                    </td>
                                </tr>
                            <?php
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if ($datadetail_grey) { ?>

        <!-- card detail item material tekstil -->
        <div class="white-box d-none" id="detail_item_material_grey">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Item Material Tekstil (Benang)</h3>
            </div>
            <div class="col-sm-12 mb-4">
                <div class="table-responsive">
                    <table id="sitabel_detail_item_material_grey" class="table color-table info-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center">Kode Material Raw - Grey<br/># Material Benang - Komposisi</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Kebutuhan<br></th>
                                <th class="text-center disabled">Stok Gudang<br></th>
                                <th class="text-center disabled">Total Perhitungan <br>Kebutuhan<br></th>
                                <th class="text-center disabled">Satuan <br>Pemakaian</th>
                                <th class="text-center disabled">OP Sisa<br></th>
                                <th class="text-center disabled">Budgeting<br>Perhitungan</th>
                                <th class="text-center disabled">Up Qty</th></th>
                                <th class="text-center disabled">Aktual</th>
                                <th class="text-center disabled">Satuan<br>Pembelian</th>
                                <th class="text-center disabled">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $index_grey = 0; $index_benang = 0; $current_material = null; ?>
                            <?php foreach (@$datadetail_grey as $row) { ?>

                                <?php if ($current_material == null || $current_material <> $row->id_material) { ?>
                                    <!-- set up header -->
                                    <?php $current_material = $row->id_material; ?>
                                    <tr class="table-active" data-parent="<?= $row->id_material ?>">
                                        <td><?= $index_grey +1 ?></td>
                                        <td><b><?= $row->i_material . ' - ' . $row->i_material_grey ?></b></td>
                                        <td><b><?= $row->e_material_name_grey ?></b></td>
                                        <td>
                                            <input type="text" id="n_kebutuhan_grey_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][n_kebutuhan_grey]" value="0" class="form-control input-sm text-right" readonly disabled/>
                                        </td>
                                        <td colspan="9"></td>
                                    </tr>
                                <?php $index_grey++; } ?>
                                <!-- item benang as detail per row -->
                                <tr data-parent="<?= $row->id_material ?>" data-grey="<?= $row->id_material_grey ?>">
                                    <td>
                                        #
                                        <input type="hidden" id="mt_id_material_benang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_id_material_benang]" value="<?= $row->id_material_benang ?>" readonly disabled/>
                                    </td>
                                    <td>
                                        <div style="display: flex;">
                                            <input type="text" id="mt_i_material_benang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_i_material_benang]" value="<?= $row->i_material_benang ?>" class="form-control input-sm" readonly disabled/>
                                            <input type="text" id="mt_n_persen_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_persen]" value="<?= formatRoundOrInt($row->n_persen, 2) ?>%" class="form-control input-sm text-right" style="width: 8rem;" readonly disabled/>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_e_material_name_benang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_e_material_name_benang]" value="<?= $row->e_material_name_benang ?>" class="form-control input-sm" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_kebutuhan_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_kebutuhan]" value="<?= formatRoundOrInt($row->n_kebutuhan) ?>" class="form-control input-sm text-right" readonly disabled/>
                                    </td>
                                    <?php /*
                                    <td>
                                        <input type="text" id="mt_n_stok_gudang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_stok_gudang]" value="0" class="form-control input-sm text-right disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_total_perhitungan_kebutuhan_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_total_perhitungan_kebutuhan]" value="0" class="form-control input-sm text-right disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_e_satuan_pemakaian_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_e_satuan_pemakaian]" value="<?= $row->e_satuan_name_benang ?>" class="form-control input-sm disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_op_sisa_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_op_sisa]" value="0" class="form-control input-sm text-right disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_budgeting_perhitungan_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_budgeting_perhitungan]" value="0" class="form-control input-sm text-right disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_up_qty_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_up_qty]" value="0" class="form-control input-sm text-right disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_actual_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_actual]" value="0" class="form-control input-sm text-right disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_e_satuan_pembelian_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_e_satuan_pembelian]" value="<?= $row->e_satuan_name_benang ?>" class="form-control input-sm disabled" readonly disabled/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_e_remark_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_e_remark]" value="" class="form-control input-sm text-right disabled" disabled/>
                                    </td>
                                    */ ?>
                                </tr>

                            <?php $index_benang++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>            
        </div>

    <?php } ?>

    <?php if ($datadetail_benang) { ?>
        <!-- rekap item material benang -->
        <div class="white-box" id="rekap_item_material_tekstil">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Rekap Item Material Tekstil (Benang)</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="sitabel_rekap_item_material_tekstil" class="table color-table dark-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center">Kode Material Benang</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Kebutuhan</th>
                                <th class="text-center">Stok Gudang</th>
                                <th class="text-center">Total Perhitungan<br>Kebutuhan<br>
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Kebutuhan - stok gudang"></i>
                                </th>
                                <th class="text-center">Satuan<br>Pemakaian</th>
                                <th class="text-center">OP Sisa</th>
                                <th class="text-center">Budgeting<br>Perhitungan</th>
                                <th class="text-center">Up Qty</th>
                                <th class="text-center">Aktual</th>
                                <th class="text-center">Satuan<br>Pembelian</th>
                                <th class="text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $index_rekap = 0; ?>
                            <?php foreach (@$datadetail_benang as $row) { ?>
                                <tr>
                                    <td>
                                        <?= $index_rekap +1 ?>
                                        <input type="hidden" id="mr_id_material_benang_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_id_material_benang]" value="<?= $row->id_material ?>" readonly/>
                                        <input type="hidden" id="mr_i_satuan_konversi<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_i_satuan_konversi]" value="<?= @$row->i_satuan_konversi ?? $row->i_satuan_code_benang; ?>">
                                        <input type="hidden" id="mr_e_operator<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_e_operator]" value="<?= @$row->e_operator; ?>">
                                        <input type="hidden" id="mr_n_faktor<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_faktor]" value="<?= @$row->n_faktor; ?>">
                                    </td>
                                    <td>
                                        <input type="text" id="mr_i_material_benang_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_i_material_benang]" value="<?= $row->i_material ?>" class="form-control input-sm" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_e_material_name_benang_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_e_material_name_benang]" value="<?= $row->e_material_name ?>" class="form-control input-sm" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_n_kebutuhan_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_kebutuhan]" value="<?= $row->kebutuhan ?>" class="form-control input-sm text-right" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_n_stok_gudang_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_stok_gudang]" value="<?= $row->mutasi ?>" class="form-control input-sm text-right" readonly/>
                                    </td>
                                    <td>
                                        <?php 
                                        $budgeting = $row->kebutuhan - ($row->mutasi) + $row->n_acc_pelengkap + $row->estimasi ;
                                        ?>
                                        <input type="text" id="mr_n_total_perhitungan_kebutuhan_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_total_perhitungan_kebutuhan]" value="<?= $budgeting ?>" class="form-control input-sm text-right" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_e_satuan_pemakaian_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_e_satuan_pemakaian]" value="<?= $row->e_satuan_name ?>" class="form-control input-sm" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_n_op_sisa_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_op_sisa]" value="<?= $row->op_sisa ?>" class="form-control input-sm text-right"/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_n_budgeting_perhitungan_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_budgeting_perhitungan]" value="<?= $row->n_budgeting_perhitungan ?>" class="form-control input-sm text-right" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_n_up_qty_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_up_qty]" value="<?= $row->persen_up ?>" class="form-control input-sm text-right"/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_n_actual_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_n_actual]" value="<?= $row->n_budgeting ?>" class="form-control input-sm text-right" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_e_satuan_pembelian_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_e_satuan_pembelian]" value="<?= $row->e_satuan_name ?>" class="form-control input-sm" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mr_e_remark_<?= $index_rekap ?>" name="items_benang[<?= $index_rekap ?>][mr_e_remark]" value="<?= $row->e_remark ?>" placeholder="Keterangan Jika Ada" class="form-control input-sm text-right"/>
                                    </td>
                                </tr>
                            <?php $index_rekap++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } ?>

    <input type="hidden" name="jml_item" id="jml_item" value="<?= $x; ?>">
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        //hetang();
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        // $('#ibudgeting').mask('SSS-0000-000000S');
        $('.select2').select2();
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        // popover();
        // fixedtable($('.table'));

        var $table = $('.table');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 400,
                // columns          : columns,
                // data             : data,
                search: false,
                showColumns: false,
                // showToggle       : true,
                // clickToSelect    : true,
                // fixedColumns: true,
                // fixedNumber: 3,
                // fixedRightNumber: 1
            })
        }

        $(function() {
            buildTable($table)
            popover();
        });

        popover();

        $('#tabledatay input[id*="n_quantity_benang_]"').each(function() {
            $(this).trigger('keyup');
        })

    }); /* end of document ready */

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#ibudgeting').val($('#ibudgetingold').val());
        } else {
            $.ajax({
                type: "post",
                data: {
                    'tgl': $('#ddocument').val(),
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#ibudgeting').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#ibudgeting").attr("readonly", false);
        } else {
            $("#ibudgeting").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/
    $("#ibudgeting").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#ibudgeting').val() != $('#ibudgetingold').val())) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    function hetang(i) {

        let stok = parseFloat(formatulang($('#stok' + i).val()));
        let sisaop = parseFloat(formatulang($('#sisaop' + i).val()));
        let schedule = parseFloat(formatulang($('#schedule' + i).val()));
        let budgeting_awal = parseFloat(formatulang($('#budgeting_awal' + i).val()));
        let acc_pelengkap = parseFloat(formatulang($('#acc_pelengkap' + i).val()));

        let up = parseFloat(formatulang($('#up' + i).val()));
        // console.log(stok+'|'+sisaop+'|'+schedule+'|'+budgeting_awal+'|'+acc_pelengkap+'|'+up);
        // let nilai_budgeting = parseFloat($('#nilai_budgeting'+i).val());
        // let nilai_actual = parseFloat($('#nilai_actual'+i).val());

        var e_operator = $('#e_operator' + i).val();


        var subtotal = (budgeting_awal - (stok)) + acc_pelengkap + schedule;
        $('#total_kebutuhan' + i).val(number_format(subtotal, 2));

        var nilai_budgeting = subtotal;
        var nilai_actual = 0;

        if (e_operator != null && e_operator != "") {
            let n_faktor = parseFloat($('#n_faktor' + i).val());
            nilai_budgeting = my_operator(subtotal, n_faktor, e_operator) - sisaop;
            //eval(subtotal +  e_operator + n_faktor );
            // console.log(
            //     nilai_budgeting + " " + nilai_actual + " " + subtotal + "\n" +
            //     e_operator + " " + budgeting_awal + " " + stok + " " + n_faktor
            // );
        } else {
            nilai_budgeting = subtotal - sisaop;
        }

        up = (isNaN(up)==true) ? 0 : up;
        if (nilai_budgeting < 0) {
            nilai_actual = up;
        } else {
            nilai_actual = nilai_budgeting + up;
        }

        $('#nilai_budgeting' + i).val(number_format(nilai_budgeting, 2));
        // $('#nilai_actual' + i).val(number_format(nilai_actual, 2));
        $('#nilai_actual' + i).val(Math.ceil(Math.max(nilai_actual,0)));
    }

    function my_operator(a, b, char) {
        switch (char) {
            case '=':
                return a = b;
            case '*':
                return a * b;
            case '+':
                return a + b;
            case '/':
                return a / b;
            case '-':
                return a - b;
        }
    }

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        // $("table").find("*").attr("disabled", true);
        $("#tabledatay").find("*").attr("disabled", false);
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            if ($('#jml_item').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                // for (var i = 1; i <= $('#jml_item').val(); i++) {
                //     if (parseInt($('#nilai_budgeting' + i).val()) == 0 || parseInt($('#nilai_budgeting' + i)
                //     .val()) == null) {
                //         swal("Maaf :(", "Nilai Budgeting harus lebih besar dari 0!", "error");
                //         ada = true;
                //         return false;
                //     }
                // }
                if (!ada) {
                    swal({
                        title: "Update Data Ini?",
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Update!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/update/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    swal("Sukses!", "No Dokumen : " + data.kode +
                                        ", Berhasil Diupdate :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "No Dokumen : " + data.kode +
                                        ", Sudah Ada :(", "error");
                                } else {
                                    swal("Maaf :(", "No Dokumen : " + data.kode +
                                        ", Gagal Diupdate :(", "error");
                                }
                            },
                            error: function() {
                                swal("Maaf", "Data Gagal Diupdate :(", "error");
                            }
                        });
                    });
                } else {
                    swal('Maaf :(', 'Total Jumlah Retur harus lebih besar dari 0 !', 'error');
                    return false;
                }
            }
        }
        return false;
    });

    /** hetang kain vs benang */
    $('input[id^="nilai_actual"]').each(function(){
        const t = $(this);
        t.on('hitung', function() {
            let _value = parseFloat(formatulang(t.val())) || 0;
            if (_value <= 0 || isNaN(_value)) {
                _value = 0;
                /** set up quantity kain */
                t.closest('tr').find('input[id^="n_quantity_kain_"]').val(_value);
                /** set up quantity benang */
                t.closest('tr').find('input[id^="n_quantity_benang_"]').val(_value).trigger('change');
            } else {
                /** set up quantity kain */
                t.closest('tr').find('input[id^="n_quantity_kain_"]').val(_value);
                /** set up quantity benang */
                t.closest('tr').find('input[id^="n_quantity_benang_"]').val(0).trigger('change');
            }
        })
    });

    $('input[id^="n_quantity_kain_"]').each(function(){
        const t = $(this);
        t.on('keyup', function() {
            let upQty = parseFloat(formatulang(t.closest('tr').find('input[id^="nilai_actual"]').val())) || 0;
            let _value = parseFloat(t.val()) || 0;
            if (_value <= 0 || isNaN(_value)) {
                _value = 0;
                t.closest('tr').find('input[id^="n_quantity_benang_"]').val(upQty).trigger('change');
            } 
            
            if (_value > upQty) {
                t.val(upQty);
                t.closest('tr').find('input[id^="n_quantity_benang_"]').val(0).trigger('change');
            } else {
                t.closest('tr').find('input[id^="n_quantity_benang_"]').val(upQty-_value).trigger('change');
            }
        })
    });

    $('input[id^="n_quantity_benang_"]').each(function(){
        const t = $(this);
        t.on('keyup', function() {
            console.log('keyup');
            let upQty = parseFloat(formatulang(t.closest('tr').find('input[id^="nilai_actual"]').val())) || 0;              
            let _value = parseFloat(t.val()) || 0;
            if (_value <= 0 || isNaN(_value)) {
                _value = 0;
                /** set up quantity kain */
                t.closest('tr').find('input[id^="n_quantity_kain_"]').val(upQty);
            } 

            if (_value > upQty) {
                t.val(upQty).trigger('change');
                t.closest('tr').find('input[id^="n_quantity_kain_"]').val(0);
            } else {
                t.closest('tr').find('input[id^="n_quantity_kain_"]').val(upQty-_value);
            }
        });

        t.on('change input', function() {
            console.log('value ', t.val());
            hitungDetailBenang(t);
        })

    });
    /** hetang kain vs benang */

    $('#sitabel_rekap_item_material_tekstil input[id^="mr_n_kebutuhan_"]').each(function() {
        $(this).on('keyup', function() {
            console.log('mr_n_kebutuhan value', $(this).val());
            totalPerhitunganKebutuhan($(this));
            budgetingPerhitungan($(this));
        })
    })
       
    function hitungDetailBenang(el) {
        const value = parseFloat($(el).val()) || 0;

        const idMaterialRaw = $(el).closest('tr').find('input[id^="id_material_item"]').val();
        console.log('idMaterialRaw', idMaterialRaw);
        const rowGrey = $(`tr[data-parent="${idMaterialRaw}"]:not([data-grey])`);
        rowGrey.find('input[id^="n_kebutuhan_grey"]').val(value);

        const allRowBenang = $(`tr[data-parent="${idMaterialRaw}"][data-grey]`);

        allRowBenang.each(function() {
            let _value = parseFloat($(this).find('input[id*="n_persen_"]').val().replaceAll('%','')) || 0;
            if (isNaN(_value)) {
                _value = 0;
            }

            let result = parseFloat((value * _value)/100) || 0;
            $(this).find('input[id*="mt_n_kebutuhan_"]').val(result);

            hitungGrandTotalBenang();
        });
    }

    function hitungGrandTotalBenang() {
        const itemBenang = {};

        // sitabel_detail_item_material_grey
        const allRow = $('#sitabel_detail_item_material_grey tr[data-grey]');
        allRow.each(function() {
            const idMaterial = $(this).find('input[id^="mt_id_material_benang"]').val();
            const nKebutuhan = parseFloat($(this).find('input[id^="mt_n_kebutuhan"]').val() || 0);
            if (itemBenang[idMaterial]) {
                itemBenang[idMaterial] += nKebutuhan;
            } else {
                itemBenang[idMaterial] = nKebutuhan;
            }
        })

        // console.log('itemBenang', itemBenang);
        Object.entries(itemBenang).forEach(([key, value]) => {
            let row = $(`#sitabel_rekap_item_material_tekstil input[id^="mr_id_material_benang"][value="${key}"]`).closest('tr');
            row.find('input[id^="mr_n_kebutuhan"]').val(value);
            totalPerhitunganKebutuhan(row);
            budgetingPerhitungan(row);
        });

        // sitabel_rekap_item_material_tekstil

    }

    /** rumus => Kebutuhan - Stok Gudang */
    function totalPerhitunganKebutuhan(el) {
        const nKebutuhan = parseFloat(el.find('input[id^="mr_n_kebutuhan_"]').val()) || 0;
        const nStokGudang = parseFloat(el.find('input[id^="mr_n_stok_gudang_"]').val()) || 0;
        let nTotalPerhitunganKebutuhan = parseFloat(nKebutuhan - nStokGudang) || 0;
        if (nTotalPerhitunganKebutuhan < 0 || isNaN(nTotalPerhitunganKebutuhan)) {
            nTotalPerhitunganKebutuhan = 0;
        }
        el.find('input[id*="mr_n_total_perhitungan_kebutuhan_"]').val(nTotalPerhitunganKebutuhan);
    }

    function budgetingPerhitungan(el) {
        // adaptasi dari budgeting material, jika ada konversi satuan maka hitung nilai konversi        
        
        
        let nUpQty = parseFloat(el.find('input[id*="mr_n_up_qty_"]').val()) || 0;        
        let eOperator = el.find('input[id^="mr_e_operator"]').val() || '';
        let nKebutuhan = parseFloat(el.find('input[id^="mr_n_kebutuhan"]').val()) || 0;
        let nStok = parseFloat(el.find('input[id^="mr_n_stok_gudang"]').val()) || 0;
        let nSisaOP = parseFloat(el.find('input[id^="mr_n_op_sisa"]').val()) || 0;

        let subtotal = (nKebutuhan - (nStok)) /* + acc_pelengkap + schedule; */
        if (parseFloat(subtotal) < 0 || isNaN(subtotal)) {
            subtotal = 0;
        }
        el.find('input[id^="mr_n_total_perhitungan_kebutuhan_"]').val(subtotal);

        let nilai_budgeting = subtotal;
        let nilai_actual = 0;

        if (eOperator != null && eOperator != "") {
            let n_faktor = parseFloat( el.find('input[id*="mr_n_faktor"]') );
            nilai_budgeting = my_operator(subtotal, n_faktor, e_operator) - nSisaOP;            
        } else {
            nilai_budgeting = subtotal - nSisaOP;
        }
           
        nilai_actual = nilai_budgeting + nUpQty;
        el.find('input[id^="mr_n_budgeting_perhitungan_"]').val(nilai_budgeting);
        el.find('input[id^="mr_n_actual_"]').val(Math.ceil(Math.max(nilai_actual,0)));
    }

    $('input[id*="mr_n_op_sisa_"], input[id*="mr_n_up_qty_"]')
    .each(function() {
        const t = $(this);
        t.on('focus', function() {
            if (t.val() == '0') {
                t.val('')
            }
        }).on('blur', function() {
            if (t.val() == '') {
                t.val(0)
            }
        }).on('keyup', function() {
            const row = t.closest('tr');
            totalPerhitunganKebutuhan(row);
            budgetingPerhitungan(row);
        })
    })




</script>