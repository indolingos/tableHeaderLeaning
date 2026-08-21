<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> <?= $title; ?> <a href="#"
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
                        <label class="col-md-3">Keterangan</label>

                        <input type="hidden" id="id" name="id" value="<?= $data->id ?>" />
                        <div class="col-md-3">
                            <select name="id_bagian" id="id_bagian" class="form-control select2">
                                <?php foreach ($bagian as $row): ?>
                                    <?php $selected = $row->id == $data->id_bagian ? 'selected' : ''; ?>
                                    <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_bagian_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                        </div>
                        <div class="col-md-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y", strtotime($data->d_document)); ?>">
                        </div>
                        <div class="col-md-3">
                            <textarea id="e_remark" placeholder="Isi Keterangan Jika Ada!!!" name="e_remark" class="form-control"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <div class="col">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                            <div class="col">
                                <button type="button" id="addrow" class="btn btn-info btn-block btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                            </div>
                        <?php } ?>
                        <div class="col">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <?php if ($data->i_status == '1') { ?>
                            <div class="col">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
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
        <div class="col-sm-11">
            <h3 class="box-title m-b-0">Detail Konversi Benang</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3%;">No</th>
                            <th class="text-center" style="width: 12%;">Kode Barang</th>
                            <th class="text-center" style="width: 18%;">Nama Benang</th>
                            <th class="text-center" style="width: 15%;">Proses Penyebab</th>
                            <th class="text-center" style="width: 10%;">Stock (Kg)</th>
                            <th class="text-center" style="width: 10%;">Quantity (Kg)</th>
                            <th class="text-center" style="width: 12%;">Keterangan</th>
                            <th class="text-center" style="width: 5%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        $editable = ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7');
                        foreach ($detail as $item) { ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i ?>"><?= $i ?></spanx>
                                </td>
                                <td><input type="text" readonly id="i_material<?= $i ?>" value="<?= $item->i_material ?>" class="form-control input-sm"></td>
                                <td>
                                    <select data-urut="<?= $i ?>" id="ematerial<?= $i ?>" name="items[<?= $i ?>][id_material]" class="form-control select2 input-material" <?= $editable ? '' : 'disabled' ?>>
                                        <option value="<?= $item->id_material ?>" selected><?= $item->e_material_name ?></option>
                                    </select>
                                </td>
                                <td>
                                    <select data-urut="<?= $i ?>" id="proses<?= $i ?>" name="items[<?= $i ?>][id_proses_penyebab]" class="form-control input-sm" <?= $editable ? '' : 'disabled' ?>>
                                        <?php foreach ($proses_penyebab as $row): ?>
                                            <option value="<?= $row->id; ?>" <?= $row->id == $item->id_proses_penyebab ? 'selected' : '' ?>><?= $row->e_proses_name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><input type="text" readonly class="form-control input-sm text-right" id="stok<?= $i ?>" value="<?= @$item->saldo_akhir ?? 0 ?>"></td>
                                <td>
                                    <input type="text" id="n_quantity<?= $i ?>" name="items[<?= $i ?>][n_quantity]"
                                        class="form-control input-sm text-right inputitem"
                                        value="<?= $item->n_quantity ?>" onkeyup="angkahungkul(this);valstockLive(<?= $i ?>)" onfocus="if(this.value == '0') this.value='';" onblur="if(this.value == '') this.value='0';valstockFinal(<?= $i ?>)" <?= $editable ? '' : 'disabled' ?>>
                                </td>
                                <td>
                                    <input type="text" id="e_remark<?= $i ?>" name="items[<?= $i ?>][e_remark]" value="<?= $item->e_remark ?>"
                                        class="form-control input-sm" placeholder="Keterangan..." <?= $editable ? '' : 'disabled' ?>>
                                </td>
                                <td class="text-center">
                                    <?php if ($editable) { ?>
                                        <button type="button" data-i="<?= $i ?>" title="Delete" class="ibtnDel btn btn-circle btn-danger">
                                            <i class="ti-close"></i>
                                        </button>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php $i++;
                        } ?>
                    </tbody>
                    <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
                </table>
            </div>
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
        // showCalendar('.date', 0, null);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#id_bagian`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
            $(`#proses${i}`).select2({
                width: '100%',
            });
            $(`#ematerial${i}`).select2({
                placeholder: 'Cari Berdasarkan Nama / Kode',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: '<?= base_url($folder . '/cform/datamaterial_mutasi'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            proses_penyebab: $('#proses' + i).val(),
                            id_bagian: $('#id_bagian').val(),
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
            }).on('select2:select', function(e) {
                let data = e.params.data;
                let urut = $(this).data('urut');
                var ids = new Set();
                var ada = false;

                $('#tabledatax select[id^="ematerial"]').each(function() {
                    var value = $(this).val();
                    if (!value) return;
                    if (ids.has(value)) {
                        swal("Kode Barang sudah ada !!!!!");
                        ada = true;
                        return false;
                    }
                    ids.add(value);
                });

                if (ada) {
                    $('#id_material' + urut).val('');
                    $('#i_material' + urut).val('');
                    $('#ematerial' + urut).val(null).trigger('change');
                    return;
                } else {
                    $('#i_material' + urut).val(data.i_material);
                    getstok(urut);
                }
            });
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    var counter = $('#jml').val();

    $("#addrow").on("click", function() {
        counter++;
        $('#jml').val(counter);
        var newRow = $("<tr class='no tr" + counter + "'>");
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + counter + '">' + counter + '</spanx></td>';
        cols += `<td><input type="text" readonly id="i_material${counter}" class="form-control input-sm"></td>`;
        cols += `<td>
                    <select data-urut="${counter}"
                        id="ematerial${counter}" 
                        name="items[${counter}][id_material]"
                        class="form-control">
                    </select>
                </td>`;
        cols += `<td>
                    <select id="proses${counter}" data-urut="${counter}" name="items[${counter}][id_proses_penyebab]" class="form-control input-sm select2">
                        <?php foreach ($proses_penyebab as $row): ?>
                        <option value="<?= $row->id; ?>"><?= $row->e_proses_name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>`;
        cols += `<td>
                    <input type="text" readonly class="form-control input-sm text-right" id="stok${counter}">
                </td>`;
        cols += `<td>
                    <input type="text" id="n_quantity${counter}" name="items[${counter}][n_quantity]"
                        class="form-control input-sm text-right inputitem" disabled
                        value="0" onkeyup="angkahungkul(this);valstockLive(${counter})" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == '') {this.value = '0';};valstockFinal(${counter})">
                </td>`;
        cols += `<td>
                    <input type="text" id="e_remark${counter}" name="items[${counter}][e_remark]" 
                        class="form-control input-sm" placeholder="Keterangan...">
                </td>`;
        cols += `<td class="text-center">
                    <button type="button" data-i="${counter}" title="Delete" class="ibtnDel btn btn-circle btn-danger">
                        <i class="ti-close"></i>
                    </button>
                </td>`;

        newRow.append(cols);
        $("#tabledatax").append(newRow);
        restart();
        $(`#proses${counter}`).select2({
            width: '100%',
        });
        $(`#ematerial${counter}`).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            width: "100%",
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/datamaterial_mutasi'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        proses_penyebab: $('#proses' + counter).val(),
                        id_bagian: $('#id_bagian').val(),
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
        }).on('select2:select', function(e) {
            let data = e.params.data;
            let urut = $(this).data('urut');
            var ids = new Set();
            var ada = false;

            $('#tabledatax select[id^="ematerial"]').each(function() {
                var value = $(this).val();
                if (!value) return;
                if (ids.has(value)) {
                    swal("Kode Barang sudah ada !!!!!");
                    ada = true;
                    return false;
                }
                ids.add(value);
            });

            if (ada) {
                $('#id_material' + urut).val('');
                $('#i_material' + urut).val('');
                $('#ematerial' + urut).val(null).trigger('change');
                return;
            } else {
                $('#i_material' + urut).val(data.i_material);
                getstok(urut);
            }
        });
    });

    function formatSelection(val) {
        return val.name;
    }

    function restart() {
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function getstok(id) {
        var id_material = $('#ematerial' + id).val();
        var id_bagian = $('#id_bagian').val();
        var d_document = $('#d_document').val();

        if (!id_material) {
            $('#stok' + id).val('');
            $('#n_quantity' + id).prop('disabled', true);
            return;
        }

        $.ajax({
            type: "post",
            data: {
                'id_material': id_material,
                'id_bagian': id_bagian,
                'd_document': d_document,
            },
            url: '<?= base_url($folder . '/cform/getstok'); ?>',
            dataType: "json",
            success: function(data) {
                var n_saldo_akhir = parseFloat(data?.n_saldo_akhir) || 0;
                if (n_saldo_akhir < 0 || isNaN(n_saldo_akhir)) n_saldo_akhir = 0;

                $('#stok' + id).val(n_saldo_akhir);
                $('#n_quantity' + id).prop('disabled', false);
            },
            error: function() {
                console.log('clear select2');
            }
        });
    }

    /** Live: ringan, tanpa popup, cuma highlight visual */
    function valstockLive(id) {
        var qty = parseFloat($('#n_quantity' + id).val());
        var stok = parseFloat($('#stok' + id).val());

        if (!isNaN(qty) && !isNaN(stok) && qty > stok) {
            $('#n_quantity' + id).addClass('is-invalid');
        } else {
            $('#n_quantity' + id).removeClass('is-invalid');
        }
    }

    /** Final: tegas, alert + clamp saat blur */
    function valstockFinal(id) {
        var qty = parseFloat($('#n_quantity' + id).val());
        var stok = parseFloat($('#stok' + id).val());

        if (isNaN(qty) || qty <= 0) return;

        if (qty > stok) {
            swal("Maaf :(", "Quantity Konversi tidak boleh lebih besar dari Stock Bagus = " + stok + " Kg", "error");
            $('#n_quantity' + id).val(stok);
            $('#n_quantity' + id).removeClass('is-invalid');
        }
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        var no = $(this).data('i');
        var select = $('#ematerial' + no);
        if (select.data('select2')) {
            select.select2('destroy');
        }
        $(this).closest("tr").remove();
        restart();
    });

    function cekBarisKosong() {
        let kosong = false;
        $('#tabledatax select[id^="ematerial"]').each(function() {
            if (!$(this).val()) {
                swal('Isi dulu Nama Benang yang masih kosong!!');
                kosong = true;
            }
        });
        return kosong;
    }

    function cekProsesKosong() {
        let kosong = false;
        $('#tabledatax select[id^="proses"]').each(function() {
            if (!$(this).val()) {
                swal('Proses Penyebab wajib dipilih untuk setiap item!!');
                kosong = true;
            }
        });
        return kosong;
    }

    function cekQuantityKosong() {
        let zeroQty = false;
        $('#tabledatax input[id^="n_quantity"]').each(function() {
            let value = $(this).val();
            if (value === '' || parseFloat(value) <= 0) {
                swal('Quantity tidak valid !!');
                zeroQty = true;
            }
        });
        return zeroQty;
    }

    function konfirm() {
        if ($('#tabledatax tbody tr').length == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        }
        let valid = true;
        if (cekProsesKosong()) valid = false;
        if (cekBarisKosong()) valid = false;
        if (cekQuantityKosong()) valid = false;
        return valid;
    }
</script>