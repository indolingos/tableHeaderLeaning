<style>
    .cursors {
        cursor: pointer;
    }

    /* Hanya berlaku untuk select2 yang punya class .select2-pro */
    .select2-pro + .select2-container .select2-selection--single {
        height: 40px !important;
        padding: 5px 10px !important;
        border-radius: 4px !important;
        display: flex;
        align-items: center;
    }

    .select2-pro + .select2-container .select2-selection__rendered {
        line-height: 28px !important;
    }

    .select2-pro + .select2-container .select2-selection__arrow {
        height: 100% !important;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Pilih Pelanggan</label>
                                <select name="id_customer_sps" id="id_customer_sps" class="form-control input-sm" data-placeholder="Pilih Pelanggan"></select>
                            </div>
                            <div class="col-md-4">
                                <label>Type Pelanggan</label>
                                <input type="text" id="type_customer" class="form-control input-sm" placeholder="Type Pelanggan" readonly>
                            </div>
                            <div class="col-md-4">
                                <label>Owner/Pemilik</label>
                                <input id="owner" class="form-control input-sm" placeholder="Alamat Pelanggan" readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label>Email</label>
                                <input type="text" id="email" class="form-control input-sm" placeholder="Email Pelanggan" readonly>
                            </div>
                            <div class="col-md-4">
                                <label>No Whatsapp</label>
                                <input type="text" id="whatsapp" class="form-control input-sm" placeholder="No Whatsapp Pelanggan" readonly>
                            </div>
                            <div class="col-md-4">
                                <label>No Telp</label>
                                <input id="no_telp" class="form-control input-sm" placeholder="No Telp Pelanggan" readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Alamat Pelanggan</label>
                                <textarea id="address" class="form-control input-sm" placeholder="Alamat Pelanggan" readonly></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <br>
                    
                    <!-- TABLE MARKETPLACE -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableMarketplace" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="3%">#</th>
                                            <th width="20%">Marketplace</th>
                                            <th width="20%">Nama Marketplace</th>
                                            <th width="20%">Nama Lisensi</th>
                                            <th width="20%">Brand</th>
                                            <th width="8%">Tgl Verifikasi</th>
                                            <th width="5%" class="text-center">Cek Url</th>
                                            <th width="4%" class="text-center"><i class="fa fa-plus-circle cursors" id="addrowMarketplace"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <input type="hidden" name="jml" id="jml">
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- TABLE MARKETPLACE -->

                    <div class="form-group">
                        <div class="col-md-6">
                            <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- <script src="<?= base_url(); ?>assets/ckeditor/ckeditor_classic.js"></script> -->
<script>

    $(document).ready(function () {

        $("#id_customer_sps").select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_customer_sps/'); ?>',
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
        }).on('select2:select', function(e){
            let data = e.params.data.datas;
            
            $('#type_customer').val(data.e_customer_type);
            $('#owner').val(data.e_customer_sps_owner);
            $('#email').val(data.e_customer_sps_email);
            $('#whatsapp').val(data.e_customer_sps_whatsapp);
            $('#phone').val(data.e_customer_sps_phone);
            $('#address').val(data.e_customer_sps_address);
        });
    });

    /** MARKETPLACE TABLE */
    var i = $("#jml").val();
    $("#addrowMarketplace").on("click", function() {
        
        i++;
        $("#jml").val(i);

        var no = $("#tableMarketplace tbody tr").length;
        no++;
        
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td>
                    <select class="form-control select2-pro input-sm" data-row="${i}" name="id_marketplace[]" id="id_marketplace${i}" data-placeholder="Pilih Marketplace" required></select>
                    <input type="hidden" class="form-control" data-row="${i}" name="url_marketplace[]" id="url_marketplace${i}" placeholder="Toko Marketplace" required>
                </td>`;
        cols += `<td>
                    <input type="text" class="form-control input-sm" data-row="${i}" name="e_customer_sps_marketplace_name[]" id="e_customer_sps_marketplace_name${i}" placeholder="Nama Toko Marketplace" required>
                </td>`;
        cols += `<td>
                    <input type="text" class="form-control input-sm" data-row="${i}" name="e_lisensi_customer_sps_name[]" id="e_lisensi_customer_sps_name${i}" placeholder="Nama Lisensi" required>
                </td>`;
        cols += `<td>
                    <select data-row="${i}" class="form-control input sm select2" data-placeholder="Pilih Brand" 
                        name="id_brand[${i}][]" id="id_brand${i}" multiple="multiple" required>
                    </select>
                </td>`;
        cols += `<td style="text-align: center;">
                    <input type="text" class="form-control input-sm tgl" data-row="${i}" name="d_verifikasi[]" id="d_verifikasi${i}" value="<?= date("d-m-Y"); ?>" readonly>
                </td>`;
        cols += `<td style="text-align: center;">
                    <button type="button" class="btn btn-primary btn-sm cek_url" id="cek_url${i}" data-row="${i}">Cek Url</button>
                </td>`;
        cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

        newRow.append(cols);
        $("#tableMarketplace").append(newRow);

        showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);

        $("#id_marketplace" + i).select2({
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_marketplace/'); ?>',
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
            templateResult: formatMarketplace,
    		templateSelection: formatMarketplaceSelection,
		}).on("select2:select", function (e){
			var url = e.params.data.url;
			let row = $(this).data('row');
			$("#url_marketplace" + row).val(url);
		});;

        $("#id_brand" + i).select2({
			width: "100%",
			allowClear: true,
			ajax: {
				url: '<?= base_url($folder . '/cform/get_brand/'); ?>',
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
		});

        $("#tableMarketplace").on("click", ".cek_url", function() {
            var row = $(this).data('row');
            var url_marketplace = $(`#url_marketplace${row}`).val();
            var marketplace_name = $(`#e_customer_sps_marketplace_name${row}`).val();
            var url = url_marketplace + marketplace_name
            
            if (url) {
                window.open(url, '_blank');
            } else {
                swal('URL Marketplace tidak tersedia.');
            }
        });

        $("#tableMarketplace").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            var obj = $("#tableMarketplace tr:visible").find("spanx");
            $.each(obj, function(key, value) {
                id = value.id;
                $("#" + id).html(key + 1);
            });
        });
    });
    /** MARKETPLACE TABLE */

    /** ICON */
    function formatMarketplace(marketplace) {
        
        if (!marketplace.id) {
            return marketplace.text;
        }

        var $marketplace = $(
            '<span><img src="' + marketplace.icon + '" style="height:40px; width:90px; margin-right: 8px;"/>' + marketplace.text + '</span>'
        );
        return $marketplace;
    }

    function formatMarketplaceSelection(marketplace) {
        if (!marketplace.id) {
            return marketplace.text;
        }

        var $marketplace = $(
            '<span><img src="' + marketplace.icon + '" style="height:40px; width:90px; margin-right: 8px;"/>' + marketplace.text + '</span>'
        );
        return $marketplace;
    }
    /** ICON */

    /** SUBMIT DATA (SIMPAN) */
    $("#submit").click(function(event) {
        event.preventDefault();

        /** PASTIKAN PELANGGAN ATAU CUSTOMER SPS SUDAH DIPILIH */
        if ($('#id_customer_sps').val() == "" || $('#id_customer_sps').val() == null) {
            swal("Maaf :(", "Pilih Pelanggan Terlebih Dahulu.", "warning");
            return false;
        }
        /** PASTIKAN PELANGGAN ATAU CUSTOMER SPS SUDAH DIPILIH */
        
        /** PASTIKAN MEMILIKI DATA MARKETPLACE */
        let dataMarketplace = $("#tableMarketplace tbody tr").length;
        if (dataMarketplace == 0) {
            swal("Maaf :(", "Pelanggan Harus Memiliki Data Marketplace.", "warning");
            return false;
        }

        /** CEK MARKETPLACE SUDAH DI ISI SEMUA ATAU BELUM */
        let valid = true;
        let message = "";
        $("#tableMarketplace tbody tr").each(function() {

            var row = $(this);
            var marketplace = row.find("select[name='id_marketplace[]']");
            var marketplace_name = row.find("input[name='e_customer_sps_marketplace_name[]']");
            var brand = row.find("select[name^='id_brand']");
            var lisensi_name = row.find("input[name='e_lisensi_customer_sps_name[]']");
            
            if (!marketplace.val() || marketplace.val() == "") {
                valid = false;
                message = "Masih ada Marketplace yang belum dipilih.";

            } else if (!marketplace_name.val() || marketplace_name.val().trim() == "") {
                valid = false;
                message = "Masih ada Nama Marketplace yang belum di isi.";
                
            } else if (!lisensi_name.val() || lisensi_name.val().trim() == "") {
                valid = false;
                message = "Masih ada Nama Lisensi yang belum di isi.";

            } else if (!brand.val() || brand.val().length == 0) {
                valid = false;
                message = "Masih ada Brand yang belum dipilih.";
            }

            // JIKA VALIDASI GAGAL LANGSUNG STOP EACH.
            if (!valid) return false;
        });

        if (!valid) {
            swal("Maaf :(", message, "warning");
            return false;
        }
        /** CEK MARKETPLACE SUDAH DI ISI SEMUA ATAU BELUM */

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