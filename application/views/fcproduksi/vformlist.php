<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i></i> <?= $title_list; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/index2/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/overbudget/<?= $dfrom; ?>/<?= $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;<?= $title; ?> Over Budget</a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <label class="col-md-5">Date From</label><label class="col-md-5">Date To</label>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. Dokumen</th>
                            <th>Periode</th>
                            <th>Over Budget</th>
                            <th>Bagian Pembuat</th>
                            <th>Total Qty <br>FC Dist</th>
                            <th>Total Qty <br>Budget</th>
                            <th>Keterangan</th>
                            <th>Tgl. Input</th>
                            <th>Status Dokumen</th>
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
<!-- Modal -->
<div class="modal" id="modalCetakBarcode" role="dialog" data-id_forecast="">
    <div class="modal-dialog  modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: unset;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title mb-5" style="text-align:center;"><b>Pilih produk yang akan dicetak :</b></h4>
                <hr />
                <div class="d-inline-flex align-items-center ms-auto">
                    <div class="">
                        <input type="text" id="filter-input" onkeyup="filterTable()" class="form-control" placeholder="Filter Product" title="Type in a name">
                    </div>
                    <div class="form-inline" style="position: absolute; right:0; margin-right: 15px;">
                        <label for="sum-input">Total :</label>
                        <span id="sum-input" class="mx-4">0</span>
                    </div>
                </div>
            </div>
            <div class="modal-body" style="height: 300px; overflow-y: scroll">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" id="proses_cetak" class="btn btn-info btn-sm">Proses</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        showCalendar2('.date', null);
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

    function _datatable(table, link) {
        $(table).DataTable({
            serverSide: false,
            autoWidth: false,
            processing: true,
            ajax: link,
            // dom: "Bfrtip",
            // buttons: ["copy", "csv", "excel", "pdf", "print"],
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
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    }

    function buildHtmlTableCetakBarcode(response) {
        // console.log(response); 

        const data = response?.data;

        let content = '';

        if (data.length > 0) {
            for (let i = 0; i < data.length; i++) {
                let row = '<tr>';

                let isDisabled = (data[i]?.f_cetak == 't') ? 'disabled' : '';

                let cols = `<td><input type="checkbox" name="cb_product" data-name="id_product" data-value="${data[i]?.id_product}" onclick="sumInput(this)" ${isDisabled}></td>`;
                cols += `<td>${data[i]?.i_product_base}</td>`;
                cols += `<td>${data[i]?.e_product_basename}</td>`;
                cols += `<td>${data[i]?.e_color_name}</td>`;
                cols += `<td>${data[i]?.e_size_remark}</td>`;
                cols += `<td data-name="quantity">${data[i]?.n_quantity}</td>`;

                let badge = `<span class="badge badge-success">Belum</span>`;
                if (data[i]?.f_cetak !== null && data[i]?.f_cetak !== undefined && data[i]?.f_cetak == 't') {
                    badge = `<span class="badge badge-warning">Sudah</span>`;
                }

                cols += `<td>${badge}</td>`;

                row.concat(cols, '<tr>');

                content += `${row}${cols}</tr>`;
            }

            // console.log(content);
        }

        return `<table id="filter-table" class="table table-bordered table-hover" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="45px">#</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Jumlah</th>
                            <th width="30px">Status Cetak</th>
                        </tr>
                    </thead>
                    <tbody>${content}</tbody>
                </table>`;
    }

    function cetak_barcode(id) {
        const url = "<?= site_url($folder) ?>" + '/cform/get_data_product_barcode/';

        let list_id_product = [];

        let modal = $('#modalCetakBarcode');
        modal.attr('data-id_forecast', id);
        modal.find('.modal-body').empty();
        modal.find('#filter-input').val('');
        modal.find('#sum-input').text('0');

        let myPromise = new Promise(function(myResolve, myReject) {
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    'id': id
                },
                dataType: "JSON",
                success: function(response) {
                    myResolve(response);
                },
                error: function(error) {
                    myReject(error);
                }
            });
        });

        myPromise.then(
            function(value) {
                let table = buildHtmlTableCetakBarcode(value);
                modal.find('.modal-body').append(`${table}`);
                modal.modal('show');
            },
            function(error) {
                modal.find('.modal-body').append('<b>An Error Occured</b>');
                modal.modal('show');
            }
        );

        // show_modal_cetak_barcode(id);

        // const url = "<?= site_url($folder) ?>" + '/cform/cetak_barcode/' + id;
        // eval('window.open("'+ url +'")');
    }

    $('#proses_cetak').click(function() {
        let id = $('#modalCetakBarcode').attr("data-id_forecast");

        let list_product = [];

        let checkBoxes = $('#modalCetakBarcode').find('input[name="cb_product"]');

        checkBoxes.each(function() {
            let t = $(this);
            let id_product = t.data('value');
            if (t.is(":checked")) {
                list_product.push(id_product);
            }
        });

        if (list_product.length == 0) {
            swal('error', 'Produk belum dipilih');
            return;
        }

        const url = "<?= site_url($folder) ?>" + '/cform/cetak_barcode/' + id + '/' + list_product.join("-");
        eval('window.open("' + url + '")');

    })

    function filterTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("filter-input");

        filter = input.value.toUpperCase();

        table = document.getElementById("filter-table");

        tr = table.getElementsByTagName("tr");

        for (i = 0; i < tr.length; i++) {
            let tdKode = tr[i].getElementsByTagName("td")[1];
            let foundKode = false;
            if (tdKode) {
                txtValue = tdKode.textContent || tdKode.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    foundKode = true;
                }
            }

            let tdNama = tr[i].getElementsByTagName("td")[2];
            let foundNama = false;
            if (tdNama) {
                txtValue = tdNama.textContent || tdNama.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    foundNama = true;
                }
            }

            if (foundKode || foundNama) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }

        }
    }

    function sumInput(e) {
        let value = $(e).closest('tr').find('td[data-name="quantity"]').text();
        value = parseFloat(value);
        if (isNaN(value)) {
            value = 0;
        }

        let total = $('#sum-input').text();
        total = parseFloat(total);
        if (isNaN(total)) {
            total = 0;
        }

        if ($(e).is(":checked")) {
            total += value;
        } else {
            total -= value;
        }

        $('#sum-input').text(total);

    }
</script>