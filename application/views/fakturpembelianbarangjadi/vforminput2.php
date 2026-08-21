<style>
    th,
    td {
        padding: 0.60rem !important;
    }
</style>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="" readonly>
                <div class="col-md-12">
                    <?php if ($data) {
                    ?>
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <!-- <label class="col-md-3">Nomor Dokumen</label> -->
                            <!-- <label class="col-md-3">Tanggal Dokumen</label> -->
                            <label class="col-md-3">Nota Supplier</label>
                            <label class="col-md-3">Tgl Nota Supplier</label>
                            <label class="col-md-3">Supplier</label>
                            <div class="col-sm-3">
                                <select name="i_bagian" id="i_bagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <?php /* hide */ ?>
                            <div class="col-sm-3 d-none">
                                <div class="input-group">
                                    <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="FP-2010-000001" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-3 d-none">
                                <?php $d_document = @$d_document_ref ?? $data->d_sj_supplier; ?>
                                <input type="text" name="d_document" id="d_document" class="form-control input-sm date" value="<?= formatdmY($d_document); ?>" readonly="" onchange="number();">
                            </div>
                            <?php /* hide */ ?>
                            <div class="col-sm-3">
                                <input type="text" name="i_nota_supplier" id="i_nota_supplier" class="form-control input-sm" value="" autocomplete="off" required>
                            </div>
                            <div class="col-sm-3">
                                <?php $d_document = @$d_document_ref ?? $data->d_sj_supplier; ?>
                                <input type="text" name="d_nota_supplier" id="d_nota_supplier" class="form-control input-sm date" value="<?= formatdmY($d_document); ?>" readonly="">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="e_supplier_name" id="e_supplier_name" class="form-control input-sm" value="<?= $data->e_supplier_name; ?>" readonly>
                                <input type="hidden" name="id_supplier" id="id_supplier" class="form-control input-sm" value="<?= $data->id_supplier; ?>" readonly>
                                <input type="hidden" name="i_supplier" id="i_supplier" class="form-control input-sm" value="<?= $data->i_supplier; ?>" readonly>
                                <input type="hidden" name="f_supplier_pkp" id="f_supplier_pkp" class="form-control input-sm" value="<?= $data->f_pkp; ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2">TOP</label>
                            <label class="col-md-2">PPN</label>
                            <label class="col-md-2">Tgl Jatuh Tempo</label>

                            <label class="col-md-3">No Faktur Pajak</label>
                            <label class="col-md-3">Tgl Faktur Pajak</label>
                            <div class="col-sm-2">
                                <input type="text" name="n_top" id="n_top" class="form-control input-sm text-right" value="<?= @$data->n_top ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <?php
                                $e_ppn = 'Tidak';
                                if (@$data->f_pkp == 't') {
                                    $e_ppn = 'Ya';
                                }
                                ?>
                                <input type="text" name="e_ppn" id="e_ppn" class="form-control input-sm" value="<?= $e_ppn ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <?php $d_jatuh_tempo = date('d-m-Y', strtotime('+30 days', strtotime($d_document))) ?>
                                <input type="text" name="d_jatuh_tempo" id="d_jatuh_tempo" class="form-control input-sm" value="<?= $d_jatuh_tempo ?>" readonly>
                            </div>

                            <div class="col-sm-3">
                                <input type="text" name="i_pajak" id="i_pajak" class="form-control input-sm" value="" autocomplete="off">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_pajak" id="d_pajak" class="form-control input-sm date" value="<?= formatdmY($d_document); ?>" readonly="" onchange="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Keterangan</label>
                            <label class="col-md-6">Referensi BTB</label>
                            <div class="col-sm-6">
                                <textarea name="e_remark" id="e_remark" rows="4" class="form-control input-sm" placeholder="Isi Keterangan jika ada"></textarea>
                            </div>
                            <div class="col-sm-6">
                                <?php /*
                                <textarea name="e_referensi_btb" id="e_referensi_btb" rows="4" class="form-control input-sm" readonly><?= $data->i_document_ref ?></textarea>
                                */ ?>
                                <select name="select_referensi_btb" id="select_referensi_btb" class="form-control input-sm select2" multiple disabled>
                                    <?php $all_option = json_decode($data->data_json) ?? []; ?>
                                    <?php foreach ($all_option as $key) { ?>
                                        <option value="<?= $key->id ?>" selected><?= $key->name ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"> <i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/awal/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm disabled"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div>
                </div>
                <div class="col-md-12">
                <?php
                    } else {
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"6\" style=\"text-align:center;\">Maaf Tidak Ada Data!</td></tr></table>";
                    } ?>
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
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No BTB</th>
                        <th>Tgl BTB</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Total harga</th>
                        <th colspan="3" class="text-center">(%) Diskon 123</th>
                        <th>DPP</th>
                        <th>DPP Lain</th>
                        <th>PPN</th>
                        <th>Jumlah Total (Rp.)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($detail) {
                        $i = 0;
                        foreach ($detail as $row) {
                            $i++;
                    ?>
                            <tr>
                                <td class="col-sm-1 text-center">
                                    <spanx><?php echo $i; ?></spanx>
                                    <input type="hidden" name="items[<?= $i ?>][id_btb]" id="id_btb<?= $i ?>" value="<?= $row->id_btb ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][id_op_distributor]" id="id_op_distributor<?= $i ?>" value="<?= $row->id_op_distributor ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][f_pkp]" id="f_pkp<?= $i ?>" value="<?= @$data->f_pkp ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][pengali]" id="pengali<?= $i ?>" value="<?= $row->pengali ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][pembagi]" id="pembagi<?= $i ?>" value="<?= $row->pembagi ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_1]" id="v_diskon_1<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_2]" id="v_diskon_2<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_3]" id="v_diskon_3<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_4]" id="v_diskon_4<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_total]" id="v_diskon_total<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][id_product]" id="id_product<?= $i ?>" value="<?= $row->id_product ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:170px" class="form-control input-sm" type="text" id="i_document_btb<?= $i; ?>" name="items[<?= $i ?>][i_document_btb]" value="<?= $row->i_document; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm" type="text" id="d_document_btb<?= $i; ?>" name="items[<?= $i ?>][d_document_btb]" value="<?= date('d-m-Y', strtotime($row->d_document)) ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm" type="text" id="i_product_base<?= $i; ?>" name="items[<?= $i ?>][i_product_base]" value="<?= $row->i_product_base; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:480px" class="form-control input-sm" type="text" id="e_product_basename<?= $i; ?>" name="items[<?= $i ?>][e_product_basename]" value="<?= $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm" type="text" id="e_satuan_name<?= $i; ?>" name="items[<?= $i ?>][e_satuan_name]" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:80px" class="form-control input-sm text-right" type="text" id="n_quantity_<?= $i; ?>" name="items[<?= $i ?>][n_quantity]" value="<?php echo $row->n_quantity; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_price_<?= $i; ?>" name="items[<?= $i ?>][v_price]" value="<?= number_format($row->v_price, 2); ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_total_<?= $i; ?>" name="items[<?= $i ?>][v_total]" value="<?= number_format($row->n_quantity * $row->v_price, 2) ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_1_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_1]" value="0" onkeyup="angkahungkul(this);">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_2_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_2]" value="0" onkeyup="angkahungkul(this);">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_3_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_3]" value="0" onkeyup="angkahungkul(this);">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="v_dpp_<?= $i; ?>" name="items[<?= $i ?>][v_dpp]" value="" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="r_dpp_lain<?= $i; ?>" name="items[<?= $i ?>][r_dpp_lain]" value="" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="v_ppn_<?= $i; ?>" name="items[<?= $i ?>][v_ppn]" value="" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:150px" class="form-control input-sm text-right" type="text" id="v_netto_<?= $i; ?>" name="items[<?= $i ?>][v_netto]" value="" readonly>
                                </td>
                            </tr>
                        <?php }
                    } else {
                        $i = 0;
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"6\" style=\"text-align:center;\">Maaf Tidak Ada BTB!</td></tr></table>";
                        ?>
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/tambah","#main")'> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali
                        </button>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="8">Sub Total Rp.</th>
                        <th><input type="text" name="v_grand_total_bruto" id="v_grand_total_bruto" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">Total Diskon Rp.</th>
                        <th><input type="text" name="v_grand_total_diskon" id="v_grand_total_diskon" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">Harga Jual Rp.</th>
                        <th><input type="text" name="v_grand_total_dpp" id="v_grand_total_dpp" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">DPP (11/12 x Harga Jual) Rp.</th>
                        <th><input type="text" name="v_grand_total_dpp_lain" id="v_grand_total_dpp_lain" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">PPN (12%) Rp.</th>
                        <th><input type="text" name="v_grand_total_ppn" id="v_grand_total_ppn" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">Nilai Bersih Rp.</th>
                        <th><input type="text" name="v_grand_total_netto" id="v_grand_total_netto" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                </tfoot>
                <input type="hidden" name="ppn_op" id="ppn_op" value="<?= $ppnop->n_tax; ?>">
            </table>
        </div>
    </div>
</div>
</from>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        // showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#i_bagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });

        $('#tabledatax input.input-diskon').each(function() {
            const t = $(this);
            t.on('blur', function() {
                if ($(this).val() == '') {
                    $(this).val('0');
                }
            });
            t.on('focus', function() {
                if ($(this).val() == 0) {
                    $(this).val('');
                }
            });
            t.on('keyup', function() {
                let value = parseFloat(t.val()) || 0;
                if (isNaN(value)) {
                    value = 0
                }

                if (value > 100) {
                    t.val(100);
                }

                hitung(t);
            });
        });

        $('#tabledatax input.input-diskon').each(function() {
            $(this).trigger('keyup');
        });

        $('#d_nota_supplier').on('change', function() {
            let parts = this.value.split('-');
            let startDate = new Date(parts[2], parts[1] - 1, parts[0]);
            let maxDate = new Date(startDate);
            maxDate.setDate(startDate.getDate() + 30);
            $('#d_jatuh_tempo').datepicker('setStartDate', startDate);
            $('#d_jatuh_tempo').datepicker('setEndDate', maxDate);
            $('#d_jatuh_tempo').datepicker('setDate', formatDate(maxDate));
            // $('#d_jatuh_tempo').datepicker('show');
            // number()
        });

        setTimeout(() => {
            $('#d_document').trigger('change');
        }, 200);


        /** select document BTB */
        $('#select_referensi_btb').on('select2:unselect', function(e) {
            const _id = e?.params?.data?.id;
            if (_id) {
                $(`#tabledatax input[id^="id_btb"][value="${_id}"]`).each(function() {
                    $(this).closest('tr').remove();
                });

                // reodernumber;
                let no = 1;
                $('#tabledatax spanx').each(function() {
                    $(this).html(no);
                    no++;
                });

                // remove from list option
                $(`#select_referensi_btb option[value="${_id}"]`).remove();

                // trigger keyup atau hitung ulang
                $('#tabledatax input.input-diskon').each(function() {
                    $(this).trigger('keyup');
                });

                hitungGrandTotal()
            }
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /** end document ready */


    function number() {
        $.ajax({
            type: "post",
            data: {
                'd_document': $('#d_document').val(),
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

    function hitung(e) {
        const t = $(e);
        const row = t.closest('tr');

        // quantity
        let nQuantity = row.find('input[id*="n_quantity_"]').val();
        nQuantity = parseFloat(formatulang(nQuantity)) || 0;
        if (nQuantity <= 0 || isNaN(nQuantity)) {
            nQuantity = 0;
        }

        // harga
        let vPrice = row.find('input[name*="[v_price]"]').val();
        vPrice = parseFloat(formatulang(vPrice)) || 0;
        if (vPrice <= 0 || isNaN(vPrice)) {
            vPrice = 0;
        }

        // total
        let total = parseFloat(nQuantity * vPrice) || 0;
        if (total <= 0 || isNaN(total)) {
            total = 0;
        }
        row.find('input[name*="[v_total]"]').val(formatRoundOrInt(total, 2));

        let vDiskonTotal = 0.0;
        // diskon 1
        let nDiskon1 = row.find('input[name*="n_diskon_1"]').val();
        nDiskon1 = parseFloat(formatulang(nDiskon1)) || 0;
        if (nDiskon1 <= 0 || isNaN(nDiskon1)) {
            nDiskon1 = 0;
        }
        let vDiskon1 = (total * nDiskon1) / 100;
        if (vDiskon1 > 0) {
            row.find('input[name*="[v_diskon_1]"]').val(vDiskon1);
            total = total - vDiskon1;
            vDiskonTotal += parseFloat(vDiskon1);
        }

        // diskon 2
        let nDiskon2 = row.find('input[name*="n_diskon_2"]').val();
        nDiskon2 = parseFloat(formatulang(nDiskon2)) || 0;
        if (nDiskon2 <= 0 || isNaN(nDiskon2)) {
            nDiskon2 = 0;
        }
        let vDiskon2 = (total * nDiskon2) / 100;
        if (vDiskon2 > 0) {
            row.find('input[name*="[v_diskon_2]"]').val(vDiskon2);
            total = total - vDiskon2;
            vDiskonTotal += parseFloat(vDiskon2);
        }

        // diskon 3
        let nDiskon3 = row.find('input[name*="n_diskon_3"]').val();
        nDiskon3 = parseFloat(formatulang(nDiskon3)) || 0;
        if (nDiskon3 <= 0 || isNaN(nDiskon3)) {
            nDiskon3 = 0;
        }
        let vDiskon3 = (total * nDiskon3) / 100;
        if (vDiskon3 > 0) {
            row.find('input[name*="[v_diskon_3]"]').val(vDiskon3);
            total = total - vDiskon3;
            vDiskonTotal += parseFloat(vDiskon3);
        }

        // diskon total
        row.find('input[name*="[v_diskon_total]"]').val(vDiskonTotal);

        // DPP, total setelah dikurangi diskon
        let vDpp = parseFloat(total) /* .toFixed(2) */ ;
        row.find('input[name*="[v_dpp]"]').val(formatRoundOrInt(vDpp, 2));

        // DPP Lain, total *11/12
        let vDppLain = parseFloat((vDpp * 11) / 12) /* .toFixed(2) */ ;
        row.find('input[name*="[r_dpp_lain]"]').val(formatRoundOrInt(vDppLain, 2));

        // PPN 
        let vPpn = 0.0;
        let nPpn = parseFloat($('#ppn_op').val()) || 0;
        if ('<?= @$data->f_pkp ?>' === 't') {
            vPpn = (vDpp * nPpn) / 100;
            vPpn = parseFloat(vPpn) /* .toFixed(2) */ || 0;
        }
        row.find('input[name*="[v_ppn]"]').val(formatRoundOrInt(vPpn, 2));

        // jumlah total
        let vNetto = parseFloat(vDpp) + parseFloat(vPpn);
        row.find('input[name*="[v_netto]"]').val(formatRoundOrInt(vNetto, 2));

        hitungGrandTotal();
    }

    function hitungGrandTotal() {
        let vGrandTotalBruto = 0.0,
            vGrandTotalDiskon = 0.0,
            vGrandTotalDpp = 0.0,
            vGrandTotalDppLain = 0.0,
            vGrandTotalPpn = 0.0,
            vGrandTotalNetto = 0.0;

        $('#tabledatax tbody').find('input[name*="[v_total]"]').each(function() {
            const value = formatulang($(this).val()) || 0;
            vGrandTotalBruto += parseFloat(value);
        });
        $('#tabledatax input[name*="v_grand_total_bruto"]').val(formatcemuaround(vGrandTotalBruto));

        $('#tabledatax tbody').find('input[name*="[v_diskon_total]"]').each(function() {
            const value = formatulang($(this).val()) || 0;
            vGrandTotalDiskon += parseFloat(value);
        });
        $('#tabledatax input[name*="v_grand_total_diskon"]').val(formatcemuaround(vGrandTotalDiskon));

        $('#tabledatax tbody').find('input[name*="[v_dpp]"]').each(function() {
            const value = formatulang($(this).val()) || 0;
            vGrandTotalDpp += parseFloat(value);
        });
        $('#tabledatax input[name*="v_grand_total_dpp"]').val(formatcemuaround(vGrandTotalDpp));

        $('#tabledatax tbody').find('input[name*="[r_dpp_lain]"]').each(function() {
            const value = formatulang($(this).val()) || 0;
            vGrandTotalDppLain += parseFloat(value);
        });
        $('#tabledatax input[name*="v_grand_total_dpp_lain"]').val(formatcemuaround(vGrandTotalDppLain));

        $('#tabledatax tbody').find('input[name*="[v_ppn]"]').each(function() {
            const value = formatulang($(this).val()) || 0;
            vGrandTotalPpn += parseFloat(value);
        });
        $('#tabledatax input[name*="v_grand_total_ppn"]').val(formatcemuaround(vGrandTotalPpn));

        $('#tabledatax tbody').find('input[name*="[v_netto]"]').each(function() {
            const value = formatulang($(this).val()) || 0;
            vGrandTotalNetto += parseFloat(value);
        });
        $('#tabledatax input[name*="v_grand_total_netto"]').val(formatcemuaround(vGrandTotalNetto));
    }

    $('button#submit').on('click', function() {
        /** validasi */
        if ($('#i_nota_supplier').val() == '') {
            swal('Perhatian', 'Nomor Nota Supplier Belum Diisi!', 'info');
            return false;
        }

        if ($('#d_nota_supplier').val() == '') {
            swal('Perhatian', 'Tanggal Nota Supplier Belum Diisi!', 'info');
            return false;
        }

        return;
    })

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false).removeClass('disabled');
    }); */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom ?>', '<?= $dto ?>', '<?= @$search_product ?? '' ?>');
    });
</script>