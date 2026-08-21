<style>
    .modal-xl {
        max-width: /* 1140px */ 1440px; /* atau sesuai kebutuhan */
    }

    .modal-open .modal {
        padding-top: 0px !important;
    }
</style>

<div class="modal fade" id="modalExampleInput" tabindex="-1" aria-labelledby="modalExampleInputLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="formExampleInput">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalExampleInputLabel"><strong>Contoh Penginputan Skema Insentif</strong> <span class="exampleInputTitle"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalExampleInputBody">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3 class="text-center">Contoh Input di Program :</h3>
                            <div class="table-responsive">
                                <table id="tableExampleInput" class="table color-table success-table table-bordered class" cellpadding="8"
                                    cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:3%;">No</th>
                                            <th class="text-center" style="width:15%;">Nilai<br/>Minimal 1</th>
                                            <th class="text-center" style="width:15%;">Nilai<br/>Maksimal 1</th>
                                            <th class="text-center" style="width:15%;">Nilai<br/>Minimal 2</th>
                                            <th class="text-center" style="width:15%;">Nilai<br/>Maksimal 2</th>
                                            <th class="text-center" style="width:15%;">Nilai<br/>Insentif</th>
                                            <th class="text-center" style="width:15%;">Nilai<br/>Pengurang</th>
                                            <th class="text-center" style="width:5%;">Insentif Gugur</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Konten akan diisi via JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12 text-center">
                            <h3 class="text-center">Berdasarkan Ketentuan Skema Insentif DG Nomor 02/SE-MKT/01/2025 :</h3>
                            <div class="table-responsive">
                                <table id="tableStandarExampleInput" class="table color-table success-table table-bordered class" cellpadding="8"
                                    cellspacing="1" width="100%">
                                    <thead>
                                        <!-- Konten akan diisi via JavaScript -->
                                    </thead>
                                    <tbody>
                                        <!-- Konten akan diisi via JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url() . 'assets/js/'.$folder.'/_exampleInput.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/'.$folder.'/_penjualan.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/'.$folder.'/_collection.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/'.$folder.'/_jatuhtempo.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/'.$folder.'/_oavsob.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/'.$folder.'/_callpulaujawa.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/'.$folder.'/_callluarpulaujawa.js'; ?>"></script>

<script>
    function getExampleInput() {
        $(`#tableExampleInput tbody`).html('');
        $(`#tableStandarExampleInput thead`).html('');
        $(`#tableStandarExampleInput tbody`).html('');
        let idschemetype = $('#idschemetype').val();

        switch (true) {
            case idschemetype == 1: // Penjualan
                // Tampilkan data untuk jenis skema 1
                _penjualan();
                break;

            case idschemetype == 2: // Collection
                // Tampilkan data untuk jenis skema 2
                _collection();
                break;

            case idschemetype == 3: // Jatuh Tempo
                // Tampilkan data untuk jenis skema 3
                _jatuhtempo();
                break;

            case idschemetype == 4: // OA VS OB
                // Tampilkan data untuk jenis skema 4
                _oavsob();
                break;

            case idschemetype == 5: // Call Pulau Jawa
                // Tampilkan data untuk jenis skema 5
                _callpulaujawa();
                break;

            case idschemetype == 6: // Call Luar Pulau Jawa
                // Tampilkan data untuk jenis skema 6
                _callluarpulaujawa();
                break;
        
            default:
                break;
        }

        $('#modalExampleInput').modal('show');
    }

    function highlight(className) {
        $('.' + className).addClass('highlight');
    }

    function unhighlight(className) {
        $('.' + className).removeClass('highlight');
    }
</script>