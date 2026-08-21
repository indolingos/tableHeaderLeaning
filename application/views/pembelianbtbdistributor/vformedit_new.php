<?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update_new'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i>&nbsp;&nbsp;<?= $title_list; ?></a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-4">Bagian Pembuat</label>
                        <label class="col-md-4">Nomor BTB</label>
                        <label class="col-md-4">Tanggal BTB</label>
                        <!-- <label class="col-md-3">Gudang Penerima</label> -->
                        <div class="col-sm-4">
                            <?php $e_bagian_name = ''; ?>
                            <input type="hidden" name="igudangold" name="igudangold" value="<?= $data->bagian_pembuat; ?>">
                            <select name="igudang" id="igudang" class="form-control d-none" required="">
                                <?php if ($bagian) {
                                    foreach ($bagian as $row) : ?>
                                        <option value="<?= $row->i_bagian; ?>" <?php if ($data->bagian_pembuat == $row->i_bagian) {
                                                                                    $e_bagian_name = $row->e_bagian_name;
                                                                                ?> selected <?php
                                                                                } ?>>
                                            <?= $row->e_bagian_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                            <input type="text" class="form-control input-sm" value="<?= $e_bagian_name ?>" readonly>
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="hidden" name="id" id="id" value="<?= $data->id; ?>">
                                <input type="hidden" name="ibtbold" id="ibtbold" value="<?= $data->i_btb; ?>">
                                <input type="text" name="ibtb" id="ibtb" readonly="" autocomplete="off" onkeyup="gede(this);" placeholder="<?= $number; ?>" maxlength="17" class="form-control input-sm" value="<?= $data->i_btb; ?>" aria-label="Text input with dropdown button">
                            </div>
                            <span class="notekode">Format : (<?= $number; ?>)</span><br>
                            <span class="notekode" id="ada" hidden="true"><b> * No. Sudah Ada!</b></span>
                        </div>
                        <div class="col-sm-4">
                            <input id="dbtb" name="dbtb" class="form-control input-sm date" value="<?= $data->d_btb; ?>" readonly>
                        </div>
                        <div class="col-sm-3" hidden="true">
                            <input type="hidden" name="xbagian" id="xbagian" value="<?= $data->i_bagian; ?>">
                            <select class="form-control select2" id="ibagian" name="ibagian">
                                <option value="<?= $data->i_bagian; ?>"><?= $data->e_bagian_name; ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Supplier</label>
                        <label class="col-md-3">SJ Supplier</label>
                        <label class="col-md-2">Tanggal SJ</label>
                        <label class="col-md-2">Nomor OP</label>
                        <label class="col-md-2">Tanggal OP</label>
                        <div class="col-sm-3">
                            <input type="text" id="esupplier" name="esupplier" class="form-control input-sm" required="" value="<?= $data->e_supplier_name; ?>" readonly>
                            <input type="hidden" id="isupplier" name="isupplier" class="form-control input-sm" required="" value="<?= $data->i_supplier; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="isj" name="isj" class="form-control input-sm" onkeyup="gede(this);" required="" value="<?= $data->i_sj_supplier; ?>" maxlength="30">
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dsj" name="dsj" class="form-control input-sm date" required="" value="<?= $data->d_sj; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="iop" name="iop" class="form-control input-sm" required="" value="<?= $data->i_op; ?>" readonly>
                            <input type="hidden" id="idop" name="idop" class="form-control input-sm" required="" value="<?= $data->id_op; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dop" name="dop" class="form-control input-sm" required="" value="<?= $data->d_op; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-8">Keterangan</label>
                        <label class="col-md-2">Nomor PP</label>
                        <label class="col-md-2">Tanggal PP</label>
                        <div class="col-sm-8">
                            <textarea class="form-control input-sm" name="remark" placeholder="Isi keterangan jika ada!"><?= $data->e_remark; ?></textarea>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="ipp" name="ipp" class="form-control input-sm" required="" value="<?= $data->i_pp; ?>" readonly>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" id="dpp" name="dpp" class="form-control input-sm" required="" value="<?= $data->d_pp; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if ($data->i_status == '1' || $data->i_status == '3' || $data->i_status == '7') { ?>
                                <button type="button" id="submit" onclick="cek_validasi();" class="btn btn-success btn-rounded btn-sm"><i class="fa fa-save"></i>&nbsp;&nbsp;Update</button>&nbsp;
                            <?php } ?>
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"><i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>&nbsp;
                            <?php if ($data->i_status == '1') { ?>
                                <button type="button" id="send" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-paper-plane-o"></i>&nbsp;&nbsp;Send</button>&nbsp;
                                <button type="button" id="hapus" class="btn btn-danger btn-rounded btn-sm"><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</button>&nbsp;
                            <?php } elseif ($data->i_status == '2') { ?>
                                <button type="button" id="cancel" class="btn btn-primary btn-rounded btn-sm"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Cancel</button>&nbsp;
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="white-box" id="detail">
    <div class="col-sm-5">
        <h3 class="box-title m-b-0">Detail Barang</h3>
    </div>
    <div class="col-sm-12">
        <div class="table-responsive">
            <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 3%;">No</th>
                        <th style="width: 7%;">Kode</th>
                        <th style="width: 20%;">Nama Barang</th>
                        <th class="text-right" style="width: 7%;">Jml OP</th>
                        <th class="text-right" style="width: 7%;">Masuk</th>
                        <th class="text-right" style="width: 7%;">Toleransi</th>
                        <th class="text-right" style="width: 10%;">Total<br />(Masuk +<br />Toleransi)</th>
                        <th style="width: 10%;">Satuan</th>
                        <th style="width: 5%;">Tambah <br> Barcode</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    if ($detail) {
                        foreach ($detail as $row) {
                            $i++; ?>
                            <tr>
                                <td class="text-center">
                                    <spanx id="snum<?= $i; ?>"><?= $i; ?></spanx>
                                </td>
                                <td>
                                    <input readonly="" type="hidden" name="idpp[]" id="idpp<?= $i; ?>" class="form-control input-sm" value="<?= $row->id_pp; ?>">
                                    <input readonly="" type="hidden" name="xgudang[]" id="igudang<?= $i; ?>" class="form-control input-sm" value="<?= $row->e_bagian_name; ?>">
                                    <input readonly="" type="text" name="imaterial[]" id="imaterial<?= $i; ?>" class="form-control input-sm" value="<?= $row->i_material; ?>">
                                </td>
                                <td>
                                    <input readonly="" type="text" name="ematerial[]" id="ematerial<?= $i; ?>" class="form-control input-sm" value="<?= htmlentities($row->e_material_name); ?>">
                                </td>
                                <td hidden="true">
                                    <input type="text" id="nquantityeks<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="nquantityeks[]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity_eks; ?>" onkeyup="angkahungkul(this);">
                                </td>
                                <td hidden="true">
                                    <select id="isatuaneks<?= $i; ?>" name="isatuaneks[]" class="form-control select2" data-placeholder="Pilih Satuan Sup">
                                        <option value="">Pilih Satuan</option>
                                        <?php if ($satuan) {
                                            foreach ($satuan as $key) { ?>
                                                <option value="<?= $key->i_satuan_code; ?>" <?php if ($key->i_satuan_code == $row->i_satuan_code_eks) { ?> selected <?php } ?>><?= $key->e_satuan_name; ?></option>
                                        <?php }
                                        } ?>
                                    </select>
                                </td>

                                <td>
                                    <input type="text" id="op<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="op[]" value="<?= $row->qty_op; ?>" readonly>
                                </td>

                                <td>
                                    <input type="hidden" value="<?= $row->v_price; ?>" id="hrgop<?= $i; ?>" name="hrgop[]" />
                                    <input type="hidden" value="<?= $row->n_sisa; ?>" id="nsisa<?= $i; ?>" name="nsisa[]" />
                                    <input type="text" id="nquantity<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="nquantity[]" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'){this.value='';}" value="<?= $row->n_quantity; ?>" onkeyup="angkahungkul(this); ceksisa(<?= $i; ?>); hitungToleransi(<?= $i ?>)" <?= $row->f_barcode_roll == 't' ? 'readonly' : '' ?>>
                                </td>

                                <td>
                                    <input type="text" id="toleransi<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="toleransi[]" value="<?= $row->toleransi; ?>" onblur="if(this.value==''){this.value='0';}" onfocus="if(this.value=='0'||this.value=='0.00'){this.value='';}" onkeyup="angkahungkul(this); hitungToleransi(<?= $i ?>)" <?= $row->f_barcode_roll == 't' ? 'readonly' : '' ?>>
                                </td>
                                <td>
                                    <input type="text" id="total<?= $i; ?>" class="form-control text-right input-sm" autocomplete="off" name="total[]" value="<?= $row->n_quantity + $row->toleransi ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" value="<?= $row->e_satuan_name; ?>" readonly id="e_satuan_btb<?= $i; ?>" class="form-control input-sm" name="e_satuan_btb[]">
                                    <input type="hidden" value="<?= $row->i_satuan_code; ?>" id="i_satuan_btb<?= $i; ?>" name="i_satuan_btb[]" />
                                    <input type="hidden" value="<?= $row->e_operator; ?>" id="eoperator<?= $i; ?>" name="eoperator[]" />
                                    <input type="hidden" value="<?= $row->n_faktor; ?>" id="nfaktor<?= $i; ?>" name="nfaktor[]" />
                                    <input type="hidden" value="<?= $row->i_satuan_produksi; ?>" id="i_satuan_produksi<?= $i; ?>" name="i_satuan_produksi[]" />
                                    <input type="hidden" value="<?= $row->e_satuan_produksi; ?>" id="e_satuan_produksi<?= $i; ?>" name="e_satuan_produksi[]" />
                                </td>
                                <td>
                                    <input type="hidden" value="<?= $row->f_barcode_roll; ?>" id="cek_barcode<?= $i; ?>" readonly>
                                    <?php if ($row->f_barcode_roll == 't') { ?>
                                        <a href="#" class="btn-generate btn btn-info p-2" data-row-i_material="<?= $row->i_material ?>">
                                            <i class="ti-layout-grid2"> Barcode</i>
                                        </a>
                                    <?php } ?>
                                </td>
                                <td>
                                    <input type="text" value="<?= $row->e_remark; ?>" id="e_note<?= $i; ?>" class="form-control input-sm" name="e_note[]">
                                </td>
                            </tr>
                    <?php }
                    } ?>
                    <input type="hidden" name="jml" id="jml" value="<?= $i; ?>">
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="modalGenerateBarcode" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="text-align:center;"><b>Generate Barcode</b></h4>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Jumlah per Satuan Barcode</label>
                        <div class="row">
                            <div class="col-md-4">
                                <input class="form-control input-sm" id="jumlah_baris" placeholder="Jml Baris">
                            </div>
                            <div class="col-md-8">
                                <select class="form-control input-sm" id="i_satuan_barcode_modal"></select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>Jumlah Qty BTB</label>
                        <input class="form-control input-sm" id="qty_btb_modal" placeholder="Qty BTB">
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-success btn-block btn-sm submit-bantuan-modal">Submit</button>
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-primary btn-block btn-sm btn-generate-all">Generate Semua</button>
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-block btn-sm btn-delete-all">Hapus Semua</button>
                    </div>
                </div>

                <table id="tableGenerate" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Satuan Per 1 Barcode</th>
                            <th width="13%">QTY<br>BTB</th>
                            <th width="13%">Satuan<br>BTB</th>
                            <th width="13%">QTY<br>Produksi</th>
                            <th width="13%">Satuan<br>Produksi</th>
                            <th width="10%">Action</th>
                            <th width="15%">Kode Barcode</th>
                            <th width="5%">
                                <button type="button" class="btn btn-circle btn-success"><i class="fa fa-plus-circle" id="addrow"></i></button>
                            </th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-right" style="font-weight: bold;">Total : </td>
                            <td colspan="7" class="text-left" style="font-weight: bold;" id="hitungtotal">0</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-right" style="font-weight: bold;">Sisa : </td>
                            <td colspan="7" class="text-left" style="font-weight: bold;" id="hitungsisa">0</td>
                        </tr>
                    </tfoot>
                </table>
                <input type="hidden" name="jml_barcode" id="jml_barcode" value="0">
                <input type="hidden" id="modal_i_material" value="">

                <input type="hidden" id="modal_i_satuan_btb" value="">
                <input type="hidden" id="modal_e_satuan_btb" value="">

                <input type="hidden" id="modal_i_satuan_produksi" value="">
                <input type="hidden" id="modal_e_satuan_produksi" value="">
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" class="btn btn-info btn-sm close-modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });

        fixedtable($('.table'));
        // showCalendar('#dbtb', 0, null, <?= date_closing($folder) ?>);
        setTimeout(async () => {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            CalendarMaxDate('.date', 0, null, maxDateTransaksi, true);
        }, 500);

        $(`#ibagian, #iarea`).on('change', async function() {
            const maxDateTransaksi = await getMaxDateTransaksi('<?= $this->i_menu ?>', '<?= $folder ?>', $(`#ibagian`)?.val(), $(`#iarea`)?.val());
            CalendarMaxDate('.date', 0, null, maxDateTransaksi, false);
        });

        $('#dsj').datepicker({
            autoclose: true,
            todayHighlight: true,
            format: "dd-mm-yyyy",
            todayBtn: "linked",
            daysOfWeekDisabled: [0],
            startDate: document.getElementById('dop').value,
        });

        $('#ibagian').select2({
            placeholder: 'Pilih Gudang',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#xbagian').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data,
                    };
                },
                cache: false
            }
        });

    });

    $("#ibtb").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
                'ibagian': $('#igudang').val(),
            },
            url: '<?= base_url($folder . '/cform/cekkode'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1 && ($('#ibtb').val() != $('#ibtbold').val())) {
                    $("#ada").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $("#ada").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    function number() {
        $.ajax({
            type: "post",
            data: {
                'tgl': $('#dbtb').val(),
                'ibagian': $('#igudang').val(),
            },
            url: '<?= base_url($folder . '/cform/number'); ?>',
            dataType: "json",
            success: function(data) {
                $('#ibtb').val(data);
            },
            error: function() {
                swal('Error :)');
            }
        });
    }

    $('#igudang, #dbtb').change(function(event) {
        number();
    });

    $('#send').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '2', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#cancel').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '1', '<?= $dfrom . "','" . $dto; ?>');
    });

    $('#hapus').click(function(event) {
        statuschange('<?= $folder; ?>', $('#id').val(), '5', '<?= $dfrom . "','" . $dto; ?>');
    });

    function cek_validasi() {
        let jumlahBaris = parseInt($("#jml").val());
        let valid = true;
        let pesanError = "";


        for (let i = 1; i <= jumlahBaris; i++) {
            let nquantity = $("#nquantity" + i).val();
            let cek_barcode = $("#cek_barcode" + i).val();

            // cek kuantitas masuknya udh di isi atau belum, jika udah cek barcodenya udah di isi apa belum
            if (nquantity > 0 && cek_barcode == 't') {
                let i_material = $("#imaterial" + i).val();

                // ambil data barcode material
                let dataBarcode = dataBarcodeMaterialModal[i_material];

                // kalo barcode udah di isi cek 
                if (dataBarcode && dataBarcode.length > 0) {

                    // cek apakah semua baris sudah punya kode barcode
                    let cekBarcode = dataBarcode.some(row => !row.kode_barcode);

                    // jika masih ada yang kosong maka valid false atau tidak dapat di simpan
                    if (cekBarcode) {
                        valid = false;
                        pesanError = "Material " + i_material + " masih ada barcode yang belum digenerate!";
                        break;
                    }

                    let sourceRow = $("#tabledatax").find(`input[name='imaterial[]'][value='${i_material}']`).closest("tr");

                    // jika masih ada sisa maka valid false atu tidak dapat disimpan
                    let totalMasuk = parseInt(sourceRow.find('[id^="total"]').val()) || 0;
                    let jumlahIsi = dataBarcode.reduce((acc, r) => acc + (parseInt(r.qty_btb) || 0), 0);
                    let sisa = parseInt(totalMasuk) - jumlahIsi;

                    console.log(sisa);
                    if (sisa > 0) {
                        valid = false;
                        pesanError = "Material " + i_material + " masih ada sisa kuantitas " + sisa + ", tidak bisa disimpan!";
                        break;
                    }
                } else {
                    valid = false;
                    pesanError = "Material " + i_material + " Belum Memiliki Barcode";
                    break;
                }
            }
        }

        if (!valid) {
            swal("Maaf :(", pesanError, "error");
            return false;
        } else {
            $("form").submit();
            $("input").attr("disabled", true);
            $("select").attr("disabled", true);
            $("#addrow").attr("disabled", true);
            $("#submit").attr("disabled", true);
            $("#send").attr("hidden", false);
        }
    }

    function ceksisa(i) {
        if (parseFloat($('#nquantity' + i).val()) > parseFloat($('#nsisa' + i).val())) {
            swal('Jml tidak boleh lebih dari sisa op = ' + $('#nsisa' + i).val());
            $('#nquantity' + i).val($('#nsisa' + i).val());
            return false;
        }
    }

    function hitungToleransi(i) {
        let nMasuk = $('#nquantity' + i).val();
        let nToleransi = $('#toleransi' + i).val();
        let nTotal = parseFloat(nMasuk) + parseFloat(nToleransi);
        if (isNaN(nTotal)) {
            nTotal = 0;
        }

        $('#total' + i).val(nTotal);
    }

    var dataBarcodeMaterialModal = {};
    $('.btn-generate').click(function() {

        // VALIDASI KOLOM HEADER HANYA I SJ, KARENA YANG LAIN SUDAH OTOMATIS TERISI KETIKA MASUK HALAMAN
        // DAN KETERANGAN ATAU E_REMARK TIDAK WAJIB DI ISI
        var isj = $("#isj").val();
        if (isj == '') {
            swal("Maaf :(", "Lengkapi Form Header Terlebih Dahulu.", "error");
            return false;
        }

        // MENDAPATKAN ID BARIS YANG DI KLIK
        var barisItem = $(this).closest('tr');
        var total = barisItem.find('[name="total[]"]').val();
        var eoperator = barisItem.find('[name="eoperator[]"]').val();
        var nfaktor = barisItem.find('[name="nfaktor[]"]').val();

        if (total == 0 || total == '0') {
            swal("Maaf :(", "Total Masuk dan Toleransi Harus Memiliki Nilai.", "error");
            return false;
        }

        // AMBIL VALUE HIDDEN DAN SET KE MODAL BUAT DEFAULT
        var i_satuan_btb = barisItem.find('[name="i_satuan_btb[]"]').val();
        $('#modal_i_satuan_btb').val(i_satuan_btb);

        var e_satuan_btb = barisItem.find('[name="e_satuan_btb[]"]').val();
        $('#modal_e_satuan_btb').val(e_satuan_btb);

        var i_satuan_produksi = barisItem.find('[name="i_satuan_produksi[]"]').val();
        $('#modal_i_satuan_produksi').val(i_satuan_produksi);

        var e_satuan_produksi = barisItem.find('[name="e_satuan_produksi[]"]').val();
        $('#modal_e_satuan_produksi').val(e_satuan_produksi);
        // END AMBIL VALUE HIDDEN DAN SET KE MODAL BUAT DEFAULT

        var i_material = $(this).data('row-i_material');
        $('#modal_i_material').val(i_material);

        // SELECT2 PILIH SATUAN DI ALAT BANTU MODAL
        $(`#i_satuan_barcode_modal`).select2({
            placeholder: 'Pilih Satuan',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_satuan'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });

        // KOSONGKAN TABLE MODAL
        $('#tableGenerate tbody').empty();

        // KALAU MATERIAL INI SUDAH PUNYA DATA → RENDER ULANG DIMODAL
        if (dataBarcodeMaterialModal[i_material]) {
            renderBarcodeRows(i_material);
        } else {
            hitungtotal();
            dataBarcodeMaterialModal[i_material] = [];
        }

        $('#modalGenerateBarcode').modal('show');
    });

    function renderBarcodeRows(i_material) {
        let dataRows = dataBarcodeMaterialModal[i_material];
        $('#jml_barcode').val(dataRows.length);

        let i = 0;
        dataRows.forEach((row, idx) => {
            let no = idx + 1;
            let newRow = $('<tr id="tr' + no + '">');

            i++;

            var cols = "";
            cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
            cols += `<td>
                        <select class="form-control input-sm" id="i_satuan_barcode${i}" name="i_satuan_barcode${i}">
                            ${row.i_satuan_barcode ? `<option value="${row.i_satuan_barcode}" selected>${row.i_satuan_text||row.i_satuan_barcode}</option>` : ''}
                        </select>
                    </td>`;
            cols += `<td><input class="form-control input-sm" type="text" id="qty_btb_barcode${i}" value="${row.qty_btb || ''}" ${row.kode_barcode ? 'readonly' : ''}></td>`;
            cols += `<td>
                        <input class="form-control input-sm" type="text" id="e_satuan_btb_barcode${i}" value="${row.e_satuan_btb_barcode || ''}" readonly>
                        <input class="form-control input-sm" type="hidden" id="i_satuan_btb_barcode${i}" value="${row.i_satuan_btb_barcode || ''}" readonly>
                    </td>`;
            cols += `<td><input class="form-control input-sm" type="text" id="qty_produksi_barcode${i}" value="${round(row.qty_produksi,3) || ''}" readonly></td>`;
            cols += `<td>
                        <input class="form-control input-sm" type="text" id="e_satuan_produksi_barcode${i}" value="${row.e_satuan_produksi_barcode || ''}" readonly>
                        <input class="form-control input-sm" type="hidden" id="i_satuan_produksi_barcode${i}" value="${row.i_satuan_produksi_barcode || ''}" readonly>
                    </td>`;
            cols += `<td><button type="button" class="btn btn-info btn-block btn-sm btn-generate-barcode" ${row.kode_barcode ? 'disabled' : ''}>Generate</button></td>`;
            cols += `<td><input class="form-control input-sm" type="text" id="kode_barcode${i}" value="${row.kode_barcode || ''}" readonly></td>`;
            cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tableGenerate").append(newRow);

            initselect2modal(no);

            hitungtotal();

            newRow.find(".ibtnDel").click(function() {
                let row = $(this).closest("tr");
                let kode_barcode = row.find('[id^="kode_barcode"]').val();

                // JIKA MEMILIKI BARCODE MAKA HAPUS JUGA BARCODE NYA DI DATABASE
                if (kode_barcode) {
                    swal({
                        title: "Apakah Anda yakin?",
                        text: "Barcode " + kode_barcode + " akan dihapus dari database, dan akan digunakan oleh barcode selanjutnya!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Ya, hapus!",
                        cancelButtonText: "Batal",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            url: "<?= base_url($folder . '/cform/deletebarcode'); ?>",
                            type: "POST",
                            dataType: "json",
                            data: {
                                kode_barcode: kode_barcode
                            },
                            success: function(res) {
                                if (res.success) {
                                    swal("Terhapus!", "Barcode berhasil dihapus.", "success");
                                    row.remove();
                                    del();
                                } else {
                                    swal("Gagal :(", "Barcode tidak bisa dihapus.", "error");
                                }
                            },
                            error: function() {
                                swal("Error", "Terjadi kesalahan koneksi ke server.", "error");
                            }
                        });
                    });
                } else {
                    row.remove();
                    del();
                }
            });
        });
    }

    var x = $('#jml_barcode').val();
    $("#addrow").on("click", function() {
        let i_satuan_btb_barcode = $('#modal_i_satuan_btb').val();
        let e_satuan_btb_barcode = $('#modal_e_satuan_btb').val();

        let i_satuan_produksi_barcode = $('#modal_i_satuan_produksi').val();
        let e_satuan_produksi_barcode = $('#modal_e_satuan_produksi').val();

        let no = $('#tableGenerate tbody tr').length + 1;
        let newRow = $('<tr id="tr' + no + '">');

        let i = $("#tableGenerate tbody tr").length;
        i++;

        var cols = "";
        cols += `<td class="text-center"><spanx id="snum${i}">${no}</spanx></td>`;
        cols += `<td>
                    <select class="form-control input-sm" id="i_satuan_barcode${i}" name="i_satuan_barcode${i}">
                    </select>
                </td>`;
        cols += `<td><input class="form-control input-sm" type="text" id="qty_btb_barcode${i}" value="" oninput="this.value = this.value.replace(/[^0-9\-]/g, '');"></td>`;
        cols += `<td>
                    <input class="form-control input-sm" type="text" id="e_satuan_btb_barcode${i}" value="${e_satuan_btb_barcode}" readonly>
                    <input class="form-control input-sm" type="hidden" id="i_satuan_btb_barcode${i}" value="${i_satuan_btb_barcode}" readonly>
                </td>`;
        cols += `<td><input class="form-control input-sm" type="text" id="qty_produksi_barcode${i}" value="" readonly></td>`;
        cols += `<td>
                    <input class="form-control input-sm" type="text" id="e_satuan_produksi_barcode${i}" value="${e_satuan_produksi_barcode}" readonly>
                    <input class="form-control input-sm" hidden="text" id="i_satuan_produksi_barcode${i}" value="${i_satuan_produksi_barcode}" readonly>
                </td>`;
        cols += `<td><button type="button" class="btn btn-info btn-block btn-sm btn-generate-barcode">Generate</button></td>`;
        cols += `<td><input class="form-control input-sm" type="text" id="kode_barcode${i}" value="" readonly></td>`;
        cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

        newRow.append(cols);
        $("#tableGenerate").append(newRow);

        initselect2modal(i);

        // hapus row
        newRow.find(".ibtnDel").click(function() {
            let row = $(this).closest("tr");
            let kode_barcode = row.find('[id^="kode_barcode"]').val();

            // JIKA MEMILIKI BARCODE MAKA HAPUS JUGA BARCODE NYA DI DATABASE
            if (kode_barcode) {
                swal({
                    title: "Apakah Anda yakin?",
                    text: "Barcode " + kode_barcode + " akan dihapus dari database, dan akan digunakan oleh barcode selanjutnya!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal",
                    closeOnConfirm: false
                }, function() {
                    $.ajax({
                        url: "<?= base_url($folder . '/cform/deletebarcode'); ?>",
                        type: "POST",
                        dataType: "json",
                        data: {
                            kode_barcode: kode_barcode
                        },
                        success: function(res) {
                            if (res.success) {
                                swal("Terhapus!", "Barcode berhasil dihapus.", "success");
                                row.remove();
                                del();
                            } else {
                                swal("Gagal :(", "Barcode tidak bisa dihapus.", "error");
                            }
                        },
                        error: function() {
                            swal("Error", "Terjadi kesalahan koneksi ke server.", "error");
                        }
                    });
                });
            } else {
                row.remove();
                del();
            }
        });
    });

    $('#modalGenerateBarcode').on('hide.bs.modal', function() {
        var i_material = $('#modal_i_material').val();
        var rows = [];

        $('#tableGenerate tbody tr').each(function() {
            let row = {
                i_satuan_barcode: $(this).find('[id^="i_satuan_barcode"]').val(),
                i_satuan_text: $(this).find('[id^="i_satuan_barcode"] option:selected').text(),
                qty_btb: $(this).find('[id^="qty_btb_barcode"]').val(),
                i_satuan_btb_barcode: $(this).find('[id^="i_satuan_btb_barcode"]').val(),
                e_satuan_btb_barcode: $(this).find('[id^="e_satuan_btb_barcode"]').val(),
                qty_produksi: $(this).find('[id^="qty_produksi_barcode"]').val(),
                i_satuan_produksi_barcode: $(this).find('[id^="i_satuan_produksi_barcode"]').val(),
                e_satuan_produksi_barcode: $(this).find('[id^="e_satuan_produksi_barcode"]').val(),
                kode_barcode: $(this).find('[id^="kode_barcode"]').val()
            };

            rows.push(row);
        });

        dataBarcodeMaterialModal[i_material] = rows;

        let barisItem = $(`.btn-generate[data-row-i_material="${i_material}"]`).closest('tr');
        if (dataBarcodeMaterialModal[i_material].length > 0) {
            barisItem.find('[name="toleransi[]"]').prop("readonly", true);
            barisItem.find('[name="nquantity[]"]').prop("readonly", true);
        } else {
            barisItem.find('[name="toleransi[]"]').prop("readonly", false);
            barisItem.find('[name="nquantity[]"]').prop("readonly", false);
        }
        hitungtotal();

        // Clear Filter Bantuan Modal
        $("#i_satuan_barcode_modal").val(null);
        $("#qty_btb_modal").val(null);
        $("#jumlah_baris").val(null);
    });


    function initselect2modal(x) {
        $(`#i_satuan_barcode${x}`).select2({
            placeholder: 'Pilih Satuan',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_satuan'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });
    }

    // validasi qty barcode tidak dapat melebihi total
    $(document).on('input', '[id^="qty_btb_barcode"]', function() {
        let row = $(this).closest('tr');

        let i_material = $('#modal_i_material').val(); // material yg sedang di-generate

        // cari row asal di tabledatax sesuai i_material
        let sourceRow = $("#tabledatax").find(`input[name='imaterial[]'][value='${i_material}']`).closest("tr");

        let total = parseFloat(sourceRow.find('[id^="total"]').val()) || 0;
        let eoperator = sourceRow.find('[id^="eoperator"]').val();
        let nfaktor = parseFloat(sourceRow.find('[id^="nfaktor"]').val());

        let sum = 0;
        // hitung jumlah semua baris qty btb barcode
        $('#tableGenerate tbody tr').each(function() {
            let val = parseInt($(this).find('[id^="qty_btb_barcode"]').val()) || 0;
            sum += val;
        });

        // kalau jumlah qty btb barcode lebih besar dari total kosongkan form input terakhir
        if (sum > total) {
            swal("Maaf :(", "Jumlah Kuantitas Melebihi Total Masuk + Toleransi.", "error");
            $(this).val(''); // kosongkan input terakhir
            row.find('[id^="qty_produksi_barcode"]').val(''); // kosongkan input terakhir
            hitungtotal();
            return false;
        }

        // hitung qty produksi
        let qty_btb = $(this).val();
        let qty_produksi = 0;

        if (eoperator == '/') {
            qty_produksi = qty_btb * nfaktor;
        } else {
            qty_produksi = qty_btb / nfaktor;
        }
        row.find('[id^="qty_produksi_barcode"]').val(round(qty_produksi, 3));
        // end hitung qty produksi

        hitungtotal();
    });

    // tombol Generate di baris modal untuk menyimpan data ke tabel barcode dan mendapatkan konversi barcode
    $(document).on('click', '.btn-generate-barcode', function() {
        console.log('in');
        let row = $(this).closest('tr');
        let i_material = $('#modal_i_material').val();

        // data header
        var id_btb = $("#id").val();
        var ibtb = $("#ibtb").val();
        var dbtb = $("#dbtb").val();
        var isj = $("#isj").val();
        var dsj = $("#dsj").val();
        var isupplier = $("#isupplier").val();
        var esupplier = $("#esupplier").val();
        var ibagian = $("#ibagian").val();
        var igudang = $("#igudang").val();
        var remark = $("textarea[name='remark']").val();

        // ambil data dari baris modal yang di klik generatenya
        let dataRow = {
            i_material: i_material,
            i_satuan_barcode: row.find('[id^="i_satuan_barcode"]').val(),
            qty_btb: row.find('[id^="qty_btb_barcode"]').val(),
            i_satuan_btb_barcode: row.find('[id^="i_satuan_btb_barcode"]').val(),
            e_satuan_btb_barcode: row.find('[id^="e_satuan_btb_barcode"]').val(),
            qty_produksi: row.find('[id^="qty_produksi_barcode"]').val(),
            i_satuan_produksi_barcode: row.find('[id^="i_satuan_produksi_barcode"]').val(),
            e_satuan_produksi_barcode: row.find('[id^="e_satuan_produksi_barcode"]').val()
        };

        if (dataRow.i_satuan_barcode == null) {
            swal("Maaf :(", "Satuan Barcode Harus Dipilih.", "error");
            return false;
        }

        // cek minimal isi qty
        if (!dataRow.qty_btb || dataRow.qty_btb == 0) {
            swal("Maaf :(", "Kuantitas BTB Harus Diisi.", "error");
            return false;
        }

        var dataToSend = {
            header: {
                id_btb: id_btb,
                ibtb: ibtb,
                dbtb: dbtb,
                isj: isj,
                dsj: dsj,
                isupplier: isupplier,
                esupplier: esupplier,
                igudang: igudang,
                remark: remark
            },
            detail: dataRow
        };

        swal({
            title: "Apakah Anda yakin?",
            text: "Generate Barcode Akan Menyimpan Dokumen Ini Sebagai Draft.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Genarate Barcode!",
            cancelButtonText: "Batal",
            closeOnConfirm: false
        }, function() {
            $.ajax({
                url: "<?= base_url($folder . '/cform/generatebarcode'); ?>",
                type: "POST",
                dataType: "json",
                data: dataToSend,
                success: function(res) {
                    if (res.success) {
                        row.find('[id^="kode_barcode"]').val(res.kode_barcode);
                        $('#id').val(res.id_btb);

                        row.find('.btn-generate-barcode').attr('disabled', true);
                        row.find('[id^="qty_btb_barcode"]').attr('disabled', true);
                        swal("Berhasil!", "Barcode berhasil dibuat: " + res.kode_barcode, "success");
                    } else {
                        swal("Maaf :(", "Gagal generate barcode. " + res.kode_barcode, "error");
                    }
                },
                error: function() {
                    console.log("Terjadi kesalahan koneksi ke server.");
                }
            });
        });
    });

    function del() {
        $('#tableGenerate tbody tr').each(function(index) {
            $(this).find('spanx').text(index + 1);
        });
        hitungtotal();
    }

    function hitungtotal() {
        let sum = 0;
        $('#tableGenerate tbody tr').each(function() {
            let val = parseInt($(this).find('[id^="qty_btb_barcode"]').val()) || 0;
            sum += val;
        });
        $('#hitungtotal').text(sum);

        // ambil i_material dari modal (hidden input)
        let i_material = $('#modal_i_material').val();

        // cari row asal dari tabledatax
        let sourceRow = $("#tabledatax").find(`input[name='imaterial[]'][value='${i_material}']`).closest("tr");

        // total masuk + toleransi ambil dari kolom total item
        let totalmasuktoleransi = parseInt(sourceRow.find('[id^="total"]').val()) || 0;
        let sisa = parseInt(totalmasuktoleransi) - sum;
        $('#hitungsisa').text(sisa);
    }

    // ALAT BANTU MODAL $('#hitungsisa').text()
    $(".submit-bantuan-modal").click(function() {
        let i_satuan_barcode = $("#i_satuan_barcode_modal").val();
        let i_satuan_text = $("#i_satuan_barcode_modal option:selected").text();
        let qty_btb = $("#qty_btb_modal").val();
        let jumlah_baris = $("#jumlah_baris").val();

        // validasi input
        if (!i_satuan_barcode || !qty_btb || !jumlah_baris) {
            swal("Maaf :(", "Lengkapi semua form bantuan terlebih dahulu!", "error");
            return;
        }

        let total_sisa = $('#hitungsisa').text()
        let totalInput = qty_btb * jumlah_baris;

        // cek apakah melebihi total
        if (totalInput > total_sisa) {
            swal("Maaf :(", "Jumlah total Kuantitas Barcode melebihi batas total (" + total_sisa + ").", "error");
            return false;
        }

        // ambil default satuan btb & produksi dari hidden input
        let i_satuan_btb_barcode = $('#modal_i_satuan_btb').val();
        let e_satuan_btb_barcode = $('#modal_e_satuan_btb').val();
        let i_satuan_produksi_barcode = $('#modal_i_satuan_produksi').val();
        let e_satuan_produksi_barcode = $('#modal_e_satuan_produksi').val();

        let i_material = $('#modal_i_material').val();
        let sourceRow = $("#tabledatax").find(`input[name='imaterial[]'][value='${i_material}']`).closest("tr");

        let eoperator = sourceRow.find('[id^="eoperator"]').val();
        let nfaktor = parseFloat(sourceRow.find('[id^="nfaktor"]').val());

        // hitung baris yang sudah ada didalam tabel
        let existingRows = $("#tableGenerate tbody tr").length;

        // generate baris baru sesuai jumlah
        let x = existingRows;
        console.log(x);
        for (let i = 1; i <= jumlah_baris; i++) {
            let nomorUrut = existingRows + i; // lanjutkan nomor urut

            if (eoperator == '/') {
                qty_produksi = qty_btb * nfaktor;
            } else {
                qty_produksi = qty_btb / nfaktor;
            }

            let newRow = $('<tr id="tr' + nomorUrut + '">');
            let cols = "";

            x++;
            console.log(x);

            cols += `<td class="text-center"><spanx id="snum${x}">${nomorUrut}</spanx></td>`;
            cols += `<td>
                        <select class="form-control input-sm" id="i_satuan_barcode${x}" name="i_satuan_barcode${x}">
                            <option value="${i_satuan_barcode}" selected>${i_satuan_text}</option>
                        </select>
                    </td>`;
            cols += `<td><input class="form-control input-sm" type="text" id="qty_btb_barcode${x}" value="${qty_btb}"></td>`;
            cols += `<td>
                        <input class="form-control input-sm" type="text" id="e_satuan_btb_barcode${x}" value="${e_satuan_btb_barcode}" readonly>
                        <input class="form-control input-sm" type="hidden" id="i_satuan_btb_barcode${x}" value="${i_satuan_btb_barcode}" readonly>
                    </td>`;
            cols += `<td><input class="form-control input-sm" type="text" id="qty_produksi_barcode${x}" value="${qty_produksi}" readonly></td>`;
            cols += `<td>
                        <input class="form-control input-sm" type="text" id="e_satuan_produksi_barcode${x}" value="${e_satuan_produksi_barcode}" readonly>
                        <input class="form-control input-sm" type="hidden" id="i_satuan_produksi_barcode${x}" value="${i_satuan_produksi_barcode}" readonly>
                    </td>`;
            cols += `<td><button type="button" class="btn btn-info btn-block btn-sm btn-generate-barcode">Generate</button></td>`;
            cols += `<td><input class="form-control input-sm" type="text" id="kode_barcode${x}" value="" readonly></td>`;
            cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tableGenerate").append(newRow);

            initselect2modal(x);

            // hapus row
            newRow.find(".ibtnDel").click(function() {
                let row = $(this).closest("tr");
                let kode_barcode = row.find('[id^="kode_barcode"]').val();

                // JIKA MEMILIKI BARCODE MAKA HAPUS JUGA BARCODE NYA DI DATABASE
                if (kode_barcode) {
                    swal({
                        title: "Apakah Anda yakin?",
                        text: "Barcode " + kode_barcode + " akan dihapus dari database, dan akan digunakan oleh barcode selanjutnya!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Ya, hapus!",
                        cancelButtonText: "Batal",
                        closeOnConfirm: false
                    }, function() {
                        $.ajax({
                            url: "<?= base_url($folder . '/cform/deletebarcode'); ?>",
                            type: "POST",
                            dataType: "json",
                            data: {
                                kode_barcode: kode_barcode
                            },
                            success: function(res) {
                                if (res.success) {
                                    swal("Terhapus!", "Barcode berhasil dihapus.", "success");
                                    row.remove();
                                    del();
                                } else {
                                    swal("Gagal :(", "Barcode tidak bisa dihapus.", "error");
                                }
                            },
                            error: function() {
                                swal("Error", "Terjadi kesalahan koneksi ke server.", "error");
                            }
                        });
                    });
                } else {
                    row.remove();
                    del();
                }
            });
        }

        hitungtotal();
        swal("Berhasil!", "Tabel berhasil diisi otomatis sebanyak " + jumlah_baris + " baris.", "success");
    });

    $(document).on('click', '.btn-generate-all', function() {
        let i_material = $('#modal_i_material').val();

        // data header
        var ibtb = $("#ibtb").val();
        var dbtb = $("#dbtb").val();
        var isj = $("#isj").val();
        var dsj = $("#dsj").val();
        var isupplier = $("#isupplier").val();
        var esupplier = $("#esupplier").val();
        var ibagian = $("#ibagian").val();
        var igudang = $("#igudang").val();
        var remark = $("textarea[name='remark']").val();

        // ambil semua row di tabel
        let rows = $("#tableGenerate tbody tr");

        if (rows.length === 0) {
            swal("Maaf :(", "Belum ada baris untuk digenerate.", "error");
            return false;
        }

        swal({
            title: "Apakah Anda yakin?",
            text: "Generate Semua Barcode Akan Menyimpan Dokumen Ini Sebagai Draft.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Generate Semua!",
            cancelButtonText: "Batal",
            closeOnConfirm: false
        }, function() {
            let proses = 0;
            let gagal = 0;

            rows.each(function() {
                let row = $(this);

                // skip kalau sudah ada barcode
                if (row.find('[id^="kode_barcode"]').val()) {
                    return true; // continue ke row berikutnya
                }

                let dataRow = {
                    i_material: i_material,
                    i_satuan_barcode: row.find('[id^="i_satuan_barcode"]').val(),
                    qty_btb: row.find('[id^="qty_btb_barcode"]').val(),
                    i_satuan_btb_barcode: row.find('[id^="i_satuan_btb_barcode"]').val(),
                    e_satuan_btb_barcode: row.find('[id^="e_satuan_btb_barcode"]').val(),
                    qty_produksi: row.find('[id^="qty_produksi_barcode"]').val(),
                    i_satuan_produksi_barcode: row.find('[id^="i_satuan_produksi_barcode"]').val(),
                    e_satuan_produksi_barcode: row.find('[id^="e_satuan_produksi_barcode"]').val()
                };

                // validasi
                if (!dataRow.i_satuan_barcode) {
                    gagal++;
                    return true;
                }
                if (!dataRow.qty_btb || dataRow.qty_btb == 0) {
                    gagal++;
                    return true;
                }

                let dataToSend = {
                    header: {
                        id_btb: $("#id").val(),
                        ibtb: ibtb,
                        dbtb: dbtb,
                        isj: isj,
                        dsj: dsj,
                        isupplier: isupplier,
                        esupplier: esupplier,
                        igudang: igudang,
                        remark: remark
                    },
                    detail: dataRow
                };

                $.ajax({
                    url: "<?= base_url($folder . '/cform/generatebarcode'); ?>",
                    type: "POST",
                    dataType: "json",
                    async: false,
                    data: dataToSend,
                    success: function(res) {
                        if (res.success) {
                            row.find('[id^="kode_barcode"]').val(res.kode_barcode);
                            $('#id').val(res.id_btb);

                            row.find('.btn-generate-barcode').attr('disabled', true);
                            row.find('[id^="qty_btb_barcode"]').attr('disabled', true);
                            proses++;
                        } else {
                            gagal++;
                        }
                    },
                    error: function() {
                        gagal++;
                    }
                });
            });

            if (proses > 0 && gagal === 0) {
                swal("Berhasil!", proses + " barcode berhasil digenerate.", "success");
            } else if (proses > 0 && gagal > 0) {
                swal("Sebagian Berhasil", proses + " barcode berhasil, " + gagal + " gagal.", "warning");
            } else {
                swal("Gagal :(", "Tidak ada barcode yang berhasil digenerate.", "error");
            }
        });
    });

    $(document).on("click", ".btn-delete-all", function() {
        let rows = $("#tableGenerate tbody tr");
        let deletedCount = 0;
        let skippedCount = 0;

        rows.each(function() {
            let row = $(this);
            let kode_barcode = row.find('[id^="kode_barcode"]').val();

            if (!kode_barcode) {
                // baris tanpa barcode → boleh hapus
                row.remove();
                deletedCount++;
            } else {
                // baris dengan barcode → skip
                skippedCount++;
            }
        });

        // setelah hapus, urutkan ulang nomor
        del();

        if (deletedCount > 0) {
            swal("Berhasil!", deletedCount + " baris berhasil dihapus.", "success");
        }
        if (skippedCount > 0) {
            swal("Info", skippedCount + " baris tidak dihapus karena sudah memiliki barcode.", "info");
        }
    });
    // END ALAT BANTU MODAL

    function round(num, dec) {
        return Math.round(num * Math.pow(10, dec)) / Math.pow(10, dec);
    }
</script>

<?php foreach ($detail as $row) {
    $barcodeArray = $row->barcode ? json_decode($row->barcode) : [];
?>
    <script>
        if (!dataBarcodeMaterialModal["<?= $row->i_material ?>"]) {
            dataBarcodeMaterialModal["<?= $row->i_material ?>"] = [];
        }
        dataBarcodeMaterialModal["<?= $row->i_material ?>"] = <?= json_encode($barcodeArray) ?>;

        console.log(dataBarcodeMaterialModal);
    </script>
<?php } ?>