<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #e1f1e4;
    }

    .mw-8 {
        min-width: 8rem !important;
    }

    .mw-16 {
        min-width: 16rem !important;
    }
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                        onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus . "/null/" . $ijenis; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-2">Bagian Pembuat</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row): ?>
                                            <option value="<?= $row->i_bagian; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2">Distributor</label>
                            <div class="col-sm-3">
                                <input type="text" readonly="" name="ecustomer" class="form-control input-sm" value="<?= $data->e_customer_name; ?>">
                                <input type="hidden" id="etypespb" name="etypespb" class="form-control input-sm" value="Jasa" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2">Kelompok Harga</label>
                            <div class="col-sm-3">
                                <input type="hidden" name="dataop" id="dataop" value="<?= $dataop; ?>">
                                <input type="hidden" name="idcustomer" id="idcustomer" value="<?= $idcustomer; ?>">
                                <input type="hidden" name="idharga" value="<?= $data->id_harga_kode; ?>">
                                <input type="hidden" name="idarea" value="<?= $data->id_area; ?>">
                                <input type="hidden" name="vdiscount1" value="<?= $data->v_customer_discount; ?>">
                                <input type="hidden" name="vdiscount2" value="<?= $data->v_customer_discount2; ?>">
                                <input type="hidden" name="vdiscount3" value="<?= $data->v_customer_discount3; ?>">
                                <input type="text" readonly="" name="eharga" class="form-control input-sm" value="<?= $data->i_harga . ' - ' . $data->e_harga; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/transfermakloonjasa/<?= $dfrom . "/" . $dto . "/" . $idcustomer; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <span class="notekode"><b>Note : </b></span><br>
                            <span class="notekode">* Harga barang jadi, sesuai yang di master harga jual barang jadi berdasarkan kelompok harga distributor!</span><br>
                            <span class="notekode">* Apabila ada item yang tidak muncul, mohon untuk dicek di master harga jual barang jadi sesuai kelompok harga distributornya!</span>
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
                <h3 class="box-title m-b-0">Detail Order Pembelian (OP)</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <th class="text-center" width="10%;">Kode</th>
                                <th class="text-center" width="10%;">Kode<br /><span class="font-italic">(Transfer)</span></th>
                                <th class="text-center" width="30%;">Nama Barang</th>
                                <th class="text-center" width="10%;">Warna</th>
                                <th class="text-center" width="7%">Qty OP<br></th>
                                <th class="text-center" width="7%">Qty OP<br><span class="font-italic">(Transfer)</span></th>
                                <th class="text-center" width="12%">Harga Exclude</th>
                                <th class="text-center" width="12%">Harga Exclude<br /><span class="font-italic">(Transfer)</span></th>
                                <th class="text-center" width="20%">Keterangan</th>
                                <th class="text-center" width="3%"><input type="checkbox" id="ceklisall"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php /** unik id_product */ $unique = []; ?>
                            <?php $no = 0;
                            $group = "";
                            foreach ($datadetail as $key) {
                                $identifier = "$key->i_op-$key->id_product_base";
                                if (in_array($identifier, $unique)) {
                                    continue;
                                }
                                array_push($unique, $identifier);

                                $color = '';
                                $cheched = 'checked';
                                $disabled = '';
                                if ($key->f_status_harga == 'f') {
                                    $color = 'style="background-color:#FB9678"';
                                    $cheched = '';
                                    $disabled = 'disabled';
                                }

                                $no++;
                                if ($group == "") { ?>
                                    <tr class="pudding">
                                        <td colspan="13">Nomor Referensi : <b><?= $key->i_op; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Referensi : <b><?= $key->d_referensi; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Area : <b><?= $key->i_area . ' - ' . $key->e_area; ?></b></td>
                                    </tr>
                                    <?php
                                } else {
                                    if ($group != $key->i_op) { ?>
                                        <tr class="pudding">
                                            <td colspan="13">Nomor Referensi : <b><?= $key->i_op; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal Referensi : <b><?= $key->d_referensi; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Area : <b><?= $key->i_area . ' - ' . $key->e_area; ?></b></td>
                                        </tr>
                                <?php $no = 1;
                                    }
                                }
                                $group = $key->i_op; ?>
                                <tr <?= $color; ?> title="<?= $key->e_status_harga ?>">
                                    <td class="text-center"><?= $no; ?></td>
                                    <td><input readonly class="form-control input-sm mw-8" type="text" id="i_product<?= $i; ?>" name="i_product<?= $i; ?>" value="<?= @$key->i_product_base; ?>">
                                        <input type="hidden" id="iop<?= $i; ?>" name="iop<?= $i; ?>" value="<?= $key->id; ?>">
                                        <input type="hidden" id="i_op<?= $i; ?>" name="i_op<?= $i; ?>" value="<?= $key->i_op; ?>">
                                        <input type="hidden" id="table_reff<?= $i; ?>" name="table_reff<?= $i; ?>" value="<?= $key->table_reff; ?>">
                                        <input type="hidden" name="idarea<?= $i; ?>" value="<?= $key->id_area; ?>">
                                        <input type="hidden" id="idproduct<?= $i; ?>" name="idproduct<?= $i; ?>" value="<?= $key->id_product_base; ?>">
                                    </td>
                                    <td><input readonly class="form-control input-sm mw-8" type="text" id="i_product_ref<?= $i; ?>" name="i_product_ref<?= $i; ?>" value="<?= @$key->i_product; ?>">
                                    </td>
                                    <td><input readonly class="form-control input-sm" type="text" value="<?= $key->e_product_basename; ?>"></td>
                                    <td><input readonly class="form-control input-sm" type="text" value="<?= $key->e_color_name; ?>"></td>
                                    <td><input readonly class="form-control input-sm text-right inputitem <?= $key->i_product_base . $key->i_op; ?>" type="text" id="qty<?= $i; ?>" name="qty<?= $i; ?>" value="<?= $key->n_order_warna; ?>" placeholder="0" autocomplete="off" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this);ngetang(<?= $i; ?>)">
                                    </td>
                                    <td><input class="form-control input-sm text-right inputitem <?= $key->i_product_base . $key->i_op; ?>transfer" type="text" id="qty_transfer<?= $i; ?>" name="qty_transfer<?= $i; ?>" value="<?= $key->n_order_warna; ?>" placeholder="0" autocomplete="off" readonly>
                                    </td>
                                    <td>
                                        <input readonly class="form-control input-sm text-right" type="text" name="harga<?= $i; ?>" value="<?= number_format($key->v_price); ?>">
                                        <input readonly type="hidden" name="xharga_hidden<?= $i; ?>" value="<?= $key->v_price ?>">
                                    </td>
                                    <td>
                                        <input readonly class="form-control input-sm text-right" type="text" name="harga_transfer<?= $i; ?>" value="<?= number_format($key->v_price_transfer); ?>">
                                        <input readonly type="hidden" name="xharga_transfer_hidden<?= $i; ?>" value="<?= $key->v_price_transfer ?>">
                                    </td>
                                    <td><input class="form-control input-sm" type="text" name="eremark<?= $i; ?>" value="<?= $key->e_op_remark; ?>"></td>
                                    <td class="text-center"><input class="text-center" onclick="cek(<?= $i; ?>);" type="checkbox" id="ceklis<?= $i; ?>" name="ceklis<?= $i; ?>" <?= $cheched; ?> <?= $disabled; ?>></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
    <?php } else { ?>
        <div class="white-box">
            <div class="card card-outline-danger text-center text-dark">
                <div class="card-block">
                    <footer>
                        <cite title="Source Title"><b>Item Tidak Ada, Silahkan Cek Kesesuain Master Dengan Kode Barang Pelanggan!</b></cite>
                    </footer>
                </div>
            </div>
        </div>
    <?php } ?>
