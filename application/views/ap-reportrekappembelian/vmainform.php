<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                    onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                    class="btn btn-info btn-sm pull-right"></a>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div id="pesan"></div>
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-12">Periode Awal</label>
                        <!-- <label class="col-md-3">Tahun</label> -->

                        <!-- <label class="col-md-3">Tahun</label> -->
                        <div class="col-sm-3">
                            <!-- <input type="text" id="dfrom" name="dfrom" class="form-control date"  readonly value=""> -->
                            <select name="bulan1" id="bulan1" class="form-control select2" required="">
                                <option value=""></option>
                                <? $bulan = "" ?>
                                <option value='01' <?php if ($bulan == '01') {
                                                        echo "selected";
                                                    } ?>>Januari</option>
                                <option value='02' <?php if ($bulan == '02') {
                                                        echo "selected";
                                                    } ?>>Februari</option>
                                <option value='03' <?php if ($bulan == '03') {
                                                        echo "selected";
                                                    } ?>>Maret</option>
                                <option value='04' <?php if ($bulan == '04') {
                                                        echo "selected";
                                                    } ?>>April</option>
                                <option value='05' <?php if ($bulan == '05') {
                                                        echo "selected";
                                                    } ?>>Mei</option>
                                <option value='06' <?php if ($bulan == '06') {
                                                        echo "selected";
                                                    } ?>>Juni</option>
                                <option value='07' <?php if ($bulan == '07') {
                                                        echo "selected";
                                                    } ?>>Juli</option>
                                <option value='08' <?php if ($bulan == '08') {
                                                        echo "selected";
                                                    } ?>>Agustus</option>
                                <option value='09' <?php if ($bulan == '09') {
                                                        echo "selected";
                                                    } ?>>September</option>
                                <option value='10' <?php if ($bulan == '10') {
                                                        echo "selected";
                                                    } ?>>Oktober</option>
                                <option value='11' <?php if ($bulan == '11') {
                                                        echo "selected";
                                                    } ?>>November</option>
                                <option value='12' <?php if ($bulan == '12') {
                                                        echo "selected";
                                                    } ?>>Desember</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="tahun1" id="tahun1" class="form-control select2" required="">
                                <option value=""></option>
                                <?php
                                $tahun1 = date('Y') - 3;
                                $tahun2 = date('Y');
                                $tahun  = "";
                                for ($i = $tahun1; $i <= $tahun2; $i++) { ?>
                                    <option value="<?= $i; ?>" <?php if ($tahun == $i) {
                                                                    echo "selected";
                                                                } ?>><?= $i; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-12">Periode Akhir</label>
                        <div class="col-sm-3">
                            <!-- <input type="text" id="dfrom" name="dfrom" class="form-control date"  readonly value=""> -->
                            <select name="bulan2" id="bulan2" class="form-control select2" required="">
                                <option value=""></option>
                                <? $bulan = "" ?>
                                <option value='01' <?php if ($bulan == '01') {
                                                        echo "selected";
                                                    } ?>>Januari</option>
                                <option value='02' <?php if ($bulan == '02') {
                                                        echo "selected";
                                                    } ?>>Februari</option>
                                <option value='03' <?php if ($bulan == '03') {
                                                        echo "selected";
                                                    } ?>>Maret</option>
                                <option value='04' <?php if ($bulan == '04') {
                                                        echo "selected";
                                                    } ?>>April</option>
                                <option value='05' <?php if ($bulan == '05') {
                                                        echo "selected";
                                                    } ?>>Mei</option>
                                <option value='06' <?php if ($bulan == '06') {
                                                        echo "selected";
                                                    } ?>>Juni</option>
                                <option value='07' <?php if ($bulan == '07') {
                                                        echo "selected";
                                                    } ?>>Juli</option>
                                <option value='08' <?php if ($bulan == '08') {
                                                        echo "selected";
                                                    } ?>>Agustus</option>
                                <option value='09' <?php if ($bulan == '09') {
                                                        echo "selected";
                                                    } ?>>September</option>
                                <option value='10' <?php if ($bulan == '10') {
                                                        echo "selected";
                                                    } ?>>Oktober</option>
                                <option value='11' <?php if ($bulan == '11') {
                                                        echo "selected";
                                                    } ?>>November</option>
                                <option value='12' <?php if ($bulan == '12') {
                                                        echo "selected";
                                                    } ?>>Desember</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <select name="tahun2" id="tahun2" class="form-control select2" required="">
                                <option value=""></option>
                                <?php
                                $tahun1 = date('Y') - 3;
                                $tahun2 = date('Y');
                                $tahun  = "";
                                for ($i = $tahun1; $i <= $tahun2; $i++) { ?>
                                    <option value="<?= $i; ?>" <?php if ($tahun == $i) {
                                                                    echo "selected";
                                                                } ?>><?= $i; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-5 col-sm-10">
                            <button type="submit" id="submit" class="btn btn-inverse btn-rounded btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;View</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar('.date');
    });
</script>