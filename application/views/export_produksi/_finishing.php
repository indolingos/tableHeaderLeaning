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
                    <th rowspan="2" data-field="n_saldo_awal_repair" data-align="right" class="table-warning">Sawal<br>Repair</th>
                    <th data-align="center" colspan="6" class="table-success">Masuk</th>
                    <th data-align="center" colspan="7" class="table-danger">Keluar</th>
                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                    <th rowspan="2" data-field="n_saldo_akhir_repair" data-align="right" class="table-warning">Sakhir<br>Repair</th>
                </tr>
                <tr>
                    <th data-field="n_masuk_1" data-align="center" class="table-success">Dari<br/>Unit Jahit</br>Terima BJ</th>
                    <th data-field="n_masuk_2" data-align="center" class="table-success">Dari<br/>Unit Jahit<br/>Terima Repair</th>
                    <th data-field="n_masuk_3" data-align="center" class="table-success">Dari<br/>Gudang Jadi</th>
                    <th data-field="n_masuk_6" data-align="center" class="table-success">Dari<br/>Packing<br/>Bagus</th>
                    <th data-field="n_masuk_4" data-align="center" class="table-success">Dari<br/>Packing<br/>Repair</th>
                    <th data-field="n_masuk_5" data-align="center" class="table-success">Dari<br/>Makloon</th>
                    <th data-field="n_keluar_1" data-align="center" class="table-danger">Ke<br/>Packing<br>Bagus</th>
                    <th data-field="n_keluar_7" data-align="center" class="table-danger">Ke<br/>Packing<br>Repair</th>
                    <th data-field="n_keluar_2" data-align="center" class="table-danger">Ke<br/>Gudang Jadi</th>
                    <th data-field="n_keluar_3" data-align="center" class="table-danger">Ke<br/>Gudang Jadi<br/>Grade B</th>
                    <th data-field="n_keluar_4" data-align="center" class="table-warning">Ke<br/>Unit Jahit</th>
                    <th data-field="n_keluar_5" data-align="center" class="table-danger">Ke<br/>Lain-lain</th>
                    <th data-field="n_keluar_6" data-align="center" class="table-danger">Ke<br/>Makloon</th>
                </tr>
            </thead>
            <tbody>
                <?php $q_saldo_akhir = null; $q_saldo_akhir_repair = null;
                        $q_masuk_1 = 0; $q_masuk_2 = 0; $q_masuk_3 = 0; $q_masuk_4 = 0; $q_masuk_5 = 0; $q_masuk_6 = 0;
                        $q_keluar_1 = 0; $q_keluar_2 = 0; $q_keluar_3 = 0; $q_keluar_4 = 0; $q_keluar_5 = 0; $q_keluar_6 = 0; $q_keluar_7 = 0;

                    foreach ($detail->result() as $row) { ?>
                    <tr>
                        <?php 
                        if ($row->i_document == 'SALDO AWAL') {
                            $row->d_document = date('d F Y', strtotime($d_from));
                        }                                

                        /** format bulan indonesia */
                        $d_document = date('d F Y', strtotime($row->d_document));
                        $d_document = format_bulan($d_document);

                        /** hitung total */
                        
                        $q_masuk_1 += $row->n_masuk_1;
                        $q_masuk_2 += $row->n_masuk_2;
                        $q_masuk_3 += $row->n_masuk_3;
                        $q_masuk_4 += $row->n_masuk_4;
                        $q_masuk_5 += $row->n_masuk_5;
                        $q_masuk_6 += $row->n_masuk_6;
                        
                        $q_keluar_1 += $row->n_keluar_1;
                        $q_keluar_2 += $row->n_keluar_2;
                        $q_keluar_3 += $row->n_keluar_3;
                        $q_keluar_4 += $row->n_keluar_4;
                        $q_keluar_5 += $row->n_keluar_5;
                        $q_keluar_6 += $row->n_keluar_6;
                        $q_keluar_7 += $row->n_keluar_7;

                        if ($q_saldo_akhir == null) {
                            $q_saldo_akhir = $row->n_saldo_awal;
                        } else {
                            $q_saldo_akhir += (int) $row->n_saldo_akhir;
                        }

                        if ($q_saldo_akhir_repair == null) {
                            $q_saldo_akhir_repair = $row->n_saldo_awal_repair;
                        } else {
                            $q_saldo_akhir_repair += (int) $row->n_saldo_akhir_repair;
                        }                        
                        ?>                        
                        <td><?= $d_document ?></td>
                        <td><?= $row->i_document ?></td>
                        <td><?= $row->e_jenis_name ?></td>
                        <td><?= $row->i_referensi ?></td>
                        <td><?= $row->pengirim_or_tujuan ?></td>
                        <td><?= $row->n_saldo_awal ?></td>
                        <td><?= $row->n_saldo_awal_repair ?></td>
                        <td><?= number_format($row->n_masuk_1) ?></td>
                        <td><?= number_format($row->n_masuk_2) ?> </td>
                        <td><?= number_format($row->n_masuk_3) ?> </td>
                        <td><?= number_format($row->n_masuk_6) ?> </td>
                        <td><?= number_format($row->n_masuk_4) ?> </td>
                        <td><?= number_format($row->n_masuk_5) ?> </td>
                        <td><?= number_format($row->n_keluar_1) ?> </td>
                        <td><?= number_format($row->n_keluar_7) ?> </td>
                        <td><?= number_format($row->n_keluar_2) ?> </td>
                        <td><?= number_format($row->n_keluar_3) ?> </td>
                        <td><?= number_format($row->n_keluar_4) ?> </td>
                        <td><?= number_format($row->n_keluar_5) ?> </td>
                        <td><?= number_format($row->n_keluar_6) ?> </td>
                        <td><?= number_format($q_saldo_akhir) ?> </td>
                        <td><?= number_format($q_saldo_akhir_repair) ?> </td>
                    </tr>
                <?php } ?>
                    <tr class="bt-3">
                        <td class="bt-3" colspan="5" style="text-align: left;"><b>Total</b></td>   
                        <td><?= $row->n_saldo_awal ?></td>
                        <td><?= $row->n_saldo_awal_repair ?></td>                         
                        <td><?= number_format($q_masuk_1) ?></td>
                        <td><?= number_format($q_masuk_2) ?> </td>
                        <td><?= number_format($q_masuk_3) ?> </td>
                        <td><?= number_format($q_masuk_6) ?> </td>
                        <td><?= number_format($q_masuk_4) ?> </td>
                        <td><?= number_format($q_masuk_5) ?> </td>
                        <td><?= number_format($q_keluar_1) ?> </td>
                        <td><?= number_format($q_keluar_7) ?> </td>
                        <td><?= number_format($q_keluar_2) ?> </td>
                        <td><?= number_format($q_keluar_3) ?> </td>
                        <td><?= number_format($q_keluar_4) ?> </td>
                        <td><?= number_format($q_keluar_5) ?> </td>
                        <td><?= number_format($q_keluar_6) ?> </td>
                        <td><?= number_format($q_saldo_akhir) ?> </td>
                        <td><?= number_format($q_saldo_akhir_repair) ?> </td>
                    </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">
        <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
    </div>            
</div>


