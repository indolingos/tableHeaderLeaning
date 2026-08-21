<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #e1f1e4;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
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
                            <textarea type="text" name="e_remark" id="e_remark" class="form-control input-sm" value=""><?= $data->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick=""><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <?php /*
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                */ ?>
                                <button type="button" id="batal" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-times"></i>&nbsp;&nbsp;Batal</button>&nbsp;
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

<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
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
                        <th class="text-center" rowspan="2">Keterangan</th>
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
                            <td>
                                <?= $index + 1 ?>
                                <input type="hidden" name="items[<?= $index ?>][id]" value="<?= $row->id ?>" readonly required>
                                <input type="hidden" name="items[<?= $index ?>][pengali]" id="pengali_<?= $index ?>" value="<?= $row->n_pengali ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][pembagi]" id="pembagi_<?= $index ?>" value="<?= $row->n_pembagi ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][n_ppn]" id="n_ppn_<?= $index ?>" value="<?= $row->n_ppn ?>" readonly>
                            </td>
                            <td><?= $row->i_material_keluar ?></td>
                            <td><?= $row->e_material_name_keluar ?></td>
                            <?php if ($row->i_material_keluar != '') { ?>
                                <td class="text-right">
                                    <input type="text" style="min-width: 4rem;" name="items[<?= $index ?>][n_quantity_keluar]" id="n_quantity_keluar<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->n_quantity_keluar) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                                </td>
                            <?php } else { ?>
                                <td class="text-right">
                                    <input type="text" style="min-width: 4rem;" name="items[<?= $index ?>][n_quantity_keluar]" id="n_quantity_keluar<?= $index ?>" class="form-control input-sm text-right" value="" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                                </td>
                            <?php } ?>
                            <td class="text-right"><?= $row->e_satuan_name_keluar ?></td>
                            <td><?= $row->i_material ?></td>
                            <td><?= $row->e_material_name ?></td>
                            <td class="text-right">
                                <input type="text" style="min-width: 4rem;" name="items[<?= $index ?>][n_quantity]" id="n_quantity<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->n_quantity) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right"><?= $row->e_satuan_name ?></td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][v_price]" id="v_price_<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_price) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right d-none">
                                <input type="text" name="items[<?= $index ?>][v_price_manual]" id="v_price_manual_<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_price_manual) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);">
                            </td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][v_total]" id="v_total<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_total) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][v_diskon_1]" id="v_diskon_1<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_diskon_total) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][v_dpp]" id="v_dpp<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_dpp) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][r_dpp_lain]" id="r_dpp_lain<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_dpp_new) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][v_ppn]" id="v_ppn<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_ppn) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][v_netto]" id="v_netto<?= $index ?>" class="form-control input-sm text-right" value="<?= formatRoundOrInt($row->v_netto) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" readonly>
                            </td>
                            <td class="">
                                <input type="text" style="min-width: 8rem;" name="items[<?= $index ?>][e_remark]" id="e_remark<?= $index ?>" class="form-control input-sm" value="<?= $row->e_remark ?>" autocomplete="off">
                            </td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="14">Nilai Sebelum Diskon : </th>
                        <th class="text-right" colspan="2"><input type="text" name="v_total_bruto" id="v_total_bruto" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total_bruto, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">Diskon : </th>
                        <th class="text-right" colspan="2"><input type="text" name="v_total_diskon" id="v_total_diskon" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total_diskon, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">Nilai Setelah Diskon : </th>
                        <th class="text-right" colspan="2"><input type="text" name="v_total_dpp" id="v_total_dpp" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total_dpp, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">DPP (Lain) : </th>
                        <th class="text-right" colspan="2"><input type="text" name="v_total_ppn" id="v_total_ppn" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total_dpp_lain, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">PPN (12%) : </th>
                        <th class="text-right" colspan="2"><input type="text" name="v_total_ppn" id="v_total_ppn" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total_ppn, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="14">Grand Total : </th>
                        <th class="text-right" colspan="2"><input type="text" name="v_total_netto" id="v_total_netto" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total_netto, 2) ?>" readonly></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>



