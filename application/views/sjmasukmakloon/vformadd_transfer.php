<style type="text/css">
    .font {
        font-size: 16px;
        background-color: #e1f1e4;
    }
</style>
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan_transfer'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus fa-lg mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <label class="col-md-3">Jenis</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" required="" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>"><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="">
                                    <input type="text" name="idocument" required="" id="isj" readonly="" autocomplete="off" onkeyup="gede(this);" class="form-control input-sm" value="" aria-label="Text input with dropdown button">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="ddocument" required="" id="ddocument" class="form-control input-sm date" value="<?= date('d-m-Y'); ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <select name="i_jenis" id="i_jenis" required="" class="form-control input-sm select2">
                                    <!-- default selected external -->
                                    <option value="2" selected>Eksternal</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Partner</label>
                            <label class="col-md-3">Nomor Referensi</label>
                            <label class="col-md-3">Surat Jalan Dari Supplier</label>
                            <label class="col-md-3">Tanggal Supplier</label>
                            <div class="col-sm-3">
                                <select name="idpartner" id="idpartner" required="" class="form-control input-sm select2">
                                    <!-- default selected supplier -->
                                    <option value="<?= @$supplier->id ?>" selected><?= @$supplier->e_supplier_name ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select type="text" multiple="multiple" name="idreff[]" required="" id="idreff" class="form-control input-sm select2">
                                    <!-- default selected referensi support multiple -->
                                    <?php /*
                                <?php $list_referensi_id = []; ?>
                                <?php foreach ($referensi_header as $referensi) { $referensi = (object) $referensi; ?>
                                    <?php if (!in_array($referensi->id, $list_referensi_id)) { ?>
                                        <option value="<?= $referensi->id ?>" selected>
                                            Nomor : <?= @$referensi->i_document_ref ?>, Makloon : <?= @$e_type_makloon_name ?>, Tanggal: <?= @$referensi->d_document_ref ?>
                                        </option>
                                    <?php $list_referensi_id[] = $referensi->id; } ?>
                                <?php } ?>
                                */ ?>

                                    <option value="<?= @$id_referensi ?>" selected>
                                        Nomor : <?= @$i_document_ref ?>, Makloon : <?= @$e_type_makloon_name ?>, Tanggal: <?= @$d_document_ref ?>
                                    </option>
                                </select>
                                <input type="hidden" name="dreff" id="dreff" class="form-control input-sm">
                                <input type="hidden" name="idtype" id="idtype" class="form-control input-sm" value="<?= @$id_type_makloon ?>">
                            </div>
                            <div class="col-sm-3">
                                <!-- default i_document_sj support multiple -->
                                <?php /* 
                            <?php $list_referensi_sj = []; ?>
                            <?php foreach ($referensi_header as $referensi) { $referensi = (object) $referensi; ?>
                                <?php if (!in_array($referensi->i_document_sj, $list_referensi_sj)) { ?>                                    
                                    <?php $list_referensi_sj[] = $referensi->i_document_sj; ?>
                                <?php } ?>
                            <?php } ?>
                            <input type="text" id="idocumentsup" name="idocumentsup" class="form-control input-sm" required="" value="<?= join(", ", $list_referensi_sj) ?>" readonly>
                            */ ?>
                                <input type="text" id="idocumentsup" name="idocumentsup" class="form-control input-sm" required="" value="<?= $i_document_sj ?>" readonly>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="dsupplier" name="dsupplier" class="form-control input-sm date" required="" value="<?= date('d-m-Y', strtotime($d_document_sj)); ?>">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3">Keterangan</label>
                            <label class="col-md-3">Nomor OM: <span class="font-italic text-danger">(Opsional)</span></label>
                            <label class="col-md-3"></label>
                            <label class="col-md-3"></label>
                            <div class="col-sm-3">
                                <textarea type="text" rows="4" id="eremark" name="eremark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"></textarea>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" id="i_document_om" name="i_document_om" class="form-control input-sm" placeholder="OM-YYMM-PCK-0001" value="<?= $i_document_om ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-4">
                                <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save fa-lg mr-2"></i>Simpan</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left fa-lg mr-2"></i>Kembali</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" disabled="true" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o fa-lg mr-2"></i>Send</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <span class="notekode"><b>Note : Tanggal Dokumen Tidak Boleh Kurang Dari Tanggal Referensi!</b></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="col-sm-12">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center" width="3%">No</th>
                            <th>Referensi</th>
                            <th>Kode WIP</th>
                            <th width="35%">Nama Barang WIP</th>
                            <th colspan="2">Warna</th>
                            <th colspan="3">Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $last_product = null; ?>
                        <?php $index = 0;
                        $counter = 1; ?>
                        <?php foreach (@$items as $item) {
                            $i_document_sj = $item['i_document_sj'];
                        ?>

                            <?php $current_product = $item['id_product_base'];
                            if ($last_product == null || $last_product != $current_product) { ?>

                                <tr class="table-active">
                                    <td class="text-center"><?= $counter ?></td>
                                    <td><?= $i_document_sj ?></td>
                                    <td><?= $item['i_product_base'] ?></td>
                                    <td><?= $item['e_product_basename'] ?></td>
                                    <td colspan="2"><?= $item['e_color_name'] ?></td>
                                    <td colspan="3"><?= $item['e_size_name'] ?></td>
                                </tr>
                                <tr class="table-success">
                                    <td class="text-center">
                                        <a href="#" onclick="toge(<?= $counter + 1 ?>); return false;" class="toggler<?= $counter + 1 ?>" data-icon-name="fa-eye" data-prod-cat="eye_<?= $counter + 1 ?>"><i class="fa fa-eye fa-lg text-success"></i></a>
                                    </td>
                                    <td><b>List Detail Barang</b></td>
                                    <td><b>Kode Material</b></td>
                                    <td><b>Nama Material</b></td>
                                    <td><b>Satuan</b></td>
                                    <td class="text-right"><b>Qty Utuh</b></td>
                                    <td class="text-right"><b>Jml Kirim</b></td>
                                    <td class="text-right"><b>Jml Terima</b></td>
                                    <td colspan="2"><b>Keterangan</b></td>
                                </tr>

                            <?php $last_product = $current_product;
                                $counter += 1;
                            } ?>

                            <?php
                            /** kondisi zigzag
                             *  JIKA item product pada dokumen 
                             *  
                             * */
                            ?>

                            <?php
                            $json = $item['data_json'];
                            foreach ($json as $key) { ?>
                                <tr class="table-warning cat_eye_<?= $counter ?>">
                                    <td class="text-center">#</td>
                                    <td>
                                        <input type="hidden" id="idkeluar<?= $index ?>" name="idkeluar<?= $index ?>" value="<?= $key->id_keluar ?>">
                                        <input type="hidden" id="idreferensiitem<?= $index ?>" name="idreferensiitem<?= $index ?>" value="<?= $key->id_referensi_item ?>">
                                        <input type="hidden" id="idmaterial<?= $index ?>" name="idmaterial<?= $index ?>" value="<?= $key->id_material_masuk ?>">
                                        <input type="hidden" id="nqty<?= $index ?>" name="nqty<?= $index ?>" value="<?= $key->n_quantity ?>">
                                        <input type="hidden" id="n_qty_keluar<?= $index ?>" name="n_qty_keluar<?= $index ?>" value="<?= $key->n_quantity_keluar ?>">
                                        <input type="hidden" id="e_type_makloon_name<?= $index ?>" name="e_type_makloon_name<?= $index ?>" value="<?= @$key->e_type_makloon_name ?>">
                                        <input type="hidden" id="n_qty_masuk_keuangan<?= $index ?>" name="n_qty_masuk_keuangan<?= $index ?>" value="<?= $key->n_quantity_masuk ?>">
                                        <input type="hidden" id="iddocument<?= $index ?>" name="iddocument<?= $index ?>" value="<?= $key->id_referensi ?>">
                                        <input type="hidden" id="idmateriallist<?= $index ?>" name="idmateriallist<?= $index ?>" value="<?= $key->id_material_masuk ?>">
                                        <input class="form-control input-sm" readonly type="text" id="idocument<?= $index ?>" name="idocument<?= $index ?>" value="<?= $key->i_document_ref ?>">
                                        <input type="hidden" id="quantity_sj_kirim_max<?= $index ?>" name="quantity_sj_kirim_max<?= $index ?>" value="<?= $key->n_quantity ?>">
                                    </td>
                                    <td><input class="form-control input-sm" readonly type="text" id="imateriallist<?= $index ?>" name="imateriallist<?= $index ?>" value="<?= $key->i_material_masuk ?>"></td>
                                    <td><input class="form-control input-sm" readonly type="text" id="emateriallist<?= $index ?>" name="emateriallist<?= $index ?>" value="<?= $key->e_material_name_masuk ?>"></td>
                                    <td><input readonly class="form-control input-sm" type="text" id="esatuanlist<?= $index ?>" name="esatuanlist<?= $index ?>" value="<?= $key->e_satuan_name_masuk ?>"></td>
                                    <td><input class="form-control input-sm text-right" type="text" readonly id="n_quantity_utuh<?= $index ?>" name="n_quantity_utuh<?= $index ?>" value="<?= $key->n_quantity_masuk ?>"></td>
                                    <td><input class="form-control input-sm text-right" type="text" readonly id="nqtylistsisa<?= $index ?>" name="nqtylistsisa<?= $index ?>" value="<?= ($key->n_quantity_masuk - $key->n_quantity_terima) ?>"></td>
                                    <td><input class="form-control input-sm text-right" autocomplete="off" type="text" id="nqtylist<?= $index ?>" name="nqtylist<?= $index ?>" onkeyup="angkahungkul(this); cekjml(<?= $index ?>); cekMaxQty(<?= $index ?>)" value="<?= @$key->nx ?>"></td>
                                    <td colspan="2"><input class="form-control input-sm" type="text" id="eremark<?= $index ?>" name="eremark<?= $index ?>" value="" placeholder="Isi keterangan jika ada!"></td>
                                </tr>
                        <?php }
                            $index++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $index ?>">
</form>
<!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    // global variable 
    /** inisialisasi hitungan awal, tidak perlu menampilkan swal */
    let INIT_AWAL = true;

    let MATERIAL_KIRIM = [];
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/

    $(document).ready(function() {
        /* init material kirim */
        $('input[id*="idreferensiitem"]').each(function() {
            const iMaterial = $(this).closest('tr').find('input[name*="imateriallist"]').val();
            const nQuantity = $(this).closest('tr').find('input[name*="quantity_sj_kirim_max"]').val();
            const obj = {
                i_material: iMaterial,
                n_quantity: nQuantity
            };

            MATERIAL_KIRIM.push(obj);
        })

        /** merge duplicate values */
        MATERIAL_KIRIM = Object.values(
            MATERIAL_KIRIM.reduce((acc, obj) => {
                let key = obj.i_material + "-" + obj.n_quantity;
                acc[key] = obj; // overwrite duplicates
                return acc;
            }, {})
        );


        /*----------  Load Form Validation  ----------*/
        // $('#cekinputan').validate({
        //     errorClass: "my-error-class",
        //     validClass: "my-valid-class"
        // });
        // $('#isj').mask('SS-0000-000000S');
        number();
        $('.select2').select2();
        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.tgl', 0, null, <?= date_closing($folder) ?>);

        /* $('#idtype').change(function(event) {
            $('#idpartner').val('');
            $('#idpartner').html('');
            $('#idreff').val('');
            $('#idreff').html('');
            $("#tabledatay tr:gt(0)").remove();
            $("#jml").val(0);
        }); */

        $('#idpartner').select2({
            placeholder: 'Pilih Partner',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/partner'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        idtype: $('#ibagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).change(function(event) {
            $('#idreff').val('');
            $('#idreff').html('');
            $("#tabledatay tr:gt(0)").remove();
            $("#jml").val(0);
        });

        $('#idreff').select2();

        // $('#idreff').select2({
        //     placeholder: 'Cari Referensi',
        //     allowClear: true,
        //     ajax: {
        //         url: '<?= base_url($folder . '/cform/referensi'); ?>',
        //         dataType: 'json',
        //         delay: 250,
        //         data: function(params) {
        //             var query = {
        //                 q: params.term,
        //                 idpartner: $('#idpartner').val(),
        //                 idtype: $('#ibagian').val(),
        //                 i_jenis: $('#i_jenis').val()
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
        // }).change(function() {

        //     /*----------  GET DATA DETAIL AFTER CHANGE REFERENSI  ----------*/

        //     $.ajax({
        //         type: "post",
        //         data: {
        //             'id': $(this).val(),
        //         },
        //         url: '<?= base_url($folder . '/cform/detailreferensi'); ?>',
        //         dataType: "json",
        //         success: function(data) {
        //             // console.log(data['data']['id_type_makloon'].length);
        //             if (data['data']) {
        //                 $('#dreff').val(data['data']['d_date']);
        //                 $('#idtype').val(data['data']['id_type_makloon']);
        //             }

        //             if (data['detail'].length > 0) {
        //                 $("#tabledatay").attr("hidden", false);
        //                 $("#detail").attr("hidden", false);
        //                 $("#tabledatay tr:gt(0)").remove();
        //                 $('#jml').val(data['detail'].length);

        //                 var jmllist = data['detail'].length;

        //                 var no = 1;
        //                 var group = "";
        //                 for (let x = 0; x < data['detail'].length; x++) {
        //                     var cols = "";
        //                     var cols1 = "";
        //                     var cols2 = "";
        //                     var newRow = $("<tr class='table-active'>");
        //                     var newRow1 = $("<tr class='table-success'>");
        //                     if (group == "") {
        //                         cols += `<td class="text-center">${no}</td>
        //                             <td>${data['detail'][x]['i_document']}</td>
        //                             <td>${data['detail'][x]['i_product_wip']}</td>
        //                             <td>${data['detail'][x]['e_product_wipname']}</td>
        //                             <td colspan="2">${data['detail'][x]['e_color_name']}</td>
        //                             <td colspan="3">${data['detail'][x]['e_size_remark']}</td>`;
        //                         cols2 += `<td><a href="#" onclick="toge(${no}); return false;" class="toggler${no}" data-icon-name="fa-eye" data-prod-cat="eye_${no}"><i class="fa fa-eye fa-lg text-success"></i></a></td>
        //                             <td><b>List Detail Barang</b></td>
        //                             <td><b>Kode Material</b></td>
        //                             <td><b>Nama Material</b></td>
        //                             <td><b>Satuan</b></td>
        //                             <td class="text-right"><b>Jml Kirim</b></td>
        //                             <td class="text-right"><b>Jml Terima</b></td>
        //                             <td colspan="2"><b>Keterangan</b></td>
        //                             </tr>`;
        //                     } else {
        //                         if (group != data['detail'][x]['id_document'] + data['detail'][x]['id_keluar']) {
        //                             var newRow = $("<tr class='table-active'>");
        //                             no++;
        //                             cols += `<td class="text-center">${no}</td>
        //                             <td>${data['detail'][x]['i_document']}</td>
        //                             <td>${data['detail'][x]['i_product_wip']}</td>
        //                             <td>${data['detail'][x]['e_product_wipname']}</td>
        //                             <td></td>
        //                             <td colspan="2"></td>
        //                             <td></td>
        //                             <td class="text-right"></td></tr>`;
        //                         cols2 += `<td><a href="#" onclick="toge(${no}); return false;" class="toggler${no}" data-icon-name="fa-eye" data-prod-cat="eye_${no}"><i class="fa fa-eye fa-lg text-success"></i></a></td>
        //                             <td><b>List Detail Barang</b></td>
        //                             <td><b>Kode Material</b></td>
        //                             <td><b>Nama Material</b></td>
        //                             <td><b>Satuan</b></td>
        //                             <td class="text-right"><b>Jml Kirim</b></td>
        //                             <td class="text-right"><b>Jml Terima</b></td>
        //                             <td colspan="2"><b>Keterangan</b></td>
        //                             </tr>`;
        //                         }
        //                     }
        //                     newRow.append(cols);
        //                     newRow1.append(cols2);
        //                     $("#tabledatay").append(newRow);
        //                     $("#tabledatay").append(newRow1);
        //                     group = data['detail'][x]['id_document'] + data['detail'][x]['id_keluar'];
        //                     var newRow2 = $(`<tr class="table-warning cat_eye_${no}">`);
        //                     cols1 += `<td class="text-center">#</td>';
        //                     <td>
        //                     <input type="hidden" id="idreferensiitem${x}" name="idreferensiitem${x}" value="${data['detail'][x]['id']}">
        //                     <input type="hidden" id="idmaterial${x}" name="idmaterial${x}" value="${data['detail'][x]['id_material_masuk']}">
        //                     <input type="hidden" id="nqty${x}" name="nqty${x}" value="${data['detail'][x]['n_quantity_masuk']}">
        //                     <input type="hidden" id="n_qty_keluar${x}" name="n_qty_keluar${x}" value="${data['detail'][x]['n_quantity_keluar']}">
        //                     <input type="hidden" id="e_type_makloon_name${x}" name="e_type_makloon_name${x}" value="${data['detail'][x]['e_type_makloon_name']}">
        //                     <input type="hidden" id="n_qty_masuk_keuangan${x}" name="n_qty_masuk_keuangan${x}" value="${data['detail'][x]['n_quantity_masuk']}">
        //                     <input type="hidden" id="iddocument${x}" name="iddocument${x}" value="${data['detail'][x]['id_document']}">
        //                     <input type="hidden" id="idmateriallist${x}" name="idmateriallist${x}" value="${data['detail'][x]['id_material_masuk']}">
        //                     <input class="form-control input-sm" readonly type="text" id="idocument${x}" name="idocument${x}" value="${data['detail'][x]['i_document']}"></td>
        //                     <td><input class="form-control input-sm" readonly type="text" id="imateriallist${x}" name="imateriallist${x}" value="${data['detail'][x]['i_material_masuk']}"></td>
        //                     <td><input class="form-control input-sm" readonly type="text" id="emateriallist${x}" name="emateriallist${x}" value="${htmlentity(data['detail'][x]['e_material_masuk'])}"></td>
        //                     <td><input readonly class="form-control input-sm" type="text" id="esatuanlist${x}" name="esatuanlist${x}" value="${data['detail'][x]['e_satuan_masuk']}"></td>
        //                     <td><input class="form-control input-sm text-right" type="text" readonly id="nqtylistsisa${x}" name="nqtylistsisa${x}" value="${data['detail'][x]['n_quantity_sisa']}"></td>
        //                     <td><input class="form-control input-sm text-right" autocomplete="off" type="text" id="nqtylist${x}" name="nqtylist${x}" onkeyup="angkahungkul(this); cekjml(${x});" value="${data['detail'][x]['n_quantity_sisa']}"></td>
        //                     <td colspan="2"><input class="form-control input-sm" type="text" id="eremark${x}" name="eremark${x}" value="" placeholder="Isi keterangan jika ada!"></td></tr>`;
        //                     newRow2.append(cols1);
        //                     $("#tabledatay").append(newRow2);
        //                 }
        //             }
        //         },
        //         error: function() {
        //             swal('Ada Kesalahan :(');
        //             $("#tabledatay tr:gt(0)").remove();
        //             $("#jml").val(0);
        //         }
        //     })
        // });

        /*----------  KONDISI PAS CHECKBOX DI NO DOKUMEN DIKLIK  ----------*/

        $('#ceklis').click(function(event) {
            if ($('#ceklis').is(':checked')) {
                $("#isj").attr("readonly", false);
            } else {
                $("#isj").attr("readonly", true);
                $("#ada").attr("hidden", true);
                number();
            }
        });

        /*----------  CEK NO DOKUMEN SAAT DIKETIK  ----------*/

        $("#isj").keyup(function() {
            $.ajax({
                type: "post",
                data: {
                    'kode': $(this).val(),
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/cekkode'); ?>',
                dataType: "json",
                success: function(data) {
                    if (data == 1) {
                        $("#ada").attr("hidden", false);
                        $("#submit").attr("disabled", true);
                    } else {
                        $("#ada").attr("hidden", true);
                        $("#submit").attr("disabled", false);
                    }
                },
                error: function() {
                    swal('Error :(');
                }
            });
        });

        /*----------  UPDATE STATUS DOKUMEN KE WAIT APPROVE ----------*/

        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        /*----------  UPDATE NO DOKUMEN SAAT TANGGAL DOKUMEN DAN BAGIAN PEMBUAT DIRUBAH  ----------*/

        $('#ddocument, #ibagian').change(function(event) {
            number();
        });

        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/

        // $('#submit').click(function(event) {
        //     var d1 = splitdate($('#ddocument').val());
        //     var d2 = splitdate($('#dreffhide').val());
        //     if ((d1 != null || d1 != '') && (d2 != null || d2 != '')) {
        //         if (d1 < d2) {
        //             swal('Maaf', 'Tanggal Dokumen Tidak Boleh Kurang Dari Tanggal Referensi!!!', 'error');
        //             $('#ddocument').val($('#dreffhide').val());
        //             return false;
        //         }
        //     } else {
        //         swal('Maaf', 'Tanggal Dokumen Tidak Boleh Kosong!!!', 'error');
        //         return false;
        //     }
        //     if ($("#jml").val() == 0) {
        //         swal('Isi data item minimal 1 !!!');
        //         return false;
        //     } else {
        //         // for (var i = 0; i < $("#jml").val(); i++) {
        //         //     if($("#nqty"+i).val()=='' || $("#nqty"+i).val()==null || $("#nqty"+i).val()==0){
        //         //         swal('Maaf :(','Jumlah Pemenuhan Harus Lebih Besar Dari 0!','error');
        //         //         return false;
        //         //     }
        //         // }
        //     }
        // });

        // /*----------  KONDISI SETELAH MENEKAN TOMBOL SIMPAN  ----------*/

        // /* $("form").submit(function(event) {
        //     event.preventDefault();
        //     $("input").attr("disabled", true);
        //     $("select").attr("disabled", true);
        //     $("#submit").attr("disabled", true);
        //     $("#send").attr("hidden", false);
        // }); */

        /*----------  VALIDASI SAAT MENEKAN TOMBOL SIMPAN  ----------*/
        $("#submit").click(function(event) {
            var valid = $("#cekinputan").valid();
            if (valid) {
                ada = false;
                var d1 = splitdate($('#ddocument').val());
                var d2 = splitdate($('#dreff').val());
                if ((d1 != null || d1 != '') && (d2 != null || d2 != '')) {
                    if (d1 < d2) {
                        swal('Maaf', 'Tanggal Dokumen Tidak Boleh Kurang Dari Tanggal Referensi!!!', 'error');
                        $('#ddocument').val($('#dreff').val());
                        return false;
                    }
                } else {
                    swal('Maaf', 'Tanggal Dokumen Tidak Boleh Kosong!!!', 'error');
                    return false;
                }
                if ($("#jml").val() == 0) {
                    swal('Isi data item minimal 1 !!!');
                    return false;
                } else {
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
                            url: '<?= base_url($folder . '/cform/simpan_transfer/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    $('#id').val(data.id);
                                    swal("Sukses!", "No Dokumen : " + data.kode +
                                        ", Berhasil Disimpan :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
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
                }
            }
            return false;
        });

        console.log('init_awal: ', INIT_AWAL);
        $('#tabledatay input[name*="nqtylist"]:not([readonly])').each(function() {
            setTimeout(() => {
                $(this).trigger('keyup');
            }, 500)
        });
        console.log('init_awal: ', INIT_AWAL);
    });

    /*----------  CEK QTY HEADER  ----------*/

    function cekqty(i, jml) {
        if (parseInt($('#nquantity' + i).val()) > parseInt($('#nquantitysisa' + i).val())) {
            swal('Maaf', 'Jumlah Kirim Tidak Boleh Lebih Dari Jumlah Sisa = ' + $('#nquantitysisa' + i).val() + '!', 'error');
            $('#nquantity' + i).val($('#nquantitysisa' + i).val());
        }
    }

    /*----------  CEK QTY ITEM  ----------*/

    function cekjml(i) {
        if (parseInt($('#nqtylist' + i).val()) > parseInt($('#nqtylistsisa' + i).val())) {
            swal('Maaf', 'Jumlah Kirim Tidak Boleh Lebih Dari Jumlah Sisa = ' + $('#nqtylistsisa' + i).val() + '!', 'error');
            $('#nqtylist' + i).val($('#nqtylistsisa' + i).val());
        }

        // if (parseInt($('#nqtylist'+i).val()) <= 0 ) {
        //     swal('Maaf :(','Jumlah Pemenuhan List Harus Lebih Besar dari 0!','error');
        //     $('#nqtylist'+i).val($('#nqtylistsisa'+i).val());
        // }
    }

    function cekMaxQty(i) {
        let idReferensiItem = $('#nqtylist' + i).closest('tr').find('input[id*="idreferensiitem"]').val();
        let inputQty = parseFloat($('#nqtylist' + i).val()) || 0;
        let iMaterial = $('#nqtylist' + i).closest('tr').find('input[id*="imateriallist"]').val();

        let isValid = true;
        let materialError = '';
        let quantityErrorMax = 0;
        let quantityErrorAllow = 0;

        /** Kumpulkan total quantity material (kecuali baris yang sedang diinput) */
        let materialTotals = {};

        $('input[id*="idreferensiitem"]').each(function() {
            let refItem = $(this).val();
            if (refItem == idReferensiItem) return; // skip baris yg diedit

            let row = $(this).closest('tr');
            let mat = row.find('input[name*="imateriallist"]').val();
            let qty = parseFloat(row.find('input[name*="nqtylist"]:not([readonly])').val()) || 0;

            if (!materialTotals[mat]) materialTotals[mat] = 0;
            materialTotals[mat] += qty;
        });

        /** Validasi terhadap MATERIAL_KIRIM */
        MATERIAL_KIRIM.forEach(obj => {
            let mat = obj.i_material;
            let maxQty = parseFloat(obj.n_quantity);

            let usedQty = materialTotals[mat] || 0;

            if (mat == iMaterial) {
                let totalIfAdded = usedQty + inputQty;

                if (totalIfAdded > maxQty) {
                    isValid = false;
                    materialError = mat;
                    quantityErrorMax = maxQty;
                    quantityErrorAllow = maxQty - usedQty;
                }
            }
        });

        /** Jika invalid: kembalikan qty ke batas maksimal */
        if (!isValid) {
            $('#nqtylist' + i).val(quantityErrorAllow);

            if (!INIT_AWAL) {
                swal("Maaf", `Material ${materialError} tidak boleh melebihi quantity kirim : ${quantityErrorMax}`, "info");
                return false;
            }
        }

        INIT_AWAL = false;
    }



    // function cekMaxQty(i) {        
    //     let idReferensiItem = $('#nqtylist'+i).closest('tr').find('input[id*="idreferensiitem"]').val();
    //     let inputQty = parseFloat($('#nqtylist'+i).val());
    //     if (isNaN(inputQty) || inputQty < 0) {
    //         inputQty = 0;
    //     }
    //     let iMaterial = $('#nqtylist'+i).closest('tr').find('input[id*="imateriallist"]').val();

    //     let isValid = true;
    //     let materialError = '';
    //     let quantityErrorMax = 0;
    //     let quantityErrorAllow = 0;
    //     let _MATERIAL_KIRIM_TMP = [];
    //     $('input[id*="idreferensiitem"]').each(function() {
    //         /** bukan sedang yang sedang di-input maka continue */
    //         const _idReferensiItem = $(this).val();
    //         if (_idReferensiItem == idReferensiItem) {
    //             return;
    //         }

    //         /** collect data material terikini */
    //         const iMaterial = $(this).closest('tr').find('input[name*="imateriallist"]').val();
    //         const nQuantity = $(this).closest('tr').find('input[name*="nqtylist"]:not([readonly])').val();
    //         const obj = {
    //             i_material: iMaterial,
    //             n_quantity: parseFloat(nQuantity)
    //         };

    //         if (_MATERIAL_KIRIM_TMP.length <= 0) {
    //             _MATERIAL_KIRIM_TMP.push(obj);                
    //         } else {
    //             _MATERIAL_KIRIM_TMP.map((obj) => {
    //                 if (key == obj.i_material) {
    //                     val += parseFloat(obj.n_quantity);
    //                 } else {
    //                     _MATERIAL_KIRIM_TMP.push(obj);
    //                 }
    //             })
    //         }

    //     });

    //     /** validasi per material */
    //     MATERIAL_KIRIM.map((obj) => {

    //         _MATERIAL_KIRIM_TMP.map((_obj) => {

    //             if (obj.i_material == _obj.i_material) {
    //                 if ((parseFloat(_obj.n_quantity) + parseFloat(inputQty)) > parseFloat(obj.n_quantity)) {                        
    //                     isValid = false;
    //                     materialError = _obj.i_material;
    //                     quantityErrorMax = obj.n_quantity;
    //                     quantityErrorAllow = parseFloat(quantityErrorMax) - parseFloat(_obj.n_quantity);
    //                 }
    //             }
    //         })
    //     })

    //     if (!isValid) {
    //         $('#nqtylist'+i).val(quantityErrorAllow);
    //         if (!INIT_AWAL) {
    //             swal("Maaf", `Material ${materialError} tidak boleh melebihi quantity kirim : ${quantityErrorMax}`, "info");
    //             return false;
    //         }
    //     }

    //     INIT_AWAL = false;
    // }

    /*----------  SET VALUE DETAIL  ----------*/

    function hetang(qty, id, iddoc) {
        for (var i = 0; i < $('#jml').val(); i++) {
            if (id == $("#idmaterial" + i).val() && iddoc == $("#iddocument" + i).val()) {
                if (qty == '') {
                    qty = 0;
                }
                $('#nqty' + i).val(qty);
            }
        }
    }

    /*----------  NOMOR DOKUMEN  ----------*/

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#ddocument').val(),
                'ibagian': $('#ibagian').val(),
                'i_jenis': $('#i_jenis').val()
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#isj').val(data);
            },
            error: function() {
                swal('Error :(');
            }
        });
    }

    function toge(i) {
        /* $(".toggler"+i).click(function(e) {
            e.preventDefault(); */
        $('.cat_' + $(".toggler" + i).attr('data-prod-cat')).toggle();
        // console.log($(".toggler" + i).find('i'));
        // $(".toggler"+i).addClass('active');

        //Remove the icon class
        if ($(".toggler" + i).find('i').hasClass('fa-eye-slash')) {
            //then change back to the original one
            $(".toggler" + i).find('i').removeClass('fa-eye-slash').addClass($(".toggler" + i).data('icon-name'));
        } else {
            //Remove the cross from all other icons
            $('.faq-links').each(function() {
                if ($(".toggler" + i).find('i').hasClass('fa-eye-slash')) {
                    $(".toggler" + i).find('i').removeClass('fa-eye-slash').addClass($(".toggler" + i).data('icon-name'));
                }
            });

            $(".toggler" + i).find('i').addClass('fa-eye-slash').removeClass($(".toggler" + i).data('icon-name'));
        }
        // });
    }

    $('#i_jenis').select2({
        placeholder: 'Pilih Kategori',
        minimumResultsForSearch: 15,
        allowClear: true,
        ajax: {
            url: '<?= base_url($folder . '/cform/get_kategori_jahit'); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                var query = {
                    q: params.term,
                }
                return query;
            },
            processResults: function(data) {
                return {
                    results: data
                };
            },
            cache: true
        }
    }).on('change', function() {
        number();
    })

    $('#i_jenis').on('select2:selecting', function(e) {
        const data = e.params.args.data;
        // 1 = internal , 2 = eksternal
        if (data?.id === '1') {
            // disable partner
            $('#idpartner').val('').trigger('change');
            $('#idpartner').prop('disabled', true);
        } else {
            $('#idpartner').prop('disabled', false);
            $('#idpartner').val('').trigger('change');
        }
    });
</script>