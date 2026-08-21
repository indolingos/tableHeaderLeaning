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
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?> Transfer Makloon Jasa
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-list"></i> &nbsp;<?= $title_list; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/transfer'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-10">
                    <div class="form-group row">
                        <label class="col-md-2">Date OP From</label><label class="col-md-2">Date OP To</label><label class="col-md-8">Distributor</label>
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
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/save_transfer'), 'update' => '#main', 'type' => 'post', 'id' => 'formclose', 'class' => 'form-horizontal')); ?>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. OM</th>
                            <th>Tgl. OM</th>
                            <th>No. SJ</th>
                            <th>Tgl. SJ</th>
                            <th>Tgl. Terima</th>
                            <th>Jenis Jasa</th>
                            <th>Customer</th>
                            <th>TOP</th>
                            <th>Nilai OM (Customer)</th>
                            <th>Nilai OM</th>
                            <th>Status</th>
                            <th width="3%;">Act</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-sm-12 text-center">
                        <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Transfer</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox" style="zoom:1.3;">
                            <input type="hidden" id="bagtmp" value="">
                            <input type="hidden" name="d_from" value="<?= $dfrom; ?>">
                            <input type="hidden" name="d_to" value="<?= $dto; ?>">
                            <input type="hidden" name="id" id="id" value="">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
                </form>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="notekode"><b>N O T E : </b></span><br>
                        <span class="notekode">* Data Order Makloon (OM) Yang Akan Diproses Harus Customer Yang Sama!</span><br>
                        <span class="notekode">* Data Order Makloon (OM) Yang Ditampilkan, Hanya Yang Belum Ada Direferensi Surat Pesanan Jasa (SPJ)!</span><br>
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
                <h4 class="modal-title font-weight-semibold">Detail Data</h4>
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
                let data_header = `<div class="col-sm-12"><div class="row">
                    <div class="col-md-6">
                        <label>Customer</label>
                        <input type="text" class="form-control input-sm" value="${data['data']['e_customer_name']}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>No. Dokumen OM / SJ</label>
                        <input type="text" class="form-control input-sm" value="${data['data']['i_document']}/${data['data']['i_document_sj']}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>Nilai OM</label>
                        <input type="text" class="form-control input-sm" value="${formatcemua(data['data']['v_total_bruto'])}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>Tgl. Dokumen</label>
                        <input type="text" class="form-control input-sm" value="${data['data']['d_document']}" readonly>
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
                                        <th class="text-center">Uraian Jasa</th>
                                        <th class="text-center">Warna</th>
                                        <th class="text-center">Ukuran</th>
                                        <th class="text-center">Qty Order</th>
                                        <th class="text-center">Harga Customer</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Total Customer</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="font12">`;
                if (data['detail'].length > 0) {
                    console.log(data['detail']);

                    for (let i = 0; i < data['detail'].length; i++) {
                        let no = i + 1;
                        let color = (data['detail'][i]['status'] == 'Harga Sesuai') ? 'success' : 'danger';
                        data_detail += `
                            <tr>
                                <td class="text-center">${no}</td>
                                <td>${data['detail'][i]['i_product_jasa']}</td>
                                <td>${data['detail'][i]['e_product_jasa_name']}</td>
                                <td>${data['detail'][i]['e_color_name']}</td>
                                <td>${data['detail'][i]['e_size_name']}</td>
                                <td class="text-right">${data['detail'][i]['n_quantity']}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['v_price'])}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['v_price_unit'])}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['v_total'])}</td>
                                <td class="text-right">${formatcemua(data['detail'][i]['v_om'])}</td>
                                <td class="text-center"><span class="label label-${color} label-rouded">${data['detail'][i]['status']}</span></td>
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
        const inputChecked = $('#formclose input[type="checkbox"]:checked');
        if (inputChecked.length > 0) {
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