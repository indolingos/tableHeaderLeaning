<style>
    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-10 .knobs:after {
        content: 'Over Budget';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Pembuat Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-2">Periode</label>
                        <label class="col-md-4">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="id" id="id" class="form-control" value="<?php if ($head) echo $head->id; ?>" readonly>
                            <input type="hidden" name="ibagian" id="ibagian" class="form-control" value="<?= $bagian->i_bagian; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $bagian->e_bagian_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_supplier" id="id_supplier" class="form-control" value="<?= $head->id_supplier; ?>" readonly>
                            <input type="text" name="e_supplier_name" id="e_supplier_name" class="form-control input-sm" value="<?= $supplier->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <?php $periode = substr($head->periode, 0, 4) . '-' . substr($head->periode, 4, 2); ?>
                            <input type="text" name="periode" id="periode" class="form-control input-sm" value="<?= $periode; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" rows="4" class="form-control"><?= $head->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2">Over Budget</label>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-10">
                                        <input type="checkbox" class="checkbox" name="over_budget" id="over_budget" disabled <?php if ($head->f_over_budget == 't') {
                                                                                                                                    echo "checked";
                                                                                                                                } ?>>
                                        <div class="knobs">
                                            <span>Budget</span>
                                        </div>
                                        <div class="layer"></div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="f_over_budget" id="f_over_budget" value="<?= $head->f_over_budget ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-5 col-sm-10">
                            <?php if ($head->i_status == '1' || $head->i_status == '3' || $head->i_status == '7') { ?>
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm mr-2"><i class="fa fa-save mr-2"></i>Update</button>
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            <?php if ($head->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>
                            <?php } elseif ($head->i_status == '3') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>
                            <?php } elseif ($head->i_status == '2') { ?>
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
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table tableFixHead success-table table-bordered class display nowrap" cellspacing="0" width="100%">
                <thead>
                    <tr class="d-flex">
                        <th class="text-center col-1">No</th>
                        <th class="text-center col-5">Nama Barang</th>
                        <th class="text-center col-1">Harga</th>
                        <th class="text-center col-2">Jumlah FC</th>
                        <th class="text-center col-2">Keterangan</th>
                        <th class="text-center col-1">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    foreach ($datadetail as $key) {
                        $i++;
                    ?>
                        <tr class="d-flex">
                            <td class="text-center col-1">
                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                            </td>
                            <td class="col-5">
                                <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control select2 input-sm" name="idproduct<?= $i; ?>">
                                    <option value="<?= $key['id_product_base'] ?>"><?= $key["i_product_base"] . ' - ' . $key["e_product_basename"] . ' - ' . $key["e_color_name"] . ' ' . $key["e_size_remark"]; ?></option>
                                </select>
                            </td>
                            <td class="text-right col-1"><input type="text" id="price<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="price<?= $i; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="<?= $key["v_harga"]; ?>" onkeyup="angkahungkul(this);" readonly></td>
                            <td class="text-right col-2"><input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key["n_quantity"]; ?>" onkeyup="angkahungkul(this);validasiAngka(this);"></td>
                            <td class="col-2"><input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" value="<?= $key["e_remark"]; ?>" placeholder="Isi keterangan jika ada!" /></td>
                            <td class="text-center col-1"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php }
                    ?>
                    <input style="width:50px" type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.floatThead.min.js"></script>
<script>
    $(document).ready(function() {
        var $table = $('table.tableFixHead');
        $table.floatThead({
            responsiveContainer: function($table) {
                return $table.closest('.table-responsive');
            }
        });

        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama Barang Jadi',
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            id_supplier: $('#id_supplier').val(),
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
            }).change(function(event) {
                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
                            swal("kode barang tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                }
            });
        }
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#submit").click(function(event) {
        ada = false;
        let ntjum = 0;
        $('#tabledatax tbody input[id*="nquantity"]').each(function() {
            let val = parseFloat($(this).val());
            ntjum += val;
        })

        ada = false;
        if ($('#jml').val() == 0 || ntjum == 0) {
            swal('Isi item minimal 1 dan kuantitinya diisi!');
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
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == '0') {
                        swal('Quantity & Harga Tidak Boleh Kosong Atau 0!');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder . '/cform/update/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.sukses == true) {
                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("hidden", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Diupdate :(", "error");
                    }
                });
                return true;
            } else {
                return false;
            }
        }
    })

    /**
     * After Submit
     */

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


    function validasiAngka(nilai) {
        if (!Number.isInteger(Number(nilai.value))) {
            swal("Input harus berupa angka bulat tanpa desimal!");
            nilai.value = Math.floor(nilai.value);
            return false;
        }
        return true;
    }

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $("<tr class='d-flex'>");
        var cols = "";
        cols += `<td class="text-center col-1"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td class="col-5"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" ></select></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="price${i}" class="form-control text-right input-sm" autocomplete="off" name="price${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" readonly></td>`;
        cols += `<td class="text-right col-2" ><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);validasiAngka(this);" onkeydown="angkahungkul(this);validasiAngka(this);"></td>`;
        cols += `<td class="col-2"><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/></td>`;
        cols += `<td class="text-center col-1"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang Jadi',
            /* allowClear: true,
            width: "100%", */
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_supplier: $('#id_supplier').val(),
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
        }).change(function(event) {
            /**
             * Cek Barang Sudah Ada
             * Get Harga Barang
             */
            var z = $(this).data('nourut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $(this).val('');
                $(this).html('');
            } else {
                let periode = $('#periode').val();
                periode = periode.split('-');
                let tahun = periode[0];
                let bulan = periode[1];

                $.ajax({
                    type: "POST",
                    data: {
                        id: $(this).val(),
                        tahun: tahun,
                        bulan: bulan,
                        id_supplier: $('#id_supplier').val(),
                    },
                    url: '<?= base_url($folder . '/cform/get_product_detail/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $('#category_penjualan' + z).val(data[0]['e_class_name']);
                        $('#price' + z).val(data[0]['v_unitprice']);
                        $('#rata' + z).val(data[0]['n_rata2']);
                        $('#nquantity' + z).focus();
                    },
                    error: function() {
                        swal("Maaf", "Gagal mengambil data :(", "error");
                    }
                });
            }
        });
    });

    /**
     * Hapus Detail Item
     */

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        $('#jml').val(i);
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });
</script>