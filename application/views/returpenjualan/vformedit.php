<style>
    .mw-8 {
        min-width: 8rem;
    }
    .xw-16 {
        max-width: 16rem;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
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
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row):?>
                                            <option value="<?= $row->i_bagian;?>" <?php if ($row->i_bagian == $data->i_bagian) {?> selected <?php } ?>>
                                                <?= $row->e_bagian_name;?>
                                            </option>
                                        <?php endforeach; 
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->i_bagian;?>">
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id;?>">
                                    <input type="hidden" name="idocumentold" id="ireturold" value="<?= $data->i_document;?>">
                                    <input type="text" name="idocument" required="" id="iretur" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number;?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document;?>" aria-label="Text input with dropdown button">
                                    <?php /*
                                    <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span>
                                    */ ?>
                                </div>
                                <?php /*
                                <span class="notekode">Format : (<?= $number;?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                */ ?>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= $data->d_document;?>">
                            </div>
                            <div class="col-sm-3">
                                <select name="iarea" id="iarea" class="form-control select2" required="">
                                    <option value="<?= $data->id_area;?>"><?= $data->e_area.' ('.$data->i_area.')';?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="icustomer" id="icustomer" class="form-control select2" required="">
                                    <option value="<?= $data->id_customer;?>"><?= $data->e_customer_name.' ('.$data->i_customer.')';?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2">Sales</label>
                            <label class="col-md-2">Periode Nota</label>
                            <label class="col-md-2">Nota Referensi</label>
                            <label class="col-md-3">Alasan Retur</label>
                            <label class="col-md-3">Keterangan</label>   
                            <div class="col-sm-2">
                                <select name="isales" id="isales" class="form-control select2" required="">
                                    <option value="<?= $data->id_sales;?>"><?= $data->e_sales.' ('.$data->i_sales.')';?></option>
                                </select>
                            </div>                        
                            <div class="col-sm-2">
                                <input type="text" id="periode" name="periode" class="form-control input-sm" readonly value="<?= date("m-Y"); ?>">
                            </div>
                            <div class="col-sm-2">
                                <select name="ireferensi" id="ireferensi" multiple="multiple" class="form-control select2" required="" disabled>
                                    <?php if ($referensi) {
                                        foreach ($referensi as $key) {?>
                                            <option value="<?= $key->id;?>" selected><?= $key->i_document.' / '.$key->d_document;?></option>
                                        <?php }
                                    }?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="ialasan" id="ialasan" class="form-control select2" required="" data-placeholder="Pilih Alasan Retur!">
                                    <option value=""></option>
                                    <?php if ($retur) {
                                        foreach ($retur as $row):?>
                                            <option value="<?= $row->id;?>" <?php if ($row->id == $data->id_alasan_retur) {?> selected <?php } ?>>
                                                <?= $row->e_alasan_name;?>
                                            </option>
                                        <?php endforeach; 
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark;?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') {?>
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save" ></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom."/".$dto;?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <?php if ($data->i_status == '1') {?>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                <?php }elseif($data->i_status=='2') {?>
                                    <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="col-sm-12">
                                <span class="notekode"><b>Note : </b></span><br>
                                <span class="notekode">* Periode Nota Berfungsi Untuk Memfilter Nota Yang Akan Diretur.</span><br>
                                <span class="notekode">* Harga barang jadi yang digunakan adalah harga exclude.</span><br>
                                <span class="notekode">* Hanya yang Qty Retur nya lebih dari 0 yang akan tersimpan.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0; if ($datadetail) {?>
    <div class="white-box" id="detail">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                        <th class="text-center" width="3%">No</th>
                            <th class="text-center" width="30%;">Barang</th>
                            <th class="text-center" width="10%;">Qty</th>
                            <th class="text-center" width="10%;">Retur</th>
                            <th class="text-center" width="15%;">Harga</th>
                            <th class="text-center" width="15%;">Disc 123 (%)</th>
                            <!-- <th class="text-center">Disc (Rp.)</th> -->
                            <th class="text-center">Total</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0; $group = ""; foreach ($datadetail as $key) {
                            $no++;
                            if ($group=="") {?>
                                <tr class='hejo row-header' key="<?= $key->id_referensi;?>">
                                    <td colspan="8">Nomor Nota : <b><?= $key->i_document;?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Nota : <b><?= $key->d_document;?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Nomor SJ : <b><?= $key->i_sj;?></b></td>
                                    <td>
                                        <button type="button" title="Tambah Item" onclick="addRow(<?= $key->id_referensi ?>)" class="btn btn-sm btn-circle btn-info ibtnAdd"><i class="ti-plus"></i></button>
                                    </td>
                                </tr>
                            <?php }else{
                                if($group!=$key->id_referensi.$key->id_document){?>
                                <tr class='hejo row-header' key="<?= $key->id_referensi;?>">
                                    <td colspan="8">Nomor Nota : <b><?= $key->i_document;?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Nota : <b><?= $key->d_document;?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Nomor SJ : <b><?= $key->i_sj;?></b></td>
                                    <td>
                                        <button type="button" title="Tambah Item" onclick="addRow(<?= $key->id_referensi ?>)" class="btn btn-sm btn-circle btn-info ibtnAdd"><i class="ti-plus"></i></button>
                                    </td>
                                </tr>
                                <?php $no = 1; }

                            }
                            $group = $key->id_referensi.$key->id_document;
                            ?>
                            <tr class="row-body" key="<?= $key->id_referensi;?>">
                                <td class="text-center"><?= $no;?></td>
                                <td>
                                    <select data-nourut="<?=$i;?>" id="idproduct<?=$i;?>" class="form-control select2 input-sm mw-8 xw-16" name="idproduct<?=$i;?>" style="width:100%">
                                        <option value="<?= $key->id_product;?>"><?= $key->i_product;?> - <?= $key->e_product;?></option>
                                    </select>
                                    <input name="iddocument<?=$i;?>" type="hidden" value="<?= $key->id_referensi;?>" readonly>
                                    <input name="iddocumentdetail<?=$i;?>" type="hidden" value="<?= $key->id_referensi_detail;?>" readonly>
                                </td>
                                <td><input type="text" id="nquantitysisa<?=$i;?>" class="form-control text-right input-sm" value="<?= $key->n_quantity_sisa_reff;?>" readonly></td>
                                <td><input type="text" id="nquantity<?=$i;?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?=$i;?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity;?>" onkeyup="angkahungkul(this); cekqty(<?=$i;?>); hitungtotal();"></td>
                                <td><input type="text" readonly class="form-control input-sm text-right" name="vharga<?=$i;?>" id="vharga<?=$i;?>" value="<?= $key->v_price;?>"/></td>
                                <td>
                                    <div class="row">
                                        <div class="col-sm-4 pudding">
                                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%1" name="ndisc1<?=$i;?>" id="ndisc1<?=$i;?>" value="<?= $key->n_diskon1;?>"/>
                                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1<?=$i;?>" id="vdisc1<?=$i;?>" value="<?= $key->v_diskon1;?>"/>
                                        </div>
                                        <div class="col-sm-4 pudding">
                                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%2" name="ndisc2<?=$i;?>" id="ndisc2<?=$i;?>" value="<?= $key->n_diskon2;?>"/>
                                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2<?=$i;?>" id="vdisc2<?=$i;?>" value="<?= $key->v_diskon2;?>"/>
                                        </div>
                                        <div class="col-sm-4 pudding">
                                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%3" name="ndisc3<?=$i;?>" id="ndisc3<?=$i;?>" value="<?= $key->n_diskon3;?>"/>
                                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3<?=$i;?>" id="vdisc3<?=$i;?>" value="<?= $key->v_diskon3;?>"/>
                                            <input type="hidden" readonly class="form-control input-sm text-right" name="nppn<?=$i;?>" id="nppn<?=$i;?>" value="<?= $key->n_ppn;?>"/>
                                        </div>
                                    </div>
                                </td>
                                <td hidden><input type="text" readonly class="form-control input-sm text-right" name="vdiscount<?=$i;?>" id="vdiscount<?=$i;?>" value="<?= $key->v_diskon_tambahan;?>"/></td>
                                <td><input type="text" readonly class="form-control input-sm text-right mw-8" name="vtotal<?=$i;?>" id="vtotal<?=$i;?>" value="<?= $key->v_total;?>"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon<?=$i;?>" id="vtotaldiskon<?=$i;?>" value="<?= $key->v_diskon_total;?>"/></td>
                                <td><input type="text" class="form-control input-sm" name="eremark<?=$i;?>" id="eremark<?=$i;?>" value="<?= $key->e_remark;?>" placeholder="Jika Ada!"/></td>
                                <td>
                                    <button type="button" onclick="" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php $i++; } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-right" colspan="6">Total :</td>
                            <td><input type="text" id="nkotor" name="nkotor" class="form-control input-sm text-right" value="0" readonly></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="6">Diskon :</td>
                            <td><input type="text" id="ndiskontotal" name="ndiskontotal" class="form-control input-sm text-right" readonly value="0"></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="6">DPP :</td>
                            <td><input type="text" id="vdpp" name="vdpp" class="form-control input-sm text-right" value="0" readonly></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                            <td class="text-right" colspan="6">PPN :</td>
                            <td><input type="text" id="vppn" name="vppn" class="form-control input-sm text-right" value="0" readonly></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="6">Grand Total :</td>
                            <td><input type="text" id="nbersih" name="nbersih" class="form-control input-sm text-right" value="0" readonly></td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
<?php }else{ ?>
    <div class="white-box">
        <div class="card card-outline-danger text-center text-dark">
            <div class="card-block">
                <footer>
                    <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                </footer>
            </div>
        </div>
    </div>
<?php } ?>
<input type="hidden" name="jml" id="jml" value ="<?= $i;?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>

    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/    
    $(document).ready(function () {
        /*----------  Load Form Validation  ----------*/        
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        // $('#iretur').mask('SSS-0000-000000S');        
        $('.select2').select2();
        hitungtotal();
        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date',0, null, <?= date_closing($folder) ?>);
        $("#periode").datepicker( {
            clearBtn: true,
            language: "id",
            locale: "id",
            autoclose: true,
            todayHighlight: true,
            todayBtn: "linked",
            format: "mm-yyyy",
            startView: "months", 
            minViewMode: "months"
        });

        /*----------  Cari Area  ----------*/        
        $('#iarea').select2({
            placeholder: 'Cari Area, Kode / Nama',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/area'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#icustomer").val('');
            $("#icustomer").html('');
            $("#isales").val('');
            $("#isales").html('');
            $("#ireferensi").val('');
            $("#ireferensi").html('');
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Pelanggan  ----------*/        
        $('#icustomer').select2({
            placeholder: 'Cari Customer, Kode / Nama',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/customer'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        iarea : $('#iarea').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#isales").val('');
            $("#isales").html('');
            $("#ireferensi").val('');
            $("#ireferensi").html('');
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Pelanggan  ----------*/        
        $('#isales').select2({
            placeholder: 'Cari Sales, Kode / Nama',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/sales'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        ddocument : $('#ddocument').val(),
                        iarea : $('#iarea').val(),
                        icustomer : $('#icustomer').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#ireferensi").val('');
            $("#ireferensi").html('');
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
        });

        /*----------  Cari Pelanggan  ----------*/        
        $('#ireferensi').select2({
            placeholder: 'Cari Nota Referensi',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/referensi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        icustomer : $('#icustomer').val(),
                        periode   : $('#periode').val(),
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $("#tabledatay > tbody").remove();
            $("#jml").val(0);
            $.ajax({
                type: "post",
                data: {
                    'idnota' : $(this).val(),
                },
                url: '<?= base_url($folder.'/cform/getdetailref'); ?>',
                dataType: "json",
                success: function (data) {
                    if (data['detail']!=null) {
                        $('#jml').val(data['detail'].length);
                        var group = '';
                        var no    = 0;
                        for (let i = 0; i < data['detail'].length; i++) {
                            no++;
                            var newRiw = $("<tr class='hejo'>");
                            var newRow = $("<tr>");
                            var cols   = "";
                            var cils   = "";
                            if (group=="") {
                                cils += `<td colspan="10">Nomor Nota : <b>${data['detail'][i]['i_document']}</b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Nota : <b>${data['detail'][i]['d_document']}</b>&nbsp;&nbsp;-&nbsp;&nbsp; Nomor SJ : <b>${data['detail'][i]['i_sj']}</b></td>`;
                            }else{
                                if(group!=data['detail'][i]['id_document']+data['detail'][i]['id_document']){
                                    cils += `<td colspan="10">Nomor Nota : <b>${data['detail'][i]['i_document']}</b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Nota : <b>${data['detail'][i]['d_document']}</b>&nbsp;&nbsp;-&nbsp;&nbsp; Nomor SJ : <b>${data['detail'][i]['i_sj']}</b></td>`;
                                    no = 1; 
                                }

                            }
                            newRiw.append(cils);
                            $("#tabledatay").append(newRiw);
                            group = data['detail'][i]['id_document']+data['detail'][i]['id_document'];
                            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
                            cols += `<td>
                            <select data-nourut="${i}" id="idproduct${i}" class="form-control select2 input-sm" name="idproduct${i}">
                            <option value="${data['detail'][i]['id_product']}">${data['detail'][i]['i_product']} - ${data['detail'][i]['e_product']}</option>
                            </select>
                            <input name="iddocument${i}" type="hidden" value="${data['detail'][i]['id_document']}" readonly>
                            <input name="iddocumentdetail${i}" type="hidden" value="${data['detail'][i]['id']}" readonly>
                            </td>`;
                            cols += `<td><input type="text" id="nquantitysisa${i}" class="form-control text-right input-sm" value="${data['detail'][i]['n_quantity']}" readonly></td>`;
                            cols += `<td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); cekqty(${i}); hitungtotal();"></td>`;
                            cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vharga${i}" id="vharga${i}" value="${data['detail'][i]['v_price']}"/></td>`;
                            cols += `<td>
                            <div class="row">
                            <div class="col-sm-4 pudding">
                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%1" name="ndisc1${i}" id="ndisc1${i}" value="${data['detail'][i]['n_diskon1']}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1${i}" id="vdisc1${i}"/>
                            </div>
                            <div class="col-sm-4 pudding">
                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%2" name="ndisc2${i}" id="ndisc2${i}" value="${data['detail'][i]['n_diskon2']}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2${i}" id="vdisc2${i}"/>
                            </div>
                            <div class="col-sm-4 pudding">
                            <input type="text" readonly class="form-control input-sm text-right" placeholder="%3" name="ndisc3${i}" id="ndisc3${i}" value="${data['detail'][i]['n_diskon3']}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3${i}" id="vdisc3${i}"/>
                            <input type="hidden" readonly class="form-control input-sm text-right" name="nppn${i}" id="nppn${i}" value="${data['detail'][i]['n_ppn']}"/>
                            </div>
                            </div>
                            </td>`;
                            cols += `<td hidden><input type="text" readonly class="form-control input-sm text-right" name="vdiscount${i}" id="vdiscount${i}" value="${data['detail'][i]['v_diskon_tambahan']}"/></td>`;
                            cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vtotal${i}" id="vtotal${i}" value="0"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon${i}" id="vtotaldiskon${i}" value="0"/></td>`;
                            cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/></td>`;
                            newRow.append(cols);
                            $("#tabledatay").append(newRow);
                            $('#idproduct'+i).select2();
                        }
                        hitungtotal();
                    }
                },
                error: function () {
                    swal('Error :)');
                }
            });
        });
    });

    /*----------  CEK QTY  ----------*/
    function cekqty(i) {
        if (parseInt($('#nquantity'+i).val()) > parseInt($('#nquantitysisa'+i).val())) {
            swal('Maaf :(','Qty Retur Tidak Boleh Lebih Besar Dari Qty = '+$('#nquantitysisa'+i).val()+'!','error');
            $('#nquantity'+i).val($('#nquantitysisa'+i).val());
            hitungtotal();
        }
    }
    

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/    
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/    
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#iretur').val($('#ireturold').val());
        }else{
            $.ajax({
                type: "post",
                data: {
                    'tgl' : $('#ddocument').val(),
                    'ibagian' : $('#ibagian').val(),
                },
                url: '<?= base_url($folder.'/cform/number'); ?>',
                dataType: "json",
                success: function (data) {
                    $('#iretur').val(data);
                },
                error: function () {
                    swal('Error :)');
                }
            });
        }
    }   

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'2','<?= $dfrom."','".$dto;?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'1','<?= $dfrom."','".$dto;?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder;?>',$('#id').val(),'5','<?= $dfrom."','".$dto;?>');
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/    
    $('#ceklis').click(function(event) {
        if($('#ceklis').is(':checked')){
            $("#iretur").attr("readonly", false);
        }else{
            $("#iretur").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/    
    $( "#iretur" ).keyup(function() {
        return false;
        $.ajax({
            type: "post",
            data: {
                'kode' : $(this).val(),
                'ibagian' : $('#ibagian').val(),
            },
            url: '<?= base_url($folder.'/cform/cekkode'); ?>',
            dataType: "json",
            success: function (data) {
                if (data==1 && ($('#iretur').val() != $('#ireturold').val())) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                }else{
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function () {
                swal('Error :)');
            }
        });
    });

    /*----------  HITUNG NILAI  ----------*/
    function hitungtotal(){
        var total    = 0;
        var totaldis = 0;
        var vjumlah  = 0;
        var dpp      = 0;
        var ppn      = 0;
        var grand    = 0;
        for (var i = 0; i <= $('#jml').val(); i++) {
            if(typeof $('#idproduct'+i).val() != 'undefined'){
                if (!isNaN(parseFloat($('#nquantity'+i).val()))){
                    var qty = parseFloat($('#nquantity'+i).val());
                }else{
                    var qty = 0;
                }
                var jumlah = Math.round(formatulang($('#vharga'+i).val()) * qty);
                var disc1  = formatulang($('#ndisc1'+i).val());
                var disc2  = formatulang($('#ndisc2'+i).val());
                var disc3  = formatulang($('#ndisc3'+i).val());
                var nppn   = formatulang($('#nppn'+i).val());
                if (!isNaN(parseFloat($('#vdiscount'+i).val()))){
                    var disc4 = formatulang($('#vdiscount'+i).val());
                }else{
                    var disc4 = 0;
                }
                var ndisc1 = Math.round(jumlah * (disc1/100));
                var ndisc2 = Math.round((jumlah - ndisc1) * (disc2/100));
                var ndisc3 = Math.round((jumlah - ndisc1 - ndisc2) * (disc3/100));

                var vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseFloat(disc4));
                var vtotal  = jumlah - vtotaldis;

                $('#vdisc1'+i).val(ndisc1);
                $('#vdisc2'+i).val(ndisc2);
                $('#vdisc3'+i).val(ndisc3);
                $('#vtotaldiskon'+i).val(formatcemua(vtotaldis));
                $('#vtotal'+i).val(formatcemua(jumlah));
                totaldis += vtotaldis;
                vjumlah += jumlah;
                dpp += vtotal;
                ppn += Math.round(vtotal * (nppn/100));
            }
        }
        $('#nkotor').val(formatcemua(vjumlah));        
        $('#ndiskontotal').val(formatcemua(totaldis));

        /* dpp     = vjumlah - totaldis;
        ppn     = dpp * 0.1; */
        $('#vdpp').val(formatcemua(dpp));
        $('#vppn').val(formatcemua(ppn));
        
        grand   = dpp + ppn;
        $('#nbersih').val(formatcemua(grand));
    }

    /*----------  VALIDASI UPDATE DATA  ----------*/    
    $( "#submit" ).click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            if ($('#jml').val()==0) {
                swal('Isi item minimal 1!');
                return false;
            }else{
                var qty = 0;
                $("#tabledatay tbody tr td .inputitem").each(function() {
                    qty += parseInt($(this).val());
                });
                $("#tabledatay tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val()=='' || $(this).val()==null) {
                            swal('Barang tidak boleh kosong!');
                            ada = true;
                        }
                    });
                });
                if (parseInt(qty)==0) {
                    swal('Maaf','Total Qty Retur Tidak Boleh 0!','error');
                    return false;
                }
                if (!ada) {
                    swal({   
                        title: "Update Data Ini?",   
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",   
                        showCancelButton: true,   
                        confirmButtonColor: "#DD6B55",   
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Update!",   
                        closeOnConfirm: false 
                    }, function(){
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder.'/cform/update/'); ?>',
                            dataType: "json",
                            success: function (data) {
                                if (data.sukses==true) {
                                    swal("Sukses!", "No Dokumen : "+data.kode+", Berhasil Diupdate :)", "success"); 
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                }else if (data.sukses=='ada') {
                                    swal("Maaf :(", "No Dokumen : "+data.kode+", Sudah Ada :(", "error");   
                                }else{
                                    swal("Maaf :(", "No Dokumen : "+data.kode+", Gagal Diupdate :(", "error"); 
                                }
                            },
                            error: function () {
                                swal("Maaf", "Data Gagal Diupdate :(", "error");
                            }
                        });
                    });
                }else{
                    return false;
                }
            }
        }
        return false;     
    })

    $(document).on('click', '.ibtnDel', function(e) {
        const rowBodyID = $(this).closest('tr').attr('key');
        if (rowBodyID) {
            $(this).closest('tr').remove();
            reindex(rowBodyID)
        }
        return false;
    })

    /** iterasi terus naik */
    let I = <?= $i ?>;
    
    function addRow(idRef) {
        I += 1;

        let html = `<tr class="row-body" key="${idRef}">
                        <td class="text-center"></td>
                        <td>
                            <select data-nourut="${I}" id="idproduct${I}" class="form-control select2 input-sm" name="idproduct${I}">
                                <option></option>
                            </select>
                            <input name="iddocument${I}" id="iddocument${I}" type="hidden" value="" readonly>
                            <input name="iddocumentdetail${I}" id="iddocumentdetail${I}" type="hidden" value="" readonly>
                        </td>
                        <td><input type="text" id="nquantitysisa${I}" class="form-control text-right input-sm" value="" readonly></td>
                        <td><input type="text" id="nquantity${I}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${I}" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="" onkeyup="angkahungkul(this); cekqty(${I}); hitungtotal();"></td>
                        <td><input type="text" readonly class="form-control input-sm text-right" name="vharga${I}" id="vharga${I}" value=""/></td>
                        <td>
                            <div class="row">
                                <div class="col-sm-4 pudding">
                                    <input type="text" readonly class="form-control input-sm text-right" placeholder="%1" name="ndisc1${I}" id="ndisc1${I}" value=""/>
                                    <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1${I}" id="vdisc1${I}" value=""/>
                                </div>
                                <div class="col-sm-4 pudding">
                                    <input type="text" readonly class="form-control input-sm text-right" placeholder="%2" name="ndisc2${I}" id="ndisc2${I}" value=""/>
                                    <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2${I}" id="vdisc2${I}" value=""/>
                                </div>
                                <div class="col-sm-4 pudding">
                                    <input type="text" readonly class="form-control input-sm text-right" placeholder="%3" name="ndisc3${I}" id="ndisc3${I}" value=""/>
                                    <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3${I}" id="vdisc3${I}" value=""/>
                                    <input type="hidden" readonly class="form-control input-sm text-right" name="nppn${I}" id="nppn${I}" value=""/>
                                </div>
                            </div>
                        </td>
                        <td hidden><input type="text" readonly class="form-control input-sm text-right" name="vdiscount${I}" id="vdiscount${I}" value=""/></td>
                        <td><input type="text" readonly class="form-control input-sm text-right mw-8" name="vtotal${I}" id="vtotal${I}" value="0"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon${I}" id="vtotaldiskon${I}" value=""/></td>
                        <td><input type="text" class="form-control input-sm" name="eremark${I}" id="eremark${I}" value="" placeholder="Jika Ada!"/></td>
                        <td>
                            <button type="button" onclick="" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                        </td>
                    </tr>`;

        /** check row body */
        if ($(`#tabledatay tbody tr.row-body[key="${idRef}"]`).length >= 1) {
            /** insert after row body */
            $(`#tabledatay tbody tr.row-body[key="${idRef}"]`).last().after(html);
        } else {
            /** insert after row header */
            $(`#tabledatay tbody tr.row-header[key="${idRef}"]`).last().after(html);
        }


        reindex(idRef);
        $('#jml').val(I);

        /** init function */
        $(`#idproduct${I}`).select2({
            placeholder: 'Cari Product',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder.'/cform/get_list_item_nota'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                        id_nota: idRef
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        })
        .on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;         
            
            let isValid = true;
            /** validasi unik item */
            $(`#tabledatay tbody tr.row-body[key="${idRef}"]`).each(function() {
                const allProduct = $(this).children().find(`select[id*="idproduct"]`);
                allProduct.each(function() {
                    const value = $(this).val();
                    if (userdata?.id_product == value) {
                        isValid = false;
                    }
                })
            })

            if (!isValid) {
                $(`#idproduct${I}`).val('').trigger('change');
                swal('Produk sudah ada!');
                return false;
            }

            /** apply input */
            console.log(userdata);
            $(this).closest('tr').children().find('input[id*="iddocument"]').val(userdata?.id_document);
            $(this).closest('tr').children().find('input[id*="iddocumentdetail"]').val(userdata?.id);

            $(this).closest('tr').children().find('input[id*="nquantitysisa"]').val(userdata?.n_quantity);
            $(this).closest('tr').children().find('input[id*="vharga"]').val(userdata?.v_price);
            $(this).closest('tr').children().find('input[id*="ndisc1"]').val(userdata?.n_diskon1);
            $(this).closest('tr').children().find('input[id*="vdisc1"]').val(userdata?.v_diskon1);
            $(this).closest('tr').children().find('input[id*="ndisc2"]').val(userdata?.n_diskon2);
            $(this).closest('tr').children().find('input[id*="vdisc2"]').val(userdata?.v_diskon2);
            $(this).closest('tr').children().find('input[id*="ndisc3"]').val(userdata?.n_diskon3);
            $(this).closest('tr').children().find('input[id*="vdisc3"]').val(userdata?.v_diskon3);
            $(this).closest('tr').children().find('input[id*="nppn"]').val(userdata?.n_ppn);
            $(this).closest('tr').children().find('input[id*="vdiscount"]').val(userdata?.v_diskon_tambahan);
            $(this).closest('tr').children().find('input[id*="vtotaldiskon"]').val(userdata?.v_diskon_total);
            
            
        })

    }

    function reindex(idRef) {
        let number = 1;
        $(`#tabledatay tbody tr.row-body[key="${idRef}"]`).each(function() {
            $(this).find('td:first').text(number);
            number++;
        });
    }

    

</script>