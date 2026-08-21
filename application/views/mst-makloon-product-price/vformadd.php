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
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Customer</label>
                        <label class="col-md-3">PKP</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <div class="col-sm-6">
                            <select name="id_company_customer" id="id_company_customer" class="form-control select2" required="">
                            </select>
                            <input type="hidden" name="id_customer" id="id_customer" required="">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" name="f_pkp" id="f_pkp" disabled>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_type_makloon_base" id="id_type_makloon_base" class="form-control select2" required="">
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2">Kode jasa</label>
                        <label class="col-md-4">Nama Jasa</label>
                        <label class="col-md-6"></label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control input-sm" name="i_kode_jasa" id="i_kode_jasa" disabled>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" class="form-control input-sm" name="e_nama_jasa" id="e_nama_jasa" disabled>
                        </div>
                        <div class="col-sm-6"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-lg fa-plus mr-2"></i>Item</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm" disabled><i class="fa fa-paper-plane-o fa-lg mr-2"></i>Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-11">
            <h3 class="box-title m-b-0">Detail Produk</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive" style="width:100%; ">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="95%">
                    <thead>
                        <tr>
                            <th style="text-align:center; width:3%">No</th>
                            <th style="text-align:center; width:auto">Produk</th>
                            <th style="text-align:center; width:8%">Satuan</th>
                            <th style="text-align:center; width:16%">Harga</th>
                            <th style="text-align:center; width:8%">Tgl Berlaku
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus"
                                    class="btn btn-default"
                                    data-container="body"
                                    data-toggle="popover"
                                    data-placement="bottom"
                                    title="Jika ada Produk & Jenis makloon yg sama, maka otomatis menampilkan H+1 dari tanggal berlaku terhadap produk tersebut.">
                                </i>
                            </th>
                            <th style="text-align:center; width:5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <p class="text-left font-italic" style="color: #d9534f!important">*Mohon diperhatikan agar pengisian harga menggunakan harga <b>Exclude</b></p>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/plugins/bower_components/switchery/dist/switchery.min.js"></script> -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script> -->
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<!-- <script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script> -->
<script>
    /** GLOBAL VARIABLE */
    let INDEX = 0;

    $(document).ready(function() {

        $('#id_company_customer').select2({
            placeholder: 'Pilih Customer',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_customer'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                    }
                    return query;
                },
                processResults: function(response) {
                    data = response.filter((obj) => {
                        return obj.id != 'ALL'
                    });

                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).change(function() {
            var f_pkp = '',
                id_customer = '';
            var data = $(this).select2('data');
            data = data[0];
            f_pkp = 'Tidak';
            if (data.f_pkp == 't') {
                f_pkp = 'Ya';
            }
            document.getElementById('f_pkp').value = f_pkp;

            idCustomer = data.id_customer ?? '';
            document.getElementById('id_customer').value = idCustomer;

        });

        $('#id_type_makloon_base').select2({
            allowClear: false,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_type_makloon_base'); ?>',
                type: 'GET',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_company_customer: $('#id_company_customer').val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
            }
        });
        $('#id_type_makloon_base').on('select2:selecting', function(e) {
            const idCustomer = $('#id_company_customer').val();
            /** validasi step saja, agar tertib */
            if (idCustomer === undefined || idCustomer == '' || idCustomer == null) {
                alert('Pilih Customer');
                return false;
            }

            const data = e.params.args.data;
            const userdata = data?.userdata;

            const iKodeJasa = userdata?.i_kode_jasa ?? '';
            $('#i_kode_jasa').val(iKodeJasa);

            const eNamaJasa = userdata?.e_nama_jasa ?? '';
            $('#e_nama_jasa').val(eNamaJasa);

            /* clear items */
            $('#tabledatax tbody tr').remove();
            INDEX = 0;
            reCounter();
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });


    });

    /**
     * Tambah Item
     */

    $("#addrow").on("click", function() {
        const customer = $('#id_company_customer').val();
        if (customer === undefined || customer == '' || customer == null) {
            alert('Pilih Customer terlebih dahulu');
            return false;
        }

        /* default tanggal berlaku adalah sekarang */
        const currentDate = new Date();
        const day = String(currentDate.getDate()).padStart(2, '0');
        const month = String(currentDate.getMonth() + 1).padStart(2, '0');
        const year = currentDate.getFullYear();
        const formattedDate = `${day}-${month}-${year}`;

        let html = `<tr>
                    <td style="text-align: center;">
                        <span class="counter"></span>
                    </td>
                    <td>
                        <select class="form-control input-sm select2" name="item[${INDEX}][id_product]" required></select>
                        <input type="hidden" id="table_name_${INDEX}" name="item[${INDEX}][table_name]" value="">
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm" id="e_satuan_name_${INDEX}" name="item[${INDEX}][e_satuan_name]" readonly>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm text-right" name="item[${INDEX}][v_price]" placeholder="0" onkeyup="angkahungkul(this);reformat(this)" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' required>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm" id="d_berlaku_${INDEX}" name="item[${INDEX}][d_berlaku]" value="${formattedDate}" autocomplete="off" required readonly>
                    </td>                    
                    <td class="text-center">
                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>
                </tr>`;

        $("#tabledatax tbody").append(html);
        const itemSelect = $(`select[name="item[${INDEX}][id_product]"]`);
        initSelect2Product(itemSelect);

        const itemDate = $(`input[name="item[${INDEX}][d_berlaku]"]`);
        initInputDate(itemDate);

        INDEX++;
        reCounter();
    });

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        reCounter();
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

    function initSelect2Product(element, index = null) {
        element.select2({
            placeholder: 'Pilih/Cari Kode Produk/Warna/Size',
            width: '100%',
            allowClear: false,
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_product'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    params.page = params.page || 1;
                    var query = {
                        q: params.term,
                        page: params.page,
                        per_page: (index != null) ? 20 : 10,
                        id_company_customer: $(`#id_company_customer`).val()
                    }

                    return query;
                },
                processResults: function(data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 10) < data.total
                        }
                    };
                },
                cache: true
            }
        });

        element.on('select2:selecting', function(e) {
            const data = e.params.args.data;
            const id = data.id;

            let isValid = true;
            $('#tabledatax select').each(function() {
                const t = $(this);
                if (t.val() == id) {
                    isValid = false;
                }
            })

            if (!isValid) {
                alert('Produk sudah ada');
                return false;
            }

            // apply satuan
            element.closest('tr').find('input[id*="e_satuan_name"]').val(data?.userdata?.e_satuan_name ?? '');

            // apply table_name
            element.closest('tr').find('input[id*="table_name"]').val(data?.userdata?.table_name ?? '');

            // set up min date harga berlaku, jika ada
            if (data?.userdata?.d_berlaku_start_dmy != '') {
                const dBerlaku = '02-08-2025'; //data?.userdata?.d_berlaku_start_dmy;

                const elDate = element.closest('tr').find('input[name*="[d_berlaku]"]');
                if (elDate.length) {
                    console.log('dBerlaku', dBerlaku);
                    // destroy first
                    elDate.datepicker('destroy');
                    // reinit
                    elDate.datepicker({
                        autoclose: true,
                        todayHighlight: true,
                        format: "dd-mm-yyyy",
                        todayBtn: "linked",
                        startDate: dBerlaku
                    });
                    // optionally set value
                    elDate.datepicker('setDate', dBerlaku);
                }
            }
        });
    }

    function initInputDate(element) {
        element.datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            startDate: "<?= date('d-m-Y'); ?>",
        });
    }

    function reCounter() {
        let counter = 1;
        const rows = $('#tabledatax .counter');
        rows.each(function(e) {
            $(this).text(counter)
            counter++;
        })
    }

    function validasi() {
        let isValid = true;
        const rows = $('#tabledatax tbody tr');
        rows.each(function() {
            const idMaterial = $(this).find('select').val();
            if (idMaterial == null || idMaterial === undefined || idMaterial == '') {
                isValid = false;
            }

            const vPrice = $(this).find('input[name*="v_price"]').val();
            if (vPrice == null || vPrice === undefined || vPrice == '') {
                isValid = false;
            }
        });

        console.log(isValid);
        if (!isValid) {
            alert('Periksa kembali isian anda!');
            return false;
        }
    }
</script>