<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/approve'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-sm-3">Partner</label>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="ibagian" id="ibagian" value="<?= $data->e_bagian_name; ?>">
                            <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="idocumentold" id="isjold" value="<?= $data->i_document; ?>">
                                <input type="text" name="idocument" id="isj" required="" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly="" class="form-control input-sm" name="ipartner" id="ipartner" value="<?= $data->e_supplier_name; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Surat Jalan Dari Supplier</label>
                        <label class="col-sm-3">Refernsi</label>
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-3">Keterangan (RFID)</label>
                        <div class="col-sm-3">
                            <textarea name="idocumentsup" id="idocumentsup" class="form-control input-sm" readonly><?= $data->i_document_supplier ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <select name="ireffeks" id="ireffeks" multiple="multiple" class="form-control select2" disabled="true">
                                <?php foreach ($referensi as $row) { ?>
                                    <option value="<?= $row->id; ?>" selected><?= $row->i_document; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250" readonly=""><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control input-sm" placeholder="informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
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
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th style="width: 8%;">No. Dok Keluar</th>
                            <th style="width: 8%;">No. Dok SJ</th>
                            <th style="width: 8%;">No. OM</th>
                            <th style="width: 32%;">Nama Barang</th>
                            <th style="width: 8%;">Warna</th>
                            <th style="width: 8%;">Size</th>
                            <th class="text-right" style="width: 8%;">Qty Kirim</th>
                            <th class="text-right" style="width: 8%;">Qty Terima</th>
                            <th style="width: 16%;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datadetail as $key) {
                            $i++;
                        ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <?= $key->i_document; ?>
                                </td>
                                <td><?= $key->i_document_sj_kirim ?></td>
                                <td><?= $key->i_document_om ?></td>
                                <td>
                                    <?= $key->i_product_base . ' - ' . $key->e_product_basename; ?>
                                </td>
                                <td><?= $key->e_color_name ?></td>
                                <td><?= $key->e_size_remark ?></td>
                                <td class="text-right"><?= $key->n_quantity_sj_kirim; ?></td>
                                <td class="text-right"><?= $key->masuk; ?></td>
                                <td><?= $key->e_remark; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
<?php } ?>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $('.select2').select2();
</script>