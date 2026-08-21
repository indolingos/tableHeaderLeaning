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
        <div class="row">
            <div class="col-2"><h6>Warna</h6></div>
            <div class="col"><h6>: <?= $product->e_color_name ?></h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Size</h6></div>
            <div class="col"><h6>: <?= $product->e_size_name ?></h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Satuan</h6></div>
            <div class="col"><h6>: <?= $product->e_satuan_name ?></h6></div>
        </div>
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
                    <th data-align="center" colspan="3" class="table-success">Masuk</th>
                    <th data-align="center" colspan="5" class="table-danger">Keluar</th>
                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                </tr>
                <tr>
                    <th data-field="n_masuk_set_bagus" data-align="center" class="table-success">Dari<br/>Pengesetan</br>(Baru)</th>
                    <th data-field="n_masuk_set_repair" data-align="center" class="table-success">Dari<br/>Pengesetan<br/>(Pengganti)</th>
                    <th data-field="n_masuk_retur_jahit" data-align="center" class="table-success">Dari<br/>Unit Jahit<br/>(Retur BB)</th>
                    <th data-field="n_keluar_jahit" data-align="center" class="table-danger">Ke Unit Jahit<br/>(BB Lengkap)</th>
                    <th data-field="n_keluar_retur_jahit" data-align="center" class="table-danger">Ke Unit Jahit<br/>Kirim Retur BB<br/>(Sudah dilengkapi)</th>
                    <th data-field="n_keluar_packing" data-align="center" class="table-danger">Ke Unit Packing<br/>(BB Lengkap)</th>
                    <th data-field="n_keluar_retur_packing" data-align="center" class="table-danger">Ke Unit Packing<br/>Kirim Retur BB<br/>(Sudah dilengkapi)</th>
                    <th data-field="n_keluar_retur_set" data-align="center" class="table-danger">Retur<br/>ke<br/>Pengesetan</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $q_saldo_awal = 0;
                    $q_masuk_set_bagus = 0;
                    $q_masuk_set_repair = 0;
                    $q_masuk_retur_jahit = 0;
                    $q_keluar_jahit = 0;
                    $q_keluar_retur_jahit = 0;
                    $q_keluar_packing = 0;
                    $q_keluar_retur_packing = 0;
                    $q_keluar_retur_set = 0;
                    $q_saldo_akhir = null;
                ?>
                <?php foreach ($detail->result() as $row) { ?>
                    <?php 
                    $q_masuk_set_bagus += $row->n_masuk_set_bagus;
                    $q_masuk_set_repair += $row->n_masuk_set_repair;
                    $q_masuk_retur_jahit += $row->n_masuk_retur_jahit;
                    $q_keluar_jahit += $row->n_keluar_jahit;
                    $q_keluar_retur_jahit += $row->n_keluar_retur_jahit;
                    $q_keluar_packing += $row->n_keluar_packing;
                    $q_keluar_retur_packing += $row->n_keluar_retur_packing;
                    $q_keluar_retur_set += $row->n_keluar_retur_set;

                    if ($q_saldo_akhir == null) {
                        $q_saldo_akhir = $row->n_saldo_awal;
                        $q_saldo_awal = $row->n_saldo_awal;
                    } else {
                        $q_saldo_akhir += (int) $row->n_saldo_akhir;
                    } ?>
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
                        <td><?= number_format($row->n_masuk_set_bagus) ?></td>
                        <td><?= number_format($row->n_masuk_set_repair) ?> </td>
                        <td><?= number_format($row->n_masuk_retur_jahit) ?> </td>
                        <td><?= number_format($row->n_keluar_jahit) ?> </td>
                        <td><?= number_format($row->n_keluar_retur_jahit) ?> </td>
                        <td><?= number_format($row->n_keluar_packing) ?> </td>
                        <td><?= number_format($row->n_keluar_retur_packing) ?> </td>
                        <td><?= number_format($row->n_keluar_retur_set) ?> </td>
                        <td><?= number_format($row->n_saldo_akhir) ?> </td>
                    </tr>
                <?php } ?>
                    <tr class="bt-3">
                        <td class="bt-3" colspan="5" style="text-align: left;"><b>Total</b></td>   
                        <td><?= $q_saldo_awal ?></td>
                        <td><?= number_format($q_masuk_set_bagus) ?></td>
                        <td><?= number_format($q_masuk_set_repair) ?> </td>
                        <td><?= number_format($q_masuk_retur_jahit) ?> </td>
                        <td><?= number_format($q_keluar_jahit) ?> </td>
                        <td><?= number_format($q_keluar_retur_jahit) ?> </td>
                        <td><?= number_format($q_keluar_packing) ?> </td>
                        <td><?= number_format($q_keluar_retur_packing) ?> </td>
                        <td><?= number_format($q_keluar_retur_set) ?> </td>
                        <td><?= number_format($q_saldo_akhir) ?> </td>
                    </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">
        <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
    </div>            
</div>


