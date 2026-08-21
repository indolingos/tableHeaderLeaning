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
                <input type="hidden" name="id" id="id" value="<?= $data_header->id ?>">
                <input type="hidden" name="i_status" id="i_status" value="<?= $data_header->i_status ?>">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Perusahaan</label>
                        <label class="col-md-3">Pengirim</label>
                        <label class="col-md-3">Area</label>
                        <label class="col-md-3">Tanggal SJP</label>
                        <div class="col-sm-3">
                            <input type="hidden" id="id_sender_company" name="id_sender_company" required readonly value="<?= $company->id ?>">
                            <input type="text" class="form-control input-sm" required
                                value="<?= $data_header->e_sender_company ?>">
                        </div>

                        <div class="col-sm-3">
                            <input type="text" name="e_sender" id="e_sender" autocomplete="off"
                                placeholder="Divisi/Bagian/Bpk/Ibu" maxlength="50" class="form-control input-sm" value="<?= $data_header->e_sender ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2" onchange="number()">
                                <?php foreach ($all_area as $area) { ?>
                                    <?php $selected = ($data_header->id_area == $area->id) ? 'selected' : ''; ?>
                                    <option value="<?= $area->id; ?>" <?= $selected ?>>
                                        <?= "[" . $area->i_area . "] - " . $area->e_area; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_sjp" id="d_sjp" class="form-control input-sm date" value="<?= $data_header->d_sjp ?>" onchange="number()" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">No. SJP</label>
                        <label class="col-md-3">Perusahaan Tujuan</label>
                        <label class="col-md-3">Penerima</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_sjp" id="i_sjp" class="form-control input-sm" value="<?= $data_header->i_sjp ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <?php /*
                            <select name="id_recipient_company" id="id_recipient_company" class="form-control select2 input-sm">
                                <option value="<?= $data_header->id_recipient_company ?>" selected><?= $data_header->e_recipient_company ?></option>
                            </select>
                            */ ?>
                            <input type="text" name="e_recipient_company" id="e_recipient_company" autocomplete="off"
                                class="form-control input-sm" value="<?= $data_header->e_recipient_company ?>" autocomplete="off" required>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_recipient" id="e_recipient" autocomplete="off"
                                placeholder="Divisi/Bagian/Bpk/Ibu" maxlength="50" class="form-control input-sm" value="<?= $data_header->e_recipient ?>">
                        </div>
                        <div class="col-sm-3">
                            <textarea name="e_remark" id="e_remark" rows="2" class="form-control text-left"><?= $data_header->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <?php if ($data_header->i_status == '1' || $data_header->i_status == '3' || $data_header->i_status == '7') { ?>
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();">
                                    <i class="fa fa-save"></i>&nbsp;&nbsp;Update
                                </button>&nbsp;
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm">
                                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item
                                </button>&nbsp;
                            </div>
                        <?php } ?>
                        <?php if ($data_header->i_status == '1') { ?>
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
                        <?php } elseif ($data_header->i_status == '2') { ?>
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
                        <?php } elseif ($data_header->i_status == '4') { ?>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm"
                                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali
                                </button>&nbsp;
                            </div>
                            <div class="col-sm-4">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm">
                                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item
                                </button>&nbsp;
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();">
                                    <i class="fa fa-save"></i>&nbsp;&nbsp;Update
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
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Barang</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;"></div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatax" class="table color-table success-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th style="width: 10%;">Kode Barang</th>
                                        <th style="width: auto;">Nama Barang</th>
                                        <th style="width: 8%;">Qty</th>
                                        <th style="width: 10%;">Satuan</th>
                                        <th style="width: 200px;">Keterangan</th>
                                        <th style="width: 5%;">Act</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $index = 0 ?>
                                    <?php foreach ($data_detail as $row) { ?>
                                        <tr>
                                            <td class="text-center">
                                                <spanx id="snum${index}"><?= $index + 1 ?></spanx>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" value="<?= $row->i_product ?>" name="items[<?= $index ?>][i_product]" id="i_product_<?= $index ?>" oninput="validatesimilarproductwithsimilarity(this)" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" value="<?= $row->e_product ?>" name="items[<?= $index ?>][e_product]" id="e_product_<?= $index ?>" oninput="validatesimilarproductwithsimilarity(this)" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control input-sm" min="1" step="0.01"
                                                    value="<?= $row->n_qty ?>" name="items[<?= $index ?>][n_qty]" id="n_qty_<?= $index ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" name="items[<?= $index ?>][e_uom]"
                                                    value="<?= $row->e_uom ?>" id="e_uom<?= $index ?>" autocomplete="off" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" name="items[<?= $index ?>][e_remark]"
                                                    value="<?= $row->e_remark ?>" id="e_remark<?= $index ?>">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                            </td>
                                        </tr>
                                    <?php $index++;
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script src="<?= base_url('/assets/js/bootstrap3-typeahead.min.js') ?>"></script>

<script type="text/javascript">
    const urlGetListCompany = '<?= base_url($folder . '/cform/get_list_company_sjp'); ?>';

    // $("#typehead").typeahead({ source:source, autoSelect: false });

    $(document).ready(function() {

        $('#e_recipient_company').typeahead({
            autoSelect: false,
            source: function(query, process) {
                $.ajax({
                    type: 'GET',
                    url: urlGetListCompany,
                    data: {
                        q: query
                    },
                    dataType: 'json'
                }).done(function(response) {
                    console.log(response);
                    return process(response);
                });
            }
        });

    })
</script>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', null, 0);
        number();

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

        $('input[name*="e_uom"]').typeahead({
            autoSelect: false,
            source: function(query, process) {
                $.ajax({
                    type: 'GET',
                    url: '<?= base_url($folder . '/cform/get_list_satuan_sjp'); ?>',
                    data: {
                        q: query
                    },
                    dataType: 'json'
                }).done(function(response) {
                    console.log(response);
                    return process(response);
                });
            }
        });

        /**
         * Tambah Item
         */
        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            //alert("tes");
            let i = $('spanx').length ?? 0;

            // console.log(i); return false;

            $("#jml").val(i);
            var no = parseInt($('#tabledatax > tbody tr').length + 1);
            var newRow = $('<tr id="tr' + i + '">');
            var cols = "";
            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>
                        <input data-nourut="${i}" id="i_product${i}" oninput="validatesimilarproductwithsimilarity(this)" class="form-control input-sm" name="items[${i}][i_product]"></input>
                    </td>`;
            cols += `<td>
                        <input data-nourut="${i}" id="e_product${i}" oninput="validatesimilarproductwithsimilarity(this)" class="form-control input-sm" name="items[${i}][e_product]"></input>
                    </td>`;
            cols += `<td>
                        <input type="number" class="form-control input-sm" min="1" step="0.01" value="0"
                            name="items[${i}][n_qty]" id="n_qty_${i}">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm"
                            name="items[${i}][e_uom]"
                            id="e_uom${i}" autocomplete="off" required>
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm"
                            name="items[${i}][e_remark]"
                            id="e_remark${i}">
                    </td>`;
            cols += `<td class="text-center">
                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>`;
            cols += `</tr>`;
            newRow.append(cols);
            $("#tabledatax").append(newRow);

            $('#e_uom' + i).typeahead({
                autoSelect: false,
                source: function(query, process) {
                    $.ajax({
                        type: 'GET',
                        url: '<?= base_url($folder . '/cform/get_list_satuan_sjp'); ?>',
                        data: {
                            q: query
                        },
                        dataType: 'json'
                    }).done(function(response) {
                        console.log(response);
                        return process(response);
                    });
                }
            });

            // $('#id_product' + i).select2({
            //     placeholder: 'Cari Produk',
            //     allowClear: true,
            //     width: "100%",
            //     type: "POST",
            //     ajax: {
            //         url: '<?= base_url($folder . '/cform/get_list_product'); ?>',
            //         dataType: 'json',
            //         delay: 250,
            //         data: function (params) {
            //             var query = {
            //                 q: params.term,
            //             }
            //             return query;
            //         },
            //         processResults: function (data) {
            //             return {
            //                 results: data
            //             };
            //         },
            //         cache: true
            //     }
            // })

            // $('#id_product' +i).on('select2:selecting', function(e) {
            //     console.log(e.params.args.data);
            //     const id_product = e.params.args.data?.id;

            //     let valid = true;
            //     $('select[name*="id_product"]').each(function() {
            //         const t = $(this);
            //         if (t.val() == id_product) {
            //             valid = false
            //         }
            //     });

            //     if (valid) {
            //         const userdata = e.params.args.data.userdata;
            //         $('#e_uom' + i).val(userdata?.e_satuan_name);
            //     } else {                    
            //         alert('Item sudah ada');
            //         $('#id_product' +i).val('').trigger('change');
            //         return false;
            //     }
            // })

            $('#n_qty_' + i).on('focus', function() {
                if ($(this).val() == '0') {
                    $(this).val('')
                }
            }).on('blur', function() {
                if ($(this).val() == '') {
                    $(this).val(0);
                }
            })

        });

        /**
         * Hapus Detail Item
         */

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            $number = 1;
            $('spanx').each(function() {
                $(this).text($number);

                $number++;
            })
            $('#jml').val($number);
        });

        /** dropdown area */
        $('#id_area').select2({
            placeholder: 'Pilih Area',
            allowClear: false,
            width: "100%",
        }).change(function() {
            number();
            clear_table();
        });

        /** perusahaan tujuan */
        $('#id_recipient_company').select2({
            placeholder: 'Cari Perusahaan Tujuan',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_perusahaan_tujuan'); ?>',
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
                        results: data
                    };
                },
                cache: true
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    function validatesimilarproduct(those) {
        $.ajax({
            type: "post",
            data: {
                'product': $(those).val(),
            },
            url: '<?= base_url($folder . '/cform/validatesimilarproduct'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == true) {
                    swal('Kode barang tidak boleh sama dengan kode yang sudah ada di master barang.');
                    $(those).val('');
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function validatesimilarproductwithsimilarity(those) {
        $.ajax({
            type: "post",
            data: {
                'product': $(those).val(),
            },
            url: '<?= base_url($folder . '/cform/validatesimilarproductwithsimilarity'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == true) {
                    swal('Nama barang tidak boleh sama dengan nama barang yang sudah ada di master.');
                    $(those).val('');
                }
            },
            error: function() {
                swal('Error :)');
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
        $.ajax({
            type: "post",
            data: {
                'd_sjp': $('#d_sjp').val(),
                'id_area': $('#id_area').val(),
            },
            url: '<?= base_url($folder . '/cform/generate_nomor_dokumen'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_sjp').val(data);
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
                        swal('Produk tidak boleh kosong!');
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

    function formatDateId(_date) {
        let aDate = _date.split("-");
        return `${aDate[2]}-${aDate[1]}-${aDate[0]}`;
    }
</script>