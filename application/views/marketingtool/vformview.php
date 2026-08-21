<style>
    .font-11 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 11px;
        height: 20px;
    }

    .font-12 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
    }
</style>
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal')); ?> -->
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> <?= $title; ?> <a href="#"
                        onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-2">Bagian Pembuat</label>
                            <label class="col-sm-2">Nomor Dokumen</label>
                            <label class="col-sm-2">Tanggal Dokumen</label>
                            <label class="col-sm-3">Salesman</label>
                            <label class="col-sm-3">Customer</label>

                            <div class="col-sm-2">
                                <input type="hidden" name="id" id="id" value="<?= $data->id ?>">
                                <select name="ibagian" id="ibagian" class="form-control select2" required=""
                                    onchange="number();" disabled>
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row): ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : '' ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="text" name="dok_mkt" id="dok_mkt" readonly="" autocomplete="off" maxlength="17"
                                        class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="dmkt" name="dmkt" class="form-control input-sm date" required="" readonly
                                    value="<?= $data->d_document_dmy; ?>" disabled>
                            </div>
                            <div class="col-sm-3">
                                <select name="kode_salesman" id="kode_salesman" class="form-control select2" required=""
                                    onchange="number();" disabled>
                                    <?php if ($kodesalesman) {
                                        foreach ($kodesalesman as $row): ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_sales) ? 'selected' : '' ?>>
                                                <?= $row->e_sales; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="kode_customer" id="kode_customer" class="form-control select2" required=""
                                    onchange="number();" disabled>
                                    <?php if ($kodecustomer) {
                                        foreach ($kodecustomer as $row): ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_customer) ? 'selected' : '' ?>>
                                                <?= $row->e_customer_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea class="form-control input-sm" name="eremark" id="eremark" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12">Jenis Pengajuan</label>
                            <?php if ($mkt_jenis->num_rows() > 0) {
                                foreach ($mkt_jenis->result() as $row) { ?>
                                    <div class="col-sm-12">
                                        <input type="radio" class="form-check-input mkt_jenis" name="mkt_jenis" id="mkt_jenis<?= $row->id ?>" value="<?= $row->id ?>" onchange="showForm(this, <?= $row->id ?>)" <?= ($row->id == $data->id_mkt_jenis) ? 'checked' : '' ?> disabled>
                                        <label class="form-check-label" for="mkt_jenis<?= $row->id ?>">&nbsp;<?= $row->e_mkt_name ?> <?= $row->e_remark ?></label>
                                    </div>
                            <?php }
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel panel-info card_mkt_jenis" id="detail">
        <div class="panel-body">
            <div class="col-sm-12">
                <div class="isian">
                    <?php if ($data->id_mkt_jenis == 1) { ?>
                        <h2 class="text-center font-weight-bold mb-5">LOYALITAS</h2>
                        <div class="form-group row">
                            <label class="col-md-4">Jenis Loyalitas :</label>
                            <label class="col-md-4">Estimasi yang diajukan :</label>
                            <label class="col-md-4">Biaya Realisasi :</label>
                            <div class="col-md-4">
                                <select class="form-control input-sm" id="id_loyalitas_type" required data-placeholder="Pilih Jenis Loyalitas" name="id_loyalitas_type" disabled>
                                    <option value="<?= $data->id_loyalitas_type ?>" selected><?= $data->e_mkt_loyal_type ?></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Estimasi yang diajukan (Rp)" value="<?= number_format($data->v_biaya_eta) ?>" id="v_biaya_eta" name="v_biaya_eta" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Biaya realisasi (Rp)" value="<?= number_format($data->v_biaya_realisasi) ?>" id="v_biaya_realisasi" name="v_biaya_realisasi" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                        </div>
                    <?php } else if ($data->id_mkt_jenis == 2) { ?>
                        <h2 class="text-center font-weight-bold mb-5">PROMO</h2>
                        <div class="form-group row">
                            <label class="col-md-3">Jenis Promo :</label>
                            <label class="col-md-2">Diskon yang Diminta (%) :</label>
                            <label class="col-md-2">Target :</label>
                            <label class="col-md-2">Estimasi yang diajukan :</label>
                            <label class="col-md-3">Jenis Tanda Bukti Ke Toko :</label>
                            <div class="col-md-3">
                                <div class="d-flex gap-4">
                                    <?php if ($mkt_jenis_promo->num_rows() > 0) {
                                        foreach ($mkt_jenis_promo->result() as $row) { ?>
                                            <div class="form-check mr-5">
                                                <input type="radio" class="form-check-input id_promo_type" name="id_promo_type" id="id_promo_type<?= $row->id ?>" value="<?= $row->id ?>" <?= ($row->id == $data->id_promo_type) ? 'checked' : '' ?> disabled>
                                                <label class="form-check-label" for="id_promo_type<?= $row->id ?>">&nbsp; <?= $row->e_mkt_name ?></label>
                                            </div>
                                    <?php }
                                    } ?>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control input-sm" placeholder="Diskon yang Diminta (%)" id="n_diskon" name="n_diskon" maxlength="2" onkeyup="hitungeta();" value="<?= $data->n_diskon_request ?>" readonly>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this);hitungeta();" placeholder="Target (Rp)" value="<?= number_format($data->v_target) ?>" id="v_target" name="v_target" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Estimasi yang diajukan (Rp)" value="<?= number_format($data->v_biaya_eta) ?>" id="v_biaya_eta" name="v_biaya_eta" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                            <div class="col-md-3">
                                <select class="form-control input-sm" id="id_promo_type_evidence" required data-placeholder="Pilih Jenis Tanda Bukti Ke Toko" name="id_promo_type_evidence" disabled>
                                    <option value="<?= $data->id_promo_type_evidence ?>" selected><?= $data->e_mkt_evidence_type ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Nomor <?= explode(' - ', $data->e_mkt_evidence_type)[0] ?> :</label>
                            <label class="col-md-6">Biaya Realisasi :</label>
                            <div class="col-md-6">
                                <?php if ($data->id_promo_type_evidence == 1) { ?>
                                    <select class="form-control input-sm" id="i_promo" required data-placeholder="Pilih Promo" name="i_promo" disabled>
                                        <option value="<?= $data->i_promo ?>" selected><?= $data->e_promo_name ?></option>
                                    </select>
                                <?php } else { ?>
                                    <input type="text" class="form-control input-sm" id="i_promo" name="i_promo" value="<?= $data->e_promo_name ?>" readonly>
                                <?php } ?>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Biaya realisasi (Rp)" value="<?= number_format($data->v_biaya_realisasi) ?>" id="v_biaya_realisasi" name="v_biaya_realisasi" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                        </div>
                    <?php } else { ?>
                        <h2 class="text-center font-weight-bold mb-5">MARKETING TOOLS</h2>
                        <div class="form-group row">
                            <label class="col-md-3">Jenis Marketing Tools :</label>
                            <label class="col-md-2">Panjang (CM) :</label>
                            <label class="col-md-2">Lebar (CM) :</label>
                            <label class="col-md-2">Tinggi (CM) :</label>
                            <label class="col-md-3">Ukuran Lainnya :</label>
                            <div class="col-md-3">
                                <select class="form-control input-sm" id="id_mkt_type" required data-placeholder="Pilih Jenis Marketing Tools" name="id_mkt_type" disabled>
                                    <option value="<?= $data->e_mkt_tools_type ?>" selected><?= $data->e_mkt_tools_type ?></option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control input-sm" placeholder="Panjang (CM)" id="n_panjang" name="n_panjang" value="<?= $data->n_panjang ?>" readonly>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control input-sm" placeholder="Panjang (CM)" id="n_lebar" name="n_lebar" value="<?= $data->n_lebar ?>" readonly>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control input-sm" placeholder="Panjang (CM)" id="n_tinggi" name="n_tinggi" value="<?= $data->n_tinggi ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control input-sm" placeholder="A4,F4,A5" id="e_ukuran_lainnya" name="e_ukuran_lainnya" value="<?= $data->e_ukuran_lainnya ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4">Qty :</label>
                            <label class="col-md-4">Estimasi yang diajukan :</label>
                            <label class="col-md-4">Biaya Realisasi :</label>
                            <div class="col-md-4">
                                <input type="number" class="form-control input-sm" placeholder="Qty" id="n_qty" name="n_qty" value="<?= $data->n_qty ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Estimasi yang diajukan (Rp)" value="<?= number_format($data->v_biaya_eta) ?>" id="v_biaya_eta" name="v_biaya_eta" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Biaya realisasi (Rp)" value="<?= number_format($data->v_biaya_realisasi) ?>" id="v_biaya_realisasi" name="v_biaya_realisasi" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="form-group row">
                    <div class="col-md-4">
                        <h3 class="text-center">Attachment 1</h3>
                        <div class="table-responsive">
                            <table id="tabledatay1" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th class="text-center">Nama File</th>
                                        <th class="text-center" width="7%">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $phpArray = str_getcsv(trim($data->e_attach1, '{}'));
                                    $no = 1;
                                    foreach (@$phpArray as $key => $val) { ?>
                                        <tr>
                                            <td class="text-center"><?= $no ?></td>
                                            <td><?= $val ?></td>
                                            <td class="text-center">
                                                <?php if (isImageByExtension($val)) { ?>
                                                    <img id="image_<?= $key ?>"
                                                        src="<?= base_url('import/marketingtool/') .  $val ?>"
                                                        alt="Picture"
                                                        style="display:none;">
                                                    <a href="#" title='Detail' onclick="deuleu('image_<?= $key ?>')"><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;
                                                <?php } else { ?>
                                                    <iframe id="doc_<?= $key ?>" src="<?= base_url() ?>assets/js/ViewerJS/#<?= base_url() ?>/import/marketingtool/<?= $val ?>" frameborder="0" style="display:none;"></iframe>
                                                    <a href="#" title='Detail' onclick="deuleu2('doc_<?= $key ?>')"><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;
                                                <?php } ?>
                                                <a href="<?= base_url($folder . '/cform/download/' . $val) ?>" title='Download'><i class='ti-download text-success'></i></a>
                                            </td>
                                        </tr>
                                    <?php $no++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h3 class="text-center">Attachment 2</h3>
                        <div class="table-responsive">
                            <table id="tabledatay2" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th class="text-center">Nama File</th>
                                        <th class="text-center" width="7%">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $phpArray = str_getcsv(trim($data->e_attach2, '{}'));
                                    $no = 1;
                                    foreach (@$phpArray as $key => $val) {
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $no ?></td>
                                            <td><?= $val ?></td>
                                            <td class="text-center">
                                                <?php if (isImageByExtension($val)) { ?>
                                                    <img id="image2_<?= $key ?>"
                                                        src="<?= base_url('import/marketingtool/') .  $val ?>"
                                                        alt="Picture"
                                                        style="display:none;">
                                                    <a href="#" title='Detail' onclick="deuleu('image2_<?= $key ?>')"><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;
                                                <?php } else { ?>
                                                    <iframe id="doc2_<?= $key ?>" src="<?= base_url() ?>assets/js/ViewerJS/#<?= base_url() ?>/import/marketingtool/<?= $val ?>" frameborder="0" style="display:none;"></iframe>
                                                    <a href="#" title='Detail' onclick="deuleu2('doc2_<?= $key ?>')"><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;
                                                <?php } ?>
                                                <a href="<?= base_url($folder . '/cform/download/' . $val) ?>" title='Download'><i class='ti-download text-success'></i></a>
                                            </td>
                                        </tr>
                                    <?php $no++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h3 class="text-center">Attachment Realisasi</h3>
                        <div class="table-responsive">
                            <table id="tabledatay3" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th class="text-center">Nama File</th>
                                        <th class="text-center" width="7%">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $phpArray = str_getcsv(trim($data->e_attach_realisasi, '{}'));
                                    $no = 1;
                                    foreach (@$phpArray as $key => $val) {
                                    ?>
                                        <tr>
                                            <td class="text-center"><?= $no ?></td>
                                            <td><?= $val ?></td>
                                            <td class="text-center">
                                                <?php if (isImageByExtension($val)) { ?>
                                                    <img id="image3_<?= $key ?>"
                                                        src="<?= base_url('import/marketingtool/') .  $val ?>"
                                                        alt="Picture"
                                                        style="display:none;">
                                                    <a href="#" title='Detail' onclick="deuleu('image3_<?= $key ?>')"><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;
                                                <?php } else { ?>
                                                    <iframe id="doc3_<?= $key ?>" src="<?= base_url() ?>assets/js/ViewerJS/#<?= base_url() ?>/import/marketingtool/<?= $val ?>" frameborder="0" style="display:none;"></iframe>
                                                    <a href="#" title='Detail' onclick="deuleu2('doc3_<?= $key ?>')"><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;
                                                <?php } ?>
                                                <a href="<?= base_url($folder . '/cform/download/' . $val) ?>" title='Download'><i class='ti-download text-success'></i></a>
                                            </td>
                                        </tr>
                                    <?php $no++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12">
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validation/1.20.0/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);

        $(`#dmkt`).on('changeDate', function() {
            number();
        })

        $(`#id_mkt_type`).select2({
            dropdownAutoWidth: true,
            allowClear: true,
            ajax: {
                url: "<?= base_url($folder) ?>/cform/get_mkt_type",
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
        });

        $(`#id_loyalitas_type`).select2({
            dropdownAutoWidth: true,
            allowClear: true,
            ajax: {
                url: "<?= base_url($folder) ?>/cform/get_loyalitas_type",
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
        });

        $(`#id_promo_type_evidence`).select2({
            dropdownAutoWidth: true,
            allowClear: true,
            ajax: {
                url: "<?= base_url($folder) ?>/cform/get_promo_type_evidence",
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
        });

        $(`#i_promo`).select2({
            dropdownAutoWidth: true,
            allowClear: true,
            ajax: {
                url: "<?= base_url($folder) ?>/cform/get_promo_master",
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
        });

        $(`#kode_customer`).change(function() {
            $(`input[type='radio'][name='mkt_jenis']`).prop("disabled", false);
        });

        $('.dropify').dropify();

        document.addEventListener("fullscreenchange", hideOnExitFullscreen);
        document.addEventListener("webkitfullscreenchange", hideOnExitFullscreen);
        document.addEventListener("mozfullscreenchange", hideOnExitFullscreen);
        document.addEventListener("MSFullscreenChange", hideOnExitFullscreen);
    });

    let currentViewer = null;

    function deuleu(index) {
        // Hapus viewer lama kalau ada
        if (currentViewer) {
            currentViewer.destroy();
            currentViewer = null;
        }

        const image = document.getElementById(index);

        // Buat viewer baru
        currentViewer = new Viewer(image, {
            navbar: false,
            toolbar: true,
            fullscreen: true,
            hidden() {
                currentViewer.destroy();
                currentViewer = null;
            }
        });

        // Tampilkan langsung fullscreen
        currentViewer.show(true);
    }

    let activeViewer = null; // simpan iframe aktif

    function deuleu2(index) {
        const iframe = document.getElementById(index);
        activeViewer = iframe;
        iframe.style.display = "block";
        if (iframe.requestFullscreen) {
            iframe.requestFullscreen();
        } else if (iframe.mozRequestFullScreen) { // Firefox
            iframe.mozRequestFullScreen();
        } else if (iframe.webkitRequestFullscreen) { // Chrome, Safari, Opera
            iframe.webkitRequestFullscreen();
        } else if (iframe.msRequestFullscreen) { // IE/Edge
            iframe.msRequestFullscreen();
        }
    }

    // kalau keluar fullscreen → hide iframe lagi
    function hideOnExitFullscreen() {
        if (!document.fullscreenElement && activeViewer) {
            activeViewer.style.display = "none";
            activeViewer = null; // reset
        }
    }

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dmkt').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#dok_mkt').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("form").on('submit', function(event) {
        event.preventDefault();

        var formData = new FormData(event.target);

        $.ajax({
            type: "POST",
            url: "<?= base_url($folder . '/cform/update'); ?>",
            data: formData,
            contentType: false,
            processData: false,
            cache: false,
            success: function(data) {
                var json = JSON.parse(data);
                $("input").attr("disabled", true);
                $("select").attr("disabled", true);
                $("#addrow").attr("disabled", true);
                $("#submit").attr("disabled", true);
                $("#send").attr("hidden", false);
                if (json.sukses == true) {
                    swal({
                        title: "Berhasil!",
                        text: `File Berhasil Simpan :) \n Dok : ${json.kode}`,
                        type: "success",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    show('<?= $folder; ?>/cform', '#main');
                } else {
                    swal({
                        title: "Gagal!",
                        text: `File Gagal Diupload dan Simpan:( \n ${json.kode}`,
                        type: "error",
                        showConfirmButton: false,
                        timer: 2500
                    });
                }
            },
        });
    });

    function showForm(e, id) {
        $(`.card_mkt_jenis`).show();

        $(`.isian`).html('');
        if (id == 1) {
            showLoyalitas();
        } else if (id == 2) {
            showPromo();
        } else {
            showMktTools();
        }
    }

    function showMktTools() {
        $(`.isian`).html(`
		<h2 class="text-center font-weight-bold mb-5">MARKETING TOOLS</h2>
		<div class="form-group row">
            <label class="col-md-3">Jenis Marketing Tools :</label>
            <label class="col-md-2">Panjang (CM) :</label>
            <label class="col-md-2">Lebar (CM) :</label>
            <label class="col-md-2">Tinggi (CM) :</label>
            <label class="col-md-3">Ukuran Lainnya :</label>
			<div class="col-md-3">
                <select class="form-control input-sm" id="id_mkt_type" required data-placeholder="Pilih Jenis Marketing Tools" name="id_mkt_type">
                    <option value=""></option>
                </select>
			</div>
			<div class="col-md-2">
                <input type="number" class="form-control input-sm" placeholder="Panjang (CM)" id="n_panjang" name="n_panjang">
			</div>
			<div class="col-md-2">
                <input type="number" class="form-control input-sm" placeholder="Panjang (CM)" id="n_lebar" name="n_lebar">
			</div>
			<div class="col-md-2">
                <input type="number" class="form-control input-sm" placeholder="Panjang (CM)" id="n_tinggi" name="n_tinggi">
			</div>
			<div class="col-md-3">
                <input type="text" class="form-control input-sm" placeholder="A4,F4,A5" id="e_ukuran_lainnya" name="e_ukuran_lainnya">
			</div>
		</div>
		<div class="form-group row">
            <label class="col-md-6">Qty :</label>
            <label class="col-md-6">Estimasi yang diajukan :</label>
			<div class="col-md-6">
                <input type="number" class="form-control input-sm" placeholder="Qty" id="n_qty" name="n_qty">
			</div>
			<div class="col-md-6">
                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Estimasi yang diajukan (Rp)" value="0" id="v_biaya_eta" name="v_biaya_eta" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}">
			</div>
		</div>	
	`)
        $(`#id_mkt_type`).select2({
            dropdownAutoWidth: true,
            allowClear: true,
            ajax: {
                url: "<?= base_url($folder) ?>/cform/get_mkt_type",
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
        });
    }

    function showLoyalitas() {
        $(`.isian`).html(`
		<h2 class="text-center font-weight-bold mb-5">LOYALITAS</h2>
		<div class="form-group row">
            <label class="col-md-6">Jenis Loyalitas :</label>
            <label class="col-md-6">Estimasi yang diajukan :</label>
			<div class="col-md-6">
                <select class="form-control input-sm" id="id_loyalitas_type" required data-placeholder="Pilih Jenis Loyalitas" name="id_loyalitas_type">
                    <option value=""></option>
                </select>
			</div>
			<div class="col-md-6">
                <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Estimasi yang diajukan (Rp)" value="0" id="v_biaya_eta" name="v_biaya_eta" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}">
			</div>
		</div>	
	`)
        $(`#id_loyalitas_type`).select2({
            dropdownAutoWidth: true,
            allowClear: true,
            ajax: {
                url: "<?= base_url($folder) ?>/cform/get_loyalitas_type",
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
        });
    }

    function showPromo() {
        $.ajax({
            type: "get",
            url: "<?= base_url($folder) ?>/cform/mkt_jenis_promo",
            dataType: "json",
            success: function(data) {
                $(`.isian`).html(`
				<h2 class="text-center font-weight-bold mb-5">PROMO</h2>
				<div class="form-group row">
                    <label class="col-md-3">Jenis Promo :</label>
                    <label class="col-md-2">Diskon yang Diminta (%) :</label>
                    <label class="col-md-2">Target :</label>
                    <label class="col-md-2">Estimasi yang diajukan :</label>
                    <label class="col-md-3">Jenis Tanda Bukti Ke Toko :</label>
					<div class="col-md-3">
                        <div class="d-flex gap-4">
                        ${
                            (data.length > 0) ?
                                data.map((d) => (
                                    `<div class="form-check mr-5">
                                        <input type="radio" class="form-check-input id_promo_type" name="id_promo_type" id="id_promo_type${d.id}" value="${d.id}">
                                        <label class="form-check-label" for="id_promo_type${d.id}">&nbsp; ${d.e_mkt_name}</label>
                                    </div>`
                                )).join('')
                            : '' 
                        }
                        </div>
					</div>
					<div class="col-md-2">
                        <input type="text" class="form-control input-sm" placeholder="Diskon yang Diminta (%)" id="n_diskon" name="n_diskon" maxlength="2" onkeyup="hitungeta();">
					</div>
					<div class="col-md-2">
                        <input type="text" class="form-control input-sm" onkeyup="reformat(this);hitungeta();" placeholder="Target (Rp)" value="0" id="v_target" name="v_target" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}">
					</div>
					<div class="col-md-2">
                        <input type="text" class="form-control input-sm" onkeyup="reformat(this)" placeholder="Estimasi yang diajukan (Rp)" value="0" id="v_biaya_eta" name="v_biaya_eta" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}">
					</div>
					<div class="col-md-3">
                        <select class="form-control input-sm" id="id_promo_type_evidence" required data-placeholder="Pilih Jenis Tanda Bukti Ke Toko" name="id_promo_type_evidence">
                            <option value=""></option>
                        </select>
					</div>
				</div>
			`);

                $(`#id_promo_type_evidence`).select2({
                    dropdownAutoWidth: true,
                    allowClear: true,
                    ajax: {
                        url: "<?= base_url($folder) ?>/cform/get_promo_type_evidence",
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
                });
            },
            error: function() {
                swal("Error :)");
            },
        });
    }

    function hitungeta() {
        diskon = document.getElementById("n_diskon").value;
        target = formatulang(document.getElementById("v_target").value);
        estimasi = "";
        if (diskon != "" && target != "") {
            estimasi = formatcemua((diskon * target) / 100);
            document.getElementById("v_biaya_eta").value = estimasi;
        }
    }
</script>