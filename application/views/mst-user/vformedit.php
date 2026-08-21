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
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Username</label>
                        <label class="col-md-3">Nama Karyawan / User</label>
                        <label class="col-md-3">Password Lama</label>
                        <label class="col-md-3">Password Baru</label>
                        <div class="col-sm-3">
                            <input type="text" name="iuser" id="iuser" class="form-control input-sm" required="" readonly="" value="<?= $data->username; ?>">
                            <input type="hidden" name="iuserold" class="form-control input-sm" required="" value="<?= $data->username; ?>">
                            <input type="hidden" name="idcompany" class="form-control input-sm" required="" value="<?= $data->id_company; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="eusername" onkeyup="clearname(this);" class="form-control input-sm" value="<?= $data->e_name; ?>">
                        </div>
                        <div class="col-sm-3 position-relative">
                            <input type="hidden" name="pasworold" class="form-control input-sm" value="<?= $data->e_password; ?> ">
                            <input type="password" name="passwordoldd" id="passwordoldd" class="form-control input-sm" value="">
                            <i id="toggle_icon_password_old" class="fa fa-eye toggle-password text-muted"
                                onclick="togglePasswordVisibility('passwordoldd', 'toggle_icon_password_old')"
                                style="position: absolute; right: 1.5rem; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            </i>
                        </div>
                        <div class="col-sm-3 position-relative">
                            <input type="password" name="passwordnew" id="passwordnew" class="form-control input-sm" value="">
                            <i id="toggle_icon_password_new" class="fa fa-eye toggle-password text-muted"
                                onclick="togglePasswordVisibility('passwordnew', 'toggle_icon_password_new')"
                                style="position: absolute; right: 1.5rem; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            </i>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Atasan</label>
                        <label class="col-md-3">User Salesman <input type="checkbox" id="user_salesman_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <label class="col-md-3">User Kas RV <input type="checkbox" id="user_kas_rv_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <label class="col-md-3">User Kas PV <input type="checkbox" id="user_kas_pv_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <div class="col-sm-3">
                            <select name="username_atasan" id="username_atasan" class="form-control select2" autocomplete="off" value="">
                                <?php if ($data->username_atasan != null) { ?>
                                    <option value="<?= $data->username_atasan ?>" selected><?= $data->e_name_atasan ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="iuser_salesman[]" id="iuser_salesman" class="form-control select2" multiple="multiple">
                                <?php foreach ($usersalesman as $iusersalesman): ?>
                                    <option value="<?php echo $iusersalesman->id; ?>" <?= (!empty($data->id_salesman) && in_array($iusersalesman->id, json_decode($data->id_salesman))) ? 'selected' : '' ?>><?= $iusersalesman->e_sales; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="usersalesmantotal" value="<?= count($usersalesman); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="iuser_kas_rv[]" id="iuser_kas_rv" class="form-control select2" multiple="multiple">
                                <?php foreach ($userkasrv as $iuserkasrv): ?>
                                    <option value="<?php echo $iuserkasrv->i_rv_type; ?>" <?= (!empty($data->i_rv_type) && in_array($iuserkasrv->i_rv_type, json_decode($data->i_rv_type))) ? 'selected' : '' ?>><?= $iuserkasrv->e_rv_type_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="userkasrvtotal" value="<?= count($userkasrv); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="iuser_kas_pv[]" id="iuser_kas_pv" class="form-control select2" multiple="multiple">
                                <?php foreach ($userkaspv as $iuserkaspv): ?>
                                    <option value="<?php echo $iuserkaspv->i_pv_type; ?>" <?= (!empty($data->i_pv_type) && in_array($iuserkaspv->i_pv_type, json_decode($data->i_pv_type))) ? 'selected' : '' ?>><?= $iuserkaspv->e_pv_type_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="userkaspvtotal" value="<?= count($userkaspv); ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-6">User Area <input type="checkbox" id="user_area_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <label class="col-md-6">User Area Kas <input type="checkbox" id="user_area_kas_checkbox"> <span class="text-muted">Pilih Semua</span></label>
                        <div class="col-sm-6">
                            <select name="iuser_area[]" id="iuser_area" class="form-control select2" multiple="multiple">
                                <?php foreach ($userarea as $iuserarea): ?>
                                    <option value="<?php echo $iuserarea->i_area; ?>|<?= $iuserarea->id ?>" <?= (!empty($data->iuser_area) && in_array($iuserarea->i_area . '|' . $iuserarea->id, json_decode($data->iuser_area))) ? 'selected' : '' ?>><?= $iuserarea->e_area; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="userareatotal" value="<?= count($userarea); ?>">
                        </div>
                        <div class="col-sm-6">
                            <select name="iuser_area_kas[]" id="iuser_area_kas" class="form-control select2" multiple="multiple">
                                <?php foreach ($userarea as $iuserarea): ?>
                                    <option value="<?php echo $iuserarea->id ?>" <?= (!empty($data->iuser_area_kas) && in_array($iuserarea->id, json_decode($data->iuser_area_kas))) ? 'selected' : '' ?>><?= $iuserarea->e_area; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="userareakastotal" value="<?= count($userarea); ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-offset-3 col-sm-12">
                            <button type="submit" class="btn btn-success btn-rounded btn-sm" id="btn-submit"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            <span align="justify">
                                <font face="Courier New" color="red" size="3" id="message">*Note : Isi Password Lama dan Password baru </font>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-6">
                    <div class="form-group row">
                    </div>
                </div> -->
                </form>
            </div>
        </div>
    </div>
    <!-- <div class="col-sm-4">
    <select name="iuser_area[]" id="iuser_area" class="form-control select2" multiple="multiple">
        <?php foreach (json_decode($data->iuser_area) as $key => $iuserarea): ?>
            <option value="<?php echo $iuserarea; ?>" selected><?= json_decode($data->e_area)[$key]; ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div class="col-sm-4">
    <select name="iuser_salesman[]" id="iuser_salesman" class="form-control select2" multiple="multiple">
        <?php foreach (json_decode($data->id_salesman) as $key => $iusersalesman): ?>
            <option value="<?php echo $iusersalesman; ?>" selected><?= json_decode($data->e_sales)[$key]; ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div class="col-sm-4">
    <select name="iuser_kas_rv[]" id="iuser_kas_rv" class="form-control select2" multiple="multiple">
        <?php foreach (json_decode($data->i_rv_type) as $key => $iuserkasrv): ?>
            <option value="<?php echo $iuserkasrv; ?>" selected><?= json_decode($data->e_rv_type_name)[$key]; ?></option>
        <?php endforeach; ?>
    </select>
</div>  -->
    <script>
        $(document).ready(function() {
            $(".select2").select2();
            checkselectall($('#iuser_area').val()?.length, $('#userareatotal').val(), $('#user_area_checkbox'));
            checkselectall($('#iuser_area_kas').val()?.length, $('#userareakastotal').val(), $('#user_area_kas_checkbox'));
            checkselectall($('#iuser_salesman').val()?.length, $('#usersalesmantotal').val(), $('#user_salesman_checkbox'));
            checkselectall($('#iuser_kas_rv').val()?.length, $('#userkasrvtotal').val(), $('#user_kas_rv_checkbox'));
            checkselectall($('#iuser_kas_pv').val()?.length, $('#userkaspvtotal').val(), $('#user_kas_pv_checkbox'));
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

        function checkselectall(select, total, checkbox) {
            if (select == total) {
                checkbox.prop('checked', true);
            }
        }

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
                        i_user: $('#iuser').val()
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

        /** global variable */
        var STATUS_PASSWORD = false;

        function validateStringPassword(_password) {
            const regex = /^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>])(?=.{8,})/;
            return regex.test(_password);
        }
        const errorPasswordMessage = (_param) => `Password ${_param}setidaknya harus terdiri dari 8 karakter, mengandung huruf kapital dan sebuah simbol.`;

        $('input[name="passwordnew"]').on('input', function(e) {
            const password = $(this).val();
            $('#message').text('');
            if (password !== '') {
                if (!validateStringPassword(password)) {
                    $('#message').text(errorPasswordMessage(''))
                    STATUS_PASSWORD = false;
                    $('#btn-submit').attr('disabled', true);
                } else {
                    $('#message').text('')
                    STATUS_PASSWORD = true;
                    $('#btn-submit').attr('disabled', false);
                }
            } else {
                $('#message').text('');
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