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
                        <label class="col-md-3">Pembuat</label>
                        <label class="col-md-3">Periode</label>
                        <label class="col-md-6">Keterangan</label>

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
                            <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readonly>
                        </div>
                        <div class="col-sm-6">
                            <input type="hidden" name="f_over_budget" value="t">
                            <textarea name="e_remark" id="e_remark" placeholder="Keterangan ..." class="form-control input-sm"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-4">
                        <label class="col-md-3">Kategori</label>
                        <label class="col-md-9">Referensi FC Distributor Overbudget</label>
                        <div class="col-sm-3">
                            <select name="i_kategori_produksi" id="i_kategori_produksi" class="form-control select2" required="">
                                <?php foreach ($list_kategori as $key => $value) { ?>
                                    <option value="<?= $key ?>"><?= $value ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <select name="_id_referensi[]" id="_id_referensi" class="form-control select2" required="" multiple>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-3" style="display:none">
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
                <i class=""></i>Upload Detail <a href="#" onclick="show('fcproduksi/cform','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i> List Forecast Produksi</a>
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
                            <?php $url_download_template = site_url('fcproduksi/cform/export_template_overbudget') ?>
                            <a href="javascript:void(0)" onclick="return export_template_overbudget('<?= $url_download_template ?>');">
                                <button type="button" class="btn btn-primary btn-block btn-sm" id="btn-export-template">
                                    <i class="fa fa-download mr-2"></i> Download Template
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
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table_fixed" style="width: 100%; max-height: 600px;">
            <table id="tabledatay" class="table color-table tableFixHead success-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th width="50%">Nama Barang</th>
                        <!-- <th width="10%">Warna</th> -->
                        <th class="text-center" width="5%;">Jumlah Fc</th>
                        <th>Keterangan</th>
                        <th class="text-center" width="3%" ;>Act</th>
                    </tr>
                    <tr>
                        <th colspan="2" class="text-center">TOTAL</th>
                        <th class="text-right" width="3%;" id="total"><?= 0; ?></th>
                        <th colspan="2"></th>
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
<script>
    $(document).ready(function() {
        $('.select2').select2();
        // fixedtable($('.table'));
        $(".table_fixed").freezeTable({
            'columnNum': 3,
            'scrollable': true,
        });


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

        /** kategori */
        $('#i_kategori_produksi').select2({
            placeholder: 'Pilih Kategori Forecast',
            allowClear: false,
            width: "100%",
            minimumResultsForSearch: -1,
        }).change(function() {
            $('#_id_referensi').val('').trigger('change');
        });

        /** referensi FC distributor */
        $('#_id_referensi').select2({
            placeholder: 'Pilih Kategori Forecast',
            allowClear: true,
            width: "100%",
            minimumResultsForSearch: 15,
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_referensi/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
                        periode: $('#periode').val(),
                        i_kategori_produksi: $('#i_kategori_produksi').val(),
                    }
                    return query;
                },
                processResults: function(response) {
                    const data = response.data;
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).change(function() {
            // clear table
            clear_table();
            $("#total").html(0);
            const value = $(this).val();
            if (value && value.length > 0) {
                initStateButton(true);
                renderItem(value);
            } else {
                initStateButton();
            }
        });

        // $(`#_id_referensi`).on('select2:select', function() {

        // })

        // $('#_id_referensi').on('select2:unselecting', function(e) {
        //     let currentId = e.params.args.data.id;
        // })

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
        });

        initStateButton();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    /* render item when changing referensi fc distributor */
    function renderItem(value) {
        const url = "<?= base_url($folder . '/cform/getforecast'); ?>";
        $.ajax({
            type: 'POST',
            url: url,
            data: {
                id_forecast: value
            },
            dataType: "json",
            success: function(data) {
                if (data.length > 0) {
                    /** i diambil dari global variable */
                    data.map(({
                        id_forecast,
                        id_product,
                        qty,
                        text,
                        keterangan
                    }) => {
                        $('#addrow').trigger('click');

                        let row = $(`#jml`).val();
                        setTimeout(() => {
                            let params = [row, id_product, text];
                            createSelect2Record(params);

                            params = [row, id_forecast];
                            createIdForecastRecord(params);

                            params = [row, qty];
                            createQtyRecord(params);

                            params = [row, keterangan];
                            createKeteranganRecord(params);

                            sumo();
                        }, 200);
                    })
                } else {
                    swal("Maaf :(", "Data gagal merespon", 'error');
                }
            },
            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        })
    }

    //initial state button
    function initStateButton(flag = false) {
        $('#btn-export-template').attr('disabled', 'disabled');
        $('#upload').attr('disabled', 'disabled');
        $('#addrow').attr('disabled', 'disabled');

        if (flag) {
            $('#btn-export-template').attr('disabled', false);
            $('#upload').attr('disabled', false);
            $('#addrow').attr('disabled', false);
        }
    }

    $("#submit").click(function(event) {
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
            });
            if (!ada) {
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
        $("#send").attr("disabled", false);
    }); */

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatay tbody tr').length + 1;
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" ></select><input type="hidden" name="id_forecast${i}" id="id_forecast${i}"></td>`;
        // cols += `<td><input type="text" id="e_satuan${i}" class="form-control input-sm inputitem" autocomplete="off" name="e_satuan${i}" readonly></td>`;
        cols += `<td class="text-center"><input type="hidden" id="nquantity_fc_dist${i}" name="nquantity_fc_dist${i}"><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" value="0" onkeyup="angkahungkul(this); validate(${i}); sumo();"></td>`;
        cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/></td>`;
        cols += `<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger text-center"><i class="ti-close"></i></button></td></tr>`;
        newRow.append(cols);
        $("#tabledatay").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang Jadi',
            // allowClear: true,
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
    });

    function validate(i) {
        let nquantity_fc_dist = parseFloat($(`#nquantity_fc_dist${i}`).val());
        let nquantity = parseFloat($(`#nquantity${i}`).val());
        if (nquantity > nquantity_fc_dist) {
            swal(`Quantity : ${nquantity} tidak boleh lebih besar dari Quantity FC Distributor : ${nquantity_fc_dist} !!!!!`);
            $(`#nquantity${i}`).val(nquantity_fc_dist);
        }
    }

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
        const url = "<?= base_url($folder . '/cform/read_data_from_excel'); ?>";
        let formData = new FormData();
        formData.append('ibagian', $('#ibagian').val());
        formData.append('periode', $('#periode').val());
        formData.append('i_kategori_produksi', $('#i_kategori_produksi').val());
        formData.append('file', $(`input[type=file]`)[0].files[0]);
        let _id_referensi = $('#_id_referensi').val();
        _id_referensi = encodeURIComponent(_id_referensi.join(","));
        formData.append('_id_referensi', _id_referensi); //
        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            async: false,
            success: function(data) {
                const result = JSON.parse(data);
                if (result.length > 0) {
                    autoInputDetail(result);
                } else {
                    swal("Maaf :(", "Data gagal di upload", 'error');
                }
            },
            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        })
    })

    const autoInputDetail = (data) => {
        clear_table();

        /** i diambil dari global variable */
        data.map(({
            id_forecast,
            id_product,
            qty,
            text,
            keterangan
        }) => {
            $('#addrow').trigger('click');

            let row = i;
            setTimeout(() => {
                let params = [row, id_product, text];
                createSelect2Record(params);

                params = [row, id_forecast];
                createIdForecastRecord(params);

                params = [row, qty];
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

    const createIdForecastRecord = (params) => {
        const [row, id_forecast] = params;
        $(`#id_forecast${row}`).data('id_forecast', id_forecast);
        $(`#id_forecast${row}`).val(id_forecast);
    }

    const createQtyRecord = (params) => {
        const [row, qty] = params;
        $(`#nquantity_fc_dist${row}`).val(qty);
        $(`#nquantity${row}`).val(qty);
    }

    const createKeteranganRecord = (params) => {
        const [row, keterangan] = params;
        $(`#eremark${row}`).val(keterangan);
    }

    const clear_table = () => {
        $("#tabledatay tbody tr").remove();
        $("#jml").val(0);
    }

    function export_template_overbudget(url) {
        var ibagian = $('#ibagian').val();
        var periode = $('#periode').val();
        var i_kategori_produksi = $('#i_kategori_produksi').val();
        var _id_referensi = $('#_id_referensi').val();
        _id_referensi = encodeURIComponent(_id_referensi.join(","));
        window.location.href = url + '/' + ibagian + '/' + periode + '/' + i_kategori_produksi + '/' + _id_referensi;
    }
</script>