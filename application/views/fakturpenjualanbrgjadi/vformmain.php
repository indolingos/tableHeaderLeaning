<style>
    @media (min-width: 1200px) {
        .modal-xl {
            max-width: 1440px;
            /* ukuran container XL */
        }
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto . "/" . $i_supplier_group; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses3'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <input type="hidden" id="dfrom" name="dfrom" value="<?= $dfrom ?>">
                <input type="hidden" id="dto" name="dto" value="<?= $dto ?>">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Jenis Transaksi</th>
                            <th>Nomor SJ</th>
                            <th>Tanggal SJ</th>
                            <th>Nomor (SPB / SPJ)</th>
                            <th>Tanggal (SPB / SPJ)</th>
                            <th>Referensi (SPB / SPJ)</th>
                            <th>Nilai Disc</th>
                            <th>Nilai SJ</th>
                            <th>Pilih</th>
                            <th>Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="submit" id="submit" onclick="return validasiInputJS()" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o fa-lg mr-2"></i>PROSES</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox" style="zoom:1.3;">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
                <?php /* dipakai sebagai referensi untuk default tanggal dokumen */ ?>
                <input type="hidden" name="d_document_ref" id="d_document_ref" value="" />
                <input type="hidden" id="id" name="id" value="">
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document"> <!-- 👈 modal-xl -->
        <div class="modal-content">

            <div class="modal-header panel-info">
                <h4 class="modal-title font-weight-semibold">Detail Data Realisasi</h4>
            </div>

            <div class="modal-body">
                <div id="modalContent">Loading...</div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>
<script>
    function Show_Modal(id) {
        // tampilkan modal
        $("#modalContent").html("<p>Sedang mengambil data...</p>");
        $("#myModal").modal("show");
        $.ajax({
            url: '<?= base_url($folder . '/cform/get_view'); ?>', // ganti dengan API/endpoint kamu
            type: "POST",
            dataType: "json",
            data: {
                id: id
            },
            success: function(data) {
                let data_header = `
                    <div class="col-sm-12 mb-2">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Customer</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['e_customer_name']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>No. Dokumen SJ</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['i_document']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>Tgl. Dokumen SJ</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['d_document']}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Gudang Realisasi</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['e_bagian_name']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>No. Referensi Order</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['i_document_om']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>Tgl. Referensi OM</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['d_document_om']}" readonly>
                            </div>
                        </div>
                    </div>
                <hr>`;
                let data_detail = `<div class="col-sm-12">
                        <h4 class="box-title m-b-0">Detail Barang</h4>
                    </div>
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table id="tabledatay" class="table color-table nowrap success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th class="text-center">Kode</th>
                                        <th class="text-center">Nama Item</th>
                                        <th class="text-center">Warna</th>
                                        <th class="text-center">Ukuran</th>
                                        <th class="text-center">Qty Relisasi</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="font12">`;
                if (data['detail'].length > 0) {

                    for (let i = 0; i < data['detail'].length; i++) {
                        let no = i + 1;
                        data_detail += `
                            <tr>
                                <td class="text-center">${no}</td>
                                <td>${data['detail'][i]['i_product']}</td>
                                <td>${data['detail'][i]['e_product_name']}</td>
                                <td>${data['detail'][i]['e_color_name']}</td>
                                <td>${data['detail'][i]['e_size_name']}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['n_quantity'])}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['v_price'])}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['v_total'])}</td>
                            </tr>
                    `;
                    }
                }
                data_detail += `</tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-right" colspan='7'>Sub Total</th>
                                    <th class="text-right font-weight-bold">${formatcemua(data['data']['v_kotor'])}</th>
                                </tr>
                                <tr>
                                    <th class="text-right" colspan='7'>Diskon</th>
                                    <th class="text-right font-weight-bold">${formatcemua(data['data']['v_diskon'])}</th>
                                </tr>
                                <tr>
                                    <th class="text-right" colspan='7'>Harga Jual</th>
                                    <th class="text-right font-weight-bold">${formatcemua(data['data']['v_dpp'])}</th>
                                </tr>
                                <tr>
                                    <th class="text-right" colspan='7'>DPP</th>
                                    <th class="text-right font-weight-bold">${formatcemua(data['data']['v_dpp_new'])}</th>
                                </tr>
                                <tr>
                                    <th class="text-right" colspan='7'>PPN</th>
                                    <th class="text-right font-weight-bold">${formatcemua(data['data']['v_ppn'])}</th>
                                </tr>
                                <tr>
                                    <th class="text-right" colspan='7'>Grand Total</th>
                                    <th class="text-right font-weight-bold">${formatcemua(data['data']['v_bersih'])}</th>
                                </tr>
                            </tfoot>
                            </table>
                        </div>
                    </div>`;
                $("#modalContent").html(data_header + data_detail);
            },
            error: function() {
                $("#modalContent").html("<p class='text-danger'>Gagal memuat data</p>");
            }
        });
    }

    $(document).ready(function() {
        // datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/awalnext');
        datatablecekbok('#tabledata', base_url + '<?= $folder; ?>/Cform/awalnext');
        showCalendar('.date');
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();
    });

    function refreshview() {
        show('<?= $folder; ?>/cform', '#main');
    }


    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    function validasiInputJS() {
        let isValid = true;
        let countChecked = 0;
        let msg = '';
        let allSupplier = new Set();
        let allTanggalSJ = new Set();

        $('#tabledata input[type="checkbox"]:checked').each(function() {
            countChecked += 1;

            // supplier ada di urutan kolom ke-2
            let supplier = $(this).closest('tr').find('td').eq(1).text().trim();
            allSupplier.add(supplier);

            // tanggal SJ ada di urutan kolom ke-4
            let tanggalSJ = $(this).closest('tr').find('td').eq(4).text().trim();
            allTanggalSJ.add(tanggalSJ);
        })

        // console.log(allTanggalSJ);


        if (countChecked <= 0) {
            isValid = false;
            msg = 'Pilih minimal 1 item!';
        }

        if (allSupplier.size > 1) {
            isValid = false;
            msg = 'Customer harus sama!';
        }

        if (allTanggalSJ.size > 1) {
            isValid = false;
            msg = 'Tanggal SJ harus sama!';
        }

        if (!isValid) {
            swal('Peringatan', msg, 'warning');
        }

        $('#d_document_ref').val(allTanggalSJ.values().next().value);

        return isValid;
    }
</script>