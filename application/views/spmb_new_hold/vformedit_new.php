<style type="text/css">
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
</style>
<form>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
                </div>
                <div class="panel-body table-responsive">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="ibagian"><span class="text-danger">*</span> Bagian Pembuat</label>
                                <select name="ibagian" id="ibagian" class="form-control select2" required="">
                                    <?php if ($bagian) {
                                        foreach ($bagian as $row) : ?>
                                            <option value="<?= $row->id; ?>" <?= ($row->id == $data->id_bagian) ? 'selected' : '' ?>>
                                                <?= $row->e_bagian_name; ?>
                                            </option>
                                    <?php endforeach;
                                    } ?>
                                </select>
                                <input type="hidden" name="ibagianold" id="ibagianold" value="<?= $data->id_bagian; ?>">
                            </div>

                            <div class="col-md-3">
                                <label for="i_spmb"><span class="text-danger">*</span> Nomor Dokumen</label>
                                <div class="input-group">
                                    <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                    <input type="hidden" name="i_spmbold" id="i_spmbold" value="<?= $data->i_document; ?>">
                                    <input type="text" name="i_spmb" id="i_spmb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="25" class="form-control input-sm" value="<?= $data->i_document; ?>" aria-label="Text input with dropdown button">
                                </div>
                                <span class="notekode">Format : (<?= $number; ?>)</span><br>
                                <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                            </div>

                            <div class="col-md-2">
                                <label for="ddocument"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" id="ddocument" name="ddocument" class="form-control input-sm date" required="" readonly value="<?= ($data->d_document ? date('d-m-Y', strtotime($data->d_document)) : '') ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="iarea">Area</label>
                                <select name="iarea" id="iarea" class="form-control select2" required="">
                                    <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label for="id_rekap">Nomor Rekap</label>
                                <select name="id_rekap" id="id_rekap" class="form-control select2">
                                    <option value="<?= $data->id_rekap ?>" selected><?= $data->i_document_rekap ?></option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="eremarkh">Keterangan</label>
                                <textarea class="form-control input-sm" name="eremarkh" id="eremarkh" placeholder="Isi keterangan jika ada!"><?= $data->e_remark ?></textarea>
                            </div>

                            <div class="col-md-3">
                                <label>Retur</label>
                                <div class="toggle-button-cover">
                                    <div class="button-cover">
                                        <div class="button b2" id="button-10">
                                            <input type="checkbox" class="checkbox" name="f_retur" <?= $data->f_retur == 't' ? 'checked' : '' ?>>
                                            <div class="knobs">
                                                <span>Tidak</span>
                                            </div>
                                            <div class="layer"></div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <span class="note">*Ceklis retur jika barang retur akan dijadikan stok cabang</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <div class="col-md-3">
                                    <button type="button" id="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save mr-2"></i>Update</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" id="send" class="btn btn-primary btn-block btn-sm"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm"><i class="fa fa-trash mr-2"></i>Delete</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                            <?php } elseif ($data->i_status == '2') { ?>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $istatus; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $i = 0;
    if ($datadetail) { ?>
        <div class="white-box" id="detail">
            <div class="col-sm-6">
                <h3 class="box-title m-b-0">Detail Barang</h3>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatay" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th class="text-center" width="60%">Barang</th>
                                <th class="text-center" width="10%">Qty</th>
                                <th class="text-center" width="10%">Qty Acc</th>
                                <th class="text-center" width="20%">Keterangan</th>
                                <th class="text-center" width="5%"><a href="javascript:void(0)" id="addrow" class="text-white btn btn-circle btn-info rounded-circle px-2"><i class="ti-plus"></i></a></th>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- JIKA BERASAL DARI DATA REKAP -->
                            <?php if ($data->id_rekap) { ?>
                                <?php if ($datadetail->num_rows() > 0) {
                                    foreach ($datadetail->result() as $key) {
                                        $i++; ?>
                                        <tr class="tr<?= $i; ?>">
                                            <td class="text-center no">
                                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" id="e_product_basename<?= $i ?>" value="<?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?>" readonly>
                                                <input type="hidden" class="form-control input-sm" id="idproduct<?= $i ?>" name="idproduct<?= $i ?>" value="<?= $key->id_product ?>">
                                            </td>
                                            <td>
                                                <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity; ?>" onkeyup="angkahungkul(this);" readonly>
                                                <input type="hidden" name="vharga<?= $i ?>" id="vharga<?= $i ?>" value="<?= number_format($key->v_price); ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm text-right" name="nquantityacc<?= $i ?>" id="nquantityacc<?= $i ?>" readonly onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->n_acc ?>" onkeyup="angkahungkul(this);" />
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>">
                                            </td>
                                            <td class="text-center"></td>
                                        </tr>
                                <?php }
                                } ?>

                                <!-- JIKA BUKAN DARI DATA REKAP -->
                            <?php } else { ?>
                                <?php if ($datadetail->num_rows() > 0) {
                                    foreach ($datadetail->result() as $key) {
                                        $i++; ?>
                                        <tr class="tr<?= $i; ?>">
                                            <td class="text-center no">
                                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                            </td>
                                            <td>
                                                <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control input-sm" name="idproduct<?= $i; ?>" onchange="getproduct(<?= $i; ?>);">
                                                    <option value="<?= $key->id_product; ?>"><?= $key->i_product_base . ' - ' . $key->e_product_basename . ' - ' . $key->e_color_name . ' ' . $key->e_size_remark ?></option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key->n_quantity; ?>" onkeyup="angkahungkul(this);"> <input type="hidden" name="vharga<?= $i ?>" id="vharga<?= $i ?>" value="<?= number_format($key->v_price); ?>">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm text-right" name="nquantityacc<?= $i ?>" id="nquantityacc<?= $i ?>" readonly onblur='if(this.value==""){this.value="0";}' onfocus='if(this.value=="0"){this.value="";}' value="<?= $key->n_acc ?>" onkeyup="angkahungkul(this);" />
                                            </td>
                                            <td>
                                                <input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" placeholder="Jika Ada!" value="<?= $key->e_remark; ?>">
                                            </td>
                                            <td class="text-center"><button data-delete="<?= $i; ?>" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                        </tr>
                                <?php }
                                } ?>
                            <?php } ?>
                        </tbody>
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
    /*----------  LOAD SAAT DOKUMEN DIBUKA  ----------*/
    $(document).ready(function() {
        $('.select2').select2();

        /*----------  Tanggal tidak boleh kurang dari hari ini!  ----------*/
        showCalendar('.date', 0, null, <?= date_closing($folder) ?>);

        /** CEKAPAKAH DARI DATA REKAP APA BUKAN */
        let id_rekap = $('#id_rekap').val();
        if (id_rekap) {
            $("#addrow").hide();
        } else {
            $("#addrow").show();
        }

        /*----------  Ganti Barang Pas Edit  ----------*/
        if (!id_rekap) {
            for (var i = 1; i <= $('#jml').val(); i++) {
                $('#idproduct' + i).select2({
                    placeholder: 'Cari Kode / Nama Barang',
                    allowClear: true,
                    width: "100%",
                    type: "POST",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                ikategori: $('#ikategori').val(),
                                ijenis: $('#ijenis').val(),
                                ibagian: $('#ibagian').val(),
                                idharga: $('#idkodeharga').val(),
                                id_jenis_barang_keluar: $('#id_jenis_barang_keluar').val(),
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
                })
            }
        }

        /*----------  Cari Area  ----------*/
        $('#iarea').select2({
            placeholder: 'Pilih Area By Bagian',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/area'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        'ibagian': $('#ibagian').val()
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
        });

        $('#id_rekap').select2({
            placeholder: 'Pilih Dokumen Rekap (Opsional)',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getRekap'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        }).on('change', function() {
            let id_rekap = $(this).val();
            console.log(id_rekap);
            if (id_rekap) {
                setDataItemRekap(id_rekap);
            } else {
                $("#addrow").show();
                clear_table();
            }
        });

        /*----------  GANTI AREA ----------*/
        $('#ibagian').change(function(event) {
            $('#iarea').html('');
            $('#iarea').val('');

            $('#id_rekap').val(null).trigger('change');
        });
    });

    function setDataItemRekap(id_rekap) {
        $.ajax({
            url: '<?= base_url($folder . '/cform/getdataItemRekap'); ?>',
            type: "POST",
            data: {
                id_rekap: id_rekap
            },
            dataType: "json",
            success: function(res) {

                if (res.length == 0) {
                    swal("Maaf :(", "Data Tidak Ditemukan", "warning");
                }

                let produkTanpaHarga = res.filter(item => item.hargajual === "f");
                if (produkTanpaHarga.length > 0) {

                    let listProduk = produkTanpaHarga
                        .map(p => `- ${p.list}`)
                        .join("<br>");

                    swal({
                        title: "Maaf :(",
                        text: `
                                Harga Barang Periode ${$('#ddocument').val()} masih kosong.<br>
                                Silahkan input di Master Harga Jual Produksi (SPH)!<br><br>
                                <b>List Barang : </b><br>
                                ${listProduk}
                            `,
                        type: "error",
                        html: true
                    });

                    $('#id_rekap').val(null).trigger('change');

                    return;
                }


                clear_table();
                i = 0;


                res.forEach((item, index) => {
                    $("#jml").val(index + 1);

                    var newRow = `
                        <tr class='tr${i}'>
                            <td class="text-center no"><spanx id="snum${i}">${index + 1}</spanx></td>
                            <td>
                                <input type="text" class="form-control input-sm" id="e_product_basename${i}" value="${item.e_product_basename}" readonly>
                                <input type="hidden" class="form-control input-sm" id="idproduct${i}" name="idproduct${i}" value="${item.id_product}">
                            </td>
                            <td>
                                <input type="text" id="nquantity${i}" 
                                    class="form-control text-right input-sm inputitem" 
                                    name="nquantity${i}" value="${item.n_order}" 
                                    autocomplete="off" readonly>
                                <input type="hidden" name="vharga${i}" id="vharga${i}" value="${item.v_price}">
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm text-right" 
                                    name="nquantityacc${i}" id="nquantityacc${i}" 
                                    readonly value="0"/>
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" 
                                    name="eremark${i}" id="eremark${i}" 
                                    placeholder="Jika Ada!"/>
                            </td>
                            <td class="text-center">
                            </td>
                        </tr>
                    `;

                    $("#tabledatay").append(newRow);

                    i++;
                });

                $("#addrow").hide();
                resetno();
            }
        });
    }

    /*----------  RUBAH NO DOKUMEN (GANTI TANGGAL & BAGIAN)  ----------*/
    $('#ibagian, #ddocument').change(function(event) {
        number();
        clear_table();
    });

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    function number() {
        if (($('#ibagian').val() == $('#ibagianold').val())) {
            $('#i_spmb').val($('#i_spmbold').val());
        } else {
            $.ajax({
                type: "post",
                data: {
                    'tgl': $('#ddocument').val(),
                    'ibagian': $('#ibagian').val(),
                },
                url: '<?= base_url($folder . '/cform/number'); ?>',
                dataType: "json",
                success: function(data) {
                    $('#i_spmb').val(data);
                },
                error: function() {
                    swal('Error :)');
                }
            });
        }
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    $('#send').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange_khusus('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto . "','" . $istatus; ?>');
    });

    /*----------  TAMBAH ITEM SPMBD  ----------*/
    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);

        var no = $('#tabledatay tbody tr .no').length;

        var newRow = `<tr class='tr${i}'>
                            <td class="text-center no"><spanx id="snum${i}">${no+1}</spanx></td>
                            <td><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" onchange="getproduct(${i});"></select></td>
                            <td><input type="text" id="nquantity${i}" class="form-control text-right input-sm inputitem" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"><input type="hidden" name="vharga${i}" id="vharga${i}"></td>
                            <td><input type="text" class="form-control input-sm text-right" name="nquantityacc${i}" id="nquantityacc${i}" readonly value="0" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"/></td>
                            <td><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Jika Ada!"/></td>
                            <td class="text-center"><button data-delete="${i}" type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    `;
        $("#tabledatay").prepend(newRow);
        resetno();

        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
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
        i++;
    });

    /*----------  GET DETAIL PRODUCT  ----------*/
    function getproduct(id) {
        $.ajax({
            type: "post",
            data: {
                'idproduct': $('#idproduct' + id).val(),
                'ddocument': $('#ddocument').val(),
            },
            url: '<?= base_url($folder . '/cform/getproduct'); ?>',
            dataType: "json",
            success: function(data) {
                if (parseInt(data.length) < 1) {
                    swal('Maaf :(', 'Harga Barang Periode ' + $('#ddocument').val() + ' Masih Kosong, Silahkan Input di Master Harga Jual Produksi (SPH)!', 'error');
                    $('#idproduct' + id).html('');
                    $('#idproduct' + id).val('');
                    return false;
                }
                if (typeof data[0] != 'undefined') {
                    ada = false;
                    for (var i = 0; i < $('#jml').val(); i++) {
                        if (($('#idproduct' + id).val() == $('#idproduct' + i).val()) && (i != id)) {
                            swal("kode : " + data[0].i_product_base + " sudah ada !!!!!");
                            ada = true;
                            break;
                        } else {
                            ada = false;
                        }
                    }
                    if (!ada) {
                        console.log(data[0].v_price);
                        $('#vharga' + id).val(formatcemua(data[0].v_price));
                        $('#nquantity' + id).focus();
                    } else {
                        $('#idproduct' + id).html('');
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

    /*----------  HAPUS TR  ----------*/
    $("#tabledatay").on("click", ".ibtnDel", function(event) {
        $('#tabledatay tbody .tr' + $(this).data('delete') + '').remove()
        // $(this).closest(".tr"+$(this).data('delete')).remove();
        hitungtotal();
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    })

    function resetno() {
        obj = $('#tabledatay tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    }

    function clear_table() {
        $("#tabledatay > tbody").remove();
        $("#jml").val(0);
    }

    /*----------  VALIDASI SIMPAN DATA  ----------*/
    $("#submit").click(function(event) {

        let isValid = true;
        $("form [required]").each(function() {
            let val = $(this).val();

            if (!val || val.length === 0) {
                let label = $("label[for='" + this.id + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + label, "warning");
                isValid = false;
                return false;
            }
        });
        if (!isValid) return;

        ada = false;
        if (($('#ibagian').val() != '' || $('#ibagian').val() != null) && ($('#iarea').val() != '' || $('#iarea').val() != null)) {
            if ($('#jml').val() == 0) {
                swal('Isi item minimal 1!');
                return false;
            } else {
                $("#tabledatay tbody tr").each(function() {
                    $(this).find("td select").each(function() {
                        if ($(this).val() == '' || $(this).val() == null) {
                            swal('Barang tidak boleh kosong!');
                            ada = true;
                        }
                    });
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
                        confirmButtonText: "Ya, Update!",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            type: "POST",
                            data: $("form").serialize(),
                            url: '<?= base_url($folder . '/cform/update/'); ?>',
                            dataType: "json",
                            success: function(data) {
                                if (data.sukses == true) {
                                    $('#id').val(data.id)
                                    swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Diupdate :)", "success");
                                    $("input").attr("disabled", true);
                                    $("select").attr("disabled", true);
                                    $("#submit").attr("disabled", true);
                                    $("#addrow").attr("disabled", true);
                                    $("#send").attr("hidden", false);
                                } else if (data.sukses == 'ada') {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Sudah Ada :(", "error");
                                } else {
                                    swal("Maaf :(", "No Dokumen : " + data.kode + ", Gagal Diupdate :(", "error");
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
</script>