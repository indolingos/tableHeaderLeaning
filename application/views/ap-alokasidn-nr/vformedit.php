<style type="text/css">
    .select2-results__options {
        font-size: 14px !important;
    }

    .select2-selection__rendered {
        font-size: 12px;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                        onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-2">Bagian Pembuat</label>
                            <label class="col-md-2">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-3">Nomor DN Non Retur</label>
                            <label class="col-md-3">Tanggal DN Non Retur</label>
                            <input type="hidden" name="id" id="id" value="<?= $data->i_alokasi ?>" />
                            <div class="col-md-2">
                                <select class="form-control select2 input-sm" id="ibagian" disabled>
                                    <option value="<?= $data->id_bagian ?>" selected><?= $data->e_bagian_name ?></option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control input-sm" name="i_document" id="i_document" value="<?= $data->i_alokasi_id ?>" readonly="" autocomplete="off">
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control input-sm date" name="d_document" id="d_document" value="<?= date('d-m-Y', strtotime($data->d_alokasi)) ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->i_dn ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->d_dn ?>" readonly="">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Supplier</label>
                            <label class="col-md-3">CoA</label>
                            <label class="col-md-1">Jml Bayar</label>
                            <label class="col-md-5">Keterangan DN Non Retur</label>
                            <div class="col-md-3">
                                <input type="text" required="" class="form-control input-sm" readonly value="<?= $data->e_supplier_name; ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" required="" class="form-control input-sm" readonly value="<?= $data->e_coa_name; ?>">
                            </div>
                            <div class="col-md-1">
                                <input type="hidden" name="jml" id="jml" value="0">
                                <input type="text" name="v_jumlah" id="vjumlah"
                                    class="form-control input-sm text-right" value="Rp. <?= formatRoundOrInt($data->v_jumlah) ?>" readonly>
                            </div>

                            <div class="col-md-5">
                                <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-block btn-sm">
                                        <i class="fa fa-save"></i>&nbsp;&nbsp;Update
                                    </button>&nbsp;
                                </div>
                            <?php } ?>

                            <?php if ($data->i_status == '1') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm">
                                        <i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send
                                    </button>&nbsp;
                                </div>
                                <!--  <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm">
                                        <i class="fa fa-trash"></i>&nbsp;&nbsp;Delete
                                    </button>&nbsp;
                                </div> -->
                                <div class="col">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;">
                                        <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali
                                    </button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm">
                                        <i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel
                                    </button>&nbsp;
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm"
                                        onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;">
                                        <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali
                                    </button>&nbsp;
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Alokasi</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center" width="15%;">No. Nota</th>
                                <th class="text-center" width="15%;">Faktur Supplier</th>
                                <th class="text-center" width="11%;">Tgl. Nota</th>
                                <th class="text-center" width="12%;">Nilai Nota Alokasi</th>
                                <th class="text-center" width="12%;">Jml Bayar</th>
                                <th class="text-center" width="12%;">Sisa Nota</th>
                                <th class="text-center" width="17%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datadetail as $item) {
                                $i++; ?>
                                <tr id="tr<?= $i; ?>">
                                    <input type="hidden" name="items[<?= $i ?>][id]" value="<?= $item->i_alokasi_item ?>" />
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    </td>
                                    <td><?= $item->i_nota ?></td>
                                    <td><?= $item->i_faktur_supplier ?></td>
                                    <td><?= $item->d_nota ?></td>
                                    <td class="text-right">
                                        Rp <?= formatRoundOrInt($item->v_nota_before) ?>
                                    </td>
                                    <td class="text-right">
                                        Rp <?= formatRoundOrInt($item->v_jumlah) ?>
                                    </td>
                                    <td class="text-right">
                                        Rp <?= formatRoundOrInt($item->v_sisa) ?>
                                    </td>

                                    <td>
                                        <select class="form-control input-sm input-select2-eremark" name="items[<?= $i ?>][eremark]" id="eremark<?= $i ?>">
                                            <option value="<?= $item->e_remark ?>"><?= $item->e_remark ?></option>
                                        </select>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            /*rules : {
                ddocument : {
                    australianDate : true
                }
            },*/
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        // $('#ialokasi').mask('SSS-0000-000000S');        
        $('.select2').select2();
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        // showCalendar('.date',0,null,<?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
        hitung();

        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idnota' + i).select2({
                placeholder: 'Cari Nota',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/referensi/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            idcustomer: $('#idcustomer').val(),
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
            })
        }
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #d_document').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/generate_nomor_dokumen'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#ialokasi").attr("readonly", false);
        } else {
            $("#ialokasi").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/
    $("#ialokasi").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#ialokasi').val() != $('#ialokasiold').val())) {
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

    /*----------  HAPUS TR  ----------*/
    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
        hitung();
    })

    /*----------  GET DETAIL  ----------*/
    function getdetail(id) {
        $.ajax({
            type: "post",
            data: {
                'idnota': $('#idnota' + id).val(),
                'idcustomer': $('#idcustomer').val(),
            },
            url: '<?= base_url($folder . '/cform/getdetailref'); ?>',
            dataType: "json",
            success: function(data) {
                if (typeof data[0] != 'undefined') {
                    ada = false;
                    for (var i = 1; i <= $('#jml').val(); i++) {
                        if (($('#idnota' + id).val() == $('#idnota' + i).val()) && (i != id)) {
                            swal("Maaf :(", "No. Nota : " + data[0].i_document + " sudah ada !!!!!", "error");
                            $("#tabledatay tbody tr td #idnota" + id).each(function() {
                                $(this).closest("tr").remove();
                            });
                            ada = true;
                            break;
                        } else {
                            ada = false;
                        }
                    }
                    if (!ada) {
                        $('#dnota' + id).val(data[0].d_document);
                        $('#groupfaktur' + id).val(data[0].groupfaktur);
                        $('#vnilai' + id).val(formatcemua(data[0].v_sisa));
                        if (parseInt(formatulang($('#vjumlahsisa').val())) > parseInt(formatulang(data[0].v_sisa))) {
                            $('#vbayar' + id).val(formatcemua(data[0].v_sisa));
                        } else if ((parseInt(formatulang($('#vjumlahsisa').val())) < parseInt(formatulang(data[0].v_sisa))) && (parseInt(formatulang($('#vjumlahsisa').val())) > 0)) {
                            $('#vbayar' + id).val(formatcemua($('#vjumlahsisa').val()));
                        } else {
                            $('#vbayar' + id).val(0);
                        }
                        $('#vbayar' + id).focus();
                        hitung();
                    } else {
                        $('#idnota' + id).html('');
                        $('#idnota' + id).val('');
                    }
                } else {
                    swal('Data tidak ada!');
                }
            },
            error: function() {
                swal('Ada kesalahan :(');
            }
        });
    }

    /*----------  HITUNG NILAI  ----------*/
    function hitung() {
        return;
        var vjmlbyr = parseFloat(formatulang($('#vjumlah').val()));
        var vlebihitem = vjmlbyr;
        var vjmlsisa = 0;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#idnota' + i).val() != 'undefined') {
                vnota = parseFloat(formatulang($('#vnilai' + i).val()));
                if (!isNaN(parseFloat($('#vbayar' + i).val()))) {
                    vjmlitem = parseFloat(formatulang($('#vbayar' + i).val()));
                } else {
                    vjmlitem = 0;
                }
                vsisaitem = vnota - vjmlitem;
                if (vsisaitem < 0) {
                    swal("Maaf :(", "Jumlah bayar tidak bisa lebih besar dari nilai nota !!!!!", "error");
                    $('#vbayar' + i).val(0);
                    vjmlitem = parseFloat(formatulang($('#vbayar' + i).val()));
                    vsisaitem = parseFloat(formatulang($('#vnilai' + i).val()));
                }
                vlebihitem = vlebihitem - vjmlitem;
                if (vlebihitem < 0) {
                    vlebihitem = vlebihitem + vjmlitem;
                    vsisaitem = vnota - vlebihitem;
                    swal("Maaf :(", "Jumlah item tidak bisa lebih besar dari nilai bayar !!!!!", "error");
                    $('#vbayar' + i).val(formatcemua(vlebihitem));
                    vjmlitem = parseFloat(formatulang($('#vbayar' + i).val()));
                    vlebihitem = 0;
                }
                vjmlsisa += vjmlitem;
                $('#vsisa' + i).val(formatcemua(vsisaitem));
                $('#vlebih' + i).val(formatcemua(vlebihitem));
            }
        }
        $("#vjumlahsisa").val(formatcemua(vjmlbyr - vjmlsisa));
        $("#vjumlahlebih").val(formatcemua(vlebihitem));
    }
    /*----------  END HITUNG NILAI  ----------*/

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                $("#tabledatay tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            swal('Maaf :(', 'No. Nota tidak boleh kosong!', 'error');
                            ada = true;
                        }
                    });
                    $(this).find("td .inputitem").each(function() {
                        if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                            swal('Maaf :(', 'Jumlah Bayar Tidak Boleh Kosong Atau 0!', 'error');
                            ada = true;
                        }
                    });
                });
                if (!ada) {
                    swal({
                        title: "Update Data Ini?",
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Update!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/update/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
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
        return false;
    })

    const OPSI_KETERANGAN = [{
            id: 'Retur',
            text: 'Retur'
        },
        {
            id: 'Biaya Promo',
            text: 'Biaya Promo'
        },
        {
            id: 'Kurang Bayar',
            text: 'Kurang Bayar'
        },
        {
            id: 'Cicil',
            text: 'Cicil'
        },
        {
            id: 'Pembulatan',
            text: 'Pembulatan'
        },
        {
            id: 'Lebih Bayar',
            text: 'Lebih Bayar'
        },
        {
            id: 'Biaya Ekspedisi',
            text: 'Biaya Ekspedisi'
        },
        {
            id: 'Biaya Administrasi',
            text: 'Biaya Administrasi'
        },
    ];

    $(document).ready(function() {

        $('.input-select2-eremark').each(function() {

            const eValue = $(this).val();

            $(this).select2().empty().trigger('change');

            for (const opsi of OPSI_KETERANGAN) {
                let option = `<option value="${opsi.id}">${opsi.text}</option>`;
                $(this).append(option);
            }

            $(this).select2({
                placeholder: "Pilih Keterangan",
                allowClear: true,
                width: "100%",
            }).val(eValue).trigger("change");
        });

    });
</script>