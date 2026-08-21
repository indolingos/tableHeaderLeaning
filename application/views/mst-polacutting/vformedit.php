<link href="<?= base_url(); ?>assets/plugins/bower_components/switchery/dist/switchery.min.css" rel="stylesheet" />
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Kode dan Nama Barang</label>
                        <label class="col-md-2">Nama Marker</label>
                        <label class="col-md-2" for="f_marker_utama">Marker Utama</label>
                        <label class="col-md-2" for="cek">Edit Semua Warna</label>
                        <div class="col-sm-6">
                            <select name="iproductwip" id="iproductwip" required="" class="form-control select2" data-placeholder="Cari Barang WIP">
                                <option value="<?= $data->i_product_wip . '|' . $data->i_color . '|' . $data->id; ?>"><?= $data->i_product_wip . ' - ' . $data->e_product_wipname . ' - ' . $data->e_color_name . ' ' . $data->e_size_remark ?></option>
                            </select>
                            <input type="hidden" name="iproductcolor" value="<?= $data->i_product_wip . '|' . $data->i_color; ?>">
                        </div>
                        <div class="col-sm-2">
                            <select name="id_marker" id="id_marker" required="" class="form-control select2" data-placeholder="Pilih Marker">
                                <?php if ($marker->num_rows() > 0) {
                                    foreach ($marker->result() as $key) { ?>
                                        <option value="<?= $key->id; ?>" <?php if ($key->id == $data->id_marker) { ?> selected <?php } ?>><?= $key->e_marker_name; ?></option>
                                <?php }
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" class="form-control input-sm" name="f_marker_utama" id="f_marker_utama" <?php if ($data->f_marker_utama == 't') { ?> checked <?php } ?>>
                        </div>
                        <div class="col-sm-2">
                            <input type="checkbox" class="form-control input-sm" name="cek" id="cek" title="Ceklist Untuk Mengedit Seluruh Warna">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save fa-lg mr-2"></i>Update</button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left fa-lg mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-4">
                            <button type="button" id="addrow" onclick="tambah($('#jml').val());" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus fa-lg mr-2"></i>Item</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($detail) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-5">
            <h3 class="box-title m-b-0">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="sitabel" class="table color-table success-table table-bordered class sitabel" cellpadding="8" cellspacing="1" width="100%">
                    <caption>Detail Barang</caption>
                    <thead>
                        <tr class="d-flex">
                            <!-- <th class="text-center" width="3%">No</th> -->
                            <th class="text-center col-3">Nama Material</th>
                            <th class="text-center col-2">Group Barang</th>
                            <th class="text-center col-1">Bagian</th>
                            <th class="text-center col-1">Panjang Gelaran</th>
                            <th class="text-center col-1">Satuan</th>
                            <th class="text-center col-1">Set</th>
                            <th class="text-center col-1">Kebutuhan<br>Bis<sup>2</sup>an</th>
                            <th class="text-center col-1">Ukuran<br>Bis<sup>2</sup>an</th>
                            <th class="text-center col-2">Type Makloon</th>
                            <th class="text-center col-1">Kain<br>Utama</th>
                            <th class="text-center col-1">Dibudgetkan</th>
                            <th class="text-center col-1">Jahit<br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Dapat diminta oleh bagian Pengadaan"></i>
                            </th>
                            <th class="text-center col-1">Packing<br>
                                <i class="fa fa-question-circle fa-lg ml-2" tabindex="0" data-trigger="focus" class="btn btn-default" data-container="body" data-toggle="popover" data-placement="bottom" title="Dapat diminta oleh bagian Packing"></i>
                            </th>
                            <th class="text-center col-1">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $group = "";
                        foreach ($detail as $key) {
                            $i++;
                            if ($group != $key->e_nama_group_barang) { ?>
                                <tr class="table-active">
                                    <td colspan="12" class="col-12 text-left font-weight-bold"><?= $key->e_nama_group_barang; ?></td>
                                </tr>
                            <?php }
                            $group = $key->e_nama_group_barang;
                            ?>
                            <tr class="d-flex">
                                <!-- <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td> -->
                                <td class="col-3">
                                    <input type="hidden" name="id_item<?= $i ?>" id="id_item<?= $i ?>" value="<?= $key->id; ?>" readonly>
                                    <select data-nourut="<?= $i; ?>" id="imaterial<?= $i; ?>" class="form-control input-sm id" name="imaterial<?= $i; ?>">
                                        <option value="<?= $key->i_material; ?>"><?= $key->i_material . ' - ' . $key->e_material_name; ?></option>
                                    </select>
                                    <?php /* 
                                    <!-- <input type="hidden" id="vtoset<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="vtoset<?= $i; ?>" value="<?= $key->v_toset; ?>" onkeyup="angkahungkul(this);"> -->
                                    */ ?>
                                </td>
                                <td class="col-2"><input type="text" readonly id="gudang<?= $i; ?>" class="form-control input-sm" name="gudang<?= $i; ?>" value="<?= $key->e_nama_group_barang; ?>"></td>
                                <td class="col-1"><input type="text" id="bagian<?= $i; ?>" class="form-control input-sm" autocomplete="off" name="bagian<?= $i; ?>" value="<?= $key->bagian; ?>"></td>
                                <td class="col-1"><input type="text" id="vgelar<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="vgelar<?= $i; ?>" value="<?= $key->v_gelar; ?>" onkeyup="angkahungkul(this);"></td>
                                <td class="col-1"><input type="text" id="e_satuan_name<?= $i; ?>" class="form-control text-;eft input-sm" autocomplete="off" name="e_satuan_name<?= $i; ?>" value="<?= $key->e_satuan_name; ?>"></td>
                                <td class="col-1"><input type="text" id="vset<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="vset<?= $i; ?>" value="<?= $key->v_set; ?>" onkeyup="angkahungkul(this);"></td>
                                <td class="col-1"><input type="text" id="bis3<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="bis3<?= $i; ?>" value="<?= $key->n_bis3; ?>" onkeyup="angkahungkul(this);"></td>
                                <td class="col-1">
                                    <select data-urut="<?= $i; ?>" id="id_bisbisan<?= $i; ?>" class="form-control input-sm" name="id_bisbisan<?= $i; ?>">
                                        <option value="<?= $key->id_bisbisan; ?>"><?= $key->n_bisbisan . ' - ' . $key->e_jenis_potong; ?></option>
                                    </select>
                                </td>
                                <td class="col-2">
                                    <select data-urut="<?= $i; ?>" id="id_type_makloon<?= $i; ?>" class="form-control input-sm" multiple name="id_type_makloon<?= $i; ?>[]">
                                        <?php
                                        $makloon = json_decode($key->makloon);
                                        foreach ($makloon as $value) {
                                            // var_dump($value);
                                            // var_dump(is_null($value));
                                            if (is_null($value) == false) {
                                                // echo 'x';
                                                $id = explode("|", $value)[0];
                                                $name = explode("|", $value)[1];
                                                echo "<option value='$id' selected>$name</option>";
                                            } else {
                                                // echo 'y';
                                                /* $id = '';
                                                $name = ''; */
                                                echo "<option value=''></option>";
                                            }
                                        ?>
                                        <?php }
                                        ?>
                                    </select>
                                </td>
                                <td class="col-1 text-center"><input class="form-control input-sm" type="checkbox" id="f_kain_utama<?= $i; ?>" name="f_kain_utama<?= $i; ?>" <?php if ($key->f_kain_utama == 't') { ?> checked <?php } ?>></td>
                                <td class="col-1 text-center"><input class="form-control input-sm" type="checkbox" id="f_budgeting<?= $i; ?>" name="f_budgeting<?= $i; ?>" <?php if ($key->f_budgeting == 't') { ?> checked <?php } ?>></td>
                                <td class="col-1 text-center"><input class="form-control input-sm" type="checkbox" id="f_jahit<?= $i; ?>" name="f_jahit<?= $i; ?>" <?php if ($key->f_jahit == 't') { ?> checked <?php } ?>></td>
                                <td class="col-1 text-center"><input class="form-control input-sm" type="checkbox" id="f_packing<?= $i; ?>" name="f_packing<?= $i; ?>" <?php if ($key->f_packing == 't') { ?> checked <?php } ?>></td>
                                <td class="col-1 text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger" data-id="<?= $key->id ?>">
                                        <i class="ti-close"></i></button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
<?php } ?>
</form>
<script src="<?= base_url(); ?>assets/plugins/bower_components/switchery/dist/switchery.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
        popover();
        // fixedtable($('#sitabel'));
        $('#iproductwip').select2({
            placeholder: 'Cari Barang WIP',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/productwip'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        })

        $('#f_marker_utama').change(function(e) {
            if ($('#f_marker_utama').is(':checked')) {
                let iproductwip = $('#iproductwip').val();
                $.ajax({
                    url: '<?= base_url($folder . '/cform/checkmarkerutama'); ?>',
                    type: 'POST',
                    data: {
                        iproductwip: iproductwip
                    },
                    success: function(data) {
                        // if (data > 0) {
                        //     swal('Marker utama dari product tersebut sudah ada!!!');
                        //     $('#f_marker_utama').attr('checked', false);
                        // } else {
                        //     $('#f_marker_utama').attr('checked', true);
                        // }

                        if (data > 0) {
                            if (confirm('Marker utama dari product tersebut sudah ada!!!, Lanjutkan Perubahan?')) {
                                $('#f_marker_utama').attr('checked', true);
                            } else {
                                $('#f_marker_utama').attr('checked', false);
                            }
                        }
                    }
                })
            }
        })

        for (var i = 1; i <= $('#jml').val(); i++) {
            /* $('.swit'+i).swit(i); */
            $('#imaterial' + i).select2({
                placeholder: 'Cari Kode / Nama Material',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/material/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            // .change(function(event) {
            //     var z = $(this).data('nourut');
            //     var ada = true;
            //     for (var x = 1; x <= $('#jml').val(); x++) {
            //         if ($(this).val() != null) {
            //             if ((($(this).val()) == $('#imaterial' + x).val()) && (z != x)) {
            //                 swal("kode : " + $(this).val() + " sudah ada !!!!!");
            //                 ada = false;
            //                 break;
            //             }
            //         }
            //     }
            //     if (!ada) {
            //         $(this).val('');
            //         $(this).html('');
            //     }
            // });

            $('#id_bisbisan' + i).select2({
                placeholder: 'Pilih Ukuran',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_bisbisan/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var z = $(this).data('urut');
                        var query = {
                            q: params.term,
                            i_material: $('#imaterial' + z).val(),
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

            $('#id_type_makloon' + i).select2({
                placeholder: 'Pilih Type Makloon',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_type_makloon/'); ?>',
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
            });
        }

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    })

    // var i = $('#jml').val();
    // $("#addrow").on("click", function() {
    //     i++;
    //     $("#jml").val(i);
    //     var no = $('#sitabel tr').length;
    //     var newRow = $("<tr class='d-flex'>");
    //     var cols = "";
    //     cols += `<td class="text-center col-1"><spanx id="snum${i}">${no}</spanx></td>`;
    //     cols += `<td class="col-5"><select data-nourut="${i}" id="imaterial${i}" class="form-control input-sm id" name="imaterial${i}" ></select><input type="hidden" id="vtoset${i}" name="vtoset${i}"></td>`;
    //     cols += `<td class="col-1"><input type="text" readonly id="gudang${i}" class="form-control input-sm" name="gudang${i}"></td>`;
    //     cols += `<td class="col-1"><input type="text" id="bagian${i}" class="form-control input-sm" autocomplete="off" name="bagian${i}"></td>`;
    //     cols += `<td class="col-1"><input type="text" id="vgelar${i}" class="form-control text-right input-sm" autocomplete="off" name="vgelar${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
    //     cols += `<td class="col-1"><input type="text" id="vset${i}" class="form-control text-right input-sm" autocomplete="off" name="vset${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
    //     cols += `<td class="col-2"><input type="text" id="bis3${i}" class="form-control text-right input-sm" autocomplete="off" name="bis3${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
    //     /* cols += `<td><input type="text" id="bis4${i}" class="form-control text-right input-sm" autocomplete="off" name="bis4${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`; */
    //     cols += `<td class="col-2"><select data-urut="${i}" id="id_bisbisan${i}" class="form-control input-sm" name="id_bisbisan${i}" ></select></td>`;
    //     cols += `<td class="text-center col-1"><input type="checkbox" id="f_cutting${i}" name="f_cutting${i}" checked></td>`;
    //     cols += `<td class="text-center col-1"><input type="checkbox" id="autocutter${i}" name="autocutter${i}"></td>`;
    //     cols += `<td class="text-center col-1"><input type="checkbox" id="badan${i}" name="badan${i}"></td>`;
    //     cols += `<td class="text-center col-1"><input type="checkbox" id="print${i}" name="print${i}"></td>`;
    //     cols += `<td class="text-center col-1"><input type="checkbox" id="bordir${i}" name="bordir${i}"></td>`;
    //     cols += `<td class="text-center col-1"><input type="checkbox" id="quilting${i}" name="quilting${i}"></td>`;
    //     /* cols += `<td class="text-center"><input type="checkbox" name="fbis${i}" id="fbis${i}" class="swit${i}"/></td>`; */
    //     cols += `<td class="col-1 text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
    //     newRow.append(cols);
    //     $("#sitabel").append(newRow);
    //     /* $('.swit'+i).swit(i); */
    //     $('#imaterial' + i).select2({
    //         placeholder: 'Cari Kode / Nama Material',
    //         allowClear: true,
    //         width: "100%",
    //         type: "POST",
    //         ajax: {
    //             url: '<?= base_url($folder . '/cform/material/'); ?>',
    //             dataType: 'json',
    //             delay: 250,
    //             processResults: function(data) {
    //                 return {
    //                     results: data
    //                 };
    //             },
    //             cache: true
    //         }
    //     }).change(function(event) {
    //         var z = $(this).data('nourut');
    //         $.ajax({
    //             type: "post",
    //             data: {
    //                 'i_material': $(this).val(),
    //             },
    //             url: '<?= base_url($folder . '/cform/getdetailmaterial'); ?>',
    //             dataType: "json",
    //             success: function(data) {
    //                 $('#gudang' + z).val(data['detail'][0]['e_bagian_name']);
    //             },
    //             error: function() {
    //                 swal('Error :)');
    //             }
    //         });
    //     });
    //     $('#id_bisbisan' + i).select2({
    //         placeholder: 'Pilih Ukuran',
    //         allowClear: true,
    //         width: "100%",
    //         type: "POST",
    //         ajax: {
    //             url: '<?= base_url($folder . '/cform/get_bisbisan/'); ?>',
    //             dataType: 'json',
    //             delay: 250,
    //             data: function(params) {
    //                 var query = {
    //                     q: params.term,
    //                     i_material: $('#imaterial' + i).val(),
    //                 }
    //                 return query;
    //             },
    //             processResults: function(data) {
    //                 return {
    //                     results: data
    //                 };
    //             },
    //             cache: true
    //         }
    //     });
    // });

    function tambah(jml) {
        let i = parseInt(jml) + 1;
        $("#jml").val(i);
        var no = $('#sitabel tr').length;
        var newRow = $("<tr class='d-flex'>");
        var cols = "";
        // cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td class="col-3"><select data-nourut="${i}" id="imaterial${i}" class="form-control input-sm id" name="imaterial${i}" ></select><input type="hidden" id="vtoset${i}" name="vtoset${i}"></td>`;
        cols += `<td class="col-2"><input type="text" readonly id="gudang${i}" class="form-control input-sm" name="gudang${i}"></td>`;
        cols += `<td class="col-1"><input type="text" id="bagian${i}" class="form-control input-sm" autocomplete="off" name="bagian${i}"></td>`;
        cols += `<td class="col-1"><input type="text" id="vgelar${i}" class="form-control text-right input-sm" autocomplete="off" name="vgelar${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        cols += `<td class="col-1"><input type="text" id="e_satuan_name${i}" class="form-control text-left input-sm" autocomplete="off" name="e_satuan_name${i}" value="" readonly></td>`;
        cols += `<td class="col-1"><input type="text" id="vset${i}" class="form-control text-right input-sm" autocomplete="off" name="vset${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        cols += `<td class="col-1"><input type="text" id="bis3${i}" class="form-control text-right input-sm" autocomplete="off" name="bis3${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        /* cols += `<td><input type="text" id="bis4${i}" class="form-control text-right input-sm" autocomplete="off" name="bis4${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`; */
        cols += `<td class="col-1"><select data-urut="${i}" id="id_bisbisan${i}" class="form-control input-sm" name="id_bisbisan${i}" ></select></td>`;
        cols += `<td class="col-2"><select data-urut="${i}" id="id_type_makloon${i}" class="form-control input-sm" multiple name="id_type_makloon${i}[]" ></select></td>`;
        cols += `<td class="text-center col-1"><input class="form-control input-sm" type="checkbox" id="f_kain_utama${i}" name="f_kain_utama${i}"></td>`;
        cols += `<td class="text-center col-1"><input class="form-control input-sm" type="checkbox" id="f_budgeting${i}" name="f_budgeting${i}" checked></td>`;
        cols += `<td class="text-center col-1"><input class="form-control input-sm" type="checkbox" id="f_jahit${i}" name="f_jahit${i}" checked></td>`;
        cols += `<td class="text-center col-1"><input class="form-control input-sm" type="checkbox" id="f_packing${i}" name="f_packing${i}" checked></td>`;
        /* cols += `<td class="text-center"><input type="checkbox" id="f_cutting${i}" name="f_cutting${i}" checked></td>`;
        cols += `<td class="text-center"><input type="checkbox" id="autocutter${i}" name="autocutter${i}"></td>`;
        cols += `<td class="text-center"><input type="checkbox" id="badan${i}" name="badan${i}"></td>`;
        cols += `<td class="text-center"><input type="checkbox" id="print${i}" name="print${i}"></td>`;
        cols += `<td class="text-center"><input type="checkbox" id="bordir${i}" name="bordir${i}"></td>`;
        cols += `<td class="text-center"><input type="checkbox" id="quilting${i}" name="quilting${i}"></td>`; */
        /* cols += `<td class="text-center"><input type="checkbox" name="fbis${i}" id="fbis${i}" class="swit${i}"/></td>`; */
        cols += `<td class="text-center col-1"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        newRow.append(cols);
        // $("#sitabel").append(newRow);
        $("#sitabel tr:first").after(newRow);
        restart();
        /* $('.swit'+i).swit(i); */
        $('#imaterial' + i).select2({
                placeholder: 'Cari Kode / Nama Material',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/material/'); ?>',
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            })
            .on('select2:select', function(event) {
                const data = event.params.data;
                const eSatuanName = data?.userdata?.e_satuan_name;

                var z = $(this).data('nourut');
                if (eSatuanName) {
                    $('#e_satuan_name' + z).val('').val(eSatuanName);
                }

                $.ajax({
                    type: "post",
                    data: {
                        'i_material': $(this).val(),
                    },
                    url: '<?= base_url($folder . '/cform/getdetailmaterial'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $('#gudang' + z).val(data['detail'][0]['e_bagian_name']);
                        if (data['detail'][0]['e_bagian_name'] == 'ACC JAHIT') {
                            $('#f_jahit' + z).prop('checked', true);
                            $('#f_packing' + z).prop('checked', false);
                        } else if (data['detail'][0]['e_bagian_name'] == 'ACC PACKING') {
                            $('#f_jahit' + z).prop('checked', false);
                            $('#f_packing' + z).prop('checked', true);
                        }
                    },
                    error: function() {
                        swal('Error :)');
                    }
                });
            });

        $('#id_bisbisan' + i).select2({
            placeholder: 'Pilih Ukuran',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_bisbisan/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_material: $('#imaterial' + i).val(),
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
        /* .change(function(event) {
                    var z   = $(this).data('nourut');
                    var ada = true;
                    for(var x = 1; x <= $('#jml').val(); x++){
                        if ($(this).val()!=null) {
                            if((($(this).val()) == $('#imaterial'+x).val()) && (z!=x)){
                                swal ("kode : "+ $(this).val() +" sudah ada !!!!!");
                                ada = false;
                                break;
                            }
                        }
                    }
                    if (!ada) {                
                        $(this).val('');
                        $(this).html('');
                    }
                }); */
        /* });   */

        $('#id_type_makloon' + i).select2({
            placeholder: 'Pilih Type Makloon',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_type_makloon/'); ?>',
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
        });
    }

    $("#sitabel").on("click", ".ibtnDel", function(event) {
        let dataId = $(this).attr('data-id');
        if (dataId && dataId != '') {
            $.ajax({
                url: '<?= base_url($folder . '/cform/delete_item_detail'); ?>',
                type: 'POST',
                data: {
                    id: dataId
                },
                success: function(response) {
                    console.log(response);
                }
            })
        }

        $(this).closest("tr").remove();
        const i = $("#sitabel tbody select[id*='imaterial']").length
        $('#jml').val(i);
        var obj = $('#sitabel tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });

    $("#submit").click(function(event) {
        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            $("#sitabel tbody tr").each(function() {
                $(this).find("td select .id").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode barang tidak boleh kosong!');
                        ada = true;
                    }
                });
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == 0) {
                        swal('Jml harus lebih besar dari 0 !');
                        ada = true;
                    }
                });
            });
            if (!ada) {
                return true;
            } else {
                return false;
            }
        }
    })

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
    }); */

    function restart() {
        var obj = $('#sitabel tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }
</script>

<style>
    input[type=checkbox].form-control {
        height: 18px;
        width: 18px;
    }

    td input[type=checkbox].form-control {
        width: 100%;
    }
</style>