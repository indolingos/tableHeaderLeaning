<style>
    th,
    td {
        padding: 0.60rem !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update_pajak'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil mr-2"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="<?= $data->id ?>" required readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nota Supplier</label>
                        <label class="col-md-3">Tgl Nota Supplier</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_nota_supplier" id="i_nota_supplier" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="<?= @$data->i_nota_supplier ?>" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_nota_supplier" id="d_nota_supplier" class="form-control input-sm" value="<?= formatdmY(@$data->d_nota_supplier); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_supplier_name" id="e_supplier_name" class="form-control input-sm" value="<?= $data->e_supplier_name; ?>" readonly>
                            <input type="hidden" name="id_supplier" id="id_supplier" class="form-control input-sm" value="<?= $data->id_supplier; ?>" readonly>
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
                            <?php $d_jatuh_tempo = date('d-m-Y', strtotime('+30 days', strtotime(date('d-m-Y')))) ?>
                            <input type="text" name="d_jatuh_tempo" id="d_jatuh_tempo" class="form-control input-sm" value="<?= $d_jatuh_tempo ?>" readonly>
                        </div>

                        <div class="col-sm-3">
                            <input type="text" name="i_pajak" id="i_pajak" class="form-control input-sm" value="<?= $data->i_pajak ?>" autocomplete="off" required>
                        </div>
                        <div class="col-sm-3">
                            <?php $d_pajak = ($data->d_pajak != null) ? formatdmY($data->d_pajak) : ''; ?>
                            <input type="text" name="d_pajak" id="d_pajak" class="form-control input-sm date" value="<?= $d_pajak ?>" readonly required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6">Referensi BTB</label>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm input-sm" name="eremark" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                        <?php /*
                        <div class="col-sm-3">
                            <textarea name="e_referensi_btb" id="e_referensi_btb" rows="4" class="form-control input-sm text-left" readonly><?= $data->i_document_ref ?></textarea>
                        </div>
                        */ ?>
                        <div class="col-sm-6">
                            <select name="select_referensi_btb" id="select_referensi_btb" class="form-control input-sm select2" multiple readonly>
                                <?php $all_option = json_decode($data->data_json) ?? []; ?>
                                <?php foreach ($all_option as $key) { ?>
                                    <option value="<?= $key->id ?>" selected><?= $key->name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <?php if ($data->i_status == '11' || $data->i_status == '12' || $data->i_status == '13') { ?>
                            <div class="col-sm-6">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        <?php } ?>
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
                                    <?php echo $i; ?>
                                    <input type="hidden" name="items[<?= $i ?>][id_btb]<?= $i ?>" id="id_btb<?= $i ?>" value="<?= $row->id_btb_distributor ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][f_pkp]<?= $i ?>" id="f_pkp<?= $i ?>" value="<?= $row->f_pkp ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_1]<?= $i ?>" id="v_diskon_1<?= $i ?>" value="<?= $row->v_diskon_1 ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_2]<?= $i ?>" id="v_diskon_2<?= $i ?>" value="<?= $row->v_diskon_2 ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_3]<?= $i ?>" id="v_diskon_3<?= $i ?>" value="<?= $row->v_diskon_3 ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][v_diskon_total]<?= $i ?>" id="v_diskon_total<?= $i ?>" value="<?= $row->v_total_diskon ?>" readonly>
                                    <input type="hidden" name="items[<?= $i ?>][id_product]<?= $i ?>" id="id_product<?= $i ?>" value="<?= $row->id_product ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:170px" class="form-control input-sm" type="text" id="i_document_btb<?= $i; ?>" name="items[<?= $i ?>][i_document_btb]" value="<?= $row->i_document_btb; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm" type="text" id="d_document_btb<?= $i; ?>" name="items[<?= $i ?>][d_document_btb]" value="<?= date('d-m-Y', strtotime($row->d_document_btb)) ?>" readonly>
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
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_1_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_1]" value="<?= $row->n_diskon_1 ?>" onkeyup="angkahungkul(this);" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_2_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_2]" value="<?= $row->n_diskon_2 ?>" onkeyup="angkahungkul(this);" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_3_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_3]" value="<?= $row->n_diskon_3 ?>" onkeyup="angkahungkul(this);" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="v_dpp_<?= $i; ?>" name="items[<?= $i ?>][v_dpp]" value="<?= number_format($row->v_dpp, 2) ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="r_dpp_lain<?= $i; ?>" name="items[<?= $i ?>][r_dpp_lain]" value="<?= number_format($row->v_dpp_lain, 2) ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="v_ppn_<?= $i; ?>" name="items[<?= $i ?>][v_ppn]" value="<?= number_format($row->v_ppn, 2) ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:150px" class="form-control input-sm text-right" type="text" id="v_netto_<?= $i; ?>" name="items[<?= $i ?>][v_netto]" value="<?= number_format($row->v_netto, 2) ?>" readonly>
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
                        <th><input type="text" name="v_grand_total_bruto" id="v_grand_total_bruto" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_total, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">Total Diskon Rp.</th>
                        <th><input type="text" name="v_grand_total_diskon" id="v_grand_total_diskon" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_diskon, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">Harga Jual Rp.</th>
                        <th><input type="text" name="v_grand_total_dpp" id="v_grand_total_dpp" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_dpp, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">DPP (11/12 x Harga Jual) Rp.</th>
                        <th><input type="text" name="v_grand_total_dpp_lain" id="v_grand_total_dpp_lain" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_dpp_lain, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">PPN (12%) Rp.</th>
                        <th><input type="text" name="v_grand_total_ppn" id="v_grand_total_ppn" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_ppn, 2) ?>" readonly></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="8">Nilai Bersih Rp.</th>
                        <th><input type="text" name="v_grand_total_netto" id="v_grand_total_netto" class="form-control text-right input-sm" value="<?= formatRoundOrInt($data->v_netto, 2) ?>" readonly></th>
                    </tr>
                </tfoot>
                <input type="hidden" name="ppn_op" id="ppn_op" value="<?= $data->n_ppn_op; ?>">
            </table>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        // showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#i_bagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });

        // select2 readonly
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

        // hitungnilai();
        fixedtable($('.table'));

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send").attr("disabled", false);
    }); */

    function getenabledsend() {
        $('#send').attr("disabled", true);
        $('#submit').attr("disabled", true);
    }

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    function max_tgl(val) {
        $('#d_pajak').datepicker('destroy');
        $('#d_pajak').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('d_document').value,
        });
    }

    $('#d_pajak').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document').value,
    });


    function validasi() {
        var s = 0;
        var textinputs = document.querySelectorAll('input[type=checkbox]');
        var empty = [].filter.call(textinputs, function(el) {
            return !el.checked
        });
        if (textinputs.length == empty.length) {
            alert("Maaf Tolong Pilih Minimal 1 SJ!");
            return false;
        } else if (document.getElementById('dnota').value == '') {
            alert("Maaf Tolong Pilih Tanggal Faktur");
            return false;
        } else if (document.getElementById('dpajak').value == '') {
            alert("Maaf Tolong Pilih Tanggal Pajak");
            return false;
        } else {
            return true
        }
    }
</script>