<?php

/** helper function  */

/* function return_highlight($item, $key)
{
    return @$item['errors'] == $key ? 'highlight' : '';
} */

function return_highlight($item, $key)
{
    return isset($item['errors'][$key]) ? 'highlight' : '';
}

function return_tooltip($item, $key)
{
    if (!isset($item['errors'][$key])) return '';
    $message = $item['errors'][$key];
    return <<<HTML
        <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" 
            class="btn btn-default" data-container="body" data-toggle="popover" 
            data-placement="right" title="$message">
        </i>
    HTML;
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
                                <input type="hidden" name="params" id="params" value="<?= $params; ?>">
                                <input type="hidden" name="periode" id="periode" value="<?= $periode; ?>">
                                <input type="hidden" name="i_type" id="i_type" value="<?= $i_type; ?>">
                                <input type="hidden" name="i_bagian" id="i_bagian" value="<?= $i_bagian; ?>">
                                <input type="hidden" name="i_menu" id="i_menu" value="<?= $i_menu; ?>">
                                <input type="hidden" name="id_supplier" id="id_supplier" value="<?= $id_supplier; ?>">
                                <div class="table-responsive">
                                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                        <?php
                                        if ($params == 'upload_piutang') {
                                        ?>
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Kode Customer</th>
                                                    <th>Nama Customer</th>
                                                    <th class="text-right">Saldo Awal</th>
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
                                                            <tr class="t-row invalid table-danger">
                                                                <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                <td class="<?= return_highlight($row, 'i_customer') ?>">
                                                                    <?= $row['i_customer']; ?> <?= return_tooltip($row, 'i_customer') ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_customer_name']; ?>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['v_saldo_awal'], 2, ',', '.'); ?>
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
                                                                    <?= $row['i_customer']; ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][i_customer]" id="i_customer<?= $index; ?>" value="<?= $row['i_customer'] ?>" readonly>
                                                                    <input type="hidden" name="items[<?= $index ?>][id_customer]" id="id_customer<?= $index; ?>" value="<?= $row['id_customer'] ?>" readonly>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_customer_name']; ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][e_customer_name]" id="e_customer_name<?= $index; ?>" value="<?= $row['e_customer_name'] ?>" readonly>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['v_saldo_awal'], 2, ',', '.'); ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][v_saldo_awal]" id="v_saldo_awal<?= $index; ?>" value="<?= $row['v_saldo_awal'] ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        <?php $index++;
                                                        } ?>
                                                    <?php } ?>
                                                    <!-- Render Data Upload-->
                                                <?php } ?>
                                            </tbody>
                                        <?php } elseif ($params == 'upload_hutang') { ?>
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Kode Supplier</th>
                                                    <th>Nama Supplier</th>
                                                    <th class="text-right">Saldo Awal</th>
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
                                                            <tr class="t-row invalid table-danger">
                                                                <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                <td class="<?= return_highlight($row, 'i_supplier') ?>">
                                                                    <?= $row['i_supplier']; ?> <?= return_tooltip($row, 'i_supplier') ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_supplier_name']; ?>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['v_saldo_awal'], 2, ',', '.'); ?>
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
                                                                    <?= $row['i_supplier']; ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][i_supplier]" id="i_supplier<?= $index; ?>" value="<?= $row['i_supplier'] ?>" readonly>
                                                                    <input type="hidden" name="items[<?= $index ?>][id_supplier]" id="id_supplier<?= $index; ?>" value="<?= $row['id_supplier'] ?>" readonly>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_supplier_name']; ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][e_supplier_name]" id="e_supplier_name<?= $index; ?>" value="<?= $row['e_supplier_name'] ?>" readonly>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['v_saldo_awal'], 2, ',', '.'); ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][v_saldo_awal]" id="v_saldo_awal<?= $index; ?>" value="<?= $row['v_saldo_awal'] ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        <?php $index++;
                                                        } ?>
                                                    <?php } ?>
                                                    <!-- Render Data Upload-->
                                                <?php } ?>
                                            </tbody>
                                        <?php } elseif ($params == 'upload_kas_bank') { ?>
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Kode COA</th>
                                                    <th>Nama COA</th>
                                                    <th class="text-right">Saldo Awal</th>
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
                                                            <tr class="t-row invalid table-danger">
                                                                <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                <td class="<?= return_highlight($row, 'i_coa') ?>">
                                                                    <?= $row['i_coa']; ?> <?= return_tooltip($row, 'i_coa') ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_coa_name']; ?>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['v_saldo_awal'], 2, ',', '.'); ?>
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
                                                                    <?= $row['i_coa']; ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][i_coa]" id="i_coa<?= $index; ?>" value="<?= $row['i_coa'] ?>" readonly>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_coa_name']; ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][e_coa_name]" id="e_coa_name<?= $index; ?>" value="<?= $row['e_coa_name'] ?>" readonly>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['v_saldo_awal'], 2, ',', '.'); ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][v_saldo_awal]" id="v_saldo_awal<?= $index; ?>" value="<?= $row['v_saldo_awal'] ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        <?php $index++;
                                                        } ?>
                                                    <?php } ?>
                                                    <!-- Render Data Upload-->
                                                <?php } ?>
                                            </tbody>
                                        <?php } elseif ($params == 'upload_gudang') { ?>
                                            <?php if ($i_type != '04') { ?>
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">No</th>
                                                        <th>Kode Material</th>
                                                        <th>Nama Material</th>
                                                        <th class="text-right">Saldo Awal</th>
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
                                                                <tr class="t-row invalid table-danger">
                                                                    <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                    <td class="<?= return_highlight($row, 'i_material') ?>">
                                                                        <?= $row['i_material']; ?> <?= return_tooltip($row, 'i_material') ?>
                                                                    </td>
                                                                    <td>
                                                                        <?= $row['e_material_name']; ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal'], 2, ',', '.'); ?>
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
                                                                        <?= $row['i_material']; ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][i_product]" id="i_product<?= $index; ?>" value="<?= $row['i_material'] ?>" readonly>
                                                                        <input type="hidden" name="items[<?= $index ?>][id_product]" id="id_product<?= $index; ?>" value="<?= $row['id_material'] ?>" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <?= $row['e_material_name']; ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][e_material_name]" id="e_material_name<?= $index; ?>" value="<?= $row['e_material_name'] ?>" readonly>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal'], 2, ',', '.'); ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][n_saldo_awal]" id="n_saldo_awal<?= $index; ?>" value="<?= $row['n_saldo_awal'] ?>" readonly>
                                                                    </td>
                                                                </tr>
                                                            <?php $index++;
                                                            } ?>
                                                        <?php } ?>
                                                        <!-- Render Data Upload-->
                                                    <?php } ?>
                                                </tbody>
                                            <?php } else { ?>
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">No</th>
                                                        <th>Kode Barang</th>
                                                        <th>Nama Barang</th>
                                                        <th>Warna / Motif</th>
                                                        <th>Size</th>
                                                        <th class="text-right">Saldo Awal Bagus</th>
                                                        <th class="text-right">Saldo Awal Grade B</th>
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
                                                                <tr class="t-row invalid table-danger">
                                                                    <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                    <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                        <?= $row['i_product_base']; ?> <?= return_tooltip($row, 'i_product_base') ?>
                                                                    </td>
                                                                    <td>
                                                                        <?= $row['e_product_basename']; ?>
                                                                    </td>
                                                                    <td class="<?= return_highlight($row, 'i_product_motif') ?>">
                                                                        <?= $row['e_color_name']; ?> <?= return_tooltip($row, 'i_product_motif') ?>
                                                                    </td>
                                                                    <td class="<?= return_highlight($row, 'i_product_full') ?>">
                                                                        <?= $row['e_size_name']; ?> <?= return_tooltip($row, 'i_product_full') ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_bagus'], 2, ',', '.'); ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_gradeb'], 2, ',', '.'); ?>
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
                                                                        <input type="hidden" name="items[<?= $index ?>][i_product]" id="i_product<?= $index; ?>" value="<?= $row['i_product_base'] ?>" readonly>
                                                                        <input type="hidden" name="items[<?= $index ?>][id_product]" id="id_product<?= $index; ?>" value="<?= $row['id_product_base'] ?>" readonly>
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
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_bagus'], 2, ',', '.'); ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][n_saldo_awal]" id="n_saldo_awal<?= $index; ?>" value="<?= $row['n_saldo_awal_bagus'] ?>" readonly>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_gradeb'], 2, ',', '.'); ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][n_saldo_awal_gradeb]" id="n_saldo_awal_gradeb<?= $index; ?>" value="<?= $row['n_saldo_awal_gradeb'] ?>" readonly>
                                                                    </td>
                                                                </tr>
                                                            <?php $index++;
                                                            } ?>
                                                        <?php } ?>
                                                        <!-- Render Data Upload-->
                                                    <?php } ?>
                                                </tbody>
                                            <?php } ?>
                                        <?php } elseif ($params == 'upload_makloon') { ?>
                                            <thead>
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Kode Barang</th>
                                                    <th>Nama Barang</th>
                                                    <th>Warna / Motif</th>
                                                    <th>Size</th>
                                                    <th class="text-right">Saldo Awal</th>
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
                                                            <tr class="t-row invalid table-danger">
                                                                <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                    <?= $row['i_product_base']; ?> <?= return_tooltip($row, 'i_product_base') ?>
                                                                </td>
                                                                <td>
                                                                    <?= $row['e_product_basename']; ?>
                                                                </td>
                                                                <td class="<?= return_highlight($row, 'i_product_motif') ?>">
                                                                    <?= $row['e_color_name']; ?> <?= return_tooltip($row, 'i_product_motif') ?>
                                                                </td>
                                                                <td class="<?= return_highlight($row, 'i_product_full') ?>">
                                                                    <?= $row['e_size_name']; ?> <?= return_tooltip($row, 'i_product_full') ?>
                                                                </td>
                                                                <td class="text-right">
                                                                    <?= number_format($row['n_saldo_awal'], 2, ',', '.'); ?>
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
                                                                    <input type="hidden" name="items[<?= $index ?>][i_product]" id="i_product<?= $index; ?>" value="<?= $row['i_product_base'] ?>" readonly>
                                                                    <input type="hidden" name="items[<?= $index ?>][id_product]" id="id_product<?= $index; ?>" value="<?= $row['id_product_base'] ?>" readonly>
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
                                                                <td class="text-right">
                                                                    <?= number_format($row['n_saldo_awal'], 2, ',', '.'); ?>
                                                                    <input type="hidden" name="items[<?= $index ?>][n_saldo_awal]" id="n_saldo_awal<?= $index; ?>" value="<?= $row['n_saldo_awal'] ?>" readonly>
                                                                </td>
                                                            </tr>
                                                        <?php $index++;
                                                        } ?>
                                                    <?php } ?>
                                                    <!-- Render Data Upload-->
                                                <?php } ?>
                                            </tbody>
                                        <?php } elseif ($params == 'upload_produksi') { ?>
                                            <?php if ($i_type == '08') { ?>
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">No</th>
                                                        <th>Kode Barang</th>
                                                        <th>Kode Panel</th>
                                                        <th>Marker</th>
                                                        <th class="text-right">Saldo Awal</th>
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
                                                                <tr class="t-row invalid table-danger">
                                                                    <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                    <td class="<?= return_highlight($row, 'i_product_wip') ?>">
                                                                        <?= $row['i_product_wip']; ?> <?= return_tooltip($row, 'i_product_wip') ?>
                                                                    </td>
                                                                    <td class="<?= return_highlight($row, 'i_panel') ?>">
                                                                        <?= $row['i_panel']; ?> <?= return_tooltip($row, 'i_panel') ?>
                                                                    </td>
                                                                    <td class="<?= return_highlight($row, 'i_panel_marker') ?>">
                                                                        <?= $row['e_marker_name']; ?> <?= return_tooltip($row, 'i_panel_marker') ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal'], 2, ',', '.'); ?>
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
                                                                        <?= $row['i_product_wip']; ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][i_product]" id="i_product<?= $index; ?>" value="<?= $row['i_product_wip'] ?>" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <?= $row['i_panel']; ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][i_panel]" id="i_panel<?= $index; ?>" value="<?= $row['i_panel'] ?>" readonly>
                                                                        <input type="hidden" name="items[<?= $index ?>][id_product]" id="id_panel_item<?= $index; ?>" value="<?= $row['id_panel_item'] ?>" readonly>
                                                                    </td>
                                                                    <td>
                                                                        <?= $row['e_marker_name']; ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][e_marker_name]" id="e_marker_name<?= $index; ?>" value="<?= $row['e_marker_name'] ?>" readonly>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal'], 2, ',', '.'); ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][n_saldo_awal]" id="n_saldo_awal<?= $index; ?>" value="<?= $row['n_saldo_awal'] ?>" readonly>
                                                                    </td>
                                                                </tr>
                                                            <?php $index++;
                                                            } ?>
                                                        <?php } ?>
                                                        <!-- Render Data Upload-->
                                                    <?php } ?>
                                                </tbody>
                                            <?php } else { ?>
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">No</th>
                                                        <th>Kode Barang</th>
                                                        <th>Nama Barang</th>
                                                        <th>Warna / Motif</th>
                                                        <th>Size</th>
                                                        <th class="text-right">Saldo Awal Bagus</th>
                                                        <th class="text-right">Saldo Awal Repair</th>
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
                                                                <tr class="t-row invalid table-danger">
                                                                    <td class="text-center t-no <?= return_highlight($row, 'duplicate') ?>"><?= $index + 1 ?> <?= return_tooltip($row, 'duplicate') ?> <?= return_tooltip($row, 'row') ?></td>
                                                                    <td class="<?= return_highlight($row, 'i_product_base') ?>">
                                                                        <?= $row['i_product_base']; ?> <?= return_tooltip($row, 'i_product_base') ?>
                                                                    </td>
                                                                    <td>
                                                                        <?= $row['e_product_basename']; ?>
                                                                    </td>
                                                                    <td class="<?= return_highlight($row, 'i_product_motif') ?>">
                                                                        <?= $row['e_color_name']; ?> <?= return_tooltip($row, 'i_product_motif') ?>
                                                                    </td>
                                                                    <td class="<?= return_highlight($row, 'i_product_full') ?>">
                                                                        <?= $row['e_size_name']; ?> <?= return_tooltip($row, 'i_product_full') ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_bagus'], 2, ',', '.'); ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_repair'], 2, ',', '.'); ?>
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
                                                                        <input type="hidden" name="items[<?= $index ?>][i_product]" id="i_product<?= $index; ?>" value="<?= $row['i_product_base'] ?>" readonly>
                                                                        <input type="hidden" name="items[<?= $index ?>][id_product]" id="id_product<?= $index; ?>" value="<?= $row['id_product_base'] ?>" readonly>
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
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_bagus'], 2, ',', '.'); ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][n_saldo_awal]" id="n_saldo_awal<?= $index; ?>" value="<?= $row['n_saldo_awal_bagus'] ?>" readonly>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?= number_format($row['n_saldo_awal_repair'], 2, ',', '.'); ?>
                                                                        <input type="hidden" name="items[<?= $index ?>][n_saldo_awal_repair]" id="n_saldo_awal_repair<?= $index; ?>" value="<?= $row['n_saldo_awal_repair'] ?>" readonly>
                                                                    </td>
                                                                </tr>
                                                            <?php $index++;
                                                            } ?>
                                                        <?php } ?>
                                                        <!-- Render Data Upload-->
                                                    <?php } ?>
                                                </tbody>
                                            <?php } ?>
                                        <?php } ?>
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

        table.rows().every(function() {
            var rowNode = this.node();

            var hiddenInputs = $(rowNode).find('input[type="hidden"]').serialize();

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

        // ambil hidden di luar table
        let extraData = $('#params, #periode, #i_menu, #i_bagian, #i_type, #id_supplier').serialize();

        // gabung dengan data table
        let finalSerialize = extraData + '&' + allHiddenData.join('&');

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
                [0, 'asc']
            ],
            columnDefs: [{
                orderable: false,
                targets: [0],
                className: "text-center"
            }, ],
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