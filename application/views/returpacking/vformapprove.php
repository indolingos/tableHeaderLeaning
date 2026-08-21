<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom."/".$dto;?>','#main'); return false;"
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
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->i_bagian;?>">
                            <select name="ibagian" id="ibagian" class="form-control select2" disabled="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row):?>
                                        <option value="<?= $row->i_bagian;?>" <?php if ($row->i_bagian==$data->i_bagian) {?> selected <?php } ?>>
                                            <?= $row->e_bagian_name;?>
                                        </option>
                                    <?php endforeach; 
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id;?>">                                
                                <input type="text" name="iretur" id="iretur" readonly="" class="form-control input-sm" value="<?= $data->i_retur;?>">                                
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dretur" name="dretur" class="form-control input-sm"  required="" readonly value="<?= $data->d_retur;?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" disabled="">
                                <?php if ($tujuan) {
                                    foreach ($tujuan as $row):?>
                                        <option value="<?= $row->id_bagian;?>" <?php if ($row->id_bagian==$data->id_bagian_tujuan) {?> selected <?php } ?>>
                                            <?= $row->e_bagian_name ?> - <?= $row->name ?>
                                        </option>
                                    <?php endforeach; 
                                } ?>
                            </select>
                        </div>  
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Jenis Barang Keluar</label>
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-3">Keterangan (RFID)</label>
                        <div class="col-sm-3">
                            <select disabled name="ijenis" id="ijenis" class="form-control select2">
                                <?php if ($jenisbarang) {
                                    foreach ($jenisbarang as $row):?>
                                        <option value="<?= $row->id;?>" <?= ($row->id == $data->id_jenis_barang_keluar) ? 'selected' : '' ;?>>
                                            <?= $row->e_jenis_name;?>
                                        </option>
                                    <?php endforeach; 
                                } ?>
                            </select>
                        </div>  
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark;?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" readonly><?= $data->e_remark_scan ?></textarea>
                        </div>
                    </div>                   
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder."','".$data->id;?>','1','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-danger btn-block btn-sm"  onclick="statuschange('<?= $folder."','".$data->id;?>','4','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder."','".$data->id;?>','6','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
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
            <div class="form-group row d-none">
                <div class="col-sm-1">
                <?php if($data->i_status == '2'){ ?>
                    <button type="button" id="addrow" class="btn btn-info btn-sm" hidden="true"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
                <?php } else { ?>
                    <button type="button" id="addrow" class="btn btn-info btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
                <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 15%;">Kode Barang</th>
                        <th colspan="2" class="text-center" style="width: 35%;">Nama Barang Jadi</th>
                        <th class="text-center" style="width: 8%;">Warna</th>
                        <th class="text-center" style="width: 8%;">Size</th>
                        <th class="text-center" style="width: 8%;">Quantity</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 0;
                    $group = '';
                    if ($datadetail) {
                        foreach ($datadetail as $row) {
                            $i++; 
                            if ($group != $row->id_product) {
                            ?>
                                <tr>
                                    <td class="text-center"><span id="snum<?= $i;?>"><?= $i;?></span></td>
                                    <td><?= $row->i_product_base;?></td>
                                    <td colspan="2"><?= $row->e_product_basename. ' - ' . $row->e_marker_name;?></td>
                                    <td><?= $row->e_color_name;?></td>
                                    <td><?= $row->e_size_remark;?></td>
                                    <td class="text-right"><?= $row->n_quantity;?></td>
                                    <td><?= $row->e_remark;?></td>
                                </tr>
                                <?php if($row->id_material != null) { ?>
                                    <tr class="th<?= $i; ?> bold table-active">
                                        <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                        <td>Kode Material</td>
                                        <td>Nama Material</td>
                                        <td>Satuan</td>
                                        <td class="text-right">Kebutuhan<br>Per PCs</td>
                                        <td class="text-right">Qty Total</td>
                                        <td class="text-right">Qty Rusak</td>
                                        <td class="text-right">Qty Bagus</td>
                                        <!-- <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td> -->
                                    </tr>
                                <?php } ?>
                            <?php }
                            $group = $row->id_product;
                            ?>
                            <?php if($row->id_material != null) { ?>
                                <tr>
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td><?= $row->i_material; ?></td>
                                    <td><?= $row->e_material_name; ?></td>
                                    <td><?= $row->e_satuan_name; ?></td>
                                    <td class="text-right"><?= $row->n_kebutuhan; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_total; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_rusak; ?></td>
                                    <td class="text-right"><?= $row->n_quantity_bagus; ?></td>
                                    <!-- <td class="text-center"><i class="fa fa-thumbs-o-up fa-lg text-success" aria-hidden="true"></i></td> -->
                                </tr>
                            <?php } ?>
                        <?php } 
                    } ?>
                    <input type="hidden" name="jml" id="jml" value ="<?= $i;?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function () {
        
        $('.select2').select2({
            width : '100%',
        });
        
    });
</script>
