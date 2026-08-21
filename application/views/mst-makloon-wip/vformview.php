<?php
$is_readonly = ($data->id_product_price_makloon != null) ? 'readonly' : '';
?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <label class="col-md-3">Harga</label>
                        <div class="col-sm-3">
                            <input type="text" name="d_berlaku" id="d_berlaku" class="form-control input-sm" readonly value="<?= date('d-m-Y', strtotime($data->d_berlaku)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_supplier_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_type_makloon_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_type_makloon_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_price" id="v_price" class="form-control input-sm" required="" value="<?= number_format($data->v_price, 2, ".", ",") ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Produk</label>
                        <label class="col-md-6">Nama Produk</label>
                        <label class="col-md-3">Warna</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_product_base" id="i_product_base" class="form-control input-sm" required="" value="<?= $data->i_product_base; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="e_product_basename" id="e_product_basename" class="form-control input-sm" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_color_name" id="e_color_name" class="form-control input-sm" required="" value="<?= $data->e_color_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Size</label>
                        <label class="col-md-3">Satuan</label>
                        <label class="col-md-3">Tanggal Akhir</label>
                        <label class="col-md-3">Kode Produk Supplier</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_size" id="i_size" class="form-control input-sm" required="" value="<?= $data->i_size; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_satuan_name" id="e_satuan_name" class="form-control input-sm" required="" value="<?= $data->e_satuan_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <?php $d_akhir = '-';
                            if ($data->d_akhir != null && $data->d_akhir != '') {
                                $d_akhir = date('d-m-Y', strtotime($data->d_akhir));
                            }
                            ?>
                            <input type="text" name="d_akhir" id="d_akhir" class="form-control input-sm" required="" value="<?= $d_akhir ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_product_supplier" id="i_product_supplier" class="form-control input-sm" value="<?= $data->i_product_supplier; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <?php if ($is_readonly == 'readonly') { ?>
                        <div class="col-md-6">
                            <div class="form-group">
                                <span style="color: #8B0000"><b>NOTE :</b></span><br>
                                <span style="color: #8B0000">* <?= $data->e_remark ?></span><br>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
            showCalendar('.date');
        });
    </script>