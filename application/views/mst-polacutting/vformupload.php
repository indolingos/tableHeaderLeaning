<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/upload_template_validation'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="form-group">
                    <label class="col-md-6">Upload File</label>
                    <label class="col-md-6 text-right" for="input-file-now">Extention nya harus .xls</label>
                    <input type="file" id="input-file-now" name="userfile" class="dropify" /><br>
                    <button type="button" id="upload" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-upload mr-1"></i>&nbsp;&nbsp;Upload</button>
                    <a id="href" href="<?= base_url() . $folder . '/Cform/download_template'; ?>"><button type="button" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Format</button></a>
                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5" id="wrapper-panel-validation">
    <div class="col-lg-12">
        <div class="panel panel-info" id="panel-validation">
            <div class="panel-heading">
                <i class="fa fa-list mr-3"></i>Result
            </div>
            <div class="panel-body table-responsive">
                <div class="row mb-5">
                    <div class="col-12">
                        <div id="result_message"></div>
                    </div>
                </div>
                <hr />
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive" id="table_result_wrapper">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');

        $("#upload").on("click", function() {
            const userfile = $('input[type=file]')[0].files[0];
            if (userfile == null || userfile == 'undefined' || userfile == '') {
                alert('File belum upload');
                return false;
            }

            var formData = new FormData();
            formData.append('userfile', $('input[type=file]')[0].files[0]);
            $.ajax({
                type: "POST",
                url: "<?= base_url($folder . '/cform/upload_template_validation'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                /* async:false, */
                beforeSend: function() {
                    $("#main").block({
                        message: '<img src="assets/images/loading.gif" alt="" /><h1>Please Waiting...</h1>',
                        css: {
                            border: "none",
                            background: "none",
                        },
                    });
                },
                complete: function() {
                    $("#main").unblock();
                },
                success: function(responses) {
                    let response = JSON.parse(responses);
                    console.log(response);

                    /** clear old response */
                    $('#result_message').empty();
                    $('#table_result_wrapper').empty();

                    if (response.status == 'success') {
                        let html = `<span class="text-success">${response.message}</span>`;
                        $('#result_message').html(html);
                    }

                    if (response.data.invalid && response.data.invalid.length >= 1) {
                        /** build table invalid result */
                        buildTableInvalidResult(response.data.invalid);
                    }


                    $("#main").unblock();
                },
            });
        });

        $('.dropify').dropify();

        function buildTableInvalidResult(data) {

            let html = `<p class="text-dark mb-4">Terdapat ${data.length ?? 0} data tidak valid.</p>`;
            html += `<table class="table table-danger table-bordered table-hover mb-5">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode Barang</th>
                                <th>Warna</th>
                                <th>Size</th>
                                <th>Kode Material</th>
                                <th>Bagian</th>
                                <th>Panjang<br/>Gelaran</th>
                                <th>Set</th>
                                <th>Kebutuhan<br/>Bis-bisan</th>
                                <th>Ukuran<br/>Bis-bisan</th>
                                <th>Tipe<br/>Makloon</th>
                                <th>Kain<br/>Utama</th>
                                <th>Dibudgetkan</th>
                                <th>Jahit</th>
                                <th>Packing</th>
                                <th>Marker</th>
                            </tr>
                        </thead>
                        <tbody>`;
            data.map((obj, index) => {
                html += `<tr>
                                        <td>${index+1}</td>
                                        <td>${obj.i_product}</td>
                                        <td>${obj.e_warna}</td>
                                        <td>${obj.e_size}</td>
                                        <td>${obj.i_material}</td>
                                        <td>${obj.e_bagian}</td>
                                        <td class="text-right">${obj.v_gelar}</td>
                                        <td class="text-right">${obj.v_set}</td>
                                        <td class="text-right">${obj.v_bisbisan}</td>
                                        <td class=>${obj.jenis_potong}</td>
                                        <td>${obj.input_type_makloon}</td>
                                        <td>${(obj.f_kain_utama) == '1' ? 'TRUE' : (obj.kain_utama == '') ? 'FALSE' : obj.kain_utama}</td>
                                        <td>${(obj.f_budgeting) == '1' ? 'TRUE' : (obj.f_budgeting == '') ? 'FALSE' : obj.f_budgeting}</td>
                                        <td>${(obj.f_jahit) == '1' ? 'TRUE' : (obj.f_jahit == '') ? 'FALSE' : obj.f_jahit}</td>
                                        <td>${(obj.f_packing) == '1' ? 'TRUE' : (obj.f_packing == '') ? 'FALSE' : obj.f_packing}</td>
                                        <td>${obj.e_marker}</td>
                                    </tr>`
            });

            html += `</tbody>
                    </table>`;

            $('#table_result_wrapper').html(html);
        }

    });
</script>