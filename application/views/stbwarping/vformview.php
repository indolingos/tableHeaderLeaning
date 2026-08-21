<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Tujuan</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="text" name="ibonk" id="ibonk" value="<?= $data->i_document; ?>" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" class="form-control input-sm" required="" readonly value="<?= $data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_bagian_tujuan" id="id_bagian_tujuan" class="form-control select2" disabled>
                                <option value="<?= $data->id_bagian_tujuan; ?>" selected>
                                    <?= $data->e_bagian_name_tujuan ?>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id="e_remark" name="e_remark" class="form-control" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
        <div class="m-b-0">
        </div>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 32%;">Jenis Benang</th>
                        <th class="text-center" style="width: 8%;">Jumlah<br />Beam</th>
                        <th class="text-center" style="width: 8%;">Jumlah<br />Lembaran</th>
                        <th class="text-center" style="width: 8%;">Jumlah<br />Putaran</th>
                        <th class="text-center" style="width: 8%;">Berat Beam<br />Total</th>
                        <th class="text-center" style="width: 8%;">Berat<br />Bruto</th>
                        <th class="text-center" style="width: 8%;">Berat<br />Netto</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detail) { ?>
                        <?php $i = 0;
                        foreach ($detail as $row) { ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i ?>"><?= $i + 1 ?></spanx>
                                </td>
                                <td><?= "$row->i_material - $row->e_material_name" ?></td>
                                <td class="text-right"><?= $row->n_jumlah_beam ?></td>
                                <td class="text-right"><?= $row->n_jumlah_lembaran ?></td>
                                <td class="text-right"><?= $row->n_jumlah_putaran ?></td>
                                <td class="text-right"><?= $row->v_beam_total ?></td>
                                <td class="text-right"><?= $row->v_brutto ?></td>
                                <td class="text-right"><?= $row->v_netto ?></td>
                                <td><?= $row->e_remark ?></td>
                            </tr>
                        <?php $i++;
                        } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
        showCalendar('.date');
    });
</script>