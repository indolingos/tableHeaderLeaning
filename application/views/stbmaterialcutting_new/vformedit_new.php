<style type="text/css">
    .font {
        font-size: 12px;
    }

    table-detail td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }

    .modal-xl {
        max-width: 90vw !important;
    }

    #tableBarcode_stbmaterialcutting_new_edit tfoot td {
        border: none !important;
        font-weight: bold;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-pencil mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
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
                                <select name="i_bagian" id="i_bagian" required="" class="form-control select2">
                                    <option value="<?= trim($data->i_bagian); ?>"><?= $data->e_bagian_name; ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_document; ?>">
                                    <input type="hidden" id="id_document" name="id_document" value="<?= $data->id; ?>">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= $data->date_document; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="i_bagian_receive" required="" id="i_bagian_receive" class="form-control select2">
                                    <?php if ($bagian_receive) {
                                        foreach ($bagian_receive->result() as $key) { ?>
                                            <?php if ($key->id != $data->id_bagian_tujuan) { continue; } ?>
                                            <option value="<?= trim($key->id); ?>" <?= ($key->id == $data->id_bagian_tujuan) ? 'selected' : ''; ?>><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-2">
                                    <button type="button" id="btn-show-modal" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="row">
            <div class="col-sm-2">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table-detail" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
                        <th class="text-right" width="8%;">QTY Product</th>
                        <th>Barcode</th>
                        <th width="15%;">Keterangan</th>
                        <th width="3%;">Act</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php $i = 0;
                    if ($datadetail) {
                        foreach ($datadetail as $key) {
                            $i++; 
                            $readonly = ($key->f_barcode_roll == 't') ? 'readonly' : ''; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><b><?= $i; ?></b></spanx>
                                    <input type="hidden" value="<?= $key->id ?>" name="id_item<?= $i ?>" id="id_item<?= $i ?>">
                                    <input type="hidden" value="<?= $key->id_fccutting_material_new ?>" name="id_forecast_cutting<?= $i ?>" id="id_forecast_cutting<?= $i ?>">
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
                                    <input type="hidden" value="<?= $key->id_material; ?>" name="id_material<?= $i; ?>" id="id_material<?= $i; ?>">
                                    <input type="hidden" value="<?= $key->i_material; ?>" name="i_material<?= $i; ?>" id="i_material<?= $i; ?>">
                                    <?= $key->i_material; ?>
                                </td>
                                <td>
                                    <?= $key->e_material_name; ?>
                                </td>
                                <td>
                                    <?= $key->e_satuan_name; ?>
                                </td>
                                <td class="text-right">
                                    <?= $key->n_quantity_fc / 1; ?>
                                    <input value="<?= $key->n_quantity_fc / 1; ?>" type="hidden" id="n_quantity_fc<?= $i; ?>" name="n_quantity_fc<?= $i; ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <span class="stock_<?= $i; ?>"><?= number_format($key->n_saldo_akhir, 3, ".", ""); ?></span>
                                </td>
                                <td class="text-right">
                                    <?= $key->n_quantity_kebutuhan; ?>
                                    <input value="<?= $key->v_gelar; ?>" type="hidden" id="v_gelar<?= $i; ?>" name="v_gelar<?= $i; ?>" readonly>
                                    <input value="<?= $key->n_quantity_kebutuhan; ?>" type="hidden" id="n_quantity_kebutuhan<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_kebutuhan<?= $i; ?>" readonly>
                                    <input value="<?= $key->n_quantity_kebutuhan; ?>" type="hidden" id="n_quantity_sisa<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_sisa<?= $i; ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <?= $key->n_quantity_hasil_gelar / 1; ?>
                                    <input value="<?= $key->n_quantity_hasil_gelar / 1; ?>" type="hidden" id="n_quantity_hasil_gelar<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_hasil_gelar<?= $i; ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <?= $key->v_gelar; ?>
                                </td>
                                <td class="text-right">
                                    <span id="v_set<?= $i; ?>"><?= $key->v_set; ?></span>
                                </td>
                                <td class="table-danger">
                                    <input min="0" <?= $readonly ?> value="<?= $key->n_quantity; ?>" type="number" id="n_quantity<?= $i; ?>" class="form-control text-right input-sm inputqty w125 <?= $key->id_material; ?>" autocomplete="off" name="n_quantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hitung_gelar(<?= $i; ?>);" onchange="hitung_gelar(<?= $i; ?>);">
                                    <input value="<?= $key->n_saldo_akhir; ?>" type="hidden" id="n_stock<?= $i; ?>" name="n_stock<?= $i; ?>">
                                </td>
                                <td class="table-danger">
                                    <input min="0" <?= $readonly ?> value="<?= $key->n_quantity_gelaran / 1; ?>" type="number" id="n_gelaran<?= $i; ?>" class="form-control text-right input-sm w125" autocomplete="off" name="n_gelaran<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hitung_kirim(<?= $i; ?>);" onchange="hitung_kirim(<?= $i; ?>);">
                                </td>
                                <td class="text-right">
                                    <span id="qty_product<?= $i; ?>">0</span>
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $key->f_barcode_roll; ?>" id="cek_barcode<?= $i; ?>" readonly>
                                    <?php if ($key->f_barcode_roll == 't') { ?>
                                        <a href="#" class="btn-generate btn btn-info p-2" data-row="<?= $i; ?>">
                                            <i class="ti-layout-grid2"> Barcode</i>
                                        </a>
                                    <?php } ?>
                                </td>
                                <td><input value="<?= $key->e_remark ?>" type="text" class="form-control input-sm" name="e_remark_item<?= $i; ?>" id="e_remark_item<?= $i; ?>" placeholder="Isi keterangan jika ada!" /></td>
                                <td class="text-center"><button data-delete="<?= $i; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="iter" id="iter" value="<?= $i; ?>">

    <div class="modal" id="myModal" role="dialog">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content panel">
                <div class="modal-header">
                    <div class="col-md-4">
                        <div class="form-group row">
                            <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                            <div class="col-sm-5">
                                <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= date('d-m-Y', strtotime($dfrom)) ?>">
                            </div>
                            <div class="col-sm-5">
                                <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= date('d-m-Y', strtotime($dto)) ?>">
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-info btn-sm" onclick="initTable('table_referensi')"><i class="fa fa-search fa-lg mr-2"></i>Cari</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive pb-4" id="tabledata_wrapper"></div>
                </div>
                <div class="modal-footer justify-content-center">
                    <input type="hidden" value="<?= encrypt_url($data->id_referensi_fc); ?>" id="id_referensi_fc">
                    <button type="button" onclick="addItem()" class="btn btn-info btn-sm" data-dismiss="modal">Tambah</button>
                    <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Barcode -->
    <div class="modal" id="modalGenerateBarcode" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" style="text-align:center;"><b>Cari Kode Barcode</b></h4>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label>Cari Barcode</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <input class="form-control input-sm" id="kodebarcode" placeholder="Masukan Kode Barcode">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-primary btn-block btn-sm btn-search-barcode">Cari</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table id="tableBarcode_stbmaterialcutting_new_edit" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th width="3%">No</th>
                                <th>Barcode</th>
                                <th>Material</th>
                                <th>Qty <br> Produksi</th>
                                <th>Satuan</th>
                                <th>Sisa Qty <br>Produksi</th>
                                <th>Qty</th>
                                <th>Act</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="text-left" colspan="3">Kebutuhan : <span id="kebutuhan">0</span></td>
                                <td class="text-center" colspan="3">Terpenuhi : <span id="terpenuhi">0</span></td>
                                <td class="text-right" colspan="2">Belum Terpenuhi : <span id="blm_terpenuhi">0</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal Barcode -->
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    $(document).ready(function() {

        fixedtable($('#tabel'));
        
        $('.select2').select2();

        /*Tidak boleh lebih dari hari ini*/
        showCalendar2('.date', null, 0, <?= date_closing($folder); ?>);
        $("#dfrom").change(function() {
            var dfrom = splitdate($(this).val());
            var dto = splitdate($('#dto').val());
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                    $('#dfrom').val('');
                }
            }
        });

        $("#dto").change(function() {
            var dto = splitdate($(this).val());
            var dfrom = splitdate($('#dfrom').val());
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                    $('#dto').val('');
                }
            }
        });

        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id_document').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id_document').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id_document').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#dfrom, #dto").change(function(event) {
            clear_table();
        });

        $("#table-detail").on("click", ".ibtnDel", function(event) {
            
            let i = $(this).data('delete');
            let id_forecast = $(`#id_forecast_cutting${i}`).val();

            if (barcodeDataPerRow[id_forecast]) {
                delete barcodeDataPerRow[id_forecast];
            }

            $(this).closest("tr").remove();
            var obj = $('#table-detail tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
            reCountBarcodeUsed();
        });

        for (let i = 1; i <= $('#iter').val(); i++) {
            hitung_kirim(i);
            hitung_gelar(i);
        }
    });

    /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
    $("#submit").click(function(event) {
        var ada = false;
        for (let i = 1; i <= $('#iter').val(); i++) {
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

                // Masukkan barcodeDataPerRow ke hidden input sebelum submit
                $("#barcode_json").remove(); // hapus kalau sudah ada
                $('<input>').attr({
                    type: 'hidden',
                    id: 'barcode_json',
                    name: 'barcode_json',
                    value: JSON.stringify(barcodeDataPerRow)
                }).appendTo('form');

                swal({
                    title: "Update Data Ini?",
                    text: "Jika ada Qty yang 0 data tersebut tidak akan tersimpan",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonColor: 'LightSeaGreen',
                    confirmButtonText: "Ya, Update!",
                    closeOnConfirm: false
                }, function() {
                    $.ajax({
                        type: "POST",
                        data: $("form").serialize(),
                        url: '<?= base_url($folder . '/cform/update_new/'); ?>',
                        dataType: "json",
                        success: function(data) {
                            if (data.sukses == true) {
                                swal("Sukses!", "No Dokumen : " + data.kode +
                                    ", Berhasil Diupdate :)", "success");
                                // $("input").attr("disabled", true);
                                // $("select").attr("disabled", true);
                                // $("#submit").attr("disabled", true);
                                // $("#addrow").attr("disabled", true);
                                // $("#send").attr("disabled", false);
                            } else if (data.sukses == 'ada') {
                                swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                            } else {
                                swal("Maaf :(", "No Dokumen : " + data.kode +
                                    ", Gagal Diupdate :(", "error");
                            }
                        },
                        error: function() {
                            swal("Maaf", "Data Gagal Diupdate :(", "error");
                        }
                    });
                });
            }
        }
        return false;
    });

    function get_stock(z) {
        $.ajax({
            type: "post",
            data: {
                'id_material': $('#id_material' + z).val(),
                'dfrom': $('#dfrom').val(),
                'dto': $('#dto').val(),
                'i_bagian': $('#i_bagian').val(),
            },
            url: '<?= base_url($folder . '/cform/get_stock'); ?>',
            dataType: "json",
            success: function(data) {
                $('#n_stock' + z).val(data['detail'][0]['n_stock']);
                var ada = false;
                for (var x = 1; x <= $('#iter').val(); x++) {
                    if ((($('#id_material' + x).val()) == $('#id_material' + z).val()) && (z != x)) {
                        swal("kode barang sudah ada !!!!!");
                        ada = true;
                        break;
                    }
                }
                if (ada) {
                    $('#id_material' + z).val('');
                    $('#id_material' + z).html('');
                }
                // alert(z);
                $('#n_quantity' + z).focus();
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function restart() {
        var obj = $('table-detail tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function clear_table() {
        $("table-detail tr:gt(0)").remove();
        $('#iter').val(0);
    }

    function hetang(i) {
        console.log(i);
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

    let CART_EDIT = [];
    $('#btn-show-modal').on('click', function() {
        const bagianReceive = $('#i_bagian_receive').val();

        $('#myModal').on('shown.bs.modal', function() {
            let tableRef = 'table_referensi';
            if (!$.fn.DataTable.isDataTable('#' + tableRef)) {
                initTable(tableRef);
            }
        });
        $('#myModal').modal('show');
    })

    $(document).off('change', '.cekbok').on('change', '.cekbok', function() {
        const dataId = $(this).attr('data-id');
        const row = $(this).closest('tr');
        const idMaterial = row.children().find('input[name*="id_material"]').val();
        const idProductWip = row.children().find('input[name*="id_product_wip"]').val();
        const iPeriode = row.children().find('input[name*="i_periode"]').val();
        const idForecast = row.children().find('input[name*="id_forecast"]').val();
        const nHasilGelaran = row.children().find('input[name*="hasil_gelar"]').val();
        const nGelar = row.children().find('input[name*="v_gelar"]').val();
        const nSet = row.children().find('input[name*="v_set"]').val();
        const iProductWip = row.closest('tr').find('td')[3].innerText;
        const eProductWipname = row.closest('tr').find('td')[4].innerText;
        const eColor = row.closest('tr').find('td')[5].innerText;
        const eSize = row.closest('tr').find('td')[6].innerText;
        const nFccuting = row.closest('tr').find('td')[7].innerText;
        const iMaterial = row.closest('tr').find('td')[8].innerText;
        const eMaterialName = row.closest('tr').find('td')[9].innerText;
        const eSatuan = row.closest('tr').find('td')[10].innerText;
        const nQuantity = row.closest('tr').find('td')[11].innerText;
        const dJahit = row.closest('tr').find('td')[12].innerText;
        const f_barcode_roll = row.children().find('input[name*="f_barcode_roll"]').val();

        let data = {
            dataId: dataId,
            idMaterial: idMaterial,
            idProductWip: idProductWip,
            iPeriode: iPeriode,
            idForecast: idForecast,
            iProductWip: iProductWip,
            eProductWipname: eProductWipname,
            eColor: eColor,
            eSize: eSize,
            nFccuting: nFccuting,
            nHasilGelaran: nHasilGelaran,
            nGelar: nGelar,
            nSet: nSet,
            iMaterial: iMaterial,
            eMaterialName: eMaterialName,
            eSatuan: eSatuan,
            nQuantity: nQuantity,
            dJahit: dJahit,
            f_barcode_roll: f_barcode_roll
        }

        if ($(this).is(':checked')) {
            // check if exists
            let isExists = false;
            CART_EDIT.map((obj) => {
                if (obj.dataId == dataId) {
                    isExists = true;
                }
            });

            if (!isExists) {
                CART_EDIT.push(data);
            }
        } else {
            CART_EDIT = CART_EDIT.filter((obj) => {
                if (obj.dataId != data.dataId) {
                    return obj
                }
            })
        }
        console.log(CART_EDIT);
    })


    function addItem() {
        const iBagian = $('#i_bagian').val();

        CART_EDIT.map((obj) => {
            let number = $('#table-detail tbody tr').length + 1;
            let idItem = `${obj.dataId}`;

            let value_qty = (obj.f_barcode_roll == 't') ? 0 : obj.nQuantity;
            let value_gelaran =  (obj.f_barcode_roll == 't') ? 0 : obj.nHasilGelaran/1;
            let readonly = (obj.f_barcode_roll == 't') ? 'readonly' : '';

            let html = `<tr>
                <td class="text-center">
                    <spanx id="snum${number}"><b>${number}</b></spanx>
                    <input type="hidden" value="${obj.dataId}" name="id_forecast_cutting${number}" id="id_forecast_cutting${number}">
                </td>
                <td>
                    <input type="hidden" value="${obj.idProductWip}" name="id_product_wip${number}">
                    ${obj.iProductWip}
                </td>
                <td>
                    ${obj.eProductWipname}
                </td>
                <td>${obj.eColor}</td>
                <td>${obj.eSize}</td>
                <td>
                    <input type="hidden" value="${obj.idMaterial}" name="id_material${number}" id="id_material${number}">
                    <input type="hidden" value="${obj.iMaterial}" name="i_material${number}" id="i_material${number}">
                    ${obj.iMaterial}
                </td>
                <td>
                    ${obj.eMaterialName}
                </td>
                <td>
                    ${obj.eSatuan}
                </td>
                <td class="text-right">
                    ${obj.nFccuting/1}
                    <input value="${obj.nFccuting/1}" type="hidden" id="n_quantity_fc${number}" name="n_quantity_fc${number}" readonly>
                </td>
                <td class="text-right">
                    <span class="stock_${number}"></span>
                </td>
                <td class="text-right">
                    ${obj.nQuantity}
                    <input value="${obj.nGelar}" type="hidden" id="v_gelar${number}" name="v_gelar${number}" readonly>
                    <input value="${obj.nQuantity}" type="hidden" id="n_quantity_kebutuhan${number}" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_kebutuhan${number}" readonly>
                    <input value="${obj.nQuantity}" type="hidden" id="n_quantity_sisa${number}" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_sisa${number}" readonly>
                </td>
                <td class="text-right">
                    ${obj.nHasilGelaran/1}
                    <input value="${obj.nHasilGelaran/1}" type="hidden" id="n_quantity_hasil_gelar${number}" class="form-control text-right input-sm" autocomplete="off" name="n_quantity_hasil_gelar${number}" readonly>
                </td>
                <td class="text-right">${obj.nGelar}</td>
                <td class="text-right"><span id="v_set${number}">${obj.nSet}</span></td>
                <td class="table-danger">
                    <input ${readonly} min="0" value="${value_qty}" type="number" id="n_quantity${number}" class="form-control text-right input-sm inputqty w125 ${obj.idMaterial}" autocomplete="off" name="n_quantity${number}" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hitung_gelar(${number});" onchange="hitung_gelar(${number});">
                    <input value="0" type="hidden" id="n_stock${number}" name="n_stock${number}">
                </td>
                <td class="table-danger">
                    <input ${readonly} min="0" value="${value_gelaran}" type="number" id="n_gelaran${number}" class="form-control text-right input-sm w125" autocomplete="off" name="n_gelaran${number}" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hitung_kirim(${number});" onchange="hitung_kirim(${number});">
                </td>
                <td class="text-right"><span id="qty_product${number}">0</span></td>
                <td>
                    ${obj.f_barcode_roll == 't' ? `
                        <a href="#" class="btn-generate btn btn-info p-2" data-row="${number}">
                            <i class="ti-layout-grid2"> Barcode</i>
                        </a>
                    ` : ''}
                </td>
                <td><input value="" type="text" class="form-control input-sm" name="e_remark_item${number}" id="e_remark_item${number}" placeholder="Isi keterangan jika ada!" /></td>
                <td class="text-center"><button data-delete="${number}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
            </tr>`;

            let isExists = false;
            $('#table-detail tbody input[id*="id_forecast_cutting"]').each(function() {
                if ($(this).val() == idItem) {
                    isExists = true;
                }
            })

            if (!isExists) {
                $('#table-detail tbody').append(html);

                /** set gelaran & stock */
                $.ajax({
                    type: "POST",
                    data: {
                        id_product_wip: obj.idProductWip,
                        id_material: obj.idMaterial
                    },
                    url: '<?= base_url($folder . '/cform/get_v_gelar/'); ?>',
                    dataType: "json",
                    success: function(result) {
                        $('#e_gelar' + number).text(result?.v_gelar);
                    },
                });

                $.ajax({
                    type: "POST",
                    data: {
                        id_material: obj.idMaterial,
                        i_bagian: iBagian
                    },
                    url: '<?= base_url($folder . '/cform/get_stock/'); ?>',
                    dataType: "json",
                    success: function(result) {
                        let nStock = result?.detail[0]?.n_stock;
                        $('.stock_' + number).text(nStock);
                        $('#n_stock' + number).val(nStock);
                        $('#n_quantity' + number).trigger('keyup');
                    },
                });
            }
            $('#iter').val(number);

            hitung_kirim(number);
            hitung_gelar(number);
        });
    }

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

    function initTable(id) {
        if ($.fn.DataTable.isDataTable('#' + id)) {
            $('#' + id).DataTable().destroy(); // Now destroy the DataTable instance
            $('#' + id).remove();
        }

        // init instance table element
        const _table = `<table class="display nowrap" cellspacing="0" width="100%" id="${id}">
                            <thead>
                                <tr>
                                    <th class="text-center" width="2%">No</th>
                                    <th class="text-center" width="5%">Act</th>
                                    <th class="text-center">No FC</th>
                                    <th>WIP</th>
                                    <th>Nama WIP</th>
                                    <th>Warna</th>
                                    <th>Size</th>
                                    <th>FC</th>
                                    <th>Material</th>
                                    <th>Nama Material</th>
                                    <th>Satuan</th>
                                    <th class="text-right">FC Cutting</th>
                                    <th>Tanggal Jahit</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>`;
        $('#tabledata_wrapper').append(_table);

        //load data from backend
        const dfrom = $('#dfrom').val();
        const dto = $('#dto').val();
        const tujuan = $('#i_bagian_receive').val();
        const id_referensi_fc = $('#id_referensi_fc').val();
        const url = base_url + '<?= $folder; ?>/Cform/data_fccutting/' + dfrom + '/' + dto + '/' + tujuan + '/' + id_referensi_fc;
        datatablecekbok('#' + id, url);
    }

    /** BARCODE */
    var barcodeDataPerRow = {};
    var barcodeDigunakan = {};
    var currentRow = null;

    $('.btn-generate').click(function() {

        currentRow = $(this).data('row');
        var barisItem = $(this).closest('tr');

        var kebutuhan = barisItem.find('input[id^="n_quantity_kebutuhan"]').val();
        $('#kebutuhan').text(round(kebutuhan,3));

        let id_forecast = $(`#id_forecast_cutting${currentRow}`).val();

        // Kalau ada data barcode di row ini, kosongkan tabel terus render ulang
        $('#tableBarcode_stbmaterialcutting_new_edit tbody').empty();
        if (barcodeDataPerRow[id_forecast]) {
            barcodeDataPerRow[id_forecast].forEach((item, index) => {
                appendBarcodeRow(item);
            });
        }

        hitungTotal();

        $('#modalGenerateBarcode').modal('show');
    });

    $('.btn-search-barcode').on('click', function(){
        let kodebarcode = $('#kodebarcode').val();
        let i_material = $(`#i_material${currentRow}`).val();
        
        if (kodebarcode == '') {
            swal("Maaf :(", "Input Barcode Terlebih Dahulu.", "error");
            return false;
        }

        $.ajax({
            url: "<?= base_url($folder . '/cform/getDataBarcode'); ?>",
            type: "POST",
            dataType: "json",
            async: false,
            data: {
                kodebarcode : $('#kodebarcode').val()
            },
            success: function (response) {

                if (response) {
                    // jika kode barcode yang dicari memiliki material yang sama dengan item yang dipilih maka render, jika tidak maka tidak dapat ditambahkan
                    if (response.i_material_barcode == i_material) {
                        renderBarcodeRows(response);
                    } else {
                        swal("Maaf :(", "Kode Barcode tidak sesuai Dengan Material.", "error");
                    }
                } else {
                    swal("Maaf :(", "Barcode tidak ditemukan.", "error");
                }

                $('#kodebarcode').val('');

            },
            error: function () {
                console.log('gagal');
            }
        });
    });

    function renderBarcodeRows(data){
        let kodebarcode = $('#kodebarcode').val();
        let id_forecast = $(`#id_forecast_cutting${currentRow}`).val();

        /** Cek Barcode Sudah ada atau Belum */
        if (barcodeDataPerRow[id_forecast] && barcodeDataPerRow[id_forecast].some(b => b.kodebarcode === kodebarcode)) {
            swal("Maaf :(", "Barcode Sudah Ditambahkan Sebelumnya.", "error");
            return false;
        }

        // Simpan ke array row saat ini
        if (!barcodeDataPerRow[id_forecast]) {
            barcodeDataPerRow[id_forecast] = [];
        }

        barcodeDataPerRow[id_forecast].push({
            id: data.id,
            kodebarcode: kodebarcode,
            i_material_barcode: data.i_material_barcode,
            n_qty_prod: data.n_qty_prod,
            e_satuan_name: data.e_satuan_name,
            sisa: data.sisa,
            n_quantity_barcode: 0
        });

        // render ulang isi tabel
        $('#tableBarcode_stbmaterialcutting_new_edit tbody').empty();
        barcodeDataPerRow[id_forecast].forEach((item, index) => {
            appendBarcodeRow(item);
        });

        hitungTotal();
    }

    function appendBarcodeRow(item) {
        let no = $('#tableBarcode_stbmaterialcutting_new_edit tbody tr').length + 1;

        // hitung sisa dengan barcode digunakan
        let used = barcodeDigunakan[item.kodebarcode] || 0;

        let currentQty = parseFloat(item.n_quantity_barcode) || 0;
        let sisaBarcode = item.sisa - (used - currentQty);
        
        let i = $("#tableBarcode_stbmaterialcutting_new_edit tbody tr").length;
        i++;

        let rowBarcode = $(`
            <tr id="tr${no}">
                <td class="text-center"><spanx id="snum${i}">${no}</spanx></td>
                <td>
                    <input class="form-control input-sm" type="hidden" id="idbarcode${i}" value="${item.id}" readonly>
                    <input class="form-control input-sm" type="text" id="kodebarcode_table${i}" value="${item.kodebarcode}" readonly>
                </td>
                <td><input class="form-control input-sm" type="text" id="i_material_barcode${i}" value="${item.i_material_barcode}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="n_qty_prod${i}" value="${item.n_qty_prod}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="e_satuan_name${i}" value="${item.e_satuan_name}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="sisa${i}" value="${round(sisaBarcode,3)}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="n_quantity_barcode${i}" value="${item.n_quantity_barcode}" oninput="this.value = this.value.replace(/[^0-9.]/g, '');" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                <td class="text-center"><button type="button" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
            </tr>
        `);

        $("#tableBarcode_stbmaterialcutting_new_edit tbody").append(rowBarcode);

        rowBarcode.find(".ibtnDel").click(function() {
            let id_forecast = $(`#id_forecast_cutting${currentRow}`).val();

            let idx = barcodeDataPerRow[id_forecast].indexOf(item);
            if (idx > -1) {
                barcodeDataPerRow[id_forecast].splice(idx, 1);
            }

            $(this).closest("tr").remove();
            del();
            reCountBarcodeUsed();
            hitungTotal();
        });
    }

    $('#tableBarcode_stbmaterialcutting_new_edit').on('input', '[id^="n_quantity_barcode"]', function() {
        let row = $(this).closest('tr');
        let kebutuhan = parseFloat($('#kebutuhan').text()) || 0;

        // update data ke memory (barcodeDataPerRow)
        let kode = row.find('[id^="kodebarcode_table"]').val();
        let val = parseFloat($(this).val()) || 0;

        let id_forecast = $(`#id_forecast_cutting${currentRow}`).val();

        if (currentRow !== null) {
            // cari item barcode di array berdasarkan kode
            let item = barcodeDataPerRow[id_forecast].find(x => x.kodebarcode === kode);
            if (item) {
                item.n_quantity_barcode = val; // update qty ke memory
            }
        }

        // Hitung total penggunan barcode dari semua row/baris
        barcodeDigunakan[kode] = 0;
        Object.keys(barcodeDataPerRow).forEach(rowId => {
            barcodeDataPerRow[rowId].forEach(it => {
                if (it.kodebarcode === kode) {
                    barcodeDigunakan[kode] += parseFloat(it.n_quantity_barcode) || 0;
                }
            });
        });

        // hitung jumlah semua baris n_quantity
        let sum = 0;
        $('#tableBarcode_stbmaterialcutting_new_edit tbody tr').each(function() {
            let val = parseFloat($(this).find('[id^="n_quantity_barcode"]').val()) || 0;
            sum += val;
        });

        let this_val = parseFloat($(this).val());
        let sisa = parseFloat(row.find('[id^="sisa"]').val());
        
        if (this_val > sisa) {
            swal("Maaf :(", "Kuantitas Melebihi Sisa Tersedia.", "error");
            $(this).val(sisa);
        }

        $('#terpenuhi').text(round(sum,3));

        // Jika minus buat 0 saja
        let blm_terpenuhi = kebutuhan - sum;
        if (blm_terpenuhi < 0) {
            blm_terpenuhi = 0;
        }
        $('#blm_terpenuhi').text(round(blm_terpenuhi,3));
    });

    $('#modalGenerateBarcode').on('hide.bs.modal', function () {
        if(currentRow === null) {
            swal("Error", "Sistem Bingung :')", "error");
            return false;
        }

        let totalBarcode = 0;
        $('#tableBarcode_stbmaterialcutting_new_edit tbody tr').each(function() {
            let val = parseFloat($(this).find('[id^="n_quantity_barcode"]').val()) || 0;
            totalBarcode += val;
        });

        $('#n_quantity' + currentRow).val(round(totalBarcode,3));

        hitung_gelar(currentRow);
    });

    function reCountBarcodeUsed() {
        barcodeDigunakan = {};

        Object.keys(barcodeDataPerRow).forEach(id_forecast => {
            barcodeDataPerRow[id_forecast].forEach(it => {
                if (!barcodeDigunakan[it.kodebarcode]) {
                    barcodeDigunakan[it.kodebarcode] = 0;
                }
                barcodeDigunakan[it.kodebarcode] += parseFloat(it.n_quantity_barcode) || 0;
            });
        });
    }

    function hitungTotal() {
        let kebutuhan = parseFloat($('#kebutuhan').text()) || 0;
        let sum = 0;

        let id_forecast = $(`#id_forecast_cutting${currentRow}`).val();

        if (barcodeDataPerRow[id_forecast]) {
            barcodeDataPerRow[id_forecast].forEach(item => {
                sum += parseFloat(item.n_quantity_barcode) || 0;
            });
        }

        $('#terpenuhi').text(round(sum,3));
        let blm = kebutuhan - sum;
        if (blm < 0) blm = 0;
        $('#blm_terpenuhi').text(round(blm,3));
    }


    function del() {
        $('#tableBarcode_stbmaterialcutting_new_edit tbody tr').each(function(index) {
            $(this).find('spanx').text(index + 1);
        });
    }

    function round(num, dec) {
        return Math.round(num * Math.pow(10, dec)) / Math.pow(10, dec);
    }
</script>

<?php foreach ($datadetail as $row) { 
    $barcodeArray = $row->barcode ? json_decode($row->barcode) : []; 
    if (!empty($barcodeArray)) { ?>
        <script>
            if (!barcodeDataPerRow["<?= $row->id_fccutting_material_new ?>"]) {
                barcodeDataPerRow["<?= $row->id_fccutting_material_new ?>"] = [];
            }

            barcodeDataPerRow["<?= $row->id_fccutting_material_new ?>"] = <?= json_encode($barcodeArray) ?>;

            <?= $row->barcode ? '' : '// tidak ada barcode' ?>
            <?php if ($row->barcode) { ?>
                <?= json_encode($barcodeArray) ?>.forEach(function(it) {
                    if (!barcodeDigunakan[it.kodebarcode]) {
                        barcodeDigunakan[it.kodebarcode] = 0;
                    }
                    barcodeDigunakan[it.kodebarcode] += parseFloat(it.n_quantity_barcode) || 0;
                });
            <?php } ?>
        </script>
    <?php 
    }
} ?>