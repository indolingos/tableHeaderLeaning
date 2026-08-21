<style type="text/css">
    .select2-results__options {
        font-size: 14px !important;
    }

    .select2-selection__rendered {
        font-size: 12px;
    }

    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #ddd;
    }

    .font-11 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 11px;
        height: 20px;
    }

    .font-12 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
    }

    .nowrap {
        white-space: nowrap !important;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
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
                                <input type="text" readonly="" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="text" name="idocument" required="" id="ibudgeting" readonly="" class="form-control input-sm" value="<?= $data->i_document; ?>">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm date" readonly value="<?= $data->ddocument; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" readonly value="<?= $this->fungsi->mbulan($data->bulan) . ' ' . $data->tahun; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','3','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail" hidden="">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Item</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
                                        <td colspan="4">Barang Jadi : <b><?= $key->i_product_base; ?>
                                                &nbsp;<?= ucwords(strtolower($key->e_product_basename)); ?>&nbsp;<?= ucwords(strtolower($key->e_color_name)); ?></b>
                                        </td>
                                        <td class="text-right">Qty : <b><?= $key->n_quantity; ?></b></td>
                                        <td></td>
                                    </tr>
                                    <?php
                                } else {
                                    if ($group != $key->id_product_base) { ?>
                                        <tr class="pudding">
                                            <td colspan="4">Barang Jadi : <b><?= $key->i_product_base; ?>
                                                    &nbsp;<?= ucwords(strtolower($key->e_product_basename)); ?>&nbsp;<?= ucwords(strtolower($key->e_color_name)); ?></b>
                                            </td>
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
                                    <!--  <input type="hidden" name="id_product_base<?= $i; ?>" value="<?= $key->id_product_base; ?>">
                            <input type="hidden" name="nilai_base<?= $i; ?>" value="<?= $key->n_quantity; ?>">
                            <input type="hidden" name="id_material<?= $i; ?>" value="<?= $key->id_material; ?>">
                            <input type="hidden" name="nilai_pemakaian<?= $i; ?>" value="<?= $key->pemakaian; ?>">
                            <input type="hidden" name="nilai_kebutuhan<?= $i; ?>" value="<?= $key->kebutuhan; ?>"> -->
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
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
    <?php $i = 0;
    if ($bisbisan) { ?>
        <div class="white-box" id="detail" hidden="">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Bis Bisan</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
        </div>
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
                <div class="table_fixed" style="width: 100%; max-height: 500px;">
                    <table id="tabledatay" class="table color-table nowrap inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Nama Material</th>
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
                                <th>Keterangan</th>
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
                                //     $hitungan = my_operator($row->kebutuhan,$row->n_faktor,$row->e_operator);
                                // }else{
                                //     $hitungan = $row->kebutuhan;
                                // }
                                // /* $hitungan = $row->kebutuhan; */

                                // $budgeting = abs($row->mutasi-$row->estimasi - $hitungan-$row->op_sisa) ;
                                if ($group != $row->e_nama_group_barang) { ?>
                                    <tr class="table-active">
                                        <td colspan="17"><b><?= $row->e_nama_group_barang; ?></b></td>
                                    </tr>
                                <?php }
                                $group = $row->e_nama_group_barang;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no; ?></td>
                                    <td><?= $row->i_material; ?></td>
                                    <td><?= ucwords(strtolower($row->e_material_name)); ?></td>
                                    <td class="text-right"><?= number_format($row->kebutuhan, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->n_acc_pelengkap, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->mutasi, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->estimasi, 2); ?></td>
                                    <td class="text-right"><?= number_format($budgeting, 2); ?></td>
                                    <td><?= ucwords(strtolower($row->e_satuan_name)); ?></td>
                                    <td class="text-right"><?= number_format($row->op_sisa, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->n_budgeting_perhitungan, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->persen_up, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->n_quantity_kain, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->n_quantity_benang, 2); ?></td>
                                    <td class="text-right"><?= number_format($row->n_budgeting, 2); ?></td>
                                    <td><?= ucwords(strtolower($row->e_satuan_konversi)); ?></td>
                                    <td><?= $row->e_remark; ?></td>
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
    <input type="hidden" name="jml_item" id="jml_item" value="<?= $x; ?>">

    <?php if ($datadetail_grey) { ?>
        <!-- card detail item material tekstil -->
        <div class="white-box d-none" id="detail_item_material_grey">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Item Material Tekstil (Grey)</h3>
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
                                            <input type="text" id="n_kebutuhan_grey_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][n_kebutuhan_grey]" value="<?= formatRoundOrInt($row->n_kebutuhan) ?>" class="form-control input-sm text-right" readonly/>
                                        </td>
                                        <td colspan="9"></td>
                                    </tr>
                                <?php $index_grey++; } ?>
                                <!-- item benang as detail per row -->
                                <tr data-parent="<?= $row->id_material ?>" data-grey="<?= $row->id_material_grey ?>">
                                    <td>
                                        #
                                        <input type="hidden" id="mt_id_material_benang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_id_material_benang]" value="<?= $row->id_material_benang ?>" readonly/>
                                    </td>
                                    <td>
                                        <div style="display: flex;">
                                            <input type="text" id="mt_i_material_benang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_i_material_benang]" value="<?= $row->i_material_benang ?>" class="form-control input-sm" readonly/>
                                            <input type="text" id="mt_n_persen_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_persen]" value="<?= formatRoundOrInt($row->n_persen, 2) ?>%" class="form-control input-sm text-right" style="width: 8rem;" readonly/>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_e_material_name_benang_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_e_material_name_benang]" value="<?= $row->e_material_name_benang ?>" class="form-control input-sm" readonly/>
                                    </td>
                                    <td>
                                        <input type="text" id="mt_n_kebutuhan_<?= $index_benang ?>" name="items_grey[<?= $index_benang ?>][mt_n_kebutuhan]" value="<?= formatRoundOrInt($row->kebutuhan) ?>" class="form-control input-sm text-right" readonly/>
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
</form>
<script>
    $(function() {
        popover();
        $(".table_fixed").freezeTable({
          'columnNum' : 2,
          'scrollable': true,
        });
    })
</script>