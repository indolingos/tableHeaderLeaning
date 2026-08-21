<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom."/".$dto;?>','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?=$title_list;?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-4">Supplier</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="" disabled>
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
                                <input type="hidden" name="i_dn_nr_old" id="i_dn_nr_old" value="<?= $data->i_document;?>">
                                <input type="text" name="i_dn_nr" id="i_dn_nr" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document;?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="d_dn_nr" name="d_dn_nr" class="form-control input-sm" required="" readonly value="<?= date('d-m-Y', strtotime($data->d_document)); ?>"  >
                        </div>
                        <div class="col-sm-4">
                            <select name="isupplier" id="isupplier" class="form-control select2" disabled="">
                                <option value="<?php echo $data->id_supplier;?>" selected><?= $data->i_supplier. " - " .$data->e_supplier_name;?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nama CoA</label> 
                        <label class="col-md-2">Nomor Referensi</label> 
                        <label class="col-md-2">Tanggal Referensi</label> 
                        <label class="col-md-2">Nilai Kotor (Rp) </label>    
                        <label class="col-md-1">Potongan (Rp) </label>    
                        <label class="col-md-2">Nilai Bersih (Rp) </label>    
                        <div class="col-sm-3">
                            <select name="id_coa" id="id_coa" class="form-control select2" disabled> 
                                <option value="<?php echo $data->id_coa;?>" selected><?= $data->i_coa. " - " .$data->e_coa_name;?></option>
                            </select>
                        </div>      
                        <div class="col-sm-2">
                            <input name="ireferensi" id="ireferensi" class="form-control input-sm " value="<?= $data->i_referensi;?>" readonly>
                        </div> 
                        <div class="col-sm-2">
                            <input name="dreferensi" id="dreferensi" class="form-control input-sm" value="<?= $data->d_referensi ? date('d-m-Y', strtotime($data->d_referensi)) : '' ?>" readonly> 
                        </div>    

                        <div class="col-sm-2">                           
                            <input type="text" name="vgross" id="vgross" class="form-control input-sm text-right" value="<?php echo formatRoundOrInt($data->v_gross)?>" readonly>
                        </div>      
                        <div class="col-sm-1">                           
                            <input type="text" name="vdisc" id="vdisc" class="form-control input-sm text-right" value="<?php echo formatRoundOrInt($data->v_disc)?>" readonly>
                        </div>      

                        <div class="col-sm-2">                           
                            <input type="text" name="vtotal" id="vtotal" class="form-control input-sm text-right" value="<?php echo formatRoundOrInt($data->v_total)?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark;?></textarea> 
                        </div>   
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange('<?= $folder."','".$id;?>','1','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            <button type="button" class="btn btn-danger btn-rounded btn-sm"  onclick="statuschange('<?= $folder."','".$id;?>','4','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            <button type="button" class="btn btn-success btn-rounded btn-sm" onclick="statuschange('<?= $folder."','".$id;?>','6','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</from>
<script>
    $(document).ready(function () {
        $('.select2').select2();
        showCalendar('.date');
    });
</script>