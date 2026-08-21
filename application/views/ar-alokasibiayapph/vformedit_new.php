<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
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

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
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

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Penjualan';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>

<style>
    /* Bikin modal lebar hampir full layar */
    .modal-dialog.modal-xl {
        width: 100%;
        max-width: 1400px;
    }

    div.dataTables_wrapper div.dataTables_filter {
        order: 2;
        margin-left: auto;
    }
    div.dataTables_wrapper div.dt-buttons {
        order: 3;
        margin-left: 10px;
    }
    
    .big-check {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #007bff;
    }
    .big-check:hover {
        filter: brightness(1.1);
    }
    .bootstrap-tagsinput {
        width: 100% !important;
        min-height: 38px;
        line-height: 32px;
        padding: 6px 8px;
        border-radius: 4px;
    }
    .bootstrap-tagsinput .tag {
        background: #007bff;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
    }
</style>

<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus mr-2"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Nomor Dokumen</label>
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->i_alokasi ?>">
                                    <input type="hidden" name="i_alokasi_id_old" id="i_alokasi_id_old" value="<?= $data->i_alokasi_id ?>">
                                    <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian ?>">
                                    <input type="text" name="i_alokasi_id" id="i_alokasi_id" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $data->i_alokasi_id; ?>" value="<?= $data->i_alokasi_id ?>" maxlength="25" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>

                            <div class="col-md-3">
                                <label>Tanggal Dokumen</label>
                                <input type="text" id="d_alokasi" name="d_alokasi" class="form-control input-sm date" required="" readonly value="<?= $data->d_alokasi; ?>">
                            </div>
                            <div class="col-md-3">
                                <label>Tanggal Bukti Potong</label>
                                <input type="text" id="d_bukti_potong" name="d_bukti_potong" class="form-control input-sm date" required="" readonly value="<?= $data->d_bukti_potong; ?>">
                            </div>
                            <div class="col-md-3">
                                <label>Jenis</label>
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                        <input type="checkbox" class="checkbox" name="f_jenis_alokasi" <?= $data->f_jenis_alokasi == 't' ? 'checked' : '' ?> id="f_jenis_alokasi">
                                            <div class="knobs">
                                                <span>Pembelian</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <label class="label-supplier-customer">Supplier</label>
                                <select name="id_supplier_customer" id="id_supplier_customer" class="form-control select2" required="">
                                    <option value="<?= $data->id_supplier_customer ?>" selected><?= $data->e_supplier_customer_name ?></option>
                                </select>
                                <input type="hidden" name="e_table_name" id="e_table_name" value="<?= $data->e_table_name ?>">
                            </div>
                            <div class="col-md-3">
                                <label>Nomor Bukti</label>
                                <input type="text" id="i_bukti" name="i_bukti" class="form-control input-sm" required="" value="<?= $data->i_bukti ?>">
                            </div>
                            <div class="col-md-2">
                                <label>Jumlah Bukti Potong</label>
                                <input type="text" id="v_bukti_potong" name="v_bukti_potong" class="form-control input-sm" required="" oninput="angkahungkul(this);reformat(this);hitung();" value="<?= number_format($data->v_bukti_potong) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                            <div class="col-md-2">
                                <label>Jumlah Bayar
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                        class="btn btn-default"
                                        data-container="body"
                                        data-toggle="popover"
                                        data-placement="bottom"
                                        title="Total Jumlah Biaya PPh">
                                    </i>
                                </label>
                                <input type="text" id="v_bayar" name="v_bayar" class="form-control input-sm" required="" readonly oninput="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_bayar) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                            <div class="col-md-2">
                                <label>Sisa Bukti Potong
                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                        class="btn btn-default"
                                        data-container="body"
                                        data-toggle="popover"
                                        data-placement="bottom"
                                        title="Jumlah Bukti Potong - Jumlah Bayar">
                                    </i>
                                </label>
                                <input type="text" id="v_sisa" name="v_sisa" class="form-control input-sm" required="" readonly oninput="angkahungkul(this);reformat(this);" value="<?= number_format($data->v_sisa) ?>" onfocus="if(this.value == '0'){this.value=''}" onblur="if(this.value == ''){this.value='0'}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-md-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="white-box" id="detail">
        <div class="row align-items-center mb-4">
            <div class="col-sm-8">
                <h3 class="box-title m-b-0">Detail Nota</h3>
            </div>
            <div class="col-sm-4 btn-block text-right">
                <button type="button" id="addrowEdit" class="btn btn-info btn-sm mr-2" style="width:120px;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item
                </button>
            </div>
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
                                    title="Nilai Nota - Biaya PPh">
                                </i>
                            </th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center" width="3%"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datadetail->result() as $key => $row) { ?>
                            <tr class='tr<?= $key ?>'>
                                <td class="text-center no">
                                    <spanx id="snum<?= $key ?>"><?= $key + 1 ?></spanx>
                                </td>
                                <td>
                                    <input type="text" class="form-control input-sm" id="i_document<?= $key ?>" name="items[<?= $key ?>][i_document]" data-nourut="<?= $key ?>" value="<?= $row->i_faktur_supplier ?>" readonly>
                                    <input type="hidden" class="form-control input-sm" id="idnota<?= $key ?>" name="items[<?= $key ?>][idnota]" data-nourut="<?= $key ?>" value="<?= $row->id_nota ?>" readonly>
                                    <input type="hidden" name="items[<?= $key ?>][etablename]" id="etablename<?= $key ?>" value="<?= $row->e_table_name ?>">
                                </td>
                                <td><input type="text" id="dnota<?= $key ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $key ?>][dnota]" readonly value="<?= $row->d_nota ?>"></td>
                                <td><input type="text" id="vnotanetto<?= $key ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $key ?>][vnotanetto]" readonly value="<?= number_format($row->v_jumlah) ?>"></td>
                                <td><input type="text" id="vbiayapph<?= $key ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[<?= $key ?>][vbiayapph]" readonly value="<?= number_format($row->v_biaya_pph, 2) ?>"></td>
                                <td><input type="text" id="vnotasisa<?= $key ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $key ?>][vnotasisa]" readonly value="<?= number_format($row->v_sisa) ?>"></td>
                                <td><input type="text" class="form-control input-sm" name="items[<?= $key ?>][eremark]" id="eremark<?= $key ?>" placeholder="Jika Ada!" value="<?= $row->e_remark ?>" /></td>
                                <td class="text-center"><button data-delete="<?= $key ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $key ?>">
