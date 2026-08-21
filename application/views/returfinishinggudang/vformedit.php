<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    function samadenganqtyx(qtyset, xi) {
        // iih++;
        // alert(qtywip+ '-'+i);
        $('.qtyset' + xi).val(qtyset);
    }

    function samadenganmarkx(erset, xi) {
        // i++;
        $('.erset' + xi).val(erset);
    }
</script>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Tujuan</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->i_bagian; ?>">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="ireturold" id="ireturold" value="<?= $data->i_retur; ?>">
                                <input type="text" name="iretur" id="idocument" readonly="" autocomplete="off" maxlength="50" class="form-control input-sm" value="<?= $data->i_retur; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dretur" name="dretur" class="form-control input-sm date" required="" readonly value="<?= $data->d_retur; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2">
                                <?php if ($tujuan) {
                                    foreach ($tujuan as $row) : ?>
                                        <option data-kodebrg="<?= $row->i_kode_group_barang ?>" value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_tujuan) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Jenis Barang Keluar</label>
                        <label class="col-md-9">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="ijenis" id="ijenis" class="form-control select2">
                                <?php if ($jenisbarang) {
                                    foreach ($jenisbarang as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_jenis_barang_keluar) ? 'selected' : '' ?>>
                                            <?= $row->e_jenis_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <textarea id="eremarkh" name="eremarkh" class="form-control input-sm"><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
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
<?php $i = 0;
if ($datadetail) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Material</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 20%;">Kode</th>
                            <th class="text-center" style="width: 35%;">Nama Material</th>
                            <th class="text-center" style="width: 10%;">Qty Retur</th>
                            <th class="text-center" style="width: 3%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $z = 0;
                        $group = "";
                        foreach ($datadetail as $key) {
                            $z++;
                        ?>
                            <tr class="table-success" id="tr<?= $z; ?>">
                                <td class="text-center"><i class="fa fa-circle fa-lg text-success"></i></td>
                                <td colspan="2">
                                    <select data-nourut="<?= $z; ?>" id="idmaterial<?= $z; ?>" class="form-control input-sm" name="idmaterial<?= $z; ?>" onchange="getstock(this, <?= $z; ?>)">
                                        <option value="<?= $key->id_material; ?>"><?= $key->i_material . ' - ' . $key->e_material_name; ?></option>
                                    </select>
                                </td>
                                <td><input class="form-control input-sm text-right " autocomplete="off" type="number" name="nquantity<?= $z ?>" id="nquantity<?= $z ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity_retur ?>" onkeyup="angkahungkul(this);validasi(<?= $z ?>)"><input class="form-control" type="hidden" name="nstok<?= $z ?>" id="nstok<?= $z ?>" value="<?= $key->n_saldo_akhir ?>"></td>
                                <td class="text-center">
                                    <button type="button" title="Delete" onclick="hapusdetail(<?= $z; ?>);" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $z; ?>">
<?php } ?>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        popover();
        for (var i = 1; i <= $('#jml').val(); i++) {
            console.log($('#jml').val(), i);

            function samadenganqtyx(qtyset, xi) {
                // iih++;
                // alert(qtywip+ '-'+i);
                $('.qtyset' + xi).val(qtyset);
            }

            function samadenganmarkx(erset, xi) {
                // i++;
                $('.erset' + xi).val(erset);
            }

            $('#idmaterial' + i).select2({
                placeholder: 'Cari Kode / Nama Material',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/material/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            itujuan: $('#itujuan').find(':selected').data('kodebrg'),
                            ddocument: $('#ddocument').val(),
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
            }).change(function() {
                /**
                 * Cek Material Sudah Ada
                 * Get Harga Material
                 */
                var z = $(this).data('nourut');
                $(`#nquantity${z}`).val(0);
                var idmaterial = $("#idmaterial" + z).val();
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if (idmaterial != null) {
                        if (((idmaterial) == $('#idmaterial' + x).val()) && (z != x)) {
                            swal("kode material tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $("#idmaterial" + z).val('');
                    $("#idmaterial" + z).html('');
                }
            });
        }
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
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */


    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });


    /**
     * Tambah Item
     */

    $("#addrow").on("click", function() {
        var i = $('#jml').val();
        //alert("tes");
        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $('<tr class="table-success" id="tr' + i + '">');
        var cols = "";
        // cols += `<td class="text-center">${i}</td>`;
        cols += `<td class="text-center"><i class="fa fa-circle fa-lg text-success"></i></td>`;
        cols += `<td colspan="2"><select data-nourut="${i}" id="idmaterial${i}" class="form-control input-sm" name="idmaterial${i}" onchange="getstock(this, ${i})" ></select></td>`;
        cols += `<td><input class="form-control input-sm text-right " autocomplete="off" type="number" name="nquantity${i}" id="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);validasi(${i});"><input class="form-control" type="hidden" name="nstok${i}" id="nstok${i}" value="0"></td>`;
        cols += `<td class="text-center"><button type="button" title="Delete" onclick="hapusdetail(${i});" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        cols += `</tr>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);
        $('#idmaterial' + i).select2({
            placeholder: 'Cari Kode / Nama Material',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/material/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        itujuan: $('#itujuan').find(':selected').data('kodebrg'),
                        ddocument: $('#ddocument').val(),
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
        }).change(function() {
            /**
             * Cek Material Sudah Ada
             * Get Harga Material
             */
            var z = $(this).data('nourut');
            $(`#nquantity${z}`).val(0);
            var idmaterial = $("#idmaterial" + z).val();
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if (idmaterial != null) {
                    if (((idmaterial) == $('#idmaterial' + x).val()) && (z != x)) {
                        swal("kode material tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $("#idmaterial" + z).val('');
                $("#idmaterial" + z).html('');
            }
        });
    });

    function validasi(i) {
        let qtyretur = parseFloat($(`#nquantity${i}`).val());
        let qtystok = parseFloat($(`#nstok${i}`).val());

        if (qtyretur > qtystok) {
            swal(`Quantity retur tidak boleh lebih dari stok : ${qtystok}`);
            $(`#nquantity${i}`).val(qtystok);
        }
    }

    function getstock(those, index) {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dretur').val(),
                'ibagian': $('#ibagian').val(),
                'imaterial': those.value
            },
            url: '<?= base_url($folder . '/cform/getstock'); ?>',
            dataType: "json",
            success: function(data) {
                console.log(data);
                $(`#nstok${index}`).val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /**
     * Hapus Detail Item
     */

    function hapusdetail(x) {
        $("#tabledatax tbody").each(function() {
            $("tr.del" + x).remove();
        });
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
    });

    //new script
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#isj').val($('#isjold').val());
        } else {
            $.ajax({
                type: "post",
                data: {
                    'tgl': $('#ddocument').val(),
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#idocument').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    function konfirm() {
        var jml = $('#jml').val();
        ada = false;
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode Material tidak boleh kosong!');
                        ada = true;
                    }
                });
                $(this).find("td nquantityset").each(function() {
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
</script>