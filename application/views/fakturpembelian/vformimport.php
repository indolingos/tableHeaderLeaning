<style>
    .dropify-wrapper {
        height: 100px;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-12 notekode">Upload Data Nota Pembelian Akan Otomtatis Melakukan Generate Penerimaan BTB / OP / PP. Pastikan Data Sudah Benar!</label>
                            <div class="col-sm-12">
                                <input type="file" id="input-file-now" name="userfile" class="dropify" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <button type="button" id="submit" disabled class="btn btn-success btn-block btn-sm"> <i class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Simpan</button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="upload" class="btn btn-info btn-block btn-sm"><i class="fa fa-upload mr-1 mr-2"></i>Upload</button>
                            </div>
                            <div class="col-md-3">
                                <a id="href_export" onclick="return download_template();" target="_blank">
                                    <button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Template</button>
                                </a>
                            </div>
                        </div>

                        <div class="row">
                            <label class="col-md-12 notekode">Data yang diupload hanya data yang valid berwarna hijau saja!</label>
                            <div class="col-md-12" id="data_result_upload">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {

        $("#upload").on("click", function() {

            let formData = new FormData();
            formData.append('userfile', $('input[type=file]')[0].files[0]);
            $.ajax({
                type: "POST",
                url: "<?= base_url($folder . '/cform/upload_template'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                async: false,
                success: function(response) {
                    // loadPesanJS(JSON.parse(response));
                    // $('#upload').prop('disabled', 'disabled');
                    // $('#href_export').prop('disabled', 'disabled');
                    const json = JSON.parse(response);
                    let status = json.status;
                    let message = json.message;
                    let data = json.data;

                    $(`#data_result_upload`).html('');
                    swal({
                        title: "Success!",
                        text: "Hasil preview upload data :)",
                        type: "success",
                        showConfirmButton: false,
                        timer: 1500
                    });

                    buildResult(data);
                },
            });

        });

        $('.dropify').dropify();

    }); /* end of document ready */

    function download_template() {
        const url = '<?php echo site_url($folder . '/cform/download_template/'); ?>';
        $('#href_export').attr('href', url);
        return true;

    }

    function loadPesanJS(params) {
        $('#pesan').empty()
        /** mendapatkan response dari backend dengan format
         * $response = [
         * 		'status' => true,
         * 		'message' => "Pesan dari backend"
         * 		'data' => []
         * ]
         */
        let html = '';

        if (params?.status == 'success') {
            html = `
                <div class="alert alert-success">
                    <h4><i class="icon fa fa-check"></i> <b>Berhasil</b></h4>
                    <p>${params?.message}</p>
                    <p>${params?.data?.data_valid?.length ?? 0} Records Valid Inserted</p>
                </div>`;
        } else {
            html = `
                <div class="alert alert-danger">
                    <h4><i class="icon fa fa-ban"></i> Gagal!</h4>Maaf, Data Gagal Disimpan!
                    <p>${params?.message}</p>
                    <p>${params?.data?.data_length?.length ?? 0} Records Valid Inserted</p>
                    <p>${params?.data?.data_invalid?.length ?? 0} Invalid Records Not Inserted!</p>
                </div>`;
        }

        $('#pesan').html(html);
    }

    function return_highlight(item, key) {
        return item.errors == key ? 'highlight' : 'table-danger';
    }

    function return_tooltip(item, key, text) {
        let message = `${text} ${item[key]} tidak ditemukan di dalam database!`;
        if (key == 'i_sj') message = `No dokumen ${item[key]} sudah ada di sistem`;
        if (key == 'i_nota') message = `No dokumen ${item[key]} sudah ada di sistem`;
        if (key == 'row') message = `Item dengan detail (Nomor Faktur, SJ Supplier, Kode Supplier, Kode Barang) ini sudah ada di sistem`;
        return item.errors == key ? `<i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                    class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover" 
                                    data-placement="bottom" 
                                    title="${message}">
                                </i>` : '';
    }

    function buildResult(data = []) {
        let tr_html = '';
        let no = 1;
        if (data?.data_invalid?.length > 0) {
            data?.data_invalid?.forEach(function(item) {
                tr_html += `<tr class="table-danger ${return_highlight(item, 'row')}">
                <td class="text-center">${no} ${return_tooltip(item, 'row')}</td>
                <td class="i_faktur_supplier ${return_highlight(item, 'i_faktur_supplier')}">${item.i_faktur_supplier} ${return_tooltip(item, 'i_faktur_supplier', 'Nomor Faktur')}</td>
                <td class="d_faktur_supplier ${return_highlight(item, 'd_faktur_supplier')}">${item.d_faktur_supplier} ${return_tooltip(item, 'd_faktur_supplier', 'Tanggal Faktur')}</td>
                <td class="d_terima_faktur ${return_highlight(item, 'd_terima_faktur')}">${item.d_terima_faktur} ${return_tooltip(item, 'd_terima_faktur', 'Tanggal Terima')}</td>
                <td class="i_supplier ${return_highlight(item, 'i_supplier')}">${item.i_supplier} ${return_tooltip(item, 'i_supplier', 'Kode Supplier')}</td>
                <td class="i_pajak ${return_highlight(item, 'i_pajak')}">${item.i_pajak} ${return_tooltip(item, 'i_pajak', 'Nomor Pajak')}</td>
                <td class="d_pajak ${return_highlight(item, 'd_pajak')}">${item.d_pajak} ${return_tooltip(item, 'd_pajak', 'Tanggal Pajak')}</td>
                <td class="d_jatuh_tempo ${return_highlight(item, 'd_jatuh_tempo')}">${item.d_jatuh_tempo} ${return_tooltip(item, 'd_jatuh_tempo', 'Tanggal Jatuh Tempo')}</td>
                <td class="e_remark ${return_highlight(item, 'e_remark')}">${item.e_remark} ${return_tooltip(item, 'e_remark', 'Keterangan')}</td>
                <td class="i_sj_supplier ${return_highlight(item, 'i_sj_supplier')}">${item.i_sj_supplier} ${return_tooltip(item, 'i_sj_supplier', 'SJ Supplier')}</td>
                <td class="i_bagian_gudang ${return_highlight(item, 'i_bagian_gudang')}">${item.i_bagian_gudang} ${return_tooltip(item, 'i_bagian_gudang', 'Kode Gudang')}</td>
                <td class="i_material ${return_highlight(item, 'i_material')}">${item.i_material} ${return_tooltip(item, 'i_material', 'Kode Barang')}</td>
                <td class="i_satuan_code ${return_highlight(item, 'i_satuan_code')}">${item.i_satuan_code} ${return_tooltip(item, 'i_satuan_code', 'Satuan')}</td>
                <td class="n_quantity ${return_highlight(item, 'n_quantity')}">${item.n_quantity} ${return_tooltip(item, 'n_quantity', 'Quantity')}</td>
                <td class="n_toleransi ${return_highlight(item, 'n_toleransi')}">${item.n_toleransi} ${return_tooltip(item, 'n_toleransi', 'Toleransi')}</td>
                <td class="v_price ${return_highlight(item, 'v_price')}">${item.v_price} ${return_tooltip(item, 'v_price', 'Harga')}</td>
                <td class="v_bruto ${return_highlight(item, 'v_bruto')}">${item.v_bruto} ${return_tooltip(item, 'v_bruto', 'Sub Total')}</td>
                <td class="v_discount ${return_highlight(item, 'v_discount')}">${item.v_discount} ${return_tooltip(item, 'v_discount', 'Diskon (Rp)')}</td>
                <td class="v_dpp ${return_highlight(item, 'v_dpp')}">${item.v_dpp} ${return_tooltip(item, 'v_dpp', 'DPP')}</td>
                <td class="v_ppn ${return_highlight(item, 'v_ppn')}">${item.v_ppn} ${return_tooltip(item, 'v_ppn', 'PPN')}</td>
                <td class="v_netto ${return_highlight(item, 'v_netto')}">${item.v_netto} ${return_tooltip(item, 'v_netto', 'Netto')}</td>
            `;
                no++;
            })
        }
        if (data?.data_valid?.length > 0) {
            $(`#submit`).attr('disabled', false);
            data?.data_valid?.forEach(function(item, index) {
                tr_html += `<tr class="table-success">
                <td class="text-center">${no}</td>
                <td><input type="hidden" value="${item.i_faktur_supplier}" name="items[${index}][i_faktur_supplier]" id="i_faktur_supplier_${index}">${item.i_faktur_supplier}</td>
                <td><input type="hidden" value="${item.d_faktur_supplier}" name="items[${index}][d_faktur_supplier]" id="d_faktur_supplier_${index}">${item.d_faktur_supplier}</td>
                <td><input type="hidden" value="${item.d_terima_faktur}" name="items[${index}][d_terima_faktur]" id="d_terima_faktur_${index}">${item.d_terima_faktur}</td>
                <td><input type="hidden" value="${item.i_supplier}" name="items[${index}][i_supplier]" id="i_supplier_${index}">${item.i_supplier}</td>
                <td><input type="hidden" value="${item.i_pajak}" name="items[${index}][i_pajak]" id="i_pajak_${index}">${item.i_pajak}</td>
                <td><input type="hidden" value="${item.d_pajak}" name="items[${index}][d_pajak]" id="d_pajak_${index}">${item.d_pajak}</td>
                <td><input type="hidden" value="${item.d_jatuh_tempo}" name="items[${index}][d_jatuh_tempo]" id="d_jatuh_tempo_${index}">${item.d_jatuh_tempo}</td>
                <td><input type="hidden" value="${item.e_remark}" name="items[${index}][e_remark]" id="e_remark_${index}">${item.e_remark}</td>
                <td><input type="hidden" value="${item.i_sj_supplier}" name="items[${index}][i_sj_supplier]" id="i_sj_supplier_${index}">${item.i_sj_supplier}</td>
                <td><input type="hidden" value="${item.i_bagian_gudang}" name="items[${index}][i_bagian_gudang]" id="i_bagian_gudang_${index}">${item.i_bagian_gudang}</td>
                <td><input type="hidden" value="${item.i_material}" name="items[${index}][i_material]" id="i_material_${index}">${item.i_material}</td>
                <td><input type="hidden" value="${item.i_satuan_code}" name="items[${index}][i_satuan_code]" id="i_satuan_code_${index}">${item.i_satuan_code}</td>
                <td><input type="hidden" value="${item.n_quantity}" name="items[${index}][n_quantity]" id="n_quantity_${index}">${item.n_quantity}</td>
                <td><input type="hidden" value="${item.n_toleransi}" name="items[${index}][n_toleransi]" id="n_toleransi_${index}">${item.n_toleransi}</td>
                <td><input type="hidden" value="${item.v_price}" name="items[${index}][v_price]" id="v_price_${index}">${item.v_price}</td>
                <td><input type="hidden" value="${item.v_bruto}" name="items[${index}][v_bruto]" id="v_bruto_${index}">${item.v_bruto}</td>
                <td><input type="hidden" value="${item.v_discount}" name="items[${index}][v_discount]" id="v_discount_${index}">${item.v_discount}</td>
                <td><input type="hidden" value="${item.v_dpp}" name="items[${index}][v_dpp]" id="v_dpp_${index}">${item.v_dpp}</td>
                <td><input type="hidden" value="${item.v_ppn}" name="items[${index}][v_ppn]" id="v_ppn_${index}">${item.v_ppn}</td>
                <td><input type="hidden" value="${item.v_netto}" name="items[${index}][v_netto]" id="v_netto_${index}">${item.v_netto}</td>
            `;
                no++;
            })
        } else {
            $(`#submit`).attr('disabled', true);
        }
        $(`#data_result_upload`).html(
            `
        <form>
            <div class="table-responsive mt-3" style="max-height: 400px; overflow-y: scroll;">
                <table id="tabledatay" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%">
                    <thead>
                        <tr class="table-active">
                            <th class="text-center" style="width: 5%;">No</th>
                            <th class="text-center" style="width: 5%;">Nomor Faktur</th>
                            <th class="text-center" style="width: 5%;">Tanggal Faktur</th>
                            <th class="text-center" style="width: 5%;">Tanggal Terima</th>
                            <th class="text-center" style="width: 5%;">Kode Supplier</th>
                            <th class="text-center" style="width: 5%;">Nomor Pajak</th>
                            <th class="text-center" style="width: 5%;">Tanggal Pajak</th>
                            <th class="text-center" style="width: 5%;">Tanggal Jatuh Tempo</th>
                            <th class="text-center" style="width: 5%;">Keterangan</th>
                            <th class="text-center" style="width: 5%;">SJ Supplier</th>
                            <th class="text-center" style="width: 5%;">Kode Gudang</th>
                            <th class="text-center" style="width: 5%;">Kode Barang</th>
                            <th class="text-center" style="width: 5%;">Satuan</th>
                            <th class="text-center" style="width: 5%;">Quantity</th>
                            <th class="text-center" style="width: 5%;">Toleransi</th>
                            <th class="text-center" style="width: 5%;">Harga</th>
                            <th class="text-center" style="width: 5%;">Sub Total</th>
                            <th class="text-center" style="width: 5%;">Diskon (Rp)</th>
                            <th class="text-center" style="width: 5%;">DPP</th>
                            <th class="text-center" style="width: 5%;">PPN</th>
                            <th class="text-center" style="width: 5%;">Netto</th>
                        </tr>
                    </thead>
                    <tbody id="tabledatay">
                        ${tr_html}
                    </tbody>
                </table>
            </div>
        </form>`
        );

        /** tambahan css untuk row duplicate, highligh full 1 baris */
        $('#tabledatay tbody tr').each(function() {
            if ($(this).hasClass('highlight')) {
                $(this).find('td').addClass('highlight');
            }
        })
        popover();
    }

    $("#submit").click(function(event) {
        let tabledatay = $('#tabledatay tbody tr').length;
        if (tabledatay == 0) {
            return swal({
                title: "Maaf!",
                text: "Silahkan Upload Data Terlebih Dahulu :)",
                type: "info",
                showConfirmButton: false,
                timer: 1500
            });
        }
        swal({
            title: "Simpan Data Ini?",
            text: "Dokumen akan disimpan",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "LightSeaGreen",
            confirmButtonText: "Ya, Simpan!",
            closeOnConfirm: false
        }, function() {
            // Ambil tombol konfirmasi swal
            var $swalConfirm = $(".sa-confirm-button-container button.confirm");

            // Disable + ganti text loading
            $swalConfirm.prop("disabled", true).text("Menyimpan...");

            $.ajax({
                type: "POST",
                data: $("form").serialize(),
                url: "<?= base_url($folder . '/cform/simpan_upload/'); ?>",
                dataType: "json",
                success: function(res) {
                    // var json = JSON.parse(res);
                    var status = res.status;
                    var message = res.message;
                    var data = res.data;
                    if (status == 'success') {
                        $("#id").val(data.id);
                        swal("Sukses!", "Data Berhasil Disimpan :)", "success");
                        $("input, #submit, #upload").attr("disabled", true);
                    } else if (status == "ada") {
                        swal("Maaf :(", "Data Sudah Ada :(", "error");
                        // Aktifkan lagi tombol swal
                        $swalConfirm.prop("disabled", false).text("Huft!");
                    } else {
                        swal("Maaf :(", "Data Gagal Disimpan :(", "error");
                        $swalConfirm.prop("disabled", false).text("Huft!");
                    }
                },
                error: function() {
                    swal("Maaf", "Data Gagal Disimpan :(", "error");
                    $swalConfirm.prop("disabled", false).text("Huft!");
                }
            });
        });
    })
</script>