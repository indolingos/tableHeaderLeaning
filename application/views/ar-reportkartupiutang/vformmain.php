<style>
    #tabledata td:nth-child(-n+4) {
        text-align: left;
    }

    #tabledata td:nth-child(n+4) {
        text-align: right;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="col-md-12 mb-5">
                    <div class="form-group row">
                        <label class="col-md-3">Dari Tanggal</label>
                        <label class="col-md-3">Sampai Tanggal</label>
                        <label class="col-md-3">Area</label>
                        <label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <input type="text" id="d_from" name="d_from" class="form-control input-sm date" readonly value="<?php echo date("01-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="d_to" name="d_to" class="form-control input-sm date" readonly value="<?php echo date("d-m-Y"); ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control select2">
                                <option value="0" selected>Semua Area</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="btn-view" class="btn btn-info btn-sm">
                                <i class="fa fa-search"></i>&nbsp;&nbsp;View
                            </button>
                            <button type="button" id="btn-download" class="btn btn-success btn-sm ml-1">
                                <i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;Download
                            </button>
                        </div>
                    </div>
                </div>
                </form>

                <div class="col-md-12">
                    <table class="display nowrap" cellspacing="0" width="100%" id="tabledata">
                        <thead>
                            <tr>
                                <th class="text-center" width="2%;">No</th>
                                <th>Kode Lang</th>
                                <th>Customer</th>
                                <th>Saldo Awal</th>
                                <th>Penjualan</th>
                                <th>Alokasi BM</th>
                                <th>Alokasi KN Retur</th>
                                <th>Alokasi KN</th>
                                <th>Alokasi HL</th>
                                <th>Saldo akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar2('.date');

        $('#id_area').select2({
            placeholder: 'Pilih Area',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_area'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        search: params.term,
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

        $("#d_from").change(function() {
            var d_from = splitdate($(this).val());
            var d_to = splitdate($('#d_to').val());
            if (d_from != null && d_to != null) {
                if (d_from > d_to) {
                    swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                    $('#d_from').val('');
                }
            }
        });

        $("#d_to").change(function() {
            var d_to = splitdate($(this).val());
            var d_from = splitdate($('#d_from').val());
            if (d_from != null && d_to != null) {
                if (d_from > d_to) {
                    swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                    $('#d_to').val('');
                }
            }
        });

        $("#btn-view").click(function() {
            $d_from = $('#d_from').val();
            $d_to = $('#d_to').val();
            $id_area = $('#id_area').val();

            if ($id_area == '' || $id_area == null) {
                $('#id_area').val(0);
            }

            updateTable();
        });

        $('#btn-download').click(exportExcel);


        initTable();
    });

    function initTable() {
        datatablemain('#tabledata', base_url + '<?= $folder . '/Cform/data/' . $dfrom . '/' . $dto . '/' ?>');
    }

    function updateTable() {
        $('#tabledata').DataTable().clear();
        $('#tabledata').DataTable().destroy();

        const dfrom = $('#d_from').val();
        const dto = $('#d_to').val();
        const idArea = $('#id_area').val();
        const url = base_url + '<?= $folder ?>' + '/Cform/data/' + dfrom + '/' + dto + '/' + idArea;
        datatablemain('#tabledata', url);
    }

    function exportExcel() {
        const dfrom = $('#d_from').val();
        const dto = $('#d_to').val();
        const idArea = $('#id_area').val();
        const url = base_url + '<?= $folder ?>' + '/Cform/export/' + dfrom + '/' + dto + '/' + idArea;

        window.open(url);
    }

    function print() {
        var lebar = 1024;
        var tinggi = 768;

        var ibagian = $('#ibagian').val();
        var jnsbarang = $('#jnsbarang').val();
        var ikelompok = $('#ikelompok').val();

        var d_from = $('#d_from').val();
        var d_to = $('#d_to').val();
        if (ibagian === "" || ibagian === null || ibagian === "null") {
            swal("Bagian Harus Dipilih !!!");
        } else {
            eval('window.open("<?php echo site_url($folder); ?>"+"/cform/cetak/"+ibagian+"/"+jnsbarang+"/"+ikelompok+"/"+d_from+"/"+d_to,"","screenX=0,screenY=0,left=0,top=0,fullscreen=yes,width="+(screen.availWidth-5)+",height="+(screen.availHeight-(55)))');

            //window.open("about:blank", "", "screenX=0,screenY=0,left=0,top=0,fullscreen=yes,width="+(screen.availWidth-5)+",height="+(screen.availHeight-(55)));
        }

    }
</script>