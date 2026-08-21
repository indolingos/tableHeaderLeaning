<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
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
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-4">Bagian Pembuat</label>
                        <label class="col-md-4">Nomor Dokumen</label>
                        <label class="col-md-4">Tanggal Dokumen</label>
                        <div class="col-sm-4">
                            <input type="hidden" name="ibagian" class="form-control input-sm" value="<?= $data->i_bagian; ?>" readonly>
                            <select id="ibagian" class="form-control select2" disabled>
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select>
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $data->id; ?>">
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="idocument" id="idocument" readonly="" autocomplete="off" placeholder="BONM-2010-000001" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" value="<?= $data->d_document; ?>" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Pengirim</label>
                        <label class="col-md-4">Nomor Referensi</label>
                        <label class="col-md-4">Tanggal Referensi</label>
                        <div class="col-sm-4">
                            <select name="ipengirim" id="ipengirim" class="form-control select2" disabled>
                                <option value="<?= $data->i_bagian_pengirim; ?>"><?= $data->e_bagian_pengirim; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" id="i_keluar_jahit" name="i_keluar_jahit" value="<?= $data->i_reff; ?>">
                            <select name="ireff" id="ireff" class="form-control select2" disabled>
                                <option value="<?= $data->id_reff; ?>"><?= $data->i_reff; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" id="jreferensi" name="jreferensi" value="<?= $data->id_jenis_barang_keluar; ?>">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_reff; ?>" required="" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Keterangan</label>
                        <label class="col-md-4">No SJ Supplier</label>
                        <label class="col-md-4">Keterangan (RFID)</label>
                        <div class="col-sm-4">
                            <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="i_sj_supplier" name="i_sj_supplier" class="form-control input-sm" value="<?= $data->i_sj_supplier ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" readonly><?= @$data->e_remark_scan; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-2">
                            <button type="button" id="generateButton" class="btn btn-success btn-block btn-sm"><i class="fa fa-arrow-circle-right"></i>&nbsp;&nbsp;Generate</button>&nbsp;
                        </div>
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
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center" width="8%;">Kode Barang</th>
                        <th class="text-center" width="30%;">Nama Barang</th>
                        <th class="text-center" width="6%;">Warna</th>
                        <th class="text-center" width="6%;">Size</th>
                        <th class="text-center" width="6%;">QTY Kirim</th>
                        <th class="text-center" width="6%;" hidden>Quantity Sisa</th>
                        <th class="text-center" width="6%;">QTY Terima</th>
                        <th class="text-center" width="7%;">QTY Sudah <br> Generate</th>
                        <th class="text-center" width="7%;">QTY Belum <br> Generate</th>
                        <th class="text-center" width="3%;">Marker</th>
                        <th class="text-center" width="15%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($datadetail) {
                        $i = 0;
                        $lastproduct = '';
                        foreach ($datadetail as $row) {
                            $i++;
                    ?>
                            <tr>
                                <td class="text-center"><?= $i; ?>
                                    <input type="hidden" class="form-control" readonly id="baris<?= $i; ?>" name="baris[]" value="<?= $i; ?>">
                                    <input type="hidden" class="form-control" readonly id="id_item<?= $i; ?>" name="id_item[]" value="<?= $row->id; ?>">
                                </td>
                                <td>
                                    <input type="hidden" class="form-control" id="idproduct<?= $i; ?>" name="idproduct[]" value="<?= $row->id_product; ?>" readonly>
                                    <input type="text" class="form-control input-sm" id="iproduct<?= $i; ?>" name="iproduct[]" value="<?= $row->i_product_base; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm" id="eproduct<?= $i; ?>" name="eproduct[]" value="<?= $row->e_product_basename; ?>" readonly>
                                </td>
                                <td>
                                    <input type="hidden" id="idcolor<?= $i; ?>" name="idcolor[]" value="<?= $row->id_color; ?>" readonly>
                                    <input type="hidden" id="icolor<?= $i; ?>" name="icolor[]" value="<?= $row->i_color; ?>" readonly>
                                    <input type="text" class="form-control input-sm" id="ecolorname<?= $i; ?>" name="ecolorname[]" value="<?= $row->e_color_name; ?>" readonly>
                                </td>
                                <td><input type="text" class="form-control input-sm" id="e_size_remark<?= $i; ?>" name="e_size_remark[]" value="<?= $row->e_size_remark; ?>" readonly></td>
                                <td>
                                    <input type="text" class="form-control input-sm text-right" id="nquantityjht<?= $i; ?>" name="nquantityjht[]" value="<?= $row->n_quantity_jahit; ?>" readonly>
                                </td>
                                <td hidden>
                                    <input type="text" class="form-control input-sm text-right" id="nquantitysisa<?= $i; ?>" name="nquantitysisa[]" value="<?= $row->n_sisa; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm text-right inputitem" id="nquantitymasuk<?= $i; ?>" name="nquantitymasuk[]" value="<?= $row->n_quantity_masuk; ?>" readonly onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}'>
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm text-right inputitem" id="qty_sudah_generate<?= $i; ?>" name="qty_sudah_generate[]" value="<?= $row->n_quantity_memo; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm text-right inputitem" id="qty_generate<?= $i; ?>" name="qty_generate[]" value="0" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="validasi(<?= $i; ?>);">
                                </td>
                                <td>
                                    <select name="id_marker[]" id="id_marker<?= $i; ?>" class="form-control input-sm select2"></select>
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm" id="edesc<?= $i; ?>" name="edesc[]" value="<?= $row->e_remark; ?>" readonly>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
            </table>
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2();

        $("#tabledatax tbody tr").each(function(index) {

            let i = index + 1;
            $('#id_marker' + i).select2({
                placeholder: 'Pilih Marker',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/getMarker/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            idproduct: $('#idproduct' + i).val()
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

        });
    });

    function validasi(i) {
        let qtyGenerate = parseFloat($('#qty_generate' + i).val()) || 0;
        let qtyMasuk = parseFloat($('#nquantitymasuk' + i).val()) || 0;
        let qtySudahGenerate = parseFloat($('#qty_sudah_generate' + i).val()) || 0;

        let maxQty = qtyMasuk - qtySudahGenerate;

        if (qtyGenerate > maxQty) {
            swal("Qty Generate tidak boleh melebihi sisa quantity (" + maxQty + ")!");
            $('#qty_generate' + i).val(maxQty);
        }
    }

    $('#generateButton').on('click', function() {
        generateData('<?= $folder; ?>', '<?= $dfrom . "','" . $dto; ?>');
    });

    // let processingSubmit = true;
    // function generateData(folder, dfrom, dto) {

    //     if (!processingSubmit) {
    //         alert("Permintaan sedang diproses, mohon tunggu...");
    //         return;
    //     }

    //     let jml = $('#jml').val();
    //     let isValid = true;

    //     for (let i = 1; i <= jml; i++) {
    //         let qtyGenerate = parseFloat($('#qty_generate' + i).val()) || 0;
    //         let idMarker = $('#id_marker' + i).val();

    //         if (qtyGenerate > 0 && (idMarker == null || idMarker == '')) {
    //             swal("Marker baris ke-" + i + " Harus Dipilih!!");
    //             $('#id_marker' + i).focus();
    //             isValid = false;
    //             break;
    //         }
    //     }

    //     if (!isValid) {
    //         processingSubmit = true; 
    //         return;
    //     }

    //     swal({
    //         title: "Konfirmasi",
    //         text: "Kuantitas Yang Sudah Digenerate Tidak Dapat Di Generate Kembali, Pastikan Product Yang Akan Di Generate Sudah Memiliki Marker!!",
    //         type: "warning",
    //         showCancelButton: true,
    //         confirmButtonColor: "#DD6B55",
    //         confirmButtonText: "Ya",
    //         cancelButtonText: "Tidak",
    //         closeOnConfirm: false,
    //         closeOnCancel: true
    //     }, function(isConfirm) {
    //         if (isConfirm) {
    //             processingSubmit = false;

    //             let formData = $('form').serialize(); 

    //             $.ajax({
    //                 type: "post",
    //                 data: formData,
    //                 url: folder + '/cform/act_generate',
    //                 dataType: "json",
    //                 success: function(data) {
    //                     console.log(data);
    //                     if (data.status == true) {
    //                         swal({
    //                             title: "Berhasil!",
    //                             text: data.message,
    //                             showConfirmButton: true,
    //                             type: "success",
    //                         }, function() {
    //                             show(folder + '/cform/index/' + dfrom + '/' + dto + '/', '#main');
    //                         });
    //                     } else {
    //                         swal({
    //                             title: "Maaf!",
    //                             text: data.message,
    //                             showConfirmButton: true,
    //                             type: "error",
    //                         }, function() {
    //                             show(folder + '/cform/index/' + dfrom + '/' + dto + '/', '#main');
    //                         });
    //                     }
    //                     setTimeout(function() {
    //                         processingSubmit = true;
    //                     }, 1000);
    //                 },
    //                 error: function() {
    //                     swal({
    //                         title: "Maaf!",
    //                         text: data.message,
    //                         showConfirmButton: true,
    //                         type: "error",
    //                     }, function() {
    //                         show(folder + '/cform/index/' + dfrom + '/' + dto + '/', '#main');
    //                     });
    //                     setTimeout(function() {
    //                         processingSubmit = true;
    //                     }, 1000);
    //                 }
    //             });
    //         } else {
    //             processingSubmit = true;
    //         }
    //     });
    // }

    let processingSubmit = true;

    function generateData(folder, dfrom, dto) {
        if (!processingSubmit) {
            alert("Permintaan sedang diproses, mohon tunggu...");
            return;
        }

        let jml = $('#jml').val();
        let isValid = true;

        for (let i = 1; i <= jml; i++) {
            let qtyGenerate = parseFloat($('#qty_generate' + i).val()) || 0;
            let idMarker = $('#id_marker' + i).val();

            if (qtyGenerate > 0 && (idMarker == null || idMarker == '')) {
                swal("Marker baris ke-" + i + " Harus Dipilih!!");
                $('#id_marker' + i).focus();
                isValid = false;
                break;
            }
        }

        if (!isValid) {
            processingSubmit = true;
            return;
        }

        swal({
            title: "Konfirmasi",
            text: "Kuantitas Yang Sudah Digenerate Tidak Dapat Di Generate Kembali, Pastikan Product Yang Akan Di Generate Sudah Memiliki Marker!!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
            closeOnConfirm: false,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm) {

                if (!processingSubmit) return;
                processingSubmit = false;

                swal({
                    title: "Sedang memproses...",
                    text: "Mohon tunggu sebentar",
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                let formData = $('form').serialize();

                $.ajax({
                    type: "post",
                    data: formData,
                    url: folder + '/cform/act_generate',
                    dataType: "json",
                    success: function(data) {
                        if (data.status == true) {
                            swal({
                                title: "Berhasil!",
                                text: data.message,
                                type: "success",
                                showConfirmButton: true,
                            }, function() {
                                show(folder + '/cform/index/' + dfrom + '/' + dto + '/', '#main');
                            });
                        } else {
                            swal({
                                title: "Maaf!",
                                text: data.message,
                                type: "error",
                                showConfirmButton: true,
                            }, function() {
                                show(folder + '/cform/index/' + dfrom + '/' + dto + '/', '#main');
                            });
                        }
                        processingSubmit = true; // reset setelah selesai
                    },
                    error: function() {
                        swal({
                            title: "Maaf!",
                            text: "Terjadi kesalahan koneksi.",
                            type: "error",
                            showConfirmButton: true,
                        }, function() {
                            show(folder + '/cform/index/' + dfrom + '/' + dto + '/', '#main');
                        });
                        processingSubmit = true; // reset setelah selesai
                    }
                });

            } else {
                processingSubmit = true;
            }
        });
    }
</script>