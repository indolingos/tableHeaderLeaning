<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover
    {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover
    {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before
    {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover, .knobs, .layer
    {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button
    {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r, .button.r .layer
    {
        border-radius: 100px;
    }

    .button.b2
    {
        border-radius: 2px;
    }

    .checkbox
    {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs
    {
        z-index: 2;
    }

    .layer
    {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before, #button-10 .knobs:after, #button-10 .knobs span
    {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before
    {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after
    {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span
    {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked + .knobs span
    {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked + .knobs:before
    {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked + .knobs:after
    {
        color: #fff;
    }

    #button-10 .checkbox:checked ~ .layer
    {
        background-color: #fcebeb;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title . ' - Terima Barang' ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>
                            <div class="col-sm-4">
                                <input type="text" readonly class="form-control input-sm" name="ibagian" id="ibagian" value="<?= $data->e_bagian_name; ?>">
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                            </div>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="idocumentold" id="i_spmbold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= formatdmY($data->d_document); ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Area</label>
                                <input type="text" name="iarea" readonly id="iarea" value="<?= $data->e_area ?>" class="form-control input-sm select2" required="">
                            </div>
                            <div class="col-sm-3">
                                <label>Bagian Penerima</label>
                                <input type="text" readonly name="ebagianreceive" id="ebagianreceive" class="form-control input-sm" value="<?= $data->e_bagian_name_receive ?>">
                                <input type="hidden" readonly name="ibagianreceive" id="ibagianreceive" class="form-control input-sm" value="<?= $data->id_bagian_receive ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" readonly class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan (RFID)</label>
                                <textarea id="e_remark_scan" name="e_remark_scan" readonly class="form-control" placeholder="Informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto."/".$istatus;?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange_receive('<?= $folder."','".$id;?>','15','<?= $dfrom."','".$dto."','".$istatus;?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange_receive('<?= $folder."','".$id;?>','6','<?= $dfrom."','".$dto."','".$istatus;?>');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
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
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <!-- <th class="text-center" width="30%;">Barang</th> -->
                                <th class="text-center">Qty</th>
                                <th class="text-center">Saldo Akhir Cabang</th>
                                <th class="text-center">Qty Acc</th>
                                <th class="text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $key) {
                                    $i++; ?>
                                    <tr class="tr<?= $i; ?>">
                                        <td rowspan="2" class="text-center no">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td colspan="4">
                                            <input type="text" readonly name="iproduct<?= $i ?>" id="iproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename. ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>">
                                            <input type="hidden" value="<?= $key->i_product_base ?>" name="i_product_base<?= $i ?>" id="i_product_base<?= $i ?>">
                                            <input type="hidden" value="<?= $key->id ?>" name="id_item<?= $i ?>" id="id_item<?= $i ?>">
                                        </td>
                                    </tr>
                                    <tr class="tr<?= $i; ?>">
                                        <td><input type="text" id="n_saldo_akhir<?= $i; ?>" readonly class="form-control text-right input-sm" autocomplete="off" name="n_saldo_akhir<?= $i; ?>" value="<?= $key->n_saldo_akhir_cabang ?>"></td>
                                        <td><input type="text" id="nquantity<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" value="<?= $key->n_retur; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vharga<?= $i ?>" id="vharga<?= $i ?>" value="<?= number_format($key->v_price); ?>"></td>
                                        <td><input type="text" class="form-control input-sm text-right" name="nquantityacc<?= $i ?>" id="nquantityacc<?= $i ?>" value="<?= $key->n_retur ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);cek(this, <?= $i ?>)"/></td>
                                        <td><input type="text" readonly class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>


<script type="text/javascript">
    function cek(e, i) {
        if(parseInt($(e).val()) > parseInt($(`#nquantity${i}`).val())) {
            swal('Maaf :(','Quantity Acc '+$('#i_product_base'+i).val()+' Tidak Boleh lebih dari '+$('#nquantity'+i).val()+' !','error');
            $(e).val($(`#nquantity${i}`).val());
        }
    }

    function cek2(e, i) {
        if(parseInt($(e).val()) > parseInt($(`#nquantityacc${i}`).val()) || parseInt($(e).val()) > parseInt($(`#n_saldo_akhir${i}`).val())) {
            swal('Maaf :(','Quantity Pemenuhan '+$('#i_product_base'+i).val()+' Tidak Boleh lebih dari Quantity Acc : '+$('#nquantity'+i).val()+' dan Saldo Akhir : '+ $(`#n_saldo_akhir${i}`).val() +' !','error');
            $(e).val($(`#nquantity${i}`).val());
        }
    }

    function approve() {
        var data = [];
        let data_item = [];
        for (var i = 1; i <= $('#jml').val(); i++) { 
            data_item = [
                ...data_item,
                {
                    id: $(`#id`).val(),
                    id_item: $(`#id_item${i}`).val(),
                    nacc: $(`#nquantityacc${i}`).val(),
                    ndeliver: $(`#ndeliver${i}`).val(),
                }
            ];
            if (parseInt($('#nquantityacc'+i).val()) > parseInt($('#nquantity'+i).val())) {
                swal('Maaf :(','Quantity Acc '+$('#i_product_base'+i).val()+' Tidak Boleh lebih dari '+$('#nquantity'+i).val()+' !','error');
                data.push("lebih");
                //return false;
            } else {
                data.push("oke");
            }
            // if(parseInt($(`#nquantityacc${i}`).val()) == 0) {
            //     swal('Maaf :(','Quantity Acc harus lebih dari 0','error');
            //     data.push("lebih");
            // }
        }

        //console.log(data.includes("lebih"));
        <?php /*
        if (data.includes("lebih") == false) {
          statuschangespmb('<?= $folder."','".$id;?>','6','<?= $dfrom."','".$dto."','".$istatus;?>',data_item);
        }       
        */ ?>   
    }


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