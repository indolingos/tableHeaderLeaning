<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-2">Bagian Pembuat</label>
                        <label class="col-md-2">Nomor Dokumen</label>
                        <label class="col-md-2">Tgl Dokumen</label>
                        <label class="col-md-2">Supplier</label>
                        <label class="col-md-2">Nomor Dokumen Supplier</label>
                        <label class="col-md-2">Tgl Dokumen Supplier</label>
                        <div class="col-sm-2">
                            <?php $e_bagian_name = ''; ?>
                            <input type="hidden" name="igudangold" id="igudangold" value="<?= $data->id_bagian_pembuat; ?>">
                            <select name="igudang" id="igudang" class="form-control select2" onchange="number();" required="" disabled>
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <?php $is_selected = ($row->id == $data->id_bagian_pembuat) ? 'selected' : ''; ?>
                                        <?php if ($is_selected == 'selected') {
                                            $e_bagian_name = $row->e_bagian_name . ' (' . $row->i_bagian . ')';
                                        } ?>
                                        <option value="<?= $row->id; ?>" <?= $is_selected ?>>
                                            <?= $row->e_bagian_name . ' (' . $row->i_bagian . ')'; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <!-- <input type="text" class="form-control input-sm" value="<?= $e_bagian_name ?>" readonly> -->
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                <input type="hidden" name="idocumentold" id="idocumentold" value="<?= $data->i_document; ?>">
                                <input type="text" name="idocument" id="idocument" readonly="" autocomplete="off" maxlength="17" class="form-control input-sm" value="<?= $data->i_document ?>" aria-label="Text input with dropdown button">
                            </div>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-2">
                            <input id="ddocument" name="ddocument" class="form-control input-sm date date-document" onchange="number();" value="<?= $data->d_document; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->id_bagian_pembuat; ?>">
                            <select class="form-control d-none select2" id="isupplier" name="isupplier" data-placeholder="Pilih Supplier" disabled>
                                <option value="<?= $data->id_supplier ?>"><?= $data->e_supplier ?></option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <div class="input-group">
                                <input type="text" name="idocumentsupplier" id="idocumentsupplier" autocomplete="off" onkeyup="gede(this);" maxlength="17" class="form-control input-sm" value="<?= $data->i_document_supplier ?>" aria-label="Text input with dropdown button" readonly>
                            </div>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-2">
                            <input id="ddocumentsupplier" name="ddocumentsupplier" class="form-control input-sm date date-document" value="<?= $data->d_document_supplier ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-2">Nomor Dokumen SJ</label>
                        <label class="col-md-2">Tgl Dokumen SJ</label>
                        <label class="col-md-2">Nomor Dokumen OM</label>
                        <label class="col-md-2">Tgl Dokumen OM</label>
                        <label class="col-md-2">Nomor SJ</label>
                        <label class="col-md-2">Tgl SJ</label>
                        <div class="col-sm-2">
                            <input type="hidden" id="idreferensisj" name="idreferensisj" class="form-control input-sm" required="" value="<?= $data->id_sj; ?>" readonly>
                            <input type="text" id="ireferensisj" name="ireferensisj" class="form-control input-sm" required="" value="<?= $data->i_document_referensi; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dreferensisj" name="dreferensisj" class="form-control input-sm date" required="" value="<?= $data->d_document_referensi; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="ireferensiom" name="ireferensiom" class="form-control input-sm" required="" value="<?= $data->i_referensi_om; ?>" readonly>
                            <input type="hidden" id="idreferensiom" name="idreferensiom" class="form-control input-sm" required="" value="<?= $data->id_document_om; ?>">
                            <input type="hidden" id="etablename" name="etablename" class="form-control input-sm" required="" value="<?= $data->e_table_name; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dreferensiom" name="dreferensiom" class="form-control input-sm date" required="" value="<?= $data->d_referensi_om; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="ireferensisj" name="ireferensisj" class="form-control input-sm" required="" value="<?= $data->i_referensi_sj; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dreferensisj" name="dreferensisj" class="form-control input-sm date" required="" value="<?= $data->d_referensi_om; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Pelanggan</label>
                        <label class="col-md-3">Gudang Penerima</label>
                        <label class="col-sm-3">Keterangan</label>
                        <div class="col-sm-3">
                            <input type="text" id="etypemakloon" name="etypemakloon" class="form-control input-sm" required="" value="<?= $data->e_type_makloon_name ?>" readonly>
                            <input type="hidden" id="idtypemakloon" name="idtypemakloon" class="form-control input-sm" required="" value="<?= $data->id_type_makloon; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="ecustomername" name="ecustomername" class="form-control input-sm" required="" value="<?= $data->e_customer_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_bagian_penerima" id="id_bagian_penerima" class="form-control input-sm select2" disabled>
                                <option value="<?= $data->id_bagian_penerima ?>" selected><?= $data->e_bagian_name_penerima ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <textarea class="form-control input-sm" rows="4" name="remark" placeholder="Isi keterangan jika ada!" readonly><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;Change Requested</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times"></i>&nbsp;&nbsp;Reject</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $data->id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>&nbsp;
                        </div>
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
                        <th style="width: 10%;">Kode Produk/Material</th>
                        <th style="width: 25%;">Nama Produk/Material</th>
                        <th style="width: 10%;">Satuan</th>
                        <th class="text-right" style="width: 8%;">Quantity Kirim</th>
                        <th class="text-right" style="width: 8%;">Quantity Terima</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="items[<?= $i ?>][idproduct]" id="idproduct<?= $i; ?>" class="form-control input-sm" value="<?= $row->id_product; ?>">
                                    <input readonly="" type="hidden" name="items[<?= $i ?>][idocumentsj]" id="idocumentsj<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_document_sj; ?>">
                                    <input readonly="" type="hidden" name="items[<?= $i ?>][idocumentom]" id="idocumentom<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_document_om; ?>">
                                    <input readonly="" type="hidden" name="items[<?= $i ?>][etablename]" id="etablename<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_table_name; ?>">
                                    <input readonly="" type="text" name="items[<?= $i ?>][iproductjasa]" id="iproductjasa<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_product_jasa; ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="items[<?= $i ?>][eproductjasa]" id="eproductjasa<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_product_jasa_name); ?>">
                                </td>
                                <td>
                                    <input type="hidden" id="idsatuan<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="items[<?= $i ?>][idsatuan]" value="<?= $row->id_satuan; ?>" readonly>
                                    <input type="text" id="esatuanname<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="items[<?= $i ?>][esatuanname]" value="<?= $row->e_satuan_name; ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" id="nquantitykirim<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="items[<?= $i ?>][nquantitykirim]" value="<?= $row->n_quantity_sj_sisa; ?>" readonly>
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $row->n_quantity_sj_sisa; ?>" id="nquantitykirimsisa<?= $i; ?>" name="items[<?= $i ?>][nquantitykirimsisa]" />
                                    <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm nquantity" autocomplete="off" name="items[<?= $i ?>][nquantity]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity; ?>" onkeyup="angkahungkul(this); ceksisa(<?= $i; ?>);" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $row->e_remark ?>" id="e_note<?= $i; ?>" class="form-control input-sm" name="items[<?= $i ?>][e_note]" readonly>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>
<script>
    $(document).ready(function() {
        fixedtable($('.table'));
        $('.select2').select2({
            width: '100%',
        });
    });
</script>