<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : '' ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                <input type="hidden" name="idocumentold" id="idocumentold" value="<?= $data->i_document; ?>">
                                <input type="text" name="idocument" id="idocument" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" aria-label="Text input with dropdown button" value="<?= $data->i_document; ?>">
                            </div>
                            <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="iarea" id="iarea" class="form-control select2" required="">
                                <?php if ($area) {
                                    foreach ($area as $row): ?>
                                        <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_area) ? 'selected' : '' ?>><?= "[" . $row->i_area . "] - " . $row->e_area; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Jenis</label>
                        <label class="col-md-3">Perkiraan</label>
                        <label class="col-md-2">Saldo</label>
                        <label class="col-md-2">Total</label>
                        <label class="col-md-2">Selisih</label>
                        <div class="col-sm-3">
                            <select name="itype" id="itype" class="form-control select2" required="">
                                <option value="<?= $data->id_rv_type; ?>" selected><?= "[" . $data->i_rv_type_id . "] - " . $data->e_rv_type_name; ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="icoa" id="icoa" class="form-control select2" required="">
                                <option value="<?= $data->id_coa; ?>" selected><?= "[" . $data->i_coa . "] - " . $data->e_coa_name; ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="vsaldo" name="vsaldo" class="form-control input-sm text-right" required="" readonly value="<?= number_format($data->v_saldo) ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="vtotal" name="vtotal" class="form-control input-sm text-right" required="" readonly value="<?= number_format($data->v_total) ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="vselisih" name="vselisih" class="form-control input-sm text-right" required="" readonly value="<?= number_format($data->v_selisih) ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label>Keterangan</label>
                            <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!" required><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="submit" onclick="return validasi();" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail_simpanan">
    <div class="col-sm-12">
        <h3 class="box-title m-b-0">Detail Simpanan</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatay_simpanan" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="80%">Nama</th>
                        <th class="text-center" width="20%">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">Simpanan</td>
                        <td><input type="text" class="form-control input-sm text-right" id="vsimpanan" name="vsimpanan" oninput="angkahungkul(this);reformat(this);hitungtotal();" value="<?= number_format($data->v_simpanan) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}"></td>
                    </tr>
                    <!-- Foreach dari bank coa -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- <input type="hidden" name="jml" id="jml" value="0"> -->
