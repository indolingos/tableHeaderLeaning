<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledetail td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }

    #tabledetail tr:hover {
        font-weight: unset !important;
    }
</style>

<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>

                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                </div>
                                <input type="hidden" id="id" name="id" value="<?= $data->id ?>">
                            </div>

                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= formatdmY($data->d_document); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4">Material</label>
                            <label class="col-md-2">Stok Material</label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= $data->material ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" class="form-control input-sm" value="<?= $data->n_stock ?>" readonly required>
                            </div>
                            <div class="col-sm-6">
                                <textarea type="text" class="form-control input-sm" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2 fa-lg"></i>Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2 fa-lg"></i>Reject</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="approve" class="btn btn-success btn-block btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o mr-2 fa-lg"></i>Approve</button>
                            </div>
                        </div>
                        <!-- <span class="notekode"><b>Note : Tanggal Dokumen Tidak Boleh Kurang Dari Tanggal Referensi!</b></span> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="form-group row">
            <div class="col-sm-2">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
            <div class="col-sm-2 text-right"><span class="text-right mr-1"></span></div>
            <div class="col-sm-2 ml-auto"></div>
        </div>
        <div class="table-responsive">
            <table id="tabledetail" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 33%;">Material</th>
                        <th class="text-center" style="width: 34%;">Product</th>
                        <th class="text-center" style="width: 10%;">Qty <br>Material</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $i = 0;
                    if ($datadetail->num_rows() > 0) {
                        foreach ($datadetail->result() as $key) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanlistx class="row-number"><b><?= $i ?></b></spanlistx>
                                </td>
                                <td>
                                    <input type="text" value="<?= $key->material; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $key->product; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $key->n_qty; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <textarea class="form-control input-sm" readonly> <?= $key->e_remark; ?> </textarea>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>