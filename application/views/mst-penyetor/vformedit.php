<style type="text/css">
    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    #button-11 .button {
        position: relative;
        top: 60%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    #button-11 .button.r,
    #button-11 .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    #button-11 .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 11 */
    #button-11 .knobs:before,
    #button-11 .knobs:after,
    #button-11 .knobs span {
        position: absolute;
        width: 54px;
        height: 28px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-11 .knobs:before {
        content: '';
        left: 0px;
        background-color: #F44336;
    }

    #button-11 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-11 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-11 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-11 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-11 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-11 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }
</style>


<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" name="id" id="id" value="<?= $data->id ?>" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Nama Penyetor</label>
                        <label class="col-md-3">Telepon Penyetor</label>
                        <label class="col-md-3">Rekening Penyetor</label>
                        <label class="col-md-3" for="f_unknown_pelanggan">Toko Belum Diketahui</label>
                        <div class="col-sm-3">
                            <input type="text" name="e_penyetor_name" id="e_penyetor_name" class="form-control input-sm" onkeyup="gede(this);" value="<?= $data->e_penyetor_name ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="n_telepon_penyetor" id="n_telepon_penyetor" class="form-control input-sm" onkeyup="angkahungkul(this);" value="<?= $data->n_telepon_penyetor ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="n_rekening_penyetor" id="n_rekening_penyetor" class="form-control input-sm" onkeyup="angkahungkul(this);" value="<?= $data->n_rekening_penyetor ?>">
                        </div>
                        <div class="col-sm-3">
                            <div class="toggle-button-cover">
                                <div class="button-cover">
                                    <div class="button b2" id="button-11">
                                        <input type="checkbox" class="checkbox" name="f_unknown_pelanggan" id="f_unknown_pelanggan" <?= ($data->f_unknown_pelanggan == 't') ? 'checked' : ''; ?>>
                                        <div class="knobs">
                                            <span>Tidak</span>
                                        </div>
                                        <div class="layer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Alamat Penyetor</label>
                        <label class="col-md-6">Kode Penyetor</label>
                        <div class="col-sm-6">
                            <textarea name="e_alamat_penyetor" id="e_alamat_penyetor" class="form-control input-sm" rows="2"><?= $data->e_alamat_penyetor ?></textarea>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="i_penyetor" id="i_penyetor" class="form-control input-sm" onkeyup="angkahungkul(this);" value="<?= $data->i_penyetor ?>" disabled>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-3">
                            <button type="submit" id="submit" onclick="return validasi();" class="btn btn-success btn-block btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="addrow" class="btn btn-info btn-block btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Item</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-11">
                <h3 class="box-title m-b-0">Detail Penyetor (Customer)</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 3%;">No</th>
                                <th style="width:auto;">Kode Customer</th>
                                <th class="" style="width: 16rem;">Area Customer</th>
                                <th class="text-center" style="width: 3%;">Act</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $index = 0;
                            foreach (@$detail as $row) { ?>
                                <tr>
                                    <td class="text-center"><span class="number_order"><?= $index + 1 ?></span></td>
                                    <td class="text-left">
                                        <select name="items[<?= $index ?>][id_customer]" id="id_customer_<?= $index ?>" class="form-control input-sm select2" readonly>
                                            <option value="<?= $row->id_customer ?>"><?= $row->e_customer_name . ' - ' . $row->i_customer ?></option>
                                        </select>
                                    </td>
                                    <td>
                                        <input name="items[<?= $index ?>][e_area]" id="e_area_<?= $index ?>" class="form-control input-sm" value="<?= $row->e_area ?>" readonly />
                                    </td>
                                    <td class="text-center">
                                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                                    </td>
                                </tr>
                            <?php $index++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


</form>

<script>
    // global variable scope halaman
    let INDEX = '<?= $index ?>';

    $(document).ready(function() {

        $(".select2").select2();

        $('#f_unknown_pelanggan').on('change', function() {
            $('#tabledatax tbody').empty();
        })

        /* $("form").submit(function(event) {
            event.preventDefault();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#submit").attr("disabled", true);
        }); */

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });

        $("#addrow").on("click", function() {
            /** custom init option */
            let optionUnknown = ``;
            if ($('#f_unknown_pelanggan').is(':checked')) {
                optionUnknown = `<option value="xx" selected>XX</option>`;
            }

            const newRow = `
                <tr>
                    <td class="text-center"><span class="number_order"></span></td>
                    <td class="text-left">
                        <select name="items[${INDEX}][id_customer]" id="id_customer_${INDEX}" class="form-control input-sm select2" required>
                            ${optionUnknown}
                        </select>
                    </td>
                    <td>
                        <input name="items[${INDEX}][e_area]" id="e_area_${INDEX}" class="form-control input-sm" value="" readonly/>
                    </td>
                    <td class="text-center">
                        <button type="button" title="Delete" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button>
                    </td>
                </tr>
            `;

            $("#tabledatax tbody").append(newRow);

            // init function
            $(`#id_customer_${INDEX}`)
                .select2({
                    placeholder: 'Cari Kode / Nama Customer',
                    allowClear: false,
                    width: "100%",
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_list_customer/'); ?>',
                        dataType: 'json',
                        type: "POST",
                        delay: 250,
                        data: function(params) {
                            var query = {
                                q: params.term,
                                f_unknown_pelanggan: $('#f_unknown_pelanggan').is(':checked') ? 't' : 'f'
                            }
                            return query;
                        },
                        processResults: function(response) {
                            return {
                                results: response,
                            };
                        },
                        cache: true
                    }
                });

            $(`#id_customer_${INDEX}`).on('select2:selecting', function(e) {
                const data = e.params.args.data;
                const userdata = data?.userdata;

                let isValid = true;
                // validasi data sudah ada
                $('#tabledatax select[id*="id_customer"]').each(function() {
                    if ($(this).val() == data.id) {
                        isValid = false;
                    }
                });

                if (!isValid) {
                    swal("Perhatian", "Nama Customer Sudah Ada!", "info");
                    return false;
                }

                console.log(userdata?.e_area);
                $(this).closest('tr').find('input[id*="e_area_"]').val(userdata?.e_area);
            })

            orderNumber()

            INDEX++;
        });

    }); /* end document ready */

    function orderNumber() {
        let number = 1;
        $('#tabledatax .number_order').each(function() {
            $(this).text(number);
            number++;
        });
    }

    $("#tabledatax").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        orderNumber();
    });

    function validasi() {
        let isValid = true;

        /* validasi header kondisi unknown pelanggan ya / tidak */
        // let isUnknownPelanggan = $('#f_unknown_pelanggan').is(':checked');
        // if (isUnknownPelanggan) {
        //     // no. telepon & rekening wajib diisi
        //     if ($('#n_telepon_penyetor').val() == '' || $('#n_rekening_penyetor').val() == '') {
        //         msgError = 'Toko Belum Diketahui:\nNo telepon penyetor & Rekening harus diisi!';
        //         isValid = false;
        //     }
        // }

        // if (!isValid) {
        //     swal('Perhatian', msgError, 'info');
        //     return false;
        // }

        let count = $('#tabledatax tbody select[id*="id_customer"]').length ?? 0;
        if (parseFloat(count) <= 0) {
            swal('Perhatian', 'Harap mengisi detail customer', 'info');
            return false;
        }

        let _id_customer = [];
        $('#tabledatax tbody select[id*="id_customer"]').each(function() {
            const t = $(this);
            if (_id_customer.includes(t.val())) {
                isValid = false;
                swal('Perhatian', 'Customer Duplikat!', 'info');
            } else {
                _id_customer.push(t.val());
            }
        })

        return isValid;
    }
</script>