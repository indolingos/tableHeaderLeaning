<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #ddd;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="<?= $data->id ?>" required>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">No Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" required="" disabled="true">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_document" id="i_document" class="form-control input-sm" value="<?= $data->i_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_document" id="d_document" class="form-control input-sm" value="<?= formatdmY($data->d_document) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="id_supplier" id="id_supplier" class="form-control input-sm" value="<?= $data->e_supplier_name ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">No Referensi</label>
                        <label class="col-md-3">Tanggal Referensi</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <label class="col-md-3">Gudang</label>
                        <div class="col-sm-3">
                            <input type="text" id="i_document_ref" name="i_document_ref" class="form-control input-sm" value="<?= $data->i_document_ref ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document_ref" name="d_document_ref" class="form-control input-sm" value="<?= $data->d_document_ref ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <?php $e_type_makloon_name = str_replace('MAKLOON', '', $data->e_type_makloon_name_ref);
                            $e_type_makloon_name = trim(ucwords(strtolower($e_type_makloon_name)));
                            ?>
                            <input type="text" id="e_type_makloon_name_ref" name="e_type_makloon_name_ref" class="form-control input-sm" value="<?= $e_type_makloon_name ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_bagian_name_ref" name="e_bagian_name_ref" class="form-control input-sm" value="<?= $data->e_bagian_name_ref ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea type="text" name="e_remark" id="e_remark" class="form-control input-sm" value="" readonly><?= $data->e_remark ?></textarea>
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
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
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
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" style="white-space: nowrap" cellpadding="9" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th class="d-none">Satuan</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center d-none">Harga<br />Manual</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Diskon</th>
                        <th class="text-center">DPP</th>
                        <th class="text-center">DPP<br />(Lain)</th>
                        <th class="text-center">PPN</th>
                        <th class="text-center">Netto</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php foreach ($detail->result() as $row) { ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= $row->i_product_base ?></td>
                            <td><?= htmlentities($row->e_product_basename) . ' - ' . htmlentities($row->e_color_name) . ' - ' . htmlentities($row->e_size_name) ?></td>
                            <td class="d-none"><?= $row->e_satuan_name ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->n_quantity) ?></td>
                            <td class="text-right"><span class="validate"><?= formatRoundOrInt($row->v_price) ?></span></td>
                            <td class="text-right d-none"><?= formatRoundOrInt($row->v_price_manual) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_total) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_diskon_total) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_dpp) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_dpp_new) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_ppn) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_netto) ?></td>
                            <td class=""><?= $row->e_remark ?></td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="9">Nilai Sebelum Diskon : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_bruto, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="9">Diskon : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_diskon, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="9">Nilai Setelah Diskon : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_dpp, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="9">DPP (Lain) : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_dpp_lain, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="9">PPN (12%) : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_ppn, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="9">Grand Total : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_netto, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
        fixedtable($('.table'));
    });

    const btn = document.querySelector('#approve');
    const id = document.querySelector('#id').value;
    const folder = '<?= $folder; ?>';
    const dfrom = '<?= $dfrom; ?>';
    const dto = '<?= $dto; ?>';
    btn.addEventListener('click', function(event) {

        let isValid = true;
        /** validasi harga terisi */
        $('#tabledatax tbody .validate').each(function() {
            const t = $(this);
            let vPrice = parseFloat(t.text());
            if (vPrice <= 0 || isNaN(vPrice)) {
                isValid = false;
            }
        })

        if (isValid) {
            return statuschange(folder, id, '6', dfrom, dto);
        }

        swal("Maaf", "Masih ada harga 0, harap periksa kembali!", "warning");
    });
</script>
