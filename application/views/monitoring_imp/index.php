<!-- =========================================================
ERP MONITORING DASHBOARD
SAFE VERSION FOR BOOTSTRAP 4 LEGACY
ANTI CONFLICT / SCOPED CSS
========================================================= -->

<div id="erp-monitoring-dashboard" class="erp-monitoring">

    <!-- HEADER -->
    <div class="erp-header">

        <div class="erp-header-left">
            <h2>Monitoring Implementasi Aplikasi</h2>

            <div class="erp-subtitle">
                Monitoring aktivitas penggunaan ERP harian
            </div>
        </div>

        <div class="erp-header-right">

            <!-- <button class="erp-btn erp-btn-dark" id="toggleDarkMode">
                <i class="fa fa-moon"></i>
            </button> -->

            <button class="erp-btn erp-btn-success">
                <i class="fa fa-file-excel"></i>
                Export Excel
            </button>

            <button class="erp-btn erp-btn-danger">
                <i class="fa fa-file-pdf"></i>
                Export PDF
            </button>

        </div>

    </div>

    <!-- FILTER -->
    <div class="erp-card erp-filter-card">

        <div class="erp-grid-4">

            <div class="erp-form-group">

                <label>Periode</label>

                <div class="erp-filter-period">

                    <div class="col-md-4 p-0">

                        <div id="periode_range"
                            class="input-daterange input-group">

                            <input
                                class="erp-input"
                                type="text"
                                name="dfrom"
                                id="dfrom"
                                value="<?= date('d-m-Y') ?>"
                                autocomplete="off"
                                readonly>

                            <span class="erp-date-separator">
                                s/d
                            </span>

                            <input
                                class="erp-input"
                                type="text"
                                name="dto"
                                id="dto"
                                value="<?= date('d-m-Y') ?>"
                                autocomplete="off"
                                readonly>

                        </div>

                    </div>

                    <!-- BUTTON REFRESH -->
                    <button
                        type="button"
                        class="erp-btn erp-btn-primary erp-btn-refresh"
                        id="btnRefreshMonitoring">

                        <i class="fa fa-rotate-right"></i>
                        Refresh

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- KPI -->
    <div class="erp-kpi-grid">

        <div class="erp-kpi-card">
            <div>
                <div class="erp-kpi-title">Total Modul Aktif</div>
                <div class="erp-kpi-value" id="kpi_total_modul">48</div>
            </div>

            <div class="erp-kpi-icon erp-blue">
                <i class="fa fa-layer-group"></i>
            </div>
        </div>

        <div class="erp-kpi-card">
            <div>
                <div class="erp-kpi-title">Sudah Digunakan</div>
                <div class="erp-kpi-value erp-text-success" id="kpi_used">0</div>
            </div>

            <div class="erp-kpi-icon erp-green">
                <i class="fa fa-check"></i>
            </div>
        </div>

        <div class="erp-kpi-card">
            <div>
                <div class="erp-kpi-title">Belum Digunakan</div>
                <div class="erp-kpi-value erp-text-danger" id="kpi_unused">0</div>
            </div>

            <div class="erp-kpi-icon erp-red">
                <i class="fa fa-times"></i>
            </div>
        </div>

        <div class="erp-kpi-card">
            <div>
                <div class="erp-kpi-title">Total Dokumen</div>
                <div class="erp-kpi-value" id="kpi_doc_today">0</div>
            </div>

            <div class="erp-kpi-icon erp-purple">
                <i class="fa fa-file"></i>
            </div>
        </div>

        <div class="erp-kpi-card">
            <div>
                <div class="erp-kpi-title">User Aktif</div>
                <div class="erp-kpi-value" id="kpi_user_active">0</div>
            </div>

            <div class="erp-kpi-icon erp-yellow">
                <i class="fa fa-users"></i>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <!-- =========================================================
CHART SECTION
========================================================= -->

    <div class="erp-chart-grid">

        <!-- LINE CHART -->
        <div class="erp-card erp-chart-card-large">

            <div class="erp-card-title">
                Trend Transaksi Harian
            </div>

            <div class="erp-chart-container">
                <canvas id="erpLineChart"></canvas>
            </div>

        </div>

        <!-- PIE CHART -->
        <div class="erp-card">

            <div class="erp-card-title">
                Status Implementasi
            </div>

            <div class="erp-chart-container">
                <canvas id="erpPieChart"></canvas>
            </div>

        </div>

    </div>

    <!-- TABLE -->
    <div class="erp-card">

        <div class="erp-table-header">

            <div class="erp-card-title">
                Monitoring Transaksi ERP
            </div>

            <!-- <input type="text"
                class="erp-search"
                placeholder="Search..."> -->

        </div>

        <div class="erp-table-wrapper">

            <table class="table table-bordered table-hover erp-datatable" id="erpMonitoringTable" width="100%">

                <thead>
                    <tr>
                        <th>Nama Modul</th>
                        <th>Nama Transaksi</th>
                        <th>Total Dokumen</th>
                        <th>Last Input</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="erpTableBody"></tbody>

            </table>

        </div>

    </div>

