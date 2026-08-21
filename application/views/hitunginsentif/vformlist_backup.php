<style>
    button.btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        overflow: hidden;
        /* padding: 8px;
        border-radius: 8px; */
        transition: 0.2s;
    }

    button.btn .label-hidden {
        max-width: 0;
        opacity: 0;
        max-height: 1em;
        white-space: nowrap;
        transition: 0.2s;
    }

    button.btn:hover .label-hidden {
        max-width: 150px;
        margin-left: 8px;
        opacity: 1;
    }

    .modal-xl {
        max-width:
            /* 1140px */
            1440px;
        /* atau sesuai kebutuhan */
    }

    .modal-open .modal {
        padding-top: 0px !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;
                        <?= $title; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-12">
                    <div class="form-group row" style="display: flex; flex-direction: row;">
                        <label class="mr-2">Periode</label>
                        <input class="form-control form-control-sm input-sm" type="text" readonly name="periode" id="periode" value="<?= $periode ?>" style="max-width:200px;" autocomplete="off">
                        <button type="button" id="submitPenjualan" class="btn btn-info btn-sm" onclick="handlePenjualan()"><i class="fa fa-area-chart"></i>&nbsp;&nbsp;<span class="label-hidden">Update Penjualan</span></button>
                        <button type="button" id="submitKunjungan" class="btn btn-info btn-sm" onclick="handleKunjungan()"><i class="fa fa-home"></i>&nbsp;&nbsp;<span class="label-hidden">Update Kunjungan</span></button>
                        <button type="button" id="submitExport" class="btn btn-success btn-sm" onclick="handleExport()"><i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;<span class="label-hidden">Export</span></button>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap table-info" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Sales</th>
                            <th>% Penjualan</th>
                            <th>Insentif<br>Penjualan</th>
                            <th>% Collection</th>
                            <th>Insentif<br>Collection</th>
                            <th>% Jatuh Tempo</th>
                            <th>% OA vs OB</th>
                            <th>Insentif<br>OA vs OB</th>
                            <th>% Call</th>
                            <th>Insentif<br>Call</th>
                            <th>Gugur</th>
                            <th>Total<br>Insentif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($data->num_rows() > 0) {
                            $i = 1;
                            foreach ($data->result() as $row) {
                                $total_insentif = 0;
                                $n_pengurang = 0;
                                $f_gugur = false;
                        ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td data-idsales="<?= $row->i_salesman ?>"><?= $row->e_salesman_name ?></td>
                                    <?php
                                    if ($data_scheme_type->num_rows() > 0) {
                                        foreach ($data_scheme_type->result() as $riw) {
                                            $columnName = strtolower(str_replace(' ', '_', 's' . $riw->i_scheme_label));
                                            $values = json_decode($row->$columnName);
                                            if (is_array($values)) {
                                                foreach ($values as $index => $value) {
                                                    if ($riw->i_scheme_label != 3 && $index < 2) {
                                                        echo '<td class="text-right" data-idscheme="' . $riw->i_scheme_label . '">' . $value . '</td>';
                                                    } elseif ($riw->i_scheme_label == 3 && $index == 0) {
                                                        echo '<td class="text-right" data-idscheme="' . $riw->i_scheme_label . '">' . $value . '</td>';
                                                    }
                                                    if ($index == 1) {
                                                        $total_insentif += $value;
                                                    }
                                                    if ($index == 4 && $value) {
                                                        $f_gugur = true;
                                                    }
                                                    if ($index == 3) {
                                                        $n_pengurang = $value;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                    <td class="text-center">
                                        <span class="<?= $f_gugur ? 'label label-danger' : 'label label-success' ?>">
                                            <?= $f_gugur ? 'Gugur' : 'Tidak Gugur' ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <?= !$f_gugur
                                            ? ($n_pengurang > 0
                                                ? number_format($total_insentif - ($total_insentif * $n_pengurang / 100))
                                                : number_format($total_insentif))
                                            : '0' ?>
                                    </td>
                                </tr>
                        <?php
                                $i++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetaiCangcut" tabindex="-1" aria-labelledby="modalDetaiCangcutLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetaiCangcutLabel">Detail Update Kunjungan <span class="detailOrderSPJTitle"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalDetaiCangcutBody">
                <!-- Konten akan diisi via JavaScript -->
            </div>
            <div class="modal-footer">
                <div class="row gap-2">
                    <button type="button" class="btn btn-inverse btn-rounded btm-sm mr-2" data-dismiss="modal"><i class="fa fa-times mr-2"></i>Tutup</button>
                    <button type="button" class="btn btn-success btn-rounded btn-sm mr-2" onclick="validasi();"> <i class="fa fa-home mr-2"></i>Update Kunjungan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title text-center" id="exampleModalLabel">Detail Insentif</h4>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" id="download" class="btn btn-success"><i class="fa fa-download mr-2"></i>Download</button>
                <button type="button" id="close" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times mr-2"></i>Close</button>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url() . 'assets/js/' . $folder . '/_detail_penjualan.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/' . $folder . '/_detail_collection.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/' . $folder . '/_detail_jatuhtempo.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/' . $folder . '/_detail_oa_ob.js'; ?>"></script>
<script src="<?= base_url() . 'assets/js/' . $folder . '/_detail_call.js'; ?>"></script>

<script>
    $(document).ready(function() {

        var currentYear = new Date().getFullYear();
        // Calculate the minimum year (3 years prior)
        var minYear = currentYear - 3;

        $('#periode').datepicker({
            language: "id",
            locale: "id",
            autoclose: true,
            // todayHighlight: true,
            format: "yyyymm",
            // todayBtn: "linked",
            // startView: "months", // Start the view from the months
            minViewMode: "months", // Only show months
        }).on('changeDate', function() {
            const periode = $(this).val();
            const url = '<?= $folder; ?>/cform/index/' + periode;
            show(url, '#main');
        });
        // datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $periode ?>');
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        setFormatNumberTable(table);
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

    function setFormatNumberTable(table) {
        table.rows().every(function() {
            var row = $(this.node());
            let id_sales = row.find('td:eq(1)').data('idsales');
            row.find('td').each(function(index) {
                if (index > 1) {
                    // Kolom yang ingin diformat (misalnya kolom ke-2 dan ke-4)
                    let cellValue = $(this).text().trim();
                    if ([2, 4, 6, 7, 9].includes(index)) {
                        let id_scheme = $(this).data('idscheme');
                        let buttonDetail = `<a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail(${id_sales}, ${id_scheme}); return false;' title='Detail'><i class='ti-search mx-1'></i></a>`;
                        if ($.isNumeric(cellValue)) {
                            $(this).html(`${buttonDetail} ${cellValue}%`);
                        }
                    } else {
                        if ($.isNumeric(cellValue)) {
                            // Untuk kolom lainnya, biarkan tetap seperti semula
                            $(this).text(`Rp. ${formatcemua(cellValue)}`);
                        }
                    }
                }
            });
        });
    }

    function cetak(id) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $periode ?>', '#main');
    }

    function handlePenjualan() {
        var form = $("form");
        swal({
            title: "Konfirmasi Update",
            text: "Update Data Penjualan?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
            closeOnConfirm: false,
            closeOnCancel: true,
            showLoaderOnConfirm: true,
        }, async function(isConfirm) {
            if (isConfirm) {
                try {
                    let req = await fetch('<?= $folder; ?>/cform/simpanpenjualan/', {
                        method: "POST",
                        headers: {
                            // 'Accept': 'application/json',
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: form.serialize(),
                    });
                    let res = await req.json();
                    if (res.sukses === true) {
                        // default text
                        let text = "Success update penjualan";

                        swal({
                            title: "Success!",
                            text: text,
                            showConfirmButton: true,
                            type: "success",
                        }, function() {
                            show('<?= $folder; ?>/cform/index/' + $(`#periode`).val(), '#main');
                        });
                    } else {
                        swal("Maaf", "Data gagal diupdate :(", "error");
                    }
                } catch (err) {
                    console.log(err);
                }
            }
        });
    }


    function handleKunjungan() {
        $(`#modalDetaiCangcutBody`).html('');

        setTimeout(() => {
            let htmlHeader = `
                <div class="card-body">
                    <div class="font-weight-bold text-center pb-2 mb-2">Pilih Tanggal</div>
                    <div class="row mb-2">
                        <div class="col-lg-6">
                            <input class="form-control input-sm date" readonly="" type="text" placeholder="Tanggal Awal" name="dfrom" id="dfrom" value="">
                        </div>
                        <div class="col-lg-6">
                            <input class="form-control input-sm date" readonly="" type="text" placeholder="Tanggal Akhir" name="dto" id="dto" value="">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="text" id="lama_order" name="lama_order" class="form-control" oninput="angkalamaorder(this)" placeholder="Lama Order">
                        </div>
                    </div>
                </div>
            `;
            $(`#modalDetaiCangcutBody`).html(htmlHeader);

            $(`#modalDetaiCangcut`).modal('show');
            Calendar('.date', null, 0);
        }, 200);
    }

    function angkalamaorder(those) {
        those.value = those.value.replace(/[^0-9.]/g, "");

        // Pastikan hanya ada satu titik desimal
        const dotCount = those.value.split(".").length - 1;
        if (dotCount > 1) {
            const parts = those.value.split(".");
            those.value = parts[0] + "." + parts.slice(1).join("");
        }
    }

    function validasi() {
        const lamaorder = document.getElementById("lama_order").value;
        if (!lamaorder) {
            swal("Maaf:(", "lama order harus diisi!", "error");
            return;
        }

        // const input2 = '';
        dfrom = document.getElementById("dfrom").value;
        dto = document.getElementById("dto").value;

        if (dfrom == '' && dto == '') {
            swal("Maaf:(", "Tanggal awal dan akhir harus diisi", "error");
            return;
        }

        monthFrom = getMonthFromDateString(document.getElementById("dfrom").value);
        monthTo = getMonthFromDateString(document.getElementById("dto").value);
        if (monthFrom != monthTo) {
            swal("Maaf:(", "Periode tanggal awal dan akhir harus sama", "error");
            return;
        }

        $(`#modalDetaiCangcut`).modal('hide');

        // You can process the input values here
        handleSubmitKunjungan(lamaorder, dfrom, dto);
    }

    function handleSubmitKunjungan(lamaorder, dfrom, dto) {
        swal({
            title: "Konfirmasi Update",
            text: "Update Data Kunjungan?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
            closeOnConfirm: false,
            closeOnCancel: true,
            showLoaderOnConfirm: true,
        }, async function(isConfirm) {
            if (isConfirm) {
                try {
                    let req = await fetch('<?= $folder; ?>/cform/simpankunjungan/', {
                        method: "POST",
                        headers: {
                            // 'Accept': 'application/json',
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: `dfrom=${dfrom}&lamaorder=${lamaorder}&dto=${dto}`,
                    });
                    let res = await req.json();
                    if (res.sukses === true) {
                        // default text
                        let text = "Success update kunjungan";

                        swal({
                            title: "Success!",
                            text: text,
                            showConfirmButton: true,
                            type: "success",
                        }, function() {
                            show('<?= $folder; ?>/cform/index/' + $(`#periode`).val(), '#main');
                        });
                    } else {
                        swal("Sorry :(", "Data failed to save :(", "error");
                    }
                } catch (err) {
                    console.log(err);
                }
            }
        });
    }

    function handleExport() {
        $.ajax({
            type: "post",
            data: {
                periode: $("#periode").val(),
            },
            cache: false,
            url: '<?= $folder; ?>/cform/export/',
            dataType: "json",
            success: function(data) {
                var $a = $("<a>");
                $a.attr("href", data.file);
                $("body").append($a);
                $a.attr("download", data.nama_file);
                $a[0].click();
                $a.remove();
            },
        });
    }

    function show_detail(id_sales, id_scheme) {
        $('#exampleModal .modal-body').html('');
        $(`#exampleModalLabel`).text(``);
        $.ajax({
            type: "post",
            data: {
                id_sales: id_sales,
                id_scheme: id_scheme,
                periode: '<?= $periode ?>'
            },
            beforeSend: function() {
                showLoadingScreen('#exampleModal .modal-content');
            },
            url: '<?= base_url($folder . '/cform/get_detail_insentif'); ?>',
            dataType: "json",
            success: function(data) {
                removeLoadingScreen('#exampleModal .modal-content');
                switch (true) {
                    case id_scheme == '1': {
                        _detail_penjualan(data);
                        break;
                    }

                    case id_scheme == '2': {
                        _detail_collection(data);
                        break;
                    }

                    case id_scheme == '3': {
                        _detail_jatuhtempo(data);
                        break;
                    }

                    case id_scheme == '4': {
                        _detail_oa_ob(data);
                        break;
                    }

                    case id_scheme == '5': {
                        _detail_call(data);
                        break;
                    }

                    default:
                        break;
                }
            },
            error: function() {
                removeLoadingScreen('#exampleModal .modal-content');
                console.log('Error :)');
            }
        });

        // Show the modal
        $('#exampleModal').modal('show');

        // $(`#download`).on('click', function() {
        //     $.ajax({
        //         type: 'POST',
        //         dataType: 'json',
        //         url: '<?= base_url($folder . '/cform/export_kartu_stock'); ?>',
        //         data: {
        //             id_product_material_panel, d_from, d_to, i_bagian, report_type, laporan, check
        //         },
        //         beforeSend: function() {
        //             showLoadingScreen('#download', 'fs-6');
        //         },
        //         success: function(data) {
        //             removeLoadingScreen('#download');
        //             if (data.data === true) {
        //                 var $a = $("<a>");
        //                 $a.attr("href", data.file);
        //                 $("body").append($a);
        //                 $a.attr("download", data.nama_file);
        //                 $a[0].click();
        //                 $a.remove();
        //                 /* $(selectorLoading).unblock(); */
        //             } else {
        //                 alert('Maaf :(\nData export gagal ^_^ ');
        //             }
        //         },
        //         error: function(response) {
        //             removeLoadingScreen('#download');
        //             alert('Gagal :(\nGagal Export Laporan');
        //             /* $(selectorLoading).unblock(); */
        //         },
        //         complete: function(data) {
        //             removeLoadingScreen('#download');
        //             /* $(selectorLoading).unblock(); */
        //         }
        //     });
        // })
    }

    function showLoadingScreen(selector, fs = 'fs-3') {
        //include block.js for using this
        $(selector).block({
            // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
            message: `<span class="text-white ${fs} fw-bold">L o a d i n g</span>`,
            centerX: false,
            centerY: false,
            overlayCSS: {
                // backgroundColor: "#fff",
                opacity: 0.8,
                cursor: "wait",
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: "none",
            }
        });
    }

    function removeLoadingScreen(selector) {
        //include block.js for using this
        $(selector).unblock();
    }
</script>