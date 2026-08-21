<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto . "/" . encrypt_url($istatus); ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?>
                    </a>&nbsp;
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label><label class="col-md-3">Date To</label><label class="col-md-4">Status Dokumen</label>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <select name="istatus" id="istatus" class="form-control select2" data-placeholder="Pilih Status Dokumen">
                                <option value=""></option>
                                <?php if ($status) {
                                    foreach ($status as $row) : ?>
                                        <option value="<?= $row->e_status_name; ?>" <?= ($row->e_status_name == $istatus) ? 'selected' : '' ?>>
                                            <?= $row->e_status_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <th>Area</th>
                            <th>Jenis</th>
                            <th>COA</th>
                            <th>Pembuat</th>
                            <th>Keterangan</th>
                            <th>Status Dokumen</th>
                            <!-- <th>Print</th> -->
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
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        $('.select2').select2();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus); ?>', '1');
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

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus); ?>', '#main');
    }

    function cetak(id, ddocument, estatus) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+ddocument+"/"+estatus,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }
</script>