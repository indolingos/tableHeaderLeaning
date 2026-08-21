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
                    <i class="fa fa-lg fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>

                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>

                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" class="form-control input-sm" value="<?= $data->i_document ?>" readonly>
                                </div>
                                <input type="hidden" id="id" name="id" value="<?= $data->id ?>">
                            </div>

                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= formatdmY($data->d_document); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4">Material</label>
                            <label class="col-md-8">Keterangan</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control input-sm" value="<?= $data->material ?>" readonly>
                            </div>
                            <div class="col-sm-8">
                                <textarea type="text" class="form-control input-sm" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        </div>
                        <!-- <span class="notekode"><b>Note : Tanggal Dokumen Tidak Boleh Kurang Dari Tanggal Referensi!</b></span> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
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
                        <th class="text-center" style="width: 10%;">Qty <br>Material</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $i = 0;
                    if ($datadetail->num_rows() > 0) {
                        foreach ($datadetail->result() as $key) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanlistx class="row-number"><b><?= $i ?></b></spanlistx>
                                </td>
                                <td class="text-center">
                                    <i class="ti-layout-grid2 mr-2 fa-lg text-info" id="detailbarcode" style="font-size:20px; cursor:pointer;" data-id="<?= $key->id; ?>"></i>
                                </td>
                                <td>
                                    <input type="text" value="<?= $key->material; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $key->product; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $key->n_qty; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td>
                                    <textarea class="form-control input-sm" readonly> <?= $key->e_remark; ?> </textarea>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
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
    let listBarcode = [];

    $(document).ready(function() {
        $.ajax({
            url: '<?= base_url($folder . '/cform/getBarcode'); ?>',
            type: "GET",
            dataType: "json",
            data: {
                id: <?= $data->id; ?>
            },
            success: function(response) {
                console.log(response);

                if (response.length > 0) {
                    listBarcode = response.map(item => ({
                        id: item.id_konv_item,
                        barcode: item.i_barcode
                    }));
                } else {
                    console.log(response);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error mengambil data RFID:", error);
            }
        });
    });

    $(document).on("click", "#detailbarcode", function() {
        let id = $(this).data("id");

        let listBarcodeByID = listBarcode.filter(item => item.id == id);

        $("#tableBarcode").empty();

        if (listBarcodeByID.length > 0) {
            listBarcodeByID.forEach((item, index) => {
                $("#tableBarcode").append(`
                    <tr>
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