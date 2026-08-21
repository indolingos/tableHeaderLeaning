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
                        <span class="notekode ml-1" style="padding-left: 45px;"><b></b></span><span class="notekode">* Baris/Kolom Berwarna Merah (Tidak Valid) Dapat Disebabkan Karena Data Tidak Sesuai atau Data Sudah Terdaftar Didalam Sistem.</span><br>
                        <span class="notekode ml-1" style="padding-left: 45px;"><b></b></span><span class="notekode">* Hanya Data Valid Yang Akan Tersimpan.</span><br>
                    </div>
                </div>
                <hr>

                <div class="row justify-content-center mb-4">
                    <div class="col-md-4">
                        <select name="f_valid_filter" id="f_valid_filter" class="form-control select2">
                            <option value="">Semua Data</option>
                            <option value="f">Data Invalid</option>
                            <option value="t">Data Valid</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div style="overflow-x: auto; white-space: nowrap;">
                            <form>
                                <div class="table-responsive">
                                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Kode Supplier</th>
                                                <th>Supplier</th>
                                                <th>Kode Barang</th>
                                                <th>Barang</th>
                                                <th>Satuan</th>
                                                <th>Harga</th>
                                                <th>Min Order</th>
                                                <th>Tgl Berlaku</th>
                                                <th>Kode Material Supplier</th>
                                                <th>Keterangan</th>
                                                 <!-- KOLOM KHUSUS UNTUK FILTER DATA VALID -->
                                                <th style="display:none;">f_valid_filter</th>
                                                 <!-- KOLOM KHUSUS UNTUK FILTER DATA VALID -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if (count($rows) > 0) {
                                                    foreach ($rows as $data) { ?>
                                                    <tr class="<?= ($data['err_duplikatexcel']=='t' || $data['err_duplikatsistem']=='t') ? 'table-danger' : '' ?>">
                                                        <td>
                                                            0
                                                        </td>
                                                        <td class="<?= $data['err_supplier']=='t' ? 'table-danger' : '' ?>">
                                                            <?= $data['i_supplier']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="i_supplier[]" value="<?= $data['i_supplier']; ?>">
                                                        </td>
                                                        <td class="<?= $data['err_supplier']=='t' ? 'table-danger' : '' ?>">
                                                            <?= $data['e_supplier']; ?>
                                                            <input type="hidden" readonly name="f_valid[]" id="f_valid" value="<?= $data['f_valid'] ?>">
                                                            <input type="hidden" readonly class="form-control" readonly name="e_supplier[]" value="<?= $data['e_supplier']; ?>">
                                                        </td>
                                                        <td class="<?= $data['err_material']=='t' ? 'table-danger' : '' ?>">
                                                            <?= $data['i_material']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="i_material[]" value="<?= $data['i_material']; ?>">
                                                        </td>
                                                        <td class="<?= $data['err_material']=='t' ? 'table-danger' : '' ?>">
                                                            <?= $data['e_material']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="e_material[]" value="<?= $data['e_material']; ?>">
                                                        </td>
                                                        <td class="<?= $data['err_satuan']=='t' ? 'table-danger' : '' ?>">
                                                            <?= $data['satuan']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="i_satuan[]" value="<?= $data['i_satuan']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= 'Rp ' . number_format($data['v_price'], 0, ',', '.'); ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="v_price[]" value="<?= $data['v_price']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['min_order']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="min_order[]" value="<?= $data['min_order']; ?>">
                                                        </td>
                                                        <td class="<?= $data['err_tgl']=='t' ? 'table-danger' : '' ?>">
                                                            <?= $data['d_berlaku_ori']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="d_berlaku[]" value="<?= $data['d_berlaku']; ?>">
                                                        </td>
                                                        <td>
                                                            <?= $data['imaterialsupplier']; ?>
                                                            <input type="hidden" readonly class="form-control" readonly name="imaterialsupplier[]" value="<?= $data['imaterialsupplier']; ?>">
                                                        </td>
                                                        <td class="<?= $data['f_valid'] == 'f' ? 'table-danger' : '' ?>">
                                                            <?= $data['keterangan']; ?>
                                                        </td>
                                                        <!-- KOLOM KHUSUS UNTUK FILTER DATA VALID -->
                                                        <td style="display:none">
                                                            <?= $data['f_valid'] ?>
                                                        </td>
                                                        <!-- KOLOM KHUSUS UNTUK FILTER DATA VALID -->
                                                    </tr>
                                                <?php } 
                                                } ?>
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

    $(document).ready(function() {

        initDatatable();

        $('#f_valid_filter').select2();

        $('#f_valid_filter').change(function(){
            var table = $('#tabledatax').DataTable();
            var val = $(this).val();

            table.column(11).search(val).draw();
        });
    });
    
    $("#submit").click(function(event) {
        event.preventDefault();
        
        var table = $('#tabledatax').DataTable();

        if (table.rows().count() == 0) {
            swal("Whoopss", "Data Tidak Ditemukan.", "error");
            return false;
        }

        var data = table.$('input').serialize();

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/actUpload/'); ?>',
            data: data,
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
            }
        });
    });

    function initDatatable() {
        var table = $('#tabledatax').DataTable({
            pageLength: 10,
            order: [[1,'asc']],
            columnDefs: [
                { orderable:false, targets:0 }
            ],
            language: {
                emptyTable: "Data Tidak Ditemukan"
            }
        });
        // nomor otomatis
        table.on('order.dt search.dt draw.dt', function () {
            table.column(0, {search:'applied', order:'applied'})
            .nodes()
            .each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
    }
</script>