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
                            <div class="col-md-3">
                                <label for="ibagian">Bagian Pembuat</label>
                                <input type="hidden" name="id" id="id" value="" readonly>
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row):?>
                                            <option value="<?= $row->i_bagian;?>">
                                                <?= $row->e_bagian_name;?>
                                            </option>
                                        <?php endforeach; 
                                    } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="i_document">Nomor Dokumen</label>
                                <div class="input-group">
                                    <input type="text" name="idocument" required="" id="ialokasi" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number;?>" maxlength="25" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span>
                                </div>
                                <span class="notekode">Format : (<?= $number;?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> 
                            </div>
                            <div class="col-md-2">
                                <label for="ddocument">Tanggal Dokumen</label>
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" value="<?= date("d-m-Y"); ?>" required readonly>
                            </div>
                            <div class="col-md-2">
                                <label for="ireferensi">Nomor Referensi</label>
                                <input type="hidden" id="idkn" name="idkn" required="" value="<?= $data->id; ?>">
                                <input type="text" id="ireferensi" name="ireferensi" class="form-control input-sm" required="" readonly value="<?= $data->i_document; ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="drefrensi">Tanggal Referensi</label>
                                <input type="text" id="drefrensi" name="drefrensi" class="form-control input-sm" readonly value="<?= $data->d_document; ?>">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-3">
                                <label for="idcustomer">Nama Customer</label>
                                <input type="hidden" id="idcustomer" required="" name="idcustomer" value="<?= $data->id_customer;?>">
                                <input type="hidden" id="ecustomer" required="" name="ecustomer" value="<?= $data->e_customer_name;?>">
                                <input type="text" required="" class="form-control input-sm" readonly value="<?= $data->e_customer_name.' ('.$data->i_customer.')';?>">
                            </div>

                            <div class="col-md-3">
                                <label>Alamat</label>
                                <textarea type="text" class="form-control input-sm" readonly><?= $data->e_customer_address;?></textarea>
                            </div>

                            <div class="col-md-3">
                                <label>Kota</label>
                                <input type="text" class="form-control input-sm" readonly value="<?= $data->e_city_name;?>">
                            </div>

                            <div class="col-md-3">
                                <label for="eremarkh">Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <label>Jumlah KN (Voucher) : </label>
                                <input type="text" id="vjumlah" name="vjumlah" class="form-control input-sm" value="<?= number_format($data->v_sisa);?>" readonly>
                                <input type="hidden" id="vjumlahsisa" name="vjumlahsisa" class="form-control input-sm text-right" value="<?= number_format($data->v_sisa);?>" readonly>
                                <input type="hidden" id="vjumlahlebih" name="vjumlahlebih" class="form-control input-sm text-right" value="0" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="jumlahbayar">Jumlah Bayar</label>
                                <input type="text" id="jumlahbayar" class="form-control input-sm" value="Rp. 0" readonly>               
                            </div>
                            <div class="col-md-3">
                                <label for="sisajumlah">Sisa</label>
                                <input type="text" id="sisajumlah" class="form-control input-sm" value="Rp. <?= number_format($data->v_sisa, 0, ".", ",") ?>" readonly>               
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save" ></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform/indexkn/<?= $dfrom."/".$dto;?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>
                            <div class="col-md-4">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm" disabled><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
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
                <button type="button" id="addrow<?= $i_menu ?>" class="btn btn-info btn-sm mr-2" style="width:120px;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item
                </button>
                <button type="button" id="addrowAuto<?= $i_menu ?>" class="btn btn-success btn-sm mr-3" style="width:120px; display:none;">
                    <i class="fa fa-plus"></i>&nbsp;&nbsp;Item Auto
                </button>
            </div>
        </div>
        
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay<?= $i_menu ?>" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%;">No</th>
                            <th class="text-center" width="15%;">No. Nota</th>
                            <th class="text-center" width="11%;">Tgl. Nota</th>
                            <th class="text-center" width="12%;">Nilai</th>
                            <th class="text-center" width="12%;">Bayar</th>
                            <th class="text-center" width="12%;">Sisa</th>
                            <th class="text-center" width="12%;">Lebih</th>
                            <th class="text-center" width="17%;">Keterangan</th>
                            <th class="text-center" width="3%">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <!-- <tfoot>
                        <tr>
                            <td class="text-right" colspan="6">Jumlah KN :</td>
                            <td>
                                <input type="text" id="vjumlah" name="vjumlah" class="form-control input-sm text-right" value="<?= number_format($data->v_sisa);?>" readonly>
                                <input type="hidden" id="vjumlahsisa" name="vjumlahsisa" class="form-control input-sm text-right" value="<?= number_format($data->v_sisa);?>" readonly>
                                <input type="hidden" id="vjumlahlebih" name="vjumlahlebih" class="form-control input-sm text-right" value="0" readonly>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot> -->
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
                            <th>Sisa</th>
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
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });

        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date',0,null,<?= date_closing($folder) ?>);
        number();    
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/    
    $('#ibagian, #ddocument').change(function(event) {
        number();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/    
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl' : $('#ddocument').val(),
                'ibagian' : $('#ibagian').val(),
            },
            url: '<?= base_url($folder.'/cform/number'); ?>',
            dataType: "json",
            success: function (data) {
                $('#ialokasi').val(data);
            },
            error: function () {
                swal('Error :)');
            }
        });
    } 
    
    $('#send').click(function(event) {
        if ($('#id').val()) {
            statuschange('<?= $folder;?>',$('#id').val(),'2','<?= $dfrom."','".$dto;?>');
        } else {
            swal("Maaf :(", "Simpan Data Terlebih Dahulu.", "warning");
        }
    });

    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/    
    $('#ceklis').click(function(event) {
        if($('#ceklis').is(':checked')){
            $("#ialokasi").attr("readonly", false);
        }else{
            $("#ialokasi").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/    
    $( "#ialokasi" ).keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode' : $(this).val(),
                'ibagian' : $('#ibagian').val(),
            },
            url: '<?= base_url($folder.'/cform/cekkode'); ?>',
            dataType: "json",
            success: function (data) {
                if (data==1) {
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

    /** SHOW MODAL LIST NOTA */
    $("#addrow<?= $i_menu ?>").on("click", function() {
        let id_customer = $('#idcustomer').val();

        if (!id_customer) {
            swal("Maaf :(", "Pilih Customer Terlebih Dahulu.", "warning");
            return false;
        }
        
        $("#modal-data-nota<?= $i_menu ?>").modal('show');
        datatable_listNota(id_customer);
    });

    let selectedItems = {};
    function datatable_listNota(id_customer) {
        
        var column = 5;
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

                        $('#tabledatay<?= $i_menu ?> tbody').empty();
                        $('#jml').val(0);
                        
                        // JUMLAH SISA BALIKIN LAGI SAMA KAYA SALDO KARENA DIMULAI DARI AWAL LAGI
                        $('#vjumlahsisa').val($('#vjumlah').val());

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
                            i_document: this.dataset.i_document,
                            d_document: this.dataset.d_document,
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

    function appendItem(el) {
        let i = $('#jml').val();
        i++;

        $('#jml').val(i);
        var no       = $('#tabledatay<?= $i_menu ?> tbody tr').length;
        let id_nota  = el.id;
        let i_document   = el.i_document;
        let d_document    = el.d_document;
        let v_sisa    = el.v_sisa;


        let html = `
            <tr>
                <td class="text-center">
                    <spanx id="snum${i}">${no+1}</spanx>
                </td>
                <td>
                    <input type="hidden" id="idnota${i}" name="idnota${i}" value="${id_nota}" class="form-control" readonly>
                    <input type="text" id="nota${i}" value="${i_document}" class="form-control" readonly>
                </td>
                <td>
                    <input type="text" readonly class="form-control input-sm" name="dnota${i}" id="dnota${i}" value="${d_document}"/>
                </td>
                <td>
                    <input type="text" readonly class="form-control input-sm text-right" name="vnilai${i}" id="vnilai${i}" value="${formatcemua(v_sisa)}"/>
                </td>
                <td>
                    <input type="text" id="vbayar${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="vbayar${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); reformat(this); hitung();">
                </td>
                <td>
                    <input type="text" readonly class="form-control input-sm text-right" name="vsisa${i}" id="vsisa${i}" value="0"/>
                </td>
                <td>
                    <input type="text" readonly class="form-control input-sm text-right" name="vlebih${i}" id="vlebih${i}" value="0"/>
                </td>
                <td>
                    <input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/>
                </td>
                <td class="text-center">
                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
            </tr>
        `;
        $('#tabledatay<?= $i_menu ?> tbody').append(html);

        let jumlahSisa = parseInt(formatulang($('#vjumlahsisa').val())) || 0;

        let nilaiBayar = 0;
        console.log(jumlahSisa);
        if (jumlahSisa > v_sisa) {
            nilaiBayar = v_sisa;
        } else if (jumlahSisa > 0) {
            nilaiBayar = jumlahSisa;
        }

        $('#vbayar'+i).val(formatcemua(nilaiBayar));

        hitung();
    }

    $("#tabledatay<?= $i_menu ?>").on("click", ".ibtnDel", function (event) {
        let row = $(this).closest("tr");
        row.remove();

        $('#jml').val($('#tabledatay<?= $i_menu ?> tbody tr').length);
        
        let id = row.find('input[name^="idnota"]').val();
        if (selectedItems[id]) {
            delete selectedItems[id];
        }
        console.log($('#jml').val());
        obj = $('#tabledatay<?= $i_menu ?> tr:visible').find('spanx');
        $.each( obj, function( key, value ) {
            id = value.id;
            $('#'+id).html(key+1);
        });        
        hitung();
    })

    /** BUTTON AUTO ADDROW */
    $('#addrowAuto<?= $i_menu ?>').on('click', function(){
        let id_customer = $('#idcustomer').val();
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
                            $('#tabledatay<?= $i_menu ?> tbody').empty();
                            $('#jml').val(0);

                            // JUMLAH SISA BALIKIN LAGI SAMA KAYA SALDO KARENA DIMULAI DARI AWAL LAGI
                            $('#vjumlahsisa').val($('#vjumlah').val());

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
    });

    /*----------  HITUNG NILAI  ----------*/
    function hitung(){
        var vjmlbyr     = parseFloat(formatulang($('#vjumlah').val()));
        var vlebihitem  = vjmlbyr;
        var vjmlsisa    = 0;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if(typeof $('#idnota'+i).val() != 'undefined'){
                vnota = parseFloat(formatulang($('#vnilai'+i).val()));
                if (!isNaN(parseFloat($('#vbayar'+i).val()))){
                    vjmlitem = parseFloat(formatulang($('#vbayar'+i).val()));
                }else{
                    vjmlitem = 0;
                }
                vsisaitem = vnota - vjmlitem;
                if (vsisaitem < 0) {
                    swal("Maaf :(","Jumlah bayar tidak bisa lebih besar dari nilai nota !!!!!","error");
                    $('#vbayar'+i).val(0);
                    vjmlitem = parseFloat(formatulang($('#vbayar'+i).val()));
                    vsisaitem = parseFloat(formatulang($('#vnilai'+i).val()));
                }
                vlebihitem = vlebihitem - vjmlitem;
                if (vlebihitem < 0) {
                    vlebihitem = vlebihitem + vjmlitem;
                    vsisaitem = vnota - vlebihitem;
                    swal("Maaf :(","Jumlah item tidak bisa lebih besar dari nilai bayar !!!!!","error");
                    $('#vbayar'+i).val(formatcemua(vlebihitem));
                    vjmlitem = parseFloat(formatulang($('#vbayar'+i).val()));
                    vlebihitem = 0;
                }
                vjmlsisa += vjmlitem; 
                $('#vsisa'+i).val(formatcemua(vsisaitem));
                $('#vlebih'+i).val(formatcemua(vlebihitem));
            }
        }
        
        $("#sisajumlah").val(formatcemua(vlebihitem));
        $("#jumlahbayar").val(formatcemua(vjmlbyr - vlebihitem));
        $("#vjumlahsisa").val(formatcemua(vjmlbyr-vjmlsisa));
        $("#vjumlahlebih").val(formatcemua(vlebihitem));
    }
    /*----------  END HITUNG NILAI  ----------*/  

    $("#submit").click(function(event) {
        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;
            if ($('#jml').val()==0) {
                swal('Isi item minimal 1!');
                return false;
            }else{
                $("#tabledatay<?= $i_menu ?> tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val()=='' || $(this).val()==null) {
                            swal('Maaf :(','No. Nota tidak boleh kosong!','error');
                            ada = true;
                        }
                    });
                    $(this).find("td .inputitem").each(function() {
                        if ($(this).val()=='' || $(this).val()==null || $(this).val()==0) {
                            swal('Maaf :(','Jumlah Bayar Tidak Boleh Kosong Atau 0!','error');
                            ada = true;
                        }
                    });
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
    })

</script>