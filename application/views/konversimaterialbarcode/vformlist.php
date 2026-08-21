<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1) && $barcode) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>

                <a href="#" onclick="show('<?= $folder; ?>/cform/checkbarcode/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-check"></i> Check Barcode</a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-2">Date From</label>
                        <label class="col-md-2">Date To</label>
                        <label class="col-md-8">&nbsp;</label>

                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>

                <br>

                <div class="form-group">
                    <div class="col-md-4">
                        <span class="notekode ml-1"><b>Note : </b></span><span class="notekode">* Menu Hanya Dapat Digunakan Oleh Perusahaan Tertentu.</span><br>
                    </div>
                    <div class="col-md-8 text-right">
                        <button type="button" id="exportbarcode" class="btn btn-success btn-sm"> <i class="fa fa-download"></i>&nbsp;&nbsp;Download Data</button>
                    </div>
                </div>
                </form>


                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%">No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <th>Bagian</th>
                            <th>Material</th>
                            <th>Jumlah Konversi</th>
                            <th>Keterangan</th>
                            <th>Print</th>
                            <th>Status</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        /*Tidak boleh lebih dari hari ini*/
        showCalendar2('.date');
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
    });

    $("#dfrom").change(function() {
        var dfrom = splitdate($(this).val());
        var dto = splitdate($('#dto').val());
        if (dfrom != null && dto != null) {
            if (dfrom > dto) {
                swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                $('#dfrom').val('');
            }
        }
    });

    $("#dto").change(function() {
        var dto = splitdate($(this).val());
        var dfrom = splitdate($('#dfrom').val());
        if (dfrom != null && dto != null) {
            if (dfrom > dto) {
                swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                $('#dto').val('');
            }
        }
    });

    function print(id, folder) {
        $.ajax({
            type: "post",
            data: {
                'id': id
            },
            url: base_url + folder + '/cform/statusPrint',
            dataType: "json",
            success: function(data) {
                swal('Informasi Print Berhasil Diperbarui!! ');
                show(folder + '/cform', '#main');
            },
            error: function() {
                show(folder + '/cform', '#main');
            }
        });
    }

    function cekcari() {
        if ($('#dfrom').val() != '' && $('#dto').val() == '') {
            swal('Tanggal Sampai Harus Dipilih!!! ');
            return false;
        } else if ($('#dfrom').val() == '' && $('#dto').val() != '') {
            swal('Tanggal Mulai Harus Dipilih!!! ');
            return false;
        } else {
            return true;
        }
    }

    $('#exportbarcode').on('click', function(e) {
        const selectorLoading = '#page-wrapper';
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?= base_url($folder . '/cform/export_laporan'); ?>',
            data: {
                'dfrom': $('#dfrom').val(),
                'dto': $('#dto').val()
            },
            beforeSend: function() {
                showLoadingScreen(selectorLoading);
            },
            success: function(result) {
                // console.log(data);
                if (result?.status === 'success') {
                    var $a = $("<a>");
                    $a.attr("href", result?.data.file);
                    $("body").append($a);
                    $a.attr("download", result?.data.nama_file);
                    $a[0].click();
                    $a.remove();
                    $(selectorLoading).unblock();
                } else {
                    new swal('Maaf :(', 'Data untuk periode yang dpilih tidak ada ^_^ ', 'error');
                }
            },
            error: function(response) {
                new swal('Gagal :(', 'Gagal Download Data ', 'error');
                $(selectorLoading).unblock();
            },
            complete: function(data) {
                $(selectorLoading).unblock();
            }
        });
    });

    function showLoadingScreen(selector) {
        //include block.js for using this
        $(selector).block({
            // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
            message: 'L o a d i n g',
            centerX: false,
            centerY: false,
            overlayCSS: {
                // backgroundColor: "#fff",
                opacity: 0.8,
                cursor: "wait",
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: "none",
            }
        });
    }
</script>