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
                                        <?php $selected = $row->i_type == '14' ? "selected" : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_bagian_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="i_document">Nomor Dokumen</label>
                                <input type="text" name="i_document" id="i_document" class="form-control input-sm" value="" autocomplete="off" readonly>    
                            </div>
                            <div class="col-md-4">
                                <label for="d_document">Tanggal Dokumen</label>
                                <input type="text" id="d_document" name="d_document" class="form-control input-sm date" value="<?= date("d-m-Y"); ?>" required readonly>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-3">
                                <label for="i_rv_id_id">Nomor Voucher</label>
                                <input type="hidden" name="i_rv" id="i_rv" class="" value="<?= $data->i_rv ?>" readonly>
                                <input type="hidden" name="i_rv_item" id="i_rv_item" class="" value="<?= $data->i_rv_item ?>" readonly>
                                <input type="text" name="i_rv_id_id" id="i_rv_id_id" class="form-control input-sm" value="<?= $data->i_rv_id ?>" readonly>
                            </div>

                            <div class="col-md-3">
                                <label for="d_bukti">Tanggal Voucher</label>
                                <input type="text" name="d_bukti" id="d_bukti" class="form-control input-sm" value="<?= $data->d_bukti ?>" readonly="" autocomplete="off">
                            </div>

                            <div class="col-md-3">
                                <label for="e_bank_name">Bank</label>
                                <input type="text" name="e_bank_name" id="e_bank_name" class="form-control input-sm" value="<?= $data->e_coa_name ?>" readonly="" autocomplete="off">  
                            </div>

                            <div class="col-md-3">
                                <label for="id_area">Area</label>
                                <select name="id_area" id="id_area" class="form-control select2">
                                    <?php foreach ($all_area as $area)  { ?>
                                        <option value="<?= $area->id; ?>"><?="[" . $area->i_area . "] - " . $area->e_area; ?>
                                        </option>
                                    <?php } ?>
                                </select>  
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-3">
                                <label for="id_customer">Customer</label>
                                <select name="id_customer" id="id_customer" class="form-control select2"></select>               
                            </div>
                            
                            <div class="col-md-3">
                                <label for="v_jumlah">Jumlah Voucher</label>
                                <input type="hidden" name="jml" id="jml" value="0">
                                <input type="hidden" id="vlebih" name="v_lebih" value="0">
                                <input type="hidden" id="vsisa" name="vsisa" value="<?= $data->v_rv_saldo; ?>">
                                <input type="text" name="v_jumlah" id="vjumlah" class="form-control input-sm" value="Rp. <?= number_format($data->v_rv_saldo, 0, ".", ",") ?>" readonly>               
                            </div>
                            <div class="col-md-3">
                                <label for="jumlahbayar">Jumlah Bayar</label>
                                <input type="text" id="jumlahbayar" class="form-control input-sm" value="Rp. 0" readonly>               
                            </div>
                            <div class="col-md-3">
                                <label for="sisajumlah">Sisa</label>
                                <input type="text" id="sisajumlah" class="form-control input-sm" value="Rp. <?= number_format($data->v_rv_saldo, 0, ".", ",") ?>" readonly>               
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
                            <th class="text-center" width="12%;" hidden>Biaya</th>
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
                            <th width="25%">No Dokumen</th>
                            <th width="15%">Tanggal Dokumen</th>
                            <th width="15%">Tanggal Jatuh Tempo</th>
                            <th width="15%">Nilai Bersih</th>
                            <th width="15%">Nilai Sisa</th>
                            <th width="10%">PPH</th>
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

        /*----------  Init Select2  ----------*/   
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        Calendar('.date', null, 0, <?= date_closing($folder) ?>);
        number();    
    });

    $('#ibagian, #d_document').change(function(event) {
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

    /** select2 customer */
    $('#id_customer').select2({
        placeholder: 'Cari Customer',
        allowClear: true,
        width: "100%",
        type: "POST",
        ajax: {
            url: '<?= base_url($folder.'/cform/get_all_customer/'); ?>',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                var query   = {
                    q          : params.term,
                    id_area : $('#id_area').val(),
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

    /** select2 area */
    $('#id_area').change(function() {
        $('#id_customer').val('').trigger('change');
    });

    $('#send').click(function(event) {
        if ($('#id').val()) {
            statuschange('<?= $folder;?>',$('#id').val(),'2','<?= $dfrom."','".$dto;?>');
        } else {
            swal("Maaf :(", "Simpan Data Terlebih Dahulu.", "warning");
        }
    });

    /** SHOW MODAL LIST NOTA */
    $("#addrow").on("click", function() {
        let id_customer = $('#id_customer').val();

        if (!id_customer) {
            swal("Maaf :(", "Pilih Customer Terlebih Dahulu.", "warning");
            return false;
        }
        
        $("#modal-data-nota<?= $i_menu ?>").modal('show');
        datatable_listNota(id_customer);
    });

    let selectedItems = {};
    function datatable_listNota(id_customer) {
        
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
                    d.id_customer = id_customer;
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
                    let id = this.dataset.id;

                    if (this.checked) {
                        selectedItems[id] = {
                            id: this.dataset.id,
                            d_document: this.dataset.d_document,
                            dnota: this.dataset.dnota,
                            i_nota: this.dataset.i_nota,
                            n_pph: this.dataset.n_pph,
                            v_bersih: this.dataset.v_bersih,
                            v_biaya: this.dataset.v_biaya,
                            v_pph: this.dataset.v_pph,
                            v_sisa: this.dataset.v_sisa
                        };
                    } else {
                        delete selectedItems[id];
                    }
                });

                $('.cekbok').each(function () {
                    let id = this.dataset.id;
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
        let i_nota   = el.i_nota;
        let dnota    = el.dnota;
        let v_bersih = parseFloat(el.v_bersih);
        let v_sisa   = parseFloat(el.v_sisa);
        let v_biaya  = parseFloat(el.v_biaya);
        let n_pph    = parseFloat(el.n_pph);
        let v_pph    = parseFloat(el.v_pph);

        console.log(id_nota);
        let html = `
            <tr>
                <td><spanx id="snum${i}">${no+1}</spanx></td>
                <td>
                    <input type="hidden" id="idnota${i}" name="items[${i}][id_nota]" value="${id_nota}" class="form-control" readonly>
                    <input type="text" id="nota${i}" value="${i_nota}" class="form-control" readonly>
                </td>
                <td>
                    <input type="text" id="dnota${i}" name="items[${i}][dnota]" value="${dnota}" class="form-control" readonly>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" readonly class="form-control input-sm text-left input-nilai" name="items[${i}][xnilai_utuh]" id="xnota_utuh${i}" value="${formatcemua(v_bersih)}"/>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input type="text" id="vnota${i}" name="items[${i}][vnilai]" value="${formatcemua(v_sisa)}" class="form-control" readonly>
                    </div>
                </td>
                <td>
                    <input type="hidden" id="n_pph${i}" name="items[${i}][n_pph]" value="${n_pph}"/>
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
                        <input autocomplete="off" class="form-control form-control-sm text-right" type="text" id="vjumlah${i}" name="items[${i}][vjumlah]" value="" 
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
                    <input type="text" readonly class="form-control input-sm text-right input-sisa" name="items[${i}][vsesa]" id="vsesa${i}" value="${formatcemua(v_sisa)}"/>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                    <input type="text" readonly class="form-control input-sm text-right input-lebih" name="items[${i}][vlebih]" id="vlebih${i}" value="0"/>
                    </div>
                </td>
                <td hidden>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                        </div>
                        <input autocomplete="off" class="form-control form-control-sm text-right" type="text" id="vbiaya${i}" name="items[${i}][vbiaya]" value="${formatcemua(v_biaya)}" 
                                onkeydown="reformat(this);hetang();" 
                                onkeyup="onlyangka(this); reformat(this);hetang();" 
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

        hitungAlokasi(i, v_sisa, v_biaya, v_pph, v_bersih);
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
        hetang();
    });

    /** BUTTON AUTO ADDROW */
    $('#addrowAuto').on('click', function(){
        let id_customer = $('#id_customer').val();
        let jumlah = formatulang($("#vjumlah").val() || 0);
        let vjumlah = jumlah.replaceAll("Rp. ", "");
        
        if (id_customer) {
            swal({
                title: "Generate Nota Otomatis?",
                text: "Nota yang dialokasikan akan otomatis dipilih berdasarkan jatuh tempo paling lama.",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#00c292",
                confirmButtonText: "Ya, Genarete!",
                cancelButtonText: "Batal",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    url: "<?= base_url($folder . '/cform/generateNota'); ?>",
                    type: "POST",
                    dataType: "json",
                    data: { 
                        id_customer: id_customer,
                        vjumlah : vjumlah
                    },
                    success: function(res) {
                        let values = res.data;
                        if (res.status) {
                            $('#tabledatay tbody').empty();
                            $('#jml').val(0);

                            values.forEach(function (el) {
                                appendItem(el);
                            });
                            swal("Berhasil!", "Generate Nota Berhasil.", "success");
                        } else {
                            swal("Gagal :(", "Nota Tidak Ditemukan.", "error");
                        }
                    },
                    error: function() {
                        swal("Error", "Terjadi kesalahan koneksi ke server.", "error");
                    }
                });
            });
        } else {
            swal("Maaf :(", "Pilih Customer Terlebih Dahulu.", "warning");
            return false;
        }


    })

    function hitungAlokasi(id, vsisa, vbiaya, v_pph, xnota_utuh) {
        tmp = formatulang($("#vjumlah").val() || 0);
        tmp = tmp.replaceAll("Rp. ", "");

        console.log(tmp);
        if (tmp > 0) {
            tmp = parseFloat(tmp);
            sisa = 0;
            jumasal = tmp;
            jumall = jumasal;

            for (x = 1; x <= $('#jml').val(); x++) {
                if ($("#vjumlah" + x).length) {

                    if ($("#vjumlah" + x).val() == '') {
                        jum = parseFloat(formatulang($("#vsisa" + x).val()));
                    } else {
                        jum = parseFloat(formatulang($("#vjumlah" + x).val()));
                    }
                    jumall = jumall - jum;
                    
                    if (jumall > 0) {
                        $("#vlebih").val(formatcemua(jumall));
                        if (x == id) {
                            by = vsisa - vbiaya;
                            bay = jumasal - by;
                            $("#vjumlah" + id).val(formatcemua(by - v_pph));
                            $("#vbiaya" + id).val(formatcemua(vbiaya));
                            sis = parseFloat(formatulang($("#vsisa" + id).val()));;
                            $("#vlebih" + id).val(formatcemua(bay));
                        }
                        sisa = sisa + jum;
                    } else {
                        $("#vlebih").val('0');
                        $("#vlebih" + id).val('0');
                        $("#vjumlah" + id).val(formatcemua(jumasal - sisa - vbiaya));
                        $("#vlebih" + id).val('0');
                    }
                }
            }
        }
        hetang();
    }

    function hetang() {
        const eJumlah = $("#vjumlah");
        let vJumlah = eJumlah.val().toString();
        vJumlah = vJumlah.replaceAll("Rp. ", "");
        var vjmlbyr = parseFloat(formatulang(vJumlah));
        var vlebihitem = vjmlbyr;
        let vtotkredit =0;
        for (a = 1; a <= $('#jml').val(); a++) {
            if (typeof $("#vjumlah" + a).val() !== 'undefined') {
                vnota = parseFloat(formatulang($("#vsisa" + a).val()));
                vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                vbiayaitem = parseFloat(formatulang($("#vbiaya" + a).val()));
                v_pph = 0; //parseFloat(formatulang($("#v_pph" + a).val())) || 0;
                vnota = parseFloat(vnota) - parseFloat(v_pph);                
                vjmlitem = isNaN(vjmlitem) ? 0 : vjmlitem;
                vbiayaitem = isNaN(vbiayaitem) ? 0 : vbiayaitem;

                vtotkredit += vbiayaitem;
                vsisaitem = vnota - vbiayaitem - vjmlitem;                

                if (vsisaitem < 0) {
                    swal('"Jumlah bayar tidak bisa lebih besar dari nilai nota (sisa) !!!!!"');                    
                    $("#vjumlah" + a).val(0);
                    $("#vbiaya" + a).val(0);
                    vtotkredit -= vbiayaitem;
                    vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                    vsisaitem = parseFloat(formatulang($("#vsisa" + a).val())) - parseFloat(v_pph);
                }
                
                vlebihitem = vlebihitem - vjmlitem;                
                if (vlebihitem < 0) {
                    vlebihitem = vlebihitem + vjmlitem;
                    vsisaitem = vnota -vbiayaitem - vlebihitem;
                    swal("Jumlah item tidak bisa lebih besar dari nilai bayar !!!!!");
                    $("#vjumlah" + a).val(formatcemua(vlebihitem));
                    $("#vbiaya" + a).val(0);
                    vjmlitem = parseFloat(formatulang($("#vjumlah" + a).val()));
                    vlebihitem = 0;
                }
                
                $("#vsesa" + a).val(formatcemua(vsisaitem));
                $("#vlebih" + a).val(formatcemua(vlebihitem));
            }
        }
        console.log(vJumlah);
        console.log(vlebihitem);
        $("#sisajumlah").val(formatcemua(vlebihitem));
        $("#jumlahbayar").val(formatcemua(vjmlbyr - vlebihitem));
        $("#vlebih").val(formatcemua(vlebihitem));
        $("#vjumlahkredit").val('Rp. ' + formatcemua(vtotkredit));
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
            if ($('#jml').val()==0) {
                swal('Isi item minimal 1!');
                return false;
            }else{
                $("#tabledatay tbody tr").each(function() {
                    let id = $(this).find('input[id^="idnota"]').attr('id').replace('idnota','');

                    let nota  = $("#idnota"+id).val();
                    let bayar = parseFloat(formatulang($("#vjumlah"+id).val())) || 0;
                    if (!nota) {
                        swal('Maaf :(','No. Nota tidak boleh kosong!','error');
                        ada = true;
                        return false;
                    }
                    if (bayar <= 0) {
                        swal('Maaf :(','Jumlah Bayar Tidak Boleh Kosong Atau 0!','error');
                        ada = true;
                        return false;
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
                                    swal("Sukses!", "No Dokumen : "+data.kode+", Berhasil Disimpan :)", "success"); 
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("disabled", false);
                                }else if (data.sukses=='ada') {
                                    swal("Maaf :(", "No Dokumen : "+data.kode+", Sudah Ada :(", "error");   
                                }else{
                                    swal("Maaf :(", data.message, "error"); 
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
</script>