</div>

<!-- =========================================================
SCOPED CSS
ANTI CONFLICT BOOTSTRAP 4
========================================================= -->

<style>
    /* =========================================================
DATATABLE
========================================================= */

    .erp-datatable {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    .erp-datatable thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb !important;
        font-weight: 700;
        color: #374151;
    }

    .erp-datatable tbody td {
        vertical-align: middle !important;
    }

    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_filter input {
        border: 1px solid #d1d5db !important;
        border-radius: 10px !important;
        padding: 6px 10px !important;
        outline: none !important;
    }

    .dataTables_length select {
        border: 1px solid #d1d5db !important;
        border-radius: 8px !important;
        padding: 4px 8px !important;
    }

    .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
    }

    .dataTables_paginate .paginate_button.current {
        background: #2563eb !important;
        color: #fff !important;
        border: none !important;
    }

    .erp-filter-period {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .erp-date-separator {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        font-weight: 600;
        color: #64748b;
    }

    .erp-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .erp-btn-refresh {
        height: 42px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
    }

    .erp-btn-refresh:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .erp-btn-refresh.loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .erp-monitoring {
        background: #f5f7fb;
        padding: 20px;
        font-family: 'Segoe UI', sans-serif;
        color: #2d3748;
    }

    /* DARK MODE */
    .erp-monitoring.dark-mode {
        background: #111827;
        color: #fff;
    }

    .erp-monitoring.dark-mode .erp-card {
        background: #1f2937;
        color: #fff;
    }

    .erp-monitoring.dark-mode .erp-input,
    .erp-monitoring.dark-mode .erp-select,
    .erp-monitoring.dark-mode .erp-search {
        background: #111827;
        color: #fff;
        border-color: #374151;
    }

    /* HEADER */
    .erp-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .erp-header h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .erp-subtitle {
        color: #718096;
        margin-top: 5px;
    }

    /* CARD */
    .erp-card {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    /* GRID */
    .erp-grid-4 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
    }

    /* FORM */
    .erp-form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .erp-input,
    .erp-select,
    .erp-search {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        outline: none;
    }

    /* BUTTON */
    .erp-btn {
        border: none;
        border-radius: 10px;
        padding: 10px 16px;
        color: #fff;
        cursor: pointer;
        margin-left: 8px;
    }

    .erp-btn-dark {
        background: #111827;
    }

    .erp-btn-success {
        background: #16a34a;
    }

    .erp-btn-danger {
        background: #dc2626;
    }

    /* KPI */
    .erp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .erp-kpi-card {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .erp-kpi-title {
        color: #718096;
        margin-bottom: 10px;
    }

    .erp-kpi-value {
        font-size: 32px;
        font-weight: 700;
    }

    .erp-kpi-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
        font-size: 24px;
    }

    /* COLOR */
    .erp-blue {
        background: #2563eb;
    }

    .erp-green {
        background: #16a34a;
    }

    .erp-red {
        background: #dc2626;
    }

    .erp-yellow {
        background: #f59e0b;
    }

    .erp-purple {
        background: #7c3aed;
    }

    .erp-cyan {
        background: #0891b2;
    }

    .erp-text-success {
        color: #16a34a;
    }

    .erp-text-danger {
        color: #dc2626;
    }

    .erp-text-primary {
        color: #2563eb;
    }

    /* CHART */
    /* =========================================================
CHART FIX
========================================================= */

    .erp-chart-grid {
        display: grid;
        grid-template-columns: 2fr 2fr;
        gap: 20px;
        margin-bottom: 20px;
        align-items: stretch;
    }

    .erp-chart-card-large {
        min-height: 420px;
    }

    .erp-chart-container {
        position: relative;
        width: 100%;
        height: 340px;
        overflow: hidden;
    }

    .erp-chart-container canvas {
        width: 100% !important;
        height: 100% !important;
        display: block;
    }

    /* RESPONSIVE */
    @media(max-width:1200px) {

        .erp-chart-grid {
            grid-template-columns: 1fr 1fr;
        }

    }

    @media(max-width:768px) {

        .erp-chart-grid {
            grid-template-columns: 1fr;
        }

        .erp-chart-container {
            height: 280px;
        }

    }

    .erp-card-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    /* ALERT */
    .erp-alert {
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .erp-alert-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .erp-alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .erp-alert-warning {
        background: #fef3c7;
        color: #92400e;
    }

    /* TABLE */
    .erp-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .erp-search {
        width: 250px;
    }

    .erp-table-wrapper {
        overflow: auto;
    }

    .erp-table {
        width: 100%;
        border-collapse: collapse;
    }

    .erp-table th {
        background: #edf2f7;
        padding: 14px;
        text-align: left;
        position: sticky;
        top: 0;
    }

    .erp-table td {
        padding: 14px;
        border-bottom: 1px solid #edf2f7;
    }

    .erp-table tr:hover {
        background: #f8fafc;
    }

    /* BADGE */
    .erp-badge {
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .erp-badge-success {
        background: #dcfce7;
        color: #166534;
    }

    .erp-badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .erp-badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    /* PROGRESS */
    .erp-progress {
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        height: 10px;
    }

    .erp-progress-bar {
        width: 81%;
        height: 100%;
        background: #2563eb;
    }

    /* TIMELINE */
    .erp-timeline {
        position: relative;
        padding-left: 30px;
    }

    .erp-timeline:before {
        content: '';
        position: absolute;
        left: 6px;
        top: 0;
        width: 2px;
        height: 100%;
        background: #d1d5db;
    }

    .erp-timeline-item {
        position: relative;
        margin-bottom: 25px;
    }

    .erp-timeline-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #2563eb;
        position: absolute;
        left: -30px;
        top: 5px;
    }

    /* RESPONSIVE */
    @media(max-width:992px) {

        .erp-chart-grid {
            grid-template-columns: 1fr;
        }

    }

    @media(max-width:768px) {

        .erp-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .erp-header-right {
            margin-top: 15px;
        }

        .erp-btn {
            margin-bottom: 10px;
        }

    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- =========================================================
LIBRARY
========================================================= -->

<!-- =========================================================
SCRIPT
========================================================= -->

<script>
    // =====================================================
    // GLOBAL CHART
    // =====================================================

    let lineChart = null;
    let pieChart = null;
    let monitoringTable = null;

    // =====================================================
    // INIT CHART
    // =====================================================
    function loadChartJs(callback) {

        // jika sudah ada
        if (typeof Chart !== 'undefined') {

            callback();

            return;
        }

        // cek apakah script sedang diload
        if ($('#dynamicChartJs').length) {

            let checkChart = setInterval(function() {

                if (typeof Chart !== 'undefined') {

                    clearInterval(checkChart);

                    callback();

                }

            }, 100);

            return;
        }

        // inject script
        let script = document.createElement('script');

        script.src =
            'https://cdn.jsdelivr.net/npm/chart.js';

        script.id = 'dynamicChartJs';

        script.onload = function() {

            callback();

        };

        document.body.appendChild(script);

    }

    function initMonitoringChart() {

        if (typeof Chart === 'undefined') {

            console.error('Chart.js belum terload');

            return;

        }

        // =============================================
        // DESTROY OLD CHART
        // =============================================

        if (lineChart instanceof Chart) {
            lineChart.destroy();
            lineChart = null;
        }

        if (pieChart instanceof Chart) {
            pieChart.destroy();
            pieChart = null;
        }

        // =============================================
        // LINE CHART
        // =============================================

        const lineCanvas =
            document.getElementById('erpLineChart');

        if (lineCanvas) {

            lineChart = new Chart(lineCanvas, {

                type: 'line',

                data: {

                    labels: [],

                    datasets: [{
                        label: 'Transaksi',
                        data: [],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,0.15)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2
                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    animation: false,

                    plugins: {
                        legend: {
                            display: true
                        }
                    }

                }

            });

        }

        // =============================================
        // PIE CHART
        // =============================================

        const pieCanvas =
            document.getElementById('erpPieChart');

        if (pieCanvas) {

            pieChart = new Chart(pieCanvas, {

                type: 'pie',

                data: {

                    labels: [
                        'Total Modul',
                        'Sudah Digunakan',
                        'Belum Digunakan'
                    ],

                    datasets: [{
                        data: [0, 0, 0],
                        backgroundColor: [
                            '#16a34a',
                            '#f59e0b',
                            '#dc2626'
                        ]
                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    animation: false

                }

            });

        }

    }

    // =====================================================
    // LOAD DATA
    // =====================================================

    function loadMonitoringData() {

        const btn = $('#btnRefreshMonitoring');

        btn.prop('disabled', true);

        btn.html(`
        <i class="fa fa-spinner fa-spin"></i>
        Loading...
    `);

        $('#erpTableBody').html(`
        <tr>
            <td colspan="9" class="text-center">
                Loading...
            </td>
        </tr>
    `);

        $.ajax({

            url: '<?= base_url($folder . "/cform/get_data"); ?>',

            type: 'POST',

            dataType: 'JSON',

            data: {

                dfrom: $('#dfrom').val(),
                dto: $('#dto').val(),
                divisi: $('#divisi').val(),
                cabang: $('#cabang').val(),
                jenis: $('#jenis_transaksi').val()

            },

            success: function(response) {

                if (!response) {
                    return;
                }

                // =========================================
                // KPI
                // =========================================

                $('#kpi_total_modul').html(response.kpi.total_modul);
                $('#kpi_used').html(response.kpi.used);
                $('#kpi_unused').html(response.kpi.unused);
                $('#kpi_doc_today').html(response.kpi.doc_today);
                $('#kpi_user_active').html(response.kpi.user_active);

                // =========================================
                // TABLE
                // =========================================

                // destroy dulu
                if ($.fn.DataTable.isDataTable('#erpMonitoringTable')) {

                    $('#erpMonitoringTable')
                        .DataTable()
                        .destroy();

                }

                let html = '';

                $.each(response.table, function(i, item) {

                    let badge = '';

                    // STATUS
                    if (item.status == 'Aktif') {

                        badge = `
                        <span class="erp-badge erp-badge-success">
                            Aktif
                        </span>
                    `;

                    } else {

                        badge = `
                        <span class="erp-badge erp-badge-danger">
                            Belum Digunakan
                        </span>
                    `;

                    }

                    html += `
                    <tr>

                        <td>${item.modul}</td>
                        <td>${item.transaksi}</td>
                        <td>${item.document}</td>
                        <td>${item.last_input}</td>
                        <td>${badge}</td>

                    </tr>
                `;

                });

                $('#erpTableBody').html(html);

                // init ulang datatable
                initDataTable();

                // =========================================
                // UPDATE LINE
                // =========================================

                if (lineChart) {

                    lineChart.data.labels =
                        response.chart.line.labels;

                    lineChart.data.datasets[0].data =
                        response.chart.line.data;

                    lineChart.update();

                }

                // =========================================
                // UPDATE PIE
                // =========================================

                if (pieChart) {

                    pieChart.data.datasets[0].data =
                        response.chart.pie.data;

                    pieChart.update();

                }

            },

            error: function(xhr) {

                console.log(xhr.responseText);

                alert('Gagal load data');

            },

            complete: function() {

                btn.prop('disabled', false);

                btn.html(`
                <i class="fa fa-rotate-right"></i>
                Refresh
            `);

            }

        });

    }

    // =====================================================
    // BUTTON REFRESH
    // =====================================================

    $(document)
        .off('click', '#btnRefreshMonitoring')
        .on('click', '#btnRefreshMonitoring', function() {

            loadMonitoringData();

        });

    // =====================================================
    // INIT PAGE
    // =====================================================

    function initDataTable() {

        // destroy jika sudah ada
        if ($.fn.DataTable.isDataTable('#erpMonitoringTable')) {

            $('#erpMonitoringTable')
                .DataTable()
                .destroy();

        }

        monitoringTable = $('#erpMonitoringTable').DataTable({

            responsive: true,

            processing: false,

            serverSide: false,

            searching: true,

            ordering: true,

            paging: true,

            info: true,

            autoWidth: false,

            pageLength: 10,

            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],

            language: {

                search: '',
                searchPlaceholder: 'Search monitoring...',

                lengthMenu: '_MENU_ data per page',

                zeroRecords: 'Data tidak ditemukan',

                info: 'Showing _START_ to _END_ of _TOTAL_ data',

                infoEmpty: 'Tidak ada data',

                paginate: {
                    previous: '‹',
                    next: '›'
                }

            }

        });

    }

    function initMonitoringPage() {

        // DATEPICKER
        $('#periode_range').datepicker({

            language: 'id',
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true,
            todayBtn: 'linked',
            inputs: $('#periode_range input')

        });

        // CHART
        initMonitoringChart();

        // LOAD
        loadMonitoringData();

    }

    // =====================================================
    // FIRST LOAD
    // =====================================================

    loadChartJs(function() {

        initMonitoringPage();

    });
</script>
