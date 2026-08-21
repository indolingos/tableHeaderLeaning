<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #e1f1e4;
    }
</style>
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?> -->
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <?php if ($head) {
                        ?>
                            <div class="form-group row">
                                <label class="col-md-3">Bagian Pembuat</label>
                                <label class="col-md-3">Nomor Dokumen</label>
                                <label class="col-md-3">Tanggal Dokumen</label>
                                <label class="col-md-3">Area</label>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" value="<?= @$head->e_bagian_name; ?>" readonly>
                                </div>
                                <div class="col-sm-3">
                                    <div class="input-group">
                                        <input type="hidden" name="id" id="id" value="<?= @$head->id; ?>">
                                        <input type="hidden" name="f_jasa" id="f_jasa" value="<?= @$head->f_jasa; ?>">
                                        <input type="text" name="i_document" class="form-control input-sm" value="<?= @$head->i_document; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= @$head->d_document; ?>">
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= @$head->e_area; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3">Kota</label>
                                <label class="col-md-3">Customer</label>
                                <label class="col-md-3">Nomor Referensi</label>
                                <label class="col-md-3">Tanggal Referensi</label>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= @$head->e_city_name; ?>">
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= @$head->e_customer_name; ?>">
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= @$head->i_referensi; ?>">
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" class="form-control input-sm" readonly value="<?= @$head->d_referensi; ?>">
                                </div>

                            </div>
                            <div class="form-group row">
                                <label class="col-md-6">Keterangan</label>
                                <label class="col-md-6">Keterangan (RFID)</label>
                                <div class="col-sm-6">
                                    <textarea id="eremark" name="eremark" class="form-control" readonly><?= @$head->e_remark; ?></textarea>
                                </div>
                                <div class="col-sm-6">
                                    <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" readonly><?= @$head->e_remark_scan ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row">
                                <label class="col-md-3">Tgl Koreksi</label>
                                <label class="col-md-9">Alasan Revisi</label>
                                <div class="col-sm-3">
                                    <?php $d_koreksi = ($head->d_koreksi != null) ? date('d-m-Y', strtotime($head->d_koreksi)) : date('d-m-Y'); ?>
                                    <input type="text" name="d_koreksi" id="d_koreksi" class="form-control input-sm" value="<?= $d_koreksi ?>" readonly>
                                </div>
                                <div class="col-sm-9">
                                    <textarea readonly class="form-control input-sm" name="e_koreksi_alasan" id="e_koreksi_alasan" required><?= @$head->e_koreksi_alasan ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $head->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                                    <button type="button" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $head->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                                    <button type="button" id="approve" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                                </div>
                            </div>
                    </div>
                    <div class="col-md-12">
                    <?php
                        } else {
                            $read = "disabled";
                            echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"6\" style=\"text-align:center;\">Maaf Tidak Ada Data!</td></tr></table>";
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    $group = "";
    $no = 0;
    if ($detail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Warna</th>
                                <th class="text-center">Size</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Qty SPB</th>
                                <th class="text-center">Qty Sisa</th>
                                <th class="text-center" width="10%">Qty SJ</th>
                                <th class="text-center" width="20%;">Keterangan Koreksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($detail) {
                                $i = 0;
                                foreach ($detail as $row) {
                                    $i++; ?>
                                    <tr>
                                        <td class="text-center"><?= $i; ?>
                                            <input type="hidden" class="form-control input-sm" readonly id="baris<?= $i; ?>" name="baris<?= $i; ?>" value="<?= $i; ?>">
                                            <input type="hidden" class="form-control input-sm" readonly id="id_item_<?= $i; ?>" name="id_item_<?= $i; ?>" value="<?= $row->id; ?>">
                                        </td>
                                        <td><?= $row->i_product_base; ?>
                                            <input type="hidden" class="form-control input-sm" id="idproduct<?= $i; ?>" name="idproduct_<?= $i; ?>" value="<?= $row->id_product; ?>" readonly>
                                            <input type="hidden" class="form-control input-sm" id="iproduct<?= $i; ?>" name="iproduct_<?= $i; ?>" value="<?= $row->i_product_base; ?>" readonly>
                                        </td>
                                        <td><?= $row->e_product_basename; ?>
                                            <input type="hidden" class="form-control input-sm" id="eproduct<?= $i; ?>" name="eproduct_<?= $i; ?>" value="<?= $row->e_product_basename; ?>" readonly>
                                        </td>
                                        <td><?= $row->e_color_name; ?></td>
                                        <td><?= $row->e_size_name; ?></td>
                                        <td class="text-right"><?= $row->saldo_akhir; ?>
                                            <input type="hidden" class="form-control input-sm text-right" id="nsaldo<?= $i; ?>" name="nsaldo_<?= $i; ?>" value="<?= $row->saldo_akhir; ?>" readonly>
                                        </td>
                                        <td class="text-right"><?= $row->nquantity_permintaan; ?>
                                            <input type="hidden" class="form-control input-sm text-right" id="nquantityspb<?= $i; ?>" name="nquantityspb_<?= $i; ?>" value="<?= $row->nquantity_permintaan; ?>" readonly>
                                        </td>
                                        <td class="text-right"><?= $row->nquantity_pemenuhan; ?>
                                            <input type="hidden" class="form-control input-sm text-right" id="sisa<?= $i; ?>" name="sisa_<?= $i; ?>" value="<?= $row->nquantity_pemenuhan; ?>" readonly>
                                        </td>
                                        <td class="text-right"><?= $row->n_quantity; ?>
                                            <input type="hidden" readonly id="nquantity_old<?= $i; ?>" name="nquantity_old_<?= $i; ?>" value="<?= $row->n_quantity; ?>">
                                            <input type="hidden" class="form-control input-sm text-right" autocomplete="off" id="nquantity<?= $i; ?>" name="nquantity_<?= $i; ?>" value="<?= $row->n_quantity; ?>" onkeyup="ceksaldo(<?= $i; ?>); angkahungkul(this);">
                                        </td>
                                        <td><?= $row->e_remark; ?>
                                            <input type="hidden" class="form-control input-sm" placeholder="Alsana di koreksi" id="edesc<?= $i; ?>" name="edesc_<?= $i; ?>" value="<?= $row->e_remark; ?>">
                                            <input type="hidden" name="vprice_<?= $i; ?>" value="<?= $row->v_price; ?>">
                                            <input type="hidden" name="ndiskon1_<?= $i; ?>" value="<?= $row->n_diskon1; ?>">
                                            <input type="hidden" name="ndiskon2_<?= $i; ?>" value="<?= $row->n_diskon2; ?>">
                                            <input type="hidden" name="ndiskon3_<?= $i; ?>" value="<?= $row->n_diskon3; ?>">
                                            <input type="hidden" name="vdiskonplus_<?= $i; ?>" value="<?= $row->v_diskon_tambahan; ?>">
                                            <input type="hidden" name="f_jasa_<?= $i; ?>" value="<?= $row->f_jasa; ?>" id="f_jasa<?= $i ?>">
                                        </td>
                                    </tr>
                                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    function ceksaldo(i) {
        /** ketentuan barang jasa
         * jika produk termasuk jasa/f_jasa = TRUE maka tidak cek stok, validasi nya hanya quantity SPB
         */
        let isJasa = $('#f_jasa' + i).val() ?? 'f';
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Permintaan = ' + $('#sisa' + i).val() + '!!!', 'error');
            set_qty(i);
        } else {
            if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#nsaldo' + i).val()) &&
                (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f')
            ) {
                swal('Maaf :(', 'Quantity Pemenuhan = ' + $('#nquantity' + i).val() + ' tidak boleh lebih dari Quantity Saldo = ' + $('#nsaldo' + i).val() + '!!!', 'error');
                set_qty(i);
            }
        }
    }

    function set_qty(i) {
        if (parseFloat($('#nsaldo' + i).val()) >= parseFloat($('#sisa' + i).val())) {
            $('#nquantity' + i).val($('#sisa' + i).val());
        } else if (parseFloat($('#nsaldo' + i).val()) < parseFloat($('#sisa' + i).val())) {
            $('#nquantity' + i).val($('#nsaldo' + i).val());
        } else {
            $('#nquantity' + i).val(0);
        }
    }


    $(document).ready(function() {

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });


        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#approve').click(function(event) {
            event.preventDefault(); // cegah default dulu

            var valid = true;
            var pesanError = "";
            let isJasa = $('#f_jasa').val() ?? 'f';

            // reset warna baris dulu
            $("#tabledatay tbody tr").css("background-color", "");

            if (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f') {
                $("#tabledatay tbody tr").each(function(index, tr) {
                    var i = index + 1;
                    var order = parseFloat($("#nquantityspb" + i).val()) || 0;
                    var stock = parseFloat($("#nsaldo" + i).val()) || 0;
                    var realisasi = parseFloat($("#nquantity" + i).val()) || 0;

                    // Aturan validasi
                    if (stock < order) {
                        if (realisasi > stock) {
                            valid = false;
                            pesanError = "Qty Realisasi baris " + i + " tidak boleh lebih besar dari Stok (" + stock + ")";
                            $(tr).css("background-color", "#f8d7da"); // merah muda
                        }
                    } else {
                        if (realisasi > order) {
                            valid = false;
                            pesanError = "Qty Realisasi baris " + i + " tidak boleh lebih besar dari Order (" + order + ")";
                            $(tr).css("background-color", "#f8d7da");
                        }
                    }
                });

                if (!valid) {
                    swal("Validasi Gagal!", pesanError, "error");
                    return false;
                }
            }
            statuschange_khusus('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto; ?>');
        });

    });
</script>