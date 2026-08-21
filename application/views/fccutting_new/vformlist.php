<link href="https://unpkg.com/tabulator-tables@6.3.1/dist/css/tabulator.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --fc-primary: #4a90d9;
        --fc-primary-dark: #3576bb;
        --fc-teal: #0d9488;
        --fc-teal-dark: #0b7a70;
        --fc-amber: #d97706;
        --fc-amber-dark: #b45309;
        --fc-bg: #f4f6fb;
        --fc-border: #e5e9f2;
        --fc-text: #1e2433;
        --fc-muted: #7c8598;
    }

    #tabledata tbody tr td:nth-child(5),
    #tabledata tbody tr td:nth-child(7) {
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        min-width: 18rem !important;
    }

    /* ---------- Global type ---------- */
    .modal, .panel, #reportTable, #forecastTable, #materialTable {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        color: var(--fc-text);
    }

    /* ---------- Tabulator base look ---------- */
    .tabulator {
        font-size: 12.5px;
        border: 1px solid var(--fc-border);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(20, 30, 60, 0.06);
    }

    .tabulator .tabulator-header {
        font-weight: 600;
        background: #f8fafc;
        border-bottom: 2px solid var(--fc-border);
        text-transform: uppercase;
        letter-spacing: .03em;
        font-size: 11px;
        color: #4b5568;
    }

    .tabulator .tabulator-header .tabulator-col {
        background: transparent;
    }

    .tabulator-row {
        border-bottom: 1px solid #eef1f7;
    }

    .tabulator-row.tabulator-row-even {
        background: #fafbfd;
    }

    .tabulator-row:hover {
        background: #eef4ff !important;
        transition: background .12s ease;
    }

    .tabulator-col-title {
        white-space: normal;
    }

    .tabulator-cell {
        padding: 8px 10px;
    }

    .tabulator .tabulator-footer {
        background: #f8fafc;
        border-top: 1px solid var(--fc-border);
    }

    /* ---------- Toolbar row above modal tables ---------- */
    #searchReport, #searchColumn {
        border-radius: 8px;
        border: 1px solid var(--fc-border);
        padding: 8px 12px;
        font-size: 13px;
    }

    #searchReport:focus, #searchColumn:focus {
        border-color: var(--fc-primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, .12);
        outline: none;
    }

    .modal-body .btn {
        border-radius: 8px;
        font-weight: 500;
        font-size: 13px;
        padding: 7px 14px;
    }

    /* ---------- Modal headers: gradient instead of flat ---------- */
    #modalPreviewReport .modal-content,
    #modalColumnSetting .modal-content,
    #modalPreviewDetail .modal-content,
    #modalTarikSJ .modal-content {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(20, 30, 60, .18);
    }

    #modalPreviewReport .modal-header,
    #modalColumnSetting .modal-header,
    #modalPreviewDetail .modal-header {
        border: none;
        padding: 18px 24px;
    }

    #modalPreviewReport .modal-header {
        background: linear-gradient(135deg, #5b9bd8, var(--fc-primary-dark));
    }

    #modalColumnSetting .modal-header {
        background: linear-gradient(135deg, #5b9bd8, var(--fc-primary-dark));
    }

    #modalPreviewDetail .modal-header {
        background: linear-gradient(135deg, #5b9bd8, var(--fc-primary-dark));
        border-radius: 14px 14px 0 0;
    }

    #modalPreviewReport .modal-title,
    #modalColumnSetting .modal-title,
    #modalPreviewDetail .modal-title {
        font-weight: 600;
        letter-spacing: .01em;
    }

    .modal-body {
        padding: 22px 24px;
        background: #fff;
    }

    /* ---------- Detail header summary cards ---------- */
    #modalPreviewDetail .row.mb-3 {
        padding: 18px 24px 4px;
        background: #fff;
    }

    #modalPreviewDetail .card.border-left-primary,
    #modalPreviewDetail .card.border-left-success,
    #modalPreviewDetail .card.border-left-warning {
        border: 1px solid var(--fc-border);
        border-radius: 12px;
        border-left-width: 4px;
        box-shadow: 0 2px 8px rgba(20, 30, 60, .05);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    #modalPreviewDetail .card.border-left-primary:hover,
    #modalPreviewDetail .card.border-left-success:hover,
    #modalPreviewDetail .card.border-left-warning:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(20, 30, 60, .08);
    }

    #modalPreviewDetail .card.border-left-primary { border-left-color: var(--fc-primary); }
    #modalPreviewDetail .card.border-left-success { border-left-color: var(--fc-teal); }
    #modalPreviewDetail .card.border-left-warning { border-left-color: var(--fc-amber); }

    #modalPreviewDetail .card-body.p-2 {
        padding: 14px 16px !important;
    }

    #modalPreviewDetail .card small.text-muted {
        text-transform: uppercase;
        letter-spacing: .04em;
        font-size: 10.5px;
        font-weight: 600;
        color: var(--fc-muted) !important;
    }

    #modalPreviewDetail .card h5.font-weight-bold {
        font-size: 17px;
        margin-top: 2px;
        color: var(--fc-text);
    }

    /* ---------- Detail section cards (Forecast Cutting / Material) ---------- */
    #modalPreviewDetail .card.mt-3 {
        border: 1px solid var(--fc-border);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(20, 30, 60, .05);
        margin-left: 24px;
        margin-right: 24px;
    }

    #modalPreviewDetail .card-header {
        border: none;
        font-weight: 600;
        font-size: 13.5px;
        letter-spacing: .02em;
        padding: 12px 18px;
    }

    #modalPreviewDetail .card-header.bg-success {
        background: linear-gradient(135deg, var(--fc-teal), var(--fc-teal-dark)) !important;
        color: #fff !important;
    }

    #modalPreviewDetail .card-header.bg-warning {
        background: linear-gradient(135deg, #fbbf24, var(--fc-amber-dark)) !important;
        color: #fff !important;
    }

    #modalPreviewDetail .card-body {
        padding: 16px;
        background: #fcfdff;
    }

    #modalPreviewDetail hr {
        display: none; /* redundant divider removed for cleaner spacing */
    }

    /* Column setting checklist items */
    .column-item label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        border-radius: 8px;
        transition: background .1s ease;
    }

    .column-item label:hover {
        background: #f1f4fb;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/indexx/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-list"></i> &nbsp;list Forecast
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-5">
                    <div class="form-group row">
                        <label class="col-md-4">Date From</label>
                        <label class="col-md-4">Date To</label>
                        <label class="col-md-4"></label>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button" onclick="view();" class="btn btn-success btn-sm"> <i class="fa fa-download"></i>&nbsp;&nbsp;Laporan</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <!-- <th>FC Produksi</th> -->
                            <th>Periode FC</th>
                            <th>SC Jahit</th>
                            <th>No SC</th>
                            <th>Keterangan</th>
                            <th>Tgl. Input</th>
                            <th>Status Dokumen</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalTarikSJ" tabindex="-1" aria-labelledby="modalTarikSJLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="formTarikSJ">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTarikSJLabel">Laporan Forecast Cutting</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalTarikSJBody">
                    <!-- Konten akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" id="view" class="btn btn-info"><i class="fa fa-eye mr-2"></i> Lihat</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-download mr-2"></i>Unduh</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modalPreviewReport" tabindex="-1">
    <div class="modal-dialog" style="max-width:98%;width:98%;">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">

                <h4 class="modal-title">
                    <i class="fa fa-table"></i>
                    Preview Report Forecast Cutting
                </h4>

                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <div class="modal-body">

                <div class="row mb-3">

                    <div class="col-md-4">

                        <input
                            id="searchReport"
                            class="form-control"
                            placeholder="Cari semua kolom...">

                    </div>

                    <div class="col-md-8 text-right">

                        <button class="btn btn-default" id="btnRefreshReport">
                            <i class="fa fa-refresh"></i> Refresh
                        </button>

                        <button class="btn btn-success" id="btnExcelReport">
                            <i class="fa fa-file-excel-o"></i> Excel
                        </button>

                        <button class="btn btn-primary" id="btnColumnReport">
                            <i class="fa fa-columns"></i> Kolom
                        </button>

                    </div>

                </div>

                <div id="reportTable"></div>

            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="modalColumnSetting">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h4 class="modal-title">
                    <i class="fa fa-columns"></i>
                    Pengaturan Kolom
                </h4>

                <button class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-12">

                        <input
                            class="form-control mb-3"
                            id="searchColumn"
                            placeholder="Cari nama kolom...">

                    </div>

                </div>

                <div
                    id="columnList"
                    style="max-height:450px;overflow:auto">

                </div>

            </div>

            <div class="modal-footer">

                <button class="btn btn-default"
                    id="btnResetColumn">

                    Reset

                </button>

                <button class="btn btn-success"
                    data-dismiss="modal">

                    Selesai

                </button>

            </div>

        </div>

    </div>

</div>

<div class="modal fade"
    id="modalPreviewDetail"
    tabindex="-1">

    <div class="modal-dialog"
        style="max-width:98%;width:98%;">

        <div class="modal-content">

            <div class="modal-header bg-info text-white">

                <h4 class="modal-title">
                    <i class="fa fa-list-alt"></i>
                    Detail Forecast Cutting
                </h4>

                <button class="close text-white"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="row mb-3">

                <div class="col-md-4">
                    <div class="card border-left-primary shadow-sm">
                        <div class="card-body p-2">
                            <small class="text-muted">No Dokumen</small>
                            <h5 class="mb-0 font-weight-bold" id="detail_i_document">-</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-left-success shadow-sm">
                        <div class="card-body p-2">
                            <small class="text-muted">Tanggal</small>
                            <h5 class="mb-0 font-weight-bold" id="detail_d_document">-</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-left-warning shadow-sm">
                        <div class="card-body p-2">
                            <small class="text-muted">Periode</small>
                            <h5 class="mb-0 font-weight-bold" id="detail_i_periode">-</h5>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card mt-3">

                <div class="card-header bg-success text-white">

                    Detail Forecast Cutting

                </div>

                <div class="card-body">

                    <div id="forecastTable"></div>

                </div>

            </div>

            <div class="card mt-3">

                <div class="card-header bg-warning">

                    Detail Material

                </div>

                <div class="card-body">

                    <div class="row mb-2">

                    </div>

                    <div id="materialTable"></div>

                </div>

            </div>

            <div style="height: 22px"></div>

        </div>

    </div>

</div>

</div>
<script src="https://unpkg.com/tabulator-tables@6.3.1/dist/js/tabulator.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');

        $("#dfrom").change(function() {
            var dfrom = splitdate($(this).val());
            var dto = splitdate($('#dto').val());
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                    $('#dfrom').val('');
                }
            }
        });

        $("#dto").change(function() {
            var dto = splitdate($(this).val());
            var dfrom = splitdate($('#dfrom').val());
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                    $('#dto').val('');
                }
            }
        });

        $(`#download`).on('click', function() {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_fc'); ?>',
                data: {
                    dfrom: $(`#dfrom`).val(),
                    dto: $(`#dto`).val()
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(data) {
                    if (data.data === true) {
                        var $a = $("<a>");
                        $a.attr("href", data.file);
                        $("body").append($a);
                        $a.attr("download", data.nama_file);
                        $a[0].click();
                        $a.remove();
                        $(selectorLoading).unblock();
                    } else {
                        new swal('Maaf :(', 'Data untuk fc yang dpilih tidak ada ^_^ ', 'error');
                    }
                },
                error: function(response) {
                    new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        })
    });

    var reportTable = null;
    var forecastTable = null;
    var materialTable = null;

    /* =====================================================================
       GUARD ANTI "Modal is transitioning"
       -------------------------------------------------------------------
       Bootstrap melempar error itu kalau modal yang SAMA dipanggil
       show()/hide() lagi selagi masih animasi fade in/out (misal:
       double-click tombol, atau AJAX selesai lebih cepat dari transisi
       modal sebelumnya). Solusinya: lacak status "sedang transisi" tiap
       modal via event bawaan Bootstrap, lalu selalu cek status itu
       sebelum benar-benar memanggil show/hide.
       ===================================================================== */
    /* =====================================================================
       GUARD ANTI "Modal is transitioning" - versi try/catch + retry
       -------------------------------------------------------------------
       Versi sebelumnya melacak status "busy" lewat event show/hide global,
       tapi ternyata ada script lain di halaman ini (custom.min.js) yang
       ikut memicu show/hide pada #modalTarikSJ di luar kendali kita,
       sehingga status "busy" jadi salah dan modal berikutnya gagal
       terbuka tanpa error apapun.

       Solusi yang lebih tahan banting: jangan menebak status transisi
       lewat tracking global, tapi cukup COBA panggil show/hide, dan
       kalau gagal (throw "Modal is transitioning") karena ada pihak lain
       yang lagi mengubah state modal itu, otomatis diulang lagi sesaat
       kemudian. Untuk pola "tutup A lalu buka B", listener hidden.bs.modal
       dipasang DULU sebelum mencoba hide, jadi begitu modal A benar-benar
       tertutup - siapapun/apapun yang berhasil menutupnya - modal B tetap
       akan terbuka.
       ===================================================================== */

    // Pengganti aman untuk $(selector).modal('show')
    function safeModalShow(selector, options, _isRetry) {
        console.log('[safeModalShow] mencoba membuka', selector, _isRetry ? '(percobaan ulang)' : '');
        try {
            $(selector).modal(options || 'show');
        } catch (e) {
            console.warn('[safeModalShow] gagal (masih transisi), coba lagi 300ms lagi ->', selector, e);
            if (!_isRetry) {
                setTimeout(function() {
                    safeModalShow(selector, options, true);
                }, 300);
            }
        }
    }

    // Pengganti aman untuk $(selector).modal('hide')
    function safeModalHide(selector, _isRetry) {
        console.log('[safeModalHide] mencoba menutup', selector, _isRetry ? '(percobaan ulang)' : '');
        try {
            $(selector).modal('hide');
        } catch (e) {
            console.warn('[safeModalHide] gagal (masih transisi), coba lagi 300ms lagi ->', selector, e);
            if (!_isRetry) {
                setTimeout(function() {
                    safeModalHide(selector, true);
                }, 300);
            }
        }
    }

    // Pengganti aman untuk pola "tutup modal A, lalu buka modal B".
    // Listener hidden.bs.modal dipasang SEBELUM mencoba menutup, jadi
    // tidak masalah siapa/apa yang akhirnya berhasil memicu penutupan -
    // begitu A benar-benar tertutup, B pasti kebuka.
    function safeSwitchModal(hideSelector, showSelector, showOptions) {
        console.log('[safeSwitchModal] dari', hideSelector, 'ke', showSelector);

        var opened = false;
        $(hideSelector).one('hidden.bs.modal', function() {
            if (opened) return;
            opened = true;
            console.log('[safeSwitchModal] hidden.bs.modal diterima dari', hideSelector, '-> buka', showSelector);
            safeModalShow(showSelector, showOptions);
        });

        // Jaring pengaman: kalau karena satu dan lain hal event
        // hidden.bs.modal tidak pernah menyala (mis. modal A ternyata
        // memang tidak sedang terbuka), tetap buka modal B setelah 1
        // detik supaya tidak macet total.
        setTimeout(function() {
            if (opened) return;
            opened = true;
            console.warn('[safeSwitchModal] hidden.bs.modal tidak kunjung diterima, buka paksa', showSelector);
            safeModalShow(showSelector, showOptions);
        }, 1000);

        safeModalHide(hideSelector);
    }
    /* ===================================================================== */

    $(document).on('click', '#view', function() {
        loadReport();
    });

    function loadReport() {

        var $btn = $('#view');
        if ($btn.prop('disabled')) return; // cegah klik ganda selagi proses berjalan
        $btn.prop('disabled', true);

        $.ajax({

            url: "<?= base_url($folder . '/cform/view_report'); ?>",

            type: "POST",

            dataType: "json",

            data: {
                i_periode: $('#periode').val()
            },
            success: function(res) {

                createReport(res.data);

                safeSwitchModal(
                    "#modalTarikSJ",
                    "#modalPreviewReport",
                    { backdrop: 'static', keyboard: false }
                );

            },
            error: function(xhr) {

                console.log(xhr.responseText);

                swal("Error", "Gagal mengambil data", "error");

            },
            complete: function() {
                $btn.prop('disabled', false);
            }

        });

    }

    function createReport(data) {

        if (reportTable) {
            reportTable.destroy();
        }

        reportTable = new Tabulator("#reportTable", {

            height: "70vh",

            layout: "fitDataStretch",

            movableColumns: true,

            resizableColumns: true,

            pagination: true,

            paginationSize: 50,

            paginationCounter: "rows",

            selectable: true,

            clipboard: true,

            persistence: false,

            placeholder: "Data tidak ditemukan",

            columns: [{
                    title: "NO",
                    field: "no",
                    width: 70,
                    hozAlign: "center"
                },

                {
                    title: "NO DOKUMEN",
                    field: "i_document",
                    width: 170
                },

                {
                    title: "KODE BARANG",
                    field: "i_product_wip",
                    width: 150
                },

                {
                    title: "NAMA BARANG",
                    field: "e_product_wipname",
                    minWidth: 250
                },

                {
                    title: "WARNA BARANG",
                    field: "e_color_name",
                    width: 150
                },

                {
                    title: "JUMLAH FORECAST CUTTING",
                    field: "n_fc_cutting",
                    hozAlign: "right"
                },

                {
                    title: "KODE MATERIAL",
                    field: "i_material",
                    width: 150
                },

                {
                    title: "MATERIAL",
                    field: "e_material_name",
                    minWidth: 300
                },

                {
                    title: "SATUAN",
                    field: "e_satuan_name",
                    width: 100
                },

                {
                    title: "BAGIAN",
                    field: "e_bagian",
                    width: 150
                },

                {
                    title: "P GELAR",
                    field: "v_gelar",
                    hozAlign: "right"
                },

                {
                    title: "V SET",
                    field: "v_set",
                    hozAlign: "right"
                },

                {
                    title: "JML GELAR",
                    field: "hitung",
                    hozAlign: "right"
                },

                {
                    title: "KUANTITAS",
                    field: "n_quantity",
                    hozAlign: "right"
                },

                {
                    title: "KUANTITAS SISA",
                    field: "n_quantity_sisa",
                    hozAlign: "right"
                },

                {
                    title: "STB MATERIAL",
                    field: "stb_material",
                    minWidth: 180
                }

            ],

            data: data

        });

    }

    $('#searchReport').off('keyup').on('keyup', function() {

        var value = $(this).val();

        if (value == "") {

            reportTable.clearFilter();

        } else {

            reportTable.setFilter(function(data) {

                return Object.values(data).some(function(v) {

                    return String(v)
                        .toLowerCase()
                        .includes(value.toLowerCase());

                });

            });

        }

    });

    $("#btnExcelReport").click(function() {

        reportTable.download(
            "xlsx",
            "Forecast Cutting.xlsx", {
                sheetName: "Forecast Cutting"
            }
        );

    });

    $("#btnRefreshReport").click(function() {

        reportTable.replaceData(reportTable.getData());

    });

    $("#btnColumnReport").click(function() {

        buildColumnSetting();

        $("#modalColumnSetting").modal("show");

    });

    function buildColumnSetting() {

        let html = '<div class="row">';

        reportTable.getColumns().forEach(function(col) {

            if (!col.getField()) return;

            html += `
            <div class="col-md-6 column-item" style="margin-bottom:8px">

                <label style="cursor:pointer;font-weight:normal">

                    <input
                        type="checkbox"
                        class="chk-column"
                        data-field="${col.getField()}"
                        ${col.isVisible() ? 'checked' : ''}>

                    ${col.getDefinition().title}

                </label>

            </div>
        `;
        });

        html += '</div>';

        $("#columnList").html(html);
    }

    $(document).on("change", ".chk-column", function() {

        let field = $(this).data("field");

        let column = reportTable.getColumn(field);

        if ($(this).is(":checked")) {

            column.show();

        } else {

            column.hide();

        }

    });

    $("#searchColumn").keyup(function() {

        let keyword = $(this).val().toLowerCase();

        $(".column-item").each(function() {

            let text = $(this).text().toLowerCase();

            $(this).toggle(text.indexOf(keyword) > -1);

        });

    });

    $("#btnResetColumn").click(function() {

        reportTable.getColumns().forEach(function(col) {

            if (col.getField()) {

                col.show();

            }

        });

        buildColumnSetting();

    });

    function createForecastTable(data) {

        if (forecastTable) {
            forecastTable.destroy();
        }

        forecastTable = new Tabulator("#forecastTable", {

            height: "300px",

            layout: "fitDataStretch",

            movableColumns: true,

            pagination: true,

            paginationSize: 20,

            placeholder: "Data tidak ditemukan",

            data: data,

            columns: [

                {
                    title: "#",
                    formatter: "rownum",
                    width: 60,
                    hozAlign: "center"
                },

                {
                    title: "KODE BARANG",
                    field: "i_product_wip",
                    headerFilter: "input",
                },

                {
                    title: "NAMA BARANG",
                    field: "e_product_wipname",
                    headerFilter: "input",
                },

                {
                    title: "WARNA",
                    field: "e_color_name",
                    headerFilter: "input",
                },

                {
                    title: "SIZE",
                    field: "e_size_remark",
                    headerFilter: "input",
                },

                {
                    title: "SISA SCHEDULE BERJALAN",
                    field: "n_sisa_schedule_berjalan",
                    hozAlign: "right"
                },

                {
                    title: "STOK PENGADAAN",
                    field: "n_stock_pengadaan",
                    hozAlign: "right"
                },

                {
                    title: "STOK PENGESETAN",
                    field: "n_stock_pengesetan",
                    hozAlign: "right"
                },

                {
                    title: "SISA PERMINTAAN CUTTING",
                    field: "n_sisa_permintaan_cutting",
                    hozAlign: "right"
                },

                {
                    title: "KONDISI STOK",
                    field: "n_kondisi_stock",
                    hozAlign: "right"
                },

                {
                    title: "SCHEDULE JAHIT",
                    field: "n_schedule_jahit",
                    hozAlign: "right"
                },

                {
                    title: "FC PRODUKSI",
                    field: "n_fc_produksi_perhitungan",
                    hozAlign: "right"
                },

                {
                    title: "TOTAL SISA",
                    field: "n_total_sisa",
                    hozAlign: "right"
                },

                {
                    title: "UP QTY",
                    field: "n_qty_up",
                    hozAlign: "right"
                },

                {
                    title: "FC CUTTING",
                    field: "n_fc_cutting",
                    hozAlign: "right"
                },

                {
                    title: "SUGGEST KE BAWAH",
                    field: "n_fc_cutting_suggest_down",
                    hozAlign: "right"
                },

                {
                    title: "SUGGEST KE ATAS",
                    field: "n_fc_cutting_suggest_up",
                    hozAlign: "right"
                },

                {
                    title: "KETERANGAN",
                    field: "e_remark",
                    headerFilter: "input",
                    width: 250
                }

            ]

        });

    }

    function createMaterialTable(data) {

        if (materialTable) {
            materialTable.destroy();
        }

        materialTable = new Tabulator("#materialTable", {

            height: "400px",

            layout: "fitDataStretch",

            movableColumns: true,

            pagination: true,

            paginationSize: 20,

            placeholder: "Data tidak ditemukan",

            data: data,

            columns: [

                {
                    title: "NO",
                    formatter: "rownum",
                    width: 60,
                    hozAlign: "center"
                },

                {
                    title: "KODE BARANG",
                    field: "i_product_wip",
                    headerFilter: "input",
                },

                {
                    title: "NAMA BARANG",
                    field: "e_product_wipname",
                    headerFilter: "input",
                },

                {
                    title: "WARNA BARANG",
                    field: "e_color_name",
                    headerFilter: "input",
                },

                {
                    title: "JUMLAH FORECAST CUTTING",
                    field: "n_fc_cutting",
                    hozAlign: "right"
                },

                {
                    title: "KODE MATERIAL",
                    field: "i_material",
                    headerFilter: "input",
                },

                {
                    title: "MATERIAL",
                    field: "e_material_name",
                    headerFilter: "input",
                },

                {
                    title: "SATUAN",
                    field: "e_satuan_name",
                    headerFilter: "input",
                },

                {
                    title: "BAGIAN",
                    field: "e_bagian",
                    headerFilter: "input",
                },

                {
                    title: "P GELAR",
                    field: "v_gelar",
                    hozAlign: "right"
                },

                {
                    title: "V SET",
                    field: "v_set",
                    hozAlign: "right"
                },

                {
                    title: "JML GELAR",
                    field: "jml_gelar",
                    hozAlign: "right"
                },

                {
                    title: "KUANTITAS",
                    field: "n_quantity",
                    hozAlign: "right"
                },

                {
                    title: "KUANTITAS SISA",
                    field: "n_quantity_sisa",
                    hozAlign: "right"
                },

                {
                    title: "STB MATERIAL",
                    field: "stb_material"
                }

            ]

        });

    }

    function loadHeader(data) {

        $("#detail_i_document").html(data.i_document);

        $("#detail_d_document").html(data.d_document);

        $("#detail_i_periode").html(data.i_periode);

    }


    function viewDetail(id) {
        $.ajax({
            url: "<?= base_url($folder . '/cform/view_report_detail'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                id: id
            },
            success: function(res) {

                if (!res.status) {
                    swal("Error", res.message, "error");
                    return;
                }

                $("#detail_i_document").html(res.header.i_document);
                $("#detail_d_document").html(res.header.d_document);
                $("#detail_i_periode").html(res.header.i_periode);
                $("#detail_status").html(res.header.i_status);
                $("#detail_remark").html(res.header.e_remark);

                createForecastTable(res.forecast);
                createMaterialTable(res.material);

                safeModalShow("#modalPreviewDetail");

            },
            error: function(xhr) {

                console.log(xhr.responseText);

                swal("Error", "Terjadi kesalahan server", "error");

            }
        });
    }

    function getTemplateInputPeriodeYM() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2">Pilih Periode</label>
                    </div>
                    <div class="col-md-12">
                        <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= date('Y-m') ?>" autocomplete="off" readonly>
                    </div>
                </div>`;
    }

    function view() {
        const content = getTemplateInputPeriodeYM();
        $('#modalTarikSJBody').html(content);

        $('#periode, .periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm",
            todayBtn: "linked",
            startView: "months",
            minViewMode: "months",
        });
        safeModalShow('#modalTarikSJ');
    }

    $('#formTarikSJ').on('submit', function(e) {
        e.preventDefault();

        const i_periode = $('#periode').val();

        if (!i_periode) {
            alert('Periode Harus Dipilih!');
            return;
        }

        const selectorLoading = '#page-wrapper';
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_fc'); ?>',
            data: {
                i_periode: i_periode,
            },
            beforeSend: function() {
                showLoadingScreen(selectorLoading);
            },
            success: function(data) {
                if (data.data === true) {
                    var $a = $("<a>");
                    $a.attr("href", data.file);
                    $("body").append($a);
                    $a.attr("download", data.nama_file);
                    $a[0].click();
                    $a.remove();
                    $(selectorLoading).unblock();
                } else {
                    new swal('Maaf :(', 'Data untuk fc yang dpilih tidak ada ^_^ ', 'error');
                }
            },
            error: function(response) {
                new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                $(selectorLoading).unblock();
            },
            complete: function(data) {
                $(selectorLoading).unblock();
            }
        });
    });

    function refresh_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/refresh_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    refreshDataTable()
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }

    function refreshDataTable() {
        $('#tabledata').DataTable().destroy();
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
    }

    function cetak(id, dfrom, dto, ibagian) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+dfrom+"/"+dto,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }
</script>
