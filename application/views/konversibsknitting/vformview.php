<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Keterangan</label>

                        <div class="col-md-3">
                            <input type="text" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->e_bagian_name ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control input-sm" readonly value="<?= date("d-m-Y", strtotime($data->d_document)); ?>">
                        </div>
                        <div class="col-md-3">
                            <textarea readonly class="form-control"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Konversi Benang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 15%;">Kode Barang</th>
                        <th class="text-center" style="width: 27%;">Nama Benang</th>
                        <th class="text-center" style="width: 15%;">Proses Penyebab</th>
                        <th class="text-center" style="width: 10%;">Quantity (Kg)</th>
                        <th class="text-center" style="width: 30%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1;
                    foreach ($detail as $item) { ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $item->i_material ?></td>
                            <td><?= $item->e_material_name ?></td>
                            <td><?= $item->e_proses_name ?></td>
                            <td class="text-right"><?= $item->n_quantity ?></td>
                            <td><?= $item->e_remark ?></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
    });
</script>