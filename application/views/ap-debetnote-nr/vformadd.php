<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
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
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-4">Supplier</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="">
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
                                <input type="text" name="i_dn_nr" id="i_dn_nr" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <!-- <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> -->
                        </div>
                        <div class="col-sm-2">
                            <input id="d_dn_nr" name="d_dn_nr" class="form-control input-sm date" value="<?= date("d-m-Y"); ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <select name="isupplier" id="isupplier" class="form-control select2">
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nama CoA</label>
                        <label class="col-md-2">Nomor Referensi</label>
                        <label class="col-md-2">Tanggal Referensi</label>
                        <label class="col-md-2">Nilai Kotor (Rp) </label>
                        <label class="col-md-1">Potongan (Rp) </label>
                        <label class="col-md-2">Nilai Bersih (Rp) </label>
                        <div class="col-sm-3">
                            <select name="id_coa" id="id_coa" class="form-control select2">
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input name="ireferensi" id="ireferensi" class="form-control input-sm">
                        </div>
                        <div class="col-sm-2">
                            <input name="dreferensi" id="dreferensi" class="form-control input-sm" value="<?= date("d-m-Y"); ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="vgross" id="vgross" class="form-control input-sm text-right" value="0" autocomplete="off">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" name="vdisc" id="vdisc" class="form-control input-sm text-right" value="0" autocomplete="off">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="vtotal" id="vtotal" class="form-control input-sm text-right" value="0" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-5 col-sm-10">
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
    // $(document).ready(function () {
    //     $('.select2').select2();
    //     // showCalendar('.date_normal',0,null,<?= date_closing($folder) ?>);
    //     showCalendar('#dreferensi',null, 0);
    //     setTimeout(async () => {
    //         const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
    //         showCalendarMaxDate('.date',0,null,maxDateTransaksi,true);
    //     },500);

    //     $(`#ibagian, #iarea`).on('change', async function() {
    //         const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
    //         showCalendarMaxDate('.date',0,null,maxDateTransaksi,false);
    //     });
    //     number();
    // });

    let isInitializing = true;

    $(document).ready(function() {

        $('.select2').select2();

        showCalendar('#dreferensi', null, 0);

        setTimeout(async () => {

            const maxDateTransaksi = await getMaxDateTransaksi(
                '<?= $this->i_menu ?>',
                '<?= $folder ?>',
                $('#ibagian').val(),
                $('#iarea').val()
            );

            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);

            isInitializing = false;
            number();

        }, 500);

        $('#ibagian, #iarea, #d_dn_nr').on('change', function() {
            if (isInitializing) return;
            number();
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });



    $("#i_dn_nr").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_dn_nr').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_dn_nr').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    // $('#ceklis').click(function(event) {
    //     if($('#ceklis').is(':checked')){
    //         $("#i_dn_nr").attr("readonly", false);
    //     }else{
    //         $("#i_dn_nr").attr("readonly", true);
    //         $("#ada").attr("hidden", true);
    //         number();
    //     }
    // });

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

        $('#id_coa').select2({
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
        })
    });

    function konfirm() {
        var ibagian = $('#ibagian').val();
        var vtotal = $('#vtotal').val();
        var id_coa = $('#id_coa').val();
        var isupplier = $('#isupplier').val();

        var ada = false;

        if (!ibagian) {
            swal('Bagian Pembuat belum dipilih !!');
            return false;
        }

        if (!isupplier) {
            swal('Supplier belum dipilih !!');
            return false;
        }

        if (!id_coa) {
            swal('COA belum dipilih !!');
            return false;
        }

        if (!vtotal || parseFloat(vtotal) <= 0) {
            swal('Jumlah Rp belum diisi atau tidak boleh 0 / Minus !!');
            return false;
        }

        if (ada) {
            return false;
        }

        return true;
    }


    $('#vgross, #vdisc')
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
        let vgross = parseFloat($('#vgross').val().replaceAll(",", ""));
        let vdisc = parseFloat($('#vdisc').val().replaceAll(",", ""));

        if (isNaN(vgross)) vgross = 0;
        if (isNaN(vdisc)) vdisc = 0;

        let vtotal = vgross - vdisc;

        if (vtotal < 0) vtotal = 0; // kalau tidak boleh minus, kalau boleh hapus ini
        $('#vtotal').val(vtotal.toString());
        reformat(document.getElementById('vtotal'));
    }


    function onlyangka(x) {
        x.value = x.value.replace(/[^\d.-]/g, '');
    }

    function reformat(input) {
        /* var num = input.value.replace(/\,/g, ""); */
        var num = input.value.replace(/[^\d.-]/g, '');
        if (!isNaN(num)) {
            if (num.indexOf(".") > -1) {
                num = num.split(".");
                num[0] = num[0]
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
                if (num[1].length > 2) {
                    alert("maksimum 2 desimal !!!");
                    num[1] = num[1].substring(0, num[1].length - 1);
                }
                input.value = num[0] + "." + num[1];
            } else {
                input.value = num
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
            }
        } else {
            alert("input harus numerik !!!");
            input.value = input.value.substring(0, input.value.length - 1);
        }
    }
</script>