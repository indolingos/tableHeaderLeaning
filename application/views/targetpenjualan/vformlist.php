<style>
    .customer-cell {
        cursor: pointer;
    }

    .customer-select {
        width: 100% !important;
    }

    #table-edit td,
    #table-edit th {
        vertical-align: middle;
    }

    td.editable {
        cursor: pointer;
        min-width: 140px;
        position: relative;
    }

    td.editing {
        padding: 0 !important;
        background: #fff3cd;
    }

    td.saved {
        background: #d4edda !important;
    }

    td.error {
        background: #f8d7da !important;
    }

    .cell-input {
        width: 100%;
        border: 0;
        padding: .5rem;
        height: 38px;
    }

    .row-new {
        background: #e2f0ff;
    }

    .action-btn {
        width: 35px;
    }

    .upload-wrapper {
        max-width: 400px;
    }

    .upload-box {
        position: relative;
        border: 2px dashed #ccc;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        background: #fafafa;
        cursor: pointer;
        transition: 0.2s;
    }

    .upload-box.dragover {
        border-color: #28a745;
        background: #f0fff4;
    }

    .upload-box input {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .upload-content .icon {
        font-size: 30px;
    }

    #file_name {
        margin-top: 10px;
        font-size: 13px;
        color: #555;
    }

    .progress {
        background: #eee;
        border-radius: 5px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background: #28a745;
        color: #fff;
        text-align: center;
        font-size: 12px;
    }

    .btn-upload {
        margin-top: 10px;
        padding: 8px 15px;
        border: none;
        background: #007bff;
        color: white;
        border-radius: 5px;
    }

    /* #dynamicFilterModal .modal-dialog {
        width: 95%;
        max-width: 95%;
    } */
</style>

