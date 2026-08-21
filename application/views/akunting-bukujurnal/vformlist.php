<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list fa-lg mr-2"></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;"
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
                        <label class="col-md-4">Date From</label>
                        <label class="col-md-4">Date To</label>
                        <label class="col-md-4"></label>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom"
                                value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto"
                                value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-sm btn-block btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                        <div class="col-sm-2">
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
                                <th class="text-center">TANGGAL</th>
                                <th class="text-center">NO DOK</th>
                                <th class="text-center">NO. PERK</th>
                                <th>K E T E R A N G A N</th>
                                <th>R E M A R K</th>
                                <th>U R A I A N</th>
                                <th class="text-right">DEBET</th>
                                <th class="text-right">KREDIT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($data->num_rows() > 0) {
                                $i = 1;
                                foreach ($data->result() as $row) {
                            ?>
                                    <tr>
                                        <td class="text-center"><?= $row->d_transaction; ?></td>
                                        <td class="text-center"><?= $row->i_transaction_id; ?></td>
                                        <td class="text-center"><?= $row->i_coa; ?></td>
                                        <td><?= $row->e_coa_name; ?></td>
                                        <td><?= $row->remark; ?></td>
                                        <td><?= $row->e_remark_detail; ?></td>
                                        <?php /*<td class="text-right"><?= "Rp." . number_format($row->v_debet, 2); ?></td>
                                        <td class="text-right"><?= "Rp." . number_format($row->v_credit, 2); ?></td>*/ ?>
                                        <td class="text-right"><?= "Rp." . number_format($row->v_debet, 2); ?></td>
                                        <td class="text-right"><?= "Rp." . number_format($row->v_credit, 2); ?></td>
                                    </tr>
                            <?php
                                    $i++;
                                }
                            }
                            ?>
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
        // datatablenoorderable('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', [6,5]);

        // var table = $('#tabledata').DataTable();
        // table.buttons('.dt-buttons').remove();

        /* fixedtable($('#tabledatay')); */
        var $table = $('#tabledata');

        /* function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 400,
                // columns          : columns,
                // data             : data,
                search: true,
                showColumns: true,
                // showToggle       : true,
                // clickToSelect    : true,
                fixedColumns: false,
                // fixedNumber: 4,
                // fixedRightNumber: 1
            })
        } */

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 600,
                search: true,
                showColumns: true,
                showFooter: true,
                fixedColumns: false,
                sortable: true,
                // stickyHeader: true,          // ✅ freeze header
                // stickyHeaderOffsetY: 60,
                columns: columns
            })
        }


        $(function() {
            buildTable($table)
        });

        var columns = [{
                field: 'tanggal',
                title: 'TANGGAL',
                sortable: true
            },
            {
                field: 'nodok',
                title: 'NO DOK',
                sortable: true
            },
            {
                field: 'perk',
                title: 'NO. PERK',
                sortable: true,
                footerFormatter: function() {
                    return '<b>TOTAL</b>';
                }
            },
            {
                field: 'keterangan',
                title: 'KETERANGAN',
                sortable: true
            },
            {
                field: 'remark',
                title: 'REMARK',
                sortable: true
            },
            {
                field: 'uraian',
                title: 'URAIAN',
                sortable: true
            },
            {
                field: 'debet',
                title: 'DEBET',
                align: 'right',
                sortable: true,
                footerFormatter: function(data) {
                    let total = 0;
                    data.forEach(row => {
                        total += parseFloat(cleanNumber(row.debet) || 0);
                    });
                    return '<b>' + formatRupiah(total) + '</b>';
                }
            },
            {
                field: 'kredit',
                title: 'KREDIT',
                align: 'right',
                sortable: true,
                footerFormatter: function(data) {
                    let total = 0;
                    data.forEach(row => {
                        total += parseFloat(cleanNumber(row.kredit || 0));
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
                    dfrom: $(`#dfrom`).val(),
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
</script>
