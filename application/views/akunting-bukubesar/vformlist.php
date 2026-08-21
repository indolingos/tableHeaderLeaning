<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list fa-lg mr-2"></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;
                        <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-2">
                </div>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-2">Date From</label>
                        <label class="col-md-2">Date To</label>
                        <label class="col-md-4">CoA</label>
                        <label class="col-md-4"></label>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom"
                                value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto"
                                value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <select name="i_coa" id="i_coa" class="form-control select2">
                                <?php if ($coa) {
                                    foreach ($coa as $row): ?>
                                        <option value="<?= $row->id; ?>" <?php if ($i_coa == $row->id) { ?> selected <?php } ?>><?= "[" . $row->i_coa . "] - " . $row->e_coa_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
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
                <div class="col-md-2">
                </div>
                </form>
                <div class="table-responsive">
                    <h1 class="text-center font-weight-semibold text-muted"><?= ($i_coa != 0) ? $e_coa : ''; ?></h1>
                    <table id="tabledata" class="display nowrap table-info" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th class="text-center">Jenis Dokumen</th>
                                <th class="text-center">No Dokumen</th>
                                <th class="text-center">Tgl Dokumen</th>
                                <th>Ket Dokumen</th>
                                <th class="text-center">CoA Lawan</th>
                                <th>Keterangan CoA Lawan</th>
                                <th class="text-right">Nilai Transaksi</th>
                                <th class="text-right">Debet</th>
                                <th class="text-right">Kredit</th>
                                <th class="text-right">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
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
        datatablenoorderable('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $i_coa; ?>', [7, 8, 9, 10]);

        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();

        $(`#download`).on('click', function() {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export'); ?>',
                data: {
                    dfrom: $(`#dfrom`).val(),
                    dto: $(`#dto`).val(),
                    i_coa: $(`#i_coa`).val(),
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