<!-- <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bower_components/jquery-datatables-editable/datatables.css" />
<link href="<?= base_url(); ?>assets/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.css" rel="stylesheet"> -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list mr-2 fa-lg"></i><?= $title; ?></div>
            <div class="panel-body table-responsive">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Tabstyle start -->
                        <section>
                            <div class="sttabs tabs-style-bar">
                                <nav>
                                    <ul>
                                        <li><a href="#section-bar-1" class="sticon ti-stats-up"><span>TARGET AREA</span></a></li>
                                        <li><a href="#section-bar-2" class="sticon ti-stats-down"><span>TARGET CUSTOMER</span></a></li>
                                    </ul>
                                </nav>
                                <div class="content-wrap">
                                    <section id="section-bar-1">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/index'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                                                <div class="form-group row col-md-2">
                                                    &nbsp;
                                                </div>
                                                <div class="form-group row col-md-8">
                                                    <label class="col-md-6">Periode</label>
                                                    <label class="col-md-6"></label>
                                                    <div class="col-sm-6 row">
                                                        <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $prev ?>','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-left mr-2"></i>Prev</a>
                                                        <div class="col-sm-6">
                                                            <input class="form-control input-sm periode" readonly="" type="text" name="periode" id="periode" value="<?= $periode; ?>">
                                                        </div>
                                                        <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $next ?>','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-right mr-2"></i>Next</a>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <button type="submit" id="submit-area" class="btn btn-block btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                                                                onclick="show('<?= $folder; ?>/cform/tambah/<?= $periode; ?>','#main'); return false;"
                                                                class="btn btn-block btn-primary btn-sm"><i class="fa fa-plus text-white mr-2"></i><span class="text-white">Tambah</span></a>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <div class="form-group row col-md-2">
                                                    &nbsp;
                                                </div>
                                                </form>
                                                <table id="tabledata" class="table-info display nowrap" cellspacing="0" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th width="2%;">No</th>
                                                            <th>Periode</th>
                                                            <th>Area</th>
                                                            <th>Target</th>
                                                            <th width="3%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- </div> -->
                                        </div>
                                    </section>
                                    <section id="section-bar-2">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/index'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                                                <div class="form-group row col-md-2">
                                                    &nbsp;
                                                </div>
                                                <div class="form-group row col-md-8">
                                                    <label class="col-md-6">Periode</label>
                                                    <label class="col-md-6"></label>
                                                    <div class="col-sm-6 row">
                                                        <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $prev ?>/customer','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-left mr-2"></i>Prev</a>
                                                        <div class="col-sm-6">
                                                            <input class="form-control input-sm periode" readonly="" type="text" name="periode" value="<?= $periode; ?>">
                                                            <input type="hidden" name="jenis" value="customer">
                                                        </div>
                                                        <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $next ?>/customer','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-right mr-2"></i>Next</a>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <button type="submit" id="submit-customer" class="btn btn-block btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <button type="button" id="addrow" class="btn btn-block btn-primary btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <button type="button" id="upload" class="btn btn-block btn-warning btn-sm"><i class="fa fa-upload"></i>&nbsp;&nbsp;Upload</button>
                                                    </div>
                                                </div>
                                                <div class="form-group row col-md-2">
                                                    &nbsp;
                                                </div>
                                                </form>
                                                <!-- SUMMARY CARDS -->
                                                <div id="summary-cards" style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:1.5rem;">
                                                    <div class="scard" style="background:#f0f4ff; border-radius:8px; padding:1rem; display:flex; align-items:center; gap:12px;">
                                                        <div style="width:42px;height:42px;border-radius:8px;background:#dbe8ff;display:flex;align-items:center;justify-content:center;font-size:20px;color:#185FA5;">
                                                            <i class="fa fa-users"></i>
                                                        </div>
                                                        <div>
                                                            <div style="font-size:11px;color:#666;margin-bottom:2px;">TOTAL PELANGGAN</div>
                                                            <div id="stat-pelanggan" style="font-size:22px;font-weight:600;">0</div>
                                                            <div style="font-size:11px;color:#999;">aktif tercatat</div>
                                                        </div>
                                                    </div>
                                                    <div class="scard" style="background:#f0fff8; border-radius:8px; padding:1rem; display:flex; align-items:center; gap:12px;">
                                                        <div style="width:42px;height:42px;border-radius:8px;background:#c8f0e0;display:flex;align-items:center;justify-content:center;font-size:20px;color:#0F6E56;">
                                                            <i class="fa fa-money"></i>
                                                        </div>
                                                        <div>
                                                            <div style="font-size:11px;color:#666;margin-bottom:2px;">TOTAL TARGET (RP)</div>
                                                            <div id="stat-target-rp" style="font-size:22px;font-weight:600;">Rp 0</div>
                                                            <div style="font-size:11px;color:#999;">keseluruhan nominal</div>
                                                        </div>
                                                    </div>
                                                    <div class="scard" style="background:#fffbf0; border-radius:8px; padding:1rem; display:flex; align-items:center; gap:12px;">
                                                        <div style="width:42px;height:42px;border-radius:8px;background:#ffe8b0;display:flex;align-items:center;justify-content:center;font-size:20px;color:#854F0B;">
                                                            <i class="fa fa-cubes"></i>
                                                        </div>
                                                        <div>
                                                            <div style="font-size:11px;color:#666;margin-bottom:2px;">TOTAL TARGET QTY</div>
                                                            <div id="stat-target-qty" style="font-size:22px;font-weight:600;">0</div>
                                                            <div style="font-size:11px;color:#999;">unit / produk</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <table class="table table-info table-lg table-striped table-bordered" id="editable-datatable">
                                                    <thead>
                                                        <tr>
                                                            <th>Customer</th>
                                                            <th class="text-right">Target (Rp)</th>
                                                            <th class="text-right">Target (Qty)</th>
                                                            <th class="text-center" width="5%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php if (count($data_customer) > 0) { ?>

                                                            <?php foreach ($data_customer as $row) { ?>

                                                                <tr data-id="<?= $row->id; ?>">

                                                                    <td class="customer-cell" data-customer="<?= $row->id_customer; ?>">
                                                                        <?= $row->i_customer . ' ~ ' . $row->e_customer_name; ?>
                                                                    </td>

                                                                    <td class="text-right"><?= number_format($row->v_target, 2, ',', '.'); ?></td>

                                                                    <td class="text-right"><?= number_format($row->n_target, 2, ',', '.'); ?></td>

                                                                    <td class="text-center">
                                                                        <button type="button" class="btn btn-danger btn-sm remove-row delete-customer" data-id="<?= $row->id; ?>">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </td>

                                                                </tr>

                                                            <?php } ?>

                                                        <?php } ?>
                                                    </tbody>
                                                </table>

                                                <!-- MODAL CUSTOMER -->
                                                <div class="modal fade" id="modal-customer" tabindex="-1">
                                                    <div class="modal-dialog modal-lg" style="max-width:90%">
                                                        <div class="modal-content">

                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Pilih Customer</h4>

                                                                <button type="button" class="close" data-dismiss="modal">
                                                                    <span>&times;</span>
                                                                </button>
                                                            </div>

                                                            <div class="modal-body">

                                                                <table class="table table-bordered table-striped" id="table-customer-modal" width="100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Kode Customer</th>
                                                                            <th>Nama Customer</th>
                                                                        </tr>
                                                                    </thead>
                                                                </table>

                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                                <!-- /content -->
                            </div>
                            <!-- /tabs -->
                        </section>
                        <!-- Tabstyle start -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- .row -->

