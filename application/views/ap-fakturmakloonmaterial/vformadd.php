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

    .border {
        border: 1px solid #d1d5db !important;
    }

    .fw-200 {
        font-weight: 200 !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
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
                            <select name="i_bagian" id="i_bagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3 d-none">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" autocomplete="off" placeholder="FP-2010-000001" class="form-control input-sm" value="<?= $number; ?>" aria-label="Text input with dropdown button" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3 d-none">
                            <input type="text" name="d_document" id="d_document" class="form-control input-sm date" value="<?php echo date("d-m-Y", strtotime(@$d_document_ref)); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_supplier" id="id_supplier" class="form-control input-sm" value="<?= $supplier->id ?>">
                            <input type="hidden" name="f_pkp" id="f_pkp" class="form-control input-sm" value="<?= $supplier->f_pkp ?>">
                            <input type="text" class="form-control input-sm" value="<?= $supplier->e_supplier_name ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_faktur_supplier" id="i_faktur_supplier" class="form-control input-sm" value="" placeholder="Nomor Faktur Supplier">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_faktur_supplier" id="d_faktur_supplier" class="form-control input-sm date" value="<?php echo date("d-m-Y", strtotime(@$d_document_ref)); ?>" placeholder="<?php echo date("d-m-Y"); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Pajak</label>
                        <label class="col-md-3">Tanggal Pajak</label>
                        <label class="col-md-3">Tanggal Terima Faktur</label>
                        <label class="col-md-3">Tanggal Jatuh Tempo</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_pajak" id="i_pajak" class="form-control input-sm" value="" placeholder="Nomor Pajak">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_pajak" id="d_pajak" class="form-control input-sm date" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_terima_faktur" id="d_terima_faktur" class="form-control input-sm date" value="<?php echo date("d-m-Y", strtotime(@$d_document_ref)); ?>" placeholder="<?php echo date("d-m-Y"); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <?php $top = $supplier->n_supplier_toplength ?? 30; ?>
                            <input type="text" name="d_jatuh_tempo" id="d_jatuh_tempo" class="form-control input-sm" value="<?php echo date("d-m-Y", strtotime(@$d_document_ref . " +" . $top . " days")); ?>" placeholder="<?php echo date("d-m-Y"); ?>" readonly>
                            <input type="hidden" name="suptop" id="suptop" class="form-control input-sm" value="<?= $top; ?>" readonly="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6"></label>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" rows="4" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"> <i class="fa fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-2">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-2">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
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
    <div class="col-lg-6">
        <div class="mb-3">
            <div class="border px-3 pt-3 pb-2 rounded">
                <div class="row">
                    <div class="col-md-12">
                        <label class="form-check mb-2">
                            <input type="radio" class="form-check-input form-check-input-secondary" name="radio_opsi_pembulatan" value="2" checked>
                            <span class="form-check-label fw-200">&nbsp;Pembulatan 2 <i>(Round 2 digit dibelakang koma - DEFAULT)</i></span>
                        </label>
                        <label class="form-check mb-2">
                            <input type="radio" class="form-check-input form-check-input-danger" name="radio_opsi_pembulatan" value="0">
                            <span class="form-check-label fw-200">&nbsp;Pembulatan 0</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
                    foreach (@$data_ref as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                                <input type="hidden" name="items[<?= $index ?>][id_material]" id="id_material_<?= $index ?>" value="<?= $row->id_material ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][n_tax]" id="n_tax_<?= $index ?>" value="<?= $row->n_tax ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][id_document_ref]" id="id_document_ref_<?= $index ?>" value="<?= $row->id_document_ref ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][id_type_makloon]" id="id_type_makloon_<?= $index ?>" value="<?= $row->id_type_makloon ?>" readonly>
                                <input type="hidden" name="items[<?= $index ?>][id_om]" id="id_om_<?= $index ?>" value="<?= $row->id_om ?>" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][i_document]" id="i_document_<?= $index ?>" class="form-control input-sm mw-16" value="<?= $row->i_document ?>" readonly>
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
                                <?php /*
                                <input type="text" name="items[<?= $index ?>][v_price]" id="v_price_<?= $index ?>" class="form-control input-sm text-right" value="<?= number_format($row->v_price, 2) ?>" readonly>
                                */ ?>
                                <select name="items[<?= $index ?>][v_price]" id="v_price_<?= $index ?>" class="form-control input-sm text-right select2" style="min-width: 12rem;">
                                    <option value="<?= number_format($row->v_price, 2) ?>" selected><?= number_format($row->v_price, 2) ?></option>
                                </select>
                            </td>
                            <td class="text-right">
                                <?php
                                // $n_min_cones_order = 0;
                                // $v_cones_price = 0;
                                /** cek jika jenis makloon bis-bisan maka baca dari material keluar else material masuk
                                 */
                                $n_min_cones_order = $row->n_min_cones_order_material_in;
                                $v_cones_price = $row->v_cones_price_material_in;
                                // if (@$row->f_bis_bisan == 't') {
                                //     $n_min_cones_order = $row->n_min_cones_order_material_out;
                                //     $v_cones_price = $row->v_cones_price_material_out;
                                // } else {
                                //     $n_min_cones_order = $row->n_min_cones_order_material_in;
                                //     $v_cones_price = $row->v_cones_price_material_in;
                                // }
                                ?>
                                <input type="checkbox" name="items[<?= $index ?>][cb_cones]" id="cb_cones_<?= $index ?>" class="form-control input-xs text-right">
                                <input type="hidden" id="r_min_cones_order_default<?= $index ?>" name="items[<?= $index ?>][r_min_cones_order_default]" value="<?= $n_min_cones_order ?>" readonly>
                                <input type="hidden" id="r_cones_price_default<?= $index ?>" name="items[<?= $index ?>][r_cones_price_default]" value="<?= $v_cones_price ?>" readonly>
                            </td>
                            <td class="text-right">
                                <?php /*
                                <?php $v_cones_price = 0; $title = '';
                                if (@$row->f_cones == 't' && (int) $row->n_quantity <= (int) $row->n_min_cones_order ) {
                                    $v_cones_price = number_format($row->v_cones_price, 0);
                                    $title = "Min. Order (Cones): " . number_format($row->n_min_cones_order);

                                    $all_material_cas_cones[] = $row->i_material;
                                    $all_material_cas_cones_price += $row->v_cones_price;
                                }
                                ?>
                                */ ?>
                                <input type="text" name="items[<?= $index ?>][v_cones_price]" id="v_cones_price_<?= $index ?>" class="form-control input-sm text-right" value="0" readonly title="<?= $title ?>">
                            </td>
                            <td class="text-right d-none">
                                <?php $v_price_manual = 0;
                                if ((float) $row->v_price > 0) {
                                    $v_price_manual = number_format($row->v_price, 2);
                                }
                                ?>
                                <input type="text" name="items[<?= $index ?>][v_price_manual]" id="v_price_manual_<?= $index ?>" class="form-control input-sm text-right" value="<?= $v_price_manual ?>" autocomplete="off" onkeyup="angkahungkul(this);reformat(this);">
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_total]" id="v_total_<?= $index ?>" class="form-control input-sm text-right" value="0" readonly>
                            </td>
                            <td class="text-right">
                                <input style="width:100px" class="form-control input-sm text-right" type="text" id="n_diskon_1_<?= $index; ?>" name="items[<?= $index; ?>][n_diskon_1]" value="0" onkeyup="angkahungkul(this);">
                            </td>
                            <td class="text-right" hidden>
                                <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_diskon_1_<?= $index; ?>" name="items[<?= $index; ?>][v_diskon_1]" value="0" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_dpp]" id="v_dpp_<?= $index ?>" class="form-control input-sm text-right" value="0" readonly>
                            </td>
                            <td class="text-right">
                                <input type="text" name="items[<?= $index ?>][v_ppn]" id="v_ppn_<?= $index ?>" class="form-control input-sm text-right" value="0" readonly>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][e_remark]" id="e_remark_<?= $index ?>" class="form-control input-sm" placeholder="Keterangan">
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
                        <th class="text-right" colspan="1"><input type="text" name="v_total_bruto" id="v_total_bruto" class="form-control text-right input-sm" value="0" readonly></th>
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
                        <th><input type="text" name="v_total_diskon" id="v_total_diskon" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Nilai DPP Rp.</th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_dpp" id="v_total_dpp" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Nilai PPN Rp.</th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_ppn" id="v_total_ppn" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="11">Nilai Netto Rp.</th>
                        <th class="text-right" colspan="1"><input type="text" name="v_total_netto" id="v_total_netto" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                </tfoot>
                <input type="hidden" name="jml" id="jml" value="0">
            </table>
        </div>
    </div>
