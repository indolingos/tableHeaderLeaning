<!-- <form id="submit" method="post" action="<?= $folder; ?>/cform/insertspbnew"> -->
<form id="form" action="" method="post">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Area</label>
                            <div class="col-sm-3">
                                <select name="ibagian" disabled required="" id="ibagian" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian ? 'selected' : '') ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                    <input type="hidden" name="isjpold" id="isjpold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="isjp" id="isjp" required="" readonly="" autocomplete="off" onkeyup="gede(this);" value="<?= $data->i_document; ?>" maxlength="17" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <!-- <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span> -->
                                </div>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="ddocument" required="" name="ddocument" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data->d_document)); ?>" readonly>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="earea" name="earea" class="form-control input-sm" value="<?= $data->e_area ?>" readonly>
                                <input type="hidden" id="iarea" name="iarea" class="form-control input-sm" value="<?= $data->id_area ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-2">Tanggal Referensi</label>
                            <label class="col-md-3">Bagian Penerima</label>
                            <label class="col-md-4">Keterangan</label>
                            <div class="col-sm-3">
                                <input type="text" id="idokreferensi" name="idokreferensi" class="form-control input-sm" value="<?= $data->i_referensi ?>" readonly>
                                <input type="hidden" id="ireferensi" name="ireferensi" class="form-control input-sm" value="<?= $data->id_document_reff ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" id="dreferensi" name="dreferensi" class="form-control input-sm" value="<?= $data->d_referensi ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" readonly name="ibagianreceive" id="ibagianreceive" class="form-control input-sm" value="<?= $data->ebagian_reff ?>">
                            </div>
                            <div class="col-sm-4">
                                <textarea id="eremark" name="eremark" readonly class="form-control" placeholder="Isi Keterangan Jika Ada!"><?= $data->e_remark ?></textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Total Harga</label>
                                <input type="text" readonly name="totalharga" id="totalharga" class="form-control input-sm" value="<?= number_format($data->v_total_harga) ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Total Harga Terima</label>
                                <input type="text" readonly name="totalhargareceive" id="totalhargareceive" class="form-control input-sm" value="<?= number_format($data->v_total_harga) ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Tanggal Penerimaan</label>
                                <input type="text" id="d_receive" name="d_receive" class="form-control input-sm" required=""  value="<?= date('d-m-Y'); ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan (RFID)</label>
                                <textarea id="e_remark_scan" name="e_remark_scan" readonly class="form-control" placeholder="Informasi RFID" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                        <?php if ($is_rfid) { ?>
                            <div class="form-group row">
                                <div class="col-sm-offset-3 col-sm-12">
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>Receive</button>
                                    <button type="button" id="submit-rfid" class="btn btn-warning btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>Receive (RFID)</button>
                                </div>
                            </div>
                        <?php } else {  ?>
                            <div class="form-group row">
                                <div class="col-sm-offset-3 col-sm-12">
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>Receive</button>
                                </div>
                            </div>
                        <?php } ?>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-5">
                <h3 class="box-title m-b-0">Detail Barang</h3>
                <div class="m-b-0">
                </div>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%;">No</th>
                                <th class="text-center" width="8%;">Kode</th>
                                <th class="text-center" width="30%;">Nama Barang</th>
                                <th class="text-center" width="8%;">Warna</th>
                                <th class="text-center" width="8%;">Size</th>
                                <th class="text-right" width="8%;">Jml Acc</th>
                                <th class="text-right" width="8%;">Jml Kirim</th>
                                <th class="text-right" width="8%;">Jml Terima</th>
                                <th class="text-center" width="20%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($datadetail->num_rows() > 0) {
                                foreach ($datadetail->result() as $key) {
                                    $i++; ?>
                                    <tr class="tr<?= $i; ?>">
                                        <td class="text-center no">
                                            <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                        </td>
                                        <td colspan="4">
                                            <input type="hidden" readonly name="idproduct[]" id="idproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->id_product ?>">
                                            <input type="hidden" readonly name="iditem[]" id="iditem<?= $i ?>" class="form-control input-sm" value="<?= $key->iditem ?>">
                                            <input type="hidden" readonly name="id_spmb_item[]" id="id_spmb_item<?= $i ?>" class="form-control input-sm" value="<?= $key->id_spmb_item ?>">
                                            <input type="text" readonly name="iproduct[]" id="iproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename. ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>">
                                        </td>
                                        <td><input type="text" id="ndeliverref<?= $i; ?>" readonly class="form-control text-right input-sm" autocomplete="off" name="ndeliverref[]" value="<?= $key->nquantity_permintaan; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vprice[]" id="vprice<?= $i ?>" value="<?= number_format($key->v_price); ?>"><input type="hidden" id="n_saldo_akhir<?= $i; ?>" readonly class="form-control text-right input-sm" autocomplete="off" name="n_saldo_akhir[]" value="<?= $key->n_saldo_akhir ?>"></td>
                                        <td><input type="text" readonly class="form-control input-sm text-right" name="ndeliver[]" id="ndeliver<?= $i ?>" value="<?= $key->n_quantity ?>" onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)"/></td>
                                        <td><input type="text" class="form-control input-sm text-right inputitem" name="nquantityreceive[]" id="nquantityreceive<?= $i ?>" value="<?= $key->n_quantity ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)"/></td>
                                        <td><input type="text" readonly class="form-control input-sm" name="eremarkitem[]" id="eremarkitem<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>"></td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
