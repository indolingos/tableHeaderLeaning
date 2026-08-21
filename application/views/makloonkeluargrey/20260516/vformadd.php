<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledatax td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }

    #tabledatax tr:hover {
        font-weight: unset !important;
    }
</style>

<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Jenis Keluar</label>
                            <div class="col-sm-3">
                                <select name="i_bagian" id="i_bagian" required="" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>"><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" id="i_document" autocomplete="off" class="form-control input-sm" maxlength="20" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= date('d-m-Y'); ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="id_kategori_jahit" id="id_kategori_jahit" required="" class="form-control select2">
                                    <?php if ($jenis) {
                                        foreach ($jenis->result() as $key) { ?>
                                            <option value="<?= $key->id; ?>"><?= $key->e_nama_kategori; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Tipe Makloon</label>
                            <label class="col-md-3">Partner/Supplier</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-3">
                                <select name="id_type_makloon" required="" id="id_type_makloon" class="form-control disable select2" data-placeholder="Pilih Tipe Makloon">
                                    <option value=""></option>
                                    <?php if ($type) {
                                        foreach ($type->result() as $key) { ?>
                                            <option value="<?= $key->id; ?>"><?= $key->e_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="id_supplier" id="id_supplier" required="" class="form-control disable input-sm select2" data-placeholder="Pilih Partner"></select>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-info btn-block btn-sm mr-2" id="addrow"> <i class="fa fa-plus fa-lg mr-2"></i>Item</button>
                                <?php /* <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-lg fa-paper-plane-o mr-2"></i>Send</button> */ ?>
                            </div>
                        </div>
                        <!-- <span class="notekode"><b>Note : Tanggal Dokumen Tidak Boleh Kurang Dari Tanggal Referensi!</b></span> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 2%;">No</th>
                            <th class="text-center" style="width: auto;">Material Keluar</th>
                            <th class="text-center" style="width: 8%;">Satuan</th>
                            <th class="text-center" style="width: 8%;">Qty</th>
                            <th class="text-center" style="width: auto;">Material Masuk</th>
                            <th class="text-center" style="width: 8%;">Satuan</th>
                            <th class="text-center" style="width: 8%;">Qty</th>
                            <th class="text-center" style="width: 16%;">Keterangan</th>
                            <th colspan="2" class="text-center" style="width: 4%;">Act</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/

    $(document).ready(function() {
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });
        // $('#isj').mask('SS-0000-000000S');
        number();
        $('.select2').select2();
        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.tgl', 0, null, <?= date_closing($folder) ?>);

        $('#id_kategori_jahit').change(function(event) {
            if ($(this).val() == '1') {
                $('.disable').attr('disabled', true);
                $('.disable').attr('disabled', true);
            } else {
                $('.disable').attr('disabled', false);
                $('.disable').attr('disabled', false);
            }
            number();
        });

        $('#id_type_makloon').change(function(event) {
            $('#id_supplier').val('');
            $('#id_supplier').html('');
            $('#idreff').val('');
            $('#idreff').html('');
            $("#tabledatay tr:gt(0)").remove();
            $("#jml").val(0);
        });

        $('#id_supplier').select2({
            placeholder: 'Pilih Partner',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/partner'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_type_makloon: $('#id_type_makloon').val(),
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

        /*----------  KONDISI PAS CHECKBOX DI NO DOKUMEN DIKLIK  ----------*/

        $('#ceklis').click(function(event) {
            if ($('#ceklis').is(':checked')) {
                $("#isj").attr("readonly", false);
            } else {
                $("#isj").attr("readonly", true);
                $("#ada").attr("hidden", true);
                number();
            }
        });

        /*----------  CEK NO DOKUMEN SAAT DIKETIK  ----------*/

        $("#isj").keyup(function() {
            $.ajax({
                type: "post",
                data: {
                    'kode': $(this).val(),
                    'i_bagian': $('#i_bagian').val(),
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
                    swal('Error :(');
                }
            });
        });

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  UPDATE NO DOKUMEN SAAT TANGGAL DOKUMEN DAN BAGIAN PEMBUAT DIRUBAH  ----------*/

        $('#d_document, #i_bagian').change(function(event) {
            number();
        });


        $("#id_type_makloon, #id_supplier, #dfrom, #dto").change(function(event) {
            clear_table();
        });

        /**
         * Tambah Item Khusus Makloon
         */

        var INDEX = $('#tabledatax tbody tr').length;
        var iter = INDEX;
        $("#addrow").on("click", function() {

            var newRow = $('<tr>');
            var html = `<td class="text-center"><spanx id="snum${iter}">${iter +1}</td>
                        <td>
                            <select id="id_material_out_${iter}" data-type="material_out" class="form-control input-sm" name="items[${iter}][id_material_out]"></select>
                        </td>
                        <td>
                            <input type="hidden" id="i_satuan_code_out_${iter}" name="items[${iter}][i_satuan_code_out]">
                            <input type="text" id="e_satuan_out_name_${iter}" class="form-control input-sm text-center" name="items[${iter}][e_satuan_out_name]" readonly>
                        </td>
                        <td><input type="text" id="n_quantity_out_${iter}" class="form-control input-sm text-right" name="items[${iter}][n_quantity_out]" onkeyup="angkahungkul(this);" required></td>
                        <td>
                            <select id="id_material_in_${iter}" data-type="material_in" class="form-control input-sm" name="items[${iter}][id_material_in]"></select>
                        </td>
                        <td>
                            <input type="hidden" id="i_satuan_code_in_${iter}" class="form-control input-sm" name="items[${iter}][i_satuan_code_in]" readonly>
                            <input type="text" id="e_satuan_in_name_${iter}" class="form-control input-sm text-center" name="items[${iter}][e_satuan_in_name]" readonly>
                        </td>
                        <td><input type="text" id="n_quantity_in_${iter}" class="form-control input-sm text-right" name="items[${iter}][n_quantity_in]" onkeyup="angkahungkul(this);" required></td>
                        <td><input type="text" id="e_remark_${iter}" class="form-control input-sm" name="items[${iter}][e_remark]"></td>
                        <td class="text-center">
                            <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                        </td>`;
            newRow.append(html);
            $('#tabledatax tbody').append(newRow);

            const selectMaterialIn = $(`#id_material_in_${iter}`);
            initSelect2Material(selectMaterialIn, () => {});

            initSelect2Material($(`#id_material_out_${iter}`), function(data) {
                // default material in sama dengan material out
                const materialIn = selectMaterialIn.val();
                if (materialIn == '' || materialIn == null) {
                    const text = data?.text;
                    const id = data?.id;
                    const newOption = new Option(text, id, false, false);
                    $(newOption).data('userdata', data?.userdata);
                    selectMaterialIn.append(newOption);
                    selectMaterialIn.val(id).trigger('change');

                    selectMaterialIn.parent().next().find('input[id*="i_satuan"]').val(data?.userdata?.i_satuan_code ?? '');
                    selectMaterialIn.parent().next().find('input[id*="e_satuan"]').val(data?.userdata?.e_satuan_name ?? '');
                }
            });


            iter++;

        });

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            var obj = $('#tabledatax tbody tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });

        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
        $("#submit").click(function(event) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                ada = false;
                /* if ($('#jml').val() == 0) {
                    swal('Isi item minimal 1!');
                    return false;
                } else { */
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
                                $('#id').val(data.id);
                                swal("Sukses!", "No Dokumen : " + data.kode +
                                    ", Berhasil Disimpan :)", "success");
                                $("input").attr("disabled", true);
                                $("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("disabled", false);
                            } else if (data.sukses == 'ada') {
                                swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                            } else {
                                swal("Maaf :(", "No Dokumen : " + data.kode +
                                    ", Gagal Disimpan :(", "error");
                            }
                        },
                        error: function() {
                            swal("Maaf", "Data Gagal Disimpan :(", "error");
                        }
                    });
                });
                // }
            }
            return false;
        });
    });

    function initSelect2Material(elem, callback) {
        elem.select2({
            placeholder: 'Pilih Material',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });

        elem.on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const id = data.id;

            const typeInOut = elem.attr("data-type");

            let isValid = true;
            $(`#tabledatax select[data-type="${typeInOut}"]`).each(function() {
                const t = $(this);
                if (t.val() == id) {
                    isValid = false;
                }
            })

            if (!isValid && elem.attr("data-type") == typeInOut && typeInOut !== 'material_in') {
                alert('Material sudah ada');
                return false;
            }

            // apply satuan
            // elem.closest('tr').find('input[id*="e_satuan_name"]').val(data?.userdata?.e_satuan_name ?? '');
            elem.parent().next().find('input[id*="i_satuan"]').val(data?.userdata?.i_satuan_code ?? '');
            elem.parent().next().find('input[id*="e_satuan"]').val(data?.userdata?.e_satuan_name ?? '');

            callback(data);
        });
        elem.on('select2:select', function(e) {
            elem.parent().next().next().find('input[id*="n_quantity"]').focus();
        })
    }

    /*----------  CEK QTY HEADER  ----------*/

    function cekqty(i) {
        if (parseInt($('#nquantity' + i).val()) > parseInt($('#nquantitysisa' + i).val())) {
            swal('Maaf', 'Jumlah Kirim Tidak Boleh Lebih Dari Jumlah Sisa = ' + $('#nquantitysisa' + i).val() + '!', 'error');
            $('#nquantity' + i).val($('#nquantitysisa' + i).val());
        }
    }

    /*----------  CEK QTY ITEM  ----------*/

    function cekjml(i) {
        if (parseInt($('#nqtylist' + i).val()) > parseInt($('#nqtylistsisa' + i).val())) {
            swal('Maaf', 'Jumlah Kirim Tidak Boleh Lebih Dari Jumlah Sisa = ' + $('#nqtylistsisa' + i).val() + '!', 'error');
            $('#nqtylist' + i).val($('#nqtylistsisa' + i).val());
        }
        if (parseInt($('#nqtylist' + i).val()) <= 0) {
            swal('Maaf :(', 'Jumlah Pemenuhan List Harus Lebih Besar dari 0!', 'error');
            $('#nqtylist' + i).val($('#nqtylistsisa' + i).val());
        }
    }

    /*----------  SET VALUE DETAIL  ----------*/

    function hetang(qty, id) {
        for (var i = 0; i < $('#jml').val(); i++) {
            if (id == $("#idmaterial" + i).val()) {
                if (qty == '') {
                    qty = 0;
                }
                $('#nqty' + i).val(qty);
            }
        }
    }


    function sumqty(i, u, nox, qty) {
        let allValues = $(`.add${u} td:first-child input[name^="itemperkeluar"]`).map(function() {
            return +this.value;
        }).toArray();
        var maxValue = Math.max.apply(Math, allValues);
        if (qty) {
            if ($(`#idmateriallist2${u}${nox}`).val()) {
                let totalQtyKeluar = 0;
                let totalQtyMasuk = 0;
                for (let a = 1; a <= maxValue; a++) {
                    totalQtyKeluar += parseInt($(`#nquantitylist${u}${a}`).val())
                    totalQtyMasuk += parseInt($(`#nquantitylist2${u}${a}`).val())
                }
                /* if(totalQtyMasuk > totalQtyKeluar) {
                    swal(`total quantity keluar: ${totalQtyKeluar} tidak boleh lebih kecil dari total quantity masuk: ${totalQtyMasuk}`);
                    $(`#nquantitylist2${u}${nox}`).val(0)
                } */
            } else {
                $(`#nquantitylist2${u}${nox}`).val(0)
            }
        } else {
            if ($(`#idmateriallist${u}${nox}`).val()) {
                let totalQtyKeluar = 0;
                let totalQtyMasuk = 0;
                for (let a = 1; a <= maxValue; a++) {
                    totalQtyKeluar += parseInt($(`#nquantitylist${u}${a}`).val())
                    totalQtyMasuk += parseInt($(`#nquantitylist2${u}${a}`).val())
                }
                if (totalQtyMasuk > totalQtyKeluar) {
                    swal(`total quantity keluar: ${totalQtyKeluar} tidak boleh lebih kecil dari total quantity masuk: ${totalQtyMasuk}`);
                    $(`#nquantitylist2${u}${nox}`).val(0)
                }
            } else {
                $(`#nquantitylist${u}${nox}`).val(0)
            }
        }
    }

    /*---------- HETANG QTY SISA ----------*/
    function hetangqtysisa(i, o) {
        let valueqty = $(i).val();
        console.log(valueqty);
        $(`#nquantitylist2sisa${o}`).val(valueqty);
    }

    /*----------  NOMOR DOKUMEN  ----------*/

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
                'id_kategori_jahit': $('#id_kategori_jahit').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                console.log(data);
                $('#i_document').val(data);
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function hetang(i) {
        for (var x = 1; x <= $('#tabledatax .add' + i).length; x++) {
            $('#nquantityhead' + i + x).val($('#nquantity' + i).val());
        }
    }

    /**
     * Hapus Detail Item
     */

    function hapusdetail(x) {
        $("#tabledatax tbody").each(function() {
            $("tr.del" + x).remove();
        });
    }

    function toge(i) {
        /* $(".toggler"+i).click(function(e) {
            e.preventDefault(); */
        $('.cat_' + $(".toggler" + i).attr('data-prod-cat')).toggle();
        // console.log($(".toggler" + i).find('i'));
        // $(".toggler"+i).addClass('active');

        //Remove the icon class
        if ($(".toggler" + i).find('i').hasClass('fa-eye-slash')) {
            //then change back to the original one
            $(".toggler" + i).find('i').removeClass('fa-eye-slash').addClass($(".toggler" + i).data('icon-name'));
        } else {
            //Remove the cross from all other icons
            $('.faq-links').each(function() {
                if ($(".toggler" + i).find('i').hasClass('fa-eye-slash')) {
                    $(".toggler" + i).find('i').removeClass('fa-eye-slash').addClass($(".toggler" + i).data('icon-name'));
                }
            });

            $(".toggler" + i).find('i').addClass('fa-eye-slash').removeClass($(".toggler" + i).data('icon-name'));
        }
        // });
    }

    function restart() {
        var obj = $('#tabledatax tr:visible').find('spanx');
        restartNumber();
    }

    function restartNumber() {
        var obj = $('#tabledatax tbody tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }
</script>