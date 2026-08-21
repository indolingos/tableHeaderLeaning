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
                            <input type="text" id="e_type_makloon_name_ref" name="e_type_makloon_name_ref" class="form-control input-sm" value="<?= $data->e_type_makloon_name_ref ?>" readonly>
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
    <div class="row mb-4">
        <div class="col-sm-10">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-2 text-right">
            <button type="button" class="btn btn-info btn-block btn-sm" id="btn-edit-keterangan-gudang">
                <i class="fa fa-edit"></i> Edit Keterangan
            </button>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" style="white-space: nowrap" cellpadding="9" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" rowspan="2">No</th>
                        <th class="text-center" colspan="4">Material Keluar</th>
                        <th class="text-center" colspan="4">Material masuk</th>
                        <th class="text-center" rowspan="2">Harga</th>
                        <th class="text-center" rowspan="2">Total</th>
                        <th class="text-center" rowspan="2">Diskon</th>
                        <th class="text-center" rowspan="2">DPP</th>
                        <th class="text-center" rowspan="2">DPP<br />(Lain)</th>
                        <th class="text-center" rowspan="2">PPN</th>
                        <th class="text-center" rowspan="2">Netto</th>
                        <th class="text-center" rowspan="2">Keterangan Gudang</th>
                        <th class="text-center" rowspan="2">Keterangan Pembelian</th>
                    </tr>
                    <tr>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Barang</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Kode</th>
                        <th class="text-center">Barang</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php foreach ($detail->result() as $row) { ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= $row->i_material_keluar ?></td>
                            <td><?= htmlentities($row->e_material_name_keluar); ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->n_quantity_keluar) ?></td>
                            <td class="text-right"><?= $row->e_satuan_name_keluar ?></td>
                            <td><?= $row->i_material ?></td>
                            <td><?= htmlentities($row->e_material_name); ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->n_quantity) ?></td>
                            <td class="text-right"><?= $row->e_satuan_name ?></td>
                            <td class="text-right"><span class="validate"><?= formatRoundOrInt($row->v_price) ?></span></td>
                            <td class="text-right d-none"><?= formatRoundOrInt($row->v_price_manual) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_total) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_diskon_total) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_dpp) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_dpp_new) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_ppn) ?></td>
                            <td class="text-right"><?= formatRoundOrInt($row->v_netto) ?></td>
                            <td class=""><?= $row->e_remark ?></td>
                            <td class="">
                                <input type="hidden" style="min-width: 8rem;" name="items[<?= $index ?>][id_item]" id="id_item<?= $index ?>" class="form-control input-sm id_item" value="<?= $row->id ?>" autocomplete="off">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][e_remark_gudang]" id="e_remark_gudang<?= $index ?>" class="form-control input-sm remark-gudang" value="<?= $row->e_remark_gudang ?>" autocomplete="off">
                            </td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="14">Nilai Sebelum Diskon : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_bruto, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">Diskon : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_diskon, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">Nilai Setelah Diskon : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_dpp, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">DPP (Lain) : </th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_dpp_lain, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">PPN (12%) :</th>
                        <th class="text-right" colspan="2"><?= formatRoundOrInt($data->v_total_ppn, 2) ?></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">Grand Total : </th>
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

        $('#btn-edit-keterangan-gudang').on('click', function() {
            console.log('in');
            var items = [];

            $('#tabledatax tbody tr').each(function() {

                items.push({
                    id: $(this).find('.id_item').val(),
                    e_remark_gudang: $(this).find('.remark-gudang').val()
                });

            });

            $.ajax({
                url: '<?= base_url($folder . "/cform/update_remark_gudang"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_document: '<?= $data->id ?>',
                    items: items
                },
                success: function(response) {

                    if (response.status) {
                        swal('Berhasil', response.message, 'success');
                    } else {
                        swal('Gagal', response.message, 'error');
                    }

                },
                error: function() {
                    swal('Error', 'Terjadi kesalahan', 'error');
                }
            });
        })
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
