<!-- <form id="submit" method="post" action="<?= $folder; ?>/cform/insertspbnew"> -->
<form id="form" action="" method="post">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Area</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>" readonly>
                                <input type="hidden" name="ibagianreff" id="ibagianreff" class="form-control" value="<?= $data->ibagian_reff; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2 " disabled>
                                    <option value="<?= $data->id_area; ?>"><?= $data->e_area; ?></option>
                                </select>
                                <input type="hidden" name="iarea" id="iarea" value="<?= $data->id_area ?>">
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="text" name="isj" id="isj" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm" required="" readonly value="<?= $data->d_document; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Kota</label>
                            <label class="col-md-3">Customer</label>
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-3">Tanggal Referensi</label>
                            <div class="col-sm-3">
                                <input type="text" id="e_city_name" name="e_city_name" class="form-control input-sm" required="" value="<?= $data->e_city_name; ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2" disabled>
                                    <option value="<?= $data->id_customer; ?>"><?= $data->e_customer_name; ?></option>
                                </select>
                                <input type="hidden" name="icustomer" id="icustomer" value="<?= $data->id_customer ?>">
                                <input type="hidden" id="ndiskontotal" name="ndiskontotal" class="form-control" value="" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select class="form-control select2" disabled>
                                    <option value="<?= $data->id_document_reff; ?>"><?= $data->i_referensi; ?></option>
                                </select>
                                <input type="hidden" name="ireferensi" id="ireferensi" value="<?= $data->id_document_reff ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_referensi; ?>" readonly>
                                <input type="hidden" id="idkodeharga" name="idkodeharga" class="form-control input-sm" value="<?= $data->id_harga_kode; ?>" readonly>
                                <input type="hidden" id="ejenisspb" name="ejenisspb" class="form-control input-sm" value="<?= $data->e_jenis_spb; ?>" readonly>
                                <!-- hitungan u/ spb baru -->
                                <input type="hidden" id="nkotor" name="nkotor" class="form-control" value="" readonly>
                                <input type="hidden" id="nbersih" name="nbersih" class="form-control" value="" readonly>
                                <input type="hidden" id="vdpp" name="vdpp" class="form-control" value="" readonly>
                                <input type="hidden" id="vppn" name="vppn" class="form-control" value="" readonly>
    
                                <!-- hitungan u/ spb lama -->
                                <input type="hidden" id="nkotorold" name="nkotorold" class="form-control" value="" readonly>
                                <input type="hidden" id="nbersihold" name="nbersihold" class="form-control" value="" readonly>
                                <input type="hidden" id="vdppold" name="vdppold" class="form-control" value="" readonly>
                                <input type="hidden" id="vppnold" name="vppnold" class="form-control" value="" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-12">Keterangan</label>
                            <div class="col-sm-6">
                                <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-offset-3 col-sm-12">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                                <button type="button" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="white-box" id="detail">
                <div class="col-sm-5">
                    <h3 class="box-title m-b-0">Detail Barang</h3>
                    <div class="m-b-0">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table id="tabledatax" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                            <thead>
                                <tr>
                                    <th class="text-center" width="3%;">No</th>
                                    <th class="text-center" width="12%;">Kode</th>
                                    <th class="text-center" width="30%;">Nama Barang</th>
                                    <th class="text-center">Saldo</th>
                                    <th class="text-center">Qty SPB</th>
                                    <th class="text-center">Qty Sisa</th>
                                    <th class="text-center">Qty SJ</th>
                                    <th class="text-center">Barcodes</th>
                                    <th class="text-center" width="auto;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($datadetail) {
                                    $i = 0;
                                    foreach ($datadetail as $row) {
                                        $sisa_b = $row->nquantity_permintaan - $row->n_quantity;
                                        $i++;
                                ?>
                                        <tr>
                                            <td class="text-center"><?= $i; ?></td>
                                            <td>
                                                <input type="hidden" class="form-control input-sm" id="idproduct<?= $i; ?>" name="idproduct[]" value="<?= $row->id_product; ?>" readonly>
                                                <input type="text" class="form-control input-sm" id="iproduct<?= $i; ?>" name="iproduct[]" value="<?= $row->i_product_base; ?>" readonly>

                                                <input type="hidden" class="form-control input-sm" id="vprice<?= $i; ?>" name="vprice[]" value="<?= $row->v_price; ?>" readonly>
                                                <input type="hidden" class="form-control input-sm" id="1ndiskon<?= $i; ?>" name="1ndiskon[]" value="<?= $row->n_diskon1; ?>" readonly>
                                                <input type="hidden" class="form-control input-sm" id="2ndiskon<?= $i; ?>" name="2ndiskon[]" value="<?= $row->n_diskon2; ?>" readonly>
                                                <input type="hidden" class="form-control input-sm" id="3ndiskon<?= $i; ?>" name="3ndiskon[]" value="<?= $row->n_diskon3; ?>" readonly>
                                                <input type="hidden" class="form-control input-sm" id="1vdiskon<?= $i; ?>" name="1vdiskon[]" value="" readonly>
                                                <input type="hidden" class="form-control input-sm" id="2vdiskon<?= $i; ?>" name="2vdiskon[]" value="" readonly>
                                                <input type="hidden" class="form-control input-sm" id="3vdiskon<?= $i; ?>" name="3vdiskon[]" value="" readonly>
                                                <input type="hidden" class="form-control input-sm" id="vdiskonadd<?= $i; ?>" name="vdiskonadd[]" value="<?= $row->v_diskon_tambahan; ?>" readonly>
                                                <input type="hidden" class="form-control input-sm" id="vtdiskon<?= $i; ?>" name="vtdiskon[]" value="" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" id="eproduct<?= $i; ?>" name="eproduct[]" value="<?= $row->e_product_basename . ' - ' . $row->e_color_name . ' ' . $row->e_size_remark ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm text-right" id="nsaldo<?= $i; ?>" name="nsaldo[]" value="<?= $row->saldo_akhir; ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm text-right" id="nquantitymemo<?= $i; ?>" name="nquantitymemo[]" value="<?= $row->nquantity_permintaan; ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm text-right" id="sisa<?= $i; ?>" name="sisa[]" value="<?= $row->nquantity_pemenuhan; ?>" readonly>

                                                <input type="hidden" class="form-control input-sm text-right" id="sisab<?= $i; ?>" name="sisab[]" value="<?= $sisa_b; ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm text-right" id="nquantity<?= $i; ?>" name="nquantity[]" value="<?= $row->n_quantity; ?>" onkeyup="ceksaldo(<?= $i; ?>);" readonly>
                                            </td>
                                            <?php $id_barcodes = ''; if (!empty($row->id_barcodes)) {
                                                $id_barcodes = join(', ', json_decode($row->id_barcodes));
                                            } ?>                                            
                                            <td class="text-right">
                                                <input type="text" class="form-control input-sm" value="<?= $id_barcodes ?>" readonly/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" id="edesc<?= $i; ?>" name="edesc[]" value="<?= $row->e_remark; ?>" readonly>
                                                <!-- hitungan u/ spb baru -->
                                                <input type="hidden" class="form-control input-sm" id="vtotal<?= $i; ?>" name="vtotal[]" value="" readonly>
                                                <input type="hidden" class="form-control input-sm" id="vtotalbersih<?= $i; ?>" name="vtotalbersih[]" value="" readonly>

                                                <!-- hitungan u/ spb lama -->
                                                <input type="hidden" class="form-control input-sm" id="vtotalold<?= $i; ?>" name="vtotalold[]" value="" readonly>
                                                <input type="hidden" class="form-control input-sm" id="vtotalbersihold<?= $i; ?>" name="vtotalbersihold[]" value="" readonly>
                                            </td>
                                        </tr>

                                    <?php
                                    } ?>
                                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php if (@$packing_list != null) { ?>
                <div class="white-box" id="box_packing_list">
                    <div class="col-sm-12 justify-content-between d-flex mb-2">
                        <h3 class="box-title m-b-0">Packing List <span class="font-italic">(Opsional)</span></h3>
                        <!-- <button type="button" id="btn-addrow-packing-list" class="btn btn-info btn-rounded btn-sm">
                            <i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah
                        </button> -->
                    </div>
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledata_packing_list" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%;">No</th>
                                        <th class="text-center" width="auto;">Barang</th>
                                        <th class="text-center" width="8%;">Quantity</th>
                                        <th class="text-center" width="8%;">Satuan</th>
                                        <th class="text-center" width="auto;">Deskripsi</th>
                                        <!--<th class="text-center" width="8%;">Bruto (KG)</th>
                                        <th class="text-center" width="8%;">Netto (KG)</th> -->
                                        <!-- <th class="text-center" width="1%;">#</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $index = 0; foreach ($packing_list as $row) { ?>
                                        <tr>
                                            <td class="text-center"><span class="num"><?= $index +1 ?></span></td>
                                            <td>
                                                <?php /*<textarea class="form-control input-sm h33 mw-50-p" name="items[<?= $index ?>][e_deskripsi]" rows="1" required><?= $row->e_deskripsi ?></textarea> */ ?>
                                                <?= $row->i_product_base . ' - ' . $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name; ?>
                                            </td>
                                            <td class="text-right">
                                                <?php /* <input type="text" class="form-control input-sm h33" name="items[<?= $index ?>][n_quantity]" onkeyup="angkahungkul(this);reformat(this);" value="<?= $row->n_quantity ?>" /> */ ?>
                                                <?= $row->n_quantity ?>
                                            </td>
                                            <td>
                                                <?php /*<input type="text" class="form-control input-sm h33" name="items[<?= $index ?>][e_satuan]" value="<?= $row->e_satuan ?>"/> */ ?>
                                                <?= $row->e_satuan ?>
                                            </td>
                                            <td>
                                                <?php /*<input type="text" class="form-control input-sm h33" name="items[<?= $index ?>][e_satuan]" value="<?= $row->e_satuan ?>"/> */ ?>
                                                <?= $row->e_deskripsi ?>
                                            </td>
                                            
                                            <!-- <td><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td> -->
                                        </tr>
                                    <?php $index++;} ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php } ?>

