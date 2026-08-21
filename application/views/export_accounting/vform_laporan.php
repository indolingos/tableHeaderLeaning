<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-5.1.3/bootstrap.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/bootstrap-icons/bootstrap-icons.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <style>
        .nowrap {
            white-space: nowrap !important;
        }

        .bg-grad-masuk-bagus {
            background-image: linear-gradient(to bottom, #d1e7dd 40%, #cfe2ff 100%)
        }

        .bg-grad-masuk-gradeb {
            background-image: linear-gradient(to bottom, #d1e7dd 40%, #fff3cd 100%)
        }

        .bg-grad-keluar-bagus {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #cfe2ff 100%)
        }

        .bg-grad-keluar-gradeb {
            background-image: linear-gradient(to bottom, #f8d7da 40%, #fff3cd 100%)
        }

        .bg-grad-masuk-bagus,
        .bg-grad-masuk-gradeb,
        .bg-grad-keluar-bagus,
        .bg-grad-keluar-gradeb {
            transition: 0.5s;
            background-size: 200% auto;
            color: black;
            text-align: right;
            box-shadow: 0 0 20px #eee;
        }

        .bg-grad-masuk-bagus:hover,
        .bg-grad-masuk-gradeb:hover,
        .bg-grad-keluar-bagus:hover,
        .bg-grad-keluar-gradeb:hover {
            background-position: bottom center;
            /* change the direction of the change here */
            color: #000;
        }
    </style>
</head>

<body>
    <!-- <body oncontextmenu='return false;' onkeydown='return false;' onmousedown='return false;'> -->
    <div class="container-fluid">
        <div class="card shadow mt-3">
            <div class="card-header text-center">
                <h3><?= $title; ?></h3>
                <?php /* ?>
                <h4><?= ($laporan == 'exp_opname_nota') ? 'Berdasarkan : Tgl '. ucwords(str_replace("_", " ", $check_nota)).' ('.$d_to_nota.')' : 'Periode :'. format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to); ?></h4>
                <?php */ ?>
                <?php
                $text = '';
                $text = 'Periode :' . format_bulan($d_from) . ' [s/d] ' . format_bulan($d_to);
                ?>
                <h4><?= $text ?></h4>
            </div>
            <div class="card-body">
                <?php
                if ($laporan == 'exp_mutasi_internal_makloon') { ?>
                    <ul class="nav nav nav-pills nav-justified mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">PROSES INTERNAL</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">PROSES MAKLOON</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_accounting/cform/data?type=internal'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" rowspan="2" data-align="center">No</th>
                                        <th data-field="i_document_masuk" rowspan="2">Nomor Dokumen</th>
                                        <th data-field="d_document_masuk" rowspan="2">Tanggal Dokumen</th>
                                        <th data-field="e_bagian_pengirim" rowspan="2">Pengirim</th>
                                        <th data-field="e_jenis_makloon" rowspan="2">Jenis Makloon</th>
                                        <th data-field="e_supplier_name" rowspan="2">Nama Supplier</th>
                                        <th colspan="4" data-align="center" class="table-success">Masuk</th>
                                        <th data-field="i_document_keluar" rowspan="2">Nomor Dokumen</th>
                                        <th data-field="d_document_keluar" rowspan="2">Tanggal Dokumen</th>
                                        <th data-field="e_bagian_penerima" rowspan="2">Penerima</th>
                                        <th colspan="4" data-align="center" class="table-warning">Keluar</th>
                                    </tr>
                                    <tr>
                                        <th class="table-success" data-align="left" data-field="i_material_masuk">Kode Material</th>
                                        <th class="table-success" data-align="left" data-field="e_satuan_masuk">Satuan</th>
                                        <th class="table-success" data-align="left" data-field="e_material_masuk">Nama Material</th>
                                        <th class="table-success" data-field="n_quantity_masuk" data-align="right">Qty</th>
                                        <th class="table-warning" data-align="left" data-field="i_material_keluar">Kode Material</th>
                                        <th class="table-warning" data-align="left" data-field="e_satuan_keluar">Satuan</th>
                                        <th class="table-warning" data-align="left" data-field="e_material_keluar">Nama Material</th>
                                        <th class="table-warning" data-field="n_quantity_keluar" data-align="right">Qty</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <table class="nowrap" data-locale="id-ID" data-toggle="table" data-height="600" data-search="true" data-side-pagination="server" data-pagination="true" data-page-list="[10, 25, 50, 100, all]" data-query-params="queryParams" data-url="<?= base_url('export_accounting/cform/data?type=makloon'); ?>" data-fixed-columns="true" data-fixed-number="3">
                                <thead>
                                    <tr>
                                        <th data-field="id" rowspan="2" data-align="center">No</th>
                                        <th data-field="i_document_masuk" rowspan="2">Nomor Dokumen</th>
                                        <th data-field="d_document_masuk" rowspan="2">Tanggal Dokumen</th>
                                        <th data-field="e_bagian_pengirim" rowspan="2">Pengirim</th>
                                        <th data-field="e_jenis_makloon" rowspan="2">Jenis Makloon</th>
                                        <th data-field="e_supplier_name" rowspan="2">Nama Supplier</th>
                                        <th colspan="4" data-align="center">Masuk</th>
                                        <th data-field="i_document_keluar" rowspan="2">Nomor Dokumen</th>
                                        <th data-field="d_document_keluar" rowspan="2">Tanggal Dokumen</th>
                                        <th data-field="e_bagian_penerima" rowspan="2">Penerima</th>
                                        <th colspan="4" data-align="center">Keluar</th>
                                    </tr>
                                    <tr>
                                        <th class="table-success" data-align="left" data-field="i_material_masuk">Kode Material</th>
                                        <th class="table-success" data-align="left" data-field="e_satuan_masuk">Satuan</th>
                                        <th class="table-success" data-align="left" data-field="e_material_masuk">Nama Material</th>
                                        <th class="table-success" data-field="n_quantity_masuk" data-align="right">Qty</th>
                                        <th class="table-warning" data-align="left" data-field="i_material_keluar">Kode Material</th>
                                        <th class="table-warning" data-align="left" data-field="e_satuan_keluar">Satuan</th>
                                        <th class="table-warning" data-align="left" data-field="e_material_keluar">Nama Material</th>
                                        <th class="table-warning" data-field="n_quantity_keluar" data-align="right">Qty</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                <?php } else if ($laporan == 'exp_mutasi_hpp') { ?>
                    <?php require_once '_table_mutasi_hpp.php'; ?>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="accountingModal" tabindex="-1" aria-labelledby="accountingModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-center" id="accountingModalLabel"></h4>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" id="download" class="btn btn-success"><i class="fa fa-download me-2"></i>Download</button>
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times me-2"></i>Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="accountingModalTransaksi" tabindex="-1" aria-labelledby="accountingModalTransaksiLabel" aria-hidden="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <h4 class="modal-title text-center" id="accountingModalTransaksiLabel">Detail Transaksi</h4>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" id="close" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times me-2"></i>Close</button>
                </div>
            </div>
        </div>
    </div>


    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap-5.1.3/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-locale-all.min.js'; ?>"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/blockUI/jquery.blockUI.js"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_cutting.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengesetan.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengadaan.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_pengadaan_material.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_jahit.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_finishing.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_finishing_material.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_packing.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_gudang_jadi.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/' . $folder . '/_gudang_bahan_baku_pembantu.js'; ?>"></script>

    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.js?version=<?= v_js(); ?>"></script>
    <!-- start - This is for export functionality only -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/dataTables.buttons.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/dataTables.rowGroup.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.flash.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jszip.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/pdfmake.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/vfs_fonts.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.html5.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.print.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/dataTables.fixedColumns.min.js"></script>

    <script>
        function queryParams(params) {
            // params.search = 8;
            params.date_from = '<?= $d_from; ?>';
            params.date_to = '<?= $d_to; ?>';
            params.laporan = '<?= $laporan; ?>';
            params.i_bagian = '<?= $i_bagian ?>';
            params.i_status = '<?= $i_status ?>';
            params.i_periode = '<?= $i_periode ?>';
            params.i_type_group = '<?= $i_type_group ?>';
            return params
        }

        function show(page, div) {
            return $.ajax({
                url: '<?= base_url() ?>' + page,
                beforeSend: function() {
                    showLoadingScreen('#accountingModalTransaksi .modal-content');
                },
                /* complete: function () {
                }, */
                success: function(response) {
                    removeLoadingScreen('#accountingModalTransaksi .modal-content');
                    var html = $("<div>").html(response);
                    html.find("script")?.remove();
                    $(div).html(html);
                    $(".dl-trigger").click();
                    setButton();
                    $(`.panel-heading`).remove();
                    $(`.btn.btn-inverse.btn-sm`).remove();
                },
                dataType: "html",
            });
        }

        function setButton() {
            let interval = setInterval(() => {
                let button = $("#submit").has("i.fa-search, span");
                button.on("click", function(e) {
                    removeLocalStorage();
                });
                if (button.length == 0) clearInterval(interval);
            }, 5000);
        }

        function removeLocalStorage() {
            let path = window.location.pathname.split("/")[1];
            localStorage.removeItem(`DataTables_tabledata_/${path}/main`);
        }

        function showLoadingScreen(selector, fs = 'fs-3') {
            //include block.js for using this
            $(selector).block({
                // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
                message: `<span class="text-white ${fs} fw-bold">L o a d i n g</span>`,
                centerX: false,
                centerY: false,
                overlayCSS: {
                    // backgroundColor: "#fff",
                    opacity: 0.8,
                    cursor: "wait",
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: "none",
                }
            });
        }

        function removeLoadingScreen(selector) {
            //include block.js for using this
            $(selector).unblock();
        }

        const show_detail = function(params) {
            $('#accountingModal .modal-body').html('');
            $(`#accountingModalLabel`).text(``);

            $.ajax({
                type: "post",
                data: {
                    id_material: params?.id_material,
                    id_product: params?.id_product,
                    d_from: params?.d_from,
                    d_to: params?.d_to,
                    i_type: params?.i_type,
                    v_price: params?.v_price,
                    n_discount: params?.n_discount
                },
                beforeSend: function() {
                    showLoadingScreen('#accountingModal .modal-content');
                },
                url: '<?= base_url($folder . '/cform/kartu_stock'); ?>',
                dataType: "json",
                success: function(data) {
                    removeLoadingScreen('#accountingModal .modal-content');
                    switch (params?.i_type) {
                        case '07':
                            _cutting(data);
                            break;
                        case '08':
                            _pengesetan(data);
                            break;
                        case '09':
                            _pengadaan(data);
                            break;
                        case '10':
                            _jahit(data);
                            break;
                        case '23':
                            _finishing(data);
                            break;
                        case '12':
                            _packing(data);
                            break;
                        case '04':
                            _gudang_jadi(data);
                            break;
                        case '01':
                            _gudang_bahan_baku_pembantu(data);
                            break;
                        default:
                            break;
                    }
                },
                error: function() {
                    removeLoadingScreen('#accountingModal .modal-content');
                    console.log('Error :)');
                }
            });

            // Show the modal
            $('#accountingModal').modal('show');

            $(`#download`).on('click', function() {
                let newParams = params;
                newParams.is_download = 1;

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '<?= base_url($folder . '/cform/kartu_stock'); ?>',
                    data: newParams,
                    beforeSend: function() {
                        showLoadingScreen('#download', 'fs-6');
                    },
                    success: function(data) {
                        removeLoadingScreen('#download');
                        if (data.data === true) {
                            var $a = $("<a>");
                            $a.attr("href", data.file);
                            $("body").append($a);
                            $a.attr("download", data.nama_file);
                            $a[0].click();
                            $a.remove();
                            /* $(selectorLoading).unblock(); */
                        } else {
                            alert('Maaf :(\nData export gagal ^_^ ');
                        }
                    },
                    error: function(response) {
                        removeLoadingScreen('#download');
                        alert('Gagal :(\nGagal Export Laporan');
                        /* $(selectorLoading).unblock(); */
                    },
                    complete: function(data) {
                        removeLoadingScreen('#download');
                        /* $(selectorLoading).unblock(); */
                    }
                });
            })
        }

        const show_detail_transaksi = async function(url, params) {
            console.log(url, params);
            $('#accountingModalTransaksi .modal-body').html('');
            $('#accountingModalTransaksi').modal('show');
            await show(url, '#accountingModalTransaksi .modal-body');
            showHighlight(params);
        }

        function showHighlight(params) {
            let splitted = params.split(',');
            let kode = splitted[0];
            let warna = splitted[1];
            $(`#accountingModalTransaksi table tbody tr`).each((indx, el) => {
                const $tr = $(el);

                // Ambil teks dari semua td
                const cells = $tr.find('td').map((j, td) => $(td).text().trim()).get();

                const matchKode = cells.some(t => t.includes(kode));
                const matchWarna = cells.some(t => t.toLowerCase().includes(warna.toLowerCase()));

                if (matchKode && matchWarna) {
                    $tr.addClass('highlight'); // highlight warna
                }
            })
        }

        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        })
    </script>
</body>

</html>