<div class="container-fluid pt-4">
    <!-- cetak kop hanya di halaman pertama -->
    <?php if ($index == 1) { ?>

        <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-1 text-center" style="border-right: 1px solid #333; display: flex; justify-content: center;">
                    <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan" style="height:64px; width:auto; align-self:center"/>
                </div>
                <div class="col-9 p-4 text-center">

                    <?php if (strpos($data->i_document, 'STB') !== false) { ?>
                        <div class="col-9 p-4 text-center">
                            <b>FORMULIR <br/>SERAH TERIMA BARANG (STB)</b>
                        </div>
                    <?php } else { ?>
                        <div class="col-9 p-4 text-center">
                            <b>FORMULIR <br/>Surat Jalan Pengantar</b>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </section>          
        <section id="header" class="border-side border-bottom">
            <div class="row">
                <div class="col-3 text-center border-right">
                    <div>Nomor Dokumen</div>
                    <?php if (strpos($data->i_document, 'STB') !== false) { ?>
                        <div>Form/QAS/001/01</div>
                    <?php } else { ?>
                        <div>Form/QAS/034/01</div>
                    <?php } ?>
                </div>
                <div class="col-3 text-center border-right">
                    <div>REVISI</div>
                    <div>00</div>
                </div>
                <div class="col-3 text-center border-right">
                    <div>Tanggal Efektif</div>
                    <div>1 Januari 2023</div>
                </div>
                <div class="col-3 text-center">
                    <div>Halaman </div>
                    <div>1 dari 1</div>
                </div>
            </div>
        </section>

    <?php } ?>

    <?php $border_bottom = ($index != $total_pages) ? 'border-bottom' : ''; ?>
    <section id="body" class="border-side border-top <?= $border_bottom ?>">        
        <div class="row ml-4 mr-4 pt-4 mb-4">
            <div class="col-6">
                <div class="row">
                    <div class="col-2"><b>Dari</b></div>
                    <div class="col">: <?= $data->e_bagian_name ?></div>
                </div>
                <div class="row">
                    <div class="col-2"><b>Untuk</b></div>
                    <?php $e_bagian_receive = $data->e_bagian_receive_name ?>
                    <?php if (strpos($data->i_document, "SJ") !== false) { 
                        $e_bagian_receive .= " - $data->e_company_receive_name";
                    } ?>
                    <div class="col">: <?= $e_bagian_receive ?></div>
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
                <div class="row">
                    <div class="col-3" style="margin-left: 80px"><b style="margin-left: 2px">Hal</b></div>
                    <div class="col">: <?= "$index dari $total_pages" ?></div>                    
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
                            <th class="text-center" width="3%;">No.</th>
                            <th>Kode</th>
                            <th>Nama Material</th>
                            <th>Bagian Panel</th>
                            <th>Kode Panel</th>
                            <th class="text-right">Qty<br>Penyusun</th>
                            <th class="text-right">Jml<br>Gelar</th>
                            <th class="text-right">Qty Panel<br>PCs</th>
                            <th class="text-right">Qty<br>Kirim</th>
                            <th>Satuan</th>
                            <th>Keterangan</th>
                        </tr>    
                    </thead>
                    <tbody>
                    <?php $group = ''; $i=0; foreach($datadetail as $item) { $i++;
                        
                        if ($group != $item['id_product_wip'].$item['id_material']) { ?>
                            <tr class="table-active">
                                <td class="text-center"><i class="fa fa-check-square-o fa-lg text-success"></i></td>
                                <td colspan="2">WIP : <?= $item['i_product_wip'] ?></td>
                                <td colspan="6"><?= "{$item['e_product_wipname']} - {$item['e_color_name']} {$item['e_size_remark']}" ?></td>
                                <td><input type="hidden" value="<?= $item['quantity_schedule'] ?>" class="form-control text-right input-sm" placeholder="" readonly></td>
                                <td></td>
                            </tr>
                            <?php }
                            $group = $item['id_product_wip'].$item['id_material'];
                            ?>
                        <tr>
                            <td class="text-center middle"><?= $item['seq'] ?></td>
                            <td class="middle"><?= $item['i_material']; ?></td>
                            <td class="middle"><?= $item['e_material_name']; ?></td>
                            <td class="middle"><?= $item['bagian']; ?></td>
                            <td class="middle"><?= $item['i_panel']; ?></td>
                            <td class="middle text-right"><?= $item['n_quantity_penyusun']; ?></td>
                            <td class="middle text-right"><?= number_format($item['n_jumlah_gelar'], 4, ".", ""); ?></td>
                            <td class="middle text-right"><?= $item['n_quantity_panel']; ?></td>
                            <td class="middle text-right"><?= $item['n_quantity']; ?></td>
                            <td><?= $item['e_satuan_name']; ?></td>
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