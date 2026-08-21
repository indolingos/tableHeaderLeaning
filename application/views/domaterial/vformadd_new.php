<!-- <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form>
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
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-4">Area</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <div class="col-sm-3">
                                <select name="ibagian" required="" id="ibagian" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <?php $selected = ($row->i_bagian == 'BB001') ? 'selected' : ''; ?>
                                            <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <select name="iarea" id="iarea" class="form-control select2"></select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id">
                                    <input type="text" name="isj" id="isj" required="" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <?php /*
                                    <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span>
                                    */ ?>
                                </div>
                                <?php /*
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                */ ?>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" required="" name="ddocument" class="form-control input-sm" value="<?= date("d-m-Y"); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4">Customer</label>
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-2">Tanggal Referensi</label>
                            <label class="col-md-3">Keterangan</label>
                            <div class="col-sm-4">
                                <select name="icustomer" id="icustomer" class="form-control select2">
                                </select>
                                <input type="hidden" id="ncustop" name="ncustop" class="form-control" value="" readonly>
                                <input type="hidden" id="idharga" name="idharga" class="form-control" value="" readonly>
                                <input type="hidden" id="ecustomer" name="ecustomer" class="form-control" value="" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="ireferensi" id="ireferensi" class="form-control select2">
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="" readonly>
                            </div>
                            <div class="col-sm-3">
                                <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi Keterangan Jika Ada!"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-offset-5 col-sm-10">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <span class="notekode"><b>Note : </b></span><br>
                                <span class="notekode">* Tanggal Dokument tidak boleh lebih kecil dari tanggal Referensi.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <input type="hidden" id="f_jasa" name="f_jasa" value="f">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0">Detail Barang</h3>
            <div class="m-b-0">
            </div>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center" width="8%;">Kode</th>
                            <th class="text-center" width="30%;">Nama Barang</th>
                            <th class="text-center" width="8%;">Warna</th>
                            <th class="text-center" width="8%;">Size</th>
                            <th class="text-center" width="8%;">Stock</th>
                            <th class="text-center" width="8%;">Stock Outstanding</th>
                            <th class="text-center" width="8%;">Qty SPB</th>
                            <th class="text-center" width="8%;">Qty SJ</th>
                            <th>Barcode</th>
                            <th class="text-center" width="20%;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="0">

    <!-- Modal -->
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

                    <table id="tableBarcode_sjmaterial_add_new" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
    <!-- End Modal -->
</form>