<div class="white-box" id="detail_denominasi">
    <div class="col-sm-12">
        <h3 class="box-title m-b-0">Detail Denominasi</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatay_denominasi" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th class="text-center" width="40%">Jenis</th>
                        <th class="text-center" width="20%">Denominasi</th>
                        <th class="text-center" width="15">Qty</th>
                        <th class="text-center" width="20%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $jenisCount = [];
                    if ($datadetaildenominasi->num_rows() > 0) {
                        foreach ($datadetaildenominasi->result() as $row) {
                            if (!isset($jenisCount[$row->e_jenis])) {
                                $jenisCount[$row->e_jenis] = 0;
                            }
                            $jenisCount[$row->e_jenis]++;
                        }

                        $no = 1;
                        $currentJenis = null;
                        foreach ($datadetaildenominasi->result() as $key => $row) {
                    ?>
                            <tr>
                                <td class="text-center"><?= $no ?></td>
                                <?php if ($currentJenis !== $row->e_jenis): ?>
                                    <!-- tampilkan kolom jenis hanya sekali dengan rowspan -->
                                    <td class="text-center" rowspan="<?= $jenisCount[$row->e_jenis] ?>">
                                        <?= htmlspecialchars($row->e_jenis) ?>
                                    </td>
                                    <?php $currentJenis = $row->e_jenis; ?>
                                <?php endif; ?>
                                <td><input type="hidden" name="items_denominasi[<?= $key ?>][id_denominasi]" id="id_denominasi<?= $key ?>" value="<?= $row->id_denominasi ?>"><input type="text" class="form-control input-sm text-right" name="items_denominasi[<?= $key ?>][v_denominasi]" id="v_denominasi<?= $key ?>" readonly value="<?= number_format($row->v_denominasi) ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this);" /></td>
                                <td><input type="text" class="form-control input-sm text-right" name="items_denominasi[<?= $key ?>][n_qty]" id="n_qty<?= $key ?>" value="<?= number_format($row->n_qty) ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this);reformat(this);hitungsubdenominasi(<?= $key ?>);" /></td>
                                <td><input type="text" class="form-control input-sm text-right" name="items_denominasi[<?= $key ?>][v_total]" id="v_total<?= $key ?>" value="<?= number_format($row->v_total) ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly /></td>
                            </tr>
                    <?php $no++;
                        }
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right font-weight-bold">Total</td>
                        <td><input type="text" class="form-control input-sm text-right" name="v_grand_total_cash" id="v_grand_total_cash" value="0" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly /></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="white-box" id="detail_kasbon">
    <div class="col-sm-12">
        <h3 class="box-title m-b-0">Detail Kasbon</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatay_kasbon" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%">No</th>
                        <th class="text-center">Tgl Kasbon</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Keterangan</th>
                        <th class="text-center" width="20%">Jumlah</th>
                        <th class="text-center" width="3%"><button type="button" id="addrow" class="text-white btn btn-circle btn-info rounded-circle px-2"><i class="ti-plus"></i></button></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $i = 0;
                    if ($datadetailkasbon->num_rows() > 0) {
                        foreach ($datadetailkasbon->result() as $koy => $row) { ?>
                            <tr class='tr<?= $i ?>'>
                                <td class="text-center no">
                                    <spanx id="snum<?= $i ?>"><?= $no ?></spanx>
                                </td>
                                <td><input type="text" id="dkasbon<?= $i ?>" class="form-control input-sm date_item" autocomplete="off" name="items_kasbon[<?= $i ?>][dkasbon]" value="<?= formatdmY($row->d_kasbon) ?>"></td>
                                <td><input type="text" id="enama<?= $i ?>" class="form-control input-sm inputitem" autocomplete="off" name="items_kasbon[<?= $i ?>][enama]" value="<?= $row->e_nama ?>"></td>
                                <td><input type="text" class="form-control input-sm" name="items_kasbon[<?= $i ?>][eremark]" id="eremark<?= $i ?>" placeholder="Jika Ada!" value="<?= $row->e_remark ?>" /></td>
                                <td><input type="text" id="vjumlah<?= $i ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items_kasbon[<?= $i ?>][vjumlah]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($row->v_jumlah) ?>" onkeyup="angkahungkul(this);reformat(this);hitungkasbon();"></td>
                                <td class="text-center"><button data-delete="<?= $i ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                    <?php $no++;
                            $i++;
                        }
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right font-weight-bold">Total</td>
                        <td><input type="text" class="form-control input-sm text-right" name="v_grand_total_kasbon" id="v_grand_total_kasbon" value="0" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" readonly /></td>
                    </tr>
                </tfoot>
            </table>
            <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);

        hitungdenominasi();
        hitungkasbon();

        $('#iarea').change(function(event) {
            $('#itype').val('');
            $('#itype').html('');
            $('#icoa').val('');
            $('#icoa').html('');
            $('#vsaldo').val(0);
            hetang();
        });

        /*----------  Cari Jenis  ----------*/
        $('#itype').select2({
            placeholder: 'Pilih Jenis',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/type'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        iarea: $(`#iarea`).val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#itype').on('select2:select', function(e) {
            const data = e.params.data; // data hasil pilihan
            const typeId = data.userdata?.i_rv_type_id ?? '';

            // Hapus atribut data-type dari semua option (optional)
            $(this).find('option').removeAttr('data-type');

            // Tambahkan atribut ke option yang terpilih
            $(this).find('option[value="' + data.id + '"]').attr('data-type', typeId);

            $('#icoa').val('');
            $('#icoa').html('');
            $('#vsaldo').val(0);
            hetang();

            // console.log('Atribut data-type ditambahkan ke option:', data.id, '=>', typeId);
        });

        $('#icoa').select2({
            placeholder: 'Cari CoA',
            allowClear: false,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/coa_type/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        itype: $('#itype').val(),
                        iarea: $('#iarea').val(),
                        ddocument: $('#ddocument').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#icoa').on('select2:selecting', function(e) {
            const data = e.params.args.data;

            let _data = {
                ibagian: $('#ibagian').val(),
                icoa: data?.userdata?.i_coa,
                ddocument: $('#ddocument').val(),
            }

            // get saldo dari mutasi coa
            $.ajax({
                url: '<?= base_url($folder . '/cform/coa_get_saldo/'); ?>',
                dataType: 'json',
                type: "POST",
                data: _data,
                success: function(response) {
                    const resp = response?.data;

                    let saldo = resp?.n_saldo_akhir;
                    if (isNaN(saldo) || saldo === '' || saldo === undefined) {
                        saldo = 0;
                    }

                    saldo = number_format(saldo, 2);
                    $('#vsaldo').val(formatcemua(saldo));
                    hetang();
                }
            });

        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            // $("select").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#send").attr("hidden", false);
        }); */

        /*----------  GANTI AREA ----------*/
        /* $('#ibagian').change(function(event) {
            $('#iarea').html('');
            $('#iarea').val('');
        }); */
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument, #iarea').change(function(event) {
        number();
        /* clear_table(); */
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'iarea': $('#iarea').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#idocument').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  TAMBAH ITEM CASH OPNAME  ----------*/
    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        $("#jml").val(parseInt(i) + 1);
        var no = $('#tabledatay_kasbon tbody tr .no').length;
        var newRow = `<tr class='tr${i}'>
                            <td class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>
                            <td><input type="text" id="dkasbon${i}" class="form-control input-sm date_item" autocomplete="off" name="items_kasbon[${i}][dkasbon]" value=""></td>
                            <td><input type="text" id="enama${i}" class="form-control input-sm inputitem" autocomplete="off" name="items_kasbon[${i}][enama]" value=""></td>
                            <td><input type="text" class="form-control input-sm" name="items_kasbon[${i}][eremark]" id="eremark${i}" placeholder="Jika Ada!"/></td>
                            <td><input type="text" id="vjumlah${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="items_kasbon[${i}][vjumlah]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);reformat(this);hitungkasbon();"></td>
                            <td class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    `;
        $("#tabledatay_kasbon").prepend(newRow);
        resetno();
        showCalendar('.date_item', 0, null, <?= date_closing($folder) ?>);
        i++;
    });

    function resetno() {
        obj = $('#tabledatay_kasbon tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function hitungtotal() {
        let vsimpanan = parseFloat(formatulang($(`#vsimpanan`).val()));
        let v_grand_total_cash = parseFloat(formatulang($(`#v_grand_total_cash`).val()));
        let v_grand_total_kasbon = parseFloat(formatulang($(`#v_grand_total_kasbon`).val()));
        $(`#vtotal`).val(formatcemua(vsimpanan + v_grand_total_cash + v_grand_total_kasbon));
        hetang();
    }

    function hetang() {
        let vsaldo = parseFloat(formatulang($(`#vsaldo`).val()));
        let vtotal = parseFloat(formatulang($(`#vtotal`).val()));
        $(`#vselisih`).val(formatcemua(vsaldo - vtotal));
    }

    function hitungsubdenominasi(key) {
        let n_qty = parseFloat(formatulang($(`#n_qty${key}`).val()));
        let v_denominasi = parseFloat(formatulang($(`#v_denominasi${key}`).val()));
        $(`#v_total${key}`).val(formatcemua(n_qty * v_denominasi));
        hitungdenominasi();
    }

    function hitungdenominasi() {
        let v_grand_total_cash = 0;
        $(`input[id*=v_total]`).each(function() {
            if ($(this).val() != null && $(this).val() != '') {
                v_grand_total_cash += parseFloat(formatulang($(this).val()));
            }
        });
        $(`#v_grand_total_cash`).val(formatcemua(v_grand_total_cash));
        hitungtotal();
    }

    function hitungkasbon() {
        let v_grand_total_kasbon = 0;
        $(`input[id*=vjumlah]`)?.each(function() {
            if ($(this).val() != null && $(this).val() != '') {
                v_grand_total_kasbon += parseFloat(formatulang($(this).val()));
            }
        });
        $(`#v_grand_total_kasbon`).val(formatcemua(v_grand_total_kasbon));
        hitungtotal();
    }

    /*----------  HAPUS TR  ----------*/
    $("#tabledatay_kasbon").on("click", ".ibtnDel", function(event) {
        $('#tabledatay_kasbon tbody .tr' + $(this).data('delete') + '').remove()
        // $(this).closest(".tr"+$(this).data('delete')).remove();

        obj = $('#tabledatay_kasbon tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });

        hitungkasbon();
    })

    /*----------  VALIDASI UPDATE DATA  ----------*/
    /* $("#submit").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null) && ($('#itype').val() != '' || $('#itype').val() != null) && ($('#icoa').val() != '' || $('#icoa').val() != null)) {
            if ($('#vselisih').val() < 0) {
                swal('Selisih tidak boleh minus!');
                return false;
            } else {
                if ($('#jml').val() == 0) {
                    swal('Isi item minimal 1!');
                    return false;
                } else {
                    $("#tabledatay_kasbon tbody tr").each(function() {
                        $(this).find("td input").each(function() {
                            if ($(this).val() == '' || $(this).val() == null) {
                                swal('Inputan Detail Kasbon tidak boleh kosong');
                                ada = true;
                            }
                        });
                    });
                    if (!ada) {
                        swal({
                            title: "update Data Ini?",
                            text: "Anda Dapat Membatalkannya Nanti",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            confirmButtonColor: 'LightSeaGreen',
                            confirmButtonText: "Ya, update!",
                            closeOnConfirm: false
                        }, function() {
                            $.ajax({
                                type: "POST",
                                data: $("form").serialize(),
                                url: '<?= base_url($folder . '/cform/update/'); ?>',
                                dataType: "json",
                                success: function(data) {
                                    if (data.sukses == true) {
                                        $('#id').val(data.id);
                                        swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                        $("input").attr("disabled", true);
                                        $("select").attr("disabled", true);
                                        $("#submit").attr("disabled", true);
                                        $("#addrow").attr("disabled", true);
                                        $("#send").attr("hidden", false);
                                    } else if (data.sukses == 'ada') {
                                        swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                    } else {
                                        swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                                    }
                                },
                                error: function() {
                                    swal("Maaf", "Data Gagal Diupdate :(", "error");
                                }
                            });
                        });
                    } else {
                        return false;
                    }
                }
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    }); */

    function validasi() {
        if (parseFloat($('#vselisih').val()) < 0) {
            swal('Selisih tidak boleh minus!');
            return false;
        }

        if (parseFloat($(`#vtotal`).val()) <= 0) {
            swal('Total tidak boleh kosong atau 0!');
            return false;
        }

        return true;
    }

    function clear_table() {
        $("#tabledatay_kasbon > tbody").remove();
        $("#jml").val(0);
        hitungkasbon();
    }
</script>