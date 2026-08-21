<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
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
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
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
                                <input type="text" name="i_document" id="i_document" value="<?= $data->i_document ?>" readonly="" autocomplete="off" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_bagian_tujuan" id="id_bagian_tujuan" class="form-control select2">
                                <option value="<?= $data->id_bagian_tujuan; ?>" selected>
                                    <?= $data->e_bagian_name_tujuan ?>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id="e_remark" name="e_remark" class="form-control"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                            <?php } ?>

                            <?php if ($data->i_status == '2') { ?>
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm mr-2" hidden="true"><i class="fa fa-plus mr-2"></i>Item</button>
                            <?php } else { ?>
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            <?php } ?>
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
                        <th class="text-center" style="width: 32%;">Kode Kain</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Stok</th>
                        <th class="text-center" style="width: 8%;">Kirim</th>
                        <th class="text-center" style="width: 8%;">Kirim (Roll)</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                        <th class="text-center" style="width: 5%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detail) { ?>
                        <?php $i = 0; ?>
                        <?php foreach ($detail as $row) { ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i + 1 ?></spanx>
                                    <input type="hidden" readonly id="i_satuan_code_konversi<?= $i ?>" name="items[<?= $i ?>][i_satuan_code_konversi]" value="<?= $row->i_satuan_code_konversi ?>">
                                    <input type="hidden" readonly id="e_operator<?= $i ?>" name="items[<?= $i ?>][e_operator]" value="<?= $row->e_operator ?>">
                                    <input type="hidden" readonly id="n_faktor<?= $i ?>" name="items[<?= $i ?>][n_faktor]" value="<?= $row->n_faktor ?>">
                                </td>
                                <td>
                                    <select id="id_material<?= $i ?>" class="form-control select2" name="items[<?= $i ?>][id_material]">
                                        <option value="<?= $row->id_material ?>" selected>
                                            <?= $row->i_material ?>-<?= $row->e_material_name ?>
                                        </option>
                                    </select>
                                </td>
                                <td class="text-center">
                                    <input type="text" value="<?= $row->e_satuan_name; ?>" id="e_satuan_name<?= $i; ?>" class="form-control text-center input-sm inputitem" autocomplete="off" name="items[<?= $i ?>][e_satuan_name]" readonly>
                                    <input type="hidden" value="<?= $row->i_satuan_code; ?>" id="i_satuan_code<?= $i; ?>" name="items[<?= $i ?>][i_satuan_code]">
                                </td>
                                <td class="text-right">
                                    <input type="text" value="<?= $row->n_saldo_akhir; ?>" id="n_stok<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $i ?>][n_stok]" readonly>
                                </td>
                                <td class="text-right">
                                    <input type="text" value="<?= $row->n_quantity; ?>" id="n_quantity<?= $i; ?>"
                                        class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $i ?>][n_quantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this); validasiQuantity(this)">
                                </td>
                                <td class="text-right">
                                    <input type="text" value="<?= $row->n_quantity_roll; ?>" id="n_quantity_roll<?= $i; ?>"
                                        class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $i ?>][n_quantity_roll]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this);">
                                </td>
                                <td>
                                    <input type="text" value="<?= $row->e_remark ?>" id="e_remark<?= $i; ?>" name="items[<?= $i ?>][e_remark]" class="form-control input-sm">
                                </td>
                                <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                        <?php $i++;
                        } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();

        let allMaterial = $('select[id*="id_material"]');
        allMaterial.each(function(e) {
            const t = $(this);
            t.select2({
                placeholder: 'Cari Berdasarkan Nama / Kode',
                allowClear: false,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/data_material'); ?>',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                }
            });
            t.on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const userdata = data?.userdata;

                let valid = true;
                $('#tabledatax select[id^=id_material]').each(function(e) {
                    if ($(this).val() == data.id) {
                        valid = false;
                    }
                })

                if (!valid) {
                    alert('Material sudah ada');
                    return false;
                }

                $(this).closest('tr').find('input[id^="i_satuan_code"]').val(userdata?.i_satuan_code);
                $(this).closest('tr').find('input[id^="e_satuan_name"]').val(userdata?.e_satuan_name);
                $(this).closest('tr').find('input[id^="id_product"]').val(data.id);
            });
            t.on('select2:select', function(e) {
                $(this).closest('tr').find('input[id*="n_quantity"]').focus();
            });
        })

        showCalendar('.date', 1830, 0, <?= date_closing($folder) ?>);

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    $('#i_bagian').on('select2:select', function() {
        $('#id_bagian_tujuan').val('').trigger('change');
        number();
    })

    $('#d_document').change(function(event) {
        number();
    });

    function mergeLabel(array) {
        let indexes = [];
        return Object.values(array.reduce((obj, {
            id: id,
            name: text,
            text: item
        }) => {
            if (indexes.includes(id) == false) {
                (obj[text] ??= {
                    text,
                    children: []
                }).children.push({
                    id,
                    text: item
                });
            }
            indexes.push(id);
            return obj;
        }, {}));
    }

    function number() {
        return;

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

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    var index = $('#tabledatax tr').length;
    $("#addrow").on("click", function() {
        var newRow = $("<tr>");
        var cols = "";

        cols += `<td class="text-center">
                    <spanx id="snum${index}">${index+1}</spanx>
                </td>`;
        cols += `<td>
                    <select type="text" id="id_material${index}" class="form-control" name="items[${index}][id_material]">
                    </select>
                </td>`;
        cols += `<td class="text-center">
                    <input type="text" readonly id="e_satuan_name${index}" class="form-control input-sm text-center" name="items[${index}][e_satuan_name]">
                    <input type="hidden" readonly id="i_satuan_code${index}" class="form-control input-sm" name="items[${index}][i_satuan_code]">
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_stok${index}" name="items[${index}][n_stok]" value="0" readonly>
                </td>`;
        cols += `<td>
                    <input type="text" autocomplete="off" class="form-control input-sm text-right inputitem" id="n_quantity${index}" name="items[${index}][n_quantity]" value="0" onkeypress="return hanyaAngka(event);" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\">
                </td>`;
        cols += `<td>
                    <input type="text" id="e_remark${index}" class="form-control input-sm" name="items[${index}][e_remark]">
                </td>`;
        cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax").append(newRow);

        $('#id_material' + index).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/data_material'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
        $('#id_material' + index).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            let valid = true;
            $('#tabledatax select[id^=id_material]').each(function(e) {
                if ($(this).val() == data.id) {
                    valid = false;
                }
            })

            if (!valid) {
                alert('Material sudah ada');
                return false;
            }

            $(this).closest('tr').find('input[id^="i_satuan_code"]').val(userdata?.i_satuan_code);
            $(this).closest('tr').find('input[id^="e_satuan_name"]').val(userdata?.e_satuan_name);
            $(this).closest('tr').find('input[id^="id_product"]').val(data.id);
        });
        $('#id_material' + index).on('select2:select', function(e) {
            $(this).closest('tr').find('input[id*="n_quantity"]').focus();
        })

        index++;

        reIndexNumber();
    });

    function formatSelection(val) {
        return val.name;
    }

    function getproduct(id) {
        ada = false;
        var a = $('#id_material' + id).val();
        var x = $('#jml').val();
        for (i = 1; i <= x; i++) {
            if ((a == $('#id_material' + i).val()) && (i != x)) {
                swal("kode Barang : " + a + " sudah ada !!!!!");
                ada = true;
                break;
            } else {
                ada = false;
            }
        }

        if (!ada) {
            var id_material = $('#id_material' + id).val();
            return;
        } else {
            $('#idproduct' + id).html('');
            $('#iproduct' + id).html('');
            $('#eproduct' + id).html('');
            $('#idcolorproduct' + id).html('');
            $('#ecolorproduct' + id).html('');
            $('#idproduct' + id).val('');
            $('#iproduct' + id).val('');
            $('#eproduct' + id).val('');
            $('#idcolorproduct' + id).val('');
            $('#ecolorproduct' + id).val('');
        }
    }

    function getstok(id) {
        var idproduct = $('#eproduct' + id).val();
        var ibagian = $('#ibagian').val();
        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'ibagian': ibagian,
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                $('#stok' + id).val(data.saldo_akhir);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        reindexNumber();
    });

    function validasi(id) {
        var jml = document.getElementById("jml").value;
        if (id === undefined) {
            for (i = 1; i <= jml; i++) {
                var nquantity = document.getElementById("nquantity" + i).value;
                var stok = document.getElementById("stok" + i).value;
                if (parseFloat(nquantity) > parseFloat(stok)) {
                    swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                    document.getElementById("nquantity" + i).value = stok;
                    return true;
                    break;
                }
                if (parseFloat(nquantity) == 0 && parseFloat(nquantity) == '') {
                    swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                    document.getElementById("nquantity" + i).value = stok;
                    return true;
                    break;
                }
            }
            return false;
        } else {
            var nquantity = document.getElementById("nquantity" + id).value;
            var stok = document.getElementById("stok" + id).value;
            if (parseFloat(nquantity) > parseFloat(stok)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                document.getElementById("nquantity" + id).value = stok;

            }
            if (parseFloat(nquantity) == 0 && parseFloat(nquantity) == '') {
                swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                document.getElementById("nquantity" + id).value = stok;

            }
        }
    }

    function konfirm() {
        /** validasi input */
        /** rol tidak boleh kosong */
        let isValid = true;
        $('input[name*="[n_quantity_roll]"]').each(function() {
            const val = parseFloat($(this).val()) || 0;
            if (val <= 0 || isNaN(val)) {
                isValid = false;
            }
        })

        if (!isValid) {
            swal('Maaf', 'Ada Quantity Roll Kosong!', 'warning');
            return false;
        }

        /** validasi input */

        var jml = $('#jml').val();
        ada = false;
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode barang tidak boleh kosong!');
                        ada = true;
                    }
                });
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

    function reIndexNumber() {
        let number = 1;
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            $(this).html(number);
            number++;
        });
    }

    function validasiQuantity(e) {
        let isQuantityValid = true;

        let qty = $(e).val();
        let stok = $(e).closest('tr').find('input[id*="n_stok"]').val() ?? 0;
        if (parseFloat(qty) > parseFloat(stok)) {
            isQuantityValid = false;
        }

        if (!isQuantityValid) {
            $(e).val(stok);
            swal('Maaf', 'Quantity melebihi stok!', 'warning');
        }
    }
</script>