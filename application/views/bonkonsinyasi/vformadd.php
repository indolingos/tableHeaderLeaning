<style>
    .cursors {
        cursor: pointer;
    }

    .bold {
        font-weight: 600;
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
                            <div class="col-md-2">
                                <label for="id_customer">Customer</label>
                            </div>
                            <div class="col-md-8">
                                <select name="id_customer" id="id_customer" class="form-control input-sm" data-placeholder="Pilih Toko Konsinyasi" required></select>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="d_document">Tanggal Dokumen</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="d_document" id="d_document" value="<?= date('d-m-Y') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="e_bon_code">Nomor Bon</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="e_bon_code" id="e_bon_code" value="" class="form-control input-sm" maxlength="7" placeholder="Nomor/Kode Bon">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-2">
                                <label for="e_remark">Keterangan</label>
                            </div>
                            <div class="col-md-8">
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
                                            <th width="4%">#</th>
                                            <th width="25%">Produk</th>
                                            <th width="10%">Harga</th>
                                            <th width="10%">Qty</th>
                                            <th width="7%">% Disc 1</th>
                                            <th width="7%">% Disc 2</th>
                                            <th width="7%">% Disc 3</th>
                                            <th width="10%">Disc Rp</th>
                                            <th width="15%">Keterangan</th>
                                            <th width="5%" class="text-center"><i class="fa fa-plus-circle cursors" id="addrow"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Gross :</th>
                                            <th colspan="1" id="totalGross" class="text-right bold">0.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Discount :</th>
                                            <th colspan="1" id="totalDiscount" class="text-right bold">0.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total DPP :</th>
                                            <th colspan="1" id="totalDpp" class="text-right bold">0.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total PPN :</th>
                                            <th colspan="1" id="totalPpn" class="text-right bold">0.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="7" class="text-right bold">Total Netto :</th>
                                            <th colspan="1" id="totalNetto" class="text-right bold">0.00</th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <input type="hidden" name="jml" id="jml" value="0">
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
        // showCalendar2('.tgl', 0, 0, null, <?= date_closing($folder) ?>);

        $('#e_bon_code').on('input', function () {
            let val = $(this).val();
            val = val.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            $(this).val(val);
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
        }).on('change', function (e){
            $("#tableItem<?= $i_menu ?> tbody").empty();
        });

        var i = $("#jml").val();
        $("#addrow").on("click", function() {

            i++;
            $("#jml").val(i);

            var no = $("#tableItem<?= $i_menu ?> tbody tr").length;
            no++;
            
            var newRow = $("<tr>");
            var cols = "";

            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>
                        <select data-urut="${i}" class="form-control select2 select-product"
                                name="id_product[]" 
                                id="id_product${i}" 
                                data-fouc
                                data-placeholder="Pilih Produk"
                                required>
                        </select>
                    </td>`;
            cols += `<td>
                        <input type="hidden" class="form-control input-sm number-input" name="v_price[]" id="v_price${i}" value="0">
                        <select data-urut="${i}" class="form-control select2 select-price"
                                name="id_price[]" 
                                id="id_price${i}" 
                                data-fouc
                                data-placeholder="Pilih Harga"
                                required>
                        </select>
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" name="n_qty[]" id="n_qty${i}" value="0">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_disc1[]" id="n_disc1${i}" value="0">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_disc2[]" id="n_disc2${i}" value="0">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input max100" maxlength="3" name="n_disc3[]" id="n_disc3${i}" value="0">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" name="n_discrp[]" id="n_discrp${i}" value="0">
                    </td>`;
            cols += `<td>
                        <textarea type="text" class="form-control input-sm" name="e_remark_item[]" id="e_remark_item${i}" placeholder="Keterangan"></textarea>
                    </td>`;
            cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tableItem<?= $i_menu ?>").append(newRow);

            setupFormattedNumberInput('.number-input');

            $("#id_product" + i).select2({
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_product/'); ?>',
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
                }
            }).on('change', function(){
                let row = $(this).closest('tr');
                row.find('select[name="id_price[]"]').val(null).trigger('change');
                row.find('input[name="n_qty[]"]').val(0);
            });

            $("#id_price" + i).select2({
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_price/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function (params) {

                        let row = $(this).closest('tr')
                        
                        var query = {
                            q: params.term,
                            id_product : row.find('select[name="id_product[]"]').val(),
                            d_document : $('#d_document').val(),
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
                }
            }).on('select2:select', function(e){
                let data = e.params.data;
                
                // SET KE V PRICE HIDDEN KARENA BUTUH UNTUK DIKIRIM KE CONTROLLER
                let row = $(this).closest('tr');
                row.find('input[name="v_price[]"]').val(data.v_price);

                $(this).find('option:selected')
                .attr('data-v_price', data.v_price)
                .attr('data-n_ppn', data.n_ppn);
            });
        });

        $("#tableItem<?= $i_menu ?>").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            var obj = $("#tableItem<?= $i_menu ?> tr:visible").find("spanx");
            $.each(obj, function(key, value) {
                id = value.id;
                $("#" + id).html(key + 1);
            });

            recalculateTotals();
        });
    });

    $('#tableItem<?= $i_menu ?>').on('change input', '.select-price, .number-input', function () {
        recalculateTotals();
    });

    $('#tableItem<?= $i_menu ?>').on('input', '.max100', function () {
      let val = $(this).val().replace(/[^0-9.]/g, ''); // allow only numbers and dot
      if (val > 100) val = 100;
      $(this).val(val);
    });

    function recalculateTotals() {
        let totalGross = 0;
        let totalDiscount = 0; // <-- new
        let totalDpp = 0;
        let totalPpn = 0;
        let totalNetto = 0;

        $('#tableItem<?= $i_menu ?> tbody tr').each(function () {
            const $row = $(this);

            const qty = parseNumber($row.find('input[name="n_qty[]"]').val());
            const disc1 = parseNumber($row.find('input[name="n_disc1[]"]').val());
            const disc2 = parseNumber($row.find('input[name="n_disc2[]"]').val());
            const disc3 = parseNumber($row.find('input[name="n_disc3[]"]').val());
            const discrp = parseNumber($row.find('input[name="n_discrp[]"]').val());

            const opt = $row.find('select[name="id_price[]"] option:selected');
            const v_price = parseFloat(opt.data('v_price')) || 0;
            const n_ppn   = parseFloat(opt.data('n_ppn')) || 0;

            // === CALCULATE ===
            let gross = qty * v_price;
            let d1 = gross * (disc1 / 100);
            let d2 = (gross - d1) * (disc2 / 100);
            let d3 = (gross - d1 - d2) * (disc3 / 100);
            let discTotalRp = d1 + d2 + d3 + (discrp || 0);
            let dpp = gross - discTotalRp;
            let ppn = dpp * n_ppn;
            let netto = dpp + ppn;

            // === ROUND 2 DECIMALS FOR EACH ROW ===
            gross = round2(gross);
            d1 = round2(d1);
            d2 = round2(d2);
            d3 = round2(d3);
            discTotalRp = round2(discTotalRp);
            dpp = round2(dpp);
            ppn = round2(ppn);
            netto = round2(netto);

            // === ACCUMULATE TOTALS ===
            totalGross += gross;
            totalDiscount += discTotalRp; // <-- accumulate total discount
            totalDpp += dpp;
            totalPpn += ppn;
            totalNetto += netto;
        });
        
        // --- Update tfoot elements ---
        $('#totalGross').text('Rp. '+ formatNumber0(totalGross));
        $('#totalDiscount').text('Rp. '+ formatNumber0(totalDiscount));
        $('#totalDpp').text('Rp. '+ formatNumber0(totalDpp));
        $('#totalPpn').text('Rp. '+ formatNumber0(totalPpn));
        $('#totalNetto').text('Rp. '+ formatNumber0(totalNetto));
    }

    const parseNumber = (val) => {
        val = (val || '').toString().replace(/,/g, '').trim();
        return parseFloat(val) || 0;
    };

    function round2(num) {
        return Math.round((num + Number.EPSILON) * 100) / 100;
    }

    function formatNumber0(num) {
        return (isFinite(num) ? num : 0).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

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

        let itemCount = $("#tableItem<?= $i_menu ?> tbody tr").length;
        if (itemCount === 0) {
            swal("Oops!", "Tambahkan Minimal 1 Item Produk Untuk Menyimpan Data.", "warning");
            return;
        }

        let invalidQty = false;
        $('input[name="n_qty[]"]').each(function() {
            let v = parseFloat($(this).val().replace(/,/g, '')) || 0;
            if (v <= 0) {
                invalidQty = true;
                return false;
            }
        });

        if (invalidQty) {
            swal("Oops!", "Kuantitas Tidak Boleh 0.", "warning");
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