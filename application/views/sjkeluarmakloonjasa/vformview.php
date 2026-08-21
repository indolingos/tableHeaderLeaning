<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tgl Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <?php $e_bagian_name = ''; ?>
                            <select name="id_bagian_pembuat" id="id_bagian_pembuat" class="form-control select2" onchange="number();" required="" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <?php $is_selected = ($row->id == $data->id_bagian_penerima) ? 'selected' : ''; ?>
                                        <?php if ($is_selected == 'selected') {
                                            $e_bagian_name = $row->e_bagian_name . ' (' . $row->i_bagian . ')';
                                        } ?>
                                        <option value="<?= $row->id; ?>" <?= $is_selected ?>>
                                            <?= $row->e_bagian_name . ' (' . $row->i_bagian . ')'; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <!-- <input type="text" class="form-control input-sm" value="<?= $e_bagian_name ?>" readonly> -->
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="30" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date date-document" onchange="number();" value="<?= date("d-m-Y", strtotime($data->d_document)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_supplier" name="id_supplier" data-placeholder="Pilih Supplier" disabled>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Dokumen OM</label>
                        <label class="col-md-3">Tgl Dokumen OM</label>
                        <label class="col-md-3">Nomor SJ</label>
                        <label class="col-md-3">Tgl SJ</label>
                        <div class="col-sm-3">
                            <input type="text" id="i_referensi_om" name="i_referensi_om" class="form-control input-sm" required="" value="<?= $data->i_referensi_om; ?>" readonly>
                            <input type="hidden" id="id_document_om" name="id_document_om" class="form-control input-sm" required="" value="<?= $data->id_document_om; ?>">
                            <input type="hidden" id="e_table_name" name="e_table_name" class="form-control input-sm" required="" value="<?= $data->e_table_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_referensi_om" name="d_referensi_om" class="form-control input-sm date" required="" value="<?= date("d-m-Y", strtotime($data->d_referensi_om)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_referensi_sj" name="i_referensi_sj" class="form-control input-sm" required="" value="<?= $data->i_referensi_sj; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_referensi_om" name="d_referensi_om" class="form-control input-sm date" required="" value="<?= date("d-m-Y", strtotime($data->d_referensi_om)) ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Gudang Realisai</label>
                        <label class="col-sm-6">Keterangan</label>
                        <?php /*
                        <div class="col-sm-3">
                            <input type="text" id="e_type_makloon_name" name="e_type_makloon_name" class="form-control input-sm" required="" value="<?= $data->e_type_makloon_name ?>" readonly>
                            <input type="hidden" id="id_type_makloon" name="id_type_makloon" class="form-control input-sm" required="" value="<?= $data->id_type_makloon; ?>">
                        </div>
                        */ ?>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_type_makloon_base" name="id_type_makloon_base" data-placeholder="Pilih Makloon" disabled>
                                <option value="<?= $data->id_type_makloon ?>" selected><?= $data->i_type_makloon . ' - ' . $data->e_type_makloon_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_bagian_realisasi" name="id_bagian_realisasi" data-placeholder="Pilih Gudang Realisasi" disabled>
                                <option value="<?= @$data->id_bagian_realisasi ?>" selected><?= @$data->i_bagian_realisasi . ' - ' . @$data->e_bagian_name_realisasi ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Isi keterangan jika ada!" rows="4" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-5 col-sm-10">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th>Kode</th>
                        <th>Uraian Jasa</th>
                        <th>Satuan</th>
                        <th class="text-right">Stock</th>
                        <th class="text-right">Qty Order</th>
                        <th class="text-right">Qty Sisa Order</th>
                        <th class="text-right">Qty Kirim</th>
                        <th>Keterangan</th>
                        <th class="text-center">Harga Jasa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][id_product]" id="id_product<?= $i; ?>" class="form-control input-sm" value="<?= $row->id_product; ?>">
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][e_table_name]" id="e_table_name<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_table_name; ?>">
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][i_product_jasa]" id="i_product_jasa<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_product_jasa; ?>">
                                    <?= $row->i_product_jasa; ?>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][e_product_jasa_name]" id="e_product_jasa_name<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_product_jasa_name); ?>">
                                    <?= htmlentities($row->e_product_jasa_name); ?>
                                </td>
                                <td>
                                    <input type="hidden" id="id_satuan<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="item[<?= $i ?>][id_satuan]" value="<?= $row->id_satuan; ?>" readonly>
                                    <input type="hidden" id="e_satuan_name<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="item[<?= $i ?>][e_satuan_name]" value="<?= $row->e_satuan_name; ?>" readonly>
                                    <?= $row->e_satuan_name; ?>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" id="n_quantity_stock<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_stock]" value="<?= @$row->n_quantity_stock ?? 0 ?>" readonly>
                                    <?= @$row->n_quantity_stock ?? 0 ?>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" id="n_quantity_order<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_order]" value="<?= $row->n_quantity_order; ?>" readonly>
                                    <?= $row->n_quantity_order; ?>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" id="n_quantity_order_sisa<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_order_sisa]" value="<?= $row->n_quantity_sisa; ?>" readonly>
                                    <?= $row->n_quantity_sisa; ?>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" id="n_quantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity ?>" onkeyup="angkahungkul(this); ceksisa(<?= $i; ?>);" readonly>
                                    <?= $row->n_quantity ?>
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $row->e_remark ?>" id="e_remark<?= $i; ?>" class="form-control input-sm" name="item[<?= $i ?>][e_remark]" readonly>
                                    <?= $row->e_remark ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = ($row->e_status_harga == 'Tersedia') ? 'success' : 'danger';
                                    $icon = ($row->e_status_harga == 'Tersedia') ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-close-circle"></i>';
                                    ?>
                                    <span class="label label-<?= $status ?>" id="e_status_harga_jasa<?php echo $i; ?>"><?= $icon ?> <?= $row->e_status_harga; ?></span>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
        fixedtable($('.table'));
    });
</script>