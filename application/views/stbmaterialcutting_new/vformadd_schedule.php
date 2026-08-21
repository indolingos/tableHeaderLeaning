<style type="text/css">
    .font {
        font-size: 12px;
    }

    #table td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Bagian Penerima</label>
                            <div class="col-sm-3">
                                <select name="i_bagian" id="i_bagian" required="" onchange="Set_Stock();" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>"><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="30" class="form-control input-sm" value="">
                                </div>
                                <input type="hidden" id="id" nama="id" value="">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= date('d-m-Y'); ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="i_bagian_receive" required="" id="i_bagian_receive" class="form-control select2" readonly>
                                    <?php if ($ibagian) { ?>
                                        <option value="<?= trim($ibagian->id); ?>"><?= $ibagian->e_bagian_name; ?></option>
                                        <input type="hidden" name="id_company_receive" value="<?= $ibagian->id_company ?>" />
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-lg fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-2">
                    <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th>WIP</th>
                            <th>Nama WIP</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Material</th>
                            <th>Nama Material</th>
                            <th>Satuan</th>
                            <th class="text-right" width="8%;">Sisa FC</span></th>
                            <th class="text-right" width="8%;">Stock</span></th>
                            <th class="text-right" width="8%;">Kebutuhan</th>
                            <th class="text-right" width="8%;">Hasil Gelaran</th>
                            <th class="text-right" width="8%;">P. Gelar</th>
                            <th class="text-right" width="8%;">V Set</th>
                            <th class="text-right" width="15%;">QTY Kirim</th>
                            <th class="text-right" width="15%;">Gelaran</th>
                            <th class="text-right" width="8%;">Qty Product</th>
                            <th width="15%;">Keterangan</th>
                            <!-- <th class="text-center" width="3%;">Act</th> -->
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php $i = 0;
                        if ($datadetail) {
                            foreach ($datadetail as $key) {
                                $i++; ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><b><?= $i; ?></b></spanx>
                                    </td>
                                    <td>
                                        <input type="hidden" value="<?= $key->id_product_wip; ?>" name="id_product_wip<?= $i; ?>">
                                        <?= $key->i_product_wip; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_product_wipname; ?>
                                    </td>
                                    <td><?= $key->e_color_name; ?></td>
                                    <td><?= $key->e_size_remark ?></td>
                                    <td>
                                        <input type="hidden" value="<?= $key->id_material; ?>" id="id_material<?= $i; ?>" name="id_material<?= $i; ?>">
                                        <input type="hidden" value="<?= $key->i_material; ?>" id="i_material<?= $i; ?>" name="i_material<?= $i; ?>">
                                        <?= $key->i_material; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_material_name; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_satuan_name; ?>
                                    </td>
                                    <td class="text-right">
                                        <?= number_format($key->n_sisa_fc); ?>
                                        <input value="<?= number_format($key->n_sisa_fc); ?>" type="hidden" id="n_quantity_fc<?= $i; ?>" name="n_quantity_fc<?= $i; ?>" readonly>
                                    </td>
                                    <td class="text-right">
                                        <span class="stock_<?= $i; ?>"><?= 0; ?></span>
                                    </td>
                                    <td class="text-right">
                                        <?= $key->qty; ?>
                                        <input value="<?= $key->v_gelar; ?>" type="hidden" id="v_gelar<?= $i; ?>" name="v_gelar<?= $i; ?>" readonly>
                                        <input value="<?= $key->qty; ?>" type="hidden" id="n_quantity_kebutuhan<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_kebutuhan<?= $i; ?>" readonly>
                                        <input value="<?= $key->qty; ?>" type="hidden" id="n_quantity_sisa<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_sisa<?= $i; ?>" readonly>
                                    </td>
                                    <td class="text-right">
                                        <?= $key->hasil_gelar / 1; ?>
                                        <input value="<?= $key->hasil_gelar / 1; ?>" type="hidden" id="n_quantity_hasil_gelar<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_hasil_gelar<?= $i; ?>" readonly>
                                    </td>
                                    <td class="text-right">
                                        <?= $key->v_gelar; ?>
                                    </td>
                                    <td class="text-right">
                                        <span id="v_set<?= $i; ?>"><?= $key->v_set; ?></span>
                                    </td>
                                    <td class="table-danger">
                                        <input min="0" value="<?= $key->qty; ?>" type="number" id="n_quantity<?= $i; ?>" class="form-control text-right input-sm inputqty w125 <?= $key->id_material; ?>" autocomplete="off" name="n_quantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hitung_gelar(<?= $i; ?>);" onchange="hitung_gelar(<?= $i; ?>);">
                                        <input value="0" type="hidden" id="n_stock<?= $i; ?>" name="n_stock<?= $i; ?>">
                                    </td>
                                    <td class="table-danger">
                                        <input min="0" value="<?= $key->hasil_gelar / 1; ?>" type="number" id="n_gelaran<?= $i; ?>" class="form-control text-right input-sm w125" autocomplete="off" name="n_gelaran<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hitung_kirim(<?= $i; ?>);" onchange="hitung_kirim(<?= $i; ?>);">
                                    </td>
                                    <td class="text-right">
                                        <span id="qty_product<?= $i; ?>">0</span>
                                    </td>
                                    <td>
                                        <input value="" type="text" class="form-control input-sm w150" name="e_remark_item<?= $i; ?>" id="e_remark_item<?= $i; ?>" placeholder="Isi keterangan jika ada!" />
                                        <input value="<?= $key->id; ?>" type="hidden" name="id_forecast<?= $i; ?>" id="id_forecast<?= $i; ?>" />
                                    </td>
                                    <!-- <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td> -->
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </table>
            </div>
        </div>
    </div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    $(document).ready(function() {
        fixedtable($('#tabel'));

        setTimeout(() => {
            Set_Stock();
        }, 500);
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });
        number();
        $('.select2').select2({
            width: "100%",
        });
        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  UPDATE NO DOKUMEN SAAT TANGGAL DOKUMEN DAN BAGIAN PEMBUAT DIRUBAH  ----------*/
        $('#d_document, #i_bagian').change(function(event) {
            number();
        });

        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
        $("#submit").click(function(event) {
            var ada = false;
            for (let i = 1; i <= $('#jml').val(); i++) {
                var qty = parseFloat($('#n_quantity' + i).val());
                var stock = parseFloat($('#n_stock' + i).val());
                var i_material = $('#i_material' + i).val();
                var id_material = $('#id_material' + i).val();
                var total = total_input(id_material);
                if (total > stock) {
                    swal("Maaf :(", "Jumlah " + i_material + " = " + total + ", tidak boleh lebih dari stock = " + stock + "", "error");
                    $('#n_quantity' + i).val(0);
                    ada = true;
                }
            }
            if (!ada) {

                var valid = $("#cekinputan").valid();
                if (valid) {
                    swal({
                        title: "Simpan Data Ini?",
                        text: "Jika ada Qty yang 0 data tersebut tidak akan tersimpan",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Simpan!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    $('#id').val(data.id);
                                    swal("Sukses!", "No Dokumen : " + data.kode +
                                        ", Berhasil Disimpan :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#send").attr("disabled", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                                } else {
                                    swal("Maaf :(", "No Dokumen : " + data.kode +
                                        ", Gagal Disimpan :(", "error");
                                }
                            },
                            error: function() {
                                swal("Maaf", "Data Gagal Disimpan :(", "error");
                            }
                        });
                    });
                }
            }
            return false;
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
            console.log(i);
            hitung_kirim(i);
            hitung_gelar(i);
        }
    });

    function hitung_kirim(i) {
        let v_gelar = $(`#v_gelar${i}`).val();
        let n_gelar = $(`#n_gelaran${i}`).val();
        let n_qty = n_gelar * v_gelar;
        $(`#n_quantity${i}`).val(n_qty.toFixed(3));

        // Hitung qty_product
        let v_set = parseFloat($(`#v_set${i}`).text()); // Ambil nilai v_set dari span
        let qty_product = n_gelar * v_set;
        $(`#qty_product${i}`).text(qty_product.toFixed(2)); 
    }

    function hitung_gelar(i) {
        let v_gelar = $(`#v_gelar${i}`).val();
        let n_quantity = $(`#n_quantity${i}`).val();
        let n_qty = n_quantity / v_gelar;
        $(`#n_gelaran${i}`).val(n_qty);

        // Hitung qty_product
        let v_set = parseFloat($(`#v_set${i}`).text()); // Ambil nilai v_set dari span
        let qty_product = n_qty * v_set;
        $(`#qty_product${i}`).text(qty_product.toFixed(2));
    }

    function Set_Stock() {
        var i_bagian = $('#i_bagian').val();
        var d_from = $('#d_document').val();
        var jml = $('#jml').val();
        for (let i = 1; i <= jml; i++) {
            let id_material = $('#id_material' + i).val();
            $.ajax({
                type: "post",
                data: {
                    'id_material': id_material,
                    'dfrom': d_from,
                    'dto': d_from,
                    'i_bagian': i_bagian,
                },
                url: '<?= base_url($folder . '/cform/get_stock'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data) {
                        $('#n_stock' + i).val(data['detail'][0]['n_stock']);
                        $('.stock_' + i).text(data['detail'][0]['n_stock']);
                    } else {
                        $('#n_stock' + i).val(0);
                        $('.stock_' + i).text(0);
                    }
                    // hetang(i);
                },
                error: function(err) {
                    console.log(err);
                }
            });
        }
    }


    /*----------  NOMOR DOKUMEN  ----------*/

    function number() {
        var i_bagian = $('#i_bagian').val();
        var id_company_receive = $('#id_company_receive').val();
        var i_bagian_receive = $('#i_bagian_receive').val();
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'i_bagian': i_bagian,
                'i_bagian_receive': i_bagian_receive
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_stb_sj').val(data);
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function hetang(i) {
        var qty = parseFloat($('#n_quantity' + i).val());
        var qty_sisa = parseFloat($('#n_quantity_sisa' + i).val());
        var stock = parseFloat($('#n_stock' + i).val());
        var i_material = $('#i_material' + i).val();
        var id_material = $('#id_material' + i).val();
        var total = total_input(id_material);
        if (total > stock) {
            swal("Maaf :(", "Jumlah " + i_material + " = " + total + ", tidak boleh lebih dari stock = " + stock + "", "error");
            $('#n_quantity' + i).val(0);
        }
    }

    function total_input(id_material) {
        var sum = 0;
        $('.' + id_material).each(function() {
            sum += parseFloat(this.value);
        });
        return sum;
    }
</script>