<style>
    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    /* Button 11 */
    #button-11 .knobs:before,
    #button-11 .knobs:after,
    #button-11 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-11 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-11 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-11 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-11 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-11 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-11 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-11 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'novalidate form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Tgl Terdaftar</label>
                        <label class="col-md-4">Kode Barang</label>
                        <label class="col-md-4">Nama Barang</label>
                        <div class="col-sm-4">
                            <input type="text" id="dproductregister" name="dproductregister" class="form-control input-sm" value="<?= $data->d_daftar; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $data->id; ?>">
                            <input type="hidden" name="iproductbaseold" id="iproductbaseold" class="form-control input-sm" value="<?= $data->i_product_base; ?>">
                            <input type="text" name="iproductbase" id="iproductbase" required class="form-control input-sm" value="<?= $data->i_product_base; ?>" maxlength="10" readonly>
                            <span id="cek" hidden="true">
                                <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                            </span>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="eproductbasename" required id="eproductbasename" class="form-control input-sm" placeholder="Nama Barang Jadi" value="<?= $data->e_product_basename; ?>">
                        </div>
                    </div>
                    <!-- <hr> -->
                    <div class="form-group row">
                        <label class="col-md-4">Tambahan Barang Jadi Pelengkap (Optional)</label>
                        <label class="col-md-4">Group Barang</label>
                        <label class="col-md-4">Divisi</label>
                        <div class="col-sm-4">
                            <select name="id_product_base" id="id_product_base" class="form-control input-sm select2">
                                <option value="<?= $data->id_product_base_tambahan; ?>"><?= $data->e_product_tambahan; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="igroupbrg" id="igroupbrg" required class="form-control input-sm select2">
                                <option value="<?= $data->i_kode_group_barang; ?>"><?= $data->e_nama_group_barang; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="idivisi" id="idivisi" required class="form-control input-sm select2" onchange="getkategori();">
                                <option value="<?= $data->id_divisi; ?>"><?= $data->e_nama_divisi; ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Kategori Barang</label>
                        <label class="col-md-4">Sub Kategori Barang</label>
                        <label class="col-md-4">Kategori Penjualan</label>
                        <div class="col-sm-4">
                            <select name="ikelompok" id="ikelompok" required class="form-control input-sm select2" onchange="get(this.value);">
                                <option value="<?= $data->i_kode_kelompok; ?>"><?= $data->e_nama_kelompok; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="ijenisbrg" id="ijenisbrg" required class="form-control input-sm select2">
                                <option value="<?= $data->i_type_code; ?>"><?= $data->e_type_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="ikelasbrg" id="ikelasbrg" required class="form-control input-sm input-sm select2" data-placeholder="Pilih Kelas Barang">
                                <option value=''></option>
                                <?php if ($class) {
                                    foreach ($class as $key) { ?>
                                        <option value="<?= $key->id; ?>" <?php if ($key->id == $data->id_class_product) { ?> selected <?php } ?>><?= $key->e_class_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                    </div>
                    <!-- <hr> -->
                    <div class="form-group row">
                        <label class="col-md-4">Satuan Barang</label>
                        <label class="col-md-4">Status Produksi</label>
                        <label class="col-md-4">Nama Motif/Warna</label>
                        <div class="col-sm-4">
                            <select name="isatuan" id="isatuan" required class="form-control input-sm select2">
                                <option value="<?= $data->i_satuan_code; ?>"><?= $data->e_satuan_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="istatusproduksi" id="istatusproduksi" required class="form-control input-sm select2">
                                <option value="<?= $data->i_status_produksi; ?>"><?= $data->e_status_produksi; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" name="iwarna_old" id="iwarna_old" value="<?= $data->i_color ?>" />
                            <!-- <select name="iwarna" id="iwarna" class="form-control input-sm select2">
                                <option value="<?= $data->i_color; ?>"><?= $data->e_color_name; ?></option>
                            </select> -->
                            <input type="hidden" name="iwarna" id="iwarna" class="form-control input-sm" value="<?= $data->i_color; ?>">
                            <input type="text" name="ewarna" id="ewarna" class="form-control input-sm" value="<?= $data->e_color_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Brand</label>
                        <label class="col-md-4">Series</label>
                        <label class="col-md-4">Sizes</label>
                        <div class="col-sm-4">
                            <select name="ibrand" id="ibrand" required class="form-control input-sm select2">
                                <option value="<?= $data->i_brand; ?>"><?= $data->e_brand_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="istyle" required id="istyle" class="form-control input-sm select2">
                                <option value="<?= $data->i_style; ?>"><?= $data->e_style_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" name="id_size_old" id="id_size_old" value="<?= $data->id_size ?>" />
                            <select name="id_size" required id="id_size" class="form-control input-sm select2" required>
                                <option value="<?= $data->id_size; ?>" selected><?= $data->e_size_name ?></option>
                            </select>
                        </div>
                    </div>
                    <!-- <hr> -->
                    <div class="form-group row">
                        <label class="col-md-2">Tgl SPH</label>
                        <label class="col-md-2">Tgl Launching SPH</label>
                        <label class="col-md-2">Tgl STP</label>
                        <label class="col-md-2">Surat Penawaran</label>
                        <label class="col-md-2">Beli</label>
                        <label class="col-md-2">Jual</label>
                        <div class="col-sm-2">
                            <input type="text" name="dtanggalpenawaran" class="form-control input-sm date" value="<?= $data->d_surat_penawaran; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="dlaunching" class="form-control input-sm date" value="<?= $data->d_launch; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="dstp" class="form-control input-sm date" value="<?= $data->d_stps; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="esuratpenawaran" class="form-control input-sm" value="<?= $data->e_surat_penawaran; ?>" placeholder="Nomor Surat Penawaran">
                        </div>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-10">
                                        <input type="checkbox" class="checkbox" name="f_beli" <?= ($data->f_beli == 't') ? 'checked' : '' ?>>
                                        <div class="knobs">
                                            <span>Tidak</span>
                                        </div>
                                        <div class="layer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-11">
                                        <input type="checkbox" class="checkbox" name="f_jual" <?= ($data->f_jual == 't') ? 'checked' : '' ?>>
                                        <div class="knobs">
                                            <span>Tidak</span>
                                        </div>
                                        <div class="layer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">HJP</label>
                        <label class="col-md-4">Harga Grosir</label>
                        <label class="col-md-4">Keterangan</label>
                        <div class="col-sm-4">
                            <input type="text" name="ehjp" id="ehjp" autocomplete="off" class="form-control input-sm" onkeyup="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_unitprice); ?>" placeholder="0">
                        </div>
                        <div class="col-sm-4">
                            <input type="input" name="fhargagrosir" autocomplete="off" class="form-control input-sm" onkeyup="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_grosir); ?>" placeholder="0">
                        </div>
                        <div class="col-sm-4">
                            <textarea type="text" name="edeskripsi" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-6">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="submitForm();"> <i class="fa fa-save fa-lg mr-2"></i>Update</button>
                        </div>
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
        /* ===============================
           CEK KODE BARANG
        =============================== */
        $("#iproductbase").keyup(function() {
            var kode = $(this).val();
            var iproductbaseold = $('#iproductbaseold').val();
            $.ajax({
                type: "post",
                data: {
                    kode: kode,
                    iproductbaseold: iproductbaseold
                },
                url: '<?= base_url($folder . '/cform/cekkode'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data == 1) {
                        $('#cek').attr('hidden', false);
                        $('#submit').attr('disabled', true);
                    } else {
                        $('#cek').attr('hidden', true);
                        $('#submit').attr('disabled', false);
                    }
                }
            });
        });

        /* ===============================
        SELECT2 AJAX
        =============================== */
        $('#idivisi').select2({
            placeholder: 'Pilih Divisi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getdivisi'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });

        $('#igroupbrg').select2({
            placeholder: 'Pilih Group Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getgroup'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });

        $('#id_product_base').select2({
            placeholder: 'Cari Kode / Nama Barang Jadi',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: params => ({
                    q: params.term
                }),
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });

        $('#ibrand').select2({
            placeholder: 'Pilih Brand',
            ajax: {
                url: '<?= base_url($folder . '/cform/getbrand'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        }).change(function() {
            $('#istyle').val(null).trigger('change');
        });

        $('#istyle').select2({
            placeholder: 'Pilih Series Barang',
            ajax: {
                url: '<?= base_url($folder . '/cform/getstyle/'); ?>',
                dataType: 'json',
                delay: 250,
                data: params => ({
                    q: params.term,
                    ibrand: $('#ibrand').val()
                }),
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });

        $('#id_size').select2({
            placeholder: 'Pilih Size',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_sizes/'); ?>',
                dataType: 'json',
                delay: 250,
                data: params => ({
                    q: params.term
                }),
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });

        $('#isatuan').select2({
            placeholder: 'Pilih Satuan',
            ajax: {
                url: '<?= base_url($folder . '/cform/getsatuanbarang'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });

        $('#istatusproduksi').select2({
            placeholder: 'Pilih Status Produksi',
            ajax: {
                url: '<?= base_url($folder . '/cform/getstatusproduksi'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: data => ({
                    results: data
                }),
                cache: true
            }
        });
    });

    /* ===============================
       CASCADE KATEGORI
    =============================== */
    function getkategori() {
        $("#ikelompok").prop("disabled", false);
        $.ajax({
            type: "POST",
            url: "<?= site_url($folder . '/Cform/getkelompok'); ?>",
            data: {
                igroupbrg: $("#igroupbrg").val(),
                idivisi: $("#idivisi").val()
            },
            dataType: 'json',
            success: function(data) {
                $("#ikelompok").html(data.kop);
            }
        });
    }

    function get(ikelompok) {
        $("#ijenisbrg").prop("disabled", false);
        $.ajax({
            type: "POST",
            url: "<?= site_url($folder . '/Cform/getjenis'); ?>",
            data: {
                ikelompok: ikelompok
            },
            dataType: 'json',
            success: function(data) {
                $("#ijenisbrg").html(data.kop);
            }
        });
    }

    /* ===============================
       VALIDATION ENGINE (FINAL)
    =============================== */
    function submitForm() {

        const rules = [{
                id: '#iproductbase',
                label: 'Kode Barang',
                type: 'input'
            },
            {
                id: '#eproductbasename',
                label: 'Nama Barang',
                type: 'input'
            },
            {
                id: '#igroupbrg',
                label: 'Group Barang',
                type: 'select2'
            },
            {
                id: '#idivisi',
                label: 'Divisi',
                type: 'select2'
            },
            {
                id: '#ikelompok',
                label: 'Kategori Barang',
                type: 'select2'
            },
            {
                id: '#ijenisbrg',
                label: 'Sub Kategori Barang',
                type: 'select2'
            },
            {
                id: '#iproductbase',
                label: 'Kode Barang',
                type: 'input'
            },
            {
                id: '#isatuan',
                label: 'Satuan Barang',
                type: 'select2'
            },
            {
                id: '#istatusproduksi',
                label: 'Status Produksi',
                type: 'select2'
            },
            {
                id: '#ibrand',
                label: 'Brand',
                type: 'select2'
            },
            {
                id: '#istyle',
                label: 'Style',
                type: 'select2'
            },
            {
                id: '#id_size',
                label: 'Size',
                type: 'select2-multi'
            }
        ];

        for (let i = 0; i < rules.length; i++) {
            if (!validateField(rules[i])) return false;
        }

        $('form').submit();
    }

    function validateField(rule) {
        const el = $(rule.id);
        const val = el.val();

        if (rule.type === 'input' && (!val || val.trim() === '')) {
            showError(rule.label, el);
            return false;
        }

        if (rule.type === 'select2' && (!val || val === '')) {
            showError(rule.label, el);
            el.select2('open');
            return false;
        }

        if (rule.type === 'select2-multi' && (!val || val.length === 0)) {
            showError(rule.label, el);
            el.select2('open');
            return false;
        }

        clearError(el);
        return true;
    }

    function showError(label, el) {
        swal(label + ' belum diisi');
        if (el.hasClass('select2-hidden-accessible')) {
            el.next('.select2-container')
                .find('.select2-selection')
                .css('border', '1px solid red');
        } else {
            el.css('border', '1px solid red').focus();
        }
    }

    function clearError(el) {
        if (el.hasClass('select2-hidden-accessible')) {
            el.next('.select2-container')
                .find('.select2-selection')
                .css('border', '');
        } else {
            el.css('border', '');
        }
    }

    $('.select2').on('change', function() {
        clearError($(this));
    });
    $('input, textarea').on('keyup change', function() {
        clearError($(this));
    });
</script>