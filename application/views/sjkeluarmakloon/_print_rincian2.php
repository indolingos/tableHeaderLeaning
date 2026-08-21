<div class="container-fluid pt-4">
    <!-- cetak kop hanya di halaman pertama -->
    <?php if ($index == 1) { ?>

        <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-2 text-center" style="border-right: 1px solid #333;">
                    <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan" style="height:64px; width:auto;"/>
                </div>
                
                <div class="col-9 p-4 text-center">
                    <?php switch ($data->i_document) {
                        case (strpos($data->i_document, 'STB') !== false): {
                            $t_document = 'Serah Terima Barang (STB)'; break;
                        }
                        case (strpos($data->i_document, 'SJP') !== false): {
                            $t_document = 'Surat Jalan Pengantar'; break;
                        }
                        default: $t_document = 'Surat Jalan'; break;
                    } ?>
                    <div style="display: flex;width: 100%;justify-content: center;height: 100%;">
                        <h3 style="margin-bottom: unset;align-self: center;"><b><?= $t_document ?></b></h3>
                    </div>
                </div>

            </div>
        </section>
    <?php } ?>

    <?php $border_bottom = ($index != $total_pages) ? 'border-bottom' : ''; ?>
    <section id="body" class="border-side <?= $border_bottom ?>">        
        <div class="row ml-4 mr-4 pt-4 mb-4">
            <div class="col-6">
                <div class="row">
                    <div class="col-2"><b>Dari</b></div>
                    <div class="col">: <?= $data->e_bagian_name ?></div>
                </div>
                <div class="row">
                    <div class="col-2"><b>Untuk</b></div>
                    <?php $e_bagian_receive = $data->e_supplier_name ?>
                    <div class="col">: <?= $data->e_supplier_name ?></div>
                </div>
                <div class="row">
                    <div class="col-2"><b>Tanggal</b></div>
                    <div class="col">: <?= $data->date_document ?></div>
                </div>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">No. Urut</b></div>
                    <div class="col">: <?= $data->i_document ?></div>
                </div>
                <?php if (@$data->i_document_om != '') { ?>
                    <div class="row">
                        <div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">No. OM</b></div>
                        <div class="col">: <?= $data->i_document_om ?></div>
                    </div>
                <?php } ?>
                <div class="row">
                    <div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">Jenis Makloon</b></div>
                    <div class="col">: <?= $data->e_type_makloon_name; ?></div>                    
                </div>
                <?php /*
                <div class="row">
                    <?php $jenis = "STB"; if (strpos($data->i_document, $jenis) === false) { $jenis = 'SJ'; } ?>
                    <div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">Jenis</b></div>
                    <div class="col">: <?= $jenis ?></div>
                </div>
                */ ?>
            </div>
        </div>
        <div class="row ml-4 mr-4">
            <div class="col-12">
                <p>Bersama ini dikirimkan barang dengan spesifikasi sebagai berikut:</p>
            </div>
        </div>
        <div class="row ml-4 mr-4">
            <div class="container-fluid table-responsive">
                <table class="table table-hover table-bordered">
                    <thead style="background: #f8f9fa!important">
                        <tr>
                            <th rowspan="2" style="width: 1%;">No.</th>
                            <th colspan="3" style="text-align: center;">Material Awal</th>
                            <th colspan="3" style="text-align: center;">Hasil Makloon</th>
                            <th rowspan="2">Keterangan</th>
                        </tr>
                        <tr>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th class="text-right">Qty</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th class="text-right">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no=1; 
                        if ($index > 1) { 
                            $no = ($index-1) * $page_break + 1;
                        }

                        $last_row_id = null;

                        foreach($datadetail as $item) { ?>

                        <?php if (@$item['rn'] != null )  { $no = $item['rn'];
                            $td_no = '<td class="text-center">'.$no.'</td>';
                            /* ?>                        
                            <tr>
                                <td class="text-center"><?= $no ?></td>
                                <td colspan="5">
                                    <b>
                                        <?= $item['i_product_base'] ?> - 
                                        <?= $item['e_product_basename']. ' - ' .$item['e_color_name'] . ' ' . $item['e_size_name'] ?>
                                    </b>                                    
                                </td>                                
                            </tr>                            
                        <?php */ $no++ ; }else{ 
                            $td_no = '<td class="text-center"></td>';
                        } ?>

                        <?php 
                        $item_keluar = (strlen($item['i_material_keluar']) > 0) ? $item['e_material_name_keluar'] .' - '. $item['e_satuan_name_keluar'] : '' ;
                        $n_qty_keluar = ($item['n_quantity_keluar']>0) ? number_format($item['n_quantity_keluar'], 2, ".", ",") : '' ;
                        $item_masuk = (strlen($item['i_material_masuk']) > 0) ? $item['e_material_name_masuk'] .' - '. $item['e_satuan_name_masuk'] : '' ;
                        $n_qty_masuk = ($item['n_quantity_masuk']>0) ? number_format($item['n_quantity_masuk'], 2, ".", ",") : '' ;
                        ?>
                        <tr>
                            <?= $td_no;?>
                            <td><?= $item['i_material_keluar'] ?></td>
                            <td>
                                <?= $item_keluar; ?>
                            </td>
                            <td class="text-right"><?= $n_qty_keluar; ?></td> 
                            <td><?= $item['i_material_masuk'] ?></td>
                            <td>
                                <?= $item_masuk; ?>
                            </td>
                            <td class="text-right"><?= $n_qty_masuk; ?></td> 
                            <td><?= $item['e_remark']; ?></td>
                        </tr>

                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row ml-4">
            <div class="col-12 mb-5">
                <p>Mohon diperiksa kembali sebelum dilakukan penerimaan barang</p>
            </div>
        </div>
    </section>
    <?php if ($index == $total_pages) { ?>
        <section id="footer" class="border-side border-bottom pb-5">
            <div class="row justify-content-center">
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Dibuat Oleh,</h5>
                    <p>(_________________)</p>
                </div>
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Diketahui Oleh,</h5>
                    <p>(_________________)</p>
                </div>
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid #333; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Diterima Oleh,</h5>
                    <p>(_________________)</p>
                </div>
            </div>
        </section>
    <?php } ?>    
</div>
<?php if ($index != $total_pages) { ?>
    <div class="page-break"></div>
<?php } ?>
