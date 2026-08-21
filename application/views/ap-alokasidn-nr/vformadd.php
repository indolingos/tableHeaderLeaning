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
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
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

                            <div class="col-md-2">
                                <select name="ibagian" id="ibagian" onchange="number();" class="form-control select2">
                                    <?php foreach ($bagian as $row) { ?>
                                        <?php /** default bagian adalah AP */ ?>
                                        <?php $selected = $row->i_type == '15' ? "selected" : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_bagian_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="i_document" id="i_document"
                                    class="form-control input-sm" value="" readonly="" autocomplete="off">
                            </div>
                            <div class="col-md-2">
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm date"
                                    onchange="number()" readonly value="<?= date("d-m-Y"); ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="hidden" name="id_dn" id="id_dn" class="" value="<?= $data->id_dn ?>" readonly>
                                <input type="text" name="i_dn" id="i_dn"
                                    class="form-control input-sm" value="<?= $data->i_dn ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="d_dn" id="d_dn"
                                    class="form-control input-sm" value="<?= $data->d_dn ?>" readonly="" autocomplete="off">
                            </div>

                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Supplier</label>
                            <label class="col-md-3">CoA</label>
                            <label class="col-md-1">Jumlah</label>
                            <label class="col-md-5">Keterangan DN Non Retur</label>
                            <div class="col-md-3">
                                <input type="hidden" id="id_supplier" name="id_supplier" value="<?= $data->id_supplier; ?>">
                                <input type="hidden" id="i_supplier" name="i_supplier" value="<?= $data->i_supplier; ?>">
                                <input type="text" required="" class="form-control input-sm" readonly value="<?= $data->e_supplier_name; ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" required="" class="form-control input-sm" readonly value="<?= $data->e_coa_name; ?>">
                            </div>
                            <div class="col-md-1">
                                <input type="hidden" name="jml" id="jml" value="0">
                                <input type="hidden" id="vlebih" name="v_lebih" value="0">
                                <input type="hidden" id="vsisa" name="vsisa" value="<?= $data->v_sisa; ?>">
                                <input type="text" name="v_jumlah" id="vjumlah"
                                    class="form-control input-sm text-right" value="Rp. <?= formatRoundOrInt($data->v_sisa) ?>" readonly>
                            </div>

                            <div class="col-md-5">
                                <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm">
                                    <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan
                                </button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/indexx/<?= $dfrom . "/" . $dto; ?>','#main')">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali
                                </button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm">
                                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item
                                </button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-block btn-sm">
                                    <i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="jml" id="jml" value="0">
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
                            <th class="text-center" width="21%;">No. Nota | No. Faktur Sup</th>
                            <th class="text-center" width="8%;">Tgl. Nota</th>
                            <th class="text-center" width="11%;">Nilai Nota</th>
                            <th class="text-center" width="11%;">Jml Bayar</th>
                            <th class="text-center" width="11%;">Sisa Nota</th>
                            <th class="text-center" width="11%;">Lebih</th>
                            <th class="text-center" width="18%;">Keterangan</th>
                            <th class="text-center" width="3%">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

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
        number();
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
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

    /*----------  TAMBAH NOTA  ----------*/
    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatay tbody tr').length;
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${i}">${no+1}</spanx></td>`;
        cols += `<td>
                    <select data-nourut="${i}" id="idnota${i}" class="form-control input-sm" name="items[${i}][id_nota]" onchange="get_detail_nota(${i});"></select>
                </td>`;
        cols += `<td>
                    <input type="text" readonly class="form-control input-sm" name="items[${i}][dnota]" id="dnota${i}"/>
                </td>`;
        cols += `<td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" readonly class="form-control input-sm text-right input-nilai" name="items[${i}][vnilai]" id="vnota${i}" value="0"/>
                    </div>                    
                </td>`;
        cols += `<td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input autocomplete="off" class="form-control input-sm text-right input-bayar" type="text" id="vjumlah${i}" name="items[${i}][vjumlah]" value="0" 
                                onkeydown="reformat(this);hetang();" 
                                onkeyup="onlyangka(this); reformat(this); 
                                hetang();" 
                                onpaste="return false;" 
                                onblur=\"if(this.value==''){this.value='0';hetang();}\" 
                                onfocus=\"if(this.value=='0'){this.value='';}\">
                    </div>
                </td>`;
        cols += `<td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                    <input type="hidden" id="vsisa${i}" name="vsisa${i}" value="0">
                    <input type="text" readonly class="form-control input-sm text-right input-sisa" name="items[${i}][vsesa]" id="vsesa${i}" value="0"/>
                    </div>
                </td>`;
        cols += `<td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                    <input type="text" readonly class="form-control input-sm text-right input-lebih" name="items[${i}][vlebih]" id="vlebih${i}" value="0"/>
                    </div>
                </td>`;
        cols += `<td hidden>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input autocomplete="off" class="form-control form-control-sm text-right" type="text" id="vpph${i}" name="items[${i}][vpph]" value="0" 
                                onkeydown="reformat(this);hetang();" 
                                onkeyup="onlyangka(this); reformat(this); 
                                hetang();" 
                                onpaste="return false;" 
                                onblur=\"if(this.value==''){this.value='0';hetang();}\" 
                                onfocus=\"if(this.value=='0'){this.value='';}\">
                    </div>
                </td>`;
        cols += `<td>
                    <input type="hidden" class="form-control input-sm" name="items[${i}][groupfaktur]" id="groupfaktur${i}" value="" required/>
                    <select class="form-control input-sm" name="items[${i}][eremark]" id="eremark${i}"></select>
                </td>`;
        cols += `<td class="text-center">
                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>`;

        newRow.append(cols);

        $("#tabledatay").append(newRow);
        $('#idnota' + i).select2({
            placeholder: 'Cari Nota',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_nota/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_supplier: $('#id_supplier').val(),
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

        for (const opsi of OPSI_KETERANGAN) {
            let option = `<option value="${opsi.id}">${opsi.text}</option>`;
            $('#eremark' + i).append(option);
        }

        $('#eremark' + i).select2({
            placeholder: "Pilih Keterangan",
            allowClear: true,
            width: "100%",
        }).val("").trigger("change");

    });

    /*----------  HAPUS TR  ----------*/
    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
        hetang();
    })

    /*----------  GET DETAIL  ----------*/
    function get_detail_nota(id) {
        /** validasi nota sudah dipilih */
        const selectedValue = $('#idnota' + id).val();

        for (let i = 1; i <= $("#jml").val(); i++) {
            if (i == id) {
                continue;
            }
            const selectValue = $('#idnota' + i).val();
            if (selectValue != null && selectValue !== undefined && selectValue == selectedValue) {
                swal('Nota sudah ada');
                setTimeout(function() {
                    $('#idnota' + id).closest('tr').find('.ibtnDel').trigger('click');
                }, 1500)
                return;
            }
        }

        $.ajax({
            type: "post",
            data: {
                'params': $('#idnota' + id).val()
            },
            url: '<?= base_url($folder . '/cform/get_detail_nota'); ?>',
            dataType: "json",
            success: function(data) {
                if (typeof data[0] != 'undefined') {
                    vsisa = parseFloat(data[0]['v_sisa']);
                    vpph = parseFloat(data[0]['v_pph']);
                    $("#d_nota" + id).val(data[0]['d_nota']);
                    $("#dnota" + id).val(data[0]['d_nota']);
                    $("#vsesa" + id).val(formatcemua(vsisa));
                    $("#vsisa" + id).val(formatcemua(vsisa));
                    $("#vnota" + id).val(formatcemua(vsisa));
                    $("#vpph" + id).val(formatcemua(vpph));
                    tmp = formatulang($("#vjumlah").val());
                    /** replace Rp */
                    tmp = tmp.replaceAll("Rp. ", "");

                    jml = $("#jml").val();

                    if (tmp > 0) {
                        tmp = parseFloat(tmp);
                        sisa = 0;
                        jumasal = tmp;
                        jumall = jumasal;
                        bay = 0;

                        for (x = 1; x <= jml; x++) {
                            if (typeof $("#vjumlah" + x).val() !== 'undefined') {
                                if ($("#vjumlah" + x).val() == '') {
                                    jum = parseFloat(formatulang($("#vsisa" + x).val()));
                                } else {
                                    jum = parseFloat(formatulang($("#vjumlah" + x).val()));
                                }
                                jumall = jumall - jum;
                                // console.log(jumall);
                                if (jumall > 0) {
                                    $("#vlebih").val(formatcemua(jumall));
                                    if (x == id) {
                                        $("#vjumlah" + id).val(formatcemua(vsisa - vpph));
                                        by = parseFloat(formatulang($("#vjumlah" + id).val()));
                                        bay = jumasal - by - vpph;
                                        sis = parseFloat(formatulang($("#vsisa" + id).val()));;
                                        $("#vlebih" + id).val(formatcemua(bay));
                                    }
                                    sisa = sisa + jum;
                                } else {
                                    $("#vlebih").val('0');
                                    $("#vlebih" + id).val('0');
                                    $("#vjumlah" + id).val(formatcemua(jumasal - sisa - vpph));
                                    $("#vlebih" + id).val('0');
                                }
                            }
                        }
                    }
                    hetang();
                } else {
                    swal('Data tidak ada!');
                }
            },
            error: function() {
                swal('Ada kesalahan :(');
            }
        });
    }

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
                    const nota = $(this).find('select');
                    if (!nota.val()) {
                        swal('Maaf :(', 'No. Nota tidak boleh kosong!', 'error');
                        ada = true;
                        return false; // stop loop
                    }

                    const notarp = toNumber($(this).find(".input-nilai").val());
                    if (notarp <= 0) {
                        swal('Maaf :(', 'Jumlah Nota Tidak Boleh Kosong Atau 0!', 'error');
                        ada = true;
                        return false;
                    }

                    const bayar = toNumber($(this).find(".input-bayar").val());
                    if (bayar <= 0) {
                        swal('Maaf :(', 'Jumlah Bayar Tidak Boleh Kosong Atau 0!', 'error');
                        ada = true;
                        return false;
                    }
                });
                if (!ada) {
                    swal({
                        title: "Simpan Data Ini?",
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Simpan!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    // $('#id').val(data.id);
                                    let elementId = `<input type="hidden" id="id" value="${data.id}" />`;
                                    $('form').append(elementId);
                                    swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                } else {
                                    swal(data.title, data.message, "error");
                                }
                            },
                            error: function() {
                                swal("Maaf", "Data Gagal Disimpan :(", "error");
                            }
                        });
                    });
                } else {
                    return false;
                }
            }
        }
        return false;
    });

    function calculateBayar(eBayar, eNilai, eSisa, eLebih) {
        let vJumlah = $('#v_jumlah').val().replaceAll("Rp.", "");
        vJumlah = currencyTextToNumber(vJumlah);

        let totalBayar = 0;
        $('.input-bayar').each(function() {
            let _bayar = $(this).val();
            _bayar = currencyTextToNumber(_bayar);
            totalBayar += _bayar;
        });

        let vAvailable = vJumlah - totalBayar;
        $('#v_sisa').val(vAvailable);

        let vNilai = $(eNilai).val();
        vNilai = currencyTextToNumber(vNilai);

        let vBayar = $(eBayar).val();
        vBayar = currencyTextToNumber(vBayar);

        let vSisa = vNilai - vBayar;
        let vLebih = vAvailable;

        if (vBayar > vNilai) {
            vSisa = 0;
        }

        $(eBayar).val(formatRupiah(vBayar.toString()));
        $(eSisa).val(formatRupiah(vSisa.toString()));
        $(eLebih).val(formatRupiah(vLebih.toString()));
    }

    const OPSI_KETERANGAN = [{
            id: "Retur",
            text: "Retur"
        },
        {
            id: "Biaya Promo",
            text: "Biaya Promo"
        },
        {
            id: "Kurang Bayar",
            text: "Kurang Bayar"
        },
        {
            id: "Cicil",
            text: "Cicil"
        },
        {
            id: "Pembulatan",
            text: "Pembulatan"
        },
        {
            id: "Lebih Bayar",
            text: "Lebih Bayar"
        },
        {
            id: "Biaya Ekspedisi",
            text: "Biaya Ekspedisi"
        },
        {
            id: "Biaya Administrasi",
            text: "Biaya Administrasi"
        },
    ];

    function hetang() {
        const eJumlah = $("#vjumlah");
        let vJumlah = eJumlah.val().toString();
        vJumlah = vJumlah.replaceAll("Rp. ", "");
        var vjmlbyr = parseFloat(formatulang(vJumlah));

        var vlebihitem = vjmlbyr;
        let vtotdebet = 0;
        for (a = 1; a <= $('#jml').val(); a++) {
            if (typeof $("#vjumlah" + a).val() !== 'undefined') {
                vnota = parseFloat(formatulang($("#vsisa" + a).val()));
                vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                vpphitem = parseFloat(formatulang($("#vpph" + a).val()));
                vjmlitem = isNaN(vjmlitem) ? 0 : vjmlitem;
                vpphitem = isNaN(vpphitem) ? 0 : vpphitem;
                vsisaitem = vnota - vjmlitem - vpphitem;
                vtotdebet += vpphitem;
                if (vsisaitem < 0) {
                    swal('"Jumlah bayar tidak bisa lebih besar dari nilai nota !!!!!"');
                    $("#vjumlah" + a).val(0);
                    vtotdebet -= vpphitem;
                    vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                    vsisaitem = parseFloat(formatulang($("#vsisa" + a).val()));
                }
                vlebihitem = vlebihitem - vjmlitem;
                if (vlebihitem < 0) {
                    vlebihitem = vlebihitem + vjmlitem;
                    vsisaitem = vnota - vlebihitem;
                    $("#vbiaya" + a).val(0);
                    swal("Jumlah item tidak bisa lebih besar dari nilai bayar !!!!!");
                    $("#vjumlah" + a).val(formatcemua(vlebihitem));
                    vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                    vlebihitem = 0;
                }
                $("#vsesa" + a).val(formatcemua(vsisaitem));
                $("#vlebih" + a).val(formatcemua(vlebihitem));
            }
        }
        $("#vlebih").val(formatcemua(vlebihitem));
        $("#vjumlahdebet").val('Rp. ' + formatcemua(vtotdebet));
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

    function formatulang(a) {
        var s = a.replace(/\,/g, "");
        return s;
    }

    function toNumber(value) {
        if (!value) return 0;
        return parseFloat(value.replace(/\./g, '').replace(',', '.')) || 0;
    }

    function formatcemua(input) {
        var num = input.toString();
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
                    while (num[1].length > 2) {
                        num[1] = num[1].substring(0, num[1].length - 1);
                    }
                }
                input = num[0];
            } else {
                input = num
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
        }
        return input;
    }
</script>