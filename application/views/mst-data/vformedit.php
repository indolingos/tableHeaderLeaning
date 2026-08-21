<style>
    /* hide the real radio */
    input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border: 2px solid #555;
        border-radius: 4px;
        /* makes it look like a checkbox */
        cursor: pointer;
        display: inline-block;
        position: relative;
    }

    /* checkmark style */
    input[type="radio"]:checked {
        background-color: #2196F3;
        border-color: #2196F3;
    }

    /* inner check mark */
    input[type="radio"]:checked::after {
        content: "";
        position: absolute;
        top: 2px;
        left: 5px;
        width: 5px;
        height: 8px;
        border: solid #fff;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    input[type="file"]:focus,
    input[type="radio"]:focus,
    input[type="checkbox"]:focus {
        /* outline: 5px auto -webkit-focus-ring-color; */
        outline: unset !important;
        outline-offset: -2px;
    }

    .form-check-label {
        padding-left: 2rem !important;
    }
    .form-check {
        margin-right: 2rem !important;
    }
</style>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<?php $nondisplay = 'style="display:none;"'; ?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Daftar</label>
                        <label class="col-md-3">Kode Barang</label>
                        <label class="col-md-6">Nama Barang</label>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" type="text" name="dregister" id="dregister"
                                value="<?= $data->d_register; ?>" placeholder="Tanggal Daftar" readonly>
                            <input class="form-control" type="hidden" name="id" id="id" value="<?= $data->id; ?>"
                                readonly>
                            <?php /** jika termasuk material dijual, maka punya id product base */ ?>
                            <input type="hidden" id="id_product_base" name="id_product_base" value="<?= $data->id_product_base ?>" />
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="ikodebrg" id="ikodebrg" class="form-control input-sm"
                                onkeyup="gede(this);" value="<?= $data->i_material; ?>" placeholder="Kode Barang"
                                readonly>
                            <input class="form-control" type="hidden" name="ikodeold" id="ikodeold"
                                value="<?= $data->i_material; ?>" readonly>
                            <span id="cek" hidden="true">
                                <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                            </span>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="enamabrg" class="form-control input-sm" onkeyup="gede(this)"
                                value="<?= $data->e_material_name; ?>" placeholder="Nama Barang">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Group Barang</label>
                        <label class="col-md-3">Kategori Barang</label>
                        <label class="col-md-6">Sub Kategori Barang</label>
                        <!-- <label class="col-md-3">Divisi</label> -->
                        <div class="col-sm-3">
                            <select name="igroupbrg" id="igroupbrg" class="form-control select2" readonly>
                                <option value="<?= $data->i_kode_group_barang; ?>"><?= $data->e_nama_group_barang; ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ikategori" id="ikategori" class="form-control select2">
                                <option value="<?= $data->i_kode_kelompok; ?>"><?= $data->e_nama_kelompok; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ijenisbrg" id="ijenisbrg" class="form-control select2">
                                <option value="<?= $data->i_type_code; ?>"><?= $data->e_type_name; ?></option>
                            </select>
                        </div>
                        <!-- <div class="col-sm-3">
                            <select name="idivisi" id="idivisi" class="form-control select2">
                                <option value="<?= $data->i_divisi; ?>"><?= $data->e_nama_divisi; ?></option>
                            </select>
                        </div> -->
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Satuan Pemakaian <span style="color: #00c292;">(Produksi)</span>
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom"
                                title="Digunakan mulai dari proses Forecast Distributor/Produksi, Budgeting, OP, BTB, Gd. Bahan baku sampai dengan Gd. Jadi">
                            </i>
                        </label>
                        <label class="col-md-1">Panjang</label>
                        <label class="col-md-1">Lebar</label>
                        <label class="col-md-2">Tinggi</label>
                        <label class="col-md-2">Berat</label>
                        <label class="col-md-3">Satuan Pemakain <span style="color:#2196F3">(Tekstil)</span>
                            <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom"
                                title="Digunakan pada proses Grey, Warping, Knitting, Gd. Benang">
                            </i>
                        </label>
                        <div class="col-sm-3">
                            <select name="isatuan" id="isatuan" class="form-control select2">
                                <option value="<?= $data->i_satuan_code ?>"><?= $data->e_satuan_barang; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="npanjang" class="form-control input-sm" maxlength="20"
                                value="<?php if ($data->n_panjang == null) {
                                            echo 0;
                                        } else {
                                            echo $data->n_panjang;
                                        }; ?>"
                                placeholder="0">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="nlebar" class="form-control input-sm" maxlength="20"
                                value="<?php if ($data->n_lebar == null) {
                                            echo 0;
                                        } else {
                                            echo $data->n_lebar;
                                        }; ?>"
                                placeholder="0">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="ntinggi" class="form-control input-sm" maxlength="20"
                                value="<?php if ($data->n_tinggi == null) {
                                            echo 0;
                                        } else {
                                            echo $data->n_tinggi;
                                        }; ?>"
                                placeholder="0">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="isatuanukuran" id="isatuanukuran" class="form-control input-sm"
                                value="CM" readonly>
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="nberat" class="form-control input-sm" maxlength="30"
                                value="<?php if ($data->n_berat == null) {
                                            echo 0;
                                        } else {
                                            echo $data->n_berat;
                                        }; ?>"
                                placeholder="0">
                        </div>
                        <div class="col-sm-1">
                            <input type="hidden" class="form-control input-sm" value="GR" name="isatuanberat"
                                id="isatuanberat" readonly>
                            <input type="text" class="form-control input-sm" value="Gram">
                        </div>
                        <div class="col-sm-3">
                            <select name="isatuan_tekstil" id="isatuan_tekstil" class="form-control select2">
                                <option value="<?= $data->i_satuan_code_tekstil ?>" selected><?= $data->e_satuan_name_tekstil ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Status Produksi</label>
                        <label class="col-md-3">Style Barang</label>
                        <label class="col-md-3">Brand Barang</label>
                        <label class="col-md-3">Supplier Utama</label>
                        <div class="col-sm-3">
                            <select name="istatusproduksi" id="istatusproduksi" class="form-control select2">
                                <option value="<?= $data->i_status_produksi; ?>"><?= $data->e_status_produksi; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="istyle" id="istyle" class="form-control select2">
                                <option value="<?= $data->i_style; ?>"><?= $data->e_style_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ibrand" id="ibrand" class="form-control select2">
                                <option value="<?= $data->i_brand; ?>"><?= $data->e_brand_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="isupplier" id="isupplier" class="form-control select2">
                                <option value="<?= $data->i_supplier; ?>"><?= $data->e_supplier_name; ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-12">
                            
                            <div class="d-flex align-content-start flex-wrap">
                            
                                <?php if ($barcode_btb == 't') { ?>
                                    <div class="form-check">
                                        <label>Roll Barcode BTB</label>
                                        <?php $checked = ($data->f_barcode_roll == 't') ? 'checked' : ''; ?>
                                        <input type="checkbox" class="form-check-input" name="f_barcode_roll" id="f_barcode_roll" <?= $checked ?>>
                                    </div>
                                <?php } ?>
        
                                <div class="form-check">
                                    <?php $checked = ($data->f_jual == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" class="form-check-input" name="f_jual" id="f_jual" <?= $checked ?>>
                                    <label for="f_jual" class="form-check-label">Material dijual</label>
                                </div>
                                <div class="form-check">
                                    <?php $checked = ($data->f_bahan_mentah == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" class="form-check-input" name="f_bahan_mentah" id="f_bahan_mentah" <?= $checked ?>>
                                    <label for="f_bahan_mentah" class="form-check-label">Bahan mentah (tekstil)</label>
                                </div>
        
                                <?php if (in_array($i_department, ['1', '33'])) { ?>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="f_usage_sparepart" id="f_usage_sparepart" value="1" <?= $data->f_usage_sparepart == 't' ? 'checked' : '' ?>>
                                        <label for="f_usage_sparepart" class="form-check-label">Sparepart/Perlengkapan produksi</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="f_bahan_hasil_barcode" id="f_bahan_barcode" value="bahan" <?= $data->f_bahan_barcode == 't' ? 'checked' : '' ?>>
                                        <label for="f_bahan_barcode" class="form-check-label">Bahan Barcode</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="f_bahan_hasil_barcode" id="f_hasil_barcode" value="hasil" <?= $data->f_hasil_barcode == 't' ? 'checked' : '' ?>>
                                        <label for="f_hasil_barcode" class="form-check-label">Hasil Barcode</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="f_bikin_sendiri" id="f_bikin_sendiri" <?= $data->f_bikin_sendiri == 't' ? 'checked' : '' ?>>
                                        <label for="f_bikin_sendiri" class="form-check-label">Bikin Sendiri</label>
                                    </div>
        
                                <?php } ?>
    
                            </div>

                        </div>
                    </div>
                    <div class="form-group row d-none">                        
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea name="edeskripsi" class="form-control" placeholder="Keterangan"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <!-- Jika sub kategori grey tampilkan cover raw material -->
                    <?php $dnone = 'd-none';
                        if (in_array($data->i_kode_kelompok, $i_kelompok_kain)) {
                            $dnone = '';
                        }
                    ?>
                    <div class="form-group row">
                        <div class="col-sm-6 <?= $dnone ?>" id="id_material_raw_wrapper">
                            <label for="id_material_raw">Grey Material Raw Cover</label>
                            <select name="id_material_raw[]" id="id_material_raw" class="form-control input-sm select2">
                                <?php if (@$data_grey_cover->result() != '') { ?>
                                    <?php foreach ($data_grey_cover->result() as $row) { ?>
                                        <option value="<?= $row->id ?>" selected><?= $row->i_material ?> - <?= $row->e_material_name ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>

                        <?php if (@$is_allowed_departement == 'f') { ?>
                            <!-- Nothing -->
                        <?php } else { ?>
                            <div class="col-sm-3">
                                <!-- <label for="v_standard_price">Harga Standar</label> -->
                                <!-- <input type="text" name="v_standard_price" id="v_standard_price" class="form-control input-sm" onkeyup="onlyangka(this); reformat(this)" value="<?= number_format($data->v_standard_price) ?>" placeholder="Harga Standar"> -->
                            </div>
                        <?php } ?>
                    </div>

                    <hr/>
                    <h5 class="font-italic">Budgeting Tekstil
                        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="top"
                            title="input ini digunakan saat akan membuat budgeting tekstil/IP Produksi">
                        </i>
                    </h5>
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="n_toleransi_bs">Toleransi BS (%)</label>
                            <input type="text" name="n_toleransi_bs" id="n_toleransi_bs" class="form-control input-sm text-right" onkeyup="angkahungkul(this)" value="<?= number_format($data->n_toleransi_bs, 2) ?>" placeholder="0" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}">
                        </div>
                        <div class="col-md-3">
                            <label for="id_supplier_makloon_default">Supplier Makloon</label>
                            <select name="id_supplier_makloon_default" id="id_supplier_makloon_default" class="form-control input-sm select2">
                                <?php if (@$data->id_supplier_makloon_default != null) { ?>
                                    <option value="<?= $data->id_supplier_makloon_default ?> " selected><?=  $data->i_supplier_makloon_default . " - " . $data->e_supplier_name_makloon_default ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="id_type_makloon_default">Jenis Makloon</label>
                            <select name="id_type_makloon_default" id="id_type_makloon_default" class="form-control input-sm select2">
                                <?php if (@$data->id_type_makloon_default != null) { ?>
                                    <option value="<?= $data->id_type_makloon_default ?> " selected><?= $data->e_type_makloon_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-20">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-2"
                                onclick="return validasi();"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick='show("<?= $folder; ?>/cform","#main")'><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <span style="color: #8B0000"><b>NOTE :</b></span><br>
                        <span style="color: #8B0000">* Standar Kode Barang terdiri dari 7 (tujuh) kombinasi huruf dan
                            angka</span><br>
                        <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama Barang</span><br>
                        <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan
                            nomor urutan terakhir pada Barang sebelumnya</span><br><br>
                        <span style="color: #8B0000"><b>* Contoh : PLA0001, PLA0002, APB0001, dst</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detailbis" hidden>
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Ukuran Bis-Bisan Material</h3>
        <br>
        <button type="button" id="addrowbis" class="btn btn-info btn-sm"><i
                class="fa fa-plus"></i>&nbsp;&nbsp;Item</button><br><br>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledataxbis" class="table color-table success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th valign="center" class="text-center" style="width:5%;">No</th>
                        <th class="text-center" style="width:8%;">Ukuran Bisbisan</th>
                        <th class="text-center" style="width:8%;">Lebar kain</th>
                        <th class="text-center" style="width:12%;">Jenis Potong</th>
                        <th class="text-center" style="width:10%;">% Hilang <br>Lebar Kain</th>
                        <th class="text-center" style="width:15%;">Lebar Kain Jadi</th>
                        <th class="text-center" style="width:10%;">Jml Roll</th>
                        <th class="text-center" style="width:12%;">% Tambah <br>Panjang Kain</th>
                        <th class="text-center" style="width:10%;">Panjang Bisbisan</th>
                        <th class="text-center" style="width:15%;">Panjang Bisbisan per 1m</th>
                        <th class="text-center" style="width:5%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    if ($bisbisan->num_rows() > 0) {
                        foreach ($bisbisan->result() as $key) {
                            $i++; ?>
                            <tr>
                                <td style="text-align: center;">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    <input readonly type="hidden" id="id_bisbisan'<?= $i; ?>'"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="id_bisbisan'<?= $i; ?>'" value="<?= $key->id; ?>">
                                </td>

                                <td><input type="text" id="n_bisbisan<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="n_bisbisan<?= $i; ?>" onblur='if(this.value==""){this.value="0";}'
                                        onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->n_bisbisan; ?>"
                                        onkeyup="angkahungkul(this);hitungbis('<?= $i; ?>');"></td>

                                <td><input type="text" id="v_lebar_kain_awal<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="v_lebar_kain_awal<?= $i; ?>" onblur='if(this.value==""){this.value="0";}'
                                        onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->v_lebar_kain_awal; ?>"
                                        onkeyup="angkahungkul(this);hitungbis('<?= $i; ?>');"></td>

                                <td>
                                    <select required data-nourut="<?= $i; ?>" id="id_jenis_potong<?= $i; ?>"
                                        class="form-control input-sm" name="id_jenis_potong<?= $i; ?>">
                                        <option value="<?= $key->id_jenis_potong; ?>" selected><?= $key->e_jenis_potong; ?>
                                        </option>
                                    </select>
                                </td>

                                <td><input readonly type="text" id="n_hilang_lebar<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="n_hilang_lebar<?= $i; ?>" value="<?= $key->n_hilang_lebar; ?>"></td>

                                <td><input readonly type="text" id="v_lebar_kain_akhir<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="v_lebar_kain_akhir<?= $i; ?>" value="<?= $key->v_lebar_kain_akhir; ?>"></td>

                                <td><input readonly type="text" id="v_jumlah_roll<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="v_jumlah_roll<?= $i; ?>" value="<?= $key->v_jumlah_roll; ?>"></td>

                                <td><input readonly type="text" id="n_tambah_panjang<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="n_tambah_panjang<?= $i; ?>" value="<?= $key->n_tambah_panjang; ?>"></td>

                                <td><input readonly type="text" id="n_panjang_bis<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="n_panjang_bis<?= $i; ?>" value="<?= $key->n_panjang_bis; ?>"></td>

                                <td><input readonly type="text" id="v_panjang_bis<?= $i; ?>"
                                        class="form-control text-center input-sm inputitem" autocomplete="off"
                                        name="v_panjang_bis<?= $i; ?>" value="<?= $key->v_panjang_bis; ?>"></td>

                                <td class="text-center"><button type="button" title="Delete"
                                        class="ibtnDelbis btn btn-circle btn-danger"><i class="ti-close"></i></button></td>

                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
            <input type="hidden" name="jmlbis" id="jmlbis" value="<?= $i; ?>">
        </div>
    </div>
</div>


<div class="white-box" id="detail">
    <div class="row">
        <div class="col-md-12" style="border-right: 1px solid #ccc">
            <div class="col-sm-5">
                <h3 class="box-title m-b-0">Konversi Material</h3>
                <br>
                <button type="button" id="addrow" class="btn btn-info btn-sm"><i
                        class="fa fa-plus"></i>&nbsp;&nbsp;Item</button><br><br>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8"
                        cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:5%;">No</th>
                                <th class="text-center" style="width:16%;">Satuan<br />Pemakaian</th>
                                <th class="text-center" style="width:8%;">Operator</th>
                                <th class="text-center" style="width:8%;">Faktor</th>
                                <th class="text-center" style="width:16%;">Satuan<br />Konversi</th>
                                <th class="text-center" style="width:8%;">Dipakai<br />Pembelian</th>
                                <th class="text-center" style="width:8%;">Dipakai<br />Penjualan</th>
                                <th class="text-center" style="width:8%;">Penggunaan<br />Sparepart
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom"
                                        title="Digunakan untuk balancing stok warping karena selisih antara stok dan setelah proses warping dikarenakan pemakaian oli pada benang. Contoh menu: Penggunaan Material/Sparepart">
                                    </i>
                                </th>
                                <th class="text-center" style="width:24%;">Keterangan<br />Contoh</th>
                                <th class="text-center" style="width:5%;">Act</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $i = 0;
                            if ($detail->num_rows() > 0) {
                                foreach ($detail->result() as $key) {
                                    $i++; ?>
                                    <tr>
                                        <td style="text-align: center;">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td>
                                            <input type="hidden" id="isatuanmaterial<?= $i; ?>" name="isatuanmaterial<?= $i; ?>"
                                                class="form-control" value="<?= $data->i_satuan_code; ?>">
                                            <span class="xspan"><?= $data->e_satuan_barang; ?></span>
                                        </td>
                                        <td>
                                            <select id="eperator<?= $i; ?>" required class="form-control input-sm"
                                                name="eperator<?= $i; ?>">
                                                <option value=""></option>
                                                <option value="*" <?php if ($key->e_operator == '*') {
                                                                        echo "selected";
                                                                    } ?>>Kali (*)</option>
                                                <option value="/" <?php if ($key->e_operator == '/') {
                                                                        echo "selected";
                                                                    } ?>>Bagi (/)</option>
                                                <!--    <option value="+" <?php if ($key->e_operator == '+') {
                                                                                echo "selected";
                                                                            } ?>>Tambah (+)
                                        </option>
                                        <option value="-" <?php if ($key->e_operator == '-') {
                                                                echo "selected";
                                                            } ?>>Kurang (-)
                                        </option> -->
                                            </select>
                                        </td>
                                        <td>
                                            <input value="<?= $key->n_faktor; ?>" type="text" id="faktor<?= $i; ?>"
                                                class="form-control text-right input-sm inputitem" autocomplete="off"
                                                name="faktor<?= $i; ?>" onblur="if(this.value==''){this.value='0';}"
                                                onfocus="if(this.value=='0'){this.value='';}" value="0" onkeyup="angkahungkul(this);">
                                        </td>
                                        <td>
                                            <select data-nourut="<?= $i; ?>" id="isatuankonversi<?= $i; ?>" class="form-control input-sm"
                                                name="isatuankonversi<?= $i; ?>" required>
                                                <option value="<?= $key->i_satuan_code_konversi; ?>"><?= $key->e_satuan_name; ?></option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input type="hidden" id="default<?= $i; ?>" name="default<?= $i; ?>"
                                                value="<?php if ($key->f_default == 't') {
                                                            echo "t";
                                                        } else {
                                                            echo "f";
                                                        } ?>">
                                            <input type="radio" class="cekdefault" name="cekdefault" id="cekdefault<?= $i; ?>"
                                                onclick="cek();" <?php if ($key->f_default == 't') {
                                                                        echo "checked";
                                                                    } ?>>
                                        </td>
                                        <td class="text-center">
                                            <input type="hidden" id="default_penjualan<?= $i; ?>" name="default_penjualan<?= $i; ?>"
                                                value="<?php if ($key->f_default_penjualan == 't') {
                                                            echo "t";
                                                        } else {
                                                            echo "f";
                                                        } ?>">
                                            <input type="radio" class="cekdefault_penjualan" name="cekdefault_penjualan" id="cekdefault_penjualan<?= $i; ?>"
                                                onclick="cek_penjualan();" <?php if ($key->f_default_penjualan == 't') {
                                                                                echo "checked";
                                                                            } ?>>
                                        </td>
                                        <td class="text-center">
                                                                                    <input type="hidden" id="penggunaan_sparepart<?= $i; ?>" name="penggunaan_sparepart<?= $i; ?>"
                                                value="<?php if ($key->f_penggunaan_sparepart == 't') {
                                                            echo "t";
                                                        } else {
                                                            echo "f";
                                                        } ?>">
                                            <input type="radio" class="cekpenggunaan_sparepart" name="cekpenggunaan_sparepart" id="cekpenggunaan_sparepart<?= $i; ?>"
                                                onclick="cek_penggunaan_sparepart();" <?php if ($key->f_penggunaan_sparepart == 't') {
                                                                                echo "checked";
                                                                            } ?>>
                                        </td>
                                        <td class="text-center">
                                            <textarea name="remark_info<?= $i ?>" class="form-control" readonly></textarea>
                                        </td>
                                        <td class="text-center"><button type="button" title="Delete"
                                                class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </div>
            </div>
        </div>
        <div class="col-md-12" style="border-right: 1px solid #ccc">
            <!-- konversi satuan -->
            <div class="col-sm-5">
                <h3 class="box-title m-b-0">Konversi Material (Tekstil)</h3>
                <br>
                <button type="button" id="addrow_tekstil" class="btn btn-primary btn-sm d-none"><i
                        class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax_tekstil" class="table color-table info-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:5%;">No</th>
                                <th class="text-center" style="width:8%;">Satuan<br />Pemakaian</th>
                                <th class="text-center" style="width:8%;">Operator</th>
                                <th class="text-center" style="width:8%;">Faktor</th>
                                <th class="text-center" style="width:8%;">Satuan<br />Konversi</th>
                                <th class="text-center" style="width:8%;">Dipakai<br />Grey</th>
                                <th class="text-center" style="width:24%;">Keterangan<br />Contoh</th>
                                <!-- <th class="text-center" style="width:5%;">Act</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0;
                            if ($detail_tekstil->num_rows() > 0) {
                                foreach ($detail_tekstil->result() as $key) {
                                    $i++; ?>
                                    <tr>
                                        <td style="text-align: center;">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td>
                                            <input type="hidden" id="isatuanmaterial_tekstil<?= $i; ?>" name="isatuanmaterial_tekstil<?= $i; ?>" class="form-control" value="<?= $key->i_satuan_code_konversi; ?>">
                                            <span class="xspan"><?= $key->e_satuan_name; ?></span>
                                        </td>
                                        <td>
                                            <select id="eperator_tekstil<?= $i; ?>" class="form-control input-sm" name="eperator_tekstil<?= $i; ?>">
                                                <option value=""></option>
                                                <option value="*" <?php if ($key->e_operator == '*') {
                                                                        echo "selected";
                                                                    } ?>>Kali (*)</option>
                                                <option value="/" <?php if ($key->e_operator == '/') {
                                                                        echo "selected";
                                                                    } ?>>Bagi (/)</option>
                                                <option value="+" <?php if ($key->e_operator == '+') {
                                                                        echo "selected";
                                                                    } ?>>Tambah (+)</option>
                                                <option value="-" <?php if ($key->e_operator == '-') {
                                                                        echo "selected";
                                                                    } ?>>Kurang (-)</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input value="<?= $key->n_faktor; ?>" type="text" id="faktor_tekstil<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="faktor_tekstil<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="0" onkeyup="angkahungkul(this);">
                                        </td>
                                        <td>
                                            <select data-nourut="<?= $i; ?>" disabled id="isatuankonversi_tekstil<?= $i; ?>" class="form-control input-sm select2" name="isatuankonversi_tekstil<?= $i; ?>">
                                                <option value="<?= $data->i_satuan_code; ?>"><?= $data->e_satuan_barang; ?></option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input type="hidden" id="default_tekstil<?= $i; ?>" name="default_tekstil<?= $i; ?>" value="<?php if ($key->f_default == 't') {
                                                                                                                                            echo "t";
                                                                                                                                        } else {
                                                                                                                                            echo "f";
                                                                                                                                        } ?>">
                                            <input type="radio" class="cekdefault" name="cekdefault_tekstil" id="cekdefault_tekstil<?= $i; ?>" onclick="cek_tekstil();" <?php if ($key->f_default == 't') {
                                                                                                                                                                            echo "checked";
                                                                                                                                                                        } ?> checked>
                                        </td>
                                        <td class="text-center">
                                            <textarea name="remark_info<?= $i ?>" class="form-control" readonly></textarea>
                                        </td>
                                        <!-- <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                        </td> -->
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                    <input type="hidden" name="jml_tekstil" id="jml_tekstil" value="<?= $i; ?>">
                </div>
            </div>
        </div>
    </div>
</div>
</form>
<script>
    /* GLOBAL SCOPE */
    let I_KELOMPOK_KAIN = '<?=  json_encode(@$i_kelompok_kain) ?? [] ?>';
    I_KELOMPOK_KAIN = JSON.parse(I_KELOMPOK_KAIN) ?? [];

    $(document).ready(function() {
        $(".select2").select2();
        showCalendar('.date', 1835, 30);

        $('input[name="f_bahan_hasil_barcode"]').on('change', function() {
            $('input[name="f_bahan_hasil_barcode"]').not(this).prop('checked', false);
        });

        $('#igroupbrg').select2({
            placeholder: 'Pilih Group',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getgroup'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).change(function() {
            $('#ikategori').val('').trigger('change');
            $('#ijenisbrg').val('').trigger('change');
        });

        $('#igroupbrg').on('select2:selecting', function(e) {
            $('#f_bahan_mentah').css({
                'display': 'none'
            });
            $('label[for="f_bahan_mentah"]').css({
                'display': 'none'
            });
            $('#div_bahan_mentah').css({
                'display': 'none'
            });

            const data = e.params.args.data;
            if (data.id == 'GRB0008') {
                $('#f_bahan_mentah').css({
                    'display': 'block'
                });
                $('label[for="f_bahan_mentah"]').css({
                    'display': 'block'
                });
                $('#div_bahan_mentah').css({
                    'display': 'block'
                });
            }
        })

        $('#ikategori').select2({
            placeholder: 'Pilih Kategori Barang',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getkategori'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        igroup: $('#igroupbrg').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $('#ijenisbrg').val('');
            $('#ijenisbrg').html('');


            $('#ijenisbrg').val('').trigger('change')

            const value = $(this).val();
            if (I_KELOMPOK_KAIN.includes(value)) {
                toggleSelectMaterialRaw(true);
            } else {
                toggleSelectMaterialRaw(false);
            }
        });

        $('#ijenisbrg').select2({
            placeholder: 'Pilih Sub Kategori Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getjenis'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ikategori: $('#ikategori').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).change(function() {
            // const value = $(this).val();
            // console.log('value ', value);
            // if (value == '<?php //$i_sub_kategori_grey ?>') {
            //     toggleSelectMaterialRaw(true);
            //     // toggleAddRowMaterialTekstil(true);
            // } else {
            //     toggleSelectMaterialRaw(false);
            //     // toggleAddRowMaterialTekstil(false);
            // }
        })

        $('#istyle').select2({
            placeholder: 'Pilih Style Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/style'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#ibrand').select2({
            placeholder: 'Pilih Brand Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/brand'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        /* $('#isatuan').select2({
            placeholder: 'Pilih Satuan Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/satuan'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },        
        }).change(function(event) {
            for (let i = 1; i <= $('#jml').val(); i++) {
                if (typeof $('#isatuanmaterial' + i).val() != 'undefined') {
                    $('#isatuanmaterial' + i).val($('#isatuan').val());
                    $('.xspan').text($("#isatuan option:selected").text());
                }

                // auto set default satuan konversi
                let row = $('#isatuanmaterial'+1).closest('tr');
                if (row.attr('data-default') == '1') {                
                    $("#isatuankonversi"+i).append("<option value='" + $('#isatuan').val() + "' selected>"+ $("#isatuan option:selected").text() +"</option>");
                    $('#isatuankonversi'+i).trigger('change'); 
                } else {
                    // delete row
                    row.delete();
                }   


            }
        });
        $('#isatuan').on('select2:selecting', function(e) {
            const allRow = $('#tabledatax tbody tr');
            allRow.each(function(e) {
                if($(this).attr('data-default') == '1') {
                    return
                } else {
                    $(this).children().find('button').trigger('click');
                }
            })
        }); */
        // $('#isatuan').on('select2:open', function(e) {
        //     $(this).select2('close')
        // });

        $('#isatuan_tekstil').select2({
            placeholder: 'Pilih Satuan Pemakaian',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/satuan'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#isatuan_tekstil').on('select2:opening', function() {
            const isatuan = $('#isatuan').val();
            if (isatuan == '' || isatuan == null) {
                swal('Perhatian', 'Pilih Dulu Satuan Pemakaian (Produksi) !!', 'info');
                return false;
            }
        })

        $('#isatuan_tekstil').on('change', function() {
            const value = $(this).val();
            $('#tabledatax_tekstil tbody').empty();
            if (value != '' && value != null) {
                $('#addrow_tekstil').click();
            }
        });


        $('#istatusproduksi').select2({
            placeholder: 'Pilih Status Produksi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/statusproduksi'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#isupplier').select2({
            placeholder: 'Pilih Supplier Utama',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/supplier'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        // $('#idivisi').select2({
        //     placeholder: 'Pilih Divisi',
        //     allowClear: true,
        //     ajax: {
        //         url: '<?= base_url($folder . '/cform/divisi'); ?>',
        //         dataType: 'json',
        //         delay: 250,
        //         processResults: function(data) {
        //             return {
        //                 results: data
        //             };
        //         },
        //         cache: true
        //     }
        // });

        $("#ikodebrg").keyup(function() {
            var kode = $(this).val().replace(/[^a-zA-Z0-9._-]/g, '');
            $('#ikodebrg').val(kode);
            var kodeold = $('#ikodeold').val();
            if (kode.length == 7) {
                $.ajax({
                    type: "post",
                    data: {
                        'kode': kode,
                    },
                    url: '<?= base_url($folder . '/cform/cekkode'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data == 1 && kodeold != kode) {
                            $("#cek").attr("hidden", false);
                            $("#submit").attr("disabled", true);
                        } else {
                            $("#cek").attr("hidden", true);
                            $("#submit").attr("disabled", false);
                        }
                    },
                    error: function() {
                        swal('Error :)');
                    }
                });
            } else {
                $("#cek").attr("hidden", true);
                $("#submit").attr("disabled", false);
            }
        });

        $("#enamabrg").keyup(function() {
            var name = $(this).val().replace(/[^\w\s]/gi, '');
            $('#enamabrg').val(name);
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
            $('#eperator' + i).select2({
                placeholder: 'Pilih Operator Hitungan',
                width: "100%",
            });
            $('#isatuankonversi' + i).select2({
                placeholder: 'Cari Satuan Konversi',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_satuan_konversi/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            isatuanmaterial: $('#isatuan').val()
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).change(function(event) {
                /**
                 * Cek Sudah Ada
                 */
                var ada = true;
                var z = $(this).data('nourut');
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#isatuankonversi' + x).val()) && (z != x)) {
                            swal("Satuan tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                }
            });
        }

        for (let i = 1; i <= $('#jml_tekstil').val(); i++) {
            $('#eperator_tekstil' + i).select2({
                placeholder: 'Pilih Operator Hitungan',
                width: "100%",
            });
            $('#isatuankonversi_tekstil' + i).select2({
                placeholder: 'Cari Satuan Konversi',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_satuan_konversi/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            isatuanmaterial: $('#isatuan').val()
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).change(function(event) {
                /**
                 * Cek Sudah Ada
                 */
                var ada = true;
                var z = $(this).data('nourut');
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#isatuankonversi' + x).val()) && (z != x)) {
                            swal("Satuan tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                }
            });
        }

        for (let i = 1; i <= $('#jmlbis').val(); i++) {
            $('#id_jenis_potong' + i).select2({
                placeholder: 'Cari Jenis Potong',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_jenis_potong/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }).change(function(event) {
                $.ajax({
                    type: "post",
                    data: {
                        'id': $(this).val(),
                    },
                    url: '<?= base_url($folder . '/cform/get_jenis_potong_detail/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data['data'] != null) {
                            $("#n_hilang_lebar" + i).val(data['data']['n_hilang_lebar']);
                            $("#n_tambah_panjang" + i).val(data['data']['n_tambah_panjang']);
                            hitungbis(i);
                        }
                    },
                    error: function() {
                        swal('500 internal server error : (');
                    }
                });
            });
        }


        $("#addrow").on("click", function() {
            if ($('#isatuan').val() != null) {
                var i = $('#jml').val();
                $('#tabledatax').attr("hidden", false);
                i++;
                $("#jml").val(i);
                var no = $('#tabledatax tr').length;
                var newRow = $("<tr>");
                var cols = "";
                cols += '<td style="text-align: center;"><spanx id="snum' + i + '">' + no + '</spanx></td>';
                cols += '<td><input type="hidden" id="isatuanmaterial' + i + '" name="isatuanmaterial' + i +
                    '" class="form-control" value="' + $("#isatuan").val() + '"><span class="xspan">' + $(
                        "#isatuan option:selected").text(); + '</span></td>';
                cols += '<td><select id="eperator' + i + '" class="form-control input-sm" name="eperator' +
                    i +
                    '" required><option value=""></option><option value="*">Kali (*)</option><option value="/">Bagi (/)</option></select></td>';
                cols += '<td><input type="text" id="faktor' + i +
                    '" class="form-control text-right input-sm inputitem" autocomplete="off" name="faktor' +
                    i +
                    '" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" required></td>';
                cols += '<td><select data-nourut="' + i + '" id="isatuankonversi' + i +
                    '" class="form-control input-sm" name="isatuankonversi' + i +
                    '" required><option></option></select></td>';
                cols += '<td class="text-center"><input type="hidden" id="default' + i + '" name="default' + i + '" value="f"><input type="radio" class="cekdefault" name="cekdefault" id="cekdefault' + i + '" onclick="cek();" value=""></td>';
                cols += '<td class="text-center"><input type="hidden" id="default_penjualan' + i + '" name="default_penjualan' + i + '" value="f"><input type="radio" class="cekdefault_penjualan" name="cekdefault_penjualan" id="cekdefault_penjualan' + i + '" onclick="cek_penjualan();" value=""></td>';
                cols += '<td class="text-center"><input type="hidden" id="penggunaan_sparepart' + i + '" name="penggunaan_sparepart' + i + '" value="f"><input type="radio" class="cekpenggunaan_sparepart" name="cekpenggunaan_sparepart" id="cekpenggunaan_sparepart' + i + '" onclick="cek_penggunaan_sparepart();" value=""></td>';
                cols += '<td class="text-center"><textarea name="remark_info' + i + '" class="form-control" readonly></textarea></td>';
                cols +=
                    '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
                newRow.append(cols);
                $("#tabledatax").append(newRow);
                $('#eperator' + i).select2({
                    placeholder: 'Pilih Operator Hitungan',
                    width: "100%",
                });
                $('#isatuankonversi' + i).select2({
                    placeholder: 'Cari Satuan Konversi',
                    allowClear: true,
                    width: "100%",
                    type: "POST",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_satuan_konversi/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                isatuanmaterial: $('#isatuan').val()
                            }
                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                }).change(function(event) {
                    /**
                     * Cek Sudah Ada
                     */
                    var ada = true;
                    var z = $(this).data('nourut');
                    for (var x = 1; x <= $('#jml').val(); x++) {
                        if ($(this).val() != null) {
                            if ((($(this).val()) == $('#isatuankonversi' + x).val()) && (z != x)) {
                                swal("Satuan tersebut sudah ada !!!!!");
                                ada = false;
                                break;
                            }
                        }
                    }
                    if (!ada) {
                        $(this).val('');
                        $(this).html('');
                    }
                });
            } else {
                swal("Pilih Satuan Barang Terlebih Dahulu!");
            }
        });

        $("#addrow_tekstil").on("click", function() {
            if ($('#isatuan_tekstil').val() != null) {
                var i = $('#jml_tekstil').val();

                /** konversi default dari satuan pemakaian produksi */
                let _iSatuanProduksi = $('#isatuan').val();
                let _eSatuanProduksi = $('#isatuan option:selected').text();

                $('#tabledatax_tekstil').attr("hidden", false);
                i++;
                $("#jml_tekstil").val(i);
                var no = $('#tabledatax_tekstil tr').length;
                var newRow = $("<tr>");
                var cols = "";
                cols += '<td style="text-align: center;"><spanx id="snum' + i + '">' + no + '</spanx></td>';
                cols += '<td><input type="hidden" id="isatuanmaterial_tekstil' + i + '" name="isatuanmaterial_tekstil' + i +
                    '" class="form-control" value="' + $("#isatuan_tekstil").val() + '" readonly><span class="xspan">' + $(
                        "#isatuan_tekstil option:selected").text(); + '</span></td>';
                cols += '<td><select id="eperator_tekstil' + i + '" class="form-control input-sm" name="eperator_tekstil' +
                    i +
                    '" required><option value=""></option><option value="*">Kali (*)</option><option value="/">Bagi (/)</option></select></td>';
                cols += '<td><input type="text" id="faktor_tekstil' + i +
                    '" class="form-control text-right input-sm inputitem" autocomplete="off" name="faktor_tekstil' +
                    i +
                    '" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" required></td>';
                cols += '<td><select data-nourut="' + i + '" id="isatuankonversi_tekstil' + i +
                    '" class="form-control input-sm" name="isatuankonversi_tekstil' + i +
                    '" required readonly><option value="' + _iSatuanProduksi + '" selected>' + _eSatuanProduksi + '</option></select></td>';
                cols += '<td class="text-center"><input type="hidden" id="default_tekstil' + i + '" name="default_tekstil' +
                    i +
                    '" value="t"><input type="radio" class="cekdefault" name="cekdefault_tekstil" id="cekdefault_tekstil' +
                    i + '" onclick="cek_tekstil();" value="" checked></td>';
                cols += '<td class="text-center"><textarea name="remark_info_tekstil' + i + '" class="form-control" readonly></textarea></td>';
                // cols +=
                //     '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
                newRow.append(cols);

                $("#tabledatax_tekstil").append(newRow);

                $('#eperator_tekstil' + i).select2({
                    placeholder: 'Operator',
                    width: "100%",
                });

                $('#isatuankonversi_tekstil' + i).select2();
                $('#isatuankonversi_tekstil' + i).on('select2:open', function(e) {
                    $(this).select2('close');
                    return false;
                })

                // styling
                const container = $('#isatuankonversi_tekstil' + i).next('.select2-container').find('.select2-selection');
                container.css({
                    color: '#565656',
                    backgroundColor: '#f5f5f5',
                    cursor: 'not-allowed',
                    pointerEvents: 'none', // makes it truly unclickable
                    border: '1px solid rgb(86, 86, 86, .25)'
                });

                // $('#isatuankonversi_tekstil' + i).select2({
                //     placeholder: 'Satuan',
                //     allowClear: true,
                //     width: "100%",
                //     type: "POST",
                //     ajax: {
                //         url: '<?php // base_url($folder . '/cform/get_satuan_konversi/'); 
                                    ?>',
                //         dataType: 'json',
                //         delay: 250,
                //         data: function(params) {
                //             var query = {
                //                 q: params.term,
                //                 isatuanmaterial: $('#isatuan_tekstil').val()
                //             }
                //             return query;
                //         },
                //         processResults: function(data) {
                //             return {
                //                 results: data
                //             };
                //         },
                //         cache: true
                //     }
                // }).change(function(event) {
                //     /**
                //      * Cek Sudah Ada
                //      */
                //     var ada = true;
                //     var z = $(this).data('nourut');
                //     for (var x = 1; x <= $('#jml_tekstil').val(); x++) {
                //         if ($(this).val() != null) {
                //             if ((($(this).val()) == $('#isatuankonversi_tekstil' + x).val()) && (z != x)) {
                //                 swal("Satuan tersebut sudah ada !!!!!");
                //                 ada = false;
                //                 break;
                //             }
                //         }
                //     }
                //     if (!ada) {
                //         $(this).val('');
                //         $(this).html('');
                //     }
                // });

                resetNomorUrut('#tabledatax_tekstil');

                $('#jml_tekstil').val(i);
            } else {
                swal("Pilih Satuan Barang Terlebih Dahulu!");
            }
        });

        $(document).on("click", ".ibtnDel", function(event) {
            let table = $(this).parentsUntil('table');

            $(this).closest("tr").remove();

            let number = 1;
            $(table).find('spanx').each(function() {
                $(this).html(number);
                number++;
            });
        });

        function resetNomorUrut(el) {
            let number = 1;
            $(`${el} tr`).find('spanx').each(function() {
                $(this).html(number);
                number++;
            });
        }

        var i = $('#jmlbis').val();
        $("#addrowbis").on("click", function() {
            if ($('#ikodebrg').val() != null) {
                $('#tabledataxbis').attr("hidden", false);
                i++;
                $("#jmlbis").val(i);
                var no = $('#tabledataxbis tr').length;
                var newRow = $("<tr>");
                var cols = "";
                cols += '<td style="text-align: center;"><input readonly type="hidden" id="id_bisbisan' +
                    i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="id_bisbisan' +
                    i + '" value="0"><spanx id="snum' + i + '">' + no + '</spanx></td>';

                cols += '<td><input type="text" id="n_bisbisan' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="n_bisbisan' +
                    i +
                    '" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);hitungbis(' +
                    i + ');"></td>';

                cols += '<td><input type="text" id="v_lebar_kain_awal' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="v_lebar_kain_awal' +
                    i +
                    '" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);hitungbis(' +
                    i + ');"></td>';
                cols += '<td><select required data-nourut="' + i + '" id="id_jenis_potong' + i +
                    '" class="form-control input-sm" name="id_jenis_potong' + i +
                    '"><option></option></select></td>';

                cols += '<td><input readonly type="text" id="n_hilang_lebar' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="n_hilang_lebar' +
                    i + '" value="0" ></td>';

                cols += '<td><input readonly type="text" id="v_lebar_kain_akhir' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="v_lebar_kain_akhir' +
                    i + '" value="0" ></td>';

                cols += '<td><input readonly type="text" id="v_jumlah_roll' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="v_jumlah_roll' +
                    i + '" value="0" ></td>';

                cols += '<td><input readonly type="text" id="n_tambah_panjang' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="n_tambah_panjang' +
                    i + '" value="0" ></td>';

                cols += '<td><input readonly type="text" id="n_panjang_bis' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="n_panjang_bis' +
                    i + '" value="0" ></td>';

                cols += '<td><input readonly type="text" id="v_panjang_bis' + i +
                    '" class="form-control text-center input-sm inputitem" autocomplete="off" name="v_panjang_bis' +
                    i + '" value="0" ></td>';
                cols +=
                    '<td class="text-center"><button type="button" title="Delete" class="ibtnDelbis btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
                newRow.append(cols);
                $("#tabledataxbis").append(newRow);
                $('#id_jenis_potong' + i).select2({
                    placeholder: 'Cari Jenis Potong',
                    allowClear: true,
                    width: "100%",
                    type: "POST",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_jenis_potong/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                            }
                            return query;
                        },
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                }).change(function(event) {
                    $.ajax({
                        type: "post",
                        data: {
                            'id': $(this).val(),
                        },
                        url: '<?= base_url($folder . '/cform/get_jenis_potong_detail/'); ?>',
                        dataType: "json",
                        success: function(data) {
                            if (data['data'] != null) {
                                $("#n_hilang_lebar" + i).val(data['data'][
                                    'n_hilang_lebar'
                                ]);
                                $("#n_tambah_panjang" + i).val(data['data'][
                                    'n_tambah_panjang'
                                ]);
                                hitungbis(i);
                            }
                        },
                        error: function() {
                            swal('500 internal server error : (');
                        }
                    });
                });
            } else {
                swal("Isi Kode Barang Terlebih Dahulu!");
            }
        });

        $("#tabledataxbis").on("click", ".ibtnDelbis", function(event) {
            $(this).closest("tr").remove();

            $('#jml').val(i);
            obj = $('#tabledataxbis tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });


        // lock default material konversi
        function lockDefaultMaterialKonversi() {
            const iSatuanMaster = $('#isatuan').val();
            const rows = $('#tabledatax tbody tr');
            if (rows.length <= 0) {
                return;
            }

            rows.each(function(e) {
                let iSatuanMaterial = $(this).children().find('input[name*="isatuanmaterial"]').val();
                let iSatuanKonversi = $(this).children().find('select[name*="isatuankonversi"]').val();

                if (iSatuanMaster === iSatuanMaster && iSatuanMaster === iSatuanKonversi && iSatuanMaterial === iSatuanKonversi) {
                    $(this).attr('data-default', '1');
                    $(this).children().find('button').attr('disabled', 'disabled');

                    let selects = $(this).children().find('select');
                    selects.each(function() {
                        $(this).on('select2:open', function() {
                            $(this).select2("close");
                        })
                    });

                    $(this).children().find('input[name*="faktor"]').attr('readonly', 'readonly');

                }
            });
        }

        lockDefaultMaterialKonversi();


        $('#id_material_raw').select2({
            placeholder: 'Pilih Material Raw',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material_grey'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        function toggleSelectMaterialRaw(flag) {
            const el = $('#id_material_raw_wrapper');
            if (flag) {
                el.fadeIn('slow');
            } else {
                el.fadeOut('slow');
            }
        }

        function toggleAddRowMaterialTekstil(flag) {
            const el = $('#addrow_tekstil');
            if (flag) {
                el.attr('disabled', false);
            } else {
                el.attr('disabled', 'disabled');
                $('#tabledatax_tekstil tbody').empty();
            }
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /* end of document ready */

    function hitungbis(i) {
        var n_bisbisan = parseFloat($('#n_bisbisan' + i).val());
        var v_lebar_kain_awal = parseFloat($('#v_lebar_kain_awal' + i).val());
        var h_lebar = $('#n_hilang_lebar' + i).val();
        var t_panjang = $('#n_tambah_panjang' + i).val();

        var res_lebarjadi = 0;

        if (h_lebar == 0) {
            res_lebarjadi = v_lebar_kain_awal;
        } else {
            res_lebarjadi = v_lebar_kain_awal - (v_lebar_kain_awal * h_lebar / 100)
        }

        var res_jmlrol = res_lebarjadi / n_bisbisan;
        var res_panjangbis = 0;

        if (t_panjang == 0) {
            res_panjangbis = 1;
        } else {
            res_panjangbis = 1 + (1 * t_panjang / 100);
        }

        var total = res_jmlrol * res_panjangbis;

        $('#v_lebar_kain_akhir' + i).val(res_lebarjadi);
        $('#v_jumlah_roll' + i).val(res_jmlrol);
        $('#n_panjang_bis' + i).val(res_panjangbis);
        $('#v_panjang_bis' + i).val(total);
    }

    function cek() {
        for (let i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#cekdefault' + i).val() != 'undefined') {
                if ($('#cekdefault' + i).is(':checked')) {
                    $('#default' + i).val('t');
                } else {
                    $('#default' + i).val('f');
                }
            }
        }
    }

    function cek_penjualan() {
        for (let i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#cekdefault_penjualan' + i).val() != 'undefined') {
                if ($('#cekdefault_penjualan' + i).is(':checked')) {
                    $('#default_penjualan' + i).val('t');
                } else {
                    $('#default_penjualan' + i).val('f');
                }
            }
        }
    }

        function cek_penggunaan_sparepart() {
        for (let i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#cekpenggunaan_sparepart' + i).val() != 'undefined') {
                if ($('#cekpenggunaan_sparepart' + i).is(':checked')) {
                    $('#penggunaan_sparepart' + i).val('t');
                } else {
                    $('#penggunaan_sparepart' + i).val('f');
                }
            }
        }
    }


    function getjenis(id) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getkelompok'); ?>",
            data: "itypecode=" + id,
            dataType: 'json',
            success: function(data) {
                $("#ikategori").val(data.ikategori);
                $("#ekategori").val(data.ekategori);
                $("#igroupbrg").val(data.igroup);
                $("#egroupbrg").val(data.egroupname);
                $("#istyle").attr("disabled", false);
                $("#ibrand").attr("disabled", false);
                $("#isatuan").attr("disabled", false);
                $("#isupplier").attr("disabled", false);
                $("#istatusproduksi").attr("disabled", false);
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }

        })
    }

    function getkodebrg() {
        var ijenisbrg = $('#ijenisbrg').val();
        var kdoe = ijenisbrg.substring(0, 3);
        document.getElementById('ikodebrg').value = kdoe;
    }

    function angka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    function validasi() {
        var dregister = $('#dregister').val();
        var igroupbrg = $('#igroupbrg').val();
        var ikelompok = $('#ikategori').val();
        var ijenisbrg = $('#ijenisbrg').val();
        var ikodebrg = $('#ikodebrg').val();
        var enamabrg = $('#enamabrg').val();
        var isatuan = $('#isatuan').val();
        if (igroupbrg == '' || igroupbrg == null) {
            swal('Group Barang Belum dipilih');
            return false;
        } else if (ikelompok == '' || ikelompok == null) {
            swal('Kategori Barang Belum dipilih');
            return false;
        } else if (ijenisbrg == '' || ijenisbrg == null) {
            swal('Jenis Barang Belum dipilih');
            return false;
        } else if (enamabrg == '') {
            swal('Nama Barang Belum diisi');
            return false;
        } else if (isatuan == '' || isatuan == null) {
            swal('Jenis Satuan Belum dipilih');
            return false;
        } else if (dregister == '' || dregister == null) {
            swal('Tanggal Daftar Belum dipilih');
            return false;
        } else {
            return true;
        }

        // harga standar
        let standardPrice = $('#v_standard_price');
        if (standardPrice.length >= 1) {
            let value = parseFloat(standardPrice.val()) || 0;
            if (value <= 0 || isNaN(value)) {
                swal('Harga Standar Belum diisi');
                return false;
            }
        }

    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("textarea").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */

    function updateRemarkInfo(e) {
        var uomMaster, uomConversion, eOperator, nFactor, eText, vTemp0, vTemp1;

        uomMaster = $(e).closest('tr').find('.xspan').text();
        uomConversion = $(e).closest('tr').find('select[name*="isatuankonversi"]').select2('data')[0].text;
        eOperator = $(e).closest('tr').find('select[name*="eperator"]').select2('data')[0].id;
        nFactor = $(e).closest('tr').find('input[name*="faktor"]').val();

        $(e).closest('tr').find('textarea').text('');

        const formatDecimalNumber = (value) => {
            const stringValue = value.toString();
            return stringValue.includes('.') ? stringValue.replace(/\.?0+$/, '') : stringValue;
        }

        switch (true) {
            case eOperator === '/': {
                // vTemp0 = eval(`1 / ${nFactor}`);
                // if (isNaN(vTemp0)) {
                //     vTemp0 = 0;
                // }
                vTemp0 = nFactor !== 0 ? 1 / nFactor : 0;
                vTemp1 = nFactor !== 0 ? 1 * nFactor : 0;
                eText = `1 ${uomMaster} = ${formatDecimalNumber(vTemp0.toFixed(4))} ${uomConversion} \n1 ${uomConversion} = ${formatDecimalNumber(vTemp1.toFixed(4))} ${uomMaster}`;
                break;
            }

            case eOperator === '*': {
                vTemp0 = nFactor !== 0 ? 1 * nFactor : 0;
                vTemp1 = nFactor !== 0 ? 1 / nFactor : 0;
                eText = `1 ${uomMaster} = ${formatDecimalNumber(vTemp0.toFixed(4))} ${uomConversion} \n1 ${uomConversion} = ${formatDecimalNumber(vTemp1.toFixed(4))} ${uomMaster}`;
                break;
            }

            default:
                break;
        }

        $(e).closest('tr').find('textarea').text(eText);
    }

    $(document).on("keyup", 'input[name*="faktor"]', function() {

        $('input[name*="faktor"]').each(function() {
            updateRemarkInfo($(this));
        });

    });

    $(document).on("change", 'select[name*="eperator"], select[name*="isatuankonversi"]', function() {

        $('select[name*="eperator"], select[name*="isatuankonversi"]').each(function() {
            updateRemarkInfo($(this));
        });

    });

    $(document).ready(function() {
        $('input[name*="faktor"]').trigger('keyup');

        $('#id_parent').select2({
            placeholder: 'Pilih Kain Utama',
            width: '100%',
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_kain_utama'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });

        $("#ikodebrg").focus();

        $('#ijenisbrg').trigger('change');

        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
        })

        $('#id_supplier_makloon_default').select2({
            placeholder: '- Supplier Default -',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/list_supplier_makloon'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#id_type_makloon_default').select2({
            placeholder: '- Makloon Default -',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/list_type_makloon'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_supplier: $('#id_supplier_makloon_default').val()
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

        $('#id_type_makloon_default').on('select2:opening', function() {
            const idSupplierMakloon = $('#id_supplier_makloon_default').val();
            if (idSupplierMakloon == '' || idSupplierMakloon == null) {
                swal('Pilih Supplier Makloon!');
                return false;
            }
        })

    });
</script>