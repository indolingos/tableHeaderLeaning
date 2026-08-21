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
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>
                <input type="hidden" id="id_document_ref" name="id_document_ref" value="<?= $data->id_document_ref ?>" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Supplier</label>    
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly>
                                <option value="<?= $data->i_bagian ?>" selected><?= $data->e_bagian_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="<?= $data->i_document ?>">
                            </div>                            
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date"  required="" readonly value="<?php echo date("d-m-Y", strtotime($data->d_document));?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" required readonly>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
                        </div>  
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Nota</label>
                        <label class="col-md-3">Tanggal Nota</label>
                        <label class="col-md-3">Nomor BTB</label>
                        <label class="col-md-3">Tanggal BTB</label>    
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document_ref" id="i_document_ref" class="form-control input-sm" value="<?= $data->i_document_ref ?>" readonly>
                            </div>                            
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="d_document_ref" id="d_document_ref" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_document_ref)) ?>" readonly>
                            </div>                            
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document_btb" id="i_document_btb" class="form-control input-sm" value="<?= $data->i_document_btb ?>" readonly>
                            </div>                            
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="d_document_btb" id="d_document_btb" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_document_btb)) ?>" readonly>
                            </div>                            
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
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 8%;">Kode Barang</th>
                        <th class="text-center" style="width: 42%;">Nama Barang</th>
                        <th class="text-center" style="width: 8%;">Qty (BTB)</th>
                        <th class="text-center" style="width: 8%;">Qty Retur</th>
                        <th class="text-center" style="width: auto;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index=0; foreach ($detail as $row) { ?>
                        <tr>
                            <td>
                                <?= $index +1 ?>
                                <input type="hidden" id="id_product_base_<?= $index ?>" name="items[<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly>
                            </td>                            
                            <td><input type="text" class="form-control input-sm" id="i_product_base_<?= $index ?>" name="items[<?= $index ?>][i_product_base]" value="<?= $row->i_product_base ?>" readonly></td>
                            <td><input type="text" class="form-control input-sm" id="e_product_base_<?= $index ?>" name="items[<?= $index ?>][e_product_base]" value="<?= $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name ?>" readonly></td>
                            <td><input type="text" class="form-control input-sm text-right" id="n_quantity_btb_<?= $index ?>" name="items[<?= $index ?>][n_quantity_btb]" value="<?= $row->n_quantity ?>" readonly></td>
                            <td><input type="text" class="form-control input-sm text-right" id="n_quantity_<?= $index ?>" name="items[<?= $index ?>][n_quantity]" value="<?= $row->n_quantity ?>" onkeyup="angkahungkul(this);" readonly></td>
                            <td><input type="text" class="form-control input-sm" id="e_remark_<?= $index ?>" name="items[<?= $index ?>][e_remark]" value="<?= $row->e_remark  ?>" readonly></td>
                        </tr>
                    <?php $index++; } ?>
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
        // select2 readonly
        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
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
