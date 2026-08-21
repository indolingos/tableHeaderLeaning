<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<input type="hidden" name="id" value="<?= $data_header->id ?>" required readonly>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Produk Utama</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-6">
                            <select type="text" id="id_product_base" name="id_product_base" class="form-control input-sm select2">
                                <option value="<?= $data_header->id_product_base ?>" selected>
                                    <?= "$data_header->i_product_base - $data_header->e_product_basename $data_header->e_color_name ($data_header->i_size)" ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="e_remark" rows="3" class="form-control input-sm" value="" placeholder="Isi keterangan jika ada!"><?= $data_header->e_remark ?></textarea>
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
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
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
            <h3 class="box-title m-b-0">Item Bundling</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 48%;">Produk</th>
                            <th class="text-right" style="width: 8%;">Quantity</th>
                            <th style="width: 36%;">Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; ?>
                        <?php foreach ($data_detail as $row) { ?>
                            <tr>
                                <td class="text-center"><span class="counter"><?= $index + 1 ?></span></td>
                                <td>
                                    <select name="item[<?= $index ?>][id_product_base]" class="select2">
                                        <option value="<?= $row->id_product_base ?>" selected>
                                            <?= "$row->i_product_base - $row->e_product_basename $row->e_color_name ($row->i_size)" ?>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="item[<?= $index ?>][n_qty]" min="1" value="<?= $row->n_qty ?>" class="form-control input-sm text-right qty" />
                                </td>
                                <td>
                                    <textarea type="text" name="item[<?= $index ?>][e_remark]" class="form-control input-sm" placeholder="keterangan"><?= $row->e_remark ?></textarea>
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

        $("#addrow").on("click", function() {

            /** check sudah pilih produk utama */
            const productBase = $('#id_product_base').val();
            if (productBase === undefined || productBase == null || productBase == '') {
                return alert('Pilih produk utama');
            }

            let html = `<tr>
            <td class="text-center"><span class="counter"></span></td>
            <td>
                <select name="item[${INDEX}][id_product_base]" class="select2"></select>
            </td>
            <td>
                <input type="number" name="item[${INDEX}][n_qty]" min="1" value="1" class="form-control input-sm text-right qty"/>
            </td>
            <td>
                <textarea type="text" name="item[${INDEX}][e_remark]" class="form-control input-sm" placeholder="keterangan"></textarea>
            </td>
            <td class="text-center">
                <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                    <i class="fa fa-lg fa-minus-circle"></i>
                </button>
            </td>
        </tr>`;

            $('#tabledatax tbody').append(html);
            const itemSelect = $(`select[name="item[${INDEX}][id_product_base]"]`);
            initSelect2Product(itemSelect);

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

        function initSelect2Product(element) {
            element.select2({
                placeholder: 'Cari Kode / Nama Barang Jadi',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_product/'); ?>',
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
                /** exception untuk produk utama */
                if ($(this).attr('id') == 'id_product_base') {
                    return;
                }

                const data = e.params.args.data;
                const _id = data.id;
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
        $('#tabledatax select').each(function() {
            initSelect2Product($(this))
        })

        $("#tabledatax").on("click", ".iBtnDel", function(event) {
            const product = $(this).closest('tr').find('select').val();
            UNIQUE_ITEMS.pop(product);
            $(this).closest("tr").remove();
            reCounter();
        });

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

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    })

    function validasi() {
        /** validasi quantity */
        let isValid = true;

        const rows = $('#tabledatax .qty');
        rows.each(function() {
            const t = $(this);
            if (isNaN(t.val()) || parseFloat(t.val()) <= 0 || t.val() == '') {
                isValid = false;
            }
        });

        if (!isValid) {
            alert('Quantity tidak valid');
            return false;
        }

        const products = $('#tabledatax .select2');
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

    function validateUniqueBundling(idProductBase) {
        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                url: '<?= base_url($folder . '/cform/validate_bundling_product/'); ?>',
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