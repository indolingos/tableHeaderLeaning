<!-- <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form id="formsj">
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
                                        /** default sebagai gudang pusat */
                                        foreach ($bagian as $row) : ?>
                                            <?php $is_selected = ($row->i_bagian == 'GDJD05') ? 'selected' : ''; ?>
                                            <option value="<?= $row->i_bagian; ?>" <?= $is_selected ?>>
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
                                    <!-- <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span> -->
                                </div>
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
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
                                <input type="hidden" id="fjasa" name="fjasa" class="form-control" value="" readonly>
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

                        <?php /** Testing RFID support */ ?>
                        <?php if ($is_rfid) { ?>
                            <div class="form-group row">
                                <div class="col-sm-offset-5 col-sm-10">
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                                    <button type="button" id="send-rfid" hidden="true" class="btn btn-warning btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send (RFID)</button>
                                </div>
                            </div>

                        <?php } else { ?>
                            <div class="form-group row">
                                <div class="col-sm-offset-5 col-sm-10">
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                                </div>
                            </div>

                        <?php } ?>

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
        <div class="col-sm-12">
            <!-- SCAN -->
            <div class="form-group" class="form-scan" style="margin-left: 5px;">
                <div class="row">
                    <label class="col-md-2">
                        <input type="radio" name="option_scan" value="add" checked> Add
                    </label>

                    <label class="col-md-2">
                        <input type="radio" name="option_scan" value="remove"> Remove
                    </label>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" name="i_scan" id="i_scan" class="form-control form-sm" placeholder="Kode RFID" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="list-barcode" class="fcbtn btn btn-block btn-info btn-1d">
                            <i class="fa fa-eye" style="margin-right: 8px;"></i>Detail Barcode
                        </button>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="proses-barcode" class="fcbtn btn btn-block btn-success btn-1d">
                            <i class="fa fa-refresh" style="margin-right: 8px;"></i>Proses Barcode
                        </button>
                    </div>
                </div>
            </div>
            <!-- END SCAN -->
        </div>
        <div class="col-sm-12">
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
                            <th class="text-center" width="3%;">Barcode</th>
                            <th class="text-center" width="8%;">Kode</th>
                            <th class="text-center" width="30%;">Nama Barang</th>
                            <th class="text-center" width="10%;">Warna</th>
                            <th class="text-center" width="7%;">Size</th>
                            <th class="text-center" width="5%;">FC</th>
                            <th class="text-center" width="5%;">Stock</th>
                            <th class="text-center" width="5%;">Stock<br> Outstanding</th>
                            <th class="text-center" width="5%;">Qty SPB</th>
                            <th class="text-center" width="5%;">Qty SJ</th>
                            <th class="text-center" width="14%;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="0">
</form>