<!-- <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery-datatables-editable/jquery.dataTables.js"></script>
<script src="<?= base_url(); ?>assets/plugins/bower_components/tiny-editable/mindmup-editabletable.js"></script>
<script src="<?= base_url(); ?>assets/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js"></script> -->
<script>
    let F_PERIODE = '<?= $periode; ?>';
    let modalId = 'dynamicFilterModal';
    let activeCustomerCell = null;
    let customerModalOpen = false;

    function initTabs(active = 0) {

        $('.sttabs nav ul li').removeClass('tab-current');
        $('.content-wrap section').removeClass('content-current');

        $('.sttabs nav ul li:eq(' + active + ')').addClass('tab-current');
        $('.content-wrap section:eq(' + active + ')').addClass('content-current');
    }

    $(document).on('click', '.sttabs nav ul li a', function(e) {

        e.preventDefault();

        var index = $(this).parent().index();

        initTabs(index);
    });

    function initEditable() {

        $('#editable-datatable tbody td').off('click');

        // TARGET RP
        $('#editable-datatable tbody td:nth-child(2)').on('click', function() {

            let td = $(this);

            if (td.find('input').length > 0) {
                return;
            }

            let value = unformatNumber(td.text());

            td.addClass('editing');

            td.html(`
            <input type="text"
                class="form-control input-sm input-edit text-right"
                value="${value}">
        `);

            td.find('input')
                .focus()
                .select();
        });

        // TARGET QTY
        $('#editable-datatable tbody td:nth-child(3)').on('click', function() {

            let td = $(this);

            if (td.find('input').length > 0) {
                return;
            }

            let value = unformatNumber(td.text());

            td.addClass('editing');

            td.html(`
            <input type="text"
                class="form-control input-sm input-edit text-right"
                value="${value}">
        `);

            td.find('input')
                .focus()
                .select();
        });
    }

    $(document).ready(function() {

        <?php if ($jenis == 'customer') { ?>
            initTabs(1);
        <?php } else { ?>
            initTabs(0);
        <?php } ?>

        showCalendar4('.periode', null, 0);

        datatablemod(
            '#tabledata',
            base_url + '<?= $folder; ?>/Cform/data/<?= $periode; ?>'
        );

        // INIT DATATABLE
        let tableEditable = $('#editable-datatable').DataTable({
            paging: true,
            searching: true,
            ordering: false,
            info: true,
            destroy: true
        });

        $('#editable-datatable_wrapper').prepend($('#summary-cards'));

        initEditable();
        updateSummary();

        tableEditable.on('draw', function() {
            initEditable();
            updateSummary();
        });

        /* =========================================
        UPDATE INLINE (blur) — kirim ke server
        ========================================= */
        $(document).off('blur.inputedit').on('blur.inputedit', '.input-edit', function() {

            let input = $(this);
            let td = input.closest('td');
            let tr = td.closest('tr');
            let column = td.index();
            let raw = input.val().replace(/[^0-9.,]/g, '');
            let id = tr.attr('data-id');

            let numVal = unformatNumber(raw);

            // validasi: tidak boleh 0
            if (numVal <= 0) {
                td.addClass('error');
                setTimeout(function() {
                    td.removeClass('error');
                }, 2000);

                if (column === 1) {
                    swal('Perhatian', 'Target (Rp) tidak boleh 0', 'warning');
                    td.removeClass('editing').addClass('text-right').html(formatRupiah(0));
                }
                if (column === 2) {
                    swal('Perhatian', 'Target (Qty) tidak boleh 0', 'warning');
                    td.removeClass('editing').addClass('text-right').html(formatQty(0));
                }

                updateSummary();
                return;
            }

            // format tampilan
            if (column === 1) {
                td.removeClass('editing').addClass('text-right').html(formatRupiah(numVal));
            }
            if (column === 2) {
                td.removeClass('editing').addClass('text-right').html(formatQty(numVal));
            }

            // baris baru belum punya id — skip AJAX
            if (!id || id === 'new') {
                updateSummary();
                return;
            }

            // ambil nilai final dari DOM setelah diformat
            let v_target = unformatNumber(tr.find('td:nth-child(2)').text().trim());
            let n_target = unformatNumber(tr.find('td:nth-child(3)').text().trim());

            $.ajax({
                url: '<?= base_url($folder . "/cform/update_customer"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id,
                    v_target,
                    n_target
                },
                success: function(res) {
                    if (!res.status) {
                        td.addClass('error');
                        setTimeout(function() {
                            td.removeClass('error');
                        }, 2000);
                        return;
                    }
                    td.addClass('saved');
                    setTimeout(function() {
                        td.removeClass('saved');
                    }, 1500);
                    updateSummary();
                },
                error: function() {
                    td.addClass('error');
                    setTimeout(function() {
                        td.removeClass('error');
                    }, 2000);
                }
            });
        });

        // ENTER
        $(document).on('keydown', '.input-edit', function(e) {

            if (e.keyCode == 13) {
                $(this).blur();
            }
        });

        // HANYA ANGKA
        $(document).on('keypress', '.input-edit', function(e) {

            let charCode = e.which || e.keyCode;

            // angka
            if (charCode >= 48 && charCode <= 57) {
                return true;
            }

            // koma
            if (charCode == 44) {
                return true;
            }

            // titik
            if (charCode == 46) {
                return true;
            }

            // backspace
            if (charCode == 8) {
                return true;
            }

            e.preventDefault();
            return false;
        });

        /* =========================================
        OPEN MODAL CUSTOMER
        ========================================= */
        $(document).off('click.customer').on('click.customer', '.customer-cell', function(e) {

            e.preventDefault();
            e.stopPropagation();

            // kalau modal sedang buka / transisi
            if (customerModalOpen) {
                return;
            }

            customerModalOpen = true;

            activeCustomerCell = this;

            let id_customer = [];

            $('#editable-datatable tbody .customer-cell').each(function() {

                let id = $(this).attr('data-customer');

                if (id) {
                    id_customer.push(id);
                }
            });

            loadCustomerTable(id_customer);

            $('#modal-customer').modal('show');
        });


        /* =========================================
        PILIH CUSTOMER — update DOM + simpan ke DB
        ========================================= */
        $(document).off('click.pilihcustomer').on('click.pilihcustomer', '.pilih-customer', function(e) {

            e.preventDefault();
            e.stopPropagation();

            let id = $(this).data('id');
            let text = $(this).data('text');

            if (!activeCustomerCell) return;

            let cell = $(activeCustomerCell);
            let row = cell.closest('tr');
            let rowId = row.attr('data-id');

            // update DOM langsung
            cell.attr('data-customer', id).text(text);

            $('#modal-customer').modal('hide');

            // baris baru — skip AJAX, nanti disimpan saat klik tombol save
            if (!rowId || rowId === 'new') return;

            // baris existing — langsung update ke server
            $.ajax({
                url: '<?= base_url($folder . "/cform/update_customer"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: rowId,
                    id_customer: id
                },
                success: function(res) {

                    if (!res.status) {
                        swal('Error', res.message || 'Gagal update customer', 'error');
                        return;
                    }

                    // feedback visual hijau sebentar
                    cell.addClass('saved');
                    setTimeout(function() {
                        cell.removeClass('saved');
                    }, 1500);
                },
                error: function() {
                    swal('Error', 'Gagal update customer', 'error');
                    cell.addClass('error');
                    setTimeout(function() {
                        cell.removeClass('error');
                    }, 2000);
                }
            });
        });

        /* =========================================
        SIMPAN BARIS BARU — sekali binding saja
        ========================================= */
        $(document).off('click.savenew').on('click.savenew', '.save-new-row', function() {

            let btn = $(this);
            let row = btn.closest('tr');
            let id_cust = row.find('.customer-cell').attr('data-customer');
            let v_target = unformatNumber(row.find('td:nth-child(2)').text().trim());
            let n_target = unformatNumber(row.find('td:nth-child(3)').text().trim());

            if (!id_cust) {
                swal('Perhatian', 'Pilih customer terlebih dahulu', 'warning');
                return;
            }

            // disable tombol supaya tidak bisa klik 2x
            btn.prop('disabled', true);

            $.ajax({
                url: '<?= base_url($folder . "/cform/save_customer"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id_customer: id_cust,
                    v_target: v_target,
                    n_target: n_target,
                    periode: F_PERIODE
                },
                beforeSend: function() {
                    showLoadingScreen('#main');
                },
                success: function(res) {

                    if (!res.status) {
                        swal('Error', res.message, 'error');
                        btn.prop('disabled', false);
                        return;
                    }

                    row.attr('data-id', res.id).removeClass('row-new');
                    row.find('td:last').html(`
                <button type="button"
                    class="btn btn-danger btn-sm delete-customer"
                    data-id="${res.id}">
                    <i class="fa fa-trash"></i>
                </button>
            `);

                    swal('Berhasil', 'Data berhasil disimpan', 'success');
                    updateSummary();
                },
                error: function() {
                    swal('Error', 'Gagal menyimpan data', 'error');
                    btn.prop('disabled', false);
                },
                complete: function() {
                    $('#main').unblock();
                }
            });
        });

        /* =========================================
        BATAL TAMBAH — sekali binding saja
        ========================================= */
        $(document).off('click.cancelnew').on('click.cancelnew', '.cancel-new-row', function() {
            $(this).closest('tr').remove();
            updateSummary();
        });

        /* =========================================
        TAMBAH BARIS BARU
        ========================================= */
        $(document).off('click.addrow').on('click.addrow', '#addrow', function() {

            if ($('#editable-datatable tbody tr.row-new').length > 0) {
                swal('Perhatian', 'Simpan data sebelumnya terlebih dahulu', 'warning');
                return;
            }

            let newRow = `
            <tr class="row-new" data-id="new">
                <td class="customer-cell" data-customer="">
                    <span style="color:#aaa;">— Klik untuk pilih customer —</span>
                </td>
                <td class="text-right" style="cursor:pointer;">0,00</td>
                <td class="text-right" style="cursor:pointer;">0</td>
                <td class="text-center">
                    <button type="button" class="btn btn-success btn-sm save-new-row mr-1">
                        <i class="fa fa-save"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm cancel-new-row">
                        <i class="fa fa-times"></i>
                    </button>
                </td>
            </tr>`;

            $('#editable-datatable tbody').prepend(newRow);

            initEditable();
        });

        /* =========================================
        DELETE CUSTOMER — fix _aData & double confirm
        ========================================= */
        $(document).off('click.deletecustomer').on('click.deletecustomer', '.delete-customer', function() {

            let btn = $(this);
            let id = btn.data('id');
            let row = btn.closest('tr');

            if (!confirm('Hapus data ini?')) return;

            $.ajax({
                url: '<?= base_url($folder . "/cform/delete_customer"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id
                },
                success: function(res) {

                    if (res && !res.status) {
                        swal('Error', res.message, 'error');
                        return;
                    }

                    let dt = $('#editable-datatable').DataTable();

                    // Cara aman: cari node row di DataTables via selector DOM
                    let dtRow = dt.row(function(idx, data, node) {
                        return $(node).attr('data-id') == id;
                    });

                    if (dtRow.any()) {
                        // row dikenal DataTables — hapus via API
                        dtRow.remove().draw(false);
                    } else {
                        // row tidak dikenal DataTables (misal baris row-new) — hapus DOM langsung
                        row.remove();
                    }

                    updateSummary();
                },
                error: function() {
                    swal('Error', 'Gagal hapus data', 'error');
                }
            });
        });


        /* =========================================
        RESET MODAL
        ========================================= */
        $('#modal-customer').on('shown.bs.modal', function() {

            customerModalOpen = true;
        }).on('hidden.bs.modal', function() {

            customerModalOpen = false;

            activeCustomerCell = null;

            if ($.fn.DataTable.isDataTable('#table-customer-modal')) {

                $('#table-customer-modal')
                    .DataTable()
                    .destroy();
            }

            $('#table-customer-modal tbody').html('');
        });

        $('#upload').on('click', function() {
            loadFilter();
        });

    });

    function loadFilter() {
        let templateFilter = new TemplateFilter();
        templateFilter.show();
    }

    function TemplateFilter() {

        function generateInputs() {
            return `
            <div class="mb-2">
                <label class="mt-2">SELECT PERIODE</label>
                <div class="input-group">
                    <input
                        class="form-control form-control-sm input-sm periode_upload"
                        type="text"
                        name="periode_upload"
                        id="periode_upload"
                        value="<?= date('m-Y') ?>"
                        autocomplete="off"
                        readonly>
                </div>
            </div>
        `;
        }

        function initElement() {

            $('#periode_upload').datepicker({
                language: "id",
                autoclose: true,
                todayHighlight: true,
                format: "mm-yyyy",
                startView: "months",
                minViewMode: "months"
            });

            if (F_PERIODE && F_PERIODE !== '') {
                $('#periode_upload').datepicker('update', F_PERIODE);
            }

            $('#periode_upload').on('change', function() {
                F_PERIODE = $(this).val();
            });
        }

        function createModal() {

            $('#' + modalId).remove();

            let modal = $(`
                <div class="modal fade" id="${modalId}" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <b>Upload Target Penjualan Customer</b>
                                </h5>

                                <button type="button"
                                    class="close"
                                    data-dismiss="modal">

                                    <span>&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">

                                ${generateInputs()}

                                <div class="mt-3">
                                    <label><b>Upload File</b></label>

                                    <div class="upload-box" id="drop_area">
                                        <input type="file"
                                            id="file_upload"
                                            name="file_upload"
                                            accept=".xlsx">

                                        <div class="text-center">
                                            📁 Klik / drag file
                                            <div id="file_name">
                                                Belum ada file
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-inverse" data-dismiss="modal">
                                    <i class="fa fa-times"></i> Cancel
                                </button>

                                <button type="button" class="btn btn-info" onclick="executeUnduh();">
                                    <i class="fa fa-download"></i> Download Template
                                </button>

                                <button type="submit" class="btn btn-primary" onclick="executeUpload();">
                                    <i class="fa fa-upload"></i> Upload Data
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            `);

            $('body').append(modal);

            initElement();

            $('#' + modalId).modal('show');
        }

        return {
            show: createModal
        };
    }

    function executeUpload() {

        let fileUpload = $("#file_upload")[0].files[0];

        if (!fileUpload) {
            swal("Oops!", "Pilih file dulu", "warning");
            return;
        }

        let formData = new FormData();
        formData.append("file_upload", fileUpload);
        formData.append("periode", F_PERIODE);

        $.ajax({
            url: '<?= base_url($folder . "/cform/import"); ?>',
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',

            beforeSend: function() {
                showLoadingScreen('#main');
            },

            success: function(res) {

                let data = (typeof res === 'string') ? JSON.parse(res) : res;

                if (!data.status) {
                    swal("Error", data.message, "error");
                    return;
                }

                $('#modal_result').html(data.html);
            },
            success: function(response) {

                if (!response.status) {
                    swal("Maaf :(", response.message, "info");
                    return;
                }

                $("#main").html(response.html);
                $("#" + modalId).modal('hide');
            },

            error: function() {
                swal("Error", "Upload gagal", "error");
            },

            complete: function() {
                $('#main').unblock();
            }
        });
    }

    function executeUnduh() {
        const selectorLoading = '#page-wrapper';
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_template'); ?>',
            data: {
                'periode': F_PERIODE,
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
                    new swal('Maaf :(', 'Gagal Export Template', 'error');
                }
            },
            error: function(response) {
                new swal('Gagal :(', 'Gagal Export Template ', 'error');
                $(selectorLoading).unblock();
            },
            complete: function(data) {
                $(selectorLoading).unblock();
            }
        });
    }

    /* ===================== UPLOAD UI ===================== */
    $(document).on('change', '#file_upload', function() {
        handleFile(this.files[0]);
    });

    $(document).on('dragover', '#drop_area', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });

    $(document).on('dragleave', '#drop_area', function() {
        $(this).removeClass('dragover');
    });

    $(document).on('drop', '#drop_area', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');

        let file = e.originalEvent.dataTransfer.files[0];
        $('#file_upload')[0].files = e.originalEvent.dataTransfer.files;

        handleFile(file);
    });

    function handleFile(file) {
        if (!file) return;

        let ext = file.name.split('.').pop().toLowerCase();

        if (!['xls', 'xlsx', 'csv'].includes(ext)) {
            alert('Format salah!');
            resetUpload();
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('Max 10MB!');
            resetUpload();
            return;
        }

        $('#file_name').text(file.name);
    }

    function resetUpload() {
        $('#file_upload').val('');
        $('#file_name').text('Belum ada file');
    }

    function unformatNumber(value) {
        value = String(value || '0').trim();

        // hapus semua karakter selain angka, koma, titik
        value = value.replace(/[^0-9.,]/g, '');

        // format Indonesia: titik = ribuan, koma = desimal
        // hapus semua titik (ribuan), ganti koma terakhir jadi titik (desimal)
        value = value.replace(/\./g, ''); // hapus semua titik ribuan
        value = value.replace(',', '.'); // ganti koma desimal → titik

        let result = parseFloat(value);
        return isNaN(result) ? 0 : result;
    }

    function formatRupiah(value) {
        let num = typeof value === 'number' ? value : parseFloat(unformatNumber(value));
        if (isNaN(num)) num = 0;
        return num.toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function formatQty(value) {
        let num = typeof value === 'number' ? value : parseFloat(unformatNumber(value));
        if (isNaN(num)) num = 0;
        return num.toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

    function loadCustomerTable(id_customer = []) {

        if ($.fn.DataTable.isDataTable('#table-customer-modal')) {

            $('#table-customer-modal')
                .DataTable()
                .destroy();
        }

        $('#table-customer-modal tbody').html('');

        $('#table-customer-modal').DataTable({

            processing: true,
            serverSide: false,
            searching: true,
            ordering: false,
            destroy: true,

            ajax: {
                url: '<?= base_url($folder . "/cform/customer_datatable"); ?>',
                type: 'POST',

                data: function(d) {
                    d.id_customer = id_customer;
                },

                dataSrc: 'data'
            },

            columns: [

                {
                    data: 'i_customer',

                    render: function(data, type, row) {

                        return `
                        <span
                            class="pilih-customer"
                            style="cursor:pointer;color:#007bff;"
                            data-id="${row.id}"
                            data-text="${row.i_customer} ~ ${row.e_customer_name}">
                            ${row.i_customer}
                        </span>
                    `;
                    }
                },

                {
                    data: 'e_customer_name',

                    render: function(data, type, row) {

                        return `
                        <span
                            class="pilih-customer"
                            style="cursor:pointer;color:#007bff;"
                            data-id="${row.id}"
                            data-text="${row.i_customer} ~ ${row.e_customer_name}">
                            ${row.e_customer_name}
                        </span>
                    `;
                    }
                }
            ]
        });
    }

    /* =========================================
    SUMMARY CARDS — hitung & update
    ========================================= */
    function updateSummary() {
        let totalPelanggan = 0;
        let totalRp = 0;
        let totalQty = 0;

        $('#editable-datatable tbody tr').each(function() {
            let $row = $(this);

            // skip baris kosong / baris "No data"
            if ($row.find('td').length < 3) return;
            if ($row.hasClass('dataTables_empty')) return;

            totalPelanggan++;

            let rpText = $row.find('td:nth-child(2)').text().trim();
            let qtyText = $row.find('td:nth-child(3)').text().trim();

            totalRp += parseFloat(unformatNumber(rpText)) || 0;
            totalQty += parseFloat(unformatNumber(qtyText)) || 0;
        });

        $('#stat-pelanggan').text(totalPelanggan);
        $('#stat-target-rp').text('Rp ' + formatRupiah(totalRp));
        $('#stat-target-qty').text(Math.round(totalQty).toLocaleString('id-ID'));
    }
</script>