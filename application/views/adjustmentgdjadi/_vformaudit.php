<!DOCTYPE html>
<html>
<head>
    <script src="<?= base_url(); ?>assets/bootstrap/dist/js/tether.min.js?version=<?= v_js(); ?>"></script>
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <title>DB Function Usage</title>
</head>
<body class="container-fluid">
    <h3 class="text-center mb-4">Audit DB Functions</h3>
    <div class="col-12">
        <div class="table-responsive">
            <table id="dataTable" class="table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Function</th>
                        <th>Used in App</th>
                        <th>Used in DB</th>
                        <th>Called By</th>
                        <th>Used in Trigger</th>
                        <th>Triggers</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $i => $r): ?>
                    <tr>
                        <?php $badge_color = 'badge-danger'; ?>
                        <?php if ($r['final_status'] === 'UNUSED') {
                            $badge_color = 'badge-success';
                        } ?>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($r['function']) ?></td>
                        <td><?= $r['used_app'] ?></td>
                        <td><?= $r['used_db'] ?></td>
                        <td><?= implode(', ', $r['called_by']) ?></td>
                        <td><?= $r['used_trigger'] ?></td>
                        <td><?= implode('<br>', $r['trigger_info']) ?></td>
                        <td>
                            <span class="badge <?= $badge_color ?>">
                                <?= $r['final_status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
<script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
<!-- Bootstrap Core JavaScript -->
<script src="<?= base_url(); ?>assets/bootstrap/dist/js/bootstrap.min.js?version=<?= v_js(); ?>"></script>

<script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.js?version=<?= v_js(); ?>"></script>
<!-- start - This is for export functionality only -->
<script type="text/javascript">
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });  
    
    console.log($('#dataTable thead th').length);

</script>
</html>
