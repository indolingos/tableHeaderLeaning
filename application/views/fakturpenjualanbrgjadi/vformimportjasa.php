<style>
    @media (min-width: 1200px) {
        .modal-xl {
            max-width: 1440px;
            /* ukuran container XL */
        }
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-12 notekode">Upload Data Nota Penjualan Akan Otomtatis Melakukan Generate SPJ, SJ & Nota. Pastikan Data Sudah Benar ya!</label>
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
                            <a id="href" onclick="return export_data();"><button type="button" class="btn btn-primary btn-block btn-sm"><i class="fa fa-download mr-2"></i>Download Template</button> </a>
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
</div>
<script>
    $(document).ready(function() {
        // DROPIFY
        $('.dropify').dropify();
    });

    function refreshview() {
        show('<?= $folder; ?>/cform', '#main');
    }

    function export_data() {
        var dfrom = <?= $dfrom; ?>;
        var dto = <?= $dto; ?>;
        ShowScreenLoading(`#main`);
        $('#href').attr('href', '<?php echo site_url($folder . '/cform/export_jasa/' . $dfrom . '/' . $dto . '/'); ?>');
        setTimeout(function() {
            $('#href').removeAttr('href');
            RemoveScreenLoading(`#main`);
        }, 5000);
        return true;
    }

    function return_highlight(item, key) {
        return item.errors.includes(key) ? 'highlight' : 'table-danger';
    }

    function return_tooltip(item, key, text) {
        let message = `${text} ${item[key]} tidak ditemukan di dalam master!`;
        if(key == 'i_sj') message = `No dokumen ${item[key]} sudah ada di sistem`;
        if(key == 'i_nota') message = `No dokumen ${item[key]} sudah ada di sistem`;
        if(key == 'i_product_base') message = `${text} ${item[key]} tidak ada dalam no dokumen ${item['i_om']}. Pastikan Kode Product, Warna dan Size sesuai dengan master data! (Kecuali Material Warna dan Size diisi stripe saja (-) tanpa tanda kurung`;
        if(key == 'duplicate') message = `Data ini duplikat dalam file excel yang diupload!`;
        return item.errors.includes(key) ? `<i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                        class="btn btn-default" 
                                        data-container="body" 
                                        data-toggle="popover" 
                                        data-placement="bottom" 
                                        title="${message}">
                                    </i>` : '';
    }

    $("#upload").on("click", function() {
        var formData = new FormData();
        let fileInput = $('input[type=file]')[0].files[0];
        formData.append('userfile', $('input[type=file]')[0].files[0]);
        if(!fileInput) {
            return swal({
                title: "Maaf!",
                text: "Silahkan Pilih File Terlebih Dahulu :)",
                type: "info",
                showConfirmButton: false,
                timer: 1500
            });
        }
        $.ajax({
            type: "POST",
            url: "<?= base_url($folder . '/cform/upload_template_jasa'); ?>",
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            async: false,
            beforeSend: function() {
                ShowScreenLoading(`#main`);
            },
            success: function(res) {
                var json = JSON.parse(res);
                var status = json.status;
                var message = json.message;
                var data = json.data;
                // if (status == 'success') {
                $(`#data_result_upload`).html('');
                let tr_html = '';
                let no = 1;
                if (data?.data_invalid?.length > 0) {
                    data?.data_invalid?.forEach(function(item) {
                        tr_html += `<tr class="table-danger ${return_highlight(item, 'duplicate')}">
                            <td class="text-center">${no} ${return_tooltip(item, 'duplicate', 'Duplikat')}</td>
                            <td class="table-danger">${''}</td>
                            <td class="table-danger">${''}</td>
                            <td class="table-danger">${''}</td>
                            <td class="i_nota ${return_highlight(item, 'i_nota')}">${item.i_nota} ${return_tooltip(item, 'i_nota', 'No Nota')}</td>
                            <td class="d_spj_sj_nota ${return_highlight(item, 'd_spj_sj_nota')}">${item.d_spj_sj_nota} ${return_tooltip(item, 'd_spj_sj_nota', 'Tgl Nota')}</td>
                            <td class="d_terima_faktur ${return_highlight(item, 'd_terima_faktur')}">${item.d_terima_faktur} ${return_tooltip(item, 'd_terima_faktur', 'Tgl Terima Faktur')}</td>
                            <td class="d_jatuh_tempo ${return_highlight(item, 'd_jatuh_tempo')}">${item.d_jatuh_tempo} ${return_tooltip(item, 'd_jatuh_tempo', 'Tgl Jatuh Tempo')}</td>
                            <td class="i_pajak ${return_highlight(item, 'i_pajak')}">${item.i_pajak} ${return_tooltip(item, 'i_pajak', 'No Pajak')}</td>
                            <td class="d_pajak ${return_highlight(item, 'd_pajak')}">${item.d_pajak} ${return_tooltip(item, 'd_pajak', 'Tgl Pajak')}</td>
                            <td class="i_faktur_komersial ${return_highlight(item, 'i_faktur_komersial')}">${item.i_faktur_komersial} ${return_tooltip(item, 'i_faktur_komersial', 'No Faktur Komersial')}</td>
                            <td class="i_sj ${return_highlight(item, 'i_sj')}">${item.i_sj} ${return_tooltip(item, 'i_sj', 'No SJ')}</td>
                            <td class="d_receive ${return_highlight(item, 'd_receive')}">${item.d_receive} ${return_tooltip(item, 'd_receive', 'Tgl Terima')}</td>
                            <td class="i_customer ${return_highlight(item, 'i_customer')}">${item.i_customer} ${return_tooltip(item, 'i_customer', 'Kode Customer')}</td>
                            <td class="n_ppn ${return_highlight(item, 'n_ppn')}">${item.n_ppn} ${return_tooltip(item, 'n_ppn', 'PPN')}</td>
                            <td class="e_remark ${return_highlight(item, 'e_remark')}">${item.e_remark} ${return_tooltip(item, 'e_remark', 'Keterangan')}</td>
                            <td class="i_sales ${return_highlight(item, 'i_sales')}">${item.i_sales} ${return_tooltip(item, 'i_sales', 'Kode Sales')}</td>
                            <td class="i_area ${return_highlight(item, 'i_area')}">${item.i_area} ${return_tooltip(item, 'i_area', 'Kode Area')}</td>
                            <td class="i_harga ${return_highlight(item, 'i_harga')}">${item.i_harga} ${return_tooltip(item, 'i_harga', 'Kode Harga')}</td>
                            <td class="e_jenis_name ${return_highlight(item, 'e_jenis_name')}">${item.e_jenis_name} ${return_tooltip(item, 'e_jenis_name', 'Jenis Barang Keluar')}</td>
                            <td class="i_om ${return_highlight(item, 'i_om')}">${item.i_om} ${return_tooltip(item, 'i_om', 'Nomor OM')}</td>
                            <td class="e_jenis_produk ${return_highlight(item, 'e_jenis_produk')}">${item.e_jenis_produk} ${return_tooltip(item, 'e_jenis_produk', 'Jenis Produk')}</td>
                            <td class="i_product_base ${return_highlight(item, 'i_product_base')}">${item.i_product_base} ${return_tooltip(item, 'i_product_base', 'Kode Product')}</td>
                            <td class="e_color_name i_product_base ${return_highlight(item, 'e_color_name')}">${item.e_color_name} ${return_tooltip(item, 'e_color_name', 'Warna')}</td>
                            <td class="e_size_name i_product_base ${return_highlight(item, 'e_size_name')}">${item.e_size_name} ${return_tooltip(item, 'e_size_name', 'Size')}</td>
                            <td class="n_quantity ${return_highlight(item, 'n_quantity')}">${item.n_quantity} ${return_tooltip(item, 'n_quantity', 'Qty')}</td>
                            <td class="v_price ${return_highlight(item, 'v_price')}">${item.v_price} ${return_tooltip(item, 'v_price', 'Harga')}</td>
                            <td class="n_diskon1 ${return_highlight(item, 'n_diskon1')}">${item.n_diskon1} ${return_tooltip(item, 'n_diskon1', 'Diskon 1')}</td>
                            <td class="n_diskon2 ${return_highlight(item, 'n_diskon2')}">${item.n_diskon2} ${return_tooltip(item, 'n_diskon2', 'Diskon 2')}</td>
                            <td class="n_diskon3 ${return_highlight(item, 'n_diskon3')}">${item.n_diskon3} ${return_tooltip(item, 'n_diskon3', 'Diskon 3')}</td>
                            <td class="i_bagian_realisasi ${return_highlight(item, 'i_bagian_realisasi')}">${item.i_bagian_realisasi} ${return_tooltip(item, 'i_bagian_realisasi', 'Bagian Realisasi')}</td>
                        `;
                        no++;
                    })
                }
                if (data?.data_valid?.length > 0) {
                    $(`#submit`).attr('disabled', false);
                    data?.data_valid?.forEach(function(item, index) {
                        tr_html += `<tr class="table-success">
                            <td class="text-center">${no}</td>
                            <td><input type="hidden" value="${item.i_bagian_spj}" name="items[${index}][i_bagian_spj]" id="i_bagian_spj_${index}">${item.i_bagian_spj}</td>
                            <td><input type="hidden" value="${item.i_bagian_sj}" name="items[${index}][i_bagian_sj]" id="i_bagian_sj_${index}">${item.i_bagian_sj}</td>
                            <td><input type="hidden" value="${item.i_bagian_nota}" name="items[${index}][i_bagian_nota]" id="i_bagian_nota_${index}">${item.i_bagian_nota}</td>
                            <td><input type="hidden" value="${item.i_nota}" name="items[${index}][i_nota]" id="i_nota_${index}">${item.i_nota}</td>
                            <td><input type="hidden" value="${item.d_spj_sj_nota}" name="items[${index}][d_spj_sj_nota]" id="d_spj_sj_nota_${index}">${item.d_spj_sj_nota}</td>
                            <td><input type="hidden" value="${item.d_terima_faktur}" name="items[${index}][d_terima_faktur]" id="d_terima_faktur_${index}">${item.d_terima_faktur}</td>
                            <td><input type="hidden" value="${item.d_jatuh_tempo}" name="items[${index}][d_jatuh_tempo]" id="d_jatuh_tempo_${index}">${item.d_jatuh_tempo}</td>
                            <td><input type="hidden" value="${item.i_pajak}" name="items[${index}][i_pajak]" id="i_pajak_${index}">${item.i_pajak}</td>
                            <td><input type="hidden" value="${item.d_pajak}" name="items[${index}][d_pajak]" id="d_pajak_${index}">${item.d_pajak}</td>
                            <td><input type="hidden" value="${item.i_faktur_komersial}" name="items[${index}][i_faktur_komersial]" id="i_faktur_komersial_${index}">${item.i_faktur_komersial}</td>
                            <td><input type="hidden" value="${item.i_sj}" name="items[${index}][i_sj]" id="i_sj_${index}">${item.i_sj}</td>
                            <td><input type="hidden" value="${item.d_receive}" name="items[${index}][d_receive]" id="d_receive_${index}">${item.d_receive}</td>
                            <td><input type="hidden" value="${item.i_customer}" name="items[${index}][i_customer]" id="i_customer_${index}">${item.i_customer}</td>
                            <td><input type="hidden" value="${item.n_ppn}" name="items[${index}][n_ppn]" id="n_ppn_${index}">${item.n_ppn}</td>
                            <td><input type="hidden" value="${item.e_remark}" name="items[${index}][e_remark]" id="e_remark_${index}">${item.e_remark}</td>
                            <td><input type="hidden" value="${item.i_sales}" name="items[${index}][i_sales]" id="i_sales_${index}">${item.i_sales}</td>
                            <td><input type="hidden" value="${item.i_area}" name="items[${index}][i_area]" id="i_area_${index}">${item.i_area}</td>
                            <td><input type="hidden" value="${item.i_harga}" name="items[${index}][i_harga]" id="i_harga_${index}">${item.i_harga}</td>
                            <td><input type="hidden" value="${item.e_jenis_name}" name="items[${index}][e_jenis_name]" id="e_jenis_name_${index}">${item.e_jenis_name}</td>
                            <td><input type="hidden" value="${item.i_om}" name="items[${index}][i_om]" id="i_om_${index}">${item.i_om}</td>
                            <td><input type="hidden" value="${item.e_jenis_produk}" name="items[${index}][e_jenis_produk]" id="e_jenis_produk_${index}">${item.e_jenis_produk}</td>
                            <td><input type="hidden" value="${item.i_product_base}" name="items[${index}][i_product_base]" id="i_product_base_${index}">${item.i_product_base}</td>
                            <td><input type="hidden" value="${item.e_color_name}" name="items[${index}][e_color_name]" id="e_color_name_${index}">${item.e_color_name}</td>
                            <td><input type="hidden" value="${item.e_size_name}" name="items[${index}][e_size_name]" id="e_size_name_${index}">${item.e_size_name}</td>
                            <td><input type="hidden" value="${item.n_quantity}" name="items[${index}][n_quantity]" id="n_quantity_${index}">${item.n_quantity}</td>
                            <td><input type="hidden" value="${item.v_price}" name="items[${index}][v_price]" id="v_price_${index}">${item.v_price}</td>
                            <td><input type="hidden" value="${item.n_diskon1}" name="items[${index}][n_diskon1]" id="n_diskon1_${index}">${item.n_diskon1}</td>
                            <td><input type="hidden" value="${item.n_diskon2}" name="items[${index}][n_diskon2]" id="n_diskon2_${index}">${item.n_diskon2}</td>
                            <td><input type="hidden" value="${item.n_diskon3}" name="items[${index}][n_diskon3]" id="n_diskon3_${index}">${item.n_diskon3}</td>
                            <td><input type="hidden" value="${item.i_bagian_realisasi}" name="items[${index}][i_bagian_realisasi]" id="i_bagian_realisasi_${index}">${item.i_bagian_realisasi}</td>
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
                                        <th class="text-center" style="width: 5%;">Bagian SPJ</th>
                                        <th class="text-center" style="width: 5%;">Bagian SJ</th>
                                        <th class="text-center" style="width: 5%;">Bagian Nota</th>
                                        <th class="text-center" style="width: 5%;">No Nota</th>
                                        <th class="text-center" style="width: 5%;">Tgl Nota</th>
                                        <th class="text-center" style="width: 5%;">Tgl Terima Faktur</th>
                                        <th class="text-center" style="width: 5%;">Tgl Jatuh Tempo</th>
                                        <th class="text-center" style="width: 5%;">No Pajak</th>
                                        <th class="text-center" style="width: 5%;">Tgl Pajak</th>
                                        <th class="text-center" style="width: 5%;">No Faktur Komersial</th>
                                        <th class="text-center" style="width: 5%;">No SJ</th>
                                        <th class="text-center" style="width: 5%;">Tgl Terima</th>
                                        <th class="text-center" style="width: 5%;">Kode Customer</th>
                                        <th class="text-center" style="width: 5%;">PPN</th>
                                        <th class="text-center" style="width: 5%;">Keterangan</th>
                                        <th class="text-center" style="width: 5%;">Kode Sales</th>
                                        <th class="text-center" style="width: 5%;">Kode Area</th>
                                        <th class="text-center" style="width: 5%;">Kode Harga</th>
                                        <th class="text-center" style="width: 5%;">Jenis Barang Keluar</th>
                                        <th class="text-center" style="width: 5%;">Nomor OM</th>
                                        <th class="text-center" style="width: 5%;">Jenis Produk</th>
                                        <th class="text-center" style="width: 5%;">Kode Product</th>
                                        <th class="text-center" style="width: 5%;">Warna</th>
                                        <th class="text-center" style="width: 5%;">Size</th>
                                        <th class="text-center" style="width: 5%;">Qty</th>
                                        <th class="text-center" style="width: 5%;">Harga</th>
                                        <th class="text-center" style="width: 5%;">Diskon 1</th>
                                        <th class="text-center" style="width: 5%;">Diskon 2</th>
                                        <th class="text-center" style="width: 5%;">Diskon 3</th>
                                        <th class="text-center" style="width: 5%;">Bagian Realisasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${tr_html}
                                </tbody>
                            </table>
                        </div>
                    </form>`
                );
                /* } else {
                    swal({
                        title: "Gagal!",
                        text: "File Gagal Diupload :)",
                        type: "error",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } */
                RemoveScreenLoading(`#main`);
                swal({
                    title: "Success!",
                    text: "Hasil preview upload data customer :)",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
                popover();
                initDatatable();
                /* setTimeout(function() {
                    swal({
                        title: "Success!",
                        text: `Data Excel: ${data?.count_before} Baris\n Data Preview: ${data?.count_after}\n Data Duplikat: ${data?.count_after - data?.count_before} Baris`,
                        type: "success",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }, 3000); */
            },
        });
    });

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

            table.rows().every(function () {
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
                data: /* $("form").serialize() */ finalSerialize,
                url: "<?= base_url($folder . '/cform/simpan_upload_jasa/'); ?>",
                dataType: "json",
                beforeSend: function() {
                    ShowScreenLoading(`#main`);
                },
                success: function(res) {
                    RemoveScreenLoading(`#main`);
                    // var json = JSON.parse(res);
                    var status = res.status;
                    var message = res.message;
                    var data = res.data;
                    if (status == 'success') {
                        $("#id").val(data.id);
                        swal("Sukses!", "Data SPJ, SJ, Nota Berhasil Disimpan :)", "success");
                        $("input, #submit, #upload").attr("disabled", true);
                    } else if (status == "ada") {
                        swal("Maaf :(", "Data SPJ, SJ, Nota Sudah Ada :(", "error");
                        // Aktifkan lagi tombol swal
                        $swalConfirm.prop("disabled", false).text("Huft!");
                    } else {
                        swal("Maaf :(", "Data SPJ, SJ, Nota Gagal Disimpan :(", "error");
                        $swalConfirm.prop("disabled", false).text("Huft!");
                    }
                },
                error: function() {
                    RemoveScreenLoading(`#main`);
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
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [[1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [0], className: "text-center" },
                { orderable: false, targets: [6,7], className: "text-right" },
            ],
            initComplete: function () {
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
        $("#tabledatay").DataTable().on("draw.dt", function () {
            resetNumberTable("#tabledatay");          
        });
    }

    function resetNumberTable(selectorName) {
        let i = 1;
        $(selectorName).DataTable().column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell) {
            cell.innerHTML = i++;
        });
    }
</script>