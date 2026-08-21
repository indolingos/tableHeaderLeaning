<style>
    .table-responsive {
        max-height: 500px;
        overflow: auto;
    }

    #tabledatay thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #4f5b6b;
        color: #fff;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 28px;
        margin-bottom: 0;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #dc3545;
        transition: .3s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 4px;
        bottom: 4px;
        background-color: #fff;
        transition: .3s;
        border-radius: 50%;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .3);
    }

    input:checked+.slider {
        background-color: #28a745;
    }

    input:checked+.slider:before {
        transform: translateX(24px);
    }

    .slider:after {
        content: "OFF";
        color: #fff;
        font-size: 9px;
        font-weight: bold;
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
    }

    input:checked+.slider:after {
        content: "ON";
        left: 8px;
        right: auto;
    }
</style>
<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update_setting'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal')); ?>
<div id="pesan"></div>
<?php $i = 0;
if ($data) { ?>
    <div class="white-box" id="detail">
        <div class="col-sm-6">
            <h3 class="box-title m-b-0">Detail Chart of Account</h3>
        </div>
        <div class="col-sm-12">
            <div class="row mb-3">
                <div class="col-md-4 ml-auto">
                    <input type="text"
                        id="searchcoa"
                        class="form-control"
                        placeholder="Cari Kode CoA / Nama CoA">
                </div>
            </div>
            <div class="table-responsive">
                <table id="tabledatay" class="table color-table inverse-table table-bordered" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center">Kode CoA Ledger</th>
                            <th>Nama CoA Ledger</th>
                            <th class="text-center">Kode CoA</th>
                            <th>Nama CoA</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Bank</th>
                            <th class="text-center">Kas Besar</th>
                            <th class="text-center">Kas Kecil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        $group = "";
                        foreach ($data as $key) {
                            $i++;
                            $no++;
                            if ($group != $key->e_coa_type_name) { ?>
                                <tr>
                                    <td colspan="8" class="text-left font-weight-bold table-active"><?= $key->i_coa . " - " . $key->e_coa_type_name; ?></td>
                                </tr>
                            <?php }
                            $group = $key->e_coa_type_name;
                            ?>
                            <tr class="coa-row" data-search="<?= strtolower($key->i_coa_ledger . ' ' . $key->e_coa_ledger_name . ' ' . $key->i_coa . ' ' . $key->e_coa_name); ?>">
                                <td class="text-center"><?= $key->i_coa_ledger; ?></td>
                                <td><?= $key->e_coa_ledger_name; ?></td>
                                <td class="text-center"><?= $key->i_coa; ?>
                                    <input type="hidden" name="icoa[]" value="<?= $key->i_coa; ?>">
                                </td>
                                <td><?= $key->e_coa_name; ?></td>
                                <td class="text-center">

                                    <input type="hidden"
                                        name="fstatus[]"
                                        class="hidden-fstatus"
                                        value="<?= $key->f_status == 't' ? 't' : 'f'; ?>">

                                    <label class="switch">
                                        <input type="checkbox"
                                            class="chk-setting"
                                            data-type="fstatus"
                                            <?= $key->f_status == 't' ? 'checked' : ''; ?>>
                                        <span class="slider"></span>
                                    </label>

                                </td>
                                <td class="text-center">

                                    <input type="hidden"
                                        name="fbank[]"
                                        class="hidden-fbank"
                                        value="<?= $key->f_kas_bank == 't' ? 't' : 'f'; ?>">

                                    <label class="switch">
                                        <input type="checkbox"
                                            class="chk-setting"
                                            data-type="fbank"
                                            <?= $key->f_kas_bank == 't' ? 'checked' : ''; ?>>
                                        <span class="slider"></span>
                                    </label>

                                </td>
                                <td class="text-center">

                                    <input type="hidden"
                                        name="fkasbesar[]"
                                        class="hidden-fkasbesar"
                                        value="<?= $key->f_kas_besar == 't' ? 't' : 'f'; ?>">

                                    <label class="switch">
                                        <input type="checkbox"
                                            class="chk-setting"
                                            data-type="fkasbesar"
                                            <?= $key->f_kas_besar == 't' ? 'checked' : ''; ?>>
                                        <span class="slider"></span>
                                    </label>

                                </td>
                                <td class="text-center">

                                    <input type="hidden"
                                        name="fkaskecil[]"
                                        class="hidden-fkaskecil"
                                        value="<?= $key->f_kas_kecil == 't' ? 't' : 'f'; ?>">

                                    <label class="switch">
                                        <input type="checkbox"
                                            class="chk-setting"
                                            data-type="fkaskecil"
                                            <?= $key->f_kas_kecil == 't' ? 'checked' : ''; ?>>
                                        <span class="slider"></span>
                                    </label>

                                </td>
                            </tr>
                        <?php
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <hr>
        <div class="form-actions">
            <button type="submit" id="submit" class="btn btn-success">
                <i class="fa fa-lg fa-save mr-2"></i>Update
            </button>
            <button type="button" class="btn btn-inverse" onclick="show('<?= $folder; ?>/cform/','#main'); return false;">
                <i class="fa-lg ti-arrow-circle-left mr-2"></i>Kembali
            </button>
        </div>
    </div>
<?php } else { ?>
    <div class="white-box">
        <div class="card card-outline-danger text-center text-dark">
            <div class="card-block">
                <footer>
                    <cite title="Source Title"><b>Item Tidak Ada</b></cite>
                </footer>
            </div>
        </div>
    </div>
<?php } ?>
</form>
<script>
    $(document).ready(function() {

        // var $table = $('#tabledatay');

        // function buildTable(elm) {
        //     elm.bootstrapTable('destroy').bootstrapTable({
        //         height: 500,
        //         search: false,
        //         showColumns: true,
        //         fixedColumns: true,
        //         fixedNumber: 4
        //     });
        // }

        // buildTable($table);

        // Simpan state checkbox
        // window.checkboxState = {};

        // Simpan kondisi awal
        $('.chk-setting').each(function() {

            var row = $(this).closest('tr');
            var id = row.find('input[name="icoa[]"]').val();
            var type = $(this).data('type');
            var checked = $(this).is(':checked');

            row.find('.hidden-' + type)
                .val(checked ? 't' : 'f');
        });

        $('#searchcoa').on('keyup', function() {

            var value = $(this).val().toLowerCase();

            $('.coa-row').each(function() {

                var keyword = $(this).data('search');

                if (keyword.indexOf(value) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }

            });

        });

    });


    $(document).on('change', '.chk-setting', function() {

        var row = $(this).closest('tr');
        var id = row.find('input[name="icoa[]"]').val();
        var type = $(this).data('type');
        var checked = $(this).is(':checked');

        // update state
        // checkboxState[id + '_' + type] = checked ? 't' : 'f';

        // update hidden
        row.find('.hidden-' + type)
            .val(checked ? 't' : 'f');

        // STATUS OFF
        if (type == 'fstatus' && !checked) {

            row.find('.chk-setting').each(function() {

                var tipeLain = $(this).data('type');

                if (tipeLain != 'fstatus') {

                    $(this).prop('checked', false);

                    row.find('.hidden-' + tipeLain)
                        .val('f');

                    // checkboxState[id + '_' + tipeLain] = 'f';
                }

            });

        }

        // Jika Bank/Kas Besar/Kas Kecil berubah
        if (type != 'fstatus') {

            var aktif =
                row.find('[data-type="fbank"]').is(':checked') ||
                row.find('[data-type="fkasbesar"]').is(':checked') ||
                row.find('[data-type="fkaskecil"]').is(':checked');

            row.find('[data-type="fstatus"]')
                .prop('checked', aktif);

            row.find('.hidden-fstatus')
                .val(aktif ? 't' : 'f');

            // checkboxState[id + '_fstatus'] = aktif ? 't' : 'f';
        }

    });


    // Restore setelah search bootstrapTable
    /* $('#tabledatay').on('post-body.bs.table', function() {

        $('.chk-setting').each(function() {

            var row = $(this).closest('tr');
            var id = row.find('input[name="icoa[]"]').val();
            var type = $(this).data('type');

            var key = id + '_' + type;

            if (checkboxState[key] !== undefined) {

                var checked = checkboxState[key] === 't';

                $(this).prop('checked', checked);

                row.find('.hidden-' + type)
                    .val(checked ? 't' : 'f');
            }

        });

    }); */
</script>
