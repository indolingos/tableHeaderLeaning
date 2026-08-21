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
                        <label class="col-md-3">Customer (ERP)</label>
                        <label class="col-md-3">Kode Makloon</label>
                        <label class="col-md-3">Jenis Makloon</label>
                        <div class="col-sm-3">
                            <input type="text" name="d_berlaku" id="d_berlaku" class="form-control input-sm" readonly value="<?= date('d-m-Y', strtotime($data->d_berlaku)) ?>" data-min_date="<?= date('d-m-Y', strtotime($data->d_berlaku)) ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_customer_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_customer_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_type_makloon" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->i_type_makloon; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_type_makloon_name" class="form-control input-sm" required="" onkeyup="gede(this)" value="<?= $data->e_type_makloon_name; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Kode Jasa</label>
                        <label class="col-md-3">Nama Jasa</label>
                        <label class="col-md-3">Harga</label>
                        <label class="col-md-3">Tanggal Akhir</label>
                        <div class="col-sm-3">
                            <input type="text" name="i_kode_jasa" id="i_kode_jasa" class="form-control input-sm" required="" value="<?= $data->i_kode_jasa; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="e_nama_jasa" id="e_nama_jasa" class="form-control input-sm" required="" value="<?= $data->e_nama_jasa; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="v_price" id="v_price" class="form-control input-sm" value="<?= number_format($data->v_price, 2, ".", ",") ?>" onkeyup="angkahungkul(this);reformat(this);" required>
                        </div>
                        <div class="col-sm-3">
                            <?php $d_akhir = '-';
                            if ($data->d_akhir != null && $data->d_akhir != '') {
                                $d_akhir = date('d-m-Y', strtotime($data->d_akhir));
                            }
                            ?>
                            <input type="text" name="d_akhir" id="d_akhir" class="form-control input-sm date" value="<?= $d_akhir ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Nama Produk</label>
                        <div class="col-sm-12">
                            <input type="text" name="e_product" id="e_product" class="form-control input-sm" required="" value="<?= $data->e_product; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7' || $data->i_status == '6' || $data->i_status == '17') { ?>
                            <div class="col-sm-3">
                                <button type="submit" id="save" class="btn btn-success btn-block mr-2"> <i class="fa fa-save mr-2"></i>Update</button>
                            </div>
                        <?php } ?>
                        <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '17') { ?>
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
            // showCalendar('.date', 0, 999);

            const elDate = $('#d_berlaku');
            const minDate = elDate.attr('data-min_date');

            elDate.datepicker({
                autoclose: true,
                todayHighlight: true,
                format: "dd-mm-yyyy",
                todayBtn: "linked",
                startDate: minDate
            });
            // optionally set value
            elDate.datepicker('setDate', minDate);

            SubmitThrottle.watchForm('#formThrottle', {
                btnSelector: 'button[id=submit]',
                loadingText: 'Menyimpan...'
            });
        });
    </script>