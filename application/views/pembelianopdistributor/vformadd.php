<style>
    #tabledata th:nth-child(4),
    #tabledata td:nth-child(4) {
        text-align: center;
    }

    #tabledata td:nth-child(6) {
        text-align: right;
    }

    #tabledata td:nth-child(7) {
        text-align: center;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/tambah'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label>
                        <label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input type="text" id="dfrom" name="dfrom" class="form-control input-sm date" required value="<?= date("d-m-Y", strtotime($dfrom1));; ?>" readonly placeholder="Date From">
                        </div>
                        <div class="col-sm-5">
                            <input type="text" id="dto" name="dto" class="form-control input-sm date" required value="<?= date("d-m-Y", strtotime($dto1));; ?>" readonly placeholder="Date To">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                    <input type="hidden" id="i_document" name="i_document" value="">
                    <input type="hidden" id="i_bagian" name="i_bagian" value="">
                    <input type="hidden" name="id" id="id" value="">
                </div>

                <!-- Modal -->
                <div class="modal" id="myModal" role="dialog">
                    <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title" style="text-align:center;"><b>Pilih Supplier</b></h4>
                            </div>
                            <div class="modal-body">
                                <select id="i_supplier" name="i_supplier" class="form-control select2" style="width:100%;" onchange="gettmp(this.value);"></select>
                            </div>
                            <div class="modal-footer">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="text-left font-italic" style="color: #d9534f!important">
                                            *Jika Supplier tidak terdaftar, pastikan sudah input harga di
                                            <a href="javascript:void(0)" style="font-weight: 600" id="btn-redirect">
                                                Master Harga Beli Produk Per Supplier
                                            </a>
                                        </p>
                                    </div>
                                    <div class="col-12">
                                        <button type="button" id="proses_supplier" class="btn btn-info btn-sm" data-dismiss="modal">Proses</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal -->
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th width="15%;">Gudang / Customer</th>
                            <th width="15%;">No Referensi</th>
                            <th width="10%;">Tgl. Referensi</th>
                            <!-- <th width="40%;">Barang</th>
                            <th width="10%;">Quantity</th> -->
                            <th width="7%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row mt-4">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="check();"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <span class="notekode"><b>Note : </b></span><br>
                            <span class="notekode">* Jika barang hilang setelah memproses SPMB -> Harap mengisi master harga barang untuk supplier yang di pilih.</span><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data_referensi/<?= $dfrom . '/' . $dto; ?>');
        // datatablecekbok('#tabledata', base_url + '<?= $folder; ?>/Cform/data_referensi/<?= $dfrom . '/' . $dto; ?>');
        datatablecekbok('#tabledata', base_url + '<?= $folder; ?>/Cform/data_referensi_header/<?= $dfrom . '/' . $dto; ?>');

        /*var table = $('#tabledata').DataTable({
          'ajax': '<?= $folder; ?>/Cform/data_referensi/<?= $dfrom . '/' . $dto; ?>',
          'columnDefs': [
             {
                'targets': 6,
                'checkboxes': {
                   'selectRow': true
                }
             }
          ],
          'select': {
             'style': 'multi'
          }
        });
        table.on('draw.dt', function () {
            var info = table.page.info();
            table.column(0, { search: 'applied', order: 'applied', page: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });*/


        // showCalendar('.date');
        showCalendar2('.date', null, 0, <?= date_closing($folder) ?>);
        $(".select2").select2();
        // $('#i_supplier').select2({
        //     placeholder: "Pilih Supplier",
        // });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    }); /* end document ready */

    $(document).on('click', '#btn-redirect', function() {
        $('#myModal').modal('hide');
        setTimeout(() => {
            show('mst-hargabeliproduk/cform/index', '#main');
        }, 200)
    })

    function onlyUnique(value, index, self) {
        return self.indexOf(value) === index;
    }

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    function check() {
        let allProduct = [];
        let allChecked = $('#id').val().split(',');
        allChecked.map((obj) => {
            let [idSPMB, idSPMBItem, idSPB, idSPBItem, idProduct] = obj.split('|');
            allProduct.push(idProduct);
        });

        allProduct = allProduct.filter(onlyUnique);
        console.log(allProduct);
        callswal(allProduct);
    }

    function gettmp(id) {
        $("#supptmp").val(id);
    }

    function callswal(id_product) {
        // console.log('callswal');

        $('#myModal').on('shown.bs.modal', function() {
            $('#i_supplier').select2({
                placeholder: "Pilih Supplier",
                dropdownParent: $('#myModal'),
                minimumResultsForSearch: 10,
                allowClear: true,
                ajax: {
                    type: 'POST',
                    url: '<?= base_url($folder . '/cform/getsup'); ?>',
                    dataType: 'json',
                    data: {
                        'id_product': id_product
                    },
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
        });
        $('#myModal').modal('show');
    }

    $('#proses_supplier').click(function() {

        if ($('#i_supplier').val() == null || $('#i_supplier').val() == '') {
            swal('Perhatian', 'Supplier belum diisi!', 'warning');
            return false;
        }

        let id_spmb_item = [];
        let id_spb_item = [];

        let allChecked = $('#id').val().split(',');
        allChecked.map((obj) => {
            let [idSPMB, idSPMBItem, idSPB, idSPBItem, idProduct] = obj.split('|');
            id_spmb_item.push(idSPMBItem);
            id_spb_item.push(idSPBItem);
        });

        id_spmb_item = id_spmb_item.filter(onlyUnique);
        id_spb_item = id_spb_item.filter(onlyUnique);
        $.ajax({
            type: "post",
            data: {
                'i_supplier': $('#i_supplier').val(),
                'id_spmb_item': id_spmb_item,
                'id_spb_item': id_spb_item,
                'dfrom': $("#dfrom").val(),
                'dto': $("#dto").val()
            },
            url: '<?= base_url($folder . '/cform/proses1'); ?>',
            dataType: "html",
            success: function(data) {
                $('#main').html(data);
            },
            error: function(data) {
                swal("Maaf", "Data kosong", "error");
            }
        });
    });

    // function callswal(ipp, ibagian){
    //     $('#ipp').val(ipp);
    //     $('#ibagian').val(ibagian);
    //     $.ajax({
    //         type: "POST",
    //         url: "<?php echo site_url($folder . '/Cform/getsup'); ?>",
    //         data:{
    //             'ipp': ipp,
    //             'ibagian' : ibagian,
    //         },
    //         dataType: 'json',
    //         success: function(data){
    //             $("#i_supplier").html(data.kop);
    //             if (data.kosong=='kopong') {
    //                 $("#submit").attr("disabled", true);
    //             }else{
    //                 $("#submit").attr("disabled", false);
    //                 swal({ 
    //                     html:$('#content').html(), 
    //                     title:'Pilih Supplier', 
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Proses',
    //                     showLoaderOnConfirm: true,
    //                 }).then(function(i_supplier) {
    //                     if($("#supptmp").val() != ''){
    //                         $.ajax({
    //                             type: "post",
    //                             data: {
    //                                 'i_supplier'  : $("#supptmp").val(),
    //                                 'ibagian'    : $("#ibagian").val(),
    //                                 'ipp'        : $("#ipp").val(),
    //                                 'dfrom'      : $("#dfrom").val(),
    //                                 'dto'        : $("#dto").val()
    //                             },
    //                             url: '<?= base_url($folder . '/cform/proses1'); ?>',
    //                             dataType: "html",
    //                             success: function (data) {
    //                                 $('#main').html(data);
    //                                 $('#content').attr("hidden",true);
    //                             },
    //                             error: function (data) {
    //                                 swal("Maaf", "Data kosong", "error");
    //                             }
    //                         });
    //                     }else{
    //                         $.ajax({
    //                             success: function (data) {
    //                                 swal("Maaf", "Data kosong, Supplier Tidak Terdaftar dalam Sistem", "error");
    //                             }
    //                         });
    //                     }
    //                 });
    //             }
    //         },
    //         error:function(XMLHttpRequest){
    //             alert(XMLHttpRequest.responseText);
    //         }
    //     });      
    // }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    });*/

    /*function getgudang(){
        $("#igudang").attr("disabled", false);
    }

    $(document).ready(function () {
        $('#igudang').select2({
            placeholder: 'Pilih Gudang',
            allowClear: true,
            ajax: {
              url: '<?= base_url($folder . '/cform/gudang'); ?>',
              dataType: 'json',
              delay: 250,          
              processResults: function (data) {
                return {
                  results: data
              };
          },
          cache: true
        }
    })
    });*/

    /*function getpp(dfrom) {
        $("#ipp").attr("disabled", false);
        var dfrom = $('#dfrom').val();
        var dto = $('#dto').val();
        var igudang = $('#igudang').val();
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getpp'); ?>",
            data:{
                'dfrom': dfrom,
                'dto':dto,
                'igudang':igudang,
            },
            dataType: 'json',
            success: function(data){
                $("#ipp").html(data.kop);
                if (data.kosong=='kopong') {
                    $("#submit").attr("disabled", true);
                }else{
                    $("#submit").attr("disabled", false);
                }
            },

            error:function(XMLHttpRequest){
                alert(XMLHttpRequest.responseText);
            }

        });
    }*/
</script>