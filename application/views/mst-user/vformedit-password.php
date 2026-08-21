<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i>
                Update Password
                <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update-password'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="iuser">Username</label>
                            <input type="text" name="iuser" id="iuser" class="form-control input-sm" required="" readonly="" value="<?= $data->username; ?>">
                            <input type="hidden" name="idcompany" class="form-control input-sm" required="" value="<?= $data->id_company; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="eusername">Nama Karyawan / User</label>
                            <input type="text" name="eusername" onkeyup="clearname(this);" class="form-control input-sm" value="<?= $data->e_name; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-4">
                            <label for="password_old">Password Lama</label>
                            <div class="position-relative">
                                <input type="password" name="password_old" id="password_old" class="form-control input-sm" value="" required>
                                <i id="toggle_icon_password_old" class="fa fa-eye toggle-password text-muted"
                                    onclick="togglePasswordVisibility('password_old', 'toggle_icon_password_old')"
                                    style="position: absolute; right: 1.5rem; top: 70%; transform: translateY(-30%); cursor: pointer;">
                                </i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="password_new">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password_new" id="password_new" class="form-control input-sm" value="" autocomplete="off" required>
                                <i id="toggle_icon_password_new" class="fa fa-eye toggle-password text-muted"
                                    onclick="togglePasswordVisibility('password_new', 'toggle_icon_password_new')"
                                    style="position: absolute; right: 1.5rem; top: 70%; transform: translateY(-30%); cursor: pointer;">
                                </i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="password_confirm">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirm" id="password_confirm" class="form-control input-sm" value="" autocomplete="off" required>
                                <i id="toggle_icon_password_confirm" class="fa fa-eye toggle-password text-muted"
                                    onclick="togglePasswordVisibility('password_confirm', 'toggle_icon_password_confirm')"
                                    style="position: absolute; right: 1.5rem; top: 70%; transform: translateY(-30%); cursor: pointer;">
                                </i>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-3 col-sm-12 mb-4">
                            <span align="justify">
                                <font face="Courier New" color="red" size="3" id="message">*Note : Isi Password Lama dan Password baru </font>
                            </span>
                        </div>
                        <div class="col-sm-offset-3 col-sm-12">
                            <button type="submit" class="btn btn-success btn-rounded btn-sm" id="btn-submit" disabled> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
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
        <?php // foreach (json_decode($data->iuser_area) as $key=>$iuserarea):
        ?>
            <option value="<?php // echo $iuserarea;
                            ?>" selected><?php // json_decode($data->e_area)[$key];
                                                                    ?></option>
        <?php // endforeach; 
        ?>
    </select>
</div>
<div class="col-sm-4">
    <select name="iuser_salesman[]" id="iuser_salesman" class="form-control select2" multiple="multiple">
        <?php // foreach (json_decode($data->id_salesman) as $key=>$iusersalesman):
        ?>
            <option value="<?php // echo $iusersalesman;
                            ?>" selected><?php // json_decode($data->e_sales)[$key];
                                                                        ?></option>
        <?php //endforeach; 
        ?>
    </select>
</div>
<div class="col-sm-4">
    <select name="iuser_kas_rv[]" id="iuser_kas_rv" class="form-control select2" multiple="multiple">
        <?php // foreach (json_decode($data->i_rv_type) as $key=>$iuserkasrv):
        ?>
            <option value="<?php // echo $iuserkasrv;
                            ?>" selected><?php // json_decode($data->e_rv_type_name)[$key];
                                                                    ?></option>
        <?php // endforeach; 
        ?>
    </select>
</div>  -->
    <script>
        /** global variable */
        var STATUS_PASSWORD_NEW = false;
        var STATUS_PASSWORD_CONFIRM = false


        $(document).ready(function() {
            $(".select2").select2();
            checkselectall($('#iuser_area').val()?.length, $('#userareatotal').val(), $('#user_area_checkbox'));
            checkselectall($('#iuser_salesman').val()?.length, $('#usersalesmantotal').val(), $('#user_salesman_checkbox'));
            checkselectall($('#iuser_kas_rv').val()?.length, $('#userkasrvtotal').val(), $('#user_kas_rv_checkbox'));
            $("#user_area_checkbox").click(function() {
                ischeck(this, 'iuser_area');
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

        function validateStringPassword(_password) {
            const regex = /^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>])(?=.{8,})/;
            return regex.test(_password);
        }
        const errorPasswordMessage = (_param) => `Password ${_param}setidaknya harus terdiri dari 8 karakter, mengandung huruf kapital dan sebuah simbol.`;

        $('input[name="password_new"]').on('input', function(e) {
            const password = $(this).val();
            $('#message').text('');
            if (!validateStringPassword(password)) {
                $('#message').text(errorPasswordMessage('Baru '))
                STATUS_PASSWORD_NEW = false;
            } else {
                STATUS_PASSWORD_NEW = true;
            }

            toggleButtonUpdate();
        });

        $('input[name="password_confirm"]').on('input', function(e) {
            const password = $(this).val();
            $('#message').text('');
            if (!validateStringPassword(password)) {
                $('#message').text(errorPasswordMessage('Konfirmasi '));
                STATUS_PASSWORD_CONFIRM = false;
            } else {
                STATUS_PASSWORD_CONFIRM = true;
            }

            toggleButtonUpdate();
        });

        function toggleButtonUpdate() {
            let param1 = $('input[name="password_old"]').val().length > 0;
            let param2 = false;

            if (STATUS_PASSWORD_NEW && STATUS_PASSWORD_CONFIRM) {
                // check new password is match
                let passwordNew = $('input[name="password_new"]').val();
                let passwordConfirm = $('input[name="password_confirm"]').val();
                if (passwordNew == passwordConfirm) {
                    param2 = true;
                } else {
                    let errorMessage = 'Password Baru dan Password Konfirmasi tidak sama';
                    $('#message').text(errorMessage);
                }
            }

            if (param1 && STATUS_PASSWORD_NEW && STATUS_PASSWORD_CONFIRM) {
                console.log('enable submit');
                $('#btn-submit').attr('disabled', false);
            } else {
                console.log('disable submit');
                $('#btn-submit').attr('disabled', true);
            }
        }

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