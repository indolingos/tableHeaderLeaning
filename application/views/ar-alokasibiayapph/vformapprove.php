<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover
    {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover
    {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before
    {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover, .knobs, .layer
    {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button
    {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r, .button.r .layer
    {
        border-radius: 100px;
    }

    .button.b2
    {
        border-radius: 2px;
    }

    .checkbox
    {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs
    {
        z-index: 2;
    }

    .layer
    {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before, #button-10 .knobs:after, #button-10 .knobs span
    {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before
    {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after
    {
        content: 'Penjualan';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span
    {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked + .knobs span
    {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked + .knobs:before
    {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked + .knobs:after
    {
        color: #fff;
    }

    #button-10 .checkbox:checked ~ .layer
    {
        background-color: #fcebeb;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus mr-2"></i>  <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Tanggal Bukti Potong</label>
                            <label class="col-md-3">Jenis</label>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->i_alokasi ?>">
                                    <input type="hidden" name="i_alokasi_id_old" id="i_alokasi_id_old" value="<?= $data->i_alokasi_id ?>">
                                    <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian ?>">
                                    <input type="text" name="i_alokasi_id" id="i_alokasi_id" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $data->i_alokasi_id; ?>" value="<?= $data->i_alokasi_id ?>" maxlength="25" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="d_alokasi" name="d_alokasi" class="form-control input-sm date" required="" readonly value="<?= $data->d_alokasi; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="d_bukti_potong" name="d_bukti_potong" class="form-control input-sm date" required="" readonly value="<?= $data->d_bukti_potong; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <div class="toggle-button-cover">
                                  <div class="button-cover">
                                    <div class="button b2" id="button-10">
                                      <input type="checkbox" class="checkbox" name="f_jenis_alokasi" <?= $data->f_jenis_alokasi == 't' ? 'checked' : '' ?> id="f_jenis_alokasi" disabled>
                                      <div class="knobs">
                                        <span>Pembelian</span>
                                      </div>
                                      <div class="layer"></div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 label-supplier-customer">Supplier</label>
                            <label class="col-md-3">Nomor Bukti</label>
                            <label class="col-md-2">Jumlah Bukti Potong</label>
                            <label class="col-md-2">Jumlah Bayar
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                    class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover" 
                                    data-placement="bottom" 
                                    title="Total Jumlah Biaya PPh">
                                </i>
                            </label>
                            <label class="col-md-2">Sisa Bukti Potong 
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                    class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover" 
                                    data-placement="bottom" 
                                    title="Jumlah Bukti Potong - Jumlah Bayar">
                                </i>
                            </label>
                            <div class="col-sm-3">
                                <select name="id_supplier_customer" id="id_supplier_customer" class="form-control select2" required="" disabled>
                                    <option value="<?= $data->id_supplier_customer ?>" selected><?= $data->e_supplier_customer_name ?></option>
                                </select>
                                <input type="hidden" name="e_table_name" id="e_table_name" value="<?= $data->e_table_name ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="i_bukti" name="i_bukti" class="form-control input-sm" required="" value="<?= $data->i_bukti ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="v_bukti_potong" name="v_bukti_potong" class="form-control input-sm" required="" oninput="angkahungkul(this);reformat(this);hitung();" value="<?= number_format($data->v_bukti_potong) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="v_bayar" name="v_bayar" class="form-control input-sm" required="" readonly oninput="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_bayar) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="v_sisa" name="v_sisa" class="form-control input-sm" required="" readonly oninput="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_sisa) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto."/".$istatus;?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder."','".$id;?>','1','<?= $dfrom."','".$dto."','".$istatus;?>');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm"  onclick="statuschange('<?= $folder."','".$id;?>','4','<?= $dfrom."','".$dto."','".$istatus;?>');"> <i class="fa fa-times mr-2"></i>Reject</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder."','".$id;?>','6','<?= $dfrom."','".$dto."','".$istatus;?>');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="white-box" id="detail">
        <div class="col-sm-12">
            <h3 class="box-title m-b-0">Detail Nota</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%">No</th>
                            <th class="text-center" width="20%;">No Nota</th>
                            <th class="text-center" width="10%;">Tgl Nota</th>
                            <th class="text-center">Nilai Nota</th>
                            <th class="text-center">Biaya PPh
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                    class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover" 
                                    data-placement="bottom" 
                                    title="(Nota DPP*Tarif)/100">
                                </i>
                            </th>
                            <th class="text-center">Sisa Nota
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                    class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover" 
                                    data-placement="bottom" 
                                    title="Sisa Nota - Biaya PPh">
                                </i>
                            </th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($datadetail->result() as $key=>$row) { ?>
                            <tr class='tr<?= $key ?>'>
                                <td class="text-center no"><spanx id="snum<?= $key ?>"><?= $key+1 ?></spanx></td>
                                <td>
                                    <!-- <select data-nourut="<?= $key ?>" id="idnota<?= $key ?>" class="form-control input-sm" name="items[<?= $key ?>][idnota]" disabled><option value="<?= $row->id_nota ?>" selected><?= $row->i_document . ' - ' . $row->d_nota ?></option></select> -->
                                    <input type="text" class="form-control input-sm" id="i_document<?= $key ?>" name="items[<?= $key ?>][i_document]" data-nourut="<?= $key ?>" value="<?= $row->i_faktur_supplier ?>" readonly>
                                    <input type="hidden" name="items[<?= $key ?>][etablename]" id="etablename<?= $key ?>" value="<?= $row->e_table_name ?>"></td>
                                <td><input type="text" id="dnota<?= $key ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $key ?>][dnota]" readonly value="<?= $row->d_nota ?>"></td>
                                <td><input type="text" id="vnotanetto<?= $key ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $key ?>][vnotanetto]" readonly value="<?= number_format($row->v_jumlah) ?>"></td>
                                <td><input type="text" id="vbiayapph<?= $key ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $key ?>][vbiayapph]" readonly value="<?= number_format($row->v_biaya_pph,2) ?>"></td>
                                <td><input type="text" id="vnotasisa<?= $key ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $key ?>][vnotasisa]" readonly value="<?= number_format($row->v_sisa) ?>"></td>
                                <td><input type="text" class="form-control input-sm" name="items[<?= $key ?>][eremark]" id="eremark<?= $key ?>" placeholder="Jika Ada!" value="<?= $row->e_remark ?>" readonly/></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $key ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        popover();
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0,null, <?= date_closing($folder) ?>);
        // number();

        for(let i=0; i<=$(`#jml`).val(); i++) {
            $('#idnota' + i).select2({
                placeholder: 'Cari Nota',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/nota/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            f_jenis_alokasi: $('#f_jenis_alokasi').is(':checked'),
                            id_supplier_customer: $('#id_supplier_customer').val(),
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
        }
    });

</script>