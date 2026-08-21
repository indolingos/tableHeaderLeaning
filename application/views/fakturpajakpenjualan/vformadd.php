<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Segmen 1 (7 Digit Pertama)</label>
                        <label class="col-sm-1">Tahun</label>
                        <label class="col-sm-4">No Urut Awal</label>
                        <label class="col-sm-4">No Urut Akhir</label>
                        <div class="col-sm-3">
                            <input type="text" id="e_kode_awal" name="e_kode_awal" class="form-control input-sm" maxlength="7" placeholder="010.900" value="" autocomplete="off">
                        </div>
                        <div class="col-sm-1">
                            <input type="text" id="n_tahun" name="n_tahun" class="form-control input-sm" maxlength="2" placeholder="date('y)" value="<?= date('y'); ?>" autocomplete="off">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="n_urut_awal" name="n_urut_awal" class="form-control input-sm" maxlength="8" placeholder="Maks 8 Digit" value="" autocomplete="off">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="n_urut_akhir" name="n_urut_akhir" class="form-control input-sm" maxlength="8" placeholder="Maks 8 Digit" value="" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;&nbsp;
                            <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                            <?php /* <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"><i class="ti-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button> */ ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledata" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">No Seri Pajak</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">Aktif</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Terpakai</th>
                        <th class="text-center">Sisa</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php foreach ($all_seri_pajak->result() as $row) { ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td class="text-center"><?= "$row->e_kode_awal.$row->n_year." . sprintf('%08d', $row->n_urut_awal) . " - $row->e_kode_awal.$row->n_year." . sprintf('%08d', $row->n_urut_akhir) ?></td>
                            <td class="text-center"><?= @$row->n_year ?></td>
                            <td class="text-center">
                                <?php
                                $is_checked = ($row->f_current == 't') ? 'Aktif' : 'Tidak Aktif';
                                $color = ($row->f_current == 't') ? 'success' : 'info';
                                ?>
                                <!-- <input type="checkbox" class="" style="" <?= $is_checked ?> disabled> -->
                                <span class="label label-<?= $color; ?> label-rouded"><?= $is_checked; ?></span>
                            </td>
                            <td class="text-center"><?= @$row->jumlah ?></td>
                            <td class="text-center"><?= @$row->terpakai ?></td>
                            <td class="text-center"><?= @$row->sisa ?></td>
                            <td class="text-center">
                                <?php if (@$row->terpakai == null or $row->terpakai == 0) { ?>
                                    <?php $url_edit = "$folder/cform/edit/$row->id"; ?>
                                    <a href="javascript:void(0)" onclick="show('<?= $url_edit ?>', '#main'); return false;" class="mr-1"><i class="ti-pencil-alt fa-lg text-success"></i></a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();
    })
</script>