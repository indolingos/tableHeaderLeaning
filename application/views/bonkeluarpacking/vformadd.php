<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Tujuan</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>">
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="ibonk" id="dokumenbon" readonly="" autocomplete="off" placeholder="<?= $number; ?>" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                            <!-- <div class="input-group">
                                <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span>
                            </div> -->
                            <!-- <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span> -->
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();">
                                <?php $group = "";
                                foreach ($tujuan as $row) { ?>
                                    <?php if ($group != $row->id_company_tujuan) { ?>
                                        </optgroup>
                                        <optgroup label="<?= strtoupper(str_replace(".", "", $row->name)); ?>">
                                        <?php } ?>
                                        <?php $group = $row->id_company_tujuan;
                                        /** default company select */
                                        $selected = ($row->id_company == $row->id_company_tujuan) ? 'selected' : ''; ?>
                                        <option value="<?= $row->id_bagian ?>" <?= $selected ?>><?= $row->e_bagian_name ?>
                                        </option>
                                    <?php } ?>

                            </select>
                        </div>

                    </div>
                    <div class="form-group row">
                        <!-- <label class="col-md-3">Jenis Barang Keluar</label> -->
                        <label class="col-md-12">Keterangan</label>
                        <!-- <div class="col-sm-3">
                            <select name="ijenis" id="ijenis" class="form-control select2">
                                <?php if ($jenisbarang) {
                                    foreach ($jenisbarang as $row): ?>
                                        <option value="<?= $row->id; ?>">
                                            <?= $row->e_jenis_name; ?>
                                        </option>
                                    <?php endforeach;
                                } ?>
                            </select>
                        </div> -->
                        <div class="col-sm-12">
                            <input type="hidden" name="ijenis" id="ijenis" class="form-control" value="1">
                            <textarea id="eremark" placeholder="Isi Keterangan Jika Ada!!!" name="eremark" class="form-control"></textarea>
                        </div>
                    </div>

                    <?php /** Testing RFID support */ ?>
                    <?php if ($is_rfid) { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();">
                                    <i class="fa fa-save mr-2"></i>Simpan
                                </button>
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2">
                                    <i class="fa fa-plus mr-2"></i>Item
                                </button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col">
                                <button type="button" id="send-rfid" hidden="true" class="btn btn-warning btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                            </div>
                        </div>

                    <?php } else { ?>
                        <div class="form-group row">
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();">
                                    <i class="fa fa-save mr-2"></i>Simpan
                                </button>
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2">
                                    <i class="fa fa-plus mr-2"></i>Item
                                </button>
                            </div>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col">
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-11">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-1" style="text-align: right;">
            <?= $doc; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 15%;">Kode Barang</th>
                            <th class="text-center" style="width: 27%;">Nama Barang Jadi</th>
                            <th class="text-center" style="width: 8%;">Warna</th>
                            <th class="text-center" style="width: 8%;">Size</th>
                            <th class="text-center" style="width: 8%;">Stock</th>
                            <th class="text-center" style="width: 8%;">Quantity</th>
                            <th class="text-center" style="width: 10%;">Keterangan</th>
                            <th class="text-center" style="width: 5%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="jml" id="jml" value="0">
<input type="hidden" name="jml_item" id="jml_item" value="0">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        // $('#dokumenbon').mask('SSS-0000-000000S');
        $('.select2').select2();
        showCalendar('.date', 1830, 0, <?= date_closing($folder) ?>);
        number();

        const mergeLabel = (array) => {
            let indexes = [];
            return Object.values(array.reduce((obj, {
                id: id,
                name: text,
                text: item
            }) => {
                if (indexes.includes(id) == false) {
                    (obj[text] ??= {
                        text,
                        children: []
                    }).children.push({
                        id,
                        text: item
                    });
                }
                indexes.push(id);
                return obj;
            }, {}));
        }

        $('#itujuan').select2({
            placeholder: 'Pilih Tujuan',
            allowClear: true,
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_tujuan'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
                    }
                    return query;
                },
                processResults: function(result) {
                    const data = mergeLabel(result);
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

    $('#ibagian, #dbonk').change(function(event) {
        number();
    });

    $('#ijenis').change(function(event) {
        resetTable();
    });

    $("#dokumenbon").keyup(function() {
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

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dbonk').val(),
                'ibagian': $('#ibagian').val(),
                'itujuan': $('#itujuan').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#dokumenbon').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });

        // clearDetailBarang();
    }

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#dokumenbon").attr("readonly", false);
        } else {
            $("#dokumenbon").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
        $("#send-rfid").attr("hidden", false);
    }); */

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto; ?>');
    });

    var counter = 0;

    var counter = $('#jml').val();
    var counterx = counter - 1;
    $("#addrow").on("click", function() {
        counter++;
        counterx++;
        $("#tabledatax").attr("hidden", false);
        var iproduct = $('#iproduct' + counterx).val();
        count = $('#tabledatax tr').length;
        // if ((iproduct==''||iproduct==null)&&(count>1)) {
        //     swal('Isi dulu yang masih kosong!!');
        //     counter = counter-1;
        //     counterx = counterx-1;
        //     return false;
        // }

        let valid = isDataValid();
        if (!valid) {
            return false;
        }

        $('#jml').val(counter);
        var newRow = $("<tr class='no tr" + counter + "'>");
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += '<td><input type="hidden" readonly id="idproduct' + counter + '" class="form-control" name="idproduct' + counter + '"><input type="text" readonly id="iproduct' + counter + '" class="form-control input-sm" name="iproduct' + counter + '"></td>';
        cols += '<td><select type="text" data-placeholder="Pilih Barang" id="eproduct' + counter + '" class="form-control select2" name="eproduct' + counter + '" onchange="getproduct(' + counter + '); "><option value=""></option></select></td>';
        cols += '<td><input type="hidden" id="idcolorproduct' + counter + '" name="idcolorproduct' + counter + '"><input type="text" readonly id="ecolorproduct' + counter + '" class="form-control input-sm" name="ecolorproduct' + counter + '"></td>';
        cols += '<td><input type="text" readonly id="e_size_remark' + counter + '" class="form-control input-sm" name="e_size_remark' + counter + '"></td>';
        cols += '<td><input type="text" readonly class="form-control input-sm text-right" id="stok' + counter + '" name="stok' + counter + '"></td>';
        cols += '<td><input type="number" id="nquantity' + counter + '" class="form-control input-sm text-right inputitem" name="nquantity' + counter + '" value="0" onkeyup="hetang(' + counter + ');berhitung2(' + counter + ')" onchange="hetang(' + counter + ');berhitung2(' + counter + ')"></td>';
        cols += '<td><input type="text" id="edesc' + counter + '" class="form-control input-sm" placeholder="Keterangan..." name="edesc' + counter + '"></td>';
        cols += '<td class="text-center"><button data-urut="' + counter + '" type="button" onclick="tambah_material(' + counter + ');" title="Tambah List" class="btn btn-sm btn-circle btn-info" id="id_bundling"><i data-urut="' + counter + '" id="addlist' + counter + '"  class="fa fa-plus-circle fa-lg" aria-hidden="true"></i></button><button type="button" data-i = "' + counter + '" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax tr:first").after(newRow);
        var newRow1 = $(
            `<tr class="table-active tr_second${counter}">
                <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
                <td colspan="8"><b>Bundling Produk</b></td>
            </tr>`);
        $(newRow1).insertAfter(`#tabledatax .tr${counter}`);
        // $("#tabledatax").append(newRow);
        restart();

        $('#eproduct' + counter).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/dataproduct?itujuan='); ?>' + getItujuan(),
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        initKeyupInputFocusBlur($('#nquantity' + counter))
    });

    function formatSelection(val) {
        return val.name;
    }

    function tambah_material(i) {
        var ii = parseInt($('#jml_item').val()) + 1;
        var col = "";
        $('#jml_item').val(ii);
        var newRow = $("<tr class='no tr_bundling" + i + "'>");
        col += `
        <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
        <td colspan="4">
            <select type="text" data-placeholder="Pilih Barang" 
                id="eproduct_bundle${i}${ii}" class="form-control" name="eproduct_bundle${i}${ii}"
                onchange="getStockBundle(this, n_stok_bundle_${i}_${ii})">
                <option value=""></option>
            </select>
        </td>
        <td><input type="hidden" id="n_stok_bundle_${i}_${ii}" class="form-control text-right input-sm" name="n_stok_bundle${i}${ii}" value="0" readonly></td>
        <td><input type="text" id="n_qty_bundle_${i}_${ii}" class="form-control text-right input-sm" name="n_qty_bundle${i}${ii}" value="0" 
                onblur=\'if(this.value==""){this.value="0";}\' 
                onfocus=\'if(this.value=="0"){this.value="";}\' 
                onkeyup="validasiStockBundle(this, n_stok_bundle_${i}_${ii});">
        </td>
        <td></td>
        <td class="text-center"><button type="button" title="Delete" data-b = "${i}" class="ibtnDelBundling btn-sm btn btn-circle btn-warning"><i class="fa fa-lg fa-minus-circle" aria-hidden="true"></i></td>
        `;
        newRow.append(col);
        $(newRow).insertAfter("#tabledatax .tr_second" + i);

        $(`#eproduct_bundle${i}${ii}`).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/dataproduct?itujuan='); ?>' + getItujuan(),
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
        // $(`<tr class="table-active tr_second${i}">
        //         <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
        //         <td colspan="6"><b>Bundling Produk</b></td>
        //         <td class="text-center"><button type="button" data-i = "${i}" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
        //     </tr>
        //     `).insertAfter("#tabledatax .tr" + i);
    }

    function restart() {
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function getproduct(id) {
        ada = false;
        // var a = $('#eproduct'+id).val();
        // var x = $('#jml').val();
        // for(i=1;i<=x;i++){
        //     if((a == $('#eproduct'+i).val()) && (i!=x)){
        //         swal ("Kode Barang sudah ada !!!!!");            
        //         ada=true;            
        //         break;        
        //     }else{            
        //         ada=false;             
        //     }
        // }

        const ids = new Set();

        let items = $('#tabledatax').find('.form-control.select2');

        items.each(function() {
            let value = $(this).val();

            if (value == null || value === undefined || value == '') {
                return false;
            }

            if (ids.has(value)) {
                swal("Kode Barang sudah ada !!!!!");
                ada = true;
                return false;
            }

            ids.add(value);
        })

        if (!ada) {
            var eproduct = $('#eproduct' + id).val();
            var ibagian = $('#ibagian').val();
            $.ajax({
                type: "post",
                data: {
                    'eproduct': eproduct,
                    'ibagian': ibagian
                },
                url: '<?= base_url($folder . '/cform/getproduct'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#idproduct' + id).val(data['data'][0].id_product);
                    $('#iproduct' + id).val(data['data'][0].i_product_base);
                    $('#idcolorproduct' + id).val(data['data'][0].id_color);
                    $('#ecolorproduct' + id).val(data['data'][0].e_color_name);
                    $('#e_size_remark' + id).val(data['data'][0].e_size_remark);
                    $('#nquantity' + id).focus();
                    getstok(id);

                    /* if (data['detail_bundling'].length > 0) {
                        hapus_tr_bundling(id);
                        $('#id_bundling').hide();
                        $('#nquantity'+id).addClass('bundling'+id);
                        let bundling_element = '';
                        data['detail_bundling'].map(d => {
                            let i = parseInt($('#jml').val());
                            let ii = parseInt($('#jml_item').val()) + 1;
                            $('#jml_item').val(ii);
                            $(`
                            <tr class='no tr_bundling${i}'>
                                <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
                                <td colspan="4">
                                    <select type="text" data-placeholder="Pilih Barang" 
                                        id="eproduct_bundle${i}${ii}" class="form-control" name="eproduct_bundle${i}${ii}"
                                        onchange="getStockBundle(this, n_stok_bundle_${i}_${ii})">
                                        <option value="${d.id_product}" selected>${d.i_product_base} - ${d.e_product_basename} - ${d.e_color_name}</option>
                                    </select>
                                </td>
                                <td><input type="hidden" id="n_stok_bundle_${i}_${ii}" class="form-control text-right input-sm stok_bundle_${i}" name="n_stok_bundle${i}${ii}" value="${d?.saldo_akhir ?? 0}" readonly></td>
                                <td><input type="text" id="n_qty_bundle_${i}_${ii}" class="form-control text-right input-sm qty_bundle${id}" readonly name="n_qty_bundle${i}${ii}" value="${d.n_qty}" 
                                        onblur=\'if(this.value==""){this.value="0";}\' 
                                        onfocus=\'if(this.value=="0"){this.value="";}\' 
                                        onkeyup="validasiStockBundle(this, n_stok_bundle_${i}_${ii});">
                                </td>
                                <td colspan="2"><input type="hidden" name="n_qty_bundle_master${id}${ii}" class="qty_bundle_master${id}" id="n_qty_bundle_master_${id}_${ii}" value="${d.n_qty}"></td>
                            </tr>
                            `).insertAfter("#tabledatax .tr_second" + i);
                            $(`#eproduct_bundle${i}${ii}`).select2({
                                placeholder: 'Cari Berdasarkan Nama / Kode',
                                allowClear: true,
                                width: "100%",
                                ajax: {
                                    url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                                    dataType: 'json',
                                    delay: 250,
                                    processResults: function(data) {
                                        return {
                                            results: data
                                        };
                                    },
                                    cache: true
                                }
                            })
                        })
                    } else {
                        hapus_tr_bundling(id);
                        getstok(id);
                        $('#id_bundling').show();
                        $('#nquantity'+id).removeClass('bundling'+id);
                    } */
                },
                error: function(error) {
                    console.log(error);
                    // swal('Error :)');
                }
            });
        } else {
            $('#idproduct' + id).html('');
            $('#iproduct' + id).html('');
            $('#eproduct' + id).html('');
            $('#idcolorproduct' + id).html('');
            $('#ecolorproduct' + id).html('');
            $('#idproduct' + id).val('');
            $('#iproduct' + id).val('');
            $('#eproduct' + id).val('');
            $('#idcolorproduct' + id).val('');
            $('#ecolorproduct' + id).val('');
            $('#e_size_remark' + id).val('');
        }
    }

    function hapus_tr_bundling(i) {
        $(`.tr_bundling${i}`).closest("tr").remove();
    }

    function getstok(id) {
        let itujuan = getItujuan();
        let idproduct = $('#eproduct' + id).val();
        let ibagian = $('#ibagian').val();
        let ijenis = $('#ijenis').val();
        let dbonk = $('#dbonk').val();

        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'ibagian': ibagian,
                'itujuan': itujuan,
                'ijenis': ijenis,
                'dbonk': dbonk,
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                const saldoAkhir = data?.saldo_akhir ?? 0;
                $('#stok' + id).val(saldoAkhir);
            },
            error: function() {
                // swal('Error :)');
                console.log('clear select2');
            }
        });
    }

    function getStockBundle(element, target) {
        var itujuan = getItujuan();
        var idproduct = $(element).val();
        var ibagian = $('#ibagian').val();

        $.ajax({
            type: "post",
            data: {
                'idproduct': idproduct,
                'ibagian': ibagian,
                'itujuan': itujuan
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                const saldoAkhir = data?.saldo_akhir ?? 0;
                $(target).prop('readonly', false);
                $(target).val(saldoAkhir);
                $(target).prop('readonly', true);
            }
        });
    }

    function hetang(params) {
        var qty = parseFloat($('#nquantity' + params).val());
        var stok = parseFloat($('#stok' + params).val());
        if (qty > stok) {
            swal("Maaf :(", "Quantity Kirim tidak boleh lebih besar dari Stok = " + stok, "error");
            $('#nquantity' + params).val(stok);
        }
    }

    function berhitung2(i) {
        let is_bundling = $(`.bundling${i}`);
        if (is_bundling.length > 0) {
            let n_quantity_product = parseFloat($('#nquantity' + i).val());
            let el_quantity_bundling = $(`.qty_bundle${i}`);
            if (isNaN(n_quantity_product)) {
                n_quantity_product = 0;
            }

            el_quantity_bundling.each((index, e) => {
                let qty_bundle_master = $(`.qty_bundle_master${i}`)[index].value;
                $(e).val(qty_bundle_master * n_quantity_product);
                // validasiStockBundle2(e, $(`.stok_bundle_${i}`))
            })
        }
    }

    function validasiStockBundle2(element, target) {
        const stock = $(target);
        const request = $(element).val();
        stock.each((i, e) => {
            if (parseFloat(request) > parseFloat(e.value)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + e.value);
                $(element).val(1);
            }

            if (parseFloat(request) == 0 && parseFloat(request) == '') {
                swal('Quantity Tidak Boleh 0 atau Kosong');
                $(element).val(1);
            }
        });
    }

    function validasiStockBundle(element, target) {
        const stock = $(target).val();
        const request = $(element).val();

        if (parseFloat(request) > parseFloat(stock)) {
            swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stock);
            $(element).val(stock);
        }

        if (parseFloat(request) == 0 && parseFloat(request) == '') {
            swal('Quantity Tidak Boleh 0 atau Kosong');
            $(element).val(stock);
        }
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        $('#jml').val(counter);
        del();
        let no = $(this).data('i');
        $(`.tr_second${no}`).closest("tr").remove();
        $(`.tr_bundling${no}`).closest("tr").remove();
    });

    $("#tabledatax").on("click", ".ibtnDelBundling", function(event) {
        $(this).closest("tr").remove();
    });

    function del() {
        obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function validasi(id) {
        var jml = document.getElementById("jml").value;
        for (i = 1; i <= jml; i++) {
            var nquantity = document.getElementById("nquantity" + i).value;
            var stok = document.getElementById("stok" + i).value;
            if (parseFloat(nquantity) > parseFloat(stok)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                document.getElementById("nquantity" + i).value = 1;
                $(`.stok_bundle_${id}`).each((i, e) => {
                    let qty_bundle_master = parseFloat($(`.qty_bundle_master${i}`)[index].value);
                    $(e).val(1 * qty_bundle_master);
                });
                break;
            }
            if (parseFloat(nquantity) == 0 && parseFloat(nquantity) == '') {
                swal('Quantity Tidak Boleh 0 atau Kosong');
                document.getElementById("nquantity" + i).value = 1;
                $(`.stok_bundle_${id}`).each((i, e) => {
                    let qty_bundle_master = parseFloat($(`.qty_bundle_master${i}`)[index].value);
                    $(e).val(1 * qty_bundle_master);
                });
                break;
            }
        }
    }

    function konfirm() {
        let valid = isDataValid();
        if (!valid) {
            return false;
        }

        var jml = $('#jml').val();
        ada = false;
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode barang tidak boleh kosong!');
                        ada = true;
                    }
                });
                $(this).find("td inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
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
    }

    function clearDetailBarang() {
        // trigger click delete button
        const allButton = $("body .ibtnDel");
        allButton.each(function() {
            $(this).trigger('click');
            counter--;
            counterx--;
            $('#jml').val(counter);
        })
    }

    function getItujuan() {
        return $('#itujuan').val()
    }

    function setIdProduct(counter) {
        const value = $('#eproduct' + counter).val();
        setTimeout(() => {
            $('#idproduct' + counter).val(value);
        }, 300)
    }

    function cekBarisKosong() {
        let kosong = false;

        let items = $('#tabledatax').find('.form-control.select2');

        items.each(function() {
            let value = $(this).val();

            if (value == null || value === undefined || value == '') {
                swal('Isi dulu yang masih kosong!!');
                kosong = true;
            }
        });

        return kosong;
    }

    function cekQuantityKosong() {
        let zeroQty = false;

        let qtys = $('#tabledatax').find('input.inputitem');

        qtys.each(function() {
            let value = $(this).val();

            if (value === '' || parseFloat(value) <= 0) {
                swal('Quantity tidak valid !!');
                zeroQty = true;
            }
        })

        return zeroQty;
    }

    function isDataValid() {
        let valid = true;
        if (cekBarisKosong()) {
            valid = false;
        }

        if (cekQuantityKosong()) {
            valid = false;
        }
        return valid;
    }

    function initKeyupInputFocusBlur(element) {
        element.on('focus', function() {
            const t = $(this)
            if (t.val() == '0') {
                element.val('')
            }
        })

        element.on('blur', function() {
            const t = $(this)
            if (t.val() == '') {
                element.val(0)
            }
        })
    }

    function resetTable() {
        $('#tabledatax tr:not(:first)').remove();
        $('#jml').val(0);
        $('#jml_item').val(0);
        counter = 0;
    }
</script>