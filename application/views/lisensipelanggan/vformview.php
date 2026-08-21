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
                <form id="myForm" enctype="multipart/form-data">
                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Nama Pelanggan</label>
                                <input type="hidden" id="id_customer_sps" name="id_customer_sps" class="form-control input-sm" placeholder="Nama Pelanggan" value="<?= $data->id ?>" readonly></input>
                                <input type="text" class="form-control input-sm" placeholder="Nama Pelanggan" value="<?= $data->i_customer_sps_id . ' - ' . $data->e_customer_sps_name ?>" readonly></input>
                            </div>
                            <div class="col-md-4">
                                <label>Type Pelanggan</label>
                                <input type="text" id="type_customer" value="<?= $data->e_customer_type ?>" class="form-control input-sm" placeholder="Type Pelanggan" readonly></input>
                            </div>
                            <div class="col-md-4">
                                <label>Owner/Pemilik</label>
                                <input id="owner" class="form-control input-sm" value="<?= $data->e_customer_sps_owner ?>" placeholder="Alamat Pelanggan" readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label>Email</label>
                                <input type="text" id="email" value="<?= $data->e_customer_sps_email ?>" class="form-control input-sm" placeholder="Email Pelanggan" readonly></input>
                            </div>
                            <div class="col-md-4">
                                <label>No Whatsapp</label>
                                <input type="text" id="whatsapp" value="<?= $data->e_customer_sps_whatsapp ?>" class="form-control input-sm" placeholder="No Whatsapp Pelanggan" readonly></input>
                            </div>
                            <div class="col-md-4">
                                <label>No Telp</label>
                                <input id="no_telp" value="<?= $data->e_customer_sps_phone ?>" class="form-control input-sm" placeholder="No Telp Pelanggan" readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Alamat Pelanggan</label>
                                <textarea id="address" class="form-control input-sm" placeholder="Alamat Pelanggan" readonly><?= $data->e_customer_sps_address ?></textarea>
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
                                            <th width="22%">Marketplace</th>
                                            <th width="22%">Nama Marketplace</th>
                                            <th width="22%">Nama Lisensi</th>
                                            <th width="22%">Brand</th>
                                            <th width="5%" class="text-center">Cek Url</th>
                                            <th width="4%" class="text-center"><i class="fa fa-plus-circle cursors" id="addrowMarketplace"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $count = 0; 
                                        foreach($market->result() as $row) { $count++ ?>
                                            <tr>
                                                <td class="text-center"><spanx id="snum<?= $count; ?>"><?= $count; ?></spanx></td>
                                                <td>
                                                    <input type="hidden"  data-row="<?= $count; ?>" name="id_serial_marketplace[]" id="id_serial_marketplace<?= $count ?>" value="<?= $row->id ?>" readonly>
                                                    <input type="hidden"  data-row="<?= $count; ?>" id="e_marketplace_icon<?= $count ?>" value="<?= $row->e_marketplace_icon ?>" readonly>
                                                    <select class="form-control select2-pro" data-row="<?= $count; ?>" name="id_marketplace[]" id="id_marketplace<?= $count; ?>" data-placeholder="Pilih Marketplace" disabled>
                                                        <option value="<?= $row->id_marketplace ?>"><?= $row->e_marketplace_name ?></option>
                                                    </select>
                                                    <input type="hidden" class="form-control" data-row="<?= $count; ?>" name="url_marketplace[]" id="url_marketplace<?= $count; ?>" value="<?= $row->e_marketplace_url ?>" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_customer_sps_marketplace_name[]" id="e_customer_sps_marketplace_name<?= $count; ?>" value="<?= $row->e_customer_sps_marketplace_name ?>" placeholder="Nama Toko Marketplace" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_lisensi_customer_sps_name[]" id="e_lisensi_customer_sps_name<?= $count; ?>" value="<?= $row->e_lisensi_customer_sps_name ?>" placeholder="Nama Lisensi" readonly>
                                                </td>
                                                <td>
                                                    <select data-row="<?= $count; ?>" class="form-control input sm select2" data-placeholder="Pilih Brand" name="id_brand[<?= $count; ?>][]" id="id_brand<?= $count; ?>" multiple="multiple" disabled>
                                                        <?php
                                                            if (is_array(json_decode($row->id_brand)) || is_object(json_decode($row->id_brand))) {
                                                            foreach (json_decode($row->id_brand) as $brand) { ?>
                                                                <option value="<?= explode("|", $brand)[0]; ?>" selected><?= explode("|", $brand)[1]; ?></option>
                                                            <?php }
                                                            } 
                                                        ?>
                                                    </select>
                                                </td>
                                                <td style="text-align: center;">
                                                    <button type="button" class="btn btn-primary btn-sm cek_url" id="cek_url<?= $count; ?>" data-row="<?= $count; ?>">Cek Url</button>
                                                </td>
                                                <td class="text-center"></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- TABLE MARKETPLACE -->

                    <br>
                    <span><i class="ti-file"></i> <b> Riwayat Surat Peringatan</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <!-- TABLE SP -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableSP" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="3%">#</th>
                                            <th width="10%">Jenis SP</th>
                                            <th width="25%">Catatan SP</th>
                                            <th width="20%">Status Order</th>
                                            <th width="5%">Detail SP</th>
                                            <th width="10%">Nomor SP</th>
                                            <th width="7%">File SP</th>
                                            <th width="20%">Keterangan SP</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $countSP = 0; 
                                        foreach($sp->result() as $row) { $countSP++ ?>
                                            <tr>
                                                <td class="text-center"><spanx id="snum<?= $countSP; ?>"><?= $countSP; ?></spanx></td>
                                                <td><?= $row->e_sp_name ?></td>
                                                <td>
                                                    <textarea type="text" class="form-control input-sm" data-row="<?= $countSP; ?>" name="e_note_sp[]" id="e_note_sp<?= $countSP; ?>" placeholder="Catatan SP" readonly><?= $row->e_sp_note ?></textarea>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm" data-row="<?= $countSP; ?>" name="status_order[]" id="status_order<?= $countSP; ?>" value="<?= $row->status_order ?>" placeholder="Status Order" readonly>
                                                </td>
                                                <td style="text-align: center;">
                                                    <i class="ti-pencil-alt buttonDetailSP" data-row="<?= $countSP; ?>" style="cursor: pointer;"></i>
                                                    
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" name="id_brand_sp[]" id="id_brand_sp<?= $countSP; ?>" value="<?= $row->id_brand ?>">
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" id="id_brand_sp_text<?= $countSP; ?>" value="<?= $row->e_brand_name ?>">
                                                    
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" name="d_sp[]" id="d_sp<?= $countSP; ?>" value="<?= $row->d_customer_sps_sp ?>">
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" name="e_remark_sp[]" id="e_remark_sp<?= $countSP; ?>" value="<?= $row->e_customer_sps_sp_remark ?>">

                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" name="id_marketplace_sp[]" id="id_marketplace_sp<?= $countSP; ?>" value="<?= $row->id_customer_sps_license ?>">
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" id="id_marketplace_sp_text<?= $countSP; ?>" value="<?= $row->e_customer_sps_marketplace_name ?>">
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" id="e_marketplace_icon_sp<?= $countSP; ?>" value="<?= $row->e_marketplace_icon ?>">

                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" name="link_etalase[]" id="link_etalase<?= $countSP; ?>" value="<?= $row->link_etalase ?>">
                                                    <input type="hidden" data-row="<?= $countSP; ?>" name="f_cancelled[]" id="f_cancelled<?= $countSP; ?>" value="f" value="f">
                                                    <input type="hidden" data-row="<?= $countSP; ?>" name="d_customer_sps_sp_remove[]" id="d_customer_sps_sp_remove<?= $countSP; ?>" value="<?= $row->d_customer_sps_sp_remove ?>" readonly>
                                                    <input type="hidden" data-row="<?= $countSP; ?>" name="e_customer_sps_sp_remark_remove[]" id="e_customer_sps_sp_remark_remove<?= $countSP; ?>" value="<?= $row->e_customer_sps_sp_remark_remove ?>" readonly>
                                                </td>
                                                <td style="text-align: center;">
                                                    <?= $row->e_customer_sps_sp_no ?>
                                                </td>
                                                <td style="text-align: center;">
                                                    <div class="upload-container">
                                                        <?php if (!empty($row->e_bukti)) { ?>
                                                            <a href="<?= $row->e_path_read_server . $row->e_bukti ?>" target="_blank">
                                                                <span id="url_file"><i class="ti-file"></i> Preview</span>
                                                            </a>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <?php if ($row->d_customer_sps_sp_remove && $row->f_customer_sps_sp_status == 'f') { ?>
                                                        <textarea type="text" class="form-control input-sm" readonly>Dibatalkan Tanggal <?= date('d-m-Y', strtotime($row->d_customer_sps_sp_remove))  ?> Dengan Alasan <?= $row->e_customer_sps_sp_remark_remove ?></textarea>
                                                    <?php } else { ?>
                                                        <textarea type="text" class="form-control input-sm" readonly><?= $row->e_customer_sps_sp_remark ?></textarea>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <input type="hidden" name="jmlSP" id="jmlSP" value="<?= $countSP; ?>">
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- TABLE SP -->

                    <div class="form-group">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="ModalDetailSP" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Detail SP</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
					<label>Pilih Brand</label>
					<input type="hidden" name="row_number" id="row_number" value="">
					<select class="form-control input-sm" data-placeholder="Pilih Brand" id="modal_id_brand" disabled></select>
				</div>

                <div class="form-group mt-2">
                    <label>Tanggal SP:</label>
                    <input type="text" id="modal_d_sp" class="form-control input-sm" disabled>
                </div>

                <div class="form-group mt-2">
                    <label>Keterangan SP:</label>
                    <textarea id="modal_e_remark_sp" class="form-control" placeholder="Masukkan Keterangan SP" readonly></textarea>
                </div>

                <div class="form-group mt-2">
					<label>Pilih Marketplace</label>
					<select class="form-control select2-pro" data-placeholder="<?= $this->lang->line("Pilih");?> Marketplace" id="modal_id_marketplace" disabled>
					</select>
				</div>

                <div class="form-group mt-2">
                    <label>Link Etalase :</label>
                    <input type="text" id="modal_link_etalase" class="form-control" placeholder="Masukan Link Etalase" readonly>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    $(document).ready(function () {

        /** MARKETPLACE */
        for (let i = 1; i <= $("#jml").val(); i++) {
            initSelect2MarketplaceTable(i);
        }
        /** MARKETPLACE */
    });

    function initSelect2MarketplaceTable(i) {
        
        const initialSelected = {
			id: $("#id_marketplace" + i).val(),
			text: $("#id_marketplace" + i + " option:selected").text(),
			icon: $("#e_marketplace_icon" + i).val()
		};

        let setData = [];
        if (initialSelected.id) {
            setData = [initialSelected];
        }

        $("#id_marketplace" + i).select2({
            width: "100%",
            data: setData, 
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
        });

        $("#id_brand" + i).select2({
            width: "100%",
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
    }

    // BUTTON UNTUK MEMBUKA MODAL.
    var selectedRowSP = null;
    $("#tableSP").on("click", ".buttonDetailSP", function() {
		selectedRowSP = $(this).data('row');
        
		$('#row_number').val(selectedRowSP);

		let currentDateSP = $("#d_sp" + selectedRowSP).val();
		let currentRemarkSP = $("#e_remark_sp" + selectedRowSP).val();
		let currentLinkEtalase = $("#link_etalase" + selectedRowSP).val();

		$("#modal_d_sp").val(currentDateSP || '');
		$("#modal_e_remark_sp").val(currentRemarkSP || '');
		$("#modal_link_etalase").val(currentLinkEtalase || '');

		$("#ModalDetailSP").modal('show');
	});

    $('#ModalDetailSP').on('shown.bs.modal', function () {

        showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);
        
		selectedRowSP = $(`#row_number`).val();

        // MENYIAPKAN DATA UNTUK DI SET LANGSUNG KEDALAM SELECT2 BRAND SAAT MODAL DIBUKA.
		const dataDetailBrand = {
			id: $("#id_brand_sp" + selectedRowSP).val(),
			text: $("#id_brand_sp_text" + selectedRowSP).val()
		};

        // INIT SELECT2 BRAND SAAT MODAL DIBUKA
		$("#modal_id_brand").select2({
			dropdownParent: $('#ModalDetailSP'),
			width: "100%",
			data: [dataDetailBrand], // SET DATA YANG SUDAH DISIAPKAN
			ajax: {
				url: '<?= base_url($folder . '/cform/get_brand_id/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id : $('#id_customer_sps').val(),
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

        // INIT SELECT2 MARKETPLACE SAAT MODAL DIBUKA
        const selectedMarketplaceSP = {
			id: $("#id_marketplace_sp" + selectedRowSP).val(),
			text: $("#id_marketplace_sp_text" + selectedRowSP).val(),
			icon: $("#e_marketplace_icon_sp" + selectedRowSP).val()
		};
		$("#modal_id_marketplace").select2({
			dropdownParent: $('#ModalDetailSP'),
			width: "100%",
			data: [selectedMarketplaceSP], // SET DATA MARKETPLACE YANG SUDAH DISIAPKAN
			ajax: {
				url: '<?= base_url($folder . '/cform/get_marketplace_by_brand/'); ?>',
				dataType: "json",
				delay: 250,
				data: function (params) {
					var query = {
						id_brand: $('#modal_id_brand').val(), 
						id : $('#id_customer_sps').val(),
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
		}).on('select2:opening', function(){
			if (!$("#modal_id_brand").val()) {
				swal("Pilih Brand Terlebih Dahulu.");
				return false;
			}
		}).on('select2:select', function(e){
            $("#e_marketplace_icon_sp" + selectedRowSP).val(e.params.data.icon);
			$("#id_marketplace_sp" + selectedRowSP).val(e.params.data.id);
			$("#id_marketplace_sp_text" + selectedRowSP).val(e.params.data.text);
        });

		if (selectedRowSP) {
			let currentBrandID = $("#id_brand_sp" + selectedRowSP).val();
			$("#modal_id_brand").val(currentBrandID).trigger('change');

			let currentMarketplaceID = $("#id_marketplace_sp" + selectedRowSP).val();
			$("#modal_id_marketplace").val(currentMarketplaceID).trigger('change');
		}
	});
</script>