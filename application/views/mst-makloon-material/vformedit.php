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
                <input type="hidden" name="id" id="id" value="<?= $id ?>" required />
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-3">Tanggal Akhir</label>
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <div class="col-sm-3">
                            <input type="text" name="d_berlaku" id="d_berlaku" readonly class="form-control input-sm" value="<?= date('d-m-Y', strtotime($data->d_berlaku)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <?php $d_akhir = '-';
                            if ($data->d_akhir != null && $data->d_akhir != '') {
                                $d_akhir = date('d-m-Y', strtotime($data->d_akhir));
                            }
                            ?>
                            <input type="text" name="d_akhir" id="d_akhir" class="form-control input-sm" readonly value="<?= $d_akhir ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_supplier_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_supplier_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_type_makloon_name" class="form-control input-sm" required="" value="<?= $data->e_type_makloon_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Material</label>
                        <label class="col-md-3">Nama Barang</label>
                        <label class="col-md-3">Harga</label>
                        <label class="col-md-3">Satuan</label>
                        <div class="col-sm-3">
                            <input type="text" name="kodebrg" id="kodebrg" class="form-control input-sm" required="" value="<?= $data->i_material; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="namabrg" id="namabrg" class="form-control input-sm" required="" value="<?= $data->e_material_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm text-right" name="v_price" value="<?= number_format($data->v_price, 2, ".", ",") ?>" onkeyup="angkahungkul(this);reformat(this)" onblur=\'if(this.value=="" ){this.value="0" ;}\' onfocus=\'if(this.value=="0" ){this.value="" ;}\' required>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_satuan_code" id="i_satuan_code" class="form-control input-sm" required="" value="<?= $data->e_satuan_name ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Cones</label>
                        <label class="col-md-3">Min Order (Cones)</label>
                        <label class="col-md-3">Harga (Cones)</label>
                        <label class="col-md-3">Kode Produk Supplier</label>
                        <div class="col-sm-3">
                            <div class="form-check" style="margin-bottom:unset; text-align: left;">
                                <input type="checkbox" class="form-check-input" id="cb" name="item[f_cones]" style="width: 2rem; height: 2rem;" <?= ($data->f_cones == 't') ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm text-right" id="n_min_cones_order" name="item[n_min_cones_order]" value="<?= number_format($data->n_min_cones_order, 0) ?>" placeholder="0" onkeyup="angkahungkul(this);reformat(this)" onblur=\'if(this.value=="" ){this.value="0" ;}\' onfocus=\'if(this.value=="0" ){this.value="" ;}\'>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm text-right" id="v_cones_price" name="item[v_cones_price]" value="<?= number_format($data->v_cones_price, 0) ?>" placeholder="0" onkeyup="angkahungkul(this);reformat(this)" onblur=\'if(this.value=="" ){this.value="0" ;}\' onfocus=\'if(this.value=="0" ){this.value="" ;}\'>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" class="form-control input-sm" style="text-transform: uppercase" id="i_product_supplier" name="item[i_product_supplier]" value="<?= $data->i_product_supplier ?>" placeholder="Kode Produk Supplier">
                        </div>
                    </div>
                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '6') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="save" class="btn btn-success btn-block mr-2"> <i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                        <?php } ?>
                        <?php if ($data->i_status == '1' || $data->i_status == '3') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="send" class="btn btn-primary btn-block mr-2"><i class="fa fa-paper-plane-o mr-2"></i>Send</button>
                            </div>
                            <div class="col-sm-3">
                                <button type="button" id="hapus" class="btn btn-danger btn-block mr-2"><i class="fa fa-trash mr-2"></i>Delete</button>
                            </div>
                        <?php } elseif ($data->i_status == '2') { ?>
                            <div class="col-sm-3">
                                <button type="button" id="cancel" class="btn btn-primary btn-block mr-2"><i class="fa fa-refresh mr-2"></i>Cancel</button>
                            </div>
                        <?php } ?>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block" onclick='show("<?= $folder; ?>/cform/","#main")'><i class="fa fa-arrow-circle-left mr-2"></i>Kembali</button>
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
            $('.select2').select2();
            showCalendar('.date');

            $('#d_berlaku').datepicker({
                autoclose: true,
                todayHighlight: true,
                format: "dd-mm-yyyy",
                todayBtn: "linked",
                daysOfWeekDisabled: [0],
                // startDate: $('#d_berlaku').val(),
            });

            SubmitThrottle.watchForm('#formThrottle', {
                btnSelector: 'button[id=submit]',
                loadingText: 'Menyimpan...'
            });

        });
    </script>