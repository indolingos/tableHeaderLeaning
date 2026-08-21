<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"><i class="fa fa-list"></i> <?= $title; ?>
                <?php /* if(check_role($this->i_menu, 1)){ ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah_barcode/<?= $dfrom."/".$dto;?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                class="fa fa-plus"></i> &nbsp;<?= $title; ?> [Barcode]</a>
            <?php } */ ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" class="btn btn-info btn-sm pull-right" id="btn-add"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-3">Date From</label>
                        <label class="col-md-3">Date To</label>
                        <label class="col-md-3">Kategori Partner</label>
                        <label class="col-md-3"></label>
                        <div class="col-sm-3">
                            <input class="form-control date input-sm" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <input class="form-control date input-sm" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-3">
                            <select name="i_supplier_group" id="i_supplier_group" class="form-control select2" data-placeholder="Semua Partner">
                                <option value=""></option>
                                <?php foreach (@$list_supplier_group->result() as $row) { ?>
                                    <?php $is_selected = ($row->i_supplier_group == $i_supplier_group) ? 'selected' : ''; ?>
                                    <option value="<?= $row->i_supplier_group; ?>" <?= $is_selected ?>><?= $row->e_supplier_group_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" id="submit" class="btn btn-info btn-sm"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%;">No</th>
                            <th>No. Dokumen</th>
                            <th>Tgl. Dokumen</th>
                            <th>Customer</th>
                            <th>No. Referensi</th>
                            <th>No. Referensi Order</th>
                            <th>Gudang</th>
                            <th>Pemenuhan</th>
                            <th>Keterangan</th>
                            <th>Tgl. Terima</th>
                            <th>Status Dokumen</th>
                            <th>Print</th>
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

<script>
    $(document).ready(function() {
        showCalendar2('.date', null, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto . '/' . $i_supplier_group; ?>');
    });

    $(document).ready(function() {
        var table = $('#tabledata').DataTable();
        table.buttons('.dt-buttons').remove();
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

    $('#btn-add').on('click', function() {
        let url = '<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto . "/" ?>';
        const iSupplierGroup = $('#i_supplier_group').val();
        if (iSupplierGroup != '') {
            url += iSupplierGroup;
        }
        return show(url, '#main');
    })

    function refreshview() {
        show('<?= $folder; ?>/cform/index/<?= $dfrom . '/' . $dto; ?>', '#main');
    }

    function cetak(id, typeharga, jenisspb) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak/"+id+"/"+typeharga+"/"+jenisspb,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function cetak_include(id, typeharga, jenisspb) {
        var lebar = 1024;
        var tinggi = 768;
        eval('window.open("<?= site_url($folder); ?>"+"/cform/cetak_include/"+id+"/"+typeharga+"/"+jenisspb,"","width="+lebar+"px,height="+tinggi+"px,resizable=1,menubar=1,scrollbars=1,top=' + (screen.height - tinggi) / 2 + ',left=' + (screen.width - lebar) / 2 + '")');
    }

    function cetak_ulang(id) {
        $.ajax({
            type: "POST",
            data: {
                'id': id,
            },
            url: "<?= site_url($folder); ?>/cform/cetak_ulang",
            dataType: "JSON",
            success: function(response) {
                if (response.status === 'success') {
                    refreshview();
                } else {
                    console.log('Error', response.message);
                }
            }
        });
    }
</script>