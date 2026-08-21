<div class="container-fluid">
    <?= $this->pquery->form_remote_tag([
                    'id' => 'form-company',
                    'url' => site_url($folder.'/cform/update_company'),
                    'update' => '#pesan',
                    'type' => 'post',
                    'class' => 'form-horizontal'
    ]); ?>

    <div class="col-lg-12">
        <div id="pesan"></div>
    </div>

    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-2">Kode</label>
                        <label class="col-md-4">Nama Perusahaan</label>
                        <label class="col-md-6">Alamat Perusahaan</label>
                        <div class="col-sm-2">
                            <input type="hidden" name="icompany" value="<?= $data->id ?>">
                            <input type="text" name="short" class="form-control input-sm" required="" onkeyup="gede(this); clearcode(this);" maxlength="5" value="<?= $data->short ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="ecompany" class="form-control input-sm" value="<?= $data->name ?>" onkeyup="clearname(this);" maxlength="50" readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea name="ecompanyaddress" class="form-control input-sm" onkeyup="clearname(this);" maxlength="50" rows="3"><?= $data->e_company_address ?></textarea>
                        </div>
                    </div>          
                    <div class="form-group row">
                        <label class="col-md-3">Tarif PPh</label>
                        <label class="col-md-3">Jenis PPh</label>
                        <label class="col-md-3" for="f_jasa">Status Perusahaan Jasa</label>
                        <label class="col-md-3">Jenis Group</label>
                        <div class="col-sm-3">
                            <input type="text" name="ntarif" class="form-control input-sm" required="" onkeyup="angkahungkul(this)" value="<?= $data->n_tarif ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_jenis_pph" class="form-control select2 input-sm">
                                <?php foreach($jenis_pph as $row) { ?>
                                    <option value="<?= $row->id ?>" <?= ($row->id == $data->id_jenis_pph) ? 'selected' : '' ?>><?= $row->e_jenis_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <?php 
                            $is_checked_f_jasa = '';
                            if (@$data->f_jasa == 't') {
                                $is_checked_f_jasa = 'checked';
                            } 
                            ?>
                            <input type="checkbox" name="f_jasa" id="f_jasa" class="" style="height: 20px; width: 20px;" <?= $is_checked_f_jasa ?>>
                        </div>
                        <div class="col-sm-3">
                            <select name="e_jenis_company">
                                <?php foreach($list_e_jenis_company as $i) { ?>
                                    <option value="<?= $i ?>" <?= ($i == $data->e_jenis_company) ? 'selected' : '' ?>><?= ucwords($i) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3" for="f_plus_ppn">Penggunaan PPN</label>
                        <label class="col-md-3" for="f_stock_gudang_jadi">Penggunaan Stock Gudang Jadi</label>
                        <label class="col-md-3" for="f_hitungan_jahit">Penggunaan Hitungan Jahit</label>
                        <label class="col-md-3" for="f_rfid">Penggunaan RFID</label>
                        <div class="col-sm-3">
                            <?php 
                            $is_checked_f_plus_ppn = '';
                            if (@$data->f_plus_ppn == 't') {
                                $is_checked_f_plus_ppn = 'checked';
                            } 
                            ?>
                            <input type="checkbox" name="f_plus_ppn" id="f_plus_ppn" class="" style="height: 20px; width: 20px;" <?= $is_checked_f_plus_ppn ?>>
                        </div>

                        <div class="col-sm-3">
                            <?php 
                            $is_checked_f_stock_gudang_jadi = '';
                            if (@$data->f_stock_gudang_jadi == 't') {
                                $is_checked_f_stock_gudang_jadi = 'checked';
                            } 
                            ?>
                            <input type="checkbox" name="f_stock_gudang_jadi" id="f_stock_gudang_jadi" class="" style="height: 20px; width: 20px;" <?= $is_checked_f_stock_gudang_jadi ?>>
                        </div>

                        <div class="col-sm-3">
                            <?php 
                            $is_checked_f_hitungan_jahit = '';
                            if (@$data->f_hitungan_jahit == 't') {
                                $is_checked_f_hitungan_jahit = 'checked';
                            } 
                            ?>
                            <input type="checkbox" name="f_hitungan_jahit" id="f_hitungan_jahit" class="" style="height: 20px; width: 20px;" <?= $is_checked_f_hitungan_jahit ?>>
                        </div>

                        <div class="col-sm-3">
                            <?php 
                            $is_checked_f_rfid = '';
                            if (@$data->f_rfid == 't') {
                                $is_checked_f_rfid = 'checked';
                            } 
                            ?>
                            <input type="checkbox" name="f_rfid" id="f_rfid" class="" style="height: 20px; width: 20px;" <?= $is_checked_f_rfid ?>>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3" for="f_plus_meterai">Penggunaan Meterai</label>
                        <label class="col-md-3">Limit Meterai</label>
                        <label class="col-md-3">Nilai Meterai</label>
                        <label class="col-md-3">Tanggal Gabung</label>
                        <div class="col-sm-3">
                            <?php 
                            $is_checked_f_plus_meterai = '';
                            $is_meterai_required = '';
                            if (@$data->f_plus_meterai == 't') {
                                $is_checked_f_plus_meterai = 'checked';
                                $is_meterai_required = 'required';
                            } 
                            ?>
                            <input type="checkbox" name="f_plus_meterai" id="f_plus_meterai" class="" style="height: 20px; width: 20px;" <?= $is_checked_f_plus_meterai ?>>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_meterai_limit" class="form-control input-sm" onkeyup="angkahungkul(this); reformat(this);" value="<?= formatRoundOrInt($data->v_meterai_limit) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}" <?= $is_meterai_required ?>>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_meterai" class="form-control input-sm" onkeyup="angkahungkul(this); reformat(this);" value="<?= formatRoundOrInt($data->v_meterai) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}" <?= $is_meterai_required ?>>
                        </div>                            
                        <div class="col-sm-3">
                            <?php $d_join_date = '';
                            if (@$data->d_join_date != null) {
                                $d_join_date = $data->d_join_date;
                            }
                            ?>
                            <input type="text" name="d_join_date" class="form-control input-sm date" value="<?= date('d-m-Y', strtotime($d_join_date)) ?>" >
                        </div>
                    </div> 

                    <div class="form-group row">
                        <div class="col-md-6">
                            <label>Stempel</label>

                            <div class="btn-group" style="display: block;">
                                <label class="btn btn-default btn-sm mb-0">
                                    <i class="fa fa-upload"></i>
                                    Upload Gambar
                                    <input type="file" id="e_path_stempel" name="e_path_stempel" accept=".png" hidden>
                                </label>

                                <button type="button" id="btn-clear-stempel" class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i>
                                    Bersihkan
                                </button>
                                <input type="hidden" id="delete_stempel" name="delete_stempel" value="0">
                            </div>

                            <small class="text-muted font-italic">
                                Format: PNG (Untuk hasil terbaik gunakan background transparant), Maksimal 2 MB
                            </small>

                            <?php if (!empty($data->e_path_stempel)) : ?>
                                <div class="mt-2">
                                    <img
                                        id="stempel_preview"
                                        src="<?= base_url('assets/stempel/' . $data->e_path_stempel); ?>"
                                        style="border:1px solid #ddd; max-height: 200px; object-fit: contain; padding:5px; width: 100%">
                                </div>
                            <?php else : ?>
                                <div class="mt-2">
                                    <img
                                        id="stempel_preview" src=""
                                        style="display:none; border:1px solid #ddd; max-height: 200px; object-fit: contain; padding:5px; width: 100%;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label>Logo Kop Surat</label>

                            <div class="btn-group" style="display: block;">
                                <label class="btn btn-default btn-sm mb-0">
                                    <i class="fa fa-upload"></i>
                                    Upload Gambar
                                    <input type="file" id="e_path_kop_surat" name="e_path_kop_surat" accept=".png" hidden>
                                </label>

                                <button type="button" id="btn-clear-kop-surat" class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i>
                                    Bersihkan
                                </button>

                                <input type="hidden" id="delete_kop_surat" name="delete_kop_surat" value="0">
                            </div>

                            <small class="text-muted font-italic">
                                Format: PNG (Untuk hasil terbaik gunakan background transparant), Maksimal 2 MB
                            </small>

                            <?php if (!empty($data->e_path_kop_surat)) : ?>
                                <div class="mt-2">
                                    <img
                                        id="kop_surat_preview"
                                        src="<?= base_url('assets/kopsurat/' . $data->e_path_kop_surat); ?>"
                                        style="border:1px solid #ddd; max-height: 200px; object-fit: contain; padding:5px; width: 100%">
                                </div>
                            <?php else : ?>
                                <div class="mt-2">
                                    <img
                                        id="kop_surat_preview" src=""
                                        style="display:none; border:1px solid #ddd; max-height: 200px; object-fit: contain; padding:5px; width: 100%;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    
                    <div class="form-group row">
                        <div class="col-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                        <div class="col-3">
                            <button type="submit" class="btn btn-success btn-block btn-sm" id="btn-submit"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- detail company, referensi nya ke table tr_constant  -->
     <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-body">
                <table class="table table-hover table-striped table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 280px; ">Konstan</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list_key_constant->result() as $row) { ?>
                            <tr>
                                <td style="width: 280px; "><?= ucwords($row->alias) ?></td>
                                <td>
                                    <input type="text" class="form-control input-sm" name="items[<?= $row->constant ?>]" value="<?= $row->detail_constant ?>">
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
     </div>
    </form>
</div>
<script>
    $('#form-company').removeAttr('onsubmit');
    $('#form-company').on('submit', function(e){
        e.preventDefault();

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

    $('#e_path_stempel').on('change', function() {
        const file = this.files[0];
        if (!file) {
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Maksimal 2 MB');
            $(this).val('');
            return;
        }

        if (file.type !== 'image/png') {
            alert('Tipe file tidak didukung!');
            $(this).val('');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            $('#stempel_preview')
                .attr('src', e.target.result)
                .show();
        };

        reader.readAsDataURL(file);
    });

    $('#e_path_kop_surat').on('change', function() {
        const file = this.files[0];
        if (!file) {
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Maksimal 2 MB');
            $(this).val('');
            return;
        }

        if (file.type !== 'image/png') {
            alert('Tipe file tidak didukung!');
            $(this).val('');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            $('#kop_surat_preview')
                .attr('src', e.target.result)
                .show();
        };

        reader.readAsDataURL(file);
    });

    $('#btn-clear-stempel').click(function() {
        $('#stempel_preview').hide();
        $('#e_path_stempel').val('');
        $('#delete_stempel').val(1);
    });

    $('#btn-clear-kop-surat').click(function() {
        $('#kop_surat_preview').hide();
        $('#e_path_kop_surat').val('');
        $('#delete_kop_surat').val(1);
    });

    $(document).ready(function() {
        $(`select`).select2({
            width: '100%',
            minimumResultsForSearch: 11
        });

        showCalendar('.date');
    })
</script>