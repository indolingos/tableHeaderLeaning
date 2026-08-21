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
                            <label class="col-md-12 notekode">Upload Data Nota Pembelian Makloon/Jasa <?php // Akan Otomtatis Melakukan Generate Penerimaan BTB / OP / PP. Pastikan Data Sudah Benar! 
                                                                                                        ?></label>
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
            let fileInput = $('input[type=file]')[0].files[0];
            if (!fileInput) {
                return swal({
                    title: "Maaf!",
                    text: "Silahkan Pilih File Terlebih Dahulu :)",
                    type: "info",
                    showConfirmButton: false,
                    timer: 1500
                });
            }

            formData.append('userfile', $('input[type=file]')[0].files[0]);
            $.ajax({
                type: "POST",
                url: "<?= base_url($folder . '/cform/upload_template'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                async: true,
                beforeSend: function() {
                    ShowScreenLoading(`#main`);
                },
                success: function(response) {
                    // loadPesanJS(JSON.parse(response));
                    // $('#upload').prop('disabled', 'disabled');
                    // $('#href_export').prop('disabled', 'disabled');

                    RemoveScreenLoading(`#main`);
                    $(`#data_result_upload`).html('');
                    swal({
                        title: "Success!",
                        text: "Hasil preview upload data :)",
                        type: "success",
                        showConfirmButton: false,
                        timer: 1500
                    });

                    const json = JSON.parse(response);
                    let status = json.status;
                    let message = json.message;
                    let data = json.data;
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
        if (key == 'row') message = `Item dengan detail (Nomor Faktur, Kode Barang) ini sudah ada di sistem`;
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
                <td class="i_document_om ${return_highlight(item, 'i_document_om')}">${item.i_document_om} ${return_tooltip(item, 'i_document_om', 'Nomor Faktur')}</td>
                <td class="i_document_sj_keluar ${return_highlight(item, 'i_document_sj_keluar')}">${item.i_document_sj_keluar} ${return_tooltip(item, 'i_document_sj_keluar', 'Tanggal Faktur')}</td>
                <td class="i_bagian_produksi ${return_highlight(item, 'i_bagian_produksi')}">${item.i_bagian_produksi} ${return_tooltip(item, 'i_bagian_produksi', 'Gudang Keluar SJ')}</td>
                <td class="i_sj_supplier ${return_highlight(item, 'i_sj_supplier')}">${item.i_sj_supplier} ${return_tooltip(item, 'i_sj_supplier', 'Kode Supplier')}</td>
                <td class="d_sj_supplier ${return_highlight(item, 'd_sj_supplier')}">${item.d_sj_supplier} ${return_tooltip(item, 'd_sj_supplier', 'Nomor Pajak')}</td>
                <td class="i_faktur_supplier ${return_highlight(item, 'i_faktur_supplier')}">${item.i_faktur_supplier} ${return_tooltip(item, 'i_faktur_supplier', 'Tanggal Pajak')}</td>
                <td class="i_supplier ${return_highlight(item, 'i_supplier')}">${item.i_supplier} ${return_tooltip(item, 'i_supplier', 'Tanggal Pajak')}</td>
                <td class="f_pkp ${return_highlight(item, 'f_pkp')}">${item.f_pkp} ${return_tooltip(item, 'f_pkp', 'Tanggal Jatuh Tempo')}</td>
                <td class="e_type_makloon_name ${return_highlight(item, 'e_type_makloon_name')}">${item.e_type_makloon_name} ${return_tooltip(item, 'e_type_makloon_name', 'Keterangan')}</td>
                <td class="i_product_base ${return_highlight(item, 'i_product_base')}">${item.i_product_base} ${return_tooltip(item, 'i_product_base', 'SJ Supplier')}</td>
                <td class="e_color_name ${return_highlight(item, 'e_color_name')}">${item.e_color_name} ${return_tooltip(item, 'e_color_name', 'Kode Gudang')}</td>
                <td class="e_size_name ${return_highlight(item, 'e_size_name')}">${item.e_size_name} ${return_tooltip(item, 'e_size_name', 'Kode Barang')}</td>
                <td class="i_satuan_code ${return_highlight(item, 'i_satuan_code')}">${item.i_satuan_code} ${return_tooltip(item, 'i_satuan_code', 'Satuan')}</td>
                <td class="n_quantity ${return_highlight(item, 'n_quantity')}">${item.n_quantity} ${return_tooltip(item, 'n_quantity', 'Quantity')}</td>
                <td class="v_price_exclude ${return_highlight(item, 'v_price_exclude')}">${item.v_price_exclude} ${return_tooltip(item, 'v_price_exclude', 'Toleransi')}</td>
                <td class="v_discount ${return_highlight(item, 'v_discount')}">${item.v_discount} ${return_tooltip(item, 'v_discount', 'Harga')}</td>
                <td class="v_total ${return_highlight(item, 'v_total')}">${item.v_total} ${return_tooltip(item, 'v_total', 'Sub Total')}</td>                
                <td class="v_dpp ${return_highlight(item, 'v_dpp')}">${item.v_dpp} ${return_tooltip(item, 'v_dpp', 'DPP')}</td>
                <td class="v_ppn ${return_highlight(item, 'v_ppn')}">${item.v_ppn} ${return_tooltip(item, 'v_ppn', 'PPN')}</td>                
            `;
                no++;
            })
        }
        if (data?.data_valid?.length > 0) {
            $(`#submit`).attr('disabled', false);
            data?.data_valid?.forEach(function(item, index) {
                tr_html += `<tr class="table-success">
                <td class="text-center">${no}</td>
                <td><input type="hidden" value="${item.i_document_om}" name="items[${index}][i_document_om]" id="i_document_om_${index}">${item.i_document_om}</td>
                <td><input type="hidden" value="${item.i_document_sj_keluar}" name="items[${index}][i_document_sj_keluar]" id="i_document_sj_keluar_${index}">${item.i_document_sj_keluar}</td>
                <td><input type="hidden" value="${item.i_bagian_produksi}" name="items[${index}][i_bagian_produksi]" id="i_bagian_produksi_${index}">${item.i_bagian_produksi}</td>
                <td><input type="hidden" value="${item.i_sj_supplier}" name="items[${index}][i_sj_supplier]" id="i_sj_supplier_${index}">${item.i_sj_supplier}</td>
                <td><input type="hidden" value="${item.d_sj_supplier}" name="items[${index}][d_sj_supplier]" id="d_sj_supplier_${index}">${item.d_sj_supplier}</td>
                <td><input type="hidden" value="${item.i_faktur_supplier}" name="items[${index}][i_faktur_supplier]" id="i_faktur_supplier_${index}">${item.i_faktur_supplier}</td>
                <td><input type="hidden" value="${item.i_supplier}" name="items[${index}][i_supplier]" id="i_supplier_${index}">${item.i_supplier}</td>
                <td><input type="hidden" value="${item.f_pkp}" name="items[${index}][f_pkp]" id="f_pkp_${index}">${item.f_pkp}</td>
                <td><input type="hidden" value="${item.e_type_makloon_name}" name="items[${index}][e_type_makloon_name]" id="e_type_makloon_name_${index}">${item.e_type_makloon_name}</td>
                <td><input type="hidden" value="${item.i_product_base}" name="items[${index}][i_product_base]" id="i_product_base_${index}">${item.i_product_base}</td>
                <td><input type="hidden" value="${item.e_color_name}" name="items[${index}][e_color_name]" id="e_color_name_${index}">${item.e_color_name}</td>
                <td><input type="hidden" value="${item.e_size_name}" name="items[${index}][e_size_name]" id="e_size_name_${index}">${item.e_size_name}</td>
                <td><input type="hidden" value="${item.i_satuan_code}" name="items[${index}][i_satuan_code]" id="i_satuan_code_${index}">${item.i_satuan_code}</td>
                <td><input type="hidden" value="${item.n_quantity}" name="items[${index}][n_quantity]" id="n_quantity_${index}">${item.n_quantity}</td>
                <td><input type="hidden" value="${item.v_price_exclude}" name="items[${index}][v_price_exclude]" id="v_price_exclude_${index}">${item.v_price_exclude}</td>                
                <td><input type="hidden" value="${item.v_discount}" name="items[${index}][v_discount]" id="v_discount_${index}">${item.v_discount}</td>
                <td><input type="hidden" value="${item.v_total}" name="items[${index}][v_total]" id="v_total_${index}">${item.v_total}</td>
                <td><input type="hidden" value="${item.v_dpp}" name="items[${index}][v_dpp]" id="v_dpp_${index}">${item.v_dpp}</td>
                <td><input type="hidden" value="${item.v_ppn}" name="items[${index}][v_ppn]" id="v_ppn_${index}">${item.v_ppn}
                    <input type="hidden" value="${item.i_bagian_ap}" name="items[${index}][i_bagian_ap]" id="i_bagian_ap_${index}">${item.i_bagian_ap}
                    <input type="hidden" value="${item.i_type_pajak}" name="items[${index}][i_type_pajak]" id="i_type_pajak_${index}">${item.i_type_pajak}
                    <input type="hidden" value="${item.n_supplier_toplength}" name="items[${index}][n_supplier_toplength]" id="n_supplier_toplength_${index}">${item.n_supplier_toplength}
                    <input type="hidden" value="${item.e_supplier_name}" name="items[${index}][e_supplier_name]" id="e_supplier_name_${index}">${item.e_supplier_name}
                </td>
            `;
                no++;
            })
        } else {
            $(`#submit`).attr('disabled', true);
        }
        $(`#data_result_upload`).html(
            `
        <form>
            <div class="table-responsive mt-3">
                <table id="tabledatay" class="table table-bordered table-hover table-striped" cellspacing="0" width="100%">
                    <thead>
                        <tr class="table-active">
                            <th class="text-center" style="width: 5%;">No</th>
                            <th class="text-center" style="width: 5%;">Nomor OM</th>
                            <th class="text-center" style="width: 5%;">SJ Keluar</th>
                            <th class="text-center" style="width: 5%;">Gudang SJ Keluar</th>
                            <th class="text-center" style="width: 5%;">SJ Supplier</th>
                            <th class="text-center" style="width: 5%;">Tgl SJ Supplier</th>
                            <th class="text-center" style="width: 5%;">Nomor Faktur</th>
                            <th class="text-center" style="width: 5%;">Kode Supplier</th>
                            <th class="text-center" style="width: 5%;">PKP</th>
                            <th class="text-center" style="width: 5%;">Nama Makloon</th>
                            <th class="text-center" style="width: 5%;">Kode Barang</th>
                            <th class="text-center" style="width: 5%;">Warna/Motif</th>
                            <th class="text-center" style="width: 5%;">Size</th>
                            <th class="text-center" style="width: 5%;">Satuan</th>
                            <th class="text-center" style="width: 5%;">Quantity</th>
                            <th class="text-center" style="width: 5%;">Harga Exclude</th>
                            <th class="text-center" style="width: 5%;">Diskon</th>
                            <th class="text-center" style="width: 5%;">Total</th>
                            <th class="text-center" style="width: 5%;">DPP</th>
                            <th class="text-center" style="width: 5%;">PPN</th>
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
        initDatatable();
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

            var table = $('#tabledatay').DataTable();
            var allHiddenData = [];

            table.rows().every(function() {
                var rowNode = this.node();

                var hiddenInputs = $(rowNode)
                    .find('input[type="hidden"]')
                    .serialize();

                if (hiddenInputs) {
                    allHiddenData.push(hiddenInputs);
                }
            });

            var finalSerialize = allHiddenData.join('&');

            $.ajax({
                type: "POST",
                data: finalSerialize,
                url: "<?= base_url($folder . '/cform/simpan_upload/'); ?>",
                dataType: "json",
                success: function(res) {
                    // var json = JSON.parse(res);
                    var status = res.status;
                    var message = res.message;
                    var data = res.data;
                    if (status == 'success') {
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

    function initDatatable() {
        $("#tabledatay").DataTable({
            paging: true,
            pagingType: "full_numbers",
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            order: [
                [1, 'asc']
            ],
            columnDefs: [{
                    orderable: false,
                    targets: [0],
                    className: "text-center"
                },
                {
                    orderable: false,
                    targets: [6, 7],
                    className: "text-right"
                },
            ],
            initComplete: function() {
                // $('.dt-buttons > button').removeClass('btn-secondary').addClass('btn-primary');
                $(".dt-buttons > a.buttons-page-length")
                    .removeClass("btn-success")
                    .addClass("btn-info");
                const customTooltipElement = document.querySelectorAll(
                    "[data-popup=tooltip-custom]"
                );
                if (customTooltipElement) {
                    customTooltipElement.forEach((e) => {
                        new bootstrap.Tooltip(e, {
                            customClass: "tooltip-custom",
                            // template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow border-teal"></div><div class="tooltip-inner bg-teal text-white"></div></div>'
                        });
                    });
                }
            },
            language: {
                decimal: "",
                emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
                infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
                infoPostFix: "",
                thousands: ".",
                lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
                loadingRecords: "Sedang memproses...",
                processing: "Sedang memproses...",
                search: "Cari:",
                searchPlaceholder: "Cari Data",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya",
                },
            },
        });
        $("#tabledatay").DataTable().on("draw.dt", function() {
            resetNumberTable("#tabledatay");
        });
    }

    function resetNumberTable(selectorName) {
        let i = 1;
        $(selectorName).DataTable().column(0, {
            search: 'applied',
            order: 'applied'
        }).nodes().each(function(cell) {
            cell.innerHTML = i++;
        });
    }
</script>