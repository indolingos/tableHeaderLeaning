<style>
    .nowrap {
        white-space: nowrap !important;
        font-size: 12px;
    }
    /* Baris barang yang bermasalah */
    tr.row-problem td {
        animation: blink-problem 1.2s infinite;
    }

    @keyframes blink-problem {

        0%,
        100% {
            background-color: #fff;
        }

        50% {
            background-color: #ffe0e0;
        }
    }

    /* Remark */
    .remark-problem {
        color: #ff6b6b;
        font-weight: bold;
        animation: blink-remark 1s infinite;
    }

    @keyframes blink-remark {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.25;
        }
    }

    /* Icon warning */
    .icon-problem {
        color: #ff6b6b;
        margin-right: 4px;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Pembuat Dokumen</label>
                        <label class="col-md-3">Customer</label>
                        <label class="col-md-3">Periode</label>
                        <!-- <label class="col-md-">Bulan</label>
                        <label class="col-md-2">Tahun</label> -->
                        <label class="col-md-3">Kategori Produksi</label>

                        <div class="col-sm-3">
                            <input type="hidden" name="id" id="id" class="form-control" value="<?php if ($head) echo $head->id; ?>" readonly>
                            <input type="hidden" name="ibagian" id="ibagian" class="form-control" value="<?= $bagian->i_bagian; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $bagian->e_bagian_name; ?>" readonly>
                        </div>

                        <div class="col-sm-3">
                            <input type="hidden" name="idcustomer" id="idcustomer" class="form-control" value="<?= $customer->id; ?>" readonly>
                            <input type="text" name="e_customer_name" id="e_customer_name" class="form-control input-sm" value="<?= $customer->e_customer_name; ?>" readonly>
                        </div>

                        <div class="col-sm-3">
                            <input type="hidden" name="periode" id="periode" value="<?= $head->periode; ?>" readonly>
                            <?php $e_periode = substr($head->periode, 0, 4) . '-' . substr($head->periode, 4, 2); ?>
                            <input type="text" name="e_periode" id="e_periode" class="form-control input-sm" value="<?= $e_periode; ?>" readonly>
                        </div>

                        <?php /* <div class="col-sm-2">
                            <input type="hidden" name="bulan" id="ibulan" class="form-control" value="<?= $customer->ibulan; ?>" readonly>
                            <input type="text" name="ibulan" id="bulan" class="form-control input-sm" value="<?= $customer->bulan; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="tahun" id="tahun" class="form-control input-sm" value="<?= $customer->tahun; ?>" readonly>
                        </div> */ ?>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_kategori_produksi" id="i_kategori_produksi" value="<?= $head->i_kategori_produksi; ?>" readonly>
                            <?php
                            $e_kategori_produksi = (@$list_kategori_produksi[$head->i_kategori_produksi]);
                            ?>
                            <input type="text" name="e_kategori_produksi" id="e_kategori_produksi" class="form-control input-sm" value="<?= @$e_kategori_produksi; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-5 col-sm-10">
                            <button hidden="true" type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                            <!-- <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>    -->
                            <!--  <button type="button" id="upload" class="btn btn-outline-info btn-rounded btn-sm"><i class="fa fa-upload"></i>&nbsp;&nbsp;Upload</button>   -->
                            <!-- <button type="button" class="btn btn-success btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/approve","#main")'><i class="fa fa-check"></i>&nbsp;&nbsp;Approve</button> -->
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  <div class="col-md-6">
        <div class="form-group">
            <label class="col-md-6">Barang</label>
            <div class="col-sm-6">
                <input type="text" name="ekodebrg" id="ekode" class="form-control date" value="<?= $barang->e_material_name; ?>"disabled = 't'>
            </div>
        </div>
    </div> -->
<div class="white-box" id="detail">
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Barang</h3>
        <?php /*
        <div class="m-b-0">
            <div class="mb-3 row">
                <label class="col-md-12">Filter Berdasarkan Kategori Penjualan</label>
                <div class="col-sm-10">
                    <select class="form-control select2" name="class" id="class">
                        <option value="all" <?php if($iclass=='all'){ echo "selected"; }?>>Semua Kelas</option>
                        <?php if ($class->num_rows() > 0) {
                            foreach ($class->result() as $key) { ?>
                                <option value="<?= $key->id; ?>" <?php if($iclass==$key->id){ echo "selected"; }?>><?= $key->e_class_name; ?></option>
                        <?php }
                        } ?>
                    </select>
                </div>
            </div>
        </div>
        */ ?>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table tableFixHead inverse-table table-bordered class display nowrap" width="100%">
                <thead>
                    <tr>
                        <th class="text-center ">No</th>
                        <th class="text-center ">Kode</th>
                        <th class="text-center ">Nama <br> Barang</th>
                        <th class="text-center ">Kategori <br> Penjualan</th>
                        <th class="text-center ">Harga</th>
                        <th class="text-center ">Rata<sup>2</sup> <br> OP (3 bln)</th>
                        <th class="text-center ">Jumlah FC</th>
                        <th class="text-center ">Keterangan</th>
                        <th class="text-center ">Status Master</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    $tot = 0;
                    $ada_masalah = false;
                    foreach ($datadetail as $key) {
                        $i++;
                        $tot += $key["n_quantity"];
                        // Remark sudah dibuat dari SQL
                        $status = trim($key["e_status"] ?? '');

                        $is_problem = ($status != '');

                        if ($is_problem) {
                            $ada_masalah = true;
                        }
                    ?>
                        <tr class="<?= $is_problem ? 'row-problem' : ''; ?>">
                            <td class="text-center">
                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                            </td>
                            <td><?= $key["i_product_base"]; ?></td>
                            <td><?= $key["e_product_basename"] . ' - ' . $key["e_color_name"] . ' ' . $key['e_size_remark'] ?></td>
                            <td><?= $key["e_class_name"]; ?></td>
                            <td class="text-right"><?= number_format($key["v_harga"]); ?></td>
                            <td class="text-right"><?= $key["n_rata2"]; ?></td>
                            <td class="text-right"><?= $key["n_quantity"]; ?></td>
                            <td><?= $key["e_remark"]; ?></td>
                            <td>
                                <?php if ($is_problem) { ?>

                                    <span class="remark-problem">
                                        <i class="fa fa-exclamation-triangle icon-problem"></i>
                                        <?= htmlspecialchars($status); ?>
                                    </span>

                                <?php } ?>
                            </td>
                        </tr>
                    <?php }
                    ?>
                    <input style="width:50px" type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="6">TOTAL</th>
                        <th class="text-right"><?= number_format($tot); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.floatThead.min.js"></script>
<script>
    $(document).ready(function() {
        var $table = $('table.tableFixHead');
        $table.floatThead({
            responsiveContainer: function($table) {
                return $table.closest('.table-responsive');
            }
        });

        $('.select2').select2();
        // $("#class").change(function(event) {
        //     $("#submit").click();
        // });
    });
</script>
