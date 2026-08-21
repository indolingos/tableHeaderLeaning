<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $periode; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian</label>
                        <label class="col-sm-3">Area</label>
                        <label class="col-sm-2">Bulan</label>
                        <label class="col-sm-1">Tahun</label>
                        <label class="col-sm-3">Total</label>

                        <div class="col-sm-3">
                            <input type="text" id="i_bagian" name="i_bagian" class="form-control input-sm" required="" disabled="disabled" value="<?= $data->e_bagian_name; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="id_area" name="id_area" class="form-control input-sm" required="" disabled="disabled" value="<?= $data->e_area; ?>">
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="text" id="bulan" name="bulan" class="form-control input-sm" required="" disabled="disabled" value="<?= date('F', strtotime($data->e_periode . '01')) ?>">
                            </div>
                        </div>
                        <div class="col-sm-1">
                            <input type="text" id="tahun" name="tahun" class="form-control input-sm" required="" disabled="disabled" value="<?= date('Y', strtotime($data->e_periode . '01')) ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="total" name="total" class="form-control input-sm text-right" disabled="disabled" value="<?= number_format($data->v_total, 0, ".", ",") ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2"
                                onclick="show('<?= $folder; ?>/cform/index/<?= $periode; ?>','#main'); return false;"> <i
                                    class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Targer Penjualan</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table font-11 success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 30%;">Kota</th>
                        <th class="text-center" style="width: 30%;">Sales</th>
                        <th class="text-center" style="width: 34%;">Target</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0;
                    foreach ($detail as $row) { ?>
                        <tr>
                            <td style="text-align: center;">
                                <spanx><?= $index + 1 ?></spanx>
                            </td>
                            <td>
                                <select name="items[<?= $index ?>][id_city]" class="form-control input-sm select2" disabled>
                                    <option value="<?= $row->id_city ?>" selected><?= $row->i_city . " - " . $row->e_city_name ?></option>
                                </select>
                            </td>
                            <td>
                                <select name="items[<?= $index ?>][id_salesman]" class="form-control input-sm select2" disabled>
                                    <option value="<?= $row->id_salesman ?>" selected><?= $row->i_sales . " - " . $row->e_sales ?></option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][v_target]" class="form-control input-sm target text-right" oninput="onlyangka(this); reformat(this); calculateTotal();" value="<?= number_format($row->v_target, 0, ".", ",") ?>" disabled />
                            </td>
                            <!-- <td><button type="button" class="iBtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>     -->
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/autonumeric@4.5.4"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
    });
</script>
