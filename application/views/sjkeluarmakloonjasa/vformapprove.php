<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tgl Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <?php $e_bagian_name = ''; ?>
                            <select name="id_bagian_pembuat" id="id_bagian_pembuat" class="form-control select2" onchange="number();" required="" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <?php $is_selected = ($row->id == $data->id_bagian_penerima) ? 'selected' : ''; ?>
                                        <?php if ($is_selected == 'selected') {
                                            $e_bagian_name = $row->e_bagian_name . ' (' . $row->i_bagian . ')';
                                        } ?>
                                        <option value="<?= $row->id; ?>" <?= $is_selected ?>>
                                            <?= $row->e_bagian_name . ' (' . $row->i_bagian . ')'; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <!-- <input type="text" class="form-control input-sm" value="<?= $e_bagian_name ?>" readonly> -->
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="30" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date date-document" onchange="number();" value="<?= date("d-m-Y", strtotime($data->d_document)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_supplier" name="id_supplier" data-placeholder="Pilih Supplier" disabled>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Dokumen OM</label>
                        <label class="col-md-3">Tgl Dokumen OM</label>
                        <label class="col-md-3">Nomor SJ</label>
                        <label class="col-md-3">Tgl SJ</label>
                        <div class="col-sm-3">
                            <input type="text" id="i_referensi_om" name="i_referensi_om" class="form-control input-sm" required="" value="<?= $data->i_referensi_om; ?>" readonly>
                            <input type="hidden" id="id_document_om" name="id_document_om" class="form-control input-sm" required="" value="<?= $data->id_document_om; ?>">
                            <input type="hidden" id="e_table_name" name="e_table_name" class="form-control input-sm" required="" value="<?= $data->e_table_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_referensi_om" name="d_referensi_om" class="form-control input-sm date" required="" value="<?= date("d-m-Y", strtotime($data->d_referensi_om)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_referensi_sj" name="i_referensi_sj" class="form-control input-sm" required="" value="<?= $data->i_referensi_sj; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_referensi_om" name="d_referensi_om" class="form-control input-sm date" required="" value="<?= date("d-m-Y", strtotime($data->d_referensi_om)) ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Gudang Realisai</label>
                        <label class="col-sm-6">Keterangan</label>
                        <?php /*
                        <div class="col-sm-3">
                            <input type="text" id="e_type_makloon_name" name="e_type_makloon_name" class="form-control input-sm" required="" value="<?= $data->e_type_makloon_name ?>" readonly>
                            <input type="hidden" id="id_type_makloon" name="id_type_makloon" class="form-control input-sm" required="" value="<?= $data->id_type_makloon; ?>">
                        </div>
                        */ ?>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_type_makloon_om" id="id_type_makloon_om" value="<?= $data->id_type_makloon_om ?>">
                            <select class="form-control select2" id="id_type_makloon_base" name="id_type_makloon_base" data-placeholder="Pilih Makloon" disabled>
                                <option value="<?= $data->id_type_makloon ?>" selected><?= $data->i_type_makloon . ' - ' . $data->e_type_makloon_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control select2" id="id_bagian_realisasi" name="id_bagian_realisasi" data-placeholder="Pilih Gudang Realisasi" disabled>
                                <option value="<?= @$data->id_bagian_realisasi ?>" selected><?= @$data->i_bagian_realisasi . ' - ' . @$data->e_bagian_name_realisasi ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea class="form-control input-sm" name="e_remark" placeholder="Isi keterangan jika ada!" rows="4" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="return validasi();"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 25%;">Uraian Jasa</th>
                        <th style="width: 8%;">Satuan</th>
                        <th class="text-right" style="width: 4%;">Stock</th>
                        <th class="text-right" style="width: 8%;">Qty Order</th>
                        <th class="text-right" style="width: 8%;">Qty Sisa Order</th>
                        <th class="text-right" style="width: 8%;">Qty Kirim</th>
                        <th style="width:16%;">Keterangan</th>
                        <th class="text-center" style="width:16%;">Harga Jasa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][id_product]" id="id_product<?= $i; ?>" class="form-control input-sm" value="<?= $row->id_product; ?>">
                                    <input readonly="" type="hidden" name="item[<?= $i ?>][e_table_name]" id="e_table_name<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_table_name; ?>">
                                    <input readonly="" type="text" name="item[<?= $i ?>][i_product_jasa]" id="i_product_jasa<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_product_jasa; ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="item[<?= $i ?>][e_product_jasa_name]" id="e_product_jasa_name<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_product_jasa_name); ?>">
                                </td>
                                <td>
                                    <input type="hidden" id="id_satuan<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="item[<?= $i ?>][id_satuan]" value="<?= $row->id_satuan; ?>" readonly>
                                    <input type="text" id="e_satuan_name<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="item[<?= $i ?>][e_satuan_name]" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <input type="text" id="n_quantity_stock<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_stock]" value="<?= @$row->n_quantity_stock ?? 0 ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <input type="text" id="n_quantity_order<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_order]" value="<?= $row->n_quantity_order; ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <input type="text" id="n_quantity_order_sisa<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity_order_sisa]" value="<?= $row->n_quantity_sisa; ?>" readonly>
                                </td>
                                <td class="text-right">
                                    <input type="text" id="n_quantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="item[<?= $i ?>][n_quantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity ?>" onkeyup="angkahungkul(this); ceksisa(<?= $i; ?>);" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $row->e_remark ?>" id="e_remark<?= $i; ?>" class="form-control input-sm" name="item[<?= $i ?>][e_remark]" readonly>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status = ($row->e_status_harga == 'Tersedia') ? 'success' : 'danger';
                                    $icon = ($row->e_status_harga == 'Tersedia') ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-close-circle"></i>';
                                    ?>
                                    <span class="label label-<?= $status ?>" id="e_status_harga_jasa<?php echo $i; ?>"><?= $icon ?> <?= $row->e_status_harga; ?></span>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
        fixedtable($('.table'));

        $('#id_bagian_realisasi').select2({
            width: '100%',
            allowClear: false,
            minimumResultsForSearch: -1
        }).on('change', updateStock);

        $('#id_bagian_realisasi').trigger('change');
    });

    function validasi() {
        // supplier
        let isValid = true;
        if ($('#id_supplier').val() == '') {
            isValid = false;
            swal("Maaf", 'Supplier harus diisi!', 'warning');
            return false;
        }

        // tipe makloon
        if ($('#id_type_makloon_base').val() == '') {
            isValid = false;
            swal("Maaf", 'Jenis Makloon belum dipilih!', 'warning');
            return false;
        }

        // gudang realisasi
        if ($('#id_bagian_realisasi').val() == '') {
            isValid = false;
            swal("Maaf", 'Gudang Realisasi belum dipilih!', 'warning');
            return false;
        }

        // item
        // let countChecked = 0;
        // $('input[name^="item"][name$="[cb]"]:checkbox:enabled').each(function() {
        //     if ($(this).is(':checked')) {
        //         countChecked += 1;
        //     }
        // });

        // if (countChecked <= 0) {
        //     isValid = false;
        //     swal("Maaf", 'Item belum dipilih!', 'warning');
        //     return false;
        // }

        let isQtyValid = true;
        let messageCheckQty = '';
        // quantity
        $('input[name^="item"][name$="[id_product]"]').each(function() {
            let inputQty = $(this).closest('tr')
                .children()
                .find('input[name^="item"][name$="[n_quantity]"]')
                .val();
            if (parseFloat(inputQty) <= 0) {
                isQtyValid = false;
                messageCheckQty = '(Quantity kirim 0)';
            }

            let qtyStock = $(this).closest('tr')
                .children()
                .find('input[name^="item"][name$="[n_quantity_stock]"]')
                .val();
            if (parseFloat(inputQty) > parseFloat(qtyStock)) {
                isQtyValid = false;
                messageCheckQty = '(Quantity kirim melebihi stok)';
            }

            let qtyOrderSisa = $(this).closest('tr')
                .children()
                .find('input[name^="item"][name$="[n_quantity_order_sisa]"]')
                .val();
            if (parseFloat(inputQty) > parseFloat(qtyOrderSisa)) {
                isQtyValid = false;
                messageCheckQty = '(Quantity kirim melebihi sisa order)';
            }

        });

        if (!isQtyValid) {
            swal("Maaf", 'Quantity tidak valid! ' + messageCheckQty, 'warning');
            return false;
        }

        if (isValid) {
            statuschange('<?= $folder . "','" . $data->id; ?>', '6', '<?= $dfrom . "','" . $dto; ?>');
        }

        return isValid;
    }

    function updateStockItem(el) {
        let idProduct = $(el).closest('tr').find('input[id*="id_product"]').val();
        let tableName = $(el).closest('tr').find('input[id*="e_table_name"]').val();

        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/get_stock_jasa'); ?>',
                type: 'GET',
                dataType: 'json',
                data: {
                    'd_document': $('#d_document').val(),
                    'id_bagian_realisasi': $('#id_bagian_realisasi').val(),
                    'id_product': idProduct,
                    'e_table_name': tableName,
                    'id_type_makloon': $('#id_type_makloon_om').val(),
                },
                success: function(result) {
                    myResolve(result);
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(response) {
                /** set default CB is disabled */
                $(el).closest('tr').find('input[name^="item"][name$="[cb]"]')
                    .prop('disabled', 'disabled');

                if (response.status == 'true') {
                    const stock = parseFloat(response?.data?.n_saldo_akhir ?? 0);
                    $(el).val(stock);

                    /** update default quantity kirim */
                    let qtyKirim = $(el).closest('tr').find('input[name^="item"][name$="[n_quantity]"]').val();
                    console.log(parseFloat(qtyKirim) > parseFloat(stock));
                    if (parseFloat(qtyKirim) > parseFloat(stock)) {
                        /* update style baris */
                        // $(el).closest('tr').css({'background-color':'#FB9678'});                        
                    } else {
                        // $(el).closest('tr').css({'background-color':'unset'});
                        $(el).closest('tr').find('input[name^="item"][name$="[cb]"]').prop('disabled', false);
                    }
                }
            },
            function(error) {
                console.log(error)
            }
        );
    }

    function updateStock() {
        // console.log('updateStock');
        /** clear current value */
        $('#tabledatax input[name^="item"][name$="[n_quantity_stock]"]').each(function() {
            const t = $(this);
            t.val(0);
            updateStockItem(t);
        })
    };
</script>