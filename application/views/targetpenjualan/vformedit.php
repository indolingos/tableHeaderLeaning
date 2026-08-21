<style>
    .font-11 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 11px;
        height: 20px;
    }

    .font-12 {
        padding-left: 3px;
        padding-right: 3px;
        font-size: 12px;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<input type="hidden" name="id" value="<?= $data->id ?>" required readonly />
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-check"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/index/<?= $periode; ?>','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-sm-3">Bagian</label>
                        <label class="col-sm-3">Area</label>
                        <label class="col-sm-3">Periode</label>
                        <label class="col-sm-3">Total</label>

                        <div class="col-sm-3">
                            <input type="hidden" name="i_bagian" value="<?= $data->i_bagian ?>" required readonly>
                            <input type="text" id="e_bagian_name" name="e_bagian_name" class="form-control input-sm" required readonly value="<?= $data->e_bagian_name; ?>">
                            <?php /*
                                <select name="i_bagian" id="i_bagian" class="form-control input-sm select2" required readonly>
                                    <option value="<?= $data->i_bagian ?>" selected><?= $data->e_bagian_name ?></option>
                                </select>
                                */ ?>
                        </div>
                        <div class="col-sm-3">
                            <select name="id_area" id="id_area" class="form-control input-sm select2" required="" placeholder="Pilih Area">
                                <option value="<?= $data->id_area ?>" selected><?= $data->e_area ?></option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="periode" name="periode" class="form-control input-sm date" value="<?= date('F Y') ?>" required="" readonly>
                        </div>
                        <?php /*
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <input type="text" id="bulan" name="bulan" class="form-control input-sm" required="" value="<?= date('F', strtotime($data->e_periode . '01')) ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-1">
                                <input type="text" id="tahun" name="tahun" class="form-control input-sm" required="" value="<?= date('Y', strtotime($data->e_periode . '01')) ?>" readonly>
                            </div>
                            */ ?>
                        <div class="col-sm-3">
                            <input type="text" id="total" name="total" class="form-control input-sm text-right" value="<?= number_format($data->v_total, 0, ".", ",") ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm mr-2">
                                <i class="fa fa-save mr-2"></i>Simpan
                            </button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="addrow" class="btn btn-block btn-info btn-sm mr-2">
                                <i class="fa fa-plus mr-2"></i>Item
                            </button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm mr-2" onclick="show('<?= $folder; ?>/cform/index/<?= $periode; ?>','#main'); return false;">
                                <i class="fa fa-arrow-circle-left mr-2"></i>Kembali
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Targer Penjualan</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table font-11 success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th class="text-center" style="width: 30%;">Kota</th>
                        <th class="text-center" style="width: 30%;">Sales</th>
                        <th class="text-center" style="width: 34%;">Target</th>
                        <th class="text-center" style="width: 3%;">Act</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 0;
                    foreach ($detail as $row) { ?>
                        <tr>
                            <td style="text-align: center;">
                                <spanx><?= $index + 1 ?></spanx>
                            </td>
                            <td>
                                <select name="items[<?= $index ?>][id_city]" class="form-control input-sm select2">
                                    <option value="<?= $row->id_city ?>" selected><?= $row->i_city . " - " . $row->e_city_name ?></option>
                                </select>
                            </td>
                            <td>
                                <select name="items[<?= $index ?>][id_salesman]" class="form-control input-sm select2">
                                    <option value="<?= $row->id_salesman ?>" selected><?= $row->i_sales . " - " . $row->e_sales ?></option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="items[<?= $index ?>][v_target]" class="form-control input-sm target text-right" oninput="onlyangka(this); reformat(this); calculateTotal();" value="<?= number_format($row->v_target, 0, ".", ",") ?>" />
                            </td>
                            <td><button type="button" class="iBtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                        </tr>
                    <?php $index++;
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</form>

<script>
    function onlyangka(x) {
        x.value = x.value.replace(/[^\d.-]/g, '');
    }

    function calculateTotal() {
        let _total = 0;
        $('#tabledatax input[name*="v_target"]').each(function() {
            let _value = $(this).val().replaceAll(",", "");
            _total += parseFloat(_value);
        })
        if (isNaN(_total)) {
            _total = 0;
        }
        $('#total').val(_total.toLocaleString("en"));
    }
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });

        let dates = <?= date_closing($folder) ?>;
        $('#periode').datepicker({
            format: "MM yyyy",
            viewMode: "months",
            minViewMode: "months",
            autoclose: true,
            startDate: (dates != null) ? dates?.min_date_m_y : 0,
            // datesDisabled: holiday,
            beforeShowMonth: function(date) {
                const month = date.getMonth();
                const year = date.getFullYear();
                // Check if the current year-month is in the disabledDates array
                if (dates != null) {
                    const isDisabled = JSON.parse(dates?.date_closing)?.some(
                        (disabled) => disabled.year === year && disabled.month === month
                    );

                    if (isDisabled) {
                        return {
                            enabled: false, // Disables the date
                            classes: 'disabled-month', // Optional: Add a class for styling purposes
                            tooltip: 'This month is disabled' // Optional: Tooltip for the disabled date
                        };
                    }
                }

                return {
                    enabled: true
                };
            }
        });

        $('#tahun').datepicker({
            format: "yyyy",
            viewMode: "years",
            minViewMode: "years",
            autoclose: true
        });

        $('#id_area').select2({
            placeholder: 'Cari Berdasarkan Nama Area',
            allowClear: true,
            width: "100%",
            ajax: {
                url: '<?= base_url($folder . '/cform/getarea'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).change(function() {
            $('#tabledatax tbody tr').remove();
        });

        $('#addrow').on('click', function() {
            addRow();
        });

        $('#tabledatax').on('click', 'button.iBtnDel', function(e) {
            deleteRow(e);
        })

        $('#submit').on('click', function() {
            let isValid = true;

            if ($('#ibagian').val() == '') {
                alert('Pilih Bagian');
                isValid = false;
            }

            if ($('#total').val() == 0 || $('#total').val() == 'NaN') {
                alert('Nilai Total tidak valid');
                isValid = false;
            }

            if (isValid == false) {
                return false;
            }

            $("#addrow").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#send").attr("hidden", false);

            $('form').submit();
        })

        $('#tabledatax select[name*="id_city"]').each(function() {
            const t = $(this);
            t.select2({
                placeholder: 'Cari Berdasarkan Kota',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/getcity/'); ?>' + $('#id_area').val(),
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            t.on('select2:selecting', function(e) {
                const _city = e.params.args.data.id;
                const _salesman = $(this).closest('tr').find('select[name*="id_salesman"]').val();
                const _spanx = $(this).closest('tr').find('spanx').text();

                let isDuplicate = false;
                $('#tabledatax spanx').each(function(e) {
                    let __city = $(this).closest('tr').find('select[name*="id_city"]').val();
                    let __salesman = $(this).closest('tr').find('select[name*="id_salesman"]').val();
                    let __spanx = $(this).closest('tr').find('spanx').text();

                    if (_city == __city && _salesman == __salesman && _spanx != __spanx) {
                        isDuplicate = true;
                    }
                })

                if (isDuplicate) {
                    alert("Data sudah ada");
                    return false;
                }
            })
        })
        $('#tabledatax select[name*="id_salesman"]').each(function() {
            const t = $(this);
            t.select2({
                placeholder: 'Cari Berdasarkan Nama Sales',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/getsalesman/'); ?>' + $('#id_area').val(),
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            t.on('select2:selecting', function(e) {
                const _salesman = e.params.args.data.id;
                const _city = $(this).closest('tr').find('select[name*="id_city"]').val();
                const _spanx = $(this).closest('tr').find('spanx').text();

                let isDuplicate = false;
                $('#tabledatax spanx').each(function(e) {
                    let __city = $(this).closest('tr').find('select[name*="id_city"]').val();
                    let __salesman = $(this).closest('tr').find('select[name*="id_salesman"]').val();
                    let __spanx = $(this).closest('tr').find('spanx').text();

                    if (_city == __city && _salesman == __salesman && _spanx != __spanx) {
                        isDuplicate = true;
                    }
                })

                if (isDuplicate) {
                    alert("Data sudah ada");
                    return false;
                }
            })
        })

        var INDEX = $('#tabledatax tr spanx').length,
            CART = [];

        function getIdArea() {
            return $('#id_area').val();
        }

        function addRow() {
            const idArea = getIdArea();
            console.log(idArea);
            if (idArea == null || idArea === '') {
                alert('Pilih Area terlebih dahulu');
                return false;
            }

            let html = `<tr>
                        <td style="text-align: center;"><spanx>#</spanx></td>
                        <td><select name="items[${INDEX}][id_city]" class="form-control input-sm select2"></select></td>
                        <td><select name="items[${INDEX}][id_salesman]" class="form-control input-sm select2"></select></td>
                        <td><input type="text" name="items[${INDEX}][v_target]" class="form-control input-sm target text-right" oninput="onlyangka(this); reformat(this); calculateTotal();"/></td>
                        <td><button type="button" class="iBtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>
                    </tr>`;

            $("#tabledatax").append(html);

            /** function element */
            $(`select[name="items[${INDEX}][id_city]"`).select2({
                placeholder: 'Cari Berdasarkan Kota',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/getcity/'); ?>' + idArea,
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $(`select[name="items[${INDEX}][id_city]"`).on('select2:selecting', function(e) {
                const _city = e.params.args.data.id;
                const _salesman = $(this).closest('tr').find('select[name*="id_salesman"]').val();
                const _spanx = $(this).closest('tr').find('spanx').text();

                let isDuplicate = false;
                $('#tabledatax spanx').each(function(e) {
                    let __city = $(this).closest('tr').find('select[name*="id_city"]').val();
                    let __salesman = $(this).closest('tr').find('select[name*="id_salesman"]').val();
                    let __spanx = $(this).closest('tr').find('spanx').text();

                    if (_city == __city && _salesman == __salesman && _spanx != __spanx) {
                        isDuplicate = true;
                    }
                })

                if (isDuplicate) {
                    alert("Data sudah ada");
                    return false;
                }
            })

            $(`select[name="items[${INDEX}][id_salesman]"]`).select2({
                placeholder: 'Cari Berdasarkan Nama Sales',
                allowClear: true,
                width: "100%",
                ajax: {
                    url: '<?= base_url($folder . '/cform/getsalesman/'); ?>' + idArea,
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $(`select[name="items[${INDEX}][id_salesman]"]`).on('select2:selecting', function(e) {
                const _salesman = e.params.args.data.id;
                const _city = $(this).closest('tr').find('select[name*="id_city"]').val();
                const _spanx = $(this).closest('tr').find('spanx').text();

                let isDuplicate = false;
                $('#tabledatax spanx').each(function(e) {
                    let __city = $(this).closest('tr').find('select[name*="id_city"]').val();
                    let __salesman = $(this).closest('tr').find('select[name*="id_salesman"]').val();
                    let __spanx = $(this).closest('tr').find('spanx').text();

                    if (_city == __city && _salesman == __salesman && _spanx != __spanx) {
                        isDuplicate = true;
                    }
                })

                if (isDuplicate) {
                    alert("Data sudah ada");
                    return false;
                }
            });

            $(`input[name="items[${INDEX}][v_target]"]`)
                .on('focus', function() {
                    if ($(this).val() == 0) {
                        $(this).val('');
                    }
                })
                .on('blur', function() {
                    if ($(this).val() == '') {
                        ($(this).val('0'))
                    }
                })


            INDEX++;
            reNumber();
        };

        const deleteRow = function(e) {
            const _row = $(e.target).closest('tr');
            _row.remove();
            reNumber();
        }

        const reNumber = function(e) {
            let n = 1;
            $('#tabledatax spanx').each(function() {
                $(this).text(n);
                n++;
            });
        }
    });
</script>