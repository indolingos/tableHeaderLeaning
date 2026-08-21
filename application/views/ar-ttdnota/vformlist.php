<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $id_area . "/" . $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;
                        <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <input readonly="" type="hidden" name="iarea" id="iarea" value="<?= $id_area; ?>">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-4">Area</label>
                        <label class="col-md-4">Date From</label>
                        <label class="col-md-4">Date To</label>
                        <div class="col-sm-4">
                            <select name="id_area" id="id_area" class="form-control select2">
                                <?php
                                if ($all_area) {
                                    foreach ($all_area as $area) {
                                        echo "<option value='" . $area->id . "'" . ($area->id == $id_area ? "selected" : "") . " >" . '[' . $area->i_area . '] ' . $area->e_area . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom"
                                value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto"
                                value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-sm btn-info"> <i
                                    class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap table-info" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;" class="text-center">No</th>
                            <th>Area</th>
                            <th>No. Dok</th>
                            <th>Tgl. Dok</th>
                            <th>Tgl. Terima</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
        $('.select2').select2();
        showCalendar2('.date', null);
        datatableedit('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $id_area . '/' . $dfrom . '/' . $dto; ?>', 0, 5);
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();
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

    $('#id_area').on('change', function() {
        $('#submit').submit()
    })


    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $id_area . '/' . $dfrom . '/' . $dto; ?>', '#main');
    }

    function refresh_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/refresh_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    refreshDataTable()
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }

    function refreshDataTable() {
        $('#tabledata').DataTable().destroy();
        datatableedit('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $id_area . '/' . $dfrom . '/' . $dto; ?>', 0, 5);
    }
</script>