<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<input type="hidden" name="id" value="<?= $data_header->id ?>" required readonly>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Kode Ekspedisi</label>
                        <label class="col-md-3">Nama Ekspedisi</label>
                        <label class="col-md-6">Alamat Ekspedisi</label>
                        <div class="col-sm-3">
                            <input type="text" id="i_sl_ekspedisi" required readonly value="<?= $data_header->i_sl_ekspedisi ?>" name="i_sl_ekspedisi" placeholder="Kode Ekspedisi" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_sl_ekspedisi" required value="<?= $data_header->e_sl_ekspedisi ?>" name="e_sl_ekspedisi" placeholder="Nama Ekspedisi" class="form-control input-sm">
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="e_sl_ekspedisi_address" class="form-control input-sm" required placeholder="Isi Alamat!"><?= $data_header->e_sl_ekspedisi_address ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kota Ekspedisi</label>
                        <label class="col-md-3">Telepon Ekspedisi</label>
                        <label class="col-md-6">Fax Ekspedisi</label>
                        <div class="col-sm-3">
                            <input type="text" id="e_sl_ekspedisi_city" required value="<?= $data_header->e_sl_ekspedisi_city ?>" name="e_sl_ekspedisi_city" placeholder="Kota Ekspedisi" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <input type="number" id="e_sl_ekspedisi_phone" minlength="12" maxlength="20" value="<?= $data_header->e_sl_ekspedisi_phone ?>" name="e_sl_ekspedisi_phone" placeholder="Telepon Ekspedisi" class="form-control input-sm">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" value="<?= $data_header->e_sl_ekspedisi_fax ?>" name="e_sl_ekspedisi_fax" class="form-control input-sm" value="" placeholder="Fax Ekspedisi">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>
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
            <h3 class="box-title m-b-0">Item Area Ekspedisi</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: 36%;">Area</th>
                            <th style="width: 5%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; ?>
                        <?php foreach ($data_detail as $row) { ?>
                            <tr>
                                <td class="text-center"><span class="counter"><?= $index + 1 ?></span></td>
                                <td>
                                    <select name="item[<?= $index ?>][id_area]" class="select2">
                                        <option value="<?= $row->id_area ?>" selected>
                                            <?= "$row->i_area - $row->e_area" ?>
                                        </option>
                                    </select>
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
            let html = `<tr>
            <td class="text-center"><span class="counter"></span></td>
            <td>
                <select name="item[${INDEX}][id_area]" class="select2"></select>
            </td>
            <td class="text-center">
                <button type="button" class="iBtnDel btn-sm btn btn-circle btn-danger">
                    <i class="fa fa-lg fa-minus-circle"></i>
                </button>
            </td>
        </tr>`;

            $('#tabledatax tbody').append(html);
            const itemSelect = $(`select[name="item[${INDEX}][id_area]"]`);
            initSelect2Area(itemSelect);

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

        function initSelect2Area(element) {
            element.select2({
                placeholder: 'Cari Kode / Nama Area',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_area/'); ?>',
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

                /** exception untuk produk utama */
                if ($(this).attr('id') == 'id_area') {
                    validateUniqueArea(_id);
                    return;
                }

                let valid = true;
                if (UNIQUE_ITEMS.includes(_id)) {
                    alert('Item sudah ada');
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

        $('#tabledatax select.select2').each(function() {
            initSelect2Area($(this))
        })

        $("#tabledatax").on("click", ".iBtnDel", function(event) {
            const area = $(this).closest('tr').find('select').val();
            UNIQUE_ITEMS.pop(area);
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
    });


    function validasi() {
        /** validasi quantity */
        let isValid = true;

        const kode = $('#i_sl_ekspedisi'),
            nama = $('#e_sl_ekspedisi'),
            alamat = $('#e_sl_ekspedisi_address'),
            city = $('#e_sl_ekspedisi_city');
        console.log(kode.val(), nama.val(), alamat.val(), city.val())
        if (kode.val() == '' || nama.val() == '' || alamat.val() == '' || city.val() == '') {
            return alert('Kode, Nama, Alamat dan Kota tidak boleh kosong');
        }

        const rows = $('#tabledatax select.select2');
        /** validasi item kosong */
        if (rows.length <= 0) {
            return alert('Item kosong');
        }

        /** validasi area */
        rows.each(function() {
            const t = $(this);
            console.log(t.val())
            if (t.val() == '' || t.val() === undefined || t.val() == null) {
                isValid = false;
            }
        });

        if (!isValid) {
            alert('Area tidak valid');
            return false;
        }

        /** disable button submit and add item */
        $('#submit').attr('disabled', 'disabled');
        $('#addrow').attr('disabled', 'disabled');

        $('form').submit();
    }
</script>