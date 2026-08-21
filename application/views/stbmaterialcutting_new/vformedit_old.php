<style type="text/css">
    .font {
        font-size: 12px;
    }

    table-detail td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }    

     .modal-lg, .modal-xl {
        max-width: 90vw !important;
    }

</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-pencil mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Bagian Penerima</label>
                            <div class="col-sm-3">
                                <select name="i_bagian" id="i_bagian" required="" class="form-control select2">
                                    <option value="<?= trim($data->i_bagian); ?>"><?= $data->e_bagian_name; ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_document; ?>">
                                    <input type="hidden" id="id_document" name="id_document" value="<?= $data->id; ?>">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= $data->date_document; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="i_bagian_receive" required="" id="i_bagian_receive" class="form-control select2">
                                    <?php if ($bagian_receive) {
                                        foreach ($bagian_receive->result() as $key) { ?>
                                            <?php if ($key->i_bagian == $data->i_bagian_receive) { ?>
                                                <option value="<?= trim($key->i_bagian); ?>" selected><?= $key->e_bagian_name; ?></option>
                                            <?php } ?>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-12">
                                <textarea type="text" id="e_remark" name="e_remark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-sm-2">
                                    <button type="button" id="btn-show-modal" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="row">
            <div class="col-sm-2">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
        </div>
        <div class="table-responsive">
            <table id="table-detail" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                    <th class="text-center" width="3%;">No</th>
                        <th>WIP</th>
                        <th>Nama WIP</th>
                        <th>Warna</th>
                        <th>Size</th>
                        <th>Material</th>
                        <th>Nama Material</th>
                        <th>Satuan</th>
                        <th>Gelaran</th>
                        <th class="text-right" width="8%;">Stock</span></th>
                        <th class="text-right" width="8%;">QTY Kirim</th>
                        <th width="15%;">Keterangan</th>
                        <th width="3%;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php $i = 0;
                    if ($datadetail) {
                        foreach ($datadetail as $key) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><b><?= $i; ?></b></spanx>
                                    <?php $id_item = $key->id_product_wip . '|' . $key->id_material. '|' . $key->id_forecast_cutting ?>
                                    <input type="hidden" value="<?= $id_item ?>" id="id_item<?= $i ?>">
                                    <input type="hidden" value="<?= $key->id_forecast_cutting ?>" id="id_forecast_cutting<?= $i ?>">
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $key->id_product_wip;?>" name="id_product_wip<?= $i; ?>">
                                    <?= $key->i_product_wip;?>
                                </td>
                                <td>
                                    <?= $key->e_product_wipname;?>
                                </td>
                                <td><?= $key->e_color_name;?></td>
                                <td><?= $key->e_size_remark?></td>
                                <td>
                                    <input type="hidden" value="<?= $key->id_material;?>" name="id_material<?= $i; ?>" id="id_material<?= $i; ?>">
                                    <input type="hidden" value="<?= $key->i_material;?>" name="i_material<?= $i; ?>" id="i_material<?= $i; ?>">
                                    <?= $key->i_material;?>
                                </td>
                                <td>
                                    <?= $key->e_material_name;?>
                                </td>
                                <td>
                                    <?= $key->e_satuan_name;?>
                                </td>
                                <td>
                                    <?= $key->v_gelar;?>
                                </td>
                                <td class="text-right">
                                    <?= number_format($key->n_stock, 4, ".", "") ?>
                                </td>
                                <td>
                                    <input value="<?= $key->n_quantity; ?>" type="number" id="n_quantity<?= $i; ?>" class="form-control text-right input-sm inputqty <?= $key->id_material; ?>" autocomplete="off" name="n_quantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hetang(<?= $i; ?>);" onchange="hetang(<?= $i; ?>);">
                                    <input value="<?= $key->n_stock; ?>" type="hidden" id="n_stock<?= $i; ?>" name="n_stock<?= $i; ?>">
                                </td>
                                <td><input value="<?= $key->e_remark ?>" type="text" class="form-control input-sm" name="e_remark_item<?= $i; ?>" id="e_remark_item<?= $i; ?>" placeholder="Isi keterangan jika ada!" /></td>
                                <td class="text-center">
                                    <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">

    <div class="modal" id="myModal" role="dialog">
        <div class="modal-dialog modal-xl">
            <!-- Modal content-->
            <div class="modal-content panel">
                <div class="modal-header">
                    <div class="col-md-4">
                        <div class="form-group row">
                            <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                            <div class="col-sm-5">
                                <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= date('d-m-Y', strtotime($dfrom)) ?>">
                            </div>
                            <div class="col-sm-5">
                                <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= date('d-m-Y', strtotime($dto)) ?>">
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-info btn-sm" onclick="initTable('table_referensi')"><i class="fa fa-search fa-lg mr-2"></i>Cari</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive pb-4" id="tabledata_wrapper"></div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" onclick="addItem()" class="btn btn-info btn-sm" data-dismiss="modal">Tambah</button>
                    <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    $(document).ready(function() {
        fixedtable($('#tabel'));
        /*----------  Load Form Validation  ----------*/
        // $('#cekinputan').validate({
        //     errorClass: "my-error-class",
        //     validClass: "my-valid-class"
        // });
        $('.select2').select2();
        /*Tidak boleh lebih dari hari ini*/
        // showCalendar('.date', null, 0);
        showCalendar2('.date', null, 0, <?= date_closing($folder); ?>);
        $("#dfrom").change(function() {
            var dfrom = splitdate($(this).val());
            var dto = splitdate($('#dto').val());
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                    $('#dfrom').val('');
                }
            }
        });

        $("#dto").change(function() {
            var dto = splitdate($(this).val());
            var dfrom = splitdate($('#dfrom').val());
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                    $('#dto').val('');
                }
            }
        });

        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id_document').val(), '2', '<?= $dfrom . "','" . $dto ?>' , '<?= $is_old ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id_document').val(), '1', '<?= $dfrom . "','" . $dto ?>' , '<?= $is_old ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id_document').val(), '5', '<?= $dfrom . "','" . $dto ?>');
        });

        $("#dfrom, #dto").change(function(event) {
            clear_table();
        });

        // for (let i = 1; i <= $('#jml').val(); i++) {
        //     $(`#id_material${i}`).select2({
        //         placeholder: 'Cari Kode / Nama Material',
        //         allowClear: true,
        //         width: "100%",
        //         type: "POST",
        //         ajax: {
        //             url: '<?= base_url($folder . '/cform/product/'); ?>',
        //             dataType: 'json',
        //             delay: 250,
        //             data: function(params) {
        //                 var query = {
        //                     q: params.term,
        //                     dfrom: $('#dfrom').val(),
        //                     dto: $('#dto').val(),
        //                     i_bagian: $('#i_bagian').val(),
        //                 }
        //                 return query;
        //             },
        //             processResults: function(data) {
        //                 return {
        //                     results: data,
        //                 };
        //             },
        //             cache: true
        //         }
        //     });
        // }

        /**
         * Tambah Item Khusus Makloon
         */

        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            i++;
            $("#jml").val(i);
            var no = $('table-detail .tr').length;
            var newRow = $('<tr>');
            var cols = "";
            var col = "";
            cols += `<td class="text-center"><spanx id="snum${i}"><b>${(no+1)}</b></spanx></td>
            <td><select data-nourut="${i}" id="id_material${i}" class="form-control input-sm" name="id_material${i}" onchange="get_stock(${i});"></select></td>
            <td>
                <input type="number" id="n_quantity${i}" class="form-control text-right input-sm inputqty" autocomplete="off" name="n_quantity${i}" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="0" onkeyup="hetang(${i});" onchange="hetang(${i});">
                <input value="0" type="hidden" id="n_stock${i}" name="n_stock${i}">
            </td>
            <td><input type="text" class="form-control input-sm" name="e_remark_item${i}" id="e_remark_item${i}" placeholder="Isi keterangan jika ada!"/></td>
            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
            newRow.append(cols);
            // $("#table").append(newRow);
            $("table-detail tr:first").after(newRow);
            restart();
            $(`#id_material${i}`).select2({
                placeholder: 'Cari Kode / Nama Material',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            dfrom: $('#dfrom').val(),
                            dto: $('#dto').val(),
                            i_bagian: $('#i_bagian').val(),
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data,
                        };
                    },
                    cache: true
                }
            })
            /* .change(function(event) {
                            var z = $(this).data('nourut');
                            
                        }) */
            ;
        });

        $("#table-detail").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            var obj = $('table-detail tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });
    });

    /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
    $("#submit").click(function(event) {
        var ada = false;
        for (let i = 1; i <= $('#jml').val(); i++) {
            var qty = parseFloat($('#n_quantity' + i).val());
            var stock = parseFloat($('#n_stock' + i).val());
            var i_material = $('#i_material'+i).val();
            var id_material = $('#id_material'+i).val();
            var total = total_input(id_material);
            if ( total > stock) {
                swal("Maaf :(", "Jumlah "+ i_material +" = " + total + ", tidak boleh lebih dari stock = " + stock + "", "error");
                $('#n_quantity' + i).val(0);
                ada = true;
            }      
        }
        if (!ada) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                /* if ($('#jml').val() == 0) {
                    swal('Isi item minimal 1!');
                    return false;
                } else { */
                swal({
                    title: "Update Data Ini?",
                    // text: "Anda Dapat Membatalkannya Nanti",
                    text: "Jika ada Qty yang 0 data tersebut tidak akan tersimpan",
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
                        url: '<?= base_url($folder . '/cform/update_old/'); ?>',
                        dataType: "json",
                        success: function(data) {
                            if (data.sukses == true) {
                                swal("Sukses!", "No Dokumen : " + data.kode +
                                    ", Berhasil Diupdate :)", "success");
                                $("input").attr("disabled", true);
                                $("select").attr("disabled", true);
                                $("#submit").attr("disabled", true);
                                $("#addrow").attr("disabled", true);
                                $("#send").attr("disabled", false);
                            } else if (data.sukses == 'ada') {
                                swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                            } else {
                                swal("Maaf :(", "No Dokumen : " + data.kode +
                                    ", Gagal Diupdate :(", "error");
                            }
                        },
                        error: function() {
                            swal("Maaf", "Data Gagal Diupdate :(", "error");
                        }
                    });
                });
                // }
            }
        }
        return false;
    });

    function toge(i) {
        $('.cat_' + $(".toggler" + i).attr('data-prod-cat')).toggle();
        //Remove the icon class
        if ($(".toggler" + i).find('i').hasClass('fa-eye-slash')) {
            //then change back to the original one
            $(".toggler" + i).find('i').removeClass('fa-eye-slash').addClass($(".toggler" + i).data('icon-name'));
        } else {
            //Remove the cross from all other icons
            $('.faq-links').each(function() {
                if ($(".toggler" + i).find('i').hasClass('fa-eye-slash')) {
                    $(".toggler" + i).find('i').removeClass('fa-eye-slash').addClass($(".toggler" + i).data('icon-name'));
                }
            });
            $(".toggler" + i).find('i').addClass('fa-eye-slash').removeClass($(".toggler" + i).data('icon-name'));
        }
    }

    function get_stock(z) {
        $.ajax({
            type: "post",
            data: {
                'id_material': $('#id_material' + z).val(),
                'dfrom': $('#dfrom').val(),
                'dto': $('#dto').val(),
                'i_bagian': $('#i_bagian').val(),
            },
            url: '<?= base_url($folder . '/cform/get_stock'); ?>',
            dataType: "json",
            success: function(data) {
                $('#n_stock' + z).val(data['detail'][0]['n_stock']);
                var ada = false;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ((($('#id_material' + x).val()) == $('#id_material' + z).val()) && (z != x)) {
                        swal("kode barang sudah ada !!!!!");
                        ada = true;
                        break;
                    }
                }
                if (ada) {
                    $('#id_material' + z).val('');
                    $('#id_material' + z).html('');
                }
                // alert(z);
                $('#n_quantity' + z).focus();
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function restart() {
        var obj = $('table-detail tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function clear_table() {
        // $('#table'),remove();
        // $('table-detail > tbody').remove();

        // $("table-detail > tr:eq(1)").remove();
        $("table-detail tr:gt(0)").remove();
        // $('#tableBody').find('tr').remove();
        $('#jml').val(0);
    }

    function hetang(i) {
        console.log(i);
        var qty = parseFloat($('#n_quantity' + i).val());
        var qty_sisa = parseFloat($('#n_quantity_sisa' + i).val());
        var stock = parseFloat($('#n_stock' + i).val());
        var i_material = $('#i_material'+i).val();
        var id_material = $('#id_material'+i).val();
        var total = total_input(id_material);
        if ( total > stock) {
            swal("Maaf :(", "Jumlah "+ i_material +" = " + total + ", tidak boleh lebih dari stock = " + stock + "", "error");
            $('#n_quantity' + i).val(0);
        }
    }

    function total_input(id_material) {
        var sum = 0;
        $('.'+id_material).each(function(){
            sum += parseFloat(this.value);
        });
        return sum;
    }

    let CART_EDIT = [];
    $('#btn-show-modal').on('click', function() {         
        const bagianReceive = $('#i_bagian_receive').val();
        
        $('#myModal').on('shown.bs.modal', function() {
            let tableRef = 'table_referensi';
            if (!$.fn.DataTable.isDataTable('#'+tableRef)) {
                initTable(tableRef);              
            }
        });
        $('#myModal').modal('show');
    })

    $(document).off('change', '.cekbok').on('change', '.cekbok', function() {
        const dataId = $(this).attr('data-id');
        const row = $(this).closest('tr');
        const idMaterial = row.children().find('input[name*="id_material"]').val();
        const idProductWip = row.children().find('input[name*="id_product_wip"]').val();
        const iPeriode = row.children().find('input[name*="i_periode"]').val();
        const idForecast = row.children().find('input[name*="id_forecast"]').val();
        const iProductWip = row.closest('tr').find('td')[3].innerText;
        const eProductWipname = row.closest('tr').find('td')[4].innerText;
        const eColor = row.closest('tr').find('td')[5].innerText;
        const eSize = row.closest('tr').find('td')[6].innerText;
        const iMaterial = row.closest('tr').find('td')[7].innerText;
        const eMaterialName = row.closest('tr').find('td')[8].innerText;
        const eSatuan = row.closest('tr').find('td')[9].innerText;
        const nQuantity = row.closest('tr').find('td')[10].innerText;
        const dJahit = row.closest('tr').find('td')[11].innerText;

        let data = {
            dataId: dataId,
            idMaterial: idMaterial,
            idProductWip: idProductWip,
            iPeriode: iPeriode,
            idForecast: idForecast,
            iProductWip: iProductWip,
            eProductWipname: eProductWipname,
            eColor: eColor,
            eSize: eSize,
            iMaterial: iMaterial,
            eMaterialName: eMaterialName,
            eSatuan: eSatuan,
            nQuantity: nQuantity,
            dJahit: dJahit,
        }

        if ($(this).is(':checked')) {
            // check if exists
            let isExists = false;
            CART_EDIT.map((obj) => {
                if (obj.dataId == dataId) {
                    isExists = true;
                }
            });

            if (!isExists) {
                CART_EDIT.push(data);
            }
        } else {
            CART_EDIT = CART_EDIT.filter((obj) => {
                if (obj.dataId != data.dataId) {
                    return obj
                }
            })
        }
        console.log(CART_EDIT);
    })

    
    function addItem() {    
        const iBagian = $('#i_bagian').val();
        
        CART_EDIT.map((obj) => {
            let number = $('#table-detail tbody tr').length +1;
            let idItem = `${obj.idProductWip}|${obj.idMaterial}|${obj.idForecast};`;
            let html = `<tr>
                <td>
                    <spanx id="snum${number}"><b>${number}</b></spanx>
                </td>                
                <td>${obj.iProductWip}</td>
                <td>${obj.eProductWipname}</td>
                <td>${obj.eColor}</td>
                <td>${obj.eSize}</td>
                <td>${obj.iMaterial}</td>
                <td>${obj.eMaterialName}</td>
                <td>${obj.eSatuan}</td>
                <td><span id="e_gelar${number}"></span></td>
                <td><span id="e_stock${number}"></span></td>
                <td>
                    <input type="hidden" id="id_item${number}" name="id_item${number}" value="${idItem}">
                    <input type="hidden" id="id_product_wip${number}" name="id_product_wip${number}" value="${obj.idProductWip}">
                    <input type="hidden" id="id_material${number}" name="id_material${number}" value="${obj.idMaterial}">
                    <input type="hidden" id="i_material${number}" name="i_material${number}" value="${obj.iMaterial}">
                    <input type="hidden" id="n_stock${number}" name="n_stock${number}" value="0">
                    <input type="hidden" id="id_forecast_cutting${number}"name="id_forecast_cutting${number}" value="${obj.idForecast}" >
                    <input type="number" id="n_quantity${number}" class="form-control text-right input-sm inputqty" autocomplete="off" name="n_quantity${number}" value="${obj.nQuantity}" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="hetang(${number});" onchange="hetang(${number});">
                </td>
                <td>
                    <input type="text" class="form-control input-sm" name="e_remark_item${number}" id="e_remark_item${number}" placeholder="Isi keterangan jika ada!" />
                </td>
                <td class="text-center">
                    <button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                </td>
            </tr>`;

            let isExists = false;
            $('#table-detail tbody input[id*="id_item"]').each(function() {
                if ($(this).val() == idItem) {
                    isExists = true;
                }
            })

            if (!isExists) {
                $('#table-detail tbody').append(html);

                /** set gelaran & stock */
                $.ajax({
                    type: "POST",
                    data: {id_product_wip: obj.idProductWip, id_material: obj.idMaterial},
                    url: '<?= base_url($folder . '/cform/get_v_gelar/'); ?>',
                    dataType: "json",
                    success: function(result) {
                        $('#e_gelar'+number).text(result?.v_gelar);
                    },
                });

                $.ajax({
                    type: "POST",
                    data: {id_material: obj.idMaterial, i_bagian: iBagian},
                    url: '<?= base_url($folder . '/cform/get_stock/'); ?>',
                    dataType: "json",
                    success: function(result) {
                        let nStock = result?.detail[0]?.n_stock;
                        $('#e_stock'+number).text(nStock);
                        $('#n_stock'+number).val(nStock);
                        $('#n_quantity'+number).trigger('keyup');
                    },
                });
            }
        });        
    }

    function initTable(id) {
        if ($.fn.DataTable.isDataTable('#'+id)) {
            $('#'+id).DataTable().destroy(); // Now destroy the DataTable instance
            $('#'+id).remove();
        } 
        
        // init instance table element
        const _table = `<table class="display nowrap" cellspacing="0" width="100%" id="${id}">
                            <thead>
                                <tr>
                                    <th class="text-center" width="2%">No</th>
                                    <th class="text-center" width="5%">Act</th>
                                    <th class="text-center">No FC</th>
                                    <th>WIP</th>
                                    <th>Nama WIP</th>
                                    <th>Warna</th>
                                    <th>Size</th>
                                    <th>Material</th>
                                    <th>Nama Material</th>
                                    <th>Satuan</th>
                                    <th class="text-right">FC Cutting</th>
                                    <th>Tanggal Jahit</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>`;
        $('#tabledata_wrapper').append(_table);

        //load data from backend
        const dfrom = $('#dfrom').val();
        const dto = $('#dto').val();
        const tujuan = $('#i_bagian_receive').val();
        const url = base_url + '<?= $folder; ?>/Cform/data_fccutting/'+dfrom+'/'+dto+'/'+tujuan;
        datatablecekbok('#'+id, url);
    }

</script>
