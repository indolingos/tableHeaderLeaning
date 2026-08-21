<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="id" id="id" value="<?= $data->i_tunai ?>">
                            <select name="ibagian" id="ibagian" onchange="number();" class="form-control select2">
                                <?php foreach ($bagian as $row) { ?>
                                    <?php $selected = ($row->id == $data->id_bagian) ? "selected" : ''; ?>
                                    <option value="<?= $row->id; ?>" <?= $selected ?>>
                                        <?= $row->e_bagian_name; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_tunai_id" id="i_tunai_id" value="<?= $data->i_tunai_id; ?>" readonly
                                    class="form-control input-sm"
                                    aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_dt" name="d_dt" class="form-control input-sm date" required=""
                                readonly onchange="number();" value="<?= date("d-m-Y", strtotime($data->d_tunai)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2">
                                <?php foreach ($all_area as $area) { ?>
                                    <?php $selected = ($area->id == $data->id_area) ? "selected" : "" ?>
                                    <option value="<?= $area->id; ?>" <?= $selected ?>><?= "[" . $area->i_area . "] - " . $area->e_area; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">Nama Pelanggan</label>
                        <label class="col-md-3">Nama Sales</label>
                        <!-- <label class="col-md-3">No. Daftar Tagihan</label> -->
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="id_customer" id="id_customer" class="form-control select2" required>
                                <?php foreach ($all_customer as $customer) { ?>
                                    <?php $selected = ($customer->id == $data->id_customer) ? "selected" : "" ?>
                                    <option value="<?= $customer->id; ?>" <?= $selected ?>>
                                        <?= $customer->i_customer ?> - <?= $customer->e_customer_name ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_sales" id="id_sales" class="form-control select2" required>
                                <?php foreach ($all_salesman as $salesman) { ?>
                                    <?php $selected = ($salesman->id == $data->id_salesman) ? "selected" : "" ?>
                                    <option value="<?= $salesman->id; ?>" <?= $selected ?>>
                                        <?= $salesman->e_sales ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php /*
                        <div class="col-sm-3">
                            <select name="id_daftar_tagihan" id="id_daftar_tagihan" class="form-control select2" required>
                                <option value="<?= $data->i_dt; ?>" selected>
                                    <?= $data->i_dt_id?>
                                </option>                            
                            </select>
                        </div>
                        */ ?>
                        <div class="col-sm-6">
                            <textarea name="keterangan" id="keterangan" cols="24" rows="2" class="form-control text-left"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();">
                                    <i class="fa fa-save"></i>&nbsp;&nbsp;Update
                                </button>&nbsp;
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm">
                                    <iclass="fa fa-plus"></i>&nbsp;&nbsp;Item
                                </button>&nbsp;
                            </div>
                        <?php } ?>
                        <?php if ($data->i_status == '1') { ?>
                            <div class="col">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm">
                                    <i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send
                                </button>&nbsp;
                            </div>
                            <div class="col">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm">
                                    <i class="fa fa-trash"></i>&nbsp;&nbsp;Delete
                                </button>&nbsp;
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm"
                                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali
                                </button>&nbsp;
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

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-12">
                        <div class="col-md-12">
                            <div class="form-group">
                                <span style="color: #8B0000"><b>NOTE :</b></span><br>
                                <span style="color: #8B0000">* Menampilkan daftar nota customer yang (jika) tergabung dalam Group Bayar </span><br>
                                <div style="color: #8B0000; display: flex; max-width: 40vw;">
                                    <label for="e_kode_group_bayar_name" style="text-wrap: nowrap; margin-right: 1rem; align-self: end;">Kode Group Bayar</label>
                                    <input type="text" id="e_kode_group_bayar_name" name="e_kode_group_bayar_name" class="form-control input-sm" style="width:fit-content; font-weight: 500; color: inherit;"
                                        value="<?= @$data->i_kode_group_bayar ?> - <?= @$data->e_kode_group_bayar_name ?>" readonly />
                                    <input type="hidden" id="i_kode_group_bayar" name="i_kode_group_bayar" value="<?= @$data->i_kode_group_bayar ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Nota</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatax" class="table color-table inverse-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th>No. Nota</th>
                                        <th>Tgl. Nota</th>
                                        <!-- <th>Tgl. Jatuh Tempo</th> -->
                                        <!-- <th>Pelanggan</th> -->
                                        <th style="width: 200px;">Jumlah Nota</th>
                                        <th style="width: 200px;">Jumlah Tunai</th>
                                        <th class="text-center" style="width: 40px;">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $grand_total_jumlah_nota = 0;
                                    $grand_total_jumlah_tunai = 0; ?>
                                    <?php $i = 0;
                                    foreach ($datadetail as $item) {
                                        $i++; ?>
                                        <tr id="tr<?= $i; ?>">
                                            <td class="text-center">
                                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                            </td>
                                            <td>
                                                <select data-nourut="<?= $i ?>" id="i_nota<?= $i ?>" class="form-control input-sm form-input-nota" name="items[<?= $i ?>][i_nota]">
                                                    <option value="<?= $item->id_nota ?>" selected><?= $item->i_document ?></option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="items[<?= $i ?>][d_nota]" id="d_nota_<?= $i ?>" value="<?= $item->d_document ?>" class="form-control input-sm" readonly>
                                            </td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                    </div>
                                                    <input type="text" class="form-control input-sm"
                                                        name="items[<?= $i ?>][v_nota]" id="v_nota_<?= $i ?>"
                                                        value="<?= number_format($item->v_sisa, 0, ",", ".") ?>"
                                                        readonly>
                                                </div>
                                            </td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                    </div>
                                                    <input type="text" class="form-control input-sm form-input-bayar"
                                                        name="items[<?= $i ?>][bayar]"
                                                        id="bayar<?= $i ?>"
                                                        value="<?= number_format($item->v_jumlah, 0, ",", ".") ?>">
                                                    <?php $grand_total_jumlah_nota += $item->v_jumlah; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="4">Total</th>
                                        <th class="text-right">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                </div>
                                                <input type="text" class="form-control input-sm" name="grand_total"
                                                    value="<?= number_format($grand_total_jumlah_nota, 0, ",", ".") ?>" id="grand_total" readonly>
                                            </div>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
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
        showCalendar('.date', null, 0, <?= date_closing($folder); ?>);
        // number();
        hetang();

        /** dropdown area */
        $('#id_area').select2({
            placeholder: 'Pilih Area',
            allowClear: false,
            width: "100%",
        }).change(function() {
            $('#id_customer').val(null).trigger('change');
            $('#id_salesman').val(null).trigger('change');
            $('#id_daftar_tagihan').val(null).trigger('change');
            number();
            clear_table();
            $('#i_kode_group_bayar').val('');
            $('#e_kode_group_bayar_name').val('');
        });

        /** dropdown customer */
        $('#id_customer').select2({
            placeholder: 'Pilih Customer',
            allowClear: false,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_all_customer/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $('#id_area').val(),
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
        $('#id_customer').on('select2:select', function(e) {
            const data = e.params.data

            $('#id_salesman').val(null).trigger('change');
            $('#id_daftar_tagihan').val(null).trigger('change');

            // clear detail items
            $('#tabledatax .ibtnDel').each(function() {
                $(this).trigger('click');
            })

            // reset info kode grup bayar
            const iKodeGroupBayar = data?.userdata?.i_kode_group_bayar ?? '';
            $('#i_kode_group_bayar').val(iKodeGroupBayar);
            const eKodeGroupBayarName = data?.userdata?.e_kode_group_bayar_name ?? '';
            $('#e_kode_group_bayar_name').val(`${iKodeGroupBayar} - ${eKodeGroupBayarName}`);

            // toggleCheckboxGroupBayar()
        });

        /** dropdown salesman */
        $('#id_salesman').select2({
            placeholder: 'Pilih Sales',
            allowClear: false,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_all_salesman/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $('#id_area').val(),
                        id_customer: $('#id_customer').val(),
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

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
            $('#i_nota' + i).select2({
                placeholder: 'Cari Nota / Nama Customer',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/nota/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_area: $('#i_area').val(),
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
            }).change(function(event) {
                /**
                 * Cek Barang Sudah Ada
                 * Get Harga Barang
                 */
                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#i_nota' + x).val()) && (z != x)) {
                            swal("Nota tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                } else {
                    $.ajax({
                        type: "post",
                        data: {
                            'id': $(this).val(),
                        },
                        url: '<?= base_url($folder . '/cform/detailnota'); ?>',
                        dataType: "json",
                        success: function(data) {
                            $('#d_nota_' + z).val(data['detail'][0]['d_nota']);
                            $('.d_nota_' + z).text(data['detail'][0]['d_document']);
                            $('#d_jatuh_tempo_' + z).val(data['detail'][0]['d_jatuh_tempo']);
                            $('.d_jatuh_tempo_' + z).text(data['detail'][0]['d_jatuh_tempo']);
                            $('#e_customer_name_' + z).val(data['detail'][0]['e_customer_name']);
                            $('.e_customer_name_' + z).text(data['detail'][0]['e_customer_name']);
                            $('#v_nota_' + z).val(data['detail'][0]['v_bersih']);
                            $('.v_nota_' + z).text(formatcemua(data['detail'][0]['v_bersih']));
                            $('#v_sisa_' + z).val(data['detail'][0]['v_sisa']);
                            $('.v_sisa_' + z).text(formatcemua(data['detail'][0]['v_sisa']));
                            hetang()

                        },
                        error: function() {
                            swal('Data kosong : (');
                        }
                    });
                }
            });
        }

        /**
         * Tambah Item
         */
        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            //alert("tes");
            i++;
            $("#jml").val(i);
            var no = parseInt($('#tabledatax > tbody tr').length + 1);
            var newRow = $('<tr id="tr' + i + '">');
            var cols = "";
            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>
                        <select data-nourut="${i}" id="i_nota${i}" class="form-control input-sm form-input-nota" name="items[${i}][i_nota]"></select>
                    </td>`;
            cols += `<td>
                        <input type="text" name="items[${i}][d_nota]" id="d_nota_${i}" value="" class="form-control input-sm date" readonly>
                    </td>`;
            cols += `<td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                            </div>
                            <input type="text" class="form-control input-sm"
                                name="items[${i}][v_nota]" id="v_nota_${i}" readonly>
                        </div>
                    </td>`;
            cols += `<td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                            </div>
                            <input type="text" class="form-control input-sm form-input-bayar"
                                name="items[${i}][bayar]"
                                id="bayar${i}">
                        </div>
                    </td>`;
            cols += `<td class="text-center">
                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>`;
            cols += `</tr>`;
            newRow.append(cols);
            $("#tabledatax").append(newRow);
            $('#i_nota' + i).select2({
                placeholder: 'Cari Nota / Nama Customer',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_all_nota_penjualan/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            i_area: $('#i_area').val(),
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
            }).change(function(event) {
                /**
                 * Cek Barang Sudah Ada
                 * Get Harga Barang
                 */
                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if ((($(this).val()) == $('#i_nota' + x).val()) && (z != x)) {
                            swal("Nota tersebut sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                } else {
                    $.ajax({
                        type: "post",
                        data: {
                            'id': $(this).val(),
                        },
                        url: '<?= base_url($folder . '/cform/detailnota'); ?>',
                        dataType: "json",
                        success: function(data) {
                            const formattedDate = formatDateId(data['detail'][0]['d_nota']);
                            $('#d_nota_' + z).val(formattedDate);

                            const nilaiBayar = formatRupiah(data['detail'][0]['v_bersih'], "");
                            $('#v_nota_' + z).val(nilaiBayar);

                            initKeyupFormatRupiah('bayar' + z);
                            calculateGrandTotal();
                        },
                        error: function() {
                            swal('Data kosong : (');
                        }
                    });
                }
            });


        });

        /**
         * Hapus Detail Item
         */

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            $('#jml').val(i);
            del();
            calculateGrandTotal();
        });

        // $('#ceklis').click(function (event) {
        //     if ($('#ceklis').is(':checked')) {
        //         $("#i_dt_id").attr("readonly", false);
        //     } else {
        //         $("#i_dt_id").attr("readonly", true);
        //         $("#ada").attr("hidden", true);
        //         number();
        //     }
        // });

        /** init fungsi change select2 nota */
        $('.form-input-nota').each(function() {
            const _id = $(this).attr('id');
            initChangeNota(_id);
        });

        /** init fungsi keyup input-bayar */
        $('.form-input-bayar').each(function() {
            const _id = $(this).attr('id');
            initKeyupFormatRupiah(_id);
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function calculateGrandTotal() {
        let items = document.querySelectorAll('.form-input-bayar');
        let grandTotal = 0;
        for (i = 0; i < items.length; i++) {
            let total = items[i].value.toString();
            if (total == '') {
                total = '0';
            }
            total = total.replaceAll(".", "");
            total = total.replaceAll(",", ".");
            grandTotal += parseFloat(total);
        }
        document.getElementById('grand_total').value = formatRupiah(grandTotal.toString());
    }


    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return rupiah;
    }

    function initKeyupFormatRupiah(id_element) {
        let element = document.getElementById(id_element);
        element.addEventListener('keyup', function() {
            element.value = formatRupiah(this.value, "");
            /** update grand total */
            calculateGrandTotal();
        })
    }

    function initChangeNota(id_element) {
        let element = document.getElementById(id_element);
        $(element).select2({
            placeholder: 'Cari Nota Penjualan',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_all_nota_penjualan/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_customer: $('#id_customer').val(),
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
        }).change(function(event) {
            /**
             * Cek Barang Sudah Ada
             * Get Harga Barang
             */
            var z = $(this).data('nourut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if ((($(this).val()) == $('#i_nota' + x).val()) && (z != x)) {
                        swal("Nota tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $(this).val('');
                $(this).html('');
            } else {
                $.ajax({
                    type: "post",
                    data: {
                        'id': $(this).val(),
                    },
                    url: '<?= base_url($folder . '/cform/detailnota'); ?>',
                    dataType: "json",
                    success: function(data) {
                        const formattedDate = formatDateId(data['detail'][0]['d_nota']);
                        $('#d_nota_' + z).val(formattedDate);

                        const nilaiBayar = formatRupiah(data['detail'][0]['v_bersih'], "");
                        $('#v_nota_' + z).val(nilaiBayar);

                        initKeyupFormatRupiah('bayar' + z);
                        calculateGrandTotal();
                    },
                    error: function() {
                        swal('Data kosong : (');
                    }
                });
            }
        });
    }

    function del() {
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    //new script
    function number() {
        return;
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_dt').val(),
                'ibagian': $('#ibagian').val(),
                'i_area': $('#i_area').val(),
                'id': $('#id').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_dt_id').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function getstok(id) {
        var idproduct = $('#idproduct' + id).val();
        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                //console.log(data.saldo_akhir);
                $('#stok' + id).val(data.saldo_akhir);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function konfirm() {
        var jml = $('#jml').val();
        ada = false;
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Nota tidak boleh kosong!');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }

    }

    function clear_table() {
        $("#tabledatax > tbody").remove();
        $("#jml").val(0);
    }

    function hetang() {
        let v_sisa = 0;
        $("#tabledatax tbody tr td .v_sisa").each(function() {
            let nilai = parseFloat(formatulang($(this).val()));
            if (isNaN(nilai)) {
                nilai = 0;
            }
            v_sisa += nilai;
        });
        $('#jumlah').text(formatcemua(v_sisa));
        $('#v_jumlah').val(v_sisa);
    }

    function formatDateId(_date) {
        let aDate = _date.split("-");
        return `${aDate[2]}-${aDate[1]}-${aDate[0]}`;
    }
</script>