</form>
<script>
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        $('.select2').select2();

        fixedtable($('#tabledatay'));
    });

    /*----------  VALIDASI CEKLIS SEMUA  ----------*/
    $('#ceklisall').click(function(event) {
        var valid = true;
        if (this.checked) {
            var x = 0 - 1;
            $(':checkbox').each(function() {
                this.checked = true;
                if (typeof $('#qty' + x).val() != 'undefined' && typeof $('#fc' + x).val() != 'undefined') {
                    if (parseInt($('#qty' + x).val()) > parseInt($('#fc' + x).val())) {
                        valid = false;
                        $('#ceklis' + x).attr('checked', false);
                    }
                }
                x++;
            });
        } else {
            $(':checkbox').each(function() {
                this.checked = false;
            });
        }
        // if (valid==false) {
        //     swal('Maaf :(','Qty SPB tidak boleh lebih dari Qty Sisa FC!!!','error');
        //     return false;
        // }
    });

    /*----------  VALIDASI CEKLIS SATU  ----------*/
    function cek(i) {
        if ($('#ceklis' + i).is(':checked')) {
            if (parseInt($('#qty' + i).val()) > parseInt($('#fc' + i).val())) {
                swal('Maaf :(', 'Qty SPB tidak boleh lebih dari Qty Sisa FC!!!', 'error');
                $('#ceklis' + i).attr('checked', false);
                return false;
            }
        }
    }

    /*----------  VALIDASI INPUT SPB  ----------*/
    function ngetang(i) {
        if (parseInt($('#qty' + i).val()) > parseInt($('#qty_transfer' + i).val())) {
            swal('Maaf :(', 'Qty SPB tidak boleh lebih dari Qty Order!!!', 'error');
            $('#qty' + i).val($('#qty_transfer' + i).val());
        }
    }

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        $.ajax({
            type: "POST",
            data: {
                dataop: $("#dataop").val(),
                idcustomer: $("#idcustomer").val(),
            },
            url: '<?= base_url($folder . '/cform/checkreferensi/'); ?>',
            dataType: "json",
            success: function(data) {
                if (data.sukses == true) {
                    if ($("#tabledatay input:checkbox:checked:not(:disabled)").length > 0) {
                        ada = false;
                        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#idcustomer').val() != '' || $('#idcustomer').val() != null)) {
                            if ($('#jml').val() == 0) {
                                swal('Isi item minimal 1!');
                                return false;
                            } else {
                                for (var i = 0; i <= $('#jml').val(); i++) {
                                    if ($('#ceklis' + i).is(':checked')) {
                                        var i_product = $("#i_product" + i).val();
                                        var i_op = $("#iop" + i).val() /* .replace(/[^a-zA-Z0-9]/g, '') */ ;
                                        var order = parseFloat($('#qty_transfer' + i).val());
                                        var sum = 0;
                                        $('.' + i_product + i_op).each(function() {

                                            var check = $(this).closest('tr').find('[type=checkbox]');
                                            if (check.is(':checked')) {
                                                sum += parseFloat(this.value);
                                            }

                                        });
                                        swal(sum + " " + order);
                                        if (sum > order) {
                                            swal('Quantity ' + i_product + ' Tidak Boleh Lebih Dari OP ' + order);
                                            $('#qty' + i).focus();
                                            return false;
                                        }
                                    }
                                }
                                if (!ada) {
                                    swal({
                                        title: "Simpan Data Ini?",
                                        text: "Anda Dapat Membatalkannya Nanti",
                                        type: "warning",
                                        showCancelButton: true,
                                        confirmButtonColor: "#DD6B55",
                                        confirmButtonColor: 'LightSeaGreen',
                                        confirmButtonText: "Ya, Simpan!",
                                        closeOnConfirm: false
                                    }, function() {
                                        $.ajax({
                                            type: "POST",
                                            data: $("form").serialize(),
                                            url: '<?= base_url($folder . '/cform/simpantransfermakloonjasa/'); ?>',
                                            dataType: "json",
                                            success: function(data) {
                                                if (data.sukses == true) {
                                                    swal({
                                                        title: "Sukses :)",
                                                        text: "No Dokumen : " + data.kode + ", Berhasil Disimpan :)",
                                                        showConfirmButton: true,
                                                        type: "success",
                                                    }, function() {
                                                        show('<?= $folder; ?>/cform/transfermakloonjasa/<?= $dfrom . "/" . $dto . "/" . $idcustomer; ?>', '#main');
                                                    });
                                                } else {
                                                    if (data.kode == 'ada') {
                                                        swal("Maaf :(", data.kode, "error");
                                                    } else {
                                                        swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Disimpan :(", "error");
                                                    }
                                                }
                                            },
                                            error: function() {
                                                swal("Maaf", "Data Gagal Disimpan :(", "error");
                                            }
                                        });
                                    });
                                } else {
                                    return false;
                                }
                            }
                        } else {
                            swal('Data Header Masih Ada yang Kosong!');
                            return false;
                        }
                    } else {
                        swal('Maaf :(', 'Pilih data minimal satu!', 'error');
                        return false;
                    }
                } else {
                    swal("Maaf :(", "No Referensi : " + data.kode + ", Sudah Ada Yang Input", "error");
                }
            },
            error: function() {
                swal("Maaf", "Data Gagal Disimpan :(", "error");
            }
        });


    })
</script>