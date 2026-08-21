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
                            <label class="col-md-4">Bagian Pembuat</label>
                            <label class="col-md-4">Nomor Dokumen</label>
                            <label class="col-md-4">Tanggal Dokumen</label>
                            <div class="col-sm-4">
                                <input type="text" readonly class="form-control input-sm" name="ibagian" id="ibagian" value="<?= $data->e_bagian_name; ?>">
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                            </div>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="idocumentold" id="i_spmbold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="idocument" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= formatdmY($data->d_document); ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-3">
                                <label>Area</label>
                                <input type="text" readonly class="form-control input-sm" name="iarea" id="iarea" value="<?= $data->e_area ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Bagian Penerima</label>
                                <input type="text" readonly name="ebagianreceive" id="ebagianreceive" class="form-control input-sm" value="<?= $data->e_bagian_name_receive ?>">
                                <input type="hidden" readonly name="ibagianreceive" id="ibagianreceive" class="form-control input-sm" value="<?= $data->id_bagian_receive ?>">
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan</label>
                                <textarea id="eremarkh" name="eremarkh" class="form-control" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>
                            <div class="col-sm-3">
                                <label>Keterangan (RFID)</label>
                                <textarea id="e_remark_scan" name="e_remark_scan" class="form-control" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark_scan ?></textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group row">
                            <label class="col-md-12">Tanggal Penerimaan</label>
                            <div class="col-sm-3">
                                <input type="text" id="d_receive" name="d_receive" class="form-control input-sm" required=""  value="<?= date('d-m-Y'); ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-offset-3 col-sm-12">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>Receive</button>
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
                                <th class="text-right" width="8%;">Jml Retur</th>
                                <th class="text-right" width="8%;">Jml Acc</th>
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
                                            <input type="hidden" readonly name="iditem[]" id="iditem<?= $i ?>" class="form-control input-sm" value="<?= $key->id ?>">
                                            <input type="text" readonly name="iproduct[]" id="iproduct<?= $i ?>" class="form-control input-sm" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename. ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>">
                                        </td>
                                        <td><input type="text" id="ndeliverref<?= $i; ?>" readonly class="form-control text-right input-sm" autocomplete="off" name="ndeliverref[]" value="<?= $key->n_retur; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vprice[]" id="vprice<?= $i ?>" value="<?= number_format($key->v_price); ?>"><input type="hidden" id="n_saldo_akhir<?= $i; ?>" readonly class="form-control text-right input-sm" autocomplete="off" name="n_saldo_akhir[]" value="<?= $key->n_saldo_akhir ?>"></td>
                                        <td><input type="text" readonly class="form-control input-sm text-right" name="ndeliver[]" id="ndeliver<?= $i ?>" value="<?= $key->n_acc ?>" onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)"/></td>
                                        <td><input type="text" class="form-control input-sm text-right inputitem" name="nquantityreceive[]" id="nquantityreceive<?= $i ?>" value="<?= $key->n_acc ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' onkeyup="angkahungkul(this);cek2(this, <?= $i ?>)"/></td>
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
                    if ($(this).val() == '' || $(this).val() == null /* || $(this).val() == 0 */) {
                        swal('Quantity Receive Tidak Boleh Kosong Atau 0!');
                        ada = true;
                    }
                });
            });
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
    });

    function cek2(e, i) {
        if(parseInt($(e).val()) > parseInt($(`#ndeliver${i}`).val())) {
            swal('Maaf :(','Jml Kirim '+$('#iproduct'+i).val()+' Tidak Boleh lebih dari Quantity Kirim : '+$('#ndeliver'+i).val()+' !','error');
            $(e).val(parseInt($(`#ndeliver${i}`).val()));
        }
    }


</script>