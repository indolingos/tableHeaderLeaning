<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #e1f1e4;
    }
</style>

<style>
    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-10 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    /* Button 11 */
    #button-11 .knobs:before,
    #button-11 .knobs:after,
    #button-11 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-11 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-11 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-11 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-11 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-11 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-11 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-11 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    .input-border-wrapper {
        display: inline-block;
        padding: 2.8px;
        border-radius: 7px;
        background: linear-gradient(270deg, #8B0000, #FF4500, #FFD700, #8B0000);
        background-size: 600% 600%;
        animation: burnFlow 8s linear infinite;
    }

    @keyframes burnFlow {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .input-border-wrapper input {
        border: none;
        border-radius: 4px;
        padding: 6px 10px;
        outline: none;
        width: 100%;
        background-color: white;
    }

    .mw-12 {
        min-width: 12rem !important;
    }

    .mw-10 {
        min-width: 10rem !important;
    }

    .mw-10 {
        min-width: 10rem !important;
    }
</style>

<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div id="pesan"></div>
                    <?php if ($head) { ?>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-md-3">Bagian Pembuat</label>
                                <label class="col-md-3">Nomor Dokumen</label>
                                <label class="col-md-2">Tanggal Dokumen</label>
                                <label class="col-md-4">Customer</label>
                                <div class="col-sm-3">
                                    <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                        <?php if ($bagian) {
                                            foreach ($bagian as $row) : ?>
                                                <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $head->i_bagian) { ?> selected <?php } ?>>
                                                    <?= $row->e_bagian_name; ?>
                                                </option>
                                        <?php endforeach;
                                        } ?>
                                    </select>
                                    <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $head->i_bagian; ?>">
                                </div>
                                <div class="col-sm-3">
                                    <div class="input-group">
                                        <input type="hidden" name="id" id="id" class="form-control" value="<?= $head->id; ?>" readonly="">
                                        <input type="hidden" name="idocumentold" id="ifakturold" value="<?= $head->i_document; ?>">
                                        <input type="text" name="idocument" id="ifaktur" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="FP-2010-000001" class="form-control input-sm" value="<?= $head->i_document; ?>" aria-label="Text input with dropdown button">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="ddocument" id="ddocument" class="form-control input-sm date" value="<?= $head->d_document; ?>" readonly="">
                                </div>
                                <div class="col-sm-4">
                                    <!--    <input type="hidden" name="isjaja" id="isjaja" class="form-control" value="" readonly> -->
                                    <input type="hidden" name="id_customer" class="form-control" value="<?= $head->id_customer; ?>" readonly>
                                    <input type="text" name="e_customer_name" class="form-control input-sm" value="<?= $head->e_customer_name; ?>" readonly>
                                    <input type="hidden" name="f_pkp" id="fsupplierpkp" class="form-control" value="<?= $head->f_pkp; ?>" readonly>
                                    <input type="hidden" name="n_customer_toplength" id="n_customer_toplength" class="form-control" value="<?= $head->n_customer_toplength; ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <!-- <label class="col-md-2">Nomor Pajak</label>
                                <label class="col-md-2">Tanggal Pajak</label> -->
                                <!-- <label class="col-md-2">Tgl Terima Faktur</label> -->
                                <!-- <label class="col-md-2">Tgl Jatuh Tempo</label> -->
                                <label class="col-md-3">Area</label>
                                <label class="col-md-3">Salesman</label>
                                <label class="col-md-1">Insentif</label>
                                <label class="col-md-1">Masalah</label>
                                <label class="col-md-4">Keterangan</label>

                                <?php /*
                                <div class="col-sm-2">
                                    <input type="hidden" name="ipajak" id="ipajak" class="form-control" value="<?= $head->i_pajak; ?>">
                                    <input type="hidden" name="dpajak" id="dpajak" class="form-control date" value="<?= $head->d_pajak; ?>">
                                    <input type="text" name="dreceivefaktur" id="dreceivefaktur" class="form-control input-sm date" value="<?= $head->d_terima_faktur; ?>" readonly="" onchange="return tgl_jatuhtempo(this.value);">
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="djatuhtempo" id="djatuhtempo" class="form-control input-sm" value="<?= $head->d_jatuh_tempo; ?>" readonly>
                                </div>
                                */ ?>
                                <div class="col-sm-3">
                                    <input type="text" name="e_area_name" id="e_area_name" class="form-control input-sm" value="<?= $head->e_area; ?>" readonly>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="e_salesman_name" id="e_salesman_name" class="form-control input-sm" value="<?= $head->e_sales; ?>" readonly>
                                </div>
                                <div class="col-sm-1">
                                    <div class="toggle-button-cover">
                                        <div class="button-cover">
                                            <div class="button b2" id="button-10">
                                                <input type="checkbox" class="checkbox" name="f_insentif" id="f_insentif" <?= ($head->f_insentif == 't') ? 'checked' : '' ?>>
                                                <div class="knobs">
                                                    <span>Tidak</span>
                                                </div>
                                                <div class="layer"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-1">
                                    <div class="toggle-button-cover">
                                        <div class="button-cover">
                                            <div class="button b2" id="button-10">
                                                <input type="checkbox" class="checkbox" name="f_masalah" id="f_masalah" <?= ($head->f_masalah == 't') ? 'checked' : '' ?>>
                                                <div class="knobs">
                                                    <span>Tidak</span>
                                                </div>
                                                <div class="layer"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!"><?= $head->e_remark; ?></textarea>
                                </div>
                            </div>
                        </div>

                        <?php if (@$head->id_jenis_pph != null) { ?>
                        
                            <div class="form-group row">
                                <div class="col-md-2">
                                    <label for="id_jenis_pph">Jenis PPH</label>
                                    <input type="hidden" name="id_jenis_pph" id="id_jenis_pph" value="<?= $head->id_jenis_pph ?>" readonly>
                                    <input type="text" class="form-control input-sm" name="e_jenis_name" id="e_jenis_name" value="<?= $head->e_jenis_name ?>" readonly>
                                </div>
                                <div class="col-md-2">
                                    <label for="n_tarif_pph">Tarif PPH (%)</label>
                                    <input type="text" class="form-control input-sm text-right" name="n_tarif_pph" id="n_tarif_pph" value="<?= formatRoundOrInt($head->n_tarif_pph, 2) ?>" readonly>
                                </div>
                                <div class="col-md-2">
                                    <label for="v_tarif_pph">Tarif PPH (Rp)</label>
                                    <input type="text" class="form-control input-sm text-right" name="v_tarif_pph" id="v_tarif_pph" value="<?= formatRoundOrInt($head->v_tarif_pph, 2) ?>" readonly>
                                </div>
                            </div>

                        <?php } ?>

                        
                        <div class="col-md-12">
                            <div class="row">
                                <?php if ($head->i_status == '1' || $head->i_status == '3' || $head->i_status == '7') { ?>
                                    <div class="col-sm-3">
                                        <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return konfirm();"><i class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                    </div>
                                <?php } ?>
                                <div class="col-sm-3">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;"><i class="fa fa-lg fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                </div>
                                <?php if ($head->i_status == '1') { ?>
                                    <div class="col-sm-3">
                                        <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-lg fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-lg fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                    </div>
                                <?php } elseif ($head->i_status == '2') { ?>
                                    <div class="col-sm-3">
                                        <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-lg fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <span class="notekode"><b>Note : </b></span><br>
                        <span class="notekode">* Harga barang jadi yang digunakan adalah harga exclude.</span><br>
                        <span class="notekode">* Jika sudah di terima maka tanggal jatuh tempo adalah tanggal terima + TOP!</span>
                </div>
                <div class="col-md-12">
                <?php
                    } else {
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"6\" style=\"text-align:center;\">Maaf Tidak Ada Data!</td></tr></table>";
                    } ?>
                </div>
            </div>
        </div>
    </div>
    </div>
    <?php
    if ($detail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="3%">No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Harga</th>
                                <th class="text-right">Disc 1</th>
                                <th class="text-right">Disc 2</th>
                                <th class="text-right">Disc 3</th>
                                <th class="text-right">Total</th>
                                <th class="text-right">Harga Jual</th>
                                <th class="text-right">DPP</th>
                                <th class="text-right">PPN</th>
                                <th class="text-right">Netto</th>
                                <th class="text-center">Keterangan</th>
                                <!--  <th class="text-center" width="3%">Act</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $no = 1;
                            $group = "";
                            if ($detail) {
                                foreach ($detail as $key) {
                                    if ($group != $key->id_document_sj) { ?>
                                        <tr class="pudding">
                                            <td colspan="16">Nomor Order : <b><?= $key->i_referensi_opom; ?></b> / Nomor SJ : <b><?= $key->i_document; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal SJ : <b><?= $key->d_document; ?></b></td>
                                        </tr>
                                    <?php $no = 1;
                                    }
                                    $group = $key->id_document_sj;
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no; ?>
                                            <input type="hidden" name="id_item_<?= $i; ?>" value="<?= $key->id; ?>">
                                        </td>
                                        <td><?= $key->i_product; ?></td>
                                        <td><?= $key->e_product_name; ?></td>
                                        <td class="text-right"><?= number_format($key->n_quantity, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->v_price, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->n_diskon1, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->n_diskon2, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->n_diskon3, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->v_total, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->v_dpp, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->v_dpp_new, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->v_ppn, 2); ?></td>
                                        <td class="text-right"><?= number_format($key->v_netto, 2); ?></td>
                                        <td><?= $key->e_remark; ?></td>
                                    </tr>
                            <?php ++$i;
                                    ++$no;
                                }
                            } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Total :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_kotor); ?>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Diskon :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_diskon); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Harga Jual :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_dpp); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">DPP :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_dpp_new); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">PPN :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_ppn); ?></td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-right font-weight-bold" colspan="8">Grand Total :</td>
                                <td class="text-right font-weight-bold"><?= number_format($head->v_bersih); ?></td>
                                <td colspan="6"></td>
                            </tr>
                        </tfoot>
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
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    // function formatNumber(input) {
    //     return input.toLocaleString("en", {
    //         maximumFractionDigits: 2
    //     });
    // }

    $(document).ready(function() {
        // $('#ifaktur').mask('SS-0000-000000S');
        $(".select2").select2();
        // showCalendar('.date',0,null,<?= date_closing($folder); ?>);
        //hitung();
        // tgl_jatuhtempo($('#ddocument').val());
        // number();
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    // $('#ibagian, #ddocument').change(function(event) {
    //     // number();
    //     if ('<?= $this->session->userdata('f_plus_ppn') ?>' == 't') {
    //         set_ppn();
    //     }
    //     //$("#tabledatay > tbody").remove();
    //     //$("#jml").val(0);
    // });

    // /*----------  RUNNING PPN  ----------*/
    // function set_ppn() {
    //     $.ajax({
    //         type: "post",
    //         data: {
    //             'tgl': $('#ddocument').val(),
    //         },
    //         url: '<?= base_url($folder . '/cform/get_ppn'); ?>',
    //         dataType: "json",
    //         success: function(data) {
    //             $('#nppn').val(data);
    //             $('#xppn').text(data);
    //             hitungtotal();
    //         },
    //         error: function() {
    //             swal('Error :)');
    //         }
    //     });
    // }

    // /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    // function number() {
    //     $.ajax({
    //         type: "post",
    //         data: {
    //             'tgl': $('#ddocument').val(),
    //             'ibagian': $('#ibagian').val(),
    //         },
    //         url: '<?= base_url($folder . '/cform/number'); ?>',
    //         dataType: "json",
    //         success: function(data) {
    //             $('#ifaktur').val(data);
    //         },
    //         error: function() {
    //             swal('Error :)');
    //         }
    //     });
    // }

    // /*----------  Jatuh Tempo Berdasarkan Tanggal Nota  ----------*/
    // function tgl_jatuhtempo() {
    //     var ddocument = $('#ddocument').val();
    //     var n_customer_toplength = $('#n_customer_toplength').val();
    //     var a = parseInt(n_customer_toplength);
    //     var arr = ddocument.split("-");
    //     var d = arr[0];
    //     var m = arr[1];
    //     var y = arr[2];
    //     var x = y + " " + m + " " + d;
    //     var date = new Date(x);

    //     date.setDate(date.getDate() + a);
    //     var year = date.getFullYear();
    //     var month = date.getMonth();
    //     var ndate = date.getDate();
    //     var day = new Date(year, month, ndate);
    //     var year1 = day.getFullYear();
    //     var month1 = day.getMonth() + 1;
    //     var mm = ("0" + month1).slice(-2);
    //     var day1 = ("0" + day.getDate()).slice(-2);
    //     dnew = day1 + "-" + mm + "-" + year1;
    //     $('#djatuhtempo').val(dnew);
    // }

    // /*----------  Jatuh Tempo Berdasarkan Tanggal Nota  ----------*/
    // function tgl_jatuhtempo(ddocument) {
    //     var n_customer_toplength = $('#n_customer_toplength').val();
    //     var a = parseInt(n_customer_toplength);
    //     var arr = ddocument.split("-");
    //     var d = arr[0];
    //     var m = arr[1];
    //     var y = arr[2];
    //     var x = y + " " + m + " " + d;
    //     var date = new Date(x);

    //     date.setDate(date.getDate() + a);
    //     var year = date.getFullYear();
    //     var month = date.getMonth();
    //     var ndate = date.getDate();
    //     var day = new Date(year, month, ndate);
    //     var year1 = day.getFullYear();
    //     var month1 = day.getMonth() + 1;
    //     var mm = ("0" + month1).slice(-2);
    //     var day1 = ("0" + day.getDate()).slice(-2);
    //     dnew = day1 + "-" + mm + "-" + year1;
    //     $('#djatuhtempo').val(dnew);
    // }

    // /*----------  HITUNG NILAI  ----------*/
    // function hitungtotal() {
    //     var total = 0;
    //     var totaldis = 0;
    //     var vjumlah = 0;
    //     var dpp = 0;
    //     var ppn = 0;
    //     var grand = 0;
    //     for (var i = 1; i <= $('#jml').val(); i++) {
    //         if (typeof $('#id_product' + i).val() != 'undefined') {
    //             if (!isNaN(parseFloat($('#nquantity' + i).val()))) {
    //                 var qty = parseFloat($('#nquantity' + i).val());
    //             } else {
    //                 var qty = 0;
    //             }

    //             if (!isNaN(parseFloat($('#nquantity_sj' + i).val()))) {
    //                 var qty_sj = parseFloat($('#nquantity_sj' + i).val());
    //             } else {
    //                 var qty_sj = 0;
    //             }

    //             if (qty > qty_sj) {
    //                 swal('Jumlah Quantity tidak boleh melebihi Jumlah SJ : ' + qty_sj);
    //                 $('#nquantity' + i).val(qty_sj);
    //                 qty = qty_sj;
    //                 //break;
    //             }

    //             var jumlah = formatulang($('#vharga' + i).val()) * qty;
    //             var disc1 = formatulang($('#ndisc1' + i).val());
    //             var disc2 = formatulang($('#ndisc2' + i).val());
    //             var disc3 = formatulang($('#ndisc3' + i).val());
    //             if (!isNaN(parseFloat($('#vdiscount' + i).val()))) {
    //                 var disc4 = formatulang($('#vdiscount' + i).val());
    //             } else {
    //                 var disc4 = 0;
    //             }
    //             var ndisc1 = jumlah * (disc1 / 100);
    //             var ndisc2 = (jumlah - ndisc1) * (disc2 / 100);
    //             var ndisc3 = (jumlah - ndisc1 - ndisc2) * (disc3 / 100);

    //             var vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseFloat(disc4));

    //             var vtotal = jumlah - vtotaldis;

    //             $('#vdisc1' + i).val(ndisc1);
    //             $('#vdisc2' + i).val(ndisc2);
    //             $('#vdisc3' + i).val(ndisc3);
    //             $('#vtotaldiskon' + i).val(formatNumber(vtotaldis));
    //             $('#vtotal' + i).val(formatNumber(jumlah));
    //             $('#vtotalnet' + i).val(formatNumber(vtotal));
    //             totaldis += vtotaldis;
    //             vjumlah += jumlah;
    //             total += vtotal;
    //         }
    //     }
    //     $('#nkotor').val(formatNumber(vjumlah));
    //     $('#ndiskontotal').val(formatNumber(totaldis));

    //     dpp = vjumlah - totaldis;
    //     // ppn = dpp * 0.1;
    //     ppn = dpp * (parseFloat($('#nppn').val()) / 100);
    //     grand = dpp + ppn;

    //     $('#nbersih').val(formatNumber(grand));
    //     $('#vdpp').val(formatNumber(dpp));
    //     $('#vppn').val(formatNumber(ppn));
    // }

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#ddocument').val() != '' || $('#ddocument').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                // $("#tabledatay tbody tr").each(function() {
                //     // $(this).find("td select").each(function() {
                //     //     if ($(this).val()=='' || $(this).val()==null) {
                //     //         swal('Barang tidak boleh kosong!');
                //     //         ada = true;
                //     //     }
                //     // });
                //     $(this).find("td .inputitem").each(function() {
                //         if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                //             swal('Quantity Tidak Boleh Kosong Atau 0!');
                //             ada = true;
                //         }
                //     });
                // });
                if (!ada) {
                    swal({
                        title: "Update Data Ini?",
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
                            url: '<?= base_url($folder . '/cform/update/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    $('#id').val(data.id);
                                    swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                } else {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Disimpan :(", "error");
                                }
                            },
                            error: function() {
                                swal("Maaf", "Data Gagal Diupdate :(", "error");
                            }
                        });
                    });
                } else {
                    return false;
                }
            }
        } else {
            swal('Data Header Masih Ada yang Kosong!');
            return false;
        }
    })

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });



    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    // $('#ceklis').click(function(event) {
    //     if ($('#ceklis').is(':checked')) {
    //         $("#ifaktur").attr("readonly", false);
    //     } else {
    //         $("#ifaktur").attr("readonly", true);
    //         $("#ada").attr("hidden", true);
    //         number();
    //     }
    // });

    // /*----------  CEK NO DOKUMEN  ----------*/
    // $("#ifaktur").keyup(function() {
    //     $.ajax({
    //         type: "post",
    //         data: {
    //             'kode': $(this).val(),
    //             'ibagian': $('#ibagian').val(),
    //         },
    //         url: '<?= base_url($folder . '/cform/cekkode'); ?>',
    //         dataType: "json",
    //         success: function(data) {
    //             if (data == 1 && ($('#ifaktur').val() != $('#ifakturold').val())) {
    //                 $("#ada").attr("hidden", false);
    //                 $("#submit").attr("disabled", true);
    //             } else {
    //                 $("#ada").attr("hidden", true);
    //                 $("#submit").attr("disabled", false);
    //             }
    //         },
    //         error: function() {
    //             swal('Error :)');
    //         }
    //     });
    // });
</script>