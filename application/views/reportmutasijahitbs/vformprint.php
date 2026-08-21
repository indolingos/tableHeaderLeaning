<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=10; IE=9; IE=8; IE=7; IE=EDGE" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?= $this->global['title']; ?></title>

    <!-- Bootstrap Core CSS -->
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/colors/blue.css" id="theme" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/mutasi.css" id="theme" rel="stylesheet">
    <!-- color CSS -->
    <link href="<?= base_url(); ?>assets/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/fixedColumns.dataTables.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/buttons.dataTables.min.css" rel="stylesheet">
</head>

<body>
    <div class="row">
        <div class="col-lg-12">
            <header>
                <h1>Laporan Mutasi</h1>
            </header>
            <div class="panel panel-info">
                <div class="panel-heading">
                    <?php if ($id_bagian != 0) {
                        $bagian = $bagian->e_bagian_name;
                    } else {
                        $bagian = "SEMUA BAGIAN - $company->name";
                    } ?>
                    <span>Nama Bagian : <?= $bagian; ?></span><br>
                    <span>Tanggal Mutasi : <?= format_bulan($dfrom) . ' s/d ' . format_bulan($dto); ?></span><br>
                    <?php
                    if (!empty($kategori->e_nama_kelompok)) {
                        $e_nama_kelompok = $kategori->e_nama_kelompok;
                    } else {
                        $e_nama_kelompok = "SEMUA KATEGORI";
                    } ?>
                    <span>Kategori Barang : <?= $e_nama_kelompok; ?></span><br>
                    <?php
                    if (!empty($jenis->e_type_name)) {
                        $e_type_name = $jenis->e_type_name;
                    } else {
                        $e_type_name = "SEMUA SUB KATEGORI";
                    } ?>
                    <span>Sub Kategori Barang : <?= $e_type_name; ?></span><br>
                </div>
                <div class="panel-body">
                    <!-- <div class="table-responsive"> -->
                    <table id="tabledata" class="stripe row-border order-column table color-table inverse-table table-bordered class" style="width:100%">
                        <thead>
                            <tr>
                                <th class="table-active text-center middle" rowspan="5">No.</th>
                                <th class="table-active text-center middle" rowspan="5">Kode</th>
                                <th class="table-active text-center middle" rowspan="5" style="width: 300px !important">Nama Barang</th>
                                <th class="table-active text-center middle" rowspan="5">Warna</th>
                                <th class="table-active text-center middle" rowspan="5">Size</th>
                                <th class="table-active text-center middle" rowspan="5">Unit Jahit</th>
                                <th class="text-center" colspan="1" rowspan="2"></th>
                                <th class="table-active middle table-success text-center" colspan="4">MASUK</th>
                                <th class="table-active middle table-danger text-center" colspan="2">KELUAR</th>
                                <th class="text-center" colspan="9" rowspan="2"></th>
                            </tr>
                            <tr>
                                <th class="text-center" style="width: 200px !important" colspan="2">Dari Penerimaan Jahit</th>
                                <th class="text-center">Dari Konversi</th>
                                <th class="text-center table-success"></th>
                                <th class="text-center">Ke Pengadaan</th>
                                <th class="text-center table-success"></th>
                            </tr>
                            <tr>
                                <th class="text-center table-warning">E</th>
                                <th class="text-center">C1</th>
                                <th class="text-center">C2</th>
                                <th class="text-center">C3</th>
                                <th class="text-center table-success">C4 = C1+C3</th>
                                <th class="text-center">D</th>
                                <th class="text-center">D2</th>
                                <th class="text-center">S = E+C4-D4</th>
                                <th class="text-center">O</th>
                                <th class="text-center">H = S-0</th>
                            </tr>
                            <tr>
                                <th class="table-warning text-center">Saldo Awal<br>BS</th>
                                <th class="text-center table-info">Hasil Bagus<br>BS</th>
                                <th class="text-center table-info">Hasil Perbaikan<br>BS</th>
                                <th class="text-center table-info">Bagus ke<br>BS</th>
                                <th class="text-center table-success">Total<br>Terima</th>
                                <th class="text-center table-info">Kirim<br>BS</th>
                                <th class="text-center table-success">Total<br>Kirim</th>
                                <th class="table-warning text-center" style="width: 100px !important">Saldo Akhir<br>BS</th>
                                <th class="table-active text-center" style="width: 100px !important">Stock Opname<br>BS</th>
                                <th class="table-danger text-center" style="width: 100px !important">Selisih<br>BS</th>
                            </tr>
                            <?php 
                            $sum_saldo_awal = 0;
                            $sum_m_jahit_bs_bagus = 0;
                            $sum_m_jahit_bs_perbaikan = 0;
                            $sum_m_konversi_bs = 0;
                            $sum_total_terima = 0;
                            $sum_k_pengadaan = 0;
                            $sum_total_kirim = 0;
                            $sum_saldo_akhir = 0;
                            $sum_so = 0;
                            $sum_selisih = 0;
                            
                            foreach ($data->result() as $row) {
                                $sum_saldo_awal += $row->n_saldo_awal;
                                $sum_m_jahit_bs_bagus += $row->m_jahit_bs_bagus;
                                $sum_m_jahit_bs_perbaikan += $row->m_jahit_bs_perbaikan;
                                $sum_m_konversi_bs += $row->m_konversi_bs;
                                
                                $total_terima = $row->m_jahit_bs_bagus + $row->m_jahit_bs_perbaikan + $row->m_konversi_bs;
                                $sum_total_terima += $total_terima;

                                $sum_k_pengadaan += $row->k_pengadaan;

                                $total_kirim = $row->k_pengadaan;
                                $sum_total_kirim += $total_kirim;
                                
                                $saldo_akhir = $total_terima - $total_kirim;
                                $sum_saldo_akhir += $saldo_akhir;
                                
                                $sum_so += $row->n_so;
                                $sum_selisih += $saldo_akhir - $row->n_so;
                            }                            
                            ?>
                            <tr>
                                <th class="bold text-right"><?= $sum_saldo_awal ?></th>
                                <th class="bold text-right"><?= $sum_m_jahit_bs_bagus ?></th>
                                <th class="bold text-right"><?= $sum_m_jahit_bs_perbaikan ?></th>
                                <th class="bold text-right"><?= $sum_m_konversi_bs ?></th>
                                <th class="bold text-right"><?= $sum_total_terima ?></th>
                                <th class="bold text-right"><?= $sum_k_pengadaan ?></th>
                                <th class="bold text-right"><?= $sum_total_kirim ?></th>
                                <th class="bold text-right"><?= $sum_saldo_akhir ?></th>
                                <th class="bold text-right"><?= $sum_so ?></th>
                                <th class="bold text-right"><?= $sum_selisih ?></th>
                            </tr>
                        </thead>
                        <tbody>                                
                        <?php $i = 0; foreach ($data->result() as $row) { $i++; ?>
                            <tr>                           
                                <td class="text-center"><?= $i ?></td>
                                <td><?= trim($row->i_product_base) ?></td>
                                <td><?= trim($row->e_product_basename) ?></td>
                                <td><?= trim($row->e_color_name) ?></td>
                                <td><?= trim($row->e_size_remark) ?></td>
                                <td><?= $row->e_bagian_name ?></td>    
                                <td class="text-right <?= warna($row->n_saldo_awal) ?>">
                                    <?= $row->n_saldo_awal ?>
                                </td>
                                <td class="text-right <?= warna($row->m_jahit_bs_bagus) ?>">
                                    <?= $row->m_jahit_bs_bagus ?>
                                </td>
                                <td class="text-right <?= warna($row->m_jahit_bs_perbaikan) ?>">
                                    <?= $row->m_jahit_bs_perbaikan ?>
                                </td>
                                <td class="text-right <?= warna($row->m_konversi_bs) ?>">
                                    <?= $row->m_konversi_bs ?>
                                </td>
                                <?php $total_terima =  $row->m_jahit_bs_bagus + $row->m_jahit_bs_perbaikan + $row->m_konversi_bs ; ?>
                                <td class="text-right <?= warna($total_terima) ?>">
                                    <?= $total_terima ?>
                                </td>
                                <td class="text-right <?= warna($row->k_pengadaan) ?>">
                                    <?= $row->k_pengadaan ?>
                                </td>
                                <?php $total_kirim = $row->k_pengadaan; ?>
                                <td class="text-right <?= warna($total_kirim) ?>">
                                    <?= $total_kirim ?>
                                </td>
                                <?php //$saldo_akhir = $total_terima - $total_kirim; ?>
                                <td class="text-right <?= warna($row->n_saldo_akhir) ?>">
                                    <?= $row->n_saldo_akhir ?>
                                </td>
                                <td class="text-right <?= warna($row->n_so) ?>">
                                    <?= $row->n_so ?>
                                </td>
                                <?php $selisih = $row->n_saldo_akhir - $row->n_so; ?>
                                <td class="text-right <?= warna($selisih) ?>">
                                    <?= $selisih ?>
                                </td>  
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    <!-- </div> -->
                </div>
            </div>
        </div>
    </div>
    </div>
</body>
<script src="<?= base_url(); ?>assets/js/jquery-3.5.1.js"></script>
<script src="<?= base_url(); ?>assets/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url(); ?>assets/js/dataTables.fixedColumns.min.js"></script>
<script src="<?= base_url(); ?>assets/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url(); ?>assets/js/jquery.table2excel.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#tabledata').DataTable({
            scrollY: "400px",
            scrollX: true,
            scrollCollapse: true,
            paging: false,
            dom: 'Bfrtip',
            /* columnDefs: [{
            	"targets": [5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], //first column / numbering column
            	"orderable": false, //set not orderable
            }, ], */
            buttons: [{
                text: 'Export Data',
                action: function(e, dt, node, config) {
                    $("#tabledata").table2excel({
                        // exclude CSS class
                        // exclude: ".floatThead-col",
                        name: "Worksheet Name",
                        filename: "Report_Mutasi_Jahit_BS", //do not include extension
                        fileext: ".xls" // file extension
                    });
                }
            }]
        });
        table.columns.adjust().draw();
        $('input[type=search]').attr('class', 'input-sm');
        $('input[type=search]').attr('class', 'mr-4');
        $("input[type=search]").attr("size", "15");
        $("input[type=search]").attr("placeholder", "type to search ...");
        $("input[type=search]").focus();
    });
</script>