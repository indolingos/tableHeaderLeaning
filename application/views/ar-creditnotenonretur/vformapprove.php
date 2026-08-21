<style type="text/css">
    .bold{
        font-weight: bold;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom."/".$dto;?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-2">Bagian Pembuat</label>
                            <label class="col-md-2">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-3">Area</label>
                            <label class="col-md-3">Customer</label>
                            <div class="col-sm-2">
                                <input type="text" id="i_bagian" name="i_bagian" class="form-control input-sm" value="<?= $data->e_bagian_name ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id">
                                    <input type="text" name="i_document" id="i_document" value="<?= $data->i_document ?>" autocomplete="off" class="form-control input-sm" readonly>
                                </div>                                
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm date" value="<?= $data->d_document ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="id_area" id="id_area" class="form-control input-sm" value="<?= $data->e_area ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="id_customer" id="id_customer" class="form-control input-sm" value="<?= $data->e_customer_name ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-3">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="id_sales">Sales</label>
                                    <input type="text" name="id_sales" id="id_sales" class="form-control input-sm" value="<?= $data->e_sales ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="e_referensi">Nomor Referensi</label>
                                    <input type="text" name="e_referensi" id="e_referensi" value="<?= $data->e_referensi ?>" class="form-control input-sm" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="d_referensi">Tanggal Referensi</label>
                                    <input type="text" id="d_referensi" placeholder="dd-mm-yyyy" name="d_referensi" class="form-control input-sm date" readonly value="<?= $data->d_referensi ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="f_masalah">Masalah</label>
                                    <?php $is_checked = ($data->f_masalah == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" name="f_masalah" id="f_masalah" onclick="return false;" <?= $is_checked ?> class="form-check-input form-control input-sm" disabled>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" style="display: flex; flex-direction:column; justify-content:start; align-items: baseline; margin-bottom: unset;">
                                    <label for="f_insentif">Insentif</label>
                                    <?php $is_checked = ($data->f_insentif == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" name="f_insentif" id="f_insentif" onclick="return false;" <?= $is_checked ?> class="form-check-input form-control input-sm" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nilai Kotor</label>
                            <label class="col-md-3">Potongan</label>
                            <label class="col-md-3">Nilai Bersih</label>
                            <label class="col-md-3">Sisa</label>
                            <div class="col-sm-3">
                                <input type="text" name="v_kotor" id="v_kotor" placeholder="0" class="form-control input-sm" value="<?= $data->v_kotor ?>" readonly> 
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_diskon" placeholder="0" name="v_diskon" class="form-control input-sm" value="<?= $data->v_diskon ?>" readonly> 
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_bersih" placeholder="0" name="v_bersih" class="form-control input-sm" value="<?= $data->v_bersih ?>" readonly> 
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="v_sisa" placeholder="0" name="v_sisa" class="form-control input-sm" value="<?= $data->v_sisa ?>" readonly> 
                            </div>                            
                        </div>
                    </div>                    
                    <div class="col-md-12">        
                        <div class="form-group row">
                            <label class="col-12">Keterangan</label>    
                            <div class="col-sm-6">
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>                
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange('<?= $folder."','".$id;?>','1','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                                <button type="button" class="btn btn-danger btn-rounded btn-sm"  onclick="statuschange('<?= $folder."','".$id;?>','4','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                                <button type="button" class="btn btn-success btn-rounded btn-sm" onclick="approve();"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</form>
<script>
    /*----------  APPROVE DOKUMEN  ----------*/ 
    function approve() {
        var data = [];
        for (var i = 1; i <= $('#jml').val(); i++) { 
            if (parseInt($('#qty'+i).val()) > parseInt($('#qtysisa'+i).val())) {
                swal('Maaf :(','Quantity Kode : '+$('#iproduct'+i).val()+' Tidak Boleh lebih dari Qty Sisa '+$('#qtysisa'+i).val()+' !','error');
                data.push("lebih");
            } else {
                data.push("oke");
            }
        }

        if (data.includes("lebih") == false) {
            statuschange('<?= $folder."','".$id;?>','6','<?= $dfrom."','".$dto;?>');
        }           
    }
</script>