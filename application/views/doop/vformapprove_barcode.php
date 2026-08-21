<style>
    .swal-button--confirm {
        background-color: #dd6b55; /* confirmButtonColor: "#DD6B55", */
    }

    .swal-modal .swal2-close {
        position: absolute;
        top: 0;
        right: 0;
        width: 1.2em;
        height: 1.2em;
        transition: color 0.1s ease-out;
        border: none;
        background: transparent;
        color: #cccccc;
        font-family: serif;
        font-size: 40px;
        cursor: pointer;
    }

    .swal-modal .swal2-close:hover {
        color: #f27474;
    }
</style>

<!-- <form id="submit" method="post" action="<?= $folder; ?>/cform/insertspbnew"> -->
<form id="form" action="" method="post">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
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
                                    <input type="hidden" name="f_jasa" id="f_jasa" value="<?= @$data->f_jasa ?>">
                                    <input type="text" name="isj" id="isj" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document_cetak; ?>" readonly>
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
                            <label class="col-md-6">Keterangan</label>
                            <label class="col-md-6">Keterangan (RFID)</label>
                            <div class="col-sm-6">
                                <textarea id="eremark" name="eremark" class="form-control" readonly><?= $data->e_remark; ?></textarea>
                            </div>
                            <div class="col-sm-6">
                                <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-offset-3 col-sm-12">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto . "', '" . $i_supplier_group; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                                <button type="button" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange_khusus('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto . "', '" . $i_supplier_group; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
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
                                    <th class="text-center">Stock</th>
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
                                                <input type="text" class="form-control input-sm text-right qty-sj" id="nquantity<?= $i; ?>" name="nquantity[]" value="<?= $row->n_quantity; ?>" onkeyup="ceksaldo(<?= $i; ?>);" readonly>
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
</form>
<script>
    $(document).ready(function() {
        fixedtable($('#tabledatax'));
        $('.select2').select2();
        showCalendar('.date');
        hitungb();
        hitungold();
        // setTimeout(() => {
        //     // validasiQtySJ();
        // }, 1000)

        $("#submit").on('click', function() {
            let isValid = true;

            let isJasa = $('#f_jasa').val() ?? 'f';
            // console.log(isJasa);

            // validasiQtySJ();
            let jml = parseFloat($('#jml').val());
            for (let i = 1; i < jml; i++) {
                let qtySj = $(`input[id="nquantity${i}"].qty-sj`);
                qtySj = parseFloat(qtySj.val());
                if (isNaN(qtySj) || qtySj < 0) {
                    qtySj = 0;
                }
                
                let qtySpb = $(`input[id="nquantitymemo${i}"]`);
                qtySpb = parseFloat(qtySpb.val());
                if (isNaN(qtySpb) || qtySpb < 0) {
                    qtySpb = 0;
                }

                if (qtySj > qtySpb) {
                    console.log(qtySj, qtySpb); 
                    let product = $(`input[id*="iproduct${i}"]`).val();
                    swal("Maaf", `Quantity pemenuhan ${product} melebihi quantity SPB`);
                    return false;
                }

                let qtySaldo = $(`input[id*="nsaldo${i}"]`);
                qtySaldo = parseFloat(qtySaldo.val());
                if (isNaN(qtySaldo) || qtySaldo < 0) {
                    qtySaldo = 0;
                }

                if (qtySj > qtySaldo
                    && (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f')
                    ) { 
                    // console.log(qtySj, qtySaldo);
                    let product = $(`input[id*="iproduct${i}"]`).val();
                    swal("Maaf", `Quantity pemenuhan ${product} melebihi saldo, quantity akan disesuaikan :(`, "error");
                    $(`input[id="nquantity${i}"].qty-sj`).val(qtySaldo);
                    isValid = false;
                }
            }

            if (isValid === false) {
                return false;
            }
            
            ada = false;
            for (var i = 1; i <= $('#jml').val(); i++) {
                if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
                    swal('Dokumen Referensi sudah pernah dibuat, silahkan dicek kembali');
                    ada = true;
                    return false;
                }
            }
            if (!ada) {
                for (var i = 1; i <= $('#jml').val(); i++) {
                    if (parseFloat($('#sisab' + i).val()) > 0) {
                        cek = true;
                        break;
                    } else {
                        cek = false;
                    }
                }
                if (cek) {                    
                    return swal({
                        title: "Quantity masih belum terpenuhi!",
                        text: "Buat SPB baru?",
                        type: "warning",
                        showCancelButton: true,
                        showCloseButton: true,   // Add this to show close button
                        confirmButtonColor: "#DD6B55",
                        cancelButtonText: "Tidak, hanya Approve!",
                        confirmButtonText: "Ya, Buat SPB baru!",
                        closeOnConfirm: false,
                        closeOnCancel: false,
                        allowOutsideClick: true,
                    }, function(isConfirm) {
                        if (isConfirm) {
                            // hide sweet alert while loading to backend
                            modalSweet = $('.sweet-alert.showSweetAlert.visible');
                            if (modalSweet && modalSweet.length > 0) {
                                modalSweet.hide();
                            }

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
                                    show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group ?>', '#main');
                                    //console.log(result);
                                    //return false;
                                },
                                error: function() {
                                    modalSweet.hide();
                                    swal("Maaf", "Data gagal insert :(", "error");
                                    //console.log(xhr, resp, text);
                                }
                            });
                        } else {
                            /*swal("Dibatalkan", "Anda membatalkan insert spb baru :)", "error");*/
                            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                        }
                    });
                } else {
                     statuschange_khusus('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                }
               
            } else {
                return false;
            }
        });
    });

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

    function validasiQtySJ() {
        let isJasa = $('#f_jasa'+i).val() ?? 'f';

        let jml = parseFloat($('#jml').val());
        for (let i = 1; i < jml; i++) {
            let qtySj = $(`input[id="nquantity${i}"].qty-sj`);
            qtySj = parseFloat(qtySj.val());
            if (isNaN(qtySj) || qtySj < 0) {
                qtySj = 0;
            }

            let qtySpb = $(`input[id="nquantitymemo${i}"]`);
            qtySpb = parseFloat(qtySpb.val());
            if (isNaN(qtySpb) || qtySpb < 0) {
                qtySpb = 0;
            }

            if (qtySj > qtySpb) {
                let product = $(`input[id*="iproduct${i}"]`).val();
                // console.log(qtySj, qtySpb); 
                swal("Maaf", `Quantity pemenuhan ${product} melebihi quantity SPB`);
                return false;
            }

            let qtySaldo = $(`input[id*="nsaldo${i}"]`);
            qtySaldo = parseFloat(qtySaldo.val());
            if (isNaN(qtySaldo) || qtySaldo < 0) {
                qtySaldo = 0;
            }

            if (qtySj > qtySaldo
                && (isJasa == null || isJasa === 'undefined' || isJasa == '' || isJasa == 'f')) { 
                    // console.log(qtySj, qtySaldo);

                let product = $(`input[id*="iproduct${i}"]`).val();
                swal("Maaf", `Quantity pemenuhan ${product} melebihi saldo, quantity akan disesuaikan :(`, "error");
                $(`input[id="nquantity${i}"].qty-sj`).val(qtySaldo);
                return false;
            }
        }
    }

</script>