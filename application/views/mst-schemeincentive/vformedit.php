<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-6">Tipe Skema</label>
                        <label class="col-md-6">Nama Skema Insentif</label>
                        <div class="col-sm-6">
                            <input type="hidden" name="id" id="id" value="<?= $data->id ?>">
                            <select name="idschemetype" id="idschemetype" class="form-control input-sm select2" required>
                                <?php foreach ($schemetype as $row) { ?>
                                    <option value="<?= $row->id ?>" <?= ($data->id_scheme_type == $row->id) ? 'selected' : '' ?>><?= $row->e_scheme_type_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="escheme" class="form-control input-sm" maxlength="35" onkeyup="gede(this);clearname(this);" value="<?= $data->e_scheme_name ?>" required="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Tanggal Awal</label>
                        <label class="col-md-6">Tanggal Akhir</label>
                        <div class="col-sm-6">
                            <input type="text" name="dfrom" id="dfrom" class="form-control input-sm date" readonly maxlength="35" value="<?= formatdmY($data->d_from) ?>" required="">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="dto" id="dto" class="form-control input-sm date" readonly maxlength="35" value="<?= formatdmY($data->d_to) ?>" required="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-4 col-sm-6">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-12">
        <h3 class="box-title m-b-0">Detail <?= $title ?></h3>
        <div class="row">
            <div class="col-md-6">
                <button type="button" id="addrow" class="btn btn-info btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
            </div>
            <div class="col-md-6 text-right">
                <button type="button" id="exampleInput" onclick="getExampleInput()" class="btn btn-success btn-sm highlight"><i class="fa fa-info"></i>&nbsp;&nbsp;Contoh Penginputan</button>
            </div>
        </div>
        <br>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8"
                cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width:3%;">No</th>
                        <th class="text-center" style="width:15%;">Nilai<br />Minimal 1</th>
                        <th class="text-center" style="width:15%;">Nilai<br />Maksimal 1</th>
                        <th class="text-center" style="width:15%;">Nilai<br />Minimal 2</th>
                        <th class="text-center" style="width:15%;">Nilai<br />Maksimal 2</th>
                        <th class="text-center" style="width:15%;">Nilai<br />Insentif</th>
                        <th class="text-center" style="width:15%;">Nilai<br />Pengurang</th>
                        <th class="text-center" style="width:5%;">Insentif Gugur</th>
                        <th class="text-center" style="width:2%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($datadetail as $row) { ?>
                        <tr>
                            <td class="text-center">
                                <spanx id="snum<?= $i ?>"><?= $i ?></spanx>
                            </td>
                            <td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_min1_<?= $i ?>" value="<?= $row->n_min1 ?>" name="items[<?= $i ?>][n_min1]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                            <td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_max1_<?= $i ?>" value="<?= $row->n_max1 ?>" name="items[<?= $i ?>][n_max1]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                            <td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_min2_<?= $i ?>" value="<?= $row->n_min2 ?>" name="items[<?= $i ?>][n_min2]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                            <td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_max2_<?= $i ?>" value="<?= $row->n_max2 ?>" name="items[<?= $i ?>][n_max2]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                            <td><input type="text" class="formatrupiah isi form-control input-sm text-right" value="<?= number_format($row->v_incentive) ?>" id="v_incentive<?= $i ?>" name="items[<?= $i ?>][v_incentive]" oninput="angkahungkul(this); reformat(this);" autocomplete="off" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                            <td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_pengurang<?= $i ?>" value="<?= number_format($row->n_pengurang) ?>" name="items[<?= $i ?>][n_pengurang]" oninput="angkahungkul(this); reformat(this);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input form-control input-sm" <?= ($row->f_gugur == 't') ? 'checked' : '' ?> name="items[<?= $i ?>][f_gugur]" id="f_gugur<?= $i ?>">
                            </td>
                            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
            <input type="hidden" name="jml" id="jml" value="<?= $i ?>">
        </div>
    </div>
</div>
</form>

<?php $this->load->view('mst-schemeincentive/vformmodalexampleinput'); ?>

<script>
    $(document).ready(function() {
        $(".select2").select2();
        Calendar('.date');
        getTanggalAwal();

        $(`#idschemetype`).change(function() {
            getTanggalAwal();
        });

        $('#dfrom').on('changeDate', function(e) {
            let tglAwal = e.date;

            // Set startDate Tanggal Akhir
            $('#dto').datepicker('setStartDate', tglAwal);
            let tglAkhir = $('#dto').datepicker('getDate');
            if (tglAkhir && tglAwal > tglAkhir) {
                alert('Tanggal Awal tidak boleh lebih dari Tanggal Akhir');
                $('#dfrom').datepicker('clearDates');
            }
        });

        $('#dto').on('changeDate', function(e) {
            let tglAkhir = e.date;

            // Set endDate Tanggal Awal
            $('#dfrom').datepicker('setEndDate', tglAkhir);
            let tglAwal = $('#dfrom').datepicker('getDate');
            if (tglAwal && tglAwal > tglAkhir) {
                alert('Tanggal Akhir tidak boleh kurang dari Tanggal Awal');
                $('#dto').datepicker('clearDates');
            }
        });

        var i = $('#jml').val();
        $("#addrow").on("click", function() {
            if ($('#idschemetype').val() != null) {
                $('#tabledatax').attr("hidden", false);
                i++;
                $("#jml").val(i);
                var no = $('#tabledatax tr').length;
                var newRow = $("<tr>");
                var cols = "";
                cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>
			<td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_min1_${i}" value="0" name="items[${i}][n_min1]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
			<td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_max1_${i}" value="0" name="items[${i}][n_max1]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
			<td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_min2_${i}" value="0" name="items[${i}][n_min2]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
			<td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_max2_${i}" value="0" name="items[${i}][n_max2]" oninput="angkahungkul(this)" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
			<td><input type="text" class="formatrupiah isi form-control input-sm text-right" value="0" id="v_incentive${i}" name="items[${i}][v_incentive]" oninput="angkahungkul(this); reformat(this);" autocomplete="off" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
			<td><input type="text" autocomplete="off" class="form-control text-right input-sm" id="n_pengurang${i}" value="0" name="items[${i}][n_pengurang]" oninput="angkahungkul(this); reformat(this);" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}"></td>
			<td class="text-center">
				<input type="checkbox" class="form-check-input form-control input-sm" name="items[${i}][f_gugur]" id="f_gugur${i}">
			</td>
            <td class="text-center"><button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;
                newRow.append(cols);
                $("#tabledatax").append(newRow);
            } else {
                swal("Pilih Tipe Skema Terlebih Dahulu!");
            }
        });

        $("#tabledatax").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            //$('#jml').val(i);
            obj = $('#tabledatax tr:visible').find('spanx');
            $.each(obj, function(key, value) {
                id = value.id;
                $('#' + id).html(key + 1);
            });
        });
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function getTanggalAwal() {
        $.ajax({
            type: "POST",
            url: "<?= base_url($folder . '/cform/gettanggalawal'); ?>",
            dataType: 'json',
            data: {
                idschemetype: $('#idschemetype').val()
            },
            success: function(data) {
                $(`#dfrom`).datepicker('setStartDate', new Date(data['d_to']));
                $(`#dfrom`).datepicker('setEndDate', new Date());
                $(`#dto`).datepicker('setStartDate', new Date());
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    function handleChecked(i, val) {
        if ($(val).is(':checked')) {
            $(val).val('t');
        } else {
            $(val).val('f');
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>