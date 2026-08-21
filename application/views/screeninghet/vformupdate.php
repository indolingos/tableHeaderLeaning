<style>
    /* Bikin modal lebar hampir full layar */
    .modal-dialog.modal-xl {
        width: 100%;
        max-width: 1400px;
    }

    div.dataTables_wrapper div.dataTables_filter {
        order: 2;
        margin-left: auto;
    }
    div.dataTables_wrapper div.dt-buttons {
        order: 3;
        margin-left: 10px;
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

                    <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>

                    <?php if ($data->id_customer_sps_license) { ?>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="hidden" name="f_sps_license" id="f_sps_license" class="form-control input-sm" value="t" required>
                                    <input type="checkbox" class="form-check-input form-check-input-primary" id="f_sps_license_toogle" checked>&nbsp;&nbsp;
                                    <label for="f_sps_license" id="f_sps_license_text" class="form-check-label text-primary mb-0">
                                        Pilih Dari Customer Lisensi
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="id_customer_sps_license">Nama Pelanggan : <span class="text-danger">*</span></label>
                                    <select name="id_customer_sps_license" id="id_customer_sps_license" class="form-control input-sm" data-placeholder="Pilih Pelanggan">
                                        <option value="<?= $data->id_customer_sps_license ?>"><?= $data->text_customer_sps_license ?></option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="e_customer_sps_name">Nama Customer SPS :</label>
                                    <input type="text" id="e_customer_sps_name" class="form-control input-sm" value="<?= $data->e_customer_sps_name ?>" placeholder="Nama Customer SPS" required readonly>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <label for="id_marketplace">Marketplace</label>
                                    <input type="hidden" name="id_marketplace_value" id="id_marketplace_value" class="form-control input-sm" value="<?= $data->id_marketplace ?>" required>
                                    <select id="id_marketplace" class="form-control input-sm" data-placeholder="Pilih Marketplace" disabled>
                                        <option value="<?= $data->id_marketplace ?>"><?= $data->text_marketplace ?></option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="e_marketplace_name">Nama Marketplace</label>
                                    <input type="text" name="e_marketplace_name" id="e_marketplace_name" class="form-control input-sm" value="<?= $data->e_marketplace_name ?>" placeholder="Nama Marketplace" readonly required>
                                </div>
                                <div class="col-md-4">
                                    <label for="e_etalase_name">Nama Etalase</label>
                                    <input type="text" name="e_etalase_name" id="e_etalase_name" class="form-control input-sm" value="<?= $data->e_etalase_name ?>" placeholder="Nama Etalase" required>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="hidden" name="f_sps_license" id="f_sps_license" class="form-control input-sm" value="f" required>
                                    <input type="checkbox" class="form-check-input form-check-input-primary" id="f_sps_license_toogle">&nbsp;&nbsp;
                                    <label for="f_sps_license" id="f_sps_license_text" class="form-check-label text-primary mb-0">
                                        Pilih Dari Customer Lisensi
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="id_customer_sps_license">Nama Pelanggan : <span class="text-danger">*</span></label>
                                    <select name="id_customer_sps_license" id="id_customer_sps_license" class="form-control input-sm" data-placeholder="Pilih Pelanggan" disabled>
                                        <option value="<?= $data->id_customer_sps_license ?>"><?= $data->text_customer_sps_license ?></option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="e_customer_sps_name">Nama Customer SPS :</label>
                                    <input type="text" id="e_customer_sps_name" class="form-control input-sm" value="<?= $data->e_customer_sps_name ?>" placeholder="Nama Customer SPS" required readonly>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <label for="id_marketplace">Marketplace</label>
                                    <input type="hidden" name="id_marketplace_value" id="id_marketplace_value" class="form-control input-sm" value="<?= $data->id_marketplace ?>" required>
                                    <select id="id_marketplace" class="form-control input-sm" data-placeholder="Pilih Marketplace" required>
                                        <option value="<?= $data->id_marketplace ?>"><?= $data->text_marketplace ?></option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="e_marketplace_name">Nama Marketplace</label>
                                    <input type="text" name="e_marketplace_name" id="e_marketplace_name" class="form-control input-sm" value="<?= $data->e_marketplace_name ?>" placeholder="Nama Marketplace" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="e_etalase_name">Nama Etalase</label>
                                    <input type="text" name="e_etalase_name" id="e_etalase_name" class="form-control input-sm" value="<?= $data->e_etalase_name ?>" placeholder="Nama Etalase" required>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="form-group">
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label for="e_etalase_link">Link Etalase</label>
                                <textarea class="form-control input-sm" name="e_etalase_link" id="e_etalase_link" placeholder="Link Etalase" required><?= $data->e_etalase_link ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan" required><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> List Data Screening</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <!-- TABLE SCREENING ITEM -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="screeningItem" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="3%">#</th>
                                            <th width="5%">List HET</th>
                                            <th width="22%">Nama HET</th>
                                            <th width="8%">User Login</th>
                                            <th width="10%">Tanggal Submit</th>
                                            <th width="8%">Harga HET</th>
                                            <th width="9%">Harga Etalase</th>
                                            <th width="7%">Bukti File</th>
                                            <th width="10%">Status HET</th>
                                            <th width="15%">Keterangan</th>
                                            <th width="4%" class="text-center"><i class="fa fa-plus-circle cursors" id="addrow"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php $count = 0; 
                                        $jumlah = $item->num_rows();
                                        foreach($item->result() as $key) { $count++; ?>
                                        
                                            <?php if (date('d-m-Y', strtotime($key->d_entry)) == date('d-m-Y') && $key->username == $user_login) { ?>
                                                <tr>
                                                    <td class="text-center no-padding"><spanx id="snum<?= $count; ?>"><?= $jumlah; ?></spanx></td>
                                                    <td style="text-align: center;">
                                                        <button type="button" id="button_list_het_<?= $count; ?>" data-row="<?= $count; ?>" class="btn btn-primary btn-rounded listhet p-1">
                                                            <i class="fa fa-check m-1"></i>
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" data-urut="<?= $count; ?>" name="id_customer_sps_het[]" id="id_customer_sps_het<?= $count; ?>" value="<?= $key->id_customer_sps_het ?>" class="form-control input-sm" readonly>
                                                        <input type="text" data-urut="<?= $count; ?>" id="id_customer_sps_het_name<?= $count; ?>" name="id_customer_sps_het_name[]" value="<?= $key->e_customer_sps_het_name ?>" class="form-control input-sm" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" id="id_customer_sps_screening_item<?= $count ?>" name="id_customer_sps_screening_item[]" value="<?= $key->id_customer_sps_screening_item ?>" readonly>
                                                        <?= $key->e_name ?>
                                                    </td>
                                                    <td>
                                                        <?= $key->d_entry ?>
                                                    </td>
                                                    <td>
                                                        <input type="text" data-urut="<?= $count; ?>" name="v_price_het[]" id="v_price_het<?= $count; ?>" value="<?= number_format($key->v_price_het, 0, ',', ',') ?>" class="form-control input-sm" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" data-urut="<?= $count; ?>" name="v_price_etalase[]" id="v_price_etalase<?= $count; ?>" class="form-control input-sm" value="<?= number_format($key->v_price_etalase, 0, ',', ',') ?>"
                                                        onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" required>
                                                    </td>
                                                    <td style="padding: 10px; text-align: center;">
                                                        <input type="hidden" data-row="<?= $count ?>" name="e_path_bukti_old[]" id="e_path_bukti_old<?= $count ?>" value="<?= $key->e_path_bukti ?>" readonly>
                                                        <div class="upload-container">
                                                            <i class="fa fa-upload text-primary upload-icon" style="cursor: pointer;" title="Upload File SP"></i>
                                                            <input type="file" class="d-none" data-row="<?= $count; ?>" name="e_path_bukti[]" id="e_path_bukti<?= $count; ?>" accept=".pdf,.doc,.docx">
                                                            <div id="file_name<?= $count; ?>" class="file-name"></div>
                                                        </div>
                                                        <?php if (!empty($key->e_path_bukti)) { ?>
                                                            <a href="<?=  $key->e_path_read_server . $key->e_path_bukti ?>" target="_blank">
                                                                <span id="url_file"><i class="ti-file"></i> Preview</span>
                                                            </a>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <select data-urut="<?= $count; ?>" class="form-control select2"
                                                                name="id_status_het[]" 
                                                                id="id_status_het<?= $count; ?>" 
                                                                data-fouc
                                                                data-placeholder="Pilih Status HET"
                                                                required>
                                                                <option value="<?= $key->id_status_het ?>"><?= $key->e_status_het_name ?></option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <textarea type="text" data-urut="<?= $count; ?>" name="e_remark_item[]" id="e_remark_item<?= $count; ?>" class="form-control input-sm" style="height: 29px;"><?= $key->e_remark ?></textarea>
                                                    </td>
                                                    <td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                                </tr>
                                            <?php } else { ?>
                                                <tr>
                                                    <td class="text-center no-padding"><spanx id="snum<?= $count; ?>"><?= $jumlah; ?></spanx></td>
                                                    <td style="text-align: center;"></td>
                                                    <td>
                                                        <input type="hidden" data-urut="<?= $count; ?>" name="id_customer_sps_het[]" id="id_customer_sps_het<?= $count; ?>" value="<?= $key->id_customer_sps_het ?>" class="form-control input-sm" readonly>
                                                        <input type="text" data-urut="<?= $count; ?>" id="id_customer_sps_het_name<?= $count; ?>" name="id_customer_sps_het_name[]" value="<?= $key->e_customer_sps_het_name ?>" class="form-control input-sm" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" id="id_customer_sps_screening_item<?= $count ?>" name="id_customer_sps_screening_item[]" value="<?= $key->id_customer_sps_screening_item ?>" readonly>
                                                        <?= $key->e_name ?>
                                                    </td>
                                                    <td>
                                                        <?= $key->d_entry ?>
                                                    </td>
                                                    <td>
                                                        <input type="text" data-urut="<?= $count; ?>" name="v_price_het[]" id="v_price_het<?= $count; ?>" value="<?= number_format($key->v_price_het, 0, ',', ',') ?>" class="form-control input-sm" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="text" data-urut="<?= $count; ?>" name="v_price_etalase[]" id="v_price_etalase<?= $count; ?>" class="form-control input-sm" value="<?= number_format($key->v_price_etalase, 0, ',', ',') ?>"
                                                        onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly required>
                                                    </td>
                                                    <td style="padding: 10px; text-align: center;">
                                                        <input type="hidden" data-row="<?= $count ?>" name="e_path_bukti_old[]" id="e_path_bukti_old<?= $count ?>" value="<?= $key->e_path_bukti ?>" readonly>
                                                        <?php if (!empty($key->e_path_bukti)) { ?>
                                                            <a href="<?=  $key->e_path_read_server . $key->e_path_bukti ?>" target="_blank">
                                                                <span id="url_file"><i class="ti-file"></i> Preview</span>
                                                            </a>
                                                        <?php } else { ?>
                                                            <span>Tidak Ada</span>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <input type="hidden" id="id_status_het<?= $count ?>" name="id_status_het[]" value="<?= $key->id_status_het ?>" readonly>
                                                        <?= $key->e_status_het_name ?>
                                                    </td>
                                                    <td>
                                                        <textarea type="text" data-urut="<?= $count; ?>" name="e_remark_item[]" id="e_remark_item<?= $count; ?>" class="form-control input-sm" style="height: 29px;" readonly><?= $key->e_remark ?></textarea>
                                                    </td>
                                                    <td class="text-center"></td>
                                                </tr>
                                            <?php } ?>

                                        <?php $jumlah--; } ?>
                                    </tbody>
                                    <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
                                    <input type="hidden" name="deleteItem" id="deleteItem" value="">
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- TABLE SCREENING ITEM -->

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="modal-data-het" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Data HET</b></h4>
            </div>

            <div class="modal-body">
                <table class="table success-table table-bordered" id="serverside_list_het" style="width: 100%;">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama HET</th>
                            <th width="15%">Brand</th>
                            <th width="15%">Kategori</th>
                            <th width="15%">Sub Kategori</th>
                            <th width="15%">Series</th>
                            <th width="10%">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    var deleteItem = [];

    $(document).ready(function () {

        $('#f_sps_license_toogle').on('change', function() {
            var textElement = document.getElementById('f_sps_license_text');

            if (this.checked) {
                textElement.textContent = 'Pilih Customer Dari Lisensi';
                textElement.classList.remove('text-danger');
                textElement.classList.add('text-primary');
                $('#f_sps_license').val('t');
                $('#id_customer_sps_license').prop('disabled', false);
                $('#id_marketplace').prop('disabled', true);
                $('#e_marketplace_name').prop('readonly', true);

                $('#id_marketplace_value').val('');
                $('#id_marketplace').val(null).trigger('change');
                $('#e_marketplace_name').val('');
            } else {
                textElement.textContent = 'Input Customer Manual';
                textElement.classList.remove('text-primary');
                textElement.classList.add('text-danger');
                $('#f_sps_license').val('f');
                $('#id_customer_sps_license').prop('disabled', true);
                $('#id_marketplace').prop('disabled', false);
                $('#e_marketplace_name').prop('readonly', false);

                $('#id_customer_sps_license').val(null).trigger('change');
                $('#id_marketplace_value').val('');
                $('#id_marketplace').val(null).trigger('change');
                $('#e_marketplace_name').val('');
                $('#e_customer_sps_name').val('');
            }
        });

        $('#f_sps_license_text').on('click', function() {
            $('#f_sps_license_toogle').prop('checked', !$('#f_sps_license_toogle').prop('checked')).trigger('change');
        });

        $("#id_customer_sps_license").select2({
            width: "100%",
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_customer_license/'); ?>',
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
        }).on('select2:select', function (e){
            let id_marketplace = e.params.data.id_marketplace;
            let e_marketplace_name = e.params.data.e_marketplace_name;
            let e_customer_sps_name = e.params.data.e_customer_sps_name;

            var newOption = new Option(e_marketplace_name, id_marketplace, true, true);
            $('#id_marketplace').append(newOption).trigger('change');

            e_customer_sps_marketplace_name = e.params.data.e_customer_sps_marketplace_name;
            $('#e_marketplace_name').val(e_customer_sps_marketplace_name);

            $('#id_marketplace_value').val(id_marketplace);

            $('#e_customer_sps_name').val(e_customer_sps_name);
        });

        $("#id_marketplace").select2({
            width: "100%",
            allowClear: true,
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
        }).on('select2:select', function(e){
            let id_marketplace = e.params.data.id;
            $('#id_marketplace_value').val(id_marketplace);
        });

        for (let i = 1; i <= $("#jml").val(); i++) {
            $("#e_path_bukti" + i).siblings('.upload-icon').on('click', function () {
                $(this).siblings('input[type="file"]').click();
            });	

            $("#e_path_bukti" + i).on('change', function () {
                let row = $(this).data('row'); 
                var fileName = $(this).val().split('\\').pop(); 
                $("#file_name" + row).text(fileName); 
            });

            $(`#id_status_het${i}.select2`).select2({
                placeholder: "Pilih Status HET",
                width: "100%",
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_status_het/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        };
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                },
            });

            $("#screeningItem").on("input", 'input[name^="v_price_etalase"]', function () {
                var rowIndex = $(this).data('urut');
                var priceEtalase = parseFloat($(this).val().replace(/,/g, ''));
                var priceHet = parseFloat($("#v_price_het" + rowIndex).val().replace(/,/g, ''));

                if (priceEtalase < priceHet) {
                    var newOption = new Option('Belum HET', 2, true, true);
                    $('#id_status_het' + rowIndex).append(newOption).trigger('change');
                } else {
                    var newOption = new Option('Sudah HET', 1, true, true);
                    $('#id_status_het' + rowIndex).append(newOption).trigger('change');
                }

                formatPrice($(this));
            });
        }
    });

    var i = $("#jml").val();
    $("#addrow").on("click", function() {

        i++;
        var no = $("#screeningItem tbody tr").length;
        no++
        $("#jml").val(i);
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center no-padding"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td style="text-align: center;">
                    <button type="button" id="button_list_het_${i}" data-row="${i}" class="btn btn-primary btn-rounded listhet p-1">
                        <i class="fa fa-check m-1"></i>
                    </button>
                </td>`;
        cols += `<td>
                    <input type="hidden" data-urut="${i}" name="id_customer_sps_het[]" id="id_customer_sps_het${i}" value="" class="form-control input-sm" readonly>
                    <input type="text" data-urut="${i}" id="id_customer_sps_het_name${i}" name="id_customer_sps_het_name[]" value="" class="form-control input-sm" readonly>
                </td>`;
        cols += `<td>
                    <input type="hidden" id="id_customer_sps_screening_item${i}" name="id_customer_sps_screening_item[]" value="" readonly>
                </td>`;
        cols += `<td>
                    
                </td>`;
        cols += `<td>
                    <input type="text" data-urut="${i}" name="v_price_het[]" id="v_price_het${i}" value="" class="form-control input-sm" readonly>
                </td>`;
        cols += `<td>
                    <input type="text" data-urut="${i}" name="v_price_etalase[]" id="v_price_etalase${i}" class="form-control input-sm"
                    onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="0" required>
                </td>`;
        cols += `<td style="padding: 10px; text-align: center;">
                    <input type="hidden" data-row="${i}" name="e_path_bukti_old[]" id="e_path_bukti_old${i}" readonly>
                    <div class="upload-container">
                        <i class="fa fa-upload text-primary upload-icon" style="cursor: pointer;" title="Upload File SP"></i>
                        <input type="file" class="d-none" data-row="${i}" name="e_path_bukti[]" id="e_path_bukti${i}" accept=".pdf,.doc,.docx">
                        <div id="file_name${i}" class="file-name"></div>
                    </div>
                </td>`;
        cols += `<td>
                    <select data-urut="${i}" class="form-control select2"
                            name="id_status_het[]" 
                            id="id_status_het${i}" 
                            data-fouc
                            data-placeholder="Pilih Status HET"
                            required>
                    </select>
                </td>`;
        cols += `<td>
                    <textarea type="text" data-urut="${i}" name="e_remark_item[]" id="e_remark_item${i}" class="form-control input-sm" style="height: 29px;"></textarea>
                </td>`
        cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        
        newRow.prepend(cols);
        $("#screeningItem").prepend(newRow);

        $("#e_path_bukti" + i).siblings('.upload-icon').on('click', function () {
            $(this).siblings('input[type="file"]').click();
        });	

        $("#e_path_bukti" + i).on('change', function () {
            let row = $(this).data('row'); 
            var fileName = $(this).val().split('\\').pop(); 
            $("#file_name" + row).text(fileName); 
        });

        $("#id_status_het" + i).select2({
            placeholder: "Pilih Status HET",
            width: "100%",
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_status_het/'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        });

        $("#screeningItem").on("input", 'input[name^="v_price_etalase"]', function () {
            var rowIndex = $(this).data('urut');
            var priceEtalase = parseFloat($(this).val().replace(/,/g, ''));
            var priceHet = parseFloat($("#v_price_het" + rowIndex).val().replace(/,/g, ''));

            if (priceEtalase < priceHet) {
                var newOption = new Option('Belum HET', 2, true, true);
                $('#id_status_het' + rowIndex).append(newOption).trigger('change');
            } else {
                var newOption = new Option('Sudah HET', 1, true, true);
                $('#id_status_het' + rowIndex).append(newOption).trigger('change');
            }

            formatPrice($(this));
        });
    });

    $("#screeningItem").on("click", ".listhet", function() {
        var row = $(this).data('row');

        let val_id_customer_sps_het = $('#id_customer_sps_het' + row).val();
        
        $("#modal-data-het").modal('show');
        datatable_listHet(row, val_id_customer_sps_het);
    });

    /*----------------------------------------- CODE HAPUS BARIS DATA -------------------------------*/
    $("#screeningItem").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        var valueScreeningItem = $(this).closest("tr").find('input[name="id_customer_sps_screening_item[]"]').val();
        
        if (valueScreeningItem) {
            deleteItem.push(valueScreeningItem);
        }
        $('#deleteItem').val(deleteItem);

        $("#jml").val(i);
        var obj = $("#screeningItem tr:visible").find("spanx");
        $.each(obj, function(key, value) {
            id = value.id;
            $("#" + id).html(key + 1);
        });
    });
    /*----------------------------------------- END CODE HAPUS BARIS DATA ---------------------------*/

    /** SUBMIT DATA (SIMPAN) */
    $("#submit").click(function(event) {
        event.preventDefault();

        let valid = true;
        let message = "";

        /** CEK VALIDASI BERDASARKAN PILIHAN PENGISIAN DATA */
        let isLicenseChecked = $('#f_sps_license_toogle').is(':checked');

            // JIKA PENGISIAN DATA DIPILIH DARI LISENSI CUSTOMER SPS
        if (isLicenseChecked) {
            if (!$('#id_customer_sps_license').val() || $('#id_customer_sps_license').val() == "") {
                valid = false;
                message = "Nama Pelanggan harus dipilih.";
            } else if (!$('#e_etalase_name').val() || $('#e_etalase_name').val().trim() == "") {
                valid = false;
                message = "Nama Etalase harus diisi.";
            } else if (!$('#e_etalase_link').val() || $('#e_etalase_link').val().trim() == "") {
                valid = false;
                message = "Link Etalase harus diisi.";
            } else if (!$('#e_remark').val() || $('#e_remark').val().trim() == "") {
                valid = false;
                message = "Keterangan harus diisi.";
            }

            // JIKA PENGISIAN DATA MANUAL
        } else {
            if (!$('#id_marketplace').val() || $('#id_marketplace').val() == "") {
                valid = false;
                message = "Marketplace harus dipilih.";
            } else if (!$('#e_marketplace_name').val() || $('#e_marketplace_name').val().trim() == "") {
                valid = false;
                message = "Nama Marketplace harus diisi.";
            } else if (!$('#e_etalase_name').val() || $('#e_etalase_name').val().trim() == "") {
                valid = false;
                message = "Nama Etalase harus diisi.";
            } else if (!$('#e_etalase_link').val() || $('#e_etalase_link').val().trim() == "") {
                valid = false;
                message = "Link Etalase harus diisi.";
            } else if (!$('#e_remark').val() || $('#e_remark').val().trim() == "") {
                valid = false;
                message = "Keterangan harus diisi.";
            }
        }

        if (!valid) {
            swal("Maaf :(", message, "warning");
            return false;
        }
        /** END CEK VALIDASI BERDASARKAN PILIHAN PENGISIAN DATA */
        
        /** PASTIKAN MEMILIKI DATA SCREENING */
        let dataScreening = $("#screeningItem tbody tr").length;
        if (dataScreening == 0) {
            swal("Maaf :(", "Harus Memiliki Minimal 1 Data Screening Untuk Menyimpan Data.", "warning");
            return false;
        }

        /** CEK SCREENING SUDAH DI ISI SEMUA ATAU BELUM */
        $("#screeningItem tbody tr").each(function() {

            var row = $(this);
            var id_customer_sps_het = row.find("input[name='id_customer_sps_het[]']");
            var v_price_etalase = row.find("input[name='v_price_etalase[]']");
            var id_status_het = row.find("select[name^='id_status_het']");
            var e_path_bukti = row.find("input[name='e_path_bukti[]']");
            var e_path_bukti_old = row.find("input[name='e_path_bukti_old[]']");
            
            if (!id_customer_sps_het.val() || id_customer_sps_het.val() == "") {
                valid = false;
                message = "Masih ada data HET yang belum dilengkapi.";

            } else if (!v_price_etalase.val() || v_price_etalase.val().trim() == "" || v_price_etalase.val() == 0) {
                valid = false;
                message = "Masih ada Harga Etalase yang belum di isi.";
                
            } else if (!id_status_het.val() || id_status_het.val().length == 0) {
                valid = false;
                message = "Masih ada Status HET yang belum dipilih.";

            } else if (!e_path_bukti.val() || e_path_bukti.val().trim() == "") {
                if (!e_path_bukti_old.val() || e_path_bukti_old.val().trim() == "") {
                    valid = false;
                    message = "Masih ada data screening yang belum memiliki bukti file.";
                }
            }

            // JIKA VALIDASI GAGAL LANGSUNG STOP EACH.
            if (!valid) return false;
        });

        if (!valid) {
            swal("Maaf :(", message, "warning");
            return false;
        }
        /** END CEK SCREENING SUDAH DI ISI SEMUA ATAU BELUM */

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

    function formatPrice(input) {
        var value = input.val();
        value = value.replace(/\D/g, ""); // Hanya angka
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ","); // Tambahkan koma setiap 3 digit
        input.val(value);
    }

    function datatable_listHet(rowIndex, val_id_customer_sps_het) {
        let selectedData = val_id_customer_sps_het;

        var column = 7;
        param = [];

        if ($.fn.DataTable.isDataTable('#serverside_list_het')) {
            $('#serverside_list_het').DataTable().destroy();
        }

        $('#serverside_list_het').DataTable({
            "serverSide": true,
            "processing": true,
            ajax: {
                url: '<?= base_url($folder . '/cform/serverside_list_het/'); ?>',
                type: "post",
                error: function (data, err) {
                    $(".serverside-error").html("");
                    $('#serverside tbody').empty();
                    $("#serverside").append('<tr><td class="text-center" colspan="' + column + '">No data available in table</td></tr>');
                    $("#serverside_processing").css("display", "none");
                }
            },
            cache: false,
            dataType: "json",
            jQueryUI: false,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            autoWidth: false,
            scrollX: false,
            fixedColumns: true,
            pagingType: "full_numbers",
            dom: '<"datatable-header d-flex justify-content-between"lfB><"datatable-scroll"t><"datatable-footer"ip>',
            buttons: [
                {
                    text: '<i class="fa fa-check-square"></i>&nbsp; Process',
                    action: function (e, dt, node, config) {
                        let selectedCheckbox = document.querySelector('.cekbok:checked');
                        
                        if (selectedCheckbox) {
                            let selectedId = selectedCheckbox.dataset.id;
                            let nama_het = selectedCheckbox.dataset.namahet;
                            let harga_het = selectedCheckbox.dataset.hargahet;

                            if (selectedData != selectedId) {
                                $("#v_price_etalase" + rowIndex).val('');
                                $("#id_status_het" + rowIndex).val(null).trigger('change');
                                $("#e_remark_item" + rowIndex).val('');
                            }

                            selectedData = selectedId;
                            
                            $("#id_customer_sps_het" + rowIndex).val(selectedId);
                            $("#id_customer_sps_het_name" + rowIndex).val(nama_het);
                            $("#v_price_het" + rowIndex).val(harga_het);

                            $('#modal-data-het').modal('hide');
                        } else {
                            alert('Silakan pilih data terlebih dahulu.');
                        }
                    },
                    className: 'btn btn-success'
                }
            ],
            language: {
                infoPostFix: "",
                search: "<span>Search: &nbsp;</span> _INPUT_",
                searchPlaceholder: "Ketik Untuk Mencari Data...",
                url: "",
                paginate: {
                    'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;',
                    'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;',
                }
            },
            drawCallback: function (settings) {
                let btn = document.querySelectorAll('.cekbok');
                btn.forEach(element => {
                    element.addEventListener("change", function (e) {
                        /** CHECKBOX HANYA DAPAT MEMILIH 1 DATA */
                        $('.cekbok').prop('checked', false);
                        $(this).prop('checked', true);

                        selectedData = this.dataset.id;
                    });
                    
                    if (element.dataset.id === selectedData) {
                        $(element).prop('checked', true);
                    }
                });
            }
        });
    }
</script>