<style>
    .text-danger {
        color: #d9534f !important
    }
</style>
<div class="row" id="row-import">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title; ?> </a>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/tambah'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="white-box row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="col-md-6">Upload File </label>
                            <label class="col-md-6 text-right" for="input-file-now">Extention nya harus .xlsx</label>
                            <input type="file" id="input-file-now" name="userfile" class="dropify" /><br>
                            <button type="button" id="upload" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-upload mr-1"></i>&nbsp;&nbsp;Upload</button>
                            <a id="href" href="<?= base_url() . $folder . '/Cform/get_template_import'; ?>"><button type="button" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Format</button></a>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    </form>
                </div>
                <p class="text-left text-danger font-italic col-md-10" style="border: 1px solid #d9534f; margin-left: -0.5rem; margin-top: 1rem; padding-top: 1rem; padding-bottom: 1rem;">*Key unik untuk material adalah <b>Kode</b>.<br />
                    *Untuk menambah material baru isi pada sheet <b>tambah</b>.<br />
                    *Untuk memperbarui data material, gunakan sheet <b>update</b> dan pastikan kolom Act bernilai <b>Update</b>.<br />
                    *Info template (contoh format).<br />
                    <span style="padding-left: 1rem;">
                        - Kolom berikut <b>harus diisi</b>: Kode Material, Nama Material, Grup, Kategori, Sub Kategori, Satuan Pemakaian, Status Produksi.<br />
                    </span>
                    <span style="padding-left: 1rem;">
                        - Kolom Material Dijual, Perlengkapan Produksi, Bahan Barcode & Hasil Barcode disii: <b>Ya</b> atau <b>Tidak</b><br />
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row" id="row-validasi-add" style="display: none;">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; Validasi Tambah Data
                <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                    <i class="fa fa-list"></i> <?= $title; ?>
                </a>
            </div>
            <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/import'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'name="form-import"')); ?>
            <div class="panel-body">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table info-table table-bordered" cellspacing="1" width="100%">
                        <input type="hidden" name="query" value="add" required readonly>
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Kode Barang</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Group</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Sub Kategori</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-center">Panjang (CM)</th>
                                <th class="text-center">Lebar (CM)</th>
                                <th class="text-center">Tinggi (CM)</th>
                                <th class="text-center">Berat (Gram)</th>
                                <th class="text-center">Status Produksi</th>
                                <th class="text-center">Brand</th>
                                <th class="text-center">Series</th>
                                <th class="text-center">Supplier Utama</th>
                                <th class="text-center">Keterangan</th>
                                <th class="text-center">Material Dijual</th>
                                <th class="text-center">Perlengkapan Produksi</th>
                                <th class="text-center">Bahan Barcode</th>
                                <th class="text-center">Hasil Barcode</th>
                                <th class="text-center">Barcode BTB</th>
                                <th class="text-center">Act</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="panel-footer">
                <div class="text-left py-2 mb-4">
                    <span class="p-2" style="background: #d9534f; color: #ddd">*Error, harus diperbaiki</span>
                    <span class="p-2" style="background: #ffc107; color: #666">*Warning, akan terisi nilai default (kosong atau 0 atau False)</span>
                </div>
                <div id="result-label-add" class="mb-4"></div>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="row" id="row-validasi-update" style="display: none;">
    <div class="col-lg-12">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; Validasi Update Data
                <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-primary btn-sm pull-right">
                    <i class="fa fa-list"></i> <?= $title; ?>
                </a>
            </div>
            <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/import'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'name="form-import"')); ?>
            <div class="panel-body">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table primary-table table-bordered" cellspacing="1" width="100%">
                        <input type="hidden" name="query" value="update" required readonly>
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Kode Barang</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Group</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Sub Kategori</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-center">Panjang (CM)</th>
                                <th class="text-center">Lebar (CM)</th>
                                <th class="text-center">Tinggi (CM)</th>
                                <th class="text-center">Berat (Gram)</th>
                                <th class="text-center">Status Produksi</th>
                                <th class="text-center">Brand</th>
                                <th class="text-center">Series</th>
                                <th class="text-center">Supplier Utama</th>
                                <th class="text-center">Keterangan</th>
                                <th class="text-center">Material Dijual</th>
                                <th class="text-center">Perlengkapan Produksi</th>
                                <th class="text-center">Bahan Barcode</th>
                                <th class="text-center">Hasil Barcode</th>
                                <th class="text-center">Barcode BTB</th>
                                <th class="text-center">Act</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="panel-footer">
                <div class="text-left py-2 mb-4">
                    <span class="p-2" style="background: #d9534f; color: #ddd">*Error harus diperbaiki</span>
                    <span class="p-2" style="background: #ffc107; color: #666">*Error akan terisi nilai default (kosong atau 0)</span>
                </div>
                <div id="result-label-update" class="mb-4"></div>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');

        // var _table = $('table.tableFixHead');
        // _table.floatThead({
        //     responsiveContainer: function(_table) {
        //         return _table.closest('.table-responsive');
        //     }
        // });

        $("#upload").on("click", function() {
            /** validasi file upload */
            if ($('input[type=file]')[0].files[0] === undefined) {
                swal("Error", "Pilih file upload", "warning");
                return false;
            }

            var formData = new FormData();
            formData.append('userfile', $('input[type=file]')[0].files[0]);
            $.ajax({
                type: "POST",
                url: "<?= base_url($folder . '/cform/load_import'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                /* async:false, */
                beforeSend: function() {
                    $("#main").block({
                        message: '<img src="assets/images/loading.gif" alt="" /><h1>Please Waiting...</h1>',
                        css: {
                            border: "none",
                            background: "none",
                        },
                    });
                },
                complete: function() {
                    $("#main").unblock();
                },
                success: function(response) {
                    var json = JSON.parse(response);
                    var status = json.status;

                    console.log(json);

                    if (status == 'berhasil') {
                        if (json?.data?.tambah?.length >= 1) {
                            $('#row-import').hide();
                            $('#row-validasi-add').show();
                            applyDataToTableAdd(json.data.tambah);
                        }

                        if (json?.data?.update?.length >= 1) {
                            $('#row-import').hide();
                            $('#row-validasi-update').show();
                            applyDataToTableUpdate(json.data.update);
                        }
                    } else {
                        swal({
                            title: "Gagal!",
                            text: "File Gagal Diupdate :)",
                            type: "error",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                },
            });
        });

        $('.dropify').dropify();
    });

    function applyDataToTableAdd(params) {
        // console.log(params);
        let countValid = 0;
        let countInvalid = 0;
        params.map((obj, index) => {
            let isChecked = () => obj.errors.filter(x => x != '').length == 0 ? 'checked' : '';
            let styleRow = () => isChecked() == 'checked' ? '' : 'background: #eee';
            let styleColumn = (param) => obj.errors.includes(param) ? 'background: #d9534f; color: #ddd;' : '';
            let styleColumnWarning = (param) => obj.warnings.includes(param) ? 'background: #ffc107; color: #333;' : '';
            let styleNumeric = (param) => isValidNumeric(param) ? '' : 'background: #ffc107; color: #333;';
            let styleBoolean = (param) => isValidBoolean(param, ['ya', 'tidak']) ? '' : 'background: #ffc107; color: #333;';
            let isDisabled = '';
            if (isChecked() == 'checked') {
                countValid += 1;
            } else {
                countInvalid += 1;
                isDisabled = 'disabled';
            }

            let html = `<tr style="${styleRow()}">
                        <td>${index +1}</td>
                        <td style="${styleColumn('i_material')}">${obj.i_material}</td>
                        <td style="${styleColumn('e_material_name')}">${obj.e_material_name}</td>
                        <td style="${styleColumn('e_nama_group_barang')}">${obj.e_nama_group_barang}</td>
                        <td style="${styleColumn('e_nama_kelompok')}">${obj.e_nama_kelompok}</td>
                        <td style="${styleColumn('e_type_name')}">${obj.e_type_name}</td>
                        <td style="${styleColumn('e_satuan_name')}">${obj.e_satuan_name}</td>
                        <td style="${styleNumeric(obj.n_panjang)}">${obj.n_panjang}</td>
                        <td style="${styleNumeric(obj.n_lebar)}">${obj.n_lebar}</td>
                        <td style="${styleNumeric(obj.n_tinggi)}">${obj.n_tinggi}</td>
                        <td style="${styleNumeric(obj.n_berat)}">${obj.n_berat}</td>
                        <td style="${styleColumnWarning('e_status_produksi')}">${obj.e_status_produksi}</td>
                        <td style="${styleColumnWarning('e_brand_name')}">${obj.e_brand_name}</td>
                        <td style="${styleColumnWarning('e_style_name')}">${obj.e_style_name}</td>
                        <td style="${styleColumnWarning('e_supplier_name')}">${obj.e_supplier_name}</td>
                        <td style="${styleColumnWarning('e_remark')}">${obj.e_remark}</td>
                        <td style="${styleBoolean(obj.f_jual)}">${obj.f_jual}</td>
                        <td style="${styleBoolean(obj.f_usage_sparepart)}">${obj.f_usage_sparepart}</td>
                        <td style="${styleBoolean(obj.f_bahan_barcode)}">${obj.f_bahan_barcode}</td>
                        <td style="${styleBoolean(obj.f_hasil_barcode)}">${obj.f_hasil_barcode}</td>
                        <td style="${styleBoolean(obj.f_barcode_roll)}">${obj.f_barcode_roll}</td>
                        <td>
                            <input type="checkbox" id="cb${index}" name="items[${index}][cb]" ${isChecked()} onclick="return false;" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_material]" value="${obj.i_material}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][e_material_name]" value="${obj.e_material_name}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_kode_group_barang]" value="${obj.data.e_nama_group_barang}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_kode_kelompok]" value="${obj.data.e_nama_kelompok}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_type_code]" value="${obj.data.e_type_name}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_satuan_code]" value="${obj.data.e_satuan_name}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_panjang]" value="${obj.n_panjang}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_lebar]" value="${obj.n_lebar}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_tinggi]" value="${obj.n_tinggi}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_berat]" value="${obj.n_berat}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_status_produksi]" value="${obj.data?.e_status_produksi ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_brand]" value="${obj.data?.e_brand_name ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_stylye]" value="${obj.data?.e_style_name ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_supplier]" value="${obj.data?.e_supplier_name ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][e_remark]" value="${obj.e_remark}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_jual]" value="${obj.f_jual}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_usage_sparepart]" value="${obj.f_usage_sparepart}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_bahan_barcode]" value="${obj.f_bahan_barcode}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_hasil_barcode]" value="${obj.f_hasil_barcode}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_barcode_roll]" value="${obj.f_barcode_roll}" ${isDisabled}/>
                        </td>
                    </tr>`;

            $('#tabledatax tbody').append(html);
        });


        /** refresh result label */
        $('#result-label-add').html('');
        let html = `
        <p class="text-left text-danger font-italic">${countValid} data valid dari total ${countValid + countInvalid} data.</p>
        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/form_upload?import=1","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
        <button type="button" id="btn-submit-add" class="btn btn-success btn-rounded btn-sm mr-2" ${countValid >= 1 ? '' : 'disabled'} ><i class="fa fa-save mr-2"></i>Simpan ${countValid} Data</button> 
    `;
        $('#result-label-add').html(html);

        buildTable($('#tabledatax'));
    }


    function applyDataToTableUpdate(params) {
        let countValid = 0;
        let countInvalid = 0;
        params.map((obj, index) => {
            let isChecked = () => obj.errors.filter(x => x != '').length == 0 ? 'checked' : '';
            let styleRow = () => isChecked() == 'checked' ? '' : 'background: #eee';
            let styleColumn = (param) => obj.errors.includes(param) ? 'background: #d9534f; color: #ddd;' : '';
            // let styleDate = (param) => isValidDateYMD(param) ? '' : 'background: #ffc107; color: #666;';
            let styleNumeric = (param) => isValidNumeric(param) ? '' : 'background: #ffc107; color: #666;';
            let isDisabled = '';
            if (isChecked() == 'checked') {
                countValid += 1;
            } else {
                countInvalid += 1;
                isDisabled = 'disabled';
            }

            console.log(obj.f_barcode_roll);

            let html = `<tr style="${styleRow()}">
                        <td>${index +1}</td>
                        <td style="${styleColumn('i_material')}">${obj.i_material}</td>
                        <td style="${styleColumn('e_material_name')}">${obj.e_material_name}</td>
                        <td style="${styleColumn('e_nama_group_barang')}">${obj.e_nama_group_barang}</td>
                        <td style="${styleColumn('e_nama_kelompok')}">${obj.e_nama_kelompok}</td>
                        <td style="${styleColumn('e_type_name')}">${obj.e_type_name}</td>
                        <td style="${styleColumn('e_satuan_name')}">${obj.e_satuan_name}</td>
                        <td style="${styleNumeric('n_panjang')}">${obj.n_panjang}</td>
                        <td style="${styleNumeric('n_lebar')}">${obj.n_lebar}</td>
                        <td style="${styleNumeric('n_tinggi')}">${obj.n_tinggi}</td>
                        <td style="${styleNumeric('n_berat')}">${obj.n_berat}</td>
                        <td style="${styleColumn('e_status_produksi')}">${obj.e_status_produksi}</td>
                        <td style="${styleColumn('e_brand_name')}">${obj.e_brand_name}</td>
                        <td style="${styleColumn('e_style_name')}">${obj.e_style_name}</td>
                        <td style="${styleColumn('e_supplier_name')}">${obj.e_supplier_name}</td>
                        <td style="${styleColumn('e_remark')}">${obj.e_remark}</td>
                        <td style="${styleColumn('f_jual')}">${obj.f_jual}</td>
                        <td style="${styleColumn('f_usage_sparepart')}">${obj.f_usage_sparepart}</td>
                        <td style="${styleColumn('f_bahan_barcode')}">${obj.f_bahan_barcode}</td>
                        <td style="${styleColumn('f_hasil_barcode')}">${obj.f_hasil_barcode}</td>
                        <td style="${styleColumn('f_barcode_roll')}">${obj.f_barcode_roll}</td>
                        <td>
                            <input type="checkbox" id="cb${index}" name="items[${index}][cb]" ${isChecked()} onclick="return false;" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][id]" value="${obj.id}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_material]" value="${obj.i_material}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][e_material_name]" value="${obj.e_material_name}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_kode_group_barang]" value="${obj.data.e_nama_group_barang}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_kode_kelompok]" value="${obj.data.e_nama_kelompok}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_type_code]" value="${obj.data.e_type_name}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_satuan_code]" value="${obj.data.e_satuan_name}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_panjang]" value="${obj.n_panjang}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_lebar]" value="${obj.n_lebar}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_tinggi]" value="${obj.n_tinggi}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][n_berat]" value="${obj.n_berat}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_status_produksi]" value="${obj.data?.e_status_produksi ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_brand]" value="${obj.data?.e_brand_name ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_stylye]" value="${obj.data?.e_style_name ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][i_supplier]" value="${obj.data?.e_supplier_name ?? ''}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][e_remark]" value="${obj.e_remark}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_jual]" value="${obj.f_jual}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_usage_sparepart]" value="${obj.f_usage_sparepart}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_bahan_barcode]" value="${obj.f_bahan_barcode}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_hasil_barcode]" value="${obj.f_hasil_barcode}" ${isDisabled}/>
                            <input type="hidden" name="items[${index}][f_barcode_roll]" value="${obj.f_barcode_roll}" ${isDisabled}/>
                        </td>
                    </tr>`;
            $('#tabledatay tbody').append(html);
        });


        /** refresh result label */
        $('#result-label-update').html('');
        let html = `
        <p class="text-left text-danger font-italic">${countValid} data valid dari total ${countValid + countInvalid} data.</p>
        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/form_upload?import=1","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
        <button type="button" id="btn-submit-update" class="btn btn-success btn-rounded btn-sm mr-2" ${countValid >= 1 ? '' : 'disabled'} ><i class="fa fa-save mr-2"></i>Simpan ${countValid} Data</button> 
    `;
        $('#result-label-update').html(html);

        buildTable($('#tabledatay'));
    }

    $(document).on('click', '#btn-submit-add', function() {
        const form = $(this).closest('form');
        // Do validation or any pre-submit logic here
        if (form.length) {
            // Optionally serialize data
            const formData = form.serialize();

            // Submit the form using AJAX or trigger native submit
            $.post(form.attr('action'), formData, function(response) {
                const resp = JSON.parse(response);
                const countAdd = resp.data.count_add ?? '';
                // console.log(resp);
                if (resp.status == true) {
                    new swal({
                        title: "Success",
                        title: countAdd + " Data Berhasil Ditambahkan!",
                        type: "success",
                        showCancelButton: false,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Refresh",
                        closeOnConfirm: false
                    }, function(isConfirm) {
                        if (isConfirm) {
                            // show('<?= $folder; ?>/cform/','#main');
                            swal.close();
                            /** hide card */
                            $('#row-validasi-add').fadeOut('fast');
                            setTimeout(() => {
                                checkRedirect()
                            }, 500);
                        }
                    });
                } else {
                    swal({
                        title: "Gagal!",
                        text: "Data Gagal Ditambahkan :)",
                        type: "error",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            }).fail(function(xhr) {
                console.log('Form submission failed', xhr.responseText);
            });
        }
    })

    $(document).on('click', '#btn-submit-update', function() {
        const form = $(this).closest('form');
        // Do validation or any pre-submit logic here
        if (form.length) {
            // Optionally serialize data
            const formData = form.serialize();

            // Submit the form using AJAX or trigger native submit
            $.post(form.attr('action'), formData, function(response) {
                const resp = JSON.parse(response);
                const countUpdate = resp.data.count_update ?? '';
                // console.log(resp);
                if (resp.status == true) {
                    new swal({
                        title: "Success",
                        title: countUpdate + " Data Berhasil Diupdate!",
                        type: "success",
                        showCancelButton: false,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Refresh",
                        closeOnConfirm: false
                    }, function(isConfirm) {
                        if (isConfirm) {
                            // show('<?= $folder; ?>/cform/','#main');
                            swal.close();
                            /** hide card */
                            $('#row-validasi-update').fadeOut('fast');
                            setTimeout(() => {
                                checkRedirect()
                            }, 500);
                        }
                    });
                } else {
                    swal({
                        title: "Gagal!",
                        text: "Data Gagal Diupdate :)",
                        type: "error",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            }).fail(function(xhr) {
                console.log('Form submission failed', xhr.responseText);
            });
        }
    })

    function buildTable(elm) {
        elm.bootstrapTable('destroy').bootstrapTable({
            height: 400,
            search: true,
            showColumns: true,
            fixedColumns: true,
        })
    }

    function isValidDateYMD(dateStr) {
        const [year, month, day] = dateStr.split('-').map(Number);
        const date = new Date(year, month - 1, day);
        // console.log(dateStr);

        return (
            date.getFullYear() === year &&
            date.getMonth() === month - 1 &&
            date.getDate() === day
        );
    }

    function isValidNumeric(str) {
        let nStr = parseFloat(str.replaceAll(",", ""));
        if (isNaN(nStr)) {
            return false;
        }

        return nStr >= 0;
    }

    function isValidBoolean(str, arrayEnum) {
        let nStr = str.toLowerCase();
        console.log(nStr);
        if (arrayEnum.includes(nStr)) {
            return true;
        }

        return false
    }

    function checkRedirect() {
        if (
            ($('#row-validasi-add').is(':hidden')) && ($('#row-validasi-update').is(':hidden'))
        ) {
            return show('<?= $folder; ?>/cform/', '#main');
        }
    }
</script>