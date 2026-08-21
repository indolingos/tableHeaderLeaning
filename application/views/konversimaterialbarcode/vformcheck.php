<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledetail td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }

    #tabledetail tr:hover {
        font-weight: unset !important;
    }

    .modal-body .table-responsive {
        position: relative;
        overflow: auto;
        height: 350px;
    }
</style>

<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-check mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">

                        <div class="form-group row">
                            <label class="col-md-6">Check Barcode</label>
                            <label class="col-md-6">&nbsp;</label>
                            <div class="col-sm-6">
                                <input type="text" id="checkbarcode" class="form-control input-sm" required>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" id="searchbarcode" class="btn btn-success btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp; Check Barcode</button>
                            </div>
                        </div>

                        <div class="form-header" style="display: none;">
                            <div class="form-group row">
                                <label class="col-md-4">Bagian Pembuat</label>
                                <label class="col-md-4">Nomor Dokumen</label>
                                <label class="col-md-4">Tanggal Dokumen</label>

                                <div class="col-sm-4">
                                    <input type="text" id="ibagian" class="form-control input-sm" value="" readonly>
                                </div>

                                <div class="col-sm-4">
                                    <div class="input-group">
                                        <input type="text" id="idocument" class="form-control input-sm" value="" readonly>
                                    </div>
                                    <input type="hidden" id="id" name="id" value="">
                                </div>

                                <div class="col-sm-4">
                                    <input type="text" id="ddocument" class="form-control input-sm" value="" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4">Material</label>
                                <label class="col-md-8">Keterangan</label>
                                <div class="col-sm-4">
                                    <input type="text" id="material" class="form-control input-sm" readonly>
                                </div>
                                <div class="col-sm-8">
                                    <textarea type="text" id="eremark" class="form-control input-sm" readonly></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail" style="display: none;">
        <div class="form-group row">
            <div class="col-sm-2">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
            <div class="col-sm-2 text-right"><span class="text-right mr-1"></span></div>
            <div class="col-sm-2 ml-auto"></div>
        </div>
        <div class="table-responsive">
            <table id="tabledetail" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 5%;">Barcode</th>
                        <th class="text-center" style="width: 31%;">Material</th>
                        <th class="text-center" style="width: 31%;">Product</th>
                        <th class="text-center" style="width: 10%;">Qty</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
            </table>
        </div>
    </div>
</form>

<!-- Modal -->
<div class="modal" id="modalBarcode" role="dialog">
    <div class="modal-dialog modal-medium">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>List Barcode</b></h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="10%">No</th>
                                <th class="text-center" width="90%">Barcode</th>
                            </tr>
                        </thead>
                        <tbody id="tableBarcode">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    $('#checkbarcode').on('input', function() {
        $(this).val($(this).val().replace(/\s/g, '')); // Hapus semua spasi
    });

    let listBarcode = [];
    $('#searchbarcode').on('click', function(e) {
        $.ajax({
            url: '<?= base_url($folder . '/cform/getCheckBarcode'); ?>',
            type: "POST",
            dataType: "json",
            data: {
                barcode: $('#checkbarcode').val()
            },
            success: function(response) {
                console.log(response);

                // CEK APAKAH MEMILIKI DATA HEADER
                if (response.dataHeader) {
                    $('#ibagian').val(response.dataHeader.e_bagian_name);
                    $('#idocument').val(response.dataHeader.i_document);
                    $('#ddocument').val(response.dataHeader.d_document);
                    $('#material').val(response.dataHeader.material);
                    $('#eremark').val(response.dataHeader.e_remark);

                    $('.form-header').show();

                    // CEK APAKAH SUDAH MEMILIKI BARCODE
                    if (response.dataBarcode) {
                        listBarcode = response.dataBarcode.map(item => ({
                            id: item.id_konv_item,
                            barcode: item.i_barcode
                        }));
                    }

                    if (response.dataItem) {
                        $('#tableBody').empty();
                        response.dataItem.forEach((item, index) => {

                            // CEK DIMANA LOKASI BARCODE
                            let checkBarcode = $('#checkbarcode').val().trim();
                            let lokasiBarcode = listBarcode.some(barcodeItem =>
                                barcodeItem.barcode === checkBarcode && barcodeItem.id === item.id
                            );

                            $('#tableBody').append(`
                                <tr class="${lokasiBarcode ? 'table-info' : '' }">
                                    <td class="text-center">${index + 1}</td>
                                    <td class="text-center">
                                        <i class="ti-layout-grid2 mr-2 fa-lg text-info" id="detailbarcodes" style="font-size:20px; cursor:pointer;" data-id="${item.id}"></i>
                                    </td>
                                    <td class="text-center">${item.material}</td>
                                    <td>${item.product}</td>
                                    <td>${item.n_qty}</td>
                                    <td>${item.e_remark}</td>
                                </tr>
                            `);
                        });
                        $('#detail').show();
                    } else {
                        $('#tableBody').empty();
                    }

                } else {
                    swal('Barcode Tidak Ditemukan');

                    $('#ibagian').val('');
                    $('#idocument').val('');
                    $('#ddocument').val('');
                    $('#material').val('');
                    $('#eremark').val('');
                    $('#tableBody').empty();
                }
            },
            error: function(xhr, status, error) {
                console.error("Barcode Tidak Ditemukan", error);
            }
        });
    });

    $(document).on('click', '#detailbarcodes', function() {
        let id = $(this).data('id');

        let listBarcodeByID = listBarcode.filter(item => item.id == id);

        $("#tableBarcode").empty();

        if (listBarcodeByID.length > 0) {
            listBarcodeByID.forEach((item, index) => {

                // CEK DIMANA LOKASI BARCODE
                let checkBarcode = $('#checkbarcode').val().trim();
                let lokasiBarcode = (item.barcode === checkBarcode);

                $("#tableBarcode").append(`
                    <tr class="${lokasiBarcode ? 'table-info' : '' }">
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${item.barcode}</td>
                    </tr>
                `);
            });
        } else {
            $("#tableBarcode").append(`
                <tr>
                    <td colspan="2" class="text-center">Tidak ada data barcode</td>
                </tr>
            `);
        }

        $("#modalBarcode").modal("show");
    });
</script>