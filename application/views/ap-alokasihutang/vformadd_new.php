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

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="ibagian">Bagian Pembuat</label>
                                <input type="hidden" id="id" value="" readonly>
                                <select name="ibagian" id="ibagian" onchange="number();" class="form-control select2">
                                    <?php foreach ($bagian as $row) { ?>
                                        <?php $selected = $row->i_type == '15' ? "selected" : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_bagian_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="i_document">Nomor Dokumen</label>
                                <input type="text" name="i_document" id="i_document" class="form-control input-sm" value="" readonly="" autocomplete="off">   
                            </div>
                            <div class="col-md-4">
                                <label for="d_document">Tanggal Dokumen</label>
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm date" onchange="number()" readonly value="<?= date("d-m-Y"); ?>">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="i_rv_id_id">Nomor Voucher</label>
                                <input type="hidden" name="i_pv" id="i_pv" class="" value="<?= $data->i_pv ?>" readonly>
                                <input type="hidden" name="i_pv_item" id="i_pv_item" class="" value="<?= $data->i_pv_item ?>" readonly>
                                <input type="text" name="i_pv_id" id="i_pv_id" class="form-control input-sm" value="<?= $data->i_pv_id ?>" readonly>
                            </div>

                            <div class="col-md-4">
                                <label for="d_bukti">Tanggal Voucher</label>
                                <input type="text" name="d_bukti" id="d_bukti" class="form-control input-sm" value="<?= $data->d_bukti ?>" readonly="" autocomplete="off">
                            </div>

                            <div class="col-md-4">
                                <label for="e_bank_name">Bank</label>
                                <input type="text" name="e_bank_name" id="e_bank_name" class="form-control input-sm" value="<?= $data->e_coa_name ?>" readonly="" autocomplete="off">  
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-3">
                                <label for="id_customer">Supplier</label>
                                <select name="id_supplier" id="id_supplier" class="form-control select2"></select>              
                            </div>
                            
                            <div class="col-md-3">
                                <label for="v_jumlah">Jumlah Voucher</label>
                                <input type="hidden" id="vlebih" name="v_lebih" value="0">
                                <input type="hidden" id="vsisa" name="vsisa" value="<?= $data->v_pv_saldo; ?>">
                                <input type="text" name="v_jumlah" id="vjumlah" class="form-control input-sm" value="Rp. <?= number_format($data->v_pv_saldo, 0, ".", ",") ?>" readonly>               
                            </div>
                            <div class="col-md-3">
                                <label for="jumlahbayar">Jumlah Bayar</label>
                                <input type="text" id="jumlahbayar" class="form-control input-sm" value="Rp. 0" readonly>               
                            </div>
                            <div class="col-md-3">
                                <label for="sisajumlah">Sisa</label>
                                <input type="text" id="sisajumlah" class="form-control input-sm" value="Rp. <?= number_format($data->v_pv_saldo, 0, ".", ",") ?>" readonly>               
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12" hidden>
                        <div class="form-group row">
                            <label class="col-md-6">Lebih Bayar</label>
                            <label class="col-md-6">Jumlah Lebih Bayar</label>
                            
                            <div class="col-md-6">
                                <select name="icoadebet" id="icoadebet" onchange="number();" class="form-control select2">
                                    <?php foreach ($aplebih as $row) { ?>
                                        <?php /** default bagian adalah AR */ ?>
                                        <?php $selected = $row->i_coa == $icoadebet ? "selected" : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_coa_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="v_jumlah_kredit" id="vjumlahkredit"
                                class="form-control input-sm" value="<?= number_format(0, 0, ".", ",") ?>" readonly onkeyup="hitunglebih();">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12" hidden>
                        <div class="form-group row">
                            <label class="col-md-6">Kurang Bayar</label>
                            <label class="col-md-6">Jumlah Kurang Bayar</label>
                            
                            <div class="col-md-6">
                                <select name="icoakredit" id="icoakredit" onchange="number();" class="form-control select2">
                                    <?php foreach ($apkurang as $row) { ?>
                                        <?php /** default bagian adalah AR */ ?>
                                        <?php $selected = $row->i_coa == $icoakredit ? "selected" : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_coa_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="v_jumlah_debet" id="vjumlahdebet"
                                class="form-control input-sm" value="Rp. <?= number_format(0, 0, ".", ",") ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm">
                                    <i class="fa fa-save" ></i>&nbsp;&nbsp;Simpan
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/indexx/<?= $dfrom."/".$dto;?>','#main')">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm" disabled>
                                    <i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="jml" id="jml" value ="0">
    <div class="white-box" id="detail">
        <div class="row align-items-center mb-4">
            <div class="col-sm-8">
                <h3 class="box-title m-b-0">Detail Alokasi</h3>
            </div>
            <div class="col-sm-4 btn-block text-right">
                <button type="button" id="addrow" class="btn btn-info btn-sm mr-2" style="width:120px;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item
                </button>
                <button type="button" id="addrowAuto" class="btn btn-success btn-sm mr-3" style="width:120px; display:none;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item Auto
                </button>
            </div>
        </div>
        
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center" width="15%;">No. Nota</th>
                            <th class="text-center" width="11%;">Tgl. Nota</th>
                            <th class="text-center" width="12%;">Nota (Utuh)</th>
                            <th class="text-center" width="12%;">Nota (Sisa)</th>
                            <th class="text-center" width="12%;">PPH
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="hover" 
                                    class="btn btn-default" 
                                    data-container="body" 
                                    data-toggle="popover"
                                    data-placement="top"
                                    title="Biaya Transaksi Jasa">
                                </i>
                            </th>
                            <th class="text-center" width="12%;">Bayar</th>
                            <th class="text-center" width="12%;">Sisa</th>
                            <th class="text-center" width="12%;">Lebih</th>
                            <th class="text-center" width="12%;" hidden>Pengurang</th>
                            <th class="text-center" width="17%;">Keterangan</th>
                            <th class="text-center" width="3%">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>

<!-- Modal -->
<div class="modal" id="modal-data-nota<?= $i_menu ?>" role="dialog">
    <div class="modal-dialog modal-xl">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>List Nota</b></h4>
            </div>

            <div class="modal-body">
                <table class="table success-table table-bordered" id="serverside_list_nota<?= $i_menu ?>" style="width: 100%;">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>No Dokumen</th>
                            <th>Tanggal Dokumen</th>
                            <th>Nilai Bersih</th>
                            <th>Sisa</th>
                            <th>PPH</th>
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

<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    $(document).ready(function () {
        popover();

        /*----------  Load Form Validation  ----------*/        
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        $('.select2').select2();
        showCalendar('.date',0,null,<?= date_closing($folder) ?>);
        number(); 
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/    
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/generate_nomor_dokumen'); ?>',
            dataType: "json",
            success: function (data) {
                $('#i_document').val(data);
            },
            error: function () {
                swal('Error :)');
            }
        });
    }

    /** dropdown customer */
    $('#id_supplier').select2({
        placeholder: 'Cari Supplier',
        allowClear: true,
        width: "100%",
        type: "POST",
        ajax: {
            url: '<?= base_url($folder.'/cform/get_all_supplier/'); ?>',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                var query   = {
                    q          : params.term
                }
                return query;
            },
            processResults: function (data) {
                return {
                    results: data
                };
            },
            cache: true
        }
    }).change(function() {
        $('.ibtnDel').each(function() {
            $(this).trigger('click');
        });

        selectedItems = {};
    });

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        if ($('#id').val()) {
            statuschange('<?= $folder;?>',$('#id').val(),'2','<?= $dfrom."','".$dto;?>');
        } else {
            swal("Maaf :(", "Simpan Data Terlebih Dahulu.", "warning");
        }
    });

    /** SHOW MODAL LIST NOTA */
    $("#addrow").on("click", function() {
        let id_supplier = $('#id_supplier').val();

        if (!id_supplier) {
            swal("Maaf :(", "Pilih Supplier Terlebih Dahulu.", "warning");
            return false;
        }
        
        $("#modal-data-nota<?= $i_menu ?>").modal('show');
        datatable_listNota(id_supplier);
    });

    let selectedItems = {};
    function datatable_listNota(id_supplier) {
        
        var column = 7;
        param = [];

        if ($.fn.DataTable.isDataTable('#serverside_list_nota<?= $i_menu ?>')) {
            $('#serverside_list_nota<?= $i_menu ?>').DataTable().destroy();
        }

        $('#serverside_list_nota<?= $i_menu ?>').DataTable({
            "serverSide": true,
            "processing": true,
            ajax: {
                url: '<?= base_url($folder . '/cform/serverside_list_nota/'); ?>',
                type: "post",
                data: function (d) {
                    d.id_supplier = id_supplier;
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
                        console.log(values);
                        if (values.length === 0) {
                            alert('Silakan pilih data terlebih dahulu.');
                            return;
                        }

                        $('#tabledatay tbody').empty();
                        $('#jml').val(0);

                        values.forEach(function (el) {
                            appendItem(el);
                        });

                        $("#modal-data-nota<?= $i_menu ?>").modal('hide');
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
                            v_total_netto: this.dataset.v_total_netto,
                            n_pph: this.dataset.n_pph,
                            v_pph: this.dataset.v_pph,
                            v_sisa: this.dataset.v_sisa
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

    const OPSI_KETERANGAN = [
        {id: "Retur", text: "Retur"},
        {id: "Biaya Promo", text: "Biaya Promo"},
        {id: "Kurang Bayar", text: "Kurang Bayar"},
        {id: "Cicil", text: "Cicil"},
        {id: "Pembulatan", text: "Pembulatan"},
        {id: "Lebih Bayar", text: "Lebih Bayar"},
        {id: "Biaya Ekspedisi", text: "Biaya Ekspedisi"},
        {id: "Biaya Administrasi", text: "Biaya Administrasi"},
    ];

    function appendItem(el) {
        
        let i = $('#jml').val();
        i++;

        $('#jml').val(i);
        var no       = $('#tabledatay tbody tr').length;
        let id_nota  = el.id;
        let i_nota   = el.i_document;
        let dnota    = el.d_nota;
        let v_total_netto = parseFloat(el.v_total_netto);
        let v_sisa   = parseFloat(el.v_sisa);
        let v_biaya  = parseFloat(el.v_biaya);
        let n_pph    = parseFloat(el.n_pph);
        let v_pph    = parseFloat(el.v_pph);
        
        let html = `
            <tr>
                <td class="text-center"><spanx id="snum${i}">${no+1}</spanx></td>
                <td>
                    <input type="hidden" id="idnota${i}" name="items[${i}][id_nota]" value="${id_nota}" class="form-control" readonly>
                    <input type="text" id="nota${i}" value="${i_nota}" class="form-control" readonly>
                </td>
                <td>
                    <input type="text" readonly class="form-control input-sm" name="items[${i}][dnota]" id="dnota${i}" value="${dnota}"/>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" readonly class="form-control input-sm text-left input-nilai" name="items[${i}][v_total_netto]" id="v_total_netto${i}" value="${formatcemua(v_total_netto)}"/>
                    </div>  
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" readonly class="form-control input-sm text-left input-nilai" name="items[${i}][vnilai]" id="vnota${i}" value="${formatcemua(v_sisa)}"/>
                    </div>
                </td>
                <td>
                    <input type="hidden" id="n_pph${i}" name="items[${i}][n_pph]"/>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" readonly class="form-control input-sm text-right input-lebih" name="items[${i}][v_pph]" id="v_pph${i}" value="${formatcemua(v_pph)}"/>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input autocomplete="off" class="form-control form-control-sm text-right" type="text" id="vjumlah${i}" name="items[${i}][vjumlah]" value="0" 
                                onkeydown="reformat(this);hetang();" 
                                onkeyup="onlyangka(this); reformat(this); 
                                hetang();" 
                                onpaste="return false;" 
                                onblur=\"if(this.value==''){this.value='0';hetang();}\" 
                                onfocus=\"if(this.value=='0'){this.value='';}\">
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="hidden" id="vsisa${i}" name="vsisa${i}" value="${formatcemua(v_sisa)}">
                        <input type="text" readonly class="form-control input-sm text-left input-sisa" name="items[${i}][vsesa]" id="vsesa${i}" value="${formatcemua(v_sisa)}"/>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" readonly class="form-control input-sm text-left input-lebih" name="items[${i}][vlebih]" id="vlebih${i}" value="0"/>
                    </div>
                </td>
                <td hidden>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input autocomplete="off" class="form-control form-control-sm text-right" type="text" id="vpph${i}" name="items[${i}][vpph]" value="${formatcemua(v_pph)}" 
                                onkeydown="reformat(this);hetang();" 
                                onkeyup="onlyangka(this); reformat(this); 
                                hetang();" 
                                onpaste="return false;" 
                                onblur=\"if(this.value==''){this.value='0';hetang();}\" 
                                onfocus=\"if(this.value=='0'){this.value='';}\">
                    </div>
                </td>
                <td>
                    <select class="form-control input-sm" name="items[${i}][eremark]" id="eremark${i}"></select>
                </td>
                <td class="text-center">
                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
            </tr>
        `;

        $('#tabledatay tbody').append(html);

        for (const opsi of OPSI_KETERANGAN) {
            let option = `<option value="${opsi.id}">${opsi.text}</option>`;
            $('#eremark'+i).append(option);
        }

        $('#eremark'+i).select2({
            placeholder: "Pilih Keterangan",
            allowClear: true,
            width: "100%",
        }).val("").trigger("change");

        hitungAlokasi(i, v_sisa, v_pph);
    }

    $("#tabledatay").on("click", ".ibtnDel", function (event) {
        let row = $(this).closest("tr");
        row.remove();

        let id = row.find('input[id^="idnota"]').val();
        
        if (selectedItems[id]) {
            delete selectedItems[id];
        }
        
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each( obj, function( key, value ) {
            id = value.id;
            $('#'+id).html(key+1);
        });      
        
        $('#jml').val($('#tabledatay tbody tr').length);
        
        hetang();
    });

    function hitungAlokasi(id, vsisa, vpph) {
        tmp = formatulang($("#vjumlah").val() || 0);
        tmp = tmp.replaceAll("Rp. ", "");

        jml = $("#jml").val();
        
        if (tmp > 0) {
            tmp = parseFloat(tmp);
            sisa = 0;
            jumasal = tmp;
            jumall = jumasal;
            bay = 0;

            for (x = 1; x <= jml; x++) {
                if (typeof $("#vjumlah" + x).val() !== 'undefined') {
                    if ($("#vjumlah" + x).val() == '') {
                        jum = parseFloat(formatulang($("#vsisa" + x).val()));
                    } else {
                        jum = parseFloat(formatulang($("#vjumlah" + x).val()));
                    }
                    jumall = jumall - jum;
                    // console.log(jumall);
                    if (jumall > 0) {
                        $("#vlebih").val(formatcemua(jumall));
                        if (x == id) {
                            $("#vjumlah" + id).val(formatcemua(vsisa-vpph));
                            by = parseFloat(formatulang($("#vjumlah" + id).val()));
                            bay = jumasal - by - vpph;
                            sis = parseFloat(formatulang($("#vsisa" + id).val()));;
                            $("#vlebih" + id).val(formatcemua(bay));
                        }
                        sisa = sisa + jum;
                    } else {
                        $("#vlebih").val('0');
                        $("#vlebih" + id).val('0');
                        $("#vjumlah" + id).val(formatcemua(jumasal - sisa - vpph));
                        $("#vlebih" + id).val('0');
                    }
                }
            }
        }
        hetang();
    }

    /*----------  VALIDASI UPDATE DATA  ----------*/    
    $( "#submit" ).click(function(event) {
        /* validasi nilai bayar 0 */
        let isBayarValid = true;
        let invalidRow = null;
        $('#tabledatay tr').each(function() {
            $(this).removeClass('highlight');
        });
        $('#tabledatay input[name$="[vjumlah]"]').each(function() {
            const value = parseFloat(formatulang($(this).val())) || 0;
            if (value <= 0) {
                isBayarValid = false;
                invalidRow = $(this).closest('tr');
            }
        })
        
        if (!isBayarValid) {
            swal("Perhatian", "Isian nilai bayar tidak valid!. Mohon diperiksa kembali..", "info");
            if (invalidRow != null) {
                invalidRow.addClass('highlight');
            }
            return false
        }
        /* validasi nilai bayar 0 */
        
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            console.log($('#jml').val());
            if ($('#jml').val()==0) {
                swal('Isi item minimal 1!');
                return false;
            }else{
                $("#tabledatay tbody tr").each(function() {
                    // const nota = $(this).find('select');
                    let id = $(this).find('input[id^="idnota"]').attr('id').replace('idnota','');
                    let nota  = $("#idnota"+id).val();
                    console.log(nota);
                    if (nota == '' || nota == null) {
                        swal('Maaf :(','No. Nota tidak boleh kosong!','error');
                        ada = true;
                    }
                    const bayar = $(this).find(".input-nilai");
                    if (bayar.val()=='' || bayar.val()==null || bayar.val()==0) {
                        swal('Maaf :(','Jumlah Bayar Tidak Boleh Kosong Atau 0!','error');
                        ada = true;
                    }
                });
                if (!ada) {
                    swal({   
                        title: "Simpan Data Ini?",   
                        text: "Anda Dapat Membatalkannya Nanti",
                        type: "warning",   
                        showCancelButton: true,   
                        confirmButtonColor: "#DD6B55",   
                        confirmButtonColor: 'LightSeaGreen',
                        confirmButtonText: "Ya, Simpan!",   
                        closeOnConfirm: false 
                    }, function(){
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder.'/cform/simpan/'); ?>',
                            dataType: "json",
                            success: function (data) {
                                if (data.sukses==true) {
                                    $('#id').val(data.id);
                                    // let elementId = `<input type="hidden" id="id" value="${data.id}" />`;
                                    // $('form').append(elementId);
                                    swal("Sukses!", "No Dokumen : "+data.kode+", Berhasil Disimpan :)", "success"); 
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("disabled", false);
                                }else if (data.sukses=='ada') {
                                    swal("Maaf :(", "No Dokumen : "+data.kode+", Sudah Ada :(", "error");   
                                }else{
                                    swal("Maaf :(", "No Dokumen : "+data.kode+", Gagal Disimpan :(", "error"); 
                                }
                            },
                            error: function () {
                                swal("Maaf", "Data Gagal Disimpan :(", "error");
                            }
                        });
                    });
                }else{
                    return false;
                }
            }
        }
        return false;     
    });

    function hetang() {
        
        const eJumlah = $("#vjumlah");
        let vJumlah = eJumlah.val().toString();
        vJumlah = vJumlah.replaceAll("Rp. ", "");
        var vjmlbyr = parseFloat(formatulang(vJumlah));
        
        var vlebihitem = vjmlbyr;
        let vtotdebet =0;
        for (a = 1; a <= $('#jml').val(); a++) {
            if (typeof $("#vjumlah" + a).val() !== 'undefined') {
                vnota = parseFloat(formatulang($("#vsisa" + a).val()));
                vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                vpphitem = 0; // parseFloat(formatulang($("#v_pph" + a).val()));
                vjmlitem = isNaN(vjmlitem) ? 0 : vjmlitem;
                vpphitem = isNaN(vpphitem) ? 0 : vpphitem;
                vsisaitem = vnota - vjmlitem - vpphitem;
                vtotdebet += vpphitem;
                if (vsisaitem < 0) {
                    swal('"Jumlah bayar tidak bisa lebih besar dari nilai nota (sisa) !!!!!"');
                    $("#vjumlah" + a).val(0);
                    vtotdebet -= vpphitem;
                    vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                    vsisaitem = parseFloat(formatulang($("#vsisa" + a).val()));
                }
                vlebihitem = vlebihitem - vjmlitem;
                
                if (vlebihitem < 0) {
                    vlebihitem = vlebihitem + vjmlitem;
                    vsisaitem = vnota - vlebihitem;
                    $("#vbiaya" + a).val(0);
                    swal("Jumlah item tidak bisa lebih besar dari nilai bayar !!!!!");
                    $("#vjumlah" + a).val(formatcemua(vlebihitem));
                    vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                    vlebihitem = 0;
                }
                $("#vsesa" + a).val(formatcemua(vsisaitem));
                $("#vlebih" + a).val(formatcemua(vlebihitem));
            }
        }
        $("#sisajumlah").val(formatcemua(vlebihitem));
        $("#jumlahbayar").val(formatcemua(vjmlbyr - vlebihitem));
        $("#vlebih").val(formatcemua(vlebihitem));
    }

    function onlyangka(x) {
        x.value = x.value.replace(/[^\d.-]/g, '');
    }

    function reformat(input) {
        /* var num = input.value.replace(/\,/g, ""); */
        var num = input.value.replace(/[^\d.-]/g, '');
        if (!isNaN(num)) {
            if (num.indexOf(".") > -1) {
                num = num.split(".");
                num[0] = num[0]
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
                if (num[1].length > 2) {
                    alert("maksimum 2 desimal !!!");
                    num[1] = num[1].substring(0, num[1].length - 1);
                }
                input.value = num[0] + "." + num[1];
            } else {
                input.value = num
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
            }
        } else {
            alert("input harus numerik !!!");
            input.value = input.value.substring(0, input.value.length - 1);
        }
    }

    function formatulang(a) {
        var s = a.replace(/\,/g, "");
        return s;
    }

    function formatcemua(input) {
        var num = input.toString();
        if (!isNaN(num)) {
            if (num.indexOf(".") > -1) {
                num = num.split(".");
                num[0] = num[0]
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
                if (num[1].length > 2) {
                    while (num[1].length > 2) {
                        num[1] = num[1].substring(0, num[1].length - 1);
                    }
                }
                input = num[0];
            } else {
                input = num
                    .toString()
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/(?=\d*\.?)(\d{3})/g, "$1,")
                    .split("")
                    .reverse()
                    .join("")
                    .replace(/^[\,]/, "");
            }
        }
        return input;
    }
</script>