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

    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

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
        background-color: #03A9F4;
    }

    #button-10 .knobs:after {
        content: 'Stok Daerah';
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
        background-color: #F44336;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <?php /* echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'validation')); */ ?>
                <form role="form" id="validation">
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
                            <li role="tab">
                                <h4><span><i class="ti-clipboard"></i></span>Data SPB</h4>
                            </li>
                        </ul>
                        <div class="wizard-content">
                            <div class="wizard-pane active" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="d_survey">Tanggal Survey Toko</label>
                                        <input disabled type="text" readonly name="d_survey" id="d_survey" class="form-control input-sm date" value="<?= formatdmY($datacustomer->d_survey) ?>" placeholder="Tanggal Survey Toko">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="iperiodekunjungan">Periode Kunjungan</label>
                                        <select disabled class="form-control select2" name="iperiodekunjungan" id="iperiodekunjungan" data-placeholder="Periode Kunjungan">
                                            <?php foreach ($periodekunjungan as $row) { ?>
                                                <option value="<?= $row->id; ?>" <?= ($datacustomer->id_periode_kunjungan == $row->id) ? 'selected' : '' ?>><?= $row->i_kode . ' - ' . $row->e_name . ' - (' . $row->n_hari . ' hari)'; ?></option>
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
                                                    <select disabled class="form-control input-sm select2" name="iprovinsi" id="iprovinsi" required>
                                                        <option value="<?= $datacustomer->id_provinsi ?>"><?= $datacustomer->e_provinsi ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Kota / Kabupaten <span class="text-danger">*</span></label>
                                                    <select disabled class="form-control input-sm" required data-placeholder="Pilih Kode Kota / Kabupaten" name="ikota" id="ikota">
                                                        <option value="<?= $datacustomer->id_kota ?>" selected><?= $datacustomer->e_kota ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                                    <select disabled class="form-control input-sm" required data-placeholder="Pilih Kecamatan" name="ikecamatan" id="ikecamatan">
                                                        <option value="<?= $datacustomer->id_kecamatan ?>" selected><?= $datacustomer->e_kecamatan ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Kelurahan <span class="text-danger">*</span></label>
                                                    <select disabled class="form-control input-sm" required data-placeholder="Pilih Kelurahan" name="ikelurahan" id="ikelurahan">
                                                        <option value="<?= $datacustomer->id_kelurahan ?>" selected><?= $datacustomer->e_kelurahan ?></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Latitude <span class="text-danger">*</span></label>
                                                    <input disabled type="text" class="form-control input-sm" required data-placeholder="Latitude" onkeyup="onlylatlang(this)" name="ilatitude" id="ilatitude" value="<?= $datacustomer->i_latitude ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Longitude <span class="text-danger">*</span></label>
                                                    <input disabled type="text" class="form-control input-sm" required data-placeholder="Longitude" onkeyup="onlylatlang(this)" name="ilongitude" id="ilongitude" value="<?= $datacustomer->i_longitude ?>">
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
                                        <input disabled type="hidden" id="idcustomer" name="idcustomer" value="<?= $datacustomer->id ?>">
                                        <input disabled type="hidden" id="icustomer" name="icustomer" value="<?= $datacustomer->i_customer ?>">
                                        <input disabled type="text" name="icustomertampil" class="form-control input-sm" required="" disabled value="<?= $datacustomer->i_customer ?>" onkeyup="gede(this);" placeholder="Kode Customer">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Nama Customer <span class="text-danger">*</span></label>
                                        <input disabled type="text" name="ecustomername" class="form-control input-sm" required="" value="<?= $datacustomer->e_customer_name ?>" onkeyup="gede(this);" placeholder="Nama Customer">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Area <span class="text-danger">*</span></label>
                                        <select disabled name="iarea" id="iarea" class="form-control input-sm select2" required onchange="return getcity(this.value);" data-placeholder="Pilih Area">
                                            <?php foreach ($area as $row) { ?>
                                                <option value="<?= $row->id_area; ?>" <?= ($datacustomer->id_area == $row->id_area) ? 'selected' : '' ?>><?= $row->e_area; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kota <span class="text-danger">*</span></label>
                                        <select disabled name="ecity" id="ecity" class="form-control input-sm select2" required disabled="true" data-placholder="Kota Customer">
                                            <option value="<?= $datacustomer->id_city; ?>" selected><?= $datacustomer->e_city_name; ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                        <textarea type="text" onkeyup="ceklis();" name="ecustomeraddress" id="ecustomeraddress" class="form-control input-sm" placeholder="Alamat Customer"><?= $datacustomer->e_customer_address ?></textarea>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Alamat Kirim <input disabled type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan1"> (Ceklis apabila sama dengan alamat utama)</label>
                                        <textarea type="text" onkeyup="ceklis();" name="e_shipping_address" id="e_shipping_address" class="form-control input-sm" placeholder="Alamat Kirim"><?= $datacustomer->e_shipping_address ?></textarea>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="col-md-6">Alamat Penagihan <input disabled type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan2"> (Ceklis apabila sama dengan alamat utama)</label>
                                        <textarea type="text" onkeyup="ceklis();" name="e_billing_address" id="e_billing_address" class="form-control input-sm" placeholder="Alamat Penagihan"><?= $datacustomer->e_billing_address ?></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Penanda Toko</label>
                                        <input disabled type="text" class="form-control input-sm" value="<?= $datacustomer->e_penanda_toko ?>" placeholder="Penanda Toko" id="epenandatoko" name="epenandatoko" maxlength="500" autocomplete="off">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">No Telepon</label>
                                        <input disabled type="text" name="ecustomerphone" class="form-control input-sm" oninput="angkahungkul(this)" maxlength="20" value="<?= $datacustomer->e_customer_phone ?>" placeholder="Nomor Telephone">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Fax</label>
                                        <input disabled type="text" name="ecustomerfax" class="form-control input-sm" maxlength="20" value="<?= $datacustomer->e_customer_fax ?>" placeholder="FAX">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Luas Toko (M²)</label>
                                        <input disabled type="text" class="form-control input-sm" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)" placeholder="Luas Toko m2" value="<?= $datacustomer->n_building_m2 ?>" id="nbuildingm2" name="nbuildingm2" maxlength="50" autocomplete="off">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Tanggal Daftar : <span class="text-danger">*</span></label>
                                        <input disabled type="text" class="form-control input-sm date" value="<?= formatdmY($datacustomer->d_tanggal) ?>" readonly placeholder="Masukan Tanggal Daftar" id="tanggal" name="tanggal" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Tanggal Mulai Usaha </label>
                                        <input disabled type="text" class="form-control input-sm date" value="<?= formatdmY($datacustomer->d_start) ?>" readonly placeholder="Masukan Tanggal Daftar" id="d_start" name="d_start">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Status Toko</label>
                                        <select disabled class="form-control input-sm select2" data-placeholder="Pilih Status Toko" name="istatuscustomer" id="istatuscustomer">
                                            <?php foreach ($statuscustomer as $row) { ?>
                                                <option value="<?= $row->id; ?>" <?= ($datacustomer->id_status_customer == $row->id) ? 'selected' : '' ?>><?= $row->e_status_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kode Pos</label>
                                        <input disabled type="text" name="epostalcode" class="form-control input-sm" maxlength="5" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)" value="<?= $datacustomer->e_customer_postalcode ?>" placeholder="Kode Pos">
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-pane" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">No. KTP (NIK) <span class="text-danger">*</span></label>
                                        <input disabled type="text" name="i_nik" id="i_nik" class="form-control input-sm" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" value="<?= $datacustomer->i_nik ?>" onkeyup="angkahungkul(this)" required placeholder="No KTP" maxlength="16">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Nama Di KTP <span class="text-danger">*</span></label>
                                        <input disabled type="text" name="e_nik_name" id="e_nik_name" class="form-control input-sm" value="<?= $datacustomer->e_nik_name ?>" required placeholder="Nama KTP">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Tempat Lahir </label>
                                        <input disabled type="text" class="form-control input-sm" placeholder="Tempat Lahir" value="<?= $datacustomer->e_tempat_lahir_owner ?>" id="tempat_lahir_owner" name="tempat_lahir_owner" maxlength="70" autocomplete="off">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Tanggal Lahir </label>
                                        <input disabled type="text" class="form-control input-sm date" value="<?= formatdmY($datacustomer->e_tanggal_lahir_owner) ?>" readonly placeholder="Tanggal Lahir" id="tanggal_lahir_owner" name="tanggal_lahir_owner" autocomplete="off">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Jenis Kelamin </label>
                                        <select disabled class="form-control input-sm select2" placeholder="Pilih Jenis Kelamin" name="e_jenis_kelamin_owner" id="e_jenis_kelamin_owner">
                                            <option value="L" <?= ($datacustomer->e_jenis_kelamin_owner == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                            <option value="P" <?= ($datacustomer->e_jenis_kelamin_owner == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Agama </label>
                                        <select disabled class="form-control input-sm select2" placeholder="Pilih Jenis Kelamin" name="iagama" id="iagama">
                                            <?php foreach ($agama as $row) { ?>
                                                <option value="<?= $row->id; ?>" <?= ($datacustomer->id_agama == $row->id) ? 'selected' : '' ?>><?= $row->e_agama_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Status Pernikahan </label>
                                        <select disabled class="form-control input-sm select2" placeholder="Pilih Status Pernikahan" name="istatuspernikahan" id="istatuspernikahan">
                                            <?php foreach ($statuspernikahan as $row) { ?>
                                                <option value="<?= $row->id; ?>" <?= ($datacustomer->id_status_pernikahan == $row->id) ? 'selected' : '' ?>><?= $row->e_status_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Contact Person </label>
                                        <input disabled type="text" name="ecustomercontact" class="form-control input-sm" value="<?= $datacustomer->e_customer_contact ?>" placeholder="Contact Person">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Email </label>
                                        <input disabled type="email" name="eemail" class="form-control input-sm" value="<?= $datacustomer->e_email ?>" placeholder="Email">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Umur </label>
                                        <input disabled type="text" name="numur" class="form-control input-sm" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)" maxlength="20" value="<?= $datacustomer->n_umur ?>" placeholder="Umur">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Nama Pasangan Pemilik </label>
                                        <input disabled type="text" class="form-control input-sm" value="<?= $datacustomer->e_nama_pasangan_pemilik ?>" placeholder="Nama Pasangan Pemilik" id="nama_pasangan_pemilik" name="nama_pasangan_pemilik" maxlength="70" autocomplete="off">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Tempat Lahir Pasangan </label>
                                        <input disabled type="text" class="form-control input-sm" value="<?= $datacustomer->e_tempat_lahir_pasangan_owner ?>" placeholder="Tempat Lahir Pasangan" id="tempat_lahir_pasangan_owner" name="tempat_lahir_pasangan_owner" maxlength="70" autocomplete="off">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Tanggal Lahir Pasangan </label>
                                        <input disabled type="text" class="form-control input-sm date" readonly value="<?= formatdmY($datacustomer->d_birth_pasangan_owner) ?>" placeholder="" id="d_birth_pasangan_owner" name="d_birth_pasangan_owner" maxlength="500" autocomplete="off">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Umur Pasangan </label>
                                        <input disabled type="text" class="form-control input-sm" value="<?= $datacustomer->n_umur_pasangan ?>" placeholder="Umur Pasangan" id="n_umur_pasangan" name="n_umur_pasangan" maxlength="50" autocomplete="off" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Alamat Di KTP <span class="text-danger">*</span> <input disabled type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan3"> (Ceklis apabila sama dengan alamat utama)</label>
                                        <textarea type="text" name="e_nik_alamat" id="e_nik_alamat" class="form-control input-sm" required placeholder="Alamat di KTP"><?= $datacustomer->e_nik_alamat ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Alamat Rumah <span class="text-danger">*</span> <input disabled type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan4"> (Ceklis apabila sama dengan alamat utama)</label>
                                        <textarea type="text" name="e_alamat_rumah" id="e_alamat_rumah" class="form-control input-sm" required placeholder="Alamat Rumah"><?= $datacustomer->e_alamat_rumah ?></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Lokasi Bisa Dilalui Oleh</label>
                                        <select disabled class="form-control input-sm select2" placeholder="Pilih Lokasi Bisa Dilalui Oleh" name="i_accessible_by" id="i_accessible_by">
                                            <?php foreach ($accessible_by as $row) { ?>
                                                <option value="<?= $row->id; ?>" <?= ($datacustomer->id_accessible_by == $row->id) ? 'selected' : '' ?>><?= $row->e_access_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">Biaya Parkir</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_biaya_parkir == 't') ? 'checked' : '' ?> name="fbiayaparkir" id="fbiayaparkir">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Biaya Kuli</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_biaya_kuli == 't') ? 'checked' : '' ?> name="fbiayakuli" id="fbiayakuli">
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-pane" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">Konsinyasi</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_customer_konsinyasi == 't') ? 'checked' : '' ?> name="fcustomerkonsinyasi">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">TOP</label>
                                        <input disabled type="text" name="ncustomertop" class="form-control input-sm" value="<?= $datacustomer->n_customer_toplength ?>" placeholder="TOP" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">TOP Print</label>
                                        <input disabled type="text" name="n_top_print" class="form-control input-sm" value="<?= $datacustomer->n_top_print ?>" placeholder="TOP Print" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Diskon 1</label>
                                        <input disabled type="text" name="ncustomerdiscount1" class="form-control input-sm" value="<?= $datacustomer->v_customer_discount ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Diskon 2</label>
                                        <input disabled type="text" name="ncustomerdiscount2" class="form-control input-sm" value="<?= $datacustomer->v_customer_discount2 ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Diskon 3</label>
                                        <input disabled type="text" name="ncustomerdiscount3" class="form-control input-sm" value="<?= $datacustomer->v_customer_discount3 ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Kode Harga</label>
                                        <select disabled name="iharga" id="iharga" class="form-control input-sm select2">
                                            <option value="">Pilih Kode Harga</option>
                                            <?php foreach ($harga as $row) { ?>
                                                <option value="<?= $row->id; ?>" <?= ($datacustomer->id_harga_kode == $row->id) ? 'selected' : '' ?>><?= $row->e_harga; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Plafon</label>
                                        <input disabled type="text" name="plafon" class="form-control input-sm" value="<?= $datacustomer->v_plafon ?>" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">PPN</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" name="fppn" <?= ($datacustomer->f_ppn == 't') ? 'checked' : '' ?>>
                                    </div>
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">Diskon Fleksibel</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_diskon_fleksibel == 't') ? 'checked' : '' ?> name="fdiskonfleksibel">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Nama PIC</label>
                                        <input disabled type="text" class="form-control input-sm" value="<?= $datacustomer->e_pic_name ?>" placeholder="Nama PIC" id="epicname" name="epicname" maxlength="500" autocomplete="off">
                                    </div>
                                    <div class="col-md-1 mb-3">
                                        <label class="form-label">Nomor Telepon PIC</label>
                                        <input disabled type="text" class="form-control input-sm" value="<?= $datacustomer->e_pic_phone ?>" placeholder="Nomor Telepon PIC" id="epicphone" name="epicphone" maxlength="20" autocomplete="off" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" oninput="angkahungkul(this)">
                                    </div>
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">PKP</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_pkp == 't') ? 'checked' : '' ?> name="fcustomerpkp" id="fcustomerpkp" onchange="wajibnpwp(this);">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">NPWP</label>
                                        <input disabled type="text" name="icustomernpwp" id="icustomernpwp" class="form-control input-sm" value="<?= $datacustomer->i_customer_npwp ?>" placeholder="Nomor NPWP">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">IDTKU <span class="text-danger">*</span></label>
                                        <input disabled type="text" name="id_customer_idtku" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" onkeyup="angkahungkul(this);" id="id_customer_idtku" class="form-control input-sm" maxlength="22" required value="<?= $datacustomer->id_customer_idtku ?>" placeholder="IDTKU">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Nama NPWP</label>
                                        <input disabled type="text" name="ecustomernpwpname" id="ecustomernpwpname" class="form-control input-sm" value="<?= $datacustomer->e_customer_npwp ?>" placeholder="Nama NPWP">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Alamat NPWP</label>
                                        <textarea type="text" name="icustomerpwpaddress" id="icustomerpwpaddress" class="form-control input-sm" placeholder="Alamat NPWP"><?= $datacustomer->i_customer_npwp_address ?></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Bank</label>
                                        <select disabled name="ibank" id="ibank" class="form-control input-sm select2" data-placeholder="Pilih Bank">
                                            <?php foreach ($bank as $row) { ?>
                                                <option value="<?= $row->i_bank; ?>" <?= ($datacustomer->i_bank == $row->i_bank) ? 'selected' : '' ?>><?= $row->e_bank_name; ?></option>
                                            <?php } ?>
                                        </select>
                                        <br>
                                        <label class="form-label">Nomor Rekening</label>
                                        <input disabled type="text" name="inorekening" id="inorekening" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" class="form-control input-sm" value="<?= $datacustomer->i_no_rekening ?>" placeholder="Nomor Rekening" oninput="angkahungkul(this);">
                                        <br>
                                        <label class="form-label">Nama Rekening</label>
                                        <input disabled type="text" name="enamarekening" id="enamarekening" class="form-control input-sm" value="<?= $datacustomer->e_nama_rekening ?>" placeholder="Nama Rekening">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Bank 2</label>
                                        <select disabled name="ibank2" id="ibank2" class="form-control input-sm select2" data-placeholder="Pilih Bank 2">
                                            <?php foreach ($bank as $row) { ?>
                                                <option value="<?= $row->i_bank; ?>" <?= ($datacustomer->i_bank2 == $row->i_bank) ? 'selected' : '' ?>><?= $row->e_bank_name; ?></option>
                                            <?php } ?>
                                        </select>
                                        <br>
                                        <label class="form-label">Nomor Rekening 2</label>
                                        <input disabled type="text" name="inorekening2" id="inorekening2" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" class="form-control input-sm" value="<?= $datacustomer->i_no_rekening2 ?>" placeholder="Nomor Rekening 2" oninput="angkahungkul(this);">
                                        <br>
                                        <label class="form-label">Nama Rekening 2</label>
                                        <input disabled type="text" name="enamarekening2" id="enamarekening2" class="form-control input-sm" value="<?= $datacustomer->e_nama_rekening2 ?>" placeholder="Nama Rekening 2">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Bank 3</label>
                                        <select disabled name="ibank3" id="ibank3" class="form-control input-sm select2" data-placeholder="Pilih Bank 3">
                                            <?php foreach ($bank as $row) { ?>
                                                <option value="<?= $row->i_bank; ?>" <?= ($datacustomer->i_bank3 == $row->i_bank) ? 'selected' : '' ?>><?= $row->e_bank_name; ?></option>
                                            <?php } ?>
                                        </select>
                                        <br>
                                        <label class="form-label">Nomor Rekening 3</label>
                                        <input disabled type="text" name="inorekening3" id="inorekening3" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == ''){this.value = '0'}" class="form-control input-sm" value="<?= $datacustomer->i_no_rekening3 ?>" placeholder="Nomor Rekening" oninput="angkahungkul(this);">
                                        <br>
                                        <label class="form-label">Nama Rekening 3</label>
                                        <input disabled type="text" name="enamarekening3" id="enamarekening3" class="form-control input-sm" value="<?= $datacustomer->e_nama_rekening3 ?>" placeholder="Nama Rekening">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Kompetitor 1</label>
                                        <input disabled type="text" name="ekompetitor1" id="ekompetitor1" class="form-control input-sm" value="<?= $datacustomer->e_kompetitor1 ?>" placeholder="Kompetitor 1">
                                        <br>
                                        <label class="form-label">Kompetitor 2</label>
                                        <input disabled type="text" name="ekompetitor2" id="ekompetitor2" class="form-control input-sm" value="<?= $datacustomer->e_kompetitor2 ?>" placeholder="Kompetitor 2">
                                        <br>
                                        <label class="form-label">Kompetitor 3</label>
                                        <input disabled type="text" name="ekompetitor3" id="ekompetitor3" class="form-control input-sm" value="<?= $datacustomer->e_kompetitor3 ?>" placeholder="Kompetitor 3">
                                    </div>
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">Kontra Bon</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_kontra_bon == 't') ? 'selected' : '' ?> name="fkontrabon">
                                    </div>
                                    <div class="col-md-1 mb-3 text-center">
                                        <label class="form-label">Meterai</label>
                                        <input disabled type="checkbox" class="form-check-input form-control input-sm" <?= ($datacustomer->f_meterai == 't') ? 'selected' : '' ?> name="fmeterai">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Ekspedisi Pelanggan</label>
                                        <input disabled type="text" name="eekspedisipelanggan" id="eekspedisipelanggan" class="form-control input-sm" value="<?= $datacustomer->e_ekspedisi_pelanggan ?>" placeholder="Ekspedisi Pelanggan">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Pembayaran Ekspedisi</label>
                                        <select disabled class="form-control input-sm select2" data-placeholder="Pilih Pembayaran Ekspedisi" name="eekspedisibayar" id="eekspedisibayar">
                                            <option value="-">-</option>
                                            <option value="Dibayar Toko Semua" <?= ($datacustomer->e_ekspedisi_bayar == 'Dibayar Toko Semua') ? 'selected' : '' ?>>Dibayar Toko Semua</option>
                                            <option value="Dibayar Toko Sebagian" <?= ($datacustomer->e_ekspedisi_bayar == 'Dibayar Toko Sebagian') ? 'selected' : '' ?>>Dibayar Toko Sebagian</option>
                                            <option value="Dibayar Toko" <?= ($datacustomer->e_ekspedisi_bayar == 'Dibayar Toko') ? 'selected' : '' ?>>Dibayar Toko</option>
                                            <option value="Dibayar Perusahaan" <?= ($datacustomer->e_ekspedisi_bayar == 'Dibayar Perusahaan') ? 'selected' : '' ?>>Dibayar Perusahaan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kategori Partner</label>
                                        <select disabled name="igroup" id="igroup" class="form-control input-sm select2" onchange="return cklevel();" data-placeholder="Pilih Kategori Partner">
                                            <?php foreach ($i_group as $igroup) : ?>
                                                <option value="<?php echo $igroup->i_supplier_group; ?>" <?= ($datacustomer->i_group_code == $igroup->i_supplier_group) ? 'selected' : '' ?>>
                                                    <?php echo $igroup->e_supplier_group_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Jenis Partner</label>
                                        <select disabled name="itypeindustry" class="form-control input-sm select2" data-placeholder="Pilih Jenis Partner">
                                            <?php foreach ($typeindustry as $itypeindustry) : ?>
                                                <option value="<?php echo $itypeindustry->i_type_industry; ?>" <?= ($datacustomer->i_type_industry == $itypeindustry->i_type_industry) ? 'selected' : '' ?>>
                                                    <?php echo $itypeindustry->e_type_industry_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Level Perusahaan</label>
                                        <select disabled name="ilevelcompany" id="ilevelcompany" class="form-control input-sm select2" onchange="getpusat(this.value);" disabled="true" data-placeholder="Level Perusahaan">
                                            <?php foreach ($levelcompany as $ilevelcompany) : ?>
                                                <option value="<?php echo $ilevelcompany->i_level; ?>" <?= ($datacustomer->i_level == $ilevelcompany->i_level) ? 'selected' : '' ?>>
                                                    <?php echo $ilevelcompany->e_level_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kepala Partner Group</label>
                                        <select disabled name="ikepalapusat" id="ikepalapusat" class="form-control input-sm select2" disabled data-placeholder="Kepala Partner Group">
                                            <option value="<?php echo $datacustomer->i_kepala_pusat; ?>" selected>
                                                <?php  ?><?= $datacustomer->e_provinsi ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kode Group Bayar</label>
                                        <select disabled name="i_kode_group_bayar" id="i_kode_group_bayar" class="form-control input-sm select2" data-placeholder="Pilih Kode Group Bayar">
                                            <?php foreach ($all_kode_group_bayar as $group_bayar) : ?>
                                                <option value="<?= $group_bayar->i_kode_group_bayar ?>" <?= ($datacustomer->i_kode_group_bayar == $group_bayar->i_kode_group_bayar) ? 'selected' : '' ?>>
                                                    <?= $group_bayar->e_kode_group_bayar_name ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Kode Brand</label>
                                        <select disabled name="id_brand[]" multiple id="id_brand" data-placeholder="Pilih Kode Brand" class="form-control input-sm select2">
                                            <?php foreach ($brandbarang as $row) : ?>
                                                <option value="<?= $row->id ?>" <?= ($datacustomer->id_brand == $row->id) ? 'selected' : '' ?>>
                                                    <?= $row->i_brand ?> - <?= $row->e_brand_name ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <?php if (@$f_jasa == 't') { ?>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Perusahaan ERP</label>
                                            <select disabled name="id_company_customer" id="id_company_customer" class="form-control input-sm select2" data-placeholder="Pilih Perusahaan ERP">
                                                <?php foreach ($list_company_erp->result() as $row) : ?>
                                                    <?php $is_selected = $row->id == @$datacustomer->id_company_customer ? 'selected' : ''; ?>
                                                    <option value="<?= $row->id ?>" <?= $is_selected ?>>
                                                        <?= $row->short ?> - <?= $row->name ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Status Pelanggan</label>
                                        <select disabled name="istatus" id="istatus" class="form-control input-sm select2" data-placeholder="Status Pelanggan">
                                            <?php foreach ($customerstatus as $row) : ?>
                                                <option value="<?= $row->id ?>" <?= ($datacustomer->id_customer_status == $row->id) ? 'selected' : '' ?>>
                                                    <?= $row->e_customer_status_name ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Payment Pelanggan</label>
                                        <select disabled name="ipayment" id="ipayment" class="form-control input-sm select2" data-placeholder="Status Pelanggan">
                                            <?php foreach ($payment as $row) : ?>
                                                <option value="<?= $row->id ?>" <?= ($datacustomer->id_customer_payment == $row->id) ? 'selected' : '' ?>>
                                                    <?= $row->e_pola_pembayaran_name ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="wizard-pane" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group row">
                                            <label class="col-md-3">Bagian Pembuat</label>
                                            <label class="col-md-3">Nomor Dokumen</label>
                                            <label class="col-md-2">Tanggal Dokumen</label>
                                            <label class="col-md-2">Salesman</label>
                                            <label class="col-md-2">Penentuan Stok</label>
                                            <div class="col-sm-3">
                                                <select disabled name="ibagian" id="ibagian" class="form-control select2" required="">
                                                    <?php if ($bagian) {
                                                        foreach ($bagian as $row) : ?>
                                                            <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                                                <?= $row->e_bagian_name; ?>
                                                            </option>
                                                    <?php endforeach;
                                                    } ?>
                                                </select>
                                                <input disabled type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <input disabled type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                                    <input disabled type="hidden" name="idocumentold" id="i_spbold" value="<?= $data->i_document; ?>">
                                                    <input disabled type="text" name="idocument" id="i_spb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                                    <span class="input-group-addon">
                                                        <input disabled type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                                    </span>
                                                </div>
                                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                            </div>
                                            <div class="col-sm-2">
                                                <input disabled type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                                            </div>
                                            <div class="col-sm-2">
                                                <select disabled name="isales" id="isales" class="form-control select2" required="">
                                                    <?php if ($salesman) {
                                                        foreach ($salesman as $row) : ?>
                                                            <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_salesman) { ?> selected <?php } ?>>
                                                                <?= $row->e_sales . ' (' . $row->i_sales . ')'; ?>
                                                            </option>
                                                    <?php endforeach;
                                                    } ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="toggle-button-cover">
                                                    <div class="button-cover">
                                                        <div class="button b2" id="button-10">
                                                            <input disabled type="checkbox" class="checkbox" name="f_spb_stockdaerah" <?= ($data->f_spb_stockdaerah == 't') ? "checked" : ""; ?>>
                                                            <div class="knobs">
                                                                <span>Stok Pusat</span>
                                                            </div>
                                                            <div class="layer"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-3">Nomor Referensi</label>
                                            <label class="col-md-3">Jenis Barang</label>
                                            <label class="col-md-6">Keterangan</label>
                                            <div class="col-sm-3">
                                                <input disabled type="hidden" id="ndiskon1" name="ndiskon1" class="form-control" readonly value="<?= $data->v_customer_discount; ?>">
                                                <input disabled type="hidden" id="ndiskon2" name="ndiskon2" class="form-control" readonly value="<?= $data->v_customer_discount2; ?>">
                                                <input disabled type="hidden" id="ndiskon3" name="ndiskon3" class="form-control" readonly value="<?= $data->v_customer_discount3; ?>">
                                                <input disabled type="text" id="ireferensi" name="ireferensi" class="form-control input-sm" onkeyup="gede(this);" maxlength="20" placeholder="No Referensi Pelanggan" value="<?= $data->i_referensi; ?>">
                                            </div>
                                            <div class="col-sm-3">
                                                <select disabled name="id_jenis_barang_keluar" id="id_jenis_barang_keluar" class="form-control select2" onchange="clear_table();">
                                                    <?php if ($jenisbarang->num_rows() > 0) {
                                                        foreach ($jenisbarang->result() as $row) : ?>
                                                            <option value="<?= $row->id; ?>" <?php if ($data->id_jenis_barang_keluar == $row->id) { ?> selected <?php } ?>>
                                                                <?= $row->e_jenis_name; ?>
                                                            </option>
                                                    <?php endforeach;
                                                    } ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-6">
                                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <!-- <div class="form-group"> -->
                                        <span class="notekode"><b>Note : </b></span><br>
                                        <span class="notekode">* Harga barang jadi yang digunakan adalah harga exclude.</span><br>
                                        <span class="notekode">* Harga sesuai dengan yang di master harga jual barang jadi dan sesuai kelompok harga barang distributornya!</span><br>
                                        <span class="notekode">* Tanggal Berlaku master harga jual barang jadi sesuai tanggal dokumen.</span><br>
                                        <span class="notekode">* Area bisa disesuaikan dengan pelanggan yang ada areanya!</span>
                                        <!-- </div> -->
                                    </div>
                                    <?php $i = 0;
                                    if ($datadetail) { ?>
                                        <div class="col-md-12" id="detail">
                                            <h3 class="box-title m-b-0">Detail Barang</h3>
                                            <div class="m-b-0">
                                                <div class="form-group row">
                                                    <label class="col-md-5">Kategori Barang</label>
                                                    <label class="col-md-6">Jenis Barang</label>
                                                    <label class="col-md-1"></label>
                                                    <div class="col-sm-5">
                                                        <select disabled class="form-control select2" name="ikategori" id="ikategori">
                                                            <option value="all">Semua Kategori</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <select disabled class="form-control select2" name="ijenis" id="ijenis">
                                                            <option value="all">Semua Jenis</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <button type="button" id="addrow" hidden class="btn btn-info btn-sm"><i class="fa fa-plus mr-2"></i>Item</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center" width="3%">No</th>
                                                            <!-- <th class="text-center" width="30%;">Barang</th> -->
                                                            <th class="text-center">Qty</th>
                                                            <th class="text-center">Harga</th>
                                                            <th class="text-center">Disc 123 (%)</th>
                                                            <th class="text-center">Disc (Rp.)</th>
                                                            <th class="text-center" width="12%">Total</th>
                                                            <th class="text-center">Keterangan</th>
                                                            <th class="text-center" width="3%">Act</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if ($datadetail->num_rows() > 0) {
                                                            foreach ($datadetail->result() as $key) {
                                                                $i++;
                                                                $total = $key->v_price * $key->n_quantity; ?>
                                                                <tr class="tr<?= $i; ?>">
                                                                    <td rowspan="2" class="text-center no">
                                                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                                    </td>
                                                                    <td colspan="6">
                                                                        <select disabled data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control input-sm" name="idproduct<?= $i; ?>" onchange="getproduct(<?= $i; ?>);">
                                                                            <option value="<?= $key->id_product; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                                                        </select>
                                                                    </td>

                                                                    <td rowspan="2" class="text-center"><button data-delete="<?= $i; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                                                </tr>
                                                                <tr class="tr<?= $i; ?>">
                                                                    <td><input disabled type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity; ?>" onkeyup="angkahungkul(this); hitungtotal();"> <input disabled type="hidden" readonly class="form-control input-sm text-right" name="fc<?= $i; ?>" id="fc<?= $i; ?>" value="<?= $key->fc; ?>" /></td>
                                                                    <td><input disabled type="text" class="form-control input-sm text-right" name="vharga<?= $i; ?>" id="vharga<?= $i; ?>" value="<?= number_format($key->v_price); ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);" /></td>
                                                                    <td>
                                                                        <div class="row">
                                                                            <div class="col-sm-4 pudding">
                                                                                <input disabled type="text" class="form-control input-sm text-right" placeholder="%1" name="ndisc1<?= $i; ?>" id="ndisc1<?= $i; ?>" value="<?= $key->n_diskon1; ?>" />
                                                                                <input disabled type="hidden" readonly class="form-control input-sm text-right" name="vdisc1<?= $i; ?>" id="vdisc1<?= $i; ?>" value="<?= $key->v_diskon1; ?>" />
                                                                            </div>
                                                                            <div class="col-sm-4 pudding">
                                                                                <input disabled type="text" class="form-control input-sm text-right" placeholder="%2" name="ndisc2<?= $i; ?>" id="ndisc2<?= $i; ?>" value="<?= $key->n_diskon2; ?>" />
                                                                                <input disabled type="hidden" readonly class="form-control input-sm text-right" name="vdisc2<?= $i; ?>" id="vdisc2<?= $i; ?>" value="<?= $key->v_diskon2; ?>" />
                                                                            </div>
                                                                            <div class="col-sm-4 pudding">
                                                                                <input disabled type="text" class="form-control input-sm text-right" placeholder="%3" name="ndisc3<?= $i; ?>" id="ndisc3<?= $i; ?>" value="<?= $key->n_diskon3; ?>" />
                                                                                <input disabled type="hidden" readonly class="form-control input-sm text-right" name="vdisc3<?= $i; ?>" id="vdisc3<?= $i; ?>" value="<?= $key->v_diskon3; ?>" />
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td><input disabled type="text" class="form-control input-sm text-right" name="vdiscount<?= $i; ?>" id="vdiscount<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($key->v_diskon_tambahan); ?>" onkeyup="angkahungkul(this); hitungtotal(); reformat(this);" /></td>
                                                                    <td><input disabled type="text" readonly class="form-control input-sm text-right" name="vtotal<?= $i; ?>" id="vtotal<?= $i; ?>" value="<?= number_format($total); ?>" /><input disabled type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon<?= $i; ?>" id="vtotaldiskon<?= $i; ?>" value="<?= $key->v_diskon_total; ?>" /></td>
                                                                    <td><input disabled type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
                                                                </tr>
                                                        <?php }
                                                        } ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td class="text-right" colspan="5">Total :</td>
                                                            <td><input disabled type="text" id="nkotor" name="nkotor" class="form-control input-sm text-right" value="<?= number_format($data->v_kotor); ?>" readonly></td>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right" colspan="5">Diskon :</td>
                                                            <td><input disabled type="text" id="ndiskontotal" name="ndiskontotal" class="form-control input-sm text-right" readonly value="<?= number_format($data->v_diskon); ?>"></td>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right" colspan="5">DPP :</td>
                                                            <td><input disabled type="text" id="vdpp" name="vdpp" class="form-control input-sm text-right" value="<?= number_format($data->v_dpp); ?>" readonly></td>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                        <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                                                            <td class="text-right" colspan="5">PPN (<span id="xppn"><?= number_format($data->n_ppn); ?></span>%) :</td>
                                                            <td>
                                                                <input disabled type="text" id="vppn" name="vppn" class="form-control input-sm text-right" value="<?= number_format($data->v_ppn); ?>" readonly>
                                                                <input disabled type="hidden" id="nppn" name="nppn" class="form-control input-sm text-right" value="<?= number_format($data->n_ppn); ?>" readonly>
                                                            </td>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right" colspan="5">Grand Total :</td>
                                                            <td><input disabled type="text" id="nbersih" name="nbersih" class="form-control input-sm text-right" value="<?= number_format($data->v_bersih); ?>" readonly></td>
                                                            <td colspan="2"></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <footer>
                                            <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                                        </footer>
                                    <?php } ?>
                                    <input disabled type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <form role="form">
                <div class="row setup-content" id="step-1">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-2">Kode Customer</label>
                            <label class="col-md-4">Nama Customer</label>
                            <label class="col-md-6">Alamat</label>
                            <div class="col-sm-2">
                                <input type="hidden" name="idcustomer" id="idcustomer" class="form-control" value="<?= $datacustomer->id ?>">
                                <input type="hidden" name="icustomerold" id="icustomerold" value="<?= $datacustomer->i_customer; ?>">
                                <input type="text" readonly name="icustomer" id="icustomer" class="form-control" autocomplete="off" required="" maxlength="20" onkeyup="gede(this);clearcode(this)" value="<?= $datacustomer->i_customer; ?>">
                                <span id="cek" hidden="true">
                                    <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                                </span>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" readonly name="ecustomername" class="form-control" required="" value="<?= $datacustomer->e_customer_name; ?>" onkeyup="gede(this);clearname(this);">
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" readonly onkeyup="ceklis();" name="ecustomeraddress" id="ecustomeraddress" class="form-control"><?= $datacustomer->e_customer_address; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Alamat Kirim <input type="checkbox" disabled class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan1"> (Ceklis apabila sama dengan alamat utama)</label>
                            <label class="col-md-6">Alamat Penagihan <input type="checkbox" disabled class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan2"> (Ceklis apabila sama dengan alamat utama)</label></label>
                            <div class="col-sm-6">
                                <textarea type="text" readonly onkeyup="ceklis();" name="e_shipping_address" id="e_shipping_address" class="form-control" placeholder="Alamat Kirim"><?= $datacustomer->e_shipping_address; ?></textarea>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" readonly onkeyup="ceklis();" name="e_billing_address" id="e_billing_address" class="form-control" placeholder="Alamat Penagihan"><?= $datacustomer->e_billing_address; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Area</label>
                            <label class="col-md-3">Kota</label>
                            <label class="col-md-1">Kode Pos</label>
                            <label class="col-md-2">Telepon</label>
                            <label class="col-md-2">FAX</label>
                            <div class="col-sm-3">
                                <select name="iarea" disabled id="iarea" class="form-control select2" onchange="return getcity(this.value);">
                                    <option value="">Pilih Area</option>
                                    <?php foreach ($area as $row) { ?>
                                        <?php if ($row->id_area == $datacustomer->id_area) { ?>
                                            <option value="<?= $row->id_area; ?>" selected><?= $row->e_area; ?></option>
                                        <?php } else { ?>
                                            <option value="<?= $row->id_area; ?>"><?= $row->e_area; ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="ecity" disabled id="ecity" class="form-control select2">
                                    <option value="">Pilih Kota</option>
                                    <?php foreach ($city as $row) { ?>
                                        <?php if ($row->id == $datacustomer->id_city) { ?>
                                            <option value="<?= $row->id; ?>" selected><?= $row->e_city_name; ?></option>
                                        <?php } else { ?>
                                            <option value="<?= $row->id; ?>"><?= $row->e_city_name; ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-1">
                                <input type="text" readonly name="epostalcode" class="form-control" maxlength="5" onkeypress="return angka(event)" value="<?= $datacustomer->e_customer_postalcode ?>">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly name="ecustomerphone" class="form-control" onkeypress="return angka(event)" maxlength="20" value="<?= $datacustomer->e_customer_phone; ?>">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly name="ecustomerfax" class="form-control" maxlength="20" value="<?= $datacustomer->e_customer_fax; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Contact Person </label>
                            <label class="col-md-1">Konsinyasi</label>
                            <label class="col-md-2">TOP</label>
                            <label class="col-md-1">Discount 1</label>
                            <label class="col-md-1">Discount 2</label>
                            <label class="col-md-1">Discount 3</label>
                            <label class="col-md-3">Kode Harga</label>
                            <div class="col-sm-3">
                                <input type="text" readonly name="ecustomercontact" class="form-control" value="<?= $datacustomer->e_customer_contact; ?>">
                            </div>
                            <div class="col-sm-1">
                                <?php $check = $datacustomer->f_customer_konsinyasi;
                                if ($check == 't') {
                                    echo "<input type=checkbox disabled checked=checked name=fcustomerkonsinyasi>";
                                } else {
                                    echo "<input type=checkbox disabled name=fcustomerkonsinyasi>";
                                }
                                ?>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly name="ncustomertop" class="form-control" value="<?= $datacustomer->n_customer_toplength; ?>">
                            </div>
                            <div class="col-sm-1">
                                <input type="text" readonly name="ncustomerdiscount1" class="form-control" value="<?= $datacustomer->v_customer_discount; ?>">
                            </div>
                            <div class="col-sm-1">
                                <input type="text" readonly name="ncustomerdiscount2" class="form-control" value="<?= $datacustomer->v_customer_discount2; ?>">
                            </div>
                            <div class="col-sm-1">
                                <input type="text" readonly name="ncustomerdiscount3" class="form-control" value="<?= $datacustomer->v_customer_discount3; ?>">
                            </div>
                            <div class="col-sm-3">
                                <select name="iharga" id="iharga" disabled class="form-control select2">
                                    <option value="">Pilih Harga</option>
                                    <?php foreach ($harga as $row) { ?>
                                        <?php if ($row->id == $datacustomer->id_harga_kode) { ?>
                                            <option value="<?= $row->id; ?>" selected><?= $row->e_harga; ?></option>
                                        <?php } else { ?>
                                            <option value="<?= $row->id; ?>"><?= $row->e_harga; ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-4">
                                <label>No. KTP (NIK)</label>
                                <input type="text" readonly name="i_nik" id="i_nik" class="form-control input-sm" value="<?= $datacustomer->i_nik ?>" required placeholder="No KTP">
                            </div>
                            <div class="col-sm-4">
                                <label>Nama Di KTP</label>
                                <input type="text" readonly name="e_nik_name" id="e_nik_name" class="form-control input-sm" value="<?= $datacustomer->e_nik_name ?>" required placeholder="Nama KTP">
                            </div>
                            <div class="col-sm-4">
                                <label>Alamat Di KTP</label>
                                <textarea type="text" readonly name="e_nik_alamat" id="e_nik_alamat" class="form-control input-sm" required placeholder="Alamat di KTP"><?= $datacustomer->e_nik_alamat ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-1">PKP</label>
                            <label class="col-md-2">NPWP</label>
                            <label class="col-md-2">IDTKU</label>
                            <label class="col-md-3">Nama NPWP</label>
                            <label class="col-md-4">Alamat NPWP</label>
                            <div class="col-sm-1">
                                <?php $check = $datacustomer->f_pkp;
                                if ($check == 't') {
                                    echo "<input type=checkbox checked=checked disabled name=fcustomerpkp id=fcustomerpkp onclick=wajibnpwp(this.value);>";
                                } else {
                                    echo "<input type=checkbox name=fcustomerpkp disabled id=fcustomerpkp onclick=wajibnpwp(this.value);>";
                                }
                                ?>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly name="icustomernpwp" id="icustomernpwp" class="form-control" value="<?= $datacustomer->i_customer_npwp ?>">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly name="id_customer_idtku" onkeyup="angkahungkul(this);" id="id_customer_idtku" class="form-control" maxlength="22" required value="<?= $datacustomer->id_customer_idtku ?>" placeholder="IDTKU">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly name="ecustomernpwpname" id="ecustomernpwpname" class="form-control" onkeypress="return huruf(event)" value="<?= $datacustomer->e_customer_npwp ?>">
                            </div>
                            <div class="col-sm-4">
                                <textarea type="text" readonly name="icustomerpwpaddress" id="icustomerpwpaddress" class="form-control"><?= $datacustomer->i_customer_npwp_address ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Bank</label>
                            <label class="col-md-3">Nomor Rekening </label>
                            <label class="col-md-4">Nama Rekening</label>
                            <div class="col-sm-3">
                                <select name="ibank" disabled id="ibank" class="form-control select2">
                                    <option value="">Pilih Bank</option>
                                    <?php foreach ($bank as $row) { ?>
                                        <?php if ($row->i_bank == $datacustomer->i_bank) { ?>
                                            <option value="<?= $row->i_bank; ?>" selected><?= $row->e_bank_name; ?></option>
                                        <?php } else { ?>
                                            <option value="<?= $row->i_bank; ?>"><?= $row->e_bank_name; ?></option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="inorekening" readonly id="inorekening" class="form-control" value="<?= $datacustomer->i_no_rekening ?>">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" name="enamarekening" readonly id="enamarekening" class="form-control" value="<?= $datacustomer->e_nama_rekening ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Kategori Partner</label>
                            <label class="col-md-3">Jenis Partner</label>
                            <label class="col-md-3">Level Perusahaan</label>
                            <label class="col-md-3">Kepala Partner Group</label>
                            <div class="col-sm-3">
                                <select name="igroup" disabled id="igroup" class="form-control select2">
                                    <?php foreach ($customergroup as $igroup): ?>
                                        <option value="<?php echo $igroup->i_supplier_group; ?>"
                                            <?php if ($igroup->i_supplier_group == $datacustomer->i_group_code) { ?> selected="selected" <?php } ?>>
                                            <?php echo $igroup->e_supplier_group_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="itypeindustry" disabled id="itypeindustry" class="form-control select2">
                                    <?php foreach ($typeindustry as $itypeindustry): ?>
                                        <option value="<?php echo $itypeindustry->i_type_industry; ?>"
                                            <?php if ($itypeindustry->i_type_industry == $datacustomer->i_type_industry) { ?> selected="selected" <?php } ?>>
                                            <?php echo $itypeindustry->e_type_industry_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="ilevelcompany" disabled id="ilevelcompany" class="form-control select2">
                                    <?php foreach ($levelcompany as $ilevelcompany): ?>
                                        <option value="<?php echo $ilevelcompany->i_level; ?>" <?php if ($ilevelcompany->i_level == $datacustomer->i_level) { ?> selected="selected" <?php } ?>>
                                            <?php echo $ilevelcompany->e_level_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <?php if ($datacustomer->i_level == 'PLV00') { ?>
                                    <select disabled name="ikepalapusat" disabled id="ikepalapusat" class="form-control select2">
                                    </select>
                                <? } else { ?>
                                    <select name="ikepalapusat" disabled id="ikepalapusat" class="form-control select2">
                                        <!--  <option value="<?= $datacustomer->i_kepala_pusat ?>"><?= $datacustomer->i_pusat; ?></option> -->
                                        <?php foreach ($kepalapusat as $row): ?>
                                            <?php if ($row->i_kepala_pusat == $datacustomer->i_kepala_pusat) { ?>
                                                <option value="<?= $row->i_kepala_pusat; ?>" selected><?= $row->e_pusat; ?></option>
                                            <?php } else { ?>
                                                <option value="<?= $row->i_kepala_pusat; ?>"><?= $row->e_pusat; ?></option>
                                            <?php } ?>

                                        <?php endforeach; ?>
                                    </select>
                                <? } ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Tanggal Survey Toko</label>
                            <label class="col-md-3">Kode Group Bayar</label>
                            <label class="col-md-3">Kode Brand</label>
                            <label class="col-md-3"></label>
                            <div class="col-md-3">
                                <input type="text" required readonly name="d_survey" id="d_survey" class="form-control input-sm date" value="<?= (strlen($datacustomer->d_survey) > 0) ? formatdmY($datacustomer->d_survey) : ''; ?>" placeholder="Tanggal Survey Toko">
                            </div>
                            <div class="col-sm-3">
                                <select name="i_kode_group_bayar" disabled id="i_kode_group_bayar" class="form-control input-sm select2">
                                    <option value="">Pilih Kode Group Bayar</option>
                                    <?php foreach ($all_kode_group_bayar as $group_bayar) : ?>
                                        <?php $is_selected = ($group_bayar->i_kode_group_bayar == $datacustomer->i_kode_group_bayar) ? 'selected' : ''; ?>
                                        <option value="<?= $group_bayar->i_kode_group_bayar ?>" <?= $is_selected ?>>
                                            <?= $group_bayar->e_kode_group_bayar_name ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="id_brand[]" disabled multiple id="id_brand" class="form-control input-sm select2">
                                    <option value="">Pilih Kode Group Bayar</option>
                                    <?php foreach ($brandbarang as $row) : ?>
                                        <?php $is_selected = (in_array($row->id, json_decode($datacustomer->id_brand))) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id ?>" <?= $is_selected ?>>
                                            <?= $row->i_brand ?> - <?= $row->e_brand_name ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-offset-8 col-sm-5">
                                <button type="button" class="btn btn-success nextBtn btn-rounded btn-sm" onclick="return validasi();"> <i class="fa fa-save"></i>&nbsp;&nbsp;Selanjutnya</button>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #8B0000"><b>NOTE :</b></span><br>
                                    <span style="color: #8B0000">* Standar Kode terdiri dari 5 (lima) kombinasi huruf dan angka</span><br>
                                    <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama </span><br>
                                    <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya</span><br><br>
                                    <span style="color: #8B0000"><b>* Contoh : AA001, AA002, dst</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row setup-content" id="step-2">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-2">Salesman</label>
                            <label class="col-md-2">Penentuan Stok</label>
                            <div class="col-sm-3">
                                <select name="ibagian" disabled id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="idocumentold" id="i_spbold" value="<?= $data->i_document; ?>">
                                    <input type="text" readonly name="idocument" id="i_spb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                    <span class="input-group-addon">
                                        <input type="checkbox" disabled id="ceklis" aria-label="Checkbox for following text input">
                                    </span>
                                </div>
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" readonly id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                            </div>
                            <div class="col-sm-2">
                                <select name="isales" id="isales" disabled class="form-control select2" required="">
                                    <?php if ($salesman) {
                                        foreach ($salesman as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_salesman) { ?> selected <?php } ?>>
                                                <?= $row->e_sales . ' (' . $row->i_sales . ')'; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                            <input type="checkbox" disabled class="checkbox" name="f_spb_stockdaerah" <?= ($data->f_spb_stockdaerah == 't') ? "checked" : ""; ?>>
                                            <div class="knobs">
                                                <span>Stok Pusat</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-3">Jenis Barang</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-3">
                                <input type="hidden" id="ndiskon1" name="ndiskon1" class="form-control" readonly value="<?= $data->v_customer_discount; ?>">
                                <input type="hidden" id="ndiskon2" name="ndiskon2" class="form-control" readonly value="<?= $data->v_customer_discount2; ?>">
                                <input type="hidden" id="ndiskon3" name="ndiskon3" class="form-control" readonly value="<?= $data->v_customer_discount3; ?>">
                                <input type="text" readonly id="ireferensi" name="ireferensi" class="form-control input-sm" onkeyup="gede(this);" maxlength="20" placeholder="No Referensi Pelanggan" value="<?= $data->i_referensi; ?>">
                            </div>
                            <div class="col-sm-3">
                                <select name="id_jenis_barang_keluar" disabled id="id_jenis_barang_keluar" class="form-control select2" onchange="clear_table();">
                                    <?php if ($jenisbarang->num_rows() > 0) {
                                        foreach ($jenisbarang->result() as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?php if ($data->id_jenis_barang_keluar == $row->id) { ?> selected <?php } ?>>
                                                <?= $row->e_jenis_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <textarea id="eremarkh" readonly name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <!-- <div class="form-group"> -->
                        <span class="notekode"><b>Note : </b></span><br>
                        <span class="notekode">* Harga barang jadi yang digunakan adalah harga exclude.</span><br>
                        <span class="notekode">* Harga sesuai dengan yang di master harga jual barang jadi dan sesuai kelompok harga barang distributornya!</span><br>
                        <span class="notekode">* Tanggal Berlaku master harga jual barang jadi sesuai tanggal dokumen.</span><br>
                        <span class="notekode">* Area bisa disesuaikan dengan pelanggan yang ada areanya!</span>
                        <!-- </div> -->
                    </div>
                    <?php $i = 0;
                    if ($datadetail) { ?>
                        <div class="col-md-12" id="detail">
                            <h3 class="box-title m-b-0">Detail Barang</h3>
                            <div class="table-responsive">
                                <table id="tabledatay" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center" width="3%">No</th>
                                            <th class="text-center">Kode</th>
                                            <th class="text-center">Nama Barang</th>
                                            <th class="text-center">Warna</th>
                                            <th class="text-center">Size</th>
                                            <th class="text-center">Qty SPB</th>
                                            <th class="text-center">Qty SJ</th>
                                            <th class="text-center">Harga</th>
                                            <th class="text-center">Disc 1(%)</th>
                                            <th class="text-center">Disc 2(%)</th>
                                            <th class="text-center">Disc 3(%)</th>
                                            <th class="text-center">Disc (Rp.)</th>
                                            <th class="text-center">Total</th>
                                            <th class="text-center">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="font12">
                                        <?php foreach ($datadetail as $key) {
                                            $i++; ?>
                                            <tr>
                                                <td class="text-center">
                                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                </td>
                                                <td><?= $key->i_product_base; ?> <input type="hidden" name="i_product_base<?= $i; ?>" id="i_product_base<?= $i; ?>" value="<?= $key->i_product_base; ?>"> </td>
                                                <td><?= $key->e_product_basename; ?></td>
                                                <td><?= $key->e_color_name; ?></td>
                                                <td><?= $key->e_size_remark; ?></td>
                                                <td class="text-right">
                                                    <?= $key->n_quantity; ?>
                                                    <input type="hidden" name="qty<?= $i; ?>" id="qty<?= $i; ?>" value="<?= $key->n_quantity; ?>">
                                                    <input type="hidden" name="fc<?= $i; ?>" id="fc<?= $i; ?>" value="<?= $key->fc; ?>">
                                                </td>
                                                <td class="text-right">
                                                    <?= $key->n_quantity_sj; ?>
                                                </td>
                                                <td class="text-right"><?= number_format($key->v_price); ?></td>
                                                <td class="text-right"><?= $key->n_diskon1; ?></td>
                                                <td class="text-right"><?= $key->n_diskon2; ?></td>
                                                <td class="text-right"><?= $key->n_diskon3; ?></td>
                                                <td class="text-right"><?= number_format($key->v_diskon_tambahan); ?></td>
                                                <td class="text-right"><?= number_format($key->v_total); ?></td>
                                                <td><?= $key->e_remark; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot class="bold">
                                        <tr>
                                            <th class="text-right" colspan="11">Total :</th>
                                            <th class="text-right"><?= number_format($data->v_kotor); ?></th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th class="text-right" colspan="11">Diskon :</th>
                                            <th class="text-right"><?= number_format($data->v_diskon); ?></th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th class="text-right" colspan="11">DPP :</th>
                                            <th class="text-right"><?= number_format($data->v_dpp); ?></th>
                                            <th></th>
                                        </tr>
                                        <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                                            <th class="text-right" colspan="11">PPN (<?= number_format($data->n_ppn); ?>%) :</th>
                                            <th class="text-right"><?= number_format($data->v_ppn); ?></th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th class="text-right" colspan="11">Grand Total :</th>
                                            <th class="text-right"><b><?= number_format($data->v_bersih); ?></b></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    <?php } else { ?>
                        <footer>
                            <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                        </footer>
                    <?php } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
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
                this.searchLayer = '';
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
                    draggable: false,
                }).addTo(this.markerLayer);
                this.map.panTo(new L.LatLng(this.lat_long[0], this.lat_long[1]));
                mark.on("dragend", (event) => {
                    setLatLngDragged(event, this.map);
                });
            }
            newMarker(latLng) {
                this.markerLayer.clearLayers();

                let mark = L.marker(latLng, {
                    draggable: false,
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
            dragging: false,
            scrollWheelZoom: false,
            zoomControl: false
        });
        const map = new Map(leaflet, lat_long);
        map.init;
        /* leaflet.on("click", async (e) => {
            map.newMarker([e.latlng.lat, e.latlng.lng]);
            fetchDetail(e.latlng);
        }); */

        $(`#ilatitude, #ilongitude`).on('input', (e) => {
            fetchDetailForward(map);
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

    $("form").submit(function(event) {
        event.preventDefault();
        /* $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("textarea").attr("disabled", true);
        $("#submit").attr("disabled", true); */
        $(".wizard-finish").attr("disabled", true);
    });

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
                /* $('#validation').formValidation({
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
                }); */

                // 🔹 Karena tombol muncul setelah wizard di-render, ubah teks pakai timeout kecil
                setTimeout(function() {
                    let button = `<button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali ke <?= $title_list ?></button>`;
                    $('.wizard-finish').hide();
                    $('.wizard-buttons').append(button);
                    // Ubah label dan style tombol
                    $('.wizard-next').html('<i class="fa fa-arrow-circle-right mr-2"></i>Selanjutnya').addClass('btn-info btn-sm text-white');
                    $('.wizard-back').html('<i class="fa fa-arrow-circle-left mr-2"></i>Kembali').addClass('btn-secondary btn-sm text-dark');
                    $('.wizard-finish').html('<i class="fa fa-save mr-2"></i>Approve ✅').addClass('btn-success btn-sm text-white');
                }, 100);
            },
            /* validator: function() {
                var fv = $('#validation').data('formValidation');
                var $this = $(this);
                // Validate the container
                fv.validateContainer($this);
                var isValidStep = fv.isValidContainer($this);
                if (isValidStep === false || isValidStep === null) {
                    return false;
                }
                return true;
            }, */
            onFinish: function() {
                /* $(".wizard-finish").click(function() {
                    approve();
                }) */
                /* $('#validation').submit(); */
            },
        });
    });

    /* STEP SPB */
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        // $('#i_spb').mask('SSS-0000-0000S');
        /* $('#iarea').select2();
        $('#iharga').select2();
        $('#ibank').select2();
        $('#igroup').select2();
        $('#itypeindustry').select2();
        $('#ilevelcompany').select2();
        $('#ikepalapusat').select2();
        $('#ecity').select2(); */
        $('#id_jenis_barang_keluar').select2();
        $('#ibagian').select2();
        /* $('#i_kode_group_bayar').select2(); */
        $('#id_brand').select2();

        /*----------  Ganti Barang Pas Edit  ----------*/
        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama Barang',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            ikategori: $('#ikategori').val(),
                            ijenis: $('#ijenis').val(),
                            ibagian: $('#ibagian').val(),
                            idharga: $('#iharga').val(),
                            id_jenis_barang_keluar: $('#id_jenis_barang_keluar').val(),
                            id_brand: $('#id_brand').val(),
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
            })
        }

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        let idcustomer = $('#idcustomer').val();
        let id = $('#id').val();
        if ((idcustomer == '' || idcustomer == null) && (id == '' || id == null)) {
            number();
        }
        if ('<?= $this->session->userdata('f_plus_ppn') ?>' == 't') {
            set_ppn();
        }

        /*----------  Cari Salesman  ----------*/
        $('#isales').select2({
            placeholder: 'Pilih Salesman By Customer',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/salesman'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        'icustomer': $('#icustomer').val()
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


        /*----------  Cari Kategori Barang Sesuai Bagiannya  ----------*/
        $('#ikategori').select2({
            placeholder: 'Pilih Kategori',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/kelompok'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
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
            $('#ijenis').val('');
            $('#ijenis').html('');
        });

        /*----------  Cari Jenis Barang Sesuai Bagian dan Kategorinya  ----------*/
        $('#ijenis').select2({
            placeholder: 'Pilih Jenis',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/jenis'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ikategori: $('#ikategori').val(),
                        ibagian: $('#ibagian').val(),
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
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
        number();
        if ('<?= $this->session->userdata('f_plus_ppn') ?>' == 't') {
            set_ppn();
        }
        clear_table();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'idcustomer': $('#icustomer').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_spb').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  RUNNING PPN  ----------*/
    function set_ppn() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
            },
            url: '<?= base_url($folder . '/cform/get_ppn'); ?>',
            dataType: "json",
            success: function(data) {
                $('#nppn').val(data);
                $('#xppn').text(data);
                hitungtotal();
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    /* $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    }); */

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    /* $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    }); */

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    /* $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    }); */

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#i_spb").attr("readonly", false);
        } else {
            $("#i_spb").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/
    $("#i_spb").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /*----------  TAMBAH ITEM SPBD  ----------*/
    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatay tbody tr .no').length;
        var newRow = $("<tr class='tr" + i + "'>");
        var newRiw = $("<tr class='tr" + i + "'>");
        var closeRow = $("</tr>");
        var cols = "";
        cols += `<td rowspan="2" class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>`;
        cols += `<td colspan="6"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" onchange="getproduct(${i});"></select></td>`;
        /* cols += `<td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"></td>`;
        cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vharga${i}" id="vharga${i}" value="0"/></td>`;
        cols += `<td>
                    <div class="row">
                        <div class="col-sm-4 pudding">
                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%1" name="ndisc1${i}" id="ndisc1${i}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1${i}" id="vdisc1${i}"/>
                        </div>
                        <div class="col-sm-4 pudding">
                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%2" name="ndisc2${i}" id="ndisc2${i}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2${i}" id="vdisc2${i}"/>
                        </div>
                        <div class="col-sm-4 pudding">
                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%3" name="ndisc3${i}" id="ndisc3${i}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3${i}" id="vdisc3${i}"/>
                        </div>
                    </div>
                </td>`;
        cols += `<td><input type="text" class="form-control input-sm text-right" name="vdiscount${i}" id="vdiscount${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal(); reformat(this);"/></td>`;
        cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vtotal${i}" id="vtotal${i}" value="0"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon${i}" id="vtotaldiskon${i}" value="0"/></td>`;
        cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/></td>`;*/
        cols += `<td rowspan="2" class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        cols += `</tr>`;
        newRow.append(cols);
        $("#tabledatay").append(newRow);
        $("#tabledatay").append(closeRow);
        cols += `<tr>`;
        cols += `<td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"></td>`;
        cols += `<td><input type="text" class="form-control input-sm text-right" name="vharga${i}" id="vharga${i}" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);hitungtotal();"/></td>`;
        cols += `<td>
                    <div class="row">
                        <div class="col-sm-4 pudding">
                            <input type="text" class="form-control input-sm text-right" placeholder="%1" name="ndisc1${i}" id="ndisc1${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();" />
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1${i}" id="vdisc1${i}"/>
                        </div>
                        <div class="col-sm-4 pudding">
                            <input type="text" class="form-control input-sm text-right" placeholder="%2" name="ndisc2${i}" id="ndisc2${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2${i}" id="vdisc2${i}"/>
                        </div>
                        <div class="col-sm-4 pudding">
                            <input type="text" class="form-control input-sm text-right" placeholder="%3" name="ndisc3${i}" id="ndisc3${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3${i}" id="vdisc3${i}"/>
                        </div>
                    </div>
                </td>`;
        cols += `<td><input type="text" class="form-control input-sm text-right" name="vdiscount${i}" id="vdiscount${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal(); reformat(this);"/></td>`;
        cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vtotal${i}" id="vtotal${i}" value="0"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon${i}" id="vtotaldiskon${i}" value="0"/></td>`;
        cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/></td>`;
        newRiw.append(cols);
        $("#tabledatay").append(newRiw);
        $("#tabledatay").append(closeRow);
        // $("#tabledatay").append(newRiw);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ikategori: $('#ikategori').val(),
                        ijenis: $('#ijenis').val(),
                        ibagian: $('#ibagian').val(),
                        idharga: $('#iharga').val(),
                        id_jenis_barang_keluar: $('#id_jenis_barang_keluar').val(),
                        id_brand: $('#id_brand').val(),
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
        i++;
    });

    /*----------  GET DETAIL PRODUCT  ----------*/
    function getproduct(id) {
        $.ajax({
            type: "post",
            data: {
                'idproduct': $('#idproduct' + id).val(),
                'idharga': $('#iharga').val(),
                'ddocument': $('#ddocument').val(),
                'idcustomer': $('#icustomer').val(),
                'id_jenis_barang_keluar': $('#id_jenis_barang_keluar').val(),
            },
            url: '<?= base_url($folder . '/cform/getproduct'); ?>',
            dataType: "json",
            success: function(data) {
                if (parseInt(data.length) < 1) {
                    swal('Maaf :(', 'Harga Barang Jadi Periode ' + $('#ddocument').val() + ' Masih Kosong, Silahkan Input di Master Harga Jual Barang Jadi!', 'error');
                    $('#idproduct' + id).html('');
                    $('#idproduct' + id).val('');
                    return false;
                }
                if (typeof data[0] != 'undefined') {
                    ada = false;
                    for (var i = 1; i <= $('#jml').val(); i++) {
                        if (($('#idproduct' + id).val() == $('#idproduct' + i).val()) && (i != id)) {
                            swal("kode : " + data[0].i_product_base + " sudah ada !!!!!");
                            ada = true;
                            break;
                        } else {
                            ada = false;
                        }
                    }
                    if (!ada) {
                        $('#vharga' + id).val(formatcemua(data[0].v_price));
                        $('#nquantity' + id).focus();
                        $('#ndisc1' + id).val($('#ndiskon1').val());
                        $('#ndisc2' + id).val($('#ndiskon2').val());
                        $('#ndisc3' + id).val($('#ndiskon3').val());
                        $('#fc' + id).val(data[0].fc);
                        hitungtotal();
                    } else {
                        $('#idproduct' + id).html('');
                        $('#iproduct' + id).val('');
                    }
                } else {
                    swal('Data tidak ada!');
                }
            },
            error: function() {
                swal('Ada kesalahan :(');
            }
        });
    }

    /*----------  HITUNG NILAI  ----------*/
    function hitungtotal() {
        var total = 0;
        var totaldis = 0;
        var vjumlah = 0;
        var dpp = 0;
        var ppn = 0;
        var grand = 0;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#idproduct' + i).val() != 'undefined') {
                if (!isNaN(parseFloat($('#nquantity' + i).val()))) {
                    var qty = parseFloat($('#nquantity' + i).val());
                } else {
                    var qty = 0;
                }
                var jumlah = formatulang($('#vharga' + i).val()) * qty;
                var disc1 = formatulang($('#ndisc1' + i).val());
                var disc2 = formatulang($('#ndisc2' + i).val());
                var disc3 = formatulang($('#ndisc3' + i).val());
                if (!isNaN(parseFloat($('#vdiscount' + i).val()))) {
                    var disc4 = formatulang($('#vdiscount' + i).val());
                } else {
                    var disc4 = 0;
                }
                var ndisc1 = jumlah * (disc1 / 100);
                var ndisc2 = (jumlah - ndisc1) * (disc2 / 100);
                var ndisc3 = (jumlah - ndisc1 - ndisc2) * (disc3 / 100);

                var vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseFloat(disc4));

                var vtotal = jumlah - vtotaldis;

                $('#vdisc1' + i).val(ndisc1);
                $('#vdisc2' + i).val(ndisc2);
                $('#vdisc3' + i).val(ndisc3);
                $('#vtotaldiskon' + i).val(formatcemua(vtotaldis));
                $('#vtotal' + i).val(formatcemua(jumlah));
                $('#vtotalnet' + i).val(formatcemua(vtotal));
                totaldis += vtotaldis;
                vjumlah += jumlah;
                total += vtotal;
            }
        }
        $('#nkotor').val(formatcemua(vjumlah));
        $('#ndiskontotal').val(formatcemua(totaldis));

        dpp = vjumlah - totaldis;
        // ppn = dpp * 0.1;
        ppn = dpp * (parseFloat($('#nppn').val()) / 100);
        grand = dpp + ppn;

        $('#nbersih').val(formatcemua(grand));
        $('#vdpp').val(formatcemua(dpp));
        $('#vppn').val(formatcemua(ppn));
    }

    /*----------  HAPUS TR  ----------*/
    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $('#tabledatay tbody .tr' + $(this).data('delete') + '').remove()
        // $(this).closest(".tr"+$(this).data('delete')).remove();
        hitungtotal();
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    })

    function clear_table() {
        $("#tabledatay > tbody").remove();
        $("#jml").val(0);
    }


    /* STEP 1 */

    function cekliss() {
        var alamat_utama = $('#ecustomeraddress').val();
        var cek_alamat_kirim = $('input[name="sama_dengan1"]:checked').length > 0;
        var cek_alamat_tagihan = $('input[name="sama_dengan2"]:checked').length > 0;
        if (cek_alamat_kirim === true) {
            $('#e_shipping_address').val(alamat_utama);
        }

        if (cek_alamat_tagihan === true) {
            $('#e_billing_address').val(alamat_utama);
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
        if ($('#fcustomerpkp').is(':checked')) {
            $("#icustomernpwp").prop('required', true);
            $("#ecustomernpwpname").prop('required', true);
            $("#icustomerpwpaddress").prop('required', true);
            swal("Kolom NPWP Dan Nama NPWP WAJIB DIISI");
        } else {
            $("#icustomernpwp").prop('required', false);
            $("#ecustomernpwpname").prop('required', false);
            $("#icustomerpwpaddress").prop('required', false);
        }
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

    // $("form").submit(function (event) {
    //     event.preventDefault();
    //     $("input").attr("disabled", true);
    //     $("select").attr("disabled", true);
    //     $("#submit").attr("disabled", true);
    // }); 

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

        } else {
            return true;
        }

        //else if(ibank != '' || ibank != null){
        //     //alert(ibank);
        //     if(inorekening == '' || enamarekening == ''){
        //         //alert(inorekening);
        //         swal("Data Rekening dan Nama Rekening harus diisi");
        //         return false;
        //     }else{
        //         return true;
        //     }
        // }
    }


    /* STEP WIZARD */
    $(document).ready(function() {

        var navListItems = $('div.setup-panel div a'),
            allWells = $('.setup-content'),
            allNextBtn = $('.nextBtn');

        allWells.hide();

        navListItems.click(function(e) {
            e.preventDefault();
            var $target = $($(this).attr('href')),
                $item = $(this);

            if (!$item.hasClass('disabled')) {
                navListItems.removeClass('panel-info').addClass('btn-default');
                $item.addClass('panel-info');
                allWells.hide();
                $target.show();
                $target.find('input:eq(0)').focus();
            }
        });

        allNextBtn.click(function() {
            var curStep = $(this).closest(".setup-content"),
                curStepBtn = curStep.attr("id"),
                nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a"),
                curInputs = curStep.find("input[type='text'],input[type='url']"),
                isValid = true;

            $(".form-group").removeClass("has-error");
            for (var i = 0; i < curInputs.length; i++) {
                if (!curInputs[i].validity.valid) {
                    isValid = false;
                    $(curInputs[i]).closest(".form-group").addClass("has-error");
                }
            }

            if (isValid)
                nextStepWizard.removeClass('disabled').trigger('click');
        });

        $('div.setup-panel div a.panel-info').trigger('click');
    });

    function approve() {
        var data = [];
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (parseInt($('#qty' + i).val()) > parseInt($('#fc' + i).val())) {
                swal('Maaf :(', 'Quantity ' + $('#i_product_base' + i).val() + ' Tidak Boleh lebih dari ' + $('#fc' + i).val() + ' !', 'error');
                data.push("lebih");
                //return false;
            } else {
                data.push("oke");
            }
        }

        //console.log(data.includes("lebih"));
        if (data.includes("lebih") == false) {
            statuschange('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto; ?>');
        }

        //

    }
</script>