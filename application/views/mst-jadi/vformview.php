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
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Tgl Terdaftar</label>
                        <label class="col-md-4">Kode Barang</label>
                        <label class="col-md-4">Nama Barang</label>
                        <div class="col-sm-4">
                            <input type="text" id="dproductregister" name="dproductregister" class="form-control input-sm" value="<?= format_bulan($data->d_daftar); ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="iproductbase" name="iproductbase" class="form-control input-sm" value="<?= $data->i_product_base ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="eproductbasename" id="eproductbasename" class="form-control input-sm" placeholder="Nama Barang Jadi" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Tambahan Barang Jadi Pelengkap (Optional)</label>
                        <label class="col-md-4">Group Barang</label>
                        <label class="col-md-4">Divisi</label>
                        <div class="col-sm-4">
                            <input type="text" id="id_product_base" name="id_product_base" class="form-control input-sm" value="<?= $data->e_product_tambahan; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="i_kode_group_barang" name="i_kode_group_barang" class="form-control input-sm" value="<?= $data->e_nama_group_barang; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="e_nama_divisi" name="e_nama_divisi" class="form-control input-sm" value="<?= $data->e_nama_divisi; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Kategori Barang</label>
                        <label class="col-md-4">Sub Kategori Barang</label>
                        <label class="col-md-4">Kategori Penjualan</label>
                        <div class="col-sm-4">
                            <input type="text" id="e_nama_kelompok" name="e_nama_kelompok" class="form-control input-sm" value="<?= $data->e_nama_kelompok; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="e_type_name" name="e_type_name" class="form-control input-sm" value="<?= $data->e_type_name; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <?php if ($class) {
                                foreach ($class as $key) {
                                    if ($key->id == $data->id_class_product) { ?>
                                        <input type="text" id="e_class_name" name="e_class_name" class="form-control input-sm" value="<?= $key->e_class_name; ?>" readonly>
                            <?php }
                                }
                            } ?>
                        </div>
                    </div>
                    <!-- <hr> -->
                    <div class="form-group row">
                        <label class="col-md-4">Satuan Barang</label>
                        <label class="col-md-4">Status Produksi</label>
                        <label class="col-md-2">Kode Motif/Warna</label>
                        <label class="col-md-2">Nama Motif/Warna</label>
                        <div class="col-sm-4">
                            <input type="text" id="e_satuan_name" name="e_satuan_name" class="form-control input-sm" value="<?= $data->e_satuan_name; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="e_status_produksi" name="e_status_produksi" class="form-control input-sm" value="<?= $data->e_status_produksi; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="i_color" name="i_color" class="form-control input-sm" value="<?= $data->i_color; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="e_color_name" name="e_color_name" class="form-control input-sm" value="<?= $data->e_color_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Style</label>
                        <label class="col-md-4">Brand</label>
                        <label class="col-md-2">Kode Size</label>
                        <label class="col-md-2">Size</label>
                        <div class="col-sm-4">
                            <input type="text" id="e_style_name" name="e_style_name" class="form-control input-sm" value="<?= $data->e_style_name; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="e_brand_name" name="e_brand_name" class="form-control input-sm" value="<?= $data->e_brand_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="i_size" name="i_size" class="form-control input-sm" value="<?= $data->i_size; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="hidden" name="id_size_old" id="id_size_old" value="<?= $data->id_size ?>" />
                            <select name="id_size" id="id_size" class="form-control input-sm select2" readonly disabled>
                                <option value="<?= $data->id_size; ?>" selected><?= $data->e_size_name ?></option>
                            </select>
                        </div>
                    </div>
                    <!-- <hr> -->

                    <div class="form-group ml-1">
                        <div class="row">
                            <div class="col-md-4">
                                <label>Kode Gabungan</label>
                                <input type="text" id="i_gabungan" name="i_gabungan" class="form-control input-sm" value="<?= $data->kode_gabungan; ?>" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Tgl SPH</label>
                                <input type="text" name="dtanggalpenawaran" class="form-control input-sm" value="<?php if ($data->d_surat_penawaran != '') {
                                                                                                                        echo format_bulan($data->d_surat_penawaran);
                                                                                                                    }; ?>" readonly>
                            </div>

                            <div class="col-md-4">
                                <label>Tgl Launching SPH</label>
                                <input type="text" name="dlaunching" class="form-control input-sm" value="<?= $data->d_launch; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">

                        <label class="col-md-4">Tgl STP</label>
                        <label class="col-md-4">Surat Penawaran</label>
                        <label class="col-md-2">Beli</label>
                        <label class="col-md-2">Jual</label>

                        <div class="col-sm-4">
                            <input type="text" name="dstp" class="form-control input-sm" value="<?php if ($data->d_stps != '') {
                                                                                                    echo format_bulan($data->d_stps);
                                                                                                }; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="esuratpenawaran" class="form-control input-sm" value="<?= $data->e_surat_penawaran; ?>" placeholder="Nomor Surat Penawaran" readonly>
                        </div>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-10">
                                        <input type="checkbox" class="checkbox" disabled name="f_beli" <?= ($data->f_beli == 't') ? 'checked' : '' ?>>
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
                                        <input type="checkbox" class="checkbox" disabled name="f_jual" <?= ($data->f_jual == 't') ? 'checked' : '' ?>>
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
                            <input type="text" name="ehjp" id="ehjp" autocomplete="off" class="form-control input-sm" onkeyup="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_unitprice); ?>" placeholder="0" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="input" name="fhargagrosir" autocomplete="off" class="form-control input-sm" onkeyup="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_grosir); ?>" placeholder="0" readonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea type="text" name="edeskripsi" class="form-control input-sm" value="" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-12">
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
    });
</script>