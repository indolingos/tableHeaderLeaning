<style>
    .mw-8 {
        min-width: 8rem;
    }

    .mw-12 {
        min-width: 12rem;
    }

    .mw-16 {
        min-width: 16rem;
    }

    .mw-18 {
        min-width: 18rem;
    }

    .mw-24 {
        min-width: 24rem;
    }

    .mw-32 {
        min-width: 32rem;
    }

    .input-xs {
        height: 16px !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update_pajak'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?>
                <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3 d-none">Nomor Dokumen</label>
                        <label class="col-md-3 d-none">Tanggal Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Nomor Faktur Supplier</label>
                        <label class="col-md-3">Tanggal Faktur Supplier</label>

                        <div class="col-sm-3">
                            <select name="select_bagian" id="select_bagian" class="form-control select2" required="" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                            <input type="hidden" name="id_supplier" id="id_supplier" class="form-control input-sm" value="<?= $data->id_supplier ?>">
                            <input type="hidden" name="i_bagian" id="i_bagian" class="form-control input-sm" value="<?= $data->i_bagian ?>">
                        </div>
                        <div class="col-sm-3 d-none">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" class="form-control input-sm" value="<?= $data->i_document; ?>">
                            </div>
                        </div>
                        <div class="col-sm-3 d-none">
                            <input type="text" name="d_document" id="d_document" class="form-control input-sm" value="<?= $data->d_document; ?>" readonly="" onchange="max_tgl(this.value);">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_supplier_name" id="e_supplier_name" class="form-control input-sm" value="<?= $data->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_faktur_supplier" id="i_faktur_supplier" class="form-control input-sm" value="<?= $data->i_faktur_supplier ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_faktur_supplier" id="d_faktur_supplier" class="form-control input-sm date" value="<?php echo date("d-m-Y", strtotime($data->d_faktur_supplier)); ?>" placeholder="<?php echo date("d-m-Y"); ?>" disabled>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Pajak</label>
                        <label class="col-md-3">Tanggal Pajak</label>
                        <label class="col-md-3">Tanggal Terima Faktur</label>
                        <label class="col-md-3">Tanggal Jatuh Tempo</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_pajak" id="i_pajak" class="form-control input-sm" value="<?= $data->i_pajak ?>" placeholder="Nomor Pajak">
                        </div>
                        <div class="col-sm-3">
                            <?php $d_pajak = $data->d_pajak != null ? date("d-m-Y", strtotime($data->d_pajak)) : date("d-m-Y"); ?>
                            <input type="text" name="d_pajak" id="d_pajak" class="form-control input-sm date" value="<?= $d_pajak ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_terima_faktur" id="d_terima_faktur" class="form-control input-sm date" value="<?php echo date("d-m-Y", strtotime($data->d_terima_faktur)); ?>" disabled>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_jatuh_tempo" id="d_jatuh_tempo" class="form-control input-sm date" value="<?php echo date("d-m-Y", strtotime($data->d_jatuh_tempo)); ?>" disabled>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6"></label>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Isi keterangan jika ada!" disabled><?= $data->e_remark ?></textarea>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                        </div>
                        <div class="col-sm-2">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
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
            <table id="tabledatax" class="table color-table dark-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width:3%;">No</th>
                        <th class="text-center mw-18" style="width:8%;">No Dokumen</th>
                        <th class="text-center mw-12" style="width:8%;">SJ/Supplier</th>
                        <th class="text-center mw-16" style="width:8%;">No OM</th>
                        <th class="text-center mw-12" style="width:8%;">Kode</th>
                        <th class="text-center mw-16" style="width:auto;">Material</th>
                        <th class="text-center" style="width:8%;">Satuan</th>
                        <th class="text-center" style="width:8%;">Quantity</th>
                        <th class="text-center mw-8" style="width:8%;">Harga</th>
                        <th class="text-center" style="width:3%;">Opsi<br />(Cones)</th>
                        <th class="text-center mw-8" style="width:8%;">Harga<br />(Cones)</th>
                        <th class="text-center d-none" style="width:8%;">Harga<br />Manual</th>
                        <th class="text-center mw-12" style="width:8%;">Total</th>
                        <th class="text-center mw-12" style="width: 5%;">(% Diskon)</th>
                        <th class="text-right" hidden>(Rp Diskon)</th>
                        <th class="text-center mw-12" style="width:8%;">DPP</th>
                        <th class="text-center mw-12" style="width:8%;">PPN</th>
                        <th class="text-center" style="width:8%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $all_material_cas_cones = [];
                    $all_material_cas_cones_price = 0; ?>
                    <?php $index = 0;
                    foreach (@$detail as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                                <input type="hidden" name="items[<?= $index ?>][id_material]" id="id_material_<?= $index ?>" value="<?= $row->id_material ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][n_tax]" id="n_tax_<?= $index ?>" value="<?= $row->n_tax ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][id_document_ref]" id="id_document_ref_<?= $index ?>" value="<?= $row->id_document_ref ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][i_document_ref]" id="i_document_ref_<?= $index ?>" class="form-control input-sm" value="<?= $row->i_document_ref ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][i_document_supplier]" id="i_document_supplier<?= $index ?>" class="form-control input-sm" value="<?= $row->i_document_supplier ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][i_document_om]" id="i_document_om<?= $index ?>" class="form-control input-sm" value="<?= $row->i_document_om ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][i_material]" id="i_material_<?= $index ?>" class="form-control input-sm" value="<?= $row->i_material ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][e_material_name]" id="e_material_name_<?= $index ?>" class="form-control input-sm" value="<?= htmlentities($row->e_material_name) ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][e_satuan_name]" id="e_satuan_name_<?= $index ?>" class="form-control input-sm" value="<?= $row->e_satuan_name ?>" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][n_quantity]" id="n_quantity_<?= $index ?>" class="form-control input-sm text-right" value="<?= $row->n_quantity ?>" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_price_makloon]" id="v_price_makloon_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_price_makloon, 2) ?>" readonly>
                            </td>
                            <td class="text-center">
                                <?php $is_checked = ((int) $row->v_cones_price > 0) ? 'checked' : ''; ?>
                                <input type="checkbox" name="items[<?= $index ?>][cb_cones]" id="cb_cones_<?= $index ?>" class="input-xs text-center" <?= $is_checked ?> disabled>
                            </td>
                            <td class="text-right">
                                <?php if ((int) $row->v_cones_price > 0) {
                                    $all_material_cas_cones[] = $row->i_material;
                                    $all_material_cas_cones_price += $row->v_cones_price;
                                } ?>
                                <input type="text" name="items[<?= $index ?>][v_cones_price]" id="v_cones_price_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_cones_price, 2) ?>" readonly title="<?= $title ?>">
                            </td>
                            <td class="text-right d-none">
                                <input type="text" name="items[<?= $index ?>][v_price_manual]" id="v_price_manual_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_price_manual, 2) ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);" disabled>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_total]" id="v_total_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_total, 2) ?>" readonly>
                            </td>
                            <td class="text-right">
                                <input style="width:100px" class="form-control input-sm text-right" type="text" id="n_diskon_1_<?= $index; ?>" name="items[<?= $index; ?>][n_diskon_1]" value="<?= $row->n_diskon ?>" onkeyup="angkahungkul(this);" readonly>
                            </td>
                            <td class="text-right" hidden>
                                <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_diskon_1_<?= $index; ?>" name="items[<?= $index; ?>][v_diskon_1]" value="<?= number_format($row->v_diskon, 2) ?>" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_dpp]" id="v_dpp_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_dpp, 2) ?>" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_ppn]" id="v_ppn_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_ppn, 2) ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][e_remark]" id="e_remark_<?= $index ?>" class="form-control input-sm" value="<?= $row->e_remark ?>" readonly>
                            </td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="11">Nilai Bruto Rp.
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                class="btn btn-default"
                                data-container="body"
                                data-toggle="popover"
                                data-placement="bottom"
                                title="SUM kolom total + harga cones">
                            </i>
                        </th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_bruto" id="v_total_bruto" class="form-control text-right input-sm" value="<?= number_format($data->v_total_bruto, 2) ?>" readonly></th>
                        <th class="text-right" colspan="2">
                            <span class="font-italic">+ Cones</span>
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                class="btn btn-default"
                                data-container="body"
                                data-toggle="popover"
                                data-placement="bottom"
                                title="Total harga cones untuk material: <?= join(', ', $all_material_cas_cones) ?>">
                            </i>
                        </th>
                        <th class="text-right"><input type="text" name="v_total_cones" id="v_total_cones" class="form-control text-right input-sm" value="<?= number_format($all_material_cas_cones_price, 0) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Total Diskon Rp.</th>
                        <th><input type="text" name="v_total_diskon" id="v_total_diskon" class="form-control text-right input-sm" value="<?= number_format($data->v_total_diskon, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Nilai DPP Rp.</th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_dpp" id="v_total_dpp" class="form-control text-right input-sm" value="<?= number_format($data->v_total_dpp, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Nilai PPN Rp.</th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_ppn" id="v_total_ppn" class="form-control text-right input-sm" value="<?= number_format($data->v_total_ppn, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Nilai Netto Rp.</th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_netto" id="v_total_netto" class="form-control text-right input-sm" value="<?= number_format($data->v_total_netto, 2) ?>" readonly></th>
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>
</div>
</form>

