<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;<?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Kategori Barang</label>
                        <label class="col-md-3">Jenis Barang</label>
                        <label class="col-md-3">Kode Barang</label>
                        <div class="col-sm-3">
                            <input type="hidden" name="dfrom" id="dfrom" class="form-control input-sm" readonly value="<?= $dfrom; ?>">
                            <input type="text" name="dberlaku" id="dberlaku" class="form-control input-sm date" readonly value="<?= $data->d_berlaku; ?>">
                            <input type="hidden" name="dberlakusebelum" id="dberlakusebelum" class="form-control input-sm date" readonly value="<?= date("d-m-Y", strtotime($data->d_berlaku)); ?>">
                            <input type="hidden" name="dakhirsebelum" id="dakhirsebelum" class="form-control input-sm date" readonly value="<?= date('Y-m-d', strtotime('-1 days', strtotime($dberlaku))); ?>">
                            <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $data->id; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="ikodekelompok" name="ikodekelompok" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->i_kode_kelompok; ?>" readonly>
                            <input type="text" name="enamakelompok" name="enamakelompok" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_nama_kelompok; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="ikodejenis" id="ikodejenis" class="form-control input-sm" required="" maxlength="30" onkeyup="gede(this)" value="<?= $data->i_type_code; ?>" readonly>
                            <input type="text" name="ekodejenis" id="ekodejenis" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_type_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="kodebrg" id="kodebrg" class="form-control input-sm" required="" value="<?= $data->id_product_base; ?>" readonly>
                            <input type="text" name="ikodebrg" id="ikodebrg" class="form-control input-sm" required="" value="<?= $data->i_product_base; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2">Nama Barang</label>
                        <label class="col-md-2">Warna</label>
                        <label class="col-md-2">Jenis Barang</label>
                        <label class="col-md-2">Kode Harga</label>
                        <label class="col-md-2">Harga</label>
                        <label class="col-md-2">Satuan</label>
                        <div class="col-sm-2">
                            <input type="text" name="namabrg" id="namabrg" class="form-control input-sm" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="ecolor" id="ecolor" class="form-control input-sm" required="" value="<?= $data->e_color_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" readonly="" class="form-control input-sm" value="<?= $data->e_jenis_name; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="ikodeharga" id="ikodeharga" class="form-control input-sm" required="" value="<?= $data->e_harga; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="harga" id="harga" class="form-control input-sm" required="" value="<?= number_format($data->v_price, 2); ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="esatuan" id="esatuan" class="form-control input-sm" required="" value="<?= $data->e_satuan_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm mr-2" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','3','','');"> <i class="fa fa-pencil-square-o mr-2"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm mr-2" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','','');"> <i class="fa fa-times mr-2"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','6','','');"> <i class="fa fa-check-square-o mr-2"></i>Approve</button>
                        </div>
                    </div>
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