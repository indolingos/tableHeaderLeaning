<?php
$readonly = ($data->i_status == '6') ? 'readonly' : '';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> &nbsp;<?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <input type="hidden" id="id" name="id" value="<?= $data->id; ?>" readonly>
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Kode Barang</label>
                        <label class="col-md-3">Nama Barang</label>
                        <div class="col-sm-3">
                            <input type="text" name="d_berlaku" id="d_berlaku" class="form-control input-sm date" readonly value="<?= $data->d_berlaku; ?>">
                        </div>
                        <div class="col-sm-3">
                            <?php /*
                            <input type="hidden" name="i_supplier" value="<?= $data->i_supplier; ?>" readonly>
                            <input type="text" name="e_supplier_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_supplier_name; ?>" readonly>
                            */ ?>
                            <select name="i_supplier" id="i_supplier" class="form-control input-sm select2" required>
                                <option value="<?= $data->i_supplier ?>" selected><?= $data->e_supplier_name ?></option>
                            </select>
                        </div>

                        <div class="col-sm-3">
                            <input type="text" name="i_product_base" id="i_product_base" class="form-control input-sm" required="" value="<?= $data->i_product_base; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_product_base_name" id="e_product_base_name" class="form-control input-sm" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Warna</label>
                        <label class="col-md-3">Size</label>
                        <label class="col-md-3">Kategori Barang</label>
                        <label class="col-md-3">Sub Kategori Barang</label>
                        <div class="col-sm-3">
                            <input type="text" name="e_color_name" id="e_color_name" class="form-control input-sm" readonly value="<?= $data->e_color_name ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_size_name" id="e_size_name" class="form-control input-sm" readonly value="<?= $data->e_size_name ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_kode_kelompok" name="i_kode_kelompok" value="<?= $data->i_kode_kelompok; ?>" readonly>
                            <input type="text" name="e_nama_kelompok" name="e_nama_kelompok" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_nama_kelompok; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_type_code" id="i_type_code" value="<?= $data->i_type_code; ?>" readonly>
                            <input type="text" name="e_type_name" id="e_type_name" class="form-control input-sm" required="" maxlength="30" onkeyup="gede(this)" value="<?= $data->e_type_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Include PPN</label>
                        <label class="col-md-3">Min Order</label>
                        <label class="col-md-3">Harga Exclude</label>
                        <label class="col-md-3">Satuan Pembelian</label>
                        <div class="col-sm-3">
                            <?php $f_ppn = 'Tidak';
                            if ($data->f_ppn == 't') {
                                $f_ppn = 'Ya';
                            }
                            ?>
                            <input type="text" name="f_ppn" id="f_ppn" class="form-control input-sm" required="" value="<?= $f_ppn; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="n_order" id="n_order" class="form-control input-sm text-right" required="" value="<?= $data->n_order; ?>" onkeyup="angkahungkul(this);reformat(this);">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_price" id="v_price" class="form-control input-sm text-right" required="" value="<?= formatRoundOrInt($data->v_price); ?>" onkeyup="angkahungkul(this);reformat(this);">
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="i_satuan_konversi" id="i_satuan_konversi" required="" value="<?= $data->i_satuan_konversi; ?>" readonly>
                            <input type="text" name="e_satuan_name" id="e_satuan_name" class="form-control input-sm" required="" value="<?= $data->e_satuan_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Material Supplier</label>
                        <label class="col-md-9">Tanggal Akhir</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_product_base_supplier" id="i_product_base_supplier" class="form-control input-sm" value="<?= $data->i_product_base_supplier; ?>">
                        </div>
                        <div class="col-sm-3">
                            <?php
                            $d_akhir = date('d-m-Y', strtotime($data->d_akhir));
                            if (date('Y-m-d', strtotime($data->d_akhir)) <= '1970-01-01') {
                                $d_akhir = '';
                            }
                            ?>
                            <input type="text" name="d_akhir" id="d_akhir" class="form-control input-sm date" value="<?= $d_akhir; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="save" class="btn btn-success btn-block btn-sm mr-2" onclick="return validasi();"> <i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                        <?php } ?>
                        <?php if ($data->i_status == '6') { ?>
                            <div class="col-sm-3">
                                <button type="submit" class="btn btn-success btn-block btn-sm mr-2"> <i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                        <?php } ?>
                        <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block btn-sm mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="cancel" class="btn btn-primary btn-block btn-sm mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            </div>
                        <?php } ?>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>

                    </div>
                    <div class="form-group">
                        <span style="color: #8B0000"><b>Note : </b>Jika akan mengubah tanggal berlaku, maka tanggal berlaku tidak boleh sama dengan tanggal berlaku sebelumnya</span>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- <script src="<?= base_url(); ?>assets/js/jquery.mask.min.js"></script> -->
    <script src="<?= base_url(); ?>assets/js/jquery.validate.min.js"></script>
    <script>
        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
        }); */

        /*----------  UPDATE STATUS DOKUMEN  ----------*/
        $('#send').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '2', '', '');
        });

        $('#cancel').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '1', '', '');
        });

        $('#hapus').click(function(event) {
            statuschange('<?= $folder; ?>', $('#id').val(), '5', '', '');
        });

        $(document).ready(function() {
            $('.select2').select2({
                allowClear: false
            });
            showCalendar('.date', 0, null);

            $('#i_supplier').select2({
                placeholder: 'Pilih Supplier',
                allowClear: false,
                minimumResultsForSearch: 10,
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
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
                    cache: false
                }
            });
            $('#i_supplier').on('select2:select', function(e) {
                const data = e.params.data.userdata;
                console.log(data);

                const eSupplierAddress = data?.e_supplier_address;
                const nTop = data?.n_supplier_toplength ?? 0;
                const iTypePajak = (data?.i_type_pajak.toString() == 'I') ? 'Ya' : 'Tidak';

                $('#e_supplier_address').val(eSupplierAddress);
                $('#n_supplier_toplength').val(nTop);
                $('#i_type_pajak').val(iTypePajak);
                $('#f_ppn').val(iTypePajak);

                // clear table
                $('#tabledatax .ibtnDel').each(function() {
                    $(this).trigger('click');
                })
            });

            SubmitThrottle.watchForm('#formThrottle', {
                btnSelector: 'button[id=submit]',
                loadingText: 'Menyimpan...'
            });
        });

        $('#d_berlaku #d_akhir').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: $('#d_berlaku').val(),
        });

        $('#d_berlaku').on('change', function() {
            swal("Tanggal berlaku telah diubah!");
        });

        $('#harga').keyup(function() {
            //konversi();
        });

        function validasi() {
            let isValid = true;
            let msgError = '';

            /* validasi harga > 0 */
            let vPrice = parseFloat($('#v_price').val()) || 0;
            if (vPrice <= 0) {
                isValid = false;
                msgError = 'Input tidak valid, periksa kembali isian anda! \nHarga tidak valid!';
            }

            let d_berlaku = $('#d_berlaku').val();
            if (d_berlaku == '' || d_berlaku == null || d_berlaku == '1970-01-01') {
                isValid = false;
                msgError = 'Input tidak valid, periksa kembali isian anda! \nTanggal berlaku tidak valid!';
            }

            /* validasi minimal order */
            const nOrder = $('#n_order');
            if (parseFloat(nOrder.val()) <= 0 || isNaN(parseFloat(nOrder.val()))) {
                msgError = 'Input tidak valid, periksa kembali isian anda! \nMinimal Order tidak boleh 0!';
                swal('Perhatian', msgError, 'info');
                isValid = false;
                return isValid;
            }

            if (!isValid) {
                swal('Maaf', msgError, 'info')
                return false;
            }
            return true;

            let i_supplier = $('#i_supplier').val();
            let i_product_base = $('#i_product_base').val();
            let v_price = $('#v_price').val();
            let n_order = $('#n_order').val();
            let i_product_base_supplier = $('#i_product_base_supplier').val();
            let id = $('#id').val();

            swal({
                title: "Ubah Tanggal Berlaku ?",
                text: "Mengubah tanggal berlaku!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Ubah, data yang sudah ada!",
                cancelButtonText: "Simpan, sebagai data baru!",
                closeOnConfirm: false,
                closeOnCancel: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        type: "post",
                        data: {
                            'd_berlaku': d_berlaku,
                            'id': id
                        },
                        url: '<?= base_url($folder . '/cform/ubahtanggalberlaku'); ?>',
                        dataType: "json",
                        success: function(data) {
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            swal("Ubah!", "Data berhasil diubah :)", "success");
                        },
                        error: function() {
                            swal("Maaf", "Data gagal diubah :(", "error");
                        }
                    });
                } else {
                    $.ajax({
                        type: "post",
                        data: {
                            'd_berlaku': d_berlaku,
                            'id': id
                        },
                        url: '<?= base_url($folder . '/cform/inserttanggalberlaku'); ?>',
                        dataType: "json",
                        success: function(data) {
                            $("input").attr("disabled", true);
                            $("select").attr("disabled", true);
                            $("#submit").attr("disabled", true);
                            swal("Ubah!", "Data baru berhasil disimpan :)", "success");
                            show("<?= $folder; ?>/cform/", "#main");
                        },
                        error: function() {
                            swal("Maaf", "Data gagal disimpan :(", "error");
                        }
                    });
                }
            });
        }
    </script>