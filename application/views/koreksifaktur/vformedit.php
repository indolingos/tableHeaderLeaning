<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 14px;
        background-color: #e1f1e4;
    }
</style>
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
                </div>
                <div class="panel-body">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <?php if ($head) {
                        ?>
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
                                        <input type="text" name="idocument" id="ifaktur" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="FP-2010-000001" maxlength="30" class="form-control input-sm" value="<?= $head->i_document; ?>" aria-label="Text input with dropdown button">
                                        <span class="input-group-addon">
                                            <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                        </span>
                                    </div>
                                    <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                    <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                                </div>
                                <div class="col-sm-2">
                                    <input type="text" name="ddocument" id="ddocument" class="form-control input-sm" value="<?= $head->d_document; ?>" readonly="">
                                </div>
                                <div class="col-sm-4">
                                    <!--    <input type="hidden" name="isjaja" id="isjaja" class="form-control" value="" readonly> -->
                                    <input type="hidden" name="id_customer" id="id_customer" class="form-control" value="<?= $head->id_customer; ?>" readonly>
                                    <input type="text" name="e_customer_name" class="form-control input-sm" value="<?= $head->e_customer_name; ?>" readonly>
                                    <input type="hidden" name="f_pkp" id="fsupplierpkp" class="form-control" value="<?= $head->f_pkp; ?>" readonly>
                                    <input type="hidden" name="n_customer_toplength" id="n_customer_toplength" class="form-control" value="<?= $head->n_customer_toplength; ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <?php /*
                                <label class="col-md-3">Tgl Terima Faktur</label>
                                <label class="col-md-3">Tgl Jatuh Tempo</label>
                                */ ?>
                                <label class="col-md-12">Keterangan</label>
                                <?php /*
                                <div class="col-sm-3">
                                    <input type="text" name="dreceivefaktur" id="dreceivefaktur" class="form-control input-sm date" value="<?= $head->d_terima_faktur; ?>" readonly="" onchange="return tgl_jatuhtempo(this.value);">
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" name="djatuhtempo" id="djatuhtempo" class="form-control input-sm" value="<?= $head->d_jatuh_tempo; ?>" readonly>
                                </div>
                                */ ?>
                                <div class="col-sm-6">
                                    <input type="hidden" name="ipajak" id="ipajak" class="form-control" value="<?= $head->i_pajak; ?>">
                                    <input type="hidden" name="dpajak" id="dpajak" class="form-control date" value="<?= $head->d_pajak; ?>">
                                    <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!" readonly><?= $head->e_remark; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row">
                                <!-- <label class="col-md-3">Nomor Pajak</label> -->
                                <label class="col-md-3">Tgl Koreksi</label>
                                <label class="col-md-9">Alasan Revisi</label>
                                <?php /*
                                <div class="col-sm-3">
                                    <input type="text" name="i_pajak" id="i_pajak" class="form-control input-sm" value="<?= $head->i_pajak ?>" readonly>
                                </div>
                                */ ?>
                                <div class="col-sm-3">
                                    <?php $d_koreksi = ($head->d_koreksi != null) ? date('d-m-Y', strtotime($head->d_koreksi)) : '-'; ?>
                                    <input type="text" name="d_koreksi" id="d_koreksi" class="form-control input-sm" value="<?= $d_koreksi ?>" readonly>
                                </div>
                                <div class="col-sm-9">
                                    <textarea class="form-control input-sm" name="e_koreksi_alasan" placeholder="Tidak boleh kosong!" required><?= @$head->e_koreksi_alasan ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-lg fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                    <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-lg fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                </div>
                            </div>
                    </div>
                    <div class="col-md-12">
                        <span class="notekode"><b>Note : </b></span><br>
                        <span class="notekode">* Harga barang jadi yang digunakan adalah harga exclude.</span><br>
                        <span class="notekode">* Harga sesuai dengan harga ketika membuat sj!</span><br>
                        <span class="notekode">* Tanggal jatuh tempo adalah tanggal nota + TOP!</span><br>
                        <span class="notekode">* Jika sudah di terima maka tanggal jatuh tempo adalah tanggal terima + TOP!</span>ss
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
    <?php $i = 0;
    $group = "";
    $no = 0;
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
                                <th class="text-center" width="35%;">Barang</th>
                                <th class="text-center" width="8%">Qty</th>
                                <th class="text-center" width="8%">Harga</th>
                                <th class="text-center" width="16%;">Disc 123 (%)</th>
                                <th class="text-center" width="8%">Disc (Rp.)</th>
                                <th class="text-center" width="8%">Total</th>
                                <th class="text-center" width="20%">Keterangan</th>
                                <th class="text-center" width="3%">Act</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($detail as $key) {
                                $no++;
                                $total = round($key->v_price * $key->n_quantity);
                                if ($group == "") { ?>
                                    <tr class="pudding">
                                        <td colspan="9">Nomor SJ : <b><?= $key->i_document; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal SJ : <b><?= $key->d_document; ?></b></td>
                                    </tr>
                                    <?php } else {
                                    if ($group != $key->id_document) { ?>
                                        <tr class="pudding">
                                            <td colspan="9">Nomor SJ : <b><?= $key->i_document; ?></b> &nbsp;&nbsp;-&nbsp;&nbsp; Tanggal SJ : <b><?= $key->d_document; ?></b></td>
                                        </tr>
                                <?php $no = 1;
                                    }
                                }
                                $group = $key->id_document; ?>
                                <tr>
                                    <td class="text-center">
                                        <spanx id="snum<?= $i; ?>"><?= $no; ?></spanx>
                                    </td>
                                    <td><input type="text" readonly class="form-control input-sm" name="i_product_base<?= $i; ?>" id="i_product_base<?= $i; ?>" value='<?= "$key->i_product_base - $key->e_product_basename - $key->e_color_name $key->e_size_remark" ?>' />
                                        <input type="hidden" readonly class="form-control input-sm" name="e_product<?= $i; ?>" id="e_product<?= $i; ?>" value="<?= $key->e_product_basename; ?>" />
                                        <input type="hidden" readonly class="form-control input-sm" name="id_document<?= $i; ?>" id="id_document<?= $i; ?>" value="<?= $key->id_document; ?>" />
                                        <input type="hidden" readonly class="form-control input-sm" name="id_product<?= $i; ?>" id="id_product<?= $i; ?>" value="<?= $key->id_product; ?>" />
                                        <input type="hidden" readonly class="form-control input-sm" name="id_document_refferensi<?= $i; ?>" id="id_document_refferensi<?= $i; ?>" value="<?= $key->id_document_refferensi; ?>" />
                                    </td>
                                    <td>
                                        <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off"
                                            name="nquantity<?= $i; ?>" value="<?= $key->n_quantity; ?>" data-old_value="<?= $key->n_quantity ?>"
                                            onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" onkeyup="angkahungkul(this); hitungtotal();" required>
                                        <input type="hidden" readonly class="form-control input-sm text-right" name="nquantity_sj<?= $i; ?>" id="nquantity_sj<?= $i; ?>" value="<?= $key->n_quantity_sj; ?>" />
                                    </td>
                                    <td>
                                        <input type="text" class="form-control input-sm text-right" name="vharga<?= $i; ?>" id="vharga<?= $i; ?>" data-old_value="<?= $key->v_price ?>"
                                            value="<?= number_format($key->v_price, 2, ".", ","); ?>" onkeyup="angkahungkul(this);hitungtotal();" />
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-4 pudding">
                                                <input type="text" class="form-control input-sm text-right" placeholder="%1" name="ndisc1<?= $i; ?>" id="ndisc1<?= $i; ?>" value="<?= $key->n_diskon1; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="0" onkeyup="angkahungkul(this); hitungtotal();" data-old_value="<?= $key->v_diskon1 ?>" />
                                                <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1<?= $i; ?>" id="vdisc1<?= $i; ?>" value="<?= $key->v_diskon1; ?>" data-old_value="<?= $key->n_diskon1 ?>" />
                                            </div>
                                            <div class="col-sm-4 pudding">
                                                <input type="text" class="form-control input-sm text-right" placeholder="%2" name="ndisc2<?= $i; ?>" id="ndisc2<?= $i; ?>" value="<?= $key->n_diskon2; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="0" onkeyup="angkahungkul(this); hitungtotal();" data-old_value="<?= $key->v_diskon2 ?>" />
                                                <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2<?= $i; ?>" id="vdisc2<?= $i; ?>" value="<?= $key->v_diskon2; ?>" data-old_value="<?= $key->n_diskon2 ?>" />
                                            </div>
                                            <div class="col-sm-4 pudding">
                                                <input type="text" class="form-control input-sm text-right" placeholder="%3" name="ndisc3<?= $i; ?>" id="ndisc3<?= $i; ?>" value="<?= $key->n_diskon3; ?>" onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="0" onkeyup="angkahungkul(this); hitungtotal();" data-old_value="<?= $key->v_diskon3 ?>" />
                                                <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3<?= $i; ?>" id="vdisc3<?= $i; ?>" value="<?= $key->v_diskon3; ?>" data-old_value="<?= $key->n_diskon3 ?>" />
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control input-sm text-right" name="vdiscount<?= $i; ?>" id="vdiscount<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->v_diskon_tambahan; ?>" onkeyup="angkahungkul(this); hitungtotal(); reformat(this);" data-old_value="<?= $key->v_diskon_tambahan ?>" />
                                    </td>
                                    <td><input type="text" readonly class="form-control input-sm text-right" name="vtotal<?= $i; ?>" id="vtotal<?= $i; ?>" value="<?= number_format($total, 2, ".", ","); ?>" /><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon<?= $i; ?>" id="vtotaldiskon<?= $i; ?>" value="<?= number_format($key->v_diskon_total, 2, ".", ","); ?>" /></td>
                                    <td><input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>" readonly></td>
                                    <td class="text-center">
                                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                    </td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="text-right" colspan="6">Total :</td>
                                <td><input type="text" id="nkotor" name="nkotor" class="form-control input-sm text-right" value="<?= number_format($head->v_kotor, 2, ".", ","); ?>" readonly></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="6">Diskon :</td>
                                <td><input type="text" id="ndiskontotal" name="ndiskontotal" class="form-control input-sm text-right" readonly value="<?= number_format($head->v_diskon, 2, ".", ","); ?>"></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="6">DPP :</td>
                                <td><input type="text" id="vdpp" name="vdpp" class="form-control input-sm text-right" value="<?= number_format($head->v_dpp, 2, ".", ","); ?>" readonly></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr <?= ($this->session->userdata('f_plus_ppn') == 't') ? '' : 'hidden' ?>>
                                <td class="text-right" colspan="6">PPN (<?= $head->n_ppn; ?>%) :</td>
                                <td><input type="text" id="vppn" name="vppn" class="form-control input-sm text-right" value="<?= number_format($head->v_ppn, 2, ".", ","); ?>" readonly></td>
                                <input type="hidden" id="nppn" name="nppn" class="form-control input-sm text-right" value="<?= number_format($head->n_ppn, 2, ".", ","); ?>" readonly>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="6">Bea Meterai :</td>
                                <td><input type="text" id="vmeterai" name="vmeterai" class="form-control input-sm text-right" value="<?= number_format($head->v_meterai, 2, ".", ","); ?>" readonly></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td class="text-right" colspan="6">Grand Total :</td>
                                <td><input type="text" id="nbersih" name="nbersih" class="form-control input-sm text-right" value="<?= number_format($head->v_bersih + $head->v_meterai, 2, ".", ","); ?>" readonly></td>
                                <td colspan="2"></td>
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
    function formatNumber(input) {
        return input.toLocaleString("en", {
            maximumFractionDigits: 2
        });
    }

    $(document).ready(function() {
        // $('#ifaktur').mask('SS-0000-000000S');
        $(".select2").select2();
        showCalendar('.date', 0, null, <?= date_closing($folder); ?>);
        //hitung();
        // tgl_jatuhtempo($('#ddocument').val());
        // number();

        validateChange();
    });

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
        number();
        if ('<?= $this->session->userdata('f_plus_ppn') ?>' == 't') {
            set_ppn();
        }
        //$("#tabledatay > tbody").remove();
        //$("#jml").val(0);
    });

    /*----------  RUNNING PPN  ----------*/
    function set_ppn() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
            },
            url: '<?= base_url($folder . '/cform/get_ppn'); ?>',
            dataType: "json",
            success: function(data) {
                $('#nppn').val(data);
                $('#xppn').text(data);
                hitungtotal();
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#ifaktur').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    /*----------  Jatuh Tempo Berdasarkan Tanggal Nota  ----------*/
    function tgl_jatuhtempo() {
        var ddocument = $('#ddocument').val();
        var n_customer_toplength = $('#n_customer_toplength').val();
        var a = parseInt(n_customer_toplength);
        var arr = ddocument.split("-");
        var d = arr[0];
        var m = arr[1];
        var y = arr[2];
        var x = y + " " + m + " " + d;
        var date = new Date(x);

        date.setDate(date.getDate() + a);
        var year = date.getFullYear();
        var month = date.getMonth();
        var ndate = date.getDate();
        var day = new Date(year, month, ndate);
        var year1 = day.getFullYear();
        var month1 = day.getMonth() + 1;
        var mm = ("0" + month1).slice(-2);
        var day1 = ("0" + day.getDate()).slice(-2);
        dnew = day1 + "-" + mm + "-" + year1;
        $('#djatuhtempo').val(dnew);
    }

    /*----------  Jatuh Tempo Berdasarkan Tanggal Nota  ----------*/
    function tgl_jatuhtempo(ddocument) {
        var n_customer_toplength = $('#n_customer_toplength').val();
        var a = parseInt(n_customer_toplength);
        var arr = ddocument.split("-");
        var d = arr[0];
        var m = arr[1];
        var y = arr[2];
        var x = y + " " + m + " " + d;
        var date = new Date(x);

        date.setDate(date.getDate() + a);
        var year = date.getFullYear();
        var month = date.getMonth();
        var ndate = date.getDate();
        var day = new Date(year, month, ndate);
        var year1 = day.getFullYear();
        var month1 = day.getMonth() + 1;
        var mm = ("0" + month1).slice(-2);
        var day1 = ("0" + day.getDate()).slice(-2);
        dnew = day1 + "-" + mm + "-" + year1;
        $('#djatuhtempo').val(dnew);
    }

    /*----------  HITUNG NILAI  ----------*/
    function hitungtotal() {
        var total = 0;
        var totaldis = 0;
        var vjumlah = 0;
        var dpp = 0;
        var ppn = 0;
        var grand = 0;
        for (var i = 0; i < $('#jml').val(); i++) {
            // console.log(i);
            if (typeof $('#id_product' + i).val() != 'undefined') {
                if (!isNaN(parseFloat($('#nquantity' + i).val()))) {
                    var qty = parseFloat($('#nquantity' + i).val());
                } else {
                    var qty = 0;
                }

                var jumlah = formatulang($('#vharga' + i).val()) * qty;
                // console.log(jumlah); continue;

                var disc1 = formatulang($('#ndisc1' + i).val());
                var disc2 = formatulang($('#ndisc2' + i).val());
                var disc3 = formatulang($('#ndisc3' + i).val());
                if (!isNaN(parseFloat($('#vdiscount' + i).val()))) {
                    var disc4 = formatulang($('#vdiscount' + i).val());
                } else {
                    var disc4 = 0;
                }
                var ndisc1 = jumlah * (disc1 / 100);
                var ndisc2 = (jumlah - ndisc1) * (disc2 / 100);
                var ndisc3 = (jumlah - ndisc1 - ndisc2) * (disc3 / 100);

                var vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseFloat(disc4));

                var vtotal = jumlah - vtotaldis;

                $('#vdisc1' + i).val(ndisc1);
                $('#vdisc2' + i).val(ndisc2);
                $('#vdisc3' + i).val(ndisc3);
                $('#vtotaldiskon' + i).val(formatNumber(vtotaldis));
                $('#vtotal' + i).val(formatNumber(jumlah));
                $('#vtotalnet' + i).val(formatNumber(vtotal));
                totaldis += vtotaldis;
                vjumlah += jumlah;
                total += vtotal;
            }
        }
        $('#nkotor').val(formatNumber(vjumlah));
        $('#ndiskontotal').val(formatNumber(totaldis));

        dpp = vjumlah - totaldis;
        // ppn = dpp * 0.1;
        ppn = dpp * (parseFloat($('#nppn').val()) / 100);
        grand = dpp + ppn;

        $('#nbersih').val(formatNumber(grand));
        $('#vdpp').val(formatNumber(dpp));
        $('#vppn').val(formatNumber(ppn));

        // console.log(grand);
    }

    /*----------  VALIDASI UPDATE DATA  ----------*/
    $("#submit").click(function(event) {
        // validate
        if (validate() == false) {
            return false;
        }

        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#ddocument').val() != '' || $('#ddocument').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                $("#tabledatay tbody tr").each(function() {
                    $(this).find("td .inputitem").each(function() {
                        if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                            swal('Quantity Tidak Boleh Kosong Atau 0!');
                            ada = true;
                        }
                    });
                });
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
                                } else if (data.sukses == 'gagal') {
                                    swal("Maaf :(", data.kode, "error");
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

    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });

        // $('#jml').val(obj.length);

        hitungtotal_update();
    })



    /*----------  CEKLIS NO DOKUMEN (MANUAL)  ----------*/
    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#ifaktur").attr("readonly", false);
        } else {
            $("#ifaktur").attr("readonly", true);
            $("#ada").attr("hidden", true);
            number();
        }
    });

    /*----------  CEK NO DOKUMEN  ----------*/
    $("#ifaktur").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#ifaktur').val() != $('#ifakturold').val())) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    /*----------  GET DETAIL PRODUCT  ----------*/
    function getproduct(id) {
        let params = {
            'idproduct': $('#id_product' + id).val(),
            'ddocument': $('#ddocument').val(),
            'idcustomer': $('#id_customer').val(),
        }

        $.ajax({
            type: "post",
            data: params,
            url: '<?= base_url($folder . '/cform/getproduct'); ?>',
            dataType: "json",
            success: function(data) {
                if (parseInt(data.length) < 1) {
                    swal('Maaf :(', 'Harga Barang Jadi Periode ' + $('#ddocument').val() + ' Masih Kosong, Silahkan Input di Master Harga Jual Barang Jadi!', 'error');
                    $('#id_product' + id).html('');
                    $('#id_product' + id).val('');
                    return false;
                }
                if (typeof data[0] != 'undefined') {
                    ada = false;
                    for (var i = 0; i < $('#jml').val(); i++) {
                        if (($('#id_product' + id).val() == $('#id_product' + i).val()) && (i != id)) {
                            swal("kode : " + data[0].i_product_base + " sudah ada !!!!!");
                            ada = true;
                            break;
                        } else {
                            ada = false;
                        }
                    }
                    if (!ada) {
                        $('#vharga' + id).val(formatcemua(data[0].v_price));
                        $('#nquantity' + id).focus();
                        $('#ndisc1' + id).val($('#ndiskon1').val());
                        $('#ndisc2' + id).val($('#ndiskon2').val());
                        $('#ndisc3' + id).val($('#ndiskon3').val());
                        hitungtotal();
                    } else {
                        $('#id_product' + id).html('');
                        $('#iproduct' + id).val('');
                    }
                } else {
                    swal('Data tidak ada!');
                }
            },
            error: function() {
                swal('Ada kesalahan :(');
            }
        });
    }

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        return false;
        // $("#jml").val(parseInt(i) + 1);
        // var no = $('#tabledatay tbody tr').length -1;  // dikurangi 1 untuk group row
        // var newRow = $("<tr class='tr" + i + "'>");
        // var closeRow = $("</tr>");
        // var cols = "";
        // cols += `<td class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>`;
        // cols += `<td><select data-nourut="${i}" id="id_product${i}" class="form-control input-sm" name="id_product${i}" onchange="getproduct(${i});"></select></td>`;
        // cols += `<td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"></td>`;
        // cols += `<td><input type="text" class="form-control input-sm text-right" name="vharga${i}" id="vharga${i}" value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);hitungtotal();" readonly/></td>`;
        // cols += `<td>
        //             <div class="row">
        //                 <div class="col-sm-4 pudding">
        //                     <input type="text" class="form-control input-sm text-right" placeholder="%1" name="ndisc1${i}" id="ndisc1${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();" />
        //                     <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc1${i}" id="vdisc1${i}"/>
        //                 </div>
        //                 <div class="col-sm-4 pudding">
        //                     <input type="text" class="form-control input-sm text-right" placeholder="%2" name="ndisc2${i}" id="ndisc2${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"/>
        //                     <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc2${i}" id="vdisc2${i}"/>
        //                 </div>
        //                 <div class="col-sm-4 pudding">
        //                     <input type="text" class="form-control input-sm text-right" placeholder="%3" name="ndisc3${i}" id="ndisc3${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal();"/>
        //                     <input type="hidden" readonly class="form-control input-sm text-right" name="vdisc3${i}" id="vdisc3${i}"/>
        //                 </div>
        //             </div>
        //         </td>`;
        // cols += `<td><input type="text" class="form-control input-sm text-right" name="vdiscount${i}" id="vdiscount${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this); hitungtotal(); reformat(this);"/></td>`;
        // cols += `<td><input type="text" readonly class="form-control input-sm text-right" name="vtotal${i}" id="vtotal${i}" value="0"/><input type="hidden" readonly class="form-control input-sm text-right" name="vtotaldiskon${i}" id="vtotaldiskon${i}" value="0"/></td>`;
        // cols += `<td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/></td>`;
        // cols += `<td rowspan="2" class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        // cols += `</tr>`;
        // newRow.append(cols);
        // $("#tabledatay").append(newRow);
        // $("#tabledatay").append(closeRow);        
        // $('#id_product' + i).select2({
        //     placeholder: 'Cari Kode / Nama Barang',
        //     allowClear: true,
        //     width: "100%",
        //     type: "POST",
        //     ajax: {
        //         url: '<?= base_url($folder . '/cform/product/'); ?>',
        //         dataType: 'json',
        //         delay: 250,
        //         data: function(params) {
        //             var query = {
        //                 q: params.term,
        //                 id_customer: $('#id_customer').val()
        //             }
        //             return query;
        //         },
        //         processResults: function(data) {
        //             return {
        //                 results: data
        //             };
        //         },
        //         cache: true
        //     }
        // });
        // i++;
    });

    function validate() {
        let isValid = true;

        const eAlasan = $(`textarea[name="e_koreksi_alasan"]`).val();
        if (eAlasan === '' || eAlasan === undefined || eAlasan == null) {
            isValid = false;
            swal('Alasan Revisi Harus Diisi');
        }

        // item e_remark
        const remarkItems = $('#tabledatay tbody input[name*="eremark"][required]');
        remarkItems.each(function() {
            if ($(this).val() == '') {
                isValid = false;
                swal('Perubahan item harus mengisi keterangan');
            }
        });

        console.log('validate: ', isValid);
        return isValid;
    }

    function hitungtotal_update() {
        var total = 0;
        var totaldis = 0;
        var vjumlah = 0;
        var dpp = 0;
        var ppn = 0;
        var grand = 0;

        const rows = $('spanx');
        rows.each(function() {
            const t = $(this);
            const idProduct = t.closest('tr').find('input[id*="id_product"]').val();
            if (idProduct === undefined) {
                return;
            }

            // qty
            var qty = 0;
            let nQuantity = t.closest('tr').find('input[id*="nquantity"]').val();
            if (!isNaN(parseFloat(nQuantity))) {
                qty = parseFloat(nQuantity);
            }

            let vHarga = t.closest('tr').find('input[id*="vharga"]').val();
            var jumlah = formatulang(vHarga) * qty;

            // discount
            let disc1 = t.closest('tr').find('input[id*="ndisc1"]').val();
            let disc2 = t.closest('tr').find('input[id*="ndisc2"]').val();
            let disc3 = t.closest('tr').find('input[id*="ndisc3"]').val();
            let disc4 = 0;
            let vDiscount = t.closest('tr').find('input[id*="vdiscount"]').val();

            if (!isNaN(parseFloat(vDiscount))) {
                disc4 = formatulang(vDiscount);
            }

            let ndisc1 = jumlah * (disc1 / 100);
            let ndisc2 = (jumlah - ndisc1) * (disc2 / 100);
            let ndisc3 = (jumlah - ndisc1 - ndisc2) * (disc3 / 100);

            let vtotaldis = (ndisc1 + ndisc2 + ndisc3 + parseFloat(disc4));

            let vtotal = jumlah - vtotaldis;

            t.closest('tr').find('input[id*="#vdisc1"]').val(ndisc1);
            t.closest('tr').find('input[id*="#vdisc2"]').val(ndisc2);
            t.closest('tr').find('input[id*="#vdisc3"]').val(ndisc3);
            t.closest('tr').find('input[id*="#vtotaldiskon"]').val(formatNumber(vtotaldis));
            t.closest('tr').find('input[id*="#vtotal"]').val(formatNumber(jumlah));
            t.closest('tr').find('input[id*="#vtotalnet"]').val(formatNumber(vtotal));
            totaldis += vtotaldis;
            vjumlah += jumlah;
            total += vtotal;
        })

        $('#nkotor').val(formatNumber(vjumlah));
        $('#ndiskontotal').val(formatNumber(totaldis));

        dpp = vjumlah - totaldis;
        // ppn = dpp * 0.1;
        ppn = dpp * (parseFloat($('#nppn').val()) / 100);
        grand = dpp + ppn;

        $('#nbersih').val(formatNumber(grand));
        $('#vdpp').val(formatNumber(dpp));
        $('#vppn').val(formatNumber(ppn));
    }

    function validateChange() {
        console.log('validate')
        const rows = $('#tabledatay tbody tr:not(.pudding)');
        rows.each(function() {
            const t = $(this);
            // get all input
            const inputs = t.find('input[data-old_value]');

            inputs.each(function() {
                $(this).on('change', function() {
                    const value = parseFloat($(this).val());
                    const oldValue = parseFloat($(this).attr('data-old_value'));
                    // get e_remark
                    const remark = $(this).closest('tr').find('input[name*="eremark"]');

                    if (value !== oldValue) {
                        remark.removeAttr('readonly');
                        remark.prop('required', true);
                        remark.prop('placeholder', 'Harus Diisi !!!');
                    } else {
                        remark.removeAttr('required');
                        remark.prop('readonly', true);
                        remark.prop('placeholder', 'Jika Ada!');
                    }
                })

            })
        })
    }
</script>