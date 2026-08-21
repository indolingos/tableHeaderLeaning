<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-list"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i></i>&nbsp; <?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div class="form-group row">
                    <label class="col-md-3">Dari Tanggal</label>
                    <label class="col-md-3">Sampai Tanggal</label>
                    <label class="col-md-3">Dokumen Awal</label>
                    <label class="col-md-3">Dokumen Akhir</label>
                    <div class="col-sm-3">
                        <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                    </div>
                    <div class="col-sm-3">
                        <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                    </div>
                    <div class="col-sm-3">
                        <select name="i_document_awal" id="i_document_awal" data-placeholder="No Nota Awal" class="form-control select2">
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <select name="i_document_akhir" id="i_document_akhir" data-placeholder="No Nota Akhir" class="form-control select2">
                            <option value=""></option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-12" for="cb_faktur_pengganti">Faktur Pengganti</label>
                    <div class="col-sm-2">
                        <input type="checkbox" name="cb_faktur_pengganti" id="cb_faktur_pengganti">
                    </div>
                    <div class="col-sm-5">
                        <a id="href" onclick="return validasi('c');"><button type="submit" id="csv" class="btn btn-block btn-info"> <i class="fa fa-file-excel-o fa-lg"></i>&nbsp;&nbsp;Download CSV</button></a>
                    </div>
                    <div class="col-sm-5">
                        <a id="href_csv" onclick="return validasi('x');"><button type="submit" id="xml" class="btn btn-block btn-success"> <i class="fa fa-file-code-o fa-lg"></i>&nbsp;&nbsp;Download XML</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        Calendar('.date');
    });

    $(document).ready(function() {
        $('#i_document_awal, #i_document_akhir').select2({
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_list_document'); ?>',
                dataType: 'json',
                type: "POST",
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        dfrom: $('#dfrom').val(),
                        dto: $('#dto').val(),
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
    });


    function validasi(v) {
        
        var dfrom = $('#dfrom').val();
        var dto = $('#dto').val();
        const i_document_awal = $('#i_document_awal').val();
        const i_document_akhir = $('#i_document_akhir').val();
        const cb_faktur_pengganti = $('#cb_faktur_pengganti').is(':checked') ? 't' : 'f';

        //alert(gudang + dso);
        if (v == 'c') {
            if (dfrom == '' || dto == '' || i_document_awal == '' || i_document_akhir == '') {
                swal('Data header Belum Lengkap');
                return false;
            } else {
                const url = '<?= site_url($folder . "/cform/check_and_export/") ?>' + dfrom + '/' + dto + '/' + i_document_awal + '/' + i_document_akhir + '/' + cb_faktur_pengganti;
                $('#href').attr({
                    'href': url,
                    'target': '_blank'
                });
                return true;
            }
        } else {
            if (dfrom == '' || dto == '') {
                swal('Data header Belum Lengkap');
                return false;
            } else {
                // console.log('kesini');
                const url = '<?= site_url($folder . "/cform/export_xml/") ?>' + dfrom + '/' + dto + '/' + i_document_awal + '/' + i_document_akhir;
                $('#href_csv').attr({
                    'href': url,
                    'target': '_blank'
                });
                return true;
            }
        }
    }
</script>