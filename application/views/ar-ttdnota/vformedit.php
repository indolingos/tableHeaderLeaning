<style>
    /* CSS Kustom untuk Menyembunyikan Checkbox Asli */
    .hidden-checkbox {
        /* Sembunyikan input secara visual, namun tetap dapat diakses oleh screen reader */
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    /* Styling dasar untuk label yang terlihat seperti tombol/badge */
    .mode-label {
        cursor: pointer;
        transition: background-color 0.2s, transform 0.1s;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        /* Rounded pill shape */
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .filter-label {
        cursor: pointer;
        transition: background-color 0.2s, transform 0.1s;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        /* Rounded pill shape */
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>


<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $id_area . "/" . $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) {
                                                                                    echo 'selected';
                                                                                } else {
                                                                                    echo 'disabled';
                                                                                } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" readonly value="<?= $data->id; ?>">
                                <input type="text" name="i_document" id="i_document" value="<?= $data->i_document; ?>" readonly
                                    class="form-control input-sm"
                                    aria-label="Text input with dropdown button">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required=""
                                readonly value="<?= $data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2">
                                <?php if ($area) {
                                    foreach ($area as $row): ?>
                                        <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_area) {
                                                                                echo 'selected';
                                                                            } else {
                                                                                echo 'disabled';
                                                                            } ?>><?= "[" . $row->i_area . "] - " . $row->e_area; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-4">Tahun Periode</label>
                        <label class="col-md-4">Mode (Klik utk merubah Mode Tambah/Hapus)</label>
                        <label class="col-md-4">Filter (Klik utk merubah Filter Satuan/Range)</label>
                        <div class="col-sm-4">
                            <input type="text" id="periode" name="periode" class="form-control input-sm" required=""
                                value="<?php echo date("Y"); ?>">
                        </div>
                        <div class="col-sm-4">
                            <label for="f_mode" id="modeContainer" class="mode-label bg-info hover:bg-info text-gray">
                                <!-- 1. Input asli disembunyikan menggunakan kelas "hidden-checkbox" -->
                                <input type="checkbox" id="f_mode" name="f_mode" class="js-switch hidden-checkbox"
                                    onchange="changeFilterMode()" checked />

                                <!-- 2. Span ini adalah visual yang dilihat dan di-klik oleh pengguna -->
                                <span id="modeText" class="ml-2 align-middle">Tambah</span>
                            </label>
                        </div>
                        <div class="col-sm-4">
                            <label for="f_filter" id="filterContainer" class="filter-label bg-warning hover:bg-warning text-gray">
                                <!-- 1. Input asli disembunyikan menggunakan kelas "hidden-checkbox" -->
                                <input type="checkbox" id="f_filter" name="f_filter" class="js-switch hidden-checkbox"
                                    onchange="changeFilterMode()" checked />

                                <!-- 2. Span ini adalah visual yang dilihat dan di-klik oleh pengguna -->
                                <span id="filterText" class="ml-2 align-middle">Satuan</span>
                            </label>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-4 filter_range_tambah <?= ($f_filter == 'on') ? 'd-none' : '' ?>">
                            <label>Dokumen Awal</label>
                            <select name="i_nota_mulai" id="i_nota_mulai" data-placeholder="No Nota Awal" class="form-control select2">
                                <option value="<?= $i_nota_mulai; ?>"><?= $i_nota_id_mulai; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4 filter_range_tambah <?= ($f_filter == 'on') ? 'd-none' : '' ?>">
                            <label>Dokumen Akhir</label>
                            <select name="i_nota_akhir" id="i_nota_akhir" data-placeholder="No Nota Akhir" class="form-control select2">
                                <option value="<?= $i_nota_akhir; ?>"><?= $i_nota_id_akhir; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-4 filter_satuan_tambah <?= ($f_filter == 'on') ? '' : 'd-none' ?>">
                            <label>Dokumen (Satuan)</label>
                            <select name="i_nota_satuan" id="i_nota_satuan" data-placeholder="Pilih No Nota" class="form-control select2">
                                <option value="<?= $i_nota_mulai; ?>"><?= $i_nota_id_mulai; ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"
                                    onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                <button type="button" id="adddelrow" class="btn btn-info btn-rounded btn-sm"><i
                                        class="fa fa-lg fa-plus" id="iconTarget"></i>&nbsp;&nbsp;<span id="textTarget">Tambah Item</span></button>
                            <?php } ?>
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i
                                        class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i
                                        class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $id_area . "/" . $dfrom . "/" . $dto; ?>','#main'); return false;"><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Nota</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;">
                        -
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledetail" class="table color-table success-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th style="width: 30%;">No. Nota</th>
                                        <th style="width: 10%;">Tgl. Nota</th>
                                        <th style="width: 10%;">Tgl. Jatuh Tempo</th>
                                        <th>Pelanggan</th>
                                        <th class="text-right" width="13%" valign="center">Jumlah</th>
                                        <th class="text-center" style="width: 15%;">Ket</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0;
                                    if ($datadetail) {
                                        foreach ($datadetail as $key) {
                                            $selected1 = $key->e_remark == 'Nota Asli' ? 'selected' : '';
                                            $selected2 = $key->e_remark == 'Nota + SJ Asli' ? 'selected' : '';
                                            $selected3 = $key->e_remark == '>Nota Revisi' ? 'selected' : '';
                                            $i++; ?>
                                            <tr id="tr<?= $i; ?>">
                                                <td class="text-center">
                                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                </td>
                                                <td>
                                                    <input type="hidden" name="i_nota[]" id="i_nota<?= $i; ?>" value="<?= $key->i_document; ?>">
                                                    <input type="hidden" name="id_nota<?= $i; ?>" id="id_nota<?= $i; ?>" value="<?= $key->id_document_ref; ?>">
                                                    <span <?= $i; ?>"><?= $key->i_document; ?></span>
                                                </td>
                                                <td><input type="hidden" name="d_nota<?= $i; ?>" id="d_nota<?= $i; ?>" value="<?= $key->d_document; ?>"><span
                                                        <?= $i; ?>"><?= $key->d_nota; ?></span></td>
                                                <td><input type="hidden" name="d_jatuh_tempo<?= $i; ?>" id="d_jatuh_tempo<?= $i; ?>"
                                                        value="<?= $key->d_jatuh_tempo; ?>"><span class="d_jatuh_tempo<?= $i; ?>"><?= $key->d_jatuh_tempo; ?></span></td>
                                                <td><input type="hidden" name="e_customer_name_<?= $i; ?>" id="e_customer_name_<?= $i; ?>"
                                                        value="<?= $key->e_customer_name; ?>"><span class="e_customer_name_<?= $i; ?>"><?= $key->e_customer_name; ?></span></td>
                                                <td class="text-right"><input type="hidden" class="v_nota" name="v_nota_<?= $i; ?>" id="v_nota_<?= $i; ?>"
                                                        value="<?= $key->v_jumlah; ?>"><span class="text-right v_nota<?= $i; ?>"><?= number_format($key->v_jumlah); ?></span></td>
                                                <td><select data-nourut="<?= $i; ?>" required class="form-control select" name="e_remark_<?= $i; ?>" id="e_remark_<?= $i; ?>">
                                                        <option value="Nota Asli" <?= $selected1 ?>>Nota Asli</option>
                                                        <option value="Nota + SJ Asli" <?= $selected2 ?>>Nota + SJ Asli</option>
                                                        <option value="Nota Revisi" <?= $selected3 ?>>Nota Revisi</option>
                                                    </select></td>

                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="5">Total</th>
                                        <th class="text-right"><span id="jumlah"></span><input type="hidden"
                                                class="form-control form-control-sm text-right" name="v_jumlah"
                                                id="v_jumlah" value="0" readonly></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    function changeFilterMode() {
        // Mendapatkan referensi ke elemen
        const f_mode = document.getElementById('f_mode');
        const modeText = document.getElementById('modeText');
        const modeContainer = document.getElementById('modeContainer');
        const f_filter = document.getElementById('f_filter');
        const filterText = document.getElementById('filterText');
        const filterContainer = document.getElementById('filterContainer');

        // Definisi Teks untuk Setiap Status Mode
        const TEXT_ADD = "Tambah";
        const TEXT_DELETE = "Hapus";
        const TEXT_RANGE = "Range";
        const TEXT_SATUAN = "Satuan";

        // Definisi Warna untuk Setiap Status (Menggunakan Bootstrap Classes)
        const COLOR_ADD = "bg-info hover:bg-info text-gray";
        const COLOR_DELETE = "bg-danger hover:bg-danger text-gray";
        const COLOR_RANGE = "bg-success hover:bg-success text-gray";
        const COLOR_SATUAN = "bg-warning hover:bg-warning text-gray";

        const button = document.getElementById('adddelrow');
        const iconElement = document.getElementById('iconTarget');
        const textElement = document.getElementById('textTarget');

        const isChecked = f_mode.checked;
        const isCheckedFilter = f_filter.checked;

        if (isChecked) {
            // Status: TERCENTANG (Mode Tambah)
            modeText.textContent = TEXT_ADD;
            modeContainer.className = 'mode-label ' + COLOR_ADD;
            newClassName = 'btn btn-info btn-rounded btn-sm';
            iconElement.classList.remove('fa-minus');
            iconElement.classList.add('fa-plus');
            textElement.textContent = "Tambah Data";
        } else {
            // Status: TIDAK TERCENTANG (Mode Hapus)
            modeText.textContent = TEXT_DELETE;
            modeContainer.className = 'mode-label ' + COLOR_DELETE;
            newClassName = 'btn btn-danger btn-rounded btn-sm';
            iconElement.classList.remove('fa-plus');
            iconElement.classList.add('fa-minus');
            textElement.textContent = "Hapus Data";
        }

        if (isCheckedFilter) {
            // Status: TERCENTANG (Filter Satuan)
            filterText.textContent = TEXT_SATUAN;
            filterContainer.className = 'filter-label ' + COLOR_SATUAN;
            $(`.filter_satuan_tambah`).removeClass('d-none');
            $(`.filter_range_tambah`).addClass('d-none');
        } else {
            // Status: TIDAK TERCENTANG (Filter Range)
            filterText.textContent = TEXT_RANGE;
            filterContainer.className = 'filter-label ' + COLOR_RANGE;
            $(`.filter_satuan_tambah`).addClass('d-none');
            $(`.filter_range_tambah`).removeClass('d-none');
        }

        // Mengganti class button yang ada dengan string baru
        button.className = `${newClassName}`;
    }

    function getCurrentNotaFromTable() {
        let notaArray = [];
        let notaArrayObject = [];
        let elementSelectNota = $("#tabledetail tbody input[name*=i_nota]");
        if (elementSelectNota.length > 0) {
            elementSelectNota.each((i, val) => {
                const value = $(val).val();
                notaArray.push(value);
                notaArrayObject.push({
                    id: value,
                    text: value
                });
            });
        }
        return {
            notaArray,
            notaArrayObject
        };
    }

    function deleteItem() {
        if (!$(`#f_mode`).is(':checked')) {
            if ($(`#f_filter`).is(':checked')) {
                let nota_satuan = $(`#i_nota_satuan`).text().trim();
                if (nota_satuan == null || nota_satuan == '') {
                    swal('Maaf :(', 'Input hapus nota satuan tidak boleh kosong!!', 'info');
                } else {
                    // Buat array nota
                    let nota_array = nota_satuan.split(',')
                        .map(item => item.trim())
                        .filter(item => item !== '');

                    // Buat lookup object agar pencocokan super cepat
                    let nota_lookup = {};
                    nota_array.forEach(v => {
                        nota_lookup[v] = true;
                    });

                    // Hapus TR yang cocok
                    $('#tabledetail tbody tr').each(function() {
                        let input = $(this).find('input[name*=i_nota]');
                        let val = input.val();

                        if (nota_lookup[val]) {
                            $(this).remove();
                        }

                    });

                    // Renumbering nomor
                    $("#tabledetail tr:visible").find("spanx").each(function(i) {
                        $(this).html(i + 1);
                    });

                    // Hitung ulang
                    hetang();
                    $(`#i_nota_satuan`).html('');
                    $(`#i_nota_satuan`).val('');
                }
            } else {
                let awal_nota = $("#i_nota_mulai").find(":selected").text().trim();
                let akhir_nota = $("#i_nota_akhir").find(":selected").text().trim();

                if (!awal_nota || !akhir_nota || awal_nota === '' || akhir_nota === '') {
                    swal('Maaf :(', 'Input hapus awal nota dan akhir nota tidak boleh kosong!!', 'info');
                    return;
                }

                // Ambil semua nota dari tabel
                let allNota = getCurrentNotaFromTable().notaArray;

                // Pastikan array sudah terurut
                allNota.sort();

                // Tentukan index awal dan akhir
                let indexAwal = allNota.indexOf(awal_nota);
                let indexAkhir = allNota.indexOf(akhir_nota);

                // Validasi
                if (indexAwal === -1 || indexAkhir === -1) {
                    swal('Maaf :(', 'Range nota tidak ditemukan dalam tabel!', 'error');
                    return;
                }

                if (indexAwal > indexAkhir) {
                    swal('Maaf :(', 'Range nota tidak valid (awal lebih besar dari akhir).', 'error');
                    return;
                }

                // Ambil range nota yang akan dihapus
                let sliceNota = allNota.slice(indexAwal, indexAkhir + 1);

                // Buat lookup untuk mempercepat pencocokan
                let lookup = {};
                sliceNota.forEach(n => {
                    lookup[n] = true;
                });

                // Hapus semua TR yang cocok
                $("#tabledetail tbody tr").each(function() {
                    let val = $(this).find('input[name*=i_nota]').val();
                    if (lookup[val]) {
                        $(this).remove();
                    }
                });

                // Renumbering
                $("#tabledetail tr:visible").find("spanx").each(function(i) {
                    $(this).html(i + 1);
                });

                // Hitung ulang total
                hetang();
                $(`#i_nota_satuan`).html('');
                $(`#i_nota_satuan`).val('');
                $("#i_nota_mulai").html('');
                $("#i_nota_mulai").val('');
                $("#i_nota_akhir").html('');
                $("#i_nota_akhir").val('');
            }
        }
    }

    $(document).ready(function() {
        $('.select2').select2();
        // showCalendar('.date', null, 999, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#id_area`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #id_area`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#id_area`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
        // number();
        hetang();


        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $id_area . "','" . $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $id_area . "','" . $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $id_area . "','" . $dfrom . "','" . $dto; ?>');
        });

        $("#i_nota_mulai").select2({
            placeholder: 'Pilih Nota Awal',
            allowClear: true,
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_nota'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $("#id_area").val(),
                        periode: $("#periode").val(),
                        isAkhir: false,
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).change(function() {
            $(`#i_nota_akhir`).html('');
            $(`#i_nota_akhir`).val('');
        })

        $("#i_nota_akhir").select2({
            placeholder: 'Pilih Nota Akhir',
            allowClear: true,
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_nota'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $("#id_area").val(),
                        periode: $("#periode").val(),
                        awal_nota: $("#i_nota_mulai").find(":selected").text(),
                        isAkhir: true,
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).change(function() {})

        $("#i_nota_satuan").select2({
            placeholder: 'Pilih Nota',
            allowClear: true,
            width: '100%',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_nota'); ?>',
                dataType: "json",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_area: $("#id_area").val(),
                        periode: $("#periode").val(),
                        isAkhir: true,
                    };
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        }).change(function() {})

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#adddelrow").attr("disabled", true);
            $("#send").attr("disabled", false);
        }); */

        /*
        $('#send').click(function (event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $id_area . "','" . $dfrom . "','" . $dto; ?>');
        });
        */

        /**
         * Tambah/Hapus Item
         */
        var i = $('#jml').val();
        $("#adddelrow").on("click", function() {
            let nota_satuan = null;
            let awal_nota = null;
            let akhir_nota = null;

            // Tambah Item
            if ($(`#f_mode`).is(':checked')) {
                if ($(`#f_filter`).is(':checked')) {
                    nota_satuan = $(`#i_nota_satuan`).text().trim();
                    if (nota_satuan == null || nota_satuan == '') {
                        swal('Maaf :(', 'Input tambah nota satuan tidak boleh kosong!!', 'info');
                        return;
                    }
                } else {
                    awal_nota = $("#i_nota_mulai").find(":selected").text().trim();
                    akhir_nota = $("#i_nota_akhir").find(":selected").text().trim();
                    if (awal_nota == null || awal_nota == '' || akhir_nota == null || akhir_nota == '') {
                        swal('Maaf :(', 'Input tambah awal nota dan akhir nota tidak boleh kosong!!', 'info');
                        return;
                    }
                }

                $.ajax({
                    type: "post",
                    data: {
                        'nota_satuan': nota_satuan,
                        'awal_nota': awal_nota,
                        'akhir_nota': akhir_nota,
                        'f_filter': $(`#f_filter`).is(':checked')
                    },
                    beforeSend: function() {
                        //AddLoadingContent();
                    },
                    complete: function() {
                        //RemoveLoading();
                    },
                    url: '<?= base_url($folder . '/cform/get_detail_nota_render'); ?>',
                    dataType: "json",
                    success: function(res) {
                        $(`#i_nota_satuan`).html('');
                        $(`#i_nota_satuan`).val('');
                        $("#i_nota_mulai").html('');
                        $("#i_nota_mulai").val('');
                        $("#i_nota_akhir").html('');
                        $("#i_nota_akhir").val('');
                        let data = res.detail;
                        let col = '';
                        let no = $("#tabledetail tbody tr").length + 1;
                        data.map((val, i) => {
                            let currentJml = parseFloat($("#jml").val()) + 1;
                            if (!getCurrentNotaFromTable().notaArray.sort().includes(val.i_nota)) {
                                i++;
                                col = `<tr>
                                            <td class="text-center" valign="center"><spanx id="snum${currentJml}">${no}</spanx></td>
                                            <td><span id="inota${currentJml}">${val.i_nota}</span>
                                            <input type="hidden" id="i_nota${currentJml}" name="i_nota[]" value="${val.i_nota}">
                                            <input type="hidden" id="id_nota${currentJml}" name="id_nota${currentJml}" value="${val.i_nota_id}">
                                            </td>
                                            <td><span id="date_nota${currentJml}">${val.date_nota}</span><input type="hidden" id="d_nota${currentJml}" name="d_nota${currentJml}" value="${val.d_nota}"></td>
                                            <td><span id="date_jtempo${currentJml}">${val.date_jtempo}</span></td>
                                            <td><span id="e_customer_name${currentJml}">${val.e_customer}</span></td>
                                            <td class="text-right"><span id="nota_netto${currentJml}">${formatcemua(val.v_nota_netto)}</span><input type="hidden"  class="v_nota" id="v_nota_${currentJml}" name="v_nota_${currentJml}" value="${val.v_nota_netto}"></td>
                                            <td><select data-nourut="${currentJml}" required class="form-control select" name="e_remark_${currentJml}" id="e_remark_${currentJml}">
                                                <option value="Nota Asli" selected>Nota Asli</option>
                                                <option value="Nota + SJ Asli">Nota + SJ Asli</option>
                                                <option value="Nota Revisi">Nota Revisi</option>
                                            </select></td>
                                        </tr>`;

                                no++;
                                $("#tabledetail tbody").append(col);
                                $("#jml").val(currentJml);
                            }
                        });
                        hetang();
                    },
                });
            } else {
                // Hapus Item
                deleteItem();
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function del() {
        obj = $('#tabledetail tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    //new script
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#d_document').val(),
                'ibagian': $('#ibagian').val(),
                'id_area': $('#id_area').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#i_document').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function konfirm() {
        var jml = $('#jml').val();
        ada = false;
        if (jml == 0) {
            swal('Isi data item minimal 1 !!!');
            return false;
        } else {
            $("#tabledetail tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Nota tidak boleh kosong!');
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

    }

    function hetang() {
        let v_nota = 0;
        $("#tabledetail tbody tr td .v_nota").each(function() {
            let nilai = parseFloat($(this).val());
            if (isNaN(nilai)) {
                nilai = 0;
            }
            v_nota += nilai;
        });
        $('#jumlah').text(formatcemua(v_nota));
        $('#v_jumlah').val(v_nota);
    }
</script>