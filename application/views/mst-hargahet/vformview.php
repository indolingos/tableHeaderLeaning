<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Nama HET</label>
                            <label class="col-md-4">Brand</label>
                            <label class="col-md-4">Kategori</label>

                            <div class="col-sm-4">
                                <input type="text" class="form-control" placeholder="Nama HET" value="<?= $data->e_customer_sps_het_name ?>" readonly>
                            </div>
                            
                            <div class="col-sm-4">
                                <input type="text" class="form-control" placeholder="Brand" value="<?= $data->e_brand_name ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <input class="form-control" placeholder="Kategori" value="<?= $data->e_nama_kelompok ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-4">Sub Kategori</label>
                            <label class="col-md-4">Series</label>
                            <label class="col-md-4">Harga Sekarang</label>

                            <div class="col-sm-4">
                                <input type="text" class="form-control" placeholder="Sub Kategori" value="<?= $data->e_type_name ?>" readonly>
                            </div>
                            
                            <div class="col-sm-4">
                                <input type="text" class="form-control" placeholder="Series" value="<?= $data->e_style_name ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <input class="form-control" placeholder="Harga Sekarang" value="<?= 'Rp.' . number_format($data->v_customer_sps_het, 0, ',', '.') ?>" readonly>
                            </div>
                        </div>

                        <?php $detail = json_decode($data->detail); ?>

                        <?php if ($detail) { ?>
                            <div class="form-group row">
                                <table class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Yang Melakukan Perubahan</th>
                                            <th>Harga Sebelumnya</th>
                                            <th>Aktif Sampai Dengan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($detail as $key) { ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $key->user ?></td>
                                                <td><?= 'Rp.' . number_format($key->harga_sebelumnya, 0, ',', '.') ?></td>
                                                <td><?= $key->waktu ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } ?>

                        <div class="form-group row">
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>

    $(document).ready(function () {
    });
</script>