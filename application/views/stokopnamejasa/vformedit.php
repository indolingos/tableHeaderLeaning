<style type="text/css">
    .table_fixed {
        white-space: nowrap !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus mr-2"></i> <?= $title; ?> <?= $datahead->e_nama_kategori ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-2">Pembuat Dokumen</label>
                        <label class="col-md-2">Jenis Makloon</label>
                        <label class="col-md-2">Nomor Dokumen</label>
                        <label class="col-md-2">Tanggal Dokumen</label>
                        <label class="col-md-4">Keterangan</label>
                        <div class="col-sm-2">
                            <input type="hidden" name="ikategorijahit" id="ikategorijahit" value="<?= $datahead->id_kategori_jahit ?>">
                            <input type="hidden" name="etablename" id="etablename" class="form-control input-sm" value="<?= $datahead->e_table_name; ?>" readonly>
                            <input type="hidden" name="ibagiansupplier" id="ibagiansupplier" class="form-control input-sm" value="<?= $datahead->id_bagian_supplier; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $datahead->e_bagian_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="hidden" name="itypemakloon" id="itypemakloon" class="form-control input-sm" value="<?= $datahead->id_type_makloon; ?>" readonly>
                            <input type="text" name="e_type_makloon_name" id="e_type_makloon_name" class="form-control input-sm" value="<?= $datahead->e_type_makloon_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $datahead->id; ?>" readonly="">
                            <input type="text" name="idocument" id="idocument" class="form-control input-sm" value="<?= $datahead->i_document; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="ddocument" id="ddocument" class="form-control input-sm" value="<?= $datahead->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea name="eremarkh" id="eremarkh" placeholder="Keterangan .." class="form-control input-sm"><?= $datahead->e_remark; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <?php if ($datahead->i_status == '1' || $datahead->i_status == '3' || $datahead->i_status == '7') { ?>
                            <div class="col-sm-2">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Tambah</button>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        <?php } elseif ($datahead->i_status == '2') { ?>
                            <div class="col-sm-6">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <!-- <div class="table_fixed" style="width: 100%; max-height: 600px;"> -->
        <div class="table-responsive">
            <table id="tabledatay" class="table color-table table_fixed success-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="3%;">No</th>
                        <th width="40%">Nama Barang</th>
                        <th width="8%">Satuan</th>
                        <th class="text-center" width="8%;">Jumlah SO</th>
                        <th width="20%">Keterangan</th>
                        <th class="text-center" width="3%" ;>Act</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-center">TOTAL</th>
                        <th class="text-right" id="total">
                            <?php
                            $total = 0;
                            foreach ($datadetail as $rowtotal) {
                                $total += (float) $rowtotal['n_quantity'];
                            }
                            echo $total; ?></th>
                        <th colspan="2"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    foreach ($datadetail as $data) {
                        $i++; ?>
                        <tr>
                            <td class="text-center">
                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                            </td>
                            <td>
                                <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control input-sm" name="idproduct<?= $i; ?>">
                                    <option value="<?= $data['id_product']; ?>" selected><?= $data['i_product_jasa'] . ' - ' . $data['e_product_jasa_name'] . ' ' . $data['e_color_name'] . ' (' . $data['e_size_name'] . ')'; ?></option>
                                </select>
                            </td>
                            <td>
                                <input type="hidden" id="i_product_jasa<?= $i; ?>" class="form-control input-sm inputitem" autocomplete="off" name="i_product_jasa<?= $i; ?>" readonly value="<?= $data['i_product_jasa']; ?>">
                                <input type="hidden" id="e_product_jasa_name<?= $i; ?>" class="form-control input-sm inputitem" autocomplete="off" name="e_product_jasa_name<?= $i; ?>" readonly value="<?= $data['e_product_jasa_name']; ?>">
                                <input type="hidden" id="id_satuan<?= $i; ?>" class="form-control input-sm inputitem" autocomplete="off" name="id_satuan<?= $i; ?>" readonly value="<?= $data['id_satuan']; ?>">
                                <input type="hidden" id="e_table_name<?= $i; ?>" class="form-control input-sm inputitem" autocomplete="off" name="e_table_name<?= $i; ?>" readonly value="<?= $data['e_table_name']; ?>">
                                <input type="text" id="e_satuan_name<?= $i; ?>" class="form-control input-sm inputitem" autocomplete="off" name="e_satuan_name<?= $i; ?>" readonly value="<?= $data['e_satuan_name']; ?>">
                            </td>
                            <td class="text-right">
                                <input type="text" data-qty="<?= $i; ?>" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value=0;}" onfocus="if(this.value=='0'){this.value=0;}" value="<?= $data['n_quantity']; ?>" onkeyup="angkahungkul(this); sumo(<?= $i; ?>);">
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Isi keterangan jika ada!" value="<?= $data['e_remark']; ?>" />
                            </td>
                            <td class="text-center">
                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<input type="hidden" name="xml" id="jml" value="<?= $i; ?>">
</form>
<script>
    $(document).ready(function() {
        fixedtable($('.table'));
        /* $(".table_fixed").freezeTable({
            'columnNum': 3,
            'scrollable': true,
        }); */
        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#idproduct' + i).select2({
                placeholder: 'Cari Kode / Nama Barang',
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
                            ibagiansupplier: $('#ibagiansupplier').val(),
                            itypemakloon: $('#itypemakloon').val(),
                            ikategorijahit: $('#ikategorijahit').val(),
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
            }).on('select2:selecting', function(e) {
                var kode = $(this).val();
                var z = $(this).data('nourut');
                let data = e.params.args.data.userdata;
                $('#i_product_jasa' + z).val(data.i_product_jasa);
                $('#e_product_jasa_name' + z).val(data.e_product_jasa_name);
                $('#id_satuan' + z).val(data.id_satuan);
                $('#e_table_name' + z).val(data.e_table_name);
                $('#e_satuan_name' + z).val(data.e_satuan_name);
                $('#nquantity' + z).val(data.n_quantity);
                sumo();
                sumi();
                sumu();
            }).change(function(event) {
                /**
                 * Cek Barang Sudah Ada
                 * Get Harga Barang
                 */
                var kode = $(this).val();

                var z = $(this).data('nourut');
                var ada = true;
                for (var x = 1; x <= $('#jml').val(); x++) {
                    if ($(this).val() != null) {
                        if (($(this).val() == $('#idproduct' + x).val()) && (z != x)) {
                            swal("Kode barang yang dipilih sudah ada !!!!!");
                            ada = false;
                            break;
                        }
                    }
                }
                if (!ada) {
                    $(this).val('');
                    $(this).html('');
                    $('#i_product_jasa' + z).val('');
                    $('#e_product_jasa_name' + z).val('');
                    $('#id_satuan' + z).val('');
                    $('#e_table_name' + z).val('');
                    $('#e_satuan_name' + z).val('');
                    $('#nquantity' + z).val('');
                } else {
                    $('#nquantity' + z).focus();
                }
            });
        }

        $("#send").click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#cancel").click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#hapus").click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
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
            $("#tabledatay tbody tr").each(function() {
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

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatay tbody tr').length + 1;
        var newRow = $("<tr>");
        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td>
                    <select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" ></select>
                </td>`;
        cols += `<td>
                    <input type="hidden" id="i_product_jasa${i}" class="form-control input-sm inputitem" autocomplete="off" name="i_product_jasa${i}" readonly value="">
                    <input type="hidden" id="e_product_jasa_name${i}" class="form-control input-sm inputitem" autocomplete="off" name="e_product_jasa_name${i}" readonly value="">
                    <input type="hidden" id="id_satuan${i}" class="form-control input-sm inputitem" autocomplete="off" name="id_satuan${i}" readonly value="">
                    <input type="hidden" id="e_table_name${i}" class="form-control input-sm inputitem" autocomplete="off" name="e_table_name${i}" readonly value="">
                    <input type="text" id="e_satuan_name${i}" class="form-control input-sm inputitem" autocomplete="off" name="e_satuan_name<?= $i; ?>" readonly value="">
                </td>`;
        cols += `<td class="text-center">
                    <input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\"if(this.value==''){this.value='0';}\" onfocus=\"if(this.value=='0'){this.value='';}\" value="0" onkeyup="angkahungkul(this); sumo();">
                </td>`;
        cols += `<td>
                    <input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/>
                </td>`;
        cols += `<td class="text-center">
                    <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger text-center"><i class="ti-close"></i></button>
                </td></tr>`;
        newRow.append(cols);
        $("#tabledatay").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang Jasa',
            // allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/barang/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagiansupplier: $('#ibagiansupplier').val(),
                        itypemakloon: $('#itypemakloon').val(),
                        ikategorijahit: $('#ikategorijahit').val(),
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
        }).on('select2:selecting', function(e) {
            var kode = $(this).val();
            var z = $(this).data('nourut');
            let data = e.params.args.data.userdata;
            $('#i_product_jasa' + z).val(data.i_product_jasa);
            $('#e_product_jasa_name' + z).val(data.e_product_jasa_name);
            $('#id_satuan' + z).val(data.id_satuan);
            $('#e_table_name' + z).val(data.e_table_name);
            $('#e_satuan_name' + z).val(data.e_satuan_name);
            $('#nquantity' + z).val(data.n_quantity);
            sumo();
            sumi();
            sumu();
        }).change(function(event) {
            /**
             * Cek Barang Sudah Ada
             * Get Harga Barang
             */
            var kode = $(this).val();

            var z = $(this).data('nourut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if (($(this).val() == $('#idproduct' + x).val()) && (z != x)) {
                        swal("Kode barang yang dipilih sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $(this).val('');
                $(this).html('');
                $('#i_product_jasa' + z).val('');
                $('#e_product_jasa_name' + z).val('');
                $('#id_satuan' + z).val('');
                $('#e_table_name' + z).val('');
                $('#e_satuan_name' + z).val('');
                $('#nquantity' + z).val('');
            } else {
                $('#nquantity' + z).focus();
            }
        });
    });



    function sumo() {
        // var qty = $("#nquantity"+id).val();
        var jml = $("#jml").val();
        var sumqty = 0;
        var qty = 0;
        for (n = 1; n <= jml; n++) {
            // alert($("#nquantity" + n).val());
            if (typeof $("#nquantity" + n).val() !== "undefined") {
                if ($("#nquantity" + n).val() !== '') {
                    qty = parseFloat($("#nquantity" + n).val());
                } else {
                    qty = 0;
                }
            } else {
                qty = 0;
            }
            sumqty += qty
        }
        $("#total").html(sumqty);
    }

    function sumi() {
        // var qty = $("#nquantity"+id).val();
        var jml = $("#jml").val();
        var sumqty = 0;
        var qty = 0;
        for (n = 1; n <= jml; n++) {
            // alert($("#nquantity" + n).val());
            if (typeof $("#nquantity_repair" + n).val() !== "undefined") {
                if ($("#nquantity_repair" + n).val() !== '') {
                    qty = parseFloat($("#nquantity_repair" + n).val());
                } else {
                    qty = 0;
                }
            } else {
                qty = 0;
            }
            sumqty += qty
        }
        $("#total_repair").html(sumqty);
    }

    function sumu() {
        // var qty = $("#nquantity"+id).val();
        var jml = $("#jml").val();
        var sumqty = 0;
        var qty = 0;
        for (n = 1; n <= jml; n++) {
            // alert($("#nquantity" + n).val());
            if (typeof $("#nquantity_gradeb" + n).val() !== "undefined") {
                if ($("#nquantity_gradeb" + n).val() !== '') {
                    qty = parseFloat($("#nquantity_gradeb" + n).val());
                } else {
                    qty = 0;
                }
            } else {
                qty = 0;
            }
            sumqty += qty
        }
        $("#total_gradeb").html(sumqty);
    }

    /**
     * Hapus Detail Item
     */

    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        $('#jml').val(i);
        var obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
        sumo();
        sumi();
        sumu();
    });
</script>