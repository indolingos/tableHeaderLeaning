<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>
                <input type="hidden" id="id_document_ref" name="id_document_ref" value="<?= $data->id_document_ref ?>" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly>
                                <option value="<?= $data->i_bagian ?>" selected><?= $data->e_bagian_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="<?= $data->i_document ?>">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm date" required="" readonly value="<?php echo date("d-m-Y", strtotime($data->d_document)); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" required readonly>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Nota</label>
                        <label class="col-md-3">Tanggal Nota</label>
                        <label class="col-md-3">Nomor BTB</label>
                        <label class="col-md-3">Tanggal BTB</label>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document_ref" id="i_document_ref" class="form-control input-sm" value="<?= $data->i_document_ref ?>" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="d_document_ref" id="d_document_ref" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_document_ref)) ?>" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document_btb" id="i_document_btb" class="form-control input-sm" value="<?= $data->i_document_btb ?>" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="d_document_btb" id="d_document_btb" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_document_btb)) ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-6">
                            <textarea placeholder="Isi Keterangan Jika Ada!!!" id="e_remark" name="e_remark" class="form-control"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2" onclick="return konfirm();"><i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                        <?php } ?>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 8%;">Kode Barang</th>
                        <th class="text-center" style="width: 42%;">Nama Barang</th>
                        <th class="text-center" style="width: 8%;">Qty (BTB)</th>
                        <th class="text-center" style="width: 8%;">Qty Retur</th>
                        <th class="text-center" style="width: auto;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0;
                    foreach ($detail as $row) { ?>
                        <tr>
                            <td>
                                <?= $index + 1 ?>
                                <input type="hidden" id="id_product_base_<?= $index ?>" name="items[<?= $index ?>][id_product_base]" value="<?= $row->id_product_base ?>" readonly>
                            </td>
                            <td><input type="text" class="form-control input-sm" id="i_product_base_<?= $index ?>" name="items[<?= $index ?>][i_product_base]" value="<?= $row->i_product_base ?>" readonly></td>
                            <td><input type="text" class="form-control input-sm" id="e_product_base_<?= $index ?>" name="items[<?= $index ?>][e_product_base]" value="<?= $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name ?>" readonly></td>
                            <td><input type="text" class="form-control input-sm text-right" id="n_quantity_btb_<?= $index ?>" name="items[<?= $index ?>][n_quantity_btb]" value="<?= $row->n_quantity_ref ?>" readonly></td>
                            <td><input type="text" class="form-control input-sm text-right" id="n_quantity_<?= $index ?>" name="items[<?= $index ?>][n_quantity]" value="<?= $row->n_quantity ?>" onkeyup="angkahungkul(this);"></td>
                            <td><input type="text" class="form-control input-sm" id="e_remark_<?= $index ?>" name="items[<?= $index ?>][e_remark]" value="<?= $row->e_remark  ?>"></td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();

        // select2 readonly
        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
        });


        // showCalendar('.date', 1830, 0, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#i_bagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#i_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });

        $('input[name*="[n_quantity]"]').each(function() {
            const t = $(this);
            t.on('keyup', function() {
                const nQtyBtb = parseFloat(t.closest('tr').find('input[name*="[n_quantity_btb]"]').val()) || 0;

                let value = parseFloat(t.val()) || 0;
                if (isNaN(value)) {
                    value = 0
                }

                if (value > nQtyBtb) {
                    t.val(nQtyBtb);
                    swal("Perhatian", "Tidak Bisa Melebihi Quantity BTB!", "info");
                    return false;
                }
            })
        })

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

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    function konfirm() {
        let jml = 0;
        $('input[name*="[n_quantity]"]').each(function() {
            const t = $(this);
            let value = parseFloat(t.val()) || 0;
            if (isNaN(value)) {
                value = 0
            }
            jml += value;
        })

        if (jml == 0) {
            swal('Jumlah Retur Tidak Boleh 0!');
            return false;
        }
    }
</script>