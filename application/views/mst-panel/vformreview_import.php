<?php /** helper function  */

function return_highlight($item, $key) {
    return @$item['errors'] == $key ? 'highlight' : 'table-danger';
}

function return_tooltip($item, $key, $text='') {
    switch (true) {
        case $key == 'row':
        case $key == 'duplicate': {
            $message = 'Item ini sudah ada di dalam database/Baris ini duplikat dalam templatenya!!';
            break;
        }

        case $key == 'i_product_base':
        case $key == 'e_product_basename':
        case $key == 'e_color_name':
        case $key == 'e_size_name': {
            $message = "$text (Atau kombinasi Kode barang, warna dan Size) tidak ditemukan di dalam database!";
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
                        <!-- <div class="alert alert-<?= ($data['count_before'] - $data['count_after']) > 0 ? 'warning' : 'success' ?>">
                            <h4><i class="icon fa fa-<?= ($data['count_before'] - $data['count_after']) > 0 ? 'ban' : 'check' ?>"></i> <b>Data Excel: <?= $data['count_before'] ?> Baris <br> Data Preview: <?= $data['count_after'] ?> <br> Data Duplikat: <?= $data['count_before'] - $data['count_after'] ?> Baris</b></h4>
                        </div> -->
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
                                                <th>Kode Produk</th>
                                                <th>Nama Produk</th>
                                                <th>Motif/Warna</th>
                                                <th>Size</th>
                                                <th>Marker</th>
                                                <th>Material</th>
                                                <th>Bagian Panel</th>
                                                <th>Qty Penyusun</th>
                                                <th>Panjang Panel</th>
                                                <th>Lebar Panel</th>
                                                <th>Panjang Gelaran</th>
                                                <th>Lebar Gelaran</th>
                                                <th>Hasil Gelaran</th>
                                                <th>Efficiency Gelaran</th>
                                                <th>Print</th>
                                                <th>Bordir</th>
                                                <th>Makloon</th>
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
                                                            <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                <?= $row['i_product_base']; ?> <?= return_tooltip($row, 'i_product_base', 'Kode Barang') ?>                                                                
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                <?= $row['e_product_basename']; ?> <?= return_tooltip($row, 'e_product_basename', 'Nama barang') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                <?= $row['e_color_name']; ?> <?= return_tooltip($row, 'e_color_name', 'Motif/Warna') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                <?= $row['e_size_name']; ?> <?= return_tooltip($row, 'e_size_name', 'Size') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'e_marker_name') ?>">
                                                                <?= $row['e_marker_name']; ?> <?= return_tooltip($row, 'e_marker_name', 'Marker') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_material') ?>">
                                                                <?= $row['i_material']; ?> <?= return_tooltip($row, 'i_material', 'Material') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'bagian_panel') ?>">
                                                                <?= $row['bagian_panel']; ?> <?= return_tooltip($row, 'bagian_panel', 'Bagian Panel') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'qty_penyusun') ?>">
                                                                <?= $row['qty_penyusun']; ?> <?= return_tooltip($row, 'qty_penyusun', 'Qty Penyusun') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'panjang_panel') ?>">
                                                                <?= $row['panjang_panel']; ?> <?= return_tooltip($row, 'panjang_panel', 'Panjang Panel') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'lebar_panel') ?>">
                                                                <?= $row['lebar_panel']; ?> <?= return_tooltip($row, 'lebar_panel', 'Lebar Panel') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'panjang_gelaran') ?>">
                                                                <?= $row['panjang_gelaran']; ?> <?= return_tooltip($row, 'panjang_gelaran', 'Panjang Gelaran') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'lebar_gelaran') ?>">
                                                                <?= $row['lebar_gelaran']; ?> <?= return_tooltip($row, 'lebar_gelaran', 'Lebar Gelaran') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'hasil_gelaran') ?>">
                                                                <?= $row['hasil_gelaran']; ?> <?= return_tooltip($row, 'hasil_gelaran', 'Hasil Gelaran') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'efficiency_gelaran') ?>">
                                                                <?= $row['efficiency_gelaran']; ?> <?= return_tooltip($row, 'efficiency_gelaran', 'Efficiency Gelaran') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'print') ?>">
                                                                <?= $row['print']; ?> <?= return_tooltip($row, 'print', 'Print') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'bordir') ?>">
                                                                <?= $row['bordir']; ?> <?= return_tooltip($row, 'bordir', 'Bordir') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'makloon') ?>">
                                                                <?= $row['makloon']; ?> <?= return_tooltip($row, 'makloon', 'Material Makloon') ?>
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
                                                                <?= $row['i_product_base']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_product_base]" id="id_product_base<?= $index; ?>" value="<?= $row['id_product_base'] ?>" readonly>
                                                                <input type="hidden" name="items[<?= $index ?>][i_product_base]" id="i_product_base<?= $index; ?>" value="<?= $row['i_product_base'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_product_basename']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_product_basename]" id="e_product_basename<?= $index; ?>" value="<?= $row['e_product_basename'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_color_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_color_name]" id="e_color_name<?= $index; ?>" value="<?= $row['e_color_name'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_size_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_size_name]" id="e_size_name<?= $index; ?>" value="<?= $row['e_size_name'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_marker_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_marker]" id="id_marker<?= $index; ?>" value="<?= $row['id_marker'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['i_material']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][i_material]" id="i_material<?= $index; ?>" value="<?= $row['i_material'] ?>" readonly>
                                                                <input type="hidden" name="items[<?= $index ?>][id_material]" id="id_material<?= $index; ?>" value="<?= $row['id_material'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['bagian_panel']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][bagian_panel]" id="bagian_panel<?= $index; ?>" value="<?= $row['bagian_panel'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['qty_penyusun']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][qty_penyusun]" id="qty_penyusun<?= $index; ?>" value="<?= $row['qty_penyusun'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['panjang_panel']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][panjang_panel]" id="panjang_panel<?= $index; ?>" value="<?= $row['panjang_panel'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['lebar_panel']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][lebar_panel]" id="lebar_panel<?= $index; ?>" value="<?= $row['lebar_panel'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['panjang_gelaran']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][panjang_gelaran]" id="panjang_gelaran<?= $index; ?>" value="<?= $row['panjang_gelaran'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['lebar_gelaran']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][lebar_gelaran]" id="lebar_gelaran<?= $index; ?>" value="<?= $row['lebar_gelaran'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['hasil_gelaran']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][hasil_gelaran]" id="hasil_gelaran<?= $index; ?>" value="<?= $row['hasil_gelaran'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['efficiency_gelaran']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][efficiency_gelaran]" id="efficiency_gelaran<?= $index; ?>" value="<?= $row['efficiency_gelaran'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['print']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][print]" id="print<?= $index; ?>" value="<?= $row['print'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['bordir']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][bordir]" id="bordir<?= $index; ?>" value="<?= $row['bordir'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['makloon']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_material_makloon]" id="id_material_makloon<?= $index; ?>" value="<?= $row['id_material_makloon'] ?>" readonly>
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
        /* swal({
            title: "Success!",
            text: `Data Excel: <?= $data['count_before'] ?> Baris\n Data Preview: <?= $data['count_after'] ?>\n Data Duplikat: <?= $data['count_before'] - $data['count_after'] ?> Baris`,
            type: "success",
            showConfirmButton: false,
            timer: 1500
        }); */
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
                { orderable: false, targets: [6,7], className: "text-right" },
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