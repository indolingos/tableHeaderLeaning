<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-eye"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
        <div class="panel-body table-responsive">
            <div class="col-md-6">
                <div id="pesan"></div>
                    <div class="form-group row">
                        <label class="col-md-2">Kode Makloon</label>
                        <label class="col-md-4">Nama Makloon</label>
                        <label class="col-md-2">Kode Jasa</label>
                        <label class="col-md-4">Nama Jasa</label>
                        <div class="col-sm-2">
                            <input type="text" id="itype" name="itype" class="form-control input-sm" value="<?= $data->i_type_makloon ?>" required="" autocomplete="off" maxlength="20" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" onkeyup="gede(this);clearname(this);" name="etype" class="form-control input-sm" maxlength="40"  value="<?= $data->e_type_makloon_name ?>" placeholder="Cutting" readonly>
                        </div>                        
                        <div class="col-sm-2">
                            <input type="text" id="i_kode_jasa" name="i_kode_jasa" class="form-control input-sm" value="<?= $data->i_kode_jasa ?>" required="" onkeyup="gede(this);clearname(this);" placeholder="CT" readonly>
                        </div>
                        <div class="col-sm-4">
                            <input type="text" id="e_nama_jasa" name="e_nama_jasa" class="form-control input-sm" maxlength="255"  value="<?= $data->e_nama_jasa ?>" placeholder="Jasa Cutting" readonly>
                        </div>
                    </div>                                    
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-5">
                            <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <span style="color: #8B0000"><b>NOTE :</b></span><br>
                        <span style="color: #8B0000">* Standar Kode terdiri dari 7 (tujuh) kombinasi huruf dan angka</span><br>
                        <span style="color: #8B0000">* Susunan huruf dapat diambil dari singkatan Nama </span><br>
                        <span style="color: #8B0000">* Susunan angka dapat dikombinasikan antara angka 0 (nol) dengan nomor urutan terakhir pada kode sebelumnya</span><br><br>
                        <span style="color: #8B0000"><b>* Contoh : JNP0001, JNP0002, dst</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>