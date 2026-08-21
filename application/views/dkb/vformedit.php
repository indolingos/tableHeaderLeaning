<style>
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
                <i class="fa fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <?php if ($data) {
                    ?>
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Area</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>" <?= ($row->i_bagian == $data->i_bagian) ? 'selected' : ''; ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <input type="hidden" name="id" id="id" value="<?= $data->id ?>">
                                <div class="input-group">
                                    <input type="text" name="i_sl" id="i_sl" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="FP-2010-000001" class="form-control input-sm" value="<?= $data->i_sl ?>" aria-label="Text input with dropdown button">
                                </div>
                                <span class="notekode" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_sl" id="d_sl" class="form-control input-sm" value="<?php echo date("d-m-Y"); ?>" readonly="" onchange="number();">
                                <input type="hidden" name="d_btb" id="d_btb" value="<?= date('d-m-Y', strtotime($data->d_sl)); ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="iarea" id="iarea" class="form-control select2" readonly onchange="clear_table()" required="">
                                    <option value="<?= $data->id_area; ?>" selected>
                                        <?= $data->e_area . ' (' . $data->i_area . ')'; ?>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2">Kirim Via</label>
                            <label class="col-md-2">Kirim Ke</label>
                            <label class="col-md-2">Jumlah Bal</label>
                            <label class="col-md-3">Nama Supir</label>
                            <label class="col-md-3">No Polisi</label>
                            <div class="col-sm-2">
                                <select name="i_sl_via" id="i_sl_via" class="form-control select2" onchange="hideTableEkspedisi(this)" required="">
                                    <?php if ($datakirimvia) {
                                        foreach ($datakirimvia as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_sl_via == $row->id) ? 'selected' : '' ?>>
                                                <?= $row->e_sl_via_name . ' (' . $row->i_sl_via . ')'; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <select name="i_sl_kirim" id="i_sl_kirim" class="form-control select2" required="">
                                    <?php if ($datakirimke) {
                                        foreach ($datakirimke as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_sl_kirim == $row->id) ? 'selected' : '' ?>>
                                                <?= $row->e_sl_kirim_name . ' (' . $row->i_sl_kirim . ')'; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <input type="number" name="n_bal" id="n_bal" class="form-control input-sm" value="<?= $data->n_bal ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="e_sopir_name" id="e_sopir_name" class="form-control input-sm" value="<?= $data->e_sopir_name ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="i_kendaraan" id="i_kendaraan" class="form-control input-sm" value="<?= $data->i_kendaraan ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <?php if ($data->i_status == '1') { ?>
                                <div class="col-sm-12">
                                    <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                                    <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm" <?= ($data->id_sl_via == '1' ? '' : 'hidden') ?>><i class="fa fa-plus mr-2"></i>Item</button>
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                </div>
                            <?php } else { ?>
                                <div class="col-sm-12">
                                    <!-- <button type="submit" id="submit" disabled class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save" ></i>&nbsp;&nbsp;Simpan</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            <button type="button" id="send" disabled class="btn btn-primary btn-rounded btn-sm" onclick="return getenabledsend();"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button> -->
                                    <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                        <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                        <button hidden="true" type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o ml-2"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <?php } ?>
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
                                        <button type="button" id="sends" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Sends</button>&nbsp;
                                        <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                    <?php } elseif ($data->i_status == '2') { ?>
                                        <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                    <?php } ?>
                                </div>
                            <?php } ?>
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
        <h3 class="box-title m-b-0">Detail SJ</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th style="width: 15%">No SJ</th>
                        <th style="width: 15%">Tgl SJ</th>
                        <th style="width: 40%">Customer</th>
                        <th style="width: 10%" class="text-right">Jumlah</th>
                        <th style="width: 20%">Keterangan</th>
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
                                <td class="text-center">
                                    <?php echo $i; ?>
                                </td>
                                <td class="">
                                    <input class="form-control input-sm" type="hidden" id="idsj<?= $i; ?>" name="idsj<?= $i; ?>" value="<?= $row->id_sj; ?>" readonly>
                                    <input class="form-control input-sm" type="text" id="isj<?= $i; ?>" name="isj<?= $i; ?>" value="<?= $row->i_sj; ?>" readonly>
                                </td>
                                <td class="">
                                    <input type="text" class="form-control input-sm" id="dsj<?= $i; ?>" name="dsj<?= $i; ?>" value="<?= $row->d_sj; ?>" readonly>
                                </td>
                                <td class="">
                                    <input class="form-control input-sm" type="text" id="e_customer_name<?= $i; ?>" name="e_customer_name<?= $i; ?>" value="<?= $row->e_customer_name; ?>" readonly>
                                </td>
                                <td class="">
                                    <input class="form-control input-sm text-right" type="text" id="v_jumlah<?= $i; ?>" name="v_jumlah<?= $i; ?>" value="<?= number_format($row->v_jumlah); ?>" readonly>
                                </td>
                                <td class="">
                                    <input class="form-control input-sm" type="text" id="e_remark<?= $i; ?>" name="e_remark<?= $i; ?>" value="<?= $row->e_remark ?>">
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
                        <th colspan="3"></th>
                        <th class="text-right">Total</th>
                        <th class="text-right">
                            <input style="width:300px" class="form-control input-sm text-right" type="text" id="v_grandtotal" name="v_grandtotal" value="<?= number_format($data->v_sl); ?>" readonly>
                        </th>
                    </tr>
                </tfoot>
                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
            </table>
        </div>
    </div>
