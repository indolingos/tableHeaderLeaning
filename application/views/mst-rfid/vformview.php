<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Kode Barang</label>
                        <label class="col-md-3">Nama Barang</label>
                        <label class="col-md-3">Nama Motif/Warna</label>
                        <label class="col-md-3">Sizes</label>
                        <div class="col-sm-3">
                            <input type="text" id="iproductbase" name="iproductbase" class="form-control input-sm" value="<?= $data->i_product_base ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="eproductbasename" id="eproductbasename" class="form-control input-sm" placeholder="Nama Barang Jadi" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_color_name" name="e_color_name" class="form-control input-sm" value="<?= $data->e_color_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_size_old" id="id_size_old" value="<?= $data->id_size ?>" />
                            <select name="id_size" id="id_size" class="form-control input-sm select2" readonly disabled>
                                <option value="<?= $data->id_size; ?>" selected><?= $data->e_size_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-9"></label>
                        <div class="col-sm-3">
                            <textarea name="e_remark" id="e_remark" class="form-control" rows="2" readonly><?= $data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-11">
            <h3 class="box-title m-b-0">Item RFID</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: auto;">Kode RFID</th>
                            <th style="width: 16%; text-align: center">Status Pakai</th>
                            <th style="width: 16%; text-align: center">Status Aktif</th>
                            <!-- <th style="width: 16%;">Aksi</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; ?>
                        <?php foreach (@$detail->result() as $row) { ?>
                            <tr>
                                <td class="text-center"><span><?= $index + 1 ?></span></td>
                                <td>
                                    <input type="text" class="form-control input-sm" value="<?= $row->i_rfid ?>" readonly>
                                </td>
                                <td style="text-align: center;">
                                    <?php $is_f_use = ($row->f_use == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" readonly <?= $is_f_use ?> disabled>
                                </td>
                                <td style="text-align: center;">
                                    <?php $is_f_status = ($row->f_use == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" readonly <?= $is_f_status ?> disabled>
                                </td>
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
    });
</script>