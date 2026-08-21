<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<input type="hidden" name="id" id="id" value="<?= $data->id; ?>" required>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>

            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Material / Kain</label>
                        <label class="col-md-6">Keterangan</label>
                        <div class="col-sm-6">
                            <select name="id_material" id="id_material" class="form-control select2">
                                <option value="<?= $data->id_material ?>" selected><?= "$data->i_material - $data->e_material_name" ?></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <textarea name="e_remark" class="form-control" placeholder="Keterangan"><?= $data->e_remark ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm mr-1"
                                onclick=""> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm"
                                onclick='show("<?= $folder; ?>/cform","#main")'><i
                                    class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-12" style="display: flex; margin-bottom:20px">
        <h3 class="box-title m-b-0">Komposisi Material Benang</h3>
        <button type="button" id="addrow" class="btn btn-info btn-sm" style="position: absolute; right: 8px; top: 8px">
            <i class="fa fa-plus mr-2"></i> Item
        </button>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width:4%;">No</th>
                        <th class="text-center" style="width:auto;">Material</th>
                        <th class="text-center" style="width:8%;">Persentase</th>
                        <th class="text-center" style="width:24%;">Keterangan</th>
                        <th class="text-center" style="width:4%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0; ?>
                    <?php foreach ($detail->result() as $row) { ?>
                        <tr>
                            <td style="text-align: center;">
                                <spanx id="snum'<?= $index ?>'"><?= $index + 1 ?></spanx>
                            </td>
                            <td>
                                <select id="id_material<?= $index ?>" class="form-control input-sm select2" name="item[<?= $index ?>][id_material]" required>
                                    <option value="<?= $row->id_material ?>" selected><?= "$row->i_material - $row->e_material_name" ?></option>
                                </select>
                            </td>
                            <td>
                                <input type="text" id="n_persen'<?= $index ?>'" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[<?= $index ?>][n_persen]" value="<?= $row->n_persen ?>" onblur=\'if(this.value=="" ){this.value="0" ;}\' onfocus=\'if(this.value=="0" ){this.value="" ;}\' value="0" onkeyup="angkahungkul(this);" required>
                            </td>
                            <td>
                                <input type="text" id="e_remark'<?= $index ?>'" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[<?= $index ?>][e_remark]" value="<?= $row->e_remark ?>">
                            </td>
                            <td class="text-center">
                                <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                            </td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
            </table>
            <input type="hidden" name="jml" id="jml" value="<?= $index ?>">
        </div>
    </div>
</div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            minimumResultsForSearch: 15,
        });

        $('#id_material').select2({
            placeholder: 'Pilih Material',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_material'); ?>',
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
        })

        // material detail
        const eMaterialDetail = $('#tabledatax select[name*="id_material"]');
        eMaterialDetail.each(function() {
            const t = $(this);

            t.select2({
                placeholder: 'Cari Material Benang',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_material_benang/'); ?>',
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
            t.on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const id = data?.id;

                let isValid = true;
                $('select[name*="id_material"]').each(function() {
                    const value = $(this).val();
                    if (value == id) {
                        alert('Item sudah ada!');
                        isValid = false;
                    }
                })

                if (isValid === false) {
                    return false;
                }
            })
        });

        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            $('#tabledatax').attr("hidden", false);
            i++;
            $("#jml").val(i);
            var no = $('#tabledatax tr').length;
            var newRow = $("<tr>");
            var cols = "";
            cols += '<td style="text-align: center;"><spanx id="snum' + i + '">' + no + '</spanx></td>';
            cols += '<td><select id="id_material' + i + '" class="form-control input-sm" name="item[' + i + '][id_material]" required><option value=""></option></select></td>';
            cols += '<td><input type="text" id="n_persen' + i + '" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[' + i + '][n_persen]" onblur=\'if(this.value==""){this.value="0";}\' onfocus=\'if(this.value=="0"){this.value="";}\' value="0" onkeyup="angkahungkul(this);" required></td>';
            cols += '<td><input type="text" id="e_remark' + i + '" class="form-control text-right input-sm inputitem" autocomplete="off" name="item[' + i + '][e_remark]"></td>';
            cols += '<td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>';
            newRow.append(cols);
            $("#tabledatax").append(newRow);
            $('#id_material' + i).select2({
                placeholder: 'Cari Material Benang',
                allowClear: true,
                width: "100%",
                type: "POST",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_material_benang/'); ?>',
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
            $('#id_material' + i).on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const id = data?.id;

                let isValid = true;
                $('select[name*="id_material"]').each(function() {
                    const value = $(this).val();
                    if (value == id) {
                        alert('Item sudah ada!');
                        isValid = false;
                    }
                })

                if (isValid === false) {
                    return false;
                }
            })

        });

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            let counter = 1;
            obj = $('#tabledatax tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                $(this).html(counter);

                counter++;
            });
        });

    });
</script>