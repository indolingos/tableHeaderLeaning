<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-2">Kode Customer</label>
                        <label class="col-md-4">Nama Customer</label>
                        <label class="col-md-6">Alamat</label>
                        <div class="col-sm-2">
                            <input type="hidden" name="id" class="form-control" value="<?= $data->id ?>">
                            <input type="hidden" name="icustomerold" id="icustomerold" value="<?= $data->i_customer; ?>">
                            <input type="text" name="icustomer" id="icustomer" class="form-control" autocomplete="off" required="" maxlength="20" onkeyup="gede(this);clearcode(this)" value="<?= $data->i_customer; ?>">
                            <span id="cek" hidden="true">
                                <font size="3" face="Courier New" color="red">Kode Sudah Ada!</font>
                            </span>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="ecustomername" class="form-control" required="" value="<?= $data->e_customer_name; ?>" onkeyup="gede(this);clearname(this);">
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" onkeyup="ceklis();" name="ecustomeraddress" id="ecustomeraddress" class="form-control"><?= $data->e_customer_address; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Alamat Kirim <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan1"> (Ceklis apabila sama dengan alamat utama)</label>
                        <label class="col-md-6">Alamat Penagihan <input type="checkbox" class="mt-2 ml-2" onclick="ceklis();" name="sama_dengan2"> (Ceklis apabila sama dengan alamat utama)</label></label>
                        <div class="col-sm-6">
                            <textarea type="text" onkeyup="ceklis();" name="e_shipping_address" id="e_shipping_address" class="form-control" placeholder="Alamat Kirim"><?= $data->e_shipping_address; ?></textarea>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" onkeyup="ceklis();" name="e_billing_address" id="e_billing_address" class="form-control" placeholder="Alamat Penagihan"><?= $data->e_billing_address; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Area</label>
                        <label class="col-md-3">Kota</label>
                        <label class="col-md-2">Kode Pos</label>
                        <label class="col-md-2">Telepon</label>
                        <label class="col-md-2">FAX</label>
                        <div class="col-sm-3">
                            <select name="iarea" id="iarea" class="form-control select2" onchange="return getcity(this.value);">
                                <option value="">Pilih Area</option>
                                <?php foreach ($area as $row) { ?>
                                    <?php if ($row->id_area == $data->id_area) { ?>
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
                                    <?php if ($row->id == $data->id_city) { ?>
                                        <option value="<?= $row->id; ?>" selected><?= $row->e_city_name; ?></option>
                                    <?php } else { ?>
                                        <option value="<?= $row->id; ?>"><?= $row->e_city_name; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="epostalcode" class="form-control" maxlength="5" onkeypress="return angka(event)" value="<?= $data->e_customer_postalcode ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="ecustomerphone" class="form-control" onkeypress="return angka(event)" maxlength="20" value="<?= $data->e_customer_phone; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="ecustomerfax" class="form-control" maxlength="20" value="<?= $data->e_customer_fax; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Contact Person </label>
                        <label class="col-md-1">Konsinyasi</label>
                        <label class="col-md-1">TOP</label>
                        <label class="col-md-1">TOP Print</label>
                        <label class="col-md-1">Discount 1</label>
                        <label class="col-md-1">Discount 2</label>
                        <label class="col-md-1">Discount 3</label>
                        <label class="col-md-3">Kode Harga</label>
                        <div class="col-sm-3">
                            <input type="text" name="ecustomercontact" class="form-control" value="<?= $data->e_customer_contact; ?>">
                        </div>
                        <div class="col-sm-1">
                            <?php $check = $data->f_customer_konsinyasi;
                            if ($check == 't') {
                                echo "<input type=checkbox checked=checked name=fcustomerkonsinyasi>";
                            } else {
                                echo "<input type=checkbox name=fcustomerkonsinyasi>";
                            }
                            ?>
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="ncustomertop" class="form-control" value="<?= $data->n_customer_toplength; ?>">
                        </div>
                        <div class="col-sm-1">
                            <input type="hidden" name="n_top_print_old" class="form-control" value="<?= $data->n_top_print; ?>" readonly>
                            <input type="text" name="n_top_print" class="form-control" value="<?= $data->n_top_print; ?>">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="ncustomerdiscount1" class="form-control" value="<?= $data->v_customer_discount; ?>">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="ncustomerdiscount2" class="form-control" value="<?= $data->v_customer_discount2; ?>">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="ncustomerdiscount3" class="form-control" value="<?= $data->v_customer_discount3; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="iharga" id="iharga" class="form-control select2">
                                <option value="">Pilih Harga</option>
                                <?php foreach ($harga as $row) { ?>
                                    <?php if ($row->id == $data->id_harga_kode) { ?>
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
                            <input type="text" name="i_nik" id="i_nik" class="form-control input-sm" onkeyup="angkahungkul(this)" value="<?= $data->i_nik ?>" required placeholder="No KTP">
                        </div>
                        <div class="col-sm-4">
                            <label>Nama Di KTP</label>
                            <input type="text" name="e_nik_name" id="e_nik_name" class="form-control input-sm" value="<?= $data->e_nik_name ?>" required placeholder="Nama KTP">
                        </div>
                        <div class="col-sm-4">
                            <label>Alamat Di KTP</label>
                            <textarea type="text" name="e_nik_alamat" id="e_nik_alamat" class="form-control input-sm" required placeholder="Alamat di KTP"><?= $data->e_nik_alamat ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-1 text-center">PKP</label>
                        <label class="col-md-2">NPWP</label>
                        <label class="col-md-2">IDTKU</label>
                        <label class="col-md-3">Nama NPWP</label>
                        <label class="col-md-4">Alamat NPWP</label>
                        <div class="col-sm-1">
                            <?php $check = $data->f_pkp;
                            if ($check == 't') {
                                echo "<input type=checkbox class=form-control checked=checked name=fcustomerpkp id=fcustomerpkp onclick=wajibnpwp(this.value);>";
                            } else {
                                echo "<input type=checkbox class=form-control name=fcustomerpkp id=fcustomerpkp onclick=wajibnpwp(this.value);>";
                            }
                            ?>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="icustomernpwp" id="icustomernpwp" class="form-control" value="<?= $data->i_customer_npwp ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="id_customer_idtku" onkeyup="angkahungkul(this);" id="id_customer_idtku" class="form-control" maxlength="22" required value="<?= $data->id_customer_idtku ?>" placeholder="IDTKU">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="ecustomernpwpname" id="ecustomernpwpname" class="form-control" onkeypress="return huruf(event)" value="<?= $data->e_customer_npwp ?>">
                        </div>
                        <div class="col-sm-4">
                            <textarea type="text" name="icustomerpwpaddress" id="icustomerpwpaddress" class="form-control"><?= $data->i_customer_npwp_address ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Bank</label>
                        <label class="col-md-3">Nomor Rekening </label>
                        <label class="col-md-4">Nama Rekening</label>
                        <label class="col-md-2">Meterai</label>
                        <div class="col-sm-3">
                            <select name="ibank" id="ibank" class="form-control select2">
                                <option value="">Pilih Bank</option>
                                <?php foreach ($bank as $row) { ?>
                                    <?php if ($row->i_bank == $data->i_bank) { ?>
                                        <option value="<?= $row->i_bank; ?>" selected><?= $row->e_bank_name; ?></option>
                                    <?php } else { ?>
                                        <option value="<?= $row->i_bank; ?>"><?= $row->e_bank_name; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="inorekening" id="inorekening" class="form-control" value="<?= $data->i_no_rekening ?>">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="enamarekening" id="enamarekening" class="form-control" value="<?= $data->e_nama_rekening ?>">
                        </div>
                        <div class="col-sm-2">
                            <?php $check = $data->f_meterai;
                            if ($check == 't') {
                                echo "<input type=checkbox checked=checked name=f_meterai id=f_meterai>";
                            } else {
                                echo "<input type=checkbox name=f_meterai id=f_meterai>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kategori Partner</label>
                        <label class="col-md-3">Jenis Partner</label>
                        <label class="col-md-3">Level Perusahaan</label>
                        <label class="col-md-3">Kepala Partner Group</label>
                        <div class="col-sm-3">
                            <select name="igroup" id="igroup" class="form-control select2" placeholder="Pilih Kategori Partner">
                                <option value=""></option>
                                <?php foreach ($customergroup as $igroup): ?>
                                    <option value="<?php echo $igroup->i_supplier_group; ?>"
                                        <?php if ($igroup->i_supplier_group == $data->i_supplier_group) { ?> selected="selected" <?php } ?>>
                                        <?php echo $igroup->e_supplier_group_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <!-- Gunakan data-placeholder agar lebih kompatibel dengan Select2 -->
                            <select name="itypeindustry" id="itypeindustry" class="form-control select2" data-placeholder="Pilih Jenis Partner">
                                
                                <!-- TAMBAHKAN BARIS INI: Option kosong untuk tempat berdirinya placeholder -->
                                <option value=""></option> 
                                
                                <?php foreach ($typeindustry as $itypeindustry): ?>
                                    <!-- TIPS: Gunakan identitas ketat (===) untuk menghindari bug loose comparison di PHP -->
                                    <option value="<?php echo $itypeindustry->i_type_industry; ?>"
                                        <?php if ($itypeindustry->i_type_industry === $data->i_type_industry) { ?> selected="selected" <?php } ?>>
                                        <?php echo $itypeindustry->e_type_industry_name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ilevelcompany" id="ilevelcompany" class="form-control select2" data-placeholder="Pilih Level Perusahaan">
                                <option value=""></option>
                                <?php foreach ($levelcompany as $ilevelcompany): ?>
                                    <option value="<?php echo $ilevelcompany->i_level; ?>" <?php if ($ilevelcompany->i_level == $data->i_level) { ?> selected="selected" <?php } ?>>
                                        <?php echo $ilevelcompany->e_level_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <?php if ($data->i_level == 'PLV00') { ?>
                                <select disabled name="ikepalapusat" id="ikepalapusat" class="form-control select2">
                                </select>
                            <?php } else { ?>
                                <select name="ikepalapusat" id="ikepalapusat" class="form-control select2">
                                    <!--  <option value="<?= $data->i_kepala_pusat ?>"><?= $data->i_pusat; ?></option> -->
                                    <?php foreach ($kepalapusat as $row): ?>
                                        <?php if ($row->i_kepala_pusat == $data->i_kepala_pusat) { ?>
                                            <option value="<?= $row->i_kepala_pusat; ?>" selected><?= $row->e_pusat; ?></option>
                                        <?php } else { ?>
                                            <option value="<?= $row->i_kepala_pusat; ?>"><?= $row->e_pusat; ?></option>
                                        <?php } ?>

                                    <?php endforeach; ?>
                                </select>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Survey Toko</label>
                        <label class="col-md-3">Kode Group Bayar</label>
                        <label class="col-md-3">Kode Brand</label>
                        <?php $label_company_customer = '';
                        if (@$f_jasa == 't') {
                            $label_company_customer = 'Perusahaan ERP';
                        } ?>
                        <label class="col-md-3"><?= $label_company_customer ?></label>
                        <div class="col-md-3">
                            <input type="text" readonly name="d_survey" id="d_survey" class="form-control input-sm date" value="<?= (strlen($data->d_survey) > 0) ? formatdmY($data->d_survey) : ''; ?>" placeholder="Tanggal Survey Toko">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_kode_group_bayar" id="i_kode_group_bayar" class="form-control input-sm select2">
                                <!-- <option value="">Pilih Kode Group Bayar</option> -->
                                <?php foreach ($all_kode_group_bayar as $group_bayar) : ?>
                                    <?php $is_selected = ($group_bayar->i_kode_group_bayar == $data->i_kode_group_bayar) ? 'selected' : ''; ?>
                                    <option value="<?= $group_bayar->i_kode_group_bayar ?>" <?= $is_selected ?>>
                                        <?= $group_bayar->e_kode_group_bayar_name ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="id_brand[]" multiple id="id_brand" class="form-control input-sm select2">
                                <option value="">Pilih Kode Brand</option>
                                <?php foreach ($brandbarang as $row) : ?>
                                    <?php $is_selected = (in_array($row->id, json_decode($data->id_brand))) ? 'selected' : ''; ?>
                                    <option value="<?= $row->id ?>" <?= $is_selected ?>>
                                        <?= $row->i_brand ?> - <?= $row->e_brand_name ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <?php if (@$f_jasa == 't') { ?>
                            <div class="col-md-3">
                                <select name="id_company_customer" id="id_company_customer" class="form-control input-sm select2">
                                    <option value="">Pilih Perusahaan ERP</option>
                                    <?php foreach ($list_company_erp->result() as $row) : ?>
                                        <?php $is_selected = $row->id == @$data->id_company_customer ? 'selected' : ''; ?>
                                        <option value="<?= $row->id ?>" <?= $is_selected ?>>
                                            <?= $row->short ?> - <?= $row->name ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-5">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return validasi();"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>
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
            </form>
        </div>
    </div>
</div>
</div>
</div>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        $('#i_kode_group_bayar').select2({
            placeholder: 'Pilih Kode Group Bayar',
            width: '100%',
            allowClear: true,
        });

        $('#itypeindustry').select2({
            placeholder: 'Pilih Jenis Partner',
            width: '100%',
            allowClear: true,
        });
        Calendar('.date');

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function cklevel() {
        $("#ilevelcompany").attr("disabled", false);
    }

    function getpusat(id) {
        var isuppliergroup = $('#isuppliergroup').val();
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

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */

    function validasi() {
        var icustomer = $('#icustomer').val();
        var igroup = $('#igroup').val();
        var ilevelcompany = $('#ilevelcompany').val();
        var ibank = $('#ibank').val();
        var inorekening = $('#inorekening').val();
        var enamarekening = $('#enamarekening').val();


        var icustomernpwp = $('#icustomernpwp').val().trim();
        var ecustomernpwpname = $('#ecustomernpwpname').val().trim();
        var icustomerpwpaddress = $('#icustomerpwpaddress').val().trim();

        var i_nik = $('#i_nik').val().trim();
        var e_nik_name = $('#e_nik_name').val().trim();
        var e_nik_alamat = $('#e_nik_alamat').val().trim();

        if (icustomer == '' || igroup == '' || igroup == null || ilevelcompany == '' || ilevelcompany == null) {
            swal("Data Belum Lengkap");
            return false;
            // }else if(ibank != '' || ibank != null){
            //     //alert(ibank);
            //     if(inorekening == '' || enamarekening == ''){
            //         //alert(inorekening);
            //         swal("Data Rekening dan Nama Rekening harus diisi");
            //         return false;
            //     }else{
            //         return true;
            //     }
        }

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

    function ceklis() {
        var alamat_utama = $('#ecustomeraddress').val();
        var cek_alamat_kirim = $('input[name="sama_dengan1"]:checked').length > 0;
        var cek_alamat_tagihan = $('input[name="sama_dengan2"]:checked').length > 0;
        if (cek_alamat_kirim === true) {
            $('#e_shipping_address').val(alamat_utama);
        }

        console.log(cek_alamat_tagihan);

        if (cek_alamat_tagihan === true) {
            $('#e_billing_address').val(alamat_utama);
        }
    }
</script>
