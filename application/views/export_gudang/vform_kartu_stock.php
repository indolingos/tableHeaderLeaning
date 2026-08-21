<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }

        .no-underline {
            text-decoration: none !important;
        }

        .bt-3 {
            border-top: 3px solid #333 !important;
        }

        /* table thead tr:nth-child(1) th:nth-child(7), 
        table tbody tr:not(:last-child) td:nth-child(7), 
        table tbody tr:not(:last-child) td:nth-child(11),
        table tbody tr:not(:last-child) td:nth-child(15){
            border-right: 1px solid rgb(228, 231, 234);
        } */
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-left">
                <div class="row">
                    <div class="col-2">
                        <h6>Lokasi</h6>
                    </div>
                    <div class="col">
                        <h6>: <?= $lokasi->e_lokasi_name ?></h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        <h6>Kode Barang</h6>
                    </div>
                    <div class="col">
                        <h6>: <?= $product->i_product_base . ' ' . $product->e_color_name ?></h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        <h6>Nama Barang</h6>
                    </div>
                    <div class="col">
                        <h6>: <?= $product->e_product_basename ?></h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-2">
                        <h6>Tanggal</h6>
                    </div>
                    <div class="col">
                        <h6>: <?= format_bulan($d_from) . ' s/d ' . format_bulan($d_to); ?></h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="720" data-search="true" data-pagination="false" data-page-list="[0]" data-url="false" data-fixed-columns="true" data-fixed-number="5">
                    <thead>
                        <tr>
                            <th class="table-light" rowspan="2" data-field="id" data-align="center">Tanggal</th>
                            <th class="table-light" rowspan="2" data-field="kode">Nomor<br />Dokumen</th>
                            <th class="table-light" rowspan="2" data-field="nama">Jenis<br />Barang</th>
                            <th class="table-light" rowspan="2" data-field="warna">Nomor<br />Referensi</th>
                            <th class="table-light" rowspan="2" data-field="size">Pengirim/<br />Tujuan</th>
                            <th rowspan="2" data-field="n_saldo_awal" data-align="right" class="table-primary">Sawal<br>Bagus</th>
                            <th rowspan="2" data-field="n_saldo_awal_gradeb" data-align="right" class="table-warning">Sawal<br>Grade B</th>
                            <th data-align="center" colspan="7" class="table-success">Masuk Dari</th>
                            <th data-align="center" colspan="6" class="table-danger">Keluar Ke</th>
                            <th rowspan="2" data-field="n_git_penjualan" data-align="right" class="table-info">GIT<br>Penjualan</th>
                            <th rowspan="2" data-field="n_git_internal" data-align="right" class="table-info">GIT<br>Internal</th>
                            <th rowspan="2" data-field="n_saldo_akhir" data-align="right" class="table-primary">Sakhir<br>Bagus</th>
                            <th rowspan="2" data-field="n_saldo_akhir_gradeb" data-align="right" class="table-warning">Sakhir<br>Grade B</th>
                            <?php /*
                            <th rowspan="2" data-field="n_so" data-align="right" class="table-primary">SO<br>Bagus</th>
                            <th rowspan="2" data-field="n_so_gradeb" data-align="right" class="table-warning">SO<br>Grade B</th>
                            <th rowspan="2" data-field="n_selisih" data-align="right" class="table-primary">Selisih<br>Bagus</th>
                            <th rowspan="2" data-field="n_selisih_gradeb" data-align="right" class="table-warning">Selisih<br>Grade B</th>
                            */ ?>
                        </tr>
                        <tr>
                            <th data-field="n_masuk_supplier" data-align="right" class="table-primary">Dari<br>Supplier</th>
                            <th data-field="n_masuk_bagus" data-align="right" class="table-primary">Packing<br>(Bagus)</th>
                            <th data-field="n_masuk_repair" data-align="right" class="table-primary">Packing<br>(Hasil Perbaikan)</th>
                            <th data-field="n_masuk_gradeb" data-align="right" class="table-warning">Finishing<br>(Grade B)</th>
                            <th data-field="n_masuk_retur" data-align="right" class="table-primary">Pelanggan<br>(Retur)</th>
                            <?php if ($f_pusat == 't') { ?>
                                <th data-field="n_masuk_retur_pusat" data-align="right" class="table-primary">Retur<br>(Bagus)</th>
                            <?php } else { ?>
                                <th data-field="n_masuk_sjp_cabang" data-align="right" class="table-primary">SJP<br>(Bagus)</th>
                            <?php } ?>
                            <th data-field="n_masuk_konversi" data-align="right" class="table-primary">Konversi<br>Stock</th>
                            <th data-field="n_keluar_bagus" data-align="right" class="table-primary">Pelanggan<br>(Bagus)</th>
                            <th data-field="n_keluar_gradeb" data-align="right" class="table-warning">Pelanggan<br>(Grade B)</th>
                            <th data-field="n_keluar_retur_bagus" data-align="right" class="table-primary">Packing<br>(Retur Bagus)</th>
                            <th data-field="n_keluar_endorse" data-align="right" class="table-primary">Endorse<br>(Bagus)</th>
                            <?php if ($f_pusat == 't') { ?>
                                <th data-field="n_keluar_sjp_pusat" data-align="right" class="table-primary">SJP<br>(Bagus)</th>
                            <?php } else { ?>
                                <th data-field="n_keluar_retur_cabang" data-align="right" class="table-primary">Retur<br>(Bagus)</th>
                            <?php } ?>
                            <th data-field="n_keluar_konversi" data-align="right" class="table-primary">Konversi<br>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php /** total summary */
                        $t_saldo_awal = 0;
                        $t_saldo_awal_gradeb = 0;
                        $t_masuk_supplier = 0;
                        $t_masuk_bagus = 0;
                        $t_masuk_repair = 0;
                        $t_masuk_gradeb = 0;
                        $t_masuk_retur = 0;
                        $t_masuk_retur_pusat = 0;
                        $t_masuk_sjp_cabang = 0;
                        $t_masuk_konversi = 0;
                        $t_in_retur_or_sjp = 0;
                        $t_keluar_bagus = 0;
                        $t_keluar_gradeb = 0;
                        $t_keluar_retur_bagus = 0;
                        $t_keluar_endorse = 0;
                        $t_keluar_sjp_pusat = 0;
                        $t_keluar_retur_cabang = 0;
                        $t_keluar_konversi = 0;
                        $t_out_sjp_or_retur = 0;
                        $t_saldo_akhir = 0;
                        $t_saldo_akhir_gradeb = 0;
                        $t_so = 0;
                        $t_so_gradeb = 0;
                        $t_selisih = 0;
                        $t_selisih_gradeb = 0;
                        $t_git_penjualan = 0;
                        $t_git_internal = 0;

                        $q_saldo_akhir = null;
                        $q_saldo_akhir_gradeb = null;
                        ?>
                        <?php foreach ($detail as $row) { ?>
                            <tr>
                                <?php /** saldo awal, ambil tanggal pertama */
                                if ($row->i_document == 'SALDO AWAL') {
                                    $row->d_document = date('d F Y', strtotime($d_from));
                                }

                                /** format bulan indonesia */
                                $d_document = date('d F Y', strtotime($row->d_document));
                                $d_document = format_bulan($d_document);

                                /** hitung total */
                                $t_saldo_awal += $row->n_saldo_awal;
                                $t_saldo_awal_gradeb += $row->n_saldo_awal_gradeb;
                                $t_masuk_supplier += $row->n_masuk_supplier;
                                $t_masuk_bagus += $row->n_masuk_bagus;
                                $t_masuk_repair += $row->n_masuk_repair;
                                $t_masuk_gradeb += $row->n_masuk_gradeb;
                                $t_masuk_retur += $row->n_masuk_retur;
                                $t_masuk_retur_pusat += @$row->n_masuk_retur_pusat;
                                $t_masuk_sjp_cabang += @$row->n_masuk_sjp_cabang;
                                $t_masuk_konversi += @$row->n_masuk_konversi;
                                $t_keluar_bagus += $row->n_keluar_bagus;
                                $t_keluar_gradeb += $row->n_keluar_gradeb;
                                $t_keluar_retur_bagus += $row->n_keluar_retur_bagus;
                                $t_keluar_endorse += $row->n_keluar_endorse;
                                $t_keluar_sjp_pusat += @$row->n_keluar_sjp_pusat;
                                $t_keluar_retur_cabang += @$row->n_keluar_retur_cabang;
                                $t_keluar_konversi += @$row->n_keluar_konversi;
                                $t_saldo_akhir += $row->n_saldo_akhir;
                                $t_saldo_akhir_gradeb += $row->n_saldo_akhir_gradeb;
                                $t_so += $row->n_so;
                                $t_so_gradeb += $row->n_so_gradeb;
                                $t_selisih += $row->n_selisih;
                                $t_selisih_gradeb += $row->n_selisih_gradeb;

                                $in_retur_or_sjp = ($f_pusat == 't') ? $row->n_masuk_retur_pusat : $row->n_masuk_sjp_cabang;
                                $out_sjp_or_retur = ($f_pusat == 't') ? $row->n_keluar_sjp_pusat : $row->n_keluar_retur_cabang;

                                $t_in_retur_or_sjp += $in_retur_or_sjp;
                                $t_out_sjp_or_retur += $out_sjp_or_retur;

                                $t_git_penjualan += $row->n_git_penjualan;
                                $t_git_internal += ($f_pusat == 't') ? $row->n_git_internal_pusat : $row->n_git_internal_cabang;

                                /** hitung saldo */
                                if ($q_saldo_akhir == null) {
                                    $q_saldo_akhir = $row->n_saldo_akhir;
                                } else {
                                    $q_saldo_akhir = $q_saldo_akhir + ($row->n_masuk_bagus + $row->n_masuk_repair + $row->n_masuk_retur + $in_retur_or_sjp + $row->n_masuk_konversi) - ($row->n_keluar_bagus + $row->n_keluar_retur_bagus + $row->n_keluar_endorse + $out_sjp_or_retur + $row->n_keluar_konversi);
                                }

                                if ($q_saldo_akhir_gradeb == null) {
                                    $q_saldo_akhir_gradeb = $row->n_saldo_akhir_gradeb;
                                } else {
                                    $q_saldo_akhir_gradeb =
                                        $q_saldo_akhir_gradeb + $row->n_masuk_gradeb - $row->n_keluar_gradeb;
                                }

                                ?>
                                <td><span><?= $d_document ?></span></td>
                                <td><span><?= $row->i_document ?></span></td>
                                <td><span><?= $row->e_jenis_name ?></span></td>
                                <td><span><?= $row->i_doc_referensi ?></span></td>
                                <td><span><?= $row->pengirim_or_tujuan ?></span></td>
                                <td><span><?= $row->n_saldo_awal ?></span></td>
                                </td>
                                <td><span><?= $row->n_saldo_awal_gradeb ?></span></td>
                                </td>
                                <td><span><?= $row->n_masuk_supplier ?></span></td>
                                </td>
                                <td><span><?= $row->n_masuk_bagus ?></span></td>
                                </td>
                                <td><span><?= $row->n_masuk_repair ?></span></td>
                                </td>
                                <td><span><?= $row->n_masuk_gradeb ?></span></td>
                                </td>
                                <td><span><?= $row->n_masuk_retur ?></span></td>
                                </td>
                                <td><span><?= $in_retur_or_sjp ?></span></td>
                                </td>
                                <td><span><?= $row->n_masuk_konversi ?></span></td>
                                </td>
                                <td><span><?= $row->n_keluar_bagus ?></span></td>
                                </td>
                                <td><span><?= $row->n_keluar_gradeb ?></span></td>
                                </td>
                                <td><span><?= $row->n_keluar_retur_bagus ?></span></td>
                                </td>
                                <td><span><?= $row->n_keluar_endorse ?></span></td>
                                </td>
                                <td><span><?= $out_sjp_or_retur ?></span></td>
                                </td>
                                <td><span><?= $row->n_keluar_konversi ?></span></td>
                                </td>
                                <td><span><?= $row->n_git_penjualan ?></span></td>
                                </td>
                                <?php if ($f_pusat == 't') { ?>
                                    <td><span><?= $row->n_git_internal_pusat ?></span></td>
                                    </td>
                                <?php } else { ?>
                                    <td><span><?= $row->n_git_internal_cabang ?></span></td>
                                    </td>
                                <?php } ?>
                                <td><span><?= $q_saldo_akhir ?></span></td>
                                </td>
                                <td><span><?= $q_saldo_akhir_gradeb ?></span></td>
                                </td>
                                <?php /*
                                <td><span><?= $row->n_so ?></span></td></td>
                                <td><span><?= $row->n_so_gradeb ?></span></td></td>
                                <td><span><?= $row->n_selisih ?></span></td></td>
                                <td><span><?= $row->n_selisih_gradeb ?></span></td></td>
                                */ ?>
                            </tr>
                        <?php } ?>
                        <?php /* grand saldo akhir */

                        ?>
                        <tr class="bt-3">
                            <td class="bt-3" colspan="5" style="text-align: left;"><b>Total</b></td>
                            <td class="bt-3"><span><?= $t_saldo_awal ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_saldo_awal_gradeb ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_masuk_supplier ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_masuk_bagus ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_masuk_repair ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_masuk_gradeb ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_masuk_retur ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_in_retur_or_sjp ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_masuk_konversi ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_keluar_bagus ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_keluar_gradeb ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_keluar_retur_bagus ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_keluar_endorse ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_out_sjp_or_retur ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_keluar_konversi ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_git_penjualan ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $t_git_internal ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $q_saldo_akhir ?></span></td>
                            </td>
                            <td class="bt-3"><span><?= $q_saldo_akhir_gradeb ?></span></td>
                            </td>
                            <?php /*
                            <td class="bt-3"><span><?= $t_so ?></span></td></td>
                            <td class="bt-3"><span><?= $t_so_gradeb ?></span></td></td>
                            <td class="bt-3"><span><?= $t_selisih ?></span></td></td>
                            <td class="bt-3"><span><?= $t_selisih_gradeb ?></span></td></td>
                            */ ?>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted">
                <a href="#" class="btn btn-block btn-warning" onclick="window.close();">Close</a>
            </div>
        </div>
    </div>

    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script>

    <script>
        function queryParams(params) {
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.i_bagian = '<?= $i_bagian; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.check = '<?= $check; ?>';
            return params
        }
    </script>
</body>

</html>