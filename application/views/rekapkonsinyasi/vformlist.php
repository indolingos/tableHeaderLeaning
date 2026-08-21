<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-lg fa-list mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/list_tambah'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>

                <div class="form-group ml-1">
                    <div class="row">
                        <?php if ($id_rekap) { ?>
                            <div class="col-md-2">
                                <label for="dfrom_order">Date From Order</label>
                                <input class="form-control input-sm date" readonly="" type="text" name="dfrom_order" id="dfrom_order" value="<?= $d_min_order; ?>">
                                <input class="form-control input-sm date" readonly="" type="hidden" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="dto_order">Date To Order</label>
                                <input class="form-control input-sm date" readonly="" type="text" name="dto_order" id="dto_order" value="<?= $d_max_order; ?>">
                                <input class="form-control input-sm date" readonly="" type="hidden" name="dto" id="dto" value="<?= $dto; ?>">
                            </div>
                        <?php } else { ?>
                            <div class="col-md-2">
                                <label for="dfrom">Date From</label>
                                <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="dto">Date To</label>
                                <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                            </div>
                        <?php } ?>

                        <div class="col-md-2">
                            <br>
                            <button type="submit" id="submit" class="btn btn-info btn-sm mt-2"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>

                <br>

                </form>
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses'), 'update' => '#main', 'type' => 'post', 'id' => 'formclose', 'class' => 'form-horizontal')); ?>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th width="12%">No Dokumen</th>
                            <th width="12%">Tgl Dokumen</th>
                            <th width="10%">Kode Customer</th>
                            <th width="15%">Nama Customer</th>
                            <th width="15%">SPG</th>
                            <th width="20%">Keterangan</th>
                            <th width="10%">Status Dokumen</th>
                            <th width="3%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="proses" id="proses" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
                <input type="hidden" name="id_rekap" id="id_rekap" value="<?= $id_rekap; ?>">
                <input type="hidden" name="d_from" value="<?= $dfrom; ?>">
                <input type="hidden" name="d_to" value="<?= $dto; ?>">
                </form>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {

        var selected_id = <?php echo json_encode(array_column($list_order ?? [], 'id_order_konsinyasi')); ?>;

        <?php if ($id_rekap) { ?>
            var urlDataList = base_url + "<?= $folder; ?>/Cform/data_list/<?= $d_min_order . '/' . $d_max_order; ?>";
        <?php } else { ?>
            var urlDataList = base_url + "<?= $folder; ?>/Cform/data_list/<?= $dfrom . '/' . $dto; ?>";
        <?php } ?>

        $('#tabledata').DataTable({
            serverSide: true,
            processing: true,
            ajax: {
                url: urlDataList,
                type: "POST",
                data: function(d) {
                    d.list_order = selected_id;
                }
            }
        });

        showCalendar2('.date');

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

        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        $("#proses").click(function(event) {
            if ($("#formclose input:checkbox:checked").length > 0) {
                return true;
            } else {
                swal('Maaf :(', 'Pilih data minimal satu!', 'error');
                return false;
            }
        });
    });
</script>