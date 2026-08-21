<style>
    .btn-grad {
        background-image: linear-gradient(to right, #16A085 0%, #F4D03F 51%, #16A085 100%)
    }

    .btn-grad {
        text-align: center;
        transition: 0.5s;
        background-size: 200% auto;
        color: white;
    }

    .btn-grad:hover {
        background-position: right center;
        /* change the direction of the change here */
        color: #fff;
        text-decoration: none;
    }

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
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-list"></i> &nbsp;<?= $title_list; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/transfer'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-10">
                    <div class="form-group row">
                        <label class="col-md-2">Date From</label><label class="col-md-2">Date To</label><label class="col-md-8">Distributor</label>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-4">
                            <select name="idcustomer" id="idcustomer" class="form-control select2" data-placeholder="Pilih Distributor">
                                <option value="ALL" <?php if ($idcustomer == 'ALL') { ?> selected <?php } ?>>SEMUA CUSTOMER</option>
                                <?php if ($customer) {
                                    foreach ($customer as $row) {
                                        if ($row->id == $idcustomer) { ?>
                                            <option value="<?= $row->id; ?>" selected><?= $row->e_customer_name; ?></option>
                                        <?php } else { ?>
                                            <option value="<?= $row->id; ?>"><?= $row->e_customer_name; ?></option>
                                <?php }
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. SPJ</th>
                            <th>Tgl. SPJ</th>
                            <th>No. OM</th>
                            <th>No. SJ</th>
                            <th>Tgl. Reff</th>
                            <th>Jenis Jasa</th>
                            <th>Customer</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Jml Order</th>
                            <th>Jml Realisasi</th>
                            <th>Relisasi</th>
                            <th width="3%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                </form>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="notekode"><b>N O T E : </b></span><br>
                        <span class="notekode">* Data Referensi Yang Ditampilkan, Hanya Yang Relisasinya Belum 100%</span><br>
                    </div>
                </div>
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
<script type="text/javascript">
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
                                <label>No. Dokumen SPJ</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['i_document']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>Tgl. Dokumen SPJ</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['d_document']}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-md-3">
                                <label>No. Dokumen OM</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['i_document_om']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>Tgl. Dokumen OM</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['d_document_om']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>No. Dokumen SJ</label>
                                <input type="text" class="form-control input-sm" value="${data['data']['i_document_sj']}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label>Tgl. Dokumen SJ</label>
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
                                        <th class="text-center">No. SJ</th>
                                        <th class="text-center">Tgl. SJ</th>
                                        <th class="text-center">Kode</th>
                                        <th class="text-center">Uraian Jasa</th>
                                        <th class="text-center">Warna</th>
                                        <th class="text-center">Ukuran</th>
                                        <th class="text-center">Qty Relisasi</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="font12">`;
                if (data['detail'].length > 0) {

                    for (let i = 0; i < data['detail'].length; i++) {
                        let no = i + 1;
                        data_detail += `
                            <tr>
                                <td class="text-center">${no}</td>
                                <td>${data['detail'][i]['i_document']}</td>
                                <td>${data['detail'][i]['d_document']}</td>
                                <td>${data['detail'][i]['i_product_jasa']}</td>
                                <td>${data['detail'][i]['e_product_jasa_name']}</td>
                                <td>${data['detail'][i]['e_color_name']}</td>
                                <td>${data['detail'][i]['e_size_name']}</td>
                                <td class="text-right">${data['detail'][i]['n_quantity']}</td>
                                <td class="text-center"><span class="label label-${data['detail'][i]['label_color']} label-rouded">${data['detail'][i]['e_status_name']}</span></td>
                            </tr>
                    `;
                    }
                }
                data_detail += `</tbody>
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
        $('.select2').select2();
        showCalendar('.date', null, 0);
        datatablecekbok('#tabledata', base_url + '<?= $folder; ?>/Cform/data_referensi/<?= $dfrom . '/' . $dto . '/' . $idcustomer; ?>');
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

    $("#submit").click(function(event) {
        if ($("#formclose input:checkbox:checked").length > 0) {
            return true;
        } else {
            swal('Maaf :(', 'Pilih data minimal satu!', 'error');
            return false;
        }
    });

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

    $(document).on("change", ".cekbok", function() {
        rebuild_id();
    });

    function get_date(id, i, date = '') {
        if (date === '') {
            date = $('#dateFilter_' + i).val();
        }
        let idx = id + '|' + date;

        // update langsung ke attribute
        $("#chk" + i).attr("data-id", idx);

        rebuild_id();
    }

    function rebuild_id() {
        let ids = [];

        $(".cekbok:checked").each(function() {
            let val = $(this).attr("data-id"); // ⬅️ selalu ambil dari atribut
            if (val) ids.push(val);
        });

        // hapus duplikat biar rapi
        ids = [...new Set(ids)];

        $("#id").val(ids.join(","));
    }
</script>