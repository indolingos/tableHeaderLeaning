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
                                        <?php $count = 0; 
                                        foreach($market->result() as $row) { $count++ ?>
                                            <tr>
                                                <td class="text-center"><spanx id="snum<?= $count; ?>"><?= $count; ?></spanx></td>
                                                <td>
                                                    <input type="hidden"  data-row="<?= $count; ?>" name="id_serial_marketplace[]" id="id_serial_marketplace<?= $count ?>" value="<?= $row->id ?>" readonly>
                                                    <input type="hidden"  data-row="<?= $count; ?>" id="e_marketplace_icon<?= $count ?>" value="<?= $row->e_marketplace_icon ?>" readonly>
                                                    <select class="form-control select2-pro" data-row="<?= $count; ?>" name="id_marketplace[]" id="id_marketplace<?= $count; ?>" data-placeholder="Pilih Marketplace" required>
                                                        <option value="<?= $row->id_marketplace ?>"><?= $row->e_marketplace_name ?></option>
                                                    </select>
                                                    <input type="hidden" class="form-control" data-row="<?= $count; ?>" name="url_marketplace[]" id="url_marketplace<?= $count; ?>" value="<?= $row->e_marketplace_url ?>" required>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_customer_sps_marketplace_name[]" id="e_customer_sps_marketplace_name<?= $count; ?>" value="<?= $row->e_customer_sps_marketplace_name ?>" placeholder="Nama Toko Marketplace" required>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_lisensi_customer_sps_name[]" id="e_lisensi_customer_sps_name<?= $count; ?>" value="<?= $row->e_lisensi_customer_sps_name ?>" placeholder="Nama Lisensi" required>
                                                </td>
                                                <td>
                                                    <select data-row="<?= $count; ?>" class="form-control input sm select2" data-placeholder="Pilih Brand" name="id_brand[<?= $count; ?>][]" id="id_brand<?= $count; ?>" multiple="multiple" required>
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
                                                    <input type="text" class="form-control input-sm tgl" data-row="<?= $count; ?>" name="d_verifikasi[]" id="d_verifikasi<?= $count; ?>" value="<?= ($row->d_verifikasi ? date('d-m-Y', strtotime($row->d_verifikasi)) : '') ?>" readonly>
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
                                            <th width="17%">Jenis SP</th>
                                            <th width="25%">Catatan SP</th>
                                            <th width="15%">Status Order</th>
                                            <th width="10%">Detail SP</th>
                                            <th width="15%">Nomor SP</th>
                                            <th width="10%">File SP</th>
                                            <th width="5%" class="text-center"><i class="fa fa-plus-circle cursors" id="add_sp"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $countSP = 0; 
                                        foreach($sp->result() as $row) { $countSP++ ?>
                                            <tr>
                                                <td class="text-center"><spanx id="snum<?= $countSP; ?>"><?= $countSP; ?></spanx></td>
                                                <td>
                                                    <input type="hidden"  data-row="<?= $count; ?>" name="id_serial_sp[]" id="id_serial_sp<?= $count ?>" value="<?= $row->id ?>" readonly>
                                                    <select class="form-control input-sm" data-placeholder="Pilih Jenis SP" data-row="<?= $countSP; ?>" name="id_sp[]" id="id_sp<?= $countSP; ?>" required>
                                                        <option value="<?= $row->id_sp ?>"><?= $row->e_sp_name ?></option>
                                                    </select>
                                                </td>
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
                                                    
                                                    <input type="hidden" class="form-control" data-row="<?= $countSP; ?>" name="d_sp[]" id="d_sp<?= $countSP; ?>" value="<?= date('d-m-Y', strtotime($row->d_customer_sps_sp))  ?>">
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
                                                        <i class="fa fa-upload text-primary upload-icon" style="cursor: pointer;" title="Upload File SP"></i>
                                                        <input type="hidden" data-row="<?= $countSP; ?>" name="e_bukti_old[]" id="e_bukti_old<?= $countSP; ?>" value="<?= $row->e_bukti ?>" readonly>
                                                        <input type="file" class="d-none" data-row="<?= $countSP; ?>" name="sp_file[]" id="sp_file<?= $countSP; ?>" accept=".pdf,.doc,.docx">
                                                        <div id="file_name<?= $countSP; ?>" class="file-name"></div>
                                                    </div>
                                                    <?php if (!empty($row->e_bukti)) { ?>
                                                        <a href="<?= $row->e_path_read_server . $row->e_bukti ?>" target="_blank">
                                                            <span id="url_file"><i class="ti-file"></i> Preview</span>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center"><button type="button" class="ibtnDelSP btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>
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
                            <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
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
					<select class="form-control input-sm" data-placeholder="Pilih Brand" id="modal_id_brand"></select>
				</div>

                <div class="form-group mt-2">
                    <label>Tanggal SP:</label>
                    <input type="text" id="modal_d_sp" class="form-control input-sm tgl" required readonly>
                </div>

                <div class="form-group mt-2">
                    <label>Keterangan SP:</label>
                    <textarea id="modal_e_remark_sp" class="form-control" placeholder="Masukkan Keterangan SP"></textarea>
                </div>

                <div class="form-group mt-2">
					<label>Pilih Marketplace</label>
					<select class="form-control select2-pro" data-placeholder="<?= $this->lang->line("Pilih");?> Marketplace" id="modal_id_marketplace">
					</select>
				</div>

                <div class="form-group mt-2">
                    <label>Link Etalase :</label>
                    <input type="text" id="modal_link_etalase" class="form-control" placeholder="Masukan Link Etalase" required>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                <button type="button" id="saveModalSP" class="btn btn-primary btn-sm close-modal" data-dismiss="modal">Simpan Data</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- Modal Hapus SP -->
<div class="modal" id="ModalCancelSP" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Hapus Surat Peringatan</b></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Keterangan Pencabutan Dokumen SP :</label>
                    <input type="text" id="e_remark_cancelled_sp" class="form-control" placeholder="Masukkan alasan" required>
                </div>
                
                <div class="form-group mt-2">
                    <label>Tanggal Pencabutan SP :</label>
                    <input type="text" id="tanggal_pencabutan" class="form-control input-sm tgl" value="<?= date("d-m-Y"); ?>" readonly required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                <button type="button" id="SaveCancelSP" class="btn btn-primary btn-sm close-modal" data-dismiss="modal">Simpan Data</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    $(document).ready(function () {

        showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);
        /** MARKETPLACE */
        for (let i = 1; i <= $("#jml").val(); i++) {
            initSelect2MarketplaceTable(i);
        }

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
        /** MARKETPLACE */

        /** SP */
        for (let i = 1; i <= $("#jmlSP").val(); i++) {
            initSelect2SPTable(i);
        }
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
                    <select class="form-control select2-pro" data-row="${i}" name="id_marketplace[]" id="id_marketplace${i}" data-placeholder="Pilih Marketplace" required></select>
                    <input type="hidden" data-row="${i}" name="id_serial_marketplace[]" id="id_serial_marketplace${i}" value="" readonly>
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

        initSelect2MarketplaceTable(i);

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
    }
    /** MARKETPLACE TABLE */

    /** SP TABLE */
    var isp = $("#jmlSP").val();
    $("#add_sp").on("click", function() {

        const currentDate = new Date();
        const day = String(currentDate.getDate()).padStart(2, '0');
        const month = String(currentDate.getMonth() + 1).padStart(2, '0');
        const year = currentDate.getFullYear();

        const dafaultDate = `${day}-${month}-${year}`;


        isp++;
        $("#jmlSP").val(isp);

        var no = $("#tableSP tbody tr").length;
        no++;
        
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${isp}">${no}</spanx></td>`;
        cols += `<td>
                    <input type="hidden"  data-row="${isp}" name="id_serial_sp[]" id="id_serial_sp${isp}" value="" readonly>
                    <select class="form-control input-sm" data-placeholder="Pilih Jenis SP" data-row="${isp}" name="id_sp[]" id="id_sp${isp}" required></select>
                </td>`;
        cols += `<td>
                    <textarea type="text" class="form-control input-sm" data-row="${isp}" name="e_note_sp[]" id="e_note_sp${isp}" placeholder="Catatan SP" readonly></textarea>
                </td>`;
        cols += `<td>
                    <input type="text" class="form-control input-sm" data-row="${isp}" name="status_order[]" id="status_order${isp}" placeholder="Status Order" readonly>
                </td>`;
        cols += `<td style="text-align: center;">
					<i class="ti-pencil-alt buttonDetailSP" data-row="${isp}" style="cursor: pointer;"></i>
                    
                    <input type="hidden" class="form-control" data-row="${isp}" name="id_brand_sp[]" id="id_brand_sp${isp}">
                    <input type="hidden" class="form-control" data-row="${isp}" id="id_brand_sp_text${isp}" value="">

                    <input type="hidden" class="form-control" data-row="${isp}" name="d_sp[]" id="d_sp${isp}" readonly>
                    <input type="hidden" class="form-control" data-row="${isp}" name="e_remark_sp[]" id="e_remark_sp${isp}">

                    <input type="hidden" class="form-control" data-row="${isp}" name="id_marketplace_sp[]" id="id_marketplace_sp${isp}">
                    <input type="hidden" class="form-control" data-row="${isp}" id="id_marketplace_sp_text${isp}" value="">
                    <input type="hidden" class="form-control" data-row="${isp}" id="e_marketplace_icon_sp${isp}" value="">

                    <input type="hidden" class="form-control" data-row="${isp}" name="link_etalase[]" id="link_etalase${isp}">
                    <input type="hidden" data-row="${isp}" name="f_cancelled[]" id="f_cancelled${isp}" value="f" readonly>
                    <input type="hidden" data-row="${isp}" name="d_customer_sps_sp_remove[]" id="d_customer_sps_sp_remove${isp}" value="" readonly>
                    <input type="hidden" data-row="${isp}" name="e_customer_sps_sp_remark_remove[]" id="e_customer_sps_sp_remark_remove${isp}" value="" readonly>
				</td>`;
        cols += `<td style="text-align: center;">
					<span>Nomor SP Didapatkan <br>Otomatis Saat Data Disimpan</span>
				</td>`;
        cols += `<td style="text-align: center;">
					<div class="upload-container">
						<i class="fa fa-upload text-primary upload-icon" style="cursor: pointer;" title="Upload File SP"> Upload</i>
						<input type="file" class="d-none" data-row="${isp}" name="sp_file[]" id="sp_file${isp}" accept=".pdf,.doc,.docx">
						<div id="file_name${isp}" class="file-name"></div>
					</div>
                </td>`;
        cols += `<td class="text-center"><button type="button" class="ibtnDelSP btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

        newRow.append(cols);
        $("#tableSP").append(newRow);

        initSelect2SPTable(isp);
    });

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

    $("#saveModalSP").on("click", function() {
		selectedRowSP = $(`#row_number`).val();
		
		let modalDateSP = $("#modal_d_sp").val();
		let modalRemarkSP = $("#modal_e_remark_sp").val();
		let modalLinkEtalase = $("#modal_link_etalase").val();
		let idbrandSP = $("#modal_id_brand").val();
		let idmarketplaceSP  = $("#modal_id_marketplace").val();
		
		if (!modalDateSP || !modalRemarkSP || !modalLinkEtalase || !idbrandSP || !idmarketplaceSP) {
            swal("Lengkapi Seluruh Form Input!");
			return false;
		}

        $("#id_brand_sp" + selectedRowSP).val(idbrandSP);
        $("#id_marketplace_sp" + selectedRowSP).val(idmarketplaceSP);
		$("#d_sp" + selectedRowSP).val(modalDateSP);
		$("#e_remark_sp" + selectedRowSP).val(modalRemarkSP);
		$("#link_etalase" + selectedRowSP).val(modalLinkEtalase);

		$("#ModalDetailSP").modal('hide');
	});

    $("#tableSP").on("click", ".ibtnDelSP", function(event) {
        var row = $(this).closest("tr");
        var idSP = row.find('input[type="hidden"][name^="id_serial_sp"]').val();

        if (idSP) {
            
            $("#ModalCancelSP").data("targetRow", row);
            
            showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);
            $("#ModalCancelSP").modal('show');

        } else {
            row.remove();
            isp--;
            $("#jmlSP").val(isp);
            var obj = $("#tableSP tr:visible").find("spanx");
            $.each(obj, function(key, value) {
                id = value.id;
                $("#" + id).html(key + 1);
            });
        }
    });

    $("#SaveCancelSP").on("click", function() {
        let e_remark_cancelled_sp = $("#e_remark_cancelled_sp").val();
        let tanggal_pencabutan = $("#tanggal_pencabutan").val();
        
        if (!e_remark_cancelled_sp || !tanggal_pencabutan) {
            swal("Lengkapi Keterangan dan Tanggal Pencabutan SP!!");
            return false;
        }

        var row = $("#ModalCancelSP").data("targetRow");

        row.find('input[name^="f_cancelled"]').val('t');
        row.find('input[name^="e_customer_sps_sp_remark_remove"]').val(e_remark_cancelled_sp);
        row.find('input[name^="d_customer_sps_sp_remove"]').val(tanggal_pencabutan);

        // Ganti tombol delete dengan badge teks
        var delBtnCol = row.find('td').last();
        delBtnCol.html('<span>SP Telah<br>Dibatalkan</span>');

        row.find('.buttonDetailSP').hide();
        row.find('.upload-icon').hide();
        
        row.find('input, select, textarea').attr('readonly', true);
        row.find('select').attr('disabled', true);

        $("#ModalCancelSP").modal('hide');
        $("#e_remark_cancelled_sp").val('');
    });

    function initSelect2SPTable(isp){

        $("#id_sp" + isp).select2({
			width: "100%",
			ajax: {
				url: '<?= base_url($folder . '/cform/get_sp/'); ?>',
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
		}).on("select2:select", function (e){
			var data = e.params.data;
			$("#e_note_sp" + isp).val(data.note);
            
			if (data.f_sp_order == 't') {
				$("#status_order" + isp).val('Masih Dapat Melakukan Order');
			} else {
				$("#status_order" + isp).val('Tidak Dapat Melakukan Order');
			}
		});

        $("#sp_file" + isp).siblings('.upload-icon').on('click', function () {
			$(this).siblings('input[type="file"]').click();
		});	

		$("#sp_file" + isp).on('change', function () {
			let row = $(this).data('row'); 
			var fileName = $(this).val().split('\\').pop(); 
			$("#file_name" + row).text(fileName); 
            $("#url_file").text('');
		});
    }
    /** SP TABLE */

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

        $("#tableSP tbody tr").each(function() {
            var row = $(this);
            var id_sp = row.find("select[name='id_sp[]']");

            if (!id_sp.val() || id_sp.val() == "") {
                valid = false;
                message = "Masih ada Jenis SP yang belum dipilih.";
            }

            // JIKA VALIDASI GAGAL LANGSUNG STOP EACH.
            if (!valid) return false;
        });

        if (!valid) {
            swal("Maaf :(", message, "warning");
            return false;
        }
        /** CEK MARKETPLACE SUDAH DI ISI SEMUA ATAU BELUM */

        let formData = new FormData(document.getElementById('myForm'));

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/update/'); ?>',
            data: formData,
            dataType: "json",
            processData: false,
            contentType: false,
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