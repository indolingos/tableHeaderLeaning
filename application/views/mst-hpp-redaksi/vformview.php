<style>
    table.laporan-sr tbody tr:last-child {
        border-bottom: 1px solid #000;
    }

    :root {
        --danger-rgb: 239, 68, 68;
        --border-opacity: 1;
        --border-width: 1px;
        --border-style: solid;
        --border-color: #D1D5DB;
    }

    .border-start-danger {
        border-left-color: rgba(var(--danger-rgb), var(--border-opacity)) !important;
    }

    .border-start {
        border-left: var(--border-width) var(--border-style) var(--border-color);
    }
</style>

<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/approve'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right">
                    <i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header" style="border-bottom: unset;">
                            <h5>Detail HPP</h5>
                        </div>
                        <div class="card-body">
                            <div class="col-12">
                                <div id="pesan"></div>
                                <div class="table-responsive mb-4">
                                    <table class="table table-sm laporan-lr">
                                        <tbody>
                                            <tr>
                                                <td class="">Nomor HPP</td>
                                                <td class="">:</td>
                                                <td class=""><?= $data->i_document ?></td>
                                            </tr>
                                            <tr>
                                                <td class="">Tanggal HPP</td>
                                                <td class="">:</td>
                                                <td class=""><?= date('d-m-Y', strtotime($data->d_document)) ?></td>
                                            </tr>
                                            <tr>
                                                <td class="">Kode Produk</td>
                                                <td class="">:</td>
                                                <td class=""><?= $data->i_product_base ?></td>
                                            </tr>
                                            <tr>
                                                <td class="">Nama Produk</td>
                                                <td class="">:</td>
                                                <td class=""><?= $data->e_product_basename ?></td>
                                            </tr>
                                            <tr>
                                                <td class="">Warna/Motif</td>
                                                <td class="">:</td>
                                                <td class=""><?= $data->e_color_name ?></td>
                                            </tr>
                                            <tr>
                                                <td class="">Size</td>
                                                <td class="">:</td>
                                                <td class=""><?= $data->e_size_name ?></td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #e4e7ea;">
                                                <td class="">Marker</td>
                                                <td class="">:</td>
                                                <td class=""><?= $data->e_marker_name ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Bahan baku -->
                                <div style="width: 100%" class="table-responsive mb-4">
                                    <h5>A. PEMAKAIAN BAHAN BAKU</h5>
                                    <table class="table color-table info-table table-bordered table-striped table-hover" id="item_bahan_baku">
                                        <thead>
                                            <tr align="center">
                                                <th>No.</th>
                                                <th>Kode</th>
                                                <th>Material</th>
                                                <th>Gelar</th>
                                                <th>Satuan</th>
                                                <th>Set</th>
                                                <th>Harga</th>
                                                <th>Subtotal
                                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0"
                                                        class="btn btn-default"
                                                        data-bs-trigger="hover"
                                                        data-bs-container="body"
                                                        data-bs-toggle="popover"
                                                        data-bs-placement="top"
                                                        title="Subtotal = 1/Set x Gelaran x Harga">
                                                    </i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index_bahan_baku = 0;
                                            $total_bahan_baku = 0;
                                            foreach (@$item_bahan_baku as $row) { ?>
                                                <tr>
                                                    <td><?= $index_bahan_baku + 1 ?></td>
                                                    <td><?= $row->i_material ?></td>
                                                    <td><?= $row->e_material_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_gelar) ?></td>
                                                    <td><?= $row->e_satuan_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_set) ?></td>
                                                    <td class="text-right">
                                                        <a href='javascript:void(0)' class='mx-1 no-underline float-left a-modal-detail'
                                                            data-id="<?= $row->id ?>"
                                                            title='Detail'>
                                                            <i class='ti-search ms-1'></i>
                                                        </a>
                                                        <?= formatRoundOrInt($row->v_price) ?>
                                                    </td>
                                                    <?php
                                                    $subtotal = (1 / $row->v_set) * $row->v_gelar * $row->v_price;
                                                    $total_bahan_baku += $subtotal;
                                                    ?>
                                                    <td class="text-right"><?= formatRoundOrInt($subtotal) ?></td>
                                                </tr>
                                            <?php $index_bahan_baku++;
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <th colspan="7"><b>TOTAL BAHAN BAKU</b></th>
                                            <th class="text-right"><b><?= formatRoundOrInt($total_bahan_baku) ?></b></th>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- ACC Jahit -->
                                <div style="width: 100%" class="table-responsive mb-4">
                                    <h5>B. PEMAKAIAN AKSESORIS JAHIT</h5>
                                    <table class="table color-table info-table table-bordered table-striped table-hover" id="item_acc_jahit">
                                        <thead>
                                            <tr align="center">
                                                <th>No.</th>
                                                <th>Kode</th>
                                                <th>Material</th>
                                                <th>Gelar</th>
                                                <th>Satuan</th>
                                                <th>Set</th>
                                                <th>Harga</th>
                                                <th>Subtotal
                                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0"
                                                        class="btn btn-default"
                                                        data-bs-trigger="hover"
                                                        data-bs-container="body"
                                                        data-bs-toggle="popover"
                                                        data-bs-placement="top"
                                                        title="Subtotal = 1/Set x Gelaran x Harga">
                                                    </i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index_acc_jahit = 0;
                                            $total_acc_jahit = 0;
                                            foreach (@$item_acc_jahit as $row) { ?>
                                                <tr>
                                                    <td><?= $index_acc_jahit + 1 ?></td>
                                                    <td><?= $row->i_material ?></td>
                                                    <td><?= $row->e_material_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_gelar) ?></td>
                                                    <td><?= $row->e_satuan_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_set) ?></td>
                                                    <td class="text-right">
                                                        <a href='javascript:void(0)' class='mx-1 no-underline float-left a-modal-detail'
                                                            data-id="<?= $row->id ?>"
                                                            title='Detail'>
                                                            <i class='ti-search ms-1'></i>
                                                        </a>
                                                        <?= formatRoundOrInt($row->v_price) ?>
                                                    </td>
                                                    <?php
                                                    $subtotal = (1 / $row->v_set) * $row->v_gelar * $row->v_price;
                                                    $total_acc_jahit += $subtotal;
                                                    ?>
                                                    <td class="text-right"><?= formatRoundOrInt($subtotal) ?></td>
                                                </tr>
                                            <?php $index_acc_jahit++;
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <th colspan="7">TOTAL AKSESORIS JAHIT</th>
                                            <th class="text-right"><?= formatRoundOrInt($total_acc_jahit) ?></th>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- ACC Packing -->
                                <div style="width: 100%" class="table-responsive mb-4">
                                    <h5>C. PEMAKAIAN AKSESORIS PACKING</h5>
                                    <table class="table color-table info-table table-bordered table-striped table-hover" id="item_acc_pakcing">
                                        <thead>
                                            <tr align="center">
                                                <th>No.</th>
                                                <th>Kode</th>
                                                <th>Material</th>
                                                <th>Gelar</th>
                                                <th>Satuan</th>
                                                <th>Set</th>
                                                <th>Harga</th>
                                                <th>Subtotal
                                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0"
                                                        class="btn btn-default"
                                                        data-bs-trigger="hover"
                                                        data-bs-container="body"
                                                        data-bs-toggle="popover"
                                                        data-bs-placement="top"
                                                        title="Subtotal = 1/Set x Gelaran x Harga">
                                                    </i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index_acc_packing = 0;
                                            $total_acc_packing = 0;
                                            foreach (@$item_acc_packing as $row) { ?>
                                                <tr>
                                                    <td><?= $index_acc_packing + 1 ?></td>
                                                    <td><?= $row->i_material ?></td>
                                                    <td><?= $row->e_material_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_gelar) ?></td>
                                                    <td><?= $row->e_satuan_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_set) ?></td>
                                                    <td class="text-right">
                                                        <a href='javascript:void(0)' class='mx-1 no-underline float-left a-modal-detail'
                                                            data-id="<?= $row->id ?>"
                                                            title='Detail'>
                                                            <i class='ti-search ms-1'></i>
                                                        </a>
                                                        <?= formatRoundOrInt($row->v_price) ?>
                                                    </td>
                                                    <?php
                                                    $subtotal = (1 / $row->v_set) * $row->v_gelar * $row->v_price;
                                                    $total_acc_packing += $subtotal;
                                                    ?>
                                                    <td class="text-right"><?= formatRoundOrInt($subtotal) ?></td>
                                                </tr>
                                            <?php $index_acc_packing++;
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <th colspan="7">TOTAL AKSESORIS PACKING</th>
                                            <th class="text-right"><?= formatRoundOrInt($total_acc_packing) ?></th>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- Biaya Jasa -->
                                <div style="width: 100%" class="table-responsive mb-4">
                                    <h5>D. BIAYA JASA</h5>
                                    <table class="table color-table info-table table-bordered table-striped table-hover" id="item_acc_pakcing">
                                        <thead>
                                            <tr align="center">
                                                <th>No.</th>
                                                <th>Kode</th>
                                                <th>Material</th>
                                                <th>Gelar</th>
                                                <th>Satuan</th>
                                                <th>Set</th>
                                                <th>Harga</th>
                                                <th>Subtotal
                                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0"
                                                        class="btn btn-default"
                                                        data-bs-trigger="hover"
                                                        data-bs-container="body"
                                                        data-bs-toggle="popover"
                                                        data-bs-placement="top"
                                                        title="Subtotal = 1/Set x Gelaran x Harga">
                                                    </i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index_jasa = 0;
                                            $total_jasa = 0;
                                            foreach (@$item_jasa as $row) { ?>
                                                <tr>
                                                    <td><?= $index_jasa + 1 ?></td>
                                                    <td><?= $row->i_material ?></td>
                                                    <td><?= $row->e_material_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_gelar) ?></td>
                                                    <td><?= $row->e_satuan_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_set) ?></td>
                                                    <td class="text-right">
                                                        <a href='javascript:void(0)' class='mx-1 no-underline float-left a-modal-detail'
                                                            data-id="<?= $row->id ?>"
                                                            title='Detail'>
                                                            <i class='ti-search ms-1'></i>
                                                        </a>
                                                        <?= formatRoundOrInt($row->v_price) ?>
                                                    </td>
                                                    <?php
                                                    $subtotal = (1 / $row->v_set) * $row->v_gelar * $row->v_price;
                                                    $total_jasa += $subtotal;
                                                    ?>
                                                    <td class="text-right"><?= formatRoundOrInt($subtotal) ?></td>
                                                </tr>
                                            <?php $index_jasa++;
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <th colspan="7">TOTAL JASA</th>
                                            <th class="text-right"><?= formatRoundOrInt($total_jasa) ?></th>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- Biaya Operasional -->
                                <div style="width: 100%" class="table-responsive mb-4">
                                    <h5>E. BIAYA OPERASIONAL</h5>
                                    <table class="table color-table info-table table-bordered table-striped table-hover" id="item_acc_pakcing">
                                        <thead>
                                            <tr align="center">
                                                <th>No.</th>
                                                <th>Kode</th>
                                                <th>Material</th>
                                                <th>Gelar</th>
                                                <th>Satuan</th>
                                                <th>Set</th>
                                                <th>Harga</th>
                                                <th>Subtotal
                                                    <i class="fa fa-question-circle fa-lg ml-2" tabindex="0"
                                                        class="btn btn-default"
                                                        data-bs-trigger="hover"
                                                        data-bs-container="body"
                                                        data-bs-toggle="popover"
                                                        data-bs-placement="top"
                                                        title="Subtotal = 1/Set x Gelaran x Harga">
                                                    </i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $index_operasional = 0;
                                            $total_operasional = 0;
                                            foreach (@$item_operasional as $row) { ?>
                                                <tr>
                                                    <td><?= $index_operasional + 1 ?></td>
                                                    <td><?= $row->i_material ?></td>
                                                    <td><?= $row->e_material_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_gelar) ?></td>
                                                    <td><?= $row->e_satuan_name ?></td>
                                                    <td class="text-right"><?= formatRoundOrInt($row->v_set) ?></td>
                                                    <td class="text-right">
                                                        <a href='javascript:void(0)' class='mx-1 no-underline float-left a-modal-detail'
                                                            data-id="<?= $row->id ?>"
                                                            title='Detail'>
                                                            <i class='ti-search ms-1'></i>
                                                        </a>
                                                        <?= formatRoundOrInt($row->v_price) ?>
                                                    </td>
                                                    <?php
                                                    $subtotal = (1 / $row->v_gelar) * $row->v_set * $row->v_price;
                                                    $total_acc_packing += $subtotal;
                                                    ?>
                                                    <td class="text-right"><?= formatRoundOrInt($subtotal) ?></td>
                                                </tr>
                                            <?php $index_item_operasional++;
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <th colspan="7">TOTAL OPERASIONAL</th>
                                            <th class="text-right"><?= formatRoundOrInt($total_operasional) ?></th>
                                        </tfoot>
                                    </table>
                                </div>

                                <hr class="mb-4">

                                <!-- Harga Stok -->
                                <div style="width: 100%" class="table-responsive mb-4">
                                    <h5><b>HARGA STOK</b></h5>
                                    <table class="table color-table danger-table table-bordered table-striped table-hover" id="harga_stok">
                                        <thead>
                                            <tr align="center">
                                                <th>GROUP BARANG</th>
                                                <th>GUDANG BAHAN BAKU</th>
                                                <th>CUTTING</th>
                                                <th>PENGESETAN</th>
                                                <th>PENGADAAN</th>
                                                <th>JAHIT</th>
                                                <th>WIP</th>
                                                <th>PACKING</th>
                                                <th>GUDANG JADI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>BAHAN BAKU</td>
                                                <th class="text-right gudang_bahan_baku"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right cutting"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right pengesetan"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right pengadaan"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right jahit"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right wip"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right packing"><?= formatRoundOrInt($total_bahan_baku) ?></th>
                                                <th class="text-right gudang_jadi" id="init_gudang_jadi"><?php /** 0 */ ?></th>
                                            </tr>
                                            <tr>
                                                <td>AKSESORIS JAHIT</td>
                                                <th class="text-right gudang_bahan_baku"><?php /** 0 */ ?></th>
                                                <th class="text-right cutting"><?php /** 0 */ ?></th>
                                                <th class="text-right pengesetan"><?php /** 0 */ ?></th>
                                                <th class="text-right pengadaan"><?= formatRoundOrInt($total_acc_jahit) ?></th>
                                                <th class="text-right jahit"><?= formatRoundOrInt($total_acc_jahit) ?></th>
                                                <th class="text-right wip"><?= formatRoundOrInt($total_acc_jahit) ?></th>
                                                <th class="text-right packing"><?= formatRoundOrInt($total_acc_jahit) ?></th>
                                                <th class="text-right gudang_jadi"><?php /** 0 */ ?></th>
                                            </tr>
                                            <tr>
                                                <td>AKSESORIS PACKING</td>
                                                <th class="text-right gudang_bahan_baku"><?php /** 0 */ ?></th>
                                                <th class="text-right cutting"><?php /** 0 */ ?></th>
                                                <th class="text-right pengesetan"><?php /** 0 */ ?></th>
                                                <th class="text-right pengadaan"><?php /** 0 */ ?></th>
                                                <th class="text-right jahit"><?php /** 0 */ ?></th>
                                                <th class="text-right wip"><?php /** 0 */ ?></th>
                                                <th class="text-right packing"><?= formatRoundOrInt($total_acc_packing) ?></th>
                                                <th class="text-right gudang_jadi"><?php /** 0 */ ?></th>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>TOTAL</th>
                                                <th class="text-right grand_gudang_bahan_baku"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_cutting"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_pengesetan"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_pengadaan"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_jahit"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_wip"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_packing"><?php /** 0 */ ?></th>
                                                <th class="text-right grand_gudang_jadi"><?php /** 0 */ ?></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                </div>
            </div>
        </div>
    </div>
    </form>

    <!-- Modal Detail -->
    <div class="modal" id="modalDetail" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" style="text-align:center;"><b>Trace Detail Harga</b></h4>
                </div>
                <div class="modal-body text-center">
                </div>
                <div class="modal-footer">
                    <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal -->

    <script>
        $(document).ready(function() {
            /** hitung grand total HARGA STOK */
            hitung_grand_total_harga_stok();


            popover();
            $('.select2').select2();
            $('.select2[readonly]').each(function() {
                const t = $(this);
                t.on('select2:open', function(e) {
                    $(this).select2('close');
                    return false;
                })

                // styling
                const container = t.next('.select2-container').find('.select2-selection');
                container.css({
                    color: '#565656',
                    backgroundColor: '#f5f5f5',
                    cursor: 'not-allowed',
                    pointerEvents: 'none', // makes it truly unclickable
                    border: '1px solid rgb(86, 86, 86, .25)'
                });
            });

            $('.a-modal-detail').on('click', function(e) {
                const id = $(this).attr('data-id');
                showModalDetail(id)
            })
        })


        function hitung_grand_total_harga_stok() {
            let grand_gudang_bahan_baku = 0;
            $('#harga_stok .gudang_bahan_baku').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_gudang_bahan_baku += _value;
            });
            $('.grand_gudang_bahan_baku').text(formatdecimal(grand_gudang_bahan_baku, 4));

            let grand_cutting = 0;
            $('#harga_stok .cutting').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_cutting += _value;
            });
            $('.grand_cutting').text(formatdecimal(grand_cutting, 4));

            let grand_pengesetan = 0;
            $('#harga_stok .pengesetan').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_pengesetan += _value;
            });
            $('.grand_pengesetan').text(formatdecimal(grand_pengesetan, 4));

            let grand_pengadaan = 0;
            $('#harga_stok .pengadaan').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_pengadaan += _value;
            });
            $('.grand_pengadaan').text(formatdecimal(grand_pengadaan, 4));

            let grand_jahit = 0;
            $('#harga_stok .jahit').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_jahit += _value;
            });
            $('.grand_jahit').text(formatdecimal(grand_jahit, 4));

            let grand_wip = 0;
            $('#harga_stok .wip').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_wip += _value;
            });
            $('.grand_wip').text(formatdecimal(grand_wip, 4));

            let grand_packing = 0;
            $('#harga_stok .packing').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_packing += _value;
            });
            $('.grand_packing').text(formatdecimal(grand_packing, 4));

            /* harga bahan baku di gudang jadi, ambil dari grand packing */
            $('#init_gudang_jadi').text(formatdecimal(grand_packing, 4));

            let grand_gudang_jadi = 0;
            $('#harga_stok .gudang_jadi').each(function() {
                const _text = $(this).text();
                let _value = parseFloat(_text.replaceAll(",", ""));
                if (isNaN(_value) || _value < 0) {
                    _value = 0;
                }

                grand_gudang_jadi += _value;
            });
            $('.grand_gudang_jadi').text(formatdecimal(grand_gudang_jadi, 4));
        }

        function showModalDetail(id) {
            // console.log('id', id);
            $('#modalDetail').modal('show');

            let myPromise = new Promise(function(myResolve, myReject) {
                $.ajax({
                    url: '<?= base_url($folder . '/cform/get_detail_price'); ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "id": id
                    },
                    success: function(response) {
                        myResolve(response);
                    },
                    error: function(error) {
                        myReject(error);
                    }
                });
            });

            myPromise.then(
                function(response) {
                    console.log(response);
                    if (response?.message == 'success') {
                        buildModalBody(response?.data);
                    }
                },
                function(error) {
                    console.log(error)
                }
            );
        }

        $('#modalDetail').on('shown.bs.modal', function() {
            const spinner = `<i class="fa fa-3x fa-spin fa-refresh mr-2"></i>`;
            $('#modalDetail .modal-body').html(spinner);
        })

        $('#modalDetail').on('hidden.bs.modal', function() {
            $('#modalDetail .modal-body').empty();
        })

        function buildModalBody(params = []) {
            $('#modalDetail .modal-body').empty();
            // table master material
            if (params?.material) {
                buildTableMaterial(params.material);
            }

            // table konversi satuan
            if (params?.material_konversi) {
                buildTableMaterialKonversi(params.material_konversi);
            }

            // table harga supplier
            if (params?.harga_supplier) {
                buildTableHargaSupplier(params.harga_supplier);
            }

            // table btb
            if (params?.btb) {
                buildTableBtb(params.btb);
            }

            // cards recap
            buildCards(params.btb, params.harga_supplier, params?.detail);
        }

        function buildTableMaterial(params = []) {
            const html = `
                <h5 style="text-align: left; font-weight: 600;">Material & Sparepart</h5>
                <div class="table-responsive mb-4">
                    <table id="table-material" class="table color-table success-table table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th> 
                                <th>Satuan Barang</th> 
                                <th>Sub Kategori Barang</th> 
                                <th>Kategori Barang</th> 
                                <th>Group Barang</th>
                                <th>Supplier Utama</th> 
                                <th>Tanggal Daftar</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>${params?.i_material}</td>
                                <td>${params?.e_material_name}</td>
                                <td>${params?.e_satuan_name}</td>
                                <td>${params?.e_type_name}</td>
                                <td>${params?.e_nama_kelompok}</td>
                                <td>${params?.e_nama_group_barang}</td>
                                <td>${params?.e_supplier_name}</td>
                                <td>${params?.d_register}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <hr/>`;

            $('#modalDetail .modal-body').append(html);
        }

        function buildTableMaterialKonversi(params = []) {
            let html = `
            <h5 style="text-align: left; font-weight: 600;">Material Konversi</h5>
                <div class="table-responsive">
                    <table id="table-material-konversi" class="table color-table success-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:5%;">No</th>
                                <th class="text-center" style="width:15%;">Satuan</th>
                                <th class="text-center" style="width:20%;">Operator</th>
                                <th class="text-center" style="width:15%;">Faktor</th>
                                <th class="text-center" style="width:20%;">Konversi</th>
                                <th class="text-center" style="width:5%;">Default</th>
                            </tr>
                        </thead>
                        <tbody>`;

            params?.map((obj, index) => {
                const checked = (obj?.f_default == 't') ? 'checked' : '';
                html += `<tr>
                                        <td style="text-align: center;">${index+1}</td>
                                        <td><span class="xspan">${obj?.e_satuan_name}</span></td>
                                        <td><span class="xspan">${obj?.e_operator}</span></td>
                                        <td><span class="xspan">${obj?.n_faktor}</span></td>
                                        <td><span class="xspan">${obj?.e_satuan_name}</span></td>
                                        <td class="text-center"><input type="checkbox" class="cekdefault" disabled ${checked}></td>
                                        </tr>`;
            })

            html += `</tbody>
                    </table>
                </div>
                <hr/>`;

            $('#modalDetail .modal-body').append(html);
        }

        function buildTableHargaSupplier(params = []) {
            const html = `
                <h5 style="text-align: left; font-weight: 600;">Harga Supplier</h5>
                <div class="table-responsive mb-4">
                    <table id="table-harga-supplier" class="table color-table success-table table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Satuan Barang</th>
                                <th>Harga</th>
                                <th>Tgl Berlaku</th>
                                <th>Tgl Berakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>${params?.e_supplier_name}</td>
                                <td>${params?.i_material}</td>
                                <td>${params?.e_material_name}</td>
                                <td>${params?.e_satuan_name}</td>
                                <td>${formatRoundOrInt(params?.v_price)}</td>
                                <td>${params?.d_berlaku_formatted}</td>
                                <td>${params?.d_akhir_formatted}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-muted text-left font-italic" style="margin-top: -1.2rem;">*Diambil harga paling terbaru ketika generate</div class="text-muted font-italic">
                <hr/>`;

            $('#modalDetail .modal-body').append(html);
        }


        function buildTableBtb(params = []) {

            let n_total = params?.n_quantity + params?.n_toleransi;
            let n_total_konversi = 0;

            if (params?.e_operator == '/') {
                n_total_konversi = n_total * params?.n_faktor;
            } else {
                n_total_konversi = n_total / params?.n_faktor;
            }

            if (isNaN(n_total_konversi)) {
                n_total_konversi = 0;
            }

            const html = `
                <h5 style="text-align: left; font-weight: 600;">Penerimaan Barang (BTB)</h5>
                <div class="table-responsive mb-4">
                    <table id="table-btb" class="table color-table success-table table-bordered mb-4" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No. Dok</th>
                                <th>Tgl Dok</th>
                                <th>Bagian</th>
                                <th>No. Dok Supp</th>
                                <th>PP</th>
                                <th>No. OP</th>
                                <th>Tgl OP</th>
                                <th>Supplier</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>${params?.i_btb}</td>
                                <td>${params?.d_btb_formatted}</td>
                                <td>${params?.e_bagian_name}</td>
                                <td>${params?.i_sj_supplier}</td>
                                <td>${params?.i_pp}</td>
                                <td>${params?.i_op}</td>
                                <td>${params?.d_op_formatted}</td>
                                <td>${params?.e_supplier_name}</td>
                                <td>${params?.e_remark != null ? params?.e_remark : ''}</td>
                            </tr>
                        </tbody>
                    </table>
                    <table id="table-btb-item" class="table color-table inverse-table table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>                                
                                <th rowspan="2" style="width: 10%;">Kode</th>
                                <th rowspan="2" style="width: 25%;">Nama Barang</th>
                                <th rowspan="2" class="text-right" style="width: 10%;">Masuk</th>
                                <th rowspan="2" class="text-right" style="width: 10%;">Toleransi</th>
                                <th colspan="4" class="text-center" style="width: 10%;">Total (Masuk + Toleransi)</th>
                                <th rowspan="2">Keterangan</th>
                                <th rowspan="2">Harga OP<br/>Exclude</th>
                            </tr>
                            <tr>
                                <th class="text-center" style="width: 5%;">Qty</th>
                                <th class="text-center" style="width: 5%;">Satuan</th>
                                <th class="text-center" style="width: 5%;">Qty
                                    <a href="javascript:void(0)"
                                        class="text-primary ms-1"
                                        data-toggle="popover"
                                        data-trigger="hover"
                                        data-placement="top"
                                        data-html="true"
                                        data-content="Estimasi Hasil Konversi Mengacu Pada Table Konversi Satuan Di Master Material">
                                        <i class="fa fa-info-circle text-white ml-1"></i>
                                    </a>
                                </th>
                                <th class="text-center" style="width: 5%;">Pemakaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>${params?.i_material}</td>
                                <td>${params?.e_material_name}</td>
                                <td>${params?.n_quantity}</td>
                                <td>${params?.n_toleransi}</td>
                                <td class="text-right">${formatcemua(n_total)}</td>
                                <td>${params?.e_satuan_name}</td>
                                <td class="text-right">${formatcemua(n_total_konversi)}</td>
                                <td>${params?.e_satuan_name_master}</td>
                                <td>${params?.e_remark ?? ''}</td>
                                <td class="text-right">${formatRoundOrInt(params?.v_price_op)}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <hr/>`;

            $('#modalDetail .modal-body').append(html);
        }

        function buildCards(params_btb = [], params_harga_supplier = [], params_detail = []) {
            let html = `<div class="table-responsive text-left">
                        <p class="text-left h4">Penentuan Harga (Prioritas urutan 1):</p>`;
            /** card btb */
            if (params_btb) {
                html += `<div class="card border border-start border-start-danger shadow-sm mb-4">
                        <div class="card-header border-bottom">
                            <h5 class="mb-0">1. Penerimaan Barang (BTB)</h5>
                        </div>
                        <div class="card-body py-2">
                            <div class="col-12">
                                <div>&lt;harga OP Exclude&gt; &lt;Operator&gt; &lt;Faktor&gt;</div>
                                <div>${formatRoundOrInt(params_btb?.v_price, 2)} ${params_btb?.e_operator} ${params_btb?.n_faktor} = <b>${
                                    formatRoundOrInt(
                                        eval(params_btb?.v_price+params_btb?.e_operator+params_btb?.n_faktor)
                                    , 2)
                                }</b></div>
                            </div>								
                        </div>
                    </div>`;
            }

            /** card harga supplier */
            if (params_harga_supplier) {
                html += `<div class="card border border-start border-start-danger shadow-sm">
                        <div class="card-header border-bottom">
                            <h5 class="mb-0">2. Harga Supplier</h5>
                        </div>
                        <div class="card-body py-2">
                            <div class="col-12">
                                <div>&lt;harga&gt; &lt;Operator&gt; &lt;Faktor&gt;</div>
                                <div>${formatcemua(params_harga_supplier?.v_price)} ${params_harga_supplier?.e_operator} ${params_harga_supplier?.n_faktor} = <b>${
                                    formatRoundOrInt(
                                        eval(params_harga_supplier?.v_price+params_harga_supplier?.e_operator+params_harga_supplier?.n_faktor)
                                    , 2)
                                    }</b></div>
                            </div>								
                        </div>
                    </div>`;
            }

            /** close html */
            html += `<div>`;
            $('#modalDetail .modal-body').append(html);
        }
    </script>