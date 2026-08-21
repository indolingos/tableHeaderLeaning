<?php /** helper function  */

function return_highlight($item, $key) {
    return in_array($key, @$item['errors']) ? 'highlight' : 'table-danger';
}

function return_tooltip($item, $key, $text='') {
    switch (true) {
        case $key == 'row':
        case $key == 'duplicate': {
            $message = 'Item ini sudah ada di dalam database / Duplikat dengan data di template excel yang diupload!';
            break;
        }

        case $key == 'd_berlaku': {
            $message = "Format $text Harus YYYY-MM-DD!";
            break;
        }

        default: 
            $message = "$text $item[$key] tidak ditemukan di dalam database!";
            break;
    }

    $html = <<<HTML
        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
            class="btn btn-default" data-container="body" data-toggle="popover" 
            data-placement="bottom" title="$message">
        </i>
    HTML;
    return in_array($key,@$item['errors']) ? $html : '';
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
                                                <th>Kode Supplier</th>
                                                <th>Jenis makloon</th>
                                                <th>Kode Material</th>
                                                <th>Nama Material</th>
                                                <th>Satuan</th>
                                                <th>Harga</th>
                                                <th>Cones</th>
                                                <th>Min Quantity Order Cones</th>
                                                <th>Harga (Cones)</th>
                                                <th>Tgl Berlaku</th>
                                                <th>Kode Produk Supplier</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty(@$data ?? [])) { ?>
                                                <tr>
                                                    <td colspan="11" class="text-center">Data Tidak Ditemukan</td>
                                                </tr>
                                            <?php } else { $index = 0; ?>
                                                <!-- Render Data Upload -->
                                                <?php if (@$data['invalid']) { ?>
                                                    <?php foreach ($data['invalid'] as $row) { ?>
                                                        <tr class="t-row invalid">
                                                            <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index +1 ?> <?= return_tooltip($row, 'duplicate') ?></td>
                                                            <td class="<?= return_highlight($row, 'i_supplier') ?>">
                                                                <?= $row['i_supplier']; ?> <?= return_tooltip($row, 'i_supplier', 'Kode Supplier') ?>                                                                
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'e_type_makloon_name') ?>">
                                                                <?= $row['e_type_makloon_name']; ?> <?= return_tooltip($row, 'e_type_makloon_name', 'Jenis Makloon') ?>                                                                
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_material') ?>">
                                                                <?= $row['i_material']; ?> <?= return_tooltip($row, 'i_material', 'Kode Barang') ?>                                                                
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_material') ?>">
                                                                <?= $row['e_material_name']; ?> <?= return_tooltip($row, 'e_material_name', 'Nama barang') ?>
                                                            </td>                                                            
                                                            <td class="<?= return_highlight($row, 'i_material') ?>">
                                                                <?= $row['e_satuan_name']; ?> <?= return_tooltip($row, 'e_satuan_name', 'Satuan') ?>                                                                
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_price') ?>">
                                                                <?= $row['v_price']; ?> <?= return_tooltip($row, 'v_price', 'Harga') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'f_cones') ?>">
                                                                <?= $row['f_cones'] ?> <?= return_tooltip($row, 'f_cones', 'Coness') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'n_min_cones_order') ?>">
                                                                <?= $row['n_min_cones_order']; ?> <?= return_tooltip($row, 'n_min_cones_order', 'Qty Min Order Cones') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'v_cones') ?>">
                                                                <?= $row['v_cones']; ?> <?= return_tooltip($row, 'v_cones', 'Harga Cones') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'd_berlaku') ?>">
                                                                <?= $row['d_berlaku']; ?> <?= return_tooltip($row, 'd_berlaku', 'Tanggal Berlaku') ?>
                                                            </td>
                                                            <td class="<?= return_highlight($row, 'i_product_supplier') ?>">
                                                                <?= $row['i_product_supplier']; ?> <?= return_tooltip($row, 'i_product_supplier', 'Kode Barang Supplier') ?>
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
                                                                <?= $row['i_supplier']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][id_supplier]" id="id_supplier<?= $index; ?>" value="<?= $row['id_supplier'] ?>" readonly>
                                                                <input type="hidden" name="items[<?= $index ?>][id_material]" id="id_material<?= $index; ?>" value="<?= $row['id_material'] ?>" readonly>
                                                                <input type="hidden" name="items[<?= $index ?>][id_type_makloon]" id="id_type_makloon<?= $index; ?>" value="<?= $row['id_type_makloon'] ?>" readonly>
                                                                <input type="hidden" name="items[<?= $index ?>][i_supplier]" id="i_supplier<?= $index; ?>" value="<?= $row['i_supplier'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_type_makloon_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_type_makloon_name]" id="e_type_makloon_name<?= $index; ?>" value="<?= $row['e_type_makloon_name'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['i_material']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][i_material]" id="i_material<?= $index; ?>" value="<?= $row['i_material'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['e_material_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_material_name]" id="e_material_name<?= $index; ?>" value="<?= $row['e_material_name'] ?>" readonly>
                                                            </td>                                                            
                                                            <td>
                                                                <?= $row['e_satuan_name']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][e_satuan_name]" id="e_satuan_name<?= $index; ?>" value="<?= $row['e_satuan_name'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_price']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_price]" id="v_price<?= $index; ?>" value="<?= $row['v_price'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['f_cones']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][f_cones]" id="f_cones<?= $index; ?>" value="<?= $row['f_cones'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['n_min_cones_order'] ?>
                                                                <input type="hidden" name="items[<?= $index ?>][n_min_cones_order]" id="n_min_cones_order<?= $index; ?>" value="<?= $row['n_min_cones_order'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['v_cones'] ?>
                                                                <input type="hidden" name="items[<?= $index ?>][v_cones]" id="v_cones<?= $index; ?>" value="<?= $row['v_cones'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['d_berlaku']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][d_berlaku]" id="d_berlaku<?= $index; ?>" value="<?= $row['d_berlaku'] ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?= $row['i_product_supplier']; ?>
                                                                <input type="hidden" name="items[<?= $index ?>][i_product_supplier]" id="i_product_supplier<?= $index; ?>" value="<?= $row['i_product_supplier'] ?>" readonly>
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