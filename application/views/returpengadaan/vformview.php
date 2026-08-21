<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Pengirim</label>
                        <div class="col-sm-3">
                            <!-- <select name="ibagian" id="ibagian" class="form-control select2" required="" disabled="">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select> -->
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $id; ?>">
                            <input type="text" id="e_bagian" name="ibagian" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="idocument" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="SJ-2010-000001" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" value="<?= $data->d_document; ?>" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_tujuan" name="itujuan" class="form-control input-sm" value="<?= $data->e_tujuan_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-3">Keterangan (RFID)</label>
                        <div class="col-sm-3">
                            <!-- <select name="ireff" id="ireff" class="form-control select2" onchange="getdataitem(this.value);" disabled> 
                                <option value="<?= $data->id_document_reff; ?>"><?= $data->i_reff; ?></option>
                            </select> -->
                            <input type="hidden" id="idreff" name="idreff" class="form-control" value="<?= $data->id_document_reff; ?>">
                            <input type="text" id="reff" name="reff" class="form-control input-sm" value="<?= $data->i_reff; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_reff; ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Informasi RFID" readonly><?= @$data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php $i = 0;
if ($datadetail) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th colspan="2" class="text-right">Qty<br />Retur</th>
                            <!-- <th class="text-right">Qty Sisa Retur</th> -->
                            <th colspan="2" class="text-right">Qty<br />Terima</th>
                            <th colspan="2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $z = 0;
                        $i = 0;
                        $j = 0;
                        $group = '';
                        foreach ($datadetail as $key) {
                            if ($group != $key->id_product) {
                                $i++;
                                $j = 0;
                        ?>
                                <tr class="del<?= $i; ?>">
                                    <td class="text-center"><?= $i; ?></td>
                                    <td> <?= $key->i_product_wip; ?> </td>
                                    <td> <?= $key->e_product_wipname ?> </td>
                                    <td><?= $key->e_color_name ?></td>
                                    <td><?= $key->e_size_name ?></td>
                                    <td colspan="2" class="text-right"> <?= $key->n_quantity_wip_keluar ?></td>
                                    <!-- <td class="text-right">
                                    <?php //$key->n_quantity_wip_sisa;
                                    ?>
                                </td> -->
                                    <td colspan="2" class="text-right"><?= $key->n_quantity_wip_masuk ?> </td>
                                    <td colspan="2"> <?= $key->e_remark; ?> </td>
                                </tr>
                                <?php if ($key->id_material != null) { ?>
                                    <tr class="th<?= $i ?> bold" data-group="<?= $i ?>">
                                        <td rowspan="2" class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                        <td rowspan="2">Kode Material</td>
                                        <td rowspan="2">Nama Material</td>
                                        <td rowspan="2">Satuan</td>
                                        <td rowspan="2" class="text-right">Kebutuhan<br>Per PCs</td>
                                        <td colspan="3" class="text-center">Qty Kirim</td>
                                        <td colspan="3" class="text-center">Qty Terima</td>
                                    </tr>
                                    <tr class="th<?= $i ?> bold" data-group="<?= $i ?>">
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                    </tr>
                                <?php } ?>
                            <?php }
                            $group = $key->id_product;
                            ?>
                            <?php if ($key->id_material != null) { ?>
                                <tr>
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $key->i_material; ?></td>
                                    <td><?= $key->e_material_name; ?></td>
                                    <td><?= $key->e_satuan_name; ?></td>
                                    <td class="text-right"><?= $key->n_kebutuhan; ?></td>
                                    <td class="text-right"><?= $key->n_quantity_total_reff; ?></td>
                                    <td class="text-right"><?= $key->n_quantity_rusak_reff; ?></td>
                                    <td class="text-right"><?= $key->n_quantity_bagus_reff; ?></td>
                                    <td class="text-right"><?= $key->n_quantity_total; ?></td>
                                    <td class="text-right"><?= $key->n_quantity_rusak; ?></td>
                                    <td class="text-right"><?= $key->n_quantity_bagus; ?></td>
                                    <!-- <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td> -->
                                </tr>
                            <?php } ?>
                        <?php $j++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
    </form>
<?php } ?>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        /**
         * Tidak boleh lebih dari hari ini, dan maksimal mundur 1830 hari (5 tahun) dari hari ini
         */
        showCalendar('.date', 1830, 0);

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });
    });
</script>