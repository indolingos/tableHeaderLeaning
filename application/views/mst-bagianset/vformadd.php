<style>
    .container {
        display: flex;
        justify-content: center;
    }

    .container-white {
        padding: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container-white span {
        font-size: large;
        font-weight: 700;
    }

    /* .raks {
        gap: 40px;
    } */
    .box {
        padding: 15px;
        margin: 5px;
        text-align: center;
        font-family: Arial, sans-serif;
    }

    .palet,
    .paletketerangan {
        background-color: #ffcc00;
    }

    .lorong,
    .lorongketerangan {
        background-color: #ffaabb;
    }

    .box h1 {
        margin: 0;
        font-size: 24px;
        color: black;
    }

    .box .numbers {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 10px;
    }

    .box .numbers div {
        width: 30px;
        margin: 1px;
        color: black;
        font-size: 14px;
        padding: 3px;
    }

    .box .numbers div.dus,
    .dusketerangan {
        background-color: #00ff00;
    }

    .cell:not(.rak),
    .box:not(.palet),
    .celldus:not(.dus) {
        border: .1px solid #bbb;
        transition: .25s ease-in-out;
        background-color: #fff;
    }

    .rak,
    .rakketerangan {
        background-color: #3498db;
    }

    .rak,
    .box .numbers div.dus,
    .palet,
    .lorong {
        transition: .25s ease-in-out;
    }

    .container-rak {
        display: grid;
        grid-template-columns: repeat(4, 50px);
        grid-template-rows: 50px repeat(10, 50px);
        gap: 1px;
    }

    .header {
        grid-column: span 4;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
    }

    .cell {
        display: flex;
        justify-content: center;
        align-items: center;
        color: black;
        font-weight: bold;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-6">Bagian</label>
                        <label class="col-md-6">Nama Area (Ruangan / Brand)</label>
                        <div class="col-sm-6">
                            <input type="hidden" name="jmlzona" id="jmlzona" class="form-control input-sm" onkeyup="angkahungkul(this)" value="1" required="">
                            <select name="ibagian" id="ibagian" class="form-control select2">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="enamazona" id="enamazona" class="form-control input-sm" autocomplete="off" required="" placeholder="Maksimal 6 Kata" maxlength="50" onkeyup="gede(this); clearname(this);" value="">
                            <span class="notekodezona" hidden="true"><b> * Kode Sudah Ada!</b></span>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Jumlah Lorong</label>
                        <label class="col-md-6">Nama Lorong</label>
                        <div class="col-sm-6">
                            <input type="text" name="jmllorong" id="jmllorong" class="form-control input-sm" onkeyup="angkahungkul(this)" onfocus="highlight('lorong')" onblur="unhighlight()" value="" required="">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="enamalorong" id="enamalorong" class="form-control input-sm" autocomplete="off" required="" placeholder="Maksimal 6 Kata" maxlength="50" onkeyup="gede(this); clearname(this);" onfocus="highlight('lorong')" onblur="unhighlight()" value="">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-3 text-right">
                            <label class="mr-2" for="f_rak_rak"><?= $this->lang->line('Rak Saja'); ?></label>
                            <input type="radio" id="f_rak_rak" name="frak" value="t" onchange="changeLabel('<?= $this->lang->line('Rak Saja'); ?>', 't')" class="mt-4" checked>
                        </div>
                        <div class="col-sm-3 text-left">
                            <label class="mr-2" for="f_rak_palet"><?= $this->lang->line('Palete'); ?></label>
                            <input type="radio" id="f_rak_palet" name="frak" value="f" onchange="changeLabel('<?= $this->lang->line('Palete'); ?>', 'f')" class="mt-4">
                        </div>
                        <div class="col-sm-3"></div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-6">Jumlah <span class="dynamicLabel"><?= $this->lang->line('Rak Saja'); ?></label>
                        <label class="col-md-6"><?= $this->lang->line('Nama'); ?> <span class="dynamicLabel"><?= $this->lang->line('Rak Saja'); ?></span></label>
                        <div class="col-sm-6">
                            <input type="text" name="jmlrak" id="jmlrak" class="form-control input-sm" onkeyup="angkahungkul(this)" onfocus="highlight(rak)" onblur="unhighlight()" value="" required="">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="enamarak" id="enamarak" class="form-control input-sm" autocomplete="off" required="" placeholder="Maksimal 6 Kata" maxlength="50" onkeyup="gede(this); clearname(this);" onfocus="highlight(rak)" onblur="unhighlight()" value="">
                        </div>
                    </div>
                    <div class="form-group row level-rak-container">
                        <label class="col-md-6">Jumlah Level Rak</label>
                        <label class="col-md-6">Nama Level Rak</label>
                        <div class="col-sm-6">
                            <input type="text" name="jmltingkatrak" id="jmltingkatrak" class="form-control input-sm" onkeyup="angkahungkul(this)" value="">
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="enamatingkatrak" id="enamatingkatrak" class="form-control input-sm" autocomplete="off" placeholder="Maksimal 6 Kata" maxlength="50" onkeyup="gede(this); clearname(this);" value="">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-8 col-sm-12">
                            <button type="submit" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="container">
                        <div class="box palet">
                            <h1>P8</h1>
                            <div class="numbers">
                                <div class="celldus dus">B30</div>
                                <div class="celldus dus">B29</div>
                                <div class="celldus dus">B28</div>
                                <div class="celldus dus">B27</div>
                                <div class="celldus dus">B26</div>
                                <div class="celldus dus">B25</div>
                            </div>
                        </div>
                        <div class="box palet">
                            <h1>P7</h1>
                            <div class="numbers">
                                <div class="celldus dus">B24</div>
                                <div class="celldus dus">B23</div>
                                <div class="celldus dus">B22</div>
                                <div class="celldus dus">B21</div>
                                <div class="celldus dus">B20</div>
                                <div class="celldus dus">B19</div>
                            </div>
                        </div>
                        <div class="box palet">
                            <h1>P6</h1>
                            <div class="numbers">
                                <div class="celldus dus">B18</div>
                                <div class="celldus dus">B17</div>
                                <div class="celldus dus">B16</div>
                                <div class="celldus dus">B15</div>
                                <div class="celldus dus">B14</div>
                                <div class="celldus dus">B13</div>
                            </div>
                        </div>
                        <div class="box palet">
                            <h1>P5</h1>
                            <div class="numbers">
                                <div class="celldus dus">B12</div>
                                <div class="celldus dus">B11</div>
                                <div class="celldus dus">B10</div>
                                <div class="celldus dus">B9</div>
                                <div class="celldus dus">B8</div>
                                <div class="celldus dus">B7</div>
                            </div>
                        </div>
                        <div class="box palet">
                            <h1>P4</h1>
                            <div class="numbers">
                                <div class="celldus dus">B6</div>
                                <div class="celldus dus">B5</div>
                                <div class="celldus dus">B4</div>
                                <div class="celldus dus">B3</div>
                                <div class="celldus dus">B2</div>
                                <div class="celldus dus">B1</div>
                            </div>
                        </div>
                    </div>
                    <div class="container-white">
                        <span>03</span>
                    </div>
                    <div class="container raks">
                        <div class="container-rak">
                            <div class="header box palet">P3</div>
                            <div class="cell rak">AT1</div>
                            <div class="cell rak">AT2</div>
                            <div class="cell rak">AL2</div>
                            <div class="cell rak">AL1</div>
                            <div class="cell rak">AS1</div>
                            <div class="cell rak">AS2</div>
                            <div class="cell rak">AK2</div>
                            <div class="cell rak">AK1</div>
                            <div class="cell rak">AR1</div>
                            <div class="cell rak">AR2</div>
                            <div class="cell rak">AJ2</div>
                            <div class="cell rak">AJ1</div>
                            <div class="cell rak">AQ1</div>
                            <div class="cell rak">AQ2</div>
                            <div class="cell rak">AI2</div>
                            <div class="cell rak">AI1</div>
                            <div class="cell rak">AO1</div>
                            <div class="cell rak">AO2</div>
                            <div class="cell rak">AH2</div>
                            <div class="cell rak">AH1</div>
                            <div class="cell rak">AN1</div>
                            <div class="cell rak">AN2</div>
                            <div class="cell rak">AG2</div>
                            <div class="cell rak">AG1</div>
                            <div class="cell rak">AM1</div>
                            <div class="cell rak">AM2</div>
                            <div class="cell rak">AF2</div>
                            <div class="cell rak">AF1</div>
                        </div>
                        <div class="container-white">
                            <span>02</span>
                        </div>
                        <div class="container-rak">
                            <div class="header box palet">P2</div>
                            <div class="cell rak">AE1</div>
                            <div class="cell rak">AE2</div>
                            <div class="cell rak">W2</div>
                            <div class="cell rak">W1</div>
                            <div class="cell rak">AD1</div>
                            <div class="cell rak">AD2</div>
                            <div class="cell rak">V2</div>
                            <div class="cell rak">V1</div>
                            <div class="cell rak">AC1</div>
                            <div class="cell rak">AC2</div>
                            <div class="cell rak">U2</div>
                            <div class="cell rak">U1</div>
                            <div class="cell rak">AA1</div>
                            <div class="cell rak">AA2</div>
                            <div class="cell rak">T2</div>
                            <div class="cell rak">T1</div>
                            <div class="cell rak">Z1</div>
                            <div class="cell rak">Z2</div>
                            <div class="cell rak">S2</div>
                            <div class="cell rak">S1</div>
                            <div class="cell rak">Y1</div>
                            <div class="cell rak">Y2</div>
                            <div class="cell rak">R2</div>
                            <div class="cell rak">R1</div>
                            <div class="cell rak">X1</div>
                            <div class="cell rak">X2</div>
                            <div class="cell rak">Q2</div>
                            <div class="cell rak">Q1</div>
                        </div>
                        <div class="container-white">
                            <span>01</span>
                        </div>
                        <div class="container-rak">
                            <div class="header box palet">P1</div>
                            <div class="cell rak">O1</div>
                            <div class="cell rak">O2</div>
                            <div class="cell rak">H2</div>
                            <div class="cell rak">H1</div>
                            <div class="cell rak">N1</div>
                            <div class="cell rak">N2</div>
                            <div class="cell rak">G2</div>
                            <div class="cell rak">G1</div>
                            <div class="cell rak">M1</div>
                            <div class="cell rak">M2</div>
                            <div class="cell rak">F2</div>
                            <div class="cell rak">F1</div>
                            <div class="cell rak">L1</div>
                            <div class="cell rak">L2</div>
                            <div class="cell rak">E2</div>
                            <div class="cell rak">E1</div>
                            <div class="cell rak">K1</div>
                            <div class="cell rak">K2</div>
                            <div class="cell rak">D2</div>
                            <div class="cell rak">D1</div>
                            <div class="cell rak">J1</div>
                            <div class="cell rak">J2</div>
                            <div class="cell rak">C2</div>
                            <div class="cell rak">C1</div>
                            <div class="cell rak">I1</div>
                            <div class="cell rak">I2</div>
                            <div class="cell rak">A2</div>
                            <div class="cell rak">A1</div>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-semibold">Keterangan :</span>
                        <div class="d-flex">
                            <div class="font-weight-bold rakketerangan px-3 py-2 mx-1">Rak</div>
                            <div class="font-weight-bold paletketerangan px-3 py-2 mx-1">Palet</div>
                            <div class="font-weight-bold dusketerangan px-3 py-2 mx-1">Box</div>
                            <div class="font-weight-bold lorongketerangan px-3 py-2 mx-1">Lorong</div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(".select2").select2();
        $("#jmlzona").focus();

        $('#ibagian').select2({
            placeholder: 'Pilih Bagian',
            width: '100%',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/bagian'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        //lokasi : $('#ilokasi').val(),
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    $("#enamazona").keyup(function() {
        $.ajax({
            type: "post",
            data: {
                'kode': $(this).val(),
            },
            url: '<?= base_url($folder . '/cform/ceknamazona'); ?>',
            dataType: "json",
            success: function(data) {
                if (data == 1) {
                    $(".notekodezona").attr("hidden", false);
                    $("#submit").attr("disabled", true);
                } else {
                    $(".notekodezona").attr("hidden", true);
                    $("#submit").attr("disabled", false);
                }
            },
            error: function() {
                swal('Error :)');
            }
        });
    });

    function changeLabel(text, val) {
        $(`.dynamicLabel`).text(text);
        if (val == 't') {
            $(`.level-rak-container`).show();
            rak = 'rak';
        } else {
            $(`.level-rak-container`).hide();
            rak = 'palet';
        }
    }

    function unhighlight() {
        $(`.container-white`).removeClass('lorong');
        $(`.box`).addClass('palet');
        $(`.cell`).addClass('rak');
        $(`.celldus`).addClass('dus');
    }

    function highlight(text) {
        if (text == 'lorong') {
            $(`.container-white`).addClass('lorong');
            $(`.box`).removeClass('palet');
            $(`.cell`).removeClass('rak');
            $(`.celldus`).removeClass('dus');
        } else if (text == 'palet') {
            $(`.box`).addClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.cell`).removeClass('rak');
            $(`.celldus`).removeClass('dus');
        } else if (text == 'rak') {
            $(`.cell`).addClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
            $(`.celldus`).removeClass('dus');
        } else {
            $(`.celldus`).addClass('dus');
            $(`.cell`).removeClass('rak');
            $(`.box`).removeClass('palet');
            $(`.container-white`).removeClass('lorong');
        }
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>