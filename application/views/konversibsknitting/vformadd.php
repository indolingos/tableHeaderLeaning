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
                        <label class="col-md-3">Keterangan</label>

                        <div class="col-md-3">
                            <select name="id_bagian" id="id_bagian" class="form-control select2">
                                <?php foreach ($bagian as $row): ?>
                                    <option value="<?= $row->id; ?>"><?= $row->e_bagian_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                        </div>
                        <div class="col-md-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?= date("d-m-Y"); ?>">
                        </div>
                        <div class="col-md-3">
                            <textarea id="e_remark" placeholder="Isi Keterangan Jika Ada!!!" name="e_remark" class="form-control"></textarea>
                        </div>
                    </div>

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
                            <th class="text-center" style="width: 12%;">Kode Barang</th>
                            <th class="text-center" style="width: 18%;">Nama Benang</th>
                            <th class="text-center" style="width: 15%;">Proses Penyebab</th>
                            <th class="text-center" style="width: 10%;">Stock</th>
                            <th class="text-center" style="width: 10%;">Quantity</th>
                            <th class="text-center" style="width: 12%;">Keterangan</th>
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
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
        // showCalendar('.date', 1830, 0, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#id_bagian`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
        number();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#id_bagian, #d_document').change(function(event) {
        number();
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'id_bagian': $('#id_bagian').val(),
                'tgl': $('#d_document').val()
            },
            url: '<?= base_url($folder . '/cform/generate_nomor_dokumen'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });

        clearDetailBarang();
    }

    var counter = 0;
    var counter = $('#jml').val();
    var counterx = counter - 1;

    $("#addrow").on("click", function() {
        counter++;
        counterx++;
        $("#tabledatax").attr("hidden", false);
        count = $('#tabledatax tr').length;

        $('#jml').val(counter);
        var newRow = $("<tr class='no tr" + counter + "'>");
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + counter + '">' + count + '</spanx></td>';
        cols += `<td>
                    <input type="text" readonly id="i_material${counter}" class="form-control input-sm">
                </td>`;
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
                        value="0" onkeyup="angkahungkul(this); valstockLive(${counter})" onfocus="if(this.value == '0'){this.value = ''}" onblur="if(this.value == '') {this.value = '0';}; valstockFinal(${counter})">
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
                swal('Error :)');
            }
        });
    }

    /**
     * Validasi LIVE (onkeyup): dijaga tetap ringan / tanpa popup selama
     * user masih mengetik, cuma menandai visual kalau melebihi stock.
     * Popup/konfirmasi tegas dipindah ke valstockFinal() saat blur,
     * supaya tidak mengganggu proses input angka.
     */
    function valstockLive(id) {
        var qty = parseFloat($('#n_quantity' + id).val());
        var stok = parseFloat($('#stok' + id).val());

        if (!isNaN(qty) && !isNaN(stok) && qty > stok) {
            $('#n_quantity' + id).addClass('is-invalid');
        } else {
            $('#n_quantity' + id).removeClass('is-invalid');
        }
    }

    /**
     * Validasi FINAL (onblur): tegas, munculkan alert & clamp ke stock
     * kalau melebihi. Ini juga masih akan dicek ulang di server saat
     * simpan, jadi validasi ini murni untuk UX.
     */
    function valstockFinal(id) {
        var qty = parseFloat($('#n_quantity' + id).val());
        var stok = parseFloat($('#stok' + id).val());

        if (isNaN(qty) || qty <= 0) {
            return;
        }

        if (qty > stok) {
            swal("Maaf :(", "Quantity Konversi tidak boleh lebih besar dari Stock Bagus = " + stok, "error");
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
        $('#jml').val(counter);
        restart();
    });

    function clearDetailBarang() {
        const allButton = $("body .ibtnDel");
        allButton.each(function() {
            $(this).trigger('click');
            counter--;
            counterx--;
            $('#jml').val(counter);
        });
    }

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

    function isDataValid() {
        let valid = true;
        if (cekProsesKosong()) valid = false;
        if (cekBarisKosong()) valid = false;
        if (cekQuantityKosong()) valid = false;
        return valid;
    }

    function konfirm() {
        var jml = $('#jml').val();
        if (jml == 0 || $('#tabledatax tbody tr').length == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        }
        return isDataValid();
    }
</script>