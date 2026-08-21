<?php

/** custom function */

function trimZero($number)
{
    $numberString = strval((float)$number);

    // Remove all trailing zeros after the decimal point
    $formattedNumber = preg_replace('/(\.[0-9]*[1-9])0*$/', '$1', $numberString);

    // If there are no digits after the decimal point, remove it
    $formattedNumber = rtrim($formattedNumber, '.');

    return $formattedNumber;
}


?>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-4">Bagian Pembuat</label>
                        <label class="col-md-4">Nomor Dokumen</label>
                        <label class="col-md-4">Tanggal Dokumen</label>
                        <div class="col-sm-4">
                            <select name="ibagian" id="ibagian" class="form-control select2" disabled="">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select>
                            <input type="hidden" id="id" name="id" class="form-control" value="<?= $data->id; ?>">
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="idocument" id="idocument" readonly="" class="form-control input-sm" value="<?= $data->i_document; ?>">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" value="<?= $data->d_document; ?>" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Pengirim</label>
                        <label class="col-md-4">Nomor Referensi</label>
                        <label class="col-md-4">Tanggal Referensi</label>
                        <div class="col-sm-4">
                            <select name="ipengirim" id="ipengirim" class="form-control select2" disabled>
                                <option value="<?= $data->i_bagian_pengirim; ?>">
                                    <?= $data->e_bagian_pengirim ?> - <?= $data->name ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select name="ireff" id="ireff" class="form-control select2" disabled="">
                                <option value="<?= $data->id_reff; ?>"><?= $data->i_reff; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_reff; ?>" required="" placeholder="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-6">Keterangan (RFID)</label>
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-6">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= @$data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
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
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th class="text-center" width="8%;">Kode Barang</th>
                        <th colspan="4" class="text-center" width="45%;">Nama Barang</th>
                        <th class="text-center" width="8%;">Quantity Kirim</th>
                        <th class="text-center" width="8%;">Quantity Terima</th>
                        <th colspan="3" class="text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($datadetail) {
                        $i = 0;
                        $j = 0;
                        $group = '';
                        $lastproduct = '';
                        foreach ($datadetail as $row) {
                            if ($group != $row->id_product) {
                                $i++;
                                $j = 0;
                    ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    </td>
                                    <td>
                                        <?= $row->i_product_base; ?>
                                    </td>
                                    <td colspan="4"><?= "$row->e_product_basename |$row->e_marker_name| [$row->e_color_name] $row->e_size_remark" ?></td>
                                    <td class="text-right">
                                        <?= $row->n_quantity_reff; ?>
                                    </td>
                                    <td class="text-right">
                                        <?= $row->n_quantity; ?>
                                    </td>
                                    <td colspan="3">
                                        <?= $row->e_remark; ?>
                                    </td>
                                </tr>
                                <tr class="table-active tr_second<?= $i ?>">
                                    <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
                                    <td colspan="5"><b>Bundling Produk</b></td>
                                    <th class="text-center" width="8%;">Quantity Kirim</th>
                                    <th class="text-center" width="8%;">Quantity Terima</th>
                                    <th colspan="3" class="text-center"></th>
                                </tr>
                            <?php } ?>
                            <?php if ($databundling) {
                                $k = 0;
                                foreach ($databundling as $key) {
                                    if ($group != $row->id_product && $row->id_product == $key->id_product) { ?>
                                        <tr class='no tr_bundling<?= $i ?>'>
                                            <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
                                            <td colspan="5">
                                                <input type="text" readonly class="form-control input-sm" name="e_product_bundling[]" id="e_product_bundling<?= $i ?><?= $k ?>" value="<?= $key->i_product_base_bundling ?> - <?= $key->e_product_basename_bundling ?> - <?= $key->e_color_name_bundling ?> <?= $key->e_size_remark_bundling ?>">
                                            </td>
                                            <td class="text-right"><?= $key->n_quantity_bundling_kirim ?></td>
                                            <td class="text-right"><?= $key->n_quantity_bundling_terima ?></td>
                                            <td colspan="3"></td>
                                        </tr>
                            <?php }
                                    $k++;
                                }
                            } ?>
                            <?php if ($group != $row->id_product) {
                                if ($row->id_material != null) { ?>
                                    <tr class="th<?= $i ?> bold" data-group="<?= $i ?>">
                                        <td rowspan="2" class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                        <td rowspan="2">Kode Material</td>
                                        <td rowspan="2">Nama Material</td>
                                        <td rowspan="2">Satuan</td>
                                        <td rowspan="2" class="text-right">Kebutuhan<br>Per PCs</td>
                                        <td colspan="3" class="text-center">Qty Kirim</td>
                                        <td colspan="3" class="text-center">Qty Terima</td>
                                    </tr>
                                    <tr class="th<?= $i ?> bold" data-group="<?= $i ?>">
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                    </tr>
                                <?php } ?>
                            <?php }
                            $group = $row->id_product;
                            ?>
                            <?php if ($row->id_material != null) { ?>
                                <tr>
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $row->i_material; ?></td>
                                    <td><?= $row->e_material_name; ?></td>
                                    <td><?= $row->e_satuan_name; ?></td>
                                    <td class="text-right"><?= $row->n_kebutuhan; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_total_reff; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_rusak_reff; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_bagus_reff; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_total; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_rusak; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_bagus; ?></td>
                                    <!-- <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td> -->
                                </tr>
                            <?php } ?>
                        <?php $j++;
                        } ?>
                        <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                    <?php } else {
                        $i = 0;
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"16\" style=\"text-align:center;\">Maaf Tidak Ada  Bon Masuk!</td></tr></table>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date', 1830, 0);
    });
</script>