<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-sm-3">Tujuan Makloon</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2" required="" onchange="number();">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="no_document" required="" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <!-- <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> -->
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" value="<?= date('d-m-Y'); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();clear_partner();" required="">
                                <?php if ($kategori) {
                                    foreach ($kategori as $row) : ?>
                                        <option value="<?= $row->id; ?>">
                                            <?= $row->e_nama_kategori; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3">Type Makloon</label>
                        <label class="col-md-3">Partner Makloon</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="itype" id="itype" class="form-control select2" required="">
                                <?php if ($type) {
                                    foreach ($type as $row) : ?>
                                        <option value="<?= $row->id; ?>">
                                            <?= $row->e_type_makloon_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="ipartner" id="ipartner" class="form-control select2" required="">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="eremarkh" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-save mr-2"></i>Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2" onclick="getproduct($('#jml').val());"><i class="fa fa-lg fa-plus mr-2"></i>Item</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" hidden="true" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="0">
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 25%;">Kode</th>
                        <th class="text-center" style="width: 25%;">Nama Barang</th>
                        <th class="text-right" style="width: 5%;">Qty</th>
                        <th class="text-right" style="width: 10%;">Qty Penyusun</th>
                        <th class="text-right" style="width: 10%;">Qty Stock</th>
                        <th class="text-right" style="width: 10%;">Qty Akhir</th>
                        <th class="text-center">Keterangan</th>
                        <th class="text-center" style="width: 3%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    /** global variable */
    var KEY_ITERATOR = 0;
    let ALL_PRODUCT = [];
    /**
     * Load Saat Document Ready
     */

    $(document).ready(function() {
        // $('#no_document').mask('SS-0000-000000S');
        $('.select2').select2();
        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        showCalendar('.tgl', null, 0, <?= date_closing($folder) ?>);
        number();

        $('#itype').select2({
            placeholder: 'Type Makloon',
        }).change(function() {
            clear_partner();
            $('#tabledatax tbody').empty();
            $('#jml').val(0);
        });

        $('#ipartner').select2({
            placeholder: 'Pilih Partner',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/partner/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        itype: $('#itype').val(),
                        itujuan: $('#itujuan').val(),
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
        });
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#ibagian').change(function() {
        $('#tabledatax tbody').empty();
        $('#jml').val(0);
    });

    function clear_partner() {
        $('#ipartner').val("");
        $('#ipartner').html("");
    }

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("#ddocument").change(function() {
        number();
    });

    /**
     * Cek Kode Sudah Ada
     */

    $("#no_document").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /**
     * Input Kode Manual
     */

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#no_document").attr("readonly", false);
        } else {
            $("#no_document").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /**
     * Running Number
     */

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'itujuan': $('#itujuan').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#no_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /**
     * Tambah Item
     */

    // var i = $('#jml').val();
    // $("#addrow").on("click", function() {
    //     var i = $('#jml').val();
    //     i++;
    //     $("#jml").val(i);
    //     var no = $('#tabledatax tr').length;
    //     var newRow = $("<tr>");
    //     var cols = "";
    //     cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
    //     // cols += `<td>
    //     //             <input type="text" id="bagianpanel${i}" class="form-control text-right input-sm inputitem" readonly>
    //     //         </td>`;
    //     cols += `<td><select data-nourut="${i}" id="idmarker${i}" class="form-control input-sm" name="idmarker${i}"></select> <select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}"></select></td>`;
    //     cols += `<td>
    //                 <input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); cekqty(${i});">
    //                 <input type="hidden" id="nquantity_awal${i}" name="nquantity_awal${i}" value="0">
    //             </td>`;
    //     cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/><input type="hidden" name="vprice${i}" id="vprice${i}" value="0"/></td>`;
    //     cols += `<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
    //     newRow.append(cols);
    //     $("#tabledatax").append(newRow);
    //     $('#idmarker' + i).select2({
    //         placeholder: 'Cari Nama Marker',
    //         allowClear: true,
    //         width: "25%",
    //         type: "POST",
    //         ajax: {
    //             url: '<?= base_url($folder . '/cform/marker/'); ?>',
    //             dataType: 'json',
    //             delay: 250,
    //             data: function(params) {
    //                 var query = {
    //                     q: params.term,
    //                     itype: $('#itype').val(),
    //                     ipartner: $('#ipartner').val(),
    //                     ddocument: $('#ddocument').val(),
    //                 }
    //                 return query;
    //             },
    //             processResults: function(data) {
    //                 return {
    //                     results: data
    //                 };
    //             },
    //             cache: true
    //         }
    //     })
    //     $('#idproduct' + i).select2({
    //         placeholder: 'Cari Kode / Nama Barang Jadi',
    //         allowClear: true,
    //         width: "75%",
    //         type: "POST",
    //         ajax: {
    //             url: '<?= base_url($folder . '/cform/product/'); ?>',
    //             dataType: 'json',
    //             delay: 250,
    //             data: function(params) {
    //                 var query = {
    //                     q: params.term,
    //                     itype: $('#itype').val(),
    //                     ipartner: $('#ipartner').val(),
    //                     ddocument: $('#ddocument').val(),
    //                     id_marker: $('#idmarker' + i).val()
    //                 }
    //                 return query;
    //             },
    //             processResults: function(data) {
    //                 return {
    //                     results: data
    //                 };
    //             },
    //             cache: true
    //         }
    //     }).change(function(event) {
    //         /**
    //          * Cek Barang Sudah Ada
    //          * Get Harga Barang
    //          */
    //         var z = $(this).data('nourut');
    //         var ada = true;
    //         for (var x = 1; x <= $('#jml').val(); x++) {
    //             if ($(this).val() != null) {
    //                 if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
    //                     swal("Kode barang tersebut sudah ada !!!!!");
    //                     ada = false;
    //                     break;
    //                 }
    //             }
    //         }
    //         getqty(z);
    //     });
    // });

    function getproduct(i) {
        i = parseInt(i) + 1;
        $("#jml").val(i);
        // console.log(i);
        var no = $('#tabledatax tr').length;
        var newRow = $('<tr id="tr' + i + '">');
        var cols = "";
        cols += `<td colspan="3"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" onchange="getdetail(${i});"></select> <select data-nourut="${i}" id="idmarker${i}" class="form-control input-sm" name="idmarker${i}" onchange="getdetail(${i});"></select></td>`;
        cols += `<td ><input data-noqty="${i}" class="form-control qty input-sm text-right qty inputitem" autocomplete="off" type="text" name="nquantity${i}" id="nquantity${i}" onblur=\'if(this.value==""){this.value="0";kalikan();}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); kalikan();"></td>`;
        cols += `<td colspan="4"></td>`;
        cols += `<td class="text-center"><button type="button" title="Delete" onclick="hapusdetail(${i});" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        cols += `</tr>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama WIP',
            allowClear: true,
            width: "75%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product_wip/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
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
        /** validasi product sudah ada */
        $('#idproduct' + i).on('select2:selecting', function(e) {
            let listProduct = [];

            let value = e.params.args.data.id;
            let idMarker = $(this).closest('tr').children().find('select[id*="idmarker"]').val() ?? '';
            let product = value + idMarker;

            listProduct.push(product);

            let isExists = false;
            $('#tabledatax tbody select[id*="idproduct"]').each(function() {
                const t = $(this);
                let idProduct = t.val();
                let idMarker = t.closest('tr').children().find('select[id*="idmarker"]').val() ?? '';

                if (listProduct.includes(idProduct + idMarker)) {
                    isExists = true;
                } else {
                    listProduct.push(idProduct + idMarker);
                }
            })

            if (isExists) {
                swal('Perhatian', 'Kode Product Sudah Ada!!', 'warning')
                return false;
            }
        })

        $('#idmarker' + i).select2({
            placeholder: 'Cari Nama Marker',
            allowClear: true,
            width: "25%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/marker/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#idproduct' + i).val()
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
        $('#idmarker' + i).on('select2:selecting', function(e) {
            let listProduct = [];

            let value = e.params.args.data.id;
            let idProduct = $(this).closest('tr').children().find('select[id*="idproduct"]').val() ?? '';
            let product = idProduct + value;
            listProduct.push(product);

            let isExists = false;
            $('#tabledatax tbody select[id*="idproduct"]').each(function() {
                const t = $(this);
                let idProduct = t.val();
                let idMarker = t.closest('tr').children().find('select[id*="idmarker"]').val() ?? '';

                if (listProduct.includes(idProduct + idMarker)) {
                    isExists = true;
                } else {
                    listProduct.push(idProduct + idMarker);
                }
            })

            if (isExists) {
                swal('Perhatian', 'Kode Product Sudah Ada!!', 'warning')
                return false;
            }
        });

        $('#nquantity'+i).on('keyup input change', function() {
            let idMarker = $('#nquantity'+i).closest('tr').find('select[id*="marker"]').val();            
            idMarker = parseFloat(idMarker) || 0;
            if (idMarker <= 0 || isNaN(idMarker))  {
                swal('Pilih Kode Produk/Marker!');
                $('#nquantity'+i).val(0);
                return false;
            }
        })
    }

    function getdetail(z) {
        /**
         * Cek Barang Sudah Ada
         * Get Harga Barang
         */
        // var z = $(this).data('nourut');
        var idproduct = $("#idproduct" + z).val();
        var idmarker = $("#idmarker" + z).val();
        var ada = true;
        if (idproduct != null && idmarker != null) {
            // for (var x = 1; x <= $('#jml').val(); x++) {
            //     if (idproduct != null) {
            //         if (((idproduct) == $('#idproduct' + x).val()) && (z != x)) {
            //             swal("kode barang tersebut sudah ada !!!!!");
            //             ada = false;
            //             break;
            //         }
            //     }
            // }
            if (!ada) {
                $("#idproduct" + z).val('');
                $("#idproduct" + z).html('');
            } else {
                $.ajax({
                    type: "post",
                    data: {
                        'id': idproduct,
                        'id_marker': idmarker,
                        'i_bagian': $('#ibagian').val(),
                        'id_type_makloon': $('#itype').val(),
                        'd_document': $('#ddocument').val()
                    },
                    url: '<?= base_url($folder . '/cform/detailproduct'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $("#tabledatax tbody").each(function() {
                            $("tr.del" + z).remove();
                            $("#nquantity" + z).val(0);
                        });
                        var xx = 0;
                        var netr = "";
                        /*for (let x = 0; x < data['detail'].length; x++) {*/
                        for (let x = data['detail'].length; x > 0; x--) {
                            var newRow1 = $('<tr class="del' + z + '">');
                            var cols = "";
                            cols += '<td class="text-center">' + x + '<input type="hidden" name="items[' + KEY_ITERATOR + '][idpanel]" value="' + data['detail'][xx]['id'] + '"></td>';
                            cols += '<td><input type="hidden" name="items[' + KEY_ITERATOR + '][idproductwip]" value="' + data['detail'][xx]['id_product_wip'] + '">';
                            cols += '<input type="hidden" class="idmaterial" name="items[' + KEY_ITERATOR + '][idmaterial]" value="' + data['detail'][xx]['id_material'] + '">';
                            cols += '<input class="form-control input-sm" readonly type="text" value="' + data['detail'][xx]['i_panel'] + '"></td>';
                            cols += '<td><input class="form-control input-sm" readonly type="text" value="' + data['detail'][xx]['i_material'] + ' - ' + htmlEntities(data['detail'][xx]['e_material_name']) + '"></td>';
                            // cols += '<td><input class="form-control qty input-sm text-right inputitem" autocomplete="off" type="hidden" name="nqty" id="nqty'+z+'" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>';
                            cols += '<td></td>';
                            cols += '<td><input readonly class="form-control qty input-sm text-right inputqty_' + idproduct + ' material_' + idproduct + '_' + x + '" data-noqty="' + x + '"  autocomplete="off" type="text" id="npenyusun' + x + '" name="items[' + KEY_ITERATOR + '][npenyusun]" value="' + data['detail'][xx]['n_qty_penyusun'] + '" onkeyup="angkahungkul(this); kalikan();"></td>';
                            cols += '<td><input readonly class="form-control qty input-sm text-right stock_' + idproduct + '_' + x + '" type="text" id="n_stock' + x + '" name="n_stock[]" value="' + data['detail'][xx]['n_saldo_akhir'] + '"></td>';
                            cols += '<td><input readonly class="form-control qty input-sm text-right akhir_' + idproduct + ' inputitem sisa_' + idproduct + '_' + x + '" autocomplete="off" type="text" id="nqtysisa' + x + '" name="items[' + KEY_ITERATOR + '][nqtysisa]" value="0" onkeyup="angkahungkul(this);"></td>';
                            cols += `<td colspan="2">
                                        <input class="form-control input-sm" type="text" name="items[${KEY_ITERATOR}][eremark]" value="" placeholder="Isi keterangan jika ada!" autocomplete="off">
                                        <input type="hidden" name="items[${KEY_ITERATOR}][id_marker]" value="${idmarker}"/>
                                        <input type="hidden" class="panel-iterator" value="${KEY_ITERATOR}" />
                                    </td>
                                </tr>`;
                            newRow1.append(cols);
                            $('#nquantity' + z).focus();
                            /*$("#tabledatax #tr"+z).insertAfter(newRow1);*/
                            $(newRow1).insertAfter("#tabledatax #tr" + z);
                            xx++;
                            KEY_ITERATOR++;
                        }
                    },
                    error: function() {
                        swal('Data kosong : (');
                    }
                });
            }
        }

    }

    /**
     * Hapus Detail Item
     */
    function hapusdetail(x) {
        let idProduct = $(event.target).closest('tr').children().find('select[id*="idproduct"]').val();
        let idMarker = $(event.target).closest('tr').children().find('select[id*="idmarker"]').val();
        let uniq = idProduct + idMarker;
        if (ALL_PRODUCT.includes(uniq)) {
            ALL_PRODUCT = ALL_PRODUCT.filter(x => x != uniq);
        }
        $("#tabledatax tbody").each(function() {
            $("tr.del" + x).remove();
        });
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
    });

    //new script
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'itujuan': $('#itujuan').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#no_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    // tidak dipakai
    function getqty(id){
        return false;
        var idpanel = $('#idproduct'+id).val();
        var ibagian = $('#ibagian').val();
        var jml = $('#jml').val();

        $.ajax({
            type: "post",
            data: {
                'id': idpanel,
                'bagian': ibagian,
            },
            url: '<?= base_url($folder . '/cform/getqty'); ?>',
            dataType: "json",
            success: function(data) {
                console.log(data)
                if (data != null) {
                    $('#nquantity_awal' + id).val(data.n_saldo_akhir);
                    cek_stock(id);
                }
            },
            error: function() {
                swal('Data kosong : (');
            }
        });
    }

    function cekqty(id) {
        var qtyawal = parseFloat($('#nquantity_awal' + id).val());
        var qty = parseFloat($('#nquantity' + id).val());

        console.log(qtyawal + ' - ' + qty);

        if (qty > qtyawal) {
            swal('QTY Tidak Boleh Lebih Besar Dari Saldo Akhir ' + qtyawal);
            $('#nquantity' + id).val(0);
        }
    }

    /**
     * Hapus Detail Item
     */

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        $('#jml').val(i);
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });

    /**
     * Validasi Simpan Data
     */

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
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == '0') {
                        swal('Quantity Tidak Boleh Kosong Atau 0!');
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

    function cek_stock(i) {
        var stock = parseFloat($('#nquantity_stock' + i).val());
        var qty = parseFloat($('#nquantity' + i).val());
        if (qty > stock) {
            swal("Maaf :(", "Jml Kirim tidak boleh lebih besar dari stock = " + stock, "error");
            $('#nquantity' + i).val(stock);
        }
    }

    function htmlEntities(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function kalikan() {
        var jml = $("#jml").val();
        for (i = 1; i <= jml; i++) {
            var product = parseFloat($("#idproduct" + i).val());
            var qtywip = parseFloat($("#nquantity" + i).val());
            if (isNaN(qtywip)) {
                qtywip = 0;
            }
            // console.log(product + " / " + qtywip);
            var x = 1;
            var n_stock = [];
            $("#tabledatax tbody tr td .inputqty_" + product).each(function() {
                var npenyusun = $(".material_" + product + "_" + x).val();
                var stock = parseFloat($(".stock_" + product + "_" + x).val());
                n_stock.push(stock);
                var kali = qtywip * npenyusun;
                if (kali > stock) {
                    swal("Maaf :(", "Qty Akhir tidak boleh lebih besar dari Qty Stock :(", "error");
                    $(".akhir_" + product).val(0);
                    $("#nquantity" + i).val(0);
                    return false;
                }
                $(".sisa_" + product + "_" + x).val(kali);
                x++;
            });
            var Numbers = n_stock;
            var l = Numbers.length;
            var min = Infinity;
            var j;
            for (j = 0; l > j; j++) {
                if (Numbers[j] < min) {
                    min = Numbers[j];
                }
            }
            if (min <= 0) {
                min = 0;
            }
            if (qtywip > min) {
                $("#nquantity" + i).val(min);
                $(".akhir_" + product).val(min);
            }
        }
    }
</script>