<script>
    $(document).ready(function() {

        $('.select2').select2();
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendar3MaxDate('.date', 0, 0, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendar3MaxDate('.date', 0, 0, maxDateTransaksi, false);
        });
        // showCalendar3('.date',0,0,<?= date_closing($folder); ?>);

        number();

        $('#iarea').select2({
            placeholder: 'Pilih Area',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/area/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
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
        }).change(function(event) {
            $("#tabledatax tbody tr").remove();
            $("#jml").val(0);
            $("#icustomer").val("");
            $("#ireferensi").val("");
            $("#dreferensi").val("");
            $("#icustomer").html("");
            $("#ireferensi").html("");
            $("#dreferensi").html("");
        });

        $('#icustomer').select2({
            placeholder: 'Pilih Customer',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/customer/'); ?>',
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
                cache: false
            }
        }).change(function(event) {
            $("#tabledatax tbody tr").remove();
            $("#jml").val(0);
            $("#ireferensi").val("");
            $("#dreferensi").val("");
            $("#ireferensi").html("");
            $("#dreferensi").html("");
        });

        $('#ireferensi').select2({
            placeholder: 'Cari No Referensi',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/referensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        icustomer: $('#icustomer').val(),
                        iarea: $('#iarea').val(),
                        ibagian: $('#ibagian').val()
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

    $('#ibagian, #iarea, #ddocument').change(function(event) {
        number();
    });

    $('#ibagian').on('change', function() {
        $('#ireferensi').html('');
    })

    $("#isj").keyup(function() {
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
            $("#isj").attr("readonly", false);
        } else {
            $("#isj").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'iarea': $('#iarea').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#isj').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("#ireferensi").change(function() {
        $("#ireferensi").val($(this).val());
        $("#tabledatax tbody tr").remove();
        $("#jml").val(0);
        $.ajax({
            type: "post",
            data: {
                'id': $(this).val(),
                'd_document': $('#ddocument').val(),
                'i_customer': $('#icustomer').val(),
                'i_bagian': $('#ibagian').val()
            },
            url: '<?= base_url($folder . '/cform/getdetailrefeks'); ?>',
            dataType: "json",
            success: function(data) {
                var dreferensi = data['head']['d_document'];
                var ncustop = data['head']['n_customer_toplength'];
                $('#dreferensi').val(dreferensi);
                $('#ncustop').val(ncustop);
                $('#idharga').val(data['head']['id_harga_kode']);
                $('#f_jasa').val(data['head']['f_jasa']);
                $('#ecustomer').val(data['head']['e_customer_name']);
                $('#tabledatax').attr('hidden', false);
                $('#jml').val(data['detail'].length);
                for (let a = 0; a < data['detail'].length; a++) {
                    var no = $('#tabledatax tbody tr').length + 1;
                    var cols = "";

                    let buttonBarcode = '';
                    let readonly = '';
                    let valueQtySJ = data['detail'][a]['n_do'];
                    if (data['detail'][a]['f_barcode_roll'] == 't') {
                        buttonBarcode = `<a href="javascript:void(0)" class="btn-generate btn btn-info p-2" onclick="generateModalBarcode(${no})"><i class="ti-layout-grid2"> Barcode</i></a>`;
                        readonly = 'readonly';
                        valueQtySJ = 0;
                    }

                    var newRow = $("<tr>");
                    let eSizeRemark = data['detail'][a]['e_size_remark'] ?? "-";

                    cols += '<td style="text-align: center">' + no + '</td>';
                    cols += '<td style="text-align: center"><input hidden readonly id="idproduct' + no + '" name="idproduct[]" value="' + data['detail'][a]['id_product'] + '"><input class="form-control input-sm" readonly id="iproduct' + no + '" name="iproduct' + no + '" value="' + data['detail'][a]['i_product_base'] + '"></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="eproduct' + no + '" name="eproduct' + no + '" value="' + data['detail'][a]['e_product_basename'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="ecolor' + no + '" name="ecolor' + no + '" value="' + data['detail'][a]['e_color_name'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-center input-sm" id="e_size_remark' + no + '" name="e_size_remark' + no + '" value="' + eSizeRemark + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nsaldo' + no + '" name="nsaldo' + no + '" value="' + data['detail'][a]['n_stock'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nsaldo_outstanding' + no + '" name="nsaldo_outstanding' + no + '" value="' + data['detail'][a]['n_stock_outstanding'] + '" readonly></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nquantityspb' + no + '" name="nquantityspb[]" value="' + data['detail'][a]['n_quantity'] + '" readonly></td>';
                    cols += '<td hidden><input class="form-control text-right input-sm" readonly id="sisa' + no + '" name="sisa[]" value="' + data['detail'][a]['n_quantity_sisa'] + '"></td>';
                    cols += '<td><input ' + readonly + ' class="form-control text-right input-sm inputitem" autocomplete="off" id="nquantity' + no + '" name="nquantity[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="' + valueQtySJ + '" onkeyup="ceksaldo(' + no + '); angkahungkul(this);"></td>';
                    cols += `<td>${buttonBarcode}</td>`;
                    cols += '<td><input class="form-control input-sm" id="edesc' + no + '" placeholder="Isi Keterangan Jika Ada!" name="edesc[]" value=""></td>';
                    cols += '<input type = "hidden" name="vprice[]" value="' + data['detail'][a]['v_price'] + '">';
                    cols += '<input type = "hidden" name="ndiskon1[]" value="' + data['detail'][a]['n_diskon1'] + '">';
                    cols += '<input type = "hidden" name="ndiskon2[]" value="' + data['detail'][a]['n_diskon2'] + '">';
                    cols += '<input type = "hidden" name="ndiskon3[]" value="' + data['detail'][a]['n_diskon3'] + '">';
                    cols += '<input type = "hidden" name="vdiskonplus[]" value="' + data['detail'][a]['v_diskon_tambahan'] + '">';
                    cols += '<input type = "hidden" id="id_material' + no + '" value="' + data['detail'][a]['id_material_jual'] + '">';
                    newRow.append(cols);
                    $("#tabledatax").append(newRow);
                }
                maxi();
            },
            error: function() {
                swal('Data kosong :)');
            }
        });
    });

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    function ceksaldo(i) {
        let isJasa = $('#f_jasa').val() ?? 'f';

        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Permintaan = ' + $('#sisa' + i).val() + '!!!', 'error');
            set_qty(i);
        } else {
            if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#nsaldo' + i).val()) &&
                (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f')
            ) {
                swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Saldo = ' + $('#nsaldo' + i).val() + '!!!', 'error');
                set_qty(i);
            }
        }
    }

    function set_qty(i) {
        if (parseFloat($('#nsaldo' + i).val()) >= parseFloat($('#sisa' + i).val())) {
            $('#nquantity' + i).val($('#sisa' + i).val());
        } else if (parseFloat($('#nsaldo' + i).val()) < parseFloat($('#sisa' + i).val())) {
            $('#nquantity' + i).val($('#nsaldo' + i).val());
        } else {
            $('#nquantity' + i).val(0);
        }
    }

    function maxi() {
        /* $('#ddocument').datepicker('destroy');
        $('#ddocument').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('dreferensi').value,
        }); */
    }

    /* $('#ddocument').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('dreferensi').value,
    }); */

    $("#submitx").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#ireferensi').val() != '' || $('#ireferensi').val() != null)) {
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
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#ireferensi').val() != '' || $('#ireferensi').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {

                // Masukkan barcodeDataPerRow ke hidden input sebelum submit
                $("#barcode_json").remove(); // hapus kalau sudah ada
                $('<input>').attr({
                    type: 'hidden',
                    id: 'barcode_json',
                    name: 'barcode_json',
                    value: JSON.stringify(barcodeDataPerRow)
                }).appendTo('form');

                swal({
                    title: "Simpan Data Ini?",
                    text: "Anda Dapat Membatalkannya Nanti",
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
                                swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                                $("input").attr("disabled", true);
                                $("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("hidden", false);
                            } else if (data.sukses == 'ada') {
                                swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                            } else {
                                swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Disimpan :(", "error");
                            }
                        },
                        error: function() {
                            swal("Maaf", "Data Gagal Disimpan :(", "error");
                        }
                    });
                });
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });

    /** BARCODE */
    let barcodeDataPerRow = {};
    let barcodeDigunakan = {};
    let currentRow = null;

    // $('.btn-generate').click(function() {
    function generateModalBarcode(no) {

        currentRow = no;
        let barisItem = $(`#idproduct${currentRow}`).closest('tr');

        var kebutuhan = barisItem.find('input[id^="nquantityspb"]').val();
        $('#kebutuhan').text(round(kebutuhan, 3));

        let idproduct = $(`#idproduct${currentRow}`).val();

        // Kalau ada data barcode di row ini, kosongkan tabel terus render ulang
        $('#tableBarcode_sjmaterial_add_new tbody').empty();
        if (barcodeDataPerRow[idproduct]) {
            barcodeDataPerRow[idproduct].forEach((item, index) => {
                appendBarcodeRow(item);
            });
        }

        hitungTotal();

        $('#modalGenerateBarcode').modal('show');
    };

    $('.btn-search-barcode').on('click', function() {
        let kodebarcode = $('#kodebarcode').val();
        let id_material = $(`#id_material${currentRow}`).val();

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
                kodebarcode: $('#kodebarcode').val()
            },
            success: function(response) {

                if (response) {
                    // jika kode barcode yang dicari memiliki material yang sama dengan item yang dipilih maka render, jika tidak maka tidak dapat ditambahkan
                    if (response.id_material_barcode == id_material) {
                        renderBarcodeRows(response);
                    } else {
                        swal("Maaf :(", "Kode Barcode tidak sesuai Dengan Material.", "error");
                    }
                } else {
                    swal("Maaf :(", "Barcode tidak ditemukan.", "error");
                }

                $('#kodebarcode').val('');

            },
            error: function() {
                console.log('gagal');
            }
        });
    });

    function renderBarcodeRows(data) {
        let kodebarcode = $('#kodebarcode').val();
        let idproduct = $(`#idproduct${currentRow}`).val();

        /** Cek Barcode Sudah ada atau Belum */
        if (barcodeDataPerRow[idproduct] && barcodeDataPerRow[idproduct].some(b => b.kodebarcode === kodebarcode)) {
            swal("Maaf :(", "Barcode Sudah Ditambahkan Sebelumnya.", "error");
            return false;
        }

        // Simpan ke array row saat ini
        if (!barcodeDataPerRow[idproduct]) {
            barcodeDataPerRow[idproduct] = [];
        }

        barcodeDataPerRow[idproduct].push({
            id: data.id,
            kodebarcode: kodebarcode,
            id_material_barcode: data.id_material_barcode,
            n_qty_prod: data.n_qty_prod,
            e_satuan_name: data.e_satuan_name,
            sisa: data.sisa,
            n_quantity_barcode: 0
        });

        // render ulang isi tabel
        $('#tableBarcode_sjmaterial_add_new tbody').empty();
        barcodeDataPerRow[idproduct].forEach((item, index) => {
            appendBarcodeRow(item);
        });

        hitungTotal();
    }

    function appendBarcodeRow(item) {
        let no = $('#tableBarcode_sjmaterial_add_new tbody tr').length + 1;

        // hitung sisa dengan barcode digunakan
        let used = barcodeDigunakan[item.kodebarcode] || 0;

        let currentQty = parseFloat(item.n_quantity_barcode) || 0;
        let sisaBarcode = item.sisa - (used - currentQty);

        let i = $("#tableBarcode_sjmaterial_add_new tbody tr").length;
        i++;

        let rowBarcode = $(`
            <tr id="tr${no}">
                <td class="text-center"><spanx id="snum${i}">${no}</spanx></td>
                <td>
                    <input class="form-control input-sm" type="hidden" id="idbarcode${i}" value="${item.id}" readonly>
                    <input class="form-control input-sm" type="text" id="kodebarcode_table${i}" value="${item.kodebarcode}" readonly>
                </td>
                <td><input class="form-control input-sm" type="text" id="id_material_barcode${i}" value="${item.id_material_barcode}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="n_qty_prod${i}" value="${item.n_qty_prod}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="e_satuan_name${i}" value="${item.e_satuan_name}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="sisa${i}" value="${round(sisaBarcode,3)}" readonly></td>
                <td><input class="form-control input-sm" type="text" id="n_quantity_barcode${i}" value="${item.n_quantity_barcode}" oninput="this.value = this.value.replace(/[^0-9.]/g, '');" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                <td class="text-center"><button type="button" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
            </tr>
        `);

        $("#tableBarcode_sjmaterial_add_new tbody").append(rowBarcode);

        rowBarcode.find(".ibtnDel").click(function() {
            let idproduct = $(`#idproduct${currentRow}`).val();

            let idx = barcodeDataPerRow[idproduct].indexOf(item);
            if (idx > -1) {
                barcodeDataPerRow[idproduct].splice(idx, 1);
            }

            $(this).closest("tr").remove();
            del();
            hitungTotal();
        });
    }

    $('#tableBarcode_sjmaterial_add_new').on('input', '[id^="n_quantity_barcode"]', function() {
        let row = $(this).closest('tr');
        let kebutuhan = parseFloat($('#kebutuhan').text()) || 0;

        // update data ke memory (barcodeDataPerRow)
        let kode = row.find('[id^="kodebarcode_table"]').val();
        let val = parseFloat($(this).val()) || 0;

        let idproduct = $(`#idproduct${currentRow}`).val();

        if (currentRow !== null) {
            // cari item barcode di array berdasarkan kode
            let item = barcodeDataPerRow[idproduct].find(x => x.kodebarcode === kode);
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
        $('#tableBarcode_sjmaterial_add_new tbody tr').each(function() {
            let val = parseFloat($(this).find('[id^="n_quantity_barcode"]').val()) || 0;
            sum += val;
        });

        let this_val = parseFloat($(this).val());
        let sisa = parseFloat(row.find('[id^="sisa"]').val());

        if (this_val > sisa) {
            swal("Maaf :(", "Kuantitas Melebihi Sisa Tersedia.", "error");
            $(this).val(sisa);
        }

        $('#terpenuhi').text(round(sum, 3));

        // Jika minus buat 0 saja
        let blm_terpenuhi = kebutuhan - sum;
        if (blm_terpenuhi < 0) {
            blm_terpenuhi = 0;
        }
        $('#blm_terpenuhi').text(round(blm_terpenuhi, 3));
    });

    $('#modalGenerateBarcode').on('hide.bs.modal', function() {
        if (currentRow === null) {
            swal("Error", "Sistem Bingung :')", "error");
            return false;
        }

        let totalBarcode = 0;
        $('#tableBarcode_sjmaterial_add_new tbody tr').each(function() {
            let val = parseFloat($(this).find('[id^="n_quantity_barcode"]').val()) || 0;
            totalBarcode += val;
        });

        let nquantityspb = $('#nquantityspb' + currentRow).val();
        let nsaldo = $('#nsaldo' + currentRow).val();

        if (totalBarcode > nquantityspb) {
            swal("Error", "Kuantitas Pemenuhan Melebihi Kuantitas Kebutuhan/Permintaan SPB.", "error");
            hitungTotal();
            return false;
        }

        if (totalBarcode > nsaldo) {
            swal("Error", "Kuantitas Pemenuhan Melebihi Kuantitas Stock Tersedia.", "error");
            hitungTotal();
            return false;
        }

        $('#nquantity' + currentRow).val(round(totalBarcode, 3));
        $('#tableBarcode_sjmaterial_add_new tbody').empty();
    });

    function hitungTotal() {
        let kebutuhan = parseFloat($('#nquantityspb').text()) || 0;
        let sum = 0;

        let idproduct = $(`#idproduct${currentRow}`).val();

        if (barcodeDataPerRow[idproduct]) {
            barcodeDataPerRow[idproduct].forEach(item => {
                sum += parseFloat(item.n_quantity_barcode) || 0;
            });
        }

        $('#terpenuhi').text(round(sum, 3));
        let blm = kebutuhan - sum;
        if (blm < 0) blm = 0;
        $('#blm_terpenuhi').text(round(blm, 3));
    }

    function del() {
        $('#tableBarcode_sjmaterial_add_new tbody tr').each(function(index) {
            $(this).find('spanx').text(index + 1);
        });
    }

    function round(num, dec) {
        return Math.round(num * Math.pow(10, dec)) / Math.pow(10, dec);
    }
</script>