</form>
<script>
    $(document).ready(function() {
        fixedtable($('#tabledatax'));
        $('.select2').select2();
        showCalendar('.date');
        hitungb();
        hitungold();

        $("#submit").on('click', function() {
            ada = false;
            for (var i = 1; i <= $('#jml').val(); i++) {
                if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
                    swal('Dokumen Referensi sudah pernah dibuat, silahkan dicek kembali');
                    ada = true;
                    return false;
                }
            }
            if (!ada) {
                cekStok(function(stokOk) {
                    if (!stokOk) {
                        return false;
                    }
                    for (var i = 1; i <= $('#jml').val(); i++) {
                        if (parseFloat($('#sisab' + i).val()) > 0) {
                            cek = true;
                            break;
                        } else {
                            cek = false;
                        }
                    }
                    if (cek) {
                        swal({
                            title: "Quantity masih belum terpenuhi!",
                            text: " Buat SPB baru?",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            cancelButtonText: "Tidak, hanya Approve!",
                            confirmButtonText: "Ya, Buat SPB baru!",
                            closeOnConfirm: false,
                            closeOnCancel: false
                        }, function(isConfirm) {
                            // hide sweet alert while loading to backend
                            modalSweet = $('.sweet-alert.showSweetAlert.visible');
                            if (modalSweet && modalSweet.length > 0) {
                                modalSweet.hide();
                            }
                            
                            if (isConfirm) {
                                $.ajax({
                                    url: '<?= base_url($folder . '/cform/insertspbnew/'); ?>',
                                    type: "POST", // type of action POST || GET
                                    dataType: 'json', // data type
                                    data: $("#form").serialize(), // post data || get data
                                    success: function(data) {
                                        modalSweet.show();

                                        if (data?.status == false) {
                                            swal(data?.message);
                                            return false;
                                        }
                                        
                                        // you can see the result from the console
                                        // tab of the developer tools
                                        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                                        swal("Insert!", "Data berhasil Di insert :)", "success");
                                        show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>', '#main');
                                        //console.log(result);
                                        //return false;
                                    },
                                    error: function() {
                                        modalSweet.show();
                                        swal("Maaf", "Data gagal insert :(", "error");
                                        //console.log(xhr, resp, text);
                                    }
                                });
                            } else {
                                console.log('loh');
                                /*swal("Dibatalkan", "Anda membatalkan insert spb baru :)", "error");*/
                                statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                            }
                        });
                    } else {
                        console.log('lah');
                        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                    }
                });
            } else {
                return false;
            }
        });
    });

    function cekStok(callback) {
        $.ajax({
            url: '<?= base_url($folder . '/cform/cekStok'); ?>',
            type: "POST",
            dataType: 'json',
            data: { id : $('#id').val() },
            success: function(res) {
                if (res.status == false) {
                    swal("Maaf", res.message, "error");
                    callback(false);
                } else {
                    callback(true);
                }
            },
            error: function() {
                swal("Error", "Gagal cek stok", "error");
                callback(false);
            }
        });
    }

    function hitungb() {
        var total = 0;
        var totaldis = 0;
        var vjumlah = 0;
        var dpp = 0;
        var ppn = 0;
        var grand = 0;

        for (var i = 1; i <= $('#jml').val(); i++) {
            var sisa = $('#sisab' + i).val();
            var vprice = $('#vprice' + i).val();
            var disc1 = formatulang($('#1ndiskon' + i).val());
            var disc2 = formatulang($('#2ndiskon' + i).val());
            var disc3 = formatulang($('#3ndiskon' + i).val());
            var disc4 = formatulang($('#vdiskonadd' + i).val());

            jumlah = sisa * vprice;
            var ndisc1 = jumlah * (disc1 / 100);
            var ndisc2 = (jumlah - ndisc1) * (disc2 / 100);
            var ndisc3 = (jumlah - ndisc1 - ndisc2) * (disc3 / 100);

            var vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseInt(disc4));

            var vtotal = jumlah - vtotaldis;

            $('#1vdiskon' + i).val(ndisc1);
            $('#2vdiskon' + i).val(ndisc2);
            $('#3vdiskon' + i).val(ndisc3);
            $('#vtdiskon' + i).val(vtotaldis);
            $('#vtotal' + i).val(jumlah);
            $('#vtotalbersih' + i).val(vtotal);

            totaldis += vtotaldis;
            vjumlah += jumlah;
            total += vtotal;
        }
        $('#nkotor').val(vjumlah);
        $('#ndiskontotal').val(totaldis);

        dpp = vjumlah - totaldis;
        ppn = dpp * 0.1;
        grand = dpp + ppn;

        $('#nbersih').val(grand);
        $('#vdpp').val(dpp);
        $('#vppn').val(ppn);
    }

    function hitungold() {
        var total = 0;
        var totaldis = 0;
        var vjumlah = 0;
        var dpp = 0;
        var ppn = 0;
        var grand = 0;

        for (var i = 1; i <= $('#jml').val(); i++) {
            var sisa = $('#nquantity' + i).val();
            var vprice = $('#vprice' + i).val();
            var disc1 = formatulang($('#1ndiskon' + i).val());
            var disc2 = formatulang($('#2ndiskon' + i).val());
            var disc3 = formatulang($('#3ndiskon' + i).val());
            var disc4 = formatulang($('#vdiskonadd' + i).val());

            jumlah = sisa * vprice;
            var ndisc1 = jumlah * (disc1 / 100);
            var ndisc2 = (jumlah - ndisc1) * (disc2 / 100);
            var ndisc3 = (jumlah - ndisc1 - ndisc2) * (disc3 / 100);

            var vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseInt(disc4));

            var vtotal = jumlah - vtotaldis;

            $('#vtotalold' + i).val(jumlah);
            $('#vtotalbersihold' + i).val(vtotal);

            totaldis += vtotaldis;
            vjumlah += jumlah;
            total += vtotal;
        }
        $('#nkotorold').val(vjumlah);

        dpp = vjumlah - totaldis;
        ppn = dpp * 0.1;
        grand = dpp + ppn;

        $('#nbersihold').val(grand);
        $('#vdppold').val(dpp);
        $('#vppnold').val(ppn);
    }

</script>