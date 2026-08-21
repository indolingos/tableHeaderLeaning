<style type="text/css">
    .tableFixHead {
        white-space: nowrap !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check mr-2"></i> <?= $title; ?> <?= $datahead->e_nama_kategori ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-2">Pembuat Dokumen</label>
                        <label class="col-md-2">Jenis Makloon</label>
                        <label class="col-md-2">Nomor Dokumen</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-4">Keterangan</label>
                        <div class="col-sm-2">
                            <input type="hidden" name="ikategorijahit" id="ikategorijahit" value="<?= $datahead->id_kategori_jahit ?>">
                            <input type="hidden" name="etablename" id="etablename" class="form-control input-sm" value="<?= $datahead->e_table_name; ?>" readonly>
                            <input type="hidden" name="ibagiansupplier" id="ibagiansupplier" class="form-control input-sm" value="<?= $datahead->id_bagian_supplier; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $datahead->e_bagian_supplier_name; ?>" readonly>
                        </div>

                        <div class="col-sm-2">
                            <input type="hidden" name="itypemakloon" id="itypemakloon" class="form-control input-sm" value="<?= $datahead->id_type_makloon; ?>" readonly>
                            <input type="text" name="e_type_makloon_name" id="e_type_makloon_name" class="form-control input-sm" value="<?= $datahead->e_type_makloon_name; ?>" readonly>
                        </div>

                        <div class="col-sm-2">
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $datahead->id; ?>" readonly="">
                            <input type="text" name="idocument" id="idocument" class="form-control input-sm" value="<?= $datahead->i_document; ?>" readonly>
                        </div>

                        <div class="col-sm-2">
                            <input type="text" name="ddocument" id="ddocument" class="form-control input-sm" value="<?= $datahead->d_document; ?>" readonly>
                        </div>

                        <div class="col-sm-4">
                            <textarea name="eremarkh" id="eremarkh" class="form-control input-sm" readonly><?= $datahead->e_remark; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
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
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table_fixed" style="width: 100%; max-height: 600px;">
            <table id="tabledatay" class="table color-table tableFixHead inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
            <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th width="40%">Nama Barang</th>
                        <th width="8%">Satuan</th>
                        <th class="text-center" width="8%;">Jumlah SO</th>
                        <th width="20%">Keterangan</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-center">TOTAL</th>
                        <th class="text-right" id="total">
                            <?php
                            $total = 0;
                            foreach ($datadetail as $rowtotal) {
                                $total += (float) $rowtotal['n_quantity'];
                            }
                            echo $total; ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    foreach ($datadetail as $key) {
                        $i++; ?>
                        <tr>
                            <td class="text-center">
                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                            </td>
                            <td><?= $key['i_product_jasa'] . ' - ' . $key['e_product_jasa_name'] . ' ' . $key['e_color_name'] . ' (' . $key['e_size_name'] . ')'; ?></td>
                            <td><?= $key['e_satuan_name']; ?></td>
                            <td class="text-right"><?= $key["n_quantity"]; ?></td>
                            <td><?= $key["e_remark"]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(".table_fixed").freezeTable({
            'columnNum': 3,
            'scrollable': true,
        });
    });

    function approve() {
        statuschange('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto; ?>');
    }
</script>