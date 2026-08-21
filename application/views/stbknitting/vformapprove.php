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
                        <div class="col-sm-12">
                            <textarea id="e_remark" name="e_remark" class="form-control" readonly><?= $data->e_remark;?></textarea>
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
                        <th class="text-center" style="width: 8%;">Quantity</th>
                        <th class="text-center" style="width: 8%;">Quantity Rol</th>
                        <th class="text-center d-none" style="width: 8%;">Stok</th>
                        <th class="text-center" style="width: 20%;">Keterangan</th>
                        <!-- <th class="text-center" style="width: 5%;">Aksi</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php if ($detail) { ?>
                        <?php $i = 0; foreach ($detail as $row) { ?>
                            <tr style="background: #f1f1f1;">
                                <td class="text-center">
                                    <spanx id="snum<?= $i ?>"><?= $i +1 ?></spanx>
                                </td>
                                <td><?= "$row->i_material - $row->e_material_name" ?></td>
                                <td><?= $row->e_satuan_name ?></td>
                                <td class="text-right"><?= $row->n_quantity ?></td>
                                <td class="text-right"><?= $row->n_quantity_roll ?></td>
                                <!-- <td class="text-right"></td> -->
                                <td><?= $row->e_remark ?></td>
                            </tr>
                            <tr>
                                <td colspan="4" style="padding-left:2rem !important;" data-index="<?= $i ?>">
                                    <i class="fa fa-hashtag fa-lg"></i><span style="font-weight:600; margin-left:1rem;">Komposisi</span>
                                </td>
                                <td style="padding-left:2rem !important;" data-index="<?= $i ?>">
                                    <span style="font-weight:600; margin-left:1rem;">Persentase</span>
                                </td>
                            </tr>

                            <?php $j = 0; foreach ($detail_benang as $child) { ?>
                                <?php if ($child->id_item != $row->id_item) { continue; } ?>
                                    <tr>
                                        <td class="text-center"><span></span></td>
                                        <td>   
                                            <?= "$child->i_material - $child->e_material_name" ?>
                                            <input type="hidden" id="id_material_benang<?= $i ?>_<?= $j ?>" value="<?= $child->id_material_benang ?>" readonly/>
                                            <?php /*
                                            <select type="text" id="id_material_benang<?= $i ?>_<?= $j ?>" class="form-control select2" name="items[<?= $i ?>][childs][<?= $j ?>][id_material_benang]" disabled>
                                                <option value="<?= $child->id_material_benang ?>" selected><?= "$child->i_material - $child->e_material_name" ?></option>
                                            </select>
                                            */ ?>
                                        </td>
                                        <td>
                                            <?= $child->e_satuan_name ?>
                                            <?php /*
                                            <input type="text" id="e_satuan_name<?= $i ?>_<?= $j ?>" class="form-control input-sm text-right inputitem" name="items[<?= $i ?>][childs][<?= $j ?>][e_satuan_name]" value="<?= $child->e_satuan_name ?>" disabled>
                                            */ ?>
                                        </td>
                                        <td class="text-right">                                            
                                            <?= $child->n_quantity ?>                                            
                                            <input type="hidden" id="n_quantity_<?= $i ?>_<?= $j ?>" name="items[<?= $i ?>][childs][<?= $j ?>][n_quantity]" value="<?= $child->n_quantity ?>" readonly>
                                        </td>
                                        <td class="text-right">
                                            <?= $child->n_persen ?> %
                                        </td>
                                        <td class="text-right">
                                            <?= $child->n_saldo_akhir ?>
                                            <input type="hidden" id="n_stok_<?= $i ?>_<?= $j ?>" name="items[<?= $i ?>][childs][<?= $j ?>][n_stok]" value="<?= $child->n_saldo_akhir ?>" readonly>
                                        </td>
                                        <td colspan="2" hidden>
                                            <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-warning" id="btn_del_child<?= $i ?>_<?= $j ?>"><i class="ti-close"></i></button>
                                        </td>
                                    </tr>                                
                            <?php $j++; } ?>

                        <?php $i++; } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    let stockMaterial = new StockMaterial();

    $(document).ready(function () {
        $('.select2').select2({
            width : '100%',
        });
    });

    $('#approve').click(function(event) {
        let listNeed = [];
        let listStock = [];
        stockMaterial._listNeed = [];
        stockMaterial._listStock = [];

        // validasi stok komposisi material
        allQuantity = $('input[id*="n_quantity_"]');
        allQuantity.each(function () {
            idMaterial = $(this).closest('tr').find('input[id*="id_material_benang"]').val();
            let need = {
                idMaterial: idMaterial,
                quantity: parseFloat($(this).val())
            };
            listNeed.push(need);

            
            let qtyStock = $(this).closest('tr').find('input[id*="n_stok_"]').val() ?? 0;
            let stock = {
                idMaterial: idMaterial,
                quantity: qtyStock
            }
            listStock.push(stock);
        });
        stockMaterial.addStock(listStock);
        stockMaterial.addMaterial(listNeed);

        if (!stockMaterial.validate()) {
            let errorIdMaterial = stockMaterial.errorIdMaterial;
            console.log(errorIdMaterial);
            // style input danger
            let allInput = $(`input[id*="id_material_benang"][value="${errorIdMaterial}"]`);
            
            allInput.each(function() {
                $(this).closest('tr').css({'background': '#FB9678'})
            })

            swal('Maaf', 'Total quantity benang melebihi stok!', 'warning');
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
