<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-list"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/index_ref'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input class="form-control date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>

                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/proses'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="table-responsive pb-4 mb-4">
                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Dokumen</th>
                                <th>Tanggal Dokumen</th>
                                <th>Jenis Makloon</th>
                                <th>Nomor SJ/Referensi</th>
                                <th>Tanggal SJ/Referensi</th>
                                <th>Nomor SJ/Supplier</th>
                                <th>Nomor OM</th>
                                <th>Partner</th>
                                <th>Keterangan</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="form-group row">
                    <div class="col-sm-offset-5 col-sm-12" style="text-align: center;">
                        <button type="submit" id="submit-proses" onclick="return validasiInputJS();" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-check-square-o"></i>&nbsp;&nbsp;Proses</button>
                        &nbsp;&nbsp;
                        <label class="custom-control custom-checkbox">
                            <input type="checkbox" id="checkAll" name="checkAll" class="custom-control-input">
                            <span class="custom-control-indicator"></span>
                            <span class="custom-control-description">Check All</span>
                        </label>
                    </div>
                </div>
                <?php /* dipakai sebagai referensi untuk default tanggal dokumen */ ?>
                <input type="hidden" name="d_document_ref" id="d_document_ref" value="" />
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // check boxes cart
    var CART = [];

    function _datatablemod(table, link, callback) {
        var t = $(table).DataTable({
            serverSide: true,
            autoWidth: false,
            processing: true,
            ajax: link,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"],
            ],
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0],
                className: "text-center",
            }, ],
            language: {
                decimal: "",
                emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
                infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
                infoPostFix: "",
                thousands: ".",
                lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
                loadingRecords: "Sedang memproses...",
                processing: "Sedang memproses...",
                search: "Cari:",
                searchPlaceholder: "Cari Data",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya",
                },
            },
            bStateSave: true,
            fnStateSave: function(oSettings, oData) {
                localStorage.setItem("offersDataTables", JSON.stringify(oData));
            },
            fnStateLoad: function(oSettings) {
                return JSON.parse(localStorage.getItem("offersDataTables"));
            },
            "drawCallback": function() {
                // Restore checkbox states on redraw
                $('input[type="checkbox"]').each(function() {
                    let id = $(this).attr('id');
                    if (CART.includes(id)) {
                        $(this).prop('checked', true);
                    } else {
                        $(this).prop('checked', false);
                    }
                });
            }
        });
        t.on("draw.dt", function() {
            var info = t.page.info();
            t.column(0, {
                    search: "applied",
                    order: "applied",
                    page: "applied",
                })
                .nodes()
                .each(function(cell, i) {
                    cell.innerHTML = i + 1 + info.start;
                });
        });
        $("div.dataTables_filter input", t.table().container()).focus();
    }

    $(document).ready(function() {
        showCalendar2('.date', 1830, 0);
        _datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/list_referensi_data/<?= $dfrom . '/' . $dto; ?>');

        $('#tabledata').on('change', 'input[type="checkbox"]', function() {
            // check supplier valid
            let idSupplier = $(this).siblings('input[id*="id_supplier"]').val();
            if (!idSupplier || idSupplier == '') {
                swal("Maaf", "Supplier ini belum terdaftar, silakan tambahkan data master supplier.", "warning")

                if ($(this).is(':checked')) {
                    $(this).prop('checked', false);
                }

                return false;
            }

            let id = $(this).attr('id');
            if ($(this).is(':checked') && !CART.includes(id)) {
                CART.push(id);
            } else {
                CART.splice(CART.indexOf(id), 1);
            }
            // console.log(CART);
        });

        $("#checkAll").click(function() {
            let allCheckBox = $('input:checkbox').not(this);
            let isChecked = $(this).is(':checked');

            allCheckBox.each(function(index, elem) {
                let id = $(elem).attr('id');
                if (isChecked) {
                    if (!CART.includes(id)) {
                        CART.push(id);
                    }
                    $(elem).prop('checked', true);
                } else {
                    CART.splice(CART.indexOf(id), 1);
                    $(elem).prop('checked', false);
                }
            });

            // console.log(CART);
        });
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

    var submitProsesUrl = null;
    $('#submit-proses').on('click', function() {
        /** validasi supplier harus sama */
        let listSupplier = [];
        CART.map((x) => {
            let idSupplier = $(`input[id="${x}"]`).siblings('input[id*="id_supplier"]').val();
            listSupplier.push(idSupplier);
        });

        uniqueValues = new Set(listSupplier);
        if (uniqueValues.size > 1) {
            swal('Peringatan', 'Dokumen yang dipilih harus dari supplier yang sama', 'warning');
            return false;
        }

        let ids = CART.join(',');
        if (ids == '') {
            swal('Peringatan', 'Anda belum memilih data yang akan diproses!', 'warning');
            return false;
        }

        /** reinstantiate element tanggal */
        $('#tabledata tbody input[name="dfrom"]').remove();
        $('#tabledata tbody input[name="dto"]').remove();

        let dfrom = $('#dfrom').val();
        let dto = $('#dto').val();

        $('#tabledata tbody').append(`<input type="hidden" name="dfrom" value="` + dfrom + `" />`);
        $('#tabledata tbody').append(`<input type="hidden" name="dto" value="` + dto + `" />`);

        $('#form-proses').submit();
    });

    function validasiInputJS() {
        let isValid = true;
        let countChecked = 0;
        let msg = '';
        let allTanggalSJ = new Set();

        $('#tabledata input[type="checkbox"]:checked').each(function() {
            countChecked += 1;

            // tanggal SJ ada di urutan kolom ke-6
            let tanggalSJ = $(this).closest('tr').find('td').eq(5).text().trim();
            allTanggalSJ.add(tanggalSJ);
        })

        if (countChecked <= 0) {
            isValid = false;
            msg = 'Pilih minimal 1 item!';
        }

        /* if (allTanggalSJ.size > 1) {
            isValid = false;
            msg = 'Tanggal SJ harus sama!';
        } */

        if (!isValid) {
            swal('Peringatan', msg, 'warning');
            console.log(allTanggalSJ);
        }

        // apply input post 
        $('#d_document_ref').val(allTanggalSJ.values().next().value);

        return isValid;
    }
</script>