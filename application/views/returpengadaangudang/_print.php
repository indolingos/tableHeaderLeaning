<div class="container-fluid pt-4">
    <!-- cetak kop hanya di halaman pertama -->
    <?php if ($index == 1) { ?>

        <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-1 text-center" style="border-right: 1px solid #333;">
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
    <div class="row">
            <div class="col-12">
                <span class="float-right pt-2 pr-4"><b>No Urut</b>: <?= $data->i_document ?></span>
            </div>
        </div>
    
        <!-- header STB -->
        <?php if (strpos($data->i_document, 'STB') !== false) { ?>
            <div class="row ml-4 mr-4 mb-4" style="padding-top: 1rem;">
                <div class="col-6">
                    <div class="row">
                        <div class="col-3"><b>Dari Bagian</b></div>
                        <div class="col">: <?= strtoupper($data->e_bagian_name)  ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Untuk Bagian</b></div>
                        <div class="col">: <?= strtoupper($data->e_bagian_receive_name)  ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Tanggal</b></div>
                        <div class="col">: <?= date('d-m-Y', strtotime($data->date_document)) ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Jenis Barang</b></div>
                        <div class="col">: <?= $data->e_jenis_name ?></div>
                    </div>
                </div>
            </div>
        <?php } else { ?>
        <!-- header SJ / SJP -->
            <div class="row ml-4 mr-4 mb-4" style="padding-top: 1rem;">
                <div class="col-6">
                    <div class="row">
                        <div class="col-2"><b>Dari</b></div>
                        <div class="col">: <?= strtoupper($data->e_bagian_name . ' / ' . $company->name) ?></div>
                    </div>
                    <div class="row">
                        <div class="col-2"><b>Untuk</b></div>
                        <div class="col">: <?= strtoupper($data->e_bagian_receive_name . ' / ' . $data->e_company_receive_name)  ?></div>
                    </div>
                    <div class="row">
                        <div class="col-2"><b>Tanggal</b></div>
                        <div class="col">: <?= date('d-m-Y', strtotime($data->date_document)) ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Jenis Barang</b></div>
                        <div class="col">: <?= $data->e_jenis_name ?></div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <div class="row ml-4 mr-4">
            <div class="col-12">
                <p>Bersama ini dikirimkan barang <?= @$is_retur ?> dengan spesifikasi sebagai berikut:</p>
            </div>
        </div>
        <div class="row ml-4 mr-4">
            <div class="container-fluid table-responsive">
                <table class="table table-hover table-bordered">
                    <thead style="background: #f8f9fa!important">
                        <tr>
                            <th class="text-center" style="width: 3%;">No.</th>
                            <th class="text-left">Kode</th>
                            <th class="text-left">Nama Barang</th>
                            <th class="text-left">Satuan</th>
                            <th class="text-right">Qty Retur</th>
                        </tr>   
                    </thead>
                    <tbody>
                        <?php $group = "";
                        $i=0; $no = 1;
                        foreach ($datadetail as $key) {
                            $i++; ?>
                            <tr id="tr<?= $i; ?>" class="">
                                <td class="text-center"><?= $no; ?></td>
                                <td><b><?= $key['i_material'] ?></b></td>
                                <td><b><?= $key['e_material_name'] ?></b></td>
                                <td><b><?= $key['e_satuan_name'] ?></b></td>
                                <td class="text-right"><b><?= $key['n_quantity_retur'] ?></b></td>
                            </tr>
                        <?php $no++; } ?>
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