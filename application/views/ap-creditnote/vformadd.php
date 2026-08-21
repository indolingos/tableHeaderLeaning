<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal novalidate', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" onchange="number();" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_ap_cn" id="i_ap_cn" readonly="" required autocomplete="off" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                            </div>
                            <?php /*
                            <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            */ ?>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_ap_cn" name="d_ap_cn" class="form-control input-sm date" required onchange="number();" value="<?= date("d-m-Y"); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="isupplier" id="isupplier" required class="form-control select2">
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nama CoA</label>
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-3">Jumlah (Rp)</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="id_coa" id="id_coa" required class="form-control select2">
                                <?php if ($data_coa) {
                                    foreach ($data_coa as $row): ?>
                                        <option value="<?= $row->id; ?>">
                                            <?= $row->i_coa . " - " . $row->e_coa_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input name="ireferensi" id="ireferensi" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" onkeyup="reformat(this);" name="vtotal" id="vtotal" class="form-control input-sm" value="0">
                        </div>
                        <div class="col-sm-3">
                            <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-5 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        /* setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, null, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, null, false);
        }); */
        number();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_ap_cn').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_ap_cn').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    $(document).ready(function() {
        $('#isupplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/supplier'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        })

        /* $('#id_coa').select2({
            placeholder: 'Pilih CoA',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/coa'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }) */
    });

    function konfirm() {
        var vtotal = $('#vtotal').val();
        var id_coa = $('#id_coa').val();
        ada = false;
        if (vtotal == '0' || id_coa == null) {
            swal('Data belum lengkap !!!');
            return false;
        } else {
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }
    }

    $('#vtotal')
        .on('focus', function(e) {
            if ($(this).val() == '0') {
                $(this).val('')
            }
        })
        .on('blur', function(e) {
            if ($(this).val() == '') {
                $(this).val('0')
            }
        })
        .on('input', function(e) {
            onlyangka(e.target);
            reformat(e.target);
            calculate();
        });

    function calculate() {
        let vtotal = parseFloat($('#vtotal').val().replaceAll(",", ""));
        if (isNaN(vtotal)) {
            vtotal = 0;
        }
    }
</script>