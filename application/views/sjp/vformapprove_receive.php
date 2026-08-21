    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp;<?= $title ?> - Terima Barang
                    <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Area</label>
                            <div class="col-sm-3">
                                <select name="ibagian" disabled required="" id="ibagian" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian ? 'selected' : '') ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="hidden" name="isjpold" id="isjpold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="isjp" id="isjp" required="" readonly="" autocomplete="off" onkeyup="gede(this);" value="<?= $data->i_document; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <!-- <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span> -->
                                </div>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" required="" name="ddocument" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data->d_document)); ?>" readonly>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="earea" name="earea" class="form-control input-sm" value="<?= $data->e_area ?>" readonly>
                                <input type="hidden" id="iarea" name="iarea" class="form-control input-sm" value="<?= $data->id_area ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-2">Tanggal Referensi</label>
                            <label class="col-md-3">Bagian Penerima</label>
                            <label class="col-md-4">Keterangan</label>
                            <div class="col-sm-3">
                                <input type="text" id="idokreferensi" name="idokreferensi" class="form-control input-sm" value="<?= $data->i_referensi ?>" readonly>
                                <input type="hidden" id="ireferensi" name="ireferensi" class="form-control input-sm" value="<?= $data->id_document_reff ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_referensi ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly name="ibagianreceive" id="ibagianreceive" class="form-control input-sm" value="<?= $data->ebagian_reff ?>">
                            </div>
                            <div class="col-sm-4">
                                <textarea id="eremark" name="eremark" readonly class="form-control" placeholder="Isi Keterangan Jika Ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Total Harga</label>
                                <input type="text" readonly name="totalharga" id="totalharga" class="form-control input-sm" value="<?= number_format($data->v_total_harga) ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Total Harga Terima</label>
                                <input type="text" readonly name="totalhargareceive" id="totalhargareceive" class="form-control input-sm" value="<?= number_format($data->v_total_harga_receive) ?>">
                            </div>
                            <div class="col-sm-6">
                                <label>Keterangan (RFID)</label>
                                <textarea id="e_remark_scan" name="e_remark_scan" readonly class="form-control" placeholder="Informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-offset-3 col-sm-12">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange_receive('<?= $folder . "','" . $data->id; ?>','15','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-5">
                <h3 class="box-title m-b-0">Detail Barang</h3>
                <div class="m-b-0">
                </div>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center" width="8%;">Kode</th>
                                <th class="text-center" width="30%;">Nama Barang</th>
                                <th class="text-center" width="8%;">Warna</th>
                                <th class="text-center" width="8%;">Size</th>
                                <th class="text-right" width="8%;">Jml Acc</th>
                                <th class="text-right" width="8%;">Jml Stock</th>
                                <th class="text-right" width="8%;">Jml Kirim</th>
                                <th class="text-center" width="20%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $key) {
                                    $i++; ?>
                                    <tr class="tr<?= $i; ?>">
                                        <td class="text-center no">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td colspan="4">
                                            <input type="hidden" readonly name="idproduct[]" id="idproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->id_product ?>">
                                            <input type="hidden" readonly name="iditem[]" id="iditem<?= $i ?>" class="form-control input-sm" value="<?= $key->iditem ?>">
                                            <input type="text" readonly name="iproduct[]" id="iproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename. ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>">
                                        </td>
                                        <td><input type="text" id="ndeliverref<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="ndeliverref[]" value="<?= $key->nquantity_permintaan; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vprice[]" id="vprice<?= $i ?>" value="<?= number_format($key->v_price); ?>"></td>
                                        <td><input type="text" id="n_saldo_akhir<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="n_saldo_akhir[]" value="<?= $key->n_saldo_akhir ?>"></td>
                                        <td><input type="text" readonly class="form-control input-sm text-right" name="ndeliver[]" id="ndeliver<?= $i ?>" value="<?= $key->n_quantity ?>" onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)"/></td>
                                        <td><input type="text" readonly class="form-control input-sm" name="eremarkitem[]" id="eremarkitem<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
                                    </tr>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
