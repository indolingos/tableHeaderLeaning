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
                                                <th>Jenis Kas/Bank</th>
                                                <th>CoA</th>
                                                <th>Kode Kas/Bank</th>
                                                <th>Nama Kas/Bank</th>
                                                <th>Jenis Bank</th>
                                                <th>Nomor Rekening</th>
                                                <th>Nama Pemilik<br>Rekening</th>
                                                <th>Plafon</th>
                                                <th>Area</th>
                                                <th>Mulai Berlaku</th>
                                                <th>Akhir Masa Berkalu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $no = 0;
                                                foreach ($rows as $data) { $no++; ?>
                                                <tr class="<?= $data['f_valid'] == 't' ? '' : 'table-danger' ?>">
                                                    <td>
                                                        <?= $no; ?>
                                                        <input type="hidden" readonly name="f_valid[]" id="f_valid" value="<?= $data['f_valid'] ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['jeniskasbank']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="id_kas_type[]" value="<?= $data['id_kas_type']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['coa']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="id_coa[]" value="<?= $data['id_coa']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['i_bank']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="i_bank[]" value="<?= $data['i_bank']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['namakasbank']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="namakasbank[]" value="<?= $data['namakasbank']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['jenisbank']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="i_jenis[]" value="<?= $data['i_jenis']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['norek']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="norek[]" value="<?= $data['norek']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['nama_rekening']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="nama_rekening[]" value="<?= $data['nama_rekening']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['plafon']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="plafon[]" value="<?= $data['plafon']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['area']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="id_area[]" value="<?= $data['id_area']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['d_berlaku']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="d_berlaku[]" value="<?= $data['d_berlaku']; ?>">
                                                    </td>
                                                    <td>
                                                        <?= $data['d_akhir']; ?>
                                                        <input type="hidden" readonly class="form-control" readonly name="d_akhir[]" value="<?= $data['d_akhir']; ?>">
                                                    </td>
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