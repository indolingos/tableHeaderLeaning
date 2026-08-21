<?php 
/** @var array $datadetaill */

$x = 0;
if (@$data_forecast_product) { ?>
    <!-- card detail item material -->
    
    <div class="row" id="detail_item_material">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Forecast Produk</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="sitabel_detail_item_material" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Nama Barang</th>
                            <th class="text-center">Kebutuhan <br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Hasil konversi dari fc produk ke material (otomatis 0 untuk acc packing)"></i>
                            </th>
                            <th class="text-center">Acc Pelengkap <br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Khusus Acc Packing , max(fc berjalan, do) + fc dist - Stok gudang jadi - Stok packing"></i>
                            </th>
                            <th class="text-center">Stok Gudang <br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Stok terupdate pada saat budgeting qty dibuat"></i>
                            </th>
                            <th class="text-center">Sisa Schedule <br>Belum Terkirim <br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Sisa schedule yang belum terkirim"></i>
                            </th>
                            <th class="text-center">Total Perhitungan <br>Kebutuhan <br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Kebutuhan + acc pelengkap - stok gudang + sisa schedule"></i>
                            </th>
                            <th class="text-center">Satuan <br>Pemakaian</th>
                            <th class="text-center">OP Sisa <br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Sisa OP Belum Diterima"></i>
                            </th>
                            <th class="text-center">Budgeting <br> Perhitungan</th>
                            <th class="text-center">Up Qty</th>
                            <th class="text-center">Qty<br/>Kain</th>
                            <th class="text-center">Qty<br/>Benang<br/>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Detail material tekstil menyesuaikan input ini"></i>
                            </th>
                            <th class="text-center">Aktual</th>
                            <th class="text-center">Satuan <br> Pembelian</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

<?php } ?>


<style>
    .modal-lg,
    .modal-xl {
        max-width: 90vw !important;
    }
</style>
<!-- Modal HTML -->
<div class="modal fade" id="modalPenggunaanRaw" tabindex="-1" aria-labelledby="modalPenggunaanRawLabel" aria-hidden="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPenggunaanRawLabel">Forecast Produk</h5>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showDetailPenggunaanRaw(id_material) {
        $.ajax({
            type: "POST",
            url: "<?= base_url($folder . '/Cform/data_detail_penggunaan_material'); ?>",
            data: {
                id_forecast: $('#idforecast').val(),
                id_material: id_material
            },
            dataType: "json",
            success: function(response) {
                console.log(response);
                if (response?.data?.length > 0) {
                    $('#modalPenggunaanRaw .modal-body').html(response.data);
                } else {
                    $('#modalPenggunaanRaw .modal-body')
                        .html(`${response?.message}`);
                }

                $('#modalPenggunaanRaw').on('shown.bs.modal', function() {
                    
                });
                $('#modalPenggunaanRaw').modal('show');
            },
            error: function() {
                swal('Error', 'Terjadi kesalahan saat memuat data.', 'error');
            }
        });       
    }
</script>