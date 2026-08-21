<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-3">No Dokumen</label>
                        <label class="col-md-2">Debet</label>
                        <label class="col-md-2">Kredit</label>
                        <div class="col-sm-3">
                            <select name="id_bagian" id="id_bagian" class="form-control select2" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : ''; ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= formatdmY($data->d_document); ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" required readonly autocomplete="off" maxlength="17" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                <input type="hidden" name="id" required readonly autocomplete="off" class="form-control input-sm" value="<?= $data->id; ?>">
                                <input type="hidden" id="id" required readonly autocomplete="off" class="form-control input-sm" value="<?= encrypt_url($data->id); ?>">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="text" readonly id="v_debet" placeholder="Debet" class="form-control input-sm text-right" value="0" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="text" readonly id="v_kredit" placeholder="kredit" class="form-control input-sm text-right" value="0" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                            <?php } ?>
                            <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Transaksi</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;">
                        -
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledetail" class="table color-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center table-info" width="5%" valign="center">No</th>
                                        <th class="text-center table-info" width="20%" valign="center">CoA</th>
                                        <th class="text-center table-success" width="20%" valign="center">Debet</th>
                                        <th class="text-center table-danger" width="20%" valign="center">Kredit</th>
                                        <th class="text-center table-info" width="40%" valign="center">Keterangan</th>
                                        <th class="text-center table-info" width="3%">#</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    if ($detail) {
                                        foreach ($detail as $key) {
                                            $i++; ?>
                                            <tr class="item">
                                                <td class="text-center" valign="center">
                                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                </td>
                                                <td>
                                                    <select data-nourut="<?= $i; ?>" required class="form-control" name="i_coa[]" id="i_coa<?= $i; ?>">
                                                        <option value="<?= $key->id_coa; ?>"><?= $key->coa; ?></option>
                                                    </select>
                                                </td>
                                                <td><input type="text" autocomplete="off" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); hetang(); reformat(this);" class="form-control text-right input-sm v_debet" value="<?= $key->v_debet; ?>" id="v_debet_item<?= $i; ?>" name="v_debet_item[]"></td>
                                                <td><input type="text" autocomplete="off" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); hetang(); reformat(this);" class="form-control text-right input-sm v_kredit" value="<?= $key->v_credit; ?>" id="v_kredit_item<?= $i; ?>" name="v_kredit_item[]"></td>
                                                <td><input type="text" autocomplete="off" maxlength="500" class="form-control input-sm" value="<?= $key->e_remark; ?>" placeholder="Keterangan.." id="e_remark_item<?= $i; ?>" name="e_remark_item[]"></td>
                                                <td class="text-center"><a href='#' data-bs-popup="tooltip" data-bs-placement="top" title="Delete Row" onclick='return false;' class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></a></td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                                <input type="hidden" id="jml" name="jml" value="<?= $i; ?>">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
