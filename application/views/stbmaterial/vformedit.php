<style type="text/css">
    .font {
        font-size: 12px;
    }

    #table td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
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
                                <input type="text" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>">
                                <input type="hidden" name="i_bagian" value="<?= trim($data->i_bagian); ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="i_document" required="" id="i_stb_sj" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_document; ?>">
                                    <input type="hidden" id="id" name="id" value="<?= $data->id; ?>">
                                    <input type="hidden" id="id_referensi_memo" name="id_referensi_memo" value="<?= $id_referensi_memo ?>">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="d_document" required="" id="d_document" class="form-control input-sm date" value="<?= $data->date_document; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->e_bagian_receive_name; ?> - <?= $data->e_company_receive_name ?>">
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
                                    <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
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
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-2">
                    <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
                </div>
            </div>
            <div class="table-responsive" style="height:400px; overflow-y: auto;">
                <table id="table" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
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
                            <th class="text-right" width="8%;">Stock</span></th>
                            <th class="text-right" width="8%;">Kebutuhan</th>
                            <th class="text-right" width="8%;"><span class="mr-4">Kirim&nbsp;</span></th>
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
                                    </td>
                                    <td>
                                        <input type="hidden" value="<?= $key->id_product; ?>" name="id_product_wip<?= $i; ?>">
                                        <?= $key->i_product_wip; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_product_wipname; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_color_name; ?>
                                    </td>
                                    <td><?= $key->e_size_remark ?></td>
                                    <td>
                                        <input type="hidden" value="<?= $key->id_material; ?>" name="id_material<?= $i; ?>">
                                        <?= $key->i_material; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_material_name; ?>
                                    </td>
                                    <td>
                                        <?= $key->e_satuan_name; ?>
                                    </td>
                                    <td class="text-right">
                                        <?= number_format($key->n_stock, 2, ".", ",") ?>
                                        <input value="<?= $key->n_stock; ?>" type="hidden" id="n_stock<?= $i; ?>" name="n_stock<?= $i; ?>">
                                    </td>
                                    <td class="text-right">
                                        <?php /*
                                        <?= number_format($key->n_sisa, 4, ".", ",") ?>
                                        <input type="hidden" value="<?= number_format($key->n_sisa, 4, ".", ",") ?>" id="n_quantity_kebutuhan<?= $i ?>" readonly>
                                        */ ?>
                                        <?= number_format($key->n_quantity, 4, ".", ",") ?>
                                        <input type="hidden" value="<?= number_format($key->n_quantity, 4, ".", ",") ?>" id="n_quantity_kebutuhan<?= $i ?>" readonly>
                                    </td>
                                    <td>
                                        <input value="<?= $key->n_quantity; ?>" type="number" id="n_quantity<?= $i; ?>" data-id="n_kirim_material"
                                                class="form-control text-right input-sm inputqty" autocomplete="off" 
                                                name="n_quantity<?= $i ?>" 
                                                onkeyup="hetang(<?= $i ?>);"
                                                onchange="hetang(<?= $i ?>);">
                                    </td>
                                    <td>
                                        <input value="" type="text" class="form-control input-sm" name="e_remark_item<?= $i; ?>" id="e_remark_item<?= $i; ?>" placeholder="Isi keterangan jika ada!" />
                                        <input value="<?= $key->id_referensi_item; ?>" type="hidden" name="id_memo_item<?= $i; ?>" id="id_memo_item<?= $i; ?>"/>
                                    </td>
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
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    let stockMaterial = new StockMaterial();

    $(document).ready(function() {
        fixedtable($('#tabel'));
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });
        $('.select2').select2();
        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#dfrom, #dto").change(function(event) {
            clear_table();
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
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
            });
        }

        /**
         * Tambah Item Khusus Makloon
         */
        var idReferensiMemo = parseInt($('#id_referensi_memo').val());

        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            if (idReferensiMemo == undefined || isNaN(idReferensiMemo) || idReferensiMemo <= 0) {
                alert('Referensi memo permintaan tidak ditemukan, apakah memo dibatalkan?');
                return false;
            }

            i++;
            $("#jml").val(i);
            var no = $('#table .tr').length;
            var newRow = $('<tr>');
            var cols = "";
            var col = "";
            cols += `<td class="text-center">
                        <spanx id="snum${i}"><b>${(no+1)}</b></spanx>
                        <input type="hidden" id="id_memo_item${i}" name="id_memo_item${i}" value="">
                        <input type="hidden" id="id_product_wip${i}" name="id_product_wip${i}" value="">
                </td>
            <td colspan="7">            
                <select data-nourut="${i}" id="id_material${i}" class="form-control input-sm" name="id_material${i}"></select>
            </td>
            <td class="text-right">
                <span id="e_stock${i}" name="e_stock${i}"></span>
                <input type="hidden" id="n_stock${i}" name="n_stock${i}" value="0" readonly>
            </td>
            <td class="text-right">
                <span id="e_quantity_kebutuhan${i}" name="e_quantity_kebutuhan${i}"></span>
                <input type="hidden" step=".0001" value="0" id="n_quantity_kebutuhan${i}" name="n_quantity_kebutuhan${i}" readonly>
            </td>
            <td>
                <input type="number" id="n_quantity${i}" class="form-control text-right input-sm inputqty" autocomplete="off" name="n_quantity${i}" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="0" onkeyup="hetang(${i});">
            </td>
            <td><input type="text" class="form-control input-sm" name="e_remark_item${i}" id="e_remark_item${i}" placeholder="Isi keterangan jika ada!"/></td>
            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
            newRow.append(cols);
            // $("#table").append(newRow);
            $("#table tr:last").after(newRow);
            restart();
            $(`#id_material${i}`).select2({
                placeholder: 'Cari Kode / Nama Material',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_material_memo/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            id_referensi_memo: idReferensiMemo,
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
            // .change(function(event) {
            //     let id = $(this).val();
            //     // get stock
            //     console.log(id, $(this).attr('data-nourut'));
            // });
            $(`#id_material${i}`).on('select2:selecting', function(event) {
                const data = event.params.args.data;
                let idReferensiItem = data?.userdata?.id;
                const noUrut = $(this).attr('data-nourut');

                let isValid = true;
                $('#table').find('input[name*="id_memo_item"]').each(function() {
                    const _id = $(this).val();
                    if (_id == idReferensiItem) {
                        isValid = false;
                    }
                });

                if (!isValid) { 
                    alert('Item sudah ada!');
                    return false;
                }

                $('#id_memo_item' + noUrut).val(idReferensiItem);
                $('#id_product_wip' + noUrut).val(data?.userdata?.id_product);

                let nKebutuhan = $(document).find('#n_quantity_kebutuhan' + noUrut);
                if (nKebutuhan.length >= 1) {
                    nKebutuhan.val(data?.userdata?.n_quantity);
                }

                let eKebutuhan = $(document).find('#e_quantity_kebutuhan' + noUrut);
                if (eKebutuhan.length >= 1) {
                    let fixed = parseFloat(data?.userdata?.n_quantity).toFixed(4).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    eKebutuhan.text(fixed);
                }

                setTimeout(()=> {                    
                    get_stock(noUrut);
                }, 200)
            })

            var table = $('#table');
            table.parent().scrollTop(table[0].scrollHeight);
        });

        $("#table").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();
            // i is global variable
            i--;

            var obj = $('#table tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });
    });

    $('input[data-id*="n_kirim_material"]').each(function() {
        $(this).on('keyup input', function() {
            const val = parseFloat($(this).val()) || 0;
            if (val <= 0 || isNaN(val)) {
                /** disable checkbox */
                $(this).closest('tr').find('input[id*="chk_"]').attr('disabled', 'disabled');
            } else {
                /** enable checkbox */
                $(this).closest('tr').find('input[id*="chk_"]').attr('disabled', false);
            }
        })
    }).trigger('input');

    /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
    $("#submit").click(function(event) {
        event.preventDefault();
        let listNeed = [];
        let listStock = [];
        stockMaterial._listNeed = [];
        stockMaterial._listStock = [];

        // validasi stok komposisi material
        allQuantity = $('input[data-id*="n_kirim_material"]');

        if (allQuantity.length <= 0) {
            alert('Item Kosong');
            return false;
        }

        allQuantity.each(function () {
            // reset style
            $(this).closest('tr').css({'background': 'unset'});

            idMaterial = $(this).closest('tr').find('td:nth-child(6)').text().replaceAll('\n', '').trim();
            let need = {
                idMaterial: idMaterial,
                quantity: parseFloat($(this).val())
            };
            listNeed.push(need);

            
            let qtyStock = $(this).closest('tr').find('input[id*="n_stock"]').val() ?? 0;
            let stock = {
                idMaterial: idMaterial,
                quantity: parseFloat(qtyStock)
            }
            listStock.push(stock);   

        });
        stockMaterial.addStock(listStock);
        stockMaterial.addMaterial(listNeed);

        if (!stockMaterial.validate()) {
            let errorIdMaterial = stockMaterial.errorIdMaterial;
            // console.log(errorIdMaterial);
            // style input danger
            let allInput =  $('td:contains("' + errorIdMaterial + '")').closest('tr');
            // console.log(allInput.length);
            allInput.each(function() {
                $(this).closest('tr').css({'background': '#FB9678'})
            })

            swal('Maaf', 'Total quantity material melebihi stok!', 'warning');
            return false;
        }

        var ada = false;
        for (let i = 1; i <= $('#jml').val(); i++) {
            var qty = parseFloat($('#n_quantity' + i).val());
            var stock = parseFloat($('#n_stock' + i).val());
            if (qty > stock) {
                swal("Maaf :(", "Jumlah = " + qty + ", tidak boleh lebih dari stock = " + stock + "", "error");
                $('#n_quantity' + i).val(stock);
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
                        url: '<?= base_url($folder . '/cform/update/'); ?>',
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

                let eStock = $('#e_stock' + z);
                if (eStock.length >= 1 ) { 
                    let fixed = parseFloat(data['detail'][0]['n_stock']).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    eStock.text(fixed);
                }
                // var ada = false;
                // for (var x = 1; x <= $('#jml').val(); x++) {
                //     if ((($('#id_material' + x).val()) == $('#id_material' + z).val()) && (z != x)) {
                //         swal("kode barang sudah ada !!!!!");
                //         ada = true;
                //         break;
                //     }
                // }
                // if (ada) {
                //     $('#id_material' + z).val('');
                //     $('#id_material' + z).html('');
                // }
                // alert(z);
                $('#n_quantity' + z).focus();
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function restart() {
        var obj = $('#table tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function clear_table() {
        // $('#table'),remove();
        // $('#table > tbody').remove();

        // $("#table > tr:eq(1)").remove();
        $("#table tr:gt(0)").remove();
        // $('#tableBody').find('tr').remove();
        $('#jml').val(0);
    }

    function hetang(i) {
        let qty = extractNumber($('#n_quantity' + i));
        console.log(qty);
        let stock = extractNumber($('#n_stock' + i));
        console.log(stock);
        let qty_kebutuhan = extractNumber($('#n_quantity_kebutuhan' + i));
        console.log(qty_kebutuhan);

        if (qty > qty_kebutuhan) {
            swal("Maaf :(", "Jumlah = " + qty + ", tidak boleh lebih dari kebutuhan = " + qty_kebutuhan + "", "error");
            $('#n_quantity' + i).val(0);
        }

        if (qty > stock) {
            swal("Maaf :(", "Jumlah = " + qty + ", tidak boleh lebih dari stock = " + stock + "", "error");
            $('#n_quantity' + i).val(0);
        }
    }

    const extractNumber = (elemen) => {
        let number = elemen.val()
                .replace(/^\s+|\s+$/g, '')
                .replace(/,/g, '')

        return parseFloat(number);
    }
    
    
    
    
    
    
    
</script>