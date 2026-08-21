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
                                <input type="text" name="i_document" id="i_document" value="<?= $data->i_document;?>" class="form-control input-sm" readonly>                                
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm" required="" readonly value="<?= $data->d_document;?>">
                        </div>
                        <div class="col-sm-3">
                        <input type="text" id="id_bagian_tujuan" name="id_bagian_tujuan" class="form-control input-sm" readonly value="<?= $data->e_bagian_name_tujuan ?>">
                        </div>  
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id= "e_remark" name="e_remark" class="form-control" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>   
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder."','".$data->id;?>','3','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm"  onclick="statuschange('<?= $folder."','".$data->id;?>','4','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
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
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 32%;">Kode Kain</th>
                        <th class="text-center" style="width: 8%;">Satuan</th>
                        <th class="text-center" style="width: 8%;">Stok</th>
                        <th class="text-center" style="width: 8%;">Kirim</th>
                        <th class="text-center" style="width: 8%;">Kirim (Roll)</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detail) { ?>
                        <?php $i = 0; foreach ($detail as $row) { ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i ?>"><?= $i +1 ?></spanx>
                                </td>
                                <td><?= "$row->i_material - $row->e_material_name" ?></td>
                                <td><?= $row->e_satuan_name ?></td>
                                <td class="text-right"><span id="n_stok<?= $i ?>"><?= $row->n_saldo_akhir ?></span></td>
                                <td class="text-right"><span id="n_quantity<?= $i ?>"><?= $row->n_quantity ?></span></td>
                                <td class="text-right"><span id="n_quantity_roll<?= $i ?>"><?= $row->n_quantity_roll ?></span></td>
                                <td><?= $row->e_remark ?></td>
                            </tr>
                        <?php $i++; } ?>
                    <?php } ?>
                    <input type="hidden" name="jml" id="jml" value ="<?= $i;?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function () {
        $('.select2').select2({
            width : '100%',
        });
    });

    $('#approve').click(function(event) {
        let isValid = true;
        // validasi stock
        let allQuantity = $('span[id*="n_quantity"]');
        allQuantity.each(function(i, e) {
            let qty = $(e).text();
            qty = parseFloat(qty);

            let stok = $(e).closest('tr').find('span[id*="n_stok"]').text();
            stok = parseFloat(stok);
            if (isNaN(stok)) {
                stok = 0;
            }
            
            if (qty > stok) {
                isValid = false;
            }
        })

        if (!isValid) {
            swal('Maaf', 'Quantity kirim melebihi stok', 'error')
            return false;
        }

        ada = false;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (parseInt($('#nquantity'+i).val()) > parseInt($('#nsisa'+i).val())) {
                swal('Jml tidak boleh lebih dari sisa op = '+ $('#nsisa'+i).val());
                $('#nquantity'+i).val($('#nsisa'+i).val());
                ada = true;
                return false;
            }
        }

        if (!ada) {
            statuschange('<?= $folder;?>',$('#id').val(),'6','<?= $dfrom."','".$dto;?>');
        }else{
            return false;
        }
    });
</script>
