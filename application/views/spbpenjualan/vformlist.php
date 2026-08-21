<style>
    /* #tabledata {
        table-layout: fixed;
    } */
    #tabledata tbody tr td:nth-child(12) {
        width: 24rem;
        max-width: 24rem;
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
</style>


<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto . "/" . encrypt_url($istatus) . "/SD/" . encrypt_url($ijenis); ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= "SPB MANUAL"; ?>
                    </a>&nbsp;
                    <a href="#" onclick="show('<?= $folder; ?>/cform/transfer/<?= $dfrom . "/" . $dto . "/" . encrypt_url($istatus) . "/SD/" . encrypt_url($ijenis); ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= "SPB TRANSFER"; ?>
                    </a>&nbsp;
                    <a href="#" onclick="show('<?= $folder; ?>/cform/transfermakloonjasa/<?= $dfrom . "/" . $dto . "/" . encrypt_url($istatus) . "/SD/" . encrypt_url($ijenis); ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= "SPB TRANSFER MAKLOON JASA"; ?>
                    </a>&nbsp;
                <?php } ?>
                <?php if (check_role($this->i_menu_konversi, 1)) { ?>
                    <a href="#" onclick="show('<?= $folder; ?>/cform/konversi/<?= $dfrom . "/" . $dto . "/" . encrypt_url($istatus) . "/SD/" . encrypt_url($ijenis); ?>','#main'); return false;" class="btn btn-info btn-sm pull-right">
                        <i class="fa fa-plus"></i> &nbsp;<?= "KONVERSI FC KE SPB"; ?>
                    </a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-2">Date From</label>
                        <label class="col-md-2">Date To</label>
                        <label class="col-md-2">Jenis SPB</label>
                        <label class="col-md-2">Status Dokumen</label>
                        <label class="col-md-2">Kategori Partner</label>
                        <label class="col-md-2"></label>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-2">
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-2">
                            <select name="ijenis" id="ijenis" class="form-control select2" data-placeholder="Pilih jenis Dokumen">
                                <option value=""></option>
                                <?php if ($jenis) {
                                    foreach ($jenis as $row) : ?>
                                        <option value="<?= $row->e_jenis_spb; ?>" <?= ($row->e_jenis_spb == $ijenis) ? 'selected' : '' ?>>
                                            <?= $row->e_jenis_spb; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <select name="istatus" id="istatus" class="form-control select2" data-placeholder="Pilih Status Dokumen">
                                <option value=""></option>
                                <?php if ($status) {
                                    foreach ($status as $row) : ?>
                                        <option value="<?= $row->e_status_name; ?>" <?= ($row->e_status_name == $istatus) ? 'selected' : '' ?>>
                                            <?= $row->e_status_name; ?>
                                        </option>
                                <?php endforeach;
                                } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <select name="i_supplier_group" id="i_supplier_group" class="form-control select2" data-placeholder="Semua Partner">
                                <option value=""></option>
                                <?php foreach (@$list_supplier_group->result() as $row) { ?>
                                    <?php $is_selected = ($row->i_supplier_group == $i_supplier_group) ? 'selected' : ''; ?>
                                    <option value="<?= $row->i_supplier_group; ?>" <?= $is_selected ?>><?= $row->e_supplier_group_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"><i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 1%;">No</th>
                            <th style="width: auto;">No. Dokumen</th>
                            <th style="width: auto;">Tgl. Dokumen</th>
                            <th style="width: auto">Customer</th>
                            <th style="width: auto;">Area</th>
                            <th style="width: auto;">Salesman</th>
                            <th style="width: auto;">No. Referensi</th>
                            <th style="width: auto;">No. Spb Awal</th>
                            <th style="width: auto;">Tipe Order</th>
                            <th style="width: auto;">Pemenuhan Stok</th>
                            <th style="width: auto;">Nilai SPB</th>
                            <th style="width: auto;">Jenis Harga</th>
                            <th style="width: auto">Keterangan</th>
                            <th style="width: auto;">SJ Dibuat</th>
                            <th style="width: auto;">Status Dokumen</th>
                            <th style="width: auto;">Print</th>
                            <th style="width: 3%;">Action</th>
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
        $('.select2').select2();
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus) . '/' . $i_supplier_group . '/' . encrypt_url($ijenis); ?>', '1');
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

    $('.select2').select2({
        placeholder: "Semua Kategori Partner",
        allowClear: true,
        minimumResultsForSearch: 10
    });

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus) . '/null/' . encrypt_url($ijenis); ?>', '#main');
    }

    function cetak(id, ddocument, idcustomer, jenis) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+ddocument+"/"+idcustomer+"/"+jenis,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function cetak_om(id, dfrom, dto) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak_om/"+id+"/"+dfrom+"/"+dto,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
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
        datatablemoddate('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . encrypt_url($istatus) . '/' . $i_supplier_group . '/' . encrypt_url($ijenis); ?>', '1');
    }
</script>
