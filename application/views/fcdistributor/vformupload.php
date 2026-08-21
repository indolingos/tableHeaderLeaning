<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Pembuat Dokumen</label>
                        <label class="col-md-3">Customer</label>
                        <label class="col-md-2">Periode</label>
                        <label class="col-md-4">Keterangan</label>

                        <div class="col-sm-3">
                            <input type="hidden" name="ibagian" id="ibagian" class="form-control" value="<?= $bagian->i_bagian; ?>" readonly>
                            <input type="text" name="e_bagian_name" id="e_bagian_name" class="form-control input-sm" value="<?= $bagian->e_bagian_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_customer" id="id_customer" class="form-control" value="<?= $customer->id; ?>" readonly>
                            <input type="text" name="e_customer_name" id="e_customer_name" class="form-control input-sm" value="<?= $customer->e_customer_name; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control form-control-sm input-sm date" type="text" name="periode" id="periode" value="<?= $periode ?>" autocomplete="off" readonly>
                        </div>
                        <div class="col-sm-4">
                            <textarea name="e_remark" id="e_remark" rows="4" class="form-control" readonly><?= $e_remark ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-5 col-sm-10">
                            <!-- <?php //if (($customer->tahun.$customer->ibulan) > date('Ym')) { 
                                    /* if($head) {
                                if ($head->i_status == '1' || $head->i_status == '3') {
                                    echo '<button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>'. '     ';
                                    echo '<button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>'. '     ';
                                    echo '<button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>'. '     ';
                                }
                            } else {
                                echo '<button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>'. '     ';
                                echo '<button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</button>'. '     ';
                                echo '<button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>'. '     ';
                            } */
                                    ?> -->

                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-2"><i class="fa fa-save mr-2"></i>Simpan</button>
                            <button type="button" id="addrow" class="btn btn-info btn-rounded btn-sm mr-2"><i class="fa fa-plus mr-2"></i>Tambah</button>
                            <button type="button" id="send" hidden="true" class="btn btn-primary btn-rounded btn-sm nr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                    </div>
                </div>
                <!--  <div class="col-md-6">
                    <div class="form-group">
                        <label class="col-md-6">Barang</label>
                        <div class="col-sm-6">
                            <input type="text" name="ekodebrg" id="ekode" class="form-control date" value="<?php // $barang->e_material_name;
                                                                                                            ?>"disabled = 't'>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</div>



<div class="white-box" id="detail">
    <div class="col-sm-6">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table tableFixHead success-table table-bordered class" cellspacing="0" width="100%">
                <thead>
                    <tr class="d-flex">
                        <th class="text-center col-1">No</th>
                        <th class="text-center col-5">Nama Barang</th>
                        <th class="text-center col-1">Kategori Penjualan</th>
                        <th class="text-center col-1">Harga</th>
                        <th class="text-center col-1">Rata<sup>2</sup> OP (3 bln)</th>
                        <th class="text-center col-1">Jumlah FC</th>
                        <th class="text-center col-1">Keterangan</th>
                        <th class="text-center col-1">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    foreach ($datadetail as $key) {
                        $i++;
                        $style = '';
                        if ((int) $key['v_harga'] <= 0) {
                            $style = 'background: #dc3545 !important;';
                        }
                    ?>
                        <tr class="d-flex" style="<?= $style ?>">
                            <td class="text-center col-1">
                                <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                            </td>
                            <td class="col-5">
                                <select data-nourut="<?= $i; ?>" id="idproduct<?= $i; ?>" class="form-control select2 input-sm" name="idproduct<?= $i; ?>">
                                    <option value="<?= $key['id_product_base'] ?>"><?= $key["i_product_base"] . ' - ' . $key["e_product_basename"] . ' - ' . $key["e_color_name"] . ' ' . $key['e_size_remark']; ?></option>
                                </select>
                            </td>
                            <td class="text-center col-1"><input type="text" id="category_penjualan<?= $i; ?>" class="form-control input-sm" readonly name="category_penjualan<?= $i; ?>" value="<?= $key["e_class_name"]; ?>"></td>
                            <td class="text-right col-1"><input type="text" readonly id="price<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="price<?= $i; ?>" value="<?= $key["v_harga"]; ?>"></td>
                            <td class="text-right col-1"><input type="text" id="rata<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="rata<?= $i; ?>" readonly value="<?= $key["n_rata2"]; ?>"></td>
                            <td class="text-right col-1"><input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="nquantity<?= $i; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $key["n_quantity"]; ?>" onkeyup="angkahungkul(this);"></td>
                            <td class="col-1"><input type="text" class="form-control input-sm" name="eremark<?= $i; ?>" id="eremark<?= $i; ?>" value="<?= $key["e_remark"]; ?>" placeholder="Isi keterangan jika ada!" /></td>
                            <td class="text-center col-1"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php }
                    ?>
                    <input style="width:50px" type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
    <p class="text-left text-danger font-italic" style="color: #dc3545 !important;">*harga wajib diisi.</p>
