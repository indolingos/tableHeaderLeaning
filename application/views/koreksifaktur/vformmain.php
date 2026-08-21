<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; Referensi Faktur Penjualan <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <input type="hidden" id="id" name="id" value="">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses2'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <input type="hidden" id="dfrom" name="dfrom" value="<?= $dfrom ?>">
                <input type="hidden" id="dto" name="dto" value="<?= $dto ?>">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Nota</th>
                            <th>Nomor Nota</th>
                            <th>Customer</th>
                            <th>Netto</th>
                            <th>Keterangan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="button" id="submit" onclick="return validate();" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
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
    // GLOBAL variable
    let _CART = [];

    $(document).ready(function() {
        _CART = [];
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/get_referensi_faktur');
        showCalendar('.date');

        $(document).on('change', '[name*=chk]', function() {
            const val = $(this).attr('data-value');
            if ($(this).is(':checked')) {
                _CART.push(val);
            } else {
                _CART = _CART.filter(x => x != val);
            }
        })
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();
    });

    function refreshview() {
        show('<?= $folder; ?>/cform', '#main');
    }


    function btbtmp(id) {
        $('#ibtbtmp').val(id);
    }

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);

        $('input[name*=chk]').trigger('change');
    });

    function validate() {
        if (_CART.length <= 0) {
            swal('Pilih minimal 1 dokumen !!!');
            return false;
        }

        confirmAction(_CART);
    }

    function confirmAction(id, istatus = 1) {
        swal({
            title: "Konfirmasi",
            text: "Izinkan akses dokumen agar bisa dikoreksi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Izinkan!",
            cancelButtonText: "Tidak, batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "post",
                    data: {
                        'id': id,
                        'istatus': istatus
                    },
                    url: '<?= base_url($folder . '/cform/changestatus_koreksi'); ?>',
                    dataType: "json",
                    success: function(data) {
                        if (data.status == true) {
                            swal("Berhasil!", "Dokumen dapat diakses untuk dikoreksi", "success");
                            show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
                        } else {
                            swal("Maaf", data.message, "error");
                        }
                    },
                    error: function() {
                        swal("Maaf", "Terjadi Kesalahan :(", "error");
                    }
                });
            } else {
                swal("Dibatalkan", "Anda membatalkan pengubahan :)", "error");
            }
        });
    }
</script>