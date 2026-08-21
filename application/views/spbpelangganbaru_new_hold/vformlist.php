<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>/web','#main'); return false;" class="btn btn-info btn-sm pull-right web">
                        <i class="fa fa-plus"></i> &nbsp;<?= "SPB PELANGGAN BARU"; ?>
                    </a>&nbsp;
                    <!-- <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>/mobile','#main'); return false;" class="btn btn-info btn-sm pull-right mobile">
                    <i class="fa fa-plus"></i> &nbsp;<?= "BARU"; ?>
                </a>&nbsp; -->
                <?php } ?>
                <?php if (check_role($this->i_menu_konversi, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/konversi/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right web">
                        <i class="fa fa-plus"></i> &nbsp;<?= "KONVERSI FC KE SPB"; ?>
                    </a>
                    <!-- <a href="#" onclick="show('<?= $folder; ?>/cform/konversi/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right mobile">
                    <i class="fa fa-plus"></i> &nbsp;<?= "KONVERSI FC KE SPB"; ?>
                </a> -->
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-4">
                    <div class="form-group row">
                        <div class="col-sm-5">
                            <label>Date From</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-5">
                            <label>Date To</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                            <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <th>Customer</th>
                            <th>Area</th>
                            <th>Salesman</th>
                            <th>Diskon</th>
                            <th>TOP</th>
                            <th>Plafon</th>
                            <th>No. Referensi</th>
                            <th>Tipe Order</th>
                            <th>Pemenuhan Stok</th>
                            <th>Nilai SPB</th>
                            <th>Keterangan</th>
                            <th>SJ Dibuat</th>
                            <th>Status Dokumen</th>
                            <th>Print</th>
                            <th style="width: auto;">Status Cek SPB</th>
                            <th>Rollback</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', '1');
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

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
    }

    function cetak(id, ddocument, idcustomer, jenis, i_area, i_supplier_group, i_levelcompany) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+ddocument+"/"+idcustomer+"/"+jenis+"/"+i_area+"/"+i_supplier_group+"/"+i_levelcompany,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function refresh_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/refresh_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    refreshDataTable()
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }

    function refreshDataTable() {
        $('#tabledata').DataTable().destroy();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>', '1');
    }
</script>