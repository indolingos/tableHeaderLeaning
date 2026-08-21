<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/awal/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= $title; ?>
                    </a>
                <?php } ?>
                <?php if (check_role($this->i_menu, 9)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/import/','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-upload"></i> &nbsp;Import <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label>
                        <label class="col-md-3">Date To</label>
                        <label class="col-md-3">Kategori Customer</label>
                        <label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_supplier_group" id="i_supplier_group" class="form-control select2" data-placeholder="Semua Customer">
                                <option value=""></option>
                                <?php foreach (@$list_supplier_group->result() as $row) { ?>
                                    <?php $is_selected = ($row->i_supplier_group == $i_supplier_group) ? 'selected' : ''; ?>
                                    <option value="<?= $row->i_supplier_group; ?>" <?= $is_selected ?>><?= $row->e_supplier_group_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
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
                            <th>Customer</th>
                            <th>Jenis Transasksi</th>
                            <th>No. SJ</th>
                            <th>No. OP/OM</th>
                            <th>No. Kontrabon</th>
                            <th>Nilai</th>
                            <th>Sisa</th>
                            <th>Meterai</th>
                            <th>Meterai Sisa</th>
                            <th>Status Dokumen</th>
                            <th>Status Print</th>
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
        showCalendar2('.date', null, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $i_supplier_group; ?>');

        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();

        $('#tabledata').on('click', '.btn-toggle', function() {
            var parent = $(this).closest('td');

            parent.find('.text-short').toggleClass('d-none');
            parent.find('.text-full').toggleClass('d-none');

            var icon = $(this).find('i');

            if (icon.hasClass('fa-eye')) {
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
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

        $('.select2').select2({
            placeholder: "Semua Kategori Customer",
            allowClear: true,
            minimumResultsForSearch: 10
        });
    });


    function refreshview() {
        show('<?= $folder; ?>/cform', '#main');
    }

    function refreshDataTable() {
        $('#tabledata').DataTable().destroy();
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $i_supplier_group; ?>');
    }

    function cetak(id, typeharga, id_customer, d_document) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+typeharga+"/"+id_customer+"/"+d_document,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }
</script>