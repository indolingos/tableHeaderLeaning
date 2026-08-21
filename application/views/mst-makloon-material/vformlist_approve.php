<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?php /*echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/approve_all'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); */ ?>
                <input type="hidden" name="id" id="id" value="">
                <!-- </form> -->
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead class="table-info">
                        <tr>
                            <th width="3%;">No</th>
                            <th>Supplier</th>
                            <th>Barang</th>
                            <th>Jenis Makloon</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Tgl Berlaku</th>
                            <th width="3%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Approve</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        datatablecekbok('#tabledata', base_url + '<?= $folder; ?>/Cform/data_list_approval');
    });

    function onlyUnique(value, index, self) {
        return self.indexOf(value) === index;
    }

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    $('#submit').click(function() {
        if ($('.cekbok:checked').length === 0) {
            swal("Mohon maaf ini mah ..", "Bapak/Ibu, pilih dulu datanya minimal 1 ya!", "error");
        } else {
            swal({
                title: "Yakin approve dokumen yang dipilih?",
                text: "Data yang sudah diapprove tidak bisa dibatalkan",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonColor: 'LightSeaGreen',
                confirmButtonText: "Ya, Approve!",
                closeOnConfirm: false
            }, function() {
                $.ajax({
                    type: "POST",
                    data: {
                        'id': $("#id").val(),
                        'istatus': '6'
                    },
                    url: '<?= base_url($folder . '/cform/changestatusarray/'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data == true) {
                            swal("Sukses!", "No Dokumen : " + data.kode + ", Berhasil Disimpan :)", "success");
                            swal({
                                title: "Success :)",
                                text: 'Dokumen Berhasil di Approve!',
                                showConfirmButton: true,
                                type: "success",
                            }, function() {
                                show('<?= $folder; ?>/cform', '#main');
                            });
                        } else {
                            swal("Maaf :(", "Dokumen Gagal Diapprove :(", "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Data Gagal Disimpan :(", "error");
                    }
                });
            });
        }
    });
</script>
