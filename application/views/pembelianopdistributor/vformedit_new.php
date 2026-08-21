<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #e1f1e4;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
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
                                <input type="text" name="i_document" id="i_document" required="" readonly autocomplete="off" onkeyup="gede(this);" placeholder="" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="d_document_ref" name="d_document_ref" value="<?= date("d-m-Y", strtotime(@$data->d_document_ref)); ?>">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_batas_pemenuhan" name="d_batas_pemenuhan" class="form-control input-sm date" required="" readonly value="<?= date('d-m-Y', strtotime($data->d_batas_pemenuhan)); ?>">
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
                            <select name="i_status_op" id="i_status_op" required="" class="form-control input-sm select2">
                                <option value="<?= $data->i_status_op ?>" selected><?= $data->e_status_op ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="e_remark" id="e_remark" class="form-control input-sm" rows="4" placeholder="Keterangan"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $d_from . "/" . $d_to; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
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
                        <th rowspan="2">Satuan<br />Pembelian</th>
                        <th rowspan="2">Qty<br /><i>(Request OP)</i></th>
                        <th rowspan="2">Qty<br /><i>(Pemenuhan)</i></th>
                        <th rowspan="2" class="text-center">Harga</th>
                        <th colspan="2" class="text-center">Diskon 1</th>
                        <th colspan="2" class="text-center">Diskon 2</th>
                        <th colspan="2" class="text-center">Diskon 3</th>
                        <th rowspan="2" class="text-center">Total</th>
                        <th rowspan="2">Keterangan</th>
                        <th rowspan="2" width="5%">Act</th>
                    </tr>
                    <tr>
                        <th class="text-center">%</th>
                        <th class="text-center">Rp</th>
                        <th class="text-center">%</th>
                        <th class="text-center">Rp</th>
                        <th class="text-center">%</th>
                        <th class="text-center">Rp</th>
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
                                    <input type="hidden" id="id_spb<?= $i; ?>" name="items[<?= $i; ?>][id_spb]" value="<?= $row->id_spb; ?>">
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
                                    <input type="text" style="min-width: 80px; max-width: 100%;" class="form-control input-sm text-right" id="n_quantity_request_pemenuhan<?= $i; ?>" name="items[<?= $i; ?>][n_quantity_request_pemenuhan]" value="<?= $row->n_quantity ?>" autocomplete="off" data-value="<?= $row->n_quantity; ?>" required>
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
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_2_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_2]" value="<?= $row->n_diskon_2 ?>" onkeyup="angkahungkul(this);" autocomplete="off" required readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_2_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_2]" value="<?= formatRoundOrInt($row->v_diskon_2, 2) ?>" onkeyup="angkahungkul(this);" autocomplete="off" required readonly>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_3_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_3]" value="<?= $row->n_diskon_3 ?>" onkeyup="angkahungkul(this);" autocomplete="off" required readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_3_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_3]" value="<?= formatRoundOrInt($row->v_diskon_3, 2) ?>" onkeyup="angkahungkul(this);" autocomplete="off" required readonly>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 150px; max-width: 100%;" class="form-control input-sm text-right number" id="v_total<?= $i; ?>" name="items[<?= $i; ?>][v_netto]" value="<?= formatRoundOrInt($row->v_netto, 2); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 200px; max-width: 100%;;" class="form-control input-sm" placeholder="Isi Keterangan Jika Ada!" id="e_remark<?= $i; ?>" name="items[<?= $i; ?>][e_remark]" value="<?= $row->e_remark ?>" autocomplete="off">
                                </td>
                                <td class="text-center"><button data-delete="<?= $i; ?>" data-params="<?= $row->id_spmb . "_" . $row->id_product; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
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


