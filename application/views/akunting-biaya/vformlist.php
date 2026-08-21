<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list fa-lg mr-2"></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;
                        <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-3">
                </div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-12 text-center">Filter Periode</label>
                        <div class="col-sm-1">
                            <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $prev ?>','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-left mr-2"></i>Prev</a>
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-1">
                            <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $next ?>','#main'); return false;" class="btn btn-sm pull-right"><i class="fa fa-arrow-right mr-2"></i>Next</a>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-sm btn-block btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                        <div class="col-sm-3">
                            <?php if (check_role($this->i_menu, 6)) { ?>
                                <button type="button" id="download" class="btn btn-sm btn-block btn-success"> <i class="fa fa-download"></i>&nbsp;&nbsp;Download</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                </div>
                </form>
                <div class="table-responsive">
                    <?php /*<h1 class="text-center font-weight-semibold text-muted"><?= $this->global['title']; ?></h1> */ ?>
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead class="table-info">
                            <tr>
                                <th class="text-center">NO. PERK</th>
                                <th>NAMA. PERK</th>
                                <th class="text-right">JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($data->num_rows() > 0) {
                                $i = 1;
                                $current_group = '';
                                $group_total = 0;
                                foreach ($data->result() as $row) {

                                    // === NEW GROUP HEADER ===
                                    if ($current_group != $row->e_group_name) {

                                        // print subtotal before changing group
                                        if ($current_group != '') {
                            ?>
                                            <tr class="group-total table-info">
                                                <td colspan="2" class="text-right"><b>TOTAL <?= strtoupper($current_group); ?></b></td>
                                                <td class="text-right"><b><?= "Rp." . number_format($group_total, 2); ?></b></td>
                                            </tr>
                                        <?php
                                            $group_total = 0;
                                        }

                                        // print group title
                                        ?>
                                        <tr class="group-header table-active">
                                            <td colspan="3"><b><?= strtoupper($row->e_group_name); ?></b></td>
                                        </tr>
                                    <?php

                                        $current_group = $row->e_group_name;
                                    }

                                    // === DETAIL ROW ===
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= $row->i_coa; ?></td>
                                        <td><?= $row->e_coa_name; ?></td>
                                        <td class="text-right"><?= "Rp." . number_format($row->v_jumlah, 2); ?></td>
                                    </tr>
                            <?php

                                    $group_total += $row->v_jumlah;
                                }
                            }
                            // print last group subtotal
                            ?>
                            <tr class="group-total table-info">
                                <td colspan="2" class="text-right"><b>TOTAL <?= strtoupper($current_group); ?></b></td>
                                <td class="text-right"><b><?= "Rp." . number_format($group_total, 2); ?></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        // showCalendar2('.date', null, 0);
        Calendar('.date', null, 0);
        // datatablenoorderable('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dto; ?>', [6,5]);

        // var table = $('#tabledata').DataTable();
        // table.buttons('.dt-buttons').remove();

        /* fixedtable($('#tabledatay')); */
        var $table = $('#tabledata');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 600,
                search: true,
                showColumns: true,
                showFooter: true,
                fixedColumns: false,
                // sortable: true,
                // stickyHeader: true,          // ✅ freeze header
                // stickyHeaderOffsetY: 60,
                columns: columns
            })
        }


        $(function() {
            buildTable($table)
        });

        var columns = [

            {
                field: 'perk',
                title: 'NO. PERK',
            },
            {
                field: 'nama',
                title: 'NAMA. PERK',
                footerFormatter: function() {
                    return '<b>JUMLAH BIAYA LAIN-LAIN</b>';
                }
            },
            {
                field: 'jumlah',
                title: 'JUMLAH',
                align: 'right',
                footerFormatter: function(data) {
                    let total = 0;
                    data.forEach(row => {
                        total += parseFloat(cleanNumber(row.jumlah) || 0);
                    });
                    return '<b>' + formatRupiah(total) + '</b>';
                }
            }
        ];

        function formatRupiah(angka) {
            return 'Rp.' + angka.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function cleanNumber(str) {
            if (!str) return 0;
            return parseFloat(
                str.replace(/Rp\.?/g, '') // remove Rp or Rp.
                .replace(/,/g, '') // remove thousand separator
                .replace(/\s/g, '') // remove spaces
            ) || 0;
        }

        $(`#download`).on('click', function() {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export'); ?>',
                data: {
                    dto: $(`#dto`).val(),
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
                        new swal('Maaf :(', 'Data yang dpilih tidak ada ^_^ ', 'error');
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
</script>