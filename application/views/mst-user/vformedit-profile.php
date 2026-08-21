<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i>
                Update Profile
                <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                </a>
            </div>
            <div class="panel-body table-responsive">
                <?php // $this->pquery->form_remote_tag(array('url' => site_url($folder.'/cform/update-profile'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle'));
                ?>
                <?= $this->pquery->form_remote_tag([
                    'id' => 'form-profile',
                    'url' => site_url($folder . '/cform/update_profile'),
                    'update' => '#pesan',
                    'type' => 'post',
                    'class' => 'form-horizontal'
                ]); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="iuser">Username</label>
                            <input type="text" name="iuser" id="iuser" class="form-control input-sm" readonly="" value="<?= $data->username; ?>">
                            <input type="hidden" name="idcompany" class="form-control input-sm" value="<?= $data->id_company; ?>">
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
                                <input type="password" name="password_old" id="password_old" class="form-control input-sm" value="">
                                <i id="toggle_icon_password_old" class="fa fa-eye toggle-password text-muted"
                                    onclick="togglePasswordVisibility('password_old', 'toggle_icon_password_old')"
                                    style="position: absolute; right: 1.5rem; top: 70%; transform: translateY(-30%); cursor: pointer;">
                                </i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="password_new">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password_new" id="password_new" class="form-control input-sm" value="" autocomplete="off">
                                <i id="toggle_icon_password_new" class="fa fa-eye toggle-password text-muted"
                                    onclick="togglePasswordVisibility('password_new', 'toggle_icon_password_new')"
                                    style="position: absolute; right: 1.5rem; top: 70%; transform: translateY(-30%); cursor: pointer;">
                                </i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="password_confirm">Konfirmasi Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirm" id="password_confirm" class="form-control input-sm" value="" autocomplete="off">
                                <i id="toggle_icon_password_confirm" class="fa fa-eye toggle-password text-muted"
                                    onclick="togglePasswordVisibility('password_confirm', 'toggle_icon_password_confirm')"
                                    style="position: absolute; right: 1.5rem; top: 70%; transform: translateY(-30%); cursor: pointer;">
                                </i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-offset-3 col-sm-12">
                            <span class="font-italic" id="message">*Note : Untuk mengubah password, harap isi password lama dan password baru</span><br />
                            <span class="font-italic text-danger" id="message_error"></span>
                        </div>
                    </div>
                    <hr />

                    <!-- upload ttd -->
                    <div class="form-group row">
                        <div class="col-md-12">
                            <label>Tanda Tangan Digital</label>

                            <div class="btn-group" style="display: block;">
                                <label class="btn btn-default btn-sm mb-0">
                                    <i class="fa fa-upload"></i>
                                    Upload Gambar
                                    <input type="file" id="signature_image" name="signature_image" accept=".jpg,.jpeg,.png" hidden>
                                </label>

                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#modal-signature">
                                    <i class="fa fa-pencil"></i>
                                    Buat Tanda Tangan
                                </button>

                                <button type="button" id="btn-clear-signature" class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i>
                                    Bersihkan
                                </button>
                            </div>

                            <small class="text-muted">
                                Format: PNG (Untuk hasil terbaik gunakan background transparant), Maksimal 2 MB
                            </small>

                            <?php if (!empty($data->signature_image)) : ?>
                                <div class="mt-2">
                                    <img
                                        id="signature_preview"
                                        src="<?= base_url('assets/signature/' . $data->signature_image); ?>"
                                        style="border:1px solid #ddd; max-height: 200px; object-fit: contain; padding:5px; width: 100%">
                                </div>

                                <!-- <div class="mt-2">
                                    <label>
                                        <input type="checkbox" name="delete_signature" value="1">
                                        Hapus tanda tangan
                                    </label>
                                </div> -->
                            <?php else : ?>
                                <div class="mt-2">
                                    <img
                                        id="signature_preview" src=""
                                        style="display:none; border:1px solid #ddd; max-height: 200px; object-fit: contain; padding:5px; width: 100%;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr />

                    <div class="form-group row">
                        <div class="col-sm-offset-3 col-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm"
                                onclick='window.location.reload()'><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>

                        <div class="col-sm-offset-3 col-3">
                            <button type="submit" class="btn btn-success btn-block btn-sm" id="btn-submit" disabled> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                        </div>
                    </div>
                </div>
                <!-- <div class="form-group row">
                    <div class="col-md-12">
                        <label>Preview Tanda Tangan</label>
                        <div id="signature-container" style=" min-height:120px; border:1px dashed #ccc; padding:10px; text-align:center; background:#fafafa;">
                            <img id="signature-preview" style=" max-height:100px; display:none;">
                        </div>
                    </div>
                </div> -->
                <input type="hidden" name="signature_base64" id="signature_base64">
                <input type="hidden" id="delete_signature" name="delete_signature" value="0">
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-signature" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Buat Tanda Tangan</h4>
                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">
                        &times;
                    </button>
                </div>

                <div class="modal-body">
                    <canvas
                        id="signature-pad"
                        width="800"
                        height="250"
                        style="
                        border:1px solid #ddd;
                        width:100%;
                        cursor:crosshair;
                        background:#fff;
                    ">
                    </canvas>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" id="btn-reset-signature">Clear</button>
                    <button type="button" class="btn btn-success" id="btn-save-signature">Gunakan Tanda Tangan</button>
                </div>
            </div>
        </div>
    </div>


    <script>
        $('#form-profile').removeAttr('onsubmit');
        $('#form-profile').on('submit', function(e) {
            e.preventDefault();
            if (!validatePasswordChange()) {
                return false;
            }
            const formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function() {
                    $('#btn-submit')
                        .prop('disabled', true)
                        .html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                },

                success: function(response) {
                    $('#pesan').html(response);
                },

                error: function(xhr) {
                    $('#pesan').html(
                        '<div class="alert alert-danger">Upload gagal.</div>'
                    );
                    console.error(xhr);
                },

                complete: function() {
                    $('#btn-submit')
                        .prop('disabled', false)
                        .html('<i class="fa fa-save"></i>&nbsp;&nbsp;Update');
                }
            });
        });

        $(document).ready(function() {
            const canvas = document.getElementById('signature-pad');

            const signaturePad =
                new SignaturePad(canvas, {
                    minWidth: 1,
                    maxWidth: 2
                });

            $('#btn-reset-signature').click(function() {
                signaturePad.clear();
            });

            $('#btn-save-signature').click(function() {
                if (signaturePad.isEmpty()) {
                    alert('Silakan buat tanda tangan terlebih dahulu.');
                    return;
                }
                const base64 = signaturePad.toDataURL('image/png');
                $('#signature_base64').val(base64);
                $('#signature_preview')
                    .attr('src', base64)
                    .show();
                // remove uploaded file
                $('#signature_image').val('');
                $('#modal-signature').modal('hide');

                toggleButtonUpdate();
            });

            $('#signature_image').on('change', function() {
                const file = this.files[0];
                if (!file) {
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    alert('Maksimal 2 MB');
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#signature_preview')
                        .attr('src', e.target.result)
                        .show();
                    // remove drawing result
                    $('#signature_base64').val('');
                };

                reader.readAsDataURL(file);

                toggleButtonUpdate();
            });

        })
    </script>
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
            $('#message_error').text('');
            if (!validateStringPassword(password)) {
                $('#message_error').text(errorPasswordMessage('Password Baru tidak valid!'));
                STATUS_PASSWORD_NEW = false;
            } else {
                STATUS_PASSWORD_NEW = true;
            }

            toggleButtonUpdate();
        });

        $('input[name="password_confirm"]').on('input', function(e) {
            const password = $(this).val();
            $('#message_error').text('');
            if (!validateStringPassword(password)) {
                $('#message_error').text(errorPasswordMessage('Konfirmasi '));
                STATUS_PASSWORD_CONFIRM = false;
            } else {
                STATUS_PASSWORD_CONFIRM = true;
            }

            toggleButtonUpdate();
        });

        function toggleButtonUpdate() {

            let passwordValid = false;

            if (
                $('input[name="password_old"]').val().length > 0 &&
                STATUS_PASSWORD_NEW &&
                STATUS_PASSWORD_CONFIRM
            ) {
                let passwordNew = $('#password_new').val();
                let passwordConfirm = $('#password_confirm').val();

                if (passwordNew === passwordConfirm) {
                    passwordValid = true;
                    $('#message_error').text('');
                } else {
                    $('#message_error').text('Password Baru dan Password Konfirmasi tidak sama');
                }
            }

            let signatureChanged =
                $('#delete_signature').val() == 1 ||
                $('#signature_base64').val().length > 0 ||
                ($('#signature_preview').attr('src') || '') != '';

            $('#btn-submit').prop('disabled', !(passwordValid || signatureChanged));
        }

        function toggleButtonUpdate_old() {
            let param1 = $('input[name="password_old"]').val().length > 0;
            let param2 = false;

            if (STATUS_PASSWORD_NEW && STATUS_PASSWORD_CONFIRM) {
                // check new password is match
                let passwordNew = $('input[name="password_new"]').val();
                let passwordConfirm = $('input[name="password_confirm"]').val();
                if (passwordNew == passwordConfirm) {
                    param2 = true;
                    console.log('enable submit');
                    $('#btn-submit').attr('disabled', false);
                } else {
                    let errorMessage = 'Password Baru dan Password Konfirmasi tidak sama';
                    $('#message_error').text(errorMessage);
                    console.log('disable submit');
                    $('#btn-submit').attr('disabled', true);
                }
            }

            if (param1 && STATUS_PASSWORD_NEW && STATUS_PASSWORD_CONFIRM) {
                console.log('enable submit');
                $('#btn-submit').attr('disabled', false);
            } else {
                console.log('disable submit');
                $('#btn-submit').attr('disabled', true);
            }

            if ($('#delete_signature').val() == 1 || $('#signature_base64').val().length > 0 || $('#signature_preview').attr('src') != '') {
                $('#btn-submit').attr('disabled', false);
            } else {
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

        $('#signature_image').on('change', function() {
            const file = this.files[0];
            if (!file) {
                $('#signature_preview').hide();
                return;
            }

            const allowed = [
                'image/jpeg',
                'image/png'
            ];

            if (!allowed.includes(file.type)) {
                alert('File harus JPG atau PNG');
                $(this).val('');
                $('#signature_preview').hide();
                return;
            }

            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('Ukuran file maksimal 2 MB');
                $(this).val('');
                $('#signature_preview').hide();
                return;
            }

            if (file.type !== 'image/png') {
                alert('Tipe file tidak didukung!');
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#signature_preview')
                    .attr('src', e.target.result)
                    .show();
            };

            reader.readAsDataURL(file);
            toggleButtonUpdate();
        });

        $('#btn-clear-signature').click(function() {
            $('#signature_preview').hide();
            $('#signature_base64').val('');
            $('#signature_image').val('');
            $('#delete_signature').val(1);

            toggleButtonUpdate();
        });

        function validatePasswordChange() {
            const passwordOld = $('#password_old').val().trim();
            const passwordNew = $('#password_new').val();
            const passwordConfirm = $('#password_confirm').val();

            // Skip validation if password old is empty
            if (passwordOld === '') {

                // jika password lama kosong tapi password baru atau confirm terisi
                if (passwordNew !== '' || passwordConfirm !== '') {
                    $('#message_error').text('Jika tidak ingin mengubah password, harap kosongkan password baru dan password konfirmasi!');
                    return false;
                }

                return true;
            }

            // New password required
            if (passwordNew === '') {
                $('#message_error').text('Password Baru wajib diisi.');
                return false;
            }

            // Confirm password required
            if (passwordConfirm === '') {
                $('#message_error').text('Konfirmasi Password wajib diisi.');
                return false;
            }

            // Must contain:
            // - lowercase
            // - uppercase
            // - number
            // - special character
            // - minimum 8 chars
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/;

            if (!regex.test(passwordNew)) {
                $('#message_error').text(
                    'Password Baru minimal 8 karakter, mengandung huruf besar, huruf kecil, angka dan simbol.'
                );
                return false;
            }

            // Match validation
            if (passwordNew !== passwordConfirm) {
                $('#message_error').text(
                    'Password Baru dan Password Konfirmasi tidak sama.'
                );
                return false;
            }

            $('#message_error').text('');
            return true;
        }

        /** validasi submit */
        $('#btn-submit').click(function() {
            if (!validatePasswordChange()) {
                return false;
            }

            return true;
        });
    </script>
