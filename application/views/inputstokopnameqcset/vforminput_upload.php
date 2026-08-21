<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12 mb-4">
                    <div class="form-group row">
                        <label class="col-3">Pembuat Dokumen</label>
                        <label class="col-3">Nomor Dokumen</label>
                        <label class="col-3">Tanggal Dokumen</label>
                        <label class="col-3">Keterangan</label>

                        <div class="col-3">
                            <input type="hidden" name="ibagian" id="ibagian" class="form-control input-sm" value="<?= $bagian->i_bagian; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $bagian->e_bagian_name; ?>" readonly>
                        </div>

                        <div class="col-3">
                            <input type="text" name="idocument" id="i_so" class="form-control input-sm" value="<?= $idocument; ?>" readonly>
                        </div>

                        <div class="col-3">
                            <input type="text" name="ddocument" id="ddocument" class="form-control input-sm" value="<?= $ddocument; ?>" readonly>
                        </div>

                        <div class="col-3">
                            <textarea name="eremarkh" id="eremarkh" class="form-control input-sm"></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-3">
                            <button button="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <!-- <div class="col-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>  
                        </div> -->
                        <div class="col-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index2/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                        <div class="col-3">
                            <button type="button" hidden="true" id="send" onclick="changestatus('<?= $folder; ?>',$('#kode').val(),'2');" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-12 table_responsive" style="overflow-x: scroll;">
                            <table id="tabledatax" class="table color-table success-table table-bordered class" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th width="3%">No</th>
                                        <th class="10%">Kode Panel</th>
                                        <th class="10%">Nama Barang</th>
                                        <th class="5%">Jumlah SO</th>
                                        <th width="3%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0;
                                    $z = 0;
                                    if ($datadetail) {
                                        $group = "";
                                        $z = 0;
                                        $x = 0;
                                        foreach ($datadetail as $key) {
                                            $i++;
                                            $x++;

                                            if ($group !== $key['id_product_wip']) {
                                                $group = "";
                                                $x = 1;
                                            }

                                            if ($group == "") {
                                                $z++;
                                    ?>
                                                <tr id="tr<?= $z; ?>">
                                                    <td colspan="4"><b><?= $key['i_product_wip'] . ' - ' . $key['e_product_wipname'] . ' - ' . $key['e_color_name'] . ' - ' . $key['e_marker_name'] ?></b></td>
                                                    <td class="text-center"><button type="button" title="Delete" onclick="hapusdetail(<?= $z; ?>);" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                            <tr class="del<?= $z; ?>">
                                                <td class="text-center">
                                                    <spanx id="snum<?= $i; ?>"><?= $x; ?></spanx>
                                                </td>
                                                <td style="width: fit-content;">
                                                    <span style="width:fit-content"><?= $key['i_panel'] ?></span>
                                                    <input type="hidden" name="items" data-id_panel_item="<?= $key['id_panel_item'] ?>" data-n_quantity="<?= $key['n_quantity'] ?>" readonly>
                                                    <?php /*
                                            <input type="hidden" id="idpanel<?= $i ;?>" name="items[<?= $i ?>][idpanel]" value="<?= $key['id_panel_item'] ;?>">
                                            <input type="hidden" id="nquantity<?= $i ;?>" name="items[<?= $i ?>][nquantity]" value="<?= $key["n_quantity"];?>">
                                            */ ?>
                                                </td>
                                                <td style="width: fit-content;">
                                                    <span style="width:fit-content"><?= $key["i_material"] . ' - ' . $key["e_material_name"] ?></span>
                                                </td>
                                                <td>
                                                    <span><?= $key['n_quantity'] ?></span>
                                                </td>
                                            </tr>
                                    <?php
                                            $group = $key['id_product_wip'];
                                        }
                                    }
                                    ?>
                                    <input type="hidden" name="jmlh" id="jmlh" value="<?= $z; ?>">
                                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // for (var i = 1; i <= $('#jmlh').val(); i++) {
        //         $('#product'+ i).select2({
        //             placeholder: 'Cari Kode / Nama Barang',
        //             allowClear: true,
        //             width: "100%",
        //             type: "POST",
        //             ajax: {
        //                 url: '<?= base_url($folder . '/cform/barang/'); ?>',
        //                 dataType: 'json',
        //                 delay: 250,
        //                 data: function (params) {
        //                     var query   = {
        //                         q         : params.term,
        //                         ibagian   : $('#ibagian').val(),
        //                         ddocument : $('#ddocument').val(),
        //                     }
        //                     return query;
        //                 },
        //                 processResults: function (data) {
        //                     return {
        //                         results: data
        //                     };
        //                 },
        //                 cache: true
        //             }
        //         }).change(function(event) {
        //             var z = $(this).data('nourut');
        //             hapusdetail(z);
        //         /**
        //          * Cek Barang Sudah Ada
        //          * Get Harga Barang
        //          */
        //             var kode = $(this).val();
        //             var ada = true;
        //             for(var x = 1; x <= $('#jmlh').val(); x++){
        //                 if ($(this).val()!=null) {
        //                     if(($(this).val() == $('#product'+x).val()) && (z!=x)){
        //                         swal ("kode barang tersebut sudah ada !!!!!");
        //                         ada = false;
        //                         break;
        //                     } else {

        //                     }
        //                 }
        //             }
        //             if (!ada) {                
        //                 $(this).val('');
        //                 $(this).html('');
        //             }else{
        //                 $.ajax({
        //                 type: "post",
        //                 data: {
        //                     'id'         :kode,
        //                     'ibagian'    : $('#ibagian').val(),
        //                     'ddocument'  : $('#ddocument').val(),
        //                 },
        //                 url: '<?= base_url($folder . '/cform/detailbarang'); ?>',
        //                 dataType: "json",
        //                 success: function (data) {
        //                     var xx = 0;
        //                     var netr = "";
        //                     var cols1   = "";
        //                     var idproduct = kode;
        //                     for (let x = data['detail'].length; x > 0 ; x--) {
        //                         var newRow1 = $('<tr class="del'+z+'">');
        //                         cols1 += '<td class="text-center">'+x+'<input type="hidden" name="idpanel[]" value="'+data['detail'][xx]['id_panel']+'"></td>';
        //                         cols1 += '<td><input type="hidden" name="idproductwip[]" value="'+data['detail'][xx]['id_product_wip']+'">';
        //                         cols1 += '<input type="hidden" class="idmaterial" name="idmaterial[]" value="'+data['detail'][xx]['id_material']+'">';
        //                         cols1 += '<input class="form-control input-sm input-sm" readonly type="text" value="'+data['detail'][xx]['i_panel']+' - '+data['detail'][xx]['bagian']+'"></td>';
        //                         cols1 += '<td><input class="form-control input-sm input-sm" readonly type="text" value="'+data['detail'][xx]['i_material']+' - '+data['detail'][xx]['e_material_name']+'"></td>';
        //                         cols1 += '<td><input class="form-control input-sm qty input-sm text-right inputqty_'+idproduct+' material_'+idproduct+'_'+x+'" data-noqty="'+x+'"  autocomplete="off" type="text" id="nquantity'+x+'" name="nquantity[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>';
        //                         cols1 += '<td colspan="2"><input class="form-control input-sm input-sm" type="text" name="eremark[]" value="" placeholder="Isi keterangan jika ada!"></td></tr>';
        //                         newRow1.append(cols1);
        //                         $('#nquantity'+z).focus();
        //                         /*$("#tabledatax #tr"+z).insertAfter(newRow1);*/
        //                         $(newRow1).insertAfter("#tabledatax #tr"+z);
        //                         xx ++;
        //                     }
        //                 },
        //                 error: function () {
        //                     swal('Data kosong : (');
        //                 }
        //             });
        //                 $('#nquantity'+z).focus();
        //             }
        //         });
        // }

        $("#send").click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#submit").click(function(event) {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode barang tidak boleh kosong!');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }
    })

    /**
     * After Submit
     */

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    var z = $('#jmlh').val();
    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        z++;
        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $('<tr id="tr' + z + '">');
        var cols = "";
        cols += `<td colspan="4"><select class="form-control input-sm select2 input-sm" id="product${z}" data-nourut="${z}"><option></option></select></td>`;
        cols += `<td ><select class="form-control input-sm select2 input-sm" id="id_marker${z}" data-nourut="${z}"><option></option></select></td>`;
        cols += `<td class="text-center"><button type="button" title="Delete" onclick="hapusdetail(${z});" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td></tr>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);

        $('#product' + z).select2({
                placeholder: 'Cari Kode / Nama Bahan Baku',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/barang/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            ibagian: $('#ibagian').val(),
                            ddocument: $('#ddocument').val(),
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
            })
            .on('select2:selecting', function(e) {
                var z = $(this).data('nourut');
                $('#tabledatax tr.del' + z).remove();
            })
            .on('select2:select', function(e) {
                var z = $(this).data('nourut');
                $('#id_marker' + z).empty();

                const data = e.params.data;
                const userdata = data?.userdata;
                let allMarker = JSON.parse(userdata?.id_marker);

                if (allMarker) {
                    // Iterate through the array
                    allMarker.forEach(function(item) {
                        // Create the option: new Option(text, value, defaultSelected, selected)
                        var newOption = new Option(item.e_marker_name, item.id_marker, false, false);

                        // Append to the select element
                        $('#id_marker' + z).append(newOption);
                    });

                    // Trigger change once after the loop to update the UI
                    $('#id_marker' + z).trigger('select2:select');
                }

            })

        $('#id_marker' + z).select2();
        $('#id_marker' + z).on('select2:select', function(event) {
            var z = $(this).data('nourut');

            $('#tabledatax tr.del' + z).remove();

            const idProductWip = $('#product' + z).val();
            var kode = $(this).val();
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if (($(this).val() == $('#idmaterial' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    } else {
                        $('#e_satuan' + z).val(kode);
                    }
                }
            }
            if (!ada) {
                $(this).val('');
                $(this).html('');
            } else {
                $.ajax({
                    type: "post",
                    data: {
                        'id_product_wip': idProductWip,
                        'id_marker': kode,
                        'ibagian': $('#ibagian').val(),
                        'ddocument': $('#ddocument').val(),
                    },
                    url: '<?= base_url($folder . '/cform/detailbarang'); ?>',
                    dataType: "json",
                    success: function(data) {
                        var xx = 0;
                        var netr = "";
                        var cols1 = "";
                        var idproduct = kode;
                        for (let x = data['detail'].length; x > 0; x--) {
                            var newRow1 = $('<tr class="del' + z + '">');
                            cols1 += '<td class="text-center">' + x + '<input type="hidden" name="idpanel[]" value="' + data['detail'][xx]['id_panel'] + '"></td>';
                            cols1 += '<td><input type="hidden" name="idproductwip[]" value="' + data['detail'][xx]['id_product_wip'] + '">';
                            cols1 += '<input type="hidden" class="idmaterial" name="idmaterial[]" value="' + data['detail'][xx]['id_material'] + '">';
                            cols1 += '<input class="form-control input-sm input-sm" readonly type="text" value="' + data['detail'][xx]['i_panel'] + ' - ' + data['detail'][xx]['bagian'] + '"></td>';
                            cols1 += '<td><input class="form-control input-sm input-sm" readonly type="text" value="' + data['detail'][xx]['i_material'] + ' - ' + data['detail'][xx]['e_material_name'] + '"></td>';
                            cols1 += '<td><input class="form-control input-sm qty input-sm text-right inputqty_' + idproduct + ' material_' + idproduct + '_' + x + '" data-noqty="' + x + '"  autocomplete="off" type="text" id="nquantity' + x + '" name="nquantity[]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>';
                            cols1 += '<td colspan="2"><input class="form-control input-sm input-sm" type="text" name="eremark[]" value="" placeholder="Isi keterangan jika ada!"></td></tr>';
                            newRow1.append(cols1);
                            $('#nquantity' + z).focus();
                            /*$("#tabledatax #tr"+z).insertAfter(newRow1);*/
                            $(newRow1).insertAfter("#tabledatax #tr" + z);
                            xx++;
                        }
                    },
                    error: function() {
                        swal('Data kosong : (');
                    }
                });
                $('#nquantity' + z).focus();
            }
        });
    });

    /**
     * Hapus Detail Item
     */

    function hapusdetail(x) {
        $("#tabledatax tbody").each(function() {
            $("tr.del" + x).remove();
        });
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        $('#jml').val(i);
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });


    $(document).ready(function() {

        function ajaxSubmit() {

            let formData = [];
            $('#tabledatax input[name="items"]').each(function() {
                formData.push({
                    id_panel_item: $(this).data('id_panel_item'),
                    n_quantity: $(this).data('n_quantity')
                })
            })
            jsonPayload = JSON.stringify(formData);

            $.ajax({
                url: '<?= base_url($folder . '/cform/simpan_ajax/'); ?>',
                type: 'POST',
                dataType: 'JSON',
                data: {
                    ibagian: $('#ibagian').val(),
                    idocument: $('#i_so').val(),
                    ddocument: $('#ddocument').val(),
                    eremarkh: $('#eremarkh').val(),
                    payload: jsonPayload
                },
                success: function(response) {
                    if (response.status == true) {
                        swal("Berhasil", response.message, "success");
                        setTimeout(function() {
                            show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>', '#main');
                        }, 1000)
                        return false;
                    }

                    swal("Maaf", response.message, "error");
                }
            });
        }

        $('#submit').click(function(e) {
            e.preventDefault();
            ajaxSubmit();
            return false;
        })

    })
</script>