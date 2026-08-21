<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
        background-color: #e1f1e4;
    }

    .font-11 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 11px;
        height: 20px;
    }

    .font-12 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
    }

    .nowrap {
        white-space: nowrap;
    }
</style>
<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'cekinputan')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-md-3">No Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Batasan Pemenuhan</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control input-sm select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" required="" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="" class="form-control input-sm" value="<?= $number; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" id="d_document_ref" name="d_document_ref" value="<?= date("d-m-Y", strtotime(@$data->d_document_ref)); ?>">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_batas_pemenuhan" name="d_batas_pemenuhan" class="form-control input-sm date" required="" readonly value="<?= date('d-m-Y', strtotime(date("d-m-Y") . ' +' . $datasup->top . ' day')); ?>">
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
                            <input type="hidden" id="n_top" name="n_top" value="<?= $datasup->top; ?>">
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
                            <input type="text" id="jenis_pembelian" name="jenis_pembelian" class="form-control input-sm" required="" readonly value="<?= $datasup->jenis_pembelian; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_status_op" id="i_status_op" required="" class="form-control input-sm select2">
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea type="text" name="e_remark" id="e_remark" class="form-control input-sm" rows="4" placeholder="Keterangan"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/tambah/<?= $dfrom . '/' . $dto; ?>","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" hidden="true" id="send" class="btn btn-primary btn-rounded btn-sm"> <i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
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
                        <th rowspan="2">Qty SPMB<br /><i>(Request OP)</i></th>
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
                        foreach ($data2 as $row) {
                            $i++;

                            $v_harga_ppn = $row->v_price;
                            if ($row->i_type_pajak != 'E') {
                                $v_harga_ppn = round($row->v_price * $row->n_dpp);
                            }
                            $total = $row->n_quantity_realisasi * $v_harga_ppn;
                            if ($group == "") { ?>

                                <tr class="pudding">
                                    <td colspan="15">Nomor : <b><?= $row->i_document_ref; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal : <b><?= date('d-m-Y', strtotime($row->d_document_ref)); ?></b> &nbsp;&nbsp; (<b><?= $row->e_bagian_name; ?> )
                                    </td>
                                </tr>
                                <?php } else {
                                if ($group != ($row->id_spmb . '|' . $row->id_spb)) { ?>
                                    <tr class="pudding">
                                        <td colspan="15">Nomor : <b><?= $row->i_document_ref; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal : <b><?= date('d-m-Y', strtotime($row->d_document_ref)); ?></b> &nbsp;&nbsp; (<b><?= $row->e_bagian_name; ?> )
                                        </td>
                                    </tr>
                            <?php }
                            }
                            $group = ($row->id_spmb . '|' . $row->id_spb)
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
                                    <input type="text" style="min-width: 80px; max-width: 100%;" class="form-control input-sm text-right" id="v_price<?= $i; ?>" name="items[<?= $i; ?>][v_price]" data-value="<?= $row->v_price ?>" value="<?= formatRoundOrInt($row->v_price, 2); ?>" autocomplete="off" readonly>
                                    <input type="hidden" id="v_gross<?= $i; ?>" name="items[<?= $i; ?>][v_gross]" data-value="<?= $row->v_price ?>" value="<?= formatRoundOrInt($row->v_price * $row->n_quantity_request_op, 2); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_1_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_1]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" required>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_1_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_1]" value="0" onkeyup="angkahungkul(this); reformat(this);" autocomplete="off" required>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_2_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_2]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_2_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_2]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 50px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="n_diskon_3_<?= $i; ?>" min="0" max="100" name="items[<?= $i; ?>][n_diskon_3]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 100px; max-width: 100%;" class="form-control input-sm text-right input-diskon" id="v_diskon_3_<?= $i; ?>" name="items[<?= $i; ?>][v_diskon_3]" value="0" onkeyup="angkahungkul(this);" autocomplete="off" readonly required>
                                </td>

                                <td>
                                    <input type="text" style="min-width: 150px; max-width: 100%;" class="form-control input-sm text-right number" id="v_total<?= $i; ?>" name="items[<?= $i; ?>][v_total]" value="<?= number_format($total, 4); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" style="min-width: 200px; max-width: 100%;;" class="form-control input-sm" placeholder="Isi Keterangan Jika Ada!" id="e_remark<?= $i; ?>" name="items[<?= $i; ?>][e_remark]" value="" autocomplete="off">
                                </td>
                                <td class="text-center"><button data-delete="<?= $i; ?>" data-params="<?= $row->id_spmb . "_" . $row->id_spb . "_" . $row->id_product; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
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
                        <th colspan="12"><b>Grand Total</b></th>
                        <th>
                            <input type="text" id="grand_total" name="grand_total" class="form-control input-sm text-right" value="0" readonly>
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

