<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/awal/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/awaltransfer/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp; Faktur Supplier Transfer</a>
                <?php } ?>
                <?php  /* Dev menu, upload nota pembelian & generate BTB OP PP */
                if (check_role($this->i_menu, 9)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/import/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-upload"></i> &nbsp; Import</a>
                <?php } ?>
            </div>
            <div class="panel-body">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label><label class="col-md-3">Date To</label><label class="col-md-3" for="search_product">Material Code</label><label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <input class="form-control date input-sm" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control date input-sm" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm" type="text" name="search_product" id="search_product" value="<?= @$search_product ?>" autocomplete="off">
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
                                <!-- <th>No. Dokumen</th> -->
                                <th>Tgl. Faktur</th>
                                <th>No. Faktur</th>
                                <th>Tgl. Terima Faktur</th>
                                <th>Supplier</th>
                                <th>SJ Supplier</th>
                                <th>No. Pajak</th>
                                <th>Nilai Total Faktur</th>
                                <th>Keterangan</th>
                                <th>Status Dokumen</th>
                                <th>Status Bayar</th>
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
        showCalendar2('.date', 1830, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $search_product ?>');
    });

    $(document).ready(function() {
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
        show('<?= $folder; ?>/cform', '#main');
    }
</script>