</form>
<script>
    $(document).ready(function() {
        fixedtable($('#tabledatax'));
        $('.select2').select2();
        
        $('#d_receive').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('ddocument').value,
        });

        $("#submit").on('click', function() {
            let ada = false;
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                        swal('Quantity Receive Tidak Boleh Kosong Atau 0!');
                        ada = true;
                    }
                });
            });
            console.log('masuk ganich');
            if (ada) {
                return false;
            }


            let data_item = [];
            /* swal({
                title: "Konfirmasi Terima!",
                text: "",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                cancelButtonText: "Tidak",
                confirmButtonText: "Ya",
                closeOnConfirm: false,
                closeOnCancel: false
            }, function(isConfirm) {
                if (isConfirm) { */
                    for (var i = 1; i <= $('#jml').val(); i++) { 
                        data_item = [
                            ...data_item,
                            {
                                id: $(`#id`).val(),
                                id_item: $(`#iditem${i}`).val(),
                                ndeliver: $(`#ndeliver${i}`).val(),
                                nquantityreceive: $(`#nquantityreceive${i}`).val(),
                                id_spmb_item : $(`#id_spmb_item${i}`).val()
                            }
                        ];
                    }
                    $.ajax({
                        url: '<?= base_url($folder . '/cform/receive_save/'); ?>',
                        type: "POST", // type of action POST || GET
                        dataType: 'json', // data type
                        data: $("#form").serialize()+'&data='+JSON.stringify(data_item), // post data || get data
                        success: function(data) {
                            // you can see the result from the console
                            // tab of the developer tools
                            statuschange('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                            swal("Insert!", "Data berhasil Di insert :)", "success");
                            show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>', '#main');
                            //console.log(result);
                            //return false;
                        },
                        error: function() {
                            swal("Maaf", "Data gagal insert :(", "error");
                            //console.log(xhr, resp, text);
                        }
                    });
                /* } else {
                    swal.close(); return false;
                }
            }); */
            
        });

        $("#submit-rfid").on('click', function() {
            let ada = false;
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                        swal('Quantity Receive Tidak Boleh Kosong Atau 0!');
                        ada = true;
                    }
                });
            });
            if (ada) {
                return false;
            }

            let data_item = [];
            for (var i = 1; i <= $('#jml').val(); i++) { 
                data_item = [
                    ...data_item,
                    {
                        id: $(`#id`).val(),
                        id_item: $(`#iditem${i}`).val(),
                        ndeliver: $(`#ndeliver${i}`).val(),
                        nquantityreceive: $(`#nquantityreceive${i}`).val(),
                        id_spmb_item : $(`#id_spmb_item${i}`).val()
                    }
                ];
            }
            $.ajax({
                url: '<?= base_url($folder . '/cform/receive_save'); ?>',
                type: "POST", // type of action POST || GET
                dataType: 'json', // data type
                data: $("#form").serialize()+'&data='+JSON.stringify(data_item)+'&is_rfid=1',
                success: function(data) {
                    statuschange('<?= $folder; ?>', $('#id').val(), '6', '<?= $dfrom . "','" . $dto; ?>');
                    swal("Insert!", "Data berhasil Di insert :)", "success");
                    show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>', '#main');
                },
                error: function() {
                    swal("Maaf", "Data gagal insert :(", "error");
                }
            });
            
        });
    });

    function cek2(e, i) {
        if(parseInt($(e).val()) > parseInt($(`#ndeliver${i}`).val())) {
            swal('Maaf :(','Jml Terima '+$('#iproduct'+i).val()+' Tidak Boleh lebih dari Jml Kirim : '+$('#ndeliver'+i).val()+' !','error');
            $(e).val(parseInt($(`#ndeliver${i}`).val()));
        }
        hitungTotalHarga();
    }

    function hitungTotalHarga() {
        let rows = $(`#tabledatax tbody tr`);
        let total = 0;
        rows.each((i, e) => {
            let qty = parseFloat($(e).find('input[name*="nquantityreceive"]').val());
            let harga = parseFloat(formatulang($(e).find('input[name*="vprice"]').val()));
            
            let subtotal = qty * harga;
            
            total += subtotal;
        });
        console.log(total)
        $(`#totalhargareceive`).val(formatcemua(total));
    }


</script>