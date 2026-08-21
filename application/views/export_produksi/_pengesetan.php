<div class="card shadow mt-3">
    <div class="card-header text-left">
        <div class="row">
            <div class="col-2"><h6>Lokasi</h6></div>
            <div class="col"><h6>: <?= $lokasi->e_lokasi_name ?></h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Kode Barang</h6></div>
            <div class="col"><h6>: <?= $product->i_product_wip ?></h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Nama Barang</h6></div>
            <div class="col"><h6>: <?= $product->e_product_wipname ?></h6></div>
        </div>
        <?php if (@$_GET['report_type'] != null && $_GET['report_type']== 'produk') { ?>
            
        <?php } else { ?>            
            <div class="row">
                <div class="col-2"><h6>Kode Panel</h6></div>
                <div class="col"><h6>: <?= $product->i_panel ?></h6></div>
            </div>
            <div class="row">
                <div class="col-2"><h6>Bagian</h6></div>
                <div class="col"><h6>: <?= $product->bagian ?></h6></div>
            </div>
            <div class="row">
                <div class="col-2"><h6>Jenis Kain</h6></div>
                <div class="col"><h6>: <?= $product->e_material_name . " [" . $product->i_material . "]" ?></h6></div>
            </div>
        <?php } ?>
        <div class="row">
            <div class="col-2"><h6>Tanggal</h6></div>
            <div class="col"><h6>: <?= format_bulan($d_from) . ' s/d ' . format_bulan($d_to); ?></h6></div>
        </div>
    </div>
    <div class="card-body">
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="480" data-search="true" data-pagination="false" data-page-list="[0]" data-url="false" data-fixed-columns="true" data-fixed-number="2">
            <thead>
                <tr>
                    <th class="table-light" rowspan="2" data-field="id" data-align="center">Tanggal</th>
                    <th class="table-light" rowspan="2" data-field="kode">Nomor<br/>Dokumen</th>
                    <th class="table-light" rowspan="2" data-field="nama">Jenis<br/>Barang</th>
                    <th class="table-light" rowspan="2" data-field="warna">Nomor<br/>Referensi</th>
                    <th class="table-light" rowspan="2" data-field="size">Pengirim/<br/>Tujuan</th>
                    <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                    <th data-align="center" colspan="5" class="table-success">Masuk Dari</th>
                    <th data-align="center" colspan="4" class="table-danger">Keluar Ke</th>
                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                </tr>
                <tr>
                    <th data-field="n_masuk_cutting_bagus" data-align="center" class="table-success">Dari Cutting</th>
                    <th data-field="n_masuk_cutting_repair" data-align="center" class="table-success">Dari Cutting<br/>Pihak<br/>Pengesetan</th>
                    <th data-field="n_masuk_retur_pengadaan" data-align="center" class="table-success">Dari <br/>Pengadaan</th>
                    <th data-field="n_masuk_makloon" data-align="center" class="table-success">Dari Makloon</th>
                    <th data-field="n_masuk_konversi" data-align="center" class="table-success">Konversi Stok</th>
                    <th data-field="n_keluar_cutting_baru" data-align="center" class="table-danger">Ke<br/>Pengadaan<br/>Set (Baru)</th>
                    <th data-field="n_keluar_cutting_ganti" data-align="center" class="table-danger">Ke<br/>Pengadaan<br>Set (Pengganti)</th>
                    <th data-field="n_keluar_makloon" data-align="center" class="table-danger">ke<br/>Makloon</th>
                    <th data-field="n_keluar_konversi" data-align="center" class="table-danger">Konversi Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detail->result() as $row) { ?>
                    <tr>
                        <td>
                            <?php if ($row->d_document != null) { ?>
                                <?= date('d F Y', strtotime($row->d_document) ?? false) ?>
                            <?php } ?>
                        </td>
                        <td><?= $row->i_document ?></td>
                        <td><?= $row->e_jenis_name ?></td>
                        <td><?= $row->i_referensi ?></td>
                        <td><?= $row->pengirim_or_tujuan ?></td>
                        <td><?= $row->n_saldo_awal ?></td>
                        <td><?= number_format($row->n_masuk_cutting_bagus) ?></td>
                        <td><?= number_format($row->n_masuk_cutting_repair) ?> </td>
                        <td><?= number_format($row->n_masuk_retur_pengadaan) ?> </td>
                        <td><?= number_format($row->n_masuk_makloon) ?> </td>
                        <td><?= number_format($row->n_keluar_cutting_baru) ?> </td>
                        <td><?= number_format($row->n_keluar_cutting_ganti) ?> </td>
                        <td><?= number_format($row->n_keluar_makloon) ?> </td>
                        <td><?= number_format($row->n_saldo_akhir) ?> </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">
        <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
    </div>            
</div>