</div>

<?php if ($datadetailnon) { ?>
    <div class="white-box" id="detailnon">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Barang Tidak Valid</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledataxnon" class="table color-table table-bordered class" cellspacing="0" width="100%">
                    <thead style="background-color: #be0027;">
                        <tr>
                            <th width="3%" style="color:white !important;">No</th>
                            <th width="40%" style="color:white !important;">Nama Barang</th>
                            <th width="10%" class="text-right" style="color:white !important;">Harga</th>
                            <th width="10%" class="text-right" style="color:white !important;">Jumlah FC</th>
                            <th width="20%" style="color:white !important;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0;
                        foreach ($datadetailnon as $keynon) {
                            $i++;
                        ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td><?= $keynon["i_product_base"] . ' - ' . $keynon["e_product_basename"] . ' - ' . $keynon["e_color_name"]; ?></td>
                                <td class="text-right"><?= $keynon["v_harga"]; ?></td>
                                <td class="text-right"><?= $keynon["n_quantity"]; ?></td>
                                <td><?= $keynon["e_remark"]; ?></td>
                            </tr>
                        <?php }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php } ?>

</div>
</div>
</form>
<script src="<?= base_url(); ?>assets/js/jquery.floatThead.min.js"></script>
<script>
    $(document).ready(function() {
        var $table = $('table.tableFixHead');
        $table.floatThead({
            responsiveContainer: function($table) {
                return $table.closest('.table-responsive');
            }
        });

        $('.select2').select2();
        /* for (var i = 1; i <= $('#jml').val(); i++) {
                $('#idproduct'+ i).select2({
                    placeholder: 'Cari Kode / Nama Barang Jadi',
                    // allowClear: true,
                    width: "80%",
                    type: "POST",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/product/'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            var query   = {
                                q         : params.term,
                            }
                            return query;
                        },
                        processResults: function (data) {
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                }).change(function(event) {
                    var z = $(this).data('nourut');
                    var ada = true;
                    for(var x = 1; x <= $('#jml').val(); x++){
                        if ($(this).val()!=null) {
                            if((($(this).val()) == $('#idproduct'+x).val()) && (z!=x)){
                                swal ("kode barang tersebut sudah ada !!!!!");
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
        } */

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#submit").click(function(event) {
        /** validasi harga > 0 */
        let isHargaValid = true;
        $('#tabledatax tbody input[id*="price"]').each(function() {
            let val = parseFloat($(this).val());
            if (val <= 0 || isNaN(val)) {
                isHargaValid = false
            }
        })
        if (!isHargaValid) {
            swal('Perhatian', 'Harga masih ada yang 0!', 'warning');
            return false;
        }

        ada = false;
        if ($('#jml').val() == 0) {
            swal('Isi item minimal 1!');
            return false;
        } else {
            $("#tabledatax tbody tr").each(function() {
                $(this).find("td select").each(function() {
                    if ($(this).val() == '' || $(this).val() == null) {
                        swal('Kode barang tidak boleh kosong!');
                        ada = true;
                    }
                });
                $(this).find("td .inputitem").each(function() {
                    if ($(this).val() == '' || $(this).val() == null || $(this).val() == '0') {
                        swal('Quantity & Harga Tidak Boleh Kosong Atau 0!');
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

    /**
     * After Submit
     */

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
        $("#addrow").attr("disabled", true);
        $("#send").attr("hidden", false);
    }); */

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });


    function cekselisih() {
        var jml = $('#jml').val();
        for (var i = 1; i <= jml; i++) {
            var saldoakhir = Number($('#saldoakhir' + i).val());
            var stokopname = Number($('#stokopname' + i).val());

            total = stokopname - Math.abs(saldoakhir);
            $('#selisih' + i).val(total);

        }
    }

    var i = $('#jml').val();
    $("#addrow").on("click", function() {
        i++;
        $("#jml").val(i);
        var no = $('#tabledatax tr').length;
        var newRow = $("<tr class='d-flex'>");
        var cols = "";
        cols += `<td class="text-center col-1"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td class="col-5"><select data-nourut="${i}" id="idproduct${i}" class="form-control input-sm" name="idproduct${i}" ></select></td>`;
        cols += `<td class="col-1"><input type="text" id="category_penjualan${i}" class="form-control input-sm" readonly name="category_penjualan${i}"></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="price${i}" class="form-control text-right input-sm" autocomplete="off" name="price${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" readonly></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="rata${i}" readonly class="form-control text-right input-sm" autocomplete="off" name="rata${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        cols += `<td class="text-right col-1"><input type="text" id="nquantity${i}" class="form-control text-right input-sm" autocomplete="off" name="nquantity${i}" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);"></td>`;
        cols += `<td class="col-1"><input type="text" class="form-control input-sm" name="eremark${i}" id="eremark${i}" placeholder="Isi keterangan jika ada!"/></td>`;
        cols += `<td class="text-center col-1"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
        newRow.append(cols);
        $("#tabledatax").append(newRow);
        $('#idproduct' + i).select2({
            placeholder: 'Cari Kode / Nama Barang Jadi',
            /* allowClear: true,
            width: "108%", */
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_kategori_produksi: $('#i_kategori_produksi').val(),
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
            /**
             * Cek Barang Sudah Ada
             * Get Harga Barang
             */
            var z = $(this).data('nourut');
            var ada = true;
            for (var x = 1; x <= $('#jml').val(); x++) {
                if ($(this).val() != null) {
                    if ((($(this).val()) == $('#idproduct' + x).val()) && (z != x)) {
                        swal("kode barang tersebut sudah ada !!!!!");
                        ada = false;
                        break;
                    }
                }
            }
            if (!ada) {
                $(this).val('');
                $(this).html('');
            } else {
                let periode = $('#periode').val();
                periode = periode.split('-');
                let tahun = periode[0];
                let bulan = periode[1];

                $.ajax({
                    type: "POST",
                    data: {
                        id: $(this).val(),
                        tahun: tahun,
                        bulan: bulan,
                        id_customer: $('#id_customer').val()
                    },
                    url: '<?= base_url($folder . '/cform/get_product_detail/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        $('#category_penjualan' + z).val(data[0]['e_class_name']);
                        $('#price' + z).val(data[0]['v_unitprice']);
                        $('#nquantity' + z).focus();
                    },
                    error: function() {
                        swal("Maaf", "Gagal mengambil data :(", "error");
                    }
                });
            }
        });
    });

    /**
     * Hapus Detail Item
     */

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();

        $('#jml').val(i);
        var obj = $('#tabledatax tr:visible').find('spanx');
        $.each(obj, function(key, value) {
            id = value.id;
            $('#' + id).html(key + 1);
        });
    });

    function styleValidasiHarga() {
        $('#tabledatax tbody input[id*="price"]').each(function() {
            let val = parseFloat($(this).val());
            if (val <= 0 || isNaN(val)) {
                $(this).closest('tr').css({
                    'background': '#dc3545 !important;'
                })
            } else {
                $(this).closest('tr').css({
                    'background': 'unset;'
                })
            }
        })
    }
</script>