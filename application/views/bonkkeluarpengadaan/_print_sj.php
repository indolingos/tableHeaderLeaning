<div class="container-fluid pt-4">
    <!-- cetak kop hanya di halaman pertama -->
    <?php if ($index == 1) { ?>
        <?php /** no header */ /* ?>
        <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-1 text-center" style="border-right: 1px solid #333;">
                    <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan"/>
                </div>
                <div class="col-9 p-4 text-center">
                    <b>FORMULIR <br/>SURAT JALAN (SJ)</b>
                </div>
            </div>
        </section>          
        <section id="header" class="border-side border-bottom">
            <div class="row">
                <div class="col-3 text-center border-right">
                    <div>Nomor Dokumen</div>
                    <div>Form/QAS/001/01</div>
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
        <?php */ ?>

        <?php $border_bottom = ($index != $total_pages) ? 'border-bottom' : ''; ?>
        <section id="body" class="border-side border-top <?= $border_bottom ?>">        
            <div class="row ml-4 mr-4 pt-4 mb-4">
                <div class="col-6">
                    <div class="row mb-4">
                        <div class="col">
                            <h4><b><?= $company->name ?></b></h4>
                            <span><?= @$company->e_company_address ?></span>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-4"><b>Telp.</b></div>
                        <div class="col">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>Fax</b></div>
                        <div class="col">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>NPWP</b></div>
                        <div class="col">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>No. Surat Jalan</b></div>
                        <div class="col">: <?= $data->i_document ?></div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>No. PO</b></div>
                        <div class="col">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>No. SPB</b></div>
                        <div class="col">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><b>Total Jumlah Packing</b></div>
                        <div class="col">: </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="row mb-4">
                        <div class="col" style="margin-left: 80px">
                            <h4 class="mb-4">KEPADA Yth.</h4>
                            <h4><b><?= $data->e_company_receive_name ?></b></h4>
                            <span><?= @$data->e_company_receive_address ?></span>
                        </div>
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
                    <p>Harap diterima barang-barang berikut ini :</p>
                </div>
            </div>
            <div class="row ml-4 mr-4">
                <div class="container-fluid table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead style="background: #f8f9fa!important">
                            <tr>
                                <th style="width: 40px;">No.</th>
                                <th style="width: auto;">Barang</th>
                                <th style="width: 55px;">Qty</th>
                                <th style="width: 80pxpx;">Harga</th>
                                <th style="width: 150px;">Jumlah</th>
                            </tr>    
                        </thead>
                        <tbody>                    
                        <?php foreach ($datadetail as $key) { ?>
                            <tr>
                                <td><?= $key['seq'] ?></td>
                                <td><?= $key['i_product_wip'] . ' - ' . $key['e_product_wipname'] . ' - ' . $key['e_color_name']; ?></td>
                                <td><?= $key['n_quantity_wip']; ?></td>
                                <td><?= $key['periode']; ?></td>
                                <td><?= $key['e_remark']; ?></td>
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
    <?php } ?>

    <?php if ($index == $total_pages) { ?>
        <section id="summary" class="border-side">
            <div class="row justify-content-end">
                <div class="col-7"></div>
                <div class="col-5">
                    <div class="row">
                        <div class="col-4">TOTAL</div>
                        <div class="col-8">: </div>
                    </div>
                    <div class="row mb-4 dashed-minus">
                        <div class="col-4">POTONGAN</div>
                        <div class="col-8">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4">DPP</div>
                        <div class="col-8">: </div>
                    </div>
                    <div class="row mb-4 dashed-plus">
                        <div class="col-4">PPN (11%)</div>
                        <div class="col-8">: </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-4">NILAI</div>
                        <div class="col-8">: </div>
                    </div>
                    <div class="row">
                        <div class="col-4"></div>
                        <div class="col-8"><?= @$company->e_company_city ?><span style="margin-right: 80px;">, </span><?= date('Y') ?></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="footer" class="border-side border-bottom pb-5">
            <div class="row justify-content-center">
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid transparent; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Penerima,</h5>
                    <p>(_________________)</p>
                </div>
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid transparent; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Mengetahui,</h5>
                    <p>(_________________)</p>
                </div>
                <div class="col-3 text-center p-4 mx-2" style="border: 1px solid transparent; min-height: 100px">
                    <h5 style="margin-bottom: 80px;">Pengirim,</h5>
                    <p>(_________________)</p>
                </div>
            </div>
            
            <div class="row border-top border-side pt-4" style="margin-left: 3rem !important; margin-right: 3rem !important">
                <div class="col-4 text-center py-2 mx-auto" style="border: 1px solid #333">
                    <h4><b>SURAT JALAN</b></h4>
                    <span>Bukan Untuk Tagihan</span>
                </div>                
            </div>
            <div class="row ml-4 mr-4 border-bottom border-side" style="margin-left: 3rem !important; margin-right: 3rem !important">
                <div class="container-fluid text-left table-responsive">
                    <p style="padding: 1rem;">
                        Perhatian! <br/>
                        1. Barang yang sudah diterima tidak dapat dikembalikan, kecuali cacat produksi.<br/>
                        2. Tidak berlaku claim kekurangan tolakan barang setelah barang diterima.<br/>
                        3. Penerima wajib ttd / cap toko.<br/>
                        4. PEMBAYARAN DAPAT DI TRANSFER KE: (BCA-CIMAHI) NO.REK. 139.300.1236 A/N PT.DIALOGUE GARMINDO UTAMA<br/>
                        5. Mohon untuk konfirmasi apabila sudah melakukan pembayaran ke bagian keuangan pusat.<br/>
                        HP (08552322423 / 082272590959)
                    </p>
                </div>
            </div>
        </section>
    <?php } ?>    
</div>
<?php if ($index != $total_pages) { ?>
    <div class="page-break"></div>
<?php } ?>