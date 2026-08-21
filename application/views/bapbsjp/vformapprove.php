<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>" readonly>
                <div class="col-sm-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3">Nomor Dokumen</label>
                        <label class="col-md-3">Tanggal Dokumen</label>
                        <label class="col-md-3">Area</label>
                        <div class="col-sm-3">
                            <select name="i_bagian" id="i_bagian" class="form-control select2" readonly>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row): ?>
                                        <option value="<?= $row->i_bagian; ?>" <?= $row->i_bagian == $data->i_bagian ? 'selected' : '' ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="i_document" id="i_document" readonly="" autocomplete="off" class="form-control input-sm" value="<?= $data->i_document ?>">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input id="d_document" name="d_document" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data->d_document)) ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2" readonly>
                                <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kirim Via</label>
                        <label class="col-md-3">Kirim Ke</label>
                        <label class="col-md-3">Nama Sopir</label>
                        <label class="col-md-3">No Polisi</label>
                        <div class="col-sm-3">
                            <select name="id_shipment_list_via" id="id_shipment_list_via" class="form-control select2" readonly>
                                <option value="<?= $data->id_shipment_list_via ?>" selected><?= $data->e_shipment_list_via_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_shipment_list" id="id_shipment_list" class="form-control select2" readonly>
                                <option value="<?= $data->id_shipment_list ?>" selected><?= $data->e_shipment_list_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_sopir_name" name="e_sopir_name" value="<?= $data->e_sopir_name ?>" class="form-control input-sm" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_nomor_polisi" name="e_nomor_polisi" value="<?= $data->e_nomor_polisi ?>" class="form-control input-sm" placeholder="D 1234 AB" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" class="form-control input-sm" placeholder="Keterangan" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <button type="button" class="btn btn-warning btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                            <button type="button" class="btn btn-danger btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                            <button type="button" class="btn btn-success btn-rounded btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail_do">
    <div class="row">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0" style="padding-bottom: 1rem;">Detail Delivery Order (DO)</h3>
        </div>
        <div class="col-sm-7">
            <button type="button" id="addrow_do" class="btn btn-success btn-sm float-right d-none"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledata_do" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3rem;">No</th>
                            <th class="text-center" style="min-width: 18rem;">Nomor Dokumen</th>
                            <th class="text-center" style="width: 16rem;">Tanggal Dokumen</th>
                            <th class="text-center" style="width: 16rem;">Total</th>
                            <th class="text-center" style="width: auto;">Keterangan</th>
                            <th class="text-center d-none" style="width: 3rem;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0;
                        foreach (@$datadetail as $item) { ?>
                            <tr>
                                <td><span class="number"><?= $index + 1 ?></span></td>
                                <td>
                                    <select id="id_document_ref_<?= $index ?>" name="items[<?= $index ?>][id_document_ref]" class="select2 input-sm" style="width:100%;" disabled>
                                        <option value="<?= $item->id_document_ref ?>" selected><?= $item->i_document ?></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="d_document_ref_<?= $index ?>" name="items[<?= $index ?>][d_document_ref]" class="form-control input-sm" value="<?= date('d-m-Y', strtotime($item->d_document)) ?>" readonly />
                                </td>
                                <td>
                                    <input type="text" id="v_total_<?= $index ?>" name="items[<?= $index ?>][v_total]" class="form-control input-sm text-right" value="<?= formatRoundOrInt($item->v_total) ?>" readonly />
                                </td>
                                <td>
                                    <input type="text" id="e_remark_<?= $index ?>" name="items[<?= $index ?>][e_remark]" class="form-control input-sm" style="width: 100%;" value="<?= $item->e_remark ?>" readonly />
                                </td>
                                <td class="d-none">
                                    <button type="button" id="btn_del_do_<?= $index ?>" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php $index++;
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total</th>
                            <th colspan="1" class="text-right">
                                <input type="text" name="grand_total_do" id="grand_total_do" value="<?= formatRoundOrInt($data->v_total) ?>" class="form-control input-sm text-right" readonly>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail_ekspedisi">
    <div class="row">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0" style="padding-bottom: 1rem;">Detail Ekspedisi</h3>
        </div>
        <div class="col-sm-7">
            <button type="button" id="addrow_ekspedisi" class="btn btn-info btn-sm float-right d-none"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledata_ekspedisi" class="table color-table info-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 3rem;">No</th>
                            <th class="text-center" style="min-width: 32rem;">Nama Ekspedisi</th>
                            <th class="text-center" style="width: auto;">Keterangan</th>
                            <th class="text-center d-none" style="width: 3rem;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index_ekspedisi = 0;
                        foreach (@$datadetail_ekspedisi as $item_ekspedisi) { ?>
                            <tr>
                                <td><span class="number"><?= $index_ekspedisi + 1 ?></span></td>
                                <td>
                                    <select id="id_shipment_list_ekspedisi_<?= $index_ekspedisi ?>" name="items_ekspedisi[<?= $index_ekspedisi ?>}][id_shipment_list_ekspedisi]" class="select2 input-sm" style="width: 100%" disabled>
                                        <option value="<?= $item_ekspedisi->id_shipment_list_ekspedisi ?>" selected>
                                            <?= $item_ekspedisi->i_sl_ekspedisi . ' - ' . $item_ekspedisi->e_sl_ekspedisi . ' - ' . $item_ekspedisi->e_sl_ekspedisi_address ?>
                                        </option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="e_remark_<?= $index_ekspedisi ?>" name="items_ekspedisi[<?= $index_ekspedisi ?>}][e_remark]" class="form-control input-sm" style="width: 100%;" value="<?= $item_ekspedisi->e_remark ?>" readonly />
                                </td>
                                <td>
                                    <button type="button" id="btn_del_ekspedisi_<?= $index_ekspedisi ?>" title="Delete" class="ibtnDel btn btn-circle btn-danger d-none"><i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php $index_ekspedisi++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</from>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');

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
        })
    });
</script>