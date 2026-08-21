<div class="container-fluid pt-4">
    <!-- cetak kop hanya di halaman pertama -->
    <?php if ($index == 1) { ?>

        <section id="kop" style="border: 1px solid #333; background: #c9c9c9!important">
            <div class="row">
                <div class="col-3 p-1 text-center" style="border-right: 1px solid #333;">
                    <img src="<?= base_url() . 'assets/images/logo/' .$company->logo ?>" class="img-fluid" alt="logo-perusahaan" style="height:64px; width: auto;"/>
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
                        <div class="col-3"><b>Untuk Bagian</b></div>
                        <div class="col">: <?= strtoupper($data->e_bagian_receive_name)  ?></div>
                    </div>
                    <div class="row">
                        <div class="col-3"><b>Tanggal</b></div>
                        <div class="col">: <?= date('d-m-Y', strtotime($data->date_document)) ?></div>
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
                            <th class="text-center" style="width: 25px;">No.</th>
                            <th class="text-center" style="width: 120px;">Kode Barang</th>
                            <th class="text-center" style="width: 450px">Nama Barang</th>
                            <th class="text-center" style="width: 20px">Jumlah</th>
                            <th class="text-center" style="width: 20px">Satuan</th>
                            <th class="text-center" style="width: 200px">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $group=''; $last_product_id = null;

                        foreach($datadetail as $item) { ?>

                            <?php if ($item['status'] == 'M') { ?>
                                <tr>
                                    <td><?= @$item['seq'] ?></td>
                                    <td><?= $item['i_product_wip'] ?></td>
                                    <td><?= $item['e_product_basename'] ?></td>
                                    <td class="text-right"><?= formatRoundOrInt($item['n_quantity']) ?></td>
                                    <td class="text-center"><?= $item['e_satuan_name'] ?></td>
                                    <td><?= $item['e_remark']; ?></td>
                                </tr>
                            <?php $last_product_id = $item['id'];
                            } ?>

                            <?php if ($item['count_bundling'] > 0) { ?>
                                <tr>
                                    <td style="background: #f1f1f1; text-align:right"><b>#</b></td>
                                    <td colspan="5" style="background: #f1f1f1"><b>Bundling Produk</b></td>
                                </tr>



                                <?php $o = 97; foreach ($bundling as $b) { $b = (array) $b;

                                        if($b['id_keluar_qc_item'] == $last_product_id) {

                                            if ($o > 122) {
                                                $o = 97;
                                            }

                                            $seq =  @$item['seq']. ". ". chr($o); ?>
                                            <tr>
                                                <td><?= $seq ?></td>
                                                <td><?= $b['i_product_base'] ?></td>
                                                <td><?= "{$b['e_product_basename']} - {$b['e_color_name']} {$b['e_size_remark']}" ?></td>
                                                <td><?= number_format($b['n_quantity_bundling'], 2, ".", ",") ?></td>
                                                <td><?= $b['e_remark']; ?></td>
                                            </tr>
                                        <?php $o++; } ?>

                                <?php } ?>

                            <?php } ?>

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
