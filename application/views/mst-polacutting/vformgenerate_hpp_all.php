<link href="<?= base_url(); ?>assets/plugins/bower_components/switchery/dist/switchery.min.css" rel="stylesheet" />
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="ti-reload"></i> &nbsp; Generate HPP All
                <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="progress mb-2" style="height: 20px;">
                    <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                        <span id="progress-bar-text" style="font-size: 12px">0%</span>
                    </div>
                </div>
                <div id="pesan"></div>
            </div>
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        const idProcess = '<?= @$id_process ?? "" ?>';
        const totalRow = '<?= @$total_row ?? 'Error' ?>';
        let isFinished = false;

        function updatePesan(msg = '') {
            const spinner = `<i class="fa fa-spin fa-refresh mr-2"></i>`;
            const html = `<div>${msg} ${totalRow} items ${spinner}</div>`;
            $('#pesan').empty().append(html);
        }

        function finalizeProcess(statusMsg) {
            if (isFinished) return; // Exit if already handled
            isFinished = true;

            updatePesan(statusMsg);
            setTimeout(() => {
                show('<?= $folder; ?>/cform/', '#main');
            }, 2000);
        }

        function updateProgressBar(current) {
            // Calculate percentage
            let percentage = 0;
            if (totalRow > 0) {
                percentage = Math.round((current / totalRow) * 100);
            }

            // Cap at 100%
            if (percentage > 100) percentage = 100;

            // Update the UI
            $('#progress-bar')
                .css('width', percentage + '%')
                .attr('aria-valuenow', percentage);

            $('#progress-bar-text')
                .text(percentage + '%');
        }

        updatePesan('Initializing...');

        // generate hpp all
        function ajaxProcess() {
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/generate_hpp_all'); ?>',
                data: {
                    process: 1,
                    id_process: idProcess
                },
                success: function(response) {
                    console.log(response);
                    if (response.status == true && response?.data?.status == 'done') {
                        finalizeProcess('Done!');
                    }
                },
                error: function(err) {
                    isFinished = true; // Stop monitoring on error
                    new swal('Gagal :(', 'Gagal Generate HPP ', 'error');
                }
            });
        }
        // ajaxProcess();

        // ajax monitoring
        function ajaxMonitoring() {
            if (isFinished) return;

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/generate_hpp_all'); ?>',
                data: {
                    monitoring: 1,
                    id_process: idProcess
                },
                success: function(response) {
                    if (response.status == true && response?.data?.status == 'done') {
                        finalizeProcess('Done!');
                        return;
                    }

                    const countRow = response?.data?.current_row ?? 0;
                    updatePesan(`Processing... ${countRow} of `);
                    updateProgressBar(countRow);


                    if (!isFinished) {
                        setTimeout(ajaxMonitoring, 2000);
                    }
                },
                error: function(err) {
                    if (!isFinished) setTimeout(ajaxMonitoring, 5000);
                },
            });
        }

        updatePesan('Processing...');
        ajaxMonitoring();
        ajaxProcess();

    })
</script>