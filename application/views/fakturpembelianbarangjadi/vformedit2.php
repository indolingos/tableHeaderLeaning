<style>
    .modal-lg,
    .modal-xl {
        max-width: 90vw !important;
    }

    #table-detail tr th:nth-child(10) {
        width: 50px !important;
    }

    .swal2-modal {
        width: 80vw;
    }

    th,
    td {
        padding: 0.60rem !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?> </a>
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
                            <select name="i_bagian" id="i_bagian" class="form-control select2" required>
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
                            <input type="text" name="i_nota_supplier" id="i_nota_supplier" class="form-control input-sm" value="<?= $data->i_nota_supplier ?>" autocomplete="off" required>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_nota_supplier" id="d_nota_supplier" class="form-control input-sm" value="<?= formatdmY($data->d_nota_supplier); ?>" readonly="">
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
                            <input type="text" name="d_jatuh_tempo" id="d_jatuh_tempo" class="form-control input-sm" value="<?= formatdmY($data->d_jatuh_tempo) ?>" readonly>
                        </div>

                        <div class="col-sm-3">
                            <input type="text" name="i_pajak" id="i_pajak" class="form-control input-sm" value="<?= $data->i_pajak ?>" autocomplete="off">
                        </div>
                        <div class="col-sm-3">
                            <?php $d_pajak = ($data->d_pajak != null) ? formatdmY($data->d_pajak) : ''; ?>
                            <input type="text" name="d_pajak" id="d_pajak" class="form-control input-sm date" value="<?= $d_pajak ?>" readonly required autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6">Referensi BTB</label>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm input-sm" name="e_remark"><?= $data->e_remark; ?></textarea>
                        </div>
                        <?php /*
                        <div class="col-sm-3">
                            <textarea name="e_referensi_btb" id="e_referensi_btb" rows="4" class="form-control input-sm text-left" readonly><?= $data->i_document_ref ?></textarea>
                        </div>
                        */ ?>
                        <div class="col-sm-6" style="display: flex;">
                            <select name="select_referensi_btb" id="select_referensi_btb" class="form-control input-sm select2" multiple>
                                <?php $all_option = json_decode($data->data_json) ?? []; ?>
                                <?php foreach ($all_option as $key) { ?>
                                    <option value="<?= $key->id ?>" selected><?= $key->name ?></option>
                                <?php } ?>
                            </select>
                            <button type="button" id="btn-show-modal" class="btn btn-info btn-sm" style="border-radius: 3.25rem; height: 3.25rem; width: 3.25rem; margin-left: 0.75rem;">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group row">
                        <?php if ($data->i_status == '1') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm" onclick="return getenabledsend();"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            </div>
                        <?php } else { ?>
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                    <button hidden="true" type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o ml-2"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $search_product ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <?php if ($data->i_status == '1') { ?>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                <?php } ?>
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
                <tbody id="tbody-detail">
                    <?php
                    if ($detail) {
                        $i = 0;
                        foreach ($detail as $row) {
                            $i++;
                    ?>
                            <tr>
                                <td class="col-sm-1 text-center">
                                    <spanx id="snum<?= $i ?>"><?php echo $i; ?></spanx>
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
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_1_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_1]" value="<?= $row->n_diskon_1 ?>" onkeyup="angkahungkul(this);">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_2_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_2]" value="<?= $row->n_diskon_2 ?>" onkeyup="angkahungkul(this);">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_3_<?= $i; ?>" name="items[<?= $i ?>][n_diskon_3]" value="<?= $row->n_diskon_3 ?>" onkeyup="angkahungkul(this);">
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

<!-- Modal HTML -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Data Referensi</h5>
            </div>
            <div class="modal-body">
                <div class="table-responsive" id="tabledatax-ref-wrapper">
                </div>
                <div class="form-group row mt-4">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="button" id="btn-process" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="justify-content: space-between;">
                <p>
                    <span style="color: #8B0000"><b>NOTE :</b></span><br>
                    <span style="color: #8B0000">* Menampilkan daftar nota untuk customer <b id="modal-footer-e-supplier-name"></b> per tanggal <b id="modal-footer-d-document"></b></span><br>
                </p>
                <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script>
    /** global variable */
    let SELECTED = [];
    let JUMLAH = null;

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "', '" . $search_product; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "', '" . $search_product; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "', '" . $search_product; ?>');
    });

    $('#submit').on('click', function(e) {

        if ($('#d_pajak').val() == null || $('#d_pajak').val() == '') {
            swal('Perhatian', 'Tanggal Pajak Belum Diisi!', 'info');
            return false;
        }
    })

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

    $(document).ready(function() {
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
        $('.select2').select2({
            width: '100%'
        });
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

        $('#d_document').on('change', function() {
            let parts = this.value.split('-');
            let startDate = new Date(parts[2], parts[1] - 1, parts[0]);
            let maxDate = new Date(startDate);
            maxDate.setDate(startDate.getDate() + 30);
            $('#d_jatuh_tempo').datepicker('setStartDate', startDate);
            $('#d_jatuh_tempo').datepicker('setEndDate', maxDate);

            number()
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
        });

        $('#exampleModal')
            .off('.ref')
            .on('show.bs.modal.ref', function() {
                const eSupplierName = $('#e_supplier_name').val();
                const dDocument = $('#d_nota_supplier').val();

                $('#modal-footer-e-supplier-name').html('');
                $('#modal-footer-d-document').html('');

                $('#modal-footer-e-supplier-name').html(eSupplierName);
                $('#modal-footer-d-document').html(dDocument);
            })
            .on('shown.bs.modal.ref', function() {
                const table = $('#tabledatax-ref');
                if (table !== undefined && table.length >= 1) {
                    renderTableRef();
                }
            })
            .on('hide.bs.modal.ref', function() {
                if ($.fn.DataTable.isDataTable('#tabledatax-ref')) {
                    $('#tabledatax-ref').DataTable().destroy();
                }
                $('#tabledatax-ref').remove();
                $('#checkAll').prop('checked', false);
            })

        $('#btn-show-modal').on('click', function() {
            // instant table
            $('#tabledatax-ref-wrapper').html('');
            const table = `
                <table id="tabledatax-ref" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%;">No</th>
                            <th>Supplier</th>
                            <th>Nomor BTB</th>
                            <th>Tanggal BTB</th>
                            <th>Nomor OP</th>
                            <th>Tanggal OP</th>
                            <th>SJ Supplier</th>
                            <th>Tgl. SJ Supplier</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            `;
            $('#tabledatax-ref-wrapper').html(table);

            const $btn = $(this);

            if ($btn.data('locked')) return;
            $btn.data('locked', true);

            $('#exampleModal').modal('show');

            $('#exampleModal').one('shown.bs.modal', function() {
                $btn.data('locked', false);
            });

        })

        // $(document).on('click', 'button#close', function() {
        //     $('#exampleModal').modal('hide');
        // });


        // $(document).on('click', 'button#btn-process', function() {     
        //     SELECTED = [];

        //     /** ambil semua elemen yg di ceklis */
        //     $('#tabledatax-ref .custom-control-input').each(function() {
        //         if ($(this).is(':checked')) {
        //             let obj = {
        //                 id: $(this).siblings('input[name*="id"]').val(),
        //                 iDocumentRef: $(this).siblings('input[name*="i_document_ref"]').val(),
        //             };
        //             SELECTED.push(obj);
        //         }
        //     })

        //     // $('#exampleModal').modal('hide');
        //     console.log(SELECTED);
        // });

        $(document).on('click', 'button#close', function() {
            const modal = $('#exampleModal');

            // If transitioning → wait for it to finish
            if (modal.hasClass('modal-transitioning') || modal.hasClass('fade') && !modal.hasClass('show')) {
                modal.one('shown.bs.modal hidden.bs.modal', function() {
                    $(this).modal('hide');
                });
            } else {
                modal.modal('hide');
            }
        });

        $(document).on('click', '#checkAll', function(e) {
            /** ambil semua elemen yg di ceklis */
            const isChecked = this.checked;
            $('#tabledatax-ref input.chk.custom-control-input')
                .prop('checked', isChecked);
        });


        $(document).on('click', 'input.chk.custom-control-input', function(e) {

            /** ambil semua elemen yg di ceklis */
            if ($(this).is(':checked')) {
                let obj = {
                    id: $(this).siblings('input[name*="id"]').val(),
                    iDocumentRef: $(this).siblings('input[name*="i_document_ref"]').val(),
                };
                SELECTED.push(obj);
                console.log(SELECTED);
            } else {
                let _id = $(this).siblings('input[name*="id"]').val();
                SELECTED = SELECTED.filter((obj) => {
                    return obj.id != _id;
                });
                console.log(SELECTED);
            }

        });

        const SELECTED_MAP = {};
        $(document).on('change', '#tabledatax-ref input.chk-item', function() {
            const id = $(this).data('id');

            if (this.checked) {
                SELECTED_MAP[id] = true;
            } else {
                delete SELECTED_MAP[id];
            }
        });

        $(document).on('click', '#btn-process', function() {
            console.log('FINAL SELECTED:', Object.keys(SELECTED_MAP));
        });

        $(document)
            .off('click.process') // 🔥 remove previous just in case
            .on('click.process', '#btn-process', function() {
                if (!validasiInputJS()) {
                    return;
                }

                const $btn = $(this);

                // prevent double click
                if ($btn.data('locked')) return;
                $btn.data('locked', true);

                SELECTED = [];

                $('#tabledatax-ref')
                    .find('input.chk:checked')
                    .each(function() {
                        const $row = $(this).closest('tr');

                        SELECTED.push({
                            id: $row.find('input[name*="id"]').val(),
                            iDocumentRef: $row.find('input[name*="i_document_ref"]').val()
                        });
                    });

                console.log('SELECTED:', SELECTED);


                // optional: close modal
                $('#exampleModal').modal('hide');

                // unlock after short delay
                setTimeout(() => {
                    $btn.data('locked', false);
                    if (SELECTED.length >= 1) {
                        applySelected(SELECTED)
                    }
                }, 300);
            });


    }); /** end document ready */

    function renderTableRef() {
        if ($.fn.DataTable.isDataTable('#tabledatax-ref')) {
            $('#tabledatax-ref').DataTable().destroy();
        }

        let currentDocument = '<?= $id ?>';
        let currentBtb = $('#select_referensi_btb').val()?.join(',') ?? 0;
        /** existing data */
        let params = `id=${currentDocument}&id_btb=${currentBtb}`;
        // params = encodeURIComponent(params);        
        // console.log(params);
        datatablemod('#tabledatax-ref', base_url + '<?= $folder; ?>/Cform/data_referensi?' + params);
    }


    function number() {
        return false;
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

    function applySelected(params) {
        console.log('params', params);

        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/get_data_item'); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    "id_btb": params.map(item => item.id).join(','),
                    "i_supplier": $(`#i_supplier`).val(),
                },
                success: function(result) {
                    myResolve(result, 'test');
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(result) {
                if (result.message == 'Success') {
                    const data = result.data;
                    renderDetail(data);
                    params.forEach(item => {
                        const option = new Option(
                            item.iDocumentRef, // text
                            item.id, // value
                            true,
                            true
                        );
                        $('#select_referensi_btb').append(option);
                    });

                    $('#select_referensi_btb').trigger('change');
                    // $(`#select_referensi_btb`).val(data.map(d => d.id)).trigger('change');
                }
            },
            function(error) {
                console.log(error)
            }
        );
    }

    function renderDetail(detail) {
        const tbody = document.getElementById('tbody-detail');
        // tbody.innerHTML = '';

        if (!detail || detail.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="16" class="text-center">
                        Maaf Tidak Ada BTB!
                    </td>
                </tr>
            `;
            return;
        }

        detail.forEach((row, index) => {
            if (JUMLAH == null) {
                JUMLAH = $(`#tbody-detail tr`).length + 1;
            }
            const i = JUMLAH;
            const a = $(`#tbody-detail tr`).length + 1;

            tbody.insertAdjacentHTML('beforeend', `
                <tr>
                    <td class="text-center">
                        <spanx id="snum${i}">${a}</spanx>
                        <input type="hidden" name="items[${i}][id_btb]" id="id_btb${i}" value="${row.id}">
                        <input type="hidden" name="items[${i}][f_pkp]" id="f_pkp${i}" value="${row.f_pkp}">
                        <input type="hidden" name="items[${i}][pengali]" id="pengali${i}" value="${row.pengali}">
                        <input type="hidden" name="items[${i}][pembagi]" id="pembagi${i}" value="${row.pembagi}">
                        <input type="hidden" name="items[${i}][v_diskon_1]" id="v_diskon_1${i}" value="${row.v_diskon_1}">
                        <input type="hidden" name="items[${i}][v_diskon_2]" id="v_diskon_2${i}" value="${row.v_diskon_2}">
                        <input type="hidden" name="items[${i}][v_diskon_3]" id="v_diskon_3${i}" value="${row.v_diskon_3}">
                        <input type="hidden" name="items[${i}][v_diskon_total]" id="v_diskon_total${i}" value="${row.v_total_diskon}">
                        <input type="hidden" name="items[${i}][id_product]" id="id_product${i}" value="${row.id_product}">
                    </td>

                    <td class="col-sm-1">
                        <input style="width:170px" class="form-control input-sm" type="text" id="i_document_btb${i}" name="items[${i}][i_document_btb]" value="${row.i_document}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:100px" class="form-control input-sm" type="text" id="d_document_btb${i}" name="items[${i}][d_document_btb]" value="${formatDate(row.d_document)}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:100px" class="form-control input-sm" type="text" id="i_product_base${i}" name="items[${i}][i_product_base]" value="${row.i_product_base}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:480px" class="form-control input-sm" type="text" id="e_product_basename${i}" name="items[${i}][e_product_basename]" value="${row.e_product_basename} - ${row.e_color_name} - ${row.e_size_name}" readonly>
                    </td>
                    <td class="col-sm-1">                                    
                        <input style="width:100px" class="form-control input-sm" type="text" id="e_satuan_name${i}" name="items[${i}][e_satuan_name]" value="${row.e_satuan_name}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:80px" class="form-control input-sm text-right" type="text" id="n_quantity_${i}" name="items[${i}][n_quantity]" value="${row.n_quantity}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_price_${i}" name="items[${i}][v_price]" value="${formatRoundOrInt(row.v_price, 2)}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_total_${i}" name="items[${i}][v_total]" value="${formatRoundOrInt(row.n_quantity * row.v_price, 2)}" readonly>
                    </td>
                    <td class="col-sm-1">                                    
                        <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_1_${i}" name="items[${i}][n_diskon_1]" value="${row.n_diskon_1}" onkeyup="angkahungkul(this);">
                    </td>
                    <td class="col-sm-1">                                    
                        <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_2_${i}" name="items[${i}][n_diskon_2]" value="${row.n_diskon_2}" onkeyup="angkahungkul(this);">
                    </td>
                    <td class="col-sm-1">                                    
                        <input style="width:100px" class="form-control input-sm text-right input-diskon" type="text" id="n_diskon_3_${i}" name="items[${i}][n_diskon_3]" value="${row.n_diskon_3}" onkeyup="angkahungkul(this);">
                    </td>
                    <td class="col-sm-1">
                        <input style="width:120px" class="form-control input-sm text-right" type="text" id="v_dpp_${i}" name="items[${i}][v_dpp]" value="${formatRoundOrInt(row.v_dpp, 2)}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:120px" class="form-control input-sm text-right" type="text" id="r_dpp_lain${i}" name="items[${i}][r_dpp_lain]" value="${formatRoundOrInt(row.v_dpp_lain, 2)}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:120px" class="form-control input-sm text-right" type="text" id="v_ppn_${i}" name="items[${i}][v_ppn]" value="${formatRoundOrInt(row.v_ppn, 2)}" readonly>
                    </td>
                    <td class="col-sm-1">
                        <input style="width:150px" class="form-control input-sm text-right" type="text" id="v_netto_${i}" name="items[${i}][v_netto]" value="${formatRoundOrInt(row.v_netto, 2)}" readonly>
                    </td>
                </tr>
            `);

            JUMLAH++;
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

        hitungGrandTotal();
    }

    function validasiInputJS() {
        console.log('validasi input JS');
        let isValid = true;
        let countChecked = 0;
        let msg = '';
        let allSupplier = new Set();
        let allTanggalSJ = new Set();
        let supplierName = $(`#e_supplier_name`).val();
        let tanggalNotaSupplier = $(`#d_nota_supplier`).val();

        $('#tabledatax-ref input[type="checkbox"]:checked').each(function() {
            countChecked += 1;

            allSupplier.add(supplierName);

            // supplier ada di urutan kolom ke-2
            let supplier = $(this).closest('tr').find('td').eq(1).text().trim();
            allSupplier.add(supplier);

            allTanggalSJ.add(tanggalNotaSupplier);

            // tanggal SJ ada di urutan kolom ke-8
            let tanggalSJ = $(this).closest('tr').find('td').eq(7).text().trim();
            allTanggalSJ.add(tanggalSJ);
        })

        console.log(allTanggalSJ);

        if (countChecked <= 0) {
            isValid = false;
            msg = 'Pilih minimal 1 item!';
        }

        if (allSupplier.size > 1) {
            isValid = false;
            msg = `Supplier harus sama dengan ${supplierName}!`;
        }

        if (allTanggalSJ.size > 1) {
            isValid = false;
            msg = `Tanggal SJ harus sama per tanggal ${tanggalNotaSupplier}!`;
        }

        if (!isValid) {
            swal('Peringatan', msg, 'warning');
        }

        $('#d_document_ref').val(allTanggalSJ.values().next().value);

        return isValid;
    }
</script>