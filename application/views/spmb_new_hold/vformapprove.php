<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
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

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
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

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Area</label>
                            <div class="col-sm-3">
                                <input type="text" readonly class="form-control input-sm" name="ibagian" id="ibagian" value="<?= $data->e_bagian_name; ?>">
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="idocumentold" id="i_spmbold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                            </div>
                            <div class="col-sm-4">
                                <input type="text" readonly class="form-control input-sm" name="iarea" id="iarea" value="<?= $data->e_area ?>">

                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Nomor Rekap</label>
                                <input type="text" readonly class="form-control input-sm" name="id_rekap" id="id_rekap" value="<?= $data->i_document_rekap ?>">
                            </div>
                            <div class="col-sm-6">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" readonly name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                            <div class="col-sm-3">
                                <label>Retur</label>
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                            <input type="checkbox" class="checkbox" disabled name="f_retur" <?= $data->f_retur == 't' ? 'checked' : '' ?>>
                                            <div class="knobs">
                                                <span>Tidak</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <span class="note">*Ceklis retur jika barang retur akan dijadikan stok cabang</span>
                            </div>
                        </div>
                        <?php
                        /** Tampilkan input keterangan approve untuk level manager dan WAJIB diisi */
                        if ($this->level == '5') { ?>
                            <div class="form-group row e_remark_approve_wrapper">
                                <div class="col-sm-6">
                                    <label>Keterangan Approve</label>
                                    <textarea id="e_remark_approve" name="e_remark_approve" class="form-control" placeholder="Wajid Diisi Oleh Manager" required></textarea>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="approve();"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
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
                                <th class="text-center" width="45%;">Barang</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">
                                    <?php // ($data->i_approve_urutan == 2) ? 'Saldo Akhir Pusat' : 'Saldo Akhir Cabang' 
                                    ?>
                                    Saldo Akhir
                                </th>
                                <th class="text-center">Qty Acc</th>
                                <?php /*
                                <?php if($data->i_approve_urutan == 2) { ?>
                                    <th class="text-center">Qty Pemenuhan</th>
                                <?php } ?>
                                */ ?>
                                <th class="text-center">Keterangan</th>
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
                                        <td>
                                            <input type="text" readonly name="iproduct<?= $i ?>" id="iproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>">
                                            <input type="hidden" value="<?= $key->i_product_base ?>" name="i_product_base<?= $i ?>" id="i_product_base<?= $i ?>">
                                            <input type="hidden" value="<?= $key->id ?>" name="id_item<?= $i ?>" id="id_item<?= $i ?>">
                                        </td>
                                        <td><input type="text" id="nquantity<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" value="<?= $key->n_quantity; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vharga<?= $i ?>" id="vharga<?= $i ?>" value="<?= number_format($key->v_price); ?>"></td>
                                        <td><input type="text" id="n_saldo_akhir<?= $i; ?>" readonly class="form-control text-right input-sm inputitem" autocomplete="off" name="n_saldo_akhir<?= $i; ?>" value="<?= ($data->i_approve_urutan == 3) ? $key->n_saldo_akhir : $key->n_saldo_akhir_cabang; ?>"></td>
                                        <td><input type="text" class="form-control input-sm text-right" name="nquantityacc<?= $i ?>" id="nquantityacc<?= $i ?>" <?= ($data->i_approve_urutan == '1') ? '' : 'readonly' ?> value="<?= $key->n_acc ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);cek(this, <?= $i ?>)" /></td>
                                        <?php if ($data->i_approve_urutan == 2) { ?>
                                            <td><input type="text" class="form-control input-sm text-right" name="ndeliver<?= $i ?>" id="ndeliver<?= $i ?>" value="<?= ($key->n_saldo_akhir > $key->n_acc) ? $key->n_acc : $key->n_saldo_akhir ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)" /></td>
                                        <?php } ?>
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
        if (parseInt($(e).val()) > parseInt($(`#nquantity${i}`).val())) {
            swal('Maaf :(', 'Quantity Acc ' + $('#i_product_base' + i).val() + ' Tidak Boleh lebih dari ' + $('#nquantity' + i).val() + ' !', 'error');
            $(e).val($(`#nquantity${i}`).val());
        }
    }

    function cek2(e, i) {
        if (parseInt($(e).val()) > parseInt($(`#nquantityacc${i}`).val()) /*  || parseInt($(e).val()) > parseInt($(`#n_saldo_akhir${i}`).val()) */ ) {
            swal('Maaf :(', 'Quantity Pemenuhan ' + $('#i_product_base' + i).val() + ' Tidak Boleh lebih dari Quantity Acc : ' + $('#nquantity' + i).val() + /* ' dan Saldo Akhir : '+ $(`#n_saldo_akhir${i}`).val() + */ ' !', 'error');
            $(e).val($(`#nquantityacc${i}`).val() /* (parseFloat($(`#n_saldo_akhir${i}`).val()) > parseFloat($(`#nquantityacc${i}`).val())) ? $(`#nquantityacc${i}`).val() : $(`#n_saldo_akhir${i}`).val() */ );
        }
    }

    function approve() {
        /** validasi input keterangan oleh manager */
        const eRemarkApprove = $('#e_remark_approve');
        if (eRemarkApprove && eRemarkApprove.length >= 1) {
            eRemarkApproveValue = eRemarkApprove.val().toString().trim();
            if (eRemarkApproveValue == '') {
                swal('Perhatian', 'Kolom Keterangan Approve wajib diisi oleh Manager!', 'error');
                return false;
            }
        }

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
            if (parseInt($('#nquantityacc' + i).val()) > parseInt($('#nquantity' + i).val())) {
                swal('Maaf :(', 'Quantity Acc ' + $('#i_product_base' + i).val() + ' Tidak Boleh lebih dari ' + $('#nquantity' + i).val() + ' !', 'error');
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
        if (data.includes("lebih") == false) {
            /** update e_remark_manager sebelum changestatus */
            ajaxEremarkApprove();
            statuschange_khusus('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>', data_item);
        }
    }


    function ajaxEremarkApprove() {
        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/update_e_remark_approve'); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    "id": <?= $id ?>,
                    "e_remark_approve": $('#e_remark_approve').val()
                },
                success: function(result) {
                    myResolve(result, 'test');
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(result) {
                console.log(result);
            },
            function(error) {
                console.log(error)
            }
        );
    }
</script>