<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">*Username</label>
                        <label class="col-md-3">*Nama Karyawan / User</label>
                        <label class="col-md-3">*Password</label>
                        <label class="col-md-3">Atasan</label>
                        <div class="col-sm-3">
                            <input type="text" name="iuser" id="iuser" class="form-control input-sm" value="" onkeyup="clearcode(this);" autocomplete="off" maxlength="30">
                            <span class="notekode" hidden="true">* Username Sudah Ada!</span>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="eusername" class="form-control input-sm" onkeyup="clearname(this);" required="" value="" autocomplete="off" maxlength="50">
                        </div>
                        <div class="col-sm-3 position-relative">
                            <input type="password" name="epass" id="epass" class="form-control input-sm" autocomplete="off" value="" maxlength="50">
                            <i id="toggle_icon_password_new" class="fa fa-eye toggle-password text-muted"
                                onclick="togglePasswordVisibility('epass', 'toggle_icon_password_new')"
                                style="position: absolute; right: 1.5rem; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            </i>
                        </div>
                        <div class="col-sm-3">
                            <select name="username_atasan" id="username_atasan" class="form-control select2" autocomplete="off" value=""></select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">Departement</label>
                        <label class="col-md-3">Level</label>
                        <label class="col-md-3">User Kas RV <input type="checkbox" id="user_kas_rv_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <label class="col-md-3">User Kas PV <input type="checkbox" id="user_kas_pv_checkbox"> <span class="text-muted">Pilih Semua</span></label>

                        <div class="col-sm-3">
                            <select name="idept" id="idept" class="form-control select2">
                                <option value="">Pilih Departement</option>
                                <?php foreach ($dept as $idept): ?>
                                    <option value="<?php echo $idept->i_departement; ?>"><?= $idept->e_departement_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ilevel" id="ilevel" class="form-control select2">
                                <option value="">Pilih Level</option>
                                <?php foreach ($level as $ilevel): ?>
                                    <option value="<?php echo $ilevel->i_level; ?>"><?= $ilevel->e_level_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="iuser_kas_rv[]" id="iuser_kas_rv" class="form-control select2" multiple="multiple">
                                <?php foreach ($userkasrv as $iuserkasrv): ?>
                                    <option value="<?php echo $iuserkasrv->i_rv_type; ?>"><?= $iuserkasrv->e_rv_type_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="iuser_kas_pv[]" id="iuser_kas_pv" class="form-control select2" multiple="multiple">
                                <?php foreach ($userkaspv as $iuserkaspv): ?>
                                    <option value="<?php echo $iuserkaspv->i_pv_type; ?>"><?= $iuserkaspv->e_pv_type_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4">User Salesman <input type="checkbox" id="user_salesman_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <label class="col-md-4">User Area <input type="checkbox" id="user_area_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <label class="col-md-4">User Area Kas <input type="checkbox" id="user_area_kas_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <div class="col-sm-4">
                            <select name="iuser_salesman[]" id="iuser_salesman" class="form-control select2" multiple="multiple">
                                <?php foreach ($usersalesman as $iusersalesman): ?>
                                    <option value="<?php echo $iusersalesman->id; ?>"><?= $iusersalesman->e_sales; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="iuser_area[]" id="iuser_area" class="form-control select2" multiple="multiple">
                                <?php foreach ($userarea as $iuserarea): ?>
                                    <option value="<?php echo $iuserarea->i_area; ?>|<?= $iuserarea->id ?>"><?= $iuserarea->e_area; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="iuser_area_kas[]" id="iuser_area_kas" class="form-control select2" multiple="multiple">
                                <?php foreach ($userarea as $iuserarea): ?>
                                    <option value="<?php echo $iuserarea->id ?>"><?= $iuserarea->e_area; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-8 col-sm-12">
                            <button type="submit" class="btn btn-success btn-rounded btn-sm" id="btn-submit"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            <span align="justify">
                                <font face="Courier New" color="red" size="3">*Note : Tanda * Wajib dipilih/diisi. </font>
                                <font face="Courier New" color="red" size="3" id="message"></font>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- <div class="form-group row">
                        <br>
                        <br>
                    </div> -->
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(".select2").select2();
    });

    $('#username_atasan').select2({
        placeholder: 'Atasan',
        allowClear: true,
        width: "100%",
        type: "GET",
        ajax: {
            url: '<?= base_url($folder . '/cform/get_list_user'); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                var query = {
                    q: params.term,
                }
                return query;
            },
            processResults: function(data) {
                console.log(data);
                return {
                    results: data
                };
            },
        }
    })

    $("#user_area_checkbox").click(function() {
        ischeck(this, 'iuser_area');
    });

    $("#user_area_kas_checkbox").click(function() {
        ischeck(this, 'iuser_area_kas');
    });

    $("#user_salesman_checkbox").click(function() {
        ischeck(this, 'iuser_salesman');
    });

    $("#user_kas_rv_checkbox").click(function() {
        ischeck(this, 'iuser_kas_rv');
    });

    $("#user_kas_pv_checkbox").click(function() {
        ischeck(this, 'iuser_kas_pv');
    });

    function ischeck(checkbox, select) {
        const selectAll = $(checkbox).is(':checked');
        if (selectAll) {
            $(`#${select} > option`).prop("selected", "selected");
        } else {
            $(`#${select}`).val(null).trigger('change');
        }
        $(`#${select}`).trigger("change");
    }

    $("#iuser").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $(".notekode").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekode").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /** global variable */
    var STATUS_PASSWORD = false;

    function validateStringPassword(_password) {
        const regex = /^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>])(?=.{8,})/;
        return regex.test(_password);
    }
    const errorPasswordMessage = (_param) => `Password ${_param}setidaknya harus terdiri dari 8 karakter, mengandung huruf kapital dan sebuah simbol.`;

    $('input[name="epass"]').on('input', function(e) {
        const password = $(this).val();
        $('#message').text('');
        if (!validateStringPassword(password)) {
            $('#message').text(errorPasswordMessage(''))
            STATUS_PASSWORD = false;
            $('#btn-submit').attr('disabled', true);
        } else {
            $('#message').text('')
            STATUS_PASSWORD = true;
            $('#btn-submit').attr('disabled', false);
        }
    });

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.getAttribute('type') === 'password') {
            input.setAttribute('type', 'text');
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.setAttribute('type', 'password');
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>