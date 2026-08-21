<style type="text/css">
    .bold {
        font-weight: bold;
    }
</style>
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                        onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Area</label>

                            <div class="col-md-3">
                                <select name="ibagian" id="ibagian" onchange="number();" class="form-control select2" readonly>
                                    <?php foreach ($bagian as $row) { ?>
                                        <?php $selected = $row->id == $data->id_bagian ? "selected" : ''; ?>
                                        <option value="<?= $row->id; ?>" <?= $selected ?>><?= $row->e_bagian_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->i_alokasi_id ?>" readonly="" autocomplete="off">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control input-sm date" readonly value="<?= $data->d_alokasi ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="id_area" id="id_area" class="form-control select2 input-sm" readonly>
                                    <option value=""><?= $data->e_area ?></option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-4">Nomor Referensi</label>
                            <label class="col-md-4">Tanggal Referensi</label>
                            <label class="col-md-4">Nama COA</label>

                            <div class="col-md-4">
                                <input type="hidden" name="i_alokasihl_ref_id" id="i_alokasihl_ref_id" class="" value="<?= $data->i_alokasihl_ref_id ?>" readonly>
                                <input type="text" name="i_rv_id" id="i_rv_id"
                                    class="form-control input-sm" value="<?= $data->i_document_ref ?>" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="d_rv" id="d_rv"
                                    class="form-control input-sm" value="<?= $data->d_document_ref ?>" readonly="" autocomplete="off">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="e_bank_name" id="e_bank_name"
                                    class="form-control input-sm" value="<?= $data->e_coa_name ?>" readonly="" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-6">Customer</label>
                            <label class="col-md-6">Jumlah</label>

                            <div class="col-md-6">
                                <input type="text" class="form-control input-sm" value="<?= $data->i_customer . ' - ' . $data->e_customer_name ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control input-sm" value="Rp. <?= number_format($data->v_jumlah, 2, ",", ".") ?>" readonly="">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            </div>
                            <div class="col-sm-3">
                                <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Alokasi</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center" width="15%;">No. Nota</th>
                                <th class="text-center" width="11%;">Tgl. Nota</th>
                                <th class="text-center" width="12%;">Nilai</th>
                                <th class="text-center" width="12%;">Bayar</th>
                                <th class="text-center" width="17%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datadetail as $item) {
                                $i++; ?>
                                <tr id="tr<?= $i; ?>">
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    </td>
                                    <td class="text-center"><?= $item->i_document ?></td>
                                    <td class="text-center"><?= $item->d_document ?></td>
                                    <td>
                                        <div class="input-group" style="justify-content:end">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                            </div>
                                            <span><?= number_format($item->v_nota, 2, ",", ".") ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group" style="justify-content:end">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                            </div>
                                            <span><?= number_format($item->v_jumlah, 2, ",", ".") ?></span>
                                        </div>
                                    </td>
                                    <?php /*
                                <td>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                        </div>
                                        <span><?= number_format($item->v_sisa, 2, ",", ".") ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" style="padding: 0px 5px">Rp.</span>
                                        </div>
                                        <span><?= number_format($item->v_lebih, 2, ",", ".") ?></span>
                                    </div>
                                </td>
                                */ ?>
                                    <td><?= $item->e_remark ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php /*
                    <tfoot>
                        <tr class="bold">
                            <td class="text-right" colspan="6">Jumlah Referensi :</td>
                            <td>
                                <input type="text" id="vjumlah" name="vjumlah" class="form-control input-sm text-right" value="<?= number_format($data->v_jumlah,2);?>" readonly>
                                <input type="hidden" id="vjumlahsisa" name="vjumlahsisa" class="form-control input-sm text-right" value="" readonly>
                                <input type="hidden" id="vjumlahlebih" name="vjumlahlebih" class="form-control input-sm text-right" value="<?= number_format($data->v_jumlah,2);?>" readonly>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    */ ?>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        /*----------  Load Form Validation  ----------*/
        hitung();
    });

    /*----------  HITUNG NILAI  ----------*/
    function hitung() {
        return;
        var vjmlbyr = parseFloat(formatulang($('#vjumlah').val()));
        var vlebihitem = vjmlbyr;
        var vjmlsisa = 0;
        for (var i = 1; i <= $('#jml').val(); i++) {
            if (typeof $('#idnota' + i).val() != 'undefined') {
                vnota = parseFloat(formatulang($('#vnilai' + i).val()));
                if (!isNaN(parseFloat($('#vbayar' + i).val()))) {
                    vjmlitem = parseFloat(formatulang($('#vbayar' + i).val()));
                } else {
                    vjmlitem = 0;
                }
                vsisaitem = vnota - vjmlitem;
                if (vsisaitem < 0) {
                    swal("Maaf :(", "Jumlah bayar tidak bisa lebih besar dari nilai nota !!!!!", "error");
                    $('#vbayar' + i).val(0);
                    vjmlitem = parseFloat(formatulang($('#vbayar' + i).val()));
                    vsisaitem = parseFloat(formatulang($('#vnilai' + i).val()));
                }
                vlebihitem = vlebihitem - vjmlitem;
                if (vlebihitem < 0) {
                    vlebihitem = vlebihitem + vjmlitem;
                    vsisaitem = vnota - vlebihitem;
                    swal("jumlah item tidak bisa lebih besar dari nilai bayar !!!!!");
                    $('#vbayar' + i).val(formatcemua(vlebihitem, 2));
                    vjmlitem = parseFloat(formatulang($('#vbayar' + i).val()));
                    vlebihitem = 0;
                }
                vjmlsisa += vjmlitem;
                $('#vsisa' + i).val(formatcemua(vsisaitem, 2));
                $('#vlebih' + i).val(formatcemua(vlebihitem, 2));
            }
        }
        $("#vjumlahsisa").val(formatcemua(vjmlbyr - vjmlsisa, 2));
        $("#vjumlahlebih").val(formatcemua(vlebihitem, 2));
    }
    /*----------  END HITUNG NILAI  ----------*/

    /*----------  APPROVE DOKUMEN  ----------*/
    function approve() {
        var data = [];
        if (parseInt(formatulang($('#vjumlahbayar').val())) > parseInt(formatulang($('#vjumlah').val()))) {
            swal('Maaf :(', 'Total Bayar = ' + $('#vjumlahbayar').val() + ' Tidak Boleh lebih dari Jumlah Referensi = ' + $('#vjumlah').val() + ' !', 'error');
            return false
        } else {
            for (var i = 1; i <= $('#jml').val(); i++) {
                if (parseInt(formatulang($('#vbayar' + i).val())) > parseInt(formatulang($('#vnilai' + i).val()))) {
                    swal('Maaf :(', 'Jumlah Bayar No Nota : ' + $('#inota' + i).val() + ' Tidak Boleh lebih dari Sisa Nota = ' + $('#vnilai' + i).val() + ' !', 'error');
                    data.push("lebih");
                } else {
                    data.push("oke");
                }
            }
            if (data.includes("lebih") == false) {
                statuschange('<?= $folder . "','" . $id; ?>', '6', '<?= $dfrom . "','" . $dto; ?>');
            }
        }
    }
</script>