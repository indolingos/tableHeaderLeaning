<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/simpan'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-6">Kode Pola Pembayaran</label>
                        <label class="col-md-6">Nama Pola Pembayaran</label>
                        <div class="col-sm-6">
                            <input type="text" name="i_pola_pembayaran" id="i_pola_pembayaran" class="form-control input-sm" autocomplete="off" required placeholder="Standar 2 Digit" minlength="2" maxlength="8" onkeyup="gede(this);" required>
                        </div>
                        <div class="col-sm-6">
                            <input type="text" name="e_pola_pembayaran_name" id="e_pola_pembayaran_name" class="form-control input-sm" maxlength="255" onkeyup="gede(this);" placeholder="contoh: Transfer/Tunai/cek / Giro" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-success btn-block btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="note">&nbsp;&nbsp;<b>NOTE :</b></span><br>
                        <span class="note">&nbsp;&nbsp;* Standar Kode terdiri dari 2 (dua) karakter dan maksimal 8 (delapan) karakter berisi kombinasi huruf dan atau angka</span><br>
                        <span class="note">&nbsp;&nbsp;<b>Contoh : T1 </b><i>untuk transfer</i><b> atau G1</b><i> untuk Giro</i></span>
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
        $("#i_pola_pembayaran").focus();
        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    }); /* end document ready */

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */
</script>