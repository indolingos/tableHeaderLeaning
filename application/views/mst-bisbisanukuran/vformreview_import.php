<?php /** helper function  */

function return_highlight($item, $key) {
    return @$item['errors'] == $key ? 'highlight' : 'table-danger';
}

function return_tooltip($item, $key, $text='') {
    switch (true) {
        case $key == 'row': {
            $message = 'Item ini sudah ada di dalam database!';
            break;
        }

        case $key == 'duplicate': {
            $message = 'Baris ini duplikat dalam templatenya!';
            break;
        }

        default: 
            $message = "$text $item[$key] tidak ditemukan di dalam database!";
        break;
    }

    $html = <<<HTML
        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
            class="btn btn-default" data-container="body" data-toggle="popover" 
            data-placement="right" title="$message">
        </i>
    HTML;
    return @$item['errors'] == $key ? $html : '';
}

?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
            </div>
            <div class="white-box" id="detail">
                <div class="row mb-4">
                    <div class="col-sm-12 mb-4">
                        <span class="notekode"><b>Note : </b></span><br/>
                        <span class="notekode">* Data Baris Berwarna Merah Tidak Sesuai, Periksa Kembali Data Upload, Pastikan Sesuai Contoh Template Yang Diberikan.</span><br>
                        <span class="notekode">* Baris Berwarna Merah Dapat Disebabkan Karena Data Tidak Sesuai atau Data Sudah Terdaftar Didalam Sistem.</span><br>
                        <span class="notekode">* Hanya Data Valid Yang Akan Tersimpan.</span><br>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div style="overflow-x: auto; white-space: nowrap;">
                            <form>
                                <div class="table-responsive">
                                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Kode Material</th>
                                                <th>Jenis Potong</th>
                                                <th>Ukuran Bisbisan</th>
                                                <th>Lebar Kain</th>
                                                <th>% Hilang Lebar Kain</th>
                                                <th>Lebar Kain Jadi</th>
                                                <th>Jumlah Roll</th>
                                                <th>% Tambah Panjang Kain</th>
                                                <th>Panjang Bisbisan</th>
                                                <th>Panjang Bisbisan per 1m</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index = 0; if (empty(@$data ?? [])) { ?>
                                                <tr>
                                                    <td colspan="11" class="text-center">Data Tidak Ditemukan</td>
                                                </tr>
                                            <?php } else { ?>
                                                <!-- Render Data Upload -->
                                                <?php if (@$data['invalid']) { ?>
                                                    <?php foreach ($data['invalid'] as $row) { ?>
                                                        <tr class="t-row invalid">
                                                            <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index +1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                            <td class="<?= return_highlight($row, 'i_material') ?>">
                                                                <?= $row['i_material']; ?> <?= return_tooltip($row, 'i_material', 'Kode Material') ?>                                                                
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'e_jenis_potong') ?>">
                                                                <?= $row['e_jenis_potong']; ?> <?= return_tooltip($row, 'e_jenis_potong', 'Jenis Potong') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'n_bisbisan') ?>">
                                                                <?= $row['n_bisbisan']; ?> <?= return_tooltip($row, 'n_bisbisan', 'Ukuran Bisbisan') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_lebar_kain_awal') ?>">
                                                                <?= $row['v_lebar_kain_awal']; ?> <?= return_tooltip($row, 'v_lebar_kain_awal', 'Lebar Kain') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'n_hilang_lebar') ?>">
                                                                <?= $row['n_hilang_lebar']; ?> <?= return_tooltip($row, 'n_hilang_lebar', '% Hilang Lebar Kain') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_lebar_kain_akhir') ?>">
                                                                <?= $row['v_lebar_kain_akhir']; ?> <?= return_tooltip($row, 'v_lebar_kain_akhir', 'Lebar Kain Jadi') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_jumlah_roll') ?>">
                                                                <?= $row['v_jumlah_roll']; ?> <?= return_tooltip($row, 'v_jumlah_roll', 'Jumlah Roll') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'n_tambah_panjang') ?>">
                                                                <?= $row['n_tambah_panjang']; ?> <?= return_tooltip($row, 'n_tambah_panjang', '% Tambah Panjang Kain') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'n_panjang_bis') ?>">
                                                                <?= $row['n_panjang_bis']; ?> <?= return_tooltip($row, 'n_panjang_bis', 'Panjang Bisbisan') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_panjang_bis') ?>">
                                                                <?= $row['v_panjang_bis']; ?> <?= return_tooltip($row, 'v_panjang_bis', 'Panjang Bisbisan per 1m') ?>
                                                            </td>
                                                        </tr>
                                                    <?php $index++; } ?>
                                                <?php } ?>
                                                <?php if (@$data['valid']) { ?>
                                                    <?php /* $index = 0;*/ foreach ($data['valid'] as $row) { ?>
                                                        <tr class="table-success t-row valid">
                                                            <td class="text-center t-no">
                                                                <?= $index +1 ?>
                                                                <!-- kalau pake data table kolom pertama akan di replace, jangan menyimpan parameter disini -->
                                                            </td>
                                                            <td>
                                                                <?= $row['i_material']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][i_material]" id="i_material<?= $index; ?>" value="<?= $row['i_material'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_jenis_potong']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_jenis_potong]" id="e_jenis_potong<?= $index; ?>" value="<?= $row['e_jenis_potong'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['n_bisbisan']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][n_bisbisan]" id="n_bisbisan<?= $index; ?>" value="<?= $row['n_bisbisan'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_lebar_kain_awal']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_lebar_kain_awal]" id="v_lebar_kain_awal<?= $index; ?>" value="<?= $row['v_lebar_kain_awal'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['n_hilang_lebar']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][n_hilang_lebar]" id="n_hilang_lebar<?= $index; ?>" value="<?= $row['n_hilang_lebar'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_lebar_kain_akhir']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_lebar_kain_akhir]" id="v_lebar_kain_akhir<?= $index; ?>" value="<?= $row['v_lebar_kain_akhir'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_jumlah_roll']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_jumlah_roll]" id="v_jumlah_roll<?= $index; ?>" value="<?= $row['v_jumlah_roll'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['n_tambah_panjang']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][n_tambah_panjang]" id="n_tambah_panjang<?= $index; ?>" value="<?= $row['n_tambah_panjang'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['n_panjang_bis']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][n_panjang_bis]" id="n_panjang_bis<?= $index; ?>" value="<?= $row['n_panjang_bis'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_panjang_bis']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_panjang_bis]" id="v_panjang_bis<?= $index; ?>" value="<?= $row['v_panjang_bis'] ?>" readonly>
                                                            </td>
                                                        </tr>
                                                    <?php $index++; } ?>
                                                <?php } ?>
                                                <!-- Render Data Upload-->
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/','#main'); return false;"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        popover();
        initDatatable();
        /* setTimeout(function() {
            swal({
                title: "Success!",
                text: `Data Excel: <?= $data['count_before'] ?> Baris\n Data Preview: <?= $data['count_after'] ?>\n Data Duplikat: <?= $data['count_after'] - $data['count_before'] ?> Baris`,
                type: "success",
                showConfirmButton: false,
                timer: 1500
            });
        }, 1000); */
    });

    $("#submit").click(function(event) {
        event.preventDefault();

        let tabledatay = $('#tabledatay tbody tr').length;
        if (tabledatay == 0) {
            return swal({
                title: "Maaf!",
                text: "Tidak ada Data!",
                type: "info",
                showConfirmButton: false,
                timer: 1500
            });
        }

        // Ambil tombol konfirmasi swal
        var $swalConfirm = $(".sa-confirm-button-container button.confirm");

        // Disable + ganti text loading
        $swalConfirm.prop("disabled", true).text("Menyimpan...");

        var table = $('#tabledatay').DataTable();
        var allHiddenData = [];

        table.rows().every(function () {
            var rowNode = this.node();

            var hiddenInputs = $(rowNode)
                .find('input[type="hidden"]')
                .serialize();

            if (hiddenInputs) {
                allHiddenData.push(hiddenInputs);
            }
        });

        if (allHiddenData.length == 0) {
            return swal({
                title: "Maaf!",
                text: "Tidak ada Data!",
                type: "info",
                showConfirmButton: false,
                timer: 1500
            });
        }

        var finalSerialize = allHiddenData.join('&');

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/simpan_upload/'); ?>',
            data: finalSerialize,
            dataType: "json",
            success: function (data) {
                if (data?.status == 'success') {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });

    function initDatatable() {
        $("#tabledatay").DataTable({
            paging: true,
            pagingType: "full_numbers",
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [[1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [0], className: "text-center" },
            ],
            initComplete: function () {
                // $('.dt-buttons > button').removeClass('btn-secondary').addClass('btn-primary');
                $(".dt-buttons > a.buttons-page-length")
                    .removeClass("btn-success")
                    .addClass("btn-info");
                const customTooltipElement = document.querySelectorAll(
                    "[data-popup=tooltip-custom]"
                );
                if (customTooltipElement) {
                    customTooltipElement.forEach((e) => {
                        new bootstrap.Tooltip(e, {
                            customClass: "tooltip-custom",
                            // template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow border-teal"></div><div class="tooltip-inner bg-teal text-white"></div></div>'
                        });
                    });
                }
            },
            language: {
                decimal: "",
                emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
                infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
                infoPostFix: "",
                thousands: ".",
                lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
                loadingRecords: "Sedang memproses...",
                processing: "Sedang memproses...",
                search: "Cari:",
                searchPlaceholder: "Cari Data",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya",
                },
            },
        });
        $("#tabledatay").DataTable().on("draw.dt", function () {
            resetNumberTable("#tabledatay");          
        });
    }

    function resetNumberTable(selectorName) {
        let i = 1;
        $(selectorName).DataTable().column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell) {
            cell.innerHTML = i++;
        });
    }
</script>