<style>
    .wizard-steps {
        display: table;
        width: 100%
    }

    .wizard-steps>li {
        display: table-cell;
        padding: 10px 20px;
        background: #f7fafc
    }

    .wizard-steps>li span {
        border-radius: 100%;
        border: 1px solid rgba(120, 130, 140, .13);
        width: 40px;
        height: 40px;
        display: inline-block;
        vertical-align: middle;
        padding-top: 9px;
        margin-right: 8px;
        text-align: center
    }

    .wizard-content {
        padding: 25px;
        border-color: rgba(120, 130, 140, .13);
        margin-bottom: 30px
    }

    .wizard-steps>li.current,
    .wizard-steps>li.done {
        background: #2cabe3;
        color: #fff
    }

    .wizard-steps>li.current span,
    .wizard-steps>li.done span {
        border-color: #fff;
        color: #fff
    }

    .wizard-steps>li.current h4,
    .wizard-steps>li.done h4 {
        color: #fff
    }

    .wizard-steps>li.done {
        background: #53e69d
    }

    .wizard-steps>li.error {
        background: #ff7676
    }

    #map {
        height: 300px;
        width: 100%;
        border-radius: 20px;
        border: 1px solid #ccc;
    }

    /* Warna pesan error merah */
    .help-block,
    .form-validation-error {
        color: #d9534f !important;
        /* merah bootstrap */
        font-weight: 500;
    }

    /* Tambahkan margin agar tidak terlalu mepet */
    .help-block {
        margin-top: 5px;
        font-size: 0.9rem;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'validation')); ?>
                <!-- <form action="<?= site_url($folder . '/cform/simpan') ?>" id="validation" method="post"> -->
                <div id="pesan"></div>
                <div id="exampleValidator" class="wizard">
                    <ul class="wizard-steps" role="tablist">
                        <li class="active" role="tab">
                            <h4><span><i class="ti-calendar"></i></span>Data Awal</h4>
                        </li>
                        <li role="tab">
                            <h4><span><i class="ti-home"></i></span>Data Toko</h4>
                        </li>
                        <li role="tab">
                            <h4><span><i class="ti-user"></i></span>Data Pemilik Toko</h4>
                        </li>
                        <li role="tab">
                            <h4><span><i class="ti-credit-card"></i></span>Data Kualifikasi</h4>
                        </li>
                    </ul>
                    <div class="wizard-content">
                        <div class="wizard-pane active" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="d_survey">Tanggal Survey Toko</label>
                                    <input type="text" readonly name="d_survey" id="d_survey" class="form-control input-sm date" value="<?= formatdmY($data->d_survey) ?>" placeholder="Tanggal Survey Toko">
                                </div>
                                <div class="col-md-6">
                                    <label for="iperiodekunjungan">Periode Kunjungan</label>
                                    <select class="form-control select2" name="iperiodekunjungan" id="iperiodekunjungan" data-placeholder="Periode Kunjungan">
                                        <?php foreach ($periodekunjungan as $row) { ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_periode_kunjungan == $row->id) ? 'selected' : '' ?>><?= $row->i_kode . ' - ' . $row->e_name . ' - (' . $row->n_hari . ' hari)'; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="wizard-pane" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <div id="map"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                                                <select class="form-control input-sm select2" name="iprovinsi" id="iprovinsi" required>
                                                    <option value="<?= $data->id_provinsi ?>"><?= $data->e_provinsi ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Kota / Kabupaten <span class="text-danger">*</span></label>
                                                <select class="form-control input-sm" required data-placeholder="Pilih Kode Kota / Kabupaten" name="ikota" id="ikota">
                                                    <option value="<?= $data->id_kota ?>" selected><?= $data->e_kota ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                                <select class="form-control input-sm" required data-placeholder="Pilih Kecamatan" name="ikecamatan" id="ikecamatan">
                                                    <option value="<?= $data->id_kecamatan ?>" selected><?= $data->e_kecamatan ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Kelurahan <span class="text-danger">*</span></label>
                                                <select class="form-control input-sm" required data-placeholder="Pilih Kelurahan" name="ikelurahan" id="ikelurahan">
                                                    <option value="<?= $data->id_kelurahan ?>" selected><?= $data->e_kelurahan ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Latitude <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control input-sm" required data-placeholder="Latitude" onkeyup="onlylatlang(this)" name="ilatitude" id="ilatitude" value="<?= $data->i_latitude ?>" maxlength="50">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Longitude <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control input-sm" required data-placeholder="Longitude" onkeyup="onlylatlang(this)" name="ilongitude" id="ilongitude" value="<?= $data->i_longitude ?>" maxlength="50">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md">
                                            <span class="text-danger fst-italic">*Jika menggunakan maps di samping kiri, harap di cek kembali, dikarenakan data yang diambil dari maps tidak selalu akurat</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Customer</label>
                                    <input type="hidden" id="id" name="id" value="<?= $data->id ?>">
                                    <input type="hidden" id="icustomer" name="icustomer" value="<?= $data->i_customer ?>">
                                    <input type="text" name="icustomertampil" class="form-control input-sm" required="" disabled value="<?= $data->i_customer ?>" onkeyup="gede(this);" placeholder="Kode Customer">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Nama Customer <span class="text-danger">*</span></label>
                                    <input type="text" name="ecustomername" class="form-control input-sm" required="" value="<?= $data->e_customer_name ?>" onkeyup="gede(this);" placeholder="Nama Customer" maxlength="200">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Area <span class="text-danger">*</span></label>
                                    <select name="iarea" id="iarea" class="form-control input-sm select2" required onchange="return getcity(this.value);" data-placeholder="Pilih Area">
                                        <?php foreach ($area as $row) { ?>
                                            <option value="<?= $row->id_area; ?>" <?= ($data->id_area == $row->id_area) ? 'selected' : '' ?>><?= $row->e_area; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kota <span class="text-danger">*</span></label>
                                    <select name="ecity" id="ecity" class="form-control input-sm select2" required data-placholder="Kota Customer">
                                        <option value="<?= $data->id_city; ?>" selected><?= $data->e_city_name; ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                    <textarea type="text" onkeyup="ceklis();" name="ecustomeraddress" id="ecustomeraddress" class="form-control input-sm" placeholder="Alamat Customer"><?= $data->e_customer_address ?></textarea>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Alamat Kirim <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan1"> (Ceklis apabila sama dengan alamat utama)</label>
                                    <textarea type="text" onkeyup="ceklis();" name="e_shipping_address" id="e_shipping_address" class="form-control input-sm" placeholder="Alamat Kirim"><?= $data->e_shipping_address ?></textarea>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="col-md-6">Alamat Penagihan <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan2"> (Ceklis apabila sama dengan alamat utama)</label>
                                    <textarea type="text" onkeyup="ceklis();" name="e_billing_address" id="e_billing_address" class="form-control input-sm" placeholder="Alamat Penagihan"><?= $data->e_billing_address ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Penanda Toko</label>
                                    <input type="text" class="form-control input-sm" value="<?= $data->e_penanda_toko ?>" placeholder="Penanda Toko" id="epenandatoko" name="epenandatoko" maxlength="100" autocomplete="off">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">No Telepon</label>
                                    <input type="text" name="ecustomerphone" class="form-control input-sm" oninput="angkahungkul(this)" maxlength="20" value="<?= $data->e_customer_phone ?>" placeholder="Nomor Telephone">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Fax</label>
                                    <input type="text" name="ecustomerfax" class="form-control input-sm" maxlength="15" value="<?= $data->e_customer_fax ?>" placeholder="FAX">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Luas Toko (M²)</label>
                                    <input type="text" class="form-control input-sm" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)" placeholder="Luas Toko m2" value="<?= $data->n_building_m2 ?>" id="nbuildingm2" name="nbuildingm2" maxlength="50" autocomplete="off">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Tanggal Daftar : <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control input-sm date" value="<?= formatdmY($data->d_tanggal) ?>" readonly placeholder="Masukan Tanggal Daftar" id="tanggal" name="tanggal" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Tanggal Mulai Usaha </label>
                                    <input type="text" class="form-control input-sm date" value="<?= formatdmY($data->d_start) ?>" readonly placeholder="Masukan Tanggal Daftar" id="d_start" name="d_start">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status Toko</label>
                                    <select class="form-control input-sm select2" data-placeholder="Pilih Status Toko" name="istatuscustomer" id="istatuscustomer">
                                        <?php foreach ($statuscustomer as $row) { ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_status_customer == $row->id) ? 'selected' : '' ?>><?= $row->e_status_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" name="epostalcode" class="form-control input-sm" maxlength="5" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)" value="<?= $data->e_customer_postalcode ?>" placeholder="Kode Pos">
                                </div>
                            </div>
                        </div>
                        <div class="wizard-pane" role="tabpanel">
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">No. KTP (NIK) <span class="text-danger">*</span></label>
                                    <input type="text" name="i_nik" id="i_nik" class="form-control input-sm" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" value="<?= $data->i_nik ?>" onkeyup="angkahungkul(this)" required placeholder="No KTP" minlength="16" maxlength="16">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Nama Di KTP <span class="text-danger">*</span></label>
                                    <input type="text" name="e_nik_name" id="e_nik_name" class="form-control input-sm" value="<?= $data->e_nik_name ?>" required placeholder="Nama KTP" maxlength="150">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Tempat Lahir </label>
                                    <input type="text" class="form-control input-sm" placeholder="Tempat Lahir" value="<?= $data->e_tempat_lahir_owner ?>" id="tempat_lahir_owner" name="tempat_lahir_owner" maxlength="70" autocomplete="off">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Tanggal Lahir </label>
                                    <input type="text" class="form-control input-sm date" value="<?= formatdmY($data->e_tanggal_lahir_owner) ?>" readonly placeholder="Tanggal Lahir" id="tanggal_lahir_owner" name="tanggal_lahir_owner" autocomplete="off">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Jenis Kelamin </label>
                                    <select class="form-control input-sm select2" placeholder="Pilih Jenis Kelamin" name="e_jenis_kelamin_owner" id="e_jenis_kelamin_owner">
                                        <option value="L" <?= ($data->e_jenis_kelamin_owner == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                        <option value="P" <?= ($data->e_jenis_kelamin_owner == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Agama </label>
                                    <select class="form-control input-sm select2" placeholder="Pilih Jenis Kelamin" name="iagama" id="iagama">
                                        <?php foreach ($agama as $row) { ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_agama == $row->id) ? 'selected' : '' ?>><?= $row->e_agama_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Status Pernikahan </label>
                                    <select class="form-control input-sm select2" placeholder="Pilih Status Pernikahan" name="istatuspernikahan" id="istatuspernikahan">
                                        <?php foreach ($statuspernikahan as $row) { ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_status_pernikahan == $row->id) ? 'selected' : '' ?>><?= $row->e_status_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Contact Person </label>
                                    <input type="text" name="ecustomercontact" class="form-control input-sm" value="<?= $data->e_customer_contact ?>" placeholder="Contact Person" maxlength="50">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Email </label>
                                    <input type="email" name="eemail" class="form-control input-sm" value="<?= $data->e_email ?>" placeholder="Email" maxlength="50">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Umur </label>
                                    <input type="text" name="numur" class="form-control input-sm" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)" maxlength="20" value="<?= $data->n_umur ?>" placeholder="Umur">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Nama Pasangan Pemilik </label>
                                    <input type="text" class="form-control input-sm" value="<?= $data->e_nama_pasangan_pemilik ?>" placeholder="Nama Pasangan Pemilik" id="nama_pasangan_pemilik" name="nama_pasangan_pemilik" maxlength="70" autocomplete="off">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Tempat Lahir Pasangan </label>
                                    <input type="text" class="form-control input-sm" value="<?= $data->e_tempat_lahir_pasangan_owner ?>" placeholder="Tempat Lahir Pasangan" id="tempat_lahir_pasangan_owner" name="tempat_lahir_pasangan_owner" maxlength="70" autocomplete="off">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Tanggal Lahir Pasangan </label>
                                    <input type="text" class="form-control input-sm date" readonly value="<?= formatdmY($data->d_birth_pasangan_owner) ?>" placeholder="" id="d_birth_pasangan_owner" name="d_birth_pasangan_owner" maxlength="500" autocomplete="off">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Umur Pasangan </label>
                                    <input type="text" class="form-control input-sm" value="<?= $data->n_umur_pasangan ?>" placeholder="Umur Pasangan" id="n_umur_pasangan" name="n_umur_pasangan" maxlength="50" autocomplete="off" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Alamat Di KTP <span class="text-danger">*</span> <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan3"> (Ceklis apabila sama dengan alamat utama)</label>
                                    <textarea type="text" name="e_nik_alamat" id="e_nik_alamat" class="form-control input-sm" required placeholder="Alamat di KTP"><?= $data->e_nik_alamat ?></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Alamat Rumah <span class="text-danger">*</span> <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan4"> (Ceklis apabila sama dengan alamat utama)</label>
                                    <textarea type="text" name="e_alamat_rumah" id="e_alamat_rumah" class="form-control input-sm" required placeholder="Alamat Rumah"><?= $data->e_alamat_rumah ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Lokasi Bisa Dilalui Oleh</label>
                                    <select class="form-control input-sm select2" placeholder="Pilih Lokasi Bisa Dilalui Oleh" name="i_accessible_by" id="i_accessible_by">
                                        <?php foreach ($accessible_by as $row) { ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_accessible_by == $row->id) ? 'selected' : '' ?>><?= $row->e_access_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-1 mb-3 text-center">
                                    <label class="form-label">Biaya Parkir</label>
                                    <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_biaya_parkir == 't') ? 'checked' : '' ?> name="fbiayaparkir" id="fbiayaparkir">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Biaya Kuli</label>
                                    <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_biaya_kuli == 't') ? 'checked' : '' ?> name="fbiayakuli" id="fbiayakuli">
                                </div>
                            </div>
                        </div>
                        <div class="wizard-pane" role="tabpanel">
                            <div class="row">
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">TOP</label>
                                    <input type="text" name="ncustomertop" class="form-control input-sm" value="<?= $data->n_customer_toplength ?>" placeholder="TOP" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">TOP Print</label>
                                    <input type="text" name="n_top_print" class="form-control input-sm" value="<?= $data->n_top_print ?>" placeholder="TOP Print" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Diskon 1</label>
                                    <input type="text" name="ncustomerdiscount1" class="form-control input-sm" value="<?= $data->v_customer_discount ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Diskon 2</label>
                                    <input type="text" name="ncustomerdiscount2" class="form-control input-sm" value="<?= $data->v_customer_discount2 ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Diskon 3</label>
                                    <input type="text" name="ncustomerdiscount3" class="form-control input-sm" value="<?= $data->v_customer_discount3 ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Harga</label>
                                    <select name="iharga" id="iharga" class="form-control input-sm select2">
                                        <option value="">Pilih Kode Harga</option>
                                        <?php foreach ($harga as $row) { ?>
                                            <option value="<?= $row->id; ?>" <?= ($data->id_harga_kode == $row->id) ? 'selected' : '' ?>><?= $row->e_harga; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Plafon</label>
                                    <input type="text" name="plafon" class="form-control input-sm" value="<?= $data->v_plafon ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-1 mb-3 text-center">
                                    <label class="form-label">PPN</label>
                                    <input type="checkbox" class="form-check-input form-control input-sm" name="fppn" <?= ($data->f_ppn == 't') ? 'checked' : '' ?>>
                                </div>
                                <div class="col-md-1 mb-3 text-center">
                                    <label class="form-label">Diskon Fleksibel</label>
                                    <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_diskon_fleksibel == 't') ? 'checked' : '' ?> name="fdiskonfleksibel">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Nama PIC</label>
                                    <input type="text" class="form-control input-sm" value="<?= $data->e_pic_name ?>" placeholder="Nama PIC" id="epicname" name="epicname" maxlength="100" autocomplete="off">
                                </div>
                                <div class="col-md-1 mb-3">
                                    <label class="form-label">Nomor Telepon PIC</label>
                                    <input type="text" class="form-control input-sm" value="<?= $data->e_pic_phone ?>" placeholder="Nomor Telepon PIC" id="epicphone" name="epicphone" maxlength="20" autocomplete="off" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                </div>
                                <div class="col-md-1 mb-3 text-center">
                                    <label class="form-label">PKP</label>
                                    <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_pkp == 't') ? 'checked' : '' ?> name="fcustomerpkp" id="fcustomerpkp" onchange="wajibnpwp(this);">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">NPWP</label>
                                    <input type="text" name="icustomernpwp" id="icustomernpwp" class="form-control input-sm" value="<?= $data->i_customer_npwp ?>" placeholder="Nomor NPWP" maxlength="30">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">IDTKU <span class="text-danger">*</span></label>
                                    <input type="text" name="id_customer_idtku" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" onkeyup="angkahungkul(this);" id="id_customer_idtku" class="form-control input-sm" maxlength="22" required value="<?= $data->id_customer_idtku ?>" placeholder="IDTKU">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Nama NPWP</label>
                                    <input type="text" name="ecustomernpwpname" id="ecustomernpwpname" class="form-control input-sm" value="<?= $data->e_customer_npwp ?>" placeholder="Nama NPWP" maxlength="60">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Alamat NPWP</label>
                                    <textarea type="text" name="icustomerpwpaddress" id="icustomerpwpaddress" class="form-control input-sm" placeholder="Alamat NPWP"><?= $data->i_customer_npwp_address ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Bank</label>
                                    <select name="ibank" id="ibank" class="form-control input-sm select2" data-placeholder="Pilih Bank">
                                        <?php foreach ($bank as $row) { ?>
                                            <option value="<?= $row->i_bank; ?>" <?= ($data->i_bank == $row->i_bank) ? 'selected' : '' ?>><?= $row->e_bank_name; ?></option>
                                        <?php } ?>
                                    </select>
                                    <br>
                                    <label class="form-label">Nomor Rekening</label>
                                    <input type="text" name="inorekening" id="inorekening" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" class="form-control input-sm" value="<?= $data->i_no_rekening ?>" placeholder="Nomor Rekening" oninput="angkahungkul(this);" maxlength="30">
                                    <br>
                                    <label class="form-label">Nama Rekening</label>
                                    <input type="text" name="enamarekening" id="enamarekening" class="form-control input-sm" value="<?= $data->e_nama_rekening ?>" placeholder="Nama Rekening" maxlength="50">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Bank 2</label>
                                    <select name="ibank2" id="ibank2" class="form-control input-sm select2" data-placeholder="Pilih Bank 2">
                                        <?php foreach ($bank as $row) { ?>
                                            <option value="<?= $row->i_bank; ?>" <?= ($data->i_bank2 == $row->i_bank) ? 'selected' : '' ?>><?= $row->e_bank_name; ?></option>
                                        <?php } ?>
                                    </select>
                                    <br>
                                    <label class="form-label">Nomor Rekening 2</label>
                                    <input type="text" name="inorekening2" id="inorekening2" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" class="form-control input-sm" value="<?= $data->i_no_rekening2 ?>" placeholder="Nomor Rekening 2" oninput="angkahungkul(this);" maxlength="30">
                                    <br>
                                    <label class="form-label">Nama Rekening 2</label>
                                    <input type="text" name="enamarekening2" id="enamarekening2" class="form-control input-sm" value="<?= $data->e_nama_rekening2 ?>" placeholder="Nama Rekening 2" maxlength="50">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Bank 3</label>
                                    <select name="ibank3" id="ibank3" class="form-control input-sm select2" data-placeholder="Pilih Bank 3">
                                        <?php foreach ($bank as $row) { ?>
                                            <option value="<?= $row->i_bank; ?>" <?= ($data->i_bank3 == $row->i_bank) ? 'selected' : '' ?>><?= $row->e_bank_name; ?></option>
                                        <?php } ?>
                                    </select>
                                    <br>
                                    <label class="form-label">Nomor Rekening 3</label>
                                    <input type="text" name="inorekening3" id="inorekening3" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" class="form-control input-sm" value="<?= $data->i_no_rekening3 ?>" placeholder="Nomor Rekening" oninput="angkahungkul(this);" maxlength="30">
                                    <br>
                                    <label class="form-label">Nama Rekening 3</label>
                                    <input type="text" name="enamarekening3" id="enamarekening3" class="form-control input-sm" value="<?= $data->e_nama_rekening3 ?>" placeholder="Nama Rekening" maxlength="50">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Kompetitor 1</label>
                                        <input type="text" name="ekompetitor1" id="ekompetitor1" class="form-control input-sm" value="<?= $data->e_kompetitor1 ?>" placeholder="Kompetitor 1" maxlength="50">
                                    </div>
                                    <br>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Kompetitor 2</label>
                                        <input type="text" name="ekompetitor2" id="ekompetitor2" class="form-control input-sm" value="<?= $data->e_kompetitor2 ?>" placeholder="Kompetitor 2" maxlength="50">
                                    </div>
                                    <br>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Kompetitor 3</label>
                                        <input type="text" name="ekompetitor3" id="ekompetitor3" class="form-control input-sm" value="<?= $data->e_kompetitor3 ?>" placeholder="Kompetitor 3" maxlength="50">
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-2 mb-3 text-center">
                                            <label class="form-label">Kontra Bon</label>
                                            <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_kontra_bon == 't') ? 'selected' : '' ?> name="fkontrabon">
                                        </div>
                                        <div class="col-md-2 mb-3 text-center">
                                            <label class="form-label">Meterai</label>
                                            <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_meterai == 't') ? 'selected' : '' ?> name="fmeterai">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Ekspedisi Pelanggan</label>
                                            <input type="text" name="eekspedisipelanggan" id="eekspedisipelanggan" class="form-control input-sm" value="<?= $data->e_ekspedisi_pelanggan ?>" placeholder="Ekspedisi Pelanggan" maxlength="100">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Pembayaran Ekspedisi</label>
                                            <select class="form-control input-sm select2" data-placeholder="Pilih Pembayaran Ekspedisi" name="eekspedisibayar" id="eekspedisibayar">
                                                <option value="-">-</option>
                                                <option value="Dibayar Toko Semua" <?= ($data->e_ekspedisi_bayar == 'Dibayar Toko Semua') ? 'selected' : '' ?>>Dibayar Toko Semua</option>
                                                <option value="Dibayar Toko Sebagian" <?= ($data->e_ekspedisi_bayar == 'Dibayar Toko Sebagian') ? 'selected' : '' ?>>Dibayar Toko Sebagian</option>
                                                <option value="Dibayar Toko" <?= ($data->e_ekspedisi_bayar == 'Dibayar Toko') ? 'selected' : '' ?>>Dibayar Toko</option>
                                                <option value="Dibayar Perusahaan" <?= ($data->e_ekspedisi_bayar == 'Dibayar Perusahaan') ? 'selected' : '' ?>>Dibayar Perusahaan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2 mb-3 text-center">
                                            <label class="form-label">Konsinyasi</label>
                                            <input type="checkbox" class="form-check-input form-control input-sm" <?= ($data->f_customer_konsinyasi == 't') ? 'checked' : '' ?> name="fcustomerkonsinyasi">
                                        </div>
                                        <div class="col-md-10 mb-3">
                                            <label>Kelompok Harga Konsinyasi</label>
                                            <select class="form-control input-sm select2" data-placeholder="Pilih Kelompok Harga"
                                                name="id_price_group_konsinyasi[]" id="id_price_group_konsinyasi" multiple="multiple">
                                                <?php
                                                if (is_array(json_decode($data->id_price_group_konsinyasi)) || is_object(json_decode($data->id_price_group_konsinyasi))) {
                                                    foreach (json_decode($data->id_price_group_konsinyasi) as $pricegroup) { ?>
                                                        <option value="<?= explode("|", $pricegroup)[0]; ?>" selected><?= explode("|", $pricegroup)[1]; ?></option>
                                                <?php }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kategori Partner</label>
                                    <select name="igroup" id="igroup" class="form-control input-sm select2" onchange="return cklevel();" data-placeholder="Pilih Kategori Partner">
                                        <?php foreach ($i_group as $igroup) : ?>
                                            <option value="<?php echo $igroup->i_supplier_group; ?>" <?= ($data->i_group_code == $igroup->i_supplier_group) ? 'selected' : '' ?>>
                                                <?php echo $igroup->e_supplier_group_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Jenis Partner</label>
                                    <select name="itypeindustry" class="form-control input-sm select2" data-placeholder="Pilih Jenis Partner">
                                        <?php foreach ($typeindustry as $itypeindustry) : ?>
                                            <option value="<?php echo $itypeindustry->i_type_industry; ?>" <?= ($data->i_type_industry == $itypeindustry->i_type_industry) ? 'selected' : '' ?>>
                                                <?php echo $itypeindustry->e_type_industry_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Level Perusahaan</label>
                                    <select name="ilevelcompany" id="ilevelcompany" class="form-control input-sm select2" onchange="getpusat(this.value);" disabled="true" data-placeholder="Level Perusahaan">
                                        <?php foreach ($levelcompany as $ilevelcompany) : ?>
                                            <option value="<?php echo $ilevelcompany->i_level; ?>" <?= ($data->i_level == $ilevelcompany->i_level) ? 'selected' : '' ?>>
                                                <?php echo $ilevelcompany->e_level_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kepala Partner Group</label>
                                    <select name="ikepalapusat" id="ikepalapusat" class="form-control input-sm select2" disabled data-placeholder="Kepala Partner Group">
                                        <option value="<?php echo $data->i_kepala_pusat; ?>" selected>
                                            <?php  ?><?= $data->e_provinsi ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Group Bayar</label>
                                    <select name="i_kode_group_bayar" id="i_kode_group_bayar" class="form-control input-sm select2" data-placeholder="Pilih Kode Group Bayar">
                                        <?php foreach ($all_kode_group_bayar as $group_bayar) : ?>
                                            <option value="<?= $group_bayar->i_kode_group_bayar ?>" <?= ($data->i_kode_group_bayar == $group_bayar->i_kode_group_bayar) ? 'selected' : '' ?>>
                                                <?= $group_bayar->e_kode_group_bayar_name ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Brand</label>
                                    <select name="id_brand[]" multiple id="id_brand" data-placeholder="Pilih Kode Brand" class="form-control input-sm select2">
                                        <?php foreach ($brandbarang as $row) : ?>
                                            <option value="<?= $row->id ?>" <?= (in_array($row->id, json_decode(@$data->id_brand))) ? 'selected' : '' ?>>
                                                <?= $row->i_brand ?> - <?= $row->e_brand_name ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <?php if (@$f_jasa == 't') { ?>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Perusahaan ERP</label>
                                        <select name="id_company_customer" id="id_company_customer" class="form-control input-sm select2" data-placeholder="Pilih Perusahaan ERP">
                                            <?php foreach ($list_company_erp->result() as $row) : ?>
                                                <?php $is_selected = $row->id == @$data->id_company_customer ? 'selected' : ''; ?>
                                                <option value="<?= $row->id ?>" <?= $is_selected ?>>
                                                    <?= $row->short ?> - <?= $row->name ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                <?php } ?>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Status Pelanggan</label>
                                    <select name="istatus" id="istatus" class="form-control input-sm select2" data-placeholder="Status Pelanggan">
                                        <?php foreach ($customerstatus as $row) : ?>
                                            <option value="<?= $row->id ?>" <?= ($data->id_customer_status == $row->id) ? 'selected' : '' ?>>
                                                <?= $row->e_customer_status_name ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Payment Pelanggan</label>
                                    <select name="ipayment" id="ipayment" class="form-control input-sm select2" data-placeholder="Status Pelanggan">
                                        <?php foreach ($payment as $row) : ?>
                                            <option value="<?= $row->id ?>" <?= ($data->id_customer_payment == $row->id) ? 'selected' : '' ?>>
                                                <?= $row->e_pola_pembayaran_name ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <span style="color: #8B0000"><b>NOTE :</b></span><br>
                            <span style="color: #8B0000">* Kode customer tergenerate otomatis</span><br>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<script>
    $(document).ready(function() {
        $(".select2").select2({
            allowClear: true,
            width: '100%'
        });
        Calendar('.date');

        $(`#tanggal`).change(function() {
            var fv = $('#validation').data('formValidation');
            if ($(this).val() != '') {
                addValidationFields(fv, {
                    tanggal: {
                        validators: {
                            notEmpty: {
                                message: 'Input tanggal wajib diisi'
                            },
                        }
                    },
                });
            } else {
                removeValidationFields(fv, ['tanggal']);
            }
        })

        $("#iprovinsi")
            .select2({
                width: "100%",
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_provinsi'); ?>',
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
            })
            .change(function(event) {
                $("#ikota").val(null);
                $("#ikota").html(null);
                $("#ikecamatan").val(null);
                $("#ikecamatan").html(null);
                $("#ikelurahan").val(null);
                $("#ikelurahan").html(null);
            });

        $("#ikota")
            .select2({
                width: "100%",
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_kota'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            param1: $("#iprovinsi").val(),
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
            })
            .change(function(event) {
                $("#ikecamatan").val(null);
                $("#ikecamatan").html(null);
                $("#ikelurahan").val(null);
                $("#ikelurahan").html(null);
            });

        $("#ikecamatan")
            .select2({
                width: "100%",
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_kecamatan'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            param1: $("#iprovinsi").val(),
                            param2: $("#ikota").val(),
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
            })
            .change(function(event) {
                $("#ikelurahan").val(null);
                $("#ikelurahan").html(null);
            });

        $("#ikelurahan").select2({
            width: "100%",
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_kelurahan'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        param1: $("#iprovinsi").val(),
                        param2: $("#ikota").val(),
                        param3: $("#ikecamatan").val(),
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

        class Map {
            constructor(map, lat_long) {
                this.map = map;
                this.lat_long = lat_long;
                this.markerLayer = L.layerGroup().addTo(this.map);
                this.searchLayer = L.Control.geocoder().addTo(this.map);
            }
            get init() {
                return this.display();
            }
            display() {
                let zoomInit = (JSON.stringify(this.lat_long) != JSON.stringify([-2.5489, 118.0149])) ? 9 : 4;
                this.map.setView(this.lat_long, zoomInit);
                this.tile();
                (JSON.stringify(this.lat_long) != JSON.stringify([-2.5489, 118.0149])) && this.marker();
            }
            tile() {
                L.tileLayer(
                    "https://portal.dialoguegroup.net/hot/{z}/{x}/{y}.png" /* "http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}" */ , {
                        maxZoom: 20,
                    }
                ).addTo(this.map);
            }
            marker() {
                let mark = L.marker(this.lat_long, {
                    draggable: true,
                }).addTo(this.markerLayer);
                this.map.panTo(new L.LatLng(this.lat_long[0], this.lat_long[1]));
                mark.on("dragend", (event) => {
                    setLatLngDragged(event, this.map);
                });
            }
            newMarker(latLng) {
                this.markerLayer.clearLayers();

                let mark = L.marker(latLng, {
                    draggable: true,
                }).addTo(this.markerLayer);
                if (latLng.length > 0) {
                    this.map.panTo(new L.LatLng(latLng[0], latLng[1]));
                }
                mark.on("dragend", (event) => {
                    setLatLngDragged(event, this.map);
                });
            }
        }

        let lat = $(`#ilatitude`).val();
        let lng = $(`#ilongitude`).val();
        let geocoder = L.Control.Geocoder.nominatim();
        let lat_long = (lat != '' && lng != '') ? [lat, lng] : [-2.5489, 118.0149]; /* [-6.90156, 107.547152] */
        let leaflet = new L.map("map", {
            attributionControl: false,
            dragging: true,
            scrollWheelZoom: true,
        });
        const map = new Map(leaflet, lat_long);
        map.init;
        leaflet.on("click", async (e) => {
            map.newMarker([e.latlng.lat, e.latlng.lng]);
            fetchDetail(e.latlng);
        });

        $(`#ilatitude, #ilongitude`).on('input', (e) => {
            fetchDetailForward(map);
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    const getFetch = async (lat, long) => {
        const req = await fetch(
            `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${long}&format=json&accept-language=id`
        );
        const res = await req.json();
        return res;
    };

    const setLatLngDragged = (event, map) => {
        let marker = event.target;
        let position = marker.getLatLng();
        marker.setLatLng(new L.LatLng(position.lat, position.lng), {
            draggable: "true",
        });
        map.panTo(new L.LatLng(position.lat, position.lng));
        fetchDetail(position);
    };

    const fetchDetail = async (e) => {
        let res = await getFetch(e.lat, e.lng);
        if (res.error) {
            swal('Error :)', 'Tidak bisa melakukan Geocode!', 'error');
            return;
        }
        getIdProKotKecKel(res);
        $(`#ilatitude`).val(res?.lat);
        $(`#ilatitude`).trigger('input');
        $(`#ilongitude`).val(res?.lon);
        $(`#ilongitude`).trigger('input');
    };

    const fetchDetailForward = async (map) => {
        let lat = $(`#ilatitude`).val();
        let lng = $(`#ilongitude`).val();
        if (lat !== '' && lng !== '') {
            let res = await getFetch(lat, lng);
            if (res.error) {
                swal('Error :)', 'Tidak bisa melakukan Geocode!', 'error');
                return;
            }
            getIdProKotKecKel(res);
            map.newMarker([lat, lng]);
        } else {
            return;
        }
    };

    const getIdProKotKecKel = (res) => {
        $.ajax({
            type: "post",
            data: {
                res: res.address,
            },
            url: '<?= base_url($folder . '/cform/get_pro_kot_kec_kel'); ?>',
            dataType: "json",
            success: function(data) {
                if (data != null) {
                    let optionProv = new Option(data.i_provinsi_id + ' - ' + data.e_provinsi, data.id_provinsi, false, false);
                    $('#iprovinsi').append(optionProv);
                    $('#iprovinsi option[value="' + data.id_provinsi + '"]').prop('selected', true)
                    $('#iprovinsi').trigger('change');

                    let optionKota = new Option(data.i_kota_id + ' - ' + data.e_kota, data.id_kota, false, false);
                    $('#ikota').append(optionKota);
                    $('#ikota option[value="' + data.i_kota + '"]').prop('selected', true)
                    $('#ikota').trigger('change');

                    if (data?.id_kecamatan != '' && data?.id_kecamatan != undefined) {
                        let optionKecamatan = new Option(data.i_kecamatan_id + ' - ' + data.e_kecamatan, data.id_kecamatan, false, false);
                        $('#ikecamatan').append(optionKecamatan);
                        $('#ikecamatan option[value="' + data.id_kecamatan + '"]').prop('selected', true)
                        $('#ikecamatan').trigger('change');
                    } else {
                        $('#ikecamatan').val('');
                        $('#ikecamatan').html('');
                    }

                    if (data?.id != '' && data?.id != undefined) {
                        let optionKelurahan = new Option(data.i_kode_id + ' - ' + data.e_kelurahan, data.id, false, false);
                        $('#ikelurahan').append(optionKelurahan);
                        $('#ikelurahan option[value="' + data.id + '"]').prop('selected', true)
                        $('#ikelurahan').trigger('change');
                    } else {
                        $('#ikelurahan').val('');
                        $('#ikelurahan').html('');
                    }
                } else {
                    swal('Error :)', 'Tidak bisa mengambil data administratif', 'error');
                }
            },
            error: function() {
                swal('Error :)', 'Tidak bisa mengambil data administratif', 'error');
            },
        });
    };

    function changelabel(those) {
        if ($(those).prop('checked')) {
            $('.label-pareto').text('PARETO');
        } else {
            $('.label-pareto').text('NONPARETO');
        }
    }

    function ceklis() {
        var alamat_utama = $('#ecustomeraddress').val();
        var cek_alamat_kirim = $('input[name="sama_dengan1"]:checked').length > 0;
        var cek_alamat_tagihan = $('input[name="sama_dengan2"]:checked').length > 0;
        var cek_alamat_ktp = $('input[name="sama_dengan3"]:checked').length > 0;
        var cek_alamat_rumah = $('input[name="sama_dengan4"]:checked').length > 0;
        if (cek_alamat_kirim === true) {
            $('#e_shipping_address').val(alamat_utama);
            $('#e_shipping_address').trigger('input');
        }

        if (cek_alamat_tagihan === true) {
            $('#e_billing_address').val(alamat_utama);
            $('#e_billing_address').trigger('input');
        }

        if (cek_alamat_ktp === true) {
            $('#e_nik_alamat').val(alamat_utama);
            $('#e_nik_alamat').trigger('input');
        }

        if (cek_alamat_rumah === true) {
            $('#e_alamat_rumah').val(alamat_utama);
            $('#e_alamat_rumah').trigger('input');
        }
    }

    function cklevel() {
        $("#ilevelcompany").attr("disabled", false);
    }

    function getpusat(id) {
        var isuppliergroup = $('#igroup').val();
        var ilevelcompany = $('#ilevelcompany').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getpusat'); ?>",
            data: {
                'isuppliergroup': isuppliergroup,
                'ilevelcompany': ilevelcompany
            },
            dataType: 'json',
            success: function(data) {
                $("#ikepalapusat").html(data.kop);
                if (data.kosong == 'kopong') {} else {
                    $("#ikepalapusat").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        });

        if (ilevelcompany == "PLV00") {
            $("#ikepalapusat").attr("disabled", true);
        } else {
            $("#ikepalapusat").attr("disabled", false);
        }
    }

    function getcity() {
        $("#ecity").attr("disabled", false);
        var iarea = $('#iarea').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getcity'); ?>",
            data: {
                'iarea': iarea,
            },
            dataType: 'json',
            success: function(data) {
                $("#ecity").html(data.kop);
                if (data.kosong == 'kopong') {
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ecity").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }
        });
    }

    function huruf(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) && charCode > 32)
            return false;
        return true;
    }

    function wajibnpwp(id) {
        var fv = $('#validation').data('formValidation');

        if ($(id).is(':checked')) {
            $("#icustomernpwp").prop('required', true);
            $("#ecustomernpwpname").prop('required', true);
            $("#icustomerpwpaddress").prop('required', true);
            addValidationFields(fv, {
                icustomernpwp: {
                    validators: {
                        notEmpty: {
                            message: 'Input nomor npwp wajib diisi'
                        },
                    }
                },
                ecustomernpwpname: {
                    validators: {
                        notEmpty: {
                            message: 'Input nama npwp wajib diisi'
                        },
                    }
                },
                icustomerpwpaddress: {
                    validators: {
                        notEmpty: {
                            message: 'Input alamat npwp wajib diisi'
                        },
                    }
                },
            });
            swal("Kolom NPWP Dan Nama NPWP WAJIB DIISI");
        } else {
            $("#icustomernpwp").prop('required', false);
            $("#ecustomernpwpname").prop('required', false);
            $("#icustomerpwpaddress").prop('required', false);
            removeValidationFields(fv, ['icustomernpwp', 'ecustomernpwpname', 'icustomerpwpaddress']);
        }
    }

    function addValidationFields(fv, fields) {
        $.each(fields, function(name, rules) {
            fv.addField(name, rules);
        });
    }

    function removeValidationFields(fv, fields) {
        $.each(fields, function(i, name) {
            fv.resetField(name, true);
            fv.removeField(name, true);
            $(`[data-fv-for="${name}"]`).remove(); // hapus pesan error
        });
    }

    $("#icustomer").keyup(function() {
        var kode = $(this).val();
        $.ajax({
            type: "post",
            data: {
                'kode': kode,
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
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
    });

    $("#id_price_group_konsinyasi").select2({
        width: "100%",
        allowClear: true,
        ajax: {
            url: '<?= base_url($folder . '/cform/get_price_group/'); ?>',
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
        }
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("textarea").attr("disabled", true);
        $("#submit").attr("disabled", true);
    $(".wizard-finish").attr("disabled", true);
    }); */

    function validasi() {
        var icustomer = $('icustomer').val();
        var ecustomername = $('ecustomername').val();
        var igroup = $('#igroup').val();
        var ilevelcompany = $('#ilevelcompany').val();
        var ibank = $('#ibank').val();
        var inorekening = $('#inorekening').val();
        var enamarekening = $('#enamarekening').val();
        var iharga = $('#iharga').val();
        //alert (ibank);
        if (icustomer == '' || ecustomername == '' || igroup == '' || igroup == null || igroup == '' || igroup == null || ilevelcompany == '' || ilevelcompany == null || iharga ==
            '' || iharga == null) {
            swal("Data Belum Lengkap");
            return false;

        } //else if(ibank != '' || ibank != null){
        //     //alert(ibank);
        //     if(inorekening == '' || enamarekening == ''){
        //         //alert(inorekening);
        //         swal("Data Rekening dan Nama Rekening harus diisi");
        //         return false;
        //     }else{
        //         return true;
        //     }
        // }
        else {
            return true;
        }
    }

    /* STEP WIZARD */
    $(document).ready(function() {
        $('#exampleValidator').wizard({
            onInit: function() {
                $('#validation').formValidation({
                    framework: 'bootstrap',
                    fields: {
                        iprovinsi: {
                            validators: {
                                notEmpty: {
                                    message: 'Input provinsi wajib diisi'
                                },
                            }
                        },
                        ikota: {
                            validators: {
                                notEmpty: {
                                    message: 'Input kota wajib diisi'
                                },
                            }
                        },
                        ikecamatan: {
                            validators: {
                                notEmpty: {
                                    message: 'Input kecamatan wajib diisi'
                                },
                            }
                        },
                        ikelurahan: {
                            validators: {
                                notEmpty: {
                                    message: 'Input kelurahan wajib diisi'
                                },
                            }
                        },
                        ilatitude: {
                            validators: {
                                notEmpty: {
                                    message: 'Input latitude wajib diisi'
                                },
                            }
                        },
                        ilongitude: {
                            validators: {
                                notEmpty: {
                                    message: 'Input longitude wajib diisi'
                                },
                            }
                        },
                        ecustomername: {
                            validators: {
                                notEmpty: {
                                    message: 'Input nama customer wajib diisi'
                                },
                            }
                        },
                        iarea: {
                            validators: {
                                notEmpty: {
                                    message: 'Input area wajib diisi'
                                },
                            }
                        },
                        ecity: {
                            validators: {
                                notEmpty: {
                                    message: 'Input area city wajib diisi'
                                },
                            }
                        },
                        ecustomeraddress: {
                            validators: {
                                notEmpty: {
                                    message: 'Input alamat pelanggan wajib diisi'
                                },
                            }
                        },
                        tanggal: {
                            validators: {
                                notEmpty: {
                                    message: 'Input tanggal daftar wajib diisi'
                                },
                            }
                        },
                        tanggal: {
                            validators: {
                                notEmpty: {
                                    message: 'Input tanggal daftar wajib diisi'
                                },
                            }
                        },
                        i_nik: {
                            validators: {
                                notEmpty: {
                                    message: 'Input nik daftar wajib diisi'
                                },
                            }
                        },
                        e_nik_name: {
                            validators: {
                                notEmpty: {
                                    message: 'Input nama ktp daftar wajib diisi'
                                },
                            }
                        },
                        e_nik_alamat: {
                            validators: {
                                notEmpty: {
                                    message: 'Input alamat ktp wajib diisi'
                                },
                            }
                        },
                        e_alamat_rumah: {
                            validators: {
                                notEmpty: {
                                    message: 'Input alamat rumah wajib diisi'
                                },
                            }
                        },
                        id_customer_idtku: {
                            validators: {
                                notEmpty: {
                                    message: 'Input IDTKU wajib diisi'
                                },
                            }
                        },
                    }
                });

                // 🔹 Karena tombol muncul setelah wizard di-render, ubah teks pakai timeout kecil
                setTimeout(function() {
                    let button = `<button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali ke <?= $title_list ?></button>`;
                    $('.wizard-buttons').append(button);
                    // Ubah label dan style tombol
                    $('.wizard-next').html('<i class="fa fa-arrow-circle-right mr-2"></i>Selanjutnya').addClass('btn-info btn-sm text-white');
                    $('.wizard-back').html('<i class="fa fa-arrow-circle-left mr-2"></i>Kembali').addClass('btn-secondary btn-sm text-dark');
                    $('.wizard-finish').html('<i class="fa fa-save mr-2"></i>Submit ✅').addClass('btn-success btn-sm text-white');
                }, 100);
            },
            validator: function() {
                var fv = $('#validation').data('formValidation');
                var $this = $(this);
                // Validate the container
                fv.validateContainer($this);
                var isValidStep = fv.isValidContainer($this);
                if (isValidStep === false || isValidStep === null) {
                    return false;
                }
                return true;
            },
            onFinish: function() {

                let isKonsinyasi = $('input[name="fcustomerkonsinyasi"]').is(':checked');
                let priceGroup = $('#id_price_group_konsinyasi').val();

                if (isKonsinyasi) {
                    if (!priceGroup || priceGroup.length === 0) {
                        swal('Error :)', 'Kelompok Harga Konsinyasi Harus Dipilih.', 'error');
                        return false;
                    }
                }

                $('#validation').submit();
                $("input").attr("disabled", true);
                $("select").attr("disabled", true);
                $("textarea").attr("disabled", true);
                $("#submit").attr("disabled", true);
                $(".wizard-finish").attr("hidden", true);
            },
        });
    });
</script>