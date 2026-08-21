<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-spin fa-refresh mr-2"></i>Refresh</a>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus mr-2"></i> <?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-2">Date From</label>
                        <label class="col-md-2">Date To</label>
                        <label class="col-md-2">Marketplace</label>
                        <label class="col-md-2">Customer SPS</label>
                        <label class="col-md-2"></label>
                        <label class="col-md-2"></label>

                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <select class="form-control" name="id_marketplace" id="id_marketplace" required>
                                <option value="<?= $id_marketplace ?>" selected><?= $e_marketplace_name; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <select class="form-control inpus-sm" name="filter_sps" id="filter_sps">
                                <option value="0" <?= $filter_sps == '0' ? 'selected' : '' ?>>Semua</option>
                                <option value="1" <?= $filter_sps == '1' ? 'selected' : '' ?>>SPS</option>
                                <option value="2" <?= $filter_sps == '2' ? 'selected' : '' ?>>Non SPS</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                        <div class="col-sm-2 text-right">
                            <button type="button" id="exportData" class="btn btn-success btn-sm"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Data</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th width="8%">Customer SPS</th>
                            <th width="10%">Nama Customer SPS</th>
                            <th width="14%">Marketplace</th>
                            <th width="23%">Nama Etalase</th>
                            <th width="6%">Total<br>Produk</th>
                            <th width="6%">Total<br>Sudah HET</th>
                            <th width="6%">Total<br>Belum HET</th>
                            <th width="10%">Perubahan<br>Terakhir</th>
                            <th width="7%">Status</th>
                            <th width="7%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $id_marketplace . '/' . $filter_sps; ?>');

        $("#filter_sps").select2();
        $("#id_marketplace").select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_marketplace_index/'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            }
        });

        $('#exportData').on('click', function(e) {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export'); ?>',
                data: {
                    'dfrom': $('#dfrom').val(),
                    'dto': $('#dto').val(),
                    'id_marketplace': $('#id_marketplace').val(),
                    'filter_sps': $('#filter_sps').val()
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
                        new swal('Maaf :(', 'Data untuk periode yang dpilih tidak ada ^_^ ', 'error');
                    }
                },
                error: function(response) {
                    new swal('Gagal :(', 'Gagal Download Data ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        });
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
</script>