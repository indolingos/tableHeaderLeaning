<style>
    .modal-lg,
    .modal-xl {
        max-width: 90vw !important;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                        <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Periode Forecast Jahit</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="" disabled="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="hidden" name="idocumentold" id="ifccuttingold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" required="" id="ifccutting" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="hidden" id="idforecast" name="idforecast" required="" value="<?= $data->id_referensi; ?>">
                                <input type="hidden" id="iperiode" name="iperiode" required="" value="<?= $data->tahun . $data->bulan; ?>">
                                <input type="text" class="form-control input-sm" readonly value="<?= $this->fungsi->mbulan($data->bulan) . ' ' . $data->tahun; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','3','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Item</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table inverse-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th width="3%;" class="text-center">No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Warna</th>
                                <th>Size</th>
                                <th class="text-center">Sisa Schedule<br>Berjalan
                                    <button type="button" id="" class="btn-inverse btm-sm" style="display: inline-block;"
                                        data-toggle="popover"
                                        data-placement="top"
                                        data-trigger="hover"
                                        data-content="Belum Otomatis, Diset Default 0">
                                        <i class="fa fa-exclamation-triangle text-white"></i>
                                    </button>
                                </th>
                                <th class="text-center">Stock<br>Pengadaan
                                    <button type="button" id="" class="btn-inverse btm-sm" style="display: inline-block;"
                                        data-toggle="popover"
                                        data-placement="top"
                                        data-trigger="hover"
                                        data-content="Stok Pengadaan = Stok On Hand Gudang Pengadaan">
                                        <i class="fa fa-exclamation-triangle text-white"></i>
                                    </button>
                                </th>
                                <th class="text-center">Stock<br>Pengesetan
                                    <button type="button" id="" class="btn-inverse btm-sm" style="display: inline-block;"
                                        data-toggle="popover"
                                        data-placement="top"
                                        data-trigger="hover"
                                        data-content="Stok Pengesetan = Stok On Hand Gudang Pengesetan (Max Set)">
                                        <i class="fa fa-exclamation-triangle text-white"></i>
                                    </button>
                                </th>
                                <th class="text-center">Sisa Permintaan<br>Cutting
                                    <button type="button" id="" class="btn-inverse btm-sm" style="display: inline-block;"
                                        data-toggle="popover"
                                        data-placement="top"
                                        data-trigger="hover"
                                        data-content="Belum Otomatis, Diset Default 0">
                                        <i class="fa fa-exclamation-triangle text-white"></i>
                                    </button>
                                </th>
                                <th class="text-center">Kondisi Stock<br>Persiapan Cutting
                                    <button type="button" id="" class="btn-inverse btm-sm" style="display: inline-block;"
                                        data-toggle="popover"
                                        data-placement="top"
                                        data-trigger="hover"
                                        data-content="Kondisi Stock Persiapan Cutting = ((Stok Pengadaan + Stok Pengesetan + Sisa Permintaan Cutting) - Sisa Schedule Berjalan)">
                                        <i class="fa fa-exclamation-triangle text-white"></i>
                                    </button>
                                </th>
                                <th class="text-center">Schedule Jahit
                                    <button type="button" id="" class="btn-inverse btm-sm" style="display: inline-block;"
                                        data-toggle="popover"
                                        data-placement="top"
                                        data-trigger="hover"
                                        data-content="Schedule Jahit = Dokumen Schedule Jahit yang Dipilih">
                                        <i class="fa fa-exclamation-triangle text-white"></i>
                                    </button>
                                </th>
                                <th class="text-right">Total Sisa</th>
                                <th class="text-right">Up Qty</th>
                                <th class="text-right">FC Cutting</th>
                                <th class="text-center table-danger">Suggest <br> ke Bawah</th>
                                <th class="text-center table-danger">Suggest <br> ke Atas</th>
                                <th class="text-center table-danger"><i class="fa fa-info fa-lg"></i></th>
                                <!-- <th class="text-right">Set</th>
                                <th class="text-right">Jumlah Gelar</th>
                                <th>Material</th>
                                <th class="text-right">FC yg<br>Dibudgetkan</th>
                                <th class="text-right">Total Qty<br>Kain Utama</th> -->
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0;
                            $group = "";
                            foreach ($datadetail as $key) {
                                $i++;
                                $no++;
                                /* $sisa_schedule = $key->n_sisa_schedule_berjalan;
                                $stok_pengadaan = $key->n_stock_pengadaan;
                                $stok_pengesetan = $key->n_stock_pengesetan;
                                $sisa_permintaan = $key->n_sisa_permintaan_cutting;
                                $kondisi_stock = ($stok_pengadaan + $stok_pengesetan + $sisa_permintaan) - $sisa_schedule;
                                $schedule_jahit = $key->n_schedule_jahit;
                                $total_sisa = $schedule_jahit - ($kondisi_stock);

                                if ($total_sisa < 0) {
                                    $total_sisa = 0;
                                }; */

                                /* $up_qty = $key->n_up_cutting;
                                $fc_cutting = $total_sisa + $up_qty; */
                                /* $v_set = $key->v_set;
                                $v_gelar = 0;
                                if ($v_set > 0) {
                                    $v_gelar = $fc_cutting / $v_set;
                                } */
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no; ?></td>
                                    <td><?= $key->i_product_wip; ?></td>
                                    <td><?= ucwords(strtolower($key->e_product_wipname)); ?></td>
                                    <td><?= ucwords(strtolower($key->e_color_name)); ?></td>
                                    <td><?= ucwords(strtolower($key->e_size_remark)); ?></td>
                                    <td class="text-right"><?= $key->n_sisa_schedule_berjalan; ?></td>
                                    <td class="text-right"><?= $key->n_stock_pengadaan; ?></td>
                                    <td class="text-right"><?= $key->n_stock_pengesetan; ?></td>
                                    <td class="text-right"><?= $key->n_sisa_permintaan_cutting; ?></td>
                                    <td class="text-right"><?= $key->n_kondisi_stock; ?></td>
                                    <td class="text-right"><?= $key->n_schedule_jahit; ?></td>
                                    <td class="text-right"><?= $key->n_total_sisa; ?></td>
                                    <td class="text-right"><?= $key->n_qty_up; ?></td>
                                    <td class="text-right">
                                        <?= $key->n_fc_cutting; ?>
                                        <input type="hidden" name="n_fc_cutting<?= $i; ?>" id="n_fc_cutting<?= $i; ?>" value="<?= $key->n_fc_cutting; ?>">
                                        <input type="hidden" name="id_product_wip<?= $i; ?>" id="id_product_wip<?= $i; ?>" value="<?= $key->id_product_wip; ?>">
                                        <input type="hidden" name="n_kpk<?= $i; ?>" id="n_kpk<?= $i; ?>" value="<?= $key->n_kpk; ?>">
                                    </td>
                                    <td class="text-right table-danger"><?= $key->n_fc_cutting_suggest_down; ?></td>
                                    <td class="text-right table-danger"><?= $key->n_fc_cutting_suggest_up; ?></td>
                                    <td>
                                        <a href="#" onclick="get_info('<?= $i; ?>'); return false;"><i class="fa fa-info-circle fa-lg"></i></a>
                                    </td>
                                    <!-- <td class="text-right"><?= $v_set; ?></td>
                                    <td class="text-right"><?= $v_gelar; ?></td>
                                    <td><?= $key->material; ?></td>
                                    <td class="text-right"><?= $key->n_fc_produksi_dibadgetkan; ?></td>
                                    <td class="text-right"><?= $key->n_qty_kain_utama; ?></td> -->
                                    <td><?= $key->e_remark; ?></td>
                                </tr>
                            <?php
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
    <!-- Modal HTML -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Detail Suggest</h5>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        $('.select2').select2();
        /* fixedtable($('#tabledatay')); */
        var $table = $('#tabledatay');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 400,
                // columns          : columns,
                // data             : data,
                search: true,
                showColumns: true,
                // showToggle       : true,
                // clickToSelect    : true,
                fixedColumns: true,
                fixedNumber: 4,
                // fixedRightNumber: 1
            })
        }

        $(function() {
            buildTable($table)
            setTimeout(function () {
                popokver();
            }, 300);
        })

        $('#close').click(function() {
            // Close the modal
            $('#exampleModal').modal('hide');
        });
    });

    function get_info(i) {
        console.log(i);

        let _fc_cutting = $('#n_fc_cutting' + i).val();
        let kpk = $('#n_kpk' + i).val();
        let id_product_wip = $('#id_product_wip' + i).val();
        $.ajax({
            type: "post",
            data: {
                'id_product_wip': id_product_wip,
                'fc': _fc_cutting,
                'kpk': kpk,
            },
            url: '<?= base_url($folder . '/cform/get_info'); ?>',
            dataType: "json",
            success: function(data) {
                if (data.length > 0) {
                    let tr = '';
                    let no = 0;
                    for (let i = 0; i < data.length; i++) {
                        no++;
                        let i_material = data[i]['i_material'];
                        let e_material_name = data[i]['e_material_name'];
                        let set = data[i]['v_set'];
                        let n_set = data[i]['n_set'];
                        let pengali = data[i]['pengali'];
                        let n_kurang = data[i]['n_kurang'];
                        let n_lebih = data[i]['n_lebih'];
                        tr += `<tr><td>${no}</td>
                        <td class="text-left">${i_material}</td>
                        <td class="text-left">${e_material_name}</td>
                        <td class="text-right">${set}</td>
                        <td class="text-right">${n_set/1}</td>
                        <td class="text-right">${n_kurang/1}</td>
                        <td class="text-right">${pengali/1}</td>
                        <td class="text-right">${n_lebih/1}</td>
                        </tr>`;

                    }
                    $('#exampleModalLabel').text('FC Cutting = ' + _fc_cutting);
                    $('.modal-body').html(`<table class="table color-table success-table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Set</th>
                                    <th>Next Set</th>
                                    <th>Qty Kurang</th>
                                    <th>Max Set</th>
                                    <th>Qty Lebih</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tr}
                            </tbody>
                        </table>
                    </div>`);

                    // Show the modal
                    $('#exampleModal').modal('show');
                }
            },
            error: function() {
                console.log('Error :)');
            }
        });
    }
</script>
