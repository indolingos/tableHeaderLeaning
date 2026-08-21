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
                    onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-12 notekode">Upload Data Supplier Harus Sesuai Kode Supplier-nya. Pastikan Data Sudah Benar ya!</label>
                        <div class="col-sm-12">
                            <input type="file" id="input-file-now" name="userfile" class="dropify" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <button type="button" id="submit" disabled class="btn btn-success btn-block btn-sm"> <i class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/','#main')"> <i class="fa fa-lg fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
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
        ShowScreenLoading(`#main`);
        $('#href').attr('href', '<?php echo site_url($folder . '/cform/export/'); ?>');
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
        let message = `${text} ${item[key]} tidak ditemukan di dalam database!`;
        if (key == 'i_supplier') message = `No supplier ${item[key]} sudah ada di sistem`;
        let position = 'bottom';
        if (key == 'duplicate') {
            message = `Data duplikat ditemukan di dalam file excel!`;
            position = 'right';
        }
        return item.errors.includes(key) ? `<i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                        class="btn btn-default"
                                        data-container="body"
                                        data-toggle="popover"
                                        data-placement="${position}"
                                        title="${message}">
                                    </i>` : '';
    }

    $("#upload").on("click", function() {
        var formData = new FormData();
        let fileInput = $('input[type=file]')[0].files[0];
        formData.append('userfile', $('input[type=file]')[0].files[0]);
        if (!fileInput) {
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
            url: "<?= base_url($folder . '/cform/upload_template'); ?>",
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
                            <td class="i_supplier ${return_highlight(item, 'i_supplier')}">${item.i_supplier} ${return_tooltip(item, 'i_supplier', 'Kode Supplier')}</td>
                            <td class="e_supplier_name ${return_highlight(item, 'e_supplier_name')}">${item.e_supplier_name} ${return_tooltip(item, 'e_supplier_name', 'Nama Supplier')}</td>
                            <td class="e_supplier_address ${return_highlight(item, 'e_supplier_address')}">${item.e_supplier_address} ${return_tooltip(item, 'e_supplier_address', 'Alamat Supplier')}</td>
                            <td class="e_supplier_ownername ${return_highlight(item, 'e_supplier_ownername')}">${item.e_supplier_ownername} ${return_tooltip(item, 'e_supplier_ownername', 'Nama Pemilik Supplier')}</td>
                            <td class="e_supplier_phone ${return_highlight(item, 'e_supplier_phone')}">${item.e_supplier_phone} ${return_tooltip(item, 'e_supplier_phone', 'Telepon Supplier')}</td>
                            <td class="e_supplier_fax ${return_highlight(item, 'e_supplier_fax')}">${item.e_supplier_fax} ${return_tooltip(item, 'e_supplier_fax', 'Fax Supplier')}</td>
                            <td class="e_supplier_postalcode ${return_highlight(item, 'e_supplier_postalcode')}">${item.e_supplier_postalcode} ${return_tooltip(item, 'e_supplier_postalcode', 'Kode Pos Supplier')}</td>
                            <td class="e_supplier_city ${return_highlight(item, 'e_supplier_city')}">${item.e_supplier_city} ${return_tooltip(item, 'e_supplier_city', 'Kota Supplier')}</td>
                            <td class="f_pkp ${return_highlight(item, 'f_pkp')}">${item.f_pkp} ${return_tooltip(item, 'f_pkp', 'Status PKP')}</td>
                            <td class="i_type_pajak ${return_highlight(item, 'i_type_pajak')}">${item.i_type_pajak} ${return_tooltip(item, 'i_type_pajak', 'Jenis Pajak')}</td>
                            <td class="i_supplier_npwp ${return_highlight(item, 'i_supplier_npwp')}">${item.i_supplier_npwp} ${return_tooltip(item, 'i_supplier_npwp', 'NPWP Supplier')}</td>
                            <td class="e_npwp_name ${return_highlight(item, 'e_npwp_name')}">${item.e_npwp_name} ${return_tooltip(item, 'e_npwp_name', 'Nama NPWP')}</td>
                            <td class="e_npwp_address ${return_highlight(item, 'e_npwp_address')}">${item.e_npwp_address} ${return_tooltip(item, 'e_npwp_address', 'Alamat NPWP')}</td>
                            <td class="n_supplier_toplength ${return_highlight(item, 'n_supplier_toplength')}">${item.n_supplier_toplength} ${return_tooltip(item, 'n_supplier_toplength', 'Top Length Supplier')}</td>
                            <td class="i_supplier_group ${return_highlight(item, 'i_supplier_group')}">${item.i_supplier_group} ${return_tooltip(item, 'i_supplier_group', 'Kelompok Supplier')}</td>
                            <td class="i_type_industry ${return_highlight(item, 'i_type_industry')}">${item.i_type_industry} ${return_tooltip(item, 'i_type_industry', 'Jenis Industri Supplier')}</td>
                            <td class="i_level ${return_highlight(item, 'i_level')}">${item.i_level} ${return_tooltip(item, 'i_level', 'Level Perusahaan Supplier')}</td>
                            <td class="i_bank ${return_highlight(item, 'i_bank')}">${item.i_bank} ${return_tooltip(item, 'i_bank', 'Bank Supplier')}</td>
                            <td class="i_no_rekening ${return_highlight(item, 'i_no_rekening')}">${item.i_no_rekening} ${return_tooltip(item, 'i_no_rekening', 'Nomor Rekening Supplier')}</td>
                            <td class="e_nama_rekening ${return_highlight(item, 'e_nama_rekening')}">${item.e_nama_rekening} ${return_tooltip(item, 'e_nama_rekening', 'Nama Rekening Supplier')}</td>
                            <td class="n_diskon ${return_highlight(item, 'n_diskon')}">${item.n_diskon} ${return_tooltip(item, 'n_diskon', 'Diskon Supplier')}</td>
                            <td class="i_kepala_pusat ${return_highlight(item, 'i_kepala_pusat')}">${item.i_kepala_pusat} ${return_tooltip(item, 'i_kepala_pusat', 'Kepala Pusat Supplier')}</td>
                            <td class="jenis_pembelian ${return_highlight(item, 'jenis_pembelian')}">${item.jenis_pembelian} ${return_tooltip(item, 'jenis_pembelian', 'Jenis Pembelian Supplier')}</td>
                            <td class="id_kategori_jahit ${return_highlight(item, 'id_kategori_jahit')}">${item.id_kategori_jahit} ${return_tooltip(item, 'id_kategori_jahit', 'ID Kategori Jahit Supplier')}</td>
                            <td class="id_company_erp ${return_highlight(item, 'id_company_erp')}">${item.id_company_erp} ${return_tooltip(item, 'id_company_erp', 'ID Perusahaan ERP Supplier')}</td>
                            <td class="v_tarif_pph ${return_highlight(item, 'v_tarif_pph')}">${item.v_tarif_pph} ${return_tooltip(item, 'v_tarif_pph', 'Tarif PPH Supplier')}</td>
                            <td class="n_tarif ${return_highlight(item, 'n_tarif')}">${item.n_tarif} ${return_tooltip(item, 'n_tarif', 'Tarif Supplier')}</td>
                            <td class="id_jenis_pph ${return_highlight(item, 'id_jenis_pph')}">${item.id_jenis_pph} ${return_tooltip(item, 'id_jenis_pph', 'ID Jenis PPH Supplier')}</td>
                            <td class="id_type_makloon ${return_highlight(item, 'id_type_makloon')}">${item.id_type_makloon} ${return_tooltip(item, 'id_type_makloon', 'ID Type Makloon Supplier')}</td>
                            <td class="e_supplier_kelompok">${item.e_supplier_kelompok}</td>
                            <td class="e_supplier_origin">${item.e_supplier_origin}</td>
                        `;
                        no++;
                    })
                }
                if (data?.data_valid?.length > 0) {
                    $(`#submit`).attr('disabled', false);
                    data?.data_valid?.forEach(function(item, index) {
                        tr_html += `<tr class="table-success">
                            <td class="text-center">${no}</td>
                            <td><input type="hidden" value="${item.i_supplier}" name="items[${index}][i_supplier]" id="i_supplier_${index}">${item.i_supplier}</td>
                            <td><input type="hidden" value="${item.e_supplier_name}" name="items[${index}][e_supplier_name]" id="e_supplier_name_${index}">${item.e_supplier_name}</td>
                            <td><input type="hidden" value="${item.e_supplier_address}" name="items[${index}][e_supplier_address]" id="e_supplier_address_${index}">${item.e_supplier_address}</td>
                            <td><input type="hidden" value="${item.e_supplier_ownername}" name="items[${index}][e_supplier_ownername]" id="e_supplier_ownername_${index}">${item.e_supplier_ownername}</td>
                            <td><input type="hidden" value="${item.e_supplier_phone}" name="items[${index}][e_supplier_phone]" id="e_supplier_phone_${index}">${item.e_supplier_phone}</td>
                            <td><input type="hidden" value="${item.e_supplier_fax}" name="items[${index}][e_supplier_fax]" id="e_supplier_fax_${index}">${item.e_supplier_fax}</td>
                            <td><input type="hidden" value="${item.e_supplier_postalcode}" name="items[${index}][e_supplier_postalcode]" id="e_supplier_postalcode_${index}">${item.e_supplier_postalcode}</td>
                            <td><input type="hidden" value="${item.e_supplier_city}" name="items[${index}][e_supplier_city]" id="e_supplier_city_${index}">${item.e_supplier_city}</td>
                            <td><input type="hidden" value="${item.f_pkp}" name="items[${index}][f_pkp]" id="f_pkp_${index}">${item.f_pkp}</td>
                            <td><input type="hidden" value="${item.i_type_pajak}" name="items[${index}][i_type_pajak]" id="i_type_pajak_${index}">${item.i_type_pajak}</td>
                            <td><input type="hidden" value="${item.i_supplier_npwp}" name="items[${index}][i_supplier_npwp]" id="i_supplier_npwp_${index}">${item.i_supplier_npwp}</td>
                            <td><input type="hidden" value="${item.e_npwp_name}" name="items[${index}][e_npwp_name]" id="e_npwp_name_${index}">${item.e_npwp_name}</td>
                            <td><input type="hidden" value="${item.e_npwp_address}" name="items[${index}][e_npwp_address]" id="e_npwp_address_${index}">${item.e_npwp_address}</td>
                            <td><input type="hidden" value="${item.n_supplier_toplength}" name="items[${index}][n_supplier_toplength]" id="n_supplier_toplength_${index}">${item.n_supplier_toplength}</td>
                            <td><input type="hidden" value="${item.i_supplier_group}" name="items[${index}][i_supplier_group]" id="i_supplier_group_${index}">${item.i_supplier_group}</td>
                            <td><input type="hidden" value="${item.i_type_industry}" name="items[${index}][i_type_industry]" id="i_type_industry_${index}">${item.i_type_industry}</td>
                            <td><input type="hidden" value="${item.i_level}" name="items[${index}][i_level]" id="i_level_${index}">${item.i_level}</td>
                            <td><input type="hidden" value="${item.i_bank}" name="items[${index}][i_bank]" id="i_bank_${index}">${item.i_bank}</td>
                            <td><input type="hidden" value="${item.i_no_rekening}" name="items[${index}][i_no_rekening]" id="i_no_rekening_${index}">${item.i_no_rekening}</td>
                            <td><input type="hidden" value="${item.e_nama_rekening}" name="items[${index}][e_nama_rekening]" id="e_nama_rekening_${index}">${item.e_nama_rekening}</td>
                            <td><input type="hidden" value="${item.n_diskon}" name="items[${index}][n_diskon]" id="n_diskon_${index}">${item.n_diskon}</td>
                            <td><input type="hidden" value="${item.i_kepala_pusat}" name="items[${index}][i_kepala_pusat]" id="i_kepala_pusat_${index}">${item.i_kepala_pusat}</td>
                            <td><input type="hidden" value="${item.jenis_pembelian}" name="items[${index}][jenis_pembelian]" id="jenis_pembelian_${index}">${item.jenis_pembelian}</td>
                            <td><input type="hidden" value="${item.id_kategori_jahit}" name="items[${index}][id_kategori_jahit]" id="id_kategori_jahit_${index}">${item.id_kategori_jahit}</td>
                            <td><input type="hidden" value="${item.id_company_erp}" name="items[${index}][id_company_erp]" id="id_company_erp_${index}">${item.id_company_erp}</td>
                            <td><input type="hidden" value="${item.v_tarif_pph}" name="items[${index}][v_tarif_pph]" id="v_tarif_pph_${index}">${item.v_tarif_pph}</td>
                            <td><input type="hidden" value="${item.n_tarif}" name="items[${index}][n_tarif]" id="n_tarif_${index}">${item.n_tarif}</td>
                            <td><input type="hidden" value="${item.id_jenis_pph}" name="items[${index}][id_jenis_pph]" id="id_jenis_pph_${index}">${item.id_jenis_pph}</td>
                            <td><input type="hidden" value="${item.id_type_makloon}" name="items[${index}][id_type_makloon]" id="id_type_makloon_${index}">${item.id_type_makloon}</td>
                            <td><input type="hidden" value="${item.e_supplier_kelompok}" name="items[${index}][e_supplier_kelompok]" id="e_supplier_kelompok_${index}">${item.e_supplier_kelompok}</td>
                            <td><input type="hidden" value="${item.e_supplier_origin}" name="items[${index}][e_supplier_origin]" id="e_supplier_origin_${index}">${item.e_supplier_origin}</td>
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
                                        <th class="text-center" style="width: 5%;">Kode Supplier*</th>
                                        <th class="text-center" style="width: 5%;">Nama Supplier*</th>
                                        <th class="text-center" style="width: 5%;">Alamat*</th>
                                        <th class="text-center" style="width: 5%;">Nama Pemilik</th>
                                        <th class="text-center" style="width: 5%;">Nomor Telepon</th>
                                        <th class="text-center" style="width: 5%;">Fax</th>
                                        <th class="text-center" style="width: 5%;">Kode Pos</th>
                                        <th class="text-center" style="width: 5%;">Kota*</th>
                                        <th class="text-center" style="width: 5%;">PKP*</th>
                                        <th class="text-center" style="width: 5%;">Type Pajak*</th>
                                        <th class="text-center" style="width: 5%;">Nomor NPWP</th>
                                        <th class="text-center" style="width: 5%;">Nama NPWP</th>
                                        <th class="text-center" style="width: 5%;">Alamat NPWP</th>
                                        <th class="text-center" style="width: 5%;">TOP*</th>
                                        <th class="text-center" style="width: 5%;">Kategori Partner</th>
                                        <th class="text-center" style="width: 5%;">Jenis Partner</th>
                                        <th class="text-center" style="width: 5%;">Level</th>
                                        <th class="text-center" style="width: 5%;">Kode Bank</th>
                                        <th class="text-center" style="width: 5%;">Nomor Rekening 1</th>
                                        <th class="text-center" style="width: 5%;">Nama Rekening 1</th>
                                        <th class="text-center" style="width: 5%;">Diskon 1</th>
                                        <th class="text-center" style="width: 5%;">Kode Kepala Partner</th>
                                        <th class="text-center" style="width: 5%;">Jenis Pembelian</th>
                                        <th class="text-center" style="width: 5%;">Kategori Jahit</th>
                                        <th class="text-center" style="width: 5%;">Kode Perusahaan ERP</th>
                                        <th class="text-center" style="width: 5%;">Nominal Tarif PPh</th>
                                        <th class="text-center" style="width: 5%;">Nilai Tarif PPh</th>
                                        <th class="text-center" style="width: 5%;">Jenis PPh</th>
                                        <th class="text-center" style="width: 5%;">Tipe Makloon</th>
                                        <th class="text-center" style="width: 5%;">Kelompok Supplier</th>
                                        <th class="text-center" style="width: 5%;">Asal Supplier</th>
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
                    text: "Hasil preview upload data Supplier :)",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
                popover();
                initDatatable();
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
                data: /* $("form").serialize() */ finalSerialize,
                url: "<?= base_url($folder . '/cform/simpan_upload/'); ?>",
                dataType: "json",
                beforeSend: function() {
                    ShowScreenLoading(`#main`);
                },
                success: function(res) {
                    // var json = JSON.parse(res);
                    var status = res.status;
                    var message = res.message;
                    var data = res.data;
                    if (status == 'success') {
                        $("#id").val(data.id);
                        swal("Sukses!", "Data Supplier Berhasil Disimpan :)", "success");
                        $("input, #submit, #upload").attr("disabled", true);
                    } else if (status == "ada") {
                        swal("Maaf :(", "Data Supplier Sudah Ada :(", "error");
                        // Aktifkan lagi tombol swal
                        $swalConfirm.prop("disabled", false).text("Huft!");
                    } else {
                        swal("Maaf :(", "Data Supplier Gagal Disimpan :(", "error");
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
