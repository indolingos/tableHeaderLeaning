<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="white-box" id="detail">
                <div class="row">
                    <div class="col-sm-12 mb-2">
                        <span class="notekode ml-1"><b>Note : </b></span><span class="notekode">* Data Baris Berwarna Merah Tidak Sesuai, Periksa Kembali Data Upload, Pastikan Sesuai Contoh Template Yang Diberikan.</span><br>
                        <span class="notekode ml-1" style="padding-left: 45px;"><b></b></span><span class="notekode">* Hanya Data Valid Yang Akan Tersimpan.</span><br>
                        <span class="notekode ml-1" style="padding-left: 45px;"><b></b></span><span class="notekode">* Sistem akan menghapus data pada periode tersebut dan mengganti dengan import.</span><br>
                    </div>
                </div>


                <div class="row mt-4">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                    </div>
                </div>
                <br><br>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Periode :</strong>
                        <?= month(substr($e_periode, 4, 2)) . ' ' . substr($e_periode, 0, 4); ?>
                    </div>
                    
                    <div class="col-md-6 text-center">
                        Menampilkan <b><?= number_format(count($rows)); ?></b> dari <b><?= number_format($total_rows, 0); ?></b> data valid
                    </div>

                    <div class="col-md-3 text-right">
                        <strong>Total Error :</strong>
                        <span class="<?= $total_error > 0 ? 'text-danger' : 'text-success'; ?>">
                            <b><?= $total_error; ?></b>
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div style="overflow-x: auto; white-space: nowrap;">
                            <form>
                                <div class="table-responsive">
                                    <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                        <thead>
                                            <tr>
                                            <th class="text-center">No</th>
                                                <th>Kode Sales</th>
                                                <th>Nama Sales</th>
                                                <th>Kode Customer</th>
                                                <th>Nama Customer</th>
                                                <th>Area</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $no = 0;
                                                foreach ($rows as $data) { $no++; ?>
                                                <tr class="<?= $data['f_valid'] == 't' ? '' : 'table-danger' ?>">
                                                    <td><?= $no; ?></td>
                                                    <td><?= $data['i_sales']; ?></td>
                                                    <td><?= $data['e_sales']; ?></td>
                                                    <td><?= $data['i_customer']; ?></td>
                                                    <td><?= $data['e_customer']; ?></td>
                                                    <td><?= $data['e_area']; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#submit").click(function(event) {
    event.preventDefault();

    $("#submit").prop("disabled", true);

    $.ajax({
        type: "POST",
        url: '<?= base_url($folder . '/cform/actUpload/'); ?>',
        dataType: "json",
        success: function (data) {
            if (data.sukses) {
                swal({
                    title: "Sukses!",
                    text: data.message,
                    type: "success"
                }, function() {
                    show('<?= $folder;?>/cform','#main');
                });
            } else {
                $("#submit").prop("disabled", false);
                swal("Maaf :(", data.message, "error");
            }
        }
    });
});
</script>