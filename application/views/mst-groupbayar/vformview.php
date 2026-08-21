<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
        <div class="panel-body table-responsive">
                <div class="col-md-12">
                    <div id="pesan"></div>
                    <input type="hidden" readonly="" name="id" value="<?= $data->id; ?>">
                    <div class="form-group row">
                        <label class="col-md-2">Kode Group Bayar</label>
                        <label class="col-md-4">Nama Group Bayar</label>
                        <label class="col-md-6"></label>
                        <div class="col-sm-2">
                            <input type="text" name="i_kode_group_bayar" id="i_kode_group_bayar" class="form-control input-sm" autocomplete="off" required="" maxlength="20" onkeyup="gede(this);clearcode(this)" value="<?= $data->i_kode_group_bayar ?>" placeholder="Kode Group Bayar" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" name="e_kode_group_bayar_name" class="form-control input-sm" required value="<?= $data->e_kode_group_bayar_name ?>" onkeyup="gede(this);" placeholder="Nama Group Bayar" readonly>
                        </div>
                        <div class="col-md-6"></div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <span style="color: #8B0000"><b>NOTE :</b></span><br>
                                    <span style="color: #8B0000">* Standar Kode terdiri dari 5 (lima) kombinasi huruf dan angka</span><br>
                                    <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama </span><br>
                                    <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya</span><br><br>
                                    <span style="color: #8B0000"><b>* Contoh : AA001, AA002, dst</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                </div>                    
                </form>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $(".select2").select2();
    });
</script>
