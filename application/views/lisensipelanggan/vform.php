<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                <?php  if(check_role($this->i_menu, 1)){ ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                        class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th width="10%">Kode Pelanggan</th>
                            <th width="20%">Nama Pelanggan</th>
                            <th width="15%">Nama Pemilik</th>
                            <th width="20%">Alamat</th>
                            <th width="15%">Surat Peringatan</th>
                            <th width="7%%">Status</th>
                            <th width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lisensi -->
<div class="modal" id="LisensiModal" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Lisensi Pelanggan</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Pilih Brand :</label>
                    <input type="hidden" id="id_customer_sps" class="form-control" readonly>
                    <input type="hidden" id="type" class="form-control" readonly>
                    <select class="form-control input-sm" data-placeholder="Pilih Brand" id="id_brand"></select>
                </div>

                <div class="form-group">
                    <label>Pilih Nama Lisensi :</label>
                    <select class="form-control input-sm" data-placeholder="Pilih Nama Lisensi" id="e_license_name"></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                <button type="button" id="btn-lisensi" class="btn btn-primary btn-sm close-modal" data-dismiss="modal"><span id="buttontext"></span></button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal Email -->
<div class="modal" id="EmailModal" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Kirim Email Lisensi Pelanggan</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Pilih Brand :</label>
                    <input type="hidden" id="id_customer_sps_email" class="form-control" readonly>
                    <input type="hidden" id="e_customer_sps_name" class="form-control" readonly>
                    <input type="hidden" id="email" class="form-control" readonly>
                    <select class="form-control input-sm" data-placeholder="Pilih Brand" id="id_brand_email"></select>
                </div>

                <div class="form-group">
                    <label>Pilih Nama Lisensi :</label>
                    <select class="form-control input-sm" data-placeholder="Pilih Nama Lisensi" id="e_license_name_email"></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                <button type="button" id="btn-email" class="btn btn-primary btn-sm close-modal" data-dismiss="modal">Kirim Email</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal Print -->
<div class="modal" id="PrintModal" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Lisensi Pelanggan</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Pilih Surat Peringatan :</label>
                    <input type="hidden" id="id_customer_sps_print" class="form-control" readonly>
                    <select class="form-control input-sm" data-placeholder="Pilih Surat Peringatan" id="id_sp"></select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                <button type="button" id="btn-print" class="btn btn-primary btn-sm close-modal" data-dismiss="modal">Cetak</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    $(document).ready(function () {
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data');
    });
    
    /** LISENSI */
    function showLisensi(id, type){
        $("#LisensiModal").modal('show');

        $("#id_customer_sps").val(id);
        $("#type").val(type);

        if (type == 'lisensi') {
            $('#buttontext').text('Submit');
        } else {
            $('#buttontext').text('Copy Link');
        }

        $("#id_brand").select2({
			dropdownParent: $('#LisensiModal'),
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_brand_id/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id : id,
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
		});

        $("#e_license_name").select2({
			dropdownParent: $('#LisensiModal'),
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_lisensi/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id : id,
                        id_brand : $("#id_brand").val(),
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
		}).on('select2:opening', function(e){
            if (!$("#id_brand").val()) {
				swal("Pilih Brand Terlebih Dahulu.");
				return false;
			}
        });
    }

    $('#LisensiModal').on('hide.bs.modal', function () {
        $("#id_brand").val(null);
        $("#e_license_name").val(null);
        $("#type").val(null);
        $("#id_customer_sps").val(null);
    });

    $('#btn-lisensi').on('click', function(e){
        let id_brand = $("#id_brand").val();
        let lisensi = $("#e_license_name").val();
        let type = $("#type").val();
        let id = $("#id_customer_sps").val();

        if (!id || !type ) {
            swal('Terjadi Kesalahan Tidak Diketahui.');
            return false;
        }

        if (!id_brand || !lisensi) {
            swal('Pilih Brand & Nama Lisensi.');
            return false;
        }

        var licenseEncrypt = 'XyL/' + id + '/' + id_brand + '/' + lisensi;

        $.ajax({
            url: '<?= base_url($folder . '/cform/encryptQRLicense/'); ?>',
            type: "POST",
            dataType: "json",
            data: {
                type: type,
                url: licenseEncrypt,
                id_brand : id_brand
            },
            success: function(response) {
                if (response.success) {
                    var newUrl = '<?= base_url('license/') ?>' + response.result;
                    
                    if (type == 'copylink') {
                        copyToClipboard(newUrl);
                        // navigator.clipboard.writeText(newUrl).then(function() {
                        //     swal("Berhasil!", "Link berhasil disalin ke clipboard.", "success");
                        // });
                    } else {
                        window.open(newUrl, '_blank');                    
                    }
                } else {
                    swal('Terjadi Kesalahan Dalam Memproses Data !');
                }
            },
            error: function() {
                console.log('Terjadi Kesalahan Saat Mengirim Data !');
            }
        });
    });

    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            // HTTPS / localhost
            navigator.clipboard.writeText(text).then(function () {
                swal("Berhasil!", "Link berhasil disalin ke clipboard.", "success");
            });
        } else {
            // Fallback HTTP
            const tempInput = document.createElement("input");
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);

            swal("Berhasil!", "Link berhasil disalin ke clipboard.", "success");
        }
    }

    /** LISENSI */

    /** EMAIL */
    function showEmail(id, name, email){
        $("#EmailModal").modal('show');

        $("#id_customer_sps_email").val(id);
        $("#e_customer_sps_name").val(name);
        $("#email").val(email);

        $("#id_brand_email").select2({
			dropdownParent: $('#EmailModal'),
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_brand_id/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id : id,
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
		});

        $("#e_license_name_email").select2({
			dropdownParent: $('#EmailModal'),
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_lisensi/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id : id,
                        id_brand : $("#id_brand_email").val(),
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
		}).on('select2:opening', function(e){
            if (!$("#id_brand_email").val()) {
				swal("Pilih Brand Terlebih Dahulu.");
				return false;
			}
        });
    }

    $('#EmailModal').on('hide.bs.modal', function () {
        $("#id_brand_email").val(null);
        $("#e_license_name_email").val(null);
        $("#id_customer_sps_email").val(null);
        $("#e_customer_sps_name").val(null);
        $("#email").val(null);
    });

    $('#btn-email').on('click', function(e){
        let id = $("#id_customer_sps_email").val();
        let email = $("#email").val();
        let id_brand = $("#id_brand_email").val();
        let lisensi = $("#e_license_name_email").val();
        let e_customer_sps_name = $('#e_customer_sps_name').val();
        
        var licenseEncrypt = 'XyL/' + id + '/' + id_brand + '/' + lisensi;
        
        $.ajax({
            url: '<?= base_url($folder . '/cform/encryptQRLicense/'); ?>',
            type: "POST",
            dataType: "json",
            data: {
                type: 'email',
                url: licenseEncrypt,
                id_brand : id_brand
            },
            success: function(response) {
                console.log(response);
                if (response.success) {
                    var api_key = 'c3bb2d80-0bd4-4e0a-9f7d-54e3e07f15e1';
                    var url = base_url + "license/" + response.result;
                    var names = e_license_name_email;
                    var brand_name = response.brand_name;
                    var e_icon = response.e_icon;

                    $.ajax({
                        url: `http://localhost/dialogue-group/api/api/send_email`,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            api_key : api_key,
                            email: email,
                            url: url,
                            name: e_customer_sps_name,
                            e_brand_name: brand_name,
                            e_icon: e_icon
                        },
                        success: function(response) {
                            console.log(response.status);
                            if (response.status == true) {
                                $.ajax({
                                    url: '<?= base_url($folder . '/cform/setLogEmail/'); ?>',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        email: email,
                                        e_brand_name: brand_name,
                                    },
                                    success: function(response) {
                                        swal('Sukses!', response.message, 'success');
                                    }
                                });
                            } else {
                                swal('Gagal!', response.message, 'error');
                            }
                        },
                        error: function() {
                            swal('Error!', 'Terjadi Kesalahan Saat Mengirim Email!', 'error');
                        }
                    });

                } else {
                    swal('Gagal!', 'Terjadi Kesalahan Dalam Memproses Data !.', 'error');
                }
            },
            error: function() {
                swal('Error!', 'Terjadi Kesalahan Saat Mengirim Data !', 'error');
            }
        });
    });

    /** PRINT */
    function showPrintSP(id) {
        $('#PrintModal').modal('show');
        $("#id_customer_sps_print").val(id);

        $("#id_sp").select2({
			dropdownParent: $('#PrintModal'),
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_sp_id/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id : id,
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
		});
    }

    $('#PrintModal').on('hide.bs.modal', function () {
        $("#id_sp").val(null);
        $("#id_customer_sps_print").val(null);
    });

    $('#btn-print').on('click', function(e) {
        e.preventDefault();
        let id = $("#id_customer_sps_print").val();
        let id_sp = $("#id_sp").val();
        
        if (!id_sp) {
            swal("Anda harus memilih Surat Peringatan!");
            return false;
        }

        let url = "<?= base_url($folder . '/cform/cetakSP'); ?>?SelectedSP=" + id_sp + "&idcustomerSPS=" + id;
        window.open(url, '_blank');
    });
    /** PRINT */

</script>

