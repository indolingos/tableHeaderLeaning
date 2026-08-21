<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= encrypt_url($search) ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-7">Search Product</label>
                        <label class="col-md-5"></label>
                        <div class="col-sm-7">
                            <input class="form-control input-sm" type="text" name="search" id="search" value="<?= $search; ?>" placeholder="DAG3001">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-sm btn-block btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                        <div class="col-sm-2">
                            <button type="button" onclick="view();" id="export" class="btn btn-sm btn-block btn-success"> <i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;Export</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Kode Barang</th>
                            <th>Produk Utama</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Kode Tipe Makloon</th>
                            <th>Nama Tipe Makloon</th>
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
<div class="modal fade" id="modalExport" tabindex="-1" aria-labelledby="modalExportLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="formExport">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalExportLabel">Download <?= $this->global['title']; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modalExportBody">
                    <!-- Konten akan diisi via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Download</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        var folder = '<?= $folder; ?>';
        var download = base_url + '<?= $folder; ?>/Cform/export';
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= encrypt_url($search) ?>', folder, download);

        $('#formExport').on('submit', function(e) {
            e.preventDefault();

            const id_customer = $('#id_customer').val();
            const jenis_barang = $('#jenis_barang').val();

            if (!id_customer) {
                swal('Perhatian', 'Customer harus dipilih!', 'warning');
                return;
            }

            const selectorLoading = '#page-wrapper';

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?= base_url($folder . '/cform/export_product'); ?>',
                data: {
                    id_customer: id_customer,
                    jenis_barang: jenis_barang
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
                    } else {
                        swal('Maaf :(', 'Data tidak ditemukan.', 'error');
                    }
                },
                error: function() {
                    swal('Gagal :(', 'Gagal Export Laporan.', 'error');
                },
                complete: function() {
                    $(selectorLoading).unblock();
                }
            });
        });
    });

    function getTemplateExport() {
        return `
        <div class="row">

            <div class="col-md-12 mb-3">
                <label>Customer</label>
                <select id="id_customer" name="id_customer" class="form-control"></select>
            </div>

            <div class="col-md-12 mb-3">
                <label>Jenis Barang</label>
                <select id="jenis_barang" name="jenis_barang" class="form-control">
                    <option value="">Semua</option>
                    <option value="BB_BP">Bahan Baku & Pembantu</option>
                    <option value="BJ">Barang Jadi</option>
                </select>
            </div>

        </div>
    `;
    }

    function view() {

        $('#modalExportBody').html(getTemplateExport());

        $('#modalExport').modal('show');

        $('#id_customer').select2({
            dropdownParent: $('#modalExport'),
            width: '100%',
            placeholder: 'Pilih Customer',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/get_company'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#jenis_barang').select2({
            dropdownParent: $('#modalExport'),
            width: '100%'
        });

    }
</script>
