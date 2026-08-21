<style>
    .table-xs>thead>tr>td,
    .table-xs>tbody>tr>td,
    .table-xs>tfoot>tr>td {
        padding: 4px;
    }

    .table-xs>thead>tr>th,
    .table-xs>tbody>tr>th,
    .table-xs>tfoot>tr>th {
        padding: 5px;
    }

    .table-xs tr:nth-child(even) {
        background-color: #e7e9eb;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info shadow">
            <div class="panel-heading">
                <i class="fa fa-download mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-3 text-right">
                        <!-- <span class="text-right">Periode : </span> -->
                        <label class="mt-2">SELECT PERIODE</label>
                    </div>
                    <div class="col-sm-2">
                        <!-- <input type="text" id="dfrom" name="dfrom" class="form-control input-sm date" readonly value="<?= date("d-m-Y"); ?>"> -->
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("01-m-Y"); ?>" id="dfrom" name="dfrom" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-minus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <!-- <input type="text" id="dto" name="dto" class="form-control input-sm date" readonly value="<?= date("d-m-Y"); ?>"> -->
                        <div class="input-group mb-3">
                            <input type="text" readonly value="<?= date("d-m-Y"); ?>" id="dto" name="dto" class="form-control date input-sm" placeholder="" aria-label="" aria-describedby="basic-addon1">
                            <button class="btn btn-sm btn-primary btn-light-danger" type="button">
                                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <select class="form-control form-control-sm select2" id="i_area">
                            <option value="0" selected>NA (Area Nasional)</option>
                            <?php if ($all_area->num_rows() > 0) {
                                foreach ($all_area->result() as $key) { ?>
                                    <option value="<?= $key->i_area; ?>"><?= $key->e_area; ?></option>
                            <?php }
                            } ?>
                        </select>
                    </div>
                    <div class="col-sm-1"></div>
                </div>   
                <div class="row mt-2">
                    <div class="col-sm-3 text-right">
                        <label class="mt-2">Kategori Customer</label>
                    </div>
                    <div class="col-sm-3">
                        <select class="form-control form-control-sm select2" id="i_supplier_group">
                            <option value="" selected>Semua Kategori</option>
                            <?php foreach ($list_supplier_group->result() as $key) { ?>
                                <option value="<?= $key->i_supplier_group; ?>"><?= $key->e_supplier_group_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>   
                <div class="row mt-2 mb-4">
                    <div class="col-sm-3 text-right" style=" display: flex; justify-content: flex-end; align-items: end;">
                        <label class="mt-2">Status Dokumen</label>
                    </div>
                    <div class="col-sm-2 text-left">
                        <label class="mr-2" for="i_status">Final Approve</label>
                        <input type="radio" id="i_status" name="check" value="<?= encrypt_url('6');?>" class="mt-4" checked>
                    </div>
                    <div class="col-sm-1 text-left">
                        <label class="mr-2" for="i_status">Draft</label>
                        <input type="radio" id="i_status_draft" name="check" value="<?= encrypt_url('1');?>" class="mt-4">
                    </div>
                    <div class="col-sm-1 text-left">
                        <label class="mr-2" for="i_status_wait">Semua</label>
                        <input type="radio" id="i_status_wait" name="check" value="<?= encrypt_url('1,2,3,6');?>" class="mt-4">
                    </div>
                    <div class="col-sm-3"></div>
                </div>                
                <div class="form-group">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-xs color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th class="text-center" width="30%">Nama Module</th>
                                        <th class="text-center" colspan="4" width="50%">File Download</th>
                                        <th class="text-center" width="2%"><i class="fa fa-chevron-down" aria-hidden="true"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $data = [
                                        ['params' => 'penjualan', 'title' => 'Penjualan', 'color' => 'success'],
                                        ['params' => 'realisasi_pemenuhan', 'title' => 'Realisasi Pemenuhan', 'color' => 'success'],
                                        ['params' => 'spb_perarea', 'title' => 'SPB per Area', 'color' => 'success'],
                                        ['params' => 'spb_vs_sj', 'title' => 'SPB VS SJ', 'color' => 'success'],
                                        ['params' => 'price_list', 'title' => 'Price List', 'color' => 'success'],
                                        ['params' => 'service_level', 'title' => 'Service Level', 'color' => 'success'],
                                        ['params' => 'exp_faktur_penjualan', 'title' => 'Faktur Penjualan', 'color' => 'success'],
                                        ['params' => 'exp_faktur_penjualan_detail', 'title' => 'Faktur Penjualan Detail', 'color' => 'success'],
                                        ['params' => 'target_real_sales', 'title' => 'Target vs Realisasi Salesman', 'color' => 'success'],
                                        ['params' => 'sales_report_toko', 'title' => 'Sales Report Toko', 'color' => 'success'],
                                        ['params' => 'sales_report_distributor', 'title' => 'Sales Report Distributor', 'color' => 'success'],
                                        ['params' => 'customer_list', 'title' => 'Customer List', 'color' => 'success'],
                                        ['params' => 'spb_perbulan', 'title' => 'SPB Perbulan', 'color' => 'success'],
                                        ['params' => 'customer_card', 'title' => 'Customer Card (Rp ~ Qty)', 'color' => 'success'],
                                        ['params' => 'spb_persalesman', 'title' => 'SPB per Salesman', 'color' => 'success'],
                                        ['params' => 'retur_penjualan', 'title' => 'Retur Penjualan', 'color' => 'success'],
                                    ]; ?>
                                    <tr class="table-active">   
                                        <td colspan="2" class="text-center"><strong> L A P O R A N</strong></td>
                                        <td width="25%" colspan="2" class="text-center text-info"><strong> V I E W</strong></td>
                                        <td width="25%" colspan="2" class="text-center text-success"><strong> E X P O R T</strong></td>
                                        <td class="text-center"><span class="badge label-primary"><?= count($data); ?></span><!-- <span class="badge badge-pill">9</span> -->
                                        </td>
                                    </tr>
                                    <?php
                                    $no = 0;
                                    foreach ($data as $key) {
                                        $no++; ?>
                                        <?php foreach ($all_role->result() as $role) { ?>

                                            <?php if ($role->e_folder == $key['params']) { ?> 
                                                <tr class="<?= $key['params']; ?>">
                                                    <td class="text-center">
                                                        <label class="mt-2"><?= $no; ?></label>
                                                    </td>
                                                    <td>
                                                        <label class="mt-2"><?= $key['title']; ?></label>
                                                    </td>
                                                    <?php 
                                                            $role_string = strtolower($role->e_name);
                                                            $role_string = str_replace(" ", "", $role_string);
                                                            $actions = explode(",", $role_string); 
                                                            rsort($actions); foreach ($actions as $action) { ?>

                                                            <?php if (strtolower(trim($action)) == 'read') { ?>
                                                                        <td class="text-center"><i class="fa fa-file-text-o fa-2x text-info" aria-hidden="true"></i></td>
                                                                        <td>
                                                                            <button type="button" onclick="view_laporan('<?= $key['params']; ?>','<?= $key['title']; ?>');" class="btn btn-outline btn-sm btn-block btn-info">
                                                                                <strong><?= $key['title']; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                                            </button>
                                                                        </td>
                                                            <?php } ?>

                                                            <?php if (strtolower(trim($action)) == 'download') { ?>
                                                                        <td class="text-center"><i class="fa fa-file-excel-o fa-2x text-success" aria-hidden="true"></i></td>
                                                                        <td>
                                                                            <button type="button" onclick="export_laporan('<?= $key['params']; ?>','<?= $key['title']; ?>');" class="btn btn-outline btn-sm btn-block btn-success <?= $key['params']; ?>">
                                                                                <strong><?= $key['title']; ?><i class="fa fa-download fa-lg ml-2"></i></strong>
                                                                            </button>
                                                                        </td>
                                                            <?php } ?>

                                                        <?php } ?>
                                                    <td></td>
                                                </tr>
                                        <?php }
                                            } ?>
                                    <?php }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        Calendar('.date',null); 
    });

    function disableF5(e) {
        if ((e.which || e.keyCode) == 116) e.preventDefault();
    };

    $(document).on("keydown", disableF5);

    function export_laporan(id_laporan, title) {
        const selectorLoading = '#page-wrapper';
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
            data: {
                'date_from': $('#dfrom').val(),
                'date_to': $('#dto').val(),
                'i_area': $('#i_area').val(),
                'type': id_laporan,
                'title': title,
                'i_status': $('input[name="check"]:checked').val(),
                'i_supplier_group': $('#i_supplier_group').val()
            },
            beforeSend: function() {
                showLoadingScreen(selectorLoading);
            },
            success: function(result) {
                // console.log(data);
                if (result?.status === 'success') {
                    var $a = $("<a>");
                    $a.attr("href", result?.data.file);
                    $("body").append($a);
                    $a.attr("download", result?.data.nama_file);
                    $a[0].click();
                    $a.remove();
                    $(selectorLoading).unblock();
                } else {
                    new swal('Maaf :(', 'Data untuk periode / supplier yang dpilih tidak ada ^_^ ', 'error');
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
    }

    function showLoadingScreen(selector) {
        //include block.js for using this
        $(selector).block({            
            // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
            message: 'L o a d i n g',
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

    function view_laporan(id_laporan, title) {
        const i_status = $('input[name="check"]:checked').val();
        const src = '<?= base_url($folder . '/cform/view_laporan'); ?>/?date_from='+ $('#dfrom').val() + "&date_to=" + $('#dto').val() + "&i_area=" + $('#i_area').val() + "&type=" + id_laporan+ "&title=" + title + "&i_status=" + i_status + "&i_supplier_group=" + $('#i_supplier_group').val(); 
        window.open(src, "title", "width="+screen.availWidth+",height="+screen.availHeight)
    }
</script>