<script>
    $('input[id*="v_price"]')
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
            hitungDPP(event)
            hitungPPN(event)
            hitungTotal(event)
            hitungBrutto();
            hitungTotalDpp();
            hitungTotalPpn();
            hitungNetto();
        });

    function hitungDPP(event) {
        const t = $(event.target);
        let hargaManual = formatulang(t.val());

        let qty = t.closest('tr').find('input[id*="n_quantity"]').val();
        if (parseFloat(qty) <= 0 || isNaN(qty)) {
            qty = 0;
        }

        let vDpp = parseFloat(hargaManual) * parseFloat(qty);
        if (vDpp <= 0) {
            vDpp = 0;
        }

        t.closest('tr').find('input[id*="v_dpp"]').val(formatcemua(vDpp));
    }

    function hitungPPN(event) {
        const t = $(event.target);

        let ppn = t.closest('tr').find('input[id*="n_tax"]').val();
        if (parseFloat(ppn) <= 0 || isNaN(ppn)) {
            ppn = 0;
        }

        if (ppn > 0) {
            let dpp = t.closest('tr').find('input[id*="v_dpp"]').val();
            dpp = formatulang(dpp);

            let vPpn = parseFloat(ppn) * parseFloat(dpp) / 100;
            if (vPpn <= 0 || isNaN(vPpn)) {
                vPpn = 0;
            }

            t.closest('tr').find('input[id*="v_ppn"]').val(formatcemua(vPpn));
        }
    }

    function hitungTotal(event) {
        const t = $(event.target);

        let ppn = t.closest('tr').find('input[id*="v_ppn"]').val();
        ppn = formatulang(ppn);
        if (parseFloat(ppn) <= 0 || isNaN(ppn)) {
            ppn = 0;
        }

        let dpp = t.closest('tr').find('input[id*="v_dpp"]').val();
        dpp = formatulang(dpp);

        let vTotal = parseFloat(dpp) + parseFloat(ppn);
        if (vTotal <= 0 || isNaN(vTotal)) {
            vTotal = 0;
        }

        t.closest('tr').find('input[id*="v_total"]').val(formatcemua(vTotal));
    }

    function hitungBrutto() {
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

    /** DPP brutto dikurangi diskon jika ada, jika tidak maka dpp = brutto */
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

    function hitungNetto() {
        let dpp = $('input[id="v_total_dpp"]').val();
        dpp = formatulang(dpp);

        let ppn = $('input[id="v_total_ppn"]').val();
        ppn = formatulang(ppn);

        let netto = parseFloat(dpp) - parseFloat(ppn);
        if (netto <= 0 || isNaN(netto)) {
            netto = 0;
        }

        $('input[id="v_total_netto"]').val(formatcemua(netto));
    }

    $(document).ready(function() {
        popover();
        $(".select2").select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        number();
        $("#ipartner").select2({
            placeholder: 'Pilih Partner',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getpartner'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#ireferensi').select2({
            placeholder: 'Pilih SJ Keluar Makloon / Referensi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getreferensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ipartner: $('#ipartner').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    //untuk me-generate running number
    function number() {
        return false;
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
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
    }


    $("#i_document").keyup(function() {
        return false;
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $(".notekode").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekode").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    //menyesuaikan periode di running number sesuai dengan tanggal dokumen
    $("#d_document").change(function() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $(this).val(),
                'i_bagian': $('#i_bagian').val(),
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

    $('#d_pajak').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document').value,
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    function validasi() {
        const f_pkp = $('#f_pkp').val();
        if (f_pkp == 't') {
            if (document.getElementById('i_pajak').value == '') {
                swal("No Pajak Masih Kosong");
                return false;
            } else {
                return true;
            }
        }
        return true;
    }
</script>