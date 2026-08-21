<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/index/' . $dfrom . '/' . $id_supplier), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-3">Tanggal Berlaku</label>
                        <label class="col-md-9">Supplier</label>
                        <div class="col-sm-3">
                            <input type="text" id="d_berlaku" name="d_berlaku" class="form-control input-sm date" readonly value="<?= $dfrom; ?>" placeholder="Tanggal Berlaku">
                        </div>
                        <div class="col-sm-6">
                            <select name="id_supplier" id="id_supplier" class="form-control select2">
                                <?php if ($id_supplier == 'ALL') { ?>
                                    <option value="ALL" selected> All Supplier </option>
                                <?php } else { ?>
                                    <option value="<?= $id_supplier ?>" selected><?= $supplier->e_supplier_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" id="submit" onclick="beforeSubmit()" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <?php if (check_role($this->i_menu, 7)) { ?>
                        <div class="row justify-content-end">
                            <label class="col-12">&nbsp;</label>
                            <button type="button" onclick="show('<?= $folder; ?>/cform/check_multi_approval/','#main'); return false;" class="btn btn-success btn-sm col-6"> <i class="fa fa-lg fa-check"></i>&nbsp;&nbsp;Approval Dokumen</button>
                        </div>
                    <?php } ?>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Supplier</th>
                            <th>Jenis<br />Makloon</th>
                            <th>Produk</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Bagian</th>
                            <th>Material</th>
                            <th>Harga</th>
                            <th>Tgl Berlaku</th>
                            <th>Status<br />Document</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        datatablemod('#tabledata', base_url + '<?= $folder ?>/Cform/data/<?= $d_berlaku ?>/<?= $id_supplier ?>');

        $(".select2").select2();
        showCalendar2('.date');

        $('#id_supplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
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

        var option = '<option value="ALL">All Supplier</option>';
        $("#id_supplier").append(option);

    });
</script>