</div>
<div class="white-box" id="detail_ekspedisi" <?= ($detail_ekspedisi) ? '' : 'hidden'; ?>>
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Ekspedisi</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax_ekspedisi" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th style="width: 45%">Nama Ekspedisi</th>
                        <th style="width: 45%">Keterangan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ii = 0;
                    if ($detail_ekspedisi) {
                        foreach ($detail_ekspedisi as $row) {
                            $ii++;
                    ?>
                            <tr>
                                <td class="text-center no">
                                    <spanx id="snum<?= $ii ?>"><?php echo $ii; ?></spanx>
                                </td>
                                <td>
                                    <select data-nourut="<?= $ii; ?>" id="idekspedisi<?= $ii; ?>" class="form-control input-sm" name="idekspedisi<?= $ii; ?>" onchange="getproduct(<?= $ii; ?>);">
                                        <option value="<?= $row->id_sl_ekspedisi ?>"><?= $row->e_ekspedisi_name ?></option>
                                    </select>
                                </td>
                                <td class="">
                                    <input class="form-control input-sm" type="text" id="e_remark_ekspedisi<?= $ii; ?>" name="e_remark_ekspedisi<?= $ii; ?>" value="<?= $row->e_remark ?>">
                                </td>
                                <td class="text-center"><button data-delete="<?= $ii; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
                <input type="hidden" name="jmlx" id="jmlx" value="<?= $ii ?>">
            </table>
        </div>
    </div>
</div>
</from>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {

        $(".select2").select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        // $('#d_sl').datepicker({
        //     autoclose: true,
        //     todayHighlight: true,
        //     format: "dd-mm-yyyy",
        //     todayBtn: "linked",
        //     daysOfWeekDisabled: [0],
        // });
        let jmlx = $('#jmlx').val();
        for (let i = 1; i <= jmlx; i++) {
            $('#idekspedisi' + i).select2({
                placeholder: 'Cari Kode / Nama Ekspedisi',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/ekspedisi/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            iarea: $('#iarea').val(),
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
        }
        // hitung();
        // fixedtable($('.table'));

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    var i = $('#jmlx').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jmlx").val(parseInt(i) + 1);
        var no = $('#tabledatax_ekspedisi tbody tr .no').length;
        var newRow = $("<tr class='tr" + i + "'>");
        var closeRow = $("</tr>");
        var cols = "";
        cols += `<td class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>`;
        cols += `<td><select data-nourut="${i}" id="idekspedisi${i}" class="form-control input-sm" name="idekspedisi${i}" onchange="getproduct(${i});"></select></td>`;
        cols += `<td><input data-nourut="${i}" id="e_remark${i}" class="form-control input-sm" name="e_remark${i}"></td>`;
        cols += `<td class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        cols += `</tr>`;
        newRow.append(cols);
        $("#tabledatax_ekspedisi").append(newRow);
        $("#tabledatax_ekspedisi").append(closeRow);
        // $("#tabledatay").append(newRiw);
        $('#idekspedisi' + i).select2({
            placeholder: 'Cari Kode / Nama Ekspedisi',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/ekspedisi/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        iarea: $('#iarea').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
    });

    /*----------  HAPUS TR  ----------*/
    $("#tabledatax_ekspedisi").on("click", ".ibtnDel", function(event) {
        $('#tabledatax_ekspedisi tbody .tr' + $(this).data('delete') + '').remove()
        // $(this).closest(".tr"+$(this).data('delete')).remove();
        obj = $('#tabledatax_ekspedisi tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    })

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    $('#send, #sends').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("#i_sl").keyup(function() {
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

    function number() {
        $.ajax({
            type: "post",
            data: {
                'd_sl': $('#d_sl').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_sl').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function validasi() {
        let kirim_via = $('#i_sl_via').val();
        let tabledatax_ekspedisi = $('#tabledatax_ekspedisi tbody tr');

        if (kirim_via == '1') {
            if (tabledatax_ekspedisi.length == 0) {
                swal("Isi Ekspedisi Minimal!");
                return false;
            }
        } else {
            return true;
        }
    }

    function clear_table() {
        $("#tabledatax_ekspedisi > tbody").remove();
        $("#jmlx").val(0);
    }

    function hideTableEkspedisi(e) {
        if (e.value == '1') {
            $('#detail_ekspedisi').attr('hidden', false);
            $('#addrow').attr('hidden', false);
        } else {
            $('#detail_ekspedisi').attr('hidden', true);
            $('#addrow').attr('hidden', true);
        }
    }
</script>