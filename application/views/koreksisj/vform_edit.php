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
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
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
                                    <textarea class="form-control input-sm" name="e_koreksi_alasan" id="e_koreksi_alasan" placeholder="Tidak boleh kosong!" required><?= @$head->e_koreksi_alasan ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <?php if ($head->i_status == '1' || $head->i_status == '17') { ?>
                                        <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                        <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <?php } else { ?>
                                        <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                    <?php } ?>
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-lg fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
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
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
                                        <td>
                                            <input type="hidden" readonly id="nquantity_old<?= $i; ?>" name="nquantity_old_<?= $i; ?>" value="<?= $row->n_quantity; ?>">
                                            <input type="text" class="form-control input-sm text-right" autocomplete="off" id="nquantity<?= $i; ?>" name="nquantity_<?= $i; ?>" value="<?= $row->n_quantity; ?>" onkeyup="ceksaldo(<?= $i; ?>); angkahungkul(this);">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm" placeholder="Alsana di koreksi" id="edesc<?= $i; ?>" name="edesc_<?= $i; ?>" value="<?= $row->e_remark; ?>">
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
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });


        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#submit").off('click').on('click', function(event) {
            // Ambil jml dari elemen terakhir, jaga kalau ada duplikat #jml
            let jml = parseInt($('[id="jml"]').last().val()) || 0;
            // cek alasan koreksi dulu (id sesuai yang kamu pakai)
            let alasan = $('#e_koreksi_alasan').val() ? $('#e_koreksi_alasan').val().trim() : '';
            if (alasan === '') {
                swal('Maaf :(', 'Alasan revisi wajib diisi!', 'error');
                setTimeout(() => {
                    $('#e_koreksi_alasan').focus();
                }, 500);
                return false;
            }

            if ($('#id').val() != '' && $('#id').val() != null) {
                if (jml === 0) {
                    swal('Isi item minimal 1!');
                    return false;
                } else {
                    // loop setiap baris dari 1..jml
                    for (let i = 1; i <= jml; i++) {
                        // jika elemen tidak ada (misal baris terhapus), lanjut
                        if ($('#nquantity' + i).length === 0 || $('#nquantity_old' + i).length === 0) continue;

                        // ambil value, hapus pemisah ribuan seperti '.' atau ',' sebelum parse
                        let rawNew = String($('#nquantity' + i).val() || '').replace(/\./g, '').replace(/,/g, '.').trim();
                        let rawOld = String($('#nquantity_old' + i).val() || '').replace(/\./g, '').replace(/,/g, '.').trim();

                        let qtyNew = rawNew === '' ? 0 : parseFloat(rawNew);
                        let qtyOld = rawOld === '' ? 0 : parseFloat(rawOld);

                        if (isNaN(qtyNew)) qtyNew = 0;
                        if (isNaN(qtyOld)) qtyOld = 0;

                        // gunakan toleransi kecil untuk perbandingan float
                        if (Math.abs(qtyNew - qtyOld) > 0.000001) {
                            // perubahan terjadi, cek keterangan
                            let descEl = $('#edesc' + i);
                            let desc = descEl.length ? String(descEl.val() || '').trim() : '';

                            if (desc === '') {
                                swal('Maaf :(', 'Baris ke-' + i + ': Keterangan koreksi wajib diisi karena quantity berubah!', 'error');
                                // beri fokus ke input keterangan baris yg bermasalah
                                setTimeout(function() {
                                    if (descEl.length) descEl.focus();
                                }, 500);
                                return false;
                            }
                        }
                    } // end for

                    // semua valid: konfirmasi dan ajax
                    swal({
                        title: "Update Data Ini?",
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#20B2AA",
                        confirmButtonText: "Ya, Update!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/update/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                    $("input, select, textarea").attr("disabled", true);
                                    $("#submit, #addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                } else {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                                }
                            },
                            error: function() {
                                swal("Maaf", "Data Gagal Diupdate :(", "error");
                            }
                        });
                    });
                }
            } else {
                swal('Data Header Masih Ada yang Kosong!');
                return false;
            }
        });


    });
</script>