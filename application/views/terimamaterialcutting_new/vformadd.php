<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus fa-lg mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Referensi Perusahaan</label>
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
                                    <input type="hidden" name="id" id="id" value="">
                                    <input type="text" name="i_document" required="" id="ibbm" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= date('d-m-Y'); ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="i_company" id="i_company" required="" class="form-control input-sm select2">
                                    <option value=""></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-6">Referensi</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-6">
                                <select name="i_referensi" id="i_referensi" required="" class="form-control input-sm select2">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save fa-lg mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left fa-lg mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o fa-lg mr-2"></i>Send</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="0">
    <div class="white-box" id="detail">
        <h3 class="box-title m-b-0">Detail Barang</h3>
        <div class="table-responsive">
            <table id="sitabel" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th width="5%">WIP</th>
                        <th width="14%">Nama WIP</th>
                        <th width="5%">Warna</th>
                        <th width="5%">Size</th>
                        <th width="5%">Qty Kirim Product</th>
                        <th width="7%">Material</th>
                        <th width="13%">Nama Material</th>
                        <th width="5%">Satuan</th>
                        <th width="5%">P.Gelar</th>
                        <th width="5%">Qty Kirim Material</th>
                        <th width="9%">Hasil Gelaran</th>
                        <th width="5%">Qty Terima</th>
                        <th width="5%">Gelaran</th>
                        <th width="13%">Keterangan</th>
                        <!-- <th class="text-center" width="3%"><input class="form-control input-sm" type="checkbox" id="cekall"></th> -->
                    </tr>
                </thead>
                <tbody id="formclose">
                </tbody>
            </table>
        </div>
    </div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/

    $(document).ready(function() {
        // fixedtable($('#sitabel'));
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });
        number();
        $('.select2').select2();

        $("#cekall").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  UPDATE NO DOKUMEN SAAT BAGIAN PEMBUAT DAN TANGGAL DOKUMEN DIRUBAH  ----------*/

        $('#d_document, #i_bagian').change(function(event) {
            number();
        });

        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        $('#i_company').select2({
            placeholder: 'Cari Referensi Perusahaan',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/referensi_company'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#i_bagian').val(),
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
        }).change(function() {
            $('#i_referensi').html('');
            $('#i_referensi').val('');
        })
        $('#i_referensi').select2({
            placeholder: 'Cari Referensi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/referensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#i_bagian').val(),
                        i_company: $('#i_company').val(),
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
        }).change(function() {

            /*----------  GET DATA DETAIL AFTER CHANGE REFERENSI  ----------*/

            // $("#sitabel").attr("hidden", false);
            $("#detail").attr("hidden", false);
            // $("#sitabel tr:gt(0)").remove();
            $("#sitabel tbody tr").remove();
            $("#jml").val(0);
            $.ajax({
                type: "post",
                data: {
                    'id': $(this).val(),
                    'i_bagian': $('#i_bagian').val(),
                },
                url: '<?= base_url($folder . '/cform/detail_referensi'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data['detail'] != null) {
                        $('#jml').val(data['detail'].length);

                        data['detail'].forEach((item, x) => {
                            let vGelar = isNaN(item['v_gelar']) ? 0 : item['v_gelar'];

                            const newRow = $("<tr>");
                            const cols = `
                                <td class="text-center">${x + 1}</td>
                                <td>
                                    <input type="hidden" id="id_product_wip${x}" name="id_product_wip${x}" value="${item['id_product_wip']}">
                                    <input class="form-control input-sm" readonly type="text" id="i_product_wip${x}" name="i_product_wip${x}" value="${item['i_product_wip']}">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="e_product_wipname${x}" name="e_product_wipname${x}" value="${item['e_product_wipname']}">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="e_color_name${x}" name="e_color_name${x}" value="${item['e_color_name']}">
                                </td>
                                <td>
                                    <input class="form-control input-sm" readonly type="text" id="e_size_name${x}" name="e_size_name${x}" value="${item['e_size_name']}">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_product${x}" name="n_quantity_product${x}" value="${item['n_quantity_product']}">
                                </td>
                                <td>
                                    <input type="hidden" id="id_material${x}" name="id_material${x}" value="${item['id_material']}">
                                    <input class="form-control input-sm" readonly type="text" id="i_material${x}" name="i_material${x}" value="${item['i_material']}">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="e_material_name${x}" name="e_material_name${x}" value="${item['e_material_name']}">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="e_satuan_name${x}" name="e_satuan_name${x}" value="${item['e_satuan_name']}">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="v_gelar${x}" name="v_gelar${x}" value="${vGelar}">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_kirim${x}" name="n_quantity_kirim${x}" value="${item['n_quantity']}">
                                </td>
                                <td>
                                    <input readonly class="form-control input-sm" type="text" id="n_quantity_hasil_gelar${x}" name="n_quantity_hasil_gelar${x}" value="${item['n_quantity_gelaran']}">
                                </td>
                                <td class="table-danger">
                                    <input readonly class="form-control input-sm" type="hidden" id="n_quantity_before${x}" name="n_quantity_before${x}" value="${item['n_quantity']}">

                                    <input class="form-control input-sm" type="number" id="n_quantity${x}" name="n_quantity${x}" value="${item['n_quantity']}"
                                    onkeyup="hitung_gelar(${x});" onchange="hitung_gelar(${x});">
                                </td>
                                <td class="table-danger">
                                    <input type="hidden" readonly id="v_set${x}" name="v_set${x}" value="${item['v_set']}">

                                    <input readonly class="form-control input-sm" type="hidden" id="n_quantity_gelaran_before${x}" name="n_quantity_gelaran_before${x}" value="${item['n_quantity_gelaran']}">

                                    <input class="form-control input-sm" type="number" id="n_quantity_gelaran${x}" name="n_quantity_gelaran${x}" value="${item['n_quantity_gelaran']}"
                                    onkeyup="hitung_kirim(${x});" onchange="hitung_kirim(${x});">
                                </td>
                                <td>
                                    <input type="hidden" class="form-control input-sm" name="id_item_keluar${x}" value="${item['id']}">
                                    <input type="text" class="form-control input-sm" placeholder="Isi keterangan jika ada!" name="e_remark_item${x}">
                                </td>
                            `;
                            newRow.append(cols);
                            $("#sitabel").append(newRow);
                            // ngetang(x);
                        });
                    }
                },
                error: function() {
                    swal('Ada kesalahan :(');
                }
            })
        });

        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
        $("#submit").click(function(event) {
            // if ($("#formclose input:checkbox:checked").length > 0) {
                var valid = $("#cekinputan").valid();
                if (valid) {
                    ada = false;
                    if ($("#jml").val() == 0) {
                        swal('Isi data item minimal 1 !!!');
                        return false;
                    } else {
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
                    }
                }
                return false;
            // } else {
            //     swal('Maaf :(', 'Pilih data minimal satu!', 'error');
            //     return false;
            // }
        });
    });

    /*----------  CEK SALDO  ----------*/
    function ngetang(i) {
        if (parseFloat($('#n_quantity' + i).val()) > parseFloat($('#n_quantity_referensi' + i).val())) {
            swal('Maaf :(', 'Jml terima = ' + $('#n_quantity' + i).val() + ' tidak boleh lebih dari jml sisa = ' + $('#n_quantity_referensi' + i).val() + '', 'error');
            $('#n_quantity' + i).val($('#n_quantity_referensi' + i).val());
        }

        $('#n_quantity_gelar' + i).val((parseFloat($('#n_quantity' + i).val()) / parseFloat($('#v_gelar' + i).val())).toFixed(0));
    }

    /*----------  NOMOR DOKUMEN  ----------*/

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#ibbm').val(data);
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    /** */
    function hitung_kirim(i) {
        let n_quantity_value = parseFloat($(`#n_quantity${i}`).val()) || 0;
        let n_quantity_kirim_value = parseFloat($(`#n_quantity_kirim${i}`).val()) || 0;

        if (n_quantity_value > n_quantity_kirim_value) {
            swal('Maaf :(', 'Quantity Terima Tidak Boleh Melebihi Quantity Kirim', 'error');
            $(`#n_quantity${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_gelar = $(`#n_quantity_gelaran${i}`).val();
            let n_qty = n_gelar * v_gelar;
            $(`#n_quantity${i}`).val(n_qty.toFixed(3));
        }
    }

    function hitung_gelar(i) {
        let n_quantity_value = parseFloat($(`#n_quantity${i}`).val()) || 0;
        let n_quantity_kirim_value = parseFloat($(`#n_quantity_kirim${i}`).val()) || 0;

        if (n_quantity_value > n_quantity_kirim_value) {
            swal('Maaf :(', 'Quantity Terima Tidak Boleh Melebihi Quantity Kirim', 'error');
            $(`#n_quantity${i}`).val($(`#n_quantity_before${i}`).val());
            $(`#n_quantity_gelaran${i}`).val($(`#n_quantity_gelaran_before${i}`).val());
        } else {
            let v_gelar = $(`#v_gelar${i}`).val();
            let n_quantity = $(`#n_quantity${i}`).val();
            let n_qty = n_quantity / v_gelar;
            $(`#n_quantity_gelaran${i}`).val(n_qty);
        }
    }
</script>