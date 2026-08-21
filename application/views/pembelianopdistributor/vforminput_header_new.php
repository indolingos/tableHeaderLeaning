<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
        background-color: #e1f1e4;
    }

    .font-11 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 11px;
        height: 20px;
    }

    .font-12 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
    }

    .nowrap {
        white-space: nowrap;
    }
</style>
<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'cekinputan')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">No Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Batasan Pemenuhan</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control input-sm select2" required="">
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
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" required="" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="" class="form-control input-sm" value="<?= $number; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="d_document_ref" name="d_document_ref" value="<?= date("d-m-Y", strtotime(@$data->d_document_ref)); ?>">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_batas_pemenuhan" name="d_batas_pemenuhan" class="form-control input-sm" required readonly value="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Jenis Pembelian</label>
                        <label class="col-md-3">Importance Status</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="i_supplier" id="i_supplier" class="form-control input-sm select2" required>
                            </select>
                            <input type="hidden" id="n_top" name="n_top" value="">
                            <?php /* if ($data->i_type_pajak == 'I') {
                                $fppn = 't';
                            } else if ($data->i_type_pajak == 'E') {
                                $fppn = 'f';
                            } else if ($data->i_type_pajak == null) {
                                $fppn = '';
                            }
                            */ ?>
                            <input type="hidden" id="i_type_pajak" name="i_type_pajak" value="">
                            <input type="hidden" id="f_ppn" name="f_ppn" value="">
                            <input type="hidden" id="n_diskon" name="n_diskon" value="">
                            <input type="hidden" id="f_pkp" name="f_pkp" value="">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="jenis_pembelian" name="jenis_pembelian" class="form-control input-sm" required readonly value="">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_status_op" id="i_status_op" required="" class="form-control input-sm select2">
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="e_remark" id="e_remark" class="form-control input-sm" rows="4" placeholder="Keterangan"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/tambah/<?= $dfrom . '/' . $dto; ?>","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" hidden="true" id="send" class="btn btn-primary btn-rounded btn-sm"> <i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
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
            <table id="tabledatax" class="table color-table success-table table-bordered nowrap" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th rowspan="2" width="1%" class="text-center">No</th>
                        <th rowspan="2" style="min-width: 8rem;">Kode</th>
                        <th rowspan="2" style="min-width: 24rem;">Nama Produk</th>
                        <th rowspan="2">Satuan<br />Pembelian</th>
                        <th rowspan="2">Qty<br /><i>(Request OP)</i></th>
                        <th rowspan="2">Qty<br /><i>(Pemenuhan)</i></th>
                        <th rowspan="2" class="text-center" style="min-width: 10rem;">Harga</th>
                        <th colspan="2" class="text-center">Diskon 1</th>
                        <th colspan="2" class="text-center">Diskon 2</th>
                        <th colspan="2" class="text-center">Diskon 3</th>
                        <th rowspan="2" class="text-center" style="min-width: 12rem;">Total</th>
                        <th rowspan="2">Keterangan</th>
                        <th rowspan="2" width="1%">Act</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="min-width: 4rem;">%</th>
                        <th class="text-center" style="min-width: 8rem;">Rp</th>
                        <th class="text-center" style="min-width: 4rem;">%</th>
                        <th class="text-center" style="min-width: 8rem;">Rp</th>
                        <th class="text-center" style="min-width: 4rem;">%</th>
                        <th class="text-center" style="min-width: 8rem;">Rp</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dummy Row agar layout tidak overlapped sesudah ajax -->
                    <tr>
                        <td colspan="16" class="text-center">Pilih Supplier!</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="13"><b>Grand Total</b></th>
                        <th>
                            <input type="text" id="grand_total" name="grand_total" class="form-control input-sm text-right" value="0" readonly>
                        </th>
                        <th colspan="2">
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>


</form>

