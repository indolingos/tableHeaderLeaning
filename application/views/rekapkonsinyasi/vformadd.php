<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form id="saveData">

                <!-- TAMPUNG ID ARRAY UNTUK INSERT -->
                <?php foreach ($id_order_kons as $id_order): ?>
                    <input type="hidden" name="id_order_konsinyasi[]" value="<?= $id_order ?>">
                <?php endforeach; ?>

                <!-- HIDDEN ID -->
                <input type="hidden" name="id" id="id" class="form-control input-sm" value="<?= $id ?>" readonly>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= (isset($data->d_document) ? date('d-m-Y', strtotime($data->d_document)) : date('d-m-Y')) ?>" class="form-control input-sm" readonly required>
                            </div>
                            <div class="col-md-8">
                                <label for="i_document">Daftar Order Konsinyasi</label>
                                <input class="form-control input-sm" name="i_document" id="i_document" value="<?= $i_document ?>" readonly>
                            </div>

                            <div class="col-md-12 mt-4">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan (Opsional)"><?= isset($data->e_remark) ? $data->e_remark : '' ?></textarea>
                            </div>
                        </div>
                    </div>

                    <?php if ($id) { ?>
                        <div class="form-group">
                            <div class="row">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <div class="col-sm-4">
                                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <div class="col-sm-6">
                                        <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-4">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm mr-2"><i class="fa fa-lg fa-save mr-2"></i>Simpan</button>
                                </div>
                                <div class="col-sm-4">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                                <div class="col-sm-4">
                                    <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-lg fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <br>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12 mt-4">
                                <table id="tableDetail" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="20%">Kode Produk</th>
                                            <th width="45%">Nama Produk</th>
                                            <th width="10%">Warna Produk</th>
                                            <th width="10%">Size</th>
                                            <th width="10%">Order</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $no = 1;
                                            $total_qty = 0;
                                            foreach($detail->result() as $row) {
                                            $total_qty += $row->n_order ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $row->i_product_base ?></td>
                                                <td><?= $row->e_product_basename ?></td>
                                                <td><?= $row->e_color_name ?></td>
                                                <td><?= $row->e_size_name ?></td>
                                                <td><?= $row->n_order ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-right" colspan="5"><b>Total Qty :</b></td>
                                            <td><b><?= $total_qty ?></b></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

    $(document).ready(function() {

        // EDIT TIDAK DAPAT MERUBAH TGL
        let id = $('#id').val();
        if (!id) {
            // showCalendar2('.tgl', null, 999, null, <?= date_closing($folder) ?>);
            setTimeout(async () => {
                const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
                showCalendar2MaxDate('.tgl',0,null,maxDateTransaksi,true);
            },500);

            $(`#id_bagian, #iarea`).on('change', async function() {
                const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
                showCalendar2MaxDate('.tgl',0,null,maxDateTransaksi,false);
            });
            var today = new Date();
            $('.tgl').datepicker('setStartDate', today);
            $('.tgl').datepicker('setEndDate', today);
        }

        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });
        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });
    });

    $("#submit").click(function(event) {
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
                url: '<?= base_url($folder . '/cform/simpan/'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data.sukses == true) {
                        $('#id').val(data.id);
                        swal("Sukses!", "No Dokumen : " + data.kode +
                            ", Berhasil Disimpan :)", "success");
                        $("input").attr("disabled", true);
                        $("#submit").attr("disabled", true);
                        $("#send").attr("disabled", false);
                    } else if (data.sukses == 'ada') {
                        swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                    } else {
                        swal("Maaf :(", "No Dokumen : " + data.kode +
                            ", Gagal Disimpan :(", "error");
                    }
                },
                error: function() {
                    swal("Maaf", "Data Gagal Disimpan :(", "error");
                }
            });
        });
    });
</script>