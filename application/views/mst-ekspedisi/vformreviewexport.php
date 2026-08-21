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
                                                <th>Kode Ekspedisi</th>
                                                <th>Nama Ekspedisi</th>
                                                <th>Alamat Ekspedisi</th>
                                                <th>Kota Ekspedisi</th>
                                                <th>Telp Ekspedisi</th>
                                                <th>Fax Ekspedisi</th>
                                                <th>Area</th>
                                                <th>Detail Area</th>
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
                                                            <?= $data['i_ekspedisi']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="i_ekspedisi[]" value="<?= $data['i_ekspedisi']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_ekspedisi']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_ekspedisi[]" value="<?= $data['e_ekspedisi']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_address']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_address[]" value="<?= $data['e_address']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_city']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_city[]" value="<?= $data['e_city']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_telp']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_telp[]" value="<?= $data['e_telp']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_fax']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_fax[]" value="<?= $data['e_fax']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['area']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="area[]" value="<?= $data['area']; ?>">
                                                        </td>
                                                        <td class="text-center">
                                                            <?php if (!empty($data['detailArea']) && $data['f_valid'] == 't') { ?>
                                                                <i class="fa-lg ti-eye text-info btn-detail"
                                                                style="cursor:pointer"
                                                                data-area='<?= json_encode($data['detailArea']); ?>'
                                                                title="Lihat Detail Customer">
                                                                </i>
                                                            <?php } else { ?>
                                                                <span>-</span>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php } 
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="8" class="text-center">Data Tidak Ditemukan</td>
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

<div class="modal fade" id="modalArea" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

        <div class="modal-header">
            <h4 class="modal-title">Detail Customer</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
            <table class="table table-bordered">
            <thead>
                <tr>
                <th>Kode Area</th>
                <th>Nama Area</th>
                </tr>
            </thead>
            <tbody id="areaDetailBody"></tbody>
            </table>
        </div>

        </div>
    </div>
</div>

<script>

    $(document).on('click', '.btn-detail', function () {
        let area = $(this).data('area');
        let html = '';

        area.forEach(function(c){
            html += `
                <tr>
                    <td>${c.i_area}</td>
                    <td>${c.e_area}</td>
                </tr>
            `;
        });

        $("#areaDetailBody").html(html);
        $("#modalArea").modal('show');
    });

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