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
                        <label class="col-md-3">Nomor BTB</label>
                        <label class="col-md-3">Tanggal BTB</label>
                        <label class="col-md-3">Gudang Penerima</label>
                        <div class="col-sm-3">
                            <input type="text" readonly="" name="ebagiannamepembuar" id="ebagiannamepembuar" class="form-control input-sm" value="<?= $data->e_bagian;?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $data->id;?>">
                                <input type="text" name="ibtb" id="ibtb" readonly="" autocomplete="off" maxlength="17" class="form-control input-sm" value="<?= $data->i_btb;?>" aria-label="Text input with dropdown button">
                            </div>
                        </div>     
                        <div class="col-sm-3">
                            <input id="dbtb" name="dbtb" class="form-control input-sm date" value="<?= $data->d_btb; ?>" readonly>
                        </div>                        
                        <div class="col-sm-3">
                            <input type="text" readonly="" name="ebagianname" id="ebagianname" class="form-control input-sm" value="<?= $data->e_bagian_name;?>">
                        </div>
                    </div> 
                    <div class="form-group row">
                        <label class="col-md-3">Supplier</label> 
                        <label class="col-md-3">SJ Supplier</label> 
                        <label class="col-md-2">Tanggal SJ</label> 
                        <label class="col-md-2">Nomor OP</label>
                        <label class="col-md-2">Tanggal OP</label>
                        <div class="col-sm-3">
                            <input type="text" id= "esupplier" name="esupplier" class="form-control input-sm" required="" value="<?= $data->e_supplier_name;?>" readonly>
                            <input type="hidden" id= "isupplier" name="isupplier" class="form-control input-sm" required="" value="<?= $data->i_supplier;?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id= "isj" name="isj" class="form-control input-sm" readonly required="" value="<?= $data->i_sj_supplier;?>" maxlength="20">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id= "dsj" name="dsj" class="form-control input-sm date" required="" value="<?= $data->d_sj;?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id= "iop" name="iop" class="form-control input-sm" required="" value="<?= $data->i_op;?>" readonly>
                            <input type="hidden" id= "idop" name="idop" class="form-control input-sm" required="" value="<?= $data->id;?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id= "dop" name="dop" class="form-control input-sm" required="" value="<?= $data->d_op;?>" readonly>
                        </div>
                    </div> 
                    <div class="form-group row">
                        <label class="col-sm-8">Keterangan</label>
                        <label class="col-md-2">Nomor PP</label> 
                        <label class="col-md-2">Tanggal PP</label>
                        <div class="col-sm-8">
                            <textarea class="form-control input-sm" readonly name="remark"><?= $data->e_remark;?></textarea>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id= "ipp" name="ipp" class="form-control input-sm" required="" value="<?= $data->i_pp;?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id= "dpp" name="dpp" class="form-control input-sm" required="" value="<?= $data->d_pp;?>" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder."','".$data->id;?>','1','<?= $dfrom."','".$dto;?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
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
                        <th rowspan="2" class="text-center" style="width: 3%;">No</th>
                        <!-- <th class="text-center" style="width: 12%;">Gudang</th> -->
                        <th rowspan="2" style="width: 10%;">Kode</th>
                        <th rowspan="2" style="width: 25%;">Nama Barang</th>
                        <!-- <th class="text-center" style="width: 10%;">Jml Eks</th>
                        <th class="text-center" style="width: 10%;">Sat Eks</th> -->
                        <th rowspan="2" class="text-right" style="width: 10%;">Jml OP</th>
                        <th rowspan="2" class="text-right" style="width: 10%;">Masuk</th>
                        <th rowspan="2" class="text-right" style="width: 10%;">Toleransi</th>
                        <th colspan="4" class="text-center" style="width: 10%;">Total (Masuk + Toleransi)</th>
                        <th rowspan="2">Barcode</th>
                        <th rowspan="2">Keterangan</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="width: 5%;">Qty</th>
                        <th class="text-center" style="width: 5%;">Satuan</th>
                        <th class="text-center" style="width: 5%;">Qty
                            <a href="javascript:void(0)"
                                class="text-primary ms-1"
                                data-toggle="popover"
                                data-trigger="hover"
                                data-placement="top"
                                data-html="true"
                                data-content="Estimasi Hasil Konversi Mengacu Pada Table Konversi Satuan Di Master Material">
                                <i class="fa fa-info-circle text-white ml-1"></i>
                            </a>
                        </th>
                        <th class="text-center" style="width: 5%;">Pemakaian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++;?>

                            <?php 
                            /** tampilkan nilai estimasi konversi */
                            $n_total = $row->n_quantity + $row->toleransi;
                            $n_total_konversi = 0;
                            
                            if ($row->e_operator == '/') {
                                $n_total_konversi = $n_total * $row->n_faktor;
                            } else {
                                $n_total_konversi = $n_total / $row->n_faktor;
                            }

                            ?>

                            <tr>
                                <td class="text-center"><spanx id="snum<?=$i;?>"><?= $i;?></spanx></td>
                                <td>
                                    <?= $row->i_material;?>
                                    <input readonly="" type="hidden" name="imaterial[]" id="imaterial<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_material; ?>">
                                </td>
                                <td><?= htmlentities($row->e_material_name);?></td>
                                <td hidden="true">
                                    <input type="text" id="nquantityeks<?=$i;?>" class="form-control text-right input-sm" autocomplete="off" name="nquantityeks[]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity_eks;?>" onkeyup="angkahungkul(this);">
                                </td>
                                <td hidden="true">
                                    <select id="isatuaneks<?=$i;?>" name="isatuaneks[]" class="form-control select2" data-placeholder="Pilih Satuan Sup">
                                        <option value="">Pilih Satuan</option>
                                        <?php if ($satuan) {
                                            foreach ($satuan as $key) {?>
                                                <option value="<?= $key->i_satuan_code;?>" <?php if ($key->i_satuan_code==$row->i_satuan_code_eks) {?> selected <?php } ?>><?= $key->e_satuan_name;?></option>
                                            <?php }
                                        }?>
                                    </select>
                                </td>

                                <td class="text-right"><?= $row->qty_op;?></td>
                                <td class="text-right">
                                    <?= $row->n_quantity;?>
                                    <input type="hidden" value="<?= $row->n_quantity;?>" id="nquantity<?=$i;?>" name="nquantity[]"/>
                                    <input type="hidden" value="<?= $row->maximum;?>" id="nsisa<?=$i;?>" name="nsisa[]"/>
                                    <input type="hidden" value="<?= $row->i_satuan_code;?>" id="isatuan<?=$i;?>" name="isatuan[]"/>
                                </td>
                                <td class="text-right"><?= $row->toleransi;?></td>
                                <td class="text-right" id="total"><?= number_format($n_total, 2) ?></td>
                                <td><?= $row->e_satuan_name;?></td>
                                <td class="text-right"><?= number_format($n_total_konversi, 2); ?></td>
                                <td><?= $row->e_satuan_produksi ?></td>
                                <td>
                                    <input type="hidden" value="<?= $row->f_barcode_roll; ?>" id="cek_barcode<?= $i; ?>" readonly>
                                    <?php if ($row->f_barcode_roll == 't') { ?>
                                        <a href="#" class="btn-generate btn btn-info p-2" data-row-i_material="<?= $row->i_material ?>">
                                            <i class="ti-layout-grid2"> Barcode</i>
                                        </a>
                                    <?php } ?>
                                </td>
                                <td><?= $row->e_remark;?></td>
                            </tr>
                    <?php } 
                }?>
                <input type="hidden" name="jml" id="jml" value ="<?= $i;?>">
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- Modal -->
<div class="modal" id="modalGenerateBarcode" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Generate Barcode</b></h4>
            </div>
            <div class="modal-body">
                <table id="tableGenerate" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Satuan Per 1 Barcode</th>
                            <th width="13%">QTY<br>BTB</th>
                            <th width="13%">Satuan<br>BTB</th>
                            <th width="13%">QTY<br>Produksi</th>
                            <th width="13%">Satuan<br>Produksi</th>
                            <th width="15%">Kode Barcode</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-right" style="font-weight: bold;">Total : </td>
                            <td colspan="7" class="text-left" style="font-weight: bold;" id="hitungtotal">0</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-right" style="font-weight: bold;">Sisa : </td>
                            <td colspan="7" class="text-left" style="font-weight: bold;" id="hitungsisa">0</td>
                        </tr>
                    </tfoot>
                </table>
                <input type="hidden" name="jml_barcode" id="jml_barcode" value="0">
                <input type="hidden" id="modal_i_material" value="">

                <input type="hidden" id="modal_i_satuan_btb" value="">
                <input type="hidden" id="modal_e_satuan_btb" value="">

                <input type="hidden" id="modal_i_satuan_produksi" value="">
                <input type="hidden" id="modal_e_satuan_produksi" value="">
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function () {
        $('.select2').select2({
            width : '100%',
        });
        fixedtable($('.table'));
        popover();
    });

    /* $('#approve').click(function(event) {
        ada = false;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (parseInt($('#nquantity'+i).val()) > parseInt($('#nsisa'+i).val())) {
                swal('Jml tidak boleh lebih dari sisa op + toleransi = '+ $('#nsisa'+i).val());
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
    }); */

    const btn = document.querySelector('#approve');
    const id = document.querySelector('#id').value;
    const folder = '<?= $folder; ?>';
    const dfrom = '<?= $dfrom; ?>';
    const dto = '<?= $dto; ?>';
    btn.addEventListener('click', function(event) {
        $.ajax({
            url: `${base_url}${folder}/cform/approve_validation/`,
            type: "POST", // type of action POST || GET
            dataType: 'json', // data type
            data: {
                id: id,
            }, // post data || get data
            success: function(data) {
                /** Jika Qty OP Melebihi PP */
                if (data['sisa'] == 1) {
                    swal("Maaf", "Qty BTB Dengan Kode Material" + data['material']  + " melebihi Sisa OP :(", "error");
                    return false;
                } else if (data['sisa'] == 2) {
                    swal("Maaf", "Jumlah Qty BTB Barcode Dengan Kode Material " + data['material'] + " Tidak Sesuai Dengan Qty OP", "error");
                    return false;
                } else {
                    statuschange(folder, id, '6', dfrom, dto);
                }
                // console.log(data);
            },
            error: function(err) {
                console.log(err);
                // swal("Maaf", "Data gagal diapprove :(", "error");
            }
        });
    });

    var dataBarcodeMaterialModal = {};
    $('.btn-generate').click(function() {

        // VALIDASI KOLOM HEADER HANYA I SJ, KARENA YANG LAIN SUDAH OTOMATIS TERISI KETIKA MASUK HALAMAN
        // DAN KETERANGAN ATAU E_REMARK TIDAK WAJIB DI ISI
        var isj = $("#isj").val();
        if (isj == '') {
            swal("Maaf :(", "Lengkapi Form Header Terlebih Dahulu.", "error");
            return false;
        }

        // MENDAPATKAN ID BARIS YANG DI KLIK
        var barisItem = $(this).closest('tr');
        var total = barisItem.find('[id="total"]').text();
        var eoperator = barisItem.find('[name="eoperator[]"]').val();
        var nfaktor = barisItem.find('[name="nfaktor[]"]').val();
        
        console.log(total);
        if (total == 0 || total == '0') {
            swal("Maaf :(", "Total Masuk dan Toleransi Harus Memiliki Nilai.", "error");
            return false;
        }

        // AMBIL VALUE HIDDEN DAN SET KE MODAL BUAT DEFAULT
        var i_satuan_btb = barisItem.find('[name="i_satuan_btb[]"]').val();
        $('#modal_i_satuan_btb').val(i_satuan_btb);
        
        var e_satuan_btb = barisItem.find('[name="e_satuan_btb[]"]').val();
        $('#modal_e_satuan_btb').val(e_satuan_btb);
        
        var i_satuan_produksi = barisItem.find('[name="i_satuan_produksi[]"]').val();
        $('#modal_i_satuan_produksi').val(i_satuan_produksi);

        var e_satuan_produksi = barisItem.find('[name="e_satuan_produksi[]"]').val();
        $('#modal_e_satuan_produksi').val(e_satuan_produksi);
        // END AMBIL VALUE HIDDEN DAN SET KE MODAL BUAT DEFAULT

        var i_material = $(this).data('row-i_material');
        $('#modal_i_material').val(i_material);

        // SELECT2 PILIH SATUAN DI ALAT BANTU MODAL
        $(`#i_satuan_barcode_modal`).select2({
            placeholder: 'Pilih Satuan',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_satuan'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });

        // KOSONGKAN TABLE MODAL
        $('#tableGenerate tbody').empty();

        renderBarcodeRows(i_material);
        
        $('#modalGenerateBarcode').modal('show');
    });

    function renderBarcodeRows(i_material) {
        let dataRows = dataBarcodeMaterialModal[i_material];
        $('#jml_barcode').val(dataRows.length);
        
        let i = 0;
        dataRows.forEach((row, idx) => {
            let no = idx + 1;
            let newRow = $('<tr id="tr' + no + '">');

            i++;

            let qty_produksi = round(row.qty_produksi, 3);
            var cols = "";
            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>${row.i_satuan_text||row.i_satuan_barcode}</td>`;
            cols += `<td>${row.qty_btb || ''}<input class="form-control input-sm" type="hidden" id="qty_btb_barcode${i}" value="${row.qty_btb || ''}"></td>`;
            cols += `<td>${row.e_satuan_btb_barcode || ''}</td>`;
            cols += `<td>${qty_produksi}</td>`;
            cols += `<td>${row.e_satuan_produksi_barcode || ''}</td>`;
            cols += `<td>${row.kode_barcode || ''}</td>`;

            newRow.append(cols);
            $("#tableGenerate").append(newRow);

            hitungtotal();
        });
    }

    function hitungtotal() {
        let sum = 0;
        $('#tableGenerate tbody tr').each(function() {
            let val = parseInt($(this).find('[id^="qty_btb_barcode"]').val()) || 0;
            sum += val;
        });
        $('#hitungtotal').text(sum);

        // ambil i_material dari modal (hidden input)
        let i_material = $('#modal_i_material').val();

        // cari row asal dari tabledatax
        let sourceRow = $("#tabledatax").find(`input[name='imaterial[]'][value='${i_material}']`).closest("tr");

        // total masuk + toleransi ambil dari kolom total item
        let totalmasuktoleransi = parseInt(sourceRow.find('[id^="total"]').text()) || 0;
        
        let sisa = parseInt(totalmasuktoleransi) - sum;
        $('#hitungsisa').text(sisa);
    }

    function round(num, dec) {
        return Math.round(num * Math.pow(10, dec)) / Math.pow(10, dec);
    }
</script>

<?php foreach ($detail as $row) { 
    $barcodeArray = $row->barcode ? json_decode($row->barcode) : []; 
?>
    <script>
        if (!dataBarcodeMaterialModal["<?= $row->i_material ?>"]) {
            dataBarcodeMaterialModal["<?= $row->i_material ?>"] = [];
        }
        dataBarcodeMaterialModal["<?= $row->i_material ?>"] = <?= json_encode($barcodeArray) ?>;

        console.log(dataBarcodeMaterialModal);
    </script>
<?php } ?>
