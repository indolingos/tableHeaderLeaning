<style type="text/css">
    .font {
        font-size: 12px;
        /* background-color: #e1f1e4; */
    }

    #tabledatalistx td {
        padding: 5px 3px !important;
        vertical-align: middle !important;
    }

    #tabledatalistx tr:hover {
        font-weight: unset !important;
    }

    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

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

    #button-100 .knobs:before,
    #button-100 .knobs:after,
    #button-100 .knobs span {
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

    #button-100 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-100 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-100 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-100 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-100 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-100 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-100 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    .mw-8 {
        min-width: 8rem;
    }

    .flash {
        color: #39ff14 !important;
        /* neon green */
        animation: glow 0.6s ease-in-out;
    }

    .flash-error {
        color: #dc471aff !important;
        animation: glow 0.6s ease-in-out;
    }

    @keyframes glow {
        0% {
            text-shadow: 0 0 5px #39ff14, 0 0 10px #39ff14;
        }

        50% {
            text-shadow: 0 0 20px #39ff14, 0 0 30px #39ff14;
        }

        100% {
            text-shadow: 0 0 5px #39ff14, 0 0 10px #39ff14;
        }
    }
</style>
<!-- <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?> -->
<form id="cekinputan">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-lg fa-pencil mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
                </div>
                <div class="panel-body table-responsive">
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Pembuat</label>
                            <label class="col-md-3">Jenis Keluar</label>
                            <label class="col-md-3">Nomor Dokumen</label>
                            <label class="col-md-3">Tanggal Dokumen</label>
                            <div class="col-sm-3">
                                <select name="ibagian" id="ibagian" required="" class="form-control select2">
                                    <?php if ($bagian) {
                                        foreach ($bagian->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>" <?php if ($key->i_bagian == $data->i_bagian) { ?> selected <?php } ?>><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="jenis" id="jenis" disabled required="" class="form-control select2">
                                    <?php if ($jenis) {
                                        foreach ($jenis->result() as $key) { ?>
                                            <option value="<?= $key->id; ?>" <?php if ($key->id == $data->id_kategori_jahit) { ?> selected <?php } ?>><?= $key->e_nama_kategori; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <div class="input-group">
                                    <input type="text" name="idocument" required="" id="isj" value="<?= $data->i_document; ?>" readonly="" placeholder="<?= $number; ?>" class="form-control input-sm">
                                </div>
                                <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                                <input type="hidden" name="isjold" id="isjold" value="<?= $data->i_document; ?>">
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="ddocument" required="" id="ddocument" class="form-control input-sm date" value="<?= $data->date_document; ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Bagian Penerima</label>
                            <label class="col-md-3">Tipe Makloon</label>
                            <label class="col-md-3">Partner</label>
                            <label class="col-md-3">Perkiraan Kembali</label>
                            <div class="col-sm-3">
                                <select name="ibagianreceive" required="" id="ibagianreceive" class="form-control select2">
                                    <?php if ($bagian_receive) {
                                        foreach ($bagian_receive->result() as $key) { ?>
                                            <option value="<?= trim($key->i_bagian); ?>" <?php if ($key->i_bagian == $data->i_bagian_receive) { ?> selected <?php } ?>><?= $key->e_bagian_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="idtype" <?= ($data->id_kategori_jahit == '1') ? 'disabled' : '' ?> required="" id="idtype" class="form-control select2" data-placeholder="Pilih Tipe Makloon">
                                    <option value=""></option>
                                    <?php if ($type) {
                                        foreach ($type->result() as $key) { ?>
                                            <option value="<?= $key->id; ?>" <?php if ($key->id == $data->id_type_makloon) { ?> selected <?php } ?>><?= $key->e_name; ?></option>
                                    <?php }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <select name="idpartner" <?= ($data->id_kategori_jahit == '1') ? 'disabled' : '' ?> id="idpartner" required="" class="form-control input-sm select2" data-placeholder="Pilih Partner">
                                    <option value="<?= $data->id_supplier; ?>"><?= $data->e_supplier_name; ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <input type="text" name="destimate" required="" id="destimate" class="form-control input-sm destimate" value="<?= $data->date_estimate; ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-10">Keterangan</label>
                            <label class="col-md-2">Jasa</label>
                            <div class="col-sm-10">
                                <textarea type="text" id="eremark" name="eremark" maxlength="250" class="form-control input-sm" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                            </div>
                            <div class="col-sm-2">
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-100">
                                            <input type="checkbox" class="checkbox" name="f_jasa" id="f_jasa" <?= ($data->f_jasa == 't') ? 'checked' : '' ?>>
                                            <div class="knobs">
                                                <span>Tidak</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '17') { ?>
                                <div class="col-sm-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm" onclick="return simpan();"><i class="fa fa-save mr-2 fa-lg"></i>Update</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2 fa-lg"></i>Send</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2 fa-lg"></i>Delete</button>
                                </div>
                                <div class="col-sm-3">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2 fa-lg"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="white-box" id="detail">
        <div class="form-group row">
            <div class="col-sm-2">
                <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
            </div>
            <div class="col-sm-2 ml-auto">
                <button type="button" class="btn btn-info btn-block btn-sm mr-2" id="addrowlist"> <i class="fa fa-plus fa-lg mr-2"></i>Item</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="tabledatalistx" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center bg-danger" style="width: 25%;">Product dan Material Keluar</th>
                        <th colspan="2" class="text-center bg-danger" style="width: 10%; min-width:150px !important;">Qty</th>
                        <th class="text-center bg-success" style="width: 25%;">Material Masuk</th>
                        <th class="text-center bg-success" style="width: 10%;">Qty</th>
                        <th class="text-center mw-8" style="width: 20%;">Keterangan</th>
                        <th colspan="2" class="text-center" style="width: 7%;">Act</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $i = 0;
                    $z = 0;
                    $zz = 0;
                    $a = 0;
                    $aa = 0;
                    if ($datadetail) {
                        $group = "";
                        foreach ($datadetail as $key) {
                            $i++;
                            $a++;
                            if ($group != $key->id_keluar) {
                                $z++;
                            }
                            if ($group == "") { ?>
                                <tr class="table-warning xx<?= $z; ?>">
                                    <td class="text-center">
                                        <spanlistx id="snum<?= $z; ?>"><b><?= $z; ?></b></spanlistx>
                                    </td>
                                    <td colspan="6">
                                        <select data-xx="<?= $z; ?>" id="id_wip<?= $z; ?>" class="form-control input-sm" name="id_wip<?= $z; ?>" onchange="changeval(<?= $z ?>, <?= $a ?>, <?= $i ?>)">
                                            <option value="<?= $key->id_product; ?>"><?= '[' . $key->i_product_wip, '] - ' . $key->e_product_wipname; ?> - <?= $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                        </select>
                                        <input type="hidden" name="id_keluar<?= $z; ?>" id="id_keluar<?= $z; ?>" value="<?= $z; ?>">
                                        <input type="hidden" id="jmldetail<?= $z; ?>" value="">
                                    </td>
                                    <td class="text-center"><button data-urut="<?= $z; ?>" type="button" id="addlist<?= $z; ?>" title="Tambah List" class="btn btn-sm btn-circle btn-info"><i class="ti-plus"></i></button></td>
                                    <td class="text-center"><button type="button" onclick="hapusdetail(<?= $z; ?>);" data-type="wip" data-u="<?= $z; ?>" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                </tr>
                                <tr class="tr table-info del<?= $z; ?>" id="tr<?= $z; ?>">
                                    <td class="text-center"><a href="#" onclick="toge(<?= $z; ?>); return false;" class="toggler<?= $z; ?>" data-icon-name="fa-eye" data-prod-cat="eye_<?= $z; ?>"><i class="fa fa-eye fa-lg text-success"></i></a></td>
                                    <td colspan="8" class="font"><b>LIST BARANG MATERIAL</b></td>
                                </tr>
                                <?php
                            } else {
                                if ($group != $key->id_keluar) { ?>
                                    <tr class="table-warning xx<?= $z; ?>">
                                        <td class="text-center">
                                            <spanlistx id="snum<?= $z; ?>"><b><?= $z; ?></b></spanlistx>
                                        </td>
                                        <td colspan="6">
                                            <select data-xx="<?= $z; ?>" id="id_wip<?= $z; ?>" class="form-control input-sm" name="id_wip<?= $z; ?>" onchange="changeval(<?= $z ?>, <?= $a ?>, <?= $i ?>)">
                                                <option value="<?= $key->id_product; ?>"><?= '[' . $key->i_product_wip, '] - ' . $key->e_product_wipname; ?> - <?= $key->e_color_name ?></option>
                                            </select>
                                            <input type="hidden" name="id_keluar<?= $z; ?>" id="id_keluar<?= $z; ?>" value="<?= $z; ?>">
                                            <input type="hidden" id="jmldetail<?= $z; ?>" value="">
                                        </td>
                                        <td class="text-center">
                                            <button data-urut="<?= $z; ?>" type="button" id="addlist<?= $z; ?>" title="Tambah List" class="btn btn-sm btn-circle btn-info"><i class="ti-plus"></i></button>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" onclick="hapusdetail(<?= $z; ?>);" title="Delete" data-type="wip" data-u="<?= $z; ?>" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="tr table-info del<?= $z; ?>" id="tr<?= $z; ?>">
                                        <td class="text-center"><a href="#" onclick="toge(<?= $z; ?>); return false;" class="toggler<?= $z; ?>" data-icon-name="fa-eye" data-prod-cat="eye_<?= $z; ?>"><i class="fa fa-eye fa-lg text-success"></i></a></td>
                                        <td colspan="8" class="font"><b>LIST BARANG MATERIAL</b></td>
                                    </tr>
                            <?php $i = 1;
                                }
                            }
                            $group = $key->id_keluar; ?>
                            <tr id="trdetail<?= $z . $i; ?>" class="add<?= $z; ?> del<?= $z; ?> cat_eye_<?= $z; ?> trdetail<?= $z ?>">
                                <td class="">
                                    <spanlist<?= $z; ?> id="snum<?= $z; ?>">
                                        <a href="javascript:void(0)" onclick="copySelect2Text(this)" title="Copy Text Kode/Material"><i class="fa fa-copy fa-lg text-primary"></i></a>
                                    </spanlist<?= $z; ?>>
                                    <input type="hidden" id="idkeluarhead<?= $z . $i; ?>" name="idkeluarhead<?= $a; ?>"><input type="hidden" id="idwip<?= $z . $i; ?>" name="idwip<?= $a; ?>"><input type="hidden" name="itemperkeluar" value="<?= $i ?>">
                                </td>
                                <td>
                                    <select data-urutan="<?= $z . $i; ?>" data-u="<?= $z; ?>" id="idmateriallist1<?= $z . $i; ?>" class="form-control input-sm" name="idmateriallist1<?= $a ?>">
                                        <option value="<?= $key->id_material_keluar; ?>"><?= '[' . $key->i_material_keluar . '] - ' . $key->e_material_name_keluar . ' - ' . $key->e_satuan_name_keluar; ?></option>
                                    </select>
                                    <input type="hidden" id="idmateriallist_stok<?= $z . $i; ?>" value="<?= @$key->n_saldo_akhir ?>" />
                                </td>
                                <td>
                                    <?php $readonly = ($key->f_barcode_roll == 't') ? 'readonly' : '' ?>
                                    <input type="text" id="nquantitylist1<?= $z . $i; ?>" <?= $readonly ?> class="form-control text-right input-sm inputqty" style="min-width:48px !important;" autocomplete="off" name="nquantitylist1<?= $a ?>" value="<?= $key->n_quantity_keluar ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" oninput="angkahungkul(this); sumqty(this, <?= $z; ?>, <?= $i; ?>, null)">
                                </td>
                                <td>
                                    <?php $hidden = ($key->f_barcode_roll == 'f') ? 'style="display:none"' : '' ?>
                                    <a href="javascript:void(0)" id="btn-generate<?= $z . $i; ?>" class="btn btn-info p-2" data-row="<?= $z . $i; ?>" data-u="<?= $z; ?>" <?= $hidden ?>><i class="ti-layout-grid2"> Barcode</i></a>
                                </td>
                                <td>
                                    <select data-urutan="<?= $z . $i; ?>" id="idmateriallist2<?= $z . $i; ?>" class="form-control input-sm" name="idmateriallist2<?= $a ?>">
                                        <option value="<?= $key->id_material_masuk; ?>"><?= '[' . $key->i_material_masuk . '] - ' . $key->e_material_name_masuk . ' ' . $key->e_satuan_name_masuk; ?></option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" id="nquantitylist2<?= $z . $i; ?>" class="form-control text-right input-sm inputqty" style="min-width:48px !important;" autocomplete="off" name="nquantitylist2<?= $a ?>" value="<?= $key->n_quantity_masuk ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" oninput="angkahungkul(this);hetangqtysisa(this, <?= $z . $i; ?>);sumqty(this, <?= $z; ?>, <?= $i; ?>, 2)">
                                    <input type="hidden" id="nquantitylist2sisa<?= $z . $i; ?>" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist2sisa<?= $a; ?>" value="<?= $key->n_quantity_masuk ?>">
                                </td>
                                <td><input type="text" class="form-control input-sm" name="eremarklist<?= $a ?>" id="eremarklist<?= $z . $i; ?>" value="<?= $key->e_remark; ?>" placeholder="Isi keterangan jika ada!" /></td>
                                <td colspan="2" class="text-center"><button type="button" title="Delete" data-type="material" data-u="<?= $z; ?>" data-nox="<?= $i; ?>" class="ibtnDel btn-sm btn btn-circle btn-warning"><i class="ti-close"></i></button></td>
                            </tr>
                    <?php
                            $aa = $a;
                            $zz = $z;
                        }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $zz; ?>">
    <input type="hidden" name="jmlitem" id="jmlitem" value="<?= $aa ?>">

    <!-- Modal -->
    <div class="modal" id="modalGenerateBarcode" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" style="text-align:center;"><b>Cari Kode Barcode</b></h4>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label>Cari Barcode</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <input class="form-control input-sm" id="kodebarcode" placeholder="Masukan Kode Barcode">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-primary btn-block btn-sm btn-search-barcode">Cari</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table id="tableBarcode_sjkeluarmakloon_add" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th width="3%">No</th>
                                <th>Barcode</th>
                                <th>Material</th>
                                <th>Qty <br> Produksi</th>
                                <th>Satuan</th>
                                <th>Sisa Qty <br>Produksi</th>
                                <th>Qty</th>
                                <th>Act</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal -->
</form>
<script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script>
    /*----------  LOAD SAAT DOKUMEN READY  ----------*/
    MODE_BISBISAN11 = false;
    var IS_BISBISAN = false;
    const idTypeBisbisan = '<?= $id_type_bisbisan ?>';

    /** fungsi toggle bisbisan sementara, untuk aktivasi validasi 1 : 1 */
    function toggleModeBisbisan11(value) {
        return;
        if (value == idTypeBisbisan) {
            MODE_BISBISAN11 = true;
        } else {
            MODE_BISBISAN11 = false;
        }
    }

    function toggleModeIsBisbisan(value) {
        if (value == idTypeBisbisan) {
            IS_BISBISAN = true;
        } else {
            IS_BISBISAN = false;
        }
    }

    var barcodeDataPerRow = {};
    var barcodeDigunakan = {};
    var currentRowHeader = null;
    var currentRow = null;

    $(document).ready(function() {
        /*----------  Load Form Validation  ----------*/
        $('#cekinputan').validate({
            errorClass: "my-error-class",
            validClass: "my-valid-class"
        });
        $('.select2').select2();
        /*Tidak boleh lebih dari hari ini*/
        showCalendar('.date', null, 0, <?= date_closing($folder) ?>);
        /*Tidak boleh kurang dari hari ini*/
        showCalendar('.destimate', $(`#ddocument`).val(), 999);

        $('#ddocument, #ibagian').change(function(event) {
            $(`.destimate`).val($(this).val()).datepicker("destroy")
            showCalendar('.destimate', $(this).val(), 999);
            number();
        });

        //toggle option f_jasa
        let elementFJasa = $('#f_jasa');
        if (elementFJasa && elementFJasa !== undefined) {
            elementFJasa.change(function() {
                /* clear table */
                barcodeDataPerRow = {};
                barcodeDigunakan = {};
                currentRow = null;
                currentRowHeader = null;

                $('#tabledatalistx .ibtnDel').each(function() {
                    $(this).trigger('click');
                })
            });
        }

        $('#idtype').change(function(event) {
            $('#idpartner').val('');
            $('#idpartner').html('');
            $('#idreff').val('');
            $('#idreff').html('');
            $("#tabledatay tr:gt(0)").remove();
            $("#jml").val(0);
            toggleModeBisbisan11($(this).val());
            toggleModeIsBisbisan($(this).val());
        });
        toggleModeBisbisan11($('#idtype').val());
        toggleModeIsBisbisan($(this).val());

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
                        idtype: $('#idtype').val(),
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
        });

        /*----------  UPDATE STATUS DOKUMEN ----------*/

        $('#send').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#cancel').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
        });

        $('#hapus').click(function(event) {
            statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
        });

        $("#idtype, #idpartner, #dfrom, #dto").change(function(event) {
            clear_table();
        });

        /**
         * Tambah Item Khusus Makloon
         */

        $("#addrowlist").on("click", function() {
            var iter = $('#jml').val();
            iter++;
            $("#jml").val(iter);
            var no = $('#tabledatalistx .tr').length;
            var newRow = $('<tr class="table-warning xx' + iter + '">');
            var cols = "";
            var col = "";
            cols += `<td class="text-center"><spanlistx id="snum${iter}"><b>${(no+1)}</b></spanlistx></td>`;
            cols += `<td colspan="6">
                        <select data-xx="${iter}" id="id_wip${iter}" class="form-control input-sm" name="id_wip${iter}" ></select>
                        <input type="hidden" name="id_keluar${iter}" id="id_keluar${iter}" value="${iter}" >
                        <input type="hidden" class="form-control input-sm" name="eremark${iter}" id="eremark${iter}" placeholder="Isi keterangan jika ada!"/>
                    </td>`;
            cols += `<td class="text-center"><button data-urut="${iter}" type="button" id="addlist${iter}" title="Tambah List" class="btn btn-sm btn-circle btn-info"><i class="ti-plus"></i></button></td>`;
            cols += `<td class="text-center"><button type="button" onclick="hapusdetail(${iter});" data-type="wip" data-u="${iter}" title="Delete" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
            newRow.append(cols);

            $("#tabledatalistx tr:first").after(newRow);
            var newRow1 = $('<tr class="tr table-info del' + iter + '" id="tr' + iter + '"><td class="text-center"><a href="#" onclick="toge(' + iter + '); return false;" class="toggler' + iter + '" data-icon-name="fa-eye" data-prod-cat="eye_' + iter + '"><i class="fa fa-eye fa-lg text-success"></i></a></td><td colspan="8" class="font"><b>LIST BARANG MATERIAL</b></td></tr>');
            $(newRow1).insertAfter("#tabledatalistx .xx" + iter);
            restart();
            $('#id_wip' + iter).select2({
                placeholder: 'Cari Kode / Nama WIP',
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product_wip/'); ?>',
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
            }).change(function(event) {
                $(`#tabledatalistx .trdetail${iter}`).remove();
                reCountBarcodeUsed();
            });

            $('#id_wip' + iter).on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const value = data?.id;

                let isValid = true;

                $('#tabledatalistx select[name*="id_wip"]').each(function() {
                    const _value = $(this).val();
                    if (_value == value) {
                        isValid = false;
                    }
                })


                if (!isValid) {
                    swal("Kode barang jadi sudah ada !!!!!");
                    return false;
                }

                // HAPUS DARI ARRAY
                let oldVal = $(this).val();
                if (oldVal && barcodeDataPerRow[oldVal]) {
                    delete barcodeDataPerRow[oldVal];
                }
            });

            $('#idmaterial' + iter).select2({
                placeholder: 'Cari Kode / Nama Material',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                    dataType: 'json',
                    type: "POST",
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            id_wip: $('#id_wip' + $(this).data('nourut')).val()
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
            });

            console.log(barcodeDataPerRow);

            var nox = 0;
            $("#addlist" + iter).on("click", function() {

                const parentProduct = $('#id_wip' + iter);

                // console.log($(this));
                let jmlitem = parseInt($('#jmlitem').val()) + 1;
                var u = $(this).data('urut');
                nox++;
                var newRow1 = $('<tr id="trdetail' + u + nox + '" class="add' + u + ' del' + u + ' cat_eye_' + u + ' trdetail' + u + '">');
                var nomer = $('#tabledatalistx .add' + u).length;
                col += `<td class="text-center">
                        <spanlist${u} id="snum${u}">
                            <a href="javascript:void(0)" onclick="copySelect2Text(this)" title="Copy Text Kode/Material"><i class="fa fa-copy fa-lg text-primary"></i></a>
                        </spanlist${u}>
                        <input type="hidden" id="idkeluarhead${u}${nox}" name="idkeluarhead${jmlitem}"><input type="hidden" id="idwip${u}${nox}" name="idwip${jmlitem}"><input type="hidden" name="itemperkeluar" value="${nox}"></td>`;
                col += `<td>
                            <select data-urutan="${u}${nox}" data-u="${u}" id="idmateriallist1${u}${nox}" class="form-control input-sm" name="idmateriallist1${jmlitem}"></select>
                            <input type="hidden" id="idmateriallist_stok${u}${nox}">
                        </td>`;

                /** check mode bisbisan */
                let elemInputBisbisan = '';
                if (MODE_BISBISAN11) {
                    elemInputBisbisan = `<td>
                                            <select data-urutan="${u}${nox}" 
                                                data-nourut="${u}${nox}"
                                                id="idbisbisan1${u}${nox}" 
                                                class="form-control input-sm select2" 
                                                name="idbisbisan1${jmlitem}">
                                            </select>
                                            <input type="hidden" id="vpanjangbis1${u}${nox}" name="vpanjangbis1${jmlitem}" />                                            
                                        </td>`;
                }
                col += elemInputBisbisan;

                /** prop readonly quantity masuk */
                let isReadonly = (MODE_BISBISAN11) ? 'readonly' : '';
                console.log(isReadonly);
                /** mode bisbisan  */

                col += `<td><input type="text" id="nquantitylist1${u}${nox}" style="min-width:48px !important;" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist1${jmlitem}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" oninput="angkahungkul(this);sumqty(this, ${u}, ${nox}, null)"></td>`;
                col += `<td><a href="javascript:void(0)" id="btn-generate${u}${nox}" class="btn btn-info p-2" data-row="${u}${nox}" style="display:none;"><i class="ti-layout-grid2"> Barcode</i></a></td>`;
                col += `<td><select data-nourut="${u}${nox}" id="idmateriallist2${u}${nox}" class="form-control input-sm" name="idmateriallist2${jmlitem}" ></select></td>`;
                col += `<td><input type="text" id="nquantitylist2${u}${nox}" style="min-width:48px !important;" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist2${jmlitem}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" oninput="angkahungkul(this);hetang(${u}${nox});hetangqtysisa(this, ${u}${nox});sumqty(this, ${u}, ${nox}, 2)" ${isReadonly}><input type="hidden" id="nquantitylist2sisa${u}${nox}" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist2sisa${jmlitem}"></td>`;
                col += `<td><input type="text" class="form-control input-sm mw-8" name="eremarklist${jmlitem}" id="eremarklist${u}${nox}" placeholder="Isi keterangan"></td>`;
                col += `<td colspan="2" class="text-center"><button type="button" title="Delete" data-u="${u}" data-nox="${nox}" data-type="material" class="ibtnDel btn-sm btn btn-circle btn-warning"><i class="ti-close"></i></button></td></tr>`;
                newRow1.append(col);
                if (nox > 1) {
                    var v = nox - 1;
                    if (typeof $('#idmateriallist1' + u + v).val() == 'undefined') {
                        $(newRow1).insertAfter("#tabledatalistx #tr" + u);
                    } else {
                        $(newRow1).insertAfter("#tabledatalistx #trdetail" + u + v)
                    }
                } else {
                    $(newRow1).insertAfter("#tabledatalistx #tr" + u);
                }

                $('#jmlitem').val(jmlitem);
                $('#idkeluarhead' + u + nox).val($('#id_keluar' + u).val());
                $('#idwip' + u + nox).val($('#id_wip' + u).val());
                $('#nquantityhead' + u + nox).val($('#nquantity' + u).val());

                $('#idmateriallist1' + u + nox).select2({
                    placeholder: 'Cari Kode / Nama Material',
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                        dataType: 'json',
                        type: "POST",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                id_product_wip: $(parentProduct).val(),
                                i_bagian: $('#ibagian').val(),
                                f_jasa: function() {
                                    return ($('#f_jasa').is(':checked') ? 't' : 'f');
                                }
                            }
                            return query;
                        },
                        processResults: function(response) {
                            return {
                                results: response,
                            };
                        },
                        cache: true
                    }
                }).change(function(event) { // KETIKA BERUBAH VALUE
                    var z = $(this).data('urutan');

                    var ada = true;
                    for (var x = 1; x <= $('#tabledatalistx .add' + u).length; x++) {
                        y = String(u) + x;
                        if ($(this).val() != null) {
                            if ((($(this).val()) == $('#idmateriallist1' + u + x).val()) && (z != y)) {
                                // testing makloon bisbisan, ouput bisa duplicate tapi input harus uniq
                                // 20250818 tidak ada validasi kode material duplicate, semua bisa sama
                                if (!IS_BISBISAN) {
                                    swal("kode barang sudah ada !!!!!");
                                    ada = false;
                                    break;
                                }
                            }
                        }
                    }
                    if (!ada) {
                        $(this).val('');
                        $(this).html('');
                    }

                    reCountBarcodeUsed();
                }).on('select2:selecting', function(e) {
                    let id_wip = $(`#id_wip${u}`).val();
                    let oldVal = $(this).val();

                    if (oldVal && barcodeDataPerRow[id_wip] && barcodeDataPerRow[id_wip][oldVal]) {
                        delete barcodeDataPerRow[id_wip][oldVal];
                    }

                }).on('select2:select', function(e) { // KETIKA DIPILIH

                    // setup hidden stok
                    let userdata = e.params.data.userdata;
                    let saldo = userdata?.n_saldo_akhir ?? 0;
                    $(this).siblings('input[id*="_stok"]').val(saldo);

                    /** SHOW HIDE BARCODE */
                    let f_barcode_roll = e.params.data.f_barcode_roll;
                    var z = $(this).data('urutan');

                    console.log(e.params.data);
                    if (f_barcode_roll == 't') {
                        $(`#btn-generate${z}`).show();
                        $(`#nquantitylist1${z}`).attr('readonly', true);
                        $(`#nquantitylist1${z}`).val(0);
                    } else {
                        $(`#btn-generate${z}`).hide();
                        $(`#nquantitylist1${z}`).attr('readonly', false);
                    }
                    /** END SHOW HIDE BARCODE */
                }).on('select2:opening', function(e) { // KETIKA INGIN MEMBUKA PILIHAN CEK APAKAH PRODUK WIP SUDAH DI ISI

                    var u = $(this).data('u');
                    let id_wip = $(`#id_wip${u}`).val();
                    if (id_wip == '' || id_wip == null) {
                        swal('Pilih Product WIP Terlebih Dahulu.');
                        return false;
                    }
                });

                // validasi input qty vs stok
                $('#nquantitylist1' + u + nox).on('input', function() {
                    const stok = parseFloat($('#idmateriallist1' + u + nox).siblings('input[id*="_stok"]').val());
                    const qty = parseFloat($(this).val());
                    const f_jasa = ($('#f_jasa').is(':checked')) ? 't' : 'f';
                    if (qty > stok && f_jasa == 'f') {
                        swal('Jumlah tidak boleh melebihi stok: ' + stok);
                        $(this).val(stok);
                    }
                })

                $('#idmateriallist2' + u + nox).select2({
                    placeholder: 'Cari Kode / Nama Material',
                    allowClear: true,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                        type: "POST",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                id_product_wip: $(parentProduct).val(),
                                i_bagian: $('#ibagian').val()
                            }
                            return query;
                        },
                        processResults: function(response) {
                            const data = mergeLabel(response);
                            return {
                                results: data,
                            };
                        },
                        cache: true
                    }
                }).change(function(event) {
                    var z = $(this).data('nourut');
                    var ada = true;
                    for (var x = 1; x <= $('#tabledatalistx .add' + u).length; x++) {
                        y = String(u) + x;
                        if ($(this).val() != null) {
                            if ((($(this).val()) == $('#idmateriallist2' + u + x).val()) && (z != y)) {
                                // 20250818 tidak ada validasi kode material duplicate, semua bisa sama
                                swal("kode barang sudah ada !!!!!");
                                ada = false;
                                break;
                            }
                        }
                    }
                    if (!ada) {
                        $(this).val('');
                        $(this).html('');
                    }
                });

                $('#idbisbisan1' + u + nox).select2({
                    placeholder: 'Jenis Potong / Ukuran / Lebar kain',
                    allowClear: true,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/jenis_potong/'); ?>',
                        type: "GET",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                id_material: $(`#idmateriallist1${u}${nox}`).val(),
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
                }).change(function() {
                    // trigger hitung ulang
                    $(this).closest('tr').children().find(`#nquantitylist1${u}${nox}`).trigger('input');
                });
                $('#idbisbisan1' + u + nox).on('select2:opening', function(e) {
                    const id_material = $(`#idmateriallist1${u}${nox}`).val();
                    if (id_material == '' || id_material == null) {
                        swal("Material belum dipilih");
                        return false;
                    }
                });
                $('#idbisbisan1' + u + nox).on('select2:selecting', function(e) {
                    const data = e.params.args.data;
                    const userdata = data?.userdata;
                    const vPanjangBis = userdata?.v_panjang_bis ?? 0;

                    let elemVPanjangBis = $(this).closest('tr').children().find(`#vpanjangbis1${u}${nox}`);
                    if (elemVPanjangBis && elemVPanjangBis.length >= 1) {
                        elemVPanjangBis.val(vPanjangBis);
                    }
                });

                /** BARCODE */
                $(`#btn-generate${u}${nox}`).click(function() {

                    currentRow = $(this).data('row');
                    currentRowHeader = u;

                    let id_wip = $(`#id_wip${u}`).val();

                    if (id_wip == '' || id_wip == null) {
                        swal("Maaf :(", "Pilih Product Atau WIP Terlebih Dahulu.", "error");
                        return false;
                    }

                    let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

                    // Kalau ada data barcode di row ini, kosongkan tabel terus render ulang
                    $('#tableBarcode_sjkeluarmakloon_add tbody').empty();

                    if (!barcodeDataPerRow[id_wip]) {
                        barcodeDataPerRow[id_wip] = {};
                    }

                    if (barcodeDataPerRow[id_wip][idmateriallist1]) {
                        barcodeDataPerRow[id_wip][idmateriallist1].forEach((item, index) => {
                            appendBarcodeRow(item);
                        });
                    }

                    $('#modalGenerateBarcode').modal('show');
                });
                /** END BARCODE */
            });
        });

        for (var i = 1; i <= $('#jml').val(); i++) {
            $('#id_wip' + i).select2({
                placeholder: 'Cari Kode / Nama WIP',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/product_wip/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            q: params.term,
                            dfrom: $('#dfrom').val(),
                            dto: $('#dto').val(),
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
                var u = $(this).data('xx');

                $(`#tabledatalistx .trdetail${u}`).remove();
                reCountBarcodeUsed();
            }).on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const value = data?.id;

                let isValid = true;

                $('#tabledatalistx select[name*="id_wip"]').each(function() {
                    const _value = $(this).val();
                    if (_value == value) {
                        isValid = false;
                    }
                })


                if (!isValid) {
                    swal("Kode barang jadi sudah ada !!!!!");
                    return false;
                }

                // HAPUS DARI ARRAY
                let oldVal = $(this).val();
                if (oldVal && barcodeDataPerRow[oldVal]) {
                    delete barcodeDataPerRow[oldVal];
                }
            });

            $('#jmldetail' + i).val($('#tabledatalistx .add' + i).length);

            // MENAMBAHKAN MATERIAL BARU DI PRODUCT YANG SUDAH DI INIT WAKTU MASUK HALAMAN
            $("#addlist" + i).on("click", function() {

                const parentProduct = $('#id_wip' + i);

                let jmlitem = parseInt($('#jmlitem').val()) + 1;
                var col = "";
                var u = $(this).data('urut');
                var nox = $('#jmldetail' + u).val();
                nox++;
                $('#jmldetail' + u).val(nox);
                var newRow1 = $('<tr id="trdetail' + u + nox + '" class="add' + u + ' del' + u + ' cat_eye_' + u + ' trdetail' + u + '">');
                var nomer = $('#tabledatalistx .add' + u).length;
                col += `<td class="text-right"><spanlist${u} id="snum${u}">
                            <a href="javascript:void(0)" onclick="copySelect2Text(this)" title="Copy Text Kode/Material"><i class="fa fa-copy fa-lg text-primary"></i></a>
                        </spanlist${u}><input type="hidden" id="idkeluarhead${u}${nox}" name="idkeluarhead${jmlitem}"><input type="hidden" id="idwip${u}${nox}" name="idwip${jmlitem}"><input type="hidden" name="itemperkeluar" value="${nox}"></td>`;
                col += `<td><select data-urutan="${u}${nox}" data-u="${u}" id="idmateriallist1${u}${nox}" class="form-control input-sm" name="idmateriallist1${jmlitem}"></select></td>`;
                col += `<td><input type="text" id="nquantitylist1${u}${nox}" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist1${jmlitem}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" oninput="angkahungkul(this);sumqty(this, ${u}, ${nox}, null)"></td>`;
                col += `<td><a href="javascript:void(0)" id="btn-generate${u}${nox}" class="btn btn-info p-2" data-row="${u}${nox}" style="display:none;"><i class="ti-layout-grid2"> Barcode</i></a></td>`;
                col += `<td><select data-nourut="${u}${nox}" id="idmateriallist2${u}${nox}" class="form-control input-sm" name="idmateriallist2${jmlitem}" ></select></td>`;
                col += `<td><input type="text" id="nquantitylist2${u}${nox}" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist2${jmlitem}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" oninput="angkahungkul(this);hetang(${u}${nox});hetangqtysisa(this, ${u}${nox});sumqty(this, ${u}, ${nox}, 2)"><input type="hidden" id="nquantitylist2sisa${u}${nox}" class="form-control text-right input-sm inputqty" autocomplete="off" name="nquantitylist2sisa${jmlitem}"></td>`;
                col += `<td><input type="text" class="form-control input-sm" name="eremarklist${jmlitem}" id="eremarklist${u}${nox}" placeholder="Isi keterangan jika ada!"/></td>`;
                col += `<td colspan="2" class="text-center"><button type="button" title="Delete" data-b = "${u}" class="ibtnDel btn-sm btn btn-circle btn-warning"><i class="ti-close"></i></button></td></tr>`;
                newRow1.append(col);
                if (nox > 1) {
                    var v = nox - 1;
                    if (typeof $('#idmateriallist1' + u + v).val() == 'undefined') {
                        $(newRow1).insertAfter("#tabledatalistx #tr" + u);
                    } else {
                        $(newRow1).insertAfter("#tabledatalistx #trdetail" + u + v);
                    }
                } else {
                    $(newRow1).insertAfter("#tabledatalistx #tr" + u);
                }
                $('#jmlitem').val(jmlitem);
                $('#idkeluarhead' + u + nox).val($('#id_keluar' + u).val());
                $('#idwip' + u + nox).val($('#id_wip' + u).val());
                $('#nquantityhead' + u + nox).val($('#nquantity' + u).val());

                $('#idmateriallist1' + u + nox).select2({
                    placeholder: 'Cari Kode / Nama Material',
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        type: "POST",
                        data: function(params) {
                            var query = {
                                q: params.term,
                                id_product_wip: $(parentProduct).val(),
                                i_bagian: $('#ibagian').val(),
                                f_jasa: function() {
                                    return ($('#f_jasa').is(':checked') ? 't' : 'f');
                                }
                            }
                            return query;
                        },
                        processResults: function(response) {
                            // const data = mergeLabel(response);
                            return {
                                results: response
                            };
                        },
                        cache: true
                    }
                }).change(function(event) { // KETIKA BERUBAH VALUE
                    var z = $(this).data('urutan');

                    var ada = true;
                    for (var x = 1; x <= $('#tabledatalistx .add' + u).length; x++) {
                        y = String(u) + x;
                        if ($(this).val() != null) {
                            if ((($(this).val()) == $('#idmateriallist1' + u + x).val()) && (z != y)) {
                                // testing makloon bisbisan, ouput bisa duplicate tapi input harus uniq
                                // 20250818 tidak ada validasi kode material duplicate, semua bisa sama
                                if (!IS_BISBISAN) {
                                    swal("kode barang sudah ada !!!!!");
                                    ada = false;
                                    break;
                                }
                            }
                        }
                    }
                    if (!ada) {
                        $(this).val('');
                        $(this).html('');
                    }

                    reCountBarcodeUsed();

                }).on('select2:selecting', function(e) {
                    let id_wip = $(`#id_wip${u}`).val();
                    let oldVal = $(this).val();

                    if (oldVal && barcodeDataPerRow[id_wip] && barcodeDataPerRow[id_wip][oldVal]) {
                        delete barcodeDataPerRow[id_wip][oldVal];
                    }

                }).on('select2:select', function(e) { // KETIKA DIPILIH

                    // setup hidden stok
                    let userdata = e.params.data.userdata;
                    let saldo = userdata?.n_saldo_akhir ?? 0;
                    $(this).siblings('input[id*="_stok"]').val(saldo);

                    /** SHOW HIDE BARCODE */
                    let f_barcode_roll = e.params.data.f_barcode_roll;
                    var z = $(this).data('urutan');

                    console.log(e.params.data);
                    if (f_barcode_roll == 't') {
                        $(`#btn-generate${z}`).show();
                        $(`#nquantitylist1${z}`).attr('readonly', true);
                        $(`#nquantitylist1${z}`).val(0);
                    } else {
                        $(`#btn-generate${z}`).hide();
                        $(`#nquantitylist1${z}`).attr('readonly', false);
                    }
                    /** END SHOW HIDE BARCODE */
                }).on('select2:opening', function(e) { // KETIKA INGIN MEMBUKA PILIHAN CEK APAKAH PRODUK WIP SUDAH DI ISI

                    var u = $(this).data('u');
                    let id_wip = $(`#id_wip${u}`).val();
                    if (id_wip == '' || id_wip == null) {
                        swal('Pilih Product WIP Terlebih Dahulu.');
                        return false;
                    }
                });

                // validasi input qty vs stok
                $('#nquantitylist1' + u + nox).on('input', function() {
                    const stok = parseFloat($('#idmateriallist1' + u + nox).siblings('input[id*="_stok"]').val());
                    const qty = parseFloat($(this).val());
                    const f_jasa = ($('#f_jasa').is(':checked')) ? 't' : 'f';
                    if (qty > stok && f_jasa == 'f') {
                        swal('Jumlah tidak boleh melebihi stok: ' + stok);
                        $(this).val(stok);
                    }
                })

                $('#idmateriallist2' + u + nox).select2({
                    placeholder: 'Cari Kode / Nama Material',
                    allowClear: true,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        type: "POST",
                        data: function(params) {
                            var query = {
                                q: params.term,
                                id_product_wip: $(parentProduct).val(),
                                i_bagian: $('#ibagian').val()
                                // q: params.term,
                                // dfrom: $('#dfrom').val(),
                                // dto: $('#dto').val(),
                                // idtype: $('#idtype').val(),
                            }
                            return query;
                        },
                        processResults: function(response) {
                            const data = mergeLabel(response);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                }).change(function(event) {
                    var z = $(this).data('nourut');
                    var ada = true;
                    for (var x = 1; x <= $('#tabledatalistx .add' + u).length; x++) {
                        y = String(u) + x;
                        if ($(this).val() != null) {
                            if ((($(this).val()) == $('#idmateriallist2' + u + x).val()) && (z != y)) {
                                swal("kode barang sudah ada !!!!!");
                                ada = false;
                                break;
                            }
                        }
                    }
                    if (!ada) {
                        $(this).val('');
                        $(this).html('');
                    }
                });

                /** BARCODE */
                $(`#btn-generate${u}${nox}`).click(function() {

                    currentRow = $(this).data('row');
                    currentRowHeader = u;

                    let id_wip = $(`#id_wip${u}`).val();

                    if (id_wip == '' || id_wip == null) {
                        swal("Maaf :(", "Pilih Product Atau WIP Terlebih Dahulu.", "error");
                        return false;
                    }

                    let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

                    // Kalau ada data barcode di row ini, kosongkan tabel terus render ulang
                    $('#tableBarcode_sjkeluarmakloon_add tbody').empty();

                    if (!barcodeDataPerRow[id_wip]) {
                        barcodeDataPerRow[id_wip] = {};
                    }

                    if (barcodeDataPerRow[id_wip][idmateriallist1]) {
                        barcodeDataPerRow[id_wip][idmateriallist1].forEach((item, index) => {
                            appendBarcodeRow(item);
                        });
                    }

                    $('#modalGenerateBarcode').modal('show');
                });
            });

            // LIST MATERIAL YANG SUDAH DI INIT WAKTU MASUK HALAMAN
            for (var j = 1; j <= $('#tabledatalistx .add' + i).length; j++) {
                const parentProduct = $('#id_wip' + i);
                $('#idmateriallist1' + i + j).select2({
                    placeholder: 'Cari Kode / Nama Material',
                    allowClear: true,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        type: "POST",
                        data: function(params) {
                            var query = {
                                // q: params.term,
                                q: params.term,
                                id_product_wip: $(parentProduct).val(),
                                i_bagian: $('#ibagian').val(),
                                f_jasa: function() {
                                    return ($('#f_jasa').is(':checked') ? 't' : 'f');
                                }
                            }
                            return query;
                        },
                        processResults: function(response) {
                            // const data = mergeLabel(response);
                            return {
                                results: response
                            };
                        },
                        cache: true
                    }
                }).change(function(event) { // KETIKA BERUBAH VALUE
                    var z = $(this).data('urutan');
                    var u = $(this).data('u');

                    var ada = true;
                    for (var x = 1; x <= $('#tabledatalistx .add' + u).length; x++) {
                        y = String(u) + x;
                        if ($(this).val() != null) {
                            if ((($(this).val()) == $('#idmateriallist1' + u + x).val()) && (z != y)) {
                                // testing makloon bisbisan, ouput bisa duplicate tapi input harus uniq
                                // 20250818 tidak ada validasi kode material duplicate, semua bisa sama
                                if (!IS_BISBISAN) {
                                    swal("kode barang sudah ada !!!!!");
                                    ada = false;
                                    break;
                                }
                            }
                        }
                    }
                    if (!ada) {
                        $(this).val('');
                        $(this).html('');
                    }

                    reCountBarcodeUsed();
                }).on('select2:selecting', function(e) {
                    var u = $(this).data('u');

                    let id_wip = $(`#id_wip${u}`).val();
                    let oldVal = $(this).val();

                    if (oldVal && barcodeDataPerRow[id_wip] && barcodeDataPerRow[id_wip][oldVal]) {
                        delete barcodeDataPerRow[id_wip][oldVal];
                    }

                }).on('select2:select', function(e) { // KETIKA DIPILIH

                    // setup hidden stok
                    let userdata = e.params.data.userdata;
                    let saldo = userdata?.n_saldo_akhir ?? 0;
                    $(this).siblings('input[id*="_stok"]').val(saldo);

                    /** SHOW HIDE BARCODE */
                    let f_barcode_roll = e.params.data.f_barcode_roll;
                    var z = $(this).data('urutan');

                    console.log(e.params.data);
                    if (f_barcode_roll == 't') {
                        $(`#btn-generate${z}`).show();
                        $(`#nquantitylist1${z}`).attr('readonly', true);
                        $(`#nquantitylist1${z}`).val(0);
                    } else {
                        $(`#btn-generate${z}`).hide();
                        $(`#nquantitylist1${z}`).attr('readonly', false);
                    }
                    /** END SHOW HIDE BARCODE */
                }).on('select2:opening', function(e) { // KETIKA INGIN MEMBUKA PILIHAN CEK APAKAH PRODUK WIP SUDAH DI ISI

                    var u = $(this).data('u');
                    let id_wip = $(`#id_wip${u}`).val();
                    if (id_wip == '' || id_wip == null) {
                        swal('Pilih Product WIP Terlebih Dahulu.');
                        return false;
                    }
                });

                // validasi input qty vs stok
                $('#nquantitylist1' + i + j).on('input', function() {
                    const stok = parseFloat($('#idmateriallist1' + i + j).siblings('input[id*="_stok"]').val());
                    const qty = parseFloat($(this).val());
                    const f_jasa = ($('#f_jasa').is(':checked')) ? 't' : 'f';
                    if (qty > stok && f_jasa == 'f') {
                        swal('Jumlah tidak boleh melebihi stok: ' + stok);
                        $(this).val(stok);
                    }
                })

                $('#idmateriallist2' + i + j).select2({
                    placeholder: 'Cari Kode / Nama Material',
                    allowClear: true,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product_material/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        type: "POST",
                        data: function(params) {
                            var query = {
                                // q: params.term,
                                // ibagian: $('#ibagian').val(),
                                q: params.term,
                                id_product_wip: $(parentProduct).val(),
                                i_bagian: $('#ibagian').val()
                            }
                            return query;
                        },
                        processResults: function(response) {
                            const data = mergeLabel(response);
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });
                $('#idkeluarhead' + i + j).val($('#id_keluar' + i).val());
                $('#idwip' + i + j).val($('#id_wip' + i).val());

                $(`#btn-generate${i}${j}`).click(function() {

                    currentRow = $(this).data('row');
                    currentRowHeader = $(this).data('u');

                    let id_wip = $(`#id_wip${currentRowHeader}`).val();

                    if (id_wip == '' || id_wip == null) {
                        swal("Maaf :(", "Pilih Product Atau WIP Terlebih Dahulu.", "error");
                        return false;
                    }

                    let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

                    // Kalau ada data barcode di row ini, kosongkan tabel terus render ulang
                    $('#tableBarcode_sjkeluarmakloon_add tbody').empty();

                    if (!barcodeDataPerRow[id_wip]) {
                        barcodeDataPerRow[id_wip] = {};
                    }

                    if (barcodeDataPerRow[id_wip][idmateriallist1]) {
                        barcodeDataPerRow[id_wip][idmateriallist1].forEach((item, index) => {
                            appendBarcodeRow(item);
                        });
                    }

                    $('#modalGenerateBarcode').modal('show');
                });
            }


            $("#tabledatalistx").on("click", ".ibtnDel", function(event) {

                let type = $(this).data('type');

                let u = $(this).data('u');
                let nox = $(this).data('nox');

                let id_wip = $(`#id_wip${u}`).val();
                let idmateriallist1 = $(`#idmateriallist1${u}${nox}`).val();

                if (type == "material") {
                    if (barcodeDataPerRow[id_wip] && barcodeDataPerRow[id_wip][idmateriallist1]) {
                        delete barcodeDataPerRow[id_wip][idmateriallist1];
                    }
                }

                if (type == "wip") {
                    if (barcodeDataPerRow[id_wip]) {
                        delete barcodeDataPerRow[id_wip];
                    }
                }

                reCountBarcodeUsed();

                $(this).closest("tr").remove();

                var obj = $('#tabledatalistx tr:visible').find('spanlistx');
                $.each(obj, function(key, value) {
                    id = value.id;
                    $('#' + id).html(key + 1);
                });
            });
        }

        /** BARCODE */
        $('.btn-search-barcode').on('click', function() {
            let kodebarcode = $('#kodebarcode').val();
            let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

            if (kodebarcode == '') {
                swal("Maaf :(", "Input Barcode Terlebih Dahulu.", "error");
                return false;
            }

            $.ajax({
                url: "<?= base_url($folder . '/cform/getDataBarcode'); ?>",
                type: "POST",
                dataType: "json",
                async: false,
                data: {
                    kodebarcode: $('#kodebarcode').val()
                },
                success: function(response) {

                    if (response) {
                        // jika kode barcode yang dicari memiliki material yang sama dengan item yang dipilih maka render, jika tidak maka tidak dapat ditambahkan
                        if (response.id_material_barcode == idmateriallist1) {
                            renderBarcodeRows(response);
                        } else {
                            swal("Maaf :(", "Kode Barcode tidak sesuai Dengan Material.", "error");
                        }
                    } else {
                        swal("Maaf :(", "Barcode tidak ditemukan.", "error");
                    }

                    $('#kodebarcode').val('');

                },
                error: function() {
                    console.log('gagal');
                }
            });
        });

        function renderBarcodeRows(data) {
            let kodebarcode = $('#kodebarcode').val();
            let id_wip = $(`#id_wip${currentRowHeader}`).val();
            let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

            console.log(currentRowHeader);
            console.log(idmateriallist1);
            /** Cek Barcode Sudah ada atau Belum */
            if (barcodeDataPerRow[id_wip][idmateriallist1] && barcodeDataPerRow[id_wip][idmateriallist1].some(b => b.kodebarcode === kodebarcode)) {
                swal("Maaf :(", "Barcode Sudah Ditambahkan Sebelumnya.", "error");
                return false;
            }

            // Simpan ke array row saat ini
            if (!barcodeDataPerRow[id_wip][idmateriallist1]) {
                barcodeDataPerRow[id_wip][idmateriallist1] = [];
            }

            barcodeDataPerRow[id_wip][idmateriallist1].push({
                id: data.id,
                kodebarcode: kodebarcode,
                i_material_barcode: data.i_material,
                n_qty_prod: data.n_qty_prod,
                e_satuan_name: data.e_satuan_name,
                sisa: data.sisa,
                n_quantity_barcode: 0
            });

            // render ulang isi tabel
            $('#tableBarcode_sjkeluarmakloon_add tbody').empty();

            barcodeDataPerRow[id_wip][idmateriallist1].forEach((item, index) => {
                appendBarcodeRow(item);
            });
        }

        function appendBarcodeRow(item) {
            let no = $('#tableBarcode_sjkeluarmakloon_add tbody tr').length + 1;

            // hitung sisa dengan barcode digunakan
            let used = barcodeDigunakan[item.kodebarcode] || 0;

            let currentQty = parseFloat(item.n_quantity_barcode) || 0;
            let sisaBarcode = item.sisa - (used - currentQty);

            let i = $("#tableBarcode_sjkeluarmakloon_add tbody tr").length;
            i++;

            let rowBarcode = $(`
                <tr id="tr${no}">
                    <td class="text-center"><spanx id="snum${i}">${no}</spanx></td>
                    <td>
                        <input class="form-control input-sm" type="hidden" id="idbarcode${i}" value="${item.id}" readonly>
                        <input class="form-control input-sm" type="text" id="kodebarcode_table${i}" value="${item.kodebarcode}" readonly>
                    </td>
                    <td><input class="form-control input-sm" type="text" id="i_material_barcode${i}" value="${item.i_material_barcode}" readonly></td>
                    <td><input class="form-control input-sm" type="text" id="n_qty_prod${i}" value="${item.n_qty_prod}" readonly></td>
                    <td><input class="form-control input-sm" type="text" id="e_satuan_name${i}" value="${item.e_satuan_name}" readonly></td>
                    <td><input class="form-control input-sm" type="text" id="sisa${i}" value="${round(sisaBarcode,3)}" readonly></td>
                    <td><input class="form-control input-sm" type="text" id="n_quantity_barcode${i}" value="${item.n_quantity_barcode}" oninput="this.value = this.value.replace(/[^0-9.]/g, '');" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                    <td class="text-center"><button type="button" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                </tr>
            `);

            $("#tableBarcode_sjkeluarmakloon_add tbody").append(rowBarcode);

            rowBarcode.find(".ibtnDel").click(function() {
                let id_wip = $(`#id_wip${currentRowHeader}`).val();
                let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

                let idx = barcodeDataPerRow[id_wip][idmateriallist1].indexOf(item);
                if (idx > -1) {
                    barcodeDataPerRow[id_wip][idmateriallist1].splice(idx, 1);
                }

                $(this).closest("tr").remove();
                reCountBarcodeUsed();
                del();

                console.log(barcodeDataPerRow);
            });
        }

        $('#tableBarcode_sjkeluarmakloon_add').on('input', '[id^="n_quantity_barcode"]', function() {

            let row = $(this).closest('tr');

            // update data ke memory (barcodeDataPerRow)
            let kode = row.find('[id^="kodebarcode_table"]').val();
            let val = parseFloat($(this).val()) || 0;
            let sisa = parseFloat(row.find('[id^="sisa"]').val());

            if (val > sisa) {
                swal("Maaf :(", "Kuantitas Melebihi Sisa Tersedia.", "error");
                $(this).val(sisa);
            }

            let id_wip = $(`#id_wip${currentRowHeader}`).val();
            let idmateriallist1 = $(`#idmateriallist1${currentRow}`).val();

            let vals = parseFloat($(this).val()) || 0;
            let item = barcodeDataPerRow[id_wip][idmateriallist1].find(x => x.kodebarcode === kode);
            if (item) {
                item.n_quantity_barcode = vals; // update qty ke memory
            }

            // Hitung total penggunan barcode dari semua row/baris
            barcodeDigunakan[kode] = 0;
            Object.keys(barcodeDataPerRow).forEach(wipId => {
                Object.keys(barcodeDataPerRow[wipId]).forEach(materialId => {
                    barcodeDataPerRow[wipId][materialId].forEach(it => {
                        if (it.kodebarcode === kode) {
                            barcodeDigunakan[kode] += parseFloat(it.n_quantity_barcode) || 0;
                        }
                    });
                });
            });
        });

        $('#modalGenerateBarcode').on('hide.bs.modal', function() {
            if (currentRow === null) {
                swal("Error", "Sistem Bingung :')", "error");
                return false;
            }

            console.log(barcodeDataPerRow);

            let totalBarcode = 0;
            $('#tableBarcode_sjkeluarmakloon_add tbody tr').each(function() {
                let val = parseFloat($(this).find('[id^="n_quantity_barcode"]').val()) || 0;
                totalBarcode += val;
            });

            $('#nquantitylist1' + currentRow).val(round(totalBarcode, 3));
        });

        function reCountBarcodeUsed() {
            barcodeDigunakan = {};

            Object.keys(barcodeDataPerRow).forEach(wipId => {
                Object.keys(barcodeDataPerRow[wipId]).forEach(materialId => {
                    barcodeDataPerRow[wipId][materialId].forEach(it => {
                        if (!barcodeDigunakan[it.kodebarcode]) {
                            barcodeDigunakan[it.kodebarcode] = 0;
                        }
                        barcodeDigunakan[it.kodebarcode] += parseFloat(it.n_quantity_barcode) || 0;
                    });
                });
            });
        }


        function del() {
            $('#tableBarcode_sjkeluarmakloon_add tbody tr').each(function(index) {
                $(this).find('spanx').text(index + 1);
            });
        }

        function round(num, dec) {
            return Math.round(num * Math.pow(10, dec)) / Math.pow(10, dec);
        }
        /** END BARCODE */
    });


    /*----------  CEK QTY HEADER  ----------*/

    function cekqty(i) {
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
        if (parseInt($('#nqtylist' + i).val()) <= 0) {
            swal('Maaf :(', 'Jumlah Pemenuhan List Harus Lebih Besar dari 0!', 'error');
            $('#nqtylist' + i).val($('#nqtylistsisa' + i).val());
        }
    }

    function changeval(z, a, i) {
        let allValues = $(`.add${z} td:first-child input[name^="itemperkeluar"]`).map(function() {
            return +this.value;
        }).toArray();
        var maxValue = Math.max.apply(Math, allValues);
        for (let o = 1; o <= maxValue; o++) {
            $(`#idkeluarhead${z}${o}`).val($(`#id_keluar${z}`).val());
            $(`#idwip${z}${o}`).val($(`#id_wip${z}`).val());
        }
    }

    /*----------- Validasi QTY --------- */
    function sumqty(i, u, nox, qty) {
        let allValues = $(`.add${u} td:first-child input[name^="itemperkeluar"]`).map(function() {
            return +this.value;
        }).toArray();
        var maxValue = Math.max.apply(Math, allValues);
        if (qty) {
            if ($(`#idmateriallist2${u}${nox}`).val()) {
                let totalQtyKeluar = 0;
                let totalQtyMasuk = 0;
                for (let a = 1; a <= maxValue; a++) {
                    totalQtyKeluar += parseInt($(`#nquantitylist1${u}${a}`).val())
                    totalQtyMasuk += parseInt($(`#nquantitylist2${u}${a}`).val())
                }
            } else {
                $(`#nquantitylist2${u}${nox}`).val(0)
            }
        } else {
            if ($(`#idmateriallist1${u}${nox}`).val()) {
                console.log('he');
                let totalQtyKeluar = 0;
                let totalQtyMasuk = 0;
                for (let a = 1; a <= maxValue; a++) {
                    totalQtyKeluar += parseInt($(`#nquantitylist1${u}${a}`).val())
                    totalQtyMasuk += parseInt($(`#nquantitylist2${u}${a}`).val())
                }
                if (totalQtyMasuk > totalQtyKeluar) {
                    swal(`total quantity keluar: ${totalQtyKeluar} tidak boleh lebih kecil dari total quantity masuk: ${totalQtyMasuk}`);
                }
            } else {
                console.log('ho');
                $(`#nquantitylist1${u}${nox}`).val(0)
            }
        }
    }

    /*----------  SET VALUE DETAIL  ----------*/

    function hetang(qty, id) {
        for (var i = 0; i < $('#jml').val(); i++) {
            if (id == $("#idmaterial" + i).val()) {
                if (qty == '') {
                    qty = 0;
                }
                $('#nqty' + i).val(qty);
            }
        }
    }

    function hetang(i) {
        for (var x = 1; x <= $('#tabledatalistx .add' + i).length; x++) {
            $('#nquantityhead' + i + x).val($('#nquantity' + i).val());
        }
    }

    function hetangqtysisa(i, o) {
        let valueqty = $(i).val();
        $(`#nquantitylist2sisa${o}`).val(valueqty);
    }

    /**
     * Hapus Detail Item
     */

    function hapusdetail(x) {
        $("#tabledatalistx tbody").each(function() {
            $("tr.del" + x).remove();
        });
    }

    function toge(i) {
        $('.cat_' + $(".toggler" + i).attr('data-prod-cat')).toggle();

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
    }

    function restart() {
        var obj = $('#tabledatalistx tr:visible').find('spanlistx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function clear_table() {
        $("#tabledatalistx tr:gt(0)").remove();
        $('#jml').val(0);
    }

    function simpan() {
        let lanjutkan = true;
        let errMsg = '';

        /** validasi 1:1 khusus jenis bisbisan */
        if (MODE_BISBISAN11) {
            let allSelect = $('select[id*="idmateriallist1"]');
            allSelect.each(function() {
                let idMaterialKeluar = $(this).val();
                let idMaterialMasuk = $(this).closest('tr').children().find('select[id*="idmateriallist2"]').val();

                console.log(idMaterialKeluar, idMaterialMasuk);

                if (idMaterialKeluar == null || idMaterialMasuk == null || idMaterialKeluar == '' || idMaterialMasuk == '') {
                    lanjutkan = false;
                    errMsg = 'Maklon Jenis Bis-bisan, input material keluar dan masuk harus 1:1';
                }
            })
        }

        if (true) {
            let allSelect = $('select[id*="idmateriallist1"]');
            allSelect.each(function() {
                let idMaterialKeluar = $(this).val();
                console.log(idMaterialKeluar);
                let idMaterialMasuk = $(this).closest('tr').children().find('select[id*="idmateriallist2"]').val();

                let eremarkItem = $(this).closest('tr').children().find('input[id*="eremarklist"]').val();
                if (parseFloat(idMaterialMasuk) > 0) {
                    /** validasi kolom keterangan */
                    console.log(idMaterialMasuk);
                    if (eremarkItem.trim().length <= 0) {
                        lanjutkan = false;
                        console.log(idMaterialMasuk);
                        errMsg = 'Keterangan pada Item harus diisi!';

                        $(this).closest('tr').children().find('input[id*="eremarklist"]').addClass('flash-error');
                        setTimeout(() => {
                            $(this).closest('tr').children().find('input[id*="eremarklist"]').removeClass('flash-error');
                        }, 600)
                    }
                }
            })
        }

        if (!lanjutkan) {
            if (errMsg !== '') {
                swal(errMsg);
            }
            return false;
        }
        /** clear background color */
        $('input[name*="idwip"]').each(function() {
            const t = $(this);
            t.closest('tr').attr('style', 'background: unset !important;');
        })

        /** validasi idwip */
        let invalidElement = null;
        let isWipValid = true;
        $('input[name*="idwip"]').each(function() {
            const t = $(this);
            if (t.val() == '' || isNaN(parseFloat(t.val()))) {
                isWipValid = false;
                invalidElement = t;
            }
        })

        if (!isWipValid) {
            swal('Input tidak valid, mohon periksa kembali!', '*Hapus dan tambahkan ulang baris yang berwarna merah');
            invalidElement.closest('tr').attr('style', 'background: #f5b5bd !important;');
            return false;
        }

        var valid = $("#cekinputan").valid();
        if (valid) {
            ada = false;

            let isValid = true;
            /** validasi stok akumulasi */
            let allStock = [];
            let elStock = $('input[id*="_stok"]');
            elStock.each(function(index, element) {
                let idMaterial = $(this).siblings('select[id]').val();
                let inputQty = $(this).closest('tr').children().find('input[id*="nquantitylist1"]').val();
                inputQty = parseFloat(inputQty);
                let stok = parseFloat($(this).val());
                console.log(idMaterial, inputQty, stok);
                stok = stok - inputQty;

                let obj = {
                    idMaterial: idMaterial,
                    stok: stok
                };

                let existingItem = allStock.find(item => item.idMaterial === idMaterial);

                if (!existingItem) {
                    allStock.push(obj);
                } else {
                    // Reduce the stock value
                    existingItem.stok -= inputQty;

                    // If stock goes below zero, break out of the loop
                    if (existingItem.stok < 0) {
                        isValid = false;
                        let materialName = $(this).siblings('select[id]')
                            .text()
                            .split('-');
                        swal(`Akumulasi jumlah stok tidak valid !!! \n${materialName[0]} \n${materialName[1]}`);
                        return;
                    }
                }
            })

            console.log(allStock);

            if (!isValid) {
                return false;
            }
            /** validasi stok akumulasi */

            $("#barcode_json").remove(); // hapus kalau sudah ada
            $('<input>').attr({
                type: 'hidden',
                id: 'barcode_json',
                name: 'barcode_json',
                value: JSON.stringify(barcodeDataPerRow)
            }).appendTo('form');

            swal({
                title: "Update Data Ini?",
                text: "Anda Dapat Membatalkannya Nanti",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Update!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    data: $("form").serialize(),
                    url: '<?= base_url($folder . '/cform/update_new/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.sukses == true) {
                            $('#id').val(data.id);
                            swal("Sukses!", "No Dokumen : " + data.kode +
                                ", Berhasil Diupdate :)", "success");
                            // $("input").attr("disabled", true);
                            // $("select").attr("disabled", true);
                            // $("#submit").attr("disabled", true);
                            // $("#addrow").attr("disabled", true);
                            // $("#send").attr("disabled", false);
                        } else if (data.sukses == 'ada') {
                            swal("Maaf :(", "Data tersebut sudah ada :(", "error");
                        } else {
                            swal("Maaf :(", "No Dokumen : " + data.kode +
                                ", Gagal Diupdate :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Diupdate :(", "error");
                    }
                });
            });
            // }
        }
        return false;
    }

    function mergeLabel(array) {
        let indexes = [];
        return Object.values(array.reduce((obj, {
            id: id,
            name: text,
            text: item
        }) => {
            if (indexes.includes(id) == false) {
                (obj[text] ??= {
                    text,
                    children: []
                }).children.push({
                    id,
                    text: item
                });
            }
            indexes.push(id);
            return obj;
        }, {}));
    }

    function copySelect2Text(el) {
        // get the select element in the same row
        let $row = $(el).closest('tr');
        let $select = $row.find('select');

        // get selected text properly from select2
        let selectedText = $select.find("option:selected").text().trim();

        // regex to capture the middle part
        let match = selectedText.match(/\] - (.*?) -/);
        let middle = match ? match[1].trim() : "";
        console.log(middle);

        // copy to clipboard
        navigator.clipboard.writeText(middle).then(() => {
            // flash effect on icon
            let $icon = $(el).find("i");
            $icon.addClass("flash");
            setTimeout(() => $icon.removeClass("flash"), 500);
        });
    }
</script>

<!-- SET DATA KE ARRAY -->
<?php foreach ($datadetail as $row) :
    $barcodeArray = $row->barcode ? json_decode($row->barcode, true) : [];
    if (!empty($barcodeArray)) : ?>
        <script>
            // pastikan node wip ada
            if (!barcodeDataPerRow["<?= $row->id_product ?>"]) {
                barcodeDataPerRow["<?= $row->id_product ?>"] = {};
            }

            // simpan array barcode per material
            barcodeDataPerRow["<?= $row->id_product ?>"]["<?= $row->id_material_keluar ?>"] = <?= json_encode($barcodeArray) ?>;

            // update pemakaian barcode global
            (<?= json_encode($barcodeArray) ?>).forEach(function(it) {
                if (!barcodeDigunakan[it.kodebarcode]) {
                    barcodeDigunakan[it.kodebarcode] = 0;
                }
                barcodeDigunakan[it.kodebarcode] += parseFloat(it.n_quantity_barcode) || 0;
            });
        </script>
<?php endif;
endforeach; ?>