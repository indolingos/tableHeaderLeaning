<div class="row">
    <div class="col-md-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-pencil fa-lg"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a></div>
            <div class="panel-wrapper collapse in" aria-expanded="true">
                <div class="panel-body">
                    <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'novalidate', 'id' => 'formThrottle')); ?>
                    <div id="pesan"></div>
                    <div class="form-body">
                        <h3 class="box-title">Data Bank</h3>
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Jenis Kas / Bank</label>
                                    <select class="form-control select2" id="id_kas_type" name="id_kas_type" data-placeholder="Kas / Bank" required>
                                        <?php if ($type) { ?>
                                            <?php foreach ($type as $key) { ?>
                                                <option value="<?= $key->id; ?>" <?= ($key->id == @$data->id_kas_type) ? 'selected' : ''; ?>><?= $key->e_kas_type_name; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">CoA</label>
                                    <select class="form-control select2" id="id_coa" name="id_coa" data-placeholder="Pilih CoA" required>
                                        <option value="<?= @$data->id_coa; ?>"><?= $data->e_coa_name; ?></option>
                                    </select>
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Kode Kas / Bank</label>
                                    <input type="hidden" readonly id="id" name="id" required class="form-control input-sm clear" value="<?= @$data->id; ?>">
                                    <input type="text" id="i_bank" name="i_bank" required class="form-control input-sm clear" value="<?= @$data->i_bank; ?>" maxlength="7" placeholder="012">
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Nama Kas / Bank</label>
                                    <input type="text" id="e_bank_name" name="e_bank_name" value="<?= @$data->e_bank_name; ?>" required class="form-control input-sm clear" maxlength="200" placeholder="Bank BCA Cimahis">
                                </div>
                            </div>
                            <!--/span-->
                        </div>
                        <!--/row-->
                        <?php $disabled = (@$data->id_kas_type == '1') ? 'disabled' : ''; ?>
                        <?php $disabled_plafond = (@$data->i_jenis_bank != 'prk') ? 'disabled' : ''; ?>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Jenis Bank</label>
                                    <select class="form-control select2 disabled" <?= $disabled; ?> name="i_jenis_bank" id="i_jenis_bank" data-placeholder="Pilih Jenis Bank" required>
                                        <?php if ($jenis) { ?>
                                            <?php foreach ($jenis as $key) { ?>
                                                <option value="<?= $key->i_jenis; ?>" <?= ($key->i_jenis == @$data->i_jenis_bank) ? 'selected' : ''; ?>><?= $key->e_jenis_name; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Nomor Rekening</label>
                                    <input type="text" id="e_nomor_rekening" <?= $disabled; ?> name="e_nomor_rekening" value="<?= @$data->e_nomor_rekening; ?>" required class="form-control input-sm disabled clear" maxlength="50" placeholder="010.100.1233">
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Nama Pemilik Rekening</label>
                                    <input type="text" id="e_nama_rekening" <?= $disabled; ?> name="e_nama_rekening" required class="form-control input-sm disabled clear" maxlength="200" value="<?= @$data->e_nama_rekening; ?>" placeholder="<?= check_constant('NmRek'); ?>">
                                </div>
                            </div>
                            <!--/span-->
                            <!--/span-->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">Plafon</label>
                                    <input type="text" id="v_plafond" <?= $disabled; ?> <?= $disabled_plafond; ?> name="v_plafond" onfocus="if($(this).val()==0){$(this).val('');};" onblur="if($(this).val()==''){$(this).val(0);};" onkeyup="angkahungkul(this); reformat(this);" required class="form-control input-sm disabled clear" value="<?= @$data->v_plafond; ?>" placeholder="1.000.000,00">
                                </div>
                            </div>
                            <!--/span-->
                        </div>
                        <!--/row-->
                        <h3 class="box-title">Data Lainnya</h3>
                        <hr>
                        <div class="row">
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label>Area</label>
                                    <select class="form-control select2" name="id_area" data-placeholder="Pilih Area" required>
                                        <?php if ($area) { ?>
                                            <?php foreach ($area as $key) { ?>
                                                <option value="<?= $key->id; ?>" <?= ($key->id == @$data->id_area) ? 'selected' : ''; ?>><?= $key->e_area; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Berlaku Mulai</label>
                                    <input type="text" readonly class="form-control date input-sm" name="d_berlaku_awal" value="<?= formatdmY(@$data->d_berlaku_awal); ?>">
                                </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Berlaku Sampai</label>
                                    <input type="text" readonly class="form-control date input-sm" name="d_berlaku_akhir" value="<?= formatdmY(@$data->d_berlaku_akhir); ?>">
                                </div>
                            </div>
                            <!--/span-->
                        </div>
                        <!--/row-->
                    </div>
                    <div class="form-actions">
                        <button type="button" id="submit" class="btn btn-success">
                            <i class="fa fa-lg fa-save mr-2"></i>Update
                        </button>
                        <button type="button" class="btn btn-inverse" onclick="show('<?= $folder; ?>/cform/','#main'); return false;">
                            <i class="fa-lg ti-arrow-circle-left mr-2"></i>Kembali
                        </button>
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
        Calendar('.date');
        $('#id_coa').select2({
            placeholder: 'Pilih CoA',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_CoA'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        'id_kas_type': $('#id_kas_type').val()
                    }
                    return query;
                },
                processResults: function(data) {
                    // Jika ingin menampilkan "kode - nama" di dropdown
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.id,
                                text: item.text, // atau item.data.e_coa_name kalau ada
                                data: item.data
                            };
                        })
                    };
                },
                cache: true
            }
        });

        // Contoh jika ingin event on change
        $('#id_coa').on('change', function() {
            $('#id_area').val('');
            $('#id_area').html('');
            var selected = $(this).select2('data')[0];
            if (selected) {
                $('#i_bank').val(selected.data['i_coa']);
                $('#e_bank_name').val(selected.data['e_coa_name']);
            }
        });

        // Contoh jika ingin event on change
        $('#i_jenis_bank').on('change', function() {
            if ($(this).val() == 'prk') {
                $("#v_plafond").attr("disabled", false);
            } else {
                $("#v_plafond").attr("disabled", true);
            }
            $("#e_nomor_rekening").val("");
        });

        // Contoh jika ingin event on change
        $('#id_kas_type').on('change', function() {
            $('.clear').val('');
            $('#id_coa').val('');
            $('#id_coa').html('');
            if ($(this).val() == '1') {
                $('.disabled').attr('disabled', true);
            } else {
                $('.disabled').attr('disabled', false);
            }
        });
    });

    // --- Tombol submit diklik ---
    $('#submit').off('click').on('click', function(e) {
        e.preventDefault();
        var form = $('form')[0];

        // ✅ Jalankan validasi HTML5
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // --- Validasi custom plafon PRK ---
        var jenisBank = $('#i_jenis_bank').val();
        var id_kas_type = $('#id_kas_type').val();
        var plafon = parseFloat($('#v_plafond').val().replace(/,/g, '')) || 0;

        if (id_kas_type == '2' && jenisBank === 'prk' && plafon <= 0) {
            swal("Maaf :(", "Nilai plafon wajib lebih besar dari 0 untuk jenis bank PRK!", "error");
            $('#v_plafond').focus();
            return;
        }

        // ✅ Kirim via AJAX manual (tanpa plugin)
        var $form = $('form');
        var formData = $form.serialize();

        SubmitThrottle.start($(`button[id=submit]`), 'Menyimpan...')

        $.ajax({
            type: $form.attr('method'),
            url: $form.attr('action'),
            data: formData,
            success: function(response) {
                $('#pesan').html(response);
                $("input, select").attr("disabled", true);
            },
            error: function(xhr) {
                swal("Gagal", "Terjadi kesalahan saat menyimpan data!", "error");
                $("#submit").attr("disabled", false);
                console.error(xhr.responseText);
            },
            complete: function() {
                SubmitThrottle.stop($(`button[id=submit]`));
            }
        });
    });
</script>