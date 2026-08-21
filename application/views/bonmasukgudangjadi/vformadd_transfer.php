<?php

/** extract i referensi */


?>

<style>
    .mw-8 {
        min-width: 8rem;
    }

    .mw-16 {
        min-width: 16rem;
    }

    .mw-24 {
        min-width: 24rem;
    }

    /** sembunyikan response json */
    #pesan {
        color: white !important;
    }
</style>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan_transfer'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-sm-3">Bagian Pengirim</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="" onchange="number();">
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
                                <input type="text" name="idocument" id="i_document_bbm" required="" readonly="" autocomplete="off" placeholder="" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <?php /*<span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> */ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" value="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" id="e_partner" value="<?= @$bagian_pengirim->e_bagian_name ?>" readonly>
                            <input type="hidden" id="id_bagian_pengirim" name="id_bagian_pengirim" value="<?= @$bagian_pengirim->id ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Surat Jalan Dari Supplier</label>
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <?php /** override params  */
                            $d_document_supplier = null;
                            ?>
                            <?php $selected_document_ref = [];
                            $list_i_sj = []; ?>
                            <?php foreach ($items as $item) {
                                $json = json_decode($item['data_json']);
                                foreach ($json as $key) {
                                    $key = (array) $key;
                                    if (!in_array($key['i_sj'], $selected_document_ref)) {
                                        $list_i_sj[] = $key['i_sj'];
                                        $selected_document_ref[] = $key['i_sj'];
                                        $d_document_supplier = $key['d_sj'];
                                    }
                                }
                            ?>
                            <?php }
                            $list_i_sj_text = join(", ", $list_i_sj);
                            ?>
                            <textarea id="idocumentsup" name="idocumentsup" class="form-control input-sm" required="" onkeyup="gede(this);" readonly><?= $list_i_sj_text ?></textarea>
                            <input type="hidden" id="d_document_supplier" name="d_document_supplier" value="<?= $d_document_supplier ?>">
                            <?php
                            $return_date_closing = date_closing($folder);

                            // var_dump($return_date_closing);

                            $return_date_closing = json_decode($return_date_closing);

                            // var_dump($return_date_closing->min_date);

                            $return_date_closing->min_date = date('d-m-Y', strtotime($d_document_supplier));

                            // var_dump($return_date_closing->min_date);

                            ?>
                        </div>
                        <div class="col-sm-3" id="eks">
                            <?php /*
                            <select name="ireffeks" id="ireffeks" multiple="multiple" class="form-control select2" disabled="true">
                                <?php $selected_document_ref = []; ?>
                                <?php foreach ($items as $item) { ?>
                                    <?php if (!in_array($item['id_document_ref'], $selected_document_ref)) { ?>
                                        <option value="<?= $item['id_document_ref'] ?>" selected><?= $item['i_document_ref'] ?></option>
                                    <?php $selected_document_ref[] = $item['id_document_ref']; } ?>
                                <?php } ?>
                            </select>
                            <input type="hidden" name="id_document_ref" value="<?= $item['id_document_ref'] ?>">
                            */ ?>
                            <?php $selected_temp = []; ?>
                            <select name="ireffeks" id="ireffeks" multiple="multiple" class="form-control select2" disabled="true">
                                <?php foreach ($list_i_sj as $i_sj) { ?>
                                    <option value="<?= $i_sj ?> ?>" selected><?= $i_sj ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"></textarea>
                        </div>
                    </div>

                    <?php /** Testing RFID support */ ?>
                    <?php if (is_rfid()) { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" disabled><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/list_referensi/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" hidden="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col">
                                <button type="button" hidden="true" id="send-rfid" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                            </div>
                        </div>

                    <?php } else { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" disabled><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="ti-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" hidden="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div>

                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-3">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive" style="overflow-x: scroll;">
            <table id="tabledatax" class="table success-table color-table table-bordered" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 8%;">No. SJ Supplier</th>
                        <th style="width: 8%;">No. Dok Keluar</th>
                        <th style="width: 8%;">No. OM</th>
                        <th style="width: 32%;">Nama Barang</th>
                        <th style="width: 8%;">Warna</th>
                        <th style="width: 8%;">Size</th>
                        <th class="text-right" style="width: 8%;">Qty Kirim</th>
                        <th class="text-right" style="width: 8%;">Qty Terima</th>
                        <th style="width: 16%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php foreach ($items as $item) {
                        $id_document_ref = $item['id_document_ref'];
                        $i_document_ref = $item['i_document_ref'];
                        $json = json_decode($item['data_json']);
                        foreach ($json as $key) { ?>

                            <?php /* styling row */
                            $style_danger = 'background-color:#FB9678';
                            if ((int) $key->id_product_base > 0) {
                                $style_danger = '';
                            }
                            ?>

                            <tr style="<?= $style_danger ?>">
                                <td>
                                    <?= $index + 1 ?>
                                    <input type="hidden" name="items[<?= $index ?>][id_document_ref]" value="<?= $id_document_ref ?>" />
                                    <input type="hidden" name="items[<?= $index ?>][id_product_base]" value="<?= $key->id_product_base ?>" />
                                </td>
                                <td><input type="text" class="form-control input-sm mw-16" name="items[<?= $index ?>][i_sj]" value="<?= $key->i_sj ?>" readonly /></td>
                                <td><input type="text" class="form-control input-sm mw-16" name="items[<?= $index ?>][i_document_ref]" value="<?= $i_document_ref ?>" readonly /></td>
                                <td><input type="text" class="form-control input-sm mw-16" name="items[<?= $index ?>][i_spb_po]" value="<?= $key->i_spb_po ?>" readonly /></td>
                                <td><input type="text" class="form-control input-sm mw-24" name="items[<?= $index ?>][product]" value="<?= $key->i_product . ' - ' . $key->e_product_name ?>" readonly /></td>
                                <td><input type="text" class="form-control input-sm mw-8" name="items[<?= $index ?>][e_color_name]" value="<?= $key->e_color_name ?>" readonly /></td>
                                <td><input type="text" class="form-control input-sm mw-8" name="items[<?= $index ?>][e_size_name]" value="<?= $key->e_size_name ?>" readonly /></td>
                                <td><input type="text" class="form-control input-sm mw-8 text-right" name="items[<?= $index ?>][n_deliver]" value="<?= $key->n_deliver ?>" readonly autocomplete="off" /></td>
                                <td><input type="text" class="form-control input-sm mw-8 text-right" name="items[<?= $index ?>][n_quantity]" value="<?= @$key->n_deliver ?>" required autocomplete="off" /></td>
                                <td><input type="text" class="form-control input-sm mw-8 text-right" name="items[<?= $index ?>][e_remark]" value="" autocomplete="off" /></td>
                            </tr>
                        <?php $index++;
                        } ?>
                    <?php }
                    $list_i_sj_text = join(", ", $list_i_sj);
                    ?>
                    <!-- override paramater -->
                    <input type="hidden" name="i_document_om" value="<?= $key->i_spb_po ?>">
                </tbody>
            </table>
            <div class="col-md-12 mt-4">
                <span class="notekode"><b>N O T E : </b></span><br>
                <span class="notekode">* Jika terdapat kode yang tidak muncul, pastikan <b>kode supplier</b> di unit sama dengan <b>kode master</b> di pabrikan. <br />Selain itu, <b>motif</b> dan <b>warna</b> juga harus sesuai.</span>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="0">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
        // $('#i_document_bbm').mask('SSS-0000-000000S');
        $('.select2').select2();
        // showCalendar('.date',0,null,<?php // date_closing($folder) 
                                        ?>);
        showCalendar('.date', 0, null, <?= json_encode($return_date_closing) ?>);
        number();

        /** is can submit */
        let isCanSubmit = true;
        $('#tabledatax input[name*=id_product_base]').each(function() {
            const val = $(this).val();
            if (val.toString() == '') {
                isCanSubmit = false;
            }
        })

        if (!isCanSubmit) {
            $('#submit').attr('disabled', 'disabled');
        } else {
            $('#submit').attr('disabled', false);
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    $("#i_document_bbm").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#i_document_bbm").attr("readonly", false);
        } else {
            $("#i_document_bbm").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    function number() {
        /** extract text nomor dokumen referensi */
        let iDocumentRef = null;
        let text = $('#ireffeks').find(':selected').text();
        let isSJ = text.match(/\b(SJ)-[^\s]+/);
        let isSPJ = text.match(/\b(SPJ)-[^\s]+/);
        if (isSJ || isSPJ) {
            iDocumentRef = 'SJ';
        }

        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'i_document_ref': iDocumentRef
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document_bbm').val(data);
            },
            error: function() {
                swal('Error :(');
            }
        });
    }


    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "', '" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "', '" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

    $(document).ready(function() {

        $('#ireffeks').select2({
            placeholder: 'Cari No Referensi',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/refeksternal'); ?>',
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
    });

    $("#ireffeks").change(function() {
        /* regenerate nomor dokumen - BTM */
        number();

        $("#ireffeks").val($(this).val());
        $("#tabledatax tr:gt(0)").remove();
        $("#jml").val(0);
        $.ajax({
            type: "post",
            data: {
                'id': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/getdetailrefeks'); ?>',
            dataType: "json",
            success: function(data) {
                $('#tabledatax').attr('hidden', false);
                $('#jml').val(data['detail'].length);
                for (let a = 0; a < data['detail'].length; a++) {
                    var no = a + 1;
                    var cols = "";
                    var newRow = $("<tr>");
                    cols += '<td class="text-center">' + no + '</td>';
                    cols += '<td class="text-center"><input type="text" class="form-control input-sm" readonly id="ireferensi' + no + '" name="ireferensi' + no + '" value="' + data['detail'][a]['i_document'] + '"><input hidden class="form-control input-sm" readonly id="id_document' + no + '" name="id_document' + no + '" value="' + data['detail'][a]['id'] + '"><input hidden class="form-control input-sm" readonly id="id_product' + no + '" name="id_product' + no + '" value="' + data['detail'][a]['id_product_base'] + '"></td>';
                    cols += '<td><input class="form-control input-sm" readonly id="iproduct' + no + '" name="iproduct' + no + '" value="' + data['detail'][a]['i_product_base'] + ' - ' + data['detail'][a]['e_product_basename'] + '"></td>';
                    cols += '<td><input type="hidden" id="icolor' + no + '" name="icolor' + no + '" value="' + data['detail'][a]['i_color'] + '"><input readonly class="form-control input-sm" id="ecolor' + no + '" name="ecolor' + no + '" value="' + data['detail'][a]['e_color_name'] + '"></td>';
                    cols += '<td><input readonly class="form-control input-sm" id="e_size_remark' + no + '" name="e_size_remark' + no + '" value="' + data['detail'][a]['e_size_remark'] + '"></td>';
                    cols += '<td><input class="form-control input-sm text-right" readonly id="nquantitykeluar' + no + '" name="nquantitykeluar' + no + '" value="' + data['detail'][a]['n_quantity'] + '"></td>';
                    cols += '<td><input class="form-control input-sm text-right" readonly id="sisa' + no + '" name="sisa' + no + '" value="' + data['detail'][a]['n_quantity_sisa'] + '"></td>';
                    cols += '<td><input class="form-control input-sm text-right inputitem" id="nquantity' + no + '" name="nquantity' + no + '" value="' + data['detail'][a]['n_quantity_sisa'] + '" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeypress="return hanyaAngka(event);" onkeyup="ceksaldo(' + no + ');"></td>';
                    cols += '<td><input class="form-control input-sm" id="eremark' + no + '" name="eremark' + no + '" value=""></td>';
                    newRow.append(cols);
                    $("#tabledatax").append(newRow);
                }
            },
            error: function() {
                swal('Data kosong :)');
            }
        });
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    function ceksaldo(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Quantity Masuk tidak boleh lebih dari Quantity Sisa!!!');
            $('#nquantity' + i).val($('#sisa' + i).val());
        }
        // if (parseFloat($('#nquantity' + i).val()) == '0' || parseFloat($('#nquantity' + i).val()) == null) {
        //     swal('Quantity Masuk tidak boleh 0 atau Kosong!!!');
        //     $('#nquantity' + i).val($('#sisa' + i).val());
        // }
    }

    function konfirm() {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                        swal('Quantity Tidak Boleh Kosong Atau 0!');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }
    }

    function validateQuantity(elemenSrc, elemenTarget) {
        console.log('validate quantity');
        src = parseFloat($(elemenSrc).val());
        target = parseFloat($(elemenTarget).val());
        if (isNaN(src) || parseFloat(src) < 0) {
            src = 0;
        }

        if (isNaN(target) || parseFloat(target) < 0) {
            target = 0;
        }

        if (src > target) {
            swal('Maaf', `Tidak bisa melebihi quantity [${target}]`, 'warning');
            $(elemenSrc).val(target);
            return false;
        }
    }

    $(document).ready(function() {
        $('#tabledatax tbody input[name$="[n_quantity]"]').each(function() {
            // init function
            $(this).on('keyup', function() {
                // console.log('validate qty');
                let target = $(this).closest('tr').children().find('input[name$="[n_deliver]"]');
                validateQuantity($(this), target);
            });
        })
    })
</script>