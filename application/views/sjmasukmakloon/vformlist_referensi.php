<style>
    .mw-8 {
        min-width: 8rem;
    }

    .mw-16 {
        min-width: 16rem;
    }

    .mw-24 {
        min-width: 24rem;
    }

    /** sembunyikan response json */
    #pesan {
        color: white !important;
    }

    .panel-info .text-info {
        display: none;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> [Transfer] <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>

            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/list_referensi'), 'id' => 'form-filter', 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/list_referensi'), 'id' => 'form-referensi', 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <th>Nomor OM</th>
                            <th>Nomor Referensi</th>
                            <th>Supplier</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row d-none">
                    <div class="col-sm-12 text-center">
                        <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date', null);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data_referensi/<?= $dfrom . '/' . $dto; ?>');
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

    $("#submit").click(function(event) {
        if ($("#form-referensi table input:checkbox:checked").length > 0) {
            let isValid = true;

            /** validasi id supplier harus sama */
            let listSupplier = new Set();

            $("#form-referensi table input:checkbox:checked").each(function() {
                const t = $(this);
                const idSupplier = t.closest('td').children().find('input[id*="id_supplier"]').val();
                listSupplier.add(idSupplier);
            })

            if (listSupplier.size > 1) {
                swal('Maaf :(', 'Supplier harus sama', 'warning');
                isValid = false;
            }
            return isValid;
        } else {
            swal('Maaf :(', 'Pilih data minimal satu!', 'error');
            return false;
        }
    });

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    function submitForm(index) {
        /** cari element checkbox hidden */
        const checkbox = $('#chk_' + index);
        if (checkbox && checkbox.length == 1) {
            checkbox.attr('checked', 'checked');
            if (checkbox.is(':checked')) {
                $('#submit').trigger('click');
                return false;
            }
            swal('Maaf', "Checkbox Error", "info");
        } else {
            swal('Maaf', "Terjadi kesalahan!", "info");
        }
        return false;
    }
</script>