</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        // showCalendar('.date', 100, );
        fixedtable($('.table'));

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    <?php /*
    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });
    */ ?>

    $('#batal').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '9', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("#d_document").change(function() {
        return;
        $.ajax({
            type: "post",
            data: {
                'tgl': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    function getMinDate(inputDateString = null) {
        console.log(inputDateString);
        let today = inputDateString ? new Date(inputDateString) : new Date();

        // Clone the date to not mutate the original
        let sevenDaysPrior = new Date(today);
        sevenDaysPrior.setDate(today.getDate() - 7);

        // Check if 7 days prior is in same month
        if (sevenDaysPrior.getMonth() === today.getMonth()) {
            return formatDate(sevenDaysPrior);
        } else {
            // Find first working day of the current month
            let firstDay = new Date(today.getFullYear(), today.getMonth(), 1);

            // Loop to find first weekday (Mon–Sat)
            while (firstDay.getDay() === 0) { // Sunday = 0
                firstDay.setDate(firstDay.getDate() + 1);
            }

            return formatDate(firstDay);
        }
    }

    function formatDate(date) {
        const d = String(date.getDate()).padStart(2, '0');
        const m = String(date.getMonth() + 1).padStart(2, '0'); // Months are 0-based
        const y = date.getFullYear();
        return `${d}-${m}-${y}`;
    }

    $('#d_document').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: 'dd-mm-yyyy',
        daysOfWeekDisabled: [0],
        startDate: getMinDate('<?= $data->d_document_ref ?>'),
        endDate: formatDate(new Date('<?= $data->d_document_ref ?>'))
    }).on('hide', function() {
        if ($('#d_document').val() === '') {
            $('#d_document').datepicker('setDate', '<?= formatdmY($data->d_document) ?>');
            $('#d_document').val('<?= formatdmY($data->d_document) ?>');
        }
    });

    $('input[id*="v_price_manual"]')
        .on('blur', function(event) {
            if ($(this).val() === '') {
                $(this).val(0);
            }
        })
        .on('focus', function(event) {
            if ($(this).val() == 0) {
                $(this).val('')
            }
        })
        .on('keyup', function(event) {
            hitungTotal(event);
            hitungDPP(event)
            hitungPPN(event)
            hitungNetto(event);
            hitungTotalBrutto();
            hitungTotalDpp();
            hitungTotalPpn();
            hitungTotalNetto();
        });

    function hitungTotal(event) {
        const t = $(event.target);
        let hargaManual = formatulang(t.val());
        hargaManual = parseFloat(hargaManual).toFixed(2);

        let qty = t.closest('tr').find('input[id*="n_quantity"]').val();
        if (parseFloat(qty) <= 0 || isNaN(qty)) {
            qty = 0;
        }
        qty = parseFloat(qty).toFixed(2);

        let vTtotal = parseFloat(hargaManual) * parseFloat(qty);
        if (vTtotal <= 0) {
            vTtotal = 0;
        }
        vTtotal = parseFloat(vTtotal).toFixed(2);

        t.closest('tr').find('input[id*="v_total"]').val(formatcemua(vTtotal));
    }

    function hitungDPP(event) {
        const t = $(event.target);

        let vTotal = t.closest('tr').find('input[id*="v_total"]').val().replaceAll(',', '');
        if (parseFloat(vTotal) <= 0 || isNaN(vTotal)) {
            vTotal = 0;
        }
        vTotal = parseFloat(vTotal).toFixed(2);

        let vDiskon1 = t.closest('tr').find('input[id*="v_diskon_1"]').val().replaceAll(',', '');
        if (isNaN(vDiskon1)) {
            vDiskon1 = 0;
        }
        vDiskon1 = parseFloat(vDiskon1).toFixed(2);

        let vDiskon2 = t.closest('tr').find('input[id*="v_diskon_2"]')?.val()?.replaceAll(',', '');
        if (isNaN(vDiskon2)) {
            vDiskon2 = 0;
        }
        vDiskon2 = parseFloat(vDiskon2).toFixed(2);

        let vDiskon3 = t.closest('tr').find('input[id*="v_diskon_3"]')?.val()?.replaceAll(',', '');
        if (isNaN(vDiskon3)) {
            vDiskon3 = 0;
        }
        vDiskon3 = parseFloat(vDiskon3).toFixed(2);

        let vDiskon4 = t.closest('tr').find('input[id*="v_diskon_4"]')?.val()?.replaceAll(',', '');
        if (isNaN(vDiskon4)) {
            vDiskon4 = 0;
        }
        vDiskon4 = parseFloat(vDiskon4).toFixed(2);

        let vDpp = parseFloat(vTotal) - parseFloat(vDiskon1 + vDiskon2 + vDiskon3 + vDiskon4);
        if (vDpp <= 0) {
            vDpp = 0;
        }
        vDpp = parseFloat(vDpp).toFixed(0);
        t.closest('tr').find('input[id*="v_dpp"]').val(formatcemua(vDpp));

        /* VDPP LAIN */
        let vDppLain = vDpp;
        /** jika tgl dokumen >= 2025, nilai input pengali & pembagi > 1*/
        let pengali = t.closest('tr').find('input[id*="n_pengali"]').val();
        let pembagi = t.closest('tr').find('input[id*="n_pembagi"]').val();
        if (parseFloat(pengali) > 1 && parseFloat(pembagi) > 1) {
            vDppLain = vDpp * parseFloat(pengali) / parseFloat(pembagi);
        }
        vDppLain = parseFloat(vDppLain).toFixed(0);
        t.closest('tr').find('input[id*="r_dpp_lain"]').val(formatcemua(vDppLain));
    }

    function hitungPPN(event) {
        const t = $(event.target);

        let vPpn = 0;

        let nPpn = t.closest('tr').find('input[id*="n_ppn"]').val();
        if (parseFloat(nPpn) <= 0 || isNaN(nPpn)) {
            nPpn = 0;
        }
        nPpn = parseFloat(nPpn).toFixed(2);

        /** jika tgl dokumen >= 2025, nilai input pengali & pembagi > 1*/
        if (parseFloat(nPpn) > 0) {
            let pengali = t.closest('tr').find('input[id*="pengali"]').val();
            let pembagi = t.closest('tr').find('input[id*="pembagi"]').val();
            if (parseFloat(pengali) > 1 && parseFloat(pembagi) > 1) {
                vDpp = t.closest('tr').find('input[id*="r_dpp_lain"]').val().replaceAll(',', '');
                vDpp = parseFloat(vDpp).toFixed(0);
                vPpn = vDpp * parseFloat(pembagi) / 100;
                vPpn = parseFloat(vPpn).toFixed(0);
            } else {
                /** menggunakan PPN lama% */
                vDpp = t.closest('tr').find('input[id*="v_dpp"]').val().replaceAll(',', '');
                vDpp = parseFloat(vDpp).toFixed(0);
                vPpn = vDpp * parseFloat(nPpn) / 100;
                vPpn = parseFloat(vPpn).toFixed(0);
            }
        }

        if (isNaN(vPpn)) {
            vPpn = 0;
        }

        t.closest('tr').find('input[id*="v_ppn"]').val(formatcemua(vPpn));
    }

    function hitungNetto(event) {
        const t = $(event.target);

        let vDpp = t.closest('tr').find('input[id*="v_dpp"]').val().replaceAll(",", "");
        vDpp = parseFloat(vDpp).toFixed(2);
        if (isNaN(vDpp)) {
            vDpp = 0;
        }

        let vPpn = t.closest('tr').find('input[id*="v_ppn"]').val().replaceAll(",", "");
        vPpn = parseFloat(vPpn).toFixed(2);
        if (isNaN(vPpn)) {
            vPpn = 0;
        }

        let vNetto = parseFloat(vDpp) + parseFloat(vPpn);
        console.log(vNetto);

        t.closest('tr').find('input[id*="v_netto"]').val(formatcemua(vNetto));
    }

    function hitungTotalBrutto() {
        let brutto = 0;

        let allTotal = $('tbody input[id*="v_total"]');
        allTotal.each(function() {
            let value = $(this).val();
            value = parseFloat(formatulang(value));
            if (value <= 0 || isNaN(value)) {
                value = 0;
            }

            brutto += value;
        });

        $('input[id="v_total_bruto"]').val(formatcemua(brutto))
    }

    function hitungTotalDpp() {
        let brutto = $('input[id*="v_total_bruto"]').val();
        $('input[id="v_total_dpp"]').val(brutto);
    }

    function hitungTotalPpn() {
        let ppn = 0;

        let allPpn = $('input[id*="v_ppn"]');
        allPpn.each(function() {
            let value = $(this).val();
            value = parseFloat(formatulang(value));
            if (value <= 0 || isNaN(value)) {
                value = 0;
            }

            ppn += value;
        });

        $('input[id="v_total_ppn"]').val(formatcemua(ppn))
    }

    function hitungTotalNetto() {
        let dpp = $('input[id="v_total_dpp"]').val();
        dpp = formatulang(dpp);

        let ppn = $('input[id="v_total_ppn"]').val();
        ppn = formatulang(ppn);

        let netto = parseFloat(dpp) + parseFloat(ppn);
        if (netto <= 0 || isNaN(netto)) {
            netto = 0;
        }

        $('input[id="v_total_netto"]').val(formatcemua(netto));
    }
</script>