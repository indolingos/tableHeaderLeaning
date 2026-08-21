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
        content: 'Ya';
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

    /* Button 11 */
    #button-11 .knobs:before, #button-11 .knobs:after, #button-11 .knobs span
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

    #button-11 .knobs:before
    {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-11 .knobs:after
    {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-11 .knobs span
    {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-11 .checkbox:checked + .knobs span
    {
        color: #4e4e4e;
    }

    #button-11 .checkbox:checked + .knobs:before
    {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-11 .checkbox:checked + .knobs:after
    {
        color: #fff;
    }

    #button-11 .checkbox:checked ~ .layer
    {
        background-color: #fcebeb;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Area</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required readonly>
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : '' ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="idocumentold" id="i_spmbold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" required="" readonly value="<?= date("d-m-Y", strtotime($data->d_document)); ?>">
                            </div>
                            <div class="col-sm-4">
                                <select name="iarea" id="iarea" class="form-control select2" required readonly>
                                    <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                            </div>
                            <div class="col-sm-6">
                                <label>Retur</label>
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                            <input type="checkbox" class="checkbox" name="f_retur" <?= $data->f_retur == 't' ? 'checked' : '' ?> disabled>
                                            <div class="knobs">
                                                <span>Tidak</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <span class="note">*Ceklis retur jika barang retur akan dijadikan stok cabang</span>                                
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label>Keterangan Approve</label>
                                <textarea id="e_remark_approve" name="e_remark_approve" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= @$data->e_remark_approve ?></textarea>
                            </div>
                        </div>
                        <hr/>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Tanggal Realisasi</label>
                                <input id="d_realisasi" name="d_realisasi" class="form-control input-sm" value="<?= date('d-m-Y') ?>" readonly required/>
                            </div>
                            <div class="col-sm-3">
                                <label for="f_request_op">Ajukan OP</label>
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-11">
                                            <input type="checkbox" class="checkbox" name="f_request_op" id="f_request_op">
                                            <div class="knobs">
                                                <span>Tidak</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto. "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Realisasi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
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
                                <!-- <th class="text-center" width="30%;">Barang</th> -->
                                <th class="text-center">Qty</th>
                                <th class="text-center">Qty Acc</th>
                                <th class="text-center">Qty Stock
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
                                        class="btn btn-default" 
                                        data-container="body" 
                                        data-toggle="popover" 
                                        data-placement="bottom" 
                                        title="Jumlah stok barang yang tersedia di pusat">
                                    </i>
                                </th>
                                <th class="text-center">Qty Realisasi</th>
                                <th class="text-center">Qty OP</th>
                                <th class="text-center">Keterangan</th>
                                <th class="text-center d-none" width="3%"><a href="javascript:void(0)" id="" class="text-white btn btn-circle btn-info rounded-circle px-2"><i class="ti-plus"></i></a></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $key) { ?>
                                    <?php /* mark row */ 
                                    $style_danger = '';
                                    $default_quantity_realisasi = 0;
                                    if ((int) $key->n_saldo_akhir_pusat > (int) $key->n_acc) {
                                        $default_quantity_realisasi = $key->n_acc;
                                    }

                                    if ((int) $default_quantity_realisasi < (int) $key->n_acc) {
                                        $style_danger = 'bg-danger';
                                    }
                                    ?>

                                    <tr class="tr<?= $i; ?> <?= $style_danger ?> select-item">
                                        <td rowspan="2" class="text-center no">
                                            <spanx id="snum<?= $i; ?>"><?= $i +1 ?></spanx>
                                            <input type="hidden" id="item_id_<?= $i ?>" name="items[<?= $i ?>][item_id]" value="<?= $key->id ?>">
                                            <input type="hidden" id="id_product_<?= $i ?>" name="items[<?= $i ?>][id_product]" value="<?= $key->id_product ?>">
                                        </td>
                                        <td colspan="6">
                                            <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control input-sm select2" name="idproduct<?= $i; ?>" onchange="getproduct(<?= $i; ?>);" readonly>
                                                <option value="<?= $key->id_product; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename. ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                            </select>
                                        </td>
                                        <td rowspan="2" class="text-center d-none"><button data-delete="<?= $i; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                    </tr>
                                    <tr class="tr<?= $i; ?> <?= $style_danger?> input-item">
                                        <td>
                                            <input type="text" id="n_quantity_spmb_<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" value="<?= $key->n_quantity; ?>" readonly>
                                            <input type="hidden" name="vharga<?= $i ?>" id="vharga<?= $i ?>" value="<?= number_format($key->v_price); ?>">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm text-right" name="nquantityacc<?= $i ?>" id="n_quantity_acc_<?= $i ?>" value="<?= $key->n_acc ?>" readonly/>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm text-right" name="n_quantity_stock_<?= $i ?>" id="n_quantity_stock_<?= $i ?>" value="<?= $key->n_saldo_akhir_pusat ?>" readonly/>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm text-right" name="n_quantity_realisasi_<?= $i ?>" id="n_quantity_realisasi_<?= $i ?>" value="<?= $default_quantity_realisasi ?>" onkeyup="angkahungkul(this);" required autocomplete="off"/>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control input-sm text-right" name="n_quantity_request_op_<?= $i ?>" id="n_quantity_request_op_<?= $i ?>" value="0" readonly required/>
                                        </td>
                                        <td><input type="text" class="form-control input-sm" name="items[<?= $i ?>][e_remark_realisasi]" id="eremark<?= $i; ?>" placeholder="Jika Ada!" style="min-width: 18rem;" value="<?= $key->e_remark; ?>" autocomplete="off"></td>
                                    </tr>
                            <?php $i++; }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        popover();
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        // showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date',0,null,maxDateTransaksi,true);
        },500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date',0,null,maxDateTransaksi,false);
        });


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

        $('#f_request_op').on('change', function() {
            console.log('aw');
            /** clear row danger */
            $('#tabledatay tr').each(function() {
                $(this).removeClass('bg-danger');
            })
            
            const isRequestOP = $(this).is(':checked') == true;
            if (isRequestOP == true) {
                $('#tabledatay input[id*="n_quantity_request_op"]').each(function() {
                    /** hitung */
                    // let qtySPMB = $(this).closest('tr').find('input[id*="n_quantity_spmb_"]').val();
                    // qtySpmb = parseFloat(qtySPMB);
                    // console.log(qtySPMB);

                    let qtyACC = $(this).closest('tr').find('input[id*="n_quantity_acc_"]').val();
                    qtyACC = parseFloat(qtyACC);
                    // console.log(qtyACC);

                    let qtyRealisasi = $(this).closest('tr').find('input[id*="n_quantity_realisasi"]').val();
                    qtyRealisasi = parseFloat(qtyRealisasi);
                    // console.log(qtyRealisasi);

                    let qtyOp = qtyACC - qtyRealisasi;
                    $(this).val(qtyOp).attr('readonly', 'readonly');
                })
            } else {
                $('#tabledatay input[id*="n_quantity_request_op"]').each(function() {
                    $(this).val(0).attr('readonly', 'readonly');
                })
            }

            $('#tabledatay input[id*="n_quantity_realisasi_"]').each(function() {
                $(this).trigger('keyup');
            });
        });

        
        $('#tabledatay input[id*="n_quantity_realisasi_"]').each(function() {
            const t = $(this);
            t.on('blur', function() {
                if ($(this).val() == '') {
                    $(this).val(0)
                }
            });
            t.on('focus', function() {
                if ($(this).val() == 0) {
                    $(this).val('')
                }
            });
            t.on('keyup input', function() {
                /** clear style row danger */
                $(this).closest('tr').removeClass('bg-danger');
                $(this).closest('tr').prev('tr').removeClass('bg-danger');

                setTimeout(() => {
                    calculateQtyOP($(this));                    
                }, 100);
            })
        });

        function calculateQtyOP(e) {
            let value = parseFloat($(e).val()) || 0;
            if (isNaN(value)) {
                value = 0;
            }            

            let _qtyStock = parseFloat($(e).closest('tr').find('input[id*="n_quantity_stock_"]').val()) || 0;
            if (isNaN(_qtyStock)) {
                _qtyStock = 0;
            }

            let _qtyACC = parseFloat($(e).closest('tr').find('input[id*="n_quantity_acc_"]').val()) || 0;
            if (isNaN(_qtyACC)) {
                _qtyACC = 0;
            }
            _qtyACC = parseFloat(_qtyACC);

            let _qtyRequestOp = parseFloat($(e).closest('tr').find('input[id*="n_quantity_request_op_"]').val()) || 0;
            if (isNaN(_qtyRequestOp)) {
                _qtyRequestOp = 0;
            }


            // kondisi ajukan OP ya 
            const isRequestOP = $('#f_request_op').is(':checked') == true;
            if (isRequestOP) {
                /** validasi input melebihi stock */
                if (value > _qtyStock) {
                    swal('Perhatian', 'Quantity tidak bisa melebihi Stock!', 'info');
                    $(e).val(0);
                    $(e).closest('tr').find('input[id*="n_quantity_request_op_"]').val(_qtyACC);
                    return false;
                }

                /** validasi input melebihi ACC */
                if (value > _qtyACC) {
                    swal('Perhatian', 'Quantity tidak bisa melebihi ACC!', 'info');
                    $(e).val(0);
                    $(e).closest('tr').find('input[id*="n_quantity_request_op_"]').val(_qtyACC);
                    return false;
                }

                /** validasi max qty ACC */
                let _qtySum = value + _qtyRequestOp;
                if (_qtySum > _qtyACC) {
                    $(e).closest('tr').find('input[id*="n_quantity_request_op_"]').val(0);
                    return false;
                }
                
                $(e).closest('tr').find('input[id*="n_quantity_request_op_"]').val(_qtyACC - value);

                //style row
                if ((value + (_qtyACC - value)) != _qtyACC) {
                    $(e).closest('tr').addClass('bg-danger');
                    $(e).closest('tr').prev('tr').addClass('bg-danger');
                }

            } else {
                /** validasi max qty Stock */
                if (value > _qtyStock) {
                    swal('Perhatian', 'Quantity tidak bisa melebihi Stock!, Silakan Ceklis Ajukan OP', 'info');
                    $(e).val(_qtyStock);
                    return false;
                }

                if (value > _qtyACC) {
                    swal('Perhatian', 'Quantity tidak bisa melebihi Acc!', 'info');
                    $(e).val(_qtyACC);
                    return false;
                }

                //style row
                if ((value + _qtyRequestOp) < _qtyACC) {
                    $(e).closest('tr').addClass('bg-danger');
                    $(e).closest('tr').prev('tr').addClass('bg-danger');
                }
            }
        }

    }); /* end document ready */

    

    /*----------  VALIDASI SIMPAN DATA  ----------*/
    $("#submit").click(function(event) {
        /* validasi */
        let dRealisasi = $('#d_realisasi').val();
        let fRequestOp = 'f';

        if (dRealisasi == '' || dRealisasi == null) {
            swal('Perhatian', 'Tanggal Realisasi Harus diisi!', 'info');
            return false;
        }
        
        if ($('#f_request_op').is(':checked') == true) {
            fRequestOp = 't'
        }

        /** kondisi validasi item */
        let nQtyRealisasi = 0;
        $('#tabledatay input[id*="n_quantity_realisasi_"]').each(function() {
            nQtyRealisasi += parseFloat($(this).val()) || 0;
        });
        
        if (nQtyRealisasi <= 0 && fRequestOp == 'f') {
            swal('Perhatian', 'Inputkan Quantity Realisasi!', 'info');
            return false;
        }

        let nQtyRequestOp = 0;        
        $('#tabledatay input[id*="n_quantity_request_op_"]').each(function() {
            nQtyRequestOp += parseFloat($(this).val()) || 0;
        });
        
        if (nQtyRequestOp <= 0 && fRequestOp == 't') {
            swal('Perhatian', 'Tidak dapat diajukan OP!, Quantity OP = 0', 'info');
            return false;
        }
        
        let items = [];
        $('#tabledatay tr.input-item').each(function(i) {
            const row = $(this);
            const index = i; // or extract from row class if needed

            const item = {
                item_id: row.prev('.select-item').find(`input[id^="item_id_"]`).val(),
                id_product: row.prev('.select-item').find(`input[id^="id_product_"]`).val(),
                n_quantity_spmb: row.find(`input[id^="n_quantity_spmb_"]`).val(),
                n_quantity_acc: row.find(`input[id^="n_quantity_acc_"]`).val(),
                n_quantity_stock: row.find(`input[id^="n_quantity_stock_"]`).val(),
                n_quantity_realisasi: row.find(`input[id^="n_quantity_realisasi_"]`).val(),
                n_quantity_request_op: row.find(`input[id^="n_quantity_request_op_"]`).val(),
                e_remark_realisasi: row.find(`input[id^="eremark"]`).val()
            };

            items.push(item);
        });

        let _data = {
            'id': $('#id').val(),
            'd_realisasi': dRealisasi,
            'i_document': $('#i_spmb').val(),
            'f_request_op': fRequestOp,
            'items': items
        };

        let _text = 'Lanjutkan?';
        /** check row danger */
        $('#tabledatay tr').each(function() {
            if ($(this).hasClass('bg-danger')) {
                _text = 'Masih ada quantity belum sesuai dengan SPMB. ' + _text;
                return false;
            }
        });

        swal({
            title: "Konfirmasi Realisasi SPMB!",
            text: _text,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonColor: 'LightSeaGreen',
            confirmButtonText: "Ya, Realisasi!",
            closeOnConfirm: false
        }, function() {
            $.ajax({
                type: "POST",
                data: _data,
                url: '<?= base_url($folder . '/cform/update/'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data.sukses == true) {
                        $('#id').val(data.id)
                        swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                        $("input").attr("disabled", true);
                        $("select").attr("disabled", true);
                        $("#submit").attr("disabled", true);
                        $("#addrow").attr("disabled", true);
                        $("#send").attr("hidden", false);
                        setTimeout(() => {
                            show('<?= $folder;?>/cform/index/<?= $dfrom."/".$dto."/".$istatus;?>','#main');
                        }, 1000)
                    } else if (data.sukses == 'ada') {
                        swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                    } else {
                        swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
                    }
                },
                error: function() {
                    swal("Maaf", "Data Gagal Diupdate :(", "error");
                }
            });
        });
    })
</script>