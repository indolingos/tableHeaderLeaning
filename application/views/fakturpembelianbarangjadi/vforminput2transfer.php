<style>
    th,
    td {
        padding: 0.60rem !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list mr-2"></i><?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <?php if ($data) {
                    ?>
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-2">Tanggal Dokumen</label>
                            <label class="col-md-4">Supplier</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->i_bagian; ?>">
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="inota" id="inota" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="FP-2010-000001" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                    <!-- <span class="input-group-addon">
                                        <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                    </span> -->
                                </div>
                                <!-- <span class="notekode">Format : (<?= $number; ?>)</span><br> -->
                                <span class="notekode" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>
                            <div class="col-sm-2">
                                <!-- max_tgl(this.value); -->
                                <input type="text" name="dnota" id="dnota" class="form-control input-sm date" value="<?= formatdmY($data->d_sj_supplier); ?>" readonly="" onchange="number();">
                                <input type="hidden" name="d_btb" id="d_btb" value="<?php echo $data->d_btb; ?>" readonly>
                                <input type="hidden" name="d_sj_supplier" id="d_sj_supplier" value="<?php echo $data->d_sj_supplier; ?>" readonly>
                            </div>
                            <div class="col-sm-4">
                                <input type="hidden" name="isjaja" id="isjaja" class="form-control input-sm" value="" readonly>
                                <input type="hidden" name="isupplier" class="form-control input-sm" value="<?= $data->i_supplier; ?>" readonly>
                                <input type="text" name="isuppliername" class="form-control input-sm" value="<?= $data->e_supplier_name; ?>" readonly>
                                <input type="hidden" name="fsupplierpkp" id="fsupplierpkp" class="form-control input-sm" value="<?= $data->f_pkp; ?>" readonly>
                                <input type="hidden" name="ntop" id="ntop" class="form-control input-sm" value="<?= $data->n_top; ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2">Nomor Pajak</label>
                            <label class="col-md-2">Tanggal Pajak</label>
                            <label class="col-md-2">Nomor Faktur</label>
                            <label class="col-md-2">Tgl Faktur Supplier</label>
                            <label class="col-md-2">Tgl Terima Faktur</label>
                            <label class="col-md-2">Tgl Jatuh Tempo</label>
                            <div class="col-sm-2">
                                <input type="text" name="ipajak" id="ipajak" class="form-control input-sm" value="<?= $data->i_pajak_nota ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="dpajak" id="dpajak" class="form-control input-sm" value="<?= ($data->d_pajak_nota != null) ? formatdmY($data->d_pajak_nota) : '' ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="ifaktur" id="ifaktur" class="form-control input-sm" value="<?= $data->i_nota ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="dfsupp" id="dfsupp" class="form-control input-sm" value="<?= formatdmY($data->d_nota) ?>" readonly="">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="dreceivefaktur" id="dreceivefaktur" class="form-control input-sm" value="<?= formatdmY($data->d_sj_supplier) ?>" readonly="">
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="djatuhtempo" id="djatuhtempo" class="form-control input-sm" value="<?= $data->d_jatuh_tempo ?>" readonly>
                                <input type="hidden" name="suptop" id="suptop" class="form-control input-sm" value="<?= $data->n_customer_toplength; ?>" readonly="">
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label class="col-md-1">Diskon (Rp.)</label>
                            <label class="col-md-1">Jml Dis Reg</label>
                            <label class="col-md-2">Nilai Total DPP</label>
                            <label class="col-md-2">Nilai Total PPN</label>
                            <label class="col-md-2">Jumlah Nilai Bruto</label>
                            <label class="col-md-4">Jumlah Nilai Netto</label>
                            <label class="col-md-2">Jumlah Total</label> 
                            <div class="col-sm-1"><input type="text" name="vdiskon" id="vdiskon" class="form-control input-sm" value="0" onkeyup="hitung()"></div>
                            <div class="col-sm-1">
                                <input type="hidden" name="vtotaldis" id="vtotaldis" class="form-control input-sm" value="0" readonly>
                                <input type="hidden" name="diskonsup" id="diskonsup" class="form-control input-sm" value="<?= $data->n_diskon; ?>" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="vtotaldpp" id="vtotaldpp" class="form-control input-sm" value="0" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="vtotalppn" id="vtotalppn" class="form-control input-sm" value="0" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="vtotalbruto" id="vtotalbruto" class="form-control input-sm" value="0" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="text" name="vtotalnet" id="vtotalnet" class="form-control input-sm" value="0" readonly>
                                <input type="hidden" name="vtotalneto" id="vtotalneto" class="form-control input-sm" value="0" readonly>
                            </div>
                            <div class="col-sm-2">
                                <input type="hidden" name="vtotalfa" id="vtotalfa" class="form-control input-sm" value="0" readonly>
                                <input type="hidden" name="ie" id="ie" class="form-control input-sm" value="" readonly>
                            </div>
                        </div> -->
                        <div class="form-group row">
                            <label class="col-md-6"></label>
                            <label class="col-md-6">Keterangan</label>
                            <div class="col-sm-2">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"> <i class="fa fa-save mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/awaltransfer/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" id="send" disabled="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-6">
                                <textarea class="form-control input-sm" name="eremark" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                        </div>
                        <!-- <div class="row">
                            <div class="col-sm-12">
                                <button type="submit" id="submit" class="btn btn-success btn-block btn-sm" onclick="return validasi();"> <i class="fa fa-save mr-2"></i>Simpan</button>
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                <button type="button" id="send" hidden="true" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                        </div> -->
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
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No OP</th>
                        <th>No BTB</th>
                        <th>No SJ</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <!-- <th>Qty Eks</th>
                        <th>Satuan Eks</th> -->
                        <th>Satuan In</th>
                        <th class="text-right">Qty In</th>
                        <th class="text-right">Toleransi</th>
                        <th class="text-center">Plus Toleransi</th>
                        <th class="text-right">Total Qty</th>
                        <th class="text-right">Harga (OP)</th>
                        <th class="text-right">Harga Faktur</th>
                        <th class="text-right">Total Harga</th>
                        <th class="text-right">(% Diskon)</th>
                        <th class="text-right" hidden>(Rp Diskon)</th>
                        <th class="text-right">(% Diskon 2)</th>
                        <th class="text-right" hidden>(Rp Diskon 2)</th>
                        <th class="text-right">(% Diskon 3)</th>
                        <th class="text-right" hidden>(Rp Diskon 3)</th>
                        <th class="text-right">DPP</th>
                        <th class="text-right">DPP Lain</th>
                        <th class="text-right">PPN</th>
                        <th class="text-right">Jumlah Total (Rp.)</th>
                        <!-- <th class="text-right">Pembulatan (Rp.)</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($data1) {
                        $i = 0;
                        foreach ($data1 as $row) {
                            $i++;
                    ?>
                            <tr>
                                <td class="col-sm-1 text-center">
                                    <?php echo $i; ?>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:170px" class="form-control input-sm" type="text" id="iop<?= $i; ?>" name="iop<?= $i; ?>" value="<?= $row->i_op; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:170px" class="form-control input-sm" type="hidden" id="idpp<?= $i; ?>" name="idpp<?= $i; ?>" value="<?= $row->id_pp; ?>" readonly>
                                    <input style="width:170px" class="form-control input-sm" type="hidden" id="idiop<?= $i; ?>" name="idiop<?= $i; ?>" value="<?= $row->id_op; ?>" readonly>
                                    <input style="width:170px" class="form-control input-sm" type="hidden" id="idbtb<?= $i; ?>" name="idbtb<?= $i; ?>" value="<?= $row->id_btb; ?>" readonly>
                                    <input style="width:170px" class="form-control input-sm" type="text" id="ibtb<?= $i; ?>" name="ibtb<?= $i; ?>" value="<?= $row->i_btb; ?>" readonly>
                                    <input style="width:150px" class="form-control input-sm" type="hidden" id="isj<?= $i; ?>" name="isj<?= $i; ?>" value="<?= $row->i_sj_supplier; ?>" readonly>
                                    <input style="width:100px" type="hidden" id="dsj<?= $i; ?>" name="dsj<?= $i; ?>" value="<?= $row->d_btb; ?>" readonly>
                                    <input type="hidden" name="pengali<?= $i ?>" id="pengali<?= $i ?>" value="<?= $row->pengali ?>" readonly>
                                    <input type="hidden" name="pembagi<?= $i ?>" id="pembagi<?= $i ?>" value="<?= $row->pembagi ?>" readonly>
                                    <!-- <input type="hidden" name="v_diskon_1_<?= $i ?>" id="v_diskon_1_<?= $i ?>" value="0" readonly> -->
                                    <!-- <input type="hidden" name="v_diskon_2_<?= $i ?>" id="v_diskon_2_<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="v_diskon_3_<?= $i ?>" id="v_diskon_3_<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="v_diskon_4_<?= $i ?>" id="v_diskon_4_<?= $i ?>" value="0" readonly> -->
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:170px" class="form-control input-sm" type="text" id="isjtext<?= $i; ?>" name="isjtext<?= $i; ?>" value="<?= $row->i_sj_supplier; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm" type="text" id="imaterial<?= $i; ?>" name="imaterial<?= $i; ?>" value="<?= $row->i_material; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:300px" class="form-control input-sm" type="text" id="ematerial<?= $i; ?>" name="ematerial<?= $i; ?>" value="<?= htmlentities($row->e_material_name); ?>" readonly>
                                    <input style="width:100px" class="form-control input-sm" type="hidden" id="isupplier<?= $i; ?>" name="isupplier<?= $i; ?>" value="<?= $row->i_supplier; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm" type="hidden" id="isatuan<?= $i; ?>" name="isatuan<?= $i; ?>" value="<?= $row->i_satuan_code; ?>" readonly>
                                    <input style="width:100px" class="form-control input-sm" type="text" id="esatuan<?= $i; ?>" name="esatuan<?= $i; ?>" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td class="col-sm-1" hidden="true">
                                    <input style="width:70px" type="text" id="nquantityeks<?= $i; ?>" name="nquantityeks<?= $i; ?>" value="<?= $row->n_quantity_eks; ?>" class="form-control input-sm" readonly>
                                </td>
                                <td class="col-sm-1" hidden="true">
                                    <input style="width:100px;" type="hidden" id="isatuaneks<?= $i; ?>" class="form-control input-sm" name="isatuaneks<?= $i; ?>" value="<?= $row->i_satuan_code_eks; ?>" readonly>
                                    <input style="width:100px;" type="text" id="esatuaneks<?= $i; ?>" class="form-control input-sm" name="esatuaneks<?= $i; ?>" value="<?= $row->satuaneks; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="nquantity<?= $i; ?>" name="qty<?= $i; ?>" value="<?php echo $row->n_quantity; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="toleransi<?= $i; ?>" name="toleransi<?= $i; ?>" value="<?php echo $row->n_toleransi; ?>" readonly>
                                </td>
                                <td class="col-sm-1 text-center">
                                    <input type="checkbox" id="plus<?php echo $i; ?>" class="form-control input-sm" name="plus<?php echo $i; ?>" onclick="plus(<?php echo $i ?>)">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="qty_total<?= $i; ?>" name="nquantity<?= $i; ?>" value="<?php echo $row->n_quantity; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="vharga<?= $i; ?>" name="vharga<?= $i; ?>" value="<?= $row->v_price; ?>" readonly>
                                    <input style="width:100px" class="form-control input-sm" type="hidden" id="itipe<?= $i; ?>" name="itipe<?= $i; ?>" value="<?= $row->f_ppn; ?>" readonly>
                                    <input style="width:100px" class="form-control input-sm" type="hidden" id="nppn<?= $i; ?>" name="nppn<?= $i; ?>" value="<?= $row->n_ppn; ?>" readonly>
                                </td>
                                <td class="col-sm-1" style="min-width: 140px;">
                                    <?php /* harga default sama dengan harga OP */ ?>
                                    <input type="hidden" id="vharga_manual<?= $i; ?>" name="vharga_manual<?= $i; ?>" value="<?= $row->v_price ?>" onkeyup="angkahungkul(this);hitung();">
                                    <select class="form-control input-sm select2" name="s_harga_manual<?= $i ?>" id="s_harga_manual<?= $i ?>">
                                        <option value="<?= $row->v_price ?>" selected><?= number_format($row->v_price, 4) ?></option>
                                    </select>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_harga_total<?= $i; ?>" name="v_harga_total<?= $i; ?>" value="0" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="n_diskon_1_<?= $i; ?>" name="n_diskon_1_<?= $i; ?>" value="<?= $row->n_diskon1 ?>" onkeyup="angkahungkul(this);hitung();" readonly>
                                </td>
                                <td class="col-sm-1" hidden>
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_diskon_1_<?= $i; ?>" name="v_diskon_1_<?= $i; ?>" value="<?= $row->v_diskon1 ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="n_diskon_2_<?= $i; ?>" name="n_diskon_2_<?= $i; ?>" value="<?= $row->n_diskon2 ?>" onkeyup="angkahungkul(this);hitung();" readonly>
                                </td>
                                <td class="col-sm-1" hidden>
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_diskon_2_<?= $i; ?>" name="v_diskon_2_<?= $i; ?>" value="<?= $row->v_diskon2 ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="n_diskon_3_<?= $i; ?>" name="n_diskon_3_<?= $i; ?>" value="<?= $row->n_diskon3 ?>" onkeyup="angkahungkul(this);hitung();" readonly>
                                </td>
                                <td class="col-sm-1" hidden>
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_diskon_3_<?= $i; ?>" name="v_diskon_3_<?= $i; ?>" value="<?= $row->v_diskon3 ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="vdpp<?= $i; ?>" name="vdpp<?= $i; ?>" value="" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="r_dpp_lain<?= $i; ?>" name="r_dpp_lain<?= $i; ?>" value="" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:120px" class="form-control input-sm text-right" type="text" id="vppn<?= $i; ?>" name="vppn<?= $i; ?>" value="" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:150px" type="hidden" id=" vtotal<?= $i; ?>" name="vtotal<?= $i; ?>" value="<?php echo $row->v_price; ?>" readonly>
                                    <input style="width:150px" class="form-control input-sm text-right" name="totalfake<?php echo $i; ?>" id="totalfake<?php echo $i; ?>" type="hidden" value="<?php echo $row->v_price; ?>" readonly>
                                    <input style="width:150px" class="form-control input-sm text-right" type="text" id="vtotalsem<?= $i; ?>" name="vtotalsem<?= $i; ?>" value="" readonly>
                                </td>
                                <td class="col-sm-1" style="display: none;">
                                    <input style="width:150px" class="form-control input-sm text-right" type="text" id="v_pembulatan_item<?= $i; ?>" name="v_pembulatan_item<?= $i; ?>" value="0" onfocus="if($(this).val()=='0'){$(this).val('')}" onblur="if($(this).val()==''){$(this).val('0')}" onkeyup="angkahungkul(this);">
                                </td>
                                <td style="width:2%;" class="text-center">
                                    <!-- <input type="checkbox" checked id="cek<?php echo $i; ?>" name="cek<?php echo $i; ?>" onclick="hitungnilai(<?php echo $i ?>)"> -->
                                    <input type="checkbox" checked id="cek<?php echo $i; ?>" class="form-control input-sm" name="cek<?php echo $i; ?>" onclick="hitung();">
                                </td>
                            </tr>
                        <?php }
                    } else {
                        $i = 0;
                        $read = "disabled";
                        echo "<table class=\"table table-striped bottom\" style=\"width:100%;\"><tr><td colspan=\"6\" style=\"text-align:center;\">Maaf Tidak Ada BTB!</td></tr></table>";
                        ?>
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick='show("<?= $folder; ?>/cform/tambah","#main")'> <i class="fa fa-arrow-circle-left mr-2"></i>Kembali
                        </button>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="13">Nilai Bruto Rp.</th>
                        <th><input type="text" name="vtotalbruto" id="vtotalbruto" class="form-control text-right input-sm" value="0" readonly></th>
                        <th colspan="4" style="display: none;">Diskon Supplier (%)</th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="13">Total Diskon Rp.</th>
                        <th><input type="text" name="v_diskon_grand_total" id="v_diskon_grand_total" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr hidden>
                        <th class="text-right" colspan="13">Nilai Diskon Tambahan Rp.</th>
                        <th>
                            <input type="text" autocomplete="off" name="vdiskon" id="vdiskon" class="form-control text-right input-sm" onblur="if(this.value==''){this.value='0';hitung();}" onfocus="if(this.value=='0'){this.value='';}" value="0" onkeyup="hitung();">
                            <input type="hidden" name="vdiskonsup" id="vdiskonsup" class="form-control input-sm" value="0" readonly>
                        </th>
                        <!-- <th>
                            <input type="text" name="diskonsup" id="diskonsup" class="form-control text-right input-sm" value="<?php // $data->n_diskon; 
                                                                                                                                ?>" readonly>
                        </th>
                        <th class="text-right" colspan="3"></th> -->
                    </tr>
                    <tr hidden>
                        <th class="text-right" colspan="13">Nilai Diskon Total (<span id="diskon_persen"><?= $data->n_diskon; ?></span>%) Rp.</th>
                        <th>
                            <input type="text" autocomplete="off" name="vdiskontotal" id="vdiskontotal" class="form-control text-right input-sm" value="0" readonly>
                        </th>
                        <!-- <th class="text-right" colspan="4"></th> -->
                    </tr>
                    <tr>
                        <th class="text-right" colspan="13">Nilai DPP Rp.</th>
                        <th><input type="text" name="vtotaldpp" id="vtotaldpp" class="form-control text-right input-sm" value="0" readonly></th>
                        <!-- <th class="text-right" colspan="4"></th> -->
                    </tr>
                    <tr>
                        <th class="text-right" colspan="13">Nilai PPN Rp.</th>
                        <th><input type="text" name="vtotalppn" id="vtotalppn" class="form-control text-right input-sm" value="0" readonly></th>
                        <!-- <th colspan="5" style="display: none;">Pembulatan</th> -->
                    </tr>
                    <tr>
                        <th class="text-right" colspan="13">Nilai Netto Rp.</th>
                        <th><input type="text" name="vtotalnet" id="vtotalnet" class="form-control text-right input-sm" value="0" readonly></th>
                        <th style="display: none;"><input type="text" name="v_pembulatan" id="v_pembulatan" class="form-control text-right input-sm" value="0" onfocus="if($(this).val()=='0'){$(this).val('')}" onblur="if($(this).val()==''){$(this).val('0')}" onkeyup="angkahungkul(this);"></th>
                        <!-- <th class="text-right" colspan="3"></th> -->
                    </tr>
                </tfoot>
                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                <input type="hidden" name="ppn_op" id="ppn_op" value="<?= $ppnop->ppn_op; ?>">
            </table>
        </div>
    </div>
</div>
</from>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script>
    $(document).ready(function() {
        // $('#inota').mask('SS-0000-000000S');
        $(".select2").select2();
        // showCalendar('.date', 0, null, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            showCalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });
        $( /* #dfsupp, */ ' #dreceivefaktur').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('d_sj_supplier').value,
        }).change(function() {
            tgl_jatuhtempo();
        });
        $('#dnota').change(function() {
            /** set nilai sebagai tgl minimum tgl faktur supplier */
            const value = $(this).val();
            /* initCustomDatepicker($('#dfsupp'), value);
            $('#dfsupp').trigger('change'); */
        })

        // $('input[id*="vharga_manual"], input[id*="n_diskon_1_"]').each(function() {
        //     const t = $(this);
        //     t.on('blur', function() {
        //         if (t.val() == '') {
        //             t.val('0')
        //         }
        //     }).on('focus', function() {
        //         if (t.val() == '0') {
        //             t.val('')
        //         }
        //     })
        // })

        $('input[id*="n_diskon_1_"], input[id*="n_diskon_2_"], input[id*="n_diskon_3_"]').each(function() {
            const t = $(this);
            t.on('blur', function() {
                if (t.val() == '') {
                    t.val('0')
                }
            }).on('focus', function() {
                if (t.val() == '0') {
                    t.val('')
                }
            })
        })

        $('select[id*="s_harga_manual"]').each(function() {
            const t = $(this);
            t.select2({
                placeholder: 'Pilih Harga',
                width: '100%',
                allowClear: false,
                minimumResultsForSearch: Infinity,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_harga'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            i_supplier: $('input[name="isupplier"]').val(),
                            i_material: t.closest('tr').children().find('input[name*="imaterial"]').val(),
                            i_satuan: t.closest('tr').children().find('input[name*="isatuan"]').val(),
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: false
                }
            })
            t.on('select2:select', function(e) {
                const data = e.params.data;
                const value = data.id;
                console.log(value);
                t.closest('tr').children().find(`input[name*="vharga_manual"]`).val(value).trigger('keyup');
            });
        })

        hitung();
        tgl_jatuhtempo();
        fixedtable($('.table'));
        number();

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#send").attr("disabled", false);
    }); */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $("#inota").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $(".notekode").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekode").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    $('#ceklis').click(function(event) {
        if ($('#ceklis').is(':checked')) {
            $("#inota").attr("readonly", false);
        } else {
            $("#inota").attr("readonly", true);
            $("#inota").val("<?= $number; ?>");
        }
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'dnota': $('#dnota').val(),
                'ibagian': $('#ibagian').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#inota').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function hitung_20250222() {
        var jml = $('#jml').val();
        var bruto = 0;
        var subtotal = 0;
        var dpp = 0;
        var ppn = 0;
        //alert(jml);    
        for (var i = 1; i <= jml; i++) {
            var harga = parseFloat(formatulang($('#vharga_manual' + i).val()));
            var qty = parseFloat(formatulang($('#qty_total' + i).val()));
            var n_ppn = parseFloat(formatulang($('#nppn' + i).val()));
            if ($("#cek" + i + ":checked").length > 0) {
                var v_dpp = Math.round(harga * qty);
                /* dpp = (parseFloat(vharga) / ((n_ppn + 100) / 100)); */
                $('#vdpp' + i).val(formatcemua(v_dpp));

                v_ppn = Math.round(v_dpp * (n_ppn / 100));
                $('#vppn' + i).val(formatcemua(v_ppn));

                v_total = (parseFloat(v_dpp) + parseFloat(v_ppn));
                v_total = Math.round(v_total);
                $('#vtotalsem' + i).val(formatcemua(v_total));

                dpp += v_dpp;
                ppn += v_ppn;
                subtotal += v_total;
            }
            var nilai_faktur = dpp + ppn;
            /*  else {
                            alert("checkbox is not checked");
                        } */

            //alert(hrg + " " + qty + " " +tipe);
            // $('#ie').val(tipe);
            // if (tipe == 'I') { //include
            //     dpp = (parseFloat(vharga) / ((n_ppn + 100) / 100));
            //     //alert(dpp);
            //     $('#vdpp' + i).val(formatcemua(Math.round(dpp)));
            //     //$('#vdpp'+i).val(formatMoney(dpp,2,',','.'));
            //     //alert(hrg);
            //     ppn = (dpp * (n_ppn / 100));
            //     //$('#vppn'+i).val(formatMoney(ppn,2,',','.'));
            //     $('#vppn' + i).val(formatcemua(Math.round(ppn)));

            //     tot = (parseFloat(dpp) + parseFloat(ppn));
            //     //$('#vtotalsem'+i).val(formatMoney(tot,2,',','.'));
            //     $('#vtotalsem' + i).val(formatcemua(Math.round(tot)));

            // } else if (tipe == 'E') { //Exclude
            //     dpp = parseFloat(vharga);
            //     //alert(dpp);
            //     $('#vdpp' + i).val(formatcemua(Math.round(dpp)));
            //     //$('#vdpp'+i).val(formatMoney(dpp,2,',','.'));
            //     //alert(hrg);
            //     ppn = (dpp * (n_ppn / 100));
            //     //$('#vppn'+i).val(formatMoney(ppn,2,',','.'));
            //     $('#vppn' + i).val(formatcemua(Math.round(ppn)));

            //     tot = (parseFloat(dpp) + parseFloat(ppn));
            //     //$('#vtotalsem'+i).val(formatMoney(tot,2,',','.'));
            //     $('#vtotalsem' + i).val(formatcemua(Math.round(tot)));
            // }
        }
        var diskon_persen_sup = parseFloat(formatulang(document.getElementById('diskonsup').value));
        var diskon = parseFloat(formatulang(document.getElementById('vdiskon').value));
        if (isNaN(diskon)) {
            var diskon = 0;
        }
        var diskon_sup = dpp * (diskon_persen_sup / 100);
        document.getElementById('vdiskonsup').value = formatcemua(Math.round(diskon_sup));
        document.getElementById('vdiskontotal').value = formatcemua(Math.round(diskon_sup + diskon));
        var diskon_total = parseFloat(formatulang(document.getElementById('vdiskontotal').value));
        if (isNaN(diskon_total)) {
            var diskon_total = 0;
        }
        var tot_dpp = dpp - diskon_total;
        var tot_ppn = tot_dpp * (parseFloat(formatulang(document.getElementById('ppn_op').value)) / 100);
        /* console.log(diskon); */
        document.getElementById('diskon_persen').textContent = formatcemua(Math.round((diskon_total / dpp) * 100));
        document.getElementById('vtotalbruto').value = formatcemua(Math.round(dpp));
        document.getElementById('vtotaldpp').value = formatcemua(Math.round(tot_dpp));

        /** total ppn ambil dari perhitungan for loop diatas */
        document.getElementById('vtotalppn').value = formatcemua(ppn);

        /* document.getElementById('vtotaldis').value = formatcemua(vdiskon);
        document.getElementById('vtotalnet').value = formatcemua(vnetto); */
        // document.getElementById('vtotalnet').value = formatcemua(Math.round(tot_dpp) + Math.round(tot_ppn));
        document.getElementById('vtotalnet').value = formatcemua(nilai_faktur);
    }


    function plus(i) {
        let harga = parseFloat(formatulang($('#vharga' + i).val()));
        if ($('#plus' + i).is(':checked')) {
            $('#qty_total' + i).val(parseFloat($('#nquantity' + i).val().toString().replaceAll(",", "")) + parseFloat($('#toleransi' + i).val()));
        } else {
            $('#qty_total' + i).val(parseFloat($('#nquantity' + i).val().toString().replaceAll(",", "")));
        }
        hitung();
    }

    // function hitungnilai(i) {
    //     var totfak = formatulang(document.getElementById('vtotalfa').value);
    //     var totdpp = formatulang(document.getElementById('vtotaldpp').value);
    //     var totppn = formatulang(document.getElementById('vtotalppn').value);
    //     var totfak = formatulang(document.getElementById('vtotalfa').value);
    //     var tipe   = formatulang(document.getElementById('ie').value);

    //     //alert(totfak + " " +totdpp+ " " + " "+totppn);
    //     var sj = document.getElementById('isj' + i).value;

    //     if (document.getElementById('cek' + i).checked == true) {
    //         var nilaisj = formatulang($('#vtotalsem' + i).val());
    //         totakhir = parseFloat(totfak) + parseFloat(nilaisj);
    //     } else {
    //         var nilaisj = formatulang($('#vtotalsem' + i).val());
    //         totakhir = parseFloat(totfak) - parseFloat(nilaisj);
    //     }

    //     if (document.getElementById('isjaja').value == '') {
    //         document.getElementById('isjaja').value = sj;
    //     } else {
    //         document.getElementById('isjaja').value = document.getElementById('isjaja').value + ';' + sj;
    //     }

    //     document.getElementById('vtotalfa').value = formatcemua(totakhir);
    //     document.getElementById('isjaja').value = sj;

    //     var total = formatulang(document.getElementById('vtotalfa').value);
    //     var diskon = formatulang(document.getElementById('diskonsup').value);
    //     var diskon2 = formatulang(document.getElementById('vdiskon').value);
    //     if(tipe == 'I'){
    //         bruto   = total;
    //         vdis    = diskon/100;
    //         vdiskon = parseFloat(bruto)*parseFloat(vdis);
    //         vnet    = bruto - vdiskon - diskon2;
    //         dpp     = parseFloat(vnet)/1.1;
    //         ppn     = dpp*0.1;
    //         vnetto  = vnet;
    //     }else if(tipe == 'E'){
    //         bruto   = total*1.1;
    //         vdis    = diskon/100;
    //         vdiskon = parseFloat(bruto)*parseFloat(vdis);
    //         vnet    = bruto - vdiskon;
    //         dpp     = vnet/1.1;
    //         ppn     = dpp*0.1;
    //         vdis2   = diskon2/100;
    //         vdiskon2= parseFloat(vnet)*parseFloat(vdis2);
    //         vnetto  = vnet - vdiskon2;
    //     }
    //     document.getElementById('vtotaldpp').value = formatcemua(Math.round(dpp));
    //     document.getElementById('vtotalppn').value = formatcemua(Math.round(ppn));
    //     document.getElementById('vtotalbruto').value = formatcemua(bruto);
    //     document.getElementById('vtotaldis').value = formatcemua(vdiskon);
    //     document.getElementById('vtotalnet').value = formatcemua(vnetto);
    //     document.getElementById('vtotalneto').value = formatcemua(vnetto);
    // }

    function hitungnilai_20212203(i) {
        var totfak = formatulang(document.getElementById('vtotalfa').value);
        var totdpp = formatulang(document.getElementById('vtotaldpp').value);
        var totppn = formatulang(document.getElementById('vtotalppn').value);
        var totfak = formatulang(document.getElementById('vtotalfa').value);
        var tipe = formatulang(document.getElementById('ie').value);

        //alert(totfak + " " +totdpp+ " " + " "+totppn);
        var sj = document.getElementById('isj' + i).value;

        if (document.getElementById('cek' + i).checked == true) {
            var nilaisj = formatulang($('#vtotalsem' + i).val());
            totakhir = parseFloat(totfak) + parseFloat(nilaisj);
        } else {
            var nilaisj = formatulang($('#vtotalsem' + i).val());
            totakhir = parseFloat(totfak) - parseFloat(nilaisj);
        }

        if (document.getElementById('isjaja').value == '') {
            document.getElementById('isjaja').value = sj;
        } else {
            document.getElementById('isjaja').value = document.getElementById('isjaja').value + ';' + sj;
        }

        document.getElementById('vtotalfa').value = formatcemua(totakhir);
        document.getElementById('isjaja').value = sj;

        var total = formatulang(document.getElementById('vtotalfa').value);
        var diskon = formatulang(document.getElementById('diskonsup').value);
        var diskon2 = formatulang(document.getElementById('vdiskon').value);
        if (tipe == 'I') {
            bruto = total;
            vdis = diskon / 100;
            vdiskon = parseFloat(bruto) * parseFloat(vdis);
            vnet = bruto - vdiskon - diskon2;
            dpp = parseFloat(vnet) / 1.1;
            ppn = dpp * 0.1;
            vnetto = vnet;
        } else if (tipe == 'E') {
            bruto = total * 1.1;
            vdis = diskon / 100;
            vdiskon = parseFloat(bruto) * parseFloat(vdis);
            vnet = bruto - vdiskon;
            dpp = vnet / 1.1;
            ppn = dpp * 0.1;
            vdis2 = diskon2 / 100;
            vdiskon2 = parseFloat(vnet) * parseFloat(vdis2);
            vnetto = vnet - vdiskon2;
        }
        document.getElementById('vtotaldpp').value = formatcemua(Math.round(dpp));
        document.getElementById('vtotalppn').value = formatcemua(Math.round(ppn));
        document.getElementById('vtotalbruto').value = formatcemua(bruto);
        document.getElementById('vtotaldis').value = formatcemua(vdiskon);
        document.getElementById('vtotalnet').value = formatcemua(vnetto);
        document.getElementById('vtotalneto').value = formatcemua(vnetto);
    }

    // function hitungdiskon() {

    //     var vnetto = formatulang($('#vtotalneto').val());
    //     var vnetto2 = formatulang($('#vtotalneto').val());
    //     var vdiskon = formatulang($('#vdiskon').val());
    //     if (vdiskon == '') {
    //         vdiskon = 0;
    //     }

    //     //vdis  = vdiskon/100;
    //     //total = parseFloat(vnetto)*parseFloat(vdis);
    //     //totalnet= parseFloat(vnetto2)-parseFloat(total);
    //     totalnet = parseFloat(vnetto2) - parseFloat(vdiskon);
    //     dpp = parseFloat(totalnet) / 1.1;
    //     ppn = dpp * 0.1;

    //     //$('#vtotalnet').val(formatMoney(totalnet,2,',','.'));
    //     document.getElementById('vtotalnet').value = formatcemua(Math.round(totalnet));
    //     document.getElementById('vtotaldpp').value = formatcemua(Math.round(dpp));
    //     document.getElementById('vtotalppn').value = formatcemua(Math.round(ppn));
    // }

    // function hitungnilaipp(){
    //     var jml = $('#jml').val();
    //     var pkp = $('#fsupplierpkp').val();
    //     var tipepajak = $('#ipaymenttype').val();
    //     var totop=0;
    //     var tot=0;
    //     var selisih=0;
    //     var dpp=0;
    //     var ppn=0;
    //     var gtotppn=0;
    //     var gtotop=0;
    //     var gtot=0;
    //     var gtotselisih=0;

    //     if(pkp='t')
    //     {
    //       for(var i=1; i<=jml; i++)
    //       {
    //         var qty = $('#nquantity'+i).val()==''?$('#nquantity'+i).val(0):qty;
    //         qty = $('#nquantity'+i).val() || 0;

    //         // var hrgop = formatulang($('#vpriceop'+i).val());

    //         var hrg = formatulang($('#vharga'+i).val())==''?$('#vharga'+i).val(0):hrg;
    //         hrg   = formatulang($('#vharga'+i).val()) || 0; 

    //         var diskon = $('#vdiskon').val()==''?$('#diskon').val(0):diskon;
    //         diskon = $('#vdiskon').val() || 0;

    //         if(tipepajak=='0')
    //         {
    //           // totop = (parseFloat(hrgop)*parseFloat(qty))-parseFloat(diskon);
    //           // $('#vtotalop'+i).val(formatcemua(totop));
    //           tot = (parseFloat(hrg)*parseFloat(qty))-parseFloat(diskon);
    //           $('#vtotalsem'+i).val(formatcemua(tot));
    //           // selisih = totop-tot;
    //           // $('#selisih'+i).val(formatcemua(selisih));

    //           var pi = tot/1.1;
    //           ppn = tot-pi;
    //           $('#vppn'+i).val(formatMoney(ppn,2,',','.'));

    //           gtotppn += ppn;
    //           // gtotop += totop;
    //           gtot += tot;
    //         } else {
    //           // totop = (parseFloat(hrgop)*parseFloat(qty))-parseFloat(diskon);
    //           // $('#vtotalop'+i).val(formatcemua(totop));
    //           tot = (parseFloat(hrg)*parseFloat(qty))-parseFloat(diskon);
    //           $('#vtotalsem'+i).val(formatcemua(tot));
    //           // selisih = totop-tot;
    //           // $('#selisih'+i).val(formatcemua(selisih));

    //           // pe=pajak exclude
    //           var pe = tot*0.1;
    //           $('#vppn'+i).val(formatMoney(pe,2,',','.'));
    //           var newtot = parseFloat(pe)+parseFloat(tot);

    //           // peop=pajak exclude op
    //           // var peop = totop*0.1;
    //           // var newtotop = parseFloat(peop)+parseFloat(totop);

    //           gtotppn += pe;
    //           // gtotop += newtotop;
    //           gtot += newtot;
    //         }

    //         // $('#grandtotop').val(formatcemua(gtotop));
    //         $('#vtotalfa').val(formatcemua(gtot));
    //         $('#vtotalppn').val(formatMoney(gtotppn,2,',','.'));
    //         dpp = gtot/1.1;
    //         $('#vtotaldpp').val(formatMoney(dpp,2,',','.'));
    //         // gtotselisih = gtotop-gtot;
    //         // $('#grandselisih').val(formatcemua(gtotselisih));
    //       }
    //     } else {
    //       for(var i=1; i<=jml; i++)
    //       {
    //         var qty = $('#nquantity'+i).val()==''?$('#nquantity'+i).val(0):qty;
    //         qty = $('#nquantity'+i).val() || 0;

    //         // var hrgop = formatulang($('#vpriceop'+i).val());

    //         var hrg = formatulang($('#vharga'+i).val())==''?$('#vharga'+i).val(0):hrg;
    //         hrg   = formatulang($('#vharga'+i).val()) || 0; 

    //         var diskon = $('#vdiskon').val()==''?$('#vdiskon').val(0):diskon;
    //         diskon = $('#vdiskon').val() || 0;
    //         $('#vppn'+i).val(0);
    //         // totop = (parseFloat(hrgop)*parseFloat(qty))-parseFloat(diskon);
    //         // $('#vtotalop'+i).val(formatcemua(totop));
    //         tot = (parseFloat(hrg)*parseFloat(qty))-parseFloat(diskon);
    //         $('#vtotalsem'+i).val(formatcemua(tot));
    //         // selisih = totop-tot;
    //         // $('#selisih'+i).val(formatcemua(selisih));

    //         // gtotop += totop;
    //         gtot += tot;
    //       }
    //       // $('#grandtotop').val(formatcemua(gtotop));
    //       $('#vtotalfa').val(formatcemua(gtot));
    //       $('#vtotalppn').val(0);
    //       $('#vtotaldpp').val(0);
    //       // gtotselisih = gtotop-gtot;
    //       // $('#grandselisih').val(formatcemua(gtotselisih));
    //     }
    // }

    function tgl_jatuhtempo() {
        //<?php //$da=$data->sup_top; $int = (int)$da; echo date("d-m-Y", strtotime('+'.$int.' day', strtotime(date('d-m-Y'))));
            ?>

        var dfsupp = $('#dfsupp').val();
        var suptop = $('#suptop').val();

        var a = parseInt(suptop);
        //var d = new Date(2018, 12, 24);
        var arr = dfsupp.split("-");
        var d = arr[0];
        //alert(d);
        var m = arr[1];

        var y = arr[2];
        var x = y + " " + m + " " + d;
        //alert(x);
        var date = new Date(x);
        //alert(date);

        date.setDate(date.getDate() + a); // add 30 days 
        var year = date.getFullYear();
        var month = date.getMonth();
        var ndate = date.getDate();
        //alert(month);
        var day = new Date(year, month, ndate);
        //alert(day);      
        var year1 = day.getFullYear();
        var month1 = day.getMonth() + 1; //getMonth is zero based;
        // alert(month1);
        var mm = ("0" + month1).slice(-2);
        //alert(mm);
        var day1 = ("0" + day.getDate()).slice(-2);
        dnew = day1 + "-" + mm + "-" + year1;
        //alert(dnew);
        $('#djatuhtempo').val(dnew);
    }

    /* function max_tgl(val) {
        $('#dpajak').datepicker('destroy');
        $('#dpajak').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('dnota').value,
        });
    }
    $('#dpajak').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('dnota').value,
    }); */

    function validasi() {
        var s = 0;
        var pkp = $('#fsupplierpkp').val();

        var textinputs = document.querySelectorAll('input[type=checkbox]');
        var empty = [].filter.call(textinputs, function(el) {
            return !el.checked
        });

        if (pkp == 't') {
            /*if (document.getElementById('ipajak').value == '') {
                swal("No Pajak Masih Kosong");
                return false;
            } else */
            if (textinputs.length == empty.length) {
                swal("BTB Masih Kosong, Pilih Minimal 1 BTB!");
                return false;
            } else {
                return true;
            }
        } else {
            if (textinputs.length == empty.length) {
                swal("BTB Masih Kosong, Pilih Minimal 1 BTB!");
                return false;
            } else {
                return true;
            }
        }
    }

    function hitung() {
        var jml = $('#jml').val();
        var vBruto = 0,
            vSubtotal = 0,
            vDpp = 0,
            vDppLain = 0,
            vPpn = 0,
            itemTotal = 0,
            itemDiskonTotal = 0,
            vNetto = 0,
            nDiskon1 = 0,
            nDiskon2 = 0,
            nDiskon3 = 0,
            nDiskon4 = 0,
            vDiskon1 = 0,
            vDiskon2 = 0,
            vDiskon3 = 0,
            vDiskon4 = 0,
            vDiskonGrandTotal = 0;
        var vHarga = 0,
            nQty = 0,
            nPpn = 0,
            pengali, pembagi, vTotal, vNilaiFaktur;
        var gBruto = 0,
            gDpp = 0,
            gPpn = 0,
            gNetto = 0;

        for (var i = 1; i <= jml; i++) {
            // vHarga = formatulang($('#vharga_manual' + i).val());
            vHarga = formatulang($('#s_harga_manual' + i).val());
            if (isNaN(vHarga)) {
                vHarga = 0;
            }
            // vHarga = parseFloat(vHarga).toFixed(2);
            /** harga barang tidak dibulatkan */
            vHarga = parseFloat(vHarga);

            nQty = formatulang($('#qty_total' + i).val());
            if (isNaN(nQty)) {
                nQty = 0;
            }
            // nQty = parseFloat(nQty).toFixed(2);
            nQty = parseFloat(nQty);

            nPpn = formatulang($('#nppn' + i).val());
            if (isNaN(nPpn)) {
                nPpn = 0;
            }
            nPpn = parseFloat(nPpn).toFixed(2);

            // display nilai
            vBruto = (parseFloat(vHarga) * parseFloat(nQty)).toFixed(2);
            // console.log('vBruto ', vBruto);
            $('#v_harga_total' + i).val(formatdecimal(vBruto, 2));

            nDiskon1 = formatulang($('#n_diskon_1_' + i).val());
            if (isNaN(nDiskon1)) {
                nDiskon1 = 0;
            }
            if (nDiskon1 > 0 && nDiskon1 > 100) {
                nDiskon1 = 100;
                $('#n_diskon_1_' + i).val(nDiskon1);
            }
            // set vDiskon1
            vDiskon1 = vBruto * (nDiskon1 / 100);
            if (isNaN(vDiskon1)) {
                vDiskon1 = 0;
            }


            nDiskon2 = formatulang($('#n_diskon_2_' + i).val());
            if (isNaN(nDiskon2)) {
                nDiskon2 = 0;
            }
            if (nDiskon2 > 0 && nDiskon2 > 100) {
                nDiskon2 = 100;
                $('#n_diskon_2_' + i).val(nDiskon2);
            }
            // set vDiskon2
            vDiskon2 = (vBruto - vDiskon1) * (nDiskon2 / 100);
            if (isNaN(vDiskon2)) {
                vDiskon2 = 0;
            }


            nDiskon3 = formatulang($('#n_diskon_3_' + i).val());
            if (isNaN(nDiskon3)) {
                nDiskon3 = 0;
            }
            if (nDiskon3 > 0 && nDiskon3 > 100) {
                nDiskon3 = 100;
                $('#n_diskon_3_' + i).val(nDiskon3);
            }
            // set vDiskon3
            vDiskon3 = (vBruto - vDiskon1 - vDiskon2) * (nDiskon3 / 100);
            if (isNaN(vDiskon3)) {
                vDiskon3 = 0;
            }

            // console.log(vDiskon1);

            // vDiskon2 = formatulang($('#v_diskon_2_' + i).val());
            // if (isNaN(vDiskon2)) {
            //     vDiskon2 = 0;
            // }
            // vDiskon2 = parseFloat(vDiskon2).toFixed(2);

            // vDiskon3 = formatulang($('#v_diskon_3_' + i).val());
            // if (isNaN(vDiskon3)) {
            //     vDiskon3 = 0;
            // }
            // vDiskon3 = parseFloat(vDiskon3).toFixed(2);

            // vDiskon4 = formatulang($('#v_diskon_4_' + i).val());
            // if (isNaN(vDiskon4)) {
            //     vDiskon4 = 0;
            // }
            // vDiskon4 = parseFloat(vDiskon4).toFixed(2);

            // itemDiskonTotal = parseFloat(vDiskon1); /* + parseFloat(vDiskon2) + parseFloat(vDiskon3) + parseFloat(vDiskon4); */
            // if (isNaN(itemDiskonTotal)) {
            //     itemDiskonTotal = 0;
            // }

            vDpp = (parseFloat(vBruto) - (parseFloat(vDiskon1) + parseFloat(vDiskon2) + parseFloat(vDiskon3))).toFixed(2);
            // console.log('vdpp: ', vDpp);

            $('#vdpp' + i).val(formatdecimal(vDpp));

            vDppLain = vDpp;
            /** hitung PPN */
            if ($('#fsupplierpkp').val() == 't') {

                /* hitung PPN 11/12 */
                pengali = parseFloat($('#pengali' + i).val());
                pembagi = parseFloat($('#pembagi' + i).val());
                if (pengali > 0 && pembagi > 0) {
                    vDppLain = (vDpp * pengali) / pembagi;
                    vDppLain = vDppLain.toFixed(2);
                    vPpn = vDppLain * (pembagi / 100);
                    vPpn = vPpn.toFixed(2);
                } else {
                    /* hitung PPN 11 */
                    vPpn = (vDpp * (nPpn / 100)).toFixed(2);
                }
                // console.log(vDppLain, vPpn);
            }
            // console.log('vppn: ', vPpn);

            vNetto = (parseFloat(vDpp) + parseFloat(vPpn)).toFixed(0);
            // console.log(itemTotal);

            $('#r_dpp_lain' + i).val(formatdecimal(vDppLain));
            $('#vppn' + i).val(formatdecimal(vPpn));
            $('#vtotalsem' + i).val(formatcemua(vNetto));
            $('#v_diskon_1_' + i).val(formatdecimal(vDiskon1));
            $('#v_diskon_2_' + i).val(formatdecimal(vDiskon2));
            $('#v_diskon_3_' + i).val(formatdecimal(vDiskon3));

            // tambahkan ke grand total
            if ($("#cek" + i + ":checked").length > 0) {
                gBruto += parseFloat(vBruto);
                gDpp += parseFloat(vDpp);
                gPpn += parseFloat(vPpn);
                gNetto += parseFloat(vNetto);
                vDiskonGrandTotal += (parseFloat(vDiskon1) + parseFloat(vDiskon2) + parseFloat(vDiskon3));
            }
        }

        /** hitung footer grand total */
        if (isNaN(gBruto)) {
            gBruto = 0;
        }

        if (isNaN(gDpp)) {
            gDpp = 0;
        }

        if (isNaN(gPpn)) {
            gPpn = 0;
        }
        // console.log('gPpn:', gPpn);

        if (isNaN(gNetto)) {
            gNetto = 0;
        }

        if (isNaN(vDiskonGrandTotal)) {
            vDiskonGrandTotal = 0;
        }

        document.getElementById('vtotalbruto').value = formatcemua(Math.round(gBruto));
        document.getElementById('vtotaldpp').value = formatcemua(Math.round(gDpp));
        document.getElementById('vtotalppn').value = formatcemua(gPpn);
        document.getElementById('vtotalnet').value = formatcemua(gNetto);
        document.getElementById('v_diskon_grand_total').value = formatcemua(vDiskonGrandTotal);
    }

    function initCustomDatepicker(elem, startDate) {
        /** get old value */
        let oldValue = elem.val();

        elem.datepicker('destroy');

        // (Optional) parse or format the date if needed
        let options = {
            autoclose: true,
            todayHighlight: true,
            format: 'dd-mm-yyyy',
            todayBtn: 'linked'
        };

        if (startDate) {
            options.startDate = startDate;
        }

        elem.datepicker(options);

        const parse = (str) => {
            let [d, m, y] = str.split('-').map(Number);
            return new Date(y, m - 1, d);
        };

        if (parse(startDate) > parse(oldValue)) {
            elem.val(startDate);
        }
    }
</script>