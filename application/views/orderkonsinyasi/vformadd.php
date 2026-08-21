<style>
    .cursors {
        cursor: pointer;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="d_document"><span class="text-danger">*</span> Tanggal Dokumen</label>
                                <input type="text" name="d_document" id="d_document" value="<?= date('d-m-Y') ?>" class="form-control input-sm tgl" readonly required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_customer">Toko Konsinyasi</label>
                                <select name="id_customer" id="id_customer" class="form-control input-sm" data-placeholder="Pilih Toko Konsinyasi" required></select>
                            </div>
                            <div class="col-md-4">
                                <label for="id_spg">SPG</label>
                                <select name="id_spg" id="id_spg" class="form-control input-sm" data-placeholder="Pilih SPG" required>
                                    <option value="">--- PILIH SPG ---</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label for="e_remark">Keterangan</label>
                                <textarea class="form-control input-sm" name="e_remark" id="e_remark" placeholder="Keterangan"></textarea>
                            </div>
                        </div>
                    </div>

                    <span><i class="ti-file"></i> <b> DAFTAR ITEM</span>
                    <hr style="margin-top: 2px; background-color: black;">

                    <!-- TABLE SCREENING ITEM -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <table id="tableItem<?= $i_menu ?>" class="table color-table inverse-table table-bordered table-striped" cellpadding="8" cellspacing="1" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="35%">Produk</th>
                                            <th width="15%">Qty Order</th>
                                            <th width="15%">Stok</th>
                                            <th width="25%">Keterangan</th>
                                            <th width="5%" class="text-center"><i class="fa fa-plus-circle cursors" id="addrow"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <input type="hidden" name="jml" id="jml" value="0">
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- TABLE SCREENING ITEM -->

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // showCalendar2('.tgl', 0, 999, null, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendar2MaxDate('.tgl',0,null,maxDateTransaksi,true);
        },500);

        $(`#id_bagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#id_bagian`)?.val(), $(`#iarea`)?.val());
            showCalendar2MaxDate('.tgl',0,null,maxDateTransaksi,false);
        });

        $('#id_customer').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_customer/'); ?>',
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        });

        $('#id_spg').select2({
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_spg/'); ?>',
                dataType: "json",
                delay: 250,
                data: function (params) {
                    var query = {
                        q: params.term,
                    };
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data,
                    };
                },
                cache: false,
            },
        });

        var i = $("#jml").val();
        $("#addrow").on("click", function() {
            i++;
            $("#jml").val(i);

            var no = $("#tableItem<?= $i_menu ?> tbody tr").length;
            no++;
            
            var newRow = $("<tr>");
            var cols = "";

            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>
                        <select data-urut="${i}" class="form-control select2"
                                name="id_product[]" 
                                id="id_product${i}" 
                                data-fouc
                                data-placeholder="Pilih Produk"
                                required>
                        </select>
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" data-row="${i}" name="n_order[]" id="n_order${i}" placeholder="Qty Order">
                    </td>`;
            cols += `<td>
                        <input type="text" class="form-control input-sm number-input" data-row="${i}" name="n_stok[]" id="n_stok${i}" placeholder="Stok">
                    </td>`;
            cols += `<td>
                        <textarea type="text" class="form-control input-sm" data-row="${i}" name="e_remark_item[]" id="e_remark_item${i}" placeholder="Keterangan"></textarea>
                    </td>`;
            cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tableItem<?= $i_menu ?>").append(newRow);

            setupFormattedNumberInput('.number-input');

            $("#id_product" + i).select2({
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/get_product/'); ?>',
                    dataType: "json",
                    delay: 250,
                    data: function (params) {
                        var query = {
                            q: params.term,
                        };
                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data,
                        };
                    },
                    cache: false,
                }
            });
        });

        // Cek duplikasi produk setiap kali select2 memilih data
        $('#tableItem<?= $i_menu ?>').on('select2:select', 'select[name="id_product[]"]', function (e) {
            let selectedValue = $(this).val();
            let duplicate = false;

            $('select[name="id_product[]"]').not(this).each(function () {
                if ($(this).val() === selectedValue) {
                    duplicate = true;
                }
            });

            if (duplicate) {
                swal("Oops!", "Produk Sudah Dipilih Dibaris Lain.", "warning");
                $(this).val(null).trigger('change');
            }
        });

        $("#tableItem<?= $i_menu ?>").on("click", ".ibtnDel", function(event) {
            $(this).closest("tr").remove();

            var obj = $("#tableItem<?= $i_menu ?> tr:visible").find("spanx");
            $.each(obj, function(key, value) {
                id = value.id;
                $("#" + id).html(key + 1);
            });
        });
    });

    $("#submit").click(function(event) {
        event.preventDefault();

        let isValid = true;
        $("form [required]").each(function () {
            let val = $(this).val(); 

            if (!val || val.length === 0) {
                let label = $("label[for='" + this.id + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + label, "warning");
                isValid = false;
                return false;
            }
        });
        if (!isValid) return;

        let itemCount = $("#tableItem<?= $i_menu ?> tbody tr").length;
        if (itemCount === 0) {
            swal("Oops!", "Item Produk Tidak Ditemukan, Tambahkan Produk Untuk Menyimpan Data.", "warning");
            return;
        }

        let invalidOrder = false;
        $('input[name="n_order[]"]').each(function() {
            let v = parseFloat($(this).val().replace(/,/g, '')) || 0;
            if (v <= 0) {
                invalidOrder = true;
                return false;
            }
        });

        if (invalidOrder) {
            swal("Oops!", "Kuantitas Order Tidak Boleh 0.", "warning");
            return;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: data.message,
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", data.message, "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>