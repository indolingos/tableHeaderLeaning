<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Supplier</label>
                        <label class="col-md-4">Alamat</label>
                        <label class="col-md-2">TOP</label>
                        <label class="col-md-2">PPN</label>
                        <div class="col-sm-4">
                            <select name="i_supplier" id="i_supplier" class="form-control select2" required>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" class="form-control input-sm" name="e_supplier_address" id="e_supplier_address" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" class="form-control input-sm" name="n_supplier_toplength" id="n_supplier_toplength" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" class="form-control input-sm" name="i_type_pajak" id="i_type_pajak" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o fa-lg mr-2"></i>Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">

    <div class="col-sm-12">
        <div class="col-md-12">
            <div class="form-group row">
                <label class="col-md-3">Kategori</label>
                <label class="col-md-9">Sub Kategori</label>
                <div class="col-sm-3">
                    <select name="kategori" id="kategori" class="form-control select2">
                    </select>
                </div>
                <div class="col-sm-3">
                    <select name="subkategori" id="subkategori" class="form-control select2">
                    </select>
                </div>
            </div>
        </div>
        <br><br>
        <h3 class="box-title m-b-0">Detail Material</h3>
        <div class="col-sm-12">
            <div style="height:auto; overflow:auto; max-height: 400px;">
                <div class="table-responsive" style="width:100%; ">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="95%">
                        <thead>
                            <tr>
                                <th style="text-align:center;">No</th>
                                <th style="text-align:center; min-width: 18rem;">Barang</th>
                                <th style="text-align:center;">Satuan</th>
                                <th style="text-align:center;">Harga Exclude</th>
                                <th style="text-align:center;">Minimal Order</th>
                                <th style="text-align:center; width:10%">Tgl Berlaku</th>
                                <th style="text-align:center;">Kode Material Supplier</th>
                                <th style="text-align:center; width:5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    /** global variable */
    let _INDEX = 0;

    $(document).ready(function() {

        $('#i_supplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: false,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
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
                cache: false
            }
        });
        $('#i_supplier').on('select2:select', function(e) {
            const data = e.params.data.userdata;
            console.log(data);

            const eSupplierAddress = data?.e_supplier_address;
            const nTop = data?.n_supplier_toplength ?? 0;
            const iTypePajak = (data?.i_type_pajak.toString() == 'I') ? 'Include' : 'Exclude';

            $('#e_supplier_address').val(eSupplierAddress);
            $('#n_supplier_toplength').val(nTop);
            $('#i_type_pajak').val(iTypePajak);

            // clear table
            $('#tabledatax .ibtnDel').each(function() {
                $(this).trigger('click');
            })
        });


        $('#kategori').select2({
            placeholder: 'Pilih Kategori',
            width: '100%',
            minimumResultsForSearch: 10,
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_kategori'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_supplier: $('#i_supplier').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        }).change(function(event) {
            $('#subkategori').val('').trigger('change');

            // clear table
            $('#tabledatax .ibtnDel').each(function() {
                $(this).trigger('click');
            })
        });

        $('#subkategori').select2({
            placeholder: 'Pilih Sub Kategori',
            width: '100%',
            allowClear: true,
            minimumResultsForSearch: 10,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_sub_kategori'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_supplier: $('#i_supplier').val(),
                        i_kode_kelompok: $('#kategori').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        }).change(function(event) {
            // clear table
            $('#tabledatax .ibtnDel').each(function() {
                $(this).trigger('click');
            })
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    /**
     * Tambah Item
     */


    $("#addrow").on("click", function() {
        let newRow = `
            <tr>
                <td><spanx class="number">${_INDEX +1}</spanx></td>
                <td>
                    <select id="id_product_base_${_INDEX}" name="items[${_INDEX}][id_product_base]" class="form-control input-sm select2" style="min-width: 18rem;" required>
                    </select>
                </td>
                <td>
                    <input type="hidden" id="i_satuan_code_${_INDEX}" name="items[${_INDEX}][i_satuan_code]" readonly/>
                    <input type="text" id="e_satuan_name_${_INDEX}" name="items[${_INDEX}][e_satuan_name]" class="form-control input-sm" readonly/>
                </td>
                <td>
                    <input type="text" id="v_price_${_INDEX}" name="items[${_INDEX}][v_price]" class="form-control input-sm text-right" onkeyup="angkahungkul(this);reformat(this)" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' placeholder="0" autocomplete="off"/>
                </td>
                <td>
                    <input type="text" id="n_order_${_INDEX}" name="items[${_INDEX}][n_order]" class="form-control input-sm text-right" onkeyup="angkahungkul(this);reformat(this)" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' placeholder="0" value="1" autocomplete="off"/>
                </td>
                <td>
                    <input type="text" id="d_berlaku_${_INDEX}" name="items[${_INDEX}][d_berlaku]" class="form-control input-sm date" value="<?= date('d-m-Y') ?>" autocomplete="off" readonly />
                </td>
                <td><input type="text" id="i_product_base_supplier_${_INDEX}" name="items[${_INDEX}][i_product_base_supplier]" class="form-control input-sm" autocomplete="off"/></td>
                <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
            </tr>            
        `;

        $("#tabledatax").append(newRow);
        $("#d_berlaku_" + _INDEX).datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            startDate: "<?= date('d-m-Y'); ?>",
        });

        $('#id_product_base_' + _INDEX).select2({
            placeholder: 'Cari Produk',
            allowClear: false,
            width: "100%",
            type: "POST",
            ajax: {
                url: "<?php echo site_url($folder . '/Cform/get_product/'); ?>",
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_type_code: $('#subkategori').val(),
                        i_kode_kelompok: $('#kategori').val(),
                        i_supplier: $('#i_supplier').val(),
                    }
                    return query;
                },
                dataType: 'json',
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });
        $('#id_product_base_' + _INDEX).on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const userdata = data?.userdata;

            // validasi product sudah ada
            let isValid = true;
            $('#tabledatax select[id*="id_product_base_"]').each(function() {
                if ($(this).val() == data?.id) {
                    isValid = false;
                }
            })

            if (!isValid) {
                swal('Perhatian', 'Kode Barang Sudah Ada!', 'info');
                return false;
            }

            $(this).closest('tr').find('input[id*="i_satuan_code_"]').val(userdata?.i_satuan_code);
            $(this).closest('tr').find('input[id*="e_satuan_name_"]').val(userdata?.e_satuan_name);
        })

        _INDEX++;

        reOrderNumber();
    });

    function reOrderNumber() {
        let number = 1;
        let obj = $('#tabledatax tr:visible').find('spanx');
        obj.each(function() {
            $(this).html(number);
            number++;
        })
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        reOrderNumber();
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
        $("#addrow").attr("disabled", true);
    }); */
    $('#send').click(function(event) {
        statuschangearray('<?= $folder; ?>', $('#id').val(), '2', '', '');
        $("#send").attr("disabled", true);
    });

    function validasi() {
        let isValid = true;
        /** validasi jumlah item */
        const countItems = $('#tabledatax select[id*="id_product_base"]').length || 0;
        if (countItems <= 0) {
            msgError = 'Isi minimal 1 item!';
            swal('Perhatian', msgError, 'info');
            isValid = false;
            return isValid;
        }

        /* validasi tgl produk */
        $('#tabledatax select[id*="id_product_base"]').each(function() {
            const t = $(this);
            if (t.val() == '' || t.val() == null) {
                msgError = 'Input tidak valid, periksa kembali isian anda! \nProduk belum diisi!';
                swal('Perhatian', msgError, 'info');
                isValid = false;
                return isValid;
            }
        })

        /* validasi tgl harga */
        $('#tabledatax input[id*="v_price"]').each(function() {
            const t = $(this);
            if (parseFloat(t.val()) <= 0 || isNaN(parseFloat(t.val()))) {
                msgError = 'Input tidak valid, periksa kembali isian anda! \nHarga belum diisi!';
                swal('Perhatian', msgError, 'info');
                isValid = false;
                return isValid;
            }
        })

        /* validasi min order */
        $('#tabledatax input[id*="n_order"]').each(function() {
            const t = $(this);
            if (parseFloat(t.val()) <= 0 || isNaN(parseFloat(t.val()))) {
                msgError = 'Input tidak valid, periksa kembali isian anda! \nMinimal Order tidak boleh 0!';
                swal('Perhatian', msgError, 'info');
                isValid = false;
                return isValid;
            }
        })

        /* validasi tgl berlaku */
        $('#tabledatax input[id*="d_berlaku"]').each(function() {
            const t = $(this);
            if (t.val() == '' || t.val() == null) {
                msgError = 'Input tidak valid, periksa kembali isian anda! \nTanggal berlaku belum diisi!';
                swal('Perhatian', msgError, 'info');
                isValid = false;
                return isValid;
            }
        })

        if (isValid) {
            return true;
        }

        return false;
    }
</script>