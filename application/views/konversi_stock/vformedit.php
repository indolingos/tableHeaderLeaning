<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Bagian Pembuat</label>
                        <label class="col-md-4">Nomor Dokumen</label>
                        <label class="col-md-4">Tanggal Dokumen</label>
                        <div class="col-sm-4">
                            <select name="ibagian" required="" id="ibagian" class="form-control select2" onchange="validasi()">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= ($row->i_bagian == $data_header->i_bagian) ? 'selected' : '' ?>><?= $row->e_bagian_name; ?></option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="text" name="i_document" required="" id="i_document" value="<?= $data_header->i_document; ?>" readonly="" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <input type="hidden" name="id" id="id" value="<?= $data_header->id ?>" required readonly>
                            <input type="text" id="d_document" required="" name="d_document" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data_header->d_document)); ?>" onchange="validasi()" readonly>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <?php if ($data_header->i_status == '1' || $data_header->i_status == '3' || $data_header->i_status == '7') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                            </div>
                        <?php } elseif ($data_header->i_status == '2') { ?>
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
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;" class="text-center bg-info text-white">#</th>
                            <th style="width: 50%;" class="text-center bg-danger text-white">Keluar</th>
                            <th style="width: 50%;" class="text-center bg-success text-white">Masuk</th>
                            <th style="width: 3%;" class="text-center bg-info text-white">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $index = 0;
                        $no = 1;
                        ?>
                        <tr class="row_jenis<?= $index ?> bg-warning">
                            <td class="text-center"><span class="counter"><?= $no ?></span></td>
                            <td colspan="2">
                                <select name="item[<?= $index ?>][id_jenis_konversi]" required="" id="id_jenis_konversi<?= $index ?>" class="form-control select2 select_jenis_konversi" onchange="change_jenis(this, <?= $index ?>)">
                                    <option value="<?= $data_header->id_jenis_konversi ?>"><?= $data_header->e_jenis_name ?></option>
                                </select>
                            </td>
                            <td class="text-center">
                                <!-- <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                                    <i class="fa fa-lg fa-minus-circle"></i>
                                </button> -->
                            </td>
                        </tr>
                        <tr class="row_isi<?= $index ?>">
                            <td colspan="2">
                                <table id="tabledataxkeluar<?= $index ?>" class="table color-table table-bordered class" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-danger text-white" style="width: 3%;">No</th>
                                            <th class="text-center bg-danger text-white" style="width: 36%;">Produk</th>
                                            <th class="text-center text-right bg-danger text-white" style="width: 8%;">Quantity</th>
                                            <th class="text-center bg-danger text-white" style="width: 36%;">Keterangan</th>
                                            <th class="text-center bg-danger text-white actionkeluar" style="width: 5%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $info = 'keluar';
                                        $indexInfo = 0;
                                        $i = 1;
                                        if ($data_header->id_jenis_konversi == 1) {
                                        ?>
                                            <tr>
                                                <td class="text-center"><span class="counter<?= $info ?>"><?= $i ?></span></td>
                                                <td>
                                                    <select data-urut="<?= $index ?>" data-urutinfo="<?= $indexInfo ?>" data-urutitem="0" data-info="<?= $info ?>" name="item[<?= $index ?>][<?= $indexInfo ?>][0][id_product_base<?= $info ?>]" class="select2 select_product_item <?= $index ?>">
                                                        <option value="<?= $data_header->id_product_base ?>"><?= $data_header->i_product_base . ' - ' . $data_header->e_product_basename . ' ' . $data_header->e_color_name . ' (' . $data_header->i_size . ')' ?></option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" name="item[<?= $index ?>][<?= $indexInfo ?>][0][n_qty<?= $info ?>]" min="1" value="<?= $data_header->n_quantity ?>" class="form-control input-sm text-right qty <?= $index ?>" />
                                                    <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][0][n_stock<?= $info ?>]" class="form-control input-sm text-right stock <?= $index ?>" value="<?= $data_header->n_saldo_akhir ?>" />
                                                    <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][0][e_info]" class="form-control input-sm text-right info" value="<?= $info ?>" />
                                                </td>
                                                <td>
                                                    <textarea type="text" name="item[<?= $index ?>][<?= $indexInfo ?>][0][e_remark<?= $info ?>]" class="form-control input-sm <?= $index ?>" placeholder="keterangan"><?= $data_header->e_remark ?></textarea>
                                                </td>
                                                <td class="text-center">
                                                </td>
                                            </tr>
                                            <?php } else {
                                            foreach ($data_detail as $key => $row) { ?>
                                                <tr>
                                                    <td class="text-center"><span class="counter<?= $info ?>"><?= $i ?></span></td>
                                                    <td>
                                                        <select data-urut="<?= $index ?>" data-urutinfo="<?= $indexInfo ?>" data-urutitem="<?= $key ?>" data-info="<?= $info ?>" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][id_product_base<?= $info ?>]" class="select2 select_product_item <?= $index ?>">
                                                            <option value="<?= $row->id_product_base_item ?>"><?= $row->i_product_base . ' - ' . $row->e_product_basename . ' ' . $row->e_color_name . ' (' . $row->i_size . ')' ?></option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][n_qty<?= $info ?>]" min="1" value="<?= $row->n_quantity ?>" class="form-control input-sm text-right qty <?= $index ?>" />
                                                        <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][n_stock<?= $info ?>]" class="form-control input-sm text-right stock <?= $index ?>" value="<?= $row->n_saldo_akhir ?>" />
                                                        <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][e_info]" class="form-control input-sm text-right info" value="<?= $info ?>" />
                                                    </td>
                                                    <td>
                                                        <textarea type="text" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][e_remark<?= $info ?>]" class="form-control input-sm <?= $index ?>" placeholder="keterangan"><?= $row->e_remark ?></textarea>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($key > 0) { ?>
                                                            <button type="button" class="iBtnDel<?= $info ?> btn-sm btn btn-circle btn-danger" onclick="deleteItem(this, '<?= $info ?>', <?= $index ?>)">
                                                                <i class="fa fa-lg fa-minus-circle"></i>
                                                            </button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                        <?php $i++;
                                            }
                                        } ?>
                                    </tbody>
                                </table>
                            </td>
                            <td colspan="2">
                                <table id="tabledataxmasuk<?= $index ?>" class="table color-table table-bordered class" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-success text-white" style="width: 3%;">No</th>
                                            <th class="text-center bg-success text-white" style="width: 36%;">Produk</th>
                                            <th class="text-center text-right bg-success text-white" style="width: 8%;">Quantity</th>
                                            <th class="text-center bg-success text-white" style="width: 36%;">Keterangan</th>
                                            <th class="text-center bg-success text-white actionmasuk" style="width: 5%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $info = 'masuk';
                                        $indexInfo = 1;
                                        $i = 1;
                                        if ($data_header->id_jenis_konversi == 2) {
                                        ?>
                                            <tr>
                                                <td class="text-center"><span class="counter<?= $info ?>"><?= $i ?></span></td>
                                                <td>
                                                    <select data-urut="<?= $index ?>" data-urutinfo="<?= $indexInfo ?>" data-urutitem="0" data-info="<?= $info ?>" name="item[<?= $index ?>][<?= $indexInfo ?>][0][id_product_base<?= $info ?>]" class="select2 select_product_item <?= $index ?>">
                                                        <option value="<?= $data_header->id_product_base ?>"><?= $data_header->i_product_base . ' - ' . $data_header->e_product_basename . ' ' . $data_header->e_color_name . ' (' . $data_header->i_size . ')' ?></option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" name="item[<?= $index ?>][<?= $indexInfo ?>][0][n_qty<?= $info ?>]" min="1" value="<?= $data_header->n_quantity ?>" oninput="validasiStock(this.value, <?= $index ?>, <?= $indexInfo ?>, 0, '<?= $info ?>')" class="form-control input-sm text-right qty <?= $index ?>" />
                                                    <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][0][n_stock<?= $info ?>]" class="form-control input-sm text-right stock <?= $index ?>" value="<?= $data_header->n_saldo_akhir ?>" />
                                                    <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][0][e_info]" class="form-control input-sm text-right info" value="<?= $info ?>" />
                                                </td>
                                                <td>
                                                    <textarea type="text" name="item[<?= $index ?>][<?= $indexInfo ?>][0][e_remark<?= $info ?>]" class="form-control input-sm <?= $index ?>" placeholder="keterangan"><?= $data_header->e_remark ?></textarea>
                                                </td>
                                                <td class="text-center">
                                                </td>
                                            </tr>
                                            <?php } else {
                                            foreach ($data_detail as $key => $row) { ?>
                                                <tr>
                                                    <td class="text-center"><span class="counter<?= $info ?>"><?= $i ?></span></td>
                                                    <td>
                                                        <select data-urut="<?= $index ?>" data-urutinfo="<?= $indexInfo ?>" data-urutitem="<?= $key ?>" data-info="<?= $info ?>" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][id_product_base<?= $info ?>]" class="select2 select_product_item <?= $index ?>">
                                                            <option value="<?= $row->id_product_base_item ?>"><?= $row->i_product_base . ' - ' . $row->e_product_basename . ' ' . $row->e_color_name . ' (' . $row->i_size . ')' ?></option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][n_qty<?= $info ?>]" min="1" value="<?= $row->n_quantity ?>" oninput="validasiStock(this.value, <?= $index ?>, <?= $indexInfo ?>, <?= $key ?>, '<?= $info ?>')" class="form-control input-sm text-right qty <?= $index ?>" />
                                                        <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][n_stock<?= $info ?>]" class="form-control input-sm text-right stock <?= $index ?>" value="<?= $row->n_saldo_akhir ?>" />
                                                        <input type="hidden" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][e_info]" class="form-control input-sm text-right info" value="<?= $info ?>" />
                                                    </td>
                                                    <td>
                                                        <textarea type="text" name="item[<?= $index ?>][<?= $indexInfo ?>][<?= $key ?>][e_remark<?= $info ?>]" class="form-control input-sm <?= $index ?>" placeholder="keterangan"><?= $row->e_remark ?></textarea>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($key > 0) { ?>
                                                            <button type="button" class="iBtnDel<?= $info ?> btn-sm btn btn-circle btn-danger" onclick="deleteItem(this, '<?= $info ?>', <?= $index ?>)">
                                                                <i class="fa fa-lg fa-minus-circle"></i>
                                                            </button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                        <?php $i++;
                                            }
                                        } ?>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar3('.date', 0, 0, <?= date_closing($folder) ?>);

        let INDEX = 0;
        let UNIQUE_ITEMS = [];

        // /* $("form").submit(function(event) {
        //     event.preventDefault();
        // });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

        const product_item = $('#tabledatax .select_product_item');
        product_item.each((i, e) => {
            let urut = $(e).data('urut');
            let urutInfo = $(e).data('urutinfo');
            let urutItem = $(e).data('urutitem');
            let info = $(e).data('info');

            initSelect2Product($(e), urut, info, urutItem, urutInfo);
        });

        initSelect2Jenis($(`select[name="item[0][id_jenis_konversi]"]`));

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $(`#submit`).click(function() {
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

            const jenis_konversi = $('#tabledatax .select_jenis_konversi');
            // console.log(jenis_konversi);
            /** validasi item kosong */
            if (rows.length <= 0 && jenis_konversi.length <= 0) {
                return alert('Item kosong');
            }

            jenis_konversi.each(function() {
                const t = $(this);
                console.log(t.val())
                if (isNaN(t.val()) || t.val() == '' || typeof(t.val()) == undefined || t.val() == null) {
                    isValid = false;
                }
            })

            const rowsproduct = $('#tabledatax .select_product_item');

            /** validasi product */
            rowsproduct.each(function() {
                const t = $(this);
                if (t.val() == '' || t.val() === undefined || t.val() == null) {
                    isValid = false;
                }
            });
            if (!isValid) {
                alert('Produk tidak valid');
                return false;
            }

            swal({
                title: "Ubah Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Ubah!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder . '/cform/update/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.sukses == true) {
                            $('#id').val(data.id);
                            swal("Sukses!", "No Dokumen : " + data.kode +
                                ", Berhasil Diubah :)", "success");
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            $("#addrow").attr("disabled", true);
                            $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Gagal Disimpan :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
                    }
                });
            });
        });

        $("#addrow").on("click", function() {
            /** check sudah pilih produk utama */
            let html = `
            <tr class="row_jenis${INDEX} bg-warning">
                <td class="text-center"><span class="counter"></span></td>
                <td colspan="2">
                    <select name="item[${INDEX}][id_jenis_konversi]" required="" id="id_jenis_konversi${INDEX}" class="form-control select2 select_jenis_konversi" onchange="change_jenis(this, ${INDEX})"></select>
                </td>
                <td class="text-center">
                    <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                        <i class="fa fa-lg fa-minus-circle"></i>
                    </button>
                </td>
            </tr>
            <tr class="row_isi${INDEX}">
                <td colspan="2">
                    <table id="tabledataxkeluar${INDEX}" class="table color-table table-bordered class" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center bg-danger text-white" style="width: 3%;">No</th>
                                <th class="text-center bg-danger text-white" style="width: 36%;">Produk</th>
                                <th class="text-center text-right bg-danger text-white" style="width: 8%;">Quantity</th>
                                <th class="text-center bg-danger text-white" style="width: 36%;">Keterangan</th>
                                <th class="text-center bg-danger text-white actionkeluar" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${generateTrProduct(INDEX, 0, 0, 'keluar')}
                        </tbody>
                    </table>
                </td>
                <td colspan="2">
                    <table id="tabledataxmasuk${INDEX}" class="table color-table table-bordered class" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center bg-success text-white" style="width: 3%;">No</th>
                                <th class="text-center bg-success text-white" style="width: 36%;">Produk</th>
                                <th class="text-center text-right bg-success text-white" style="width: 8%;">Quantity</th>
                                <th class="text-center bg-success text-white" style="width: 36%;">Keterangan</th>
                                <th class="text-center bg-success text-white actionmasuk" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${generateTrProduct(INDEX, 0, 1, 'masuk')}
                        </tbody>
                    </table>
                </td>
            </tr>
            `;

            $('#tabledatax>tbody').append(html);
            const itemSelect = $(`select[name="item[${INDEX}][id_jenis_konversi]"]`);
            const itemSelectProductkeluar = $(`select[name="item[${INDEX}][0][0][id_product_basekeluar]"]`);
            const itemSelectProductmasuk = $(`select[name="item[${INDEX}][1][0][id_product_basemasuk]"]`);
            initSelect2Jenis(itemSelect);
            initSelect2Product(itemSelectProductkeluar, INDEX, 'keluar', 0, 0);
            initSelect2Product(itemSelectProductmasuk, INDEX, 'masuk', 0, 1);

            reCounter();
            reCounterItem(INDEX, 'keluar');
            reCounterItem(INDEX, 'masuk');
            INDEX++;
        });

        $("#tabledatax").on("click", ".iBtnDel", function(event) {
            const product = $(this).closest('tr').find('select').val();
            // UNIQUE_ITEMS.pop(product);
            $(this).closest("tr").next().remove();
            $(this).closest("tr").remove();
            reCounter();
        });

    });

    function deleteItem(those, info, index) {
        $(those).closest("tr").remove();
        reCounterItem(index, info);
    }

    function reCounter() {
        let counter = 1;
        const rows = $('#tabledatax span.counter');
        rows.each(function() {
            const t = $(this);
            t.text(counter);
            counter++
        });
    }

    function initSelect2Jenis(element) {
        element.select2({
            placeholder: 'Pilih Jenis Konversi',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_jenis/'); ?>',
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
    }

    function initSelect2Product(element, index, info, indexItem, indexInfo) {
        let selected_product = $(`#tabledatax${info}${index}>tbody select`);
        let products = [];
        selected_product.each((index, el) => {
            if (el.value.length > 0) {
                products.push(el.value);
            }
        });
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
                        products: JSON.stringify(products)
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
            let info_opposite = (info == 'masuk') ? 'keluar' : 'masuk';
            let select_opposite = $(`#tabledatax${info_opposite}${index}>tbody select`);
            let product_opposite = [];
            select_opposite.each((index, el) => {
                product_opposite.push(el.value);
            });

            if (product_opposite.includes(_id)) {
                alert('Item tidak boleh ada yang sama antara table keluar dan masuk');
                return false;
            } else {
                $.ajax({
                    type: "post",
                    data: {
                        id_product: _id,
                        d_document: $(`#d_document`).val(),
                        ibagian: $(`#ibagian`).val(),
                    },
                    url: '<?= base_url($folder . '/cform/get_stock'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $(`input[name="item[${index}][${indexInfo}][${indexItem}][n_stock${info}]"]`).val((data.n_stock != null) ? data.n_stock : 0);
                        if (indexInfo == 0) {
                            validasiStock($(`input[name="item[${index}][${indexInfo}][${indexItem}][n_qty${info}]"]`).val(), index, indexInfo, indexItem, info);
                        }
                    },
                    error: function() {
                        swal('Error :(');
                    }
                });
            }
        })
    }

    function reCounterItem(index, info) {
        let counter = 1;
        const rows = $(`#tabledatax${info}${index} span.counter${info}`);
        rows.each(function() {
            const t = $(this);
            t.text(counter);
            counter++
        });
    }

    function addList(index, indexInfo, table, info) {
        let selected_product = $(`#tabledatax${info}${index}>tbody select`);
        let valid = true;
        selected_product.each((index, el) => {
            if (el.value.length <= 0) {
                valid = false;
            }
        });

        if (valid) {
            let tableLength = $(`${table} tbody tr`).length;
            let html = generateTrProduct(index, tableLength, indexInfo, info)

            $(`${table} tbody`).append(html);

            const itemSelectProduct = $(`select[name="item[${index}][${indexInfo}][${tableLength}][id_product_base${info}]"]`);
            initSelect2Product(itemSelectProduct, index, info, tableLength, indexInfo);
            reCounterItem(index, info);
        } else {
            alert('Isi dahulu yang kosong!!!!')
        }
    }

    function generateTrProduct(index, tableLength, indexInfo, info) {
        let html = `
            <tr>
                <td class="text-center"><span class="counter${info}"></span></td>
                <td>
                    <select data-urut="${index}" data-urutinfo="${indexInfo}" data-urutitem="${tableLength}" data-info="${info}" name="item[${index}][${indexInfo}][${tableLength}][id_product_base${info}]" class="select2 select_product_item ${index}"></select>
                </td>
                <td>
                    <input type="number" name="item[${index}][${indexInfo}][${tableLength}][n_qty${info}]" min="1" value="1" oninput="${(indexInfo == 0) ? validasiStock(this.value, index, indexInfo, tableLength, info) : ''}" class="form-control input-sm text-right qty ${index}"/>
                    <input type="hidden" name="item[${index}][${indexInfo}][${tableLength}][n_stock${info}]" class="form-control input-sm text-right stock ${index}"/>
                    <input type="hidden" name="item[${index}][${indexInfo}][${tableLength}][e_info]" class="form-control input-sm text-right info" value="${info}"/>
                </td>
                <td>
                    <textarea type="text" name="item[${index}][${indexInfo}][${tableLength}][e_remark${info}]" class="form-control input-sm ${index}" placeholder="keterangan"></textarea>
                </td>
                <td class="text-center">
                    ${
                        (tableLength > 0) ?
                        `<button type="button" class="iBtnDel${info} btn-sm btn btn-circle btn-danger" onclick="deleteItem(this, '${info}', ${index})">
                            <i class="fa fa-lg fa-minus-circle"></i>
                        </button>` : ''
                    }
                </td>
            </tr>
        `;
        return html;
    }

    function changeActionKeluarMasuk(jenis, index) {
        if (jenis == 1) {
            $(`#tabledataxkeluar${index} thead .actionkeluar`).html('Action');
            $(`#tabledataxmasuk${index} thead .actionmasuk`).html(
                `<button data-urut="${index}" type="button" id="addlistmasuk${index}" onclick="addList(${index}, 1, '#tabledataxmasuk${index}', 'masuk')" title="Tambah List" class="btn btn-sm btn-circle btn-warning"><i class="ti-plus"></i></button>`
            );
        } else {
            $(`#tabledataxmasuk${index} thead .actionmasuk`).html('Action');
            $(`#tabledataxkeluar${index} thead .actionkeluar`).html(
                `<button data-urut="${index}" type="button" id="addlistkeluar${index}" onclick="addList(${index}, 0, '#tabledataxkeluar${index}', 'keluar')" title="Tambah List" class="btn btn-sm btn-circle btn-warning"><i class="ti-plus"></i></button>`
            );
        }
    }

    function clearTableKeluarMasuk(index) {
        $(`#tabledataxkeluar${index} tbody tr:gt(0)`).remove();
        $(`#tabledataxmasuk${index} tbody tr:gt(0)`).remove();
        $(`select.${index}, textarea.${index}`).val('');
        $(`input.${index}`).val(1);
        $(`select.${index}`).html('');
    }

    function change_jenis(el, index) {
        clearTableKeluarMasuk(index);
        let jenis = parseInt($(el).val());
        changeActionKeluarMasuk(jenis, index);
    }

    function validasiStock(value, index, indexInfo, indexItem, info) {
        let qty = parseFloat(value);
        let stock = parseFloat($(`input[name="item[${index}][${indexInfo}][${indexItem}][n_stock${info}]"]`).val());
        if (qty > stock) {
            alert(`quantity: ${qty} tidak boleh lebih besar dari stock: ${stock}`);
            $(`input[name="item[${index}][${indexInfo}][${indexItem}][n_qty${info}]"]`).val(stock);
        }
    }

    function validasi_bu() {
        /** validasi quantity */
        let isValid = true;

        const rows = $('#tabledatax .qty');
        console.log(rows);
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

        const jenis_konversi = $('#tabledatax .select_jenis_konversi');
        console.log(jenis_konversi);
        /** validasi item kosong */
        if (rows.length <= 0 && jenis_konversi <= 0) {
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

    function get_stock(_id, index, info, indexItem, indexInfo) {
        $.ajax({
            type: "post",
            data: {
                id_product: _id,
                d_document: $(`#d_document`).val(),
                ibagian: $(`#ibagian`).val(),
            },
            url: '<?= base_url($folder . '/cform/get_stock'); ?>',
            dataType: "json",
            success: function(data) {
                $(`input[name="item[${index}][${indexInfo}][${indexItem}][n_stock${info}]"]`).val((data.n_stock != null) ? data.n_stock : 0);
                if (indexInfo == 0) {
                    validasiStock($(`input[name="item[${index}][${indexInfo}][${indexItem}][n_qty${info}]"]`).val(), index, indexInfo, indexItem, info);
                }
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function validasi() {
        const rows = $('#tabledatax .select_product_item');
        rows.each(function() {
            const t = $(this);
            let id = t.val();
            if (id != '' || id !== undefined || id != null) {
                let index = t.data('urut');
                let indexInfo = t.data('urutinfo');
                let indexItem = t.data('urutitem');
                let info = t.data('info');
                get_stock(id, index, info, indexItem, indexInfo);
            }
        });
    }
</script>