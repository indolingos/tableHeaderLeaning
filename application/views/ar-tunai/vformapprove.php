<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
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
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_bagian_name ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" value="<?= $data->i_tunai_id ?>" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->d_tunai ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_area; ?>" class="form-control input-sm" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">Nama Pelanggan</label>
                        <label class="col-md-3">Nama Sales</label>
                        <!-- <label class="col-md-3">No. Daftar Tagihan</label> -->
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_customer_name ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_sales ?>" class="form-control input-sm" readonly>
                        </div>
                        <?php /*
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->i_dt_id ?>" class="form-control input-sm" readonly>
                        </div>
                        */ ?>
                        <div class="col-sm-6">
                            <textarea name="keterangan" cols="24" rows="2" class="form-control text-left" readonly><?= $data->e_remark ?></textarea>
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
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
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
                    <div class="col-12">
                        <div class="col-md-12">
                            <div class="form-group">
                                <span style="color: #8B0000"><b>NOTE :</b></span><br>
                                <span style="color: #8B0000">* Menampilkan daftar nota customer yang (jika) tergabung dalam Group Bayar </span><br>
                                <div style="color: #8B0000; display: flex; max-width: 40vw;">
                                    <label for="e_kode_group_bayar_name" style="text-wrap: nowrap; margin-right: 1rem; align-self: end;">Kode Group Bayar</label>
                                    <input type="text" id="e_kode_group_bayar_name" name="e_kode_group_bayar_name" class="form-control input-sm" style="width:fit-content; font-weight: 500; color: inherit;"
                                        value="<?= @$data->i_kode_group_bayar ?> - <?= @$data->e_kode_group_bayar_name ?>" readonly />
                                    <input type="hidden" id="i_kode_group_bayar" name="i_kode_group_bayar" value="<?= @$data->i_kode_group_bayar ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Nota</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatax" class="table color-table inverse-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th>No. Nota</th>
                                        <th>Tgl. Nota</th>
                                        <!-- <th>Tgl. Jatuh Tempo</th> -->
                                        <!-- <th>Pelanggan</th> -->
                                        <th style="width: 200px;">Jumlah Nota</th>
                                        <th style="width: 200px;">Jumlah Tunai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $grand_total_jumlah_nota = 0;
                                    $grand_total_jumlah_tunai = 0; ?>
                                    <?php $i = 0;
                                    foreach ($datadetail as $item) {
                                        $i++; ?>
                                        <tr id="tr<?= $i; ?>">
                                            <td class="text-center">
                                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                            </td>
                                            <td><?= $item->i_document; ?></td>
                                            <td><span><?= $item->d_document; ?></span></td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                    </div>
                                                    <span><?= number_format($item->v_sisa, 0, ",", ".") ?></span>
                                                    <?php $grand_total_jumlah_nota += $item->v_sisa; ?>
                                                </div>
                                            </td>
                                            <td class="text-right">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                    </div>
                                                    <span><?= number_format($item->v_jumlah, 0, ",", ".") ?></span>
                                                    <?php $grand_total_jumlah_tunai += $item->v_jumlah; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="3">Total</th>
                                        <th class="text-right">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                </div>
                                                <span><?= number_format($grand_total_jumlah_nota, 0, ",", ".") ?></span>
                                            </div>
                                        </th>
                                        <th class="text-right">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                                </div>
                                                <span><?= number_format($grand_total_jumlah_tunai, 0, ",", ".") ?></span>
                                            </div>
                                        </th>
                                    </tr>
                                </tfoot>
                                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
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
        hetang();
    });

    function hetang() {
        let v_sisa = 0;
        $("#tabledatax tbody tr td .v_sisa").each(function() {
            let nilai = parseFloat(formatulang($(this).val()));
            if (isNaN(nilai)) {
                nilai = 0;
            }
            v_sisa += nilai;
        });
        $('#jumlah').text(formatcemua(v_sisa));
        $('#v_sisa').val(v_sisa);
    }
</script>