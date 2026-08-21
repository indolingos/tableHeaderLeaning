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
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <!-- <h2 class="text-center text-uppercase text-muted"><strong>Laporan Pembelian</strong></h2> -->
                        <table id="tabledatax" class="table color-table inverse-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%;" class="text-center">No</th>
                                    <th width="55%">Nama Menu</th>
                                    <th width="20%" class="text-center">View</th>
                                    <th width="20%" class="text-center">Export</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0;
                                if (get_all_role_laporan($this->i_menu)->num_rows() > 0) { ?>
                                    <?php foreach (get_all_role_laporan($this->i_menu)->result() as $key) {
                                        $action = $key->e_name;
                                        ++$i; ?>
                                        <tr>
                                            <td class="text-center"><label class="mt-2"><?= $i; ?></label></td>
                                            <td><label class="mt-2"><?= $key->e_menu; ?></label></td>
                                            <td>
                                                <?php if (strpos($action, "Read") !== false) { ?>
                                                    <button type="button" onclick="loadFilter('<?= $key->e_folder; ?>', '<?= $key->e_menu; ?>' , '<?= $key->e_filter_type; ?>', 'view');" class="btn btn-outline btn-sm btn-block btn-info">
                                                        <strong><i class="fa fa-file-text-o fa-2x text-info mr-2" aria-hidden="true"></i><?= $key->e_menu; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                    </button>
                                                <?php } else { ?>
                                                    <strong>Tidak memiliki akses lihat</strong>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if (strpos($action, "Download") !== false) { ?>
                                                    <button type="button" onclick="loadFilter('<?= $key->e_folder; ?>', '<?= $key->e_menu; ?>' , '<?= $key->e_filter_type; ?>', 'download');" class="btn btn-outline btn-sm btn-block btn-success">
                                                        <strong><i class="fa fa-file-excel-o fa-2x text-success mr-2" aria-hidden="true"></i></i><?= $key->e_menu; ?><i class="fa fa-download fa-lg ml-2"></i></strong>
                                                    </button>
                                                <?php } else { ?>
                                                    <strong>Tidak memiliki akses unduh</strong>
                                                <?php } ?>
                                            </td>
                                            <?php /*
                                            $role_string = strtolower($key->e_name);
                                            $role_string = str_replace(" ", "", $role_string);
                                            $actions = explode(",", $role_string);
                                            rsort($actions);
                                            foreach ($actions as $action) { ?>
                                                <?php if (strtolower(trim($action)) == 'read') { ?>
                                                    <td>
                                                        <button type="button" onclick="view_pembelian('<?= $key->e_folder; ?>','<?= $key->e_menu; ?>');" class="btn btn-outline btn-sm btn-block btn-info">
                                                            <strong><i class="fa fa-file-text-o fa-2x text-info mr-2" aria-hidden="true"></i><?= $key->e_menu; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                        </button>
                                                    </td>
                                                <?php } ?>
                                                <?php if (strtolower(trim($action)) == 'download') { ?>
                                                    <td>
                                                        <button type="button" onclick="view_pembelian('<?= $key->e_folder; ?>','<?= $key->e_menu; ?>');" class="btn btn-outline btn-sm btn-block btn-info">
                                                            <strong><i class="fa fa-file-excel-o fa-2x text-success mr-2" aria-hidden="true"></i></i><?= $key->e_menu; ?><i class="fa fa-eye fa-lg ml-2"></i></strong>
                                                        </button>
                                                    </td>
                                                <?php } ?>
                                            <?php } */ ?>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            minimumResultsForSearch: 15
        });
        Calendar('.date');

        var $table = $('#tabledatax');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 500,
                // columns          : columns,
                // data             : data,
                search: true,
                showColumns: true,
                sortable: true,
                // showToggle       : true,
                // clickToSelect    : true,
                /* fixedColumns: true,
                fixedNumber: 2, */
                // fixedRightNumber: 1
            })
        }

        $(function() {
            buildTable($table)
        });
    });

    function disableF5(e) {
        if ((e.which || e.keyCode) == 116) e.preventDefault();
    };

    $(document).on("keydown", disableF5);
</script>