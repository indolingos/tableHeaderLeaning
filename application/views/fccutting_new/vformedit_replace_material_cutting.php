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

</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil fa-lg"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                        <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Periode Forecast Jahit</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="hidden" name="idocumentold" id="ifccuttingold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" required="" id="ifccutting" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">                                    
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="hidden" id="idforecast" name="idforecast" required="" value="<?= $data->id_referensi; ?>">
                                <input type="hidden" id="iperiode" name="iperiode" required="" value="<?= $data->tahun . $data->bulan; ?>">
                                <input type="text" class="form-control input-sm" readonly value="<?= $this->fungsi->mbulan($data->bulan) . ' ' . $data->tahun; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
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
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Material</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive" style="overflow: scroll; max-height: 500px">
                    <!-- render table -->
                    <table id="table-detail" class="table color-table danger-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Kode</th>
                                <th colspan="5" class="text-center">Nama Barang</th>
                                <th class="text-center">Warna</th>
                                <th class="text-center">Size</th>
                                <th class="text-center">Jumlah FC Cutting</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $id_header = null; ?>
                            <?php $index = 0; ?>
                            <?php foreach ($datadetail->result() as $row) { ?>
                                <!-- jika id header null maka render product & header material -->
                                <?php if ($id_header == null || $id_header != $row->id_product_wip) { ?>
                                    <tr data-key="product" data-id="<?= $row->id_product_wip ?>" style="background: #ffe6e6;">
                                        <th></th>
                                        <th><?= $row->i_product_wip ?></th>
                                        <th colspan="5"><?= $row->e_product_wipname ?></th>
                                        <th><?= $row->e_color_name ?></th>
                                        <th><?= $row->e_size_name ?></th>
                                        <th style="text-align: right;"><?= $row->n_fc_cutting ?></th>
                                        <td style="text-align: center;"></td>
                                    </tr>
                                    <tr style="background: #eee;">
                                        <th></th>
                                        <th class="text-center font-italic">Kode</th>
                                        <th class="text-center font-italic">Material</th>
                                        <th class="text-center font-italic">Satuan</th>
                                        <th class="text-center font-italic">Bagian</th>
                                        <th class="text-center font-italic">P Gelar</th>
                                        <th class="text-center font-italic">V Set</th>
                                        <th class="text-center font-italic">Qty</th>
                                        <th class="text-center font-italic">Qty Sisa</th>
                                        <th colspan="2" class="text-center font-italic">STB Material</th>
                                        <?php /*<th class="text-center font-italic">#</th>*/ ?>
                                    </tr>
                                <?php $id_header = $row->id_product_wip; } ?>
                                <tr data-key="material" data-id="<?= $row->id_material ?>" data-id_fccutting_material="<?= $row->id_fccutting_material ?>" data-id_product_wip="<?= $id_header ?>">
                                    <td style="text-align: center;"><span class="no"><?= $index +1 ?></span></td>
                                    <td><?= $row->i_material ?></td>
                                    <td><?= $row->e_material_name ?></td>
                                    <td style="text-align: center;"><?= $row->e_satuan_name ?></td>
                                    <td><?= $row->e_bagian ?></td>
                                    <td style="text-align: right;"><span class="v_gelar"><?= $row->v_gelar ?></span></td>
                                    <td style="text-align: right;"><span class="v_set"><?= $row->v_set ?></span></td>
                                    <td style="text-align: right;"><span class="n_quantity"><?= $row->n_quantity ?></span></td>
                                    <td style="text-align: right;"><span class="n_quantity_sisa"><?= $row->n_quantity_sisa ?></span></td>
                                    <td><span class="stb_material"><?= $row->stb_material ?></span></td>
                                    <?php /*
                                    <td>
                                        <?php if ($row->stb_material != '') { ?>
                                            <!-- <a href="javascript:void(0)" class="btn btn-sm btn-disabled">
                                                <i class='ti-close text-light fa-lg disabled'></i>
                                            </a> -->
                                        <?php } else { ?>
                                            <?php } ?>
                                            <a href="javascript:void(0)" class="btn btn-sm" onclick="refreshDataCutting('<?= $row->id_product_wip ?>', 'material', '<?= $row->id_material ?>');">
                                                <i class='ti-reload text-primary fa-lg'></i>
                                            </a>
                                    </td>
                                    */ ?>
                                    <td>
                                        <a href="javascript:void(0)" class="btn btn-sm" onclick="replaceDataCutting('<?= $row->id_product_wip ?>', 'material', '<?= $row->id_material ?>', '<?= $row->v_gelar ?>', '<?= $row->v_set ?>');">
                                            <i class='ti-reload text-danger fa-lg'></i>
                                        </a>
                                    </td>
                                </tr>

                            <?php $index++; } ?>
                        </tbody>                            
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
    <!-- Modal HTML -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Detail Suggest</h5>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<!-- <script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        // fixedtable($('#tabledatay'));

        var $table = $('#tabledatay');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 400,
                // columns          : columns,
                // data             : data,
                search: false,
                showColumns: false,
                // showToggle       : true,
                // clickToSelect    : true,
                fixedColumns: true,
                fixedNumber: 4,
                // fixedRightNumber: 1
            })
        }

        $(function() {
            buildTable($table)
        })

        hetang();
        /*----------  Load Form Validation  ----------*/
        // $('#cekinputan').validate({
        //     errorClass: "my-error-class",
        //     validClass: "my-valid-class"
        // });

        // $('#ifccutting').mask('SS-0000-000000S');
        $('.select2').select2();
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        
        $('#close').click(function() {
            console.log('kesini');
            
            // Close the modal
            $('#exampleModal').modal('hide');
        });
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#ifccutting').val($('#ifccuttingold').val());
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
                    $('#ifccutting').val(data);
                },
                error: function() {
                    new swal('Error :)');
                }
            });
        }
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#ifccutting").attr("readonly", false);
        } else {
            $("#ifccutting").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/
    $("#ifccutting").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#ifccutting').val() != $('#ifccuttingold').val())) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                new swal('Error :)');
            }
        });
    });

    function hetang(i) {
        let nilai_mutasi = parseFloat($('#nilai_mutasi' + i).val());
        let nilai_estimasi = parseFloat($('#nilai_estimasi' + i).val());
        let nilai_kebutuhan = parseFloat($('#nilai_kebutuhan' + i).val());
        let nilai_op_sisa = parseFloat($('#nilai_op_sisa' + i).val());

        let stock_estimasi = nilai_mutasi - nilai_estimasi;
        if (stock_estimasi < 0) {
            stock_estimasi = 0;
        }
        let budgeting = Math.abs(stock_estimasi) - Math.abs(nilai_kebutuhan) + Math.abs(nilai_op_sisa);

        // let budgeting = Math.abs(nilai_mutasi) - Math.abs(nilai_estimasi) - Math.abs(nilai_kebutuhan) - Math.abs(nilai_op_sisa);
        let up = budgeting * (parseFloat($('#up' + i).val()) / 100);
        $('#nilai_budgeting' + i).val(Math.round((Math.abs(budgeting) + Math.abs(up)) * 1000) / 1000);
    }

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        $("table").find("*").attr("disabled", true);
        $("#tabledatay").find("*").attr("disabled", false);
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            if ($('#jml').val() == 0) {
                new swal('Isi item minimal 1!');
                return false;
            } else {
                // for (var i = 1; i <= $('#jml_item').val(); i++) {
                //     if (parseInt($('#nilai_budgeting' + i).val()) == 0 || parseInt($('#nilai_budgeting' + i)
                //     .val()) == null) {
                //         swal("Maaf :(", "Nilai Budgeting harus lebih besar dari 0!", "error");
                //         ada = true;
                //         return false;
                //     }
                // }
                // if (!ada) {
                new swal({
                    title: "Update Data Ini?",
                    text: "Anda Dapat Membatalkannya Nanti",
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
                        url: '<?= base_url($folder . '/cform/update/'); ?>',
                        dataType: "json",
                        success: function(data) {
                            if (data.sukses == true) {
                                new swal("Sukses!", "No Dokumen : " + data.kode +
                                    ", Berhasil Diupdate :)", "success");
                                $("input").attr("disabled", true);
                                //$("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("hidden", false);
                            } else if (data.sukses == 'ada') {
                                new swal("Maaf :(", "No Dokumen : " + data.kode +
                                    ", Sudah Ada :(", "error");
                            } else {
                                new swal("Maaf :(", "No Dokumen : " + data.kode +
                                    ", Gagal Diupdate :(", "error");
                            }
                        },
                        error: function() {
                            new swal("Maaf", "Data Gagal Diupdate :(", "error");
                        }
                    });
                });
                // } else {
                //     swal('Maaf :(', 'Total Jumlah Retur harus lebih besar dari 0 !', 'error');
                //     return false;
                // }
            }
        }
        return false;
    })

    function ngitung(i) {
        let nilai_base = parseFloat($('#nilai_base' + i).val());
        let perkalian = parseFloat($('#perkalian' + i).val());
        let stok_pengesetan = parseFloat($('#stok_pengesetan' + i).val());
        let nilai = (nilai_base * perkalian) - stok_pengesetan;
        $('#fc_cutting' + i).val(nilai);
    }

    function itung(i) {
        $('#fc_cutting' + i).val(parseFloat($('#permintaan_cutting' + i).val()) + parseFloat($('#up_cutting' + i).val()));
    }

    function ngetang(i) {
        let n_sisa_schedule_berjalan = parseFloat($('#n_sisa_schedule_berjalan' + i).val());
        let n_stock_pengadaan = parseFloat($('#n_stock_pengadaan' + i).val());
        let n_stock_pengesetan = parseFloat($('#n_stock_pengesetan' + i).val());
        let n_sisa_permintaan_cutting = parseFloat($('#n_sisa_permintaan_cutting' + i).val());
        $('#n_kondisi_stock' + i).val(n_sisa_schedule_berjalan - n_stock_pengadaan - n_stock_pengesetan - n_sisa_permintaan_cutting);
        let kondisi_stock = parseFloat($('#n_kondisi_stock' + i).val()) + parseFloat($('#n_fc_produksi' + i).val());
        $('#n_fc_produksi_perhitungan' + i).val(kondisi_stock);
        up(i);
    }

    function up(i) {
        let n_fc_produksi_perhitungan = parseFloat($('#n_fc_produksi_perhitungan' + i).val());
        let n_up_cutting = parseFloat($('#n_up_cutting' + i).val());
        $('#n_fc_cutting' + i).val(n_fc_produksi_perhitungan + n_up_cutting);
    }

    function berhitung_old(i) {
        var sisa_schedule = parseFloat($('#n_sisa_schedule_berjalan' + i).val());
        var stok_pengadaan = parseFloat($('#n_stock_pengadaan' + i).val());
        var stok_pengesetan = parseFloat($('#n_stock_pengesetan' + i).val());
        var sisa_permintaan = parseFloat($('#n_sisa_permintaan_cutting' + i).val());
        var schedule_jahit = parseFloat($('#n_fc_produksi_perhitungan' + i).val());
        var total_sisa = parseFloat($('#n_total_sisa' + i).val());
        var up_qty = parseFloat($('#n_up_cutting' + i).val());
        var v_set = parseFloat($('#v_set' + i).val());
        var fc_cutting = parseFloat($('#n_fc_cutting' + i).val());
        if (isNaN(sisa_schedule)) {
            sisa_schedule = 0;
        }
        if (isNaN(sisa_permintaan)) {
            sisa_permintaan = 0;
        }
        if (isNaN(up_qty)) {
            up_qty = 0;
        }
        if (isNaN(v_set)) {
            v_set = 0;
        }
        var kondisi_stock = (stok_pengadaan + stok_pengesetan + sisa_permintaan) - sisa_schedule;
        var n_total_sisa = schedule_jahit - kondisi_stock;
        if (n_total_sisa < 0) {
            n_total_sisa = 0;
        }
        $('#n_kondisi_stock' + i).val(kondisi_stock);
        $('#n_total_sisa' + i).val(n_total_sisa);
        $('#n_fc_cutting' + i).val((n_total_sisa) + up_qty);
        if (isFinite(fc_cutting / v_set)) {
            $('#v_gelar' + i).val(fc_cutting / v_set);
        }
        ngetang_ulang();
    }

    function berhitung(i) {
        var sisa_schedule = parseFloat($('#n_sisa_schedule_berjalan' + i).val());
        var stok_pengadaan = parseFloat($('#n_stock_pengadaan' + i).val());
        var stok_pengesetan = parseFloat($('#n_stock_pengesetan' + i).val());
        var sisa_permintaan = parseFloat($('#n_sisa_permintaan_cutting' + i).val());
        var schedule_jahit = parseFloat($('#n_fc_produksi_perhitungan' + i).val());
        var total_sisa = parseFloat($('#n_total_sisa' + i).val());
        var up_qty = parseFloat($('#n_up_cutting' + i).val());
        var v_set = parseFloat($('#v_set' + i).val());
        var fc_cutting = parseFloat($('#n_fc_cutting' + i).val());
        if (isNaN(sisa_schedule)) {
            sisa_schedule = 0;
        }
        if (isNaN(sisa_permintaan)) {
            sisa_permintaan = 0;
        }
        if (isNaN(up_qty)) {
            up_qty = 0;
        }
        if (isNaN(v_set)) {
            v_set = 0;
        }
        var kondisi_stock = (stok_pengadaan + stok_pengesetan + sisa_permintaan) - sisa_schedule;
        var n_total_sisa = schedule_jahit - kondisi_stock;
        if (n_total_sisa < 0) {
            n_total_sisa = 0;
        }
        $('#n_kondisi_stock' + i).val(kondisi_stock);
        $('#n_total_sisa' + i).val(n_total_sisa);
        $('#n_fc_cutting' + i).val((n_total_sisa) + up_qty);
        var _fc_cutting = $('#n_fc_cutting' + i).val();
        var kpk = $('#n_kpk' + i).val();

        let suggest1 = kpk * parseInt((_fc_cutting / kpk));
        let suggest2 = kpk * (parseInt((_fc_cutting / kpk)) + 1);
        // let suggest2 = (_fc_cutting % kpk != 0) ? kpk * (_fc_cutting / kpk) : _fc_cutting;
        $('#n_suggest1_' + i).val(suggest1);
        $('#n_suggest2_' + i).val(suggest2);
        if (isFinite(fc_cutting / v_set)) {
            $('#v_gelar' + i).val(fc_cutting / v_set);
        }

        /* if (parseInt(<?= $cek ?>) > 0) {
            hitung_gifset(i);


            kurangi_schedule_gifset(i);
        } */

        /* $('.tr_penyusun_' + i).each(function(index) {
            console.log('Content of row ' + index + ': ' + $(this).html());
        }); */
        // ngetang_ulang();
    }

    function ngetang_ulang() {
        var material = '';
        var sum;
        for (let i = 1; i <= $('#jml').val(); i++) {
            if (material == $('#i_material' + i).val() && $('#i_material' + i).val() != '') {
                sum = 0;
                $('.qty_' + $('#i_material' + i).val()).each(function() {
                    sum += parseFloat($(this).val());
                    // console.log($(this).val());
                });
                $('.set_' + $('#i_material' + i).val()).val(sum);
            } else {
                sum = $('.qty_' + $('#i_material' + i).val()).val();
                $('.set_' + $('#i_material' + i).val()).val(sum);
            }
            material = $('#i_material' + i).val();
        }
    }

    function get_info(i) {
        let _fc_cutting = $('#n_fc_cutting' + i).val();
        let kpk = $('#n_kpk' + i).val();
        let id_product_wip = $('#id_product_wip' + i).val();
        $.ajax({
            type: "post",
            data: {
                'id_product_wip': id_product_wip,
                'fc': _fc_cutting,
                'kpk': kpk,
            },
            url: '<?= base_url($folder . '/cform/get_info'); ?>',
            dataType: "json",
            success: function(data) {
                if (data.length > 0) {
                    let tr = '';
                    let no = 0;
                    for (let i = 0; i < data.length; i++) {
                        no++;
                        let i_material = data[i]['i_material'];
                        let e_material_name = data[i]['e_material_name'];
                        let set = data[i]['v_set'];
                        let n_set = data[i]['n_set'];
                        let pengali = data[i]['pengali'];
                        let n_kurang = data[i]['n_kurang'];
                        let n_lebih = data[i]['n_lebih'];
                        tr += `<tr><td>${no}</td>
                        <td class="text-left">${i_material}</td>
                        <td class="text-left">${e_material_name}</td>
                        <td class="text-right">${set}</td>
                        <td class="text-right">${n_set/1}</td>
                        <td class="text-right">${n_kurang/1}</td>
                        <td class="text-right">${pengali/1}</td>
                        <td class="text-right">${n_lebih/1}</td>
                        </tr>`;

                    }
                    $('#exampleModalLabel').text('FC Cutting = ' + _fc_cutting);
                    $('.modal-body').html(`<table class="table color-table success-table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Set</th>
                                    <th>Next Set</th>
                                    <th>Qty Kurang</th>
                                    <th>Max Set</th>
                                    <th>Qty Lebih</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tr}
                            </tbody>
                        </table>
                    </div>`);

                    // Show the modal
                    $('#exampleModal').modal('show');
                }
            },
            error: function() {
                console.log('Error :)');
            }
        });
    }

    function restartNumber() {
        const rows = $('#table-detail span.no');
        let no = 1;
        rows.each(function() {
            $(this).text(no);
            no++;
        })
    }

    function replaceDataCutting(idProductWIP, key, value, v_gelar, v_set) {        
        // main function 
        function execute(idMaterialNew, vGelarNew, vSetNew) {
            let myPromise = new Promise(function(myResolve, myReject) {
                // "Producing Code" (May take some time)
                $.ajax({
                    type: "post",
                    data: {
                        'id_document': $('#id').val(),
                        'id_product_wip': idProductWIP,
                        'key': key,
                        'value': value,
                        'v_gelar': v_gelar,
                        'v_set': v_set,
                        'v_gelar_new': vGelarNew,
                        'v_set_new': vSetNew,
                        'id_material_new': idMaterialNew
                    },
                    url: '<?= base_url($folder . '/cform/replace_data_cutting_insert_update'); ?>',
                    dataType: "json",
                    success: function(result) {
                        myResolve(result); // when successful
                    },
                    error: function(error) {
                        myReject(error);  // when error
                    }
                });            
            });

            // "Consuming Code" (Must wait for a fulfilled Promise)
            myPromise.then(
                function(result) { 
                    /* code if successful */ 
                    // console.log(result)
                    const data = result?.data;
                    if (data && data.length >= 1) {
                        // default first child after header
                        let lastIteration = null;
                        // hapus baris berdasarkan product wip yg belum ada STB material
                        const rows = $(`#table-detail tr[data-id_product_wip="${idProductWIP}"][data-id_fccutting_material]`);
                        rows.each(function() {
                            let t = $(this);
                            let stbMaterial = t.children().find('span.stb_material').text();
                            if (stbMaterial == '') {
                                // t.remove();
                                return;
                            }
                            lastIteration = t.attr('data-id_fccutting_material');
                        })

                        data.map((obj) => {
                            console.log(obj);
                            // update baris
                            const idFccuttingMaterial = obj.id;
                            const row = $(`#table-detail tr[data-id_fccutting_material="${idFccuttingMaterial}"]`);
                            row.children().find('span.v_gelar').text(obj.v_gelar);
                            row.children().find('span.v_set').text(obj.v_set);
                            row.children().find('span.n_quantity_sisa').text(obj.n_quantity_sisa);
                            row.children().find('a.btn.btn-sm').remove();

                            /** jika id sudah ada, update qty saja */
                            if (row && row.length >= 1) {
                                // nothing
                            } else {
                                let newRow = $(
                                    `<tr data-key="material" data-id="${obj.id_material}" data-id_fccutting_material="${obj.id}" data-id_product_wip="${idProductWIP}">
                                        <td style="text-align: center;"><span class="no"></span></td>
                                        <td>${obj.i_material}</td>
                                        <td>${obj.e_material_name}</td>
                                        <td style="text-align: center;">${obj.e_satuan_name}</td>
                                        <td>${obj.e_bagian}</td>
                                        <td style="text-align: right;"><span class="v_gelar">${obj.v_gelar}</span></td>
                                        <td style="text-align: right;"><span class="v_set">${obj.v_set}</span></td>
                                        <td style="text-align: right;"><span class="n_quantity">${obj.n_quantity}</span></td>
                                        <td style="text-align: right;"><span class="n_quantity_sisa">${obj.n_quantity_sisa}</span></td>
                                        <td colspan="2"><span class="stb_material"></span></td>
                                    </tr>`);
                                $(newRow).insertAfter($(`#table-detail tr[data-id="${idProductWIP}"]`).next());
                            }
                        })

                        restartNumber();
                    }

                },
                function(error) {
                    /* code if some error */
                    new swal('Error :) '. error);
                }
            );
        }

        // confirmation
        Swal.fire({
            title: "Loading Data...",
            html: '<div id="swal-content"><div class="loading">Loading...</div></div>',
            allowOutsideClick: false,
            showCancelButton: true,
            confirmButtonText: "Confirm",
            cancelButtonText: "Cancel",
            didOpen: () => {
                $(".swal2-popup").css("width", "600px"); 
                Swal.showLoading();
                $.ajax({
                    url: '<?= base_url($folder . '/cform/replace_data_cutting_get_source'); ?>',
                    method: "POST",
                    data: { 
                        'id_document': $('#id').val(),
                        'id_product_wip': idProductWIP,
                        'key': key,
                        'value': value,
                        'v_gelar': v_gelar,
                        'v_set': v_set
                    }, 
                    success: function (response) {
                        const resp = JSON.parse(response);
                        const product = resp?.data?.product;
                        const fccutting = resp?.data?.fc_cutting;
                        const redaksi = resp?.data?.redaksi;

                        Swal.update({
                            title: `Konfirmasi Ganti Material Forecast Cutting ${product.i_product_wip} ${product.e_color_name} ${product.e_size_name}`, // Change title on success
                        });

                        let content = Swal.getHtmlContainer().querySelector("#swal-content");
                        // create table
                        const buildTableRedaksi = (params, title) => {
                            let table = 
                            `<div><h5 class="text-center">Pilih material pengganti</h5></div>
                            <table id="table-redaksi" class="table table-bordered color-table success-table table-bordered" border="1" cellspacing="0" cellpadding="5">
                                <thead>
                                    <tr>
                                        <th colspan="${(title.toLowerCase() == 'redaksi') ? 8 : 7}" class="text-center">${title}</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Kode</th>
                                        <th class="text-center">Material</th>
                                        <th class="text-center">Satuan</th>
                                        <th class="text-center">P Gelar</th>
                                        <th class="text-center">V Set</th>
                                        <th class="text-center">#</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${params.map((obj, index) => `
                                        <tr>
                                            <td class="text-center">${index + 1}
                                                <input type="hidden" name="id_material_new" id="id_material_new${index}" value="${obj.id_material}" />
                                            </td>
                                            <td class="text-left">${obj.i_material}</td>
                                            <td class="text-left">${obj.e_material_name}</td>
                                            <td class="text-left">${obj.e_satuan_name}</td>
                                            <td class="text-right">${obj.v_gelar}
                                                <input type="hidden" name="v_gelar_new" id="v_gelar_new${index}" value="${obj.v_gelar}" />
                                            </td>
                                            <td class="text-right">${obj.v_set}
                                                <input type="hidden" name="v_set_new" id="v_set_new${index}" value="${obj.v_set}" />
                                            </td>
                                            <td><input type="checkbox" name="cb" id="cb${index}" class="cb-replace"/></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                            <p class="text-left text-danger font-italic">*Menampilkan material (sesuai redaksi) yang belum ada di dokumen forecast cutting.</p>`;

                            return table;
                        }

                        const buildTableFccutting = (params, title) => {
                            let quantitySisa = 0;
                            let table = 
                            `<div><h5 class="text-center">Material awal</h5></div>
                            <table id="table-fccutting" class="table table-bordered color-table danger-table table-bordered" border="1" cellspacing="0" cellpadding="5">
                                <thead>
                                    <tr>
                                        <th colspan="8" class="text-center">${title}</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Kode</th>
                                        <th class="text-center">Material</th>
                                        <th class="text-center">Satuan</th>
                                        <th class="text-center">P Gelar</th>
                                        <th class="text-center">V Set</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${params.map((obj, index) => `
                                        <tr>
                                            <td class="text-center">${index + 1}</td>
                                            <td class="text-left">${obj.i_material}</td>
                                            <td class="text-left">${obj.e_material_name}</td>
                                            <td class="text-left">${obj.e_satuan_name}</td>
                                            <td class="text-right">${obj.v_gelar}</td>
                                            <td class="text-right">${obj.v_set}</td>
                                            <td class="text-right">${obj.n_quantity}</td>
                                            <td class="text-right">${obj.n_quantity_sisa}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                            <p class="text-left text-danger font-italic">*Sisa quantity akan dialihkan ke material pengganti.</p>`;

                            return table;
                        }

                        const html = `
                            <div class="row">
                                <div class="col-12 mb-4">${buildTableFccutting(fccutting, 'FC Cutting')}</div>
                                <div class="col-12">${buildTableRedaksi(redaksi, 'Redaksi')}
                                </div>
                            </div>
                        `;

                        content.innerHTML = html; // Replace loading with response data
                        Swal.hideLoading();
                    },
                    error: function () {
                        let content = Swal.getHtmlContainer().querySelector("#swal-content");
                        content.innerHTML = "<p>Error fetching data</p>";
                        Swal.hideLoading();
                    }
                });

                /** fungsi checkbox */
                $(document).on('change', '.cb-replace', function() {
                    $('#table-redaksi tbody input[type="checkbox"]').each(function() {
                        if ($(this).is(':checked')) {
                            $(this).prop('checked', false)
                        }
                    });

                    $(this).prop('checked', true);
                })
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // ✅ User clicked "Confirm" - Execute action here
                let idMaterialNew, vGelarNew, vSetNew;

                /** checkbox validation */
                let cbCount = 0;
                let isValid = false;
                $('#table-redaksi tbody input[type="checkbox"]').each(function() {
                    if ($(this).is(':checked')) {
                        isValid = true;
                        cbCount ++;
                        idMaterialNew = $(this).closest('tr').children().find('input[name*="id_material_new"]').val();
                        vGelarNew = $(this).closest('tr').children().find('input[name*="v_gelar_new"]').val();
                        vSetNew = $(this).closest('tr').children().find('input[name*="v_set_new"]').val();
                    }
                });

                if (cbCount != 1) {
                    console.log('count checkbox error', cbCount);
                    isValid = false;
                }

                if (!isValid) {
                    new swal('Pilih 1 item material pengganti!');
                    return false;
                }

                console.log(vGelarNew, vSetNew);

                if (idMaterialNew == null || vGelarNew == null || vSetNew == null) {
                    new swal('Material pengganti tidak valid');
                    return false;
                }               

                execute(idMaterialNew, vGelarNew, vSetNew);
            }
        });

        
    }//end refreshDataCutting

</script>