<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <?php /* <a href="#" onclick="show('<?= $folder; ?>/cform/daftarstbkeluar/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;<?= $list_title; ?></a> */ ?>
                    <a href="javascript:void(0);" onclick="show('<?= htmlspecialchars($folder . '/cform/daftarstbkeluar/' . $dfrom . '/' . $dto . '/' . $id_bagian, ENT_QUOTES, 'UTF-8'); ?>', '#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;<?= $list_title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label>
                        <label class="col-md-3">Date To</label>
                        <label class="col-md-4">Gudang Pembuat</label>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <select id="id_bagian" name="id_bagian" class="form-control select2">
                                <option value="all" <?= ($id_bagian == 'all') ? 'selected' : ''; ?>>SEMUA GUDANG</option>
                                <?php if ($bagian) {
                                    foreach ($bagian as $key) { ?>
                                        <option value="<?= $key->id; ?>" <?= ($id_bagian == $key->id) ? 'selected' : ''; ?>><?= $key->e_bagian_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <div class="table-responsive">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th width="2%;">No</th>
                                <th>No. Dok</th>
                                <th>Tgl Dok</th>
                                <th>Gudang Pembuat</th>
                                <th>Gudang Pengirim</th>
                                <th>No. Referensi STB</th>
                                <th>Tgl Referensi STB</th>
                                <th>No. OM</th>
                                <th>Tgl OM</th>
                                <th>No. Referensi SJ</th>
                                <th>Pelanggan</th>
                                <th>Keterangan</th>
                                <th>Status Dok</th>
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
</div>

<script>
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        $('.select2').select2();
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $id_bagian; ?>');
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

    function printnonharga(b) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetaknonharga/"+b,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function printstb(b) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetak_stb/"+b,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }
</script>