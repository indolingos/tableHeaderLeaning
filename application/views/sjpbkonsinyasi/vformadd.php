<style>
    .cursors {
        cursor: pointer;
    }
    .big-check {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #007bff;
    }
    .big-check:hover {
        filter: brightness(1.1);
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="id_bagian">Gudang</label>
                                <select name="id_bagian" id="id_bagian" class="form-control input-sm" data-placeholder="Pilih Gudang Bagian" required></select>
                            </div>
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= date('d-m-Y') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Customer</label>
                                <select name="id_customer" id="id_customer" class="form-control input-sm" data-placeholder="Pilih Toko Konsinyasi" required></select>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label for="id_order">No Order</label>
                                <select name="id_order" id="id_order" class="form-control input-sm" data-placeholder="Pilih ORDER" required>
                                    <option value="">--- PILIH ORDER ---</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan"></textarea>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableItem<?= $i_menu ?>" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="35%">Produk</th>
                                            <th width="10%">Qty Order</th>
                                            <th width="10%">Qty Stok</th>
                                            <th width="10%">Qty Kirim</th>
                                            <th width="25%">Keterangan</th>
                                            <th width="5%">Act</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // showCalendar2('.tgl', null, 0, null, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.tgl',0,null,maxDateTransaksi,true);
        },500);

        $(`#id_bagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.tgl',0,null,maxDateTransaksi,false);
        });

        $('#id_bagian').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_bagian/'); ?>',
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).on('change', function(e){
            $('#id_customer').val(null).trigger('change');
            $('#id_order').val(null).trigger('change');
        });

        $('#id_customer').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_customer/'); ?>',
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).on('change', function (){
            $('#id_order').val(null).trigger('change');
        });

        $('#id_order').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_order/'); ?>',
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        id_customer : $('#id_customer').val()
                    };
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).on('select2:opening', function(e){
            let id_customer = $('#id_customer').val();
            let id_bagian = $('#id_bagian').val();

            if (!id_customer || !id_bagian) {
                swal("Oops!", "Pilih Gudang Bagian & Customer Terlebih Dahulu.", "warning");
                e.preventDefault(); 
            }
        }).on('change', function(e){
            let id_order = $(this).val();

            if (id_order) {
                setDataOrder(id_order);
            } else {
                console.log('in');
                $("#tableItem<?= $i_menu ?> tbody").empty();
            }
        }).on('select2:select', function (e){
            let d_document = e.params.data.d_document;
            if (d_document) {
                // convert ke Date object
                let minDate = new Date(d_document);
                let today   = new Date();
                today.setHours(0, 0, 0, 0);

                $('#d_document').datepicker('destroy').datepicker({
                    format: 'dd-mm-yyyy',
                    autoclose: true,
                    startDate: minDate,
                    endDate: today
                }).datepicker('setDate', today);
            }
        });
    });

    function setDataOrder(id_order) {
        $.ajax({
            url: '<?= base_url($folder . '/cform/getDataOrder'); ?>',
            type: "POST",
            data: { 
                id_order: id_order
            },
            dataType: "json",
            success: function(res) {

                $("#tableItem<?= $i_menu ?> tbody").empty();
                let i = 0;

                res.forEach((item, index) => {
                    $("#jml").val(index + 1);

                    var newRow = `
                        <tr class='tr${i}'>
                            <td class="text-center no"><spanx id="snum${i}">${index + 1}</spanx></td>
                            <td>
                                <input type="text" class="form-control input-sm" id="e_product_basename${i}" value="${item.e_product_basename}" readonly>
                                <input type="hidden" class="form-control input-sm" name="idproduct[]" id="id_product${i}" value="${item.id_product}">
                            </td>
                            <td>
                                <input type="text" name="n_order[]" id="n_order${i}" 
                                    class="form-control text-right input-sm inputitem" 
                                    value="${item.n_order}" 
                                    autocomplete="off" readonly>
                            </td>
                            <td>
                                <input type="text" name="n_stok[]" id="n_stok${i}" 
                                    class="form-control input-sm text-right"
                                    value="${item.n_stok}" readonly>
                            </td>
                            <td>
                                <input type="text" name="nquantity[]" id="nquantity${i}" 
                                    class="form-control input-sm text-right number-input nquantity"
                                    value="0" required>
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" 
                                    name="e_remark_item[]" id="e_remark_item${i}" 
                                    placeholder="Jika Ada!"/>
                            </td>
                            <td class="text-center">
                                <input type="hidden" name="item_checked[]" id="item_checked_hidden${i}" value="t">
                                <input type="checkbox" class="big-check item-checked" data-index="${i}" checked>
                            </td>
                        </tr>
                    `;

                    $("#tableItem<?= $i_menu ?> tbody").append(newRow);

                    i++;
                });

                setupFormattedNumberInput('.number-input');
            }
        });
    }

    /** VALIDASI QTY */
    $('#tableItem<?= $i_menu ?>').on('input', '.nquantity', function() {
        let $row = $(this).closest('tr');

        let qty   = parseFloat($(this).val().replace(/,/g, '')) || 0;
        let stok  = parseFloat($row.find('[id^=n_stok]').val().replace(/,/g, '')) || 0;
        let order = parseFloat($row.find('[id^=n_order]').val().replace(/,/g, '')) || 0;

        if (qty > order) {
            swal("Oops!", "Kuantitas Kirim Tidak Dapat Melebihi Order.", "warning");
            $(this).val(order);
            return false;
        }

        if (qty > stok) {
            swal("Oops!", "Kuantitas Kirim Tidak Dapat Melebihi Stok.", "warning");
            $(this).val(stok);
            return false;
        }
    });

    /** VALIDASI CHECKBOX */
    $('#tableItem<?= $i_menu ?>').on('change', '.item-checked', function () {
        let i = $(this).data('index');

        if ($(this).is(':checked')) {
            $('#item_checked_hidden' + i).val('t');
        } else {
            $('#item_checked_hidden' + i).val('f');
        }
    });


    /** SIMPAN DATA */
    $("#submit").click(function(event) {
        event.preventDefault();

        let isValid = true;
        $("form [required]").each(function () {
            let val = $(this).val(); 

            if (!val || val.length === 0) {
                let label = $("label[for='" + this.id + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + label, "warning");
                isValid = false;
                return false;
            }
        });
        if (!isValid) return;

        let invalidQty = false;
        let selectedItem  = false;

        $('input[name="nquantity[]"]').each(function(index) {

            let v = parseFloat($(this).val().replace(/,/g, '')) || 0;
            let checked = $('input[name="item_checked[]"]').eq(index).val();
            
            if (checked === 't') {
                selectedItem = true;

                if (v <= 0) {
                    invalidQty = true;
                    return false;
                }
            }
        });

        if (!selectedItem) {
            swal("Oops!", "Minimal pilih 1 item.", "warning");
            return;
        }

        if (invalidQty) {
            swal("Oops!", "Kuantitas Kirim Tidak Boleh 0.", "warning");
            return;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>