<script>
    const _Select_Item = function(i) {
        $("#i_coa" + i).select2({
            placeholder: 'Pilih Data',
            dropdownAutoWidth: true,
            width: '100%',
            allowClear: true,
            ajax: {
                url: base_url + '<?= $folder; ?>/cform/get_coa',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    let jml = parseInt($('#jml').val());
                    let i_coa = [];
                    for (let j = 1; j <= jml; j++) {
                        let id_coa = $('#i_coa' + j).val();
                        if (id_coa) {
                            i_coa.push(id_coa);
                        }
                    }
                    var query = {
                        q: params.term,
                        i_coa: i_coa
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).change(function(event) {
            var z = $(this).data("nourut");
            setTimeout(() => {
                $('#v_debet_item' + z).focus();
            }, 100);
        });
    }

    $(document).ready(function() {
        $('.select2').select2();
        Calendar('.date', null, 0, <?= date_closing($folder) ?>);

        /* $('#id_bagian, #d_document').change(function(event) {
            number();
        }); */

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "', 'all"; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "', 'all"; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "', 'all"; ?>');
        });

        /**
         * Tambah Item
         */
        var i = $("#jml").val();
        $("#addrow").on("click", function() {
            i++;
            var no = $("#tabledetail tbody tr").length + 1;
            $("#jml").val(i);
            var newRow = $("<tr class='item'>");
            var cols = "";
            cols += `<td class="text-center" valign="center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td><select data-nourut="${i}" required class="form-control" name="i_coa[]" id="i_coa${i}"><option value=""></option></select></td>`;
            cols += `<td><input type="text" autocomplete="off" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); hetang(); reformat(this);" class="form-control text-right input-sm v_debet" value="0" id="v_debet_item${i}" name="v_debet_item[]"></td>`;
            cols += `<td><input type="text" autocomplete="off" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); hetang(); reformat(this);" class="form-control text-right input-sm v_kredit" value="0" id="v_kredit_item${i}" name="v_kredit_item[]"></td>`;
            cols += `<td><input type="text" autocomplete="off" maxlength="500" class="form-control input-sm" value="" placeholder="Keterangan.." id="e_remark_item${i}" name="e_remark_item[]"></td>`;
            cols += `<td class="text-center"><a href='#' data-bs-popup="tooltip" data-bs-placement="top" title="Delete Row" onclick='return false;' class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></a></td>`;
            newRow.append(cols);
            $("#tabledetail tbody").append(newRow);
            _Reset_Number();
            _Select_Item(i);
        });

        /*----------  Hapus Baris Data Saudara  ----------*/

        $("#tabledetail").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            _Reset_Number();
            hetang();
        });

        const BtnSubmit = document.getElementById('submit');
        if (BtnSubmit) {
            BtnSubmit.addEventListener("click", function(event) {
                let tabel = $("#tabledetail tbody tr").length;
                let ada = false;
                if (tabel < 1) {
                    event.preventDefault();
                    swal('Maaf', 'Isi data minimal 1!', 'info');
                    return;
                }

                $("#tabledetail tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            swal('Maaf', 'CoA tidak boleh kosong!', 'info');
                            ada = true;
                        }
                    });
                });

                if (ada) {
                    event.preventDefault();
                    return;
                }

                let isValid = true;

                // validasi jika debet dan kredit diisi 2 2 nya
                $('.item').each(function() {
                    let debet = $(this).find('.v_debet').val().trim();
                    let kredit = $(this).find('.v_kredit').val().trim();
                    debet = (debet == 0) ? '' : debet;
                    kredit = (kredit == 0) ? '' : kredit;

                    // Cek jika kedua inputan diisi atau kedua-duanya kosong
                    if ((debet && kredit) || (!debet && !kredit)) {
                        isValid = false;
                        $(this).find('.v_debet, .v_kredit').addClass('error');
                        swal('Maaf', "Silakan isi hanya salah satu antara Debet atau Kredit!", "info");
                        return false; // Berhenti loop saat ditemukan kesalahan
                    } else {
                        $(this).find('.v_debet, .v_kredit').removeClass('error');
                    }
                });

                if (!isValid) {
                    event.preventDefault();
                    return;
                }

                let v_tot_debet = parseFloat(formatulang($('#v_debet').val()));
                let v_tot_kredit = parseFloat(formatulang($('#v_kredit').val()));
                if (v_tot_debet != v_tot_kredit) {
                    swal('Maaf', "Total Debet dengan Kredit harus sama!", "info");
                    event.preventDefault();
                    return;
                }
            });
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        for (let i = 1; i <= $('#jml').val(); i++) {
            _Select_Item(i);
        }

        hetang();
    });

    function clear_tabel() {
        $('#tabledetail tbody').empty();
        $('#jml').val("0");
    }

    function hetang() {
        let v_debet = 0;
        $("#tabledetail tbody tr td .v_debet").each(function() {
            v_debet += parseFloat(formatulang($(this).val()));
        });
        $('#v_debet').val(formatcemua(v_debet));
        let v_kredit = 0;
        $("#tabledetail tbody tr td .v_kredit").each(function() {
            v_kredit += parseFloat(formatulang($(this).val()));
        });
        $('#v_kredit').val(formatcemua(v_kredit));
    }

    //new script
    function number() {
        $.ajax({
            type: "post",
            data: {
                'd_document': $('#d_document').val(),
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

    const _Reset_Number = function() {
        var obj = $("#tabledetail tr:visible").find("spanx");
        $.each(obj, function(key, value) {
            id = value.id;
            $("#" + id).html(key + 1);
        });
    }
</script>