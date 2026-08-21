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

    .loader {
        border: 4px solid #f3f3f3;
        /* Light grey */
        /* border-top: 4px solid #3498db; Blue */
        border-top: 4px solid #AB8CE4;
        /* Blue */
        border-radius: 50%;
        width: 28px;
        height: 28px;
        animation: spin 2s linear infinite;
        display: none;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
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
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info shadow">
            <div class="panel-heading">
                <i class="fa fa-download mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
            </div>
            <div class="panel-body justify-content-center">
                <div class="form-group">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatax" class="table color-table inverse-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th width="2%;" class="text-center">No</th>
                                        <th width="58%">Modul</th>
                                        <th width="40%" class="text-center">Action</th>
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
                                                        <button type="button" onclick="loadFilter('<?= $key->i_menu; ?>','<?= $key->e_folder; ?>', '<?= $key->e_menu; ?>' , '<?= $key->e_filter_type; ?>');" class="btn btn-outline btn-sm btn-block btn-primary">
                                                            <strong><i class="fa fa-file-text-o fa-2x text-primary mr-2" aria-hidden="true"></i><?= $key->e_menu; ?><i class="fa fa-upload fa-lg ml-2"></i></strong>
                                                        </button>
                                                    <?php } else { ?>
                                                        <strong>Tidak memiliki akses</strong>
                                                    <?php } ?>
                                                </td>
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