<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <input type="hidden" name="id" id="id" value="<?= $data->id ?>" readonly>
                        <input type="hidden" id="id_spmb" name="id_spmb" value="<?= @$data->id_spmb; ?>" readonly>
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <?php $e_bagian_name = ''; ?>
                            <?php $e_area_name = ''; ?>
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly required>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <?php $is_selected = ($row->i_bagian == $data->i_bagian) ? 'selected' : ''; ?>
                                        <?php if ($is_selected == 'selected') {
                                            $e_bagian_name = $row->e_bagian_name;
                                            $e_area_name = $row->e_area_name;
                                        } ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $is_selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date date-btb" onchange="number();" value="<?= date('d-m-Y', strtotime($data->d_document)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input id="e_area" name="e_area" class="form-control input-sm" value="<?= $e_area_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">SJ Supplier</label>
                        <label class="col-md-3">Tanggal SJ</label>
                        <label class="col-md-3">Nomor OP</label>
                        <div class="col-sm-3">
                            <input type="text" id="e_supplier_name" name="e_supplier_name" class="form-control input-sm" required="" value="<?= $data->e_supplier_name; ?>" readonly>
                            <input type="hidden" id="i_supplier" name="i_supplier" required="" value="<?= $data->i_supplier; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_sj_supplier" name="i_sj_supplier" class="form-control input-sm" onkeyup="gede(this);" required value="<?= $data->i_sj_supplier ?>" autocomplete="off" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_sj_supplier" name="d_sj_supplier" class="form-control input-sm date" required="" value="<?= date('d-m-Y', strtotime($data->d_sj_supplier)); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_document_ref" name="i_document_ref" class="form-control input-sm" required="" value="<?= $data->i_document_ref; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal OP</label>
                        <label class="col-md-3">Keterangan OP</label>
                        <label class="col-sm-6">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="text" id="d_document_ref" name="d_document_ref" class="form-control input-sm" required="" value="<?= $data->d_document_ref; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_remark_op" name="e_remark_op" class="form-control input-sm" required="" value="<?= $data->e_remark_op; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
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
                        <th style="width: 8%;">Kode</th>
                        <th style="width: 24%;">Nama Barang</th>
                        <th style="width: 8%;">Warna</th>
                        <th style="width: 8%;">Size</th>
                        <th class="" style="width: 7%;">Qty<br />Diterima</th>
                        <th style="width: 10%;">Satuan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if (@$detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    <input type="hidden" id="id_op_distributor<?= $i ?>" name="items[<?= $i ?>][id_op_distributor]" value="<?= $data->id; ?>" readonly>
                                    <input type="hidden" id="id_spmb<?= $i ?>" name="items[<?= $i ?>][id_spmb]" value="<?= $row->id_spmb; ?>" readonly>
                                    <input type="hidden" id="id_product<?= $i ?>" name="items[<?= $i ?>][id_product]" value="<?= $row->id_product; ?>" readonly>
                                    <input type="hidden" id="i_satuan_code<?= $i ?>" name="items[<?= $i ?>][i_satuan_code]" value="<?= $row->i_satuan_code; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="i_product_base<?= $i ?>" name="items[<?= $i ?>][i_product_base]" value="<?= $row->i_product_base ?>" class="form-control input-sm" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_product_basename<?= $i ?>" name="items[<?= $i ?>][e_product_basename]" value="<?= $row->e_product_basename ?>" class="form-control input-sm" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_color_name<?= $i ?>" name="items[<?= $i ?>][e_color_name]" value="<?= $row->e_color_name ?>" class="form-control input-sm" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_size_name<?= $i ?>" name="items[<?= $i ?>][e_size_name]" value="<?= $row->e_size_name ?>" class="form-control input-sm" readonly />
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_terima<?= $i ?>" name="items[<?= $i ?>][n_quantity_terima]" value="<?= $row->n_quantity ?>" class="form-control input-sm text-right" onkeyup="angkahungkul(this); reformat(this);" autocomplete="off" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_satuan_name<?= $i ?>" name="items[<?= $i ?>][e_satuan_name]" value="<?= $row->e_satuan_name ?>" class="form-control input-sm" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_remark<?= $i ?>" name="items[<?= $i ?>][e_remark]" value="<?= $row->e_remark ?>" placeholder="Keterangan" class="form-control input-sm" readonly />
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    const btn = document.querySelector('#approve');
    const id = document.querySelector('#id').value;
    const folder = '<?= $folder; ?>';
    const dfrom = '<?= $dfrom; ?>';
    const dto = '<?= $dto; ?>';
    btn.addEventListener('click', function(event) {
        statuschange(folder, id, '6', dfrom, dto);
    });
</script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });

        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
        })

        fixedtable($('.table'));

    });
</script>