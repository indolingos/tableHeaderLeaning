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
            <div class="col-2"><h6>Tanggal</h6></div>
            <div class="col"><h6>: <?= format_bulan($d_from) . ' s/d ' . format_bulan($d_to); ?></h6></div>
        </div>
    </div>
    <div class="card-body">
        <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="750" data-search="true" data-pagination="false" data-page-list="[0]" data-url="false" data-fixed-columns="true" data-fixed-number="2">
            <thead>
                <tr>
                    <th class="table-light" rowspan="2" data-field="id" data-align="center">Tanggal</th>
                    <th class="table-light" rowspan="2" data-field="kode">Nomor<br/>Dokumen</th>
                    <th class="table-light" rowspan="2" data-field="nama">Jenis<br/>Barang</th>
                    <th class="table-light" rowspan="2" data-field="warna">Nomor<br/>Referensi</th>
                    <th class="table-light" rowspan="2" data-field="size">Pengirim/<br/>Tujuan</th>
                    <th data-align="left" rowspan="2" class="table-primary" data-field="n_saldo_awal">Saldo<br/>Awal</th>
                    <th data-align="center" class="table-success">Masuk</th>
                    <th data-align="center" colspan="2" class="table-danger">Keluar</th>
                    <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-success">Sakhir<br>Bagus</th>
                </tr>
                <tr>
                    <th data-field="n_masuk_1" data-align="center" class="table-success">Dari<br/>Gudang</br>Bahan Baku</th>
                    <th data-field="n_keluar_1" data-align="center" class="table-danger">STB<br/>Cutting</br></th>
                    <th data-field="n_keluar_2" data-align="center" class="table-danger">Retur<br/>Ke Gudang<br/>Bahan Baku</th>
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
                        <td><?= $row->n_masuk_1 ?></td>
                        <td><?= $row->n_keluar_1 ?></td>
                        <td><?= $row->n_keluar_2 ?></td>
                        <th><?= $row->n_saldo_akhir ?></th>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">
        <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
    </div>            
</div>