</form>

<!-- Modal -->
<div class="modal" id="modal-data-nota_edit<?= $i_menu ?>" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>List Nota</b></h4>
            </div>

            <div class="modal-body">
                <table class="table success-table table-bordered" id="serverside_list_nota_edit<?= $i_menu ?>" style="width: 100%;">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>No Dokumen</th>
                            <th>Tanggal Dokumen</th>
                            <!-- <th>No Faktur Supplier</th> -->
                            <th>Nilai Nota</th>
                            <th>Sisa Nota</th>
                            <th>Biaya PPH</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<script>
    var selectedItems = {};
</script>
<?php foreach ($datadetail->result() as $key) { ?>
<script>
    selectedItems["<?= $key->id_nota ?>"] = {
        id: "<?= $key->id_nota ?>",
        i_document: "<?= $key->i_document ?>",
        d_nota: "<?= $key->d_nota ?>",
        v_nota_netto: "<?= $key->v_jumlah ?>",
        v_nota_sisa: "<?= $key->v_sisa ?>",
        v_biaya_pph: "<?= $key->v_biaya_pph ?>",
        e_table_name: "<?= $key->e_table_name ?>"
    };
    console.log(selectedItems);
</script>
<?php } ?>
<script>
    $(document).ready(function() {
        popover();
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', null, null, /* <?= date_closing($folder) ?> */ );
        number();

        $('#id_supplier_customer').select2({
            // placeholder: 'Pilih Supplier',
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/supplier_customer'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        f_jenis_alokasi: $('#f_jenis_alokasi').is(':checked')
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).on('select2:selecting', function(e) {
            let userdata = e.params.args.data.userdata;
            $(`#e_table_name`).val(userdata.e_table_name);
        });

        $('#d_alokasi').change(function(event) {
            number();
            clear_table();
            selectedItems = {};
        });

        $(`#f_jenis_alokasi`).change(function(event) {
            number();
            clear_table();
            selectedItems = {};
            $(`#id_supplier_customer`).val('');
            $(`#id_supplier_customer`).html('');
            $(`.label-supplier-customer`).text($(this).is(':checked') ? `Pelanggan` : 'Supplier')
        });

        $('#id_supplier_customer').change(function(event) {
            $(`#addrowEdit`).prop('hidden', false);
            clear_table();
            selectedItems = {};
        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
        });
    });

    $("#addrowEdit").on("click", function() {
        console.log('in');
        let id_supplier_customer = $('#id_supplier_customer').val();

        if (!id_supplier_customer) {
            swal("Maaf :(", "Pilih Supplier Terlebih Dahulu.", "warning");
            return false;
        }
        
        $("#modal-data-nota_edit<?= $i_menu ?>").modal('show');
        datatable_listNota(id_supplier_customer);
    });

    function datatable_listNota(id_supplier_customer) {
        
        var column = 7;
        param = [];

        if ($.fn.DataTable.isDataTable('#serverside_list_nota_edit<?= $i_menu ?>')) {
            $('#serverside_list_nota_edit<?= $i_menu ?>').DataTable().destroy();
        }

        $('#serverside_list_nota_edit<?= $i_menu ?>').DataTable({
            "serverSide": true,
            "processing": true,
            ajax: {
                url: '<?= base_url($folder . '/cform/serverside_list_nota/'); ?>',
                type: "post",
                data: function (d) {
                    d.id_supplier_customer = id_supplier_customer;
                    d.f_jenis_alokasi = $('#f_jenis_alokasi').is(':checked');
                    d.i_alokasi = $('#id').val();
                },
                error: function (data, err) {
                    $(".serverside-error").html("");
                    $('#serverside tbody').empty();
                    $("#serverside").append('<tr><td class="text-center" colspan="' + column + '">No data available in table</td></tr>');
                    $("#serverside_processing").css("display", "none");
                }
            },
            cache: false,
            dataType: "json",
            jQueryUI: false,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            autoWidth: false,
            scrollX: false,
            fixedColumns: true,
            pagingType: "full_numbers",
            dom: '<"datatable-header d-flex justify-content-between"lfB><"datatable-scroll"t><"datatable-footer"ip>',
            buttons: [
                {
                    text: '<i class="fa fa-check-square"></i>&nbsp; Process',
                    action: function (e, dt, node, config) {
                        let values = Object.values(selectedItems);
                        
                        if (values.length === 0) {
                            alert('Silakan pilih data terlebih dahulu.');
                            return;
                        }

                        // clear_table();
                        $("#tabledatay > tbody").empty();
                        $("#jml").val(0);
                        
                        values.forEach(function (el) {
                            appendItem(el);
                        });

                        $("#modal-data-nota_edit<?= $i_menu ?>").modal('hide');
                    },
                    className: 'btn btn-success'
                }
            ],
            language: {
                infoPostFix: "",
                search: "<span>Search: &nbsp;</span> _INPUT_",
                searchPlaceholder: "Ketik Untuk Mencari Data...",
                url: "",
                paginate: {
                    'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;',
                    'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;',
                }
            },
            drawCallback: function (settings) {
                $('.cekbok').off('change').on('change', function () {
                    let id = this.dataset.id_nota;

                    if (this.checked) {
                        selectedItems[id] = {
                            id: this.dataset.id_nota,
                            i_document: this.dataset.i_document,
                            d_nota: this.dataset.d_nota,
                            v_nota_netto: this.dataset.v_nota_netto,
                            v_nota_sisa: this.dataset.v_nota_sisa,
                            v_biaya_pph: this.dataset.v_biaya_pph,
                            e_table_name: this.dataset.e_table_name,
                        };
                    } else {
                        delete selectedItems[id];
                    }
                });

                $('.cekbok').each(function () {
                    let id = this.dataset.id_nota;
                    if (selectedItems[id]) {
                        $(this).prop('checked', true);
                    }
                });
            }
        });
    }

    function appendItem(el) {
        
        let i = $('#jml').val();
        i++;

        $('#jml').val(i);
        var no       = $('#tabledatay tbody tr').length;
        let id_nota  = el.id;
        let i_nota   = el.i_document;
        let dnota    = el.d_nota;
        let v_nota_netto = parseFloat(el.v_nota_netto);
        let v_nota_sisa   = parseFloat(el.v_nota_sisa);
        let v_biaya_pph    = parseFloat(el.v_biaya_pph);
        let e_table_name    = el.e_table_name;
        console.log(e_table_name);
        let html = `
            <tr class='tr${i}'>
                <td class="text-center no">
                    <spanx id="snum${i}">${no+1}</spanx>
                </td>
                <td>
                    <input type="text" class="form-control input-sm" id="i_document${i}" name="items[${i}][i_document]" data-nourut="${i}" value="${i_nota}" readonly>
                    <input type="hidden" class="form-control input-sm" id="idnota${i}" name="items[${i}][idnota]" data-nourut="${i}" value="${id_nota}" readonly>
                    <input type="hidden" name="items[${i}][etablename]" id="etablename${i}" value="${e_table_name}">
                </td>
                <td>
                    <input type="text" id="dnota${i}" class="form-control text-right input-sm" autocomplete="off" name="items[${i}][dnota]" value="${dnota}" readonly>
                </td>
                <td>
                    <input type="text" id="vnotanetto${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[${i}][vnotanetto]" value="${formatcemua(v_nota_netto)}" readonly>
                </td>
                <td>
                    <input type="text" id="vbiayapph${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="items[${i}][vbiayapph]" value="${formatcemua(v_biaya_pph)}" readonly>
                </td>
                <td>
                    <input type="text" id="vnotasisa${i}" class="form-control text-right input-sm" autocomplete="off" name="items[${i}][vnotasisa]" value="${formatcemua(v_nota_sisa)}" readonly>
                </td>
                <td>
                    <input type="text" class="form-control input-sm" name="items[${i}][eremark]" id="eremark${i}" placeholder="Jika Ada!"/>
                </td>
                <td class="text-center">
                    <button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
            </tr>
        `;

        $("#tabledatay tbody").append(html);

        hitung();
    }

    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        console.log('kadieu');
        let row = $('#tabledatay .tr' + $(this).data('delete') + '');

        let id = row.find('input[id^="idnota"]').val();
        
        if (selectedItems[id]) {
            delete selectedItems[id];
        }

        row.remove();
        hitung();
        resetno();
    });

    $("#submit").click(function(event) {
        ada = false;
        if (($('#id').val() != '' || $('#id').val() != null) && ($('#i_alokasi_id').val() != '' || $('#i_alokasi_id').val() != null) && ($('#d_alokasi').val() != '' || $('#d_alokasi').val() != null) && ($('#d_bukti_potong').val() != '' || $('#d_bukti_potong').val() != null) && ($('#id_supplier_customer').val() != '' || $('#id_supplier_customer').val() != null) && ($('#i_bukti').val() != '' || $('#i_bukti').val() != null)) {
            if ((parseFloat($('#v_sisa').val()) >= 0)) {
                if ($('#jml').val() == 0) {
                    swal('Isi item minimal 1!');
                    return false;
                } else {
                    $("#tabledatay tbody tr").each(function() {
                        $(this).find("td select").each(function() {
                            if ($(this).val() == '' || $(this).val() == null) {
                                swal('Nota tidak boleh kosong!');
                                ada = true;
                            }
                        });
                        $(this).find("td .inputitem").each(function() {
                            if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                                swal('Nilai Nota Tidak Boleh Kosong Atau 0!');
                                ada = true;
                            }
                        });
                    });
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
                        }, function() {
                            $.ajax({
                                type: "POST",
                                data: $("form").serialize(),
                                url: '<?= base_url($folder . '/cform/update/'); ?>',
                                dataType: "json",
                                success: function(data) {
                                    if (data.sukses == true) {
                                        $('#id').val(data.id);
                                        swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                        $("input").attr("disabled", true);
                                        $("textarea").attr("disabled", true);
                                        $("select").attr("disabled", true);
                                        $("#submit").attr("disabled", true);
                                        $("#addrowEdit").attr("disabled", true);
                                        $("#send").attr("hidden", false);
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
                    } else {
                        return false;
                    }
                }
            } else {
                swal('Sisa bukti potong tidak boleh minus!!');
                return false;
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_alokasi').val(),
                'f_jenis_alokasi': $('#f_jenis_alokasi').is(':checked')
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_alokasi_id').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function resetno() {
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function hitung() {
        let buktipotong = parseFloat(formatulang($(`#v_bukti_potong`).val()));
        let jumlahBayar = 0;
        $(`input[name*="[vbiayapph]"]`).each(function() {
            if ($(this).val() != '' && $(this).val() != 'undefined') {
                jumlahBayar += parseFloat(formatulang($(this).val()));
            }
        });
        $(`#v_bayar`).val(formatcemua(jumlahBayar));
        $(`#v_sisa`).val(formatcemua(buktipotong - jumlahBayar));
    }

    function clear_table() {
        $("#tabledatay > tbody").empty();
        $("#jml").val(0);
        $(`#v_bukti_potong`).val(0);
        $(`#v_bayar`).val(0);
        $(`#v_sisa`).val(0);
    }
</script>