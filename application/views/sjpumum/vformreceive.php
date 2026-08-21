<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update_receive'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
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

                    <hr />

                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Terima</label>
                        <label class="col-md-3">Nama Penerima</label>
                        <label class="col-md-3"></label>
                        <label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <input type="text" name="d_sjp_receive" id="d_sjp_receive" class="form-control input-sm date" value="<?= date('d-m-Y') ?>" required>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_receive" id="e_receive" class="form-control input-sm" value="" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-primary btn-block btn-sm" onclick="update_receive('<?= $id ?>')"> <i class="fa fa-check"></i>&nbsp;&nbsp;Terima</button>&nbsp;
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
    $(document).ready(function() {
        $('#e_receive').focus();
    })


    function update_receive(id) {
        let end_point = 'sjpumum/cform/update_receive';
        let d_sjp_receive = $('#d_sjp_receive').val();
        let e_receive = $('#e_receive').val();

        if (e_receive == null || e_receive == '') {
            return swal('Nama Penerima harus diisi');
        }

        console.log(end_point, d_sjp_receive, e_receive);

        $.ajax({
            type: "POST",
            url: base_url + end_point,
            data: {
                'id': id,
                'd_sjp_receive': d_sjp_receive,
                'e_receive': e_receive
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
        return false;
    }

    $(document).ready(function() {
        showCalendar('.date', null, 0);
    });
</script>