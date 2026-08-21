<style>
    .bold {
        font-weight: bold;
    }
</style>
<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Jenis Barang Keluar</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->i_bagian; ?>">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <input type="hidden" id="id_company" name="id_company" value="<?= $this->id_company ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="ibonkold" id="ibonkold" value="<?= $data->i_keluar_qc; ?>">
                                <input type="text" name="ibonk" id="dokumenbon" readonly="" autocomplete="off" placeholder="<?= $number; ?>" class="form-control input-sm" value="<?= $data->i_keluar_qc; ?>" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <?php /*<span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>*/ ?>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="dbonk" name="dbonk" data-value="<?= $data->d_keluar_qc ?>" class="form-control input-sm date" required="" readonly value="<?= $data->d_keluar_qc; ?>" onchange="number()">
                        </div>
                        <?php /*
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2">
                                <?php if ($tujuan) {
                                    foreach ($tujuan as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_tujuan) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        */ ?>
                        <div class="col-sm-3">
                            <select name="ijenis" id="ijenis" class="form-control select2" data-placeholder="Select Jenis Barang" required>
                                <option value="<?= $data->id_jenis_barang_keluar; ?>"><?= $data->e_jenis_name; ?></option>
                                <!--  <?php if ($jenisbarang) {
                                            foreach ($jenisbarang as $row) : ?>
                                        <option value="<?= $row->id; ?>" <?php if ($row->id == $data->id_jenis_barang_keluar) { ?> selected <?php } ?>>
                                            <?= $row->e_jenis_name; ?>
                                        </option>
                                <?php endforeach;
                                        } ?> -->
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tujuan</label>
                        <label class="col-md-3">Makloon</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-3">
                            <select name="itujuan" id="itujuan" class="form-control select2" onchange="number();">
                                <?php /*
                                <?php if ($tujuan) {
                                    $group = "";
                                    foreach ($tujuan as $row) : ?>
                                        <?php if ($group != $row->name) { ?>
                                            <optgroup label="<?= strtoupper(str_replace(".", "", $row->name)); ?>">
                                            <?php }
                                        $group = $row->name;
                                            ?>
                                            <?php $selected = '';
                                            if (($row->i_bagian == $data->i_tujuan) and ($row->id_company == $data->id_company_tujuan)) {
                                                $selected = 'selected';
                                            }
                                            ?>
                                            <option value="<?= "$row->id_company|$row->i_bagian"; ?>" <?= $selected ?>>
                                                <?= $row->e_bagian_name . ' ('. $row->short . ')'; ?>
                                            </option>
                                    <?php endforeach;
                                } ?>
                                            </optgroup>
                                */ ?>
                                <option value="<?= $data->id_company_tujuan . '|' . $data->i_tujuan ?>" selected><?= $data->e_bagian_name_tujuan . ' (' . $data->i_tujuan_short . ')' ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <?php $is_disabled = (@$data->id_type_makloon != null) ? '' : 'disabled'; ?>
                            <select name="id_type_makloon" id="id_type_makloon" class="form-control select2" <?= $is_disabled ?>>
                                <option value="<?= @$data->id_type_makloon ?>" selected><?= @$data->e_type_makloon_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea id="eremark" name="eremark" placeholder="Isi Keterangan Jika Ada!!!" class="form-control"><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>

                    <?php /** testing rfid support  */ ?>
                    <?php if ($is_rfid) { ?>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-sm btn-block mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-sm btn-block mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } ?>

                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-sm btn-block mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-sm btn-block mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="send-rfid" class="btn btn-warning btn-sm btn-block mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send (RFID)</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-sm btn-block mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                            <?php } elseif ($data->i_status == '2' || $data->i_status == '15') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-sm btn-block mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>

                    <?php } else { ?>

                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="submit" id="submit" class="btn btn-success btn-sm btn-block mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                            <?php } ?>
                            <?php if ($data->i_status == '2') { ?>
                                <div class="col d-none">
                                    <button type="button" id="addrow" class="btn btn-info btn-sm btn-block mr-2" hidden="true"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } else { ?>
                                <div class="col">
                                    <button type="button" id="addrow" class="btn btn-info btn-sm btn-block mr-2"><i class="fa fa-plus mr-2"></i>Item</button>
                                </div>
                            <?php } ?>
                            <div class="col">
                                <button type="button" class="btn btn-inverse btn-sm btn-block mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <?php if ($data->i_status == '1' || $data->i_status == '17') { ?>
                                <div class="col">
                                    <button type="button" id="send" class="btn btn-primary btn-sm btn-block mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col">
                                    <button type="button" id="hapus" class="btn btn-danger btn-sm btn-block mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col">
                                    <button type="button" id="cancel" class="btn btn-primary btn-sm btn-block mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-11">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <?php /*
            <div class="col-sm-1" style="text-align: right;">
                <?= $doc; ?>
            </div>
            */ ?>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 3%;">No</th>
                                <th style="width: 10%;">Kode Barang</th>
                                <th style="width: 37%;">Nama Barang Jadi</th>
                                <th style="width: 8%;">Warna</th>
                                <th style="width: 8%;">Size</th>
                                <th class="text-right" style="width: 8%;">Quantity</th>
                                <th colspan="2" style="width: 25%;">Keterangan</th>
                                <th style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $j = 0;
                            $k = 1;
                            $counter = 0;
                            $group = "";
                            $group2 = "";
                            if ($detail) {
                                foreach ($detail as $row) {
                                    if ($data->id_jenis_barang_keluar == '1') {
                                        $saldo_akhir = $row->saldo_akhir;
                                    } else {
                                        $saldo_akhir = $row->saldo_akhir_repair;
                                    }
                                    if ($group != $row->id_product) {
                                        $counter++;
                                        $j = 0; ?>

                                        <tr class='no tr<?= $counter; ?>'>
                                            <td class="text-center">
                                                <spanx id="snum<?= $counter; ?>"><?= $counter; ?></spanx>
                                            </td>
                                            <td>
                                                <input value="<?= $row->id_product; ?>" type="hidden" readonly id="idproduct<?= $counter; ?>" class="form-control" name="idproduct<?= $counter; ?>">
                                                <input value="<?= $row->id_marker; ?>" type="hidden" readonly id="idmarker<?= $counter; ?>" class="form-control" name="idmarker<?= $counter; ?>">
                                                <input value="<?= $row->i_product_base; ?>" type="text" readonly id="iproduct<?= $counter; ?>" class="form-control input-sm" name="iproduct<?= $counter; ?>">
                                            </td>
                                            <td>
                                                <select type="text" data-placeholder="Pilih Barang" id="eproduct<?= $counter; ?>" class="form-control select2_product" name="eproduct<?= $counter; ?>" onchange="getproduct(<?= $counter; ?>);">
                                                    <option value="<?= $row->id_product; ?>"><?= $row->e_product_basename; ?></option>
                                                </select>
                                                <select type="text" data-placeholder="Pilih Marker" id="emarker<?= $counter; ?>" class="form-control select2_marker" name="emarker<?= $counter; ?>" onchange="getproduct(<?= $counter; ?>);">
                                                    <option value="<?= $row->id_marker; ?>"><?= $row->e_marker_name; ?></option>
                                                </select>
                                                <input type="hidden" id="stok<?= $counter; ?>" name="stok<?= $counter; ?>" value="<?= ($row->is_product_bundling == 't') ? '999999' : $saldo_akhir; ?>">
                                            </td>
                                            <td><input type="hidden" value="<?= $row->id_color; ?>" id="idcolorproduct<?= $counter; ?>" name="idcolorproduct<?= $counter; ?>"><input type="text" value="<?= $row->e_color_name; ?>" readonly id="ecolorproduct<?= $counter; ?>" class="form-control input-sm" name="ecolorproduct<?= $counter; ?>"></td>
                                            <td><input type="text" value="<?= $row->e_size_remark ?>" readonly id="e_size_remark<?= $counter; ?>" class="form-control input-sm" name="e_size_remark<?= $counter; ?>"></td>
                                            <td><input type="number" min="1" autocomplete="off" value="<?= $row->n_quantity_product; ?>" id="nquantity<?= $counter; ?>" inputmode="numeric" class="form-control integer-only input-sm text-right inputitem  <?= ($row->is_product_bundling == 't') ? "bundling$counter" : '' ?>" name="nquantity<?= $counter; ?>" onblur="if(this.value=='' ){this.value='0' ;}" onfocus="if(this.value=='0' ){this.value='' ;}" onkeyup="angkahungkul(this);validasi(<?= $counter; ?>);berhitung(<?= $counter; ?>);berhitung2(<?= $counter; ?>); validasiMaterialPacking(); validasiTotalStockProduk(false); validasiTotalStockMaterial(false);"></td>
                                            <td colspan="2"><input value="<?= $row->e_remark; ?>" type="text" id="edesc<?= $counter; ?>" class="form-control input-sm" placeholder="Keterangan..." name="edesc<?= $counter; ?>"></td>
                                            <td class="text-center"><button data-urut="<?= $counter ?>" type="button" onclick="tambah_material(<?= $counter ?>);" title="Tambah List" class="btn btn-sm btn-circle btn-info" id="id_bundling<?= $counter; ?>" style="<?= ($row->is_product_bundling == 't') ? 'display:none' : '' ?>"><i data-urut="<?= $counter ?>" id="addlist<?= $counter ?>" class="fa fa-plus-circle fa-lg" aria-hidden="true"></i></button><button type="button" data-i="<?= $counter; ?>" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                        </tr>
                                        <?php
                                        // if ($group2 != $row->id_keluar_qc_item) {
                                        ?>
                                        <tr class="table-active tr_second<?= $counter; ?>">
                                            <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
                                            <td colspan="8"><b>Bundling Produk</b></td>
                                        </tr>
                                        <?php /* $o = 1; */ foreach ($bundling as $b) {
                                            if ($b->id_keluar_qc_item == $row->id) {
                                        ?>
                                                <tr class="no_bundling tr_bundling<?= $counter ?>">
                                                    <td class="text-center">
                                                        <i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i>
                                                    </td>
                                                    <td colspan="4">
                                                        <select type="text" data-placeholder="Pilih Barang" id="eproduct_bundle<?= $counter ?><?= $k; ?>" class="form-control" name="eproduct_bundle<?= $counter ?><?= $k; ?>">
                                                            <option value="<?= $b->id_product ?>"><?= $b->e_product_basename ?></option>
                                                        </select>
                                                    </td>
                                                    <td class="d-flex justify-content-between">
                                                        <input type="text" id="n_qty_bundle_<?= $counter ?>_<?= $k; ?>" class="form-control text-right input-sm qty_bundle<?= $counter ?>" <?= ($row->is_product_bundling == 't') ? 'readonly' : '' ?> name="n_qty_bundle<?= $counter ?><?= $k; ?>" value="<?= $b->n_quantity_bundling ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);validasi(<?= $counter ?>);berhitung(<?= $counter ?>); validasiTotalStockProduk(false); validasiTotalStockMaterial(false);">
                                                    </td>
                                                    <td colspan="2">
                                                        <?= $b->e_remark; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="hidden" name="n_qty_bundle_master<?= $counter ?><?= $k; ?>" class="qty_bundle_master<?= $counter ?>" id="n_qty_bundle_master_<?= $counter ?>_<?= $k; ?>" value="<?= $b->n_qty_bundling_master ?>">
                                                        <input type="hidden" name="n_qty_stock_penyusun<?= $counter ?><?= $k; ?>" class="n_qty_stock_penyusun<?= $counter ?>" id="n_qty_stock_penyusun_<?= $counter ?>_<?= $k; ?>" value="<?= $b->n_qty_stock_penyusun; ?>">
                                                        <?php if ($row->is_product_bundling != 't') { ?>
                                                            <button type="button" title="Delete" data-b="<?= $counter ?>" class="ibtnDelBundling btn-sm btn btn-circle btn-warning"><i class="fa fa-lg fa-minus-circle" aria-hidden="true"></i></button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                        <?php
                                                $k++;
                                            } /* $o++; */
                                        } ?>
                                        <?php // }
                                        //$group = $row->id_keluar_qc_item;
                                        ?>
                                        <tr class="th<?= $counter; ?> bold">
                                            <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                            <td>Kode Material</td>
                                            <td colspan="2">Nama Material</td>
                                            <td>Satuan</td>
                                            <td class="text-right">Kebutuhan<br>Per PCs</td>
                                            <td class="text-right">Stock Acc<br>Packing</td>
                                            <td class="text-right">Kebutuhan<br>Material</td>
                                            <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                                        </tr>
                                    <?php }
                                    $group = $row->id_product;
                                    ?>
                                    <?php if (strlen($row->i_material) > 0) { ?>
                                        <tr class="td<?= $counter; ?>">
                                            <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                            <td><?= $row->i_material; ?></td>
                                            <td colspan="2"><?= $row->e_material_name; ?></td>
                                            <td><?= $row->e_satuan_name; ?></td>
                                            <td class="text-right">
                                                <span id="n_kebutuhan_perpcs<?= $counter; ?>_<?= $j ?>">
                                                    <?= formatRoundOrInt($row->n_kebutuhan) ?>
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <span id="n_stock_material<?= $counter ?>_<?= $j ?>">
                                                    <?= formatRoundOrInt($row->n_saldo_akhir) ?>
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <span class="reset_<?= $counter; ?>" id="n_kebutuhan_material<?= $counter; ?>_<?= $j ?>">
                                                    <?= formatRoundOrInt($row->n_kebutuhan_material) ?>
                                                </span>
                                            </td>
                                            <td class="text-center"><i class="fa <?= ($row->n_saldo_akhir > 0) ? 'fa-thumbs-o-up fa-lg text-success' : 'fa-thumbs-o-down fa-lg text-danger'; ?>" aria-hidden="true"></i></td>
                                        </tr>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="9" class="table-danger text-center"><b>Tidak Ada Acc</b></td>
                                        </tr>
                                    <?php } ?>
                            <?php $j++;
                                }
                            } ?>
                            <input type="hidden" name="jml" id="jml" value="<?= $counter; ?>">
                            <input type="hidden" name="jml_item" id="jml_item" value="<?= $k; ?>">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    let stockMaterial = new StockMaterial();

    $(document).ready(function() {
        // $('#dokumenbon').mask('SSS-0000-0000S');
        for (let i = 1; i <= parseInt($('#jml').val()); i++) {
            $(`#eproduct${i}`).select2({
                placeholder: 'Cari Berdasarkan Nama / Kode',
                allowClear: true,
                width: "70%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $('#emarker' + i).select2({
                placeholder: 'Cari Nama Marker',
                allowClear: true,
                type: 'POST',
                width: "30%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/marker/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            id_product_wip: $('#eproduct' + i).val()
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
        }
        for (let a = 1; a <= parseInt($('#jml').val()); a++) {
            for (let i = 1; i <= parseInt($('#jml_item').val()); i++) {
                $(`#eproduct_bundle${a}${i}`).select2({
                    placeholder: 'Cari Berdasarkan Nama / Kode',
                    allowClear: true,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });
            }
        }
        $('#itujuan').select2();
        // $('.select2_product').select2({
        //     width: '70%',
        // });
        $('.select2_marker').select2({
            width: '30%',
        });
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        $('#ibagian').select2({
            placeholder: 'Pilih Bagian',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#xbagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });

        // $('#itujuan').change(function(event) {
        //     $('#ijenis').html('');
        //     $('#ijenis').val('');
        //     resetTable();
        // });

        $('#id_type_makloon').select2({
            allowClear: false,
            width: "100%",
            placeholder: " Pilih Jenis Makloon ",
            minimumResultsForSearch: '15',
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_id_type_makloon_by_bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_bagian: $('#ibagian').val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#itujuan')
            /*. select2({
                        placeholder: 'Pilih Gudang',
                        width: '100%',
                        allowClear: true,
                        ajax: {
                            url: '<?= base_url($folder . '/cform/get_list_tujuan_jasa'); ?>',
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                var query = {
                                    q: params.term,
                                    'ijenis': $('#ijenis').val()
                                }
                                return query;
                            },
                            processResults: function(result) {
                                const data = mergeLabel(result);
                                return {
                                    results: data
                                };
                            },
                            cache: false
                        }
                    }) */
            .change(function(event) {
                resetTable();
                toggleIdTypeMakloon();
            });

        function toggleIdTypeMakloon() {
            const idCompany = $('#id_company').val();

            let iTujuan = $('#itujuan').val();
            iTujuanCompany = iTujuan.split('|')[0];

            $('#id_type_makloon').val('').trigger('change');
            $('#id_type_makloon').attr('disabled', 'disabled');
            if (parseFloat(idCompany) != parseFloat(iTujuanCompany)) {
                $('#id_type_makloon').attr('disabled', false);
            }
        }

        // $('#ijenis').select2({
        //     placeholder: 'Pilih Jenis Barang',
        //     width: '100%',
        //     allowClear: true,
        //     ajax: {
        //         url: '<?= base_url($folder . '/cform/jenis_barang'); ?>',
        //         dataType: 'json',
        //         delay: 250,
        //         data: function(params) {
        //             var query = {
        //                 q: params.term,
        //                 'itujuan': $('#itujuan').val()
        //             }
        //             return query;
        //         },
        //         processResults: function(data) {
        //             return {
        //                 results: data
        //             };
        //         },
        //         cache: false
        //     }
        // }).change(function(event) {
        //     /* for (let index = 1; index <= parseInt($('#jml').val()); index++) {
        //         getstok(index);
        //     } */
        //     resetTable();
        // });

        $('#ijenis').select2({
            placeholder: 'Pilih Jenis Barang',
            width: '100%',
            allowClear: false,
            minimumResultsForSearch: -1
        }).on('change', function() {
            $('#itujuan').html('');
            $('#itujuan').val('');
            resetTable();
        })

        /* $('#ijenis').change(function(event) {
            for (let index = 1; index <= parseInt($('#jml').val()); index++) {
                getstok(index);
            }
        }); */

        var jmls = $('#jml').val();
        for (s = 1; s <= jmls; s++) {
            let el_bundling = $(`.tr_bundling${s}`).length;
            if (el_bundling == 0) {
                getstok(s);
            }
        }

        $(document).on('wheel', 'input[type=number]', function() {
            $(this).blur();
        });

        $(document).on('input', '.integer-only', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        $(document).on('focus', '.integer-only', function() {
            if (this.value === '0') {
                this.value = '';
            }
        });

        $(document).on('blur', '.integer-only', function() {
            if (this.value === '') {
                this.value = '0';
            }
        });
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function resetTable() {
        $('#tabledatax tbody tr:not(:first)').remove();
    }

    $("#dokumenbon").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#dokumenbon').val() != $('#ibonkold').val())) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#dokumenbon").attr("readonly", false);
        } else {
            $("#dokumenbon").attr("readonly", true);
            $("#ada").attr("hidden", true);
            $("#dokumenbon").val($("#ibonkold").val());
            /*number();*/
        }
    });

    function number() {
        // jika tanggal edit masih dibulan yg sama maka kembalikan nilai awal
        let oldDate = $('#dbonk').data('value');
        let newDate = $('#dbonk').val();

        // Convert to Date objects
        let date1 = new Date(oldDate.split('-').reverse().join('-'));
        let date2 = new Date(newDate.split('-').reverse().join('-'));

        // Check if they are in the same month and year
        let sameMonth = date1.getFullYear() === date2.getFullYear() && date1.getMonth() === date2.getMonth();
        if (sameMonth) {
            $('#dokumenbon').val($('#ibonkold').val());
            return false;
        }

        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dbonk').val(),
                'ibagian': $('#ibagian').val(),
                'itujuan': $('#itujuan').val()
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#dokumenbon').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function tambah_material(i) {
        var ii = parseInt($('#jml_item').val()) + 1;
        var col = "";
        $('#jml_item').val(ii);
        var newRow = $("<tr class='no_bundling tr_bundling" + i + "'>");
        col += `
        <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
        <td colspan="4">
            <select type="text" data-placeholder="Pilih Barang" id="eproduct_bundle${i}${ii}" class="form-control" name="eproduct_bundle${i}${ii}"><option value=""></option></select>
        </td>
        <td><input type="text" id="n_qty_bundle_${i}_${ii}" class="form-control text-right input-sm" name="n_qty_bundle${i}${ii}" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeyup="angkahungkul(this);validasi(${i});berhitung(${i}); validasiTotalStockProduk(false); validasiTotalStockMaterial(false);"></td>
        <td colspan="2"></td>
        <td class="text-center"><button type="button" title="Delete" data-b = "${i}" class="ibtnDelBundling btn-sm btn btn-circle btn-warning"><i class="fa fa-lg fa-minus-circle" aria-hidden="true"></td>
        `;
        newRow.append(col);
        $(newRow).insertAfter("#tabledatax tbody .tr_second" + i);

        $(`#eproduct_bundle${i}${ii}`).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            templateSelection: formatSelection,
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
        // $(`<tr class="table-active tr_second${i}">
        //         <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
        //         <td colspan="6"><b>Bundling Produk</b></td>
        //         <td class="text-center"><button type="button" data-i = "${i}" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
        //     </tr>
        //     `).insertAfter("#tabledatax .tr" + i);
    }

    function restart() {
        var obj = $('#tabledatax tbody tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#send-rfid').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '15', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
        $("#send-rfid").attr("disabled", false);

        $("#main").block({
            message: '<img src="assets/images/loading.gif" alt="" /><h1>Please Waiting...</h1>',
            css: {
                border: "none",
                background: "none",
            },
        });
    }); */

    $("#myform").bind('ajax:complete', function() {
        $("#main").unblock();
    });

    /**
     * PERBAIKAN BUG (sama seperti versi lain):
     * "counter"/"counterx" sebelumnya dipakai dobel — generator ID unik row
     * SEKALIGUS jumlah item. Saat item pertama/tengah dihapus, counter
     * di-decrement padahal ID row yang tersisa tidak berubah posisi,
     * sehingga row baru bisa dibuat dengan ID yang sudah dipakai row lama
     * (duplicate ID di DOM).
     *
     * idCounter di bawah ini HANYA untuk generate ID unik dan TIDAK PERNAH
     * di-decrement walau ada row yang dihapus.
     */
    let idCounter = parseInt($('#jml').val()) || 0;

    $("#addrow").on("click", function() {
        $("#tabledatax").attr("hidden", false);
        count = $('#tabledatax tbody .no').length + 1;

        // PERBAIKAN: cek baris yang belum diisi berdasarkan elemen yang ada
        // di DOM (idproduct + idmarker), bukan mengintip row "sebelumnya"
        // lewat counterx yang rawan salah setelah ada penghapusan row.
        let ada = false;
        $(`#tabledatax tbody .no`).each(function() {
            let idproduct = $(this).find('td>input[id*="idproduct"]').val();
            let idmarker = $(this).find('td>input[id*="idmarker"]').val();
            if (idproduct.length == 0 || idmarker.length == 0) {
                swal('Isi dulu yang masih kosong!!');
                ada = true;
            }
        });

        if (ada) {
            return false;
        }

        // ID unik baru, tidak pernah diturunkan walau ada row yang dihapus
        idCounter++;
        $('#jml').val(idCounter);
        var newRow = $("<tr class='no tr" + idCounter + "'>");
        var cols = "";

        cols += '<td class="text-center"><spanx id="snum' + idCounter + '">' + count + '</spanx></td>';
        cols += '<td><input type="hidden" readonly id="idproduct' + idCounter + '" class="form-control" name="idproduct' + idCounter + '"><input type="hidden" readonly id="idmarker' + idCounter + '" class="form-control" name="idmarker' + idCounter + '"><input type="text" readonly id="iproduct' + idCounter + '" class="form-control input-sm" name="iproduct' + idCounter + '"></td>';
        cols += '<td><select type="text" data-placeholder="Pilih Barang" id="eproduct' + idCounter + '" class="form-control" name="eproduct' + idCounter + '" onchange="getproduct(' + idCounter + ');"><option value=""></option></select> <select type="text" data-placeholder="Pilih Marker" id="emarker' + idCounter + '" class="form-control" name="emarker' + idCounter + '" onchange="getproduct(' + idCounter + ');"><option value=""></option></select><input type="hidden" id="stok' + idCounter + '" name="stok' + idCounter + '"></td>';
        cols += '<td><input type="hidden" id="idcolorproduct' + idCounter + '" name="idcolorproduct' + idCounter + '"><input type="text" readonly id="ecolorproduct' + idCounter + '" class="form-control input-sm" name="ecolorproduct' + idCounter + '"></td>';
        cols += '<td><input type="text" readonly id="e_size_remark' + idCounter + '" class="form-control input-sm" name="e_size_remark' + idCounter + '"></td>';
        cols += '<td><input type="text" id="nquantity' + idCounter + '" class="form-control input-sm text-right inputitem" name="nquantity' + idCounter + '" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeyup="angkahungkul(this);validasi(' + idCounter + ');berhitung(' + idCounter + ');berhitung2(' + idCounter + '); validasiMaterialPacking(); validasiTotalStockProduk(false); validasiTotalStockMaterial(false);"></td>';
        cols += '<td colspan="2"><input type="text" id="edesc' + idCounter + '" class="form-control input-sm" placeholder="Keterangan..." name="edesc' + idCounter + '"></td>';
        cols += '<td class="text-center"><button data-urut="' + idCounter + '" type="button" onclick="tambah_material(' + idCounter + ');" title="Tambah List" class="btn btn-sm btn-circle btn-info" id="id_bundling' + idCounter + '"><i data-urut="' + idCounter + '" id="addlist' + idCounter + '"  class="fa fa-plus-circle fa-lg" aria-hidden="true"></i></button><button type="button" data-i = "' + idCounter + '" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';

        newRow.append(cols);
        $("#tabledatax tbody").prepend(newRow);
        var newRow1 = $(
            `<tr class="table-active tr_second${idCounter}">
                <td class="text-center"><i class="fa fa-hashtag fa-lg"></i></a></td>
                <td colspan="8"><b>Bundling Produk</b></td>
            </tr>`);
        $(newRow1).insertAfter(`#tabledatax tbody .tr${idCounter}`);
        // $("#tabledatax").append(newRow);
        restart();

        $('#eproduct' + idCounter).select2({
            placeholder: 'Cari Berdasarkan Nama / Kode',
            width: "70%",
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#emarker' + idCounter).select2({
            placeholder: 'Cari Nama Marker',
            allowClear: true,
            type: 'POST',
            width: "30%",
            ajax: {
                url: '<?= base_url($folder . '/cform/marker/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_product_wip: $('#eproduct' + idCounter).val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $(document).on('wheel', 'input[type=number]', function() {
            $(this).blur();
        });

        $(document).on('input', '.integer-only', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        $(document).on('focus', '.integer-only', function() {
            if (this.value === '0') {
                this.value = '';
            }
        });

        $(document).on('blur', '.integer-only', function() {
            if (this.value === '') {
                this.value = '0';
            }
        });
    });

    function formatSelection(val) {
        return val.name;
    }

    function getproduct(id) {
        ada = false;
        var a = $('#eproduct' + id).val();
        var b = $('#emarker' + id).val();
        var x = $('#jml').val();
        if (a.length > 0 && b.length > 0) {
            // PERBAIKAN: cek duplikat kode barang berdasarkan elemen yang
            // benar-benar ada di DOM (bukan loop angka 1..x yang bisa
            // menyentuh ID yang sudah dihapus / melewatkan ID yang masih ada)
            $('#tabledatax tbody tr.no select[id^="eproduct"]').not('[id*="bundle"]').each(function() {
                let thisId = $(this).attr('id').replace('eproduct', '');
                if (thisId != id && $(this).val() == a) {
                    swal("Kode Barang sudah ada !!!!!");
                    ada = true;
                    return false; // break .each
                }
            });

            if (!ada) {
                var eproduct = $('#eproduct' + id).val();
                var emarker = $('#emarker' + id).val();
                $.ajax({
                    type: "post",
                    data: {
                        'eproduct': eproduct,
                        'emarker': emarker
                    },
                    url: '<?= base_url($folder . '/cform/getproduct'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $('#idproduct' + id).val(data['data'][0]['id_product']);
                        $('#idmarker' + id).val(emarker);
                        $('#iproduct' + id).val(data['data'][0]['i_product_base']);
                        $('#idcolorproduct' + id).val(data['data'][0]['id_color']);
                        $('#ecolorproduct' + id).val(data['data'][0]['e_color_name']);
                        $('#e_size_remark' + id).val(data['data'][0]['e_size_remark']);
                        $('#nquantity' + id).val(0);
                        $('#nquantity' + id).focus();

                        let id_jenis_barang_keluar = $('#ijenis').val();
                        let n_quantity_stock_penyusun = 0;

                        if (data['detail_bundling'].length > 0) {
                            hapus_tr_bundling(id);
                            $('#id_bundling' + id).hide();
                            console.log($('#stok' + id));
                            $('#stok' + id).val('999999');
                            $('#nquantity' + id).addClass('bundling' + id);
                            let bundling_element = '';
                            data['detail_bundling'].map(d => {
                                if (id_jenis_barang_keluar != '2') {
                                    n_quantity_stock_penyusun = d.n_qty_stock_penyusun;
                                } else {
                                    n_quantity_stock_penyusun = d.n_qty_stock_penyusun_repair;
                                }
                                let ii = parseInt($('#jml_item').val()) + 1;
                                $('#jml_item').val(ii);
                                $(`
                                <tr class='no_bundling tr_bundling${id}'>
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-success" aria-hidden="true"></i></td>
                                    <td colspan="4">
                                        <select type="text" data-placeholder="Pilih Barang" id="eproduct_bundle${id}${ii}" class="form-control" name="eproduct_bundle${id}${ii}">
                                            <option value="${d.id_product}" selected>${d.i_product_base} - ${d.e_product_basename} - ${d.e_color_name} ${d.e_size_remark}</option>
                                        </select>
                                    </td>
                                    <td><input type="text" id="n_qty_bundle_${id}_${ii}" class="form-control text-right input-sm qty_bundle${id}" name="n_qty_bundle${id}${ii}" readonly value="${d.n_qty}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' onkeyup="angkahungkul(this);validasi(${id});berhitung(${id})"></td>
                                    <td colspan="3">
                                        <input type="hidden" name="n_qty_bundle_master${id}${ii}" class="qty_bundle_master${id}" id="n_qty_bundle_master_${id}_${ii}" value="${d.n_qty}">
                                        <input type="hidden" name="n_qty_stock_penyusun${id}${ii}" class="n_qty_stock_penyusun${id}" id="n_qty_stock_penyusun_${id}_${ii}" value="${n_quantity_stock_penyusun}">
                                    </td>
                                </tr>
                                `).insertAfter("#tabledatax tbody .tr_second" + id);
                                $(`#eproduct_bundle${id}${ii}`).select2({
                                    placeholder: 'Cari Berdasarkan Nama / Kode',
                                    allowClear: true,
                                    width: "100%",
                                    ajax: {
                                        url: '<?= base_url($folder . '/cform/dataproduct'); ?>',
                                        dataType: 'json',
                                        delay: 250,
                                        processResults: function(data) {
                                            return {
                                                results: data
                                            };
                                        },
                                        cache: true
                                    }
                                })
                            })
                        } else {
                            hapus_tr_bundling(id);
                            getstok(id);
                            $('#id_bundling' + id).show();
                            $('#nquantity' + id).removeClass('bundling' + id);
                        }

                        if (data['detail'].length > 0) {
                            hapus_tr(id);
                            $(`
                            <tr class="th${id} bold">
                                <td class="text-center"><i class="fa fa-hashtag fa-lg" aria-hidden="true"></i></td>
                                <td>Kode Material</td>
                                <td colspan="2">Nama Material</td>
                                <td>Satuan</td>
                                <td class="text-right">Kebutuhan<br>Per PCs</td>
                                <td class="text-right">Stock Acc<br>Packing</td>
                                <td class="text-right">Kebutuhan<br>Material</td>
                                <td class="text-center"><i class="fa fa-list-ul fa-lg" aria-hidden="true"></i></td>
                            </tr>
                            `).insertAfter(($("#tabledatax tbody .tr_bundling" + id).length > 0) ? "#tabledatax tbody .tr_bundling" + id + ":last" : "#tabledatax tbody .tr_second" + id);
                            /* "#tabledatax .tr" + id */
                            for (let j = 0; j < data['detail'].length; j++) {
                                var newRow = $(`<tr class="td${id}">`);
                                var cols = "";
                                cols += `
                                    <td class="text-center"><i class="fa fa-check-circle-o fa-lg text-info" aria-hidden="true"></i></td>
                                    <td>${data['detail'][j]['i_material']}</td>
                                    <td colspan="2">${data['detail'][j]['e_material_name']}</td>
                                    <td>${data['detail'][j]['e_satuan_name']}</td>
                                    <td class="text-right"><span id="n_kebutuhan_perpcs${id}_${j}">${data['detail'][j]['n_kebutuhan']}</span></td>
                                    <td class="text-right"><span id="n_stock_material${id}_${j}">${data['detail'][j]['n_stock']}</span></td>
                                    <td class="text-right"><span class="reset_${id}" id="n_kebutuhan_material${id}_${j}">0</span></td>
                                    <td class="text-center"><i class="fa ${(data['detail'][j]['n_stock']) > 0 ? 'fa-thumbs-o-up fa-lg text-success' : 'fa-thumbs-o-down fa-lg text-danger'}" aria-hidden="true"></i></td>
                                `;
                                newRow.append(cols);
                                $(newRow).insertAfter("#tabledatax tbody .th" + id);
                                // $("#tabledatax").append(newRow);
                            }
                        } else {
                            hapus_tr(id);
                        }
                    },
                    error: function() {
                        swal('Error :)');
                    }
                });
            } else {
                $('#idproduct' + id).html('');
                $('#iproduct' + id).html('');
                $('#eproduct' + id).html('');
                $('#idcolorproduct' + id).html('');
                $('#ecolorproduct' + id).html('');
                $('#e_size_remark' + id).html('');
                $('#idproduct' + id).val('');
                $('#iproduct' + id).val('');
                $('#eproduct' + id).val('');
                $('#idcolorproduct' + id).val('');
                $('#ecolorproduct' + id).val('');
            }
        }
    }

    function getstok(id) {
        console.log(id);
        var idproduct = $('#eproduct' + id).val();
        var idmarker = $('#emarker' + id).val();

        var ibagian = $('#ibagian').val();
        if (idproduct.length > 0 && idmarker.length > 0) {
            $.ajax({
                type: "post",
                data: {
                    'idproduct': idproduct,
                    'ibagian': ibagian,
                },
                url: '<?= base_url($folder . '/cform/getstok'); ?>',
                dataType: "json",
                success: function(data) {
                    if ($('#ijenis').val() == '1' || $('#ijenis').val() == '4') {
                        $('#stok' + id).val(data.saldo_akhir);
                    } else {
                        $('#stok' + id).val(data.saldo_akhir_repair);
                    }
                    validasi(id);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        // PERBAIKAN: idCounter TIDAK diturunkan di sini. Cukup hapus baris
        // dari DOM lalu renumber kolom "No" via del().
        $(this).closest("tr").remove();
        $('#jml').val($('#tabledatax tbody .no').length); // opsional: sinkron jumlah row aktif
        del();
        let no = $(this).data('i');
        $(`.tr_second${no}`).closest("tr").remove();
        $(`.tr_bundling${no}`).closest("tr").remove();
        hapus_tr(no);
        // sync ulang total pemakaian stok setelah row dihapus
        validasiTotalStockProduk(false);
        validasiTotalStockMaterial(false);
    });

    $("#tabledatax").on("click", ".ibtnDelBundling", function(event) {
        $(this).closest("tr").remove();
        validasiTotalStockProduk(false);
        validasiTotalStockMaterial(false);
    });

    function del() {
        obj = $('#tabledatax tbody tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function hapus_tr(i) {
        $(`.th${i}`).closest("tr").remove();
        $(`.td${i}`).closest("tr").remove();
    }

    function hapus_tr_bundling(i) {
        $(`.tr_bundling${i}`).closest("tr").remove();
    }

    function berhitung2(i) {
        let is_bundling = $(`.bundling${i}`);
        if (is_bundling.length > 0) {
            let n_quantity_product = parseFloat($('#nquantity' + i).val());
            let el_quantity_bundling = $(`.qty_bundle${i}`);
            if (isNaN(n_quantity_product)) {
                n_quantity_product = 0;
            }

            el_quantity_bundling.each((index, e) => {
                let qty_bundle_master = $(`.qty_bundle_master${i}`)[index].value;
                $(e).val(qty_bundle_master * n_quantity_product);
            })
        }
    }

    function berhitung(i, f = false) {

        var n_quantity_product = parseFloat(
            formatulang($('#nquantity' + i).val())
        );

        if (
            isNaN(n_quantity_product) ||
            n_quantity_product <= 0
        ) {

            $('.reset_' + i).text(0);

            for (
                let j = 0; j < $(`#tabledatax tbody .td${i}`).length; j++
            ) {

                $(`#icon_${i}_${j}`)
                    .removeClass('fa-thumbs-o-down text-danger')
                    .addClass('fa-thumbs-o-up text-success');
            }

            return 0;
        }


        if (isNaN(n_quantity_product)) {
            n_quantity_product = 0;
        }


        var ada = 0;


        for (
            let j = 0; j < $(`#tabledatax tbody .td${i}`).length; j++
        ) {

            // =====================================================
            // KEBUTUHAN MATERIAL PER PCS
            // =====================================================

            var kebutuhanPerPcsText = $(
                '#n_kebutuhan_perpcs' + i + '_' + j
            ).text();

            var n_kebutuhan_perpcs = parseFloat(
                formatulang(kebutuhanPerPcsText)
            ) || 0;


            // =====================================================
            // STOCK MATERIAL
            // =====================================================

            var stockMaterialText = $(
                '#n_stock_material' + i + '_' + j
            ).text();

            var n_stock_material = parseFloat(
                formatulang(stockMaterialText)
            ) || 0;


            // =====================================================
            // HITUNG KEBUTUHAN MATERIAL
            // =====================================================

            let nilaiMaterial =
                n_quantity_product * n_kebutuhan_perpcs;

            nilaiMaterial = formatRoundOrInt(parseFloat(
                nilaiMaterial
            ));


            // tampilkan kebutuhan material
            $('#n_kebutuhan_material' + i + '_' + j)
                .text(nilaiMaterial);


            // ambil kembali nilai kebutuhan material
            var n_kebutuhan_material = parseFloat(
                formatulang(
                    $('#n_kebutuhan_material' + i + '_' + j).text()
                )
            ) || 0;


            // =====================================================
            // DEBUG
            // =====================================================

            console.log(
                'Product:', i,
                '| Material:', j,
                '| Qty Product:', n_quantity_product,
                '| Kebutuhan/PCS:', n_kebutuhan_perpcs,
                '| Stock:', n_stock_material,
                '| Kebutuhan:', n_kebutuhan_material
            );


            // =====================================================
            // VALIDASI STOCK
            // =====================================================

            if (
                n_kebutuhan_material > n_stock_material &&
                f == true
            ) {

                $(`#icon_${i}_${j}`)
                    .removeClass('fa-thumbs-o-up')
                    .addClass('fa-thumbs-o-down');

                ada = 1;

                break;
            }


            if (n_kebutuhan_material > n_stock_material) {

                $(`#icon_${i}_${j}`)
                    .removeClass(
                        'fa-thumbs-o-up text-success'
                    )
                    .addClass(
                        'fa-thumbs-o-down text-danger'
                    );

            } else {

                $(`#icon_${i}_${j}`)
                    .removeClass(
                        'fa-thumbs-o-down text-danger'
                    )
                    .addClass(
                        'fa-thumbs-o-up text-success'
                    );
            }
        }


        // =========================================================
        // HASIL VALIDASI
        // =========================================================

        if (ada > 0 && f == true) {

            swal(
                "Maaf :(",
                "Jumlah kebutuhan material tidak boleh melebihi stok, mohon untuk dicek kembali :)",
                "error"
            );

            $('.reset_' + i).text(0);

            $(`#nquantity${i}`).val(0);

            return ada;

        } else {

            return 0;
        }
    }

    function validasi(id) {
        var jml = document.getElementById("jml").value;
        if (id === undefined) {
            console.log('shouldnt be here');
            return false;
        } else {
            var nquantity = document.getElementById("nquantity" + id).value;
            var stok = document.getElementById("stok" + id).value;
            if (parseFloat(nquantity) > parseFloat(stok)) {
                swal('Quantity Kirim Tidak Boleh Melebihi \nSaldo akhir ' + stok);
                document.getElementById("nquantity" + id).value = 0;

            }
            if (!validasiBundling(id)) {
                return false;
            }
            if (
                nquantity == '' ||
                parseFloat(nquantity) <= 0 ||
                isNaN(parseFloat(nquantity))
            ) {
                swal('Quantity Kirim Tidak Boleh 0 atau Kosong');
                document.getElementById("nquantity" + id).value = 0;

            }
        }
    }

    /**
     * ======================================================================
     * VALIDASI BARU: TOTAL PEMAKAIAN PRODUK (BARIS UTAMA + BUNDLING)
     * ======================================================================
     * Masalah lama: produk yang sama bisa muncul sebagai baris utama
     * ("Kode Barang") DAN sebagai komponen "Bundling Produk" di baris lain.
     * Masing-masing punya sumber stok sendiri (#stok{id} vs
     * n_qty_stock_penyusun{id}{ii}) dan divalidasi terpisah, sehingga total
     * pemakaian riil bisa melebihi stok tanpa pernah terdeteksi.
     *
     * Solusi: kumpulkan qty pemakaian per id_produk dari SELURUH dokumen
     * (baris utama + semua baris bundling), baru bandingkan sekali ke stok.
     */
    function collectProductUsage() {
        let usage = {}; // id_produk -> { qty, stock, stockSet, label }

        function ensure(productId, label) {
            if (!usage[productId]) {
                usage[productId] = {
                    qty: 0,
                    stock: 0,
                    stockSet: false,
                    label: label || productId
                };
            }
            return usage[productId];
        }

        // 1. Produk di baris utama ("Kode Barang")
        $('#tabledatax tbody tr.no').each(function() {
            let selectEl = $(this).find('select[id^="eproduct"]').not('[id*="bundle"]');
            let productId = selectEl.val();
            if (!productId) return;

            let idAttr = selectEl.attr('id').replace('eproduct', '');
            let qty = parseFloat($('#nquantity' + idAttr).val()) || 0;
            let stock = parseFloat($('#stok' + idAttr).val()) || 0;
            let label = $('#iproduct' + idAttr).val() || productId;

            let u = ensure(productId, label);
            u.qty += qty;
            // stok dari baris produk utama (hasil getstok()) dianggap paling akurat
            u.stock = stock;
            u.stockSet = true;
        });

        // 2. Produk sebagai komponen "Bundling Produk" di baris manapun
        $('#tabledatax tbody tr.no_bundling').each(function() {
            let selectEl = $(this).find('select[id^="eproduct_bundle"]');
            let productId = selectEl.val();
            if (!productId) return;

            let qty = parseFloat($(this).find('input[id^="n_qty_bundle_"]').val()) || 0;
            let stock = parseFloat($(this).find('input[id^="n_qty_stock_penyusun_"]').val()) || 0;
            let label = selectEl.find('option:selected').text() || productId;

            let u = ensure(productId, label);
            u.qty += qty;
            // stok dari baris utama tetap prioritas; kalau produk ini TIDAK
            // pernah muncul sebagai baris utama, pakai stok dari bundling
            if (!u.stockSet) {
                u.stock = stock;
                u.stockSet = true;
            }
        });

        return usage;
    }

    function highlightProductRows(productId) {
        $('#tabledatax tbody tr.no').each(function() {
            let selectEl = $(this).find('select[id^="eproduct"]').not('[id*="bundle"]');
            if (selectEl.val() == productId) $(this).css('background', '#FB9678');
        });
        $('#tabledatax tbody tr.no_bundling').each(function() {
            let selectEl = $(this).find('select[id^="eproduct_bundle"]');
            if (selectEl.val() == productId) $(this).css('background', '#FB9678');
        });
    }

    /**
     * Validasi total qty produk (utama + bundling) terhadap stok.
     * showAlert=false dipakai untuk live-check saat user masih mengetik
     * (highlight saja, tanpa swal berulang-ulang).
     */
    function validasiTotalStockProduk(showAlert = true) {
        let usage = collectProductUsage();
        let isValid = true;
        let pesan = [];

        $('#tabledatax tbody tr.no, #tabledatax tbody tr.no_bundling').css('background', 'unset');

        for (let productId in usage) {
            let u = usage[productId];
            if (u.qty > u.stock) {
                isValid = false;
                pesan.push(u.label + ' : total qty ' + u.qty + ' > stok ' + u.stock);
                highlightProductRows(productId);
            }
        }

        if (!isValid && showAlert) {
            swal('Maaf', 'Total quantity produk (baris utama + bundling) melebihi stok:\n' + pesan.join('\n'), 'warning');
        }

        return isValid;
    }

    /**
     * ======================================================================
     * VALIDASI BARU: TOTAL KEBUTUHAN MATERIAL LINTAS BARIS PRODUK
     * ======================================================================
     * Masalah lama: kebutuhan material divalidasi per baris produk saja
     * (berhitung()). Kalau material yang sama (mis. IMTK0002) dibutuhkan
     * oleh 2 baris produk berbeda dalam satu dokumen, masing-masing baris
     * dicek terpisah terhadap Stock Acc Packing penuh, sehingga total
     * kebutuhan gabungan bisa melebihi stok tanpa terdeteksi.
     *
     * Solusi: kumpulkan kebutuhan per kode_material dari SEMUA baris
     * detail material (class="td{id}") di seluruh dokumen, baru
     * dibandingkan sekali ke Stock Acc Packing-nya.
     */
    function collectMaterialUsage() {
        let usage = {}; // kode_material -> { qty, stock }

        $('#tabledatax tbody tr').each(function() {

            let cls = ($(this).attr('class') || '').trim();

            // hanya baris detail material: class="td{id}"
            if (!/^td\d+$/.test(cls)) {
                return;
            }

            // Kode material
            let kodeMaterial = $(this)
                .find('td:nth-child(2)')
                .text()
                .trim();

            if (!kodeMaterial) {
                return;
            }


            // =====================================================
            // KEBUTUHAN MATERIAL
            // =====================================================

            let kebutuhanText = $(this)
                .find('span[id*="n_kebutuhan_material"]')
                .text()
                .trim();

            let kebutuhan = parseFloat(
                formatulang(kebutuhanText)
            ) || 0;


            // =====================================================
            // STOCK MATERIAL
            // =====================================================

            let stockText = $(this)
                .find('span[id*="n_stock_material"]')
                .text()
                .trim();

            let stock = parseFloat(
                formatulang(stockText)
            ) || 0;


            // =====================================================
            // DEBUG
            // =====================================================

            console.log(
                'Material:',
                kodeMaterial,
                '| Kebutuhan RAW:',
                kebutuhanText,
                '| Kebutuhan:',
                kebutuhan,
                '| Stock RAW:',
                stockText,
                '| Stock:',
                stock
            );


            // =====================================================
            // GABUNGKAN BERDASARKAN KODE MATERIAL
            // =====================================================

            if (!usage[kodeMaterial]) {

                usage[kodeMaterial] = {
                    qty: 0,
                    stock: stock
                };
            }


            // Total kebutuhan dari seluruh baris produk
            usage[kodeMaterial].qty += kebutuhan;


            // Stock Acc Packing sama untuk kode material yang sama
            usage[kodeMaterial].stock = stock;
        });

        return usage;
    }

    function highlightMaterialRows(kodeMaterial) {
        $('#tabledatax tbody tr').each(function() {
            if (/^td\d+$/.test(($(this).attr('class') || '').trim())) {
                if ($(this).find('td:nth-child(2)').text().trim() === kodeMaterial) {
                    $(this).css('background', '#FB9678');
                }
            }
        });
    }

    /**
     * Validasi total kebutuhan material (gabungan seluruh baris produk
     * dalam dokumen) terhadap Stock Acc Packing.
     */
    function validasiTotalStockMaterial(showAlert = true) {
        let usage = collectMaterialUsage();
        let isValid = true;
        let pesan = [];

        $('#tabledatax tbody tr').each(function() {
            if (/^td\d+$/.test(($(this).attr('class') || '').trim())) {
                $(this).css('background', 'unset');
            }
        });

        for (let kode in usage) {
            let u = usage[kode];

            if (u.qty > u.stock) {
                isValid = false;

                pesan.push(
                    kode +
                    ' : kebutuhan ' +
                    formatRoundOrInt(u.qty) +
                    ' > stok ' +
                    formatRoundOrInt(u.stock)
                );

                highlightMaterialRows(kode);
            }
        }

        if (!isValid && showAlert) {
            swal(
                'Maaf',
                'Total kebutuhan material (gabungan semua baris produk) melebihi stok:\n' +
                pesan.join('\n'),
                'warning'
            );
        }

        return isValid;
    }

    function konfirm() {

        // =========================================================
        // VALIDASI TUJUAN EKSTERNAL
        // =========================================================

        const idCompany = $('#id_company').val();

        let iTujuan = $('#itujuan').val();
        let iTujuanCompany = iTujuan ? iTujuan.split('|')[0] : '';

        if (parseFloat(idCompany) != parseFloat(iTujuanCompany)) {

            if (
                $('#id_type_makloon').val() == '' ||
                $('#id_type_makloon').val() == null
            ) {
                swal(
                    'Maaf',
                    'Kiriman eksternal harus memilih tipe makloon!',
                    'info'
                );

                return false;
            }
        }


        // =========================================================
        // VALIDASI TOTAL QTY PRODUK VS STOCK
        // =========================================================

        if (!validasiTotalStockProduk(true)) {
            return false;
        }


        // =========================================================
        // VALIDASI TOTAL KEBUTUHAN MATERIAL VS STOCK
        // =========================================================

        if (!validasiTotalStockMaterial(true)) {
            return false;
        }


        // =========================================================
        // VALIDASI STOK KOMPOSISI MATERIAL
        // =========================================================

        let listNeed = [];
        let listStock = [];

        stockMaterial._listNeed = [];
        stockMaterial._listStock = [];

        const allQuantity = $('span[id*="n_kebutuhan_material"]');

        allQuantity.each(function() {

            const $tr = $(this).closest('tr');

            // -----------------------------------------------------
            // ID MATERIAL
            // -----------------------------------------------------

            const idMaterial = $tr
                .find('td:nth-child(2)')
                .text()
                .trim();


            // -----------------------------------------------------
            // KEBUTUHAN MATERIAL
            // -----------------------------------------------------

            const needQuantity = parseFloat(
                formatulang($(this).text())
            ) || 0;

            const need = {
                idMaterial: idMaterial,
                quantity: needQuantity
            };

            listNeed.push(need);


            // -----------------------------------------------------
            // STOCK MATERIAL
            // -----------------------------------------------------

            const stockText = $tr
                .find('span[id*="n_stock_material"]')
                .text()
                .trim();

            const stockQuantity = parseFloat(
                formatulang(stockText)
            ) || 0;

            const stock = {
                idMaterial: idMaterial,
                quantity: stockQuantity
            };

            listStock.push(stock);


            // DEBUG
            console.log(
                'Material:',
                idMaterial,
                '| Need:',
                needQuantity,
                '| Stock:',
                stockQuantity
            );
        });


        stockMaterial.addStock(listStock);
        stockMaterial.addMaterial(listNeed);


        // =========================================================
        // VALIDASI TOTAL MATERIAL
        // =========================================================

        if (!stockMaterial.validate()) {

            const errorIdMaterial = stockMaterial.errorIdMaterial;

            const allInput = $('td:contains("' + errorIdMaterial + '")')
                .closest('tr');

            allInput.each(function() {

                $(this).css({
                    'background': '#FB9678'
                });

            });

            swal(
                'Maaf',
                'Total quantity material melebihi stok!',
                'warning'
            );

            return false;
        }


        // =========================================================
        // VALIDASI BUNDLING
        // =========================================================

        let count = 0;
        let bundlingInvalid = false;

        $('#tabledatax tbody tr.no input[id^="nquantity"]').each(function() {

            const i = $(this)
                .attr('id')
                .replace('nquantity', '');

            count += berhitung(i, true);

            if (!validasiBundling(i)) {

                bundlingInvalid = true;

                // break .each()
                return false;
            }
        });


        if (bundlingInvalid) {
            return false;
        }


        // =========================================================
        // VALIDASI HASIL BERHITUNG
        // =========================================================

        if (count > 0) {
            return false;
        }


        // =========================================================
        // VALIDASI MINIMAL ADA 1 ROW
        // =========================================================

        let ada = false;

        const jmlRow = $('#tabledatax tbody .no').length;

        if (jmlRow == 0) {

            swal('Isi data item minimal 1 !!!');

            return false;
        }


        // =========================================================
        // VALIDASI KODE BARANG DAN QUANTITY
        // =========================================================

        $('#tabledatax tbody .no').each(function() {

            // -----------------------------------------------------
            // KODE BARANG
            // -----------------------------------------------------

            $(this)
                .find("td select[id*='eproduct']")
                .each(function() {

                    if (
                        $(this).val() == '' ||
                        $(this).val() == null
                    ) {

                        swal('Kode barang tidak boleh kosong!');

                        ada = true;

                        return false;
                    }
                });


            // -----------------------------------------------------
            // QUANTITY
            // -----------------------------------------------------

            $(this)
                .find("td .inputitem")
                .each(function() {

                    if (
                        $(this).val() == '' ||
                        $(this).val() == null ||
                        $(this).val() == 0
                    ) {

                        swal(
                            'Quantity Tidak Boleh Kosong Atau 0!'
                        );

                        ada = true;

                        return false;
                    }
                });
        });


        // =========================================================
        // HASIL AKHIR
        // =========================================================

        if (ada) {
            return false;
        }

        return true;
    }

    function validasiMaterialPacking() {
        let isValid = true;

        const allKebutuhanMaterial = $('span[id*="n_kebutuhan_material"]');

        allKebutuhanMaterial.each(function() {

            // Kebutuhan material
            let nMaterial = parseFloat(
                formatulang($(this).text())
            );

            if (isNaN(nMaterial)) {
                nMaterial = 0;
            }


            // Stock material
            let nStock = $(this)
                .closest('tr')
                .find('span[id*="n_stock_material"]')
                .text();

            nStock = parseFloat(
                formatulang(nStock)
            );

            if (isNaN(nStock) || nStock <= 0) {
                nStock = 0;
            }


            console.log({
                nMaterial: nMaterial,
                nStock: nStock
            });


            // Validasi
            if (nStock == 0 || nMaterial > nStock) {

                isValid = false;

                $(this).closest('tr').css({
                    'background': '#FB9678'
                });

                $(this).closest('tr')
                    .find('i[id*="icon"]')
                    .removeClass('fa-thumbs-o-up text-success')
                    .addClass('fa-thumbs-o-down text-dark');

            } else {

                // reset style tr
                $(this).closest('tr').css({
                    'background': 'unset'
                });

                $(this).closest('tr')
                    .find('i[id*="icon"]')
                    .removeClass('fa-thumbs-o-down text-dark')
                    .addClass('fa-thumbs-o-up text-success');
            }
        });

        if (!isValid) {
            swal(
                'Maaf',
                'Quantity material pembantu melebihi jumlah stok',
                'warning'
            );
        }

        return isValid;
    }

    const mergeLabel = (array) => {
        let indexes = [];
        return Object.values(array.reduce((obj, {
            id: id,
            name: text,
            text: item
        }) => {
            if (indexes.includes(id) == false) {
                (obj[text] ??= {
                    text,
                    children: []
                }).children.push({
                    id,
                    text: item
                });
            }
            indexes.push(id);
            return obj;
        }, {}));
    }

    function validasiBundling(id) {
        // bukan bundling
        if (!$('#nquantity' + id).hasClass('bundling' + id)) {
            return true;
        }

        let qtyProduct = parseFloat($('#nquantity' + id).val());
        if (isNaN(qtyProduct) || qtyProduct <= 0) {
            return true;
        }

        let isValid = true;

        $('.qty_bundle' + id).each(function(index) {

            let qtyMaster = parseFloat($('.qty_bundle_master' + id).eq(index).val());
            let qtyStock = parseFloat($('.n_qty_stock_penyusun' + id).eq(index).val());

            qtyMaster = isNaN(qtyMaster) ? 0 : qtyMaster;
            qtyStock = isNaN(qtyStock) ? 0 : qtyStock;

            let kebutuhan = qtyMaster * qtyProduct;

            if (kebutuhan > qtyStock) {

                swal(
                    'Stok Bundling Tidak Mencukupi',
                    'Kebutuhan komponen bundling (' + kebutuhan + ') melebihi stok tersedia (' + qtyStock + ')',
                    'warning'
                );

                $('#nquantity' + id).val(0);

                // refresh qty bundling
                berhitung(id);
                berhitung2(id);

                isValid = false;
                return false; // break each
            }
        });

        return isValid;
    }
</script>