<script>
    $(document).ready(function() {
        $(".select2").select2({
            minimumResultsForSearch: 10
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
        // showCalendar('.date');
        fixedtable($('.table'));

        /* validasi harga item 0 */
        function validasiHargaItem0(showAlert = true) {
            console.log('validasi harga item 0');
            let isHargaValid = true;
            $('#tabledatax input[id*="v_price"]').each(function() {
                if (parseFloat($(this).val()) <= 0) {
                    isHargaValid = false;
                }
            })
            if (!isHargaValid) {
                if (showAlert) {
                    swal('Perhatian', 'Masih ada harga 0. Input Harga terlebih dahulu di Master Harga Beli Produk Per Supplier', 'warning');
                }

                $('#submit').prop('disabled', 'disabled');
            } else {
                $('#submit').prop('disabled', false);
            }
        }
        validasiHargaItem0();

        $('#i_status_op').select2({
            placeholder: "Pilih Importance Status",
            allowClear: true,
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

            validasiHargaItem0(showAlert = false);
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
                if (n1 > 0 || v1 > 0) {
                    row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', false);
                } else {
                    row.find('input[id*="n_diskon_2_"], input[id*="v_diskon_2_"]').prop('readonly', true).val(0);
                    row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                }

                // Enable/disable Diskon 3
                if (n2 > 0 || v2 > 0) {
                    row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', false);
                } else if (n1 > 0 || v1 > 0) {
                    row.find('input[id*="n_diskon_3_"], input[id*="v_diskon_3_"]').prop('readonly', true).val(0);
                }
            });

        })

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

        function hitungDiskonPersenItem(t) {
            const row = t.closest('tr');
            /* hitung gros */
            let vPrice = parseFloat(formatulang(row.find('input[id*="v_price"]').val())) || 0;
            let nQty = parseFloat(formatulang(row.find('input[id*="n_quantity_request_op"]').val())) || 0;

            let vTotal = vPrice * nQty;
            row.find('input[id*="v_total"]').val(formatcemua(vTotal));

            // hitung diskon 1
            let nDiskon1 = parseFloat(row.find('input[id*="n_diskon_1"]').val()) || 0;
            let vDiskon1 = parseFloat(row.find('input[id*="v_diskon_1"]').val()) || 0;
            if (nDiskon1 <= 0) {
                vDiskon1 = 0;
            } else {
                vDiskon1 = (vTotal * nDiskon1) / 100;
                vDiskon1 = parseFloat(vDiskon1.toFixed(2));
            }
            row.find('input[id*="v_diskon_1"]').val(formatcemua(vDiskon1));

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
                vDiskon2 = parseFloat(vDiskon2.toFixed(2));
            }

            row.find('input[id*="v_diskon_2"]').val(formatcemua(vDiskon2));

            vTotal = vTotal - vDiskon2;

            // hitung diskon 3
            let nDiskon3 = parseFloat(row.find('input[id*="n_diskon_3"]').val()) || 0;
            let vDiskon3 = parseFloat(row.find('input[id*="v_diskon_3"]').val()) || 0;
            if (nDiskon3 <= 0) {
                vDiskon3 = 0;
            } else {
                vDiskon3 = (vTotal * nDiskon3) / 100;
                vDiskon3 = parseFloat(vDiskon3.toFixed(2));
            }
            row.find('input[id*="v_diskon_3"]').val(formatcemua(vDiskon3));

            vTotal = vTotal - vDiskon3;
            row.find('input[id*="v_total"]').val(formatcemua(vTotal));
        }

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

            $('input[id="grand_total"]').val(formatcemua(grandTotal.toFixed(2)));
        }

        $('#tabledatax input[id*="n_diskon_"]').each(function() {
            $(this).trigger('keyup');
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /* end document ready */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    function maxi() {
        /* var date     = new Date($('#dop').val());
        const newday = new Date(date.setDate(date.getDate() + 30)); // Set now + 30 days as the new date
        console.log(date, newday); */
        const top = parseInt($('#ntop').val());
        const date = $('#dop').val().split('-');
        const date_op = date[2] + '-' + date[1] + '-' + date[0];
        let now = new Date(date_op);
        let next30days = new Date(now.setDate(now.getDate() + top));
        console.log(next30days);
        $('#dbp').val(formatDate(next30days));
        // console.log('Next 30th day: ' + next30days.toUTCString());
        // date.setdate(date.getDate() + 30);
        /* var da      = dop.substr(0, 2);
        var ma      = dop.substr(3, 2);
        var ya      = dop.substr(6, 4);
        var today   = new Date(dop)+30;
        var year    = today.getFullYear();
        var month   = today.getMonth();
        var date    = today.getDate()+30;
        console.log(date);
        var day     = new Date(year, month, date);

        mnth = ("0" + (day.getMonth())).slice(-2),
        dath = ("0" + day.getDate()).slice(-2);
        jam  = [dath, mnth, today.getFullYear()].join("-");

        $('#dbp').val(jam); */
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    $('#d_document').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document_ref').value,
        endDate: '0d' // ✅ restrict max selectable date to today
    });

    $('#d_batas_pemenuhan').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_document_ref').value,
    });

    $("#submit").click(function(event) {
        let isValid = true;
        $('input[id*="v_total"]').each(function() {
            const t = $(this);
            if (parseFloat(t.val()) <= 0) {
                isValid = false
            }
        })
        console.log(isValid);

        if (!isValid) {
            swal('Maaf', 'Harga tidak valid, periksa kembali!', 'warning');
            return false;
        }
        return;
    });
</script>