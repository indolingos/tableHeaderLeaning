<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Perusahaan</label>
                        <label class="col-md-3">Pengirim</label>
                        <label class="col-md-3">Area</label>
                        <label class="col-md-3">Tanggal SJP</label>
                        <div class="col-sm-3">
                            <input type="hidden" id="id_sender_company" name="id_sender_company" required readonly value="<?= $company->id ?>">
                            <input type="text" class="form-control input-sm" required=""
                                readonly value="<?= $data_header->e_sender_company ?>">
                        </div>

                        <div class="col-sm-3">
                            <input type="text" name="e_sender" id="e_sender" autocomplete="off"
                                placeholder="Divisi/Bagian/Bpk/Ibu" maxlength="50" class="form-control input-sm" value="<?= $data_header->e_sender ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2 input-sm" readonly>
                                <option value="<?= $data_header->id_area ?>"><?= "[" . $data_header->i_area . "] - " . $data_header->e_area; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="d_sjp" id="d_sjp" class="form-control input-sm date" value="<?= $data_header->d_sjp ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">No. SJP</label>
                        <label class="col-md-3">Perusahaan Tujuan</label>
                        <label class="col-md-3">Penerima</label>
                        <label class="col-md-3">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_sjp" id="i_sjp" class="form-control input-sm" value="<?= $data_header->i_sjp ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <?php /*
                            <select name="id_recipient_company" id="id_recipient_company" class="form-control select2 input-sm" readonly>
                                <option value="<?= $data_header->id_recipient_company ?>" selected><?= $data_header->e_recipient_company ?></option>
                            </select>
                            */ ?>
                            <input type="text" name="e_recipient_company" id="e_recipient_company" autocomplete="off"
                                class="form-control input-sm" value="<?= $data_header->e_recipient_company ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_recipient" id="e_recipient" autocomplete="off"
                                placeholder="Divisi/Bagian/Bpk/Ibu" maxlength="50" class="form-control input-sm" value="<?= $data_header->e_recipient ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <textarea name="e_remark" id="e_remark" rows="2" class="form-control text-left" readonly><?= $data_header->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="update_reject('<?= $id ?>')"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Barang</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;"></div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatax" class="table color-table success-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th style="width: 10%;">Kode Barang</th>
                                        <th style="width: auto;">Nama Barang</th>
                                        <th style="width: 8%;">Qty</th>
                                        <th style="width: 10%;">Satuan</th>
                                        <th style="width: 200px;">Keterangan</th>
                                        <!-- <th style="width: 5%;">Act</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $index = 0 ?>
                                    <?php foreach ($data_detail as $row) { ?>
                                        <tr>
                                            <td class="text-center">
                                                <spanx id="snum${index}"><?= $index + 1 ?></spanx>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" value="<?= $row->i_product ?>" name="items[<?= $index ?>][i_product]" id="i_product_<?= $index ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" value="<?= $row->e_product ?>" name="items[<?= $index ?>][e_product]" id="e_product_<?= $index ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control input-sm" min="1" step="0.01"
                                                    value="<?= $row->n_qty ?>" name="items[<?= $index ?>][n_qty]" id="n_qty_<?= $index ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" name="items[<?= $index ?>][e_uom]"
                                                    value="<?= $row->e_uom ?>" id="e_uom<?= $index ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" name="items[<?= $index ?>][e_remark]"
                                                    value="<?= $row->e_remark ?>" id="e_remark<?= $index ?>" readonly>
                                            </td>
                                        </tr>
                                    <?php $index++;
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    const swalButtonStyling = {
        buttonsStyling: false,
        confirmButtonClass: "btn btn-sm btn-pink text-white",
        cancelButtonClass: "btn btn-sm btn-secondary",
        confirmButtonText: '<i class="ph-check"></i> Yes',
        cancelButtonText: '<i class="ph-x"></i> No',
    }

    function update_reject(id) {
        /** example inputHtml */
        let end_point = 'sjpumum/cform/update_reject';

        swal({
            title: "Reject ?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            inputPlaceholder: "Alasan reject",
        }, function(inputValue) {
            if (inputValue === null) return false;

            if (inputValue === "" || inputValue === false) {
                swal.showInputError("You need to write something!");
                return false
            }

            $.ajax({
                type: "POST",
                url: base_url + end_point,
                data: {
                    'id': id,
                    'e_remark_notapprove': inputValue
                },
                dataType: "json",
                success: function(response) {
                    if (response.status == true) {
                        swal({
                            title: "Berhasil!",
                            text: response?.message,
                            /*timer: 3000,*/
                            showConfirmButton: true,
                            type: "success",
                        }, function() {
                            show('sjpumum/cform/index/', '#main');
                        });
                    } else {
                        swal({
                            title: "Maaf!",
                            text: response?.message,
                            showConfirmButton: true,
                            type: "error",
                        }, function() {
                            show('sjpumum/cform/index/', '#main');
                        });
                    }
                },
            });
        });

        setTimeout(() => {
            $('fieldset input').attr('disabled', false).focus();
        }, 1000)
    }

    function actionApprove() {
        let inputClass = 'form-control';
        // console.log(swalButtonStyling);
        var swalInit = swal.mixin(swalButtonStyling);

        $e = $(event.target);
        const iBudgetAnnual = $e.data('i_budget_annual');
        const vPengajuan = $e.data('v_pengajuan');

        let data = {
            id: iBudgetAnnual,
            v_pengajuan: vPengajuan
        };

        let inputHtml = `<div class="pt-2">
                <label>Isi nominal yang disetujui </label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Rp. </span>
                    </div>
                    <input id="swal-v_acc" placeholder="Nominal" class="form-control" 
                        onblur=\'if(this.value==""){this.value="0";}\' 
                        onfocus=\'if(this.value=="0"){this.value="";}\' 
                        onkeyup="reformat(this)"
                        >
                </div>
            </div>`;

        return new swalInit({
            title: "Are you sure?",
            showCancelButton: true,
            closeOnConfirm: false,
            buttonsStyling: false,
            html: inputHtml,
            showCloseButton: true,
            preConfirm: () => {
                return [
                    document.getElementById('swal-v_acc').value
                ]
            },
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            /** result returning as an array */
            let vAcc = result.value[0];

            if (vAcc == '') {
                return new swalInit("Sorry :(", "Nominal belum diisi :(", "error");
            }

            vAcc = deFormatRupiah(vAcc);

            if (parseFloat(vAcc) <= 0 || isNaN(vAcc)) {
                return new swalInit("Sorry :(", "Nominal tidak valid :(", "error");
            }

            data.v_acc = vAcc;

            if (result.value) {
                $.ajax({
                    type: "POST",
                    data: data,
                    url: base_url + "/budgetannual/control/act_approve",
                    dataType: "json",
                    success: function(data) {
                        if (data.success == true && data.ready == false && data.message == null) {
                            return new swalInit("Success!", "Data " + data.data + " update successfully :)", "success")
                                .then(function(result) {
                                    window.location = base_url;
                                });
                        }

                        return new swalInit("Sorry :(", "Data failed to update :(", "error");
                    },
                });
            }
        });
    }

    $(document).ready(function() {

    });
</script>