</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        let dates = <?= date_closing($folder) ?>;

        // showCalendar('#d_document', null, 0, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#i_area`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#i_bagian, #i_area`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#i_area`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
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

        /* validasi harga item 0 */
        let isHargaValid = true;
        $('#tabledatax input[id*="v_price"]').each(function() {
            if (parseFloat($(this).val()) <= 0) {
                isHargaValid = false;
            }
        })
        if (!isHargaValid) {
            swal('Perhatian', 'Masih ada harga 0. Input Harga terlebih dahulu di Master Harga Beli Produk Per Supplier', 'warning');
            $('#submit').prop('disabled', 'disabled');
        } else {
            $('#submit').prop('disabled', false);
        }

        $('#i_status_op').select2({
            placeholder: "Pilih Importance Status",
            allowClear: false,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/importancestatus'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            var obj = $('#tabledatax tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });

            // Ambil nilai data-params dari tombol yang diklik
            var className = $(this).data("params");
            // Hapus semua tr yang memiliki class sesuai data-params
            $('#table_detail').find('tr.' + className).remove();
            var objx = $('#table_detail tr:visible').find('spany');

            $.each(objx, function(key, value) {
                id = value.id;
                // console.log(value);

                $('#' + id).html(key + 1);
            });
        });

        /** input diskon */
        $('#tabledatax input.input-diskon').each(function() {
            const t = $(this);
            t.on('blur', function() {
                if (t.val() == '') {
                    t.val(0)
                }
            });
            t.on('focus', function() {
                if (t.val() == '0') {
                    t.val('');
                }
            })
            t.on('keyup', function() {
                const row = t.closest('tr');

                const n1 = parseFloat(row.find('input[id*="n_diskon_1_"]').val()) || 0;
                const v1 = parseFloat(row.find('input[id*="v_diskon_1_"]').val()) || 0;
                const n2 = parseFloat(row.find('input[id*="n_diskon_2_"]').val()) || 0;
                const v2 = parseFloat(row.find('input[id*="v_diskon_2_"]').val()) || 0;

                // Enable/disable Diskon 2
                // if (n1 > 0 || v1 > 0) {
                //     row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', false);
                // } else {
                //     row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
                //     row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                // }

                // // Enable/disable Diskon 3
                // if (n2 > 0 || v2 > 0) {
                //     row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', false);
                // } else if (n1 > 0 || v1 > 0) {
                //     row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                // }
            });

        })

        function hitungDiskonPersenItem(t) {

            const row = t.closest('tr');
            /* hitung gros */
            let vPrice = parseFloat(formatulang(row.find('input[id*="v_price"]').val())) || 0;
            // let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_op"]').val())) || 0;
            let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_pemenuhan"]').val())) || 0;

            let vTotal = vPrice * nQty;
            row.find('input[id*="v_total"]').val(formatcemua(vTotal));

            // hitung diskon 1
            let nDiskon1 = parseFloat(row.find('input[id*="n_diskon_1"]').val()) || 0;
            let vDiskon1 = parseFloat(row.find('input[id*="v_diskon_1"]').val()) || 0;
            if (nDiskon1 <= 0) {
                vDiskon1 = 0;
            } else {
                vDiskon1 = (vTotal * nDiskon1) / 100;
                vDiskon1 = parseFloat(vDiskon1);
            }
            row.find('input[id*="v_diskon_1"]').val(vDiskon1.toFixed(2));

            vTotal = vTotal - vDiskon1;

            // reset value trigge by n1
            if (vDiskon1 <= 0) {
                row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
                row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                return;
            }

            // hitung diskon 2
            let nDiskon2 = parseFloat(row.find('input[id*="n_diskon_2"]').val()) || 0;
            let vDiskon2 = parseFloat(row.find('input[id*="v_diskon_2"]').val()) || 0;
            if (nDiskon2 <= 0) {
                vDiskon2 = 0;
            } else {
                vDiskon2 = (vTotal * nDiskon2) / 100;
                vDiskon2 = parseFloat(vDiskon2);
            }

            row.find('input[id*="v_diskon_2"]').val(vDiskon2.toFixed(2));

            vTotal = vTotal - vDiskon2;

            // hitung diskon 3
            let nDiskon3 = parseFloat(row.find('input[id*="n_diskon_3"]').val()) || 0;
            let vDiskon3 = parseFloat(row.find('input[id*="v_diskon_3"]').val()) || 0;
            if (nDiskon3 <= 0) {
                vDiskon3 = 0;
            } else {
                vDiskon3 = (vTotal * nDiskon3) / 100;
                vDiskon3 = parseFloat(vDiskon3);
            }
            row.find('input[id*="v_diskon_3"]').val(vDiskon3.toFixed(2));

            vTotal = vTotal - vDiskon3;
            row.find('input[id*="v_total"]').val(vTotal.toFixed(2));
        }

        /** input min 0 max 100 hitung diskon rp */
        $('#tabledatax input[id*="n_diskon_"]').each(function(e) {
            const t = $(this);
            t.on('keyup', function() {
                if (parseFloat(t.val()) < 0 || isNaN(t.val())) {
                    t.val(0);
                }

                if (parseFloat(t.val()) > 100 || isNaN(t.val())) {
                    t.val(100);
                }
                hitungDiskonPersenItem(t);
                hitungGrandTotal();
            });
        });

        $('#tabledatax input[id*="v_diskon_"]').each(function() {
            const t = $(this);
            t.on('keyup', function() {
                hitungDiskonRupiahItem(t);
                hitungGrandTotal()
            })
        });

        function hitungDiskonRupiahItem(t) {
            const row = t.closest('tr');
            /* hitung gros */
            let vPrice = parseFloat(formatulang(row.find('input[id*="v_price"]').val())) || 0;
            let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_op"]').val())) || 0;

            let vTotal = vPrice * nQty;
            row.find('input[id*="v_total"]').val(formatcemua(vTotal));

            // hitung diskon 1
            let vDiskon1 = parseFloat(formatulang(row.find('input[id*="v_diskon_1"]').val())) || 0;
            let nDiskon1 = parseFloat(formatulang(row.find('input[id*="n_diskon_1"]').val())) || 0;
            if (vDiskon1 <= 0) {
                nDiskon1 = 0;
            } else {
                nDiskon1 = (vDiskon1 / vTotal) * 100
                nDiskon1 = parseFloat(nDiskon1.toFixed(2));
            }
            row.find('input[id*="n_diskon_1"]').val(formatcemua(nDiskon1));

            vTotal = vTotal - vDiskon1;

            // reset value trigge by n1
            if (vDiskon1 <= 0) {
                row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
                row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                return;
            }

            // hitung diskon 2
            let vDiskon2 = parseFloat(formatulang(row.find('input[id*="v_diskon_2"]').val())) || 0;
            let nDiskon2 = parseFloat(formatulang(row.find('input[id*="n_diskon_2"]').val())) || 0;
            if (vDiskon2 <= 0) {
                nDiskon2 = 0;
            } else {
                nDiskon2 = (vDiskon2 / vTotal) * 100
                nDiskon2 = parseFloat(nDiskon2.toFixed(2));
            }

            row.find('input[id*="n_diskon_2"]').val(formatcemua(nDiskon2));

            vTotal = vTotal - vDiskon2;

            // hitung diskon 3
            let vDiskon3 = parseFloat(formatulang(row.find('input[id*="v_diskon_3"]').val())) || 0;
            let nDiskon3 = parseFloat(formatulang(row.find('input[id*="n_diskon_3"]').val())) || 0;
            if (vDiskon3 <= 0) {
                nDiskon3 = 0;
            } else {
                nDiskon3 = (vDiskon3 / vTotal) * 100
                nDiskon3 = parseFloat(nDiskon3.toFixed(2));
            }
            row.find('input[id*="n_diskon_3"]').val(formatcemua(nDiskon3));

            vTotal = vTotal - vDiskon3;
            row.find('input[id*="v_total"]').val(formatcemua(vTotal));
        }

        function hitungGrandTotal() {
            let grandTotal = 0;
            $('#tabledatax input[id*="v_total"]').each(function() {
                let total = parseFloat(formatulang($(this).val())) || 0;
                grandTotal += total;
            });

            $('input[id="grand_total"]').val(grandTotal.toFixed(0));
        }

        $('#tabledatax input[id*="n_diskon_"]').each(function() {
            $(this).trigger('keyup');
        })

        $('input[id^="n_quantity_request_pemenuhan"]').each(function() {
            $(this).on('keyup', function() {
                const row = $(this).closest('tr');
                const nQuantityRequestOP = parseFloat(row.find('input[id^="n_quantity_request_op"]').val()) || 0;
                const value = $(this).val();
                // console.log('value', value);
                if (value > nQuantityRequestOP) {
                    $(this).val(nQuantityRequestOP).trigger('input');
                    swal('Perhatian', 'Tidak bisa melebihi jumlah permintaan OP!');
                }

                //trigger
                const nDiskon = row.find('input[id^="n_diskon_1"]').trigger('keyup');
            })

            $(this).on('keydown', function(evt) {
                var charCode = evt.which ? evt.which : event.keyCode;

                //block (titik) keypad & numpad
                if (charCode == 110 || charCode == 190) {
                    return false;
                }

                //block (koma)
                if (charCode == 188) {
                    return false;
                }
            })
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /* end document ready */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $d_from . "','" . $d_to; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $d_from . "','" . $d_to; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $d_from . "','" . $d_to; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#sendd").attr("disabled", true);
        $("#cancel").attr("disabled", true);
    }); */

    $("#submit").click(function(event) {
        let countItem = $('input[id*="v_total"]').length;
        if (countItem <= 0) {
            swal("Perhatian", "Tidak ada data untuk disimpan!");
            return false;
        }

        let isValid = true;
        $('input[id*="v_total"]').each(function() {
            const t = $(this);
            if (parseFloat(t.val()) <= 0) {
                isValid = false
            }
        })
        console.log(isValid);

        if (!isValid) {
            swal('Maaf', 'Quantity tidak valid, periksa kembali!', 'warning');
            return false;
        }
        return;
    });
</script>