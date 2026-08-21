<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <input type="hidden" id="id" name="id" value="<?= $data->id ?>">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-9">Perusahaan / Kode / Bagian / Jenis makloon</label>
                        <label class="col-md-3">Supplier</label>
                        <div class="col-sm-9">
                            <select name="id_bagian" id="id_bagian" class="form-control select2" data-id="<?= $data->id_bagian ?>" required>
                                <option value="<?= $data->id_bagian ?>" selected><?= $data->i_bagian . ' / ' . $data->e_bagian_name . ' / ' . $data->e_type_makloon_name ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_supplier" id="id_supplier" class="form-control select2" data-id="<?= $data->id_supplier ?>" required>
                                <option value="<?= $data->id_supplier ?>" selected><?= $data->i_supplier . ' - ' . $data->e_supplier_name ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm" disabled> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        $('#id_company_tujuan').select2({
            placeholder: 'Pilih Perusahaan',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_company'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).on('change', function() {
            $('#id_bagian').val('').trigger('change');
            $('#id_supplier').val('').trigger('change');
        });

        $('#id_bagian').select2({
            placeholder: 'Pilih Bagian',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_company_tujuan: $('#id_company_tujuan').val(),
                    }
                    return query;
                },
                processResults: function(result) {
                    const data = mergeLabel(result);
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });
        $('#id_bagian').on('select2:selecting', function(e) {
            const dataId = $(this).attr('data-id');
            const data = e.params.args.data;
            const userdata = data?.userdata;
            if (userdata && userdata.f_bagian > 0 && data?.id != dataId) {
                swal("Data sudah ada");
                $(this).val('').trigger('change');
                return false;
            }

            $('#id_supplier').val('').trigger('change');
        })

        $('#id_supplier').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_supplier'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        id_bagian: $('#id_bagian').val(),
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
        $('#id_supplier').on('select2:selecting', function(e) {
            const dataId = $(this).attr('data-id');
            console.log(dataId);
            const data = e.params.args.data;
            const userdata = data?.userdata;
            if (userdata && userdata.f_supplier > 0 && data?.id != dataId) {
                $('#submit').attr('disabled', 'disabled');
                swal("Data sudah ada");
                $(this).val('').trigger('change');
                return false;
            } else {
                $('#submit').attr('disabled', false);
            }
        })

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

    });

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }) */

    const mergeLabel = (array) => {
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
</script>