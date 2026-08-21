<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php /* if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah_barcode/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?> [Barcode]</a>
                <?php } */ ?>

                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>

                <a href="#" onclick="show('<?= $folder; ?>/cform/list_referensi/<?= $dfrom . "/" . $dto . "/" ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                    <i class="fa fa-plus"></i> &nbsp;<?= "Transfer"; ?>
                </a>&nbsp;

                <!-- <?php if (check_role($this->i_menu1, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambahmanual/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                class="fa fa-plus"></i> &nbsp;<?= $title; ?> Manual</a>
            <?php } ?> -->
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>Date From</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <label>Date To</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-6">
                            <label>&nbsp;</label><br>
                            <button type="submit" id="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button"
                                onclick="view();"
                                class="btn btn-outline btn-sm btn-success">
                                <strong>Tarik Ulang dari Unity<i class="fa fa-refresh fa-lg ml-2"></i></strong>
                            </button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%">No</th>
                            <th>No. Dokumen</th>
                            <th>Tanggal</th>
                            <th>Bagian Pengirim</th>
                            <th>No. Referensi</th>
                            <th>Keterangan</th>
                            <th>Status Dokumen</th>
                            <th width="5%">Action</th>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formTarikSJ">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTarikSJLabel">Tarik Ulang SJ</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalTarikSJBody">
                    <!-- Konten akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Transfer Ulang</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        /*Tidak boleh lebih dari hari ini*/
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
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

    function cekcari() {
        if ($('#dfrom').val() != '' && $('#dto').val() == '') {
            swal('Tanggal Sampai Harus Dipilih!!! ');
            return false;
        } else if ($('#dfrom').val() == '' && $('#dto').val() != '') {
            swal('Tanggal Mulai Harus Dipilih!!! ');
            return false;
        } else {
            return true;
        }
    }

    function getTemplateInputSJ() {
        return `<div class="row mb-4">
                <div class="col-sm-12 text-left">
                    <label class="mt-2 text-danger">Contoh Pengisian: 'SJ-2025-0000001','SJ-2025-0000002'</label>
                </div>
                <div class="col-md-12"> 
                    <input class="form-control form-control-sm" required type="text" name="i_sj" id="i_sj" placeholder="'SJ-2025-0000001','SJ-2025-0000002'" autocomplete="off">                        
                </div>
            </div>`;
    }

    function getTemplateInputBagian() {
        return `<div class="row mb-4">
                <div class="col-sm-12">
                    <label>Unit</label>
                    <select class="form-control" id="i_bagian" name="i_bagian">
                        <option value="">PILIH UNIT</option>
                    </select>                
                </div>
            </div>`;
    }

    function view() {
        const content = getTemplateInputBagian() + getTemplateInputSJ();
        $('#modalTarikSJBody').html(content);

        // Inisialisasi Select2
        $('#i_bagian').select2({
            placeholder: 'PILIH UNIT',
            dropdownParent: $('#modalTarikSJ'),
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#modalTarikSJ').modal('show');
    }

    $('#formTarikSJ').on('submit', function(e) {
        e.preventDefault();

        const i_bagian = $('#i_bagian').val();
        const i_sj = $('#i_sj').val();

        if (!i_sj) {
            alert('No. SJ harus diisi');
            return;
        }

        const selectorLoading = '#page-wrapper';

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/get_surat_jalan'); ?>',
            data: {
                i_bagian,
                i_sj,
            },
            beforeSend: function() {
                showLoadingScreen(selectorLoading);
            },
            success: function(data) {
                $('#modalTarikSJ').modal('hide');
                if (data.data === true) {
                    alert('Data sudah ditransfer :)');
                } else {
                    alert('Data gagal ditransfer :(');
                }
            },
            error: function() {
                alert('Gagal Tarik Data dari Unity');
            },
            complete: function() {
                $(selectorLoading).unblock();
            }
        });
    });
</script>