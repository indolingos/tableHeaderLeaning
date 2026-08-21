<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Area</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $row->i_bagian == $data->i_bagian ? 'selected' : '' ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2" readonly>
                                <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data->d_document)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document ?>">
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
                                <option value="<?= $data->id_shipment_list_via ?>" selected><?= $data->e_shipment_list_via_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <select name="id_shipment_list" id="id_shipment_list" class="form-control select2" required>
                                <option value="<?= $data->id_shipment_list ?>" selected><?= $data->e_shipment_list_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="e_sopir_name" name="e_sopir_name" value="<?= $data->e_sopir_name ?>" class="form-control input-sm" required>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="e_nomor_polisi" name="e_nomor_polisi" value="<?= $data->e_nomor_polisi ?>" class="form-control input-sm" placeholder="D 1234 AB" required>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" min="0" value="<?= $data->n_bal ?>" id="n_bal" name="n_bal" class="form-control input-sm" onkeyup="cekval(this.value);">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" class="form-control input-sm" placeholder="Keterangan"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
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
                        <?php $index = 0;
                        foreach (@$datadetail as $item) { ?>
                            <tr>
                                <td><span class="number"><?= $index + 1 ?></span></td>
                                <td>
                                    <select id="id_document_ref_<?= $index ?>" name="items[<?= $index ?>][id_document_ref]" class="select2 input-sm" style="width:100%;" required>
                                        <option value="<?= $item->id_document_ref ?>" selected><?= $item->i_document ?></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="d_document_ref_<?= $index ?>" name="items[<?= $index ?>][d_document_ref]" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($item->d_document)) ?>" readonly />
                                </td>
                                <td>
                                    <input type="hidden" id="id_bagian_terima_<?= $index ?>" name="items[<?= $index ?>][id_bagian_terima]" class="form-control input-sm" value="<?= $item->id_bagian_terima ?>" readonly />
                                    <input type="text" id="e_bagian_name_terima_<?= $index ?>" name="items[<?= $index ?>][e_bagian_name_terima]" class="form-control input-sm" value="<?= $item->e_bagian_name_terima ?>" readonly />
                                </td>
                                <td>
                                    <input type="text" id="v_total_<?= $index ?>" name="items[<?= $index ?>][v_total]" class="form-control input-sm text-right" value="<?= formatRoundOrInt($item->v_total) ?>" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_remark_<?= $index ?>" name="items[<?= $index ?>][e_remark]" class="form-control input-sm" style="width: 100%;" value="<?= $item->e_remark ?>" />
                                </td>
                                <td class="">
                                    <button type="button" id="btn_del_sjp_<?= $index ?>" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total</th>
                            <th colspan="1" class="text-right">
                                <input type="text" name="grand_total_sjp" id="grand_total_sjp" value="<?= formatRoundOrInt($data->v_total) ?>" class="form-control input-sm text-right" readonly>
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
                        <?php $index_ekspedisi = 0;
                        foreach (@$datadetail_ekspedisi as $item_ekspedisi) { ?>
                            <tr>
                                <td><span class="number"><?= $index_ekspedisi + 1 ?></span></td>
                                <td>
                                    <select id="id_shipment_list_ekspedisi_<?= $index_ekspedisi ?>" name="items_ekspedisi[<?= $index_ekspedisi ?>][id_shipment_list_ekspedisi]" class="select2 input-sm" style="width: 100%">
                                        <option value="<?= $item_ekspedisi->id_shipment_list_ekspedisi ?>" selected>
                                            <?= $item_ekspedisi->i_sl_ekspedisi . ' - ' . $item_ekspedisi->e_sl_ekspedisi . ' - ' . $item_ekspedisi->e_sl_ekspedisi_address ?>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="e_remark_<?= $index_ekspedisi ?>" name="items_ekspedisi[<?= $index_ekspedisi ?>][e_remark]" class="form-control input-sm" style="width: 100%;" value="<?= $item_ekspedisi->e_remark ?>" />
                                </td>
                                <td>
                                    <button type="button" id="btn_del_ekspedisi_<?= $index_ekspedisi ?>" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php $index_ekspedisi++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</from>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /** global variable */
    let _INDEX_SJP = <?= count(@$datadetail) ?>;
    let _INDEX_EKSPEDISI = <?= count(@$datadetail_ekspedisi) ?>;

    $(document).ready(function() {
        // $('#inoteretur').mask('SS-0000-000000S');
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

        /** init edit element */
        $('select[id*="id_document_ref"]').each(function() {
            const t = $(this);
            t.select2({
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
                    if (!data.id) return data.text;
                    const match = data.text.match(/^([^\s\[]+)/);
                    return match ? match[1] : data.text;
                }
            });
            t.on('select2:selecting', function(e) {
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

            t.on('select2:select', function(e) {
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
            });
        });

        $(`button[id*="btn_del_sjp_"]`).each(function() {
            const t = $(this);
            t.on('click', function() {
                $(this).closest('tr').remove();
                hitungGrandTotalSJP();
                reOrderNumber('tabledata_sjp');
            });
        });

        $('select[id*="id_shipment_list_ekspedisi_"]').each(function() {
            const t = $(this);

            t.select2({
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
            t.on('select2:selecting', function(e) {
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
        })


        $(`button[id*="btn_del_ekspedisi_"]`).on('click', function() {
            $(this).closest('tr').remove();
            reOrderNumber('tabledata_ekspedisi');
        });

        // select2 readonly
        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
        })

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
                    <input type="hidden" id="id_bagian_terima_${_INDEX_SJP}" name="items[${_INDEX_SJP}][id_bagian_terima]" class="form-control input-sm" readonly/>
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
                'tgl': $('#dnoteretur').val(),
                'ibagian': $('#ibagian').val(),
                'i_area': $('#id_area').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#inoteretur').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $('#ibagian, #dnoteretur').change(function(event) {
        number();
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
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