<?php

/** helper function  */

function return_highlight($item, $key)
{
    return @$item['errors'] == $key ? 'highlight' : 'table-danger';
}

function return_tooltip($item, $key, $text = '')
{
    switch (true) {
        case $key == 'row': {
                $message = 'Item ini sudah ada di dalam database!';
                break;
            }

        case $key == 'duplicate': {
                $message = 'Baris ini duplikat dalam templatenya!';
                break;
            }

        case $key == 'i_product_base':
        case $key == 'e_product_basename':
        case $key == 'e_color_name':
        case $key == 'e_size_name': {
                $message = "$text (Atau kombinasi Kode barang, warna dan Size) tidak ditemukan di dalam database!";
                break;
            }

        case $key == 'v_price': {
                $message = "Harga tidak boleh kosong!";
                break;
            }

        case $key == 'd_berlaku': {
                $message = "Tanggal berlaku tidak boleh kosong!";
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
                        <span class="notekode"><b>Note : </b></span><br />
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
                                                <th>Satuan</th>
                                                <th>Harga</th>
                                                <th>Tgl Berlaku</th>
                                                <th>Harga Kode</th>
                                                <th>Jenis Barang Keluar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index = 0;
                                            if (empty(@$data ?? [])) { ?>
                                                <tr>
                                                    <td colspan="11" class="text-center">Data Tidak Ditemukan</td>
                                                </tr>
                                            <?php } else { ?>
                                                <!-- Render Data Upload -->
                                                <?php if (@$data['invalid']) { ?>
                                                    <?php foreach ($data['invalid'] as $row) { ?>
                                                        <tr class="t-row invalid">
                                                            <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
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
                                                            <td class="<?= return_highlight($row, 'e_satuan_name') ?>">
                                                                <?= $row['e_satuan_name']; ?> <?= return_tooltip($row, 'e_satuan_name', 'Satuan') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_price') ?>">
                                                                <?= $row['v_price']; ?> <?= return_tooltip($row, 'v_price', 'Harga') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'd_berlaku') ?>">
                                                                <?= $row['d_berlaku']; ?> <?= return_tooltip($row, 'd_berlaku', 'Tanggal Berlaku') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_harga_kode') ?>">
                                                                <?= $row['i_harga_kode']; ?> <?= return_tooltip($row, 'i_harga_kode', 'Kode Harga') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'e_jenis_name') ?>">
                                                                <?= $row['e_jenis_name']; ?> <?= return_tooltip($row, 'e_jenis_name', 'Jenis Barang Keluar') ?>
                                                            </td>
                                                        </tr>
                                                    <?php $index++;
                                                    } ?>
                                                <?php } ?>
                                                <?php if (@$data['valid']) { ?>
                                                    <?php /* $index = 0;*/ foreach ($data['valid'] as $row) { ?>
                                                        <tr class="table-success t-row valid">
                                                            <td class="text-center t-no">
                                                                <?= $index + 1 ?>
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
                                                                <?= $row['e_satuan_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_satuan]" id="id_satuan<?= $index; ?>" value="<?= $row['id_satuan'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_price']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_price]" id="v_price<?= $index; ?>" value="<?= $row['v_price'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['d_berlaku']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][d_berlaku]" id="d_berlaku<?= $index; ?>" value="<?= $row['d_berlaku'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['i_harga_kode']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_harga_kode]" id="id_harga_kode<?= $index; ?>" value="<?= $row['id_harga_kode'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_jenis_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_jenis_barang_keluar]" id="id_jenis_barang_keluar<?= $index; ?>" value="<?= $row['id_jenis_barang_keluar'] ?>" readonly>
                                                            </td>
                                                        </tr>
                                                    <?php $index++;
                                                    } ?>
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

        table.rows().every(function() {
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
            success: function(data) {
                if (data?.status == 'success') {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder; ?>/cform', '#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function() {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });

    function initDatatable() {
        $("#tabledatay").DataTable({
            paging: true,
            pagingType: "full_numbers",
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            order: [
                [1, 'asc']
            ],
            columnDefs: [{
                    orderable: false,
                    targets: [0],
                    className: "text-center"
                },
                {
                    orderable: false,
                    targets: [6, 7],
                    className: "text-right"
                },
            ],
            initComplete: function() {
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
        $("#tabledatay").DataTable().on("draw.dt", function() {
            resetNumberTable("#tabledatay");
        });
    }

    function resetNumberTable(selectorName) {
        let i = 1;
        $(selectorName).DataTable().column(0, {
            search: 'applied',
            order: 'applied'
        }).nodes().each(function(cell) {
            cell.innerHTML = i++;
        });
    }
</script>