</div>
</from>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /** GLOBAL VARIABLE */
    /* toggle antara 2 atau 0 */
    var MODE_ROUND = 2;
    // $('input[id*="v_price"]')
    //     .on('blur', function(event) {
    //         if ($(this).val() === '') {
    //             $(this).val(0);
    //         }
    //     })
    //     .on('focus', function(event) {
    //         if ($(this).val() == 0) {
    //             $(this).val('')
    //         }
    //     })
    //     .on('keyup', function(event) {
    //         hitungDPP(event)
    //         hitungPPN(event)
    //         hitungTotal(event)
    //         hitungBrutto();
    //         hitungDiskonto();
    //         hitungTotalDpp();
    //         hitungTotalPpn();
    //         hitungNetto();
    //         hitungGrandCones(event);
    //     });

    $('select[id*="v_price"]')
        .on('change', function(event) {
            hitungTotal(event);
            hitungDPP(event);
            hitungPPN(event);
            hitungBrutto();
            hitungDiskonto();
            hitungTotalDpp();
            hitungTotalPpn();
            hitungNetto();
            hitungGrandCones(event);
        });

    $('input[id*="n_diskon_1"]').each(function() {
        const t = $(this);
        t.on('blur', function() {
                if (t.val() == '') {
                    t.val('0')
                }
            }).on('focus', function() {
                if (t.val() == '0') {
                    t.val('')
                }
            })
            .on('keyup', function(event) {
                hitungTotal(event);
                hitungDPP(event)
                hitungPPN(event)
                hitungBrutto();
                hitungDiskonto();
                hitungTotalDpp();
                hitungTotalPpn();
                hitungNetto();
                hitungGrandCones(event);
            });
    })

    function hitungGrandCones(event) {
        let gCones = 0;

        $('#tabledatax tbody input[id*="v_cones_price"]').each(function() {
            let value = $(this).val();
            value = parseFloat(formatulang(value));
            if (isNaN(value) || value <= 0) {
                value = 0;
            }
            gCones += parseFloat(value);
        })
        gCones = parseFloat(gCones).toFixed(MODE_ROUND);

        $('#v_total_cones').val(number_format(gCones, 0));
    }

    function hitungDPP(event) {
        /* const t = $(event.target);
        let hargaManual = formatulang(t.val());

        let qty = t.closest('tr').find('input[id*="n_quantity"]').val();
        if (parseFloat(qty) <= 0 || isNaN(qty)) {
            qty = 0;
        }

        let vDpp = parseFloat(hargaManual) * parseFloat(qty);
        if (vDpp <= 0) {
            vDpp = 0;
        }

        t.closest('tr').find('input[id*="v_dpp"]').val(formatcemua(vDpp)); */

        const t = $(event.target);

        let vTotal = t.closest('tr').find('input[id*="v_total"]').val().replaceAll(',', '');
        if (parseFloat(vTotal) <= 0 || isNaN(vTotal)) {
            vTotal = 0;
        }
        vTotal = parseFloat(vTotal).toFixed(MODE_ROUND);

        let nDiskon1 = t.closest('tr').find('input[id*="n_diskon_1"]').val().replaceAll(',', '');
        if (isNaN(nDiskon1)) {
            nDiskon1 = 0;
        }
        if (nDiskon1 > 0 && nDiskon1 > 100) {
            nDiskon1 = 100;
            t.closest('tr').find('input[id*="n_diskon_1"]').val(nDiskon1)
        }
        // set vDiskon1
        let vDiskon1 = (vTotal * nDiskon1) / 100;
        if (isNaN(vDiskon1)) {
            vDiskon1 = 0;
        }
        vDiskon1 = parseFloat(vDiskon1).toFixed(MODE_ROUND);
        t.closest('tr').find('input[id*="v_diskon_1"]').val(number_format(vDiskon1, MODE_ROUND));

        let vDpp = parseFloat(vTotal) - parseFloat(vDiskon1);
        if (vDpp <= 0) {
            vDpp = 0;
        }
        vDpp = parseFloat(vDpp).toFixed(MODE_ROUND);
        t.closest('tr').find('input[id*="v_dpp"]').val(number_format(vDpp, MODE_ROUND));
    }

    function hitungPPN(event) {
        const t = $(event.target);

        let vPpn = 0;

        // init element value
        t.closest('tr').find('input[id*="v_ppn"]').val(number_format(vPpn, MODE_ROUND));

        let ppn = t.closest('tr').find('input[id*="n_tax"]').val();

        if (parseFloat(ppn) <= 0 || isNaN(ppn)) {
            ppn = 0;
        }

        if (ppn > 0) {
            let dpp = t.closest('tr').find('input[id*="v_dpp"]').val();
            dpp = formatulang(dpp);
            
            let vPpn = (parseFloat(ppn) * parseFloat(dpp)) / 100;

            if (vPpn <= 0 || isNaN(vPpn)) {
                vPpn = 0;
            }
            t.closest('tr').find('input[id*="v_ppn"]').val(number_format(vPpn, MODE_ROUND));
        }
    }

    // total ini menghitung jumlah * quantity
    function hitungTotal(event) {
        //     const t = $(event.target);

        //     let ppn = t.closest('tr').find('input[id*="v_ppn"]').val();
        //     ppn = formatulang(ppn);
        //     if (parseFloat(ppn) <= 0 || isNaN(ppn)) {
        //         ppn = 0;
        //     }

        //     let dpp = t.closest('tr').find('input[id*="v_dpp"]').val();
        //     dpp = formatulang(dpp);

        //     let vTotal = parseFloat(dpp) + parseFloat(ppn);
        //     if (vTotal <= 0 || isNaN(vTotal)) {
        //         vTotal = 0;
        //     }

        //     t.closest('tr').find('input[id*="v_total"]').val(formatcemua(vTotal));

        const t = $(event.target);
        // let hargaManual = formatulang(t.closest('tr').find('input[id*="v_price"]').val());
        let hargaManual = formatulang(t.closest('tr').find('select[id*="v_price"]').val());
        t.closest('tr').find('input[id*="v_price_manual"]').val(hargaManual);

        let qty = t.closest('tr').find('input[id*="n_quantity"]').val();
        if (parseFloat(qty) <= 0 || isNaN(qty)) {
            qty = 0;
        }

        let vTotal = parseFloat(hargaManual) * parseFloat(qty);
        if (vTotal <= 0) {
            vTotal = 0;
        }

        /** hitung cones */
        let vCones = t.closest('tr').find('input[id*="v_cones_price_"]').val();
        vCones = formatulang(vCones);
        if (parseFloat(vCones) <= 0 || isNaN(parseFloat(vCones))) {
            vCones = 0;
        }
        vTotal += parseFloat(vCones);
        vTotal = parseFloat(vTotal).toFixed(MODE_ROUND);
        t.closest('tr').find('input[id*="v_total"]').val(number_format(vTotal, MODE_ROUND));
    }

    function hitungBrutto() {
        let brutto = 0;

        let allTotal = $('#tabledatax tbody input[id*="v_total"]');
        allTotal.each(function() {
            let value = $(this).val();
            value = parseFloat(formatulang(value));
            if (value <= 0 || isNaN(value)) {
                value = 0;
            }

            brutto += value;
        });
        brutto = parseFloat(brutto).toFixed(MODE_ROUND);

        $('input[id="v_total_bruto"]').val(number_format(brutto, 0));
    }

    function hitungDiskonto() {
        let diskonto = 0;

        let allDiskon = $('tbody input[id*="v_diskon_1"]');
        allDiskon.each(function() {
            let value = $(this).val();
            value = parseFloat(formatulang(value));
            if (value <= 0 || isNaN(value)) {
                value = 0;
            }

            diskonto += value;
        });
        diskonto = parseFloat(diskonto).toFixed(MODE_ROUND);

        $('input[id="v_total_diskon"]').val(number_format(diskonto, 0))
    }

    /** DPP brutto dikurangi diskon jika ada, jika tidak maka dpp = brutto */
    function hitungTotalDpp() {
        let brutto = $('input[id*="v_total_bruto"]').val();
        brutto = parseFloat(formatulang(brutto));
        let diskonto = formatulang($('input[id*="v_total_diskon"]').val());

        let dpp = parseFloat(brutto) - parseFloat(diskonto);
        dpp = dpp.toFixed(MODE_ROUND);

        $('input[id="v_total_dpp"]').val(number_format(dpp, 0));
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
        ppn = parseFloat(ppn).toFixed(MODE_ROUND);

        $('input[id="v_total_ppn"]').val(number_format(ppn, 0));
    }

    function hitungNetto() {
        let dpp = $('input[id="v_total_dpp"]').val();
        dpp = formatulang(dpp);

        let ppn = $('input[id="v_total_ppn"]').val();
        ppn = formatulang(ppn);

        let netto = parseFloat(dpp) + parseFloat(ppn);
        if (netto <= 0 || isNaN(netto)) {
            netto = 0;
        }
        netto = parseFloat(netto).toFixed(MODE_ROUND);

        $('input[id="v_total_netto"]').val(number_format(netto, 0));
    }

    $(document).ready(function() {
        popover();
        $(".select2").select2();
        $('select[id*="v_price"]').select2({
            placeholder: 'Pilih Harga',
            allowClear: false,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_harga_makloon_aktif'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_supplier: $('#id_supplier').val(),
                        id_type_makloon: $(this).closest('tr').find('input[id*="id_type_makloon"]').val(),
                        id_material: $(this).closest('tr').find('input[id*="id_material"]').val(),
                        d_document: $('#d_document').val()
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
        $('select[id*="v_price_"]').on('select2:select', function(e) {
            let value = e.params.data.id;
            $(this).closest('tr').find('input[id*="v_price_manual_"]').val(value).trigger('keyup');
            $(this).closest('tr').find('input[id*="n_diskon_1"]').trigger('keyup');
        })

        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        number();
        $("#ipartner").select2({
            placeholder: 'Pilih Partner',
            allowClear: false,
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

        setTimeout(() => {
            // $('input[id*="v_price"]').each(function() {
            //     $(this).trigger('keyup');
            // })

            $('select[id*="v_price_"]').each(function() {
                $(this).trigger('change');
            });

            $('input[id*="n_diskon_1"]').each(function() {
                $(this).trigger('keyup');
            });

        }, 500)

        let value = $('#d_document').val();
        initCustomDatepicker($('#d_faktur_supplier'), value);
        $('#d_faktur_supplier').trigger('change');

        /** checkbox cones */
        $('#tabledatax tbody input[type="checkbox"]').each(function() {
            const t = $(this);
            t.on('change', function() {
                if (t.is(':checked')) {
                    let nMinConesOrder = t.siblings('input[id*="r_min_cones_order_default"]').val();
                    let vConesPriceDefault = t.siblings('input[id*="r_cones_price_default"]').val();

                    if (isNaN(parseFloat(nMinConesOrder)) || isNaN(parseFloat(vConesPriceDefault)) ||
                        parseFloat(nMinConesOrder) <= 0 || parseFloat(vConesPriceDefault) <= 0
                    ) {
                        console.log(nMinConesOrder, vConesPriceDefault);
                        swal('Perhatian', 'Harga Cones atau Min. Order Quantity tidak sesuai!\nPeriksa Master Harga Makloon', 'warning');
                        t.prop('checked', false);
                        return false;
                    }

                    const qty = t.closest('tr').children().find('input[id*="n_quantity_"]').val();
                    // cek minimum qty order
                    // console.log(typeof(qty), typeof(nMinConesOrder));
                    if (parseFloat(qty) > parseFloat(nMinConesOrder)) {
                        swal('Info', 'Quantity melebihi Min. Order Quantity. Tidak Ada Tarif Cones!', 'info');
                        t.closest('tr').children().find('input[id*="v_cones_price_"]').val(0);
                        return;
                    } else {
                        // cek v_cones_price_default
                        if (isNaN(parseFloat(vConesPriceDefault)) || parseFloat(vConesPriceDefault) < 0) {
                            swal('Perhatian', 'Harga Cones Belum di-Set!\nPeriksa Master Harga Makloon', 'warning');
                        } else {
                            t.closest('tr').children().find('input[id*="v_cones_price_"]').val(formatcemua(vConesPriceDefault));
                        }
                    }
                } else {
                    t.closest('tr').children().find('input[id*="v_cones_price_"]').val(0);
                }

                // hitung ulang by trigger
                // t.closest('tr').children().find('input[id*="v_price"]').trigger('keyup');
                t.closest('tr').children().find('select[id*="v_price"]').trigger('change');
                t.closest('tr').children().find('input[id*="n_diskon_1"]').trigger('keyup');
            })
        })

        $('input[name="radio_opsi_pembulatan"]').on('change', function() {
            MODE_ROUND = parseInt($(this).val()) ?? 0;

            /** trigger hitung ulang */
            $('select[id*="v_price_"]').each(function() {
                $(this).trigger('change');
            });

            $('input[id*="n_diskon_1"]').each(function() {
                $(this).trigger('keyup');
            });

        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    //untuk me-generate running number
    function number() {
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

        /** set nilai sebagai tgl minimum tgl faktur supplier */
        const value = $(this).val();
        initCustomDatepicker($('#d_faktur_supplier'), value);
        $('#d_faktur_supplier').trigger('change');
    });

    $('#d_pajak').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document').value,
    });

    $("#d_faktur_supplier").change(function() {
        $("#d_jatuh_tempo").datepicker("destroy");
        $('#d_jatuh_tempo').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('d_faktur_supplier').value,
        });

        tgl_jatuhtempo();
    });

    $('#d_jatuh_tempo').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_faktur_supplier').value,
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
        // const f_pkp = $('#f_pkp').val();
        // if (f_pkp == 't') {
        //     if (document.getElementById('i_pajak').value == '') {
        //         swal("No Pajak Masih Kosong");
        //         return false;
        //     } else {
        //         return true;
        //     }
        // }

        /** cek harga tidak boleh 0 */
        let isHargaValid = true;
        $('#tabledatax tbody input[id*="v_price_manual_"]').each(function() {
            if (parseFloat($(this).val()) <= 0) {
                isHargaValid = false;
            }
        });

        if (!isHargaValid) {
            swal('Perhatian', 'Harga tidak boleh kosong', 'warning');
            return false;
        }

        const i_faktur_supplier = $('#i_faktur_supplier').val();
        if (i_faktur_supplier == '') {
            swal("Faktur Supplier Masih Kosong");
            return false;
        }
        return true;
    }

    function getBruto(bruto = 0) {
        /** tambahan harga cones jika ada */
        let conesPrice = $('#v_total_cones').val();
        conesPrice = parseFloat(formatulang(conesPrice));
        if (isNaN(conesPrice) || conesPrice < 0) {
            conesPrice = 0;
        }

        return bruto + conesPrice
    }

    function tgl_jatuhtempo() {
        var dfsupp = $('#d_faktur_supplier').val();
        var suptop = $('#suptop').val();

        var a = parseInt(suptop);
        //var d = new Date(2018, 12, 24);
        var arr = dfsupp.split("-");
        var d = arr[0];
        //alert(d);
        var m = arr[1];

        var y = arr[2];
        var x = y + " " + m + " " + d;
        //alert(x);
        var date = new Date(x);
        //alert(date);

        date.setDate(date.getDate() + a); // add 30 days
        var year = date.getFullYear();
        var month = date.getMonth();
        var ndate = date.getDate();
        //alert(month);
        var day = new Date(year, month, ndate);
        //alert(day);
        var year1 = day.getFullYear();
        var month1 = day.getMonth() + 1; //getMonth is zero based;
        // alert(month1);
        var mm = ("0" + month1).slice(-2);
        //alert(mm);
        var day1 = ("0" + day.getDate()).slice(-2);
        dnew = day1 + "-" + mm + "-" + year1;
        //alert(dnew);
        $('#d_jatuh_tempo').val(dnew);
    }

    function initCustomDatepicker(elem, startDate) {
        /** get old value */
        let oldValue = elem.val();

        elem.datepicker('destroy');

        // (Optional) parse or format the date if needed
        let options = {
            autoclose: true,
            todayHighlight: true,
            format: 'dd-mm-yyyy',
            todayBtn: 'linked'
        };

        if (startDate) {
            options.startDate = startDate;
        }

        elem.datepicker(options);

        const parse = (str) => {
            let [d, m, y] = str.split('-').map(Number);
            return new Date(y, m - 1, d);
        };

        if (parse(startDate) > parse(oldValue)) {
            elem.val(startDate);
        }
    }
</script>