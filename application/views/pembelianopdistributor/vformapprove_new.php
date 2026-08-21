<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #ddd;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $d_from . "/" . $d_to; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <input type="hidden" id="id" name="id" value="<?= $data->id ?>" required>
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">No Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Batasan Pemenuhan</label>                        
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control input-sm select2" required readonly>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                    <?php $selected = ($row->i_bagian == $data->i_bagian) ? 'selected' : ''; ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $selected ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                            </div>                            
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="d_document_ref" name="d_document_ref" value="<?= date("d-m-Y", strtotime(@$data->d_document_ref)); ?>">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_batas_pemenuhan" name="d_batas_pemenuhan" class="form-control input-sm" required="" readonly value="<?= date('d-m-Y', strtotime($data->d_batas_pemenuhan)); ?>">
                        </div>                        
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Jenis Pembelian</label>
                        <label class="col-md-3">Importance Status</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="i_supplier" id="i_supplier" required="" class="form-control input-sm select2" readonly>
                                <option value="<?= $data->i_supplier; ?>"><?= $data->i_supplier . " - " . $data->e_supplier_name; ?></option>
                            </select>
                            <input type="hidden" id="n_top" name="n_top" value="<?= $data->n_top; ?>">
                            <?php if ($data->i_type_pajak == 'I') {
                                $fppn = 't';
                            } else if ($data->i_type_pajak == 'E') {
                                $fppn = 'f';
                            } else if ($data->i_type_pajak == null) {
                                $fppn = '';
                            }
                            ?>
                            <input type="hidden" id="i_type_pajak" name="i_type_pajak" value="<?= $data->i_type_pajak; ?>">
                            <input type="hidden" id="f_ppn" name="f_ppn" value="<?= $fppn; ?>">
                            <input type="hidden" id="n_diskon" name="n_diskon" value="<?= $data->n_diskon; ?>">
                            <input type="hidden" id="f_pkp" name="f_pkp" value="<?= $data->f_pkp; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="jenis_pembelian" name="jenis_pembelian" class="form-control input-sm" required="" readonly value="<?= $data->jenis_pembelian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_status_op" id="i_status_op" required="" class="form-control input-sm select2" readonly>
                                <option value="<?= $data->i_status_op ?>" selected><?= $data->e_status_op ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="e_remark" id="e_remark" class="form-control input-sm" rows="4" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $d_from . "/" . $d_to; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $d_from . "','" . $d_to; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $d_from . "','" . $d_to; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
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
            <table id="tabledatax" class="table color-table success-table nowrap table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th rowspan="2" width="7%" class="text-center">No</th>
                        <th rowspan="2">Kode</th>
                        <th rowspan="2">Nama Produk</th>
                        <th rowspan="2">Satuan<br/>Pembelian</th>
                        <th rowspan="2">Qty<br/><i>(Request OP)</i></th>
                        <th rowspan="2">Qty<br/><i>(Pemenuhan)</i></th>
                        <th rowspan="2" class="text-center">Harga</th>
                        <th colspan="2" class="text-center">Diskon 1</th>
                        <th colspan="2" class="text-center">Diskon 2</th>
                        <th colspan="2" class="text-center">Diskon 3</th>
                        <th rowspan="2" class="text-center">Total</th>
                        <th rowspan="2">Keterangan</th>
                        <th rowspan="2" width="5%">Act</th>
                    </tr>
                    <tr>
                        <th class="text-center">%</th><th class="text-center">Rp</th>
                        <th class="text-center">%</th><th class="text-center">Rp</th>
                        <th class="text-center">%</th><th class="text-center">Rp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($data2) {
                        $i = 0;
                        $group = "";
                        $v_grand_total = 0;
                        foreach ($data2 as $row) {
                            $i++;
                            $total = $row->n_quantity * $row->v_price;
                            if ($group == "") { ?>
                                <tr class="pudding">
                                    <td colspan="16">Nomor Dokumen : <b><?= $row->i_document_ref; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Dokumen : <b><?= $row->d_document_ref; ?></b> &nbsp;&nbsp; (<b><?= $row->e_bagian_name; ?> )
                                    </td>
                                </tr>
                                <?php } else {
                                if ($group != $row->id_spmb) { ?>
                                    <tr class="pudding">
                                        <td colspan="16">Nomor Dokumen : <b><?= $row->i_document_ref; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Dokumen : <b><?= $row->d_document_ref; ?></b> &nbsp;&nbsp; (<b><?= $row->e_bagian_name; ?> )
                                        </td>
                                    </tr>
                            <?php }
                            }
                            $group = $row->id_spmb
                            ?>
                            <tr>
                                <td width="7%" class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>                                    
                                    <input type="hidden" id="i_document_ref<?= $i; ?>" name="items[<?= $i; ?>][i_document_ref]" value="<?= $row->i_document_ref; ?>" readonly>
                                    <input type="hidden" id="id_spmb<?= $i; ?>" name="items[<?= $i; ?>][id_spmb]" value="<?= $row->id_spmb; ?>">
                                    <input type="hidden" class="form-control" id="i_bagian<?= $i; ?>" name="items[<?= $i; ?>][i_bagian]" value="<?= $row->i_bagian; ?>" readonly>
                                    <input type="hidden" class="form-control" id="id_product<?= $i; ?>" name="items[<?= $i; ?>][id_product]" value="<?= $row->id_product; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 150px; max-width: 100%;" class="form-control input-sm myInput" id="i_product_base<?= $i; ?>" name="items[<?= $i; ?>][i_product_base]" value="<?= $row->i_product_base; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 400px; max-width: 100%;" class="form-control input-sm" id="e_product_basename<?= $i; ?>" name="items[<?= $i; ?>][e_product_basename]" value="<?= $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name; ?>" readonly>
                                </td>                                
                                <td>
                                    <input type="hidden" id="i_satuan_code<?= $i; ?>" name="items[<?= $i; ?>][i_satuan_code]" value="<?= $row->i_satuan_code; ?>" readonly>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm" id="e_satuan_name<?= $i; ?>" name="items[<?= $i; ?>][e_satuan_name]" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 80px; max-width: 100%;" class="form-control input-sm text-right" id="n_quantity_request_op<?= $i; ?>" name="items[<?= $i; ?>][n_quantity_request_op]" value="<?= $row->n_quantity_request_op ?>" autocomplete="off" data-value="<?= $row->n_quantity_request_op; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 80px; max-width: 100%;" class="form-control input-sm text-right" id="n_quantity_request_pemenuhan<?= $i; ?>" name="items[<?= $i; ?>][n_quantity_request_pemenuhan]" value="<?= $row->n_quantity ?>" autocomplete="off" data-value="<?= $row->n_quantity; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 80px; max-width: 100%;" class="form-control input-sm text-right" id="v_price<?= $i; ?>" name="items[<?= $i; ?>][v_price]" data-value="<?= $row->v_price ?>" value="<?= formatRoundOrInt($row->v_price, 2); ?>" autocomplete="off" readonly>
                                    <input type="hidden" id="v_gross<?= $i; ?>" name="items[<?= $i; ?>][v_gross]" data-value="<?= $row->v_price ?>" value="<?= formatRoundOrInt($row->v_price * $row->n_quantity_request_op, 2); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_1_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_1]" value="<?= $row->n_diskon_1 ?>" onkeyup="angkahungkul(this);" autocomplete="off" required readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_1_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_1]" value="<?= formatRoundOrInt($row->v_diskon_1, 2) ?>" onkeyup="angkahungkul(this); reformat(this);" autocomplete="off" required readonly>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_2_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_2]" value="<?= $row->n_diskon_2 ?>" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_2_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_2]" value="<?= formatRoundOrInt($row->v_diskon_2, 2) ?>" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_3_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_3]" value="<?= $row->n_diskon_3 ?>" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_3_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_3]" value="<?= formatRoundOrInt($row->v_diskon_3, 2) ?>" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>
                                
                                <td>
                                    <input type="text" style="min-width: 150px; max-width: 100%;" class="form-control input-sm text-right number" id="v_total<?= $i; ?>" name="items[<?= $i; ?>][v_netto]" value="<?= formatRoundOrInt($row->v_netto, 2); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 200px; max-width: 100%;;" class="form-control input-sm" placeholder="Isi Keterangan Jika Ada!" id="e_remark<?= $i; ?>" name="items[<?= $i; ?>][e_remark]" value="<?= $row->e_remark ?>" autocomplete="off" readonly>
                                </td>
                                <td class="text-center"><button data-delete="<?= $i; ?>" data-params="<?= $row->id_spmb."_".$row->id_product;?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                <?php $v_grand_total += (float) $row->v_netto ?>
                            </tr>
                    <?php
                        }
                    } else {
                        $i = 0;
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"16\" style=\"text-align:center;\">Maaf Tidak Ada PP!</td></tr></table>";
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="13"><b>Grand Total</b></th>
                        <th>
                            <input type="text" id="grand_total" name="grand_total" class="form-control input-sm text-right" value="<?= formatRoundOrInt($v_grand_total, 0) ?>" readonly>
                        </th>
                        <th colspan="2">                            
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
        fixedtable($('.table'));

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
    });

    const btn = document.querySelector('#approve');
    const id = document.querySelector('#id').value;
    const folder = '<?= $folder; ?>';
    const dfrom = '<?= $d_from; ?>';
    const dto = '<?= $d_to; ?>';
    btn.addEventListener('click', function(event) {
        statuschange(folder, id, '6', dfrom, dto);
        // $.ajax({
        //     url: `${base_url}${folder}/cform/approve_validation/`,
        //     type: "POST", // type of action POST || GET
        //     dataType: 'json', // data type
        //     data: {
        //         id: id,
        //     }, // post data || get data
        //     success: function(data) {
        //         /** Jika Qty OP Melebihi PP */
        //         if (data['sisa'] === false) {
        //             swal("Maaf", "Qty OP ada yang melebihi Sisa PP :(", "error");
        //             return false;
        //         } else {
        //             statuschange(folder, id, '6', dfrom, dto);
        //         }
        //         // console.log(data);
        //     },
        //     error: function(err) {
        //         console.log(err);
        //         // swal("Maaf", "Data gagal diapprove :(", "error");
        //     }
        // });
    });

    /* $('#approve').click(function(event) {
        ada = false;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (parseInt($('#nquantity' + i).val()) > parseInt($('#npemenuhan' + i).val())) {
                swal('Jml qty ' + $('#imaterial' + i).val() + ' melebihi sisa ' + $('#ipp' + i).val() + ' (' + $('#npemenuhan' + i).val() + ')');
                ada = true;
                return false;
            }
        }

        if (!ada) {
            var jenis = '<?= $jenis; ?>';
            if (jenis == 'credit') {
                var istatus = '6';
            } else {
                var istatus = '14';
            }
            statuschange('<?= $folder; ?>', $('#id').val(), '6', '<?= $d_from . "','" . $d_to; ?>');
        } else {
            return false;
        }
    }); */

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#cancel").attr("disabled", true);
    }); */
</script>