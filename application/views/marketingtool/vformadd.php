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
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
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
                                <select name="ibagian" id="ibagian" class="form-control select2" required=""
                                    onchange="number();">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row): ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->i_bagian == 'MKT01') ? 'selected' : '' ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="text" name="dok_mkt" id="dok_mkt" readonly="" autocomplete="off"
                                        onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17"
                                        class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="dmkt" name="dmkt" class="form-control input-sm date"
                                    onchange="number();" required="" readonly
                                    value="<?= date("d-m-Y"); ?>">
                            </div>
                            <div class="col-sm-3">
                                <select name="kode_salesman" id="kode_salesman" class="form-control select2" required=""
                                    onchange="number();">
                                    <?php if ($kodesalesman) {
                                        foreach ($kodesalesman as $row): ?>
                                            <option value="<?= $row->id; ?>">
                                                <?= $row->e_sales; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="kode_customer" id="kode_customer" class="form-control select2" required=""
                                    onchange="number();">
                                    <?php if ($kodecustomer) {
                                        foreach ($kodecustomer as $row): ?>
                                            <option value="<?= $row->id; ?>">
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
                                <textarea class="form-control input-sm" name="eremark" id="eremark" placeholder="Keterangan"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12">Jenis Pengajuan</label>
                            <?php if ($mkt_jenis->num_rows() > 0) {
                                foreach ($mkt_jenis->result() as $row) { ?>
                                    <div class="col-sm-12">
                                        <input type="radio" class="form-check-input mkt_jenis" name="mkt_jenis" id="mkt_jenis<?= $row->id ?>" value="<?= $row->id ?>" onchange="showForm(this, <?= $row->id ?>)">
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
    <div class="panel panel-info card_mkt_jenis" style="display: none;" id="detail">
        <div class="panel-body">
            <div class="col-sm-12">
                <div class="isian"></div>
                <div class="form-group row">
                    <label class="col-md-6">Surat Pengajuan :</label>
                    <label class="col-md-6">Proposal Toko :</label>
                    <div class="col-md-6">
                        <input type="file" class="input-file-now dropify" id="attachment_mkttools1" name="attachment_mkttools1[]" multiple>
                    </div>
                    <div class="col-md-6">
                        <input type="file" class="input-file-now dropify" id="attachment_mkttools2" name="attachment_mkttools2[]" multiple>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12">
                        <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-2"><i
                                class="fa fa-save mr-2"></i>Simpan</button>
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2"
                            onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i
                                class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        <button type="button" id="send" hidden="true"
                            class="btn btn-primary btn-rounded btn-sm mr-2"><i
                                class="fa fa-paper-plane-o mr-2"></i>Send</button>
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
        number();

        $(`#kode_customer`).change(function() {
            $(`input[type='radio'][name='mkt_jenis']`).prop("disabled", false);
        });

        $('.dropify').dropify();
    });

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
            url: "<?= base_url($folder . '/cform/simpan'); ?>",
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
                        showConfirmButton: true,
                    }, function() {
                        show(<?= $folder; ?> + '/cform/index/' + <?= $dfrom . "/" . $dto; ?>, '#main');
                    });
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
                        <input type="text" class="form-control input-sm" placeholder="Diskon yang Diminta (%)" id="n_diskon" name="n_diskon" maxlength="2" onkeyup="angkahungkul(this);hitungeta();">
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