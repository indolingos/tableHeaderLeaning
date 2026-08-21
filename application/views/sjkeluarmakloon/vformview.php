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

    .toggle-button-cover
    {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover
    {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before
    {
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

    .button-cover, .knobs, .layer
    {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button
    {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r, .button.r .layer
    {
        border-radius: 100px;
    }

    .button.b2
    {
        border-radius: 2px;
    }

    .checkbox
    {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs
    {
        z-index: 2;
    }

    .layer
    {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    #button-100 .knobs:before, #button-100 .knobs:after, #button-100 .knobs span
    {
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

    #button-100 .knobs:before
    {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-100 .knobs:after
    {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-100 .knobs span
    {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-100 .checkbox:checked + .knobs span
    {
        color: #4e4e4e;
    }

    #button-100 .checkbox:checked + .knobs:before
    {
        left: 65px;
        background-color: #F44336;
    }

    #button-100 .checkbox:checked + .knobs:after
    {
        color: #fff;
    }

    #button-100 .checkbox:checked ~ .layer
    {
        background-color: #fcebeb;
    }
</style>
<?php
// $MODE_BISBISAN = (@$data->id_type_makloon == $id_type_bisbisan) ? true : false; 
/** mode bisbisan sementara di non aktifkan */
$MODE_BISBISAN = false;
?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-lg fa-eye mr-2"></i><?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list fa-lg mr-2"></i><?= $title_list; ?> </a>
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
                            <input type="text" value="<?= $data->e_bagian_name; ?>" readonly="" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <select name="jenis" id="jenis" required="" class="select2 form-control form-control-sm input-sm" disabled>
                                <option value="<?= $data->id_kategori_jahit; ?>" selected><?= $data->e_nama_kategori; ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <div class="input-group">
                                <input type="text" name="idocument" id="isj" value="<?= $data->i_document; ?>" readonly="" class="form-control input-sm">
                            </div>
                            <input type="hidden" name="id" id="id" value="<?= $id; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="ddocument" id="ddocument" class="form-control input-sm date" value="<?= $data->date_document; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Perkiraan Kembali</label>
                        <label class="col-md-3">Bagian Penerima</label>
                        <label class="col-md-3">Tipe Makloon</label>
                        <label class="col-md-3">Partner</label>
                        <div class="col-sm-3">
                            <input type="text" name="destimate" id="destimate" class="form-control input-sm tgl" value="<?= $data->date_estimate; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_bagian_receive_name; ?>" readonly="" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_type_makloon_name; ?>" readonly="" class="form-control input-sm">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" value="<?= $data->e_supplier_name; ?>" readonly="" class="form-control input-sm">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-10">Keterangan</label>
                        <label class="col-md-2">Jasa</label>
                        <div class="col-sm-10">
                            <textarea type="text" readonly class="form-control input-sm"><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-2">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                <div class="button b2" id="button-100">
                                    <input type="checkbox" disabled class="checkbox" name="f_jasa" id="f_jasa" <?= ($data->f_jasa == 't') ? 'checked' : '' ?>>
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
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
        </div>
        <?php /* <div class="col-sm-6 text-right"><span class="text-right mr-1"><?= $this->doc_qe; ?></span></div> */ ?>
    </div>
    <div class="table-responsive">
        <table id="sitabel" class="table color-table inverse-table table-bordered class sitabel" cellpadding="8" cellspacing="1" width="100%">
            <thead>
                <tr>
                    <th class="text-center" rowspan="2" style="width: 3%;">No</th>
                    <?php $colspan_header = ($MODE_BISBISAN) ? 4 : 3; ?>
                    <th colspan="<?= $colspan_header ?>" class="text-center bg-danger">Material Keluar</th>
                    <th colspan="3" class="text-center bg-success">Material Masuk</th>
                    <th rowspan="2">Keterangan</th>
                </tr>
                <tr>
                    <th class="bg-danger">Kode WIP dan Kode Material</th>
                    <?php $colspan = ($MODE_BISBISAN) ? 2 : 1; ?>
                    <th class="bg-danger" colspan="<?= $colspan ?>">Product dan Material</th>
                    <th class="text-right bg-danger">Qty</th>
                    <th class="bg-success">Kode Material</th>
                    <th class="bg-success">Material Masuk</th>
                    <th class="text-right bg-success">Qty</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php
                $i = 0;
                $z = 0;
                if ($datadetail) {
                    $group = "";
                    foreach ($datadetail as $key) {
                        $i++;
                        if ($group != $key->id_keluar) {
                            $z++;
                        }
                        if ($group == "") { ?>
                            <tr class="table-warning xx<?= $z; ?>">
                                <td class="text-center">
                                    <spanlistx id="snum<?= $z; ?>"><b><?= $z; ?></b></spanlistx>
                                </td>
                                <td><?= $key->i_product_wip; ?></td>
                                <td colspan="8"><?= "$key->e_product_wipname - $key->e_color_name $key->e_size_remark" ?></td>
                            </tr>
                            <tr class="tr table-info del<?= $z; ?>" id="tr<?= $z; ?>">
                                <td class="text-center"><a href="#" onclick="toge(<?= $z; ?>); return false;" class="toggler<?= $z; ?>" data-icon-name="fa-eye" data-prod-cat="eye_<?= $z; ?>"><i class="fa fa-eye fa-lg text-success"></i></a></td>
                                <td colspan="9" class="font"><b>LIST BARANG MATERIAL</b></td>
                            </tr>
                            <?php
                        } else {
                            if ($group != $key->id_keluar) { ?>
                                <tr class="table-warning xx<?= $z; ?>">
                                    <td class="text-center">
                                        <spanlistx id="snum<?= $z; ?>"><b><?= $z; ?></b></spanlistx>
                                    </td>
                                    <td><?= $key->i_product_wip; ?></td>
                                    <td colspan="8"><?= $key->e_product_wipname; ?> - <?= $key->e_color_name ?></td>
                                </tr>
                                <tr class="tr table-info del<?= $z; ?>" id="tr<?= $z; ?>">
                                    <td class="text-center"><a href="#" onclick="toge(<?= $z; ?>); return false;" class="toggler<?= $z; ?>" data-icon-name="fa-eye" data-prod-cat="eye_<?= $z; ?>"><i class="fa fa-eye fa-lg text-success"></i></a></td>
                                    <td colspan="9" class="font"><b>LIST BARANG MATERIAL</b></td>
                                </tr>
                        <?php $i = 1;
                            }
                        }
                        $group = $key->id_keluar;
                        ?>
                        <tr id="trdetail<?= $z . $i; ?>" class="table-success add<?= $z; ?> del<?= $z; ?> cat_eye_<?= $z; ?>">
                            <td class="text-right">
                                <spanlist<?= $z; ?> id="snum<?= $z; ?>"></spanlist<?= $z; ?>>
                            </td>
                            <?php if($key->i_material_keluar != null) { ?>
                                <td><?= $key->i_material_keluar ?></td>
                                <td><?= $key->e_material_name_keluar . ' ' . $key->e_satuan_name_keluar; ?></td>
                                
                                <?php if ($MODE_BISBISAN) { ?>
                                        <td style="padding-left: 1rem;">
                                            <?= "$key->e_jenis_potong - $key->n_bisbisan - $key->v_lebar_kain_awal"; ?>
                                        </td>
                                <?php } ?>

                                <td class="text-right"><?= $key->n_quantity_keluar; ?></td>
                            <?php } else { ?>
                                <td colspan="3"></td>
                            <?php } ?>
                            <?php if($key->i_material_masuk != null) { ?>
                                <td><?= $key->i_material_masuk ?></td>
                                <td><?= $key->e_material_name_masuk . ' ' . $key->e_satuan_name_masuk; ?></td>
                                <td class="text-right"><?= $key->n_quantity_masuk; ?></td>
                            <?php } else { ?>
                                <td colspan="3"></td>
                            <?php } ?>
                            <td><?= $key->e_remark; ?></td>
                        </tr>
                        <?php
                    }
                } ?>
                <!-- <?php foreach($datadetailprod as $key) { ?>
                    <tr class="table-warning xx<?= $z; ?>">
                        <td class="text-center">
                            <spanlistx id="snum<?= $z; ?>"><b><?= $z; ?></b></spanlistx>
                        </td>
                        <td><?= $key->i_product_wip; ?></td>
                        <td colspan="8"><?= $key->e_product_wipname; ?></td>
                    </tr>
                    <tr class="tr table-info del<?= $z; ?>" id="tr<?= $z; ?>">
                        <td class="text-center"><a href="#" onclick="toge(<?= $z; ?>); return false;" class="toggler<?= $z; ?>" data-icon-name="fa-eye" data-prod-cat="eye_<?= $z; ?>"><i class="fa fa-eye fa-lg text-success"></i></a></td>
                        <td colspan="9" class="font"><b>LIST BARANG MATERIAL</b></td>
                    </tr>
                    <?php foreach($datadetail as $key2) { ?>
                        <?php if($key->id_product == $key2->id_product) { ?> 
                            <tr id="trdetail<?= $z . $i; ?>" class="table-success add<?= $z; ?> del<?= $z; ?> cat_eye_<?= $z; ?>">
                                <td class="text-right">
                                    <spanlist<?= $z; ?> id="snum<?= $z; ?>"></spanlist<?= $z; ?>>
                                </td>
                                <?php if($key2->i_material_keluar != null) { ?>
                                    <td><?= $key2->i_material_keluar ?></td>
                                    <td><?= $key2->e_material_name_keluar . ' ' . $key2->e_satuan_name_keluar; ?></td>
                                    <td class="text-right"><?= $key2->n_quantity_keluar; ?></td>
                                <?php } else { ?>
                                    <td colspan="3"></td>
                                <?php } ?>
                                <?php if($key2->i_material_masuk != null) { ?>
                                    <td><?= $key2->i_material_masuk ?></td>
                                    <td><?= $key2->e_material_name_masuk . ' ' . $key2->e_satuan_name_masuk; ?></td>
                                    <td class="text-right"><?= $key2->n_quantity_masuk; ?></td>
                                <?php } else { ?>
                                    <td colspan="3"></td>
                                <?php } ?>
                                <td><?= $key2->e_remark; ?></td>
                            </tr>
                        <?php } ?>
                    <?php } ?>
                <?php } ?> -->
            </tbody>
        </table>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        
        fixedtable($('#sitabel'));
    });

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
</script>