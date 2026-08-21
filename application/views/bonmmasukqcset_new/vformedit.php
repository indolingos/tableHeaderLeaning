<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main');" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">

                    <div class="form-group row">
                        <label class="col-sm-3">Bagian Pembuat</label>
                        <label class="col-sm-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Pengirim</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" value="<?= $data->e_bagian_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" class="form-control input-sm" id="id" name="id" value="<?= $data->id; ?>" readonly>
                            <input type="text" class="form-control input-sm" name="idocument" value="<?= $data->i_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" required="" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" value="<?= $data->e_pengirim_name; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3">Nomor Referensi</label>
                        <label class="col-md-6">Keterangan</label>
                        <label class="col-md-3">Nomor OM: <span class="font-italic text-danger">(Opsional)</span></label>
                        <div class="col-sm-3" id="eks">
                            <input type="text" class="form-control input-sm" value="<?= $data->i_document_reff . ' | ' . $data->d_document_reff . ' | ' . $data->e_jenis_name; ?>" readonly>
                        </div>
                        <div class="col-sm-6">
                            <textarea type="text" name="e_remark" placeholder="Isi keterangan jika ada!!!" class="form-control input-sm" maxlength="250"><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="i_document_om" name="i_document_om" class="form-control input-sm" value="<?= @$data->i_document_om ?>" placeholder="OM-YYMM-PCK-0001">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return konfirm();"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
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
        <div class="col-sm-3">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr class="">
                            <th width="3%;" class=" text-center">No</th>
                            <th style="width:50%">Nama Panel</th>
                            <th width="" class=" text-right">Qty Penyusun</th>
                            <th width="" class=" text-right">Qty Kirim</th>
                            <th width="" class=" text-right">Qty Terima</th>
                            <th width="" class=" text-right">Qty BS</th>
                            <th width="10%;">Ket</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $group = '';
                        if ($datadetail) {
                            foreach ($datadetail as $key) {
                                $kode = $key->id_product_wip;
                                $i++;
                                if ($group != $key->id_product_wip) { ?>
                                    <tr class="table-active">
                                        <td class="text-center">
                                            <i class="fa fa-plus-circle fa-lg text-success" aria-hidden="true"></i><br>
                                            <i class="fa fa-minus-circle fa-lg text-info" aria-hidden="true"></i>
                                        </td>
                                        <td colspan="3"><?= $key->i_product_wip ?> - <?= $key->e_product_wipname ?> - <?= $key->e_color_name ?> - <?= $key->e_size_remark ?> <br> <?= $key->i_material ?> - <?= $key->e_material_name ?></td>
                                        <td>
                                            <input
                                                type="text"
                                                class="form-control input-sm text-right"
                                                id="n_qty_wip${no}"
                                                placeholder="0"
                                                value="0"
                                                onblur="if(this.value==''){this.value='0';}"
                                                onfocus="if(this.value=='0'){this.value='';}"
                                                onkeypress="return hanyaAngka(event);"
                                                onkeyup="set(<?= $key->id_product_wip ?>, this.value);">
                                        </td>
                                        <td colspan="3"></td>
                                    </tr>
                                <?php }
                                $group = $key->id_product_wip;

                                ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                    </td>
                                    <td>
                                        <input class="form-control input-sm" readonly id="iproduct<?= $i; ?>" name="iproduct<?= $i; ?>" value="<?= $key->i_panel . ' - ' . $key->bagian; ?>">
                                        <input hidden class="form-control input-sm" readonly id="id_item<?= $i; ?>" name="id_item<?= $i; ?>" value="<?= $key->id_item; ?>">
                                    </td>
                                    <td><input class="form-control input-sm text-right" readonly id="qty_penyusun<?= $i; ?>" name="qty_penyusun<?= $i; ?>" value="<?= $key->n_quantity_penyusun; ?>"></td>
                                    <td><input class="form-control input-sm text-right" readonly id="sisa<?= $i; ?>" name="sisa<?= $i; ?>" value="<?= $key->keluar; ?>"></td>
                                    <td><input class="form-control input-sm text-right <?= $key->id_product_wip; ?>" id="nquantity<?= $i; ?>" placeholder="0" name="nquantity<?= $i; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->masuk; ?>" onkeypress="return hanyaAngka(event);" onkeyup="ceksaldo(<?= $i; ?>);"></td>
                                    <td><input class="form-control input-sm text-right" id="nquantity_bs<?= $i; ?>" placeholder="0" name="nquantity_bs<?= $i; ?>" readonly value="<?= $key->keluar - $key->masuk; ?>"></td>
                                    <td><input class="form-control input-sm" id="e_remark_item<?= $i; ?>" name="e_remark_item<?= $i; ?>" value="<?= $key->e_remark; ?>"></td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
<?php } ?>
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
        var $table = $('#tabledatax');

        function buildTable(elm) {
            elm.bootstrapTable('destroy').bootstrapTable({
                height: 400,
                search: false,
                showColumns: false,
                fixedColumns: true,
            })
        }

        $(function() {
            buildTable($table)
        })

        $('.select2').select2();
        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    function ceksaldo(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#sisa' + i).val())) {
            swal('Qty terima tidak boleh lebih dari qty Kirim!!!');
            $('#nquantity' + i).val($('#sisa' + i).val());
        }

        if (!isNaN(parseFloat($('#nquantity' + i).val()))) {
            $('#nquantity_bs' + i).val(parseFloat($('#sisa' + i).val()) - parseFloat($('#nquantity' + i).val()));
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("hidden", false);

    }); */

    function konfirm() {
        var jml = $('#jml').val();
        if ($('#ireffeks').val() != '') {
            if (jml == 0) {
                swal('Isi data item minimal 1 !!!');
                return false;
            } else {
                var jumlah = 0;
                for (i = 1; i <= jml; i++) {

                    if ($('#nquantity' + i).val() != '' && $('#nquantity' + i).val() != null) {
                        jumlah = jumlah + parseFloat($('#nquantity' + i).val());
                    }

                }

                if (jumlah == 0) {
                    swal('Data item masih ada yang salah !!!');
                    return false;
                } else {
                    return true;
                }
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    }

    function getRawQtyTerima(qtyPenyusun, qtyTerima) {
        return qtyPenyusun * qtyTerima;
    };

    function set(kode, value) {
        console.log(kode, value);

        let elementTerima = $('.' + kode);

        elementTerima.each(function() {
            let penyusun = $(this).closest('tr').find('input[name*="qty_penyusun"]').val();
            let qty = getRawQtyTerima(penyusun, value);
            $(this).val(qty);
        });

        for (let i = 1; i <= $('#jml').val(); i++) {
            ceksaldo(i);
        }
    }
</script>