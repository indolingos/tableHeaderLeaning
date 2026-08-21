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
                        <label class="col-md-6">Supplier</label>
                        <label class="col-md-3">PPN</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <div class="col-sm-6">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" required="">
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" readonly class="form-control input-sm" name="ppn" id="ppn">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_type_makloon" id="id_type_makloon" class="form-control select2" required="">
                            </select>
                        </div>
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
            <h3 class="box-title m-b-0">Detail Material</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive" style="width:100%; ">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="95%">
                    <thead>
                        <tr>
                            <th style="text-align:center; width:3%">No</th>
                            <th style="text-align:center; width:auto">Material</th>
                            <th style="text-align:center; width:8%">Satuan</th>
                            <th style="text-align:center; width:16%">Harga</th>
                            <th style="text-align:center; width:8%">Cones</th>
                            <th style="text-align:center; width:8%">Min. Order (Cones)</th>
                            <th style="text-align:center; width:16%">Harga Cones</th>
                            <th style="text-align:center; width:8%">Tgl Berlaku</th>
                            <th style="text-align:center; width:16%">Produk Supplier</th>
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

        $('#id_supplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/supplier'); ?>',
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
        }).change(function() {
            var ppn = '';
            var data = $(this).select2('data');
            data = data[0];
            if (data.ppn == 'I') {
                ppn = 'Include';
            } else if (data.ppn == 'E') {
                ppn = 'Exclude';
            }
            document.getElementById('ppn').value = ppn;
        });

        $('#id_type_makloon').select2({
            minimumResultsForSearch: -1,
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_makloon_type'); ?>',
                type: 'GET',
                dataType: 'json',
                delay: 250,
                data: function() {
                    var query = {
                        id_supplier: $('#id_supplier').val()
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
        $('#id_type_makloon').on('select2:open', function(e) {
            const idSupplier = $('#id_supplier').val();
            console.log(idSupplier);
            if (idSupplier === undefined || idSupplier == '' || idSupplier == null) {
                alert('Pilih Supplier');
                return false;
            }
        })

        $('#id_supplier').on('select2:selecting', function(e) {
            const data = e.params.args.data;
            let iTypeMakloon = data?.userdata?.i_type_makloon.split(',');

            $('#id_type_makloon').select2("val", "");
            $('#id_type_makloon').find('option').remove();

            let options = [];
            if (iTypeMakloon && iTypeMakloon.length >= 1) {

                iTypeMakloon.map(x => {

                    let _option = {
                        id: x,
                        text: x
                    };

                    let newOption = new Option(_option.text, _option.id, false, false);
                    $('#id_type_makloon').append(newOption).trigger('change');
                })
            }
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
        const supplier = $('#id_supplier').val();
        if (supplier === undefined || supplier == '' || supplier == null) {
            alert('Pilih Supplier terlebih dahulu');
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
                        <select class="form-control input-sm select2" name="item[${INDEX}][id_material]" required></select>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm" id="e_satuan_name_${INDEX}" name="item[${INDEX}][e_satuan_name] placeholder="" readonly>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm" name="item[${INDEX}][v_price] placeholder="0" onkeyup="angkahungkul(this);reformat(this)" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' required>
                    </td>
                    <td>
                        <div class="form-check" style="margin-bottom:unset; text-align: center;">
                            <input type="checkbox" class="form-check-input" id="cb${INDEX}" name="item[${INDEX}][f_cones]" style="width: 2rem; height: 2rem;">
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm" id="n_min_cones_order${INDEX}" name="item[${INDEX}][n_min_cones_order]" placeholder="0" onkeyup="angkahungkul(this);reformat(this)" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' required>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm" id="v_cones_price${INDEX}" name="item[${INDEX}][v_cones_price]" placeholder="0" onkeyup="angkahungkul(this);reformat(this)" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' required>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm date" name="item[${INDEX}][d_berlaku]" value="${formattedDate}" autocomplete="off" required readonly>
                    </td>
                    <td>
                        <input type="text" class="form-control input-sm date" style="text-transform: uppercase;" name="item[${INDEX}][i_product_supplier]" value="" placeholder="Kode Produk Supplier" autocomplete="off">
                    </td>
                    <td class="text-center">
                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>
                </tr>`;

        $("#tabledatax tbody").append(html);
        const itemSelect = $(`select[name="item[${INDEX}][id_material]"]`);
        initSelect2Material(itemSelect);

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

    function initSelect2Material(element) {
        element.select2({
            placeholder: 'Pilih Material',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_material'); ?>',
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
                        results: data,
                    };
                },
                cache: false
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
                alert('Material sudah ada');
                return false;
            }

            // apply satuan
            element.closest('tr').find('input[id*="e_satuan_name"]').val(data?.userdata?.e_satuan_name ?? '');
        });
    }

    function initInputDate(element) {
        element.datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            // startDate: new Date(),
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
        let message = '';

        const rows = $('#tabledatax tbody tr');
        rows.each(function() {
            const idMaterial = $(this).find('select').val();
            if (idMaterial == null || idMaterial === undefined || idMaterial == '') {
                message = ' Material tidak valid';
                isValid = false;
            }

            let vPrice = $(this).find('input[name*="v_price"]').val();
            vPrice = parseFloat(formatulang(vPrice));
            if (vPrice == null || vPrice === undefined || vPrice == '') {
                message = ' Harga material tidak valid';
                isValid = false;
            }
        });

        $('#tabledatax tbody input[type="checkbox"]').each(function() {
            if ($(this).is(':checked')) {
                let itemText = $(this).closest('tr').children().find("select :selected").text();

                /** harga cones harus terisi */
                let vConesPrice = $(this).closest('tr').children().find('input[id*="v_cones_price"]').val();
                vConesPrice = parseFloat(vConesPrice.replaceAll(",", ""));
                console.log(vConesPrice);
                if (isNaN(vConesPrice) || vConesPrice <= 0) {
                    message = itemText + ' Harga Cones tidak valid';
                    isValid = false;
                }

                /** M.O.Q harus terisi */
                let moq = $(this).closest('tr').children().find('input[id*="n_min_cones_order"]').val();
                moq = parseFloat(moq.replaceAll(",", ""));
                console.log(moq);
                if (isNaN(moq) || moq <= 0) {
                    message = itemText + ' Minimal order (Cones) tidak valid';
                    isValid = false;
                }
            }
        });

        if (!isValid) {
            if (message == '') {
                message = 'Periksa kembali isian anda!';
            }
            swal(message);
            return false;
        }
    }
</script>