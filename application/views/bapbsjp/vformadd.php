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
                        <label class="col-md-3">Area</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" onchange="number();" required="">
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
                            <select name="id_area" id="id_area" class="form-control select2">
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date" onchange="number();" value="<?= date("d-m-Y"); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" autocomplete="off" class="form-control input-sm" value="" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2">Kirim Via</label>
                        <label class="col-md-2">Kirim Ke</label>
                        <label class="col-md-2">Nama Sopir</label>
                        <label class="col-md-2">No Polisi</label>
                        <label class="col-md-4">Jumlah Bal</label>
                        <div class="col-sm-2">
                            <select name="id_shipment_list_via" id="id_shipment_list_via" class="form-control select2" required>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <select name="id_shipment_list" id="id_shipment_list" class="form-control select2" required>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="e_sopir_name" name="e_sopir_name" value="" class="form-control input-sm" required>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="e_nomor_polisi" name="e_nomor_polisi" value="" class="form-control input-sm" placeholder="D 1234 AB" required>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" min="0" value="0" id="n_bal" name="n_bal" class="form-control input-sm" onkeyup="cekval(this.value);">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" class="form-control input-sm" placeholder="Keterangan"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="btn-submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="id" name="id">
                            <button type="button" id="send" hidden="true" disabled="true" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-lg fa-paper-plane-o mr-2"></i>Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail_sjp">
    <div class="row">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0" style="padding-bottom: 1rem;">Detail SJP</h3>
        </div>
        <div class="col-sm-7">
            <button type="button" id="addrow_sjp" class="btn btn-success btn-sm float-right"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledata_sjp" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3rem;">No</th>
                            <th class="text-center" style="min-width: 18rem;">Nomor Dokumen</th>
                            <th class="text-center" style="width: 16rem;">Tanggal Dokumen</th>
                            <th class="text-center" style="width: 32rem;">Gudang Penerima</th>
                            <th class="text-center" style="width: 16rem;">Total</th>
                            <th class="text-center" style="width: auto;">Keterangan</th>
                            <th class="text-center" style="width: 3rem;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total</th>
                            <th colspan="1" class="text-right">
                                <input type="text" name="grand_total_sjp" id="grand_total_sjp" value="0" class="form-control input-sm text-right" readonly>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail_ekspedisi">
    <div class="row">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0" style="padding-bottom: 1rem;">Detail Ekspedisi</h3>
        </div>
        <div class="col-sm-7">
            <button type="button" id="addrow_ekspedisi" class="btn btn-info btn-sm float-right"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledata_ekspedisi" class="table color-table info-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3rem;">No</th>
                            <th class="text-center" style="min-width: 32rem;">Nama Ekspedisi</th>
                            <th class="text-center" style="width: auto;">Keterangan</th>
                            <th class="text-center" style="width: 3rem;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    /** global variable */
    let _INDEX_SJP = 0;
    let _INDEX_EKSPEDISI = 0;

    $(document).ready(function() {
        $('.select2').select2();
        // showCalendar('.date',0,null,<?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#id_area`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#i_bagian, #id_area`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#id_area`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
        number();

        $('#id_area').select2({
            placeholder: 'Pilih Area',
            allowClear: false,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_area'); ?>',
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
                cache: false
            }
        });

        $('#id_shipment_list_via').select2({
            placeholder: 'Pilih Via Pengiriman',
            allowClear: false,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_shipment_list_via'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $('#id_area').val()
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
        })

        $('#id_shipment_list').select2({
            placeholder: 'Pilih Pengiriman',
            allowClear: false,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_shipment_list'); ?>',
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
                cache: false
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    }); /* end ready function */

    function hitungGrandTotalSJP() {
        let grandTotal = 0;
        $('#tabledata_sjp input[id*="v_total_"]').each(function() {
            let value = formatulang($(this).val());
            value = parseFloat(value);
            if (isNaN(value) || value <= 0) {
                value = 0;
            }
            grandTotal += value;
        })

        $('#grand_total_sjp').val(formatcemua(grandTotal));
    }

    $("#addrow_sjp").on("click", function() {
        var no = $('#tabledata_sjp tr').length;
        var newRow = $("<tr>");
        var cols = "";
        cols += `
                <td><span class="number">${_INDEX_SJP +1}</span></td>
                <td>
                    <select id="id_document_ref_${_INDEX_SJP}" name="items[${_INDEX_SJP}][id_document_ref]" class="select2 input-sm" style="min-width: 18rem;">
                    </select>
                </td>
                <td>
                    <input type="text" id="d_document_ref_${_INDEX_SJP}" name="items[${_INDEX_SJP}][d_document_ref]" class="form-control input-sm" readonly/>
                </td>
                <td>
                    <input type="hidden" id="id_bagian_terima_${_INDEX_SJP}" name="items[${_INDEX_SJP}][id_bagian_terima]" readonly/>
                    <input type="text" id="e_bagian_name_terima_${_INDEX_SJP}" name="items[${_INDEX_SJP}][e_bagian_name_terima]" class="form-control input-sm" readonly/>
                </td>
                <td>
                    <input type="text" id="v_total_${_INDEX_SJP}" name="items[${_INDEX_SJP}][v_total]" class="form-control input-sm text-right" readonly/>
                </td>
                <td>
                    <input type="text" id="e_remark_${_INDEX_SJP}" name="items[${_INDEX_SJP}][e_remark]" class="form-control input-sm" style="width: 100%;"/>
                </td>
                <td>
                    <button type="button" id="btn_del_sjp_${_INDEX_SJP}" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
        `;
        newRow.append(cols);
        $("#tabledata_sjp").append(newRow);

        $(`#id_document_ref_${_INDEX_SJP}`).select2({
            placeholder: 'Cari Dokumen',
            allowClear: false,
            width: '100%',
            minimumResultsForSearch: 10,
            type: "GET",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_document_ref/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $('#id_area').val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            templateSelection: function(data) {
                if (!data.id) return data.text; // for placeholder

                // extract text before the first space or bracket
                // example: "SJ-2509-5287 [06-09-2025]" → "SJ-2509-5287"
                const match = data.text.match(/^([^\s\[]+)/);
                return match ? match[1] : data.text;
            }
        });
        $(`#id_document_ref_${_INDEX_SJP}`).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const id = data?.id;
            let isValid = true;

            $('#tabledata_sjp select[id*="id_document_ref"]').each(function() {
                if ($(this).val() == id) {
                    isValid = false;
                }
            });

            if (!isValid) {
                swal('Perhatian', 'SJP Sudah Ada!', 'info');
                return false;
            }
        });

        $(`#id_document_ref_${_INDEX_SJP}`).on('select2:select', function(e) {
            const data = e.params.data;
            const userdata = data?.userdata;
            const dDocument = userdata?.d_document_dmy;
            $(this).closest('tr').find('input[id*="d_document_ref_"]').val(dDocument);

            const eBagianNameTerima = userdata?.e_bagian_name_terima;
            $(this).closest('tr').find('input[id*="e_bagian_name_terima_"]').val(eBagianNameTerima);

            const idBagianTerima = userdata?.id_bagian_terima;
            $(this).closest('tr').find('input[id*="id_bagian_terima_"]').val(idBagianTerima);

            let vTotal = parseFloat(userdata?.v_total_harga);
            $(this).closest('tr').find('input[id*="v_total_"]').val(formatcemua(vTotal));
            hitungGrandTotalSJP();
        })

        $(`#btn_del_sjp_${_INDEX_SJP}`).on('click', function() {
            $(this).closest('tr').remove();
            reOrderNumber('tabledata_sjp');
            hitungGrandTotalSJP();
        })

        _INDEX_SJP++;

        reOrderNumber('tabledata_sjp');
    });

    $("#addrow_ekspedisi").on("click", function() {
        var no = $('#tabledata_ekspedisi tr').length;
        var newRow = $("<tr>");
        var cols = "";
        cols += `
                <td><span class="number">${_INDEX_EKSPEDISI +1}</span></td>
                <td>
                    <select id="id_shipment_list_ekspedisi_${_INDEX_EKSPEDISI}" name="items_ekspedisi[${_INDEX_EKSPEDISI}][id_shipment_list_ekspedisi]" class="select2 input-sm" style="min-width: 18rem;">
                    </select>
                </td>
                <td>
                    <input type="text" id="e_remark_${_INDEX_EKSPEDISI}" name="items_ekspedisi[${_INDEX_EKSPEDISI}][e_remark]" class="form-control input-sm" style="width: 100%;"/>
                </td>
                <td>
                    <button type="button" id="btn_del_ekspedisi_${_INDEX_EKSPEDISI}" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
        `;
        newRow.append(cols);
        $("#tabledata_ekspedisi").append(newRow);

        $(`#id_shipment_list_ekspedisi_${_INDEX_EKSPEDISI}`).select2({
            placeholder: 'Cari Ekspedisi',
            allowClear: false,
            width: '100%',
            minimumResultsForSearch: 10,
            type: "GET",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_shipment_list_ekspedisi/'); ?>',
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
        $(`#id_shipment_list_ekspedisi_${_INDEX_EKSPEDISI}`).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const id = data?.id;
            let isValid = true;

            $('#tabledata_ekspedisi select[id*="id_shipment_list_ekspedisi_"]').each(function() {
                if ($(this).val() == id) {
                    isValid = false;
                }
            });

            if (!isValid) {
                swal('Perhatian', 'Ekspedisi Sudah Ada!', 'info');
                return false;
            }
        });

        $(`#btn_del_ekspedisi_${_INDEX_EKSPEDISI}`).on('click', function() {
            $(this).closest('tr').remove();
            reOrderNumber('tabledata_ekspedisi');
        })

        _INDEX_EKSPEDISI++;

        reOrderNumber('tabledata_ekspedisi');
    });

    function reOrderNumber(elementId) {
        let counter = 1;
        $(`#${elementId} span.number`).each(function() {
            $(this).text(counter);
            counter++;
        })
    }

    function number() {
        $.ajax({
            type: "post",
            data: {
                'd_document': $('#d_document').val(),
                'i_bagian': $('#i_bagian').val(),
                'i_area': $('#id_area').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document').val(data);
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
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send").attr("disabled", false);
    }); */

    function konfirm() {
        /** validasi */
        let isValid = true;

        if ($('#id_area').val() == '' || $('#id_area').val() == null) {
            errorMsg = 'Pilih Area terlebih dahulu';
            swal('Perhatian', errorMsg, 'info');
            return false
        }

        if ($('#id_shipment_list_via').val() == '' || $('#id_shipment_list_via').val() == null) {
            errorMsg = 'Pilih Via Pengiriman';
            swal('Perhatian', errorMsg, 'info');
            return false
        }

        if ($('#id_shipment_list').val() == '' || $('#id_shipment_list').val() == null) {
            errorMsg = 'Pilih Pengiriman';
            swal('Perhatian', errorMsg, 'info');
            return false
        }

        if ($('#e_sopir_name').val() == '' || $('#e_sopir_name').val() == null) {
            errorMsg = 'Nama sopir harus diisi!';
            swal('Perhatian', errorMsg, 'info');
            return false
        }

        if ($('#e_nomor_polisi').val() == '' || $('#e_nomor_polisi').val() == null) {
            errorMsg = 'No Polisi harus diisi!';
            swal('Perhatian', errorMsg, 'info');
            return false
        }

        // ITEM DO
        let countItemDo = $('select[id*="id_document_ref_"]').length;
        if (countItemDo <= 0) {
            errorMsg = 'Isi data item (SJP) minimal 1 !!!';
            swal('Perhatian', errorMsg, 'info');
            return false
        } else {
            let isValid = true;
            $('select[id*="id_document_ref_"]').each(function() {
                if ($(this).val() == '' || $(this).val() == null) {
                    isValid = false;
                }
            })
            if (!isValid) {
                swal('Perhatian', 'Input item SJP tidak valid, periksa kembali isian anda!', 'info');
                return false
            }
        }

        // ITEM Ekspedisi
        let countItemEkspedisi = $('select[id*="id_shipment_list_ekspedisi_"]').length;
        if (countItemEkspedisi <= 0 && $('#id_shipment_list_via option:selected').val() == '1') {
            errorMsg = 'Isi data item (Ekspedisi) minimal 1 !!!';
            swal('Perhatian', errorMsg, 'info');
            return false
        } else {
            let isValid = true;
            $('select[id*="id_shipment_list_ekspedisi_"]').each(function() {
                if ($(this).val() == '' || $(this).val() == null) {
                    isValid = false;
                }
            })
            if (!isValid) {
                swal('Perhatian', 'Input item Ekspedisi tidak valid, periksa kembali isian anda!', 'info');
                return false
            }
        }

        return true;
    }

    function cekval(input) {
        var num = input.replace(/\,/g, '');
        if (!isNaN(num)) {} else {
            swal('input harus numerik !!!');
            input = input.substring(0, input.length - 1);
            num = 0;
        }
        $('#n_bal').val(num);
    }
</script>