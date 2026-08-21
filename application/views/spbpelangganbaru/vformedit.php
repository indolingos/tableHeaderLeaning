<style type="text/css">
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


    /* STEP WIZARD */
    .stepwizard-step p {
        margin-top: 10px;
    }

    .stepwizard-row {
        display: table-row;
    }

    .stepwizard {
        display: table;
        width: 100%;
        position: relative;
    }

    .stepwizard-step button[disabled] {
        opacity: 1 !important;
        filter: alpha(opacity=100) !important;
    }

    .stepwizard-row:before {
        top: 14px;
        bottom: 0;
        position: absolute;
        content: " ";
        width: 100%;
        height: 1px;
        background-color: #ccc;
        z-order: 0;

    }

    .stepwizard-step {
        display: table-cell;
        text-align: center;
        position: relative;
    }

    .btn-circle {
        width: 30px;
        height: 30px;
        text-align: center;
        padding: 6px 0;
        font-size: 12px;
        line-height: 1.428571429;
        border-radius: 15px;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="stepwizard">
                    <div class="stepwizard-row setup-panel">
                        <div class="stepwizard-step">
                            <a href="#step-1" type="button" class="btn panel-info btn-circle">1</a>
                            <p>Step 1</p>
                        </div>
                        <div class="stepwizard-step">
                            <a href="#step-2" type="button" class="btn btn-default btn-circle">2</a>
                            <p>Step 2</p>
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
                                    <input type="text" name="icustomer" id="icustomer" class="form-control" autocomplete="off" required="" maxlength="20" onkeyup="gede(this);clearcode(this)" value="<?= $datacustomer->i_customer; ?>">
                                    <span id="cek" hidden="true">
                                        <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                                    </span>
                                </div>
                                <div class="col-sm-4">
                                    <input type="text" name="ecustomername" class="form-control" required="" value="<?= $datacustomer->e_customer_name; ?>" onkeyup="gede(this);clearname(this);">
                                </div>
                                <div class="col-sm-6">
                                    <textarea type="text" onkeyup="ceklis();" name="ecustomeraddress" id="ecustomeraddress" class="form-control"><?= $datacustomer->e_customer_address; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Alamat Kirim <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan1"> (Ceklis apabila sama dengan alamat utama)</label>
                                <label class="col-md-6">Alamat Penagihan <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan2"> (Ceklis apabila sama dengan alamat utama)</label></label>
                                <div class="col-sm-6">
                                    <textarea type="text" onkeyup="ceklis();" name="e_shipping_address" id="e_shipping_address" class="form-control" placeholder="Alamat Kirim"><?= $datacustomer->e_shipping_address; ?></textarea>
                                </div>
                                <div class="col-sm-6">
                                    <textarea type="text" onkeyup="ceklis();" name="e_billing_address" id="e_billing_address" class="form-control" placeholder="Alamat Penagihan"><?= $datacustomer->e_billing_address; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3">Area</label>
                                <label class="col-md-3">Kota</label>
                                <label class="col-md-1">Kode Pos</label>
                                <label class="col-md-2">Telepon</label>
                                <label class="col-md-2">FAX</label>
                                <div class="col-sm-3">
                                    <select name="iarea" id="iarea" class="form-control select2" onchange="return getcity(this.value);">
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
                                    <select name="ecity" id="ecity" class="form-control select2">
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
                                    <input type="text" name="epostalcode" class="form-control" maxlength="5" onkeypress="return angka(event)" value="<?= $datacustomer->e_customer_postalcode ?>">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="ecustomerphone" class="form-control" onkeypress="return angka(event)" maxlength="20" value="<?= $datacustomer->e_customer_phone; ?>">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="ecustomerfax" class="form-control" maxlength="20" value="<?= $datacustomer->e_customer_fax; ?>">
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
                                    <input type="text" name="ecustomercontact" class="form-control" value="<?= $datacustomer->e_customer_contact; ?>">
                                </div>
                                <div class="col-sm-1">
                                    <?php $check = $datacustomer->f_customer_konsinyasi;
                                    if ($check == 't') {
                                        echo "<input type=checkbox checked=checked name=fcustomerkonsinyasi>";
                                    } else {
                                        echo "<input type=checkbox name=fcustomerkonsinyasi>";
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="ncustomertop" class="form-control" value="<?= $datacustomer->n_customer_toplength; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}'>
                                </div>
                                <div class="col-sm-1">
                                    <input type="text" name="ncustomerdiscount1" class="form-control" value="<?= $datacustomer->v_customer_discount; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}'>
                                </div>
                                <div class="col-sm-1">
                                    <input type="text" name="ncustomerdiscount2" class="form-control" value="<?= $datacustomer->v_customer_discount2; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}'>
                                </div>
                                <div class="col-sm-1">
                                    <input type="text" name="ncustomerdiscount3" class="form-control" value="<?= $datacustomer->v_customer_discount3; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}'>
                                </div>
                                <div class="col-sm-3">
                                    <select name="iharga" id="iharga" class="form-control select2">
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
                                    <input type="text" name="i_nik" id="i_nik" class="form-control input-sm" onkeyup="angkahungkul(this)" value="<?= $datacustomer->i_nik ?>" required placeholder="No KTP">
                                </div>
                                <div class="col-sm-4">
                                    <label>Nama Di KTP</label>
                                    <input type="text" name="e_nik_name" id="e_nik_name" class="form-control input-sm" value="<?= $datacustomer->e_nik_name ?>" required placeholder="Nama KTP">
                                </div>
                                <div class="col-sm-4">
                                    <label>Alamat Di KTP</label>
                                    <textarea type="text" name="e_nik_alamat" id="e_nik_alamat" class="form-control input-sm" required placeholder="Alamat di KTP"><?= $datacustomer->e_nik_alamat ?></textarea>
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
                                        echo "<input type=checkbox checked=checked name=fcustomerpkp id=fcustomerpkp onclick=wajibnpwp(this.value);>";
                                    } else {
                                        echo "<input type=checkbox name=fcustomerpkp id=fcustomerpkp onclick=wajibnpwp(this.value);>";
                                    }
                                    ?>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="icustomernpwp" id="icustomernpwp" class="form-control" value="<?= $datacustomer->i_customer_npwp ?>">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="id_customer_idtku" onkeyup="angkahungkul(this);" id="id_customer_idtku" class="form-control" maxlength="22" required value="<?= $datacustomer->id_customer_idtku ?>" placeholder="IDTKU">
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="ecustomernpwpname" id="ecustomernpwpname" class="form-control" onkeypress="return huruf(event)" value="<?= $datacustomer->e_customer_npwp ?>">
                                </div>
                                <div class="col-sm-4">
                                    <textarea type="text" name="icustomerpwpaddress" id="icustomerpwpaddress" class="form-control"><?= $datacustomer->i_customer_npwp_address ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3">Bank</label>
                                <label class="col-md-3">Nomor Rekening </label>
                                <label class="col-md-4">Nama Rekening</label>
                                <div class="col-sm-3">
                                    <select name="ibank" id="ibank" class="form-control select2">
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
                                    <input type="text" name="inorekening" id="inorekening" class="form-control" value="<?= $datacustomer->i_no_rekening ?>">
                                </div>
                                <div class="col-sm-4">
                                    <input type="text" name="enamarekening" id="enamarekening" class="form-control" value="<?= $datacustomer->e_nama_rekening ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-3">
                                    <label>Kategori Partner</label>
                                    <select name="igroup" id="igroup" class="form-control select2">
                                        <?php foreach ($customergroup as $igroup): ?>
                                            <option value="<?php echo $igroup->i_supplier_group; ?>"
                                                <?php if ($igroup->i_supplier_group == $datacustomer->i_group_code) { ?> selected="selected" <?php } ?>>
                                                <?php echo $igroup->e_supplier_group_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label>Jenis Partner</label>
                                    <select name="itypeindustry" id="itypeindustry" class="form-control select2">
                                        <?php foreach ($typeindustry as $itypeindustry): ?>
                                            <option value="<?php echo $itypeindustry->i_type_industry; ?>"
                                                <?php if ($itypeindustry->i_type_industry == $datacustomer->i_type_industry) { ?> selected="selected" <?php } ?>>
                                                <?php echo $itypeindustry->e_type_industry_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label>Level Perusahaan</label>
                                    <select name="ilevelcompany" id="ilevelcompany" class="form-control select2">
                                        <?php foreach ($levelcompany as $ilevelcompany): ?>
                                            <option value="<?php echo $ilevelcompany->i_level; ?>" <?php if ($ilevelcompany->i_level == $datacustomer->i_level) { ?> selected="selected" <?php } ?>>
                                                <?php echo $ilevelcompany->e_level_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label>Kepala Partner Group</label>
                                    <?php if ($datacustomer->i_level == 'PLV00') { ?>
                                        <select disabled name="ikepalapusat" id="ikepalapusat" class="form-control select2">
                                        </select>
                                    <? } else { ?>
                                        <select name="ikepalapusat" id="ikepalapusat" data-placeholder="Kepala Group" class="form-control select2">
                                            <option value="" <?php $retVal = ($datacustomer->i_kepala_pusat == '') ? 'selected' : ''; ?>></option>
                                            <?php foreach ($kepalapusat as $row): ?>
                                                <?php /* if ($row->i_kepala_pusat == $datacustomer->i_kepala_pusat) { ?>
                                                        <option value="<?= $row->i_kepala_pusat ;?>" selected><?=$row->e_pusat;?></option>
                                                <?php } else { ?>
                                                    <?php } */ ?>
                                                <option value="<?= $row->i_kepala_pusat; ?>" <?php $retVal = ($row->i_kepala_pusat == $datacustomer->i_kepala_pusat) ? 'selected' : ''; ?>><?= $row->e_pusat; ?></option>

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
                                    <select name="i_kode_group_bayar" id="i_kode_group_bayar" class="form-control input-sm select2">
                                        <!-- <option value="">Pilih Kode Group Bayar</option> -->
                                        <?php foreach ($all_kode_group_bayar as $group_bayar) : ?>
                                            <?php $is_selected = ($group_bayar->i_kode_group_bayar == $datacustomer->i_kode_group_bayar) ? 'selected' : ''; ?>
                                            <option value="<?= $group_bayar->i_kode_group_bayar ?>" <?= $is_selected ?>>
                                                <?= $group_bayar->e_kode_group_bayar_name ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="id_brand[]" multiple id="id_brand" class="form-control input-sm select2">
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
                                    <select name="ibagian" id="ibagian" class="form-control select2" required="">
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
                                        <input type="text" name="idocument" id="i_spb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                        <span class="input-group-addon">
                                            <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                        </span>
                                    </div>
                                    <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                    <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                                </div>
                                <div class="col-sm-2">
                                    <select name="isales" id="isales" class="form-control select2" required="">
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
                                                <input type="checkbox" class="checkbox" name="f_spb_stockdaerah" <?= ($data->f_spb_stockdaerah == 't') ? "checked" : ""; ?>>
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
                                    <input type="text" id="ireferensi" name="ireferensi" class="form-control input-sm" onkeyup="gede(this);" maxlength="20" placeholder="No Referensi Pelanggan" value="<?= $data->i_referensi; ?>">
                                </div>
                                <div class="col-sm-3">
                                    <select name="id_jenis_barang_keluar" id="id_jenis_barang_keluar" class="form-control select2" onchange="clear_table();">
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
                            <div class="form-group row">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <div class="col-sm-3">
                                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i>Delete</button>
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <div class="col-sm-6">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                    </div>
                                <?php } ?>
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
                                            <select class="form-control select2" name="ikategori" id="ikategori">
                                                <option value="all">Semua Kategori</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <select class="form-control select2" name="ijenis" id="ijenis">
                                                <option value="all">Semua Jenis</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-1">
                                            <button type="button" id="addrow" class="btn btn-info btn-sm"><i class="fa fa-plus mr-2"></i>Item</button>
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
                                                            <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control input-sm" name="idproduct<?= $i; ?>" onchange="getproduct(<?= $i; ?>);">
                                                                <option value="<?= $key->id_product; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                                            </select>
                                                        </td>

                                                        <td rowspan="2" class="text-center"><button data-delete="<?= $i; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                                    </tr>
                                                    <tr class="tr<?= $i; ?>">
                                                        <td><input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity; ?>" onkeyup="angkahungkul(this); hitungtotal();"> <input type="hidden" readonly class="form-control input-sm text-right" name="fc<?= $i; ?>" id="fc<?= $i; ?>" value="<?= $key->fc; ?>" /></td>
                                                        <td><input type="text" class="form-control input-sm text-right" name="vharga<?= $i; ?>" id="vharga<?= $i; ?>" value="<?= number_format($key->v_price); ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);" /></td>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm-4 pudding">
                                                                    <input type="text" class="form-control input-sm text-right" placeholder="%1" name="ndisc1<?= $i; ?>" id="ndisc1<?= $i; ?>" value="<?= $key->n_diskon1; ?>" />
                                                                    <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1<?= $i; ?>" id="vdisc1<?= $i; ?>" value="<?= $key->v_diskon1; ?>" />
                                                                </div>
                                                                <div class="col-sm-4 pudding">
                                                                    <input type="text" class="form-control input-sm text-right" placeholder="%2" name="ndisc2<?= $i; ?>" id="ndisc2<?= $i; ?>" value="<?= $key->n_diskon2; ?>" />
                                                                    <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2<?= $i; ?>" id="vdisc2<?= $i; ?>" value="<?= $key->v_diskon2; ?>" />
                                                                </div>
                                                                <div class="col-sm-4 pudding">
                                                                    <input type="text" class="form-control input-sm text-right" placeholder="%3" name="ndisc3<?= $i; ?>" id="ndisc3<?= $i; ?>" value="<?= $key->n_diskon3; ?>" />
                                                                    <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3<?= $i; ?>" id="vdisc3<?= $i; ?>" value="<?= $key->v_diskon3; ?>" />
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td><input type="text" class="form-control input-sm text-right" name="vdiscount<?= $i; ?>" id="vdiscount<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($key->v_diskon_tambahan); ?>" onkeyup="angkahungkul(this); hitungtotal(); reformat(this);" /></td>
                                                        <td><input type="text" readonly class="form-control input-sm text-right" name="vtotal<?= $i; ?>" id="vtotal<?= $i; ?>" value="<?= number_format($total); ?>" /><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon<?= $i; ?>" id="vtotaldiskon<?= $i; ?>" value="<?= $key->v_diskon_total; ?>" /></td>
                                                        <td><input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
                                                    </tr>
                                            <?php }
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-right" colspan="5">Total :</td>
                                                <td><input type="text" id="nkotor" name="nkotor" class="form-control input-sm text-right" value="<?= number_format($data->v_kotor); ?>" readonly></td>
                                                <td colspan="2"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="5">Diskon :</td>
                                                <td><input type="text" id="ndiskontotal" name="ndiskontotal" class="form-control input-sm text-right" readonly value="<?= number_format($data->v_diskon); ?>"></td>
                                                <td colspan="2"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="5">DPP :</td>
                                                <td><input type="text" id="vdpp" name="vdpp" class="form-control input-sm text-right" value="<?= number_format($data->v_dpp); ?>" readonly></td>
                                                <td colspan="2"></td>
                                            </tr>
                                            <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                                                <td class="text-right" colspan="5">PPN (<span id="xppn"><?= number_format($data->n_ppn); ?></span>%) :</td>
                                                <td>
                                                    <input type="text" id="vppn" name="vppn" class="form-control input-sm text-right" value="<?= number_format($data->v_ppn); ?>" readonly>
                                                    <input type="hidden" id="nppn" name="nppn" class="form-control input-sm text-right" value="<?= number_format($data->n_ppn); ?>" readonly>
                                                </td>
                                                <td colspan="2"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="5">Grand Total :</td>
                                                <td><input type="text" id="nbersih" name="nbersih" class="form-control input-sm text-right" value="<?= number_format($data->v_bersih); ?>" readonly></td>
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
                        <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /* STEP 2 */
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        // $('#i_spb').mask('SSS-0000-0000S');
        $('#iarea').select2();
        $('#iharga').select2();
        $('#ibank').select2();
        $('#igroup').select2();
        $('#itypeindustry').select2();
        $('#ilevelcompany').select2();
        $('#ikepalapusat').select2();
        $('#ecity').select2();
        $('#id_jenis_barang_keluar').select2();
        $('#ibagian').select2();
        $('#i_kode_group_bayar').select2({
            placeholder: 'Pilih Kode Group Bayar',
            width: '100%',
            allowClear: true,
        });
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
        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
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
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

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

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#icustomer').val() != '' || $('#icustomer').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                $("#tabledatay tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            swal('Barang tidak boleh kosong!');
                            ada = true;
                        }
                    });
                    $(this).find("td .inputitem").each(function() {
                        if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                            swal('Quantity Tidak Boleh Kosong Atau 0!');
                            ada = true;
                        }
                    });
                });

                for (var i = 1; i <= $('#jml').val(); i++) {
                    if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#fc' + i).val())) {
                        swal('Maaf :(', 'Quantity ' + $('#idproduct' + i).text() + ' Tidak Boleh lebih dari ' + $('#fc' + i).val() + ' !', 'error');
                        return false;
                    }
                }

                if (!ada) {
                    swal({
                        title: "Update Data Ini?",
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Update!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/update/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    $('#id').val(data.id)
                                    swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                } else {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                                }
                            },
                            error: function() {
                                swal("Maaf", "Data Gagal Diupdate :(", "error");
                            }
                        });
                    });
                } else {
                    return false;
                }
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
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

    // /* $("form").submit(function(event) {
    //     event.preventDefault();
    //     $("input").attr("disabled", true);
    //     $("select").attr("disabled", true);
    //     $("#submit").attr("disabled", true);
    // });  */

    function validasi() {
        var icustomer = $('icustomer').val();
        var ecustomername = $('ecustomername').val();
        var igroup = $('#igroup').val();
        var ilevelcompany = $('#ilevelcompany').val();
        var ibank = $('#ibank').val();
        var inorekening = $('#inorekening').val();
        var enamarekening = $('#enamarekening').val();
        var iharga = $('#iharga').val();

        var icustomernpwp = $('#icustomernpwp').val().trim();
        var ecustomernpwpname = $('#ecustomernpwpname').val().trim();
        var icustomerpwpaddress = $('#icustomerpwpaddress').val().trim();

        var i_nik = $('#i_nik').val().trim();
        var e_nik_name = $('#e_nik_name').val().trim();
        var e_nik_alamat = $('#e_nik_alamat').val().trim();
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
        /* else {
            return true;
        } */

            // Validasi NIK / NPWP wajib diisi
        if (i_nik == '' && icustomernpwp == '') {
            swal("No. KTP (NIK) atau NPWP wajib diisi salah satu.");
            return false;
        }

        // Jika NIK diisi maka Nama & Alamat KTP wajib diisi
        if (i_nik != '') {
            if (e_nik_name == '' || e_nik_alamat == '') {
                swal("Nama dan Alamat KTP wajib diisi jika No. KTP diisi.");
                return false;
            }
        }

        // Jika NPWP diisi maka Nama & Alamat NPWP wajib diisi
        if (icustomernpwp != '') {
            if (ecustomernpwpname == '' || icustomerpwpaddress == '') {
                swal("Nama dan Alamat NPWP wajib diisi jika NPWP diisi.");
                return false;
            }
        }

        return true;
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
</script>
