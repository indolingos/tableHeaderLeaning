<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= encrypt_url($search) ?>/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Produk Utama</label>
                        <label class="col-md-6">Jenis Makloon</label>
                        <div class="col-sm-6">
                            <select type="text" id="id_product_base" name="id_product_base" class="form-control input-sm select2">
                                <option value="<?= $data_header[0]->id_product_base ?>" selected>
                                    <?= $data_header[0]->text_product_header ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select type="text" id="id_type_makloon" name="id_type_makloon" class="form-control input-sm select2">
                                <option value="<?= $data_header[0]->id_type_makloon ?>" selected>
                                    <?= $data_header[0]->text_type_makloon ?>
                                </option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-lg fa-plus mr-2"></i>Item</button>
                        </div>
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform/index/<?= encrypt_url($search) ?>/","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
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
            <h3 class="box-title m-b-0">Item Produk Makloon</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 40%;">Perusahaan</th>
                            <th style="width: 52%;">Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; ?>
                        <?php foreach ($data_header as $row) { ?>
                            <tr>
                                <td class="text-center"><span class="counter"><?= $index + 1 ?></span></td>
                                <td>
                                    <select name="item[<?= $index ?>][id_company_customer]" class="select2 select_company">
                                        <option value="<?= $row->id_company_customer ?>" selected>
                                            <?= $row->text_company ?>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <select name="item[<?= $index ?>][id_product_customer]" class="select2 select_product">
                                        <option value="<?= $row->id_product_customer ?>" selected>
                                            <?= $row->text_product_item ?>
                                        </option>
                                    </select>
                                    <input type="hidden" name="item[<?= $index ?>][e_tabel_name]" value="<?= $row->e_tabel_name ?>" />
                                    <input type="hidden" name="item[<?= $index ?>][id]" value="<?= $row->id ?>" />
                                </td>
                                <td class="text-center">
                                    <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                                        <i class="fa fa-lg fa-minus-circle"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</form>


<script>
    $(document).ready(function() {
        let INDEX = 0;
        let UNIQUE_ITEMS = [];

        $('#tabledatax tbody tr').each(function() {
            INDEX += 1;
            const row = $(this);
            let id = row.children().find('select').val();
            UNIQUE_ITEMS.push(id);
        });

        /* $("form").submit(function(event) {
            event.preventDefault();
        }); */

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

        $("#addrow").on("click", function() {

            /** check sudah pilih produk utama */
            const productBase = $('#id_product_base').val();
            if (productBase === undefined || productBase == null || productBase == '') {
                return alert('Pilih produk utama');
            }

            let html = `<tr>
            <td class="text-center"><span class="counter"></span></td>
            <td>
                <select data-i="${INDEX}" name="item[${INDEX}][id_company_customer]" class="select2 select_company"></select>
            </td>
            <td>
                <select name="item[${INDEX}][id_product_customer]" class="select2 select_product"></select>
                <input type="hidden" name="item[${INDEX}][e_tabel_name]" />
                <input type="hidden" name="item[${INDEX}][id]" value="" />
            </td>
            <td class="text-center">
                <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                    <i class="fa fa-lg fa-minus-circle"></i>
                </button>
            </td>
        </tr>`;

            $('#tabledatax').append(html);
            const itemSelectCompany = $(`select[name="item[${INDEX}][id_company_customer]"]`);
            initSelect2Company(itemSelectCompany);

            const itemSelect = $(`select[name="item[${INDEX}][id_product_customer]"]`);
            initSelect2Product(itemSelect, INDEX);

            reCounter();
            INDEX++;
        });

        function reCounter() {
            let counter = 1;
            const rows = $('#tabledatax span.counter');
            rows.each(function() {
                const t = $(this);
                t.text(counter);
                counter++
            });
        }

        function initSelect2TypeMakloon(element) {
            element.select2({
                placeholder: 'Cari Kode/Nama Tipe Makloon',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_type_makloon/'); ?>',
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
            });
            element.on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const _id = data.id;
            })
        }

        function initSelect2Company(element) {
            element.select2({
                placeholder: 'Cari Nama Perusahaan',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_company/'); ?>',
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
            }).change(function() {
                let index = $(this).data('i');
                $(`select[name="item[${index}][id_product_customer]"]`).val('');
                $(`select[name="item[${index}][id_product_customer]"]`).html('');
            });
            element.on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const _id = data.id;
            })
        }

        function initSelect2Product(element, index = null) {
            element.select2({
                placeholder: 'Cari Kode / Nama Barang Jadi',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_product/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        params.page = params.page || 1;
                        var query = {
                            q: params.term,
                            page: params.page,
                            per_page: (index != null) ? 20 : 10
                        }
                        if (index != null) {
                            query.id_company_customer = $(`select[name="item[${index}][id_company_customer]"]`).val();
                            query.id_product_base = $(`#id_product_base`).val();
                            query.id_type_makloon = $(`#id_type_makloon`).val();
                            query.header = true;
                        }
                        return query;
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        // console.log(data, params)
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
                const _id = data.id;

                /* add to tabel_name */
                if (index != null) {
                    $(`input[name="item[${index}][e_tabel_name]"]`).val(data.e_tabel_name);
                }

                /** exception untuk produk utama */
                if ($(this).attr('id') == 'id_product_base') {
                    validateUniqueMapping(_id);
                    return;
                }

                let valid = true;
                if (UNIQUE_ITEMS.includes(_id)) {
                    alert('Item sudah ada');
                    valid = false;
                }

                const idProductMain = $('#id_product_base').val();
                const idProductBase = _id;
                if (idProductBase == idProductMain) {
                    alert('Item tidak boleh sama dengan produk utama');
                    valid = false;
                }

                if (valid) {
                    UNIQUE_ITEMS.push(_id);
                    console.log(UNIQUE_ITEMS);
                } else {
                    return false;
                }
            })
        }

        initSelect2Product($('#id_product_base'));
        initSelect2TypeMakloon($('#id_type_makloon'));
        $('#tabledatax .select_product').each(function(i, e) {
            initSelect2Product($(this), i);
        })

        $('#tabledatax .select_company').each(function() {
            initSelect2Company($(this));
        })

        $('#id_type_makloon').on('change', function() {
            INDEX = 0;
            UNIQUE_ITEMS = [];
            clear_table();
        });

        $("#tabledatax").on("click", ".iBtnDel", function(event) {
            const product = $(this).closest('tr').find('select').val();
            UNIQUE_ITEMS.pop(product);
            $(this).closest("tr").remove();
            reCounter();
        });

        function clear_table() {
            $("#tabledatax > tbody").remove();
        }

        function validateUniqueItem(element, params) {
            const data = params.params.args.data;
            const _id = data.id;
            let isValid = true;
            if (UNIQUE_ITEMS.includes(_id)) {
                alert('Item sudah ada');
                isValid = false;
            }

            const idProductMain = $('#id_product_base').val();
            const idProductBase = _id;
            if (idProductBase == idProductMain) {
                alert('Item tidak boleh sama dengan produk utama');
                isValid = false;
            }

            if (isValid) {
                UNIQUE_ITEMS.push(_id);
                console.log(UNIQUE_ITEMS);
            } else {
                return false;
            }
        }

    })

    function validasi() {
        /** validasi quantity */
        let isValid = true;

        const rows = $('#tabledatax .select_product');

        /** validasi item kosong */
        if (rows.length <= 0) {
            return alert('Item kosong');
        }

        /** validasi product */
        rows.each(function() {
            const t = $(this);
            if (t.val() == '' || t.val() === undefined || t.val() == null) {
                isValid = false;
            }
        });
        if (!isValid) {
            alert('Produk tidak valid');
            return false;
        }

        /** disable button submit and add item */
        $('#submit').attr('disabled', 'disabled');
        $('#addrow').attr('disabled', 'disabled');

        $('form').submit();
    }

    function validateUniqueMapping(idProductBase) {
        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/validate_mapping_product/'); ?>',
                type: 'GET',
                dataType: 'json',
                delay: 250,
                data: {
                    "id_product_base": idProductBase
                },
                success: function(result) {
                    myResolve(result); // when successful
                },
                error: function(error) {
                    myReject(error)
                }
            });
        });

        // "Consuming Code" (Must wait for a fulfilled Promise)
        myPromise.then(
            function(result) {
                console.log(result);
                if (result?.status == false) {
                    alert(result?.message);
                    $("#id_product_base").val('').trigger('change');
                }
            },
            function(error) {
                /* code if some error */
                console.log(error)
            }
        );
    }
</script>