<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="white-box" id="detail">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <span class="notekode ml-1"><b>Note : </b></span><span class="notekode">* Data Baris Berwarna Merah Tidak Sesuai, Periksa Kembali Data Upload, Pastikan Sesuai Contoh Template Yang Diberikan.</span><br>
                        <span class="notekode ml-1" style="padding-left: 45px;"><b></b></span><span class="notekode">* Baris Berwarna Merah Dapat Disebabkan Karena Data Tidak Sesuai atau Data Sudah Terdaftar Didalam Sistem.</span><br>
                        <span class="notekode ml-1" style="padding-left: 45px;"><b></b></span><span class="notekode">* Hanya Data Valid Yang Akan Tersimpan.</span><br>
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
                                                <th>Area</th>
                                                <th>Role</th>
                                                <th>Upline</th>
                                                <th>Kota</th>
                                                <th>Alamat</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $no = 0;
                                                if (count($rows) > 0) {
                                                    foreach ($rows as $data) { $no++; ?>
                                                    <tr class="<?= $data['f_valid'] == 't' ? '' : 'table-danger' ?>">
                                                        <td>
                                                            <?= $no; ?>
                                                            <input type="hidden" readonly name="f_valid[]" id="f_valid" value="<?= $data['f_valid'] ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['i_sales']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="i_sales[]" value="<?= $data['i_sales']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_sales']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_sales[]" value="<?= $data['e_sales']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['area']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="id_area[]" value="<?= $data['id_area']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['role']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="i_role[]" value="<?= $data['i_role']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_upline_name']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="upline[]" value="<?= $data['upline']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['kota']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="kota[]" value="<?= $data['kota']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['alamat']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="alamat[]" value="<?= $data['alamat']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['keterangan']; ?>
                                                        </td>
                                                    </tr>
                                                <?php } 
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="9" class="text-center">Data Tidak Ditemukan</td>
                                                    </tr>
                                                <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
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
            </div>
        </div>
    </div>
</div>

<script>
    $("#submit").click(function(event) {
        event.preventDefault();

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/actUpload/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>