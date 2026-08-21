<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i></i> <?= $title_list; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/index2/<?= $dfrom ?>/<?= $dto ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?>
                    </a>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/overbudget/<?= $dfrom ?>/<?= $dto ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?> Over Budget
                    </a>
                    <?php if (check_role($this->i_menu, 1)) { ?>
                        <a href="#" onclick="show('<?= $folder; ?>/cform/daftarfcoptransfer/<?= $dfrom . "/" . $dto . "/f"; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;FC OP Transfer</a>
                    <?php } ?>
                    <?php if (check_role($this->i_menu, 1)) { ?>
                        <a href="#" onclick="show('<?= $folder; ?>/cform/daftarfcoptransferperwarna/<?= $dfrom . "/" . $dto . "/t"; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;FC OP Transfer Per Warna</a>
                    <?php } ?>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-4">Date From</label>
                        <label class="col-md-4">Date To</label>
                        <label class="col-md-4"></label>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-4">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button" onclick="view();" class="btn btn-success btn-sm"> <i class="fa fa-download"></i>&nbsp;&nbsp;Export</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>Bagian Pembuat</th>
                            <th>Distributor</th>
                            <th>Periode</th>
                            <th>Overbudget<br />(OB)</th>
                            <th>Kategori<br />Forecast<br />(OB)</th>
                            <th>Total</th>
                            <th>Tanggal Input</th>
                            <th>Tanggal Update</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTarikSJ" tabindex="-1" aria-labelledby="modalTarikSJLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="formTarikSJ">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTarikSJLabel">Download <?= $this->global['title']; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalTarikSJBody">
                    <!-- Konten akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Download</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        showCalendar2('.date', null);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');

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



        $('#formTarikSJ').on('submit', function(e) {
            e.preventDefault();

            const dfrom = $('#dfrom').val();
            const dto = $('#dto').val();

            if (!dfrom || !dto) {
                alert('Periode Harus Dipilih!');
                return;
            }

            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_fc'); ?>',
                data: {
                    dfrom: dfrom,
                    dto: dto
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
                        new swal('Maaf :(', 'Data untuk fc yang dpilih tidak ada ^_^ ', 'error');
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
        });
    });

    function getTemplateInputPeriodeYM() {
        return `<div class="row mb-4">
                <div class="col-sm-12 text-left">
                    <label class="mt-2">Pilih Periode</label>
                </div>

                <div class="col-md-12">
                    <div id="periode_range" class="input-daterange input-group">

                        <input 
                            class="form-control form-control-sm input-sm date" 
                            type="text" 
                            name="dfrom" 
                            id="dfrom"
                            value="<?= date('01-m-Y') ?>" 
                            autocomplete="off"
                            readonly
                        >

                        <span class="input-group-text ml-1 mr-1 mt-1">s/d</span>

                        <input 
                            class="form-control form-control-sm input-sm date" 
                            type="text" 
                            name="dto" 
                            id="dto"
                            value="<?= date('d-m-Y') ?>" 
                            autocomplete="off"
                            readonly
                        >

                    </div>
                </div>
            </div>`;
    }

    function view() {
        const content = getTemplateInputPeriodeYM();
        $('#modalTarikSJBody').html(content);

        /* $('#periode, .periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "yyyy-mm",
            todayBtn: "linked",
            startView: "months", // Start the view from the years
            minViewMode: "months",
        }); */

        $('#periode_range').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            inputs: $('#periode_range input')
        });

        $('#modalTarikSJ').modal('show');
    }
</script>