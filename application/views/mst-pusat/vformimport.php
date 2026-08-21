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
                        <label class="col-md-12 notekode">Upload Data Customer Harus Sesuai Kodelangnya. Pastikan Data Sudah Benar ya!</label>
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
        if (key == 'i_customer') message = `No customer ${item[key]} sudah ada di sistem`;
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
                            <td class="d_survey ${return_highlight(item, 'd_survey')}">${item.d_survey} ${return_tooltip(item, 'd_survey', 'Tanggal Survey Toko')}</td>
                            <td class="id_periode_kunjungan ${return_highlight(item, 'id_periode_kunjungan')}">${item.id_periode_kunjungan} ${return_tooltip(item, 'id_periode_kunjungan', 'Periode Kunjungan')}</td>
                            <td class="i_customer ${return_highlight(item, 'i_customer')}">${item.i_customer} ${return_tooltip(item, 'i_customer', 'Kode Pelanggan*')}</td>
                            <td class="id_provinsi ${return_highlight(item, 'id_provinsi')}">${item.id_provinsi} ${return_tooltip(item, 'id_provinsi', 'Provinsi*')}</td>
                            <td class="id_kota ${return_highlight(item, 'id_kota')}">${item.id_kota} ${return_tooltip(item, 'id_kota', 'Kota / Kabupaten*')}</td>
                            <td class="id_kecamatan ${return_highlight(item, 'id_kecamatan')}">${item.id_kecamatan} ${return_tooltip(item, 'id_kecamatan', 'Kecamatan*')}</td>
                            <td class="id_kelurahan ${return_highlight(item, 'id_kelurahan')}">${item.id_kelurahan} ${return_tooltip(item, 'id_kelurahan', 'Kelurahan*')}</td>
                            <td class="i_latitude ${return_highlight(item, 'i_latitude')}">${item.i_latitude} ${return_tooltip(item, 'i_latitude', 'Latitude*')}</td>
                            <td class="i_longitude ${return_highlight(item, 'i_longitude')}">${item.i_longitude} ${return_tooltip(item, 'i_longitude', 'Longitude*')}</td>
                            <td class="e_customer_name ${return_highlight(item, 'e_customer_name')}">${item.e_customer_name} ${return_tooltip(item, 'e_customer_name', 'Nama Customer*')}</td>
                            <td class="id_area ${return_highlight(item, 'id_area')}">${item.id_area} ${return_tooltip(item, 'id_area', 'Area*')}</td>
                            <td class="id_city ${return_highlight(item, 'id_city')}">${item.id_city} ${return_tooltip(item, 'id_city', 'Kota*')}</td>
                            <td class="e_customer_address ${return_highlight(item, 'e_customer_address')}">${item.e_customer_address} ${return_tooltip(item, 'e_customer_address', 'Alamat*')}</td>
                            <td class="e_shipping_address ${return_highlight(item, 'e_shipping_address')}">${item.e_shipping_address} ${return_tooltip(item, 'e_shipping_address', 'Alamat Kirim*')}</td>
                            <td class="e_billing_address ${return_highlight(item, 'e_billing_address')}">${item.e_billing_address} ${return_tooltip(item, 'e_billing_address', 'Alamat Penagihan*')}</td>
                            <td class="e_penanda_toko ${return_highlight(item, 'e_penanda_toko')}">${item.e_penanda_toko} ${return_tooltip(item, 'e_penanda_toko', 'Penanda Toko')}</td>
                            <td class="e_customer_phone ${return_highlight(item, 'e_customer_phone')}">${item.e_customer_phone} ${return_tooltip(item, 'e_customer_phone', 'Nomor Telepon')}</td>
                            <td class="e_customer_fax ${return_highlight(item, 'e_customer_fax')}">${item.e_customer_fax} ${return_tooltip(item, 'e_customer_fax', 'Fax')}</td>
                            <td class="n_building_m2 ${return_highlight(item, 'n_building_m2')}">${item.n_building_m2} ${return_tooltip(item, 'n_building_m2', 'Luas Toko (M2)')}</td>
                            <td class="d_tanggal ${return_highlight(item, 'd_tanggal')}">${item.d_tanggal} ${return_tooltip(item, 'd_tanggal', 'Tanggal Daftar*')}</td>
                            <td class="d_start ${return_highlight(item, 'd_start')}">${item.d_start} ${return_tooltip(item, 'd_start', 'Tanggal Mulai Usaha')}</td>
                            <td class="id_status_customer ${return_highlight(item, 'id_status_customer')}">${item.id_status_customer} ${return_tooltip(item, 'id_status_customer', 'Status Toko')}</td>
                            <td class="e_customer_postalcode ${return_highlight(item, 'e_customer_postalcode')}">${item.e_customer_postalcode} ${return_tooltip(item, 'e_customer_postalcode', 'Kode Pos')}</td>
                            <td class="i_nik ${return_highlight(item, 'i_nik')}">${item.i_nik} ${return_tooltip(item, 'i_nik', 'No. KTP (NIK)*')}</td>
                            <td class="e_nik_name ${return_highlight(item, 'e_nik_name')}">${item.e_nik_name} ${return_tooltip(item, 'e_nik_name', 'Nama Di KTP*')}</td>
                            <td class="e_tempat_lahir_owner ${return_highlight(item, 'e_tempat_lahir_owner')}">${item.e_tempat_lahir_owner} ${return_tooltip(item, 'e_tempat_lahir_owner', 'Tempat Lahir')}</td>
                            <td class="e_tanggal_lahir_owner ${return_highlight(item, 'e_tanggal_lahir_owner')}">${item.e_tanggal_lahir_owner} ${return_tooltip(item, 'e_tanggal_lahir_owner', 'Tanggal Lahir')}</td>
                            <td class="e_jenis_kelamin_owner ${return_highlight(item, 'e_jenis_kelamin_owner')}">${item.e_jenis_kelamin_owner} ${return_tooltip(item, 'e_jenis_kelamin_owner', 'Jenis Kelamin')}</td>
                            <td class="id_agama ${return_highlight(item, 'id_agama')}">${item.id_agama} ${return_tooltip(item, 'id_agama', 'Agama')}</td>
                            <td class="id_status_pernikahan ${return_highlight(item, 'id_status_pernikahan')}">${item.id_status_pernikahan} ${return_tooltip(item, 'id_status_pernikahan', 'Status Pernikahan')}</td>
                            <td class="e_customer_contact ${return_highlight(item, 'e_customer_contact')}">${item.e_customer_contact} ${return_tooltip(item, 'e_customer_contact', 'Contact Person')}</td>
                            <td class="e_email ${return_highlight(item, 'e_email')}">${item.e_email} ${return_tooltip(item, 'e_email', 'Email')}</td>
                            <td class="n_umur ${return_highlight(item, 'n_umur')}">${item.n_umur} ${return_tooltip(item, 'n_umur', 'Umur')}</td>
                            <td class="e_nama_pasangan_pemilik ${return_highlight(item, 'e_nama_pasangan_pemilik')}">${item.e_nama_pasangan_pemilik} ${return_tooltip(item, 'e_nama_pasangan_pemilik', 'Nama Pasangan Pemilik')}</td>
                            <td class="e_tempat_lahir_pasangan_owner ${return_highlight(item, 'e_tempat_lahir_pasangan_owner')}">${item.e_tempat_lahir_pasangan_owner} ${return_tooltip(item, 'e_tempat_lahir_pasangan_owner', 'Tempat Lahir Pasangan')}</td>
                            <td class="n_umur_pasangan ${return_highlight(item, 'n_umur_pasangan')}">${item.n_umur_pasangan} ${return_tooltip(item, 'n_umur_pasangan', 'Umur Pasangan')}</td>
                            <td class="e_nik_alamat ${return_highlight(item, 'e_nik_alamat')}">${item.e_nik_alamat} ${return_tooltip(item, 'e_nik_alamat', 'Alamat di KTP*')}</td>
                            <td class="e_alamat_rumah ${return_highlight(item, 'e_alamat_rumah')}">${item.e_alamat_rumah} ${return_tooltip(item, 'e_alamat_rumah', 'Alamat Rumah*')}</td>
                            <td class="id_accessible_by ${return_highlight(item, 'id_accessible_by')}">${item.id_accessible_by} ${return_tooltip(item, 'id_accessible_by', 'Lokasi Bisa Dilalui oleh')}</td>
                            <td class="f_biaya_parkir ${return_highlight(item, 'f_biaya_parkir')}">${item.f_biaya_parkir} ${return_tooltip(item, 'f_biaya_parkir', 'Biaya Parkir')}</td>
                            <td class="f_biaya_kuli ${return_highlight(item, 'f_biaya_kuli')}">${item.f_biaya_kuli} ${return_tooltip(item, 'f_biaya_kuli', 'Biaya Kuli')}</td>
                            <td class="n_customer_toplength ${return_highlight(item, 'n_customer_toplength')}">${item.n_customer_toplength} ${return_tooltip(item, 'n_customer_toplength', 'TOP*')}</td>
                            <td class="n_top_print ${return_highlight(item, 'n_top_print')}">${item.n_top_print} ${return_tooltip(item, 'n_top_print', 'TOP Print*')}</td>
                            <td class="v_customer_discount ${return_highlight(item, 'v_customer_discount')}">${item.v_customer_discount} ${return_tooltip(item, 'v_customer_discount', 'Diskon 1')}</td>
                            <td class="v_customer_discount2 ${return_highlight(item, 'v_customer_discount2')}">${item.v_customer_discount2} ${return_tooltip(item, 'v_customer_discount2', 'Diskon 2')}</td>
                            <td class="v_customer_discount3 ${return_highlight(item, 'v_customer_discount3')}">${item.v_customer_discount3} ${return_tooltip(item, 'v_customer_discount3', 'Diskon 3')}</td>
                            <td class="id_harga_kode ${return_highlight(item, 'id_harga_kode')}">${item.id_harga_kode} ${return_tooltip(item, 'id_harga_kode', 'Kode Harga*')}</td>
                            <td class="v_plafon ${return_highlight(item, 'v_plafon')}">${item.v_plafon} ${return_tooltip(item, 'v_plafon', 'Plafon*')}</td>
                            <td class="f_ppn ${return_highlight(item, 'f_ppn')}">${item.f_ppn} ${return_tooltip(item, 'f_ppn', 'PPN')}</td>
                            <td class="f_diskon_fleksibel ${return_highlight(item, 'f_diskon_fleksibel')}">${item.f_diskon_fleksibel} ${return_tooltip(item, 'f_diskon_fleksibel', 'Diskon Fleksibel')}</td>
                            <td class="e_pic_name ${return_highlight(item, 'e_pic_name')}">${item.e_pic_name} ${return_tooltip(item, 'e_pic_name', 'Nama PIC')}</td>
                            <td class="e_pic_phone ${return_highlight(item, 'e_pic_phone')}">${item.e_pic_phone} ${return_tooltip(item, 'e_pic_phone', 'Nomor Telepon PIC')}</td>
                            <td class="f_pkp ${return_highlight(item, 'f_pkp')}">${item.f_pkp} ${return_tooltip(item, 'f_pkp', 'PKP*')}</td>
                            <td class="i_customer_npwp ${return_highlight(item, 'i_customer_npwp')}">${item.i_customer_npwp} ${return_tooltip(item, 'i_customer_npwp', 'Nomor NPWP')}</td>
                            <td class="id_customer_idtku ${return_highlight(item, 'id_customer_idtku')}">${item.id_customer_idtku} ${return_tooltip(item, 'id_customer_idtku', 'IDTKU')}</td>
                            <td class="e_customer_npwp ${return_highlight(item, 'e_customer_npwp')}">${item.e_customer_npwp} ${return_tooltip(item, 'e_customer_npwp', 'Nama NPWP')}</td>
                            <td class="i_customer_npwp_address ${return_highlight(item, 'i_customer_npwp_address')}">${item.i_customer_npwp_address} ${return_tooltip(item, 'i_customer_npwp_address', 'Alamat NPWP')}</td>
                            <td class="i_bank ${return_highlight(item, 'i_bank')}">${item.i_bank} ${return_tooltip(item, 'i_bank', 'Bank 1')}</td>
                            <td class="i_no_rekening ${return_highlight(item, 'i_no_rekening')}">${item.i_no_rekening} ${return_tooltip(item, 'i_no_rekening', 'Nomor Rekening 1')}</td>
                            <td class="e_nama_rekening ${return_highlight(item, 'e_nama_rekening')}">${item.e_nama_rekening} ${return_tooltip(item, 'e_nama_rekening', 'Nama Rekening 1')}</td>
                            <td class="i_bank2 ${return_highlight(item, 'i_bank2')}">${item.i_bank2} ${return_tooltip(item, 'i_bank2', 'Bank 2')}</td>
                            <td class="i_no_rekening2 ${return_highlight(item, 'i_no_rekening2')}">${item.i_no_rekening2} ${return_tooltip(item, 'i_no_rekening2', 'Nomor Rekening 2')}</td>
                            <td class="e_nama_rekening2 ${return_highlight(item, 'e_nama_rekening2')}">${item.e_nama_rekening2} ${return_tooltip(item, 'e_nama_rekening2', 'Nama Rekening 2')}</td>
                            <td class="i_bank3 ${return_highlight(item, 'i_bank3')}">${item.i_bank3} ${return_tooltip(item, 'i_bank3', 'Bank 3')}</td>
                            <td class="i_no_rekening3 ${return_highlight(item, 'i_no_rekening3')}">${item.i_no_rekening3} ${return_tooltip(item, 'i_no_rekening3', 'Nomor Rekening 3')}</td>
                            <td class="e_nama_rekening3 ${return_highlight(item, 'e_nama_rekening3')}">${item.e_nama_rekening3} ${return_tooltip(item, 'e_nama_rekening3', 'Nama Rekening 3')}</td>
                            <td class="e_kompetitor1 ${return_highlight(item, 'e_kompetitor1')}">${item.e_kompetitor1} ${return_tooltip(item, 'e_kompetitor1', 'Kompetitor 1')}</td>
                            <td class="e_kompetitor2 ${return_highlight(item, 'e_kompetitor2')}">${item.e_kompetitor2} ${return_tooltip(item, 'e_kompetitor2', 'Kompetitor 2')}</td>
                            <td class="e_kompetitor3 ${return_highlight(item, 'e_kompetitor3')}">${item.e_kompetitor3} ${return_tooltip(item, 'e_kompetitor3', 'Kompetitor 3')}</td>
                            <td class="f_kontra_bon ${return_highlight(item, 'f_kontra_bon')}">${item.f_kontra_bon} ${return_tooltip(item, 'f_kontra_bon', 'Kontra Bon')}</td>
                            <td class="f_meterai ${return_highlight(item, 'f_meterai')}">${item.f_meterai} ${return_tooltip(item, 'f_meterai', 'Materai')}</td>
                            <td class="e_ekspedisi_pelanggan ${return_highlight(item, 'e_ekspedisi_pelanggan')}">${item.e_ekspedisi_pelanggan} ${return_tooltip(item, 'e_ekspedisi_pelanggan', 'Ekspedisi Pelanggan')}</td>
                            <td class="e_ekspedisi_bayar ${return_highlight(item, 'e_ekspedisi_bayar')}">${item.e_ekspedisi_bayar} ${return_tooltip(item, 'e_ekspedisi_bayar', 'Pembayaran Ekspedisi')}</td>
                            <td class="f_customer_konsinyasi ${return_highlight(item, 'f_customer_konsinyasi')}">${item.f_customer_konsinyasi} ${return_tooltip(item, 'f_customer_konsinyasi', 'Konsinyasi')}</td>
                            <td class="id_price_group_konsinyasi ${return_highlight(item, 'id_price_group_konsinyasi')}">${item.id_price_group_konsinyasi} ${return_tooltip(item, 'id_price_group_konsinyasi', 'Kelompok Harga Konsinyasi')}</td>
                            <td class="i_supplier_group ${return_highlight(item, 'i_supplier_group')}">${item.i_supplier_group} ${return_tooltip(item, 'i_supplier_group', 'Kategori Partner')}</td>
                            <td class="i_type_industry ${return_highlight(item, 'i_type_industry')}">${item.i_type_industry} ${return_tooltip(item, 'i_type_industry', 'Jenis Partner')}</td>
                            <td class="i_level ${return_highlight(item, 'i_level')}">${item.i_level} ${return_tooltip(item, 'i_level', 'Level Perusahaan')}</td>
                            <td class="i_kepala_pusat ${return_highlight(item, 'i_kepala_pusat')}">${item.i_kepala_pusat} ${return_tooltip(item, 'i_kepala_pusat', 'Kode Kepala Partner')}</td>
                            <td class="i_kode_group_bayar ${return_highlight(item, 'i_kode_group_bayar')}">${item.i_kode_group_bayar} ${return_tooltip(item, 'i_kode_group_bayar', 'Kode Group Bayar*')}</td>
                            <td class="id_brand ${return_highlight(item, 'id_brand')}">${item.id_brand} ${return_tooltip(item, 'id_brand', 'Kode Brand')}</td>
                            <td class="id_customer_status ${return_highlight(item, 'id_customer_status')}">${item.id_customer_status} ${return_tooltip(item, 'id_customer_status', 'Status Pelanggan')}</td>
                            <td class="id_customer_payment ${return_highlight(item, 'id_customer_payment')}">${item.id_customer_payment} ${return_tooltip(item, 'id_customer_payment', 'Payment Pelanggan')}</td>
                        `;
                        no++;
                    })
                }
                if (data?.data_valid?.length > 0) {
                    $(`#submit`).attr('disabled', false);
                    data?.data_valid?.forEach(function(item, index) {
                        tr_html += `<tr class="table-success">
                            <td class="text-center">${no}</td>
                            <td><input type="hidden" value="${item.d_survey}" name="items[${index}][d_survey]" id="d_survey_${index}">${item.d_survey}</td>
                            <td><input type="hidden" value="${item.id_periode_kunjungan}" name="items[${index}][id_periode_kunjungan]" id="id_periode_kunjungan_${index}">${item.id_periode_kunjungan}</td>
                            <td><input type="hidden" value="${item.i_customer}" name="items[${index}][i_customer]" id="i_customer_${index}">${item.i_customer}</td>
                            <td><input type="hidden" value="${item.id_provinsi}" name="items[${index}][id_provinsi]" id="id_provinsi_${index}">${item.id_provinsi}</td>
                            <td><input type="hidden" value="${item.id_kota}" name="items[${index}][id_kota]" id="id_kota_${index}">${item.id_kota}</td>
                            <td><input type="hidden" value="${item.id_kecamatan}" name="items[${index}][id_kecamatan]" id="id_kecamatan_${index}">${item.id_kecamatan}</td>
                            <td><input type="hidden" value="${item.id_kelurahan}" name="items[${index}][id_kelurahan]" id="id_kelurahan_${index}">${item.id_kelurahan}</td>
                            <td><input type="hidden" value="${item.i_latitude}" name="items[${index}][i_latitude]" id="i_latitude_${index}">${item.i_latitude}</td>
                            <td><input type="hidden" value="${item.i_longitude}" name="items[${index}][i_longitude]" id="i_longitude_${index}">${item.i_longitude}</td>
                            <td><input type="hidden" value="${item.e_customer_name}" name="items[${index}][e_customer_name]" id="e_customer_name_${index}">${item.e_customer_name}</td>
                            <td><input type="hidden" value="${item.id_area}" name="items[${index}][id_area]" id="id_area_${index}">${item.id_area}</td>
                            <td><input type="hidden" value="${item.id_city}" name="items[${index}][id_city]" id="id_city_${index}">${item.id_city}</td>
                            <td><input type="hidden" value="${item.e_customer_address}" name="items[${index}][e_customer_address]" id="e_customer_address_${index}">${item.e_customer_address}</td>
                            <td><input type="hidden" value="${item.e_shipping_address}" name="items[${index}][e_shipping_address]" id="e_shipping_address_${index}">${item.e_shipping_address}</td>
                            <td><input type="hidden" value="${item.e_billing_address}" name="items[${index}][e_billing_address]" id="e_billing_address_${index}">${item.e_billing_address}</td>
                            <td><input type="hidden" value="${item.e_penanda_toko}" name="items[${index}][e_penanda_toko]" id="e_penanda_toko_${index}">${item.e_penanda_toko}</td>
                            <td><input type="hidden" value="${item.e_customer_phone}" name="items[${index}][e_customer_phone]" id="e_customer_phone_${index}">${item.e_customer_phone}</td>
                            <td><input type="hidden" value="${item.e_customer_fax}" name="items[${index}][e_customer_fax]" id="e_customer_fax_${index}">${item.e_customer_fax}</td>
                            <td><input type="hidden" value="${item.n_building_m2}" name="items[${index}][n_building_m2]" id="n_building_m2_${index}">${item.n_building_m2}</td>
                            <td><input type="hidden" value="${item.d_tanggal}" name="items[${index}][d_tanggal]" id="d_tanggal_${index}">${item.d_tanggal}</td>
                            <td><input type="hidden" value="${item.d_start}" name="items[${index}][d_start]" id="d_start_${index}">${item.d_start}</td>
                            <td><input type="hidden" value="${item.id_status_customer}" name="items[${index}][id_status_customer]" id="id_status_customer_${index}">${item.id_status_customer}</td>
                            <td><input type="hidden" value="${item.e_customer_postalcode}" name="items[${index}][e_customer_postalcode]" id="e_customer_postalcode_${index}">${item.e_customer_postalcode}</td>
                            <td><input type="hidden" value="${item.i_nik}" name="items[${index}][i_nik]" id="i_nik_${index}">${item.i_nik}</td>
                            <td><input type="hidden" value="${item.e_nik_name}" name="items[${index}][e_nik_name]" id="e_nik_name_${index}">${item.e_nik_name}</td>
                            <td><input type="hidden" value="${item.e_tempat_lahir_owner}" name="items[${index}][e_tempat_lahir_owner]" id="e_tempat_lahir_owner_${index}">${item.e_tempat_lahir_owner}</td>
                            <td><input type="hidden" value="${item.e_tanggal_lahir_owner}" name="items[${index}][e_tanggal_lahir_owner]" id="e_tanggal_lahir_owner_${index}">${item.e_tanggal_lahir_owner}</td>
                            <td><input type="hidden" value="${item.e_jenis_kelamin_owner}" name="items[${index}][e_jenis_kelamin_owner]" id="e_jenis_kelamin_owner_${index}">${item.e_jenis_kelamin_owner}</td>
                            <td><input type="hidden" value="${item.id_agama}" name="items[${index}][id_agama]" id="id_agama_${index}">${item.id_agama}</td>
                            <td><input type="hidden" value="${item.id_status_pernikahan}" name="items[${index}][id_status_pernikahan]" id="id_status_pernikahan_${index}">${item.id_status_pernikahan}</td>
                            <td><input type="hidden" value="${item.e_customer_contact}" name="items[${index}][e_customer_contact]" id="e_customer_contact_${index}">${item.e_customer_contact}</td>
                            <td><input type="hidden" value="${item.e_email}" name="items[${index}][e_email]" id="e_email_${index}">${item.e_email}</td>
                            <td><input type="hidden" value="${item.n_umur}" name="items[${index}][n_umur]" id="n_umur_${index}">${item.n_umur}</td>
                            <td><input type="hidden" value="${item.e_nama_pasangan_pemilik}" name="items[${index}][e_nama_pasangan_pemilik]" id="e_nama_pasangan_pemilik_${index}">${item.e_nama_pasangan_pemilik}</td>
                            <td><input type="hidden" value="${item.e_tempat_lahir_pasangan_owner}" name="items[${index}][e_tempat_lahir_pasangan_owner]" id="e_tempat_lahir_pasangan_owner_${index}">${item.e_tempat_lahir_pasangan_owner}</td>
                            <td><input type="hidden" value="${item.n_umur_pasangan}" name="items[${index}][n_umur_pasangan]" id="n_umur_pasangan_${index}">${item.n_umur_pasangan}</td>
                            <td><input type="hidden" value="${item.e_nik_alamat}" name="items[${index}][e_nik_alamat]" id="e_nik_alamat_${index}">${item.e_nik_alamat}</td>
                            <td><input type="hidden" value="${item.e_alamat_rumah}" name="items[${index}][e_alamat_rumah]" id="e_alamat_rumah_${index}">${item.e_alamat_rumah}</td>
                            <td><input type="hidden" value="${item.id_accessible_by}" name="items[${index}][id_accessible_by]" id="id_accessible_by_${index}">${item.id_accessible_by}</td>
                            <td><input type="hidden" value="${item.f_biaya_parkir}" name="items[${index}][f_biaya_parkir]" id="f_biaya_parkir_${index}">${item.f_biaya_parkir}</td>
                            <td><input type="hidden" value="${item.f_biaya_kuli}" name="items[${index}][f_biaya_kuli]" id="f_biaya_kuli_${index}">${item.f_biaya_kuli}</td>
                            <td><input type="hidden" value="${item.n_customer_toplength}" name="items[${index}][n_customer_toplength]" id="n_customer_toplength_${index}">${item.n_customer_toplength}</td>
                            <td><input type="hidden" value="${item.n_top_print}" name="items[${index}][n_top_print]" id="n_top_print_${index}">${item.n_top_print}</td>
                            <td><input type="hidden" value="${item.v_customer_discount}" name="items[${index}][v_customer_discount]" id="v_customer_discount_${index}">${item.v_customer_discount}</td>
                            <td><input type="hidden" value="${item.v_customer_discount2}" name="items[${index}][v_customer_discount2]" id="v_customer_discount2_${index}">${item.v_customer_discount2}</td>
                            <td><input type="hidden" value="${item.v_customer_discount3}" name="items[${index}][v_customer_discount3]" id="v_customer_discount3_${index}">${item.v_customer_discount3}</td>
                            <td><input type="hidden" value="${item.id_harga_kode}" name="items[${index}][id_harga_kode]" id="id_harga_kode_${index}">${item.id_harga_kode}</td>
                            <td><input type="hidden" value="${item.v_plafon}" name="items[${index}][v_plafon]" id="v_plafon_${index}">${item.v_plafon}</td>
                            <td><input type="hidden" value="${item.f_ppn}" name="items[${index}][f_ppn]" id="f_ppn_${index}">${item.f_ppn}</td>
                            <td><input type="hidden" value="${item.f_diskon_fleksibel}" name="items[${index}][f_diskon_fleksibel]" id="f_diskon_fleksibel_${index}">${item.f_diskon_fleksibel}</td>
                            <td><input type="hidden" value="${item.e_pic_name}" name="items[${index}][e_pic_name]" id="e_pic_name_${index}">${item.e_pic_name}</td>
                            <td><input type="hidden" value="${item.e_pic_phone}" name="items[${index}][e_pic_phone]" id="e_pic_phone_${index}">${item.e_pic_phone}</td>
                            <td><input type="hidden" value="${item.f_pkp}" name="items[${index}][f_pkp]" id="f_pkp_${index}">${item.f_pkp}</td>
                            <td><input type="hidden" value="${item.i_customer_npwp}" name="items[${index}][i_customer_npwp]" id="i_customer_npwp_${index}">${item.i_customer_npwp}</td>
                            <td><input type="hidden" value="${item.id_customer_idtku}" name="items[${index}][id_customer_idtku]" id="id_customer_idtku_${index}">${item.id_customer_idtku}</td>
                            <td><input type="hidden" value="${item.e_customer_npwp}" name="items[${index}][e_customer_npwp]" id="e_customer_npwp_${index}">${item.e_customer_npwp}</td>
                            <td><input type="hidden" value="${item.i_customer_npwp_address}" name="items[${index}][i_customer_npwp_address]" id="i_customer_npwp_address_${index}">${item.i_customer_npwp_address}</td>
                            <td><input type="hidden" value="${item.i_bank}" name="items[${index}][i_bank]" id="i_bank_${index}">${item.i_bank}</td>
                            <td><input type="hidden" value="${item.i_no_rekening}" name="items[${index}][i_no_rekening]" id="i_no_rekening_${index}">${item.i_no_rekening}</td>
                            <td><input type="hidden" value="${item.e_nama_rekening}" name="items[${index}][e_nama_rekening]" id="e_nama_rekening_${index}">${item.e_nama_rekening}</td>
                            <td><input type="hidden" value="${item.i_bank2}" name="items[${index}][i_bank2]" id="i_bank2_${index}">${item.i_bank2}</td>
                            <td><input type="hidden" value="${item.i_no_rekening2}" name="items[${index}][i_no_rekening2]" id="i_no_rekening2_${index}">${item.i_no_rekening2}</td>
                            <td><input type="hidden" value="${item.e_nama_rekening2}" name="items[${index}][e_nama_rekening2]" id="e_nama_rekening2_${index}">${item.e_nama_rekening2}</td>
                            <td><input type="hidden" value="${item.i_bank3}" name="items[${index}][i_bank3]" id="i_bank3_${index}">${item.i_bank3}</td>
                            <td><input type="hidden" value="${item.i_no_rekening3}" name="items[${index}][i_no_rekening3]" id="i_no_rekening3_${index}">${item.i_no_rekening3}</td>
                            <td><input type="hidden" value="${item.e_nama_rekening3}" name="items[${index}][e_nama_rekening3]" id="e_nama_rekening3_${index}">${item.e_nama_rekening3}</td>
                            <td><input type="hidden" value="${item.e_kompetitor1}" name="items[${index}][e_kompetitor1]" id="e_kompetitor1_${index}">${item.e_kompetitor1}</td>
                            <td><input type="hidden" value="${item.e_kompetitor2}" name="items[${index}][e_kompetitor2]" id="e_kompetitor2_${index}">${item.e_kompetitor2}</td>
                            <td><input type="hidden" value="${item.e_kompetitor3}" name="items[${index}][e_kompetitor3]" id="e_kompetitor3_${index}">${item.e_kompetitor3}</td>
                            <td><input type="hidden" value="${item.f_kontra_bon}" name="items[${index}][f_kontra_bon]" id="f_kontra_bon_${index}">${item.f_kontra_bon}</td>
                            <td><input type="hidden" value="${item.f_meterai}" name="items[${index}][f_meterai]" id="f_meterai_${index}">${item.f_meterai}</td>
                            <td><input type="hidden" value="${item.e_ekspedisi_pelanggan}" name="items[${index}][e_ekspedisi_pelanggan]" id="e_ekspedisi_pelanggan_${index}">${item.e_ekspedisi_pelanggan}</td>
                            <td><input type="hidden" value="${item.e_ekspedisi_bayar}" name="items[${index}][e_ekspedisi_bayar]" id="e_ekspedisi_bayar_${index}">${item.e_ekspedisi_bayar}</td>
                            <td><input type="hidden" value="${item.f_customer_konsinyasi}" name="items[${index}][f_customer_konsinyasi]" id="f_customer_konsinyasi_${index}">${item.f_customer_konsinyasi}</td>
                            <td><input type="hidden" value="${item.id_price_group_konsinyasi}" name="items[${index}][id_price_group_konsinyasi]" id="id_price_group_konsinyasi_${index}">${item.id_price_group_konsinyasi}</td>
                            <td><input type="hidden" value="${item.i_supplier_group}" name="items[${index}][i_supplier_group]" id="i_supplier_group_${index}">${item.i_supplier_group}</td>
                            <td><input type="hidden" value="${item.i_type_industry}" name="items[${index}][i_type_industry]" id="i_type_industry_${index}">${item.i_type_industry}</td>
                            <td><input type="hidden" value="${item.i_level}" name="items[${index}][i_level]" id="i_level_${index}">${item.i_level}</td>
                            <td><input type="hidden" value="${item.i_kepala_pusat}" name="items[${index}][i_kepala_pusat]" id="i_kepala_pusat_${index}">${item.i_kepala_pusat}</td>
                            <td><input type="hidden" value="${item.i_kode_group_bayar}" name="items[${index}][i_kode_group_bayar]" id="i_kode_group_bayar_${index}">${item.i_kode_group_bayar}</td>
                            <td><input type="hidden" value="${item.id_brand}" name="items[${index}][id_brand]" id="id_brand_${index}">${item.id_brand}</td>
                            <td><input type="hidden" value="${item.id_customer_status}" name="items[${index}][id_customer_status]" id="id_customer_status_${index}">${item.id_customer_status}</td>
                            <td><input type="hidden" value="${item.id_customer_payment}" name="items[${index}][id_customer_payment]" id="id_customer_payment_${index}">${item.id_customer_payment}</td>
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
                                        <th class="text-center" style="width: 5%;">Tanggal Survey Toko</th>
                                        <th class="text-center" style="width: 5%;">Periode Kunjungan</th>
                                        <th class="text-center" style="width: 5%;">Kode Pelanggan*</th>
                                        <th class="text-center" style="width: 5%;">Provinsi*</th>
                                        <th class="text-center" style="width: 5%;">Kota / Kabupaten*</th>
                                        <th class="text-center" style="width: 5%;">Kecamatan*</th>
                                        <th class="text-center" style="width: 5%;">Kelurahan*</th>
                                        <th class="text-center" style="width: 5%;">Latitude*</th>
                                        <th class="text-center" style="width: 5%;">Longitude*</th>
                                        <th class="text-center" style="width: 5%;">Nama Customer*</th>
                                        <th class="text-center" style="width: 5%;">Area*</th>
                                        <th class="text-center" style="width: 5%;">Kota*</th>
                                        <th class="text-center" style="width: 5%;">Alamat*</th>
                                        <th class="text-center" style="width: 5%;">Alamat Kirim*</th>
                                        <th class="text-center" style="width: 5%;">Alamat Penagihan*</th>
                                        <th class="text-center" style="width: 5%;">Penanda Toko</th>
                                        <th class="text-center" style="width: 5%;">Nomor Telepon</th>
                                        <th class="text-center" style="width: 5%;">Fax</th>
                                        <th class="text-center" style="width: 5%;">Luas Toko (M2)</th>
                                        <th class="text-center" style="width: 5%;">Tanggal Daftar*</th>
                                        <th class="text-center" style="width: 5%;">Tanggal Mulai Usaha</th>
                                        <th class="text-center" style="width: 5%;">Status Toko</th>
                                        <th class="text-center" style="width: 5%;">Kode Pos</th>
                                        <th class="text-center" style="width: 5%;">No. KTP (NIK)*</th>
                                        <th class="text-center" style="width: 5%;">Nama Di KTP*</th>
                                        <th class="text-center" style="width: 5%;">Tempat Lahir</th>
                                        <th class="text-center" style="width: 5%;">Tanggal Lahir</th>
                                        <th class="text-center" style="width: 5%;">Jenis Kelamin</th>
                                        <th class="text-center" style="width: 5%;">Agama</th>
                                        <th class="text-center" style="width: 5%;">Status Pernikahan</th>
                                        <th class="text-center" style="width: 5%;">Contact Person</th>
                                        <th class="text-center" style="width: 5%;">Email</th>
                                        <th class="text-center" style="width: 5%;">Umur</th>
                                        <th class="text-center" style="width: 5%;">Nama Pasangan Pemilik</th>
                                        <th class="text-center" style="width: 5%;">Tempat Lahir Pasangan</th>
                                        <th class="text-center" style="width: 5%;">Umur Pasangan</th>
                                        <th class="text-center" style="width: 5%;">Alamat di KTP*</th>
                                        <th class="text-center" style="width: 5%;">Alamat Rumah*</th>
                                        <th class="text-center" style="width: 5%;">Lokasi Bisa Dilalui oleh</th>
                                        <th class="text-center" style="width: 5%;">Biaya Parkir</th>
                                        <th class="text-center" style="width: 5%;">Biaya Kuli</th>
                                        <th class="text-center" style="width: 5%;">TOP*</th>
                                        <th class="text-center" style="width: 5%;">TOP Print*</th>
                                        <th class="text-center" style="width: 5%;">Diskon 1</th>
                                        <th class="text-center" style="width: 5%;">Diskon 2</th>
                                        <th class="text-center" style="width: 5%;">Diskon 3</th>
                                        <th class="text-center" style="width: 5%;">Kode Harga*</th>
                                        <th class="text-center" style="width: 5%;">Plafon*</th>
                                        <th class="text-center" style="width: 5%;">PPN</th>
                                        <th class="text-center" style="width: 5%;">Diskon Fleksibel</th>
                                        <th class="text-center" style="width: 5%;">Nama PIC</th>
                                        <th class="text-center" style="width: 5%;">Nomor Telepon PIC</th>
                                        <th class="text-center" style="width: 5%;">PKP*</th>
                                        <th class="text-center" style="width: 5%;">Nomor NPWP</th>
                                        <th class="text-center" style="width: 5%;">IDTKU</th>
                                        <th class="text-center" style="width: 5%;">Nama NPWP</th>
                                        <th class="text-center" style="width: 5%;">Alamat NPWP</th>
                                        <th class="text-center" style="width: 5%;">Bank 1</th>
                                        <th class="text-center" style="width: 5%;">Nomor Rekening 1</th>
                                        <th class="text-center" style="width: 5%;">Nama Rekening 1</th>
                                        <th class="text-center" style="width: 5%;">Bank 2</th>
                                        <th class="text-center" style="width: 5%;">Nomor Rekening 2</th>
                                        <th class="text-center" style="width: 5%;">Nama Rekening 2</th>
                                        <th class="text-center" style="width: 5%;">Bank 3</th>
                                        <th class="text-center" style="width: 5%;">Nomor Rekening 3</th>
                                        <th class="text-center" style="width: 5%;">Nama Rekening 3</th>
                                        <th class="text-center" style="width: 5%;">Kompetitor 1</th>
                                        <th class="text-center" style="width: 5%;">Kompetitor 2</th>
                                        <th class="text-center" style="width: 5%;">Kompetitor 3</th>
                                        <th class="text-center" style="width: 5%;">Kontra Bon</th>
                                        <th class="text-center" style="width: 5%;">Materai</th>
                                        <th class="text-center" style="width: 5%;">Ekspedisi Pelanggan</th>
                                        <th class="text-center" style="width: 5%;">Pembayaran Ekspedisi</th>
                                        <th class="text-center" style="width: 5%;">Konsinyasi</th>
                                        <th class="text-center" style="width: 5%;">Kelompok Harga Konsinyasi</th>
                                        <th class="text-center" style="width: 5%;">Kategori Partner</th>
                                        <th class="text-center" style="width: 5%;">Jenis Partner</th>
                                        <th class="text-center" style="width: 5%;">Level Perusahaan</th>
                                        <th class="text-center" style="width: 5%;">Kode Kepala Partner</th>
                                        <th class="text-center" style="width: 5%;">Kode Group Bayar*</th>
                                        <th class="text-center" style="width: 5%;">Kode Brand</th>
                                        <th class="text-center" style="width: 5%;">Status Pelanggan</th>
                                        <th class="text-center" style="width: 5%;">Payment Pelanggan</th>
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
                        swal("Sukses!", "Data Customer Berhasil Disimpan :)", "success");
                        $("input, #submit, #upload").attr("disabled", true);
                    } else if (status == "ada") {
                        swal("Maaf :(", "Data Customer Sudah Ada :(", "error");
                        // Aktifkan lagi tombol swal
                        $swalConfirm.prop("disabled", false).text("Huft!");
                    } else {
                        swal("Maaf :(", "Data Customer Gagal Disimpan :(", "error");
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