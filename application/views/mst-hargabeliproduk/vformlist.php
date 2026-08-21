<style>
    .checkbox-custom-sm {
        width: 2rem;
        height: 2rem;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view2/' . $d_from . '/' . $i_supplier), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-12 mb-4">
                    <div class="form-group row">
                        <label class="col-md-2" for="f_active">Harga Aktif </label>
                        <label class="col-md-10">Supplier</label>
                        <div class="col-sm-2">
                            <?php $is_checked = (@$f_active == 't') ? 'checked' : ''; ?>
                            <input type="checkbox" id="f_active" name="f_active" class="checkbox-custom-sm" <?= $is_checked ?>>
                        </div>
                        <div class="col-sm-4">
                            <select name="i_supplier" id="i_supplier" class="form-control select2">
                                <?php if ($i_supplier == 'ALL') { ?>
                                    <option value="ALL"> All Supplier </option>
                                <?php } else { ?>
                                    <option value="<?= $i_supplier; ?>" selected="true"><?= @$supplier->e_supplier_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button" id="download" class="btn btn-success btn-sm"> <i class="fa fa-download"></i>&nbsp;&nbsp;Export</button>
                        </div>
                        <div class="col-sm-3">
                            <?php if (check_role($this->i_menu, 7)) { ?>
                                <button type="button" onclick="show('<?= $folder; ?>/cform/check_harga/','#main'); return false;" class="btn btn-success btn-block btn-sm"> <i class="fa fa-lg fa-check"></i>&nbsp;&nbsp;Approval Harga</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                </form>

                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Supplier</th>
                            <th>Kode Produk Supplier</th>
                            <th>Nama Produk</th>
                            <th>Satuan</th>
                            <th>Jenis</th>
                            <th>Harga</th>
                            <th>Tgl Berlaku</th>
                            <th>Tgl Berakhir</th>
                            <th>Status Dokumen</th>
                            <th>Status Aktif</th>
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

        let folder = '<?= $folder; ?>';
        let f_active = '<?= $f_active; ?>';
        let i_supplier = '<?= $i_supplier; ?>';
        let download = base_url + '<?= $folder; ?>/Cform/export/' + f_active + '/' + i_supplier;
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $f_active; ?>/<?= $i_supplier; ?>', folder, download);

        $(".select2").select2();
        showCalendar2('.date');

        $('#i_supplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        option: 'ALL'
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

        var option = '<option value="ALL">All Supplier</option>';
        $("#i_supplier").append(option);

        $(`#download`).on('click', function() {
            const selectorLoading = '#page-wrapper';
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_harga'); ?>',
                data: {
                    f_active: $(`#f_active`).is(':checked'),
                    i_supplier: $(`#i_supplier`).val()
                },
                beforeSend: function() {
                    showLoadingScreen(selectorLoading);
                },
                success: function(data) {
                    if (data.data === true) {
                        var $a = $("<a>");
                        $a.attr("href", data.file);
                        $("body").append($a);
                        $a.attr("download", data.nama_file);
                        $a[0].click();
                        $a.remove();
                        $(selectorLoading).unblock();
                    } else {
                        new swal('Maaf :(', 'Data untuk customer yang dpilih tidak ada ^_^ ', 'error');
                    }
                },
                error: function(response) {
                    new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                    $(selectorLoading).unblock();
                },
                complete: function(data) {
                    $(selectorLoading).unblock();
                }
            });
        })
    });

    function toggle_status(id) {
        const folder = '<?= $folder ?>';
        $.ajax({
            type: "post",
            data: {
                'id': id
            },
            url: folder + '/cform/toggle_status',
            dataType: "json",
            success: function(data) {
                show(folder + '/cform', '#main');
            },
            error: function() {
                show(folder + '/cform', '#main');
            }
        });
    }
</script>