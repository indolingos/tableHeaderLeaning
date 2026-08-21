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
                                                <th>Nama Penyetor</th>
                                                <th>Telepon Penyetor</th>
                                                <th>Rekening Penyetor</th>
                                                <th>Toko Belum Diketahui</th>
                                                <th>Alamat Penyetor</th>
                                                <th>Kode Pelanggan</th>
                                                <th>Detail</th>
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
                                                            <?= $data['e_penyetor_name']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_penyetor_name[]" value="<?= $data['e_penyetor_name']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['n_telepon_penyetor']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="n_telepon_penyetor[]" value="<?= $data['n_telepon_penyetor']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['n_rekening_penyetor']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="n_rekening_penyetor[]" value="<?= $data['n_rekening_penyetor']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['f_unknown_pelanggan']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="f_unknown_pelanggan[]" value="<?= $data['f_unknown_pelanggan']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['e_alamat_penyetor']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_alamat_penyetor[]" value="<?= $data['e_alamat_penyetor']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['customer_penyetor']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="customer_penyetor[]" value="<?= $data['customer_penyetor']; ?>">
                                                        </td>
                                                        <td class="text-center">
                                                            <?php if (!empty($data['detail_customers']) && $data['f_valid'] == 't') { ?>
                                                                <i class="fa-lg ti-eye text-info btn-detail"
                                                                style="cursor:pointer"
                                                                data-customers='<?= json_encode($data['detail_customers']); ?>'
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
                                                        <td colspan="7" class="text-center">Data Tidak Ditemukan</td>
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
                    <?php $disabled = count($rows) > 0 ? '' : 'disabled'; ?>
                    <div class="col-md-6">
                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2" <?= $disabled ?>><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCustomer" tabindex="-1">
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
                <th>Kode Customer</th>
                <th>Nama Customer</th>
                <th>Area</th>
                </tr>
            </thead>
            <tbody id="customerDetailBody"></tbody>
            </table>
        </div>

        </div>
    </div>
</div>


<script>

    $(document).on('click', '.btn-detail', function () {
        let customers = $(this).data('customers');
        let html = '';

        customers.forEach(function(c){
            html += `
                <tr>
                    <td>${c.i_customer}</td>
                    <td>${c.e_customer_name}</td>
                    <td>${c.e_area}</td>
                </tr>
            `;
        });

        $("#customerDetailBody").html(html);
        $("#modalCustomer").modal('show');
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