<script>
    $(document).ready(function() {
        fixedtable($('#tabledatax'));
        $('.select2').select2();
        showCalendar('.date');

        $("#submit").on('click', function() {
            ada = false;
            for (var i = 1; i <= $('#jml').val(); i++) {
                if (parseInt($('#nquantity' + i).val()) > parseInt($('#sisa' + i).val())) {
                    swal('Dokumen Referensi sudah pernah dibuat, silahkan dicek kembali');
                    ada = true;
                    return false;
                }
            }
            if (!ada) {
                for (var i = 1; i <= $('#jml').val(); i++) {
                    if (parseInt($('#sisab' + i).val()) > 0) {
                        cek = true;
                    } else {
                        cek = false;
                    }
                }
                swal({
                    title: "Simpan Dokumen!",
                    text: " Apakah Anda Yakin?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    cancelButtonText: "Tidak!",
                    confirmButtonText: "Ya!",
                    closeOnConfirm: false,
                    closeOnCancel: false
                }, function(isConfirm) {
                    if (isConfirm) {
                        statuschange_receive('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                    } else {
                        return false;
                    }
                });
            } else {
                return false;
            }
        });
    });


function statuschange_receive(folder, id, istatus, dfrom, dto, statusparam) {
    if (id == '' || id == null) {
        swal("Maaf", "Data gagal diupdate :(", "error");
        return false;
    } else {
        if (istatus == '2') {
            teks = 'Dokumen Terkirim ke Atasan :)';
        } else if (istatus == '3') {
            teks = 'Change Request Dokumen :)';
        } else if (istatus == '4') {
            teks = 'Dokumen Telah Ditolak :)';
        } else if (istatus == '5') {
            teks = 'Dokumen Berhasil Dihapus :)';
        } else if (istatus == '6') {
            teks = 'Dokumen Telah Diapprove :)';
        } else if (istatus == '7') {
            teks = 'Dokumen Telah Dicancel :)';
        } else if (istatus == '9') {
            teks = 'Dokumen Telah Dibatalkan :)';
        } else if (istatus == '11') {
            teks = 'Dokumen Telah Terkirim :)';
        } else {
            teks = 'Dokumen Berhasil Diupdate :)';
        }

        if (istatus == '2') {
            teksx = 'Dokumen Gagal Dikirim ke Atasan :(';
        } else if (istatus == '3') {
            teksx = 'Gagal Change Request Dokumen :(';
        } else if (istatus == '4') {
            teksx = 'Dokumen Gagal Ditolak :(';
        } else if (istatus == '5') {
            teksx = 'Dokumen Gagal Dihapus :(';
        } else if (istatus == '6') {
            teksx = 'Dokumen Gagal Diapprove :(';
        } else if (istatus == '7') {
            teksx = 'Dokumen Gagal Dicancel :(';
        } else if (istatus == '9') {
            teksx = 'Dokumen Gagal Dibatalkan :(';
        } else if (istatus == '11') {
            teksx = 'Dokumen Gagal Terkirim :(';
        } else {
            teksx = 'Dokumen Gagal Diupdate :(';
        }

        // need confirmation user
        let needConfirmationUser = false;
        if (istatus == '6' || istatus == '5' || istatus == '9' || istatus == '4') {
            needConfirmationUser = true;
        }

        if (needConfirmationUser) {
            let _type = '';
            switch (istatus) {
                case '6': _type = 'Approve'; break;

                case '5': _type = 'Hapus'; break;

                case '9': _type = 'Batal'; break;

                case '4': _type = 'Reject'; break;

                default: break;
            }

            swal({
                title: "Konfirmasi "+_type,
                text: "Perbarui status dokumen?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ya",
                cancelButtonText: "Tidak",
                closeOnConfirm: false,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        type: "post",
                        data: {
                            'id': id,
                            'istatus': istatus,
                        },
                        url: folder + '/cform/changestatus_receive',
                        dataType: "json",
                        success: function(data) {
                            if (data == true) {
                                swal({
                                    title: "Berhasil!",
                                    text: teks,
                                    /*timer: 3000,*/
                                    showConfirmButton: true,
                                    type: "success",
                                }, function() {
                                    show(folder + '/cform/index/' + dfrom + '/' + dto + '/' + statusparam, '#main');
                                });
                            } else {
                                swal({
                                    title: "Maaf!",
                                    text: teksx,
                                    showConfirmButton: true,
                                    type: "error",
                                }, function() {
                                    show(folder + '/cform/index/' + dfrom + '/' + dto + '/' + statusparam, '#main');
                                });
                            }
                        },
                        error: function() {
                            swal({
                                title: "Maaf!",
                                text: teksx,
                                showConfirmButton: true,
                                type: "error",
                            }, function() {
                                show(folder + '/cform/index/' + dfrom + '/' + dto + '/' + statusparam, '#main');
                            });
                        }
                    });
                }
            });
            
            return false;
        }   

        // no need confirmation user, status draft, change request, wait approval
        $.ajax({
            type: "post",
            data: {
                'id': id,
                'istatus': istatus,
            },
            url: folder + '/cform/changestatus_receive',
            dataType: "json",
            success: function(data) {
                if (data == true) {
                    swal({
                        title: "Berhasil!",
                        text: teks,
                        /*timer: 3000,*/
                        showConfirmButton: true,
                        type: "success",
                    }, function() {
                        show(folder + '/cform/index/' + dfrom + '/' + dto + '/' + statusparam, '#main');
                    });
                } else {
                    swal({
                        title: "Maaf!",
                        text: teksx,
                        showConfirmButton: true,
                        type: "error",
                    }, function() {
                        show(folder + '/cform/index/' + dfrom + '/' + dto + '/' + statusparam, '#main');
                    });
                }
            },
            error: function() {
                swal({
                    title: "Maaf!",
                    text: teksx,
                    showConfirmButton: true,
                    type: "error",
                }, function() {
                    show(folder + '/cform/index/' + dfrom + '/' + dto + '/' + statusparam, '#main');
                });
            }
        });
    }
}    
</script>