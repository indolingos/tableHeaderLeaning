<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php /*
                <?php  if(check_role($this->i_menu1, 1)){ ?><a href="#" onclick="show('<?= $folder1; ?>/cform/tambah/<?=$dfrom;?>/<?=$dto;?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                    class="fa fa-plus"></i> &nbsp;<?= $title; ?> Makloon & Jahit</a>
                <?php } ?>
                */ ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label>
                        <label class="col-md-3">Date To</label>
                        <label class="col-md-3">Search Product</label>
                        <label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm" type="text" name="search" id="search" value="<?= $search; ?>" placeholder="Hangtag">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Dokumen</th>
                            <th>Pengirim</th>
                            <th>Nomor Referensi</th>
                            <th>Keterangan</th>
                            <th>Status Dokumen</th>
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

<script>
    $(document).ready(function() {
        /*Tidak boleh lebih dari hari ini, dan maksimal mundur 1830 hari (5 tahun) dari hari ini*/
        showCalendar2('.date', 1830, 999);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $search; ?>');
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