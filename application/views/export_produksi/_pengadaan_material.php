<div class="card shadow mt-3">
    <div class="card-header text-left">
        <div class="row">
            <div class="col-2"><h6>Lokasi</h6></div>
            <div class="col"><h6>: <?= $lokasi->e_lokasi_name ?></h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Kode Barang</h6></div>
            <div class="col"><h6>: <?= $product->i_material ?></h6></div>
        </div>
        <div class="row">
            <div class="col-2"><h6>Nama Barang</h6></div>
            <div class="col"><h6>: <?= $product->e_material_name ?></h6></div>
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
                    <th data-align="center" class="table-success">Masuk</th>
                    <th data-align="center" colspan="2" class="table-danger">Keluar</th>
                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                </tr>
                <tr>
                    <th data-field="n_masuk_1" data-align="center" class="table-success">Dari<br/>Pengesetan</br>(Baru)</th>
                    <th data-field="n_keluar1" data-align="center" class="table-danger">Dari<br/>Pengesetan<br/>(Pengganti)</th>
                    <th data-field="n_keluar2" data-align="center" class="table-danger">Retur<br/>Gudang<br/>Acc</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $q_saldo_awal = 0;
                    $q_saldo_akhir = null; 
                    $q_masuk_1 = 0;
                    $q_keluar_1 = 0;
                    $q_keluar_2 = 0;
                    
                    foreach ($detail->result() as $row) { ?>
                    <tr>
                        <?php 
                        /* hitung total */
                        $q_masuk_1 += $row->n_masuk_1;
                        $q_keluar_1 += $row->n_keluar_1;
                        $q_keluar_2 += $row->n_keluar_2;

                        $n_saldo_akhir = ($row->n_masuk_1 - ($row->n_keluar_1 + $row->n_keluar_2));
                        
                        if ($q_saldo_akhir == null) {
                            $q_saldo_akhir = $row->n_saldo_awal;
                            $q_saldo_awal = $row->n_saldo_awal;
                        } else {
                            $q_saldo_akhir += (int) $n_saldo_akhir;
                        }

                        ?>
                        <td>
                            <?php if ($row->d_document != null) { ?>
                                <?= date('d F Y', strtotime($row->d_document) ?? false) ?>
                            <?php } ?>
                        </td>
                        <td><?= $row->i_document ?></td>
                        <td><?= $row->e_jenis_name ?></td>
                        <td><?= $row->i_referensi ?></td>
                        <td><?= $row->pengirim_or_tujuan ?></td>
                        <td><?= formatRoundOrInt($row->n_saldo_awal) ?></td>
                        <td><?= formatRoundOrInt($row->n_masuk_1) ?></td>
                        <td><?= formatRoundOrInt($row->n_keluar_1) ?> </td>
                        <td><?= formatRoundOrInt($row->n_keluar_2) ?> </td>
                        <td><?= formatRoundOrInt($row->n_saldo_akhir) ?> </td>
                    </tr>
                <?php } ?>
                    <tr class="bt-3">                        
                        <td class="bt-3" colspan="5" style="text-align: left;"><b>Total</b></td>   
                        <td><?= formatRoundOrInt($q_saldo_awal) ?></td>
                        <td><?= formatRoundOrInt($q_masuk_1) ?></td>
                        <td><?= formatRoundOrInt($q_keluar_1) ?> </td>
                        <td><?= formatRoundOrInt($q_keluar_2) ?> </td>
                        <td><?= formatRoundOrInt($q_saldo_akhir) ?> </td>
                    </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">
        <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
    </div>            
</div>


