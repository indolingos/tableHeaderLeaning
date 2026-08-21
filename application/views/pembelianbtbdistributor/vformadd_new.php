<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan_new'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <input type="hidden" name="id" id="id" readonly>
                        <input type="hidden" id="d_document_sj_supplier" name="d_document_sj_supplier" value="<?= @$data->d_document_sj_supplier; ?>" readonly>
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
                                        <?php // $is_selected = ($row->i_bagian == $data->i_bagian) ? 'selected' : ''; 
                                        ?>
                                        <?php $is_selected = ($row->f_pusat == 't') ? 'selected' : ''; ?>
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
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date date-btb" onchange="number();" value="<?= date("d-m-Y"); ?>" readonly>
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
                            <input type="text" id="i_document_sj_supplier" name="i_document_sj_supplier" class="form-control input-sm" onkeyup="gede(this);" required value="" autocomplete="off">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document_sj_supplier" name="d_document_sj_supplier" class="form-control input-sm date" required="" value="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_document_ref" name="i_document_ref" class="form-control input-sm" required="" value="<?= $data->i_document; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal OP</label>
                        <label class="col-md-3">Keterangan OP</label>
                        <label class="col-sm-6">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="text" id="d_document_ref" name="d_document_ref" class="form-control input-sm" required="" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_remark_op" name="e_remark_op" class="form-control input-sm" required="" value="<?= $data->e_remark_op; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" id="submit" onclick="cek_validasi();" class="btn btn-success btn-block btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/daftarop/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="send" hidden="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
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
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 8%;">Kode</th>
                        <th style="width: 24%;">Nama Barang</th>
                        <th style="width: 8%;">Warna</th>
                        <th style="width: 8%;">Size</th>
                        <th class="" style="width: 7%;">Qty OP<br />(Sisa)</th>
                        <th class="" style="width: 7%;">Qty<br />Diterima</th>
                        <th style="width: 10%;">Satuan</th>
                        <th>Keterangan</th>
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
                                    <input type="hidden" id="id_op_distributor<?= $i ?>" name="items[<?= $i ?>][id_op_distributor]" value="<?= $data->id; ?>" readonly>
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
                                    <input type="text" id="n_quantity_sisa<?= $i ?>" name="items[<?= $i ?>][n_quantity_sisa]" value="<?= $row->n_sisa ?>" class="form-control input-sm text-right" readonly />
                                </td>
                                <td>
                                    <input type="text" id="n_quantity_terima<?= $i ?>" name="items[<?= $i ?>][n_quantity_terima]" value="<?= $row->n_sisa ?>" class="form-control input-sm text-right" onkeyup="angkahungkul(this); reformat(this);" autocomplete="off" />
                                </td>
                                <td>
                                    <input type="text" id="e_satuan_name<?= $i ?>" name="items[<?= $i ?>][e_satuan_name]" value="<?= $row->e_satuan_name ?>" class="form-control input-sm" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_remark<?= $i ?>" name="items[<?= $i ?>][e_remark]" value="" placeholder="Keterangan" class="form-control input-sm" />
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</form>

<?php
$return_date_closing = date_closing($folder);

// var_dump($return_date_closing);

$return_date_closing = json_decode($return_date_closing);

// var_dump($return_date_closing->min_date);

$return_date_closing->min_date = date('d-m-Y', strtotime($data->d_document));

// var_dump($return_date_closing->min_date);

?>

<script>
    $(document).ready(function() {
        number();
        // Calendar('.date-btb', 0, null, <?php // date_closing($folder) 
                                            ?>);
        // Calendar('.date-btb', 0, null, <?= json_encode($return_date_closing) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            CalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            CalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
        fixedtable($('.table'));

        $('.select2').select2({
            width: '100%',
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

        $('#d_document, #d_document_sj_supplier').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('d_document_ref').value,
        });

        $('input[id*="n_quantity_terima"]').each(function() {
            const t = $(this);
            t.on('blur', function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                })
                .on('focus', function() {
                    if ($(this).val() == 0) {
                        $(this).val('')
                    }
                })
                .on('keyup', function() {
                    /* validasi quantity */
                    let quantityOP = $(this).closest('tr').find('input[id*="n_quantity_sisa"]').val();
                    quantityOP = parseFloat(quantityOP) || 0;

                    const value = parseFloat($(this).val()) || 0;
                    if (value > quantityOP) {
                        swal('Perhatian', 'Tidak bisa melebihi quantity OP (Sisa)!', 'warning');
                        $(this).val(quantityOP);
                        return false;
                    }
                });
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /* end document ready */

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'ibagian': $('#i_bagian').val(),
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

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    ///* $("form").submit(function(event) {
    function cek_validasi() {
        /** validasi SJ Supplier */
        if ($('#i_document_sj_supplier').val() == '') {
            swal('Perhatian', 'SJ Supplier harus diisi!', 'info');
            $('#i_document_sj_supplier').focus();
            return false;
        }

        let totalTerima = 0;

        // Loop semua input n_quantity_terima
        $('input[name^="items"][name$="[n_quantity_terima]"]').each(function() {
            let val = $(this).val();

            // amankan dari undefined / kosong
            if (val !== undefined && val !== '') {
                val = parseFloat(val.replace(/,/g, ''));
                if (!isNaN(val)) {
                    totalTerima += val;
                }
            }
        });

        // VALIDASI TOTAL = 0
        if (totalTerima <= 0) {
            swal('Perhatian', 'Total Qty Diterima tidak boleh 0', 'info');
            return false;
        }

        $("form").submit();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }

    function ceksisa(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#nsisa' + i).val())) {
            swal('Jml tidak boleh lebih dari sisa op = ' + $('#nsisa' + i).val());
            $('#nquantity' + i).val($('#nsisa' + i).val());
        }
    }

    function hitungToleransi(i) {
        let nMasuk = $('#nquantity' + i).val();
        let nToleransi = $('#toleransi' + i).val();
        let nTotal = parseFloat(nMasuk) + parseFloat(nToleransi);
        if (isNaN(nTotal)) {
            nTotal = 0;
        }

        $('#total' + i).val(nTotal.toFixed(2));
    }
</script>