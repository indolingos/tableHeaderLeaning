<style>
    th,
    td {
        padding: 0.60rem !important;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?>
                <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Bagian Pembuat</label>
                        <label class="col-md-3 d-none">No Dokumen</label>
                        <label class="col-md-2 d-none">Tanggal Dokumen</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Nomor Faktur</label>
                        <label class="col-md-3">Tgl Faktur Supplier</label>

                        <div class="col-sm-3">
                            <select name="ibagian" id="ibagian" class="form-control input-sm select2" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($row->i_bagian == $data->i_bagian) { ?> selected <?php } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-3 d-none">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="inotaold" id="inotaold" value="<?= $data->i_nota; ?>">
                                <input type="text" name="inota" id="inota" readonly="" onkeyup="gede(this);" placeholder="FP-2010-000001" class="form-control input-sm input-sm" value="<?= $data->i_nota; ?>" aria-label="Text input with dropdown button">
                                <!-- <span class="input-group-addon">
                                    <input type="checkbox" id="ceklis" aria-label="Checkbox for following text input">
                                </span> -->
                            </div>
                            <!-- <span class="notekode">Format : (<?= $data->i_nota; ?>)</span><br> -->
                            <span class="notekode" hidden="true"><b>* No. Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-2 d-none">
                            <input type="hidden" name="d_sj_supplier" id="d_sj_supplier" value="<?= date('d-m-Y', strtotime($data->d_sj_supplier)) ?>">
                            <input type="hidden" name="d_btb" id="d_btb" value="<?= $date->d_btb; ?>">
                            <input type="text" name="dnota" id="dnota" class="form-control input-sm" value="<?= date("d-m-Y", strtotime($data->d_nota)) ?>" readonly="" onchange="max_tgl(this.value);">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="isupplier" class="form-control input-sm" value="<?= $data->i_supplier; ?>" readonly>
                            <input type="text" name="isuppliername" class="form-control input-sm" value="<?= $data->e_supplier_name; ?>" readonly>
                            <input type="hidden" name="fsupplierpkp" id="fsupplierpkp" class="form-control input-sm" value="<?= $data->f_pkp; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="ifaktur" id="ifaktur" class="form-control input-sm" value="<?= $data->i_faktur_supplier; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="dfsupp" id="dfsupp" class="form-control input-sm" value="<?= date("d-m-Y", strtotime($data->d_faktur_supplier)); ?>" readonly onchange="return tgl_jatuhtempo();">
                        </div>

                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Nomor Pajak</label>
                        <label class="col-md-3">Tanggal Pajak</label>
                        <label class="col-md-3">Tgl Terima Faktur</label>
                        <label class="col-md-3">Tgl Jatuh Tempo</label>
                        <div class="col-sm-3">
                            <input type="text" name="ipajak" id="ipajak" class="form-control input-sm" value="<?= $data->i_pajak; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="dpajak" id="dpajak" class="form-control input-sm" value="<?php if ($data->d_pajak != null) {
                                                                                                                    echo date("d-m-Y", strtotime($data->d_pajak));
                                                                                                                } ?>" readonly>
                        </div>

                        <div class="col-sm-3">
                            <input type="text" name="dreceivefaktur" id="dreceivefaktur" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data->d_terima_faktur)); ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="djatuhtempo" id="djatuhtempo" class="form-control input-sm date" value="<?= date("d-m-Y", strtotime($data->d_jatuh_tempo)); ?>" readonly="">
                            <input type="hidden" name="suptop" id="suptop" class="form-control input-sm" value="<?= $data->sup_top; ?>" readonly="">
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label class="col-md-1">Diskon (Rp.)</label>
                        <label class="col-md-1">Jml Dis Reg</label>
                        <label class="col-md-2">Nilai Total DPP</label>
                        <label class="col-md-2">Nilai Total PPN</label>   
                        <label class="col-md-2">Jumlah Nilai Bruto</label>
                        <label class="col-md-4">Jumlah Nilai Netto</label>
                        <div class="col-sm-2">
                             <input type="text" name="vdiskon" id="vdiskon" class="form-control input-sm" value="<?= $data->v_diskon_lain; ?>" onkeyup="hitungdiskon()">
                             <input type="hidden" name="diskonsup" id="diskonsup" class="form-control input-sm" value="<?= $data->n_diskon; ?>" readonly>
                        </div> 
                         <div class="col-sm-2">
                            <input type="text" name="vtotaldis" id="vtotaldis" class="form-control input-sm" value="<?= $data->v_sub_diskon; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="vtotaldpp" id="vtotaldpp" class="form-control input-sm" value="<?= $data->v_dpp; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="vtotalppn" id="vtotalppn" class="form-control input-sm" value="<?= $data->v_ppn; ?>" readonly>
                        </div> 
                        <div class="col-sm-2">
                           <input type="text" name="vtotalbruto" id="vtotalbruto" class="form-control input-sm" value="<?= $data->v_total_bruto; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="vtotalnet" id="vtotalnet" class="form-control input-sm" value="<?= $data->v_total_net; ?>" readonly>
                            <input type="hidden" name="vtotalneto" id="vtotalneto" class="form-control input-sm" value="<?= $data->v_total_net; ?>" readonly>
                             <input type="hidden" name="vtotal_neto" id="vtotal_neto" class="form-control input-sm" value="" readonly>
                        </div>
                        <div class="col-sm-2">
                           <input type="hidden" name="vtotalfa" id="vtotalfa" class="form-control input-sm" value="<?= $data->v_total; ?>" readonly>
                        </div>                    
                    </div>   -->
                    <div class="form-group row">
                        <label class="col-md-12">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea class="form-control input-sm input-sm" name="eremark" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <?php if ($data->i_status == '1') { ?>
                            <div class="col-sm-12">
                                <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" onclick="return validasi();"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm" onclick="return getenabledsend();"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            </div>
                        <?php } else { ?>
                            <div class="col-sm-12">
                                <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                    <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                                    <button hidden="true" type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o ml-2"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <?php } ?>
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $search_product ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                                <?php if ($data->i_status == '1') { ?>
                                    <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                    <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                                <?php } elseif ($data->i_status == '2') { ?>
                                    <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                                <?php } ?>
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
                        <th>No</th>
                        <th>No BTB</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan In</th>
                        <!-- <th>Qty Eks</th>
                        <th>Satuan Eks</th> -->
                        <th class="text-right">Qty In</th>
                        <th class="text-right">Toleransi</th>
                        <th class="text-center">Plus Toleransi</th>
                        <th class="text-right">Total Qty</th>
                        <th class="text-right">Harga (OP)</th>
                        <th class="text-right d-none">Harga Faktur</th>
                        <th class="text-right">Total Harga</th>
                        <th class="text-right">(% Diskon)</th>
                        <th class="text-right" hidden>(Rp Diskon)</th>
                        <th class="text-right">DPP</th>
                        <th class="text-right">DPP Lain</th>
                        <th class="text-right">PPN</th>
                        <th class="text-right">Jumlah Total (Rp.)</th>
                        <!-- <th class="text-right">Pembulatan (Rp.)</th> -->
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
                                <input type="hidden" name="id_item_<?= $i ?>" value="<?= $row->id ?>">
                                <td class="col-sm-1 text-center">
                                    <?php echo $i; ?>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:170px" class="form-control input-sm" type="hidden" id="idiop<?= $i; ?>" name="idiop<?= $i; ?>" value="<?= $row->id_op; ?>" readonly>
                                    <input style="width:170px" class="form-control input-sm" type="hidden" id="idbtb<?= $i; ?>" name="idbtb<?= $i; ?>" value="<?= $row->id_btb; ?>" readonly>
                                    <input style="width:170px" class="form-control input-sm" type="text" id="ibtb<?= $i; ?>" name="ibtb<?= $i; ?>" value="<?= $row->i_btb; ?>" readonly>
                                    <input type="hidden" name="pengali<?= $i ?>" id="pengali<?= $i ?>" value="<?= $row->pengali ?>" readonly>
                                    <input type="hidden" name="pembagi<?= $i ?>" id="pembagi<?= $i ?>" value="<?= $row->pembagi ?>" readonly>
                                    <!-- <input type="hidden" name="v_diskon_1_<?= $i ?>" id="v_diskon_1_<?= $i ?>" value="0" readonly> -->
                                    <input type="hidden" name="v_diskon_1_<?= $i ?>" id="v_diskon_2_<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="v_diskon_1_<?= $i ?>" id="v_diskon_3_<?= $i ?>" value="0" readonly>
                                    <input type="hidden" name="v_diskon_1_<?= $i ?>" id="v_diskon_4_<?= $i ?>" value="0" readonly>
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
                                    <input style="width:100px" class="form-control text-right input-sm" type="text" id="nquantity<?= $i; ?>" name="qty<?= $i; ?>" value="<?php echo number_format($row->n_quantity_btb, 2); ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="toleransi<?= $i; ?>" name="toleransi<?= $i; ?>" value="<?php echo $row->n_toleransi; ?>" readonly>
                                </td>
                                <td class="col-sm-1 text-center">
                                    <input type="checkbox" <?php if ($row->f_toleransi == 't') {
                                                                echo "checked";
                                                            }; ?> id="plus<?php echo $i; ?>" class="form-control input-sm" name="plus<?php echo $i; ?>" onclick="plus(<?php echo $i ?>)">
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="qty_total<?= $i; ?>" name="nquantity<?= $i; ?>" value="<?php echo $row->n_quantity; ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control text-right input-sm" type="text" id="vharga<?= $i; ?>" name="vharga<?= $i; ?>" value="<?= number_format($row->v_price, 2); ?>" readonly>
                                    <input style="width:100px" class="form-control input-sm" type="hidden" id="itipe<?= $i; ?>" name="itipe<?= $i; ?>" value="<?= $row->f_ppn; ?>" readonly>
                                    <input style="width:100px" class="form-control input-sm" type="hidden" id="nppn<?= $i; ?>" name="nppn<?= $i; ?>" value="<?= $ppnop->ppn_op; ?>" readonly>
                                </td>
                                <td class="col-sm-1 d-none" style="min-width: 140px;">
                                    <?php /* harga default sama dengan harga OP */ ?>
                                    <input type="hidden" id="vharga_manual<?= $i; ?>" name="vharga_manual<?= $i; ?>" value="<?= $row->v_price_manual ?>" onkeyup="angkahungkul(this);hitung();">
                                    <select class="form-control input-sm select2" name="s_harga_manual<?= $i ?>" id="s_harga_manual<?= $i ?>">
                                        <option value="<?= $row->v_price_manual ?>" selected><?= number_format($row->v_price_manual, 4) ?></option>
                                    </select>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_harga_total<?= $i; ?>" name="v_harga_total<?= $i; ?>" value="<?= number_format($row->v_price_manual * $row->n_quantity) ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="n_diskon_1_<?= $i; ?>" name="n_diskon_1_<?= $i; ?>" value="<?= $row->n_diskon ?>" onkeyup="angkahungkul(this);hitung();">
                                </td>
                                <td class="col-sm-1" hidden>
                                    <input style="width:100px" class="form-control input-sm text-right" type="text" id="v_diskon_1_<?= $i; ?>" name="v_diskon_1_<?= $i; ?>" value="<?= $row->v_total_diskon ?>" readonly>
                                </td>
                                <td class="col-sm-1 ">
                                    <input style="width:100px" class="form-control text-right input-sm" type="text" id="vdpp<?= $i; ?>" name="vdpp<?= $i; ?>" value="<?= $row->v_dpp; ?>" readonly>
                                </td>
                                <?php /** hitung dpp 11/12 */
                                $v_dpp_lain = $row->v_dpp;
                                $v_ppn = 0;
                                if ($data->f_pkp) {
                                    if ($row->pengali > 0 && $row->pembagi > 0) {
                                        $v_dpp_lain = ($row->v_dpp * $row->pengali) / $row->pembagi;
                                        $v_ppn = $v_dpp_lain * ($row->pembagi / 100);
                                    } else {
                                        $v_ppn = $row->v_dpp * ($row->n_ppn / 100);
                                    }
                                }
                                ?>
                                <td class="col-sm-1 ">
                                    <input style="width:100px" class="form-control text-right input-sm" type="text" id="r_dpp_lain<?= $i; ?>" name="r_dpp_lain<?= $i; ?>" value="<?= number_format($v_dpp_lain); ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:100px" class="form-control text-right input-sm" type="text" id="vppn<?= $i; ?>" name="vppn<?= $i; ?>" value="<?= number_format($v_ppn); ?>" readonly>
                                </td>
                                <td class="col-sm-1">
                                    <input style="width:150px" type="hidden" id="vtotal<?= $i; ?>" name="vtotal<?= $i; ?>" value="<?= $row->v_total; ?>" readonly>
                                    <input style="width:150px" class="form-control text-right input-sm" name="totalfake<?php echo $i; ?>" id="totalfake<?php echo $i; ?>" type="hidden" value="<?php echo number_format($row->v_total, 2); ?>" readonly>
                                    <input style="width:150px" class="form-control text-right input-sm" type="text" id="vtotalsem<?= $i; ?>" name="vtotalsem<?= $i; ?>" value="<?= $row->v_total; ?>" readonly>
                                </td>
                                <td class="col-sm-1" style="display: none;">
                                    <input style="width:150px" class="form-control input-sm text-right" type="text" id="v_pembulatan_item<?= $i; ?>" name="v_pembulatan_item<?= $i; ?>" value="<?= number_format($row->v_pembulatan_item); ?>" onfocus="if($(this).val()=='0'){$(this).val('')}" onblur="if($(this).val()==''){$(this).val('0')}" onkeyup="angkahungkul(this);">
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="15">Nilai Bruto Rp.</th>
                        <th><input type="text" name="vtotalbruto" id="vtotalbruto" class="form-control text-right input-sm" value="0" readonly></th>
                        <th colspan="3" style="display: none;">Diskon Supplier (%)</th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="15">Total Diskon Rp.</th>
                        <th><input type="text" name="v_diskon_grand_total" id="v_diskon_grand_total" class="form-control text-right input-sm" value="0" readonly></th>
                    </tr>
                    <tr style="display: none;">
                        <th class="text-right" colspan="15">Nilai Diskon Tambahan Rp.</th>
                        <th>
                            <input type="text" autocomplete="off" name="vdiskon" id="vdiskon" class="form-control text-right input-sm" onblur="if(this.value==''){this.value='0';hitung();}" onfocus="if(this.value=='0'){this.value='';}" value="<?= number_format($data->v_sub_diskon); ?>" onkeyup="hitung();">
                            <input type="hidden" name="vdiskonsup" id="vdiskonsup" class="form-control input-sm" value="0" readonly>
                        </th>
                        <th>
                            <input type="text" name="diskonsup" id="diskonsup" class="form-control text-right input-sm" value="<?= $data->n_diskon; ?>" readonly>
                        </th>
                        <!-- <th class="text-right" colspan="2"></th> -->
                    </tr>
                    <tr style="display: none;">
                        <th class="text-right" colspan="15">Nilai Diskon Total (<span id="diskon_persen"><?= $data->n_diskon; ?></span>%) Rp.</th>
                        <th>
                            <input type="text" autocomplete="off" name="vdiskontotal" id="vdiskontotal" class="form-control text-right input-sm" value="0" readonly>
                        </th>
                        <!-- <th class="text-right" colspan="3"></th> -->
                    </tr>
                    <tr>
                        <th class="text-right" colspan="15">Nilai DPP Rp.</th>
                        <th><input type="text" name="vtotaldpp" id="vtotaldpp" class="form-control text-right input-sm" value="0" readonly></th>
                        <!-- <th class="text-right" colspan="3"></th> -->
                    </tr>
                    <tr>
                        <th class="text-right" colspan="15">Nilai PPN Rp.</th>
                        <th><input type="text" name="vtotalppn" id="vtotalppn" class="form-control text-right input-sm" value="0" readonly></th>
                        <th style="display: none;">Pembulatan</th>
                        <th class="text-right" style="display: none;" colspan="2"></th>
                    </tr>
                    <tr>
                        <th class="text-right" colspan="15">Nilai Netto Rp.</th>
                        <th><input type="text" name="vtotalnet" id="vtotalnet" class="form-control text-right input-sm" value="0" readonly></th>
                        <th style="display: none;"><input type="text" name="v_pembulatan" id="v_pembulatan" class="form-control text-right input-sm" value="<?= number_format($data->v_pembulatan); ?>" onfocus="if($(this).val()=='0'){$(this).val('')}" onblur="if($(this).val()==''){$(this).val('0')}" onkeyup="angkahungkul(this);"></th>
                        <th class="text-right" style="display: none;" colspan="2"></th>
                    </tr>
                </tfoot>
                <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                <input type="hidden" name="ppn_op" id="ppn_op" value="<?= $ppnop->ppn_op; ?>">
            </table>
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        showCalendar('.date');
        $(".select2").select2();
        // hitungnilai();
        fixedtable($('.table'));

        // trigger hitung toleransi
        for (let i = 1; i <= $('#jml').val(); i++) {
            if ($('#plus' + i).is(':checked')) {
                plus(i);
            }
        }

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

        $('input[id*="n_diskon_1_"]').each(function() {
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
            t.on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const value = data.id;
                t.closest('tr').children().find(`input[name*="vharga_manual"]`).val(value).trigger('keyup');
            });
        })

        hitung();
        showCalendar('#dnota', 0, null, <?= date_closing($folder) ?>);
        $('#dfsupp, #dreceivefaktur, #djatuhtempo').datepicker({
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
            initCustomDatepicker($('#dfsupp'), value);
            $('#dfsupp').trigger('change');
        })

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
        $("#send").attr("hidden", false);
        $("#send").attr("disabled", false);
    }); */

    function getenabledsend() {
        $('#send').attr("disabled", true);
        $('#submit').attr("disabled", true);
    }

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "', '" . $search_product; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "', '" . $search_product; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "', '" . $search_product; ?>');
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
                if (data == 1 && ($('#inota').val() != $('#inotaold').val())) {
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
            $("#inota").val("<?= $id; ?>");
        }
        hitung();
    });

    function max_tgl(val) {
        $('#dpajak').datepicker('destroy');
        $('#dpajak').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('d_sj_supplier').value,
        });
    }

    $('#dpajak').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: "dd-mm-yyyy",
        todayBtn: "linked",
        daysOfWeekDisabled: [0],
        startDate: document.getElementById('d_sj_supplier').value,
    });
    /*
        function hitungnilai(){
            var totfak = formatulang(document.getElementById('vtotalfa').value);
            if(document.getElementById('cek'+i).checked==true){
                var nilaisj = document.getElementById('vtotal'+i).value;
                totakhir = parseFloat(totfak)+parseFloat(nilaisj);
                
            } else {
                var nilaisj = document.getElementById('vtotal'+i).value;
                totakhir = parseFloat(totfak)-parseFloat(nilaisj);
            }
            document.getElementById('vtotalfa').value = formatcemua(totakhir);
        }*/

    // function tgl_jatuhtempo(){
    //     var dpajak  = $('#dpajak').val(); 
    //     var suptop  = $('#suptop').val();  
    //     var dpajak  = $('#dpajak').val();
    //     var a       = parseInt(suptop);
    //     var da      = dpajak.substr(0, 2);
    //     var ma      = dpajak.substr(3, 2);
    //     var ya      = dpajak.substr(6, 4);
    //     var today   = new Date(ya, ma, da);

    //     var year    = today.getFullYear();
    //     var month   = today.getMonth();
    //     var date    = today.getDate();


    //     var day     = new Date(year, month, date+a);

    //     mnth = ("0" + (day.getMonth())).slice(-2),
    //     dath = ("0" + day.getDate()).slice(-2);
    //     jam  = [dath, mnth, today.getFullYear()].join("-");

    //     $('#djatuhtempo').val(jam);
    // }

    function hitungnilai() {
        var jml = $('#jml').val();
        //var total = formatulang($('#vtotalfa').val());
        var diskon = formatulang($('#diskonsup').val());
        var diskon2 = formatulang($('#vdiskon').val());
        var totfak = formatulang(document.getElementById('vtotalfa').value);
        totakhir = 0;
        for (var i = 1; i <= jml; i++) {
            var tipe = $('#itipe' + i).val();
            $('#ie').val(tipe);
            // alert(tipe);
            var nilaisj = formatulang($('#vtotalsem' + i).val());
            totakhir += parseFloat(nilaisj);
            total = totakhir;

            // if(tipe == 'I'){
            //     bruto   = total;
            //     vdis    = diskon/100;
            //     vdiskon = parseFloat(bruto)*parseFloat(vdis);
            //     vnet    = bruto - vdiskon - diskon2;
            //     dpp     = parseFloat(vnet)/1.1;
            //     ppn     = dpp*0.1;
            //     // vdis2   = diskon2/100;
            //     // vdiskon2= parseFloat(vnet)*parseFloat(vdis2);
            //     vnetto  = vnet;

            // }else if(tipe == 'E'){
            //     bruto   = total*1.1;
            //     vdis    = diskon/100;
            //     vdiskon = parseFloat(bruto)*parseFloat(vdis);
            //     vnet    = bruto - vdiskon;
            //     dpp     = vnet/1.1;
            //     ppn     = dpp*0.1;
            //     vdis2   = diskon2/100;
            //     vdiskon2= parseFloat(vnet)*parseFloat(vdis2);
            //     vnetto  = vnet - vdiskon2;
            // }      
            document.getElementById('vtotal_neto').value = formatcemua(total);
        }
    }

    function tgl_jatuhtempo() {
        //<?php //$da=$data->sup_top; $int = (int)$da; echo date("d-m-Y", strtotime('+'.$int.' day', strtotime(date('d-m-Y'))));
            ?>

        var dfsupp = $('#dfsupp').val();
        var suptop = $('#suptop').val();

        var a = parseInt(suptop);
        //var d = new Date(2018, 11, 24);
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

    function hitungdiskon() {
        var vnetto = formatulang($('#vtotalneto').val());
        var vnetto2 = formatulang($('#vtotalneto').val());
        var vdiskon = formatulang($('#vdiskon').val());
        if (vdiskon == '') {
            vdiskon = 0;
        }

        //vdis  = vdiskon/100;
        //total = parseFloat(vnetto)*parseFloat(vdis);
        //totalnet= parseFloat(vnetto2)-parseFloat(total);
        totalnet = parseFloat(vnetto2) - parseFloat(vdiskon);
        dpp = parseFloat(totalnet) / 1.1;
        ppn = dpp * 0.1;

        //$('#vtotalnet').val(formatMoney(totalnet,2,',','.'));
        document.getElementById('vtotalnet').value = formatcemua(Math.round(totalnet));
        document.getElementById('vtotaldpp').value = formatcemua(Math.round(dpp));
        document.getElementById('vtotalppn').value = formatcemua(Math.round(ppn));
        document.getElementById('vtotal_neto').value = formatcemua(Math.round(totalnet));
    }

    function validasi() {
        var s = 0;
        var textinputs = document.querySelectorAll('input[type=checkbox]');
        var empty = [].filter.call(textinputs, function(el) {
            return !el.checked
        });
        if (textinputs.length == empty.length) {
            // alert("Maaf Tolong Pilih Minimal 1 SJ!");
            // return false;
        } else if (document.getElementById('dnota').value == '') {
            alert("Maaf Tolong Pilih Tanggal Faktur");
            return false;
        } else if (document.getElementById('dpajak').value == '') {
            alert("Maaf Tolong Pilih Tanggal Pajak");
            return false;
        } else {
            return true
        }
    }

    function hitung_20250222() {
        var jml = $('#jml').val();
        var bruto = 0;
        var subtotal = 0;
        var dpp = 0;
        var ppn = 0;
        for (var i = 1; i <= jml; i++) {
            var harga = parseFloat(formatulang($('#vharga_manual' + i).val()));
            var qty = parseFloat(formatulang($('#qty_total' + i).val()));
            var n_ppn = parseFloat(formatulang($('#nppn' + i).val()));
            /* if ($("#cek" + i + ":checked").length > 0) { */
            var v_dpp = harga * qty;
            if (isNaN(v_dpp)) {
                v_dpp = 0;
            }
            $('#vdpp' + i).val(formatcemua(Math.round(v_dpp)));

            var v_ppn = (v_dpp * (n_ppn / 100));
            if (isNaN(v_ppn)) {
                v_ppn = 0;
            }
            $('#vppn' + i).val(formatcemua(Math.round(v_ppn)));

            v_ppn = parseFloat(formatulang($('#vppn' + i).val()));
            v_total = (parseFloat(v_dpp) + parseFloat(v_ppn));
            if (isNaN(v_total)) {
                v_total = 0;
            }
            $('#vtotalsem' + i).val(formatcemua(Math.round(v_total)));

            dpp += v_dpp;
            ppn += v_ppn;
            subtotal += v_total;
            /* } */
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
        // var tot_ppn = tot_dpp * (parseFloat(formatulang(document.getElementById('ppn_op').value)) / 100);
        var tot_ppn = ppn;
        console.log(ppn);
        document.getElementById('diskon_persen').textContent = formatcemua(Math.round((diskon_total / dpp) * 100));
        document.getElementById('vtotalbruto').value = formatcemua(Math.round(dpp));
        document.getElementById('vtotaldpp').value = formatcemua(Math.round(tot_dpp));
        document.getElementById('vtotalppn').value = formatcemua(Math.round(ppn));
        document.getElementById('vtotalnet').value = formatcemua(Math.round(tot_dpp) + Math.round(tot_ppn));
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
            vHarga = parseFloat(vHarga);

            nQty = formatulang($('#qty_total' + i).val());
            if (isNaN(nQty)) {
                nQty = 0;
            }
            nQty = parseFloat(nQty);

            nPpn = formatulang($('#nppn' + i).val());
            if (isNaN(nPpn)) {
                nPpn = 0;
            }
            nPpn = parseFloat(nPpn).toFixed(2);

            // display nilai
            vBruto = (parseFloat(vHarga) * parseFloat(nQty)).toFixed(2);
            $('#v_harga_total' + i).val(formatdecimal(vBruto));

            nDiskon1 = formatulang($('#n_diskon_1_' + i).val());
            if (isNaN(nDiskon1)) {
                nDiskon1 = 0;
            }
            if (nDiskon1 > 0 && nDiskon1 > 100) {
                nDiskon1 = 100;
                $('#n_diskon_1_' + i).val(nDiskon1);
            }
            // set vDiskon1
            vDiskon1 = (vBruto * nDiskon1) / 100;
            if (isNaN(vDiskon1)) {
                vDiskon1 = 0;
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

            vDpp = (parseFloat(vBruto) - parseFloat(vDiskon1)).toFixed(2);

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

            vNetto = (parseFloat(vDpp) + parseFloat(vPpn)).toFixed(0);
            // console.log(itemTotal);

            $('#r_dpp_lain' + i).val(formatdecimal(vDppLain));
            $('#vppn' + i).val(formatdecimal(vPpn));
            $('#vtotalsem' + i).val(formatcemua(vNetto));
            $('#v_diskon_1_' + i).val(formatdecimal(vDiskon1));

            // tambahkan ke grand total
            // if ($("#cek" + i + ":checked").length > 0) {
            // }
            gBruto += parseFloat(vBruto);
            gDpp += parseFloat(vDpp);
            gPpn += parseFloat(vPpn);
            gNetto += parseFloat(vNetto);
            vDiskonGrandTotal += parseFloat(vDiskon1);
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

    function plus(i) {
        console.log('plus', i);
        let harga = parseFloat(formatulang($('#vharga' + i).val()));
        if ($('#plus' + i).is(':checked')) {
            $('#qty_total' + i).val(parseFloat($('#nquantity' + i).val().toString().replaceAll(",", "")) + parseFloat($('#toleransi' + i).val()));
        } else {
            $('#qty_total' + i).val(parseFloat($('#nquantity' + i).val().toString().replaceAll(",", "")));
        }
        hitung();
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