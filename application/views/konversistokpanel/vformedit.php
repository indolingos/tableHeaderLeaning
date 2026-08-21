<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-md-4">
                            <label for="i_bagian">Bagian Pembuat</label>
                            <select name="i_bagian" required="" id="i_bagian" class="form-control select2" readonly>
                                <option value="<?= $data_header->i_bagian; ?>" selected><?= $data_header->e_bagian_name; ?></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="i_document">Nomor Dokumen</label>
                            <input type="hidden" name="id" id="id" value="<?= $data_header->id; ?>">
                            <input type="text" id="i_document" required="" name="i_document" class="form-control input-sm" value="<?= $data_header->i_document; ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label for="d_document">Tanggal Dokumen</label>
                            <input type="text" id="d_document" required="" name="d_document" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data_header->d_document)) ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="id_product_wip">Kode Barang</label>
                            <select name="id_product_wip" id="id_product_wip" class="form-control select2">
                                <option value="<?= $data_header->id_product_wip; ?>" selected>
                                    <?= $data_header->i_product_wip . ' - ' . $data_header->e_product_wipname . ' - ' . $data_header->e_color_name, ' - ' . $data_header->e_size_name ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="id_material">Material</label>
                            <select name="id_material" id="id_material" class="form-control select2">
                                <option value="<?= $data_header->id_material; ?>" selected>
                                    <?= $data_header->i_material . ' - ' . $data_header->e_material_name; ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="bagian">Panel</label>
                            <select name="bagian" id="bagian" class="form-control select2">
                                <option value="<?= $data_header->bagian; ?>" selected><?= $data_header->bagian; ?></option>
                            </select>
                            <input type="hidden" name="i_panel" id="i_panel" value="<?= $data_header->i_panel ?>" />
                        </div>
                        <div class="col-md-1">
                            <label for="bagian">Marker</label>
                            <select name="id_marker" id="id_marker" class="form-control select2">
                                <option value="<?= $data_header->id_marker; ?>" selected><?= $data_header->e_marker_name; ?></option>
                            </select>
                        </div>                                             
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <div class="row">
                                <label class="col-md-6">Stok</label>
                                <label class="col-md-6">Jumlah Asal</label>
                                <div class="col-sm-6">
                                    <input type="text" id="n_stok" required="" name="n_stok" class="form-control input-sm text-right" value="<?= $data_header->n_saldo_akhir ?? 0?> " readonly>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" id="n_quantity" required="" name="n_quantity" class="form-control input-sm text-right" value="<?= $data_header->n_quantity ?>" onkeyup="angkahungkul(this);" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">                                         
                        <div class="col-md-6">
                            <label for="e_remark">Keterangan</label>
                            <textarea name="e_remark" id="e_remark" rows="4" class="form-control input-sm" placeholder="Isi Keterangan Jika Ada"><?= $data_header->e_remark ?></textarea>
                        </div>                                            
                    </div>

                    <hr/>

                    <div class="form-group row">
                        <div class="col-md-12">
                            <label>Dokumen Lampiran (PDF)</label>
                            <div class="btn-group" style="display: block;">
                                <label class="btn btn-default btn-sm mb-0">
                                    <i class="fa fa-upload"></i>
                                    Upload Dokumen
                                    <input type="file" id="e_file_path" name="e_file_path" accept=".pdf" value="<?= $data_header->e_file_path ?>" hidden>
                                </label>

                                <button type="button" id="btn-clear-upload" class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i>
                                    Bersihkan
                                </button>
                                <input type="hidden" id="delete_file" name="delete_file" value="0">    
                                <input type="hidden" id="current_file" name="current_file" value="<?= $data_header->e_file_path; ?>">
                            </div>
                            <small class="text-muted font-italic">
                                Format: PDF Maksimal 2 MB
                            </small>
                            
                            <div class="mt-2">
                                <?php 
                                // 1. Cek apakah field file path tidak kosong di database
                                if (!empty($data_header->e_file_path)) { 
                                    
                                    // 2. Susun URL menuju lokasi file. 
                                    // Sesuaikan 'assets/pdf/' dengan folder tempat kamu menyimpan file saat proses upload di controller
                                    $file_url = base_url('import/panel_konversi/' . $data_header->e_file_path);
                                ?>
                                    
                                    <iframe 
                                        id="e_file_path_preview" 
                                        src="<?= $file_url; ?>" 
                                        style="border:1px solid #ddd; height: 400px; width: 100%;"
                                        title="Preview PDF">
                                    </iframe>
    
                                    <div class="mt-2">
                                        <a href="<?= $file_url; ?>" target="_blank" class="btn btn-block btn-secondary btn-sm" id="btn-full-preview">
                                            <i class="fa fa-external-link "></i> Buka Fullscreen / Unduh
                                        </a>
                                    </div>
    
                                <?php } else { ?>
                                    
                                    <div class="alert alert-warning mt-2">
                                        <i class="fa fa-info-circle"></i> Tidak ada file lampiran PDF pada dokumen ini.
                                    </div>
    
                                <?php } ?>
                            </div>
                        </div>                        
                    </div>

                    <div class="form-group">
                        <span style="color: #8B0000"><b>NOTE :</b></span><br>
                        <span style="color: #8B0000">* Pembacaan stok tetap berdasarkan <b>Kode Panel</b>, ID marker dibutuhkan sebagai informasi tambahan.</span><br>
                    </div>
                    
                    <div class="form-group row">
                        <?php if ($data_header->i_status == '1' || $data_header->i_status == '3' || $data_header->i_status == '7') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                        <?php } elseif ($data_header->i_status == '2') { ?>
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="row justify-content-between">
        <div class="col-sm-2">
            <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
        </div>
        <div class="col-sm-2">
            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2 mb-4"><i class="fa fa-lg fa-plus mr-2"></i>Item</button>
        </div>
        <div class="col-sm-12">            
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center bg-success text-white" style="width: 3%;">No</th>
                            <th class="text-center bg-success text-white" style="width: 25%;">Kode Barang</th>
                            <th class="text-center bg-success text-white" style="width: 25%;">Material</th>
                            <th class="text-center bg-success text-white" style="width: 25%;">Panel</th>
                            <th class="text-center bg-success text-white" style="width: 10%;">Marker</th>
                            <th class="text-center bg-success text-white" style="width: 10%;">Jumlah Konversi</th>
                            <th colspan="2" class="text-center bg-success text-white" style="width: 7%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (@$data_detail as $index => $row) { ?>
                            <tr class="bg-warning">
                                <td class="text-center">
                                    <span class="counter"><?= $index + 1 ?></span>
                                </td>
                                <td>
                                    <select name="items[<?= $index ?>][id_product_wip]" required="" id="item_id_product_wip<?= $index ?>" class="form-control input-sm select2 select2-id_product_wip">
                                        <option value="<?= $row->id_product_wip; ?>" selected>
                                            <?= $row->i_product_wip . ' - ' . $row->e_product_wipname . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name; ?>
                                        </option>                                        
                                    </select>
                                </td>
                                <td>
                                    <select name="items[<?= $index ?>][id_material]" required="" id="item_id_material<?= $index ?>" class="form-control input-sm select2 select2-id_material ">
                                        <option value="<?= $row->id_material; ?>" selected>
                                            <?= $row->i_material . ' - ' . $row->e_material_name; ?>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <select name="items[<?= $index ?>][bagian]" required="" id="item_bagian<?= $index ?>" class="form-control input-sm select2 select2-bagian">
                                        <option value="<?= $row->bagian; ?>" selected>
                                            <?= $row->bagian; ?>
                                        </option>
                                    </select>
                                    <input type="hidden" name="items[<?= $index ?>][i_panel]" id="item_i_panel<?= $index ?>" value="<?=  $row->i_panel ?>" />
                                </td>
                                <td>
                                    <select name="items[<?= $index ?>][id_marker]" required="" id="item_id_marker<?= $index ?>" class="form-control input-sm select2 select2-marker">
                                        <option value="<?= $row->id_marker ?>" selected><?= $row->e_marker_name ?></option>
                                    </select>
                                </td>
                                <td>
                                    <input name="items[<?= $index ?>][n_quantity]" type="text" id="item_n_quantity<?= $index ?>" value="<?= $row->n_quantity ?>" class="form-control input-sm text-right" onkeyup="angkahungkul(this)" autocomplete="off" readonly/>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                                        <i class="fa fa-lg fa-minus-circle"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    /** scope global halaman */
    let INDEX = $('#tabledatax input[name*="[n_quantity]"]').length ?? 0;

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    $(document).ready(function() {
        $('.select2').select2();
        showCalendar3('.date', 0, 0, <?= date_closing($folder) ?>);

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $(`#submit`).click(function() {
            const fileUpload = $('#e_file_path').val();      // Deteksi file baru
            const currentFile = $('#current_file').val();    // Deteksi file dari database
            const isDeleted = $('#delete_file').val();

            if (!fileUpload && (!currentFile || isDeleted === '1')) {
                swal("Peringatan!", "File upload belum dipilih!", "warning");
                return false;
            }
            
            /** validasi quantity */
            let isValid = true;

            const rows = $('#tabledatax input[name*="n_quantity"]');
            rows.each(function() {
                const t = $(this);
                if (isNaN(t.val()) || parseFloat(t.val()) <= 0 || t.val() == '' || t.val() == null) {
                    isValid = false;
                }
            });

            if (!isValid) {
                alert('Quantity tidak valid');
                return false;
            }

            if ($('#id_marker') == null || $('input[id*="item_id_marker"]') == null) {
                alert('Harap mengisi ID Marker!');
                return false;
            }

            const items = $('#tabledatax input[name*="[n_quantity]"]');
            if (rows.length <= 0 && items.length <= 0) {
                return alert('Item kosong');
            }

            items.each(function() {
                const t = $(this);
                console.log(t.val())
                if (isNaN(t.val()) || t.val() == '' || typeof(t.val()) == undefined || t.val() == null) {
                    isValid = false;
                }
            })

            if (!isValid) {
                alert('Inputan tidak valid');
                return false;
            }

            let form_data = new FormData($("form")[0]);

            swal({
                title: "Simpan Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Simpan!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    data: form_data,
                    url: '<?= base_url($folder . '/cform/update/'); ?>',
                    dataType: "json",
                    processData: false, // Wajib false untuk FormData
                    contentType: false, // Wajib false untuk FormData
                    success: function(data) {
                        if (data.sukses == true) {
                            $('#id').val(data.id);
                            swal("Sukses!", "No Dokumen : " + data.kode +
                                ", Berhasil Disimpan :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Gagal Disimpan :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
                    }
                });
            });
        });

        number();

        $('#id_product_wip').select2({
            placeholder: 'Cari Kode / Nama Barang WIP',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_product_wip'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#i_bagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#id_material').select2({
            placeholder: 'Cari Kode / Nama Material',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#id_product_wip').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        $('#id_material').on('select2:open', function(e) {
            /* validasi input parameter */
            if ($("#id_product_wip").val() == '' || $("#id_product_wip").val() == null) {
                swal('Pilih Kode Barang WIP Terlebih Dahulu');
                return false;
            }
        });

        $('#id_marker').select2({
            placeholder: 'Cari Kode / Nama Material',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_marker'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#id_product_wip').val(),
                        id_material: $('#id_material').val(),
                        bagian: $('#bagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        $('#id_marker').on('select2:open', function(e) {
            /* validasi input parameter */
            if ($("#id_product_wip").val() == '' || $("#id_product_wip").val() == null ||
                $("#id_material").val() == '' || $("#id_material").val() == null ||
                $("#bagian").val() == '' || $("#bagian").val() == null
                ) {
                swal('Lengkapi Kode Barang, Material & Bagian Terlebih Dahulu');
                return false;
            }
        });

        $('#bagian').select2({
            placeholder: 'Cari Kode / Nama Panel',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_bagian_panel'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#id_product_wip').val(),
                        id_material: $('#id_material').val(),
                        d_document: $('#d_document').val(),
                        i_bagian: $('#i_bagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        $('#bagian')
        .on('select2:open', function(e) {
            /* validasi input parameter */
            if ($("#id_product_wip").val() == '' || $("#id_product_wip").val() == null) {
                swal('Pilih Kode Barang WIP Terlebih Dahulu');
                return false;
            }
            if ($("#id_material").val() == '' || $("#id_material").val() == null) {
                swal('Pilih Kode Material Terlebih Dahulu');
                return false;
            }
            if ($("#d_document").val() == '' || $("#d_document").val() == null) {
                swal('Pilih Tanggal Dokumen Terlebih Dahulu');
                return false;
            }
            if ($("#i_bagian").val() == '' || $("#i_bagian").val() == null) {
                swal('Pilih Bagian Terlebih Dahulu');
                return false;
            }
        })
        .on('select2:selecting', function(e) {
            /** reset stok */
            $('#n_stok').val(0);

            let data = e.params.args.data;
            let userdata = data?.userdata;
            if (userdata?.n_saldo_akhir != null && userdata?.n_saldo_akhir != undefined) {
                let nStok = parseFloat(userdata.n_saldo_akhir);
                if (isNaN(nStok) || nStok <=0) {
                    nStok = 0;
                }
                $('#n_stok').val(nStok);
            }

            $('#i_panel').val('');
            if (userdata?.i_panel != null && userdata?.i_panel != undefined) {
                $('#i_panel').val(userdata.i_panel);
            }
        });

        $('#n_quantity')
        .on('focus', function() {
            if ($(this).val() == 0) {
                $(this).val('');
            }
        })
        .on('blur', function() {
            if ($(this).val() == '' || $(this).val() == null) {
                $(this).val(0);
            }
        })
        .on('keyup', function() {
            let nStok = parseFloat($('#n_stok').val());
            let nQty = parseFloat($(this).val());
            if (isNaN(nQty) || nQty <= 0) {
                nQty = 0;
            }
            if (nQty > nStok) {
                swal('Jumlah Konversi Tidak Boleh Lebih Dari Stok');                
                $(this).val(0);
                $('#tabledatax input[name*="n_quantity"]').val(0);
                return false;
            }

            $('#tabledatax input[name*="n_quantity"]').val(nQty);

        });

        $("#addrow").on("click", function() {
            /** konversi hanya bisa 1 ke 1 */
            let itemExists = $('#tabledatax select.select2-id_product_wip').length;
            if (itemExists > 0) {
                swal('Konversi Hanya Bisa 1 ke 1');
                return false;
            }

            /** get default quantity asal */
            const nQuantityAsal = parseFloat($('#n_quantity').val()) || 0;

            /** check sudah pilih produk utama */
            let html = `
            <tr class="bg-warning">
                <td class="text-center">
                    <span class="counter">${INDEX +1}</span>
                </td>
                <td>
                    <select name="items[${INDEX}][id_product_wip]" required="" id="item_id_product_wip${INDEX}" class="form-control input-sm select2 select2-id_product_wip">
                    </select>
                </td>
                <td>
                    <select name="items[${INDEX}][id_material]" required="" id="item_id_material${INDEX}" class="form-control input-sm select2 select2-id_material ">
                    </select>
                </td>
                <td>
                    <select name="items[${INDEX}][bagian]" required="" id="item_bagian${INDEX}" class="form-control input-sm select2 select2-bagian">
                    </select>
                    <input type="hidden" name="items[${INDEX}][i_panel]" id="item_i_panel${INDEX}" />
                </td>
                <td>
                    <select name="items[${INDEX}][id_marker]" required="" id="item_id_marker${INDEX}" class="form-control input-sm select2 select2-marker"></select>
                </td>
                <td>
                    <input name="items[${INDEX}][n_quantity]" type="text" id="item_n_quantity${INDEX}" class="form-control input-sm" onkeyup="angkahungkul(this)" autocomplete="off" value="${nQuantityAsal}" readonly/>
                </td>
                <td class="text-center">
                    <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                        <i class="fa fa-lg fa-minus-circle"></i>
                    </button>
                </td>
            </tr>
            `;

            $('#tabledatax>tbody').append(html);
            initSelect2Product_wip($(`#item_id_product_wip${INDEX}`));
            initSelect2Material($(`#item_id_material${INDEX}`));
            initSelect2Bagian($(`#item_bagian${INDEX}`));
            initSelect2Marker($(`#item_id_marker${INDEX}`));
            // initKeyupQuantityItem($(`#item_n_quantity${INDEX}`));

            INDEX++;

            reCounter();
        });

        $("#tabledatax").on("click", ".iBtnDel", function(event) {
            const product = $(this).closest('tr').find('select').val();
            // UNIQUE_ITEMS.pop(product);
            $(this).closest("tr").next().remove();
            $(this).closest("tr").remove();
            reCounter();
        });
        
        $('#e_file_path').on('change', function() {
    
            const file = this.files[0];
            if (!file) {
                return;
            }
            
            if (file.type !== 'application/pdf') {
                alert('Tipe file tidak didukung!');
                $(this).val('');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Maksimal 2 MB');
                $(this).val('');
                return;
            }

            const fileURL = URL.createObjectURL(file);
            $('#e_file_path_preview')
                .attr('src', fileURL)
                .show();

            $('#btn-full-preview').remove();
            
            // --- TAMBAHKAN DUA BARIS INI ---
            $('#btn-clear-upload').show(); // Munculkan tombol bersihkan
            $('#delete_file').val('0');    // Batalkan status hapus jika user pilih file baru
        });

        $('#btn-clear-upload').on('click', function() {
            $('#e_file_path').val('');
            $('#e_file_path_preview').hide().attr('src', '');
            $('#delete_file').val('1'); // Opsional: Beritahu backend jika file lama dihapus
            $('#btn-full-preview').remove();
        });

    });

    function reCounter() {
        let counter = 1;
        const rows = $('#tabledatax span.counter');
        rows.each(function() {
            const t = $(this);
            t.text(counter);
            counter++
        });
    }


    function number() {
        $.ajax({
            type: "post",
            data: {
                'd_document': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(result) {
                $('#i_document').val(result);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function initSelect2Product_wip(element) {
        element.select2({
            placeholder: 'Cari Kode / Nama Barang WIP',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_product_wip'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#i_bagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
    }

    function initSelect2Material(element) {
        const elProduct = element.closest('tr').find('.select2-id_product_wip');
        element.select2({
            placeholder: 'Cari Kode / Nama Material',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: elProduct.val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
    }

    function initSelect2Bagian(element) {
        const elProduct = element.closest('tr').find('.select2-id_product_wip');
        const elMaterial = element.closest('tr').find('.select2-id_material');
        element.select2({
            placeholder: 'Cari Kode / Nama Panel',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_bagian_panel'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: elProduct.val(),
                        id_material: elMaterial.val(),
                        d_document: $('#d_document').val(),
                        i_bagian: $('#i_bagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        element.on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            const elPanel = element.closest('tr').find(`input[name*="[i_panel]"]`);

            if (userdata?.i_panel != null && userdata?.i_panel != undefined) {
                elPanel.val(userdata.i_panel);
            }
        });
    }

    function initSelect2Marker(element) {
        const elProduct = element.closest('tr').find('.select2-id_product_wip');
        const elMaterial = element.closest('tr').find('.select2-id_material');
        const elBagian = element.closest('tr').find('.select2-bagian');
        element.select2({
            placeholder: 'Cari Marker',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_marker'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: elProduct.val(),
                        id_material: elMaterial.val(),
                        i_bagian: $('#i_bagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        element.on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            const elPanel = element.closest('tr').find(`input[name*="[i_panel]"]`);

            if (userdata?.i_panel != null && userdata?.i_panel != undefined) {
                elPanel.val(userdata.i_panel);
            }
        });
    }

    function initKeyupQuantityItem(element) {
        const stok = parseFloat($('#n_stok').val()) || 0;

        element.on('keyup', function() {
            if (stok <= 0) {
                swal("Peringatan!", "Tidak ada Stok!!", "warning");
                element.val(0);
                return false;
            }
        })
        
    }

</script>