<!-- Modal -->
<div class="modal" id="modalBarcode" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>List Barcode</b></h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="10%">No</th>
                                <th class="text-center" width="80%">Barcode</th>
                                <th class="text-center" width="10%">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tableBarcode">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        // $('#isj').mask('SS-0000-000000S');
        $('.select2').select2();
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendar3MaxDate('.date', 0, 0, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendar3MaxDate('.date', 0, 0, maxDateTransaksi, false);
        });
        // showCalendar3('.date',0,0,<?= date_closing($folder) ?>);
        // showCalendar3('.date');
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

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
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

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    });*/

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto, "', '" . $i_supplier_group; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto, "', '" . $i_supplier_group; ?>');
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
                'i_bagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/getdetailrefeks_scan'); ?>',
            dataType: "json",
            success: function(data) {
                var dreferensi = data['head']['d_document'];
                var ncustop = data['head']['n_customer_toplength'];
                $('#dreferensi').val(dreferensi);
                $('#ncustop').val(ncustop);
                $('#idharga').val(data['head']['id_harga_kode']);
                $('#fjasa').val(data['head']['f_jasa']);
                $('#ecustomer').val(data['head']['e_customer_name']);
                $('#tabledatax').attr('hidden', false);
                $('#jml').val(data['detail'].length);
                for (let a = 0; a < data['detail'].length; a++) {
                    let defaultQuantity = parseFloat(data['detail'][a]['n_do']);
                    /* > dari SPB*/
                    if (defaultQuantity > parseFloat(data['detail'][a]['n_quantity'])) {
                        defaultQuantity = parseFloat(data['detail'][a]['n_quantity']);
                    }
                    /* > dari stock */
                    if (defaultQuantity > parseFloat(data['detail'][a]['n_stock'])) {
                        defaultQuantity = parseFloat(data['detail'][a]['n_stock']);
                    }
                    /* handle minus */
                    if (isNaN(defaultQuantity) || defaultQuantity < 0) {
                        defaultQuantity = 0;
                    }

                    if (isNaN(data['detail'][a]['n_stock_outstanding']) || parseFloat(data['detail'][a]['n_stock_outstanding']) < 0) {
                        data['detail'][a]['n_stock_outstanding'] = 0;
                    }

                    if (isNaN(data['detail'][a]['n_stock']) || parseFloat(data['detail'][a]['n_stock']) < 0) {
                        data['detail'][a]['n_stock'] = 0;
                    }

                    let scanBarcode = '';
                    let qty_sj = defaultQuantity;
                    if (data['detail'][a]['scan_barcode'] != null) {
                        qty_sj = 0;
                        scanBarcode = 'readonly';
                    }

                    var no = $('#tabledatax tbody tr').length + 1;
                    var cols = "";
                    var newRow = $("<tr>");
                    cols += '<td style="text-align: center">' + no + '</td>';
                    cols += '<td class="text-center"><i class="ti-layout-grid2 mr-2 fa-lg text-info" id="detailbarcode" style="font-size:20px; cursor:pointer;" data-id="' + data['detail'][a]['id_product'] + '"></i></td>';
                    cols += '<td style="text-align: center"><input hidden readonly id="idproduct' + no + '" name="idproduct[]" value="' + data['detail'][a]['id_product'] + '"><input class="form-control input-sm" readonly id="iproduct' + no + '" name="iproduct' + no + '" value="' + data['detail'][a]['i_product_base'] + '" tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="eproduct' + no + '" name="eproduct' + no + '" value="' + data['detail'][a]['e_product_basename'] + '" readonly tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="ecolor' + no + '" name="ecolor' + no + '" value="' + data['detail'][a]['e_color_name'] + '" readonly tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control input-sm" id="e_size_remark' + no + '" name="e_size_remark' + no + '" value="' + data['detail'][a]['e_size_remark'] + '" readonly tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="fc' + no + '" name="fc' + no + '" value="' + data['detail'][a]['n_quantity_fc'] + '" readonly tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nsaldo' + no + '" name="nsaldo' + no + '" value="' + data['detail'][a]['n_stock'] + '" readonly tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nsaldo_outstanding' + no + '" name="nsaldo_outstanding' + no + '" value="' + data['detail'][a]['n_stock_outstanding'] + '" readonly tabindex="-1"></td>';
                    cols += '<td><input type="text" class="form-control text-right input-sm" id="nquantityspb' + no + '" name="nquantityspb[]" value="' + data['detail'][a]['n_quantity'] + '" readonly tabindex="-1"></td>';
                    cols += '<td hidden><input class="form-control text-right input-sm" readonly id="sisa' + no + '" name="sisa[]" value="' + data['detail'][a]['n_quantity_sisa'] + '"></td>';
                    cols += '<td><input class="form-control text-right input-sm inputitem" autocomplete="off" ' + scanBarcode + ' id="nquantity' + no + '" name="nquantity[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="' + qty_sj + '" onkeyup="ceksaldo(' + no + '); angkahungkul(this);"></td>';
                    cols += '<td><input class="form-control input-sm" id="edesc' + no + '" placeholder="Isi Keterangan Jika Ada!" name="edesc[]" value=""></td>';
                    cols += '<input type = "hidden" name="vprice[]" value="' + data['detail'][a]['v_price'] + '">';
                    cols += '<input type = "hidden" name="ndiskon1[]" value="' + data['detail'][a]['n_diskon1'] + '">';
                    cols += '<input type = "hidden" name="ndiskon2[]" value="' + data['detail'][a]['n_diskon2'] + '">';
                    cols += '<input type = "hidden" name="ndiskon3[]" value="' + data['detail'][a]['n_diskon3'] + '">';
                    cols += '<input type = "hidden" name="vdiskonplus[]" value="' + data['detail'][a]['v_diskon_tambahan'] + '">';
                    cols += '<input type = "hidden" name="f_jasa[]" value="' + data['detail'][a]['f_jasa'] + '" id="f_jasa' + no + '">';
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

    /** SCAN BARCODE */
    let barcodeArray = [];
    let processedBarcode = [];

    $("#i_scan").on("keydown", function(event) {
        if (event.key === "Enter") {
            event.preventDefault();
            let scanValue = $(this).val().trim();
            let action = $("input[name='option_scan']:checked").val(); // Cek radio button add / remove

            if (scanValue) {
                if (action === "add") {
                    if (!barcodeArray.includes(scanValue)) {
                        barcodeArray.push(scanValue);
                        console.log("Barcode Ditambahkan:", barcodeArray);
                    } else {
                        console.log("Barcode sudah ada dalam array!");
                    }

                } else if (action === "remove") {
                    let index = barcodeArray.indexOf(scanValue);
                    if (index !== -1) {
                        barcodeArray.splice(index, 1);
                        console.log("Barcode Dihapus:", barcodeArray);
                    } else {
                        console.log("Barcode tidak ditemukan dalam array!");
                    }

                }
            }

            $(this).val(""); // Kosongkan input setelah Enter
        }
    });

    $('#list-barcode').on('click', function() {
        console.log(processedBarcode);

        $("#tableBarcode").empty();

        if (barcodeArray.length > 0) {
            barcodeArray.forEach((barcode, index) => {
                let status = "Perlu Proses";

                let cek = processedBarcode.find(item => item.barcode === barcode);
                if (cek) {
                    status = cek.f_valid === 't' ? "Valid" : "Invalid";
                }

                $("#tableBarcode").append(`
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${barcode}</td>
                        <td class="text-center">${status}</td>
                    </tr>
                `);
            });
        } else {
            $("#tableBarcode").append(`
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data barcode</td>
                </tr>
            `);
        }

        $("#modalBarcode").modal("show");
    });

    $("#proses-barcode").on("click", function() {
        if ($('#ireferensi').val()) {

            let rowTable = $('#tabledatax tbody tr').length;
            if (rowTable > 0) {
                let idProducts = [];

                // Ambil Semua ID Product yang ada ditabel
                $('#tabledatax').find('input[name="idproduct[]"]').each(function() {
                    idProducts.push($(this).val());
                });

                $.ajax({
                    url: '<?= base_url($folder . '/cform/getProductBarcode'); ?>',
                    type: "POST",
                    data: {
                        list_product: idProducts
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log(response);
                        if (response.status == true) {
                            processedBarcode = [];
                            let barcodePerProduct = {};

                            barcodeArray.forEach((barcode) => {

                                // Cari apakah barcode ini ada di response
                                let match = response.data.find(item => item.i_barcode === barcode);

                                // jika barcode ada didalam hasil response maka statusnya valid atau true
                                if (match) {
                                    processedBarcode.push({
                                        barcode: barcode,
                                        id_product_base: match.id_product_base,
                                        f_valid: 't'
                                    });

                                    // Hitung per id_product_base
                                    if (barcodePerProduct[match.id_product_base]) {
                                        barcodePerProduct[match.id_product_base]++;
                                    } else {
                                        barcodePerProduct[match.id_product_base] = 1;
                                    }

                                } else {
                                    // jika barcode ada didalam hasil response maka statusnya invalid atau false
                                    processedBarcode.push({
                                        barcode: barcode,
                                        id_product_base: null,
                                        f_valid: 'f'
                                    });
                                }
                            });

                            // Set nilai ke input nquantity[]
                            $('#tabledatax').find('input[name="idproduct[]"]').each(function(index) {
                                let idproduct = $(this).val();
                                let quantityInput = $('input[name="nquantity[]"]').eq(index);

                                if (barcodePerProduct[idproduct]) {
                                    quantityInput.val(barcodePerProduct[idproduct]);
                                } else {
                                    quantityInput.val(0); // tidak ada barcode yang sesuai
                                }
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                    }
                });
            } else {
                swal('Data Barang Tidak Ditemukan!');
            }
        } else {
            swal('Pilih Nomor Referensi Terlebih Dahulu!!');
        }
    });

    $(document).on("click", "#detailbarcode", function() {

        let idProduct = $(this).data("id");
        console.log(idProduct);
        console.log(processedBarcode);
        let barcodesForProduct = processedBarcode.filter(item => item.id_product_base == idProduct);

        $("#tableBarcode").empty();

        if (barcodesForProduct.length > 0) {
            barcodesForProduct.forEach((item, index) => {
                let status = item.f_valid === 't' ? "Valid" : "Invalid";
                $("#tableBarcode").append(`
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${item.barcode}</td>
                        <td class="text-center">${status}</td>
                    </tr>
                `);
            });
        } else {
            $("#tableBarcode").append(`
                <tr>
                    <td colspan="3" class="text-center">Tidak ada barcode untuk produk ini</td>
                </tr>
            `);
        }

        $("#modalBarcode").modal("show");
    });
    /** SCAN BARCODE */

    function ceksaldo(i) {
        /** ketentuan barang jasa
         * jika produk termasuk jasa/f_jasa = TRUE maka tidak cek stok, validasi nya hanya quantity SPB
         */
        let isJasa = $('#f_jasa' + i).val() ?? 'f';

        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#nquantityspb' + i).val())) {
            swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Permintaan = ' + $('#nquantityspb' + i).val() + '!!!', 'error');
            set_qty(i);
        } else if ($('#fjasa').val() == 't') {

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
        let formData = new FormData(document.getElementById('formsj'));
        formData.append("processedBarcode", JSON.stringify(processedBarcode));

        // validasi jumlah semua item > 0
        let totalQty = 0;
        for (let i = 1; i <= $('#jml').val(); i++) {
            totalQty += parseFloat($('#nquantity' + i).val());
        }

        if (isNaN(totalQty) || totalQty <= 0) {
            swal('Isi item minimal 1!');
            return false;
        }

        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#ireferensi').val() != '' || $('#ireferensi').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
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
                        data: formData,
                        url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                        dataType: "json",
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            if (data.sukses == true) {
                                $('#id').val(data.id);
                                swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                                $("input").attr("disabled", true);
                                $("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("hidden", false);
                                $("#send-rfid").attr("hidden", false);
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
                /* } else {
                    return false;
                } */
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });
</script>