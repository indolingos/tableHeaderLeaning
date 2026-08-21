<div class="container-fluid pt-4">
    <div class="row justify-content-center mb-4">
        <h3><b>FORMULIR PERMINTAAN BAHAN BAKU</b></h3>
    </div>
    <div class="row mb-4">
        <div class="col-4">
            <div class="row">
                <div class="col-5"><b>TANGGAL FORMULIR</b></div>
                <div class="col-7">: <?= format_bulan($row->d_document) ?></div>
            </div>
            <div class="row">
                <div class="col-5"><b>UNTUK SCHEDULE</b></div>
                <div class="col-7">: 
                    <?php /* custom_helper */ 
                    $_month = substr($row->i_periode, -2);
                    echo month($_month);
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-5"><b>KETERANGAN</b></div>
                <div class="col-7">: <?= $row->e_remark ?></div>
            </div>
        </div>
        <div class="col-8">
            <div class="row">
                <div class="col-3"><b>NAMA & KODE BARANG</b></div>
                <div class="col-9">: <?= $row->i_product_wip . ' ~ ' . $row->e_product_wipname ?></div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="table table-responsive container-fluid">
            <table class="table table-hovered table-bordered">
                <thead>
                    <tr>
                        <th colspan="7" style="text-align:center;">PERMINTAAN</th>
                        <th colspan="8" style="text-align:center;">PEMENUHAN BARANG</th>
                        <th colspan="5" style="text-align:center;">INFORMASI</th>
                    </tr>
                    <tr>
                        <th rowspan="2">Nama Barang</th>
                        <th rowspan="2">Jml</th>
                        <th rowspan="2">Nama Bahan</th>
                        <th>Gelaran</th>
                        <th>Set</th>
                        <th>Jml</th>
                        <th>Panjang</th>
                        <th rowspan="2">TGL</th>
                        <th rowspan="2">SJ</th>
                        <th rowspan="2">1</th>
                        <th rowspan="2">2</th>
                        <th rowspan="2">3</th>
                        <th rowspan="2">4</th>
                        <th rowspan="2">5</th>
                        <th rowspan="2">6</th>
                        <th rowspan="2">Warna</th>
                        <th rowspan="2">FC Cut</th>
                        <th rowspan="2">Ket<br/>Cut</th>
                        <th rowspan="2">Stok<br/>Pengadaan</th>
                        <th rowspan="2">Keterangan</th>
                    </tr>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Gelaran</th>
                        <th>Kain</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($row->items)) { $all_material = $row->items; ?>
                        <?php foreach ($all_material as $material) { $material = (object) $material;  ?>
                            <tr>
                                <td><?= $material->i_material ?></td>
                                <td><?= $material->n_fc_cutting ?></td>
                                <td><?= $material->e_material_name ?></td>
                                <td><?= $material->v_gelar ?></td>
                                <td><?= $material->v_set ?></td>
                                <td>
                                    <?php /** jumlah gelaran = n_fc_cutting / v_set */
                                    $jumlah_gelaran = $material->n_fc_cutting / $material->v_set;
                                    echo number_format($jumlah_gelaran, 2);
                                    ?>
                                </td>
                                <td>
                                    <?php /** panjang kain = gelaran * jumlah_gelaran */
                                    $panjang_kain = $material->v_gelar * $jumlah_gelaran;
                                    echo number_format($panjang_kain, 2);
                                    ?>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td> <!-- warna -->
                                <td><?= $material->n_fc_cutting ?></td>
                                <td></td> <!-- Ket Cut -->
                                <td><?= $material->n_stock_pengadaan ?></td> <!-- Stok Pengadaan -->
                                <td></td> <!-- Keterangan -->
                            </tr>
                        <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="container-fluid" style="width: 100%;">
            <div class="justify-content-end" style="display: flex;">
                <div class="col-2 text-left p-2 mx-2" style="border: 1px solid #333; min-height: 20px; display: flex; flex-direction: column; flex-wrap: wrap-reverse; justify-content: space-between">
                    <h5 style="margin-bottom: 10px;">Tgl:</h5>
                    <span>Disetujui: <b><?= check_constant('DisetujuiFCCutting') ?></b></span>
                </div>
                <div class="col-2 text-left p-2 mx-2" style="border: 1px solid #333; min-height: 20px; display: flex; flex-direction: column; flex-wrap: wrap-reverse; justify-content: space-between">
                    <h5 style="margin-bottom: 10px;">Tgl:</h5>
                    <span>Diperiksa: <b><?= check_constant('DiperiksaFCCutting') ?></b></span>
                </div>
                <div class="col-2 text-left p-2 ml-2" style="border: 1px solid #333; min-height: 20px; display: flex; flex-direction: column; flex-wrap: wrap-reverse; justify-content: space-between">
                    <h5 style="margin-bottom: 10px;">Tgl:</h5>
                    <span>Dibuat: <b><?= check_constant('DibuatFCCutting') ?></b></span>
                </div>
            </div>
        </div>
    </div>
</div>