<script>
    $(document).ready(function() {
        $(".select2").select2({
            minimumResultsForSearch: 10
        });
        // select2 readonly
        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
        });

        $('#i_supplier').select2({
            placeholder: "Pilih Supplier",
            minimumResultsForSearch: 10,
            allowClear: false,
            ajax: {
                type: 'POST',
                url: '<?= base_url($folder . '/cform/getsup_new'); ?>',
                dataType: 'json',
                data: {
                    'id_spb': <?= $id_spb ?>,
                    'id_spmb': <?= $id_spmb ?>
                },
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
        $('#i_supplier').on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            $('#jenis_pembelian').val('');
            if (userdata?.jenis_pembelian) {
                $('#jenis_pembelian').val(userdata.jenis_pembelian);
            }

            $('#i_type_pajak').val('');
            $('#f_ppn').val('');
            if (userdata?.i_type_pajak) {
                $('#i_type_pajak').val(userdata.i_type_pajak);
                if (userdata.i_type_pajak == 'I') {
                    $('#f_ppn').val('t');
                } else {
                    $('#f_ppn').val('f');
                }
            }

            $('#n_diskon').val('');
            if (userdata?.n_diskon) {
                $('#n_diskon').val(userdata.n_diskon);
            }

            $('#f_pkp').val('');
            if (userdata?.f_pkp) {
                $('#f_pkp').val(userdata.f_pkp);
            }

            $('#n_top').val('');
            if (userdata?.n_supplier_toplength) {
                $('#n_top').val(userdata.n_supplier_toplength);
            }
            $('#d_document').trigger('change');

        });
        $('#i_supplier').on('select2:select', function(e) {
            const data = e.params.data;
            let params = {
                id_spb: <?= $id_spb ?>,
                id_spmb: <?= $id_spmb ?>,
                i_supplier: data?.userdata?.i_supplier
            }
            getDataItem(params);
        });

        // showCalendar('.date');
        fixedtable($('.table'));

        /* validasi harga item 0 */
        function validasiHargaItem0(showAlert = true) {
            console.log('validasi harga item 0');
            let isHargaValid = true;
            $('#tabledatax input[id*="v_price"]').each(function() {
                if (parseFloat($(this).val()) <= 0) {
                    isHargaValid = false;
                }
            })
            if (!isHargaValid) {
                if (showAlert) {
                    swal('Perhatian', 'Masih ada harga 0. Input Harga terlebih dahulu di Master Harga Beli Produk Per Supplier', 'warning');
                }

                $('#submit').prop('disabled', 'disabled');
            } else {
                $('#submit').prop('disabled', false);
            }
        }
        // validasiHargaItem0();

        $('#i_status_op').select2({
            placeholder: "Pilih Importance Status",
            allowClear: true,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/importancestatus'); ?>',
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

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            var obj = $('#tabledatax tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });

            // Ambil nilai data-params dari tombol yang diklik
            var className = $(this).data("params");
            // Hapus semua tr yang memiliki class sesuai data-params
            $('#table_detail').find('tr.' + className).remove();
            var objx = $('#table_detail tr:visible').find('spany');

            $.each(objx, function(key, value) {
                id = value.id;
                // console.log(value);                
                $('#' + id).html(key + 1);
            });

            // validasiHargaItem0(showAlert=false);
            /** event handler tambahan */
            $("#tabledatax").find('input[id*="n_quantity_request_pemenuhan"]').trigger('keyup');

        });

        /** input diskon */
        $('#tabledatax input.input-diskon').each(function() {
            const t = $(this);
            t.on('blur', function() {
                if (t.val() == '') {
                    t.val(0)
                }
            });
            t.on('focus', function() {
                if (t.val() == '0') {
                    t.val('');
                }
            })
            t.on('keyup', function() {
                const row = t.closest('tr');

                const n1 = parseFloat(row.find('input[id*="n_diskon_1_"]').val()) || 0;
                const v1 = parseFloat(row.find('input[id*="v_diskon_1_"]').val()) || 0;
                const n2 = parseFloat(row.find('input[id*="n_diskon_2_"]').val()) || 0;
                const v2 = parseFloat(row.find('input[id*="v_diskon_2_"]').val()) || 0;

                // Enable/disable Diskon 2
                if (n1 > 0 || v1 > 0) {
                    row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', false);
                } else {
                    row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
                    row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                }

                // Enable/disable Diskon 3
                if (n2 > 0 || v2 > 0) {
                    row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', false);
                } else if (n1 > 0 || v1 > 0) {
                    row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                }
            });

        })

        /** input min 0 max 100 hitung diskon rp */
        $('#tabledatax input[id*="n_diskon_"]').each(function(e) {
            const t = $(this);
            t.on('keyup', function() {
                if (parseFloat(t.val()) < 0 || isNaN(t.val())) {
                    t.val(0);
                }

                if (parseFloat(t.val()) > 100 || isNaN(t.val())) {
                    t.val(100);
                }
                hitungDiskonPersenItem(t);
                hitungGrandTotal();
            });
        });

        $('#tabledatax input[id*="n_diskon_"]').each(function() {
            $(this).trigger('keyup');
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /* end document ready */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    function maxi() {
        /* var date     = new Date($('#dop').val());
        const newday = new Date(date.setDate(date.getDate() + 30)); // Set now + 30 days as the new date
        console.log(date, newday); */
        const top = parseInt($('#ntop').val());
        const date = $('#dop').val().split('-');
        const date_op = date[2] + '-' + date[1] + '-' + date[0];
        let now = new Date(date_op);
        let next30days = new Date(now.setDate(now.getDate() + top));
        console.log(next30days);
        $('#dbp').val(formatDate(next30days));
        // console.log('Next 30th day: ' + next30days.toUTCString());
        // date.setdate(date.getDate() + 30);
        /* var da      = dop.substr(0, 2);
        var ma      = dop.substr(3, 2);
        var ya      = dop.substr(6, 4);
        var today   = new Date(dop)+30;
        var year    = today.getFullYear();
        var month   = today.getMonth();
        var date    = today.getDate()+30;
        console.log(date);
        var day     = new Date(year, month, date);

        mnth = ("0" + (day.getMonth())).slice(-2),
        dath = ("0" + day.getDate()).slice(-2);
        jam  = [dath, mnth, today.getFullYear()].join("-");

        $('#dbp').val(jam); */
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    $('#d_document').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document_ref').value,
        endDate: '0d' // ✅ restrict max selectable date to today
    }).on('change', function() {
        dateSelected = $(this).val();
        const nTop = parseFloat($('#n_top').val()) || 30; // default 30
        const dBatasPemenuhan = addDays(dateSelected, nTop);
        $('#d_batas_pemenuhan').val(dBatasPemenuhan);
    });

    $('#d_batas_pemenuhan').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document_ref').value,
    });

    $("#submit").click(function(event) {
        let countItem = $('input[id*="v_total"]').length;
        if (countItem <= 0) {
            swal("Perhatian", "Tidak ada data untuk disimpan!");
            return false;
        }

        let isValid = true;
        $('input[id*="v_total"]').each(function() {
            const t = $(this);
            if (parseFloat(t.val()) <= 0) {
                isValid = false
            }
        })
        console.log(isValid);

        if (!isValid) {
            swal('Maaf', 'Quantity tidak valid, periksa kembali!', 'warning');
            return false;
        }
        return;
    });

    function addDays(dateStr, days) {
        // Split dd-mm-YYYY
        let [day, month, year] = dateStr.split('-').map(Number);

        // Create Date object (month - 1 because JS months start at 0)
        let d = new Date(year, month - 1, day);

        // Add days
        d.setDate(d.getDate() + days);

        // Format back to dd-mm-YYYY
        let dd = String(d.getDate()).padStart(2, '0');
        let mm = String(d.getMonth() + 1).padStart(2, '0');
        let yyyy = d.getFullYear();

        return `${dd}-${mm}-${yyyy}`;
    }

    function getDataItem(params) {
        // console.log('params', params);
        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/get_data_item'); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    "id_spb": params?.id_spb,
                    "id_spmb": params?.id_spmb,
                    "i_supplier": params?.i_supplier
                },
                success: function(result) {
                    myResolve(result);
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(result) {
                console.log(result);
                applyDataItem(result.data);
            },
            function(error) {
                console.log(error)
            }
        );
    }

    function applyDataItem(params) {
        const table = $('#tabledatax tbody');
        table.empty();
        hitungGrandTotal();

        let counter = 0;
        let groupIdentifier = '';
        params.map((obj, index) => {
            // jika harga 0 tidak ditampilkan
            let vPrice = parseFloat(obj.v_price) || 0;
            if (vPrice <= 0) {
                return;
            }

            let vHargaPpn = vPrice;
            /** untuk OP harga tanpa PPN */
            // if (obj?.i_type_pajak != 'E') {
            //     vHargaPpn = parseFloat(obj.v_price * obj.n_dpp) || 0;
            // }

            let total = parseFloat(obj.n_quantity_realisasi * vHargaPpn) || 0;

            let _groupIdentifier = (parseFloat(obj.id_spmb) || 0) + '|' + (parseFloat(obj.id_spb) || 0);

            if ((groupIdentifier == '') || (groupIdentifier != _groupIdentifier)) {
                groupIdentifier = _groupIdentifier;
                const elemGroup = `
                    <tr class="pudding">
                        <td colspan="16">Nomor : <b>${obj.i_document_ref}</b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal : <b>${formatDate(obj.d_document_ref)}</b> &nbsp;&nbsp; (<b>${obj.e_bagian_name}</b>)
                        </td>
                    </tr>
                `;
                table.append(elemGroup);
            }

            const elem = `
                <tr>
                    <td width="1%" class="text-center">
                        <spanx id="snum${counter}">${counter +1}</spanx>                                    
                        <input type="hidden" id="i_document_ref${index}" name="items[${index}][i_document_ref]" value="${obj.i_document_ref}" readonly>
                        <input type="hidden" id="id_spmb${index}" name="items[${index}][id_spmb]" value="${obj.id_spmb}">
                        <input type="hidden" id="id_spb${index}" name="items[${index}][id_spb]" value="${obj.id_spb}">
                        <input type="hidden" class="form-control" id="i_bagian${index}" name="items[${index}][i_bagian]" value="${obj.i_bagian}" readonly>
                        <input type="hidden" class="form-control" id="id_product${index}" name="items[${index}][id_product]" value="${obj.id_product}" readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm myInput" id="i_product_base${index}" name="items[${index}][i_product_base]" value="${obj.i_product_base}" readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm" id="e_product_basename${index}" name="items[${index}][e_product_basename]" value="${obj.e_product_basename} - ${obj.e_color_name} - ${obj.e_size_name}" readonly>
                    </td>                                
                    <td>
                        <input type="hidden" id="i_satuan_code${index}" name="items[${index}][i_satuan_code]" value="${obj.i_satuan_code}" readonly>
                        <input type="text" style="" class="form-control input-sm" id="e_satuan_name${index}" name="items[${index}][e_satuan_name]" value="${obj.e_satuan_name}" readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right" id="n_quantity_request_op${index}" name="items[${index}][n_quantity_request_op]" value="${obj.n_quantity_request_op}" autocomplete="off" data-value="${obj.n_quantity_request_op}" readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right n_quantity_request_pemenuhan" id="n_quantity_request_pemenuhan${index}" name="items[${index}][n_quantity_request_pemenuhan]" value="${obj.n_quantity_request_op}" autocomplete="off" data-value="${obj.n_quantity_request_op}" pattern="[0-9]*">
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right" id="v_price${index}" name="items[${index}][v_price]" data-value="${obj.v_price}" value="${parseFloat(obj.v_price || 0).toFixed(2)}" autocomplete="off" readonly>
                        <input type="hidden" id="v_gross${index}" name="items[${index}][v_gross]" data-value="${obj.v_price}" value="${obj.v_price * obj.n_quantity_request_op}" readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right input-diskon" id="n_diskon_1_${index}" min="0" max="100" name="items[${index}][n_diskon_1]" value="${obj.n_diskon}" onkeyup="angkahungkul(this);" autocomplete="off" required readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right input-diskon" id="v_diskon_1_${index}" name="items[${index}][v_diskon_1]" value="0" onkeyup="angkahungkul(this); reformat(this);" autocomplete="off" required readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right input-diskon" id="n_diskon_2_${index}" min="0" max="100" name="items[${index}][n_diskon_2]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right input-diskon" id="v_diskon_2_${index}" name="items[${index}][v_diskon_2]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right input-diskon" id="n_diskon_3_${index}" min="0" max="100" name="items[${index}][n_diskon_3]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right input-diskon" id="v_diskon_3_${index}" name="items[${index}][v_diskon_3]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                    </td>                    
                    <td>
                        <input type="text" style="" class="form-control input-sm text-right number" id="v_total${index}" name="items[${index}][v_total]" value="${total}" readonly>
                    </td>
                    <td>
                        <input type="text" style="" class="form-control input-sm" placeholder="Isi Keterangan Jika Ada!" id="e_remark${index}" name="items[${index}][e_remark]" value="" autocomplete="off">
                    </td>
                    <td class="text-center"><button data-delete="${index}" data-params="${obj.id_spmb}_${obj.id_spb}_${obj.id_product}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                </tr>
            `;
            table.append(elem);
            counter++;

        });

        table.find('input[id*="v_diskon_"]').trigger('keyup');
    }

    $(document).on('keydown', 'input[id^="n_quantity_request_pemenuhan"]', function(evt) {
        var charCode = evt.which ? evt.which : event.keyCode;

        //block (titik) keypad & numpad
        if (charCode == 110 || charCode == 190) {
            return false;
        }

        //block (koma)
        if (charCode == 188) {
            return false;
        }
    })

    $(document).on('keyup input', 'input[id^="n_quantity_request_pemenuhan"]', function() {
        const row = $(this).closest('tr');
        const nQuantityRequestOP = parseFloat(row.find('input[id^="n_quantity_request_op"]').val()) || 0;
        let value = $(this).val();

        if (value > nQuantityRequestOP) {
            $(this).val(nQuantityRequestOP).trigger('input');
            swal('Perhatian', 'Tidak bisa melebihi jumlah permintaan OP!');
        }

        //trigger
        const nDiskon = row.find('input[id^="n_diskon_1"]').trigger('keyup');
    });

    $(document).on('keyup', '#tabledatax input[id*="v_diskon_"], #tabledatax input[id*="n_quantity_request_pemenuhan"]', function() {
        hitungDiskonPersenItem($(this));
        hitungDiskonRupiahItem($(this));
        hitungGrandTotal();
    });

    function hitungDiskonPersenItem(t) {

        const row = t.closest('tr');
        /* hitung gros */
        let vPrice = parseFloat(formatulang(row.find('input[id*="v_price"]').val())) || 0;
        // let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_op"]').val())) || 0;
        let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_pemenuhan"]').val())) || 0;

        let vTotal = vPrice * nQty;
        row.find('input[id*="v_total"]').val(formatcemua(vTotal));

        // hitung diskon 1
        let nDiskon1 = parseFloat(row.find('input[id*="n_diskon_1"]').val()) || 0;
        let vDiskon1 = parseFloat(row.find('input[id*="v_diskon_1"]').val()) || 0;
        if (nDiskon1 <= 0) {
            vDiskon1 = 0;
        } else {
            vDiskon1 = (vTotal * nDiskon1) / 100;
            vDiskon1 = parseFloat(vDiskon1);
        }
        row.find('input[id*="v_diskon_1"]').val(vDiskon1.toFixed(2));

        vTotal = vTotal - vDiskon1;

        // reset value trigge by n1
        if (vDiskon1 <= 0) {
            row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
            row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
            return;
        }

        // hitung diskon 2
        let nDiskon2 = parseFloat(row.find('input[id*="n_diskon_2"]').val()) || 0;
        let vDiskon2 = parseFloat(row.find('input[id*="v_diskon_2"]').val()) || 0;
        if (nDiskon2 <= 0) {
            vDiskon2 = 0;
        } else {
            vDiskon2 = (vTotal * nDiskon2) / 100;
            vDiskon2 = parseFloat(vDiskon2);
        }

        row.find('input[id*="v_diskon_2"]').val(vDiskon2.toFixed(2));

        vTotal = vTotal - vDiskon2;

        // hitung diskon 3
        let nDiskon3 = parseFloat(row.find('input[id*="n_diskon_3"]').val()) || 0;
        let vDiskon3 = parseFloat(row.find('input[id*="v_diskon_3"]').val()) || 0;
        if (nDiskon3 <= 0) {
            vDiskon3 = 0;
        } else {
            vDiskon3 = (vTotal * nDiskon3) / 100;
            vDiskon3 = parseFloat(vDiskon3);
        }
        row.find('input[id*="v_diskon_3"]').val(vDiskon3.toFixed(2));

        vTotal = vTotal - vDiskon3;
        row.find('input[id*="v_total"]').val(vTotal.toFixed(2));
    }

    // $('#tabledatax input[id*="v_diskon_"]').each(function() {
    //     const t = $(this);
    //     t.on('keyup', function() {
    //         hitungDiskonRupiahItem(t);
    //         hitungGrandTotal()
    //     })            
    // });

    function hitungDiskonRupiahItem(t) {
        const row = t.closest('tr');
        /* hitung gros */
        let vPrice = parseFloat(formatulang(row.find('input[id*="v_price"]').val())) || 0;
        // let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_op"]').val())) || 0;
        let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_pemenuhan"]').val())) || 0;

        let vTotal = vPrice * nQty;
        row.find('input[id*="v_total"]').val(formatcemua(vTotal));

        // hitung diskon 1
        let vDiskon1 = parseFloat(formatulang(row.find('input[id*="v_diskon_1"]').val())) || 0;
        let nDiskon1 = parseFloat(formatulang(row.find('input[id*="n_diskon_1"]').val())) || 0;
        if (vDiskon1 <= 0) {
            nDiskon1 = 0;
        } else {
            nDiskon1 = (vDiskon1 / vTotal) * 100
            nDiskon1 = parseFloat(nDiskon1.toFixed(2));
        }
        row.find('input[id*="n_diskon_1"]').val(formatcemua(nDiskon1));

        vTotal = vTotal - vDiskon1;

        // reset value trigge by n1
        if (vDiskon1 <= 0) {
            row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
            row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
            return;
        }

        // hitung diskon 2
        let vDiskon2 = parseFloat(formatulang(row.find('input[id*="v_diskon_2"]').val())) || 0;
        let nDiskon2 = parseFloat(formatulang(row.find('input[id*="n_diskon_2"]').val())) || 0;
        if (vDiskon2 <= 0) {
            nDiskon2 = 0;
        } else {
            nDiskon2 = (vDiskon2 / vTotal) * 100
            nDiskon2 = parseFloat(nDiskon2.toFixed(2));
        }

        row.find('input[id*="n_diskon_2"]').val(formatcemua(nDiskon2));

        vTotal = vTotal - vDiskon2;

        // hitung diskon 3
        let vDiskon3 = parseFloat(formatulang(row.find('input[id*="v_diskon_3"]').val())) || 0;
        let nDiskon3 = parseFloat(formatulang(row.find('input[id*="n_diskon_3"]').val())) || 0;
        if (vDiskon3 <= 0) {
            nDiskon3 = 0;
        } else {
            nDiskon3 = (vDiskon3 / vTotal) * 100
            nDiskon3 = parseFloat(nDiskon3.toFixed(2));
        }
        row.find('input[id*="n_diskon_3"]').val(formatcemua(nDiskon3));

        vTotal = vTotal - vDiskon3;
        row.find('input[id*="v_total"]').val(vTotal.toFixed(2));
    }

    function hitungGrandTotal() {
        let grandTotal = 0;
        $('#tabledatax input[id*="v_total"]').each(function() {
            let total = parseFloat(formatulang($(this).val())) || 0;
            grandTotal += total;
        });

        $('input[id="grand_total"]').val(grandTotal.toFixed(0));
    }
</script>