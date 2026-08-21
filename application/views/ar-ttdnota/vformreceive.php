<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update_receive'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye fa-lg mr-2"></i> &nbsp;
                <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $id_area . "/" . $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp;
                    <?= $title_list; ?>
                </a>
            </div>
            <div class="panel-body">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <input type="text" name="e_bagian_name" id="e_bagian_name" value="<?= $data->e_bagian_name; ?>" readonly class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" readonly value="<?= $data->id; ?>">
                                <input type="text" name="i_document" id="i_document" value="<?= $data->i_document; ?>" readonly class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_document" name="d_document" class="form-control input-sm" readonly value="<?= $data->d_document; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_area" id="id_area" readonly value="<?= $data->id_area; ?>">
                            <input type="text" name="e_area_name" id="e_area_name" value="<?= $data->e_area_name; ?>" readonly class="form-control input-sm" aria-label="Text input with dropdown button">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Tgl Terima</label>
                        <div class="col-sm-3">
                            <input type="text" id="d_receive" name="d_receive" class="form-control input-sm date" required=""
                                value="<?php echo date("d-m-Y"); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '6') { ?>
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update Receive</button>&nbsp;
                            <?php } ?>

                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $id_area . "/" . $dfrom . "/" . $dto; ?>','#main'); return false;"><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="white-box" id="detail">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-11">
                        <h3 class="box-title m-b-0">Detail Nota</h3>
                    </div>
                    <div class="col-sm-1" style="text-align: right;">
                        -
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledetail" class="table color-table inverse-table table-bordered class"
                                cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 3%;">No</th>
                                        <th>No. Nota</th>
                                        <th>Tgl. Nota</th>
                                        <th>Tgl. Jatuh Tempo</th>
                                        <th>Pelanggan</th>
                                        <th class="text-right">Jumlah</th>
                                        <th>Ket</th>
                                        <th class="text-center" width="5%">
                                            <div class="form-check form-switch">
                                                <input type="checkbox" class="form-check-input" id="f_check_all" name="f_check_all">
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0;
                                    if ($datadetail) {
                                        foreach ($datadetail as $key) {
                                            $i++; ?>
                                            <tr id="tr<?= $i; ?>">
                                                <td class="text-center">
                                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                                </td>
                                                <td><?= $key->i_document; ?></td>
                                                <td><input type="hidden" name="id_nota<?= $i; ?>" id="id_nota<?= $i; ?>" value="<?= $key->id_document_ref; ?>">
                                                    <input type="hidden" name="id_ttb_item<?= $i; ?>" id="id_ttb_item<?= $i; ?>" value="<?= $key->id; ?>">
                                                    <span class="d_nota_<?= $i; ?>"><?= $key->d_nota; ?></span>
                                                </td>
                                                <td><input type="hidden" name="d_jatuh_tempo_<?= $i; ?>" id="d_jatuh_tempo_<?= $i; ?>"
                                                        value="<?= $key->d_jatuh_tempo; ?>"><span class="d_jatuh_tempo_<?= $i; ?>"><?= $key->d_jatuh_tempo; ?></span></td>
                                                <td><input type="hidden" name="e_customer_name_<?= $i; ?>" id="e_customer_name_<?= $i; ?>"
                                                        value="<?= $key->e_customer_name; ?>"><span class="e_customer_name_<?= $i; ?>"><?= $key->e_customer_name; ?></span></td>
                                                <td class="text-right"><input type="hidden" class="v_nota" name="v_nota_<?= $i; ?>" id="v_nota_<?= $i; ?>"
                                                        value="<?= $key->v_jumlah; ?>"><span class="text-right v_nota_<?= $i; ?>"><?= number_format($key->v_jumlah); ?></span></td>
                                                <td><input type="hidden" name="e_remark_<?= $i; ?>" id="e_remark_<?= $i; ?>"
                                                        value="<?= $key->e_remark; ?>"><span class="e_remark_<?= $i; ?>"><?= $key->e_remark; ?></span></td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input type="checkbox" class="form-check-input" id="f_check<?= $i ?>" name="f_check<?= $i ?>">
                                                    </div>
                                                </td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="5">Total</th>
                                        <th class="text-right"><span id="jumlah"></span><input type="hidden"
                                                class="form-control form-control-sm text-right" name="v_jumlah"
                                                id="v_jumlah" value="0" readonly></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        d_ttd = new Date();
        showCalendar3('.date', null, null, null);
        hetang();
    });

    function hetang() {
        let v_nota = 0;
        $("#tabledetail tbody tr td .v_nota").each(function() {
            let nilai = parseFloat(formatulang($(this).val()));
            if (isNaN(nilai)) {
                nilai = 0;
            }
            v_nota += nilai;
        });
        $('#jumlah').text(formatcemua(v_nota));
        $('#v_jumlah').val(v_nota);
    }

    $("#f_check_all").click(function() {
        let isChecked = $(this).is(':checked');
        $("input[name*=f_check]").each(function() {
            $(this).prop('checked', isChecked);
            $(this).siblings().val(isChecked ? 't' : 'f');
        })
    });

    function checkedd(those) {
        if ($(those).is(':checked')) {
            $(those).siblings().val('t');
        } else {
            $(those).siblings().val('f');
        }
    }
</script>