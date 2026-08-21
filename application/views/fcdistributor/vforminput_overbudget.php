<style type="text/css">
    .tableFixHead {
        white-space: nowrap !important;
    }

    .form-group {
        margin-bottom: 10px !important;
    }

    .table>thead>tr>th {
        padding: 6px 6px;
    }

    .dropify-wrapper {
        height: 105px !important;
    }

    .select2-remark {
        color: #c21919;
        font-weight: bold;
        margin-right: 5px;
        animation: blink-remark 1s infinite;
    }

    @keyframes blink-remark {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.2;
        }
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Pembuat Dokumen</label>
                        <label class="col-md-3">Customer</label>
                        <label class="col-sm-3">Periode</label>
                        <!-- <label class="col-md-2">Bulan</label>
                        <label class="col-md-2">Tahun</label> -->
                        <label class="col-md-3">Kategori Forecast</label>

                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>

                        <div class="col-sm-3">
                            <select name="id_customer" id="id_customer" class="form-control select2" required="">
                                <?php if ($customer) {
                                    foreach ($customer as $row) : ?>
                                        <?php $selected = (@$select_id_customer == $row->id) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>>
                                            <?= $row->e_customer_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>

                        <div class="col-sm-3">
                            <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readnonly>
                        </div>

                        <?php /*
                        <div class="col-sm-2">
                            <select class="form-control select2" id="ibulan" name="ibulan">
                                <?php
                                $bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

                                $jlh_bln = count($bulan);
                                for ($c = 0; $c < $jlh_bln; $c += 1) {
                                    $sel = "";
                                    $i = $c + 1;
                                    if ($i <= 9) {
                                        $i = '0' . $i;
                                    }
                                    if ($i == date('m')) $sel = "selected";
                                    echo "<option value=$i $sel> $bulan[$c] </option>";
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <select class="form-control select2" name="tahun" id="tahun"></select>
                        </div>
                        */ ?>

                        <div class="col-sm-3">
                            <!-- Static kategori produksi set 1, hanya untuk Reguler -->
                            <select class="form-control select2" name="i_kategori_produksi" id="i_kategori_produksi">
                                <?php foreach ($list_kategori_produksi as $key => $value) { ?>
                                    <option value="<?= $key ?>"><?= $value ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <input type="hidden" name="f_over_budget" value="t">
                            <textarea name="e_remark" id="e_remark" placeholder="Keterangan ..." class="form-control input-sm" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus mr-2"></i>Tambah</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom ?>/<?= $dto ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class=""></i>Upload Detail <a href="#" onclick="show($folder+'/cform','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i> List Forecast Produksi</a>
            </div>
            <div class="panel-body">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Upload File (Optional)</label>
                        <label class="col-md-6 text-right notekode">Formatnya .xlsx</label>
                        <div class="col-sm-12">
                            <input type="file" id="input-file-now" name="userfile" class="dropify" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" id="upload" class="btn btn-success btn-block btn-sm">
                                <i class="fa fa-upload mr-1 mr-2"></i>Upload
                            </button>
                        </div>
                        <div class="col-md-6">
                            <?php $url_download_template = site_url('fcdistributor/cform/export_template_overbudget') ?>
                            <!-- <a href="<?= $url_download_template ?>" target="_blank"> -->
                            <a href="javascript:void(0)" onclick="download_template_overbudget('<?= $url_download_template ?>');">
                                <button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>
                                    Download Template
                                </button>
                            </a>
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
                        <th class="text-center col-1">Kategori Penjualan</th>
                        <th class="text-center col-1">Harga</th>
                        <th class="text-center col-1">Rata<sup>2</sup> OP (3 bln)</th>
                        <th class="text-center col-1">Jumlah FC</th>
                        <th class="text-center col-1">Keterangan</th>
                        <th class="text-center col-1">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <input type="hidden" name="jml" id="jml" value="0">
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>


</form>
<script>
    // GLOBAL VARIABLE
    var isPeriodeValid = false;

    $(document).ready(function() {
        $('.select2').select2();
        // fixedtable($('.table'));
        $(".table_fixed").freezeTable({
            'columnNum': 3,
            'scrollable': true,
        });
        // var min = new Date().getFullYear() - 1,
        //     max = min + 2,
        //     select = document.getElementById('tahun');

        // for (var i = min; i <= max; i++) {
        //     var opt = document.createElement('option');
        //     if (i == new Date().getFullYear()) {
        //         opt.selected = true;
        //     }
        //     opt.value = i;
        //     opt.innerHTML = i;
        //     select.appendChild(opt);
        // }
        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama Barang',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/barang/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            ibagian: $('#ibagian').val(),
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
            }).change(function(event) {
                /**
                 * Cek Barang Sudah Ada
                 * Get Harga Barang
                 */
                var kode = $(this).val().split("|");

                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if (($(this).val() == $('#idproduct' + x).val()) && (z != x)) {
                            swal("Kode barang yang dipilih sudah ada !!!!!");
                            ada = false;
                            break;
                        } else {
                            $('#e_satuan' + z).val(kode[1]);
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                } else {
                    $('#nquantity' + z).focus();
                }
            });
        }

        $("#send").click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months", // Only show years
            minDate: new Date(new Date().getFullYear(), 0), // January of minYear
            maxDate: new Date(new Date().getFullYear() - 3, 11, 31)
        }).on('change', function() {
            validasi_tambah_forecast();
        });

        $('#id_customer, #i_kategori_produksi').select2({
                placeholder: 'kategori',
                allowClear: false,
                width: "100%",
                minimumResultsForSearch: 15
            })
            .on('change', function() {
                validasi_tambah_forecast();
                // clear table items
                $('#tabledatax .ibtnDel').each(function() {
                    $(this).trigger('click');
                })
            })
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });


    $("#submit").click(function(event) {
        validasi_tambah_forecast();
        let i_kategori_produksi = $('#i_kategori_produksi').val();
        console.log(i_kategori_produksi);


        /** validasi harga > 0 */
        let isHargaValid = true;
        $('#tabledatax tbody input[id*="price"]').each(function() {
            let val = parseFloat($(this).val());
            if ((val <= 0 || isNaN(val)) /* && (i_kategori_produksi != 2 || i_kategori_produksi != '2') */ ) {
                isHargaValid = false
            }
        })
        if (!isHargaValid) {
            swal('Perhatian', 'Harga masih ada yang 0!', 'warning');
            return false;
        }

        if (!isPeriodeValid) {
            return false;
        } else {
            ada = false;
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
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
                    console.log('if form submit');
                    return true;
                } else {
                    console.log('else form submit');
                    return false;
                }
            }
        }
    })

    /**
     * After Submit
     */

    /* $("form").submit(function(event) {
        console.log('form submit');
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        // check
        const i_kategori_produksi = $('#i_kategori_produksi').val();
        if (i_kategori_produksi == '') {
            swal("Kategori belum dipilih");
        }

        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $("<tr class='d-flex'>");
        var cols = "";
        cols += `<td class="text-center col-1"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td class="col-5"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" ></select></td>`;
        cols += `<td class="col-1"><input type="text" id="category_penjualan${i}" class="form-control input-sm" readonly name="category_penjualan${i}"></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="price${i}" class="form-control text-right input-sm" autocomplete="off" name="price${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" readonly></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="rata${i}" readonly class="form-control text-right input-sm" autocomplete="off" name="rata${i}" value="0"></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="nquantity${i}" class="form-control text-right input-sm" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        cols += `<td class="col-1"><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/></td>`;
        cols += `<td class="text-center col-1"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang Jadi',
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term,
                        i_kategori_produksi: $('#i_kategori_produksi').val()
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            templateResult: function(data) {
                if (!data.id) {
                    return data.text;
                }

                // Barang normal
                if (!data.remark) {
                    return data.text;
                }

                // Barang yang mempunyai remark
                return $(
                    '<span>' +
                    data.text +
                    '<span class="select2-remark mr-2">&nbsp;<i class="fa fa-info-circle"></i>&nbsp;' +
                    data.remark +
                    '</span>' +
                    '</span>'
                );
            },
            templateSelection: function(data) {
                return data.text || data.id;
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
                        tahun: $('#tahun').val(),
                        bulan: $('#ibulan').val(),
                        id_customer: $('#id_customer').val()
                    },
                    url: '<?= base_url($folder . '/cform/get_product_detail/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        console.log(data[0]['v_unitprice']);
                        $('#category_penjualan' + z).val(data[0]['e_class_name']);
                        if (parseFloat(data[0]['v_unitprice']) > 0) {
                            $('#price' + z).val(data[0]['v_unitprice']);
                        }
                        if (parseFloat(data[0]['n_rata2']) > 0) {
                            $('#rata' + z).val(data[0]['n_rata2']);
                        }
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

    function sumo() {
        // var qty = $("#nquantity"+id).val();
        var jml = $("#jml").val();
        var sumqty = 0;
        var qty = 0;
        for (n = 1; n <= jml; n++) {
            // alert($("#nquantity" + n).val());
            if (typeof $("#nquantity" + n).val() !== "undefined") {
                if ($("#nquantity" + n).val() !== '') {
                    qty = parseFloat($("#nquantity" + n).val());
                } else {
                    qty = 0;
                }
            } else {
                qty = 0;
            }
            sumqty += qty
        }
        $("#total").html(sumqty);
    }
    /**
     * Hapus Detail Item
     */

    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        $('#jml').val(i);
        var obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
        sumo();
    });

    /** overbudget upload */
    $('.dropify').dropify();
    $('#upload').on('click', function() {
        let inputFile = $('input[type=file]')[0].files[0];
        let url = "<?= base_url($folder . '/cform/read_data_from_excel'); ?>";

        if (inputFile === undefined || inputFile == '') {
            swal('Pilih file upload');
            return false;
        }

        let formData = new FormData();
        formData.append('ibagian', $('#ibagian').val());
        formData.append('i_kategori_produksi', $('#i_kategori_produksi').val());
        formData.append('id_customer', $('#id_customer').val());
        formData.append('file', inputFile);
        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'Cache-Control': 'no-cache, no-store, must-revalidate',
                'Pragma': 'no-cache',
                'Expires': '0'
            },
            success: function(data) {
                const result = JSON.parse(data);
                if (result.status == 'error') {
                    swal('error', result.message, 'warning');
                    return false;
                }

                if (result.length > 0) {
                    autoInputDetail(result);

                    // lock input untuk customer & kategori forecast
                    inputCustomerLock();
                    inputKategoriForecastLock();
                }
                console.log(result);
            },

        })
    })

    const autoInputDetail = (data) => {
        clear_table();

        /** i diambil dari global variable */
        data.map(({
            id_product,
            jumlah_fc,
            keterangan,
            rata_rata_op,
            text
        }) => {
            $('#addrow').trigger('click');

            let row = i;
            setTimeout(() => {
                let params = [row, id_product, text];
                createSelect2Record(params);

                params = [row, rata_rata_op];
                createRataOPRecord(params);

                params = [row, jumlah_fc];
                createQtyRecord(params);

                params = [row, keterangan];
                createKeteranganRecord(params);

                sumo();
            }, 200);
        })
    };

    const createSelect2Record = (params) => {
        const [row, id_product, text] = params;
        const option = $("<option selected='selected'></option>").val(id_product).text(text);
        $(`#idproduct${row}`).append(option).trigger('change');
    }

    const createRataOPRecord = (params) => {
        const [row, qty] = params;
        $(`#rata${row}`).val(qty);
    }

    const createQtyRecord = (params) => {
        const [row, qty] = params;
        $(`#nquantity${row}`).val(qty);
    }

    const createKeteranganRecord = (params) => {
        const [row, keterangan] = params;
        $(`#eremark${row}`).val(keterangan);
    }

    const clear_table = () => {
        // $("#tabledatay tbody tr").remove();
        // $("#jml").val(0);
        $('#tabledatax .ibtnDel').each(function() {
            $(this).trigger('click');
        });
    }

    function download_template_overbudget(url) {
        let id_customer = $("#id_customer").val();
        let periode = $("#periode").val();
        let i_kategori_produksi = $("#i_kategori_produksi").val();

        window.location.href = url + '/' + id_customer + '/' + periode + '/' + i_kategori_produksi;
    }

    function validasi_tambah_forecast() {
        $.ajax({
            url: '<?= base_url($folder . '/cform/validasi_tambah_forecast/'); ?>',
            dataType: 'json',
            type: "POST",
            data: {
                id_customer: $('#id_customer').val(),
                periode: $('#periode').val(),
                i_kategori_produksi: $('#i_kategori_produksi').val(),
                f_over_budget: 't'
            },
            success: function(response) {
                if (response.status != true) {
                    swal(response.message);
                    isPeriodeValid = false;
                } else {
                    isPeriodeValid = true;
                }
            }
        });
    }

    function inputCustomerLock() {
        $('#id_customer').closest('div')
            .children()
            .find('.select2-selection.select2-selection--single')
            .css({
                'background': '#eee'
            });

        $('#id_customer').on('select2:open', function() {
            $(this).select2('close');
            return false;
        })
    };

    function inputKategoriForecastLock() {
        $('#i_kategori_produksi').closest('div')
            .children()
            .find('.select2-selection.select2-selection--single')
            .css({
                'background': '#eee'
            });

        $('#i_kategori_produksi').on('select2:open', function() {
            $(this).select2('close');
            